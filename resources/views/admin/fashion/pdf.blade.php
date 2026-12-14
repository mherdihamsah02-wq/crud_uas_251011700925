<!DOCTYPE html>
<html lang="id">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<title>Laporan Koleksi Fashion</title>
<style>
  @page { margin: 34px 38px; }
  body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #15130F; }
  .head { border-bottom: 2px solid #15130F; padding-bottom: 10px; margin-bottom: 14px; }
  .head h1 { font-size: 22px; margin: 0 0 3px; letter-spacing: -.5px; }
  .head p { margin: 0; color: #6b655a; font-size: 9px; }
  .brand { color: #E2492B; font-weight: bold; }
  table { width: 100%; border-collapse: collapse; }
  th { background: #15130F; color: #EFEBE3; text-align: left; padding: 7px 6px; font-size: 8px; letter-spacing: 1px; text-transform: uppercase; }
  td { padding: 6px; border-bottom: 1px solid #d9d3c5; vertical-align: middle; }
  tr:nth-child(even) td { background: #f7f4ee; }
  .sw { display: inline-block; width: 9px; height: 9px; border: 1px solid #999; margin-right: 4px; }
  .foot { margin-top: 16px; font-size: 8.5px; color: #6b655a; }
  img { width: 30px; height: 38px; }
</style>
</head>
<body>
  <div class="head">
    <h1>Laporan Koleksi Fashion <span class="brand">— Kurasi</span></h1>
    <p>Dicetak pada {{ now()->translatedFormat('d F Y, H:i') }} WIB · Total {{ $items->count() }} item</p>
  </div>
  <table>
    <thead><tr><th>No</th><th>ID</th><th>Gambar</th><th>Nama Item</th><th>Kategori</th><th>Ukuran</th><th>Warna</th><th>Brand</th></tr></thead>
    <tbody>
    @forelse($items as $i)
      <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $i->kode }}</td>
        <td>@if($i->gambar_raster)<img src="{{ $i->gambar_raster }}">@else — @endif</td>
        <td><b>{{ $i->nama_item }}</b></td>
        <td>{{ $i->kategori }}</td>
        <td>{{ $i->ukuran }}</td>
        <td><span class="sw" style="background:{{ $i->kode_warna }}"></span>{{ $i->warna }}</td>
        <td>{{ $i->brand }}</td>
      </tr>
    @empty
      <tr><td colspan="8" style="text-align:center">Belum ada data.</td></tr>
    @endforelse
    </tbody>
  </table>
  <div class="foot">Disusun oleh {{ config('kurasi.pemilik.nama') }} · NIM {{ config('kurasi.pemilik.nim') }} · {{ config('kurasi.pemilik.kelas') }} · UAS Rekayasa Web, Universitas Pamulang</div>
</body>
</html>
