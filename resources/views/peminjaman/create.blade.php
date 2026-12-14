@extends('layouts.app')
@section('title', 'Catat Peminjaman')
@section('content')
<style>
  .eks-list{display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:8px;max-height:300px;overflow-y:auto;padding:4px}
  .eks-item{display:flex;align-items:center;gap:10px;margin:0;padding:8px 12px;min-height:44px;border:1px solid var(--line);border-radius:8px;font-size:14px;font-weight:400;line-height:1.3;cursor:pointer}
  .eks-item input{width:18px;min-height:18px;height:18px;flex:none;padding:0}
  .eks-item small{display:block;color:var(--mut)}
  .eks-item:has(input:checked){border-color:var(--teal);background:#EAF6F7}
  .eks-tools{display:flex;gap:12px;align-items:center;flex-wrap:wrap;margin-bottom:10px}
  .eks-tools input{max-width:320px}
</style>
<div class="head"><h1>Peminjaman beberapa buku</h1></div>
<p style="color:var(--mut);margin-top:-8px">Satu transaksi: jika total pinjaman aktif melebihi batas anggota, seluruh pencatatan dibatalkan (ROLLBACK).</p>
<form class="card" method="post" action="{{ route('peminjaman.store') }}" style="display:grid;gap:16px;max-width:1000px">
  @csrf
  <div class="grid">
    <div><label for="id_anggota">Anggota</label><select id="id_anggota" name="id_anggota" required>
      @foreach ($anggota as $a)<option value="{{ $a->id_anggota }}" @selected(old('id_anggota') == $a->id_anggota)>{{ $a->id_anggota }} - {{ $a->NAMA_ANGGOTA }}</option>@endforeach</select></div>
    <div><label for="id_petugas">Petugas</label><select id="id_petugas" name="id_petugas" required>
      @foreach ($petugas as $p)<option value="{{ $p->id_petugas }}" @selected(old('id_petugas') == $p->id_petugas)>{{ $p->NAMA_PETUGAS }}</option>@endforeach</select></div>
    <div><label for="tgl_pinjam">Tanggal pinjam</label><input id="tgl_pinjam" type="date" name="tgl_pinjam" min="{{ now()->toDateString() }}" value="{{ old('tgl_pinjam', now()->toDateString()) }}" required></div>
  </div>

  <fieldset style="border:1px solid var(--line);border-radius:10px;padding:14px;margin:0;min-width:0">
    <legend style="font-weight:600;padding:0 6px">Pilih eksemplar yang tersedia</legend>
    <div class="eks-tools">
      <input id="cari-eks" type="search" placeholder="Cari judul atau ID eksemplar...">
      <span style="color:var(--mut);font-size:14px"><b id="jml-dipilih">0</b> dipilih</span>
    </div>
    <div class="eks-list" id="eks-list">
      @foreach ($eksemplar as $e)
      <label class="eks-item" data-teks="{{ strtolower($e->id . ' ' . $e->judul) }}">
        <input type="checkbox" name="eksemplar[]" value="{{ $e->id }}" @checked(in_array($e->id, old('eksemplar', [])))>
        <span>{{ $e->judul }}<small>{{ $e->id }}</small></span>
      </label>
      @endforeach
    </div>
  </fieldset>

  <div><button class="btn">Simpan peminjaman</button> <a class="btn btn-sec" href="{{ route('peminjaman.index') }}">Batal</a></div>
</form>
<script>
  const daftar = document.getElementById('eks-list');
  const jumlah = document.getElementById('jml-dipilih');
  const hitung = () => jumlah.textContent = daftar.querySelectorAll('input:checked').length;
  daftar.addEventListener('change', hitung);
  document.getElementById('cari-eks').addEventListener('input', e => {
    const q = e.target.value.toLowerCase().trim();
    daftar.querySelectorAll('.eks-item').forEach(el => el.style.display = el.dataset.teks.includes(q) ? '' : 'none');
  });
  hitung();
</script>
@endsection