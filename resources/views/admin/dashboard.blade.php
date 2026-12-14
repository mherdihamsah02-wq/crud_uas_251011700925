@extends('layouts.admin')
@section('title', 'Dashboard')
@section('eyebrow', now()->translatedFormat('l, d F Y'))
@section('heading', 'Ringkasan arsip')
@section('actions')
  <a href="{{ route('fashion.create') }}" class="btn-k btn-k-accent btn-k-sm"><i class="bi bi-plus-lg"></i> Tambah item</a>
@endsection

@section('content')
<div class="kpis">
  <div class="kpi dark"><i class="bi bi-bag-heart"></i><span>Total item</span><b>{{ $total }}</b></div>
  <div class="kpi"><i class="bi bi-tag"></i><span>Brand</span><b>{{ $jumlahBrand }}</b></div>
  <div class="kpi hot"><i class="bi bi-palette"></i><span>Warna</span><b>{{ $jumlahWarna }}</b></div>
</div>

<div class="dash-grid">
  <div class="panel">
    <div class="panel-h"><h2>Sebaran kategori</h2></div>
    <div class="bars">
      @forelse($perKategori as $nama => $jml)
        <div class="brow"><span>{{ $nama }}</span><div class="bar"><i data-w="{{ $total ? round($jml / $total * 100) : 0 }}"></i></div><b>{{ $jml }}</b></div>
      @empty
        <p class="text-secondary mb-0">Belum ada data.</p>
      @endforelse
    </div>
  </div>
  <div class="panel">
    <div class="panel-h"><h2>Terbaru ditambahkan</h2><a href="{{ route('fashion.index') }}" class="btn-k btn-k-line btn-k-sm">Semua</a></div>
    <div class="mini">
      @forelse($terbaru as $i)
        <a href="{{ route('fashion.show', $i) }}"><img src="{{ $i->gambar_url }}" alt=""><div><b>{{ $i->nama_item }}</b><small>{{ $i->brand }} · {{ $i->ukuran }} · {{ $i->warna }}</small></div></a>
      @empty
        <p class="text-secondary mb-0">Belum ada data.</p>
      @endforelse
    </div>
  </div>
</div>
@endsection
