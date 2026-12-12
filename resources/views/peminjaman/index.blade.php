@extends('layouts.app')
@section('title', 'Peminjaman')
@section('content')
<div class="head"><h1>Peminjaman</h1><a class="btn" href="{{ route('peminjaman.create') }}">Catat peminjaman</a></div>
<div class="tbl"><table>
  <tr><th>Peminjaman</th><th>Anggota</th><th>Buku</th><th>Pinjam</th><th>Batas</th><th>Status</th><th>Pengembalian</th></tr>
  @foreach ($data as $d)
  <tr>
    <td>{{ $d->id_peminjaman }}<br><small style="color:var(--mut)">{{ $d->id_detail }}</small></td>
    <td>{{ $d->anggota }}</td><td>{{ $d->judul }}<br><small style="color:var(--mut)">{{ $d->id_eksemplar }}</small></td>
    <td>{{ $d->tgl_pinjam }}</td><td>{{ $d->batas }}</td>
    <td><span class="badge {{ $d->status == 'Tepat waktu' ? 'b-ok' : ($d->status == 'Terlambat' ? 'b-bad' : 'b-warn') }}">{{ $d->status }}</span></td>
    <td>
      @if ($d->kembali)
        {{ $d->kembali }}
      @else
        <form class="inline" method="post" action="{{ route('peminjaman.kembali', $d->id_detail) }}">@csrf
          <input type="date" name="tgl_kembali" value="{{ now()->toDateString() }}" aria-label="Tanggal kembali"><button class="btn">Kembalikan</button></form>
      @endif
    </td>
  </tr>
  @endforeach
</table></div>
@endsection
