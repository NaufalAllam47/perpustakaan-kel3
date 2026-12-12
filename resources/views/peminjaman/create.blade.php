@extends('layouts.app')
@section('title', 'Catat Peminjaman')
@section('content')
<div class="head"><h1>Peminjaman beberapa buku</h1></div>
<p style="color:var(--mut);margin-top:-8px">Satu transaksi: jika total pinjaman aktif melebihi batas anggota, seluruh pencatatan dibatalkan (ROLLBACK).</p>
<form class="card" method="post" action="{{ route('peminjaman.store') }}" style="display:grid;gap:16px;max-width:760px">
  @csrf
  <div class="grid">
    <div><label for="id_anggota">Anggota</label><select id="id_anggota" name="id_anggota" required>
      @foreach ($anggota as $a)<option value="{{ $a->id_anggota }}" @selected(old('id_anggota') == $a->id_anggota)>{{ $a->id_anggota }} - {{ $a->NAMA_ANGGOTA }}</option>@endforeach</select></div>
    <div><label for="id_petugas">Petugas</label><select id="id_petugas" name="id_petugas" required>
      @foreach ($petugas as $p)<option value="{{ $p->id_petugas }}" @selected(old('id_petugas') == $p->id_petugas)>{{ $p->NAMA_PETUGAS }}</option>@endforeach</select></div>
    <div><label for="tgl_pinjam">Tanggal pinjam</label><input id="tgl_pinjam" type="date" name="tgl_pinjam" min="{{ now()->toDateString() }}" value="{{ old('tgl_pinjam', now()->toDateString()) }}" required></div>
  </div>
  <fieldset style="border:1px solid var(--line);border-radius:10px;padding:14px">
    <legend style="font-weight:600;padding:0 6px">Pilih eksemplar yang tersedia</legend>
    <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(280px,1fr))">
      @foreach ($eksemplar as $e)
      <label style="display:flex;gap:10px;align-items:center;font-weight:400;margin:0;min-height:44px">
        <input type="checkbox" name="eksemplar[]" value="{{ $e->id }}" style="width:20px;min-height:20px" @checked(in_array($e->id, old('eksemplar', [])))>
        {{ $e->id }} · {{ $e->judul }}
      </label>
      @endforeach
    </div>
  </fieldset>
  <div><button class="btn">Simpan peminjaman</button> <a class="btn btn-sec" href="{{ route('peminjaman.index') }}">Batal</a></div>
</form>
@endsection
