@extends('layouts.app')
@section('title', 'Anggota')
@section('content')
<div class="head"><h1>Anggota</h1><a class="btn" href="{{ route('anggota.create') }}">Tambah anggota</a></div>
<div class="tbl"><table>
  <tr><th>ID</th><th>Nama</th><th>No. induk</th><th>Jenis</th><th>Terdaftar</th><th>Denda belum lunas</th><th>Aksi</th></tr>
  @foreach ($data as $a)
  <tr>
    <td>{{ $a->id }}</td><td><b>{{ $a->nama }}</b></td><td>{{ $a->no_induk }}</td><td>{{ $a->jenis }}</td><td>{{ $a->tgl_daftar }}</td>
    <td><span class="badge {{ $a->denda > 0 ? 'b-bad' : 'b-ok' }}">{{ \App\Support\Helper::rupiah($a->denda) }}</span></td>
    <td style="white-space:nowrap">
      <a class="btn btn-sec" style="padding:0 14px" href="{{ route('anggota.riwayat', $a->id) }}">Riwayat</a>
      <a class="btn btn-sec" style="padding:0 14px" href="{{ route('anggota.edit', $a->id) }}">Ubah</a>
      <form class="inline" method="post" action="{{ route('anggota.destroy', $a->id) }}" onsubmit="return confirm('Hapus anggota ini?')">@csrf @method('DELETE')<button class="btn btn-red">Hapus</button></form>
    </td>
  </tr>
  @endforeach
</table></div>
@endsection
