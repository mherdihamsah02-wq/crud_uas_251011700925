@extends('layouts.public')

@section('bodyclass', 'home')

@section('content')
@php
  $marq = $brands->keys();
  $pool = $items->values();
  $cols = collect([0,1,2])->map(function ($c) use ($pool) {
      $col = $pool->filter(fn ($x, $k) => $k % 3 === $c)->values();
      if ($col->isEmpty()) { $col = $pool; }
      while ($col->count() > 0 && $col->count() < 3) { $col = $col->concat($col)->values(); }
      return $col;
  })->filter(fn ($c) => $c->count() > 0);
@endphp

<section class="hero">
  <div class="reel" aria-hidden="true">
    @foreach($cols as $col)
      <div class="col"><div class="track">
        @foreach([1,2] as $r) @foreach($col as $h)
          <a href="{{ route('koleksi.show', $h) }}" tabindex="-1"><img src="{{ $h->gambar_url }}" alt="" loading="eager"></a>
        @endforeach @endforeach
      </div></div>
    @endforeach
  </div>

  <div class="wrap">
    <span class="eyebrow reveal">Arsip koleksi fashion · Edisi {{ date('Y') }}</span>
    <h1 class="reveal" style="--d:.08s">Arsip gaya, <em>dikurasi</em> dengan sengaja.</h1>
    <p class="lead reveal" style="--d:.16s">Setiap potong di sini dicatat lengkap: ukuran, warna, dan brand-nya. Jelajahi koleksi, saring sesuai kategori, lalu temukan yang paling cocok denganmu.</p>
    <div class="hero-cta reveal" style="--d:.24s">
      <a href="#koleksi" class="btn-k btn-k-ink">Jelajahi koleksi <i class="bi bi-arrow-down"></i></a>
      <a href="#brand" class="btn-k btn-k-line">Lihat brand</a>
    </div>
  </div>

  <div class="wrap">
    <div class="hero-stats reveal" style="--d:.3s">
      <div><b>{{ $items->count() }}</b><span>Item terarsip</span></div>
      <div><b>{{ $brands->count() }}</b><span>Brand</span></div>
      <div><b>{{ $jumlahWarna }}</b><span>Warna</span></div>
      <div class="scrollcue">Scroll <i class="bi bi-arrow-down"></i></div>
    </div>
  </div>
</section>

@if($marq->count())
<div class="marquee" aria-hidden="true">
  <div class="track">
    @foreach([1,2] as $r) @foreach($marq as $b)<span>{{ $b }}</span>@endforeach @endforeach
  </div>
</div>
@endif

<section class="section" id="koleksi">
  <div class="wrap">
    <div class="sec-head">
      <div class="reveal"><span class="eyebrow">Katalog</span><h2>Koleksi<sup><span id="count">{{ $items->count() }}</span></sup></h2></div>
    </div>
    <div class="tools reveal">
      <div class="chips">
        <button class="chip on" data-kat="all">Semua</button>
        @foreach($kategori as $k)<button class="chip" data-kat="{{ $k }}">{{ $k }}</button>@endforeach
      </div>
      <label class="search"><i class="bi bi-search"></i><input id="q" type="search" placeholder="Cari nama, brand, warna…"></label>
    </div>

    <div class="grid-f">
      @foreach($items as $i)
        <a href="{{ route('koleksi.show', $i) }}" class="cf reveal" style="--d:{{ ($loop->index % 4) * .07 }}s"
           data-kategori="{{ $i->kategori }}" data-cari="{{ strtolower($i->nama_item.' '.$i->brand.' '.$i->warna.' '.$i->kategori) }}">
          <figure>
            <img src="{{ $i->gambar_url }}" alt="{{ $i->nama_item }}" loading="lazy">
            <span class="kode">{{ $i->kode }}</span>
            <span class="dot" style="background:{{ $i->kode_warna }}"></span>
            <span class="view">Lihat detail <i class="bi bi-arrow-up-right"></i></span>
          </figure>
          <div class="info">
            <div class="brand">{{ $i->brand }}</div>
            <h3>{{ $i->nama_item }}</h3>
            <div class="meta"><span class="sz">{{ $i->ukuran }}</span><span>{{ $i->warna }}</span></div>
          </div>
        </a>
      @endforeach
    </div>
    <div class="empty"><b>Belum ketemu.</b>Coba kata kunci atau kategori lain.</div>
  </div>
</section>

<section class="section forest" id="brand">
  <div class="wrap">
    <div class="sec-head"><div class="reveal"><span class="eyebrow">Daftar brand</span><h2>Dalam <em class="ital">arsip</em> ini</h2></div></div>
    <div class="brand-list">
      @foreach($brands as $nama => $jml)
        <div class="brand-row reveal" data-brand="{{ $nama }}"><h3>{{ $nama }}</h3><small>{{ $jml }} item ↗</small></div>
      @endforeach
    </div>
  </div>
</section>
@endsection
