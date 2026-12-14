<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Kurasi — Arsip Koleksi Fashion')</title>
  <meta name="description" content="Kurasi: arsip koleksi fashion yang dikurasi dengan sengaja — atasan, bawahan, outerwear, dress, sepatu, dan aksesori.">
  <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">
  <link rel="icon" href="{{ asset('favicon.ico') }}?v=2" sizes="any">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300..700;1,9..144,300..700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="{{ asset('css/kurasi.css') }}" rel="stylesheet">
  <script>document.documentElement.classList.add('js')</script>
</head>
<body class="@yield('bodyclass')">
<header class="site-header">
  <div class="wrap bar">
    <a href="{{ route('home') }}" class="wordmark">Kurasi<sup>®</sup></a>
    <nav class="nav-k">
      <a href="{{ route('home') }}#koleksi">Koleksi</a>
      <a href="{{ route('home') }}#brand">Brand</a>
      <a href="{{ route('home') }}#tentang">Tentang</a>
    </nav>
    @auth
      <a href="{{ route('dashboard') }}" class="btn-k btn-k-ink btn-k-sm">Dashboard <i class="bi bi-arrow-up-right go"></i></a>
    @else
      <a href="{{ route('login') }}" class="btn-k btn-k-line btn-k-sm">Masuk Admin <i class="bi bi-arrow-up-right go"></i></a>
    @endauth
  </div>
</header>

@yield('content')

<footer class="site-footer" id="tentang">
  <div class="wrap">
    <span class="eyebrow" style="color:#A8A294">Tentang Kurasi</span>
    <h4 class="mt-4">Sebuah arsip kecil untuk gaya yang layak diingat — dipilih satu per satu, <em class="ital">bukan</em> ditumpuk.</h4>
    <div class="foot-meta">
      <span>© {{ date('Y') }} Kurasi · Proyek UAS Rekayasa Web</span>
      <span><b>{{ config('kurasi.pemilik.nama') }}</b> · {{ config('kurasi.pemilik.nim') }} · {{ config('kurasi.pemilik.kelas') }} · Universitas Pamulang</span>
    </div>
  </div>
  <div class="wrap"><div class="big" aria-hidden="true">Kurasi</div></div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/site.js') }}"></script>
</body>
</html>
