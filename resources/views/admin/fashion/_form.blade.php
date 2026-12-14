@php $f = $fashion ?? null; @endphp
<form method="POST" action="{{ $action }}" enctype="multipart/form-data" novalidate>
  @csrf
  @if($f) @method('PUT') @endif
  <div class="form-grid">
    <div class="panel">
      <div class="fld mb-0">
        <label>Gambar @unless($f)<em>*</em>@endunless</label>
        <div class="drop {{ $f?->gambar ? 'has' : '' }}">
          <input type="file" name="gambar" accept=".jpg,.jpeg,.png">
          <img src="{{ $f?->gambar ? $f->gambar_url : '' }}" alt="">
          <div class="hint"><i class="bi bi-cloud-arrow-up"></i><b>Klik atau seret gambar</b><br>JPG / PNG, maks. 2 MB</div>
        </div>
        @error('gambar')<div class="err"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>@enderror
        @if($f)<div class="help">Kosongkan jika tidak ingin mengganti gambar.</div>@endif
      </div>
    </div>

    <div class="panel">
      <div class="fld">
        <label for="nama_item">Nama item <em>*</em></label>
        <input id="nama_item" name="nama_item" class="in @error('nama_item') bad @enderror" value="{{ old('nama_item', $f?->nama_item) }}" placeholder="mis. Kaos Oversize Heavy Cotton">
        @error('nama_item')<div class="err"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>@enderror
      </div>
      <div class="two">
        <div class="fld">
          <label for="brand">Brand <em>*</em></label>
          <input id="brand" name="brand" class="in @error('brand') bad @enderror" value="{{ old('brand', $f?->brand) }}" placeholder="mis. Insurgent">
          @error('brand')<div class="err"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>@enderror
        </div>
        <div class="fld">
          <label for="kategori">Kategori <em>*</em></label>
          <select id="kategori" name="kategori" class="in @error('kategori') bad @enderror">
            @foreach($kategori as $k)<option value="{{ $k }}" @selected(old('kategori', $f?->kategori) === $k)>{{ $k }}</option>@endforeach
          </select>
          @error('kategori')<div class="err"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>@enderror
        </div>
      </div>
      <div class="two">
        <div class="fld">
          <label for="ukuran">Ukuran <em>*</em></label>
          <input id="ukuran" name="ukuran" class="in @error('ukuran') bad @enderror" value="{{ old('ukuran', $f?->ukuran) }}" placeholder="S / M / L / 42">
          @error('ukuran')<div class="err"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>@enderror
        </div>
        <div class="fld">
          <label for="warna">Warna <em>*</em></label>
          <input id="warna" name="warna" class="in @error('warna') bad @enderror" value="{{ old('warna', $f?->warna) }}" placeholder="mis. Hijau Zaitun">
          @error('warna')<div class="err"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>@enderror
        </div>
      </div>
      <div class="fld">
        <label for="kode_warna">Kode warna <em>*</em></label>
        <div class="colorrow">
          <input id="kode_warna" name="kode_warna" class="in @error('kode_warna') bad @enderror" value="{{ old('kode_warna', $f?->kode_warna ?? '#15130F') }}" maxlength="7">
          <input type="color" id="pick" value="{{ old('kode_warna', $f?->kode_warna ?? '#15130F') }}">
        </div>
        @error('kode_warna')<div class="err"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>@enderror
      </div>
      <div class="fld">
        <label for="deskripsi">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" rows="4" class="in @error('deskripsi') bad @enderror" placeholder="Ceritakan bahan, potongan, atau kesan item ini…">{{ old('deskripsi', $f?->deskripsi) }}</textarea>
        @error('deskripsi')<div class="err"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>@enderror
      </div>
      <div class="form-foot">
        <a href="{{ route('fashion.index') }}" class="btn-k btn-k-line">Batal</a>
        <button class="btn-k btn-k-ink" type="submit"><i class="bi bi-check2"></i> {{ $f ? 'Simpan perubahan' : 'Simpan item' }}</button>
      </div>
    </div>
  </div>
</form>
