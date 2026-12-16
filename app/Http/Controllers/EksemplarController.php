<?php

namespace App\Http\Controllers;

use App\Support\Helper;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EksemplarController extends Controller
{
    /** Daftar eksemplar per judul (opsional difilter lewat ?judul=JDL001) */
    public function index(Request $r)
    {
        $data = DB::table('eksemplar as e')
            ->join('judul_buku as b', 'e.ID_JUDUL', '=', 'b.id_judul')
            ->when($r->judul, fn ($q) => $q->where('e.ID_JUDUL', $r->judul))
            ->orderBy('b.JUDUL')->orderBy('e.id_eksemplar')
            ->get(['e.id_eksemplar as id', 'e.NO_EKSEMPLAR as no', 'e.LOKASI_RAK as rak',
                   'e.KONDISI as kondisi', 'e.STATUS_EKSEMPLAR as status',
                   'b.id_judul', 'b.JUDUL as judul']);

        return view('eksemplar.index', ['data' => $data, 'judulDipilih' => $r->judul]);
    }

    public function create(Request $r)
    {
        return view('eksemplar.create', [
            'judul' => DB::table('judul_buku')->orderBy('JUDUL')->get(['id_judul', 'JUDUL']),
            'dipilih' => $r->query('judul'),
        ]);
    }

    public function store(Request $r)
    {
        $d = $r->validate([
            'id_judul' => 'required|exists:judul_buku,id_judul',
            'jumlah' => 'required|integer|min:1|max:50',
            'lokasi_rak' => 'nullable|max:20',
            'kondisi' => 'required|in:baik,rusak ringan',
        ]);

        // Rak kosong -> pakai rak eksemplar lain dari judul yang sama (jika ada)
        $rak = $d['lokasi_rak'] ?? DB::table('eksemplar')->where('ID_JUDUL', $d['id_judul'])->value('LOKASI_RAK');

        // Format ID mengikuti data yang ada (EKS001, EKS002, ...)
        $contoh = DB::table('eksemplar')->orderByDesc('id_eksemplar')->value('id_eksemplar');
        $prefix = 'EKS';
        $pad = 3;
        if ($contoh && preg_match('/^([A-Za-z]+)(\d+)$/', $contoh, $m)) {
            $prefix = $m[1];
            $pad = strlen($m[2]);
        }

        $idBaru = [];
        DB::beginTransaction();
        try {
            $noAwal = (int) DB::table('eksemplar')->where('ID_JUDUL', $d['id_judul'])
                ->selectRaw('MAX(CAST("NO_EKSEMPLAR" AS INTEGER)) AS m')->value('m');

            for ($i = 1; $i <= $d['jumlah']; $i++) {
                $id = Helper::next('eksemplar', 'id_eksemplar', $prefix, $pad);
                DB::table('eksemplar')->insert([
                    'id_eksemplar' => $id,
                    'ID_JUDUL' => $d['id_judul'],
                    'NO_EKSEMPLAR' => $noAwal + $i,
                    'LOKASI_RAK' => $rak,
                    'KONDISI' => $d['kondisi'],
                    'STATUS_EKSEMPLAR' => 'tersedia',
                ]);
                $idBaru[] = $id;
            }
            DB::commit();
        } catch (QueryException $e) {
            DB::rollBack();

            return back()->withInput()->withErrors(['eksemplar' => Helper::pesan($e)]);
        }

        return redirect()->route('eksemplar.index', ['judul' => $d['id_judul']])
            ->with('ok', count($idBaru) . ' eksemplar berhasil ditambahkan (' . implode(', ', $idBaru) . ').');
    }
}
