 @extends('layouts.master')
@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Struk Pembelian</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="/">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('penjualan.index') }}">Penjualan</a></li>
                        <li class="breadcrumb-item active">Struk</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <div class="row">
                <div class="col-md-8 offset-md-2">
                    <!-- Struk -->
                    <div class="card" id="struk">
                        <div class="card-body" style="max-width: 400px; margin: 0 auto; background: rgb(65, 65, 65);">
                            <!-- Header Struk -->
                            <div class="text-center mb-3">
                                <h3 class="mb-0"><strong>TOKO OLAHRAGA</strong></h3>
                                <p class="mb-1" style="font-size: 12px;">Jl. Taman Kopo Indah I </p>
                                <p class="mb-1" style="font-size: 12px;">Telp: (021) 1234-5678</p>
                                <p class="mb-2" style="font-size: 12px;">Email: tokk@tokoolahraga.com</p>
                                <hr style="border-top: 1px dashed #6e6e6e; margin: 10px 0;">
                            </div>

                            <!-- Info Transaksi -->
                            <div class="mb-3" style="font-size: 12px;">
                                <div class="d-flex justify-content-between mb-1">
                                    <span>No. Transaksi:</span>
                                    <strong>{{ $penjualan->no_transaksi }}</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span>Tanggal:</span>
                                    <span>{{ $penjualan->tanggal_penjualan->format('d/m/Y H:i') }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span>Kasir:</span>
                                    <span>{{ $penjualan->user->name }}</span>
                                </div>
                                <hr style="border-top: 1px dashed #000; margin: 10px 0;">
                            </div>

                            <!-- Detail Item -->
                            <div class="mb-3" style="font-size: 12px;">
                                <table class="table table-sm mb-0" style="font-size: 12px;">
                                    <thead>
                                        <tr>
                                            <th style="width: 5px;">#</th>
                                            <th>Item</th>
                                            <th class="text-right" style="width: 70px;">Qty</th>
                                            <th class="text-right" style="width: 80px;">Harga</th>
                                            <th class="text-right" style="width: 90px;">Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($penjualan->detailPenjualans as $detail)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>
                                                    {{ $detail->barang->nama }}
                                                    <br><small class="text-muted">{{ $detail->barang->kategori ?? '' }}</small>
                                                </td>
                                                <td class="text-right">{{ $detail->jumlah }}</td>
                                                <td class="text-right">Rp{{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                                                <td class="text-right"><strong>Rp{{ number_format($detail->subtotal, 0, ',', '.') }}</strong></td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                <hr style="border-top: 1px dashed #000; margin: 10px 0;">
                            </div>

                            <!-- Total -->
                            <div class="mb-3" style="font-size: 12px;">
                                <div class="d-flex justify-content-between mb-1">
                                    <span>Subtotal:</span>
                                    <span>Rp{{ number_format($penjualan->detailPenjualans->sum('subtotal'), 0, ',', '.') }}</span>
                                </div>
                                @if(($penjualan->diskon_nominal ?? 0) > 0)
                                <div class="d-flex justify-content-between mb-1">
                                    <span>Diskon {{ $penjualan->kode_diskon ? '(' . $penjualan->kode_diskon . ')' : '' }}:</span>
                                    <span class="text-danger">- Rp{{ number_format($penjualan->diskon_nominal, 0, ',', '.') }}</span>
                                </div>
                                @endif
                                <div class="d-flex justify-content-between mb-1">
                                    <span>Total Bayar:</span>
                                    <strong>Rp{{ number_format($penjualan->total_bayar, 0, ',', '.') }}</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span>Kembalian:</span>
                                    <strong>Rp{{ number_format($penjualan->kembalian, 0, ',', '.') }}</strong>
                                </div>
                                <hr style="border-top: 1px dashed #000; margin: 10px 0;">
                                <div class="d-flex justify-content-between">
                                    <h5 class="mb-0"><strong>TOTAL:</strong></h5>
                                    <h5 class="mb-0 text-primary"><strong>Rp{{ number_format($penjualan->total_harga, 0, ',', '.') }}</strong></h5>
                                </div>
                            </div>

                            <!-- Footer Struk -->
                            <div class="text-center mt-3" style="font-size: 11px;">
                                <hr style="border-top: 1px dashed #000; margin: 10px 0;">
                                <p class="mb-1"><strong>Terima Kasih</strong></p>
                                <p class="mb-1">Atas Kepercayaan Anda</p>
                                <p class="mb-0">Barang yang sudah dibeli tidak dapat ditukar/dikembalikan</p>
                                <hr style="border-top: 1px dashed #000; margin: 10px 0;">
                                <p class="mb-0">{{ now()->format('d F Y H:i:s') }}</p>
                            </div>
                        </div>
                        <div class="card-footer text-center">
                            <button onclick="window.print()" class="btn btn-primary">
                                <i class="fas fa-print"></i> Cetak Struk
                            </button>
                            <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali ke Penjualan
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
@media print {
    body * {
        visibility: hidden;
    }
    #struk, #struk * {
        visibility: visible;
    }
    #struk {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }
    .card-footer {
        display: none !important;
    }
    .content-header, .breadcrumb {
        display: none !important;
    }
}
</style>
@endsection

