@extends('layouts.app')
@section('title', 'Denda')
@section('content')
<div class="head"><h1>Denda</h1></div>
<div class="card" style="margin-bottom:20px">
  <b>Denda belum lunas per anggota</b> <small style="color:var(--mut)">(function fn_denda_belum_lunas)</small>
  @forelse ($tunggakan as $t)
    <div style="display:flex;justify-content:space-between;padding:6px 0">{{ $t->nama }}<b>{{ \App\Support\Helper::rupiah($t->total) }}</b></div>
  @empty
    <div>Tidak ada tunggakan denda.</div>
  @endforelse
</div>
<div class="tbl"><table>
  <tr><th>Denda</th><th>Anggota</th><th>Detail</th><th>Hari</th><th>Total</th><th>Hitung ulang<br><small>fn_hitung_denda</small></th><th>Status</th><th>Aksi</th></tr>
  @foreach ($denda as $d)
  <tr>
    <td>{{ $d->id_denda }}</td><td>{{ $d->anggota }}</td><td>{{ $d->id_detail }}</td><td>{{ $d->hari }}</td>
    <td>{{ \App\Support\Helper::rupiah($d->total) }}</td><td>{{ \App\Support\Helper::rupiah($d->hitung) }}</td>
    <td><span class="badge {{ $d->status == 'lunas' ? 'b-ok' : 'b-bad' }}">{{ $d->status }}</span></td>
    <td>
      @if ($d->status != 'lunas')
      <form class="inline" method="post" action="{{ route('denda.bayar', $d->id_denda) }}">@csrf
        <select name="id_petugas" aria-label="Petugas">@foreach ($petugas as $p)<option value="{{ $p->id_petugas }}">{{ $p->NAMA_PETUGAS }}</option>@endforeach</select>
        <button class="btn">Bayar</button></form>
      @endif
    </td>
  </tr>
  @endforeach
</table></div>
@endsection
