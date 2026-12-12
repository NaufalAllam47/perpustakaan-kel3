@extends('layouts.app')
@section('title', 'Riwayat Anggota')
@section('content')
<div class="head"><h1>Riwayat: {{ $anggota->NAMA_ANGGOTA }}</h1><a class="btn btn-sec" href="{{ route('anggota.index') }}">Kembali</a></div>
<div class="card" style="margin-bottom:20px">
  <b>Status kuota pinjam</b> <small style="color:var(--mut)">(procedure sp_cek_kuota_pinjam)</small><br>
  @if (isset($kuota['BUKU_DIPINJAM']))
    {{ $kuota['BUKU_DIPINJAM'] }} dari {{ $kuota['BATAS_PINJAM'] }} buku sedang dipinjam: <b>{{ $kuota['STATUS_PINJAM'] }}</b>
  @else
    {{ $kuota['STATUS_PINJAM'] ?? '-' }}
  @endif
</div>
<p style="color:var(--mut)">Riwayat peminjaman (procedure sp_riwayat_anggota)</p>
<div class="tbl"><table>
  <tr><th>Peminjaman</th><th>Buku</th><th>Tgl pinjam</th><th>Batas kembali</th><th>Tgl kembali</th></tr>
  @forelse ($riwayat as $r)
  <tr><td>{{ $r->id_peminjaman }}</td><td>{{ $r->JUDUL }}</td><td>{{ $r->TGL_PINJAM }}</td><td>{{ $r->TGL_BATAS_KEMBALI }}</td><td>{{ $r->TGL_KEMBALI ?? 'Belum kembali' }}</td></tr>
  @empty
  <tr><td colspan="5">Belum ada riwayat peminjaman.</td></tr>
  @endforelse
</table></div>
@endsection
