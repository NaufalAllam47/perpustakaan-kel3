<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Perpustakaan Kampus')</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
<style>
:root{--ink:#12233D;--mut:#5A6B82;--line:#DCE4EE;--bg:#F4F7FB;--teal:#0E7C86;--tealD:#0A6B74;--amber:#E9A23B;--red:#B4421A}
*{box-sizing:border-box}
body{margin:0;font-family:Inter,sans-serif;color:var(--ink);background:var(--bg)}
a{color:var(--tealD)}
h1,h2{font-family:'Space Grotesk',sans-serif;margin:0}
.top{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;padding:14px 32px;background:#fff;border-bottom:1px solid var(--line)}
.brand{display:flex;align-items:center;gap:10px;font-family:'Space Grotesk',sans-serif;font-weight:700;font-size:20px;color:var(--ink);text-decoration:none}
nav{display:flex;gap:6px;flex-wrap:wrap}
nav a{padding:9px 14px;border-radius:8px;text-decoration:none;font-weight:500;font-size:15px;color:var(--ink)}
nav a.on{background:var(--teal);color:#fff}
.wrap{max-width:1184px;margin:0 auto;padding:32px}
.head{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:20px}
.card{background:#fff;border:1px solid var(--line);border-radius:14px;padding:20px}
.btn{display:inline-flex;align-items:center;justify-content:center;min-height:44px;padding:0 20px;border:2px solid var(--teal);border-radius:10px;background:var(--teal);color:#fff;font:600 15px/1.2 Inter,sans-serif;text-decoration:none;cursor:pointer;white-space:nowrap;vertical-align:middle}
.btn-sec{background:#fff;color:var(--tealD)}
.btn-red{background:#fff;color:var(--red);border:1px solid var(--red);padding:0 14px}
table{width:100%;border-collapse:collapse;background:#fff;border:1px solid var(--line);border-radius:14px;overflow:hidden;font-size:14px}
th{background:#EAF0F7;text-align:left;padding:12px 14px;font-weight:600}
td{padding:11px 14px;border-top:1px solid var(--line);vertical-align:middle}
.tbl{overflow-x:auto}
.alert{padding:14px 18px;border-radius:12px;margin-bottom:18px;font-size:15px}
.ok{background:#E6F4EA;border:1px solid #1F7A3A;color:#135C2A}
.err{background:#FCE9E4;border:1px solid var(--red);color:#8C2F10}
label{display:block;font-size:14px;font-weight:600;margin-bottom:6px}
input,select{width:100%;min-height:44px;padding:0 12px;border:1px solid #9AA9BD;border-radius:8px;font:15px Inter,sans-serif;background:#fff}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:16px}
.badge{display:inline-block;padding:3px 10px;border-radius:99px;font-size:12px;font-weight:600}
.b-ok{background:#E6F4EA;color:#135C2A}.b-warn{background:#FFF1D6;color:#7A4B00}.b-bad{background:#FCE9E4;color:#8C2F10}
.cover{display:inline-flex;align-items:center;justify-content:center;width:44px;height:58px;border-radius:5px;color:#fff;font:700 15px 'Space Grotesk',sans-serif}
.stat b{display:block;font:700 36px 'Space Grotesk',sans-serif}
form.inline{display:inline-flex;gap:6px;align-items:center;vertical-align:middle}
.actions{display:flex;gap:12px;flex-wrap:wrap;align-items:center}
form.inline input,form.inline select{width:auto;min-height:44px}
</style>
</head>
<body>
<header class="top">
  <a class="brand" href="{{ route('beranda') }}">
    <svg width="34" height="34" viewBox="0 0 36 36" aria-hidden="true"><rect width="36" height="36" rx="9" fill="#0E7C86"/><rect x="8" y="9" width="6" height="18" rx="1" fill="#fff"/><rect x="16" y="12" width="6" height="15" rx="1" fill="#E9A23B"/><rect x="24" y="8" width="5" height="19" rx="1" fill="#fff"/></svg>
    Perpustakaan Kampus
  </a>
  <nav>
    <a href="{{ route('beranda') }}" class="{{ request()->routeIs('beranda') ? 'on' : '' }}">Beranda</a>
    <a href="{{ route('buku.index') }}" class="{{ request()->routeIs('buku.*') ? 'on' : '' }}">Katalog</a>
    <a href="{{ route('eksemplar.index') }}" class="{{ request()->routeIs('eksemplar.*') ? 'on' : '' }}">Eksemplar</a>
    <a href="{{ route('anggota.index') }}" class="{{ request()->routeIs('anggota.*') ? 'on' : '' }}">Anggota</a>
    <a href="{{ route('peminjaman.index') }}" class="{{ request()->routeIs('peminjaman.*') ? 'on' : '' }}">Peminjaman</a>
    <a href="{{ route('denda.index') }}" class="{{ request()->routeIs('denda.*') ? 'on' : '' }}">Denda</a>
    <a href="{{ route('log.index') }}" class="{{ request()->routeIs('log.*') ? 'on' : '' }}">Log</a>
  </nav>
</header>
<main class="wrap">
  @if (session('ok'))<div class="alert ok">{{ session('ok') }}</div>@endif
  @if ($errors->any())<div class="alert err">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
  @yield('content')
</main>
</body>
</html>
