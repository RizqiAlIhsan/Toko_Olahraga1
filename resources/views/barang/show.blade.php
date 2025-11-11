@extends('layouts.master')

@section('content')
  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Detail Barang</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
              <li class="breadcrumb-item"><a href="{{ route('barangs.index') }}">Barang</a></li>
              <li class="breadcrumb-item active">Detail</li>
            </ol>
          </div>
        </div>
      </div>
    </section>

    <section class="content">
      <div class="container-fluid">
        <div class="card">
          <div class="card-body">
            <div class="row">
              <div class="col-md-4">
                @if ($barang->gambar)
                  <img src="{{ asset('storage/'.$barang->gambar) }}" alt="{{ $barang->nama }}" class="img-fluid rounded">
                @else
                  <div class="text-muted">Tidak ada gambar</div>
                @endif
              </div>
              <div class="col-md-8">
                <h3>{{ $barang->nama }}</h3>
                <p class="text-muted mb-1">Kategori: {{ $barang->kategori ?? '-' }}</p>
                <p class="text-muted mb-1">Harga: Rp{{ number_format($barang->harga, 0, ',', '.') }}</p>
                <p class="text-muted mb-3">Stok: {{ $barang->stok }}</p>
                <p>{{ $barang->deskripsi }}</p>
              </div>
            </div>
          </div>
          <div class="card-footer">
            <a href="{{ route('barangs.edit', $barang) }}" class="btn btn-warning">Edit</a>
            <a href="{{ route('barangs.index') }}" class="btn btn-secondary">Kembali</a>
          </div>
        </div>
      </div>
    </section>
  </div>
@endsection


