@extends('layouts.master')
@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Keranjang Belanja</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="/">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('penjualan.index') }}">Penjualan</a></li>
                        <li class="breadcrumb-item active">Keranjang</li>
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

            @if(count($cart) > 0)
                <div class="row">
                    <!-- Daftar Item Keranjang -->
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h3 class="card-title">Item di Keranjang</h3>
                                <form action="{{ route('penjualan.clearCart') }}" method="POST" onsubmit="confirmDelete(event, 'Apakah Anda yakin ingin menghapus semua item dari keranjang?'); return false;" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i> Kosongkan Keranjang
                                    </button>
                                </form>
                            </div>
                            <div class="card-body p-0">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th style="width: 10px">#</th>
                                            <th>Produk</th>
                                            <th>Harga Satuan</th>
                                            <th style="width: 150px">Jumlah</th>
                                            <th>Subtotal</th>
                                            <th style="width: 50px">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($cart as $item)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>
                                                    <strong>{{ $item['nama'] }}</strong>
                                                </td>
                                                <td>Rp{{ number_format($item['harga_satuan'], 0, ',', '.') }}</td>
                                                <td>
                                                    <form action="{{ route('penjualan.updateCart', $item['id']) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        <div class="input-group input-group-sm">
                                                            <input type="number" name="jumlah" class="form-control" value="{{ $item['jumlah'] }}" min="1" max="{{ $item['stok'] }}" required>
                                                            <div class="input-group-append">
                                                                <button type="submit" class="btn btn-info">
                                                                    <i class="fas fa-sync"></i>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </form>
                                                    <small class="text-muted">Stok: {{ $item['stok'] }}</small>
                                                </td>
                                                <td><strong>Rp{{ number_format($item['subtotal'], 0, ',', '.') }}</strong></td>
                                                <td>
                                                    <form action="{{ route('penjualan.removeFromCart', $item['id']) }}" method="POST" onsubmit="confirmDelete(event, 'Apakah Anda yakin ingin menghapus produk ini dari keranjang?'); return false;" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-danger">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Ringkasan Pembayaran -->
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fas fa-calculator mr-2"></i>Ringkasan Pembayaran</h3>
                            </div>
                            <div class="card-body">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Subtotal:</span>
                                    <strong>Rp{{ number_format($cartTotal, 0, ',', '.') }}</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Total Item:</span>
                                    <strong>{{ array_sum(array_column($cart, 'jumlah')) }} item</strong>
                                </div>
                                <hr>
                                <form action="{{ route('penjualan.checkout') }}" method="POST">
                                    @csrf
                                    <div class="form-group">
                                        <label for="kode_diskon">Kode Diskon</label>
                                        <div class="input-group">
                                            <input type="text" name="kode_diskon" id="kode_diskon" class="form-control" placeholder="Masukkan kode (contoh: AuraBelanja11.11)">
                                            <div class="input-group-append">
                                                <span class="input-group-text"><i class="fas fa-percent"></i></span>
                                            </div>
                                        </div>
                                        <small class="text-muted">Gunakan kode <strong>AuraBelanja11.11</strong> untuk diskon 30%</small>
                                    </div>
                                    <div class="d-flex justify-content-between mb-3">
                                        <h5>Total Pembayaran:</h5>
                                        <h4 class="text-primary">Rp{{ number_format($cartTotal, 0, ',', '.') }}</h4>
                                    </div>
                                    <div class="form-group">
                                        <label for="total_bayar">Total Bayar</label>
                                        <input type="number" name="total_bayar" id="total_bayar" class="form-control" 
                                               value="{{ $cartTotal }}" min="{{ $cartTotal }}" required>
                                        <small class="text-muted">Minimal: Rp{{ number_format($cartTotal, 0, ',', '.') }}</small>
                                    </div>
                                    <div id="kembalian" class="alert alert-info" style="display: none;">
                                        <strong>Kembalian: <span id="kembalian-amount">Rp0</span></strong>
                                    </div>
                                    <button type="submit" class="btn btn-success btn-lg btn-block">
                                        <i class="fas fa-check-circle"></i> Checkout & Bayar
                                    </button>
                                </form>
                                <a href="{{ route('penjualan.index') }}" class="btn btn-secondary btn-block mt-2">
                                    <i class="fas fa-arrow-left"></i> Lanjutkan Belanja
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Keranjang Kosong</h5>
                        <p class="text-muted">Tambahkan produk ke keranjang terlebih dahulu</p>
                        <a href="{{ route('penjualan.index') }}" class="btn btn-primary">
                            <i class="fas fa-shopping-bag"></i> Mulai Belanja
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const totalBayarInput = document.getElementById('total_bayar');
    const kembalianDiv = document.getElementById('kembalian');
    const kembalianAmount = document.getElementById('kembalian-amount');
    const totalHarga = {{ $cartTotal }};

    totalBayarInput.addEventListener('input', function() {
        const bayar = parseInt(this.value) || 0;
        const kembalian = bayar - totalHarga;

        if (kembalian >= 0) {
            kembalianDiv.style.display = 'block';
            kembalianAmount.textContent = 'Rp' + kembalian.toLocaleString('id-ID');
            kembalianDiv.className = 'alert alert-success';
        } else {
            kembalianDiv.style.display = 'none';
        }
    });
});
</script>
@endsection

