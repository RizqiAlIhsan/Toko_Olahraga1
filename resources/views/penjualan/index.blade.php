@extends('layouts.master')
@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Halaman Penjualan</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="/">Home</a></li>
                        <li class="breadcrumb-item active">Penjualan</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <!-- Alert Messages -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <!-- Info Keranjang -->
            <div class="row mb-3">
                <div class="col-12">
                    <div class="info-box">
                        <span class="info-box-icon bg-info elevation-1"><i class="fas fa-shopping-cart"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Keranjang Belanja</span>
                            <span class="info-box-number">
                                {{ $cartCount }} item - Rp{{ number_format($cartTotal, 0, ',', '.') }}
                                @if($cartCount > 0)
                                    <a href="{{ route('penjualan.cart') }}" class="btn btn-sm btn-primary ml-2">
                                        Lihat Keranjang <i class="fas fa-arrow-right"></i>
                                    </a>
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Daftar Produk -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-box mr-2"></i>Daftar Produk</h3>
                </div>
                <div class="card-body">
                    @if($barangs->count() > 0)
                        <div class="row">
                            @foreach($barangs as $barang)
                                <div class="col-md-3 col-sm-6 mb-4">
                                    <div class="card h-100">
                                        @if($barang->gambar)
                                            <img src="{{ asset('storage/'.$barang->gambar) }}" 
                                                 class="card-img-top" 
                                                 alt="{{ $barang->nama }}"
                                                 style="height: 200px; object-fit: cover;">
                                        @else
                                            <div class="bg-secondary text-center d-flex align-items-center justify-content-center" style="height: 200px;">
                                                <i class="fas fa-image fa-3x text-white"></i>
                                            </div>
                                        @endif
                                        <div class="card-body d-flex flex-column">
                                            <h5 class="card-title">{{ $barang->nama }}</h5>
                                            <p class="text-muted small mb-2">
                                                <i class="fas fa-tag"></i> {{ $barang->kategori ?? 'Tanpa Kategori' }}
                                            </p>
                                            <p class="card-text flex-grow-1">
                                                <small>{{ \Illuminate\Support\Str::limit($barang->deskripsi ?? 'Tidak ada deskripsi', 60) }}</small>
                                            </p>
                                            <div class="mt-auto">
                                                <p class="text-primary font-weight-bold mb-2">
                                                    <i class="fas fa-money-bill-wave"></i> 
                                                    Rp{{ number_format($barang->harga, 0, ',', '.') }}
                                                </p>
                                                <p class="small mb-3">
                                                    <i class="fas fa-box"></i> Stok: <span class="badge badge-{{ $barang->stok > 10 ? 'success' : ($barang->stok > 0 ? 'warning' : 'danger') }}">{{ $barang->stok }}</span>
                                                </p>
                                                <form action="{{ route('penjualan.addToCart', $barang->id) }}" method="POST">
                                                    @csrf
                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text">Qty</span>
                                                        </div>
                                                        <input type="number" name="jumlah" class="form-control" value="1" min="1" max="{{ $barang->stok }}" required>
                                                    </div>
                                                    <button type="submit" class="btn btn-primary btn-sm btn-block" {{ $barang->stok < 1 ? 'disabled' : '' }}>
                                                        <i class="fas fa-cart-plus"></i> Tambah ke Keranjang
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="mt-4">
                            {{ $barangs->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Tidak ada produk tersedia</h5>
                            <p class="text-muted">Produk akan muncul di sini setelah ditambahkan</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

