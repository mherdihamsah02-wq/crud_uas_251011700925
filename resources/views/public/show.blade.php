@extends('layouts.public')
@section('title', $fashion->nama_item.' — Kurasi')

@section('content')
<section class="detail">
  <div class="wrap">
    <a href="{{ route('home') }}#koleksi" class="back"><i class="bi bi-arrow-left"></i> Kembali ke koleksi</a>
    <div class="detail-grid">
      <figure class="reveal"><img src="{{ $fashion->gambar_url }}" alt="{{ $fashion->nama_item }}"></figure>
      <div class="reveal" style="--d:.1s">
        <span class="eyebrow">{{ $fashion->kode }} · {{ $fashion->kategori }}</span>
        <h1>{{ $fashion->nama_item }}</h1>
        <p class="desc">{{ $fashion->deskripsi ?: 'Belum ada deskripsi untuk item ini.' }}</p>
        <dl class="spec">
          <div><dt>Brand</dt><dd>{{ $fashion->brand }}</dd></div>
          <div><dt>Ukuran</dt><dd>{{ $fashion->ukuran }}</dd></div>
          <div><dt>Warna</dt><dd><i class="sw" style="background:{{ $fashion->kode_warna }}"></i>{{ $fashion->warna }}</dd></div>
          <div><dt>Kategori</dt><dd>{{ $fashion->kategori }}</dd></div>
          <div><dt>Diarsipkan</dt><dd>{{ $fashion->created_at?->translatedFormat('d F Y') }}</dd></div>
        </dl>
        <a href="{{ route('home') }}#koleksi" class="btn-k btn-k-ink">Jelajahi lainnya <i class="bi bi-arrow-up-right go"></i></a>
      </div>
    </div>
  </div>
</section>

@if($serupa->count())
<section class="section">
  <div class="wrap">
    <div class="sec-head"><div class="reveal"><span class="eyebrow">Mungkin kamu suka</span><h2>Item <em class="ital">serupa</em></h2></div></div>
    <div class="grid-f">
      @foreach($serupa as $i)
        <a href="{{ route('koleksi.show', $i) }}" class="cf reveal">
          <figure><img src="{{ $i->gambar_url }}" alt="{{ $i->nama_item }}" loading="lazy"><span class="kode">{{ $i->kode }}</span><span class="dot" style="background:{{ $i->kode_warna }}"></span><span class="view">Lihat detail <i class="bi bi-arrow-up-right"></i></span></figure>
          <div class="info"><div class="brand">{{ $i->brand }}</div><h3>{{ $i->nama_item }}</h3><div class="meta"><span class="sz">{{ $i->ukuran }}</span><span>{{ $i->warna }}</span></div></div>
        </a>
      @endforeach
    </div>
  </div>
</section>
@endif
@endsection
