@extends('layouts.app')
@section('title', 'Log Aktivitas')
@section('content')
<div class="head"><h1>Log Aktivitas</h1></div>
<p style="color:var(--mut);margin-top:-8px">100 aktivitas terakhir, dicatat otomatis oleh trigger log di database.</p>
<div class="tbl"><table>
  <tr><th>#</th><th>Tabel</th><th>Aktivitas</th><th>ID data</th><th>Waktu</th><th>User</th></tr>
  @foreach ($log as $l)
  <tr><td>{{ $l->id_log }}</td><td>{{ $l->nama_tabel }}</td>
    <td><span class="badge {{ $l->jenis_aktivitas == 'INSERT' ? 'b-ok' : ($l->jenis_aktivitas == 'UPDATE' ? 'b-warn' : 'b-bad') }}">{{ $l->jenis_aktivitas }}</span></td>
    <td>{{ $l->id_data }}</td><td>{{ $l->waktu }}</td><td>{{ $l->user_pelaku }}</td></tr>
  @endforeach
</table></div>
@endsection
