<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class BerandaController extends Controller
{
    public function index()
    {
        $stat = [
            'anggota' => DB::table('anggota')->count(),
            'judul' => DB::table('judul_buku')->count(),
            'eksemplar' => DB::table('eksemplar')->count(),
            'denda' => DB::table('denda')->where('STATUS_BAYAR', 'belum')->count(),
        ];

        // View + Function (BAB V dan VI)
        $katalog = DB::select(
            "SELECT v.id_judul AS id, v.JUDUL AS judul, v.NAMA_KATEGORI AS kategori,
                    fn_eksemplar_tersedia(v.id_judul) AS tersedia
             FROM vw_katalog_buku v ORDER BY v.id_judul LIMIT 6"
        );

        return view('beranda', compact('stat', 'katalog'));
    }
}
