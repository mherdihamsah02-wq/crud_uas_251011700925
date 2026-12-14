@extends('layouts.admin')
@section('title', $fashion->nama_item)
@section('eyebrow', $fashion->kode)
@section('heading', 'Detail item')
@section('actions')
  <a href="{{ route('fashion.index') }}" class="btn-k btn-k-line btn-k-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
  <a href="{{ route('fashion.edit', $fashion) }}" class="btn-k btn-k-ink btn-k-sm"><i class="bi bi-pencil"></i> Edit</a>
@endsection
@section('content')
<div class="dshow">
  <img src="{{ $fashion->gambar_url }}" alt="{{ $fashion->nama_item }}">
  <div class="panel">
    <h2 class="serif" style="font-weight:400;font-size:2.4rem;letter-spacing:-.04em">{{ $fashion->nama_item }}</h2>
    <p class="text-secondary">{{ $fashion->deskripsi ?: 'Belum ada deskripsi.' }}</p>
    <dl class="spec" style="margin-bottom:0">
      <div><dt>ID Fashion</dt><dd>{{ $fashion->kode }}</dd></div>
      <div><dt>Brand</dt><dd>{{ $fashion->brand }}</dd></div>
      <div><dt>Kategori</dt><dd>{{ $fashion->kategori }}</dd></div>
      <div><dt>Ukuran</dt><dd>{{ $fashion->ukuran }}</dd></div>
      <div><dt>Warna</dt><dd><i class="sw" style="background:{{ $fashion->kode_warna }}"></i>{{ $fashion->warna }} · {{ $fashion->kode_warna }}</dd></div>
      <div><dt>Dibuat</dt><dd>{{ $fashion->created_at?->translatedFormat('d F Y, H:i') }}</dd></div>
    </dl>
  </div>
</div>
@endsection
