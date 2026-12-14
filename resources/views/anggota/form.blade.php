@extends('layouts.app')
@section('title', 'Form Anggota')
@section('content')
@php $a = $anggota ?? null; @endphp
<div class="head"><h1>{{ $a ? 'Ubah' : 'Tambah' }} Anggota</h1></div>
<form class="card" method="post" action="{{ $a ? route('anggota.update', $a->id_anggota) : route('anggota.store') }}" style="display:grid;gap:16px;max-width:640px">
  @csrf @if ($a) @method('PUT') @endif
  <div><label for="nama">Nama lengkap</label><input id="nama" name="nama" value="{{ old('nama', $a->NAMA_ANGGOTA ?? '') }}" required></div>
  <div><label for="no_induk">No. induk (NIM/NIP)</label><input id="no_induk" name="no_induk" value="{{ old('no_induk', $a->NO_INDUK ?? '') }}" required></div>
  <div><label for="id_jenis">Jenis anggota</label><select id="id_jenis" name="id_jenis" required>
    @foreach ($jenis as $j)<option value="{{ $j->id_jenis }}" @selected(old('id_jenis', $a->ID_JENIS ?? '') == $j->id_jenis)>{{ $j->NAMA_JENIS }} (batas {{ $j->BATAS_PINJAM }} buku)</option>@endforeach</select></div>
  <div><label for="alamat">Alamat</label><input id="alamat" name="alamat" value="{{ old('alamat', $a->ALAMAT ?? '') }}"></div>
  <div><label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email', $a->EMAIL ?? '') }}"></div>
  <div><label for="tgl_daftar">Tanggal daftar</label><input id="tgl_daftar" name="tgl_daftar" type="date"
         value="{{ old('tgl_daftar', $a->TGL_DAFTAR ?? now()->toDateString()) }}"
         @if (! $a) min="{{ now()->toDateString() }}" max="{{ now()->toDateString() }}" @endif required></div>
  <div><button class="btn">Simpan</button> <a class="btn btn-sec" href="{{ route('anggota.index') }}">Batal</a></div>
</form>
@endsection
