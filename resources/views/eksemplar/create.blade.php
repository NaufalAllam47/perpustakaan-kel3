@extends('layouts.app')
@section('title', 'Tambah Eksemplar')
@section('content')
<div class="head"><h1>Tambah Eksemplar</h1></div>
<p style="color:var(--mut);margin-top:-8px">Tambahkan salinan fisik baru untuk judul buku yang sudah ada. Status awal: tersedia.</p>
<form class="card" method="post" action="{{ route('eksemplar.store') }}" style="display:grid;gap:16px;max-width:640px">
  @csrf
  <div><label for="id_judul">Judul buku</label><select id="id_judul" name="id_judul" required>
    @foreach ($judul as $j)<option value="{{ $j->id_judul }}" @selected(old('id_judul', $dipilih) == $j->id_judul)>{{ $j->id_judul }} - {{ $j->JUDUL }}</option>@endforeach</select></div>
  <div><label for="jumlah">Jumlah eksemplar</label><input id="jumlah" name="jumlah" type="number" min="1" max="50" value="{{ old('jumlah', 1) }}" required></div>
  <div class="grid">
    <div><label for="kondisi">Kondisi</label><select id="kondisi" name="kondisi" required>
      @foreach (['baik', 'rusak ringan'] as $k)<option value="{{ $k }}" @selected(old('kondisi', 'baik') == $k)>{{ ucfirst($k) }}</option>@endforeach</select></div>
    <div><label for="lokasi_rak">Lokasi rak</label><input id="lokasi_rak" name="lokasi_rak" maxlength="20" placeholder="mis. A-01 (kosong = ikut rak judul ini)" value="{{ old('lokasi_rak') }}"></div>
  </div>
  <div><button class="btn">Simpan</button> <a class="btn btn-sec" href="{{ route('eksemplar.index') }}">Batal</a></div>
</form>
@endsection
