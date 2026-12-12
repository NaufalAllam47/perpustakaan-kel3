@extends('layouts.app')
@section('title', 'Form Judul Buku')
@section('content')
@php $b = $buku ?? null; @endphp
<div class="head"><h1>{{ $b ? 'Ubah' : 'Tambah' }} Judul Buku</h1></div>
<form class="card" method="post" action="{{ $b ? route('buku.update', $b->id_judul) : route('buku.store') }}" style="display:grid;gap:16px;max-width:640px">
  @csrf @if ($b) @method('PUT') @endif
  <div><label for="judul">Judul</label><input id="judul" name="judul" value="{{ old('judul', $b->JUDUL ?? '') }}" required></div>
  <div><label for="isbn">ISBN</label><input id="isbn" name="isbn" value="{{ old('isbn', $b->ISBN ?? '') }}" required></div>
  <div><label for="id_penerbit">Penerbit</label><select id="id_penerbit" name="id_penerbit" required>
    @foreach ($penerbit as $p)<option value="{{ $p->id_penerbit }}" @selected(old('id_penerbit', $b->ID_PENERBIT ?? '') == $p->id_penerbit)>{{ $p->NAMA_PENERBIT }}</option>@endforeach</select></div>
  <div><label for="id_kategori">Kategori</label><select id="id_kategori" name="id_kategori" required>
    @foreach ($kategori as $k)<option value="{{ $k->id_kategori }}" @selected(old('id_kategori', $b->ID_KATEGORI ?? '') == $k->id_kategori)>{{ $k->NAMA_KATEGORI }}</option>@endforeach</select></div>
  <div><label for="tahun_terbit">Tahun terbit</label><input id="tahun_terbit" name="tahun_terbit" type="number" value="{{ old('tahun_terbit', $b->TAHUN_TERBIT ?? '') }}"></div>
  <div><button class="btn">Simpan</button> <a class="btn btn-sec" href="{{ route('buku.index') }}">Batal</a></div>
</form>
@endsection
