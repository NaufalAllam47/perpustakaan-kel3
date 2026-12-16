<?php

namespace App\Http\Controllers;

use App\Support\Helper;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DendaController extends Controller
{
    public function index()
    {
        // View vw_denda_anggota + Function fn_hitung_denda
        $denda = DB::select(
            "SELECT v.id_denda, v.NAMA_ANGGOTA AS anggota, v.id_detail, v.JUMLAH_HARI_TERLAMBAT AS hari,
                    v.TOTAL_DENDA AS total, v.STATUS_BAYAR AS status,
                    fn_hitung_denda(v.id_detail) AS hitung
             FROM vw_denda_anggota v ORDER BY v.id_denda DESC"
        );

        // Function fn_denda_belum_lunas per anggota
        $tunggakan = DB::select(
            'SELECT t.nama, t.total FROM (
                SELECT a."NAMA_ANGGOTA" AS nama, fn_denda_belum_lunas(a.id_anggota) AS total FROM anggota a
             ) t WHERE t.total > 0 ORDER BY t.total DESC'
        );

        $petugas = DB::table('petugas')->orderBy('id_petugas')->get(['id_petugas', 'NAMA_PETUGAS']);

        return view('denda.index', compact('denda', 'tunggakan', 'petugas'));
    }

    /** Pembayaran: Trigger 5 mengubah status denda menjadi lunas */
    public function bayar(Request $r, string $id)
    {
        $r->validate(['id_petugas' => 'required|exists:petugas,id_petugas']);
        $d = DB::table('denda')->where('id_denda', $id)->first();
        abort_if(! $d, 404);

        try {
            DB::table('pembayaran_denda')->insert([
                'id_bayar' => Helper::next('pembayaran_denda', 'id_bayar', 'BYR'),
                'ID_DENDA' => $id, 'ID_PETUGAS' => $r->id_petugas,
                'TGL_BAYAR' => now()->toDateString(), 'JUMLAH_BAYAR' => $d->TOTAL_DENDA,
            ]);
        } catch (QueryException $e) {
            return back()->withErrors(['bayar' => Helper::pesan($e)]);
        }

        return back()->with('ok', "Denda $id sebesar " . Helper::rupiah($d->TOTAL_DENDA) . ' berhasil dibayar.');
    }
}
