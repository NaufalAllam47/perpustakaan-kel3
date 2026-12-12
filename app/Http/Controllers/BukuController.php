<?php

namespace App\Http\Controllers;

use App\Models\JudulBuku;
use App\Support\Helper;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class BukuController extends Controller
{
    private function aturan(?string $id = null): array
    {
        return [
            'id_penerbit' => 'required|exists:penerbit,id_penerbit',
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'isbn' => ['required', 'max:20', Rule::unique('judul_buku', 'ISBN')->ignore($id, 'id_judul')],
            'judul' => 'required|max:200',
            'tahun_terbit' => 'nullable|integer|between:1900,2100',
        ];
    }

    private function kolom(array $d): array
    {
        return [
            'ID_PENERBIT' => $d['id_penerbit'], 'ID_KATEGORI' => $d['id_kategori'], 'ISBN' => $d['isbn'],
            'JUDUL' => $d['judul'], 'TAHUN_TERBIT' => $d['tahun_terbit'] ?? null,
        ];
    }

    private function pilihan(): array
    {
        return ['penerbit' => DB::table('penerbit')->get(), 'kategori' => DB::table('kategori')->get()];
    }

    public function index()
    {
        // View vw_katalog_buku + Function fn_eksemplar_tersedia
        $data = DB::select(
            "SELECT v.id_judul AS id, v.JUDUL AS judul, v.ISBN AS isbn, v.TAHUN_TERBIT AS tahun,
                    v.NAMA_PENERBIT AS penerbit, v.NAMA_KATEGORI AS kategori,
                    fn_eksemplar_tersedia(v.id_judul) AS tersedia
             FROM vw_katalog_buku v ORDER BY v.id_judul"
        );

        return view('buku.index', compact('data'));
    }

    public function create()
    {
        return view('buku.form', $this->pilihan());
    }

    public function store(Request $r)
    {
        $d = $r->validate($this->aturan());
        $id = Helper::next('judul_buku', 'id_judul', 'JDL');
        JudulBuku::create(['id_judul' => $id] + $this->kolom($d));

        return redirect()->route('buku.index')->with('ok', "Judul buku $id berhasil ditambahkan.");
    }

    public function edit(string $buku)
    {
        return view('buku.form', ['buku' => JudulBuku::findOrFail($buku)] + $this->pilihan());
    }

    public function update(Request $r, string $buku)
    {
        $d = $r->validate($this->aturan($buku));
        JudulBuku::findOrFail($buku)->update($this->kolom($d));

        return redirect()->route('buku.index')->with('ok', "Judul buku $buku berhasil diubah.");
    }

    public function destroy(string $buku)
    {
        try {
            JudulBuku::findOrFail($buku)->delete();
        } catch (QueryException $e) {
            return back()->withErrors(['hapus' => "Judul $buku tidak dapat dihapus karena masih memiliki eksemplar, reservasi, atau data pengarang."]);
        }

        return redirect()->route('buku.index')->with('ok', "Judul buku $buku berhasil dihapus.");
    }
}
