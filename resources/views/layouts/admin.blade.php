<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">
  <link rel="icon" href="{{ asset('favicon.ico') }}?v=2" sizes="any">
  <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300..700;1,9..144,300..700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="{{ asset('css/kurasi.css') }}" rel="stylesheet">
  <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
  <link href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.min.css" rel="stylesheet">
  <title>@yield('title', 'Dashboard') — Kurasi Admin</title>
</head>
<body class="adm">
<div class="shell">
  <aside class="side">
    <a href="{{ route('dashboard') }}" class="wordmark">Kurasi<sup>®</sup></a>
    <div class="sub">Ruang kurator</div>
    <nav>
      <small>Menu</small>
      <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'on' : '' }}"><i class="bi bi-grid-1x2"></i> Dashboard</a>
      <a href="{{ route('fashion.index') }}" class="{{ request()->routeIs('fashion.*') ? 'on' : '' }}"><i class="bi bi-bag-heart"></i> Koleksi Fashion</a>
      <small>Pintasan</small>
      <a href="{{ route('fashion.create') }}"><i class="bi bi-plus-circle"></i> Tambah item</a>
      <a href="{{ route('fashion.pdf') }}"><i class="bi bi-file-earmark-pdf"></i> Export PDF</a>
      <a href="{{ route('home') }}" target="_blank"><i class="bi bi-box-arrow-up-right"></i> Lihat situs</a>
    </nav>
    <div class="me">
      <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
      <div><b>{{ auth()->user()->name }}</b><span>{{ '@'.auth()->user()->username }}</span></div>
      <form method="POST" action="{{ route('logout') }}">@csrf<button title="Keluar" aria-label="Keluar"><i class="bi bi-power"></i></button></form>
    </div>
  </aside>

  <main class="main">
    <div class="top">
      <div>
        <span class="eyebrow">@yield('eyebrow', 'Admin')</span>
        <h1>@yield('heading')</h1>
      </div>
      <div class="d-flex gap-2 align-items-center">
        @yield('actions')
        <button class="burger" aria-label="Menu"><i class="bi bi-list fs-4"></i></button>
      </div>
    </div>
    @yield('content')
  </main>
</div>

@if(session('success'))
  <div class="toast-k"><i class="bi bi-check-circle-fill"></i><span>{{ session('success') }}</span></div>
@endif

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
<script src="{{ asset('js/admin.js') }}"></script>
@stack('scripts')
</body>
</html>
