<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Support\Helper;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AnggotaController extends Controller
{
    private function aturan(?string $id = null): array
    {
        return [
            'id_jenis' => 'required|exists:jenis_anggota,id_jenis',
            'no_induk' => ['required', 'max:20', Rule::unique('anggota', 'NO_INDUK')->ignore($id, 'id_anggota')],
            'nama' => 'required|max:100',
            'alamat' => 'nullable|max:150',
            'email' => 'nullable|email|max:100',
            'tgl_daftar' => 'required|date|after_or_equal:today',
        ];
    }

    private function kolom(array $d): array
    {
        return [
            'ID_JENIS' => $d['id_jenis'], 'NO_INDUK' => $d['no_induk'], 'NAMA_ANGGOTA' => $d['nama'],
            'ALAMAT' => $d['alamat'] ?? null, 'EMAIL' => $d['email'] ?? null, 'TGL_DAFTAR' => $d['tgl_daftar'],
        ];
    }

    public function index()
    {
        // Function fn_denda_belum_lunas dipanggil langsung di SELECT
        $data = DB::select(
            'SELECT a.id_anggota AS id, a."NAMA_ANGGOTA" AS nama, a."NO_INDUK" AS no_induk,
                    j."NAMA_JENIS" AS jenis, a."TGL_DAFTAR" AS tgl_daftar,
                    fn_denda_belum_lunas(a.id_anggota) AS denda
             FROM anggota a JOIN jenis_anggota j ON a."ID_JENIS" = j.id_jenis
             ORDER BY a.id_anggota'
        );

        return view('anggota.index', compact('data'));
    }

    public function create()
    {
        return view('anggota.form', ['jenis' => DB::table('jenis_anggota')->get()]);
    }

    public function store(Request $r)
    {
        $d = $r->validate($this->aturan());
        $id = Helper::next('anggota', 'id_anggota', 'AGT');
        Anggota::create(['id_anggota' => $id] + $this->kolom($d));

        return redirect()->route('anggota.index')->with('ok', "Anggota $id berhasil ditambahkan.");
    }

    public function edit(string $anggota)
    {
        return view('anggota.form', [
            'anggota' => Anggota::findOrFail($anggota),
            'jenis' => DB::table('jenis_anggota')->get(),
        ]);
    }

    public function update(Request $r, string $anggota)
    {
        $d = $r->validate($this->aturan($anggota));
        Anggota::findOrFail($anggota)->update($this->kolom($d));

        return redirect()->route('anggota.index')->with('ok', "Anggota $anggota berhasil diubah.");
    }

    public function destroy(string $anggota)
    {
        try {
            Anggota::findOrFail($anggota)->delete();
        } catch (QueryException $e) {
            return back()->withErrors(['hapus' => "Anggota $anggota tidak dapat dihapus karena masih memiliki data peminjaman atau reservasi."]);
        }

        return redirect()->route('anggota.index')->with('ok', "Anggota $anggota berhasil dihapus.");
    }

    public function riwayat(string $id)
    {
        $anggota = Anggota::findOrFail($id);

        // Procedure dengan OUT-style hasil: sp_cek_kuota_pinjam (IF/ELSE)
        $pdo = DB::getPdo();
        $st = $pdo->prepare('SELECT * FROM sp_cek_kuota_pinjam(?)');
        $st->execute([$id]);
        $kuota = $st->fetch(\PDO::FETCH_ASSOC);
        $st->closeCursor();

        // Procedure dengan parameter IN: sp_riwayat_anggota
        $riwayat = DB::select('SELECT * FROM sp_riwayat_anggota(?)', [$id]);

        return view('anggota.riwayat', compact('anggota', 'kuota', 'riwayat'));
    }
}
