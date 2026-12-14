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
  <title>Masuk — Kurasi</title>
</head>
<body class="adm">
<div class="login">
  <aside class="vis">
    <a href="{{ route('home') }}" class="wordmark" style="color:var(--bone)">Kurasi<sup>®</sup></a>
    <blockquote>Gaya bukan soal punya <em class="ital">banyak</em>, tapi tahu apa yang layak disimpan.</blockquote>
    <div class="stack">
      @foreach(\App\Models\Fashion::inRandomOrder()->limit(2)->get() as $f)
        <div><img src="{{ $f->gambar_url }}" alt=""></div>
      @endforeach
    </div>
  </aside>
  <main class="form">
    <div class="box">
      <span class="eyebrow">Area admin</span>
      <h1>Selamat <em class="ital">datang.</em></h1>
      <p class="text-secondary mb-4">Masuk untuk mengelola arsip koleksi fashion.</p>

      @if($errors->any())
        <div class="alert-k"><i class="bi bi-exclamation-circle"></i> {{ $errors->first() }}</div>
      @endif

      <form method="POST" action="{{ route('login.attempt') }}" novalidate>
        @csrf
        <div class="fld">
          <label for="username">Username</label>
          <input id="username" name="username" class="in @error('username') bad @enderror" value="{{ old('username') }}" autocomplete="username" autofocus required>
        </div>
        <div class="fld">
          <label for="pw">Password</label>
          <div class="pw">
            <input id="pw" type="password" name="password" class="in @error('password') bad @enderror" autocomplete="current-password" required>
            <button type="button" id="togglePw" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button>
          </div>
          @error('password')<div class="err"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>@enderror
        </div>
        <label class="d-flex align-items-center gap-2 mb-4" style="font-size:.88rem"><input type="checkbox" name="ingat" class="form-check-input mt-0"> Ingat saya</label>
        <button class="btn-k btn-k-ink w-100 justify-content-center py-3" type="submit">Masuk <i class="bi bi-arrow-right"></i></button>
      </form>
      <a href="{{ route('home') }}" class="d-inline-block mt-4" style="font-size:.85rem;font-weight:700"><i class="bi bi-arrow-left"></i> Kembali ke situs</a>
    </div>
  </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/admin.js') }}"></script>
</body>
</html>
