@extends('layouts.app')
@section('title', 'Katalog Buku')
@section('content')
<div class="head"><h1>Katalog Buku</h1><a class="btn" href="{{ route('buku.create') }}">Tambah judul</a></div>
<div class="tbl"><table>
  <tr><th></th><th>ID</th><th>Judul</th><th>Kategori</th><th>Penerbit</th><th>Tahun</th><th>Tersedia</th><th>Aksi</th></tr>
  @foreach ($data as $b)
  <tr>
    <td><span class="cover" style="background:hsl({{ crc32($b->id) % 360 }} 45% 38%)">{{ strtoupper(substr($b->judul, 0, 2)) }}</span></td>
    <td>{{ $b->id }}</td><td><b>{{ $b->judul }}</b><br><small style="color:var(--mut)">{{ $b->isbn }}</small></td>
    <td>{{ $b->kategori }}</td><td>{{ $b->penerbit }}</td><td>{{ $b->tahun }}</td>
    <td><span class="badge {{ $b->tersedia > 0 ? 'b-ok' : 'b-bad' }}">{{ $b->tersedia }} eksemplar</span></td>
    <td style="white-space:nowrap">
      <a class="btn btn-sec" style="padding:0 14px" href="{{ route('eksemplar.create', ['judul' => $b->id]) }}">+ Eksemplar</a>
      <a class="btn btn-sec" style="padding:0 14px" href="{{ route('buku.edit', $b->id) }}">Ubah</a>
      <form class="inline" method="post" action="{{ route('buku.destroy', $b->id) }}" onsubmit="return confirm('Hapus judul ini?')">@csrf @method('DELETE')<button class="btn btn-red">Hapus</button></form>
    </td>
  </tr>
  @endforeach
</table></div>
@endsection
