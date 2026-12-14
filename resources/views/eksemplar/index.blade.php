@extends('layouts.app')
@section('title', 'Eksemplar Buku')
@section('content')
<div class="head"><h1>Eksemplar Buku</h1><a class="btn" href="{{ route('eksemplar.create', ['judul' => $judulDipilih]) }}">Tambah eksemplar</a></div>
<div class="tbl"><table>
  <tr><th>ID Eksemplar</th><th>Judul</th><th>No.</th><th>Rak</th><th>Kondisi</th><th>Status</th></tr>
  @forelse ($data as $e)
  <tr>
    <td>{{ $e->id }}</td><td><b>{{ $e->judul }}</b><br><small style="color:var(--mut)">{{ $e->id_judul }}</small></td>
    <td>{{ $e->no }}</td><td>{{ $e->rak }}</td><td>{{ $e->kondisi }}</td>
    <td><span class="badge {{ $e->status === 'tersedia' ? 'b-ok' : 'b-warn' }}">{{ $e->status }}</span></td>
  </tr>
  @empty
  <tr><td colspan="6">Belum ada eksemplar.</td></tr>
  @endforelse
</table></div>
@endsection
