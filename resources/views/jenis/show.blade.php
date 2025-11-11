@extends('layouts.master')

@section('content')
  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Jenis: {{ $kategori }}</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
              <li class="breadcrumb-item"><a href="{{ route('jenis.index') }}">Jenis</a></li>
              <li class="breadcrumb-item active">{{ $kategori }}</li>
            </ol>
          </div>
        </div>
      </div>
    </section>

    <section class="content">
      <div class="container-fluid">
        <div class="card">
          <div class="card-body">
            <div class="row mb-3 align-items-center">
              <div class="col-md-6 mb-2 mb-md-0">
                <a href="{{ route('jenis.index') }}" class="btn btn-light" title="Kembali ke daftar jenis"><i class="fas fa-chevron-left mr-1"></i> Semua Jenis</a>
              </div>
              <div class="col-md-6">
                <form method="GET" class="input-group" action="">
                  <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari dalam kategori ini...">
                  <div class="input-group-append">
                    <button class="btn btn-outline-secondary" type="submit"><i class="fas fa-search mr-1"></i> Cari</button>
                  </div>
                </form>
              </div>
            </div>

            <div class="row" id="produkGrid">
              @foreach ($barangs as $barang)
                <div class="col-sm-6 col-md-4 col-lg-3 mb-3">
                  <div class="card h-100 product-hover">
                    <div class="card-img-top d-flex align-items-center justify-content-center bg-light" style="height:160px; overflow:hidden;">
                      @if ($barang->gambar)
                        <img src="{{ asset('storage/'.$barang->gambar) }}" alt="{{ $barang->nama }}" style="max-height:100%; max-width:100%; object-fit:cover;">
                      @else
                        <i class="far fa-image text-muted" style="font-size:42px;" aria-hidden="true"></i>
                      @endif
                    </div>
                    <div class="card-body d-flex flex-column">
                      <h6 class="card-title mb-1" title="{{ $barang->nama }}">{{ Str::limit($barang->nama, 50) }}</h6>
                      <div class="d-flex justify-content-between align-items-center text-muted mb-2" style="font-size:13px;">
                        <span>Stok: {{ $barang->stok }}</span>
                        <span class="badge badge-light">{{ $kategori }}</span>
                      </div>
                      <div class="mt-auto font-weight-bold text-primary">Rp {{ number_format($barang->harga, 0, ',', '.') }}</div>
                    </div>
                    <div class="card-footer bg-white">
                      <a href="{{ route('barangs.show', $barang) }}" class="btn btn-sm btn-outline-primary btn-block" title="Lihat detail">Detail</a>
                    </div>
                  </div>
                </div>
              @endforeach
            </div>

            <div class="mt-3">
              {{ $barangs->links() }}
            </div>

            @if ($barangs->total() === 0)
              <div class="text-center text-muted py-5">
                <i class="far fa-box-open d-block mb-2" style="font-size:28px;"></i>
                Tidak ada produk dalam kategori ini.
              </div>
            @endif
          </div>
        </div>
      </div>
    </section>
  </div>

  <style>
    .product-hover { transition: transform .15s ease, box-shadow .15s ease; }
    .product-hover:hover { transform: translateY(-2px); box-shadow: 0 .5rem 1rem rgba(0,0,0,.15) !important; }
  </style>
@endsection


