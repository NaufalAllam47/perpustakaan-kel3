@extends('layouts.app')
@section('content')
<section style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:28px;margin-bottom:28px">
  <div style="flex:1 1 420px">
    <h1 style="font-size:46px;line-height:1.1">Kelola peminjaman buku dengan rapi</h1>
    <p style="font-size:18px;line-height:1.55;color:#3B4C63">Cari buku, catat peminjaman beberapa eksemplar sekaligus, dan pantau denda anggota dalam satu tempat.</p>
  
    <div class="btns" style="display:flex;flex-wrap:wrap;align-items:center;gap:12px;margin-top:24px">
      <a class="btn" href="{{ route('buku.index') }}">Lihat katalog</a>
      <a class="btn btn-sec" href="{{ route('peminjaman.create') }}">Catat peminjaman</a>
    </div>  
    </div>
  <svg viewBox="0 0 440 300" style="flex:1 1 320px;max-width:420px" role="img" aria-label="Ilustrasi rak buku"><rect x="20" y="238" width="400" height="14" rx="4" fill="#12233D"/><rect x="20" y="150" width="400" height="12" rx="4" fill="#12233D"/><rect x="40" y="58" width="30" height="92" rx="3" fill="#0E7C86"/><rect x="74" y="78" width="26" height="72" rx="3" fill="#E9A23B"/><rect x="104" y="50" width="34" height="100" rx="3" fill="#3B6FB6"/><rect x="142" y="88" width="24" height="62" rx="3" fill="#C8501E"/><rect x="190" y="66" width="30" height="84" rx="3" fill="#7A3E8E"/><rect x="224" y="46" width="28" height="104" rx="3" fill="#2F8F5B"/><rect x="300" y="70" width="34" height="80" rx="3" fill="#0E7C86"/><rect x="338" y="96" width="26" height="54" rx="3" fill="#E9A23B"/><rect x="50" y="160" width="34" height="78" rx="3" fill="#3B6FB6"/><rect x="88" y="176" width="28" height="62" rx="3" fill="#C8501E"/><rect x="140" y="164" width="32" height="74" rx="3" fill="#2F8F5B"/><rect x="176" y="184" width="26" height="54" rx="3" fill="#7A3E8E"/><rect x="262" y="162" width="36" height="76" rx="3" fill="#E9A23B"/><rect x="302" y="172" width="30" height="66" rx="3" fill="#0E7C86"/></svg>
</section>
<section class="grid" style="margin-bottom:32px">
  <div class="card stat"><b style="color:#0A6B74">{{ $stat['anggota'] }}</b>Anggota terdaftar</div>
  <div class="card stat"><b style="color:#3B6FB6">{{ $stat['judul'] }}</b>Judul buku</div>
  <div class="card stat"><b style="color:#7A3E8E">{{ $stat['eksemplar'] }}</b>Eksemplar</div>
  <div class="card stat"><b style="color:#B4421A">{{ $stat['denda'] }}</b>Denda belum lunas</div>
</section>
<h2 style="font-size:26px;margin-bottom:16px">Katalog terbaru</h2>
<div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(320px,1fr))">
  @foreach ($katalog as $b)
  <div class="card" style="display:flex;gap:14px;align-items:center">
    <span class="cover" style="width:56px;height:74px;background:hsl({{ crc32($b->id) % 360 }} 45% 38%)">{{ strtoupper(substr($b->judul, 0, 2)) }}</span>
    <div>
      <div style="font-size:12px;color:var(--mut)">{{ $b->id }} · {{ $b->kategori }}</div>
      <div style="font:600 17px 'Space Grotesk',sans-serif">{{ $b->judul }}</div>
      <div style="font-size:13px;font-weight:600;color:var(--tealD)">{{ $b->tersedia }} eksemplar tersedia</div>
    </div>
  </div>
  @endforeach
</div>
@endsection
