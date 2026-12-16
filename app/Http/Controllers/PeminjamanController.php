<?php

namespace App\Http\Controllers;

use App\Support\Helper;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    public function index()
    {
        $data = DB::select(
            'SELECT dp.id_detail, pm.id_peminjaman, a."NAMA_ANGGOTA" AS anggota, b."JUDUL" AS judul,
                    e.id_eksemplar, pm."TGL_PINJAM" AS tgl_pinjam, pm."TGL_BATAS_KEMBALI" AS batas,
                    dp."TGL_KEMBALI" AS kembali,
                    CASE WHEN dp."TGL_KEMBALI" IS NULL THEN \'Belum dikembalikan\'
                         WHEN dp."TGL_KEMBALI" <= pm."TGL_BATAS_KEMBALI" THEN \'Tepat waktu\'
                         ELSE \'Terlambat\' END AS status
             FROM peminjaman pm
             JOIN anggota a ON pm."ID_ANGGOTA" = a.id_anggota
             JOIN detail_peminjaman dp ON dp."ID_PEMINJAMAN" = pm.id_peminjaman
             JOIN eksemplar e ON dp."ID_EKSEMPLAR" = e.id_eksemplar
             JOIN judul_buku b ON e."ID_JUDUL" = b.id_judul
             ORDER BY pm.id_peminjaman DESC, dp.id_detail
             LIMIT 60'
        );

        return view('peminjaman.index', compact('data'));
    }

    public function create()
    {
        return view('peminjaman.create', [
            'anggota' => DB::table('anggota')->orderBy('id_anggota')->get(['id_anggota', 'NAMA_ANGGOTA']),
            'petugas' => DB::table('petugas')->orderBy('id_petugas')->get(['id_petugas', 'NAMA_PETUGAS']),
            'eksemplar' => DB::select(
                'SELECT e.id_eksemplar AS id, e."NO_EKSEMPLAR" AS no, b."JUDUL" AS judul
                 FROM eksemplar e JOIN judul_buku b ON e."ID_JUDUL" = b.id_judul
                 WHERE e."STATUS_EKSEMPLAR" = \'tersedia\' ORDER BY b."JUDUL", e."NO_EKSEMPLAR"'
            ),
        ]);
    }

    /** Transaction: peminjaman beberapa eksemplar sekaligus (BAB VIII) */
    public function store(Request $r)
    {
        $r->validate([
            'id_anggota' => 'required|exists:anggota,id_anggota',
            'id_petugas' => 'required|exists:petugas,id_petugas',
            'tgl_pinjam' => 'required|date|after_or_equal:today',
            'eksemplar' => 'required|array|min:1',
            'eksemplar.*' => 'distinct|exists:eksemplar,id_eksemplar',
        ], ['eksemplar.required' => 'Pilih minimal satu buku.']);

        $jenis = DB::table('anggota as a')
            ->join('jenis_anggota as j', 'a.ID_JENIS', '=', 'j.id_jenis')
            ->where('a.id_anggota', $r->id_anggota)
            ->first(['j.BATAS_PINJAM', 'j.LAMA_PINJAM_HARI']);
        $batasKembali = Carbon::parse($r->tgl_pinjam)->addDays($jenis->LAMA_PINJAM_HARI)->toDateString();

        DB::beginTransaction();                                   // START TRANSACTION
        try {
            $idPjm = Helper::next('peminjaman', 'id_peminjaman', 'PJM');
            DB::table('peminjaman')->insert([
                'id_peminjaman' => $idPjm, 'ID_ANGGOTA' => $r->id_anggota, 'ID_PETUGAS' => $r->id_petugas,
                'TGL_PINJAM' => $r->tgl_pinjam, 'TGL_BATAS_KEMBALI' => $batasKembali,
            ]);

            foreach ($r->eksemplar as $eks) {
                // Trigger 1 menolak eksemplar yang tidak tersedia; Trigger 2 mengubah status menjadi dipinjam
                DB::table('detail_peminjaman')->insert([
                    'id_detail' => Helper::next('detail_peminjaman', 'id_detail', 'DTL'),
                    'ID_EKSEMPLAR' => $eks, 'ID_PEMINJAMAN' => $idPjm, 'TGL_KEMBALI' => null,
                ]);
            }

            $aktif = DB::table('detail_peminjaman as dp')
                ->join('peminjaman as pm', 'dp.ID_PEMINJAMAN', '=', 'pm.id_peminjaman')
                ->where('pm.ID_ANGGOTA', $r->id_anggota)
                ->whereNull('dp.TGL_KEMBALI')
                ->count();

            if ($aktif > $jenis->BATAS_PINJAM) {
                DB::rollBack();                                   // ROLLBACK
                return back()->withInput()->withErrors([
                    'eksemplar' => "Transaksi dibatalkan (ROLLBACK): total pinjaman aktif $aktif melebihi batas {$jenis->BATAS_PINJAM} buku.",
                ]);
            }

            DB::commit();                                         // COMMIT
        } catch (QueryException $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['eksemplar' => Helper::pesan($e)]);
        }

        return redirect()->route('peminjaman.index')
            ->with('ok', "Peminjaman $idPjm berhasil disimpan (COMMIT) dengan " . count($r->eksemplar) . ' buku.');
    }

    /** Pengembalian: Trigger 3 (status tersedia) dan Trigger 4 (denda otomatis) berjalan di database */
    public function kembali(Request $r, string $id)
    {
        $r->validate(['tgl_kembali' => 'required|date']);

        try {
            DB::table('detail_peminjaman')->where('id_detail', $id)->whereNull('TGL_KEMBALI')
                ->update(['TGL_KEMBALI' => $r->tgl_kembali]);
        } catch (QueryException $e) {
            return back()->withErrors(['kembali' => Helper::pesan($e)]);
        }

        $d = DB::table('denda')->where('ID_DETAIL', $id)->first();
        $pesan = $d
            ? "Buku dikembalikan terlambat {$d->JUMLAH_HARI_TERLAMBAT} hari. Denda " . Helper::rupiah($d->TOTAL_DENDA) . ' tercatat otomatis.'
            : 'Buku dikembalikan tepat waktu.';

        return redirect()->route('peminjaman.index')->with('ok', $pesan);
    }
}
