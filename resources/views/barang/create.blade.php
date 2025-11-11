@extends('layouts.master')

@section('content')
  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Tambah Barang</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
              <li class="breadcrumb-item"><a href="{{ route('barangs.index') }}">Barang</a></li>
              <li class="breadcrumb-item active">Tambah</li>
            </ol>
          </div>
        </div>
      </div>
    </section>

    <section class="content">
      <div class="container-fluid">
        <div class="card card-primary">
          <div class="card-header">
            <h3 class="card-title">Form Barang</h3>
          </div>
          <form action="{{ route('barangs.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card-body">
              <div class="form-group">
                <label>Nama</label>
                <input type="text" name="nama" value="{{ old('nama') }}" class="form-control @error('nama') is-invalid @enderror" placeholder="Nama barang" required>
                @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
              <div class="form-group">
                <label>Kategori</label>
                @if(isset($jenisList) && $jenisList->count())
                  <select name="kategori" class="form-control @error('kategori') is-invalid @enderror">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($jenisList as $namaJenis)
                      <option value="{{ $namaJenis }}" {{ old('kategori') === $namaJenis ? 'selected' : '' }}>{{ $namaJenis }}</option>
                    @endforeach
                  </select>
                  <small class="form-text text-muted">Daftar kategori berasal dari Kelola Jenis.</small>
                @else
                  <input type="text" name="kategori" value="{{ old('kategori') }}" class="form-control @error('kategori') is-invalid @enderror" placeholder="Kategori">
                  <small class="form-text text-muted">Belum ada Jenis. Tambahkan di menu Kelola Jenis.</small>
                @endif
                @error('kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
              <div class="form-group">
                <label>Harga</label>
                <input type="number" name="harga" value="{{ old('harga') }}" class="form-control @error('harga') is-invalid @enderror" placeholder="0" min="0" required>
                @error('harga')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
              <div class="form-group">
                <label>Stok</label>
                <input type="number" name="stok" value="{{ old('stok', 0) }}" class="form-control @error('stok') is-invalid @enderror" placeholder="0" min="0" required>
                @error('stok')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
              <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" rows="4" placeholder="Deskripsi">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
              <div class="form-group">
                <label>Gambar</label>
                <input type="file" name="gambar" id="gambarInput" class="form-control-file @error('gambar') is-invalid @enderror" accept="image/*">
                <div class="mt-2">
                  <img id="previewGambar" src="{{ asset('assets/img/default-150x150.png') }}" alt="Preview" style="height:100px;width:100px;object-fit:cover;border-radius:4px;border:1px solid #ddd;">
                </div>
                @error('gambar')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
              </div>
            </div>
            <div class="card-footer">
              <a href="{{ route('barangs.index') }}" class="btn btn-secondary">Batal</a>
              <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
          </form>
        </div>
      </div>
    </section>
  </div>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      var input = document.getElementById('gambarInput');
      var preview = document.getElementById('previewGambar');
      if (!input || !preview) return;

      input.addEventListener('change', function(e) {
        var file = e.target.files && e.target.files[0];
        if (!file) {
          preview.src = "{{ asset('assets/img/default-150x150.png') }}";
          return;
        }
        var objectUrl = URL.createObjectURL(file);
        preview.onload = function() {
          URL.revokeObjectURL(objectUrl);
        };
        preview.src = objectUrl;
      });
    });
  </script>
@endsection


