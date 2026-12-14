@extends('layouts.admin')
@section('title', 'Koleksi Fashion')
@section('eyebrow', 'Kelola data')
@section('heading', 'Koleksi Fashion')
@section('actions')
  <a href="{{ route('fashion.pdf') }}" class="btn-k btn-k-line btn-k-sm"><i class="bi bi-file-earmark-pdf"></i> Export PDF</a>
  <a href="{{ route('fashion.create') }}" class="btn-k btn-k-accent btn-k-sm"><i class="bi bi-plus-lg"></i> Tambah item</a>
@endsection

@section('content')
<div class="panel">
  <table id="tbl" class="display">
    <thead><tr><th>Gambar</th><th>ID</th><th>Nama item</th><th>Ukuran</th><th>Warna</th><th>Brand</th><th>Kategori</th><th>Aksi</th></tr></thead>
    <tbody>
    @foreach($items as $i)
      <tr>
        <td><img class="thumb" src="{{ $i->gambar_url }}" alt=""></td>
        <td data-order="{{ $i->id_fashion }}"><span class="kodechip">{{ $i->kode }}</span></td>
        <td class="cname"><b>{{ $i->nama_item }}</b></td>
        <td><span class="pill sz">{{ $i->ukuran }}</span></td>
        <td><i class="sw" style="background:{{ $i->kode_warna }}"></i>{{ $i->warna }}</td>
        <td>{{ $i->brand }}</td>
        <td><span class="pill">{{ $i->kategori }}</span></td>
        <td>
          <div class="act">
            <a class="ib" href="{{ route('fashion.show', $i) }}" title="Detail"><i class="bi bi-eye"></i></a>
            <a class="ib" href="{{ route('fashion.edit', $i) }}" title="Edit"><i class="bi bi-pencil"></i></a>
            <button class="ib del" type="button" title="Hapus" data-bs-toggle="modal" data-bs-target="#hapusModal"
                    data-nama="{{ $i->nama_item }}" data-url="{{ route('fashion.destroy', $i) }}"><i class="bi bi-trash3"></i></button>
          </div>
        </td>
      </tr>
    @endforeach
    </tbody>
  </table>
</div>

<div class="modal fade" id="hapusModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content k">
      <div class="modal-body p-4">
        <h5>Hapus item ini?</h5>
        <p class="text-secondary">“<b id="hapusNama"></b>” akan dihapus permanen beserta gambarnya.</p>
        <form id="hapusForm" method="POST" class="d-flex gap-2 justify-content-end mt-4">
          @csrf @method('DELETE')
          <button type="button" class="btn-k btn-k-line btn-k-sm" data-bs-dismiss="modal">Batal</button>
          <button class="btn-k btn-k-accent btn-k-sm"><i class="bi bi-trash3"></i> Ya, hapus</button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
