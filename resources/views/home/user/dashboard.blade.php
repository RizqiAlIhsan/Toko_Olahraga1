@extends('layouts.master')
@section('content')
        <div class="content-wrapper" style="background: #ffffff; min-height: calc(100vh - 57px);">
    <div class="container-fluid pt-4">
        @php
          $totalBarang = \App\Models\Barang::count();
          $totalPelanggan = \App\Models\User::count();
          $totalTransaksi = \App\Models\Penjualan::count();
          $totalPendapatan = \App\Models\Penjualan::sum('total_harga');
          $transaksiHariIni = \App\Models\Penjualan::whereDate('tanggal_penjualan', today())->count();
          $pendapatanHariIni = \App\Models\Penjualan::whereDate('tanggal_penjualan', today())->sum('total_harga');
          $stokRendah = \App\Models\Barang::where('stok', '<=', 10)->count();
          $recent = \App\Models\Penjualan::latest('tanggal_penjualan')->take(5)->get();
          $produkTerbaru = \App\Models\Barang::latest()->take(4)->get();
        @endphp

        <!-- Header -->
        <div class="mb-4">
            <h2 class="mb-0" style="font-weight: 300; color: #ffffff;">
                <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
            </h2>
            <p class="text-muted mb-0" style="color: #ffffff;">Selamat datang, berikut ringkasan aktivitas toko Anda</p>
        </div>

        <!-- Simple Stats Cards -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #00aeff 0%, #002fff 100%);">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number">{{ $totalBarang }}</h3>
                        <p class="stat-label">Total Produk</p>
                        @if($stokRendah > 0)
                            <small class="text-muted"><i class="fas fa-exclamation-circle"></i> {{ $stokRendah }} Stok Rendah</small>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-3">
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #ffae00 0%, #ff7b00 100%);">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number">{{ $totalPelanggan }}</h3>
                        <p class="stat-label">Total Pelanggan</p>
                        <small class="text-muted">Pelanggan terdaftar</small>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-3">
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #00ff00 0%, #2ba81f 100%);">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number">{{ $totalTransaksi }}</h3>
                        <p class="stat-label">Total Transaksi</p>
                        <small class="text-muted"><i class="fas fa-calendar-day"></i> {{ $transaksiHariIni }} hari ini</small>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-3">
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #eeff00 0%, #afac01 100%);">
                        <i class="fas fa-coins"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number">Rp{{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
                        <p class="stat-label">Total Pendapatan</p>
                        <small class="text-muted"><i class="fas fa-arrow-up"></i> Rp{{ number_format($pendapatanHariIni, 0, ',', '.') }} hari ini</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts and Tables Row -->
        <div class="row">
            <!-- Simple Chart -->
            <div class="col-lg-8 mb-4">
                <div class="simple-card">
                    <div class="card-header-simple">
                        <h5 class="mb-0"><i class="fas fa-chart-line mr-2"></i>Tren Penjualan 7 Hari Terakhir</h5>
                    </div>
                    <div class="card-body-simple p-4">
                        @php
                          $labels = [];
                          $values = [];
                          for ($i = 6; $i >= 0; $i--) {
                            $day = now()->subDays($i);
                            $labels[] = $day->format('d M');
                            $values[] = \App\Models\Penjualan::whereDate('tanggal_penjualan', $day->toDateString())->sum('total_harga');
                          }
                        @endphp
                        <canvas id="simpleChart" height="80"></canvas>
                    </div>
                </div>
            </div>

            <!-- Recent Transactions -->
            <div class="col-lg-4 mb-4">
                <div class="simple-card">
                    <div class="card-header-simple">
                        <h5 class="mb-0"><i class="fas fa-history mr-2"></i>Transaksi Terbaru</h5>
                    </div>
                    <div class="card-body-simple p-0">
                        @if($recent->isEmpty())
                            <div class="p-4 text-center text-muted">
                                <i class="fas fa-inbox fa-2x mb-2"></i>
                                <p class="mb-0">Belum ada transaksi</p>
                            </div>
                        @else
                            <div class="transaction-list">
                                @foreach($recent as $trx)
                                    <div class="transaction-item">
                                        <div class="transaction-icon">
                                            <i class="fas fa-receipt"></i>
                                        </div>
                                        <div class="transaction-info">
                                            <div class="transaction-code">{{ $trx->no_transaksi }}</div>
                                            <small class="text-muted">{{ $trx->tanggal_penjualan->format('d M Y, H:i') }}</small>
                                        </div>
                                        <div class="transaction-amount">
                                            <strong>Rp{{ number_format($trx->total_harga, 0, ',', '.') }}</strong>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="card-footer-simple text-center">
                                <a href="{{ route('penjualan.index') }}" class="btn-link">Lihat Semua Transaksi <i class="fas fa-arrow-right ml-1"></i></a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Products and Quick Actions -->
        <div class="row">
            <!-- Recent Products -->
            <div class="col-lg-8 mb-4">
                <div class="simple-card">
                    <div class="card-header-simple d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-box-open mr-2"></i>Produk Terbaru</h5>
                        <a href="{{ route('barangs.index') }}" class="btn-link-sm">Lihat Semua</a>
                    </div>
                    <div class="card-body-simple">
                        <div class="row">
                            @foreach($produkTerbaru as $p)
                                <div class="col-md-6 mb-3">
                                    <div class="product-item">
                                        <div class="product-image-wrapper">
                                            <img src="{{ $p->image_url }}"
                                                 alt="{{ $p->nama }}"
                                                 class="product-image">
                                            @if($p->stok <= 10)
                                                <span class="product-badge badge-secondary">Stok Rendah</span>
                                            @endif
                                        </div>
                                        <div class="product-details">
                                            <h6 class="product-name">{{ \Illuminate\Support\Str::limit($p->nama, 30) }}</h6>
                                            <p class="product-category mb-1">
                                                <i class="fas fa-tag mr-1"></i>{{ $p->kategori ?? 'Uncategorized' }}
                                            </p>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="product-price">Rp{{ number_format($p->harga, 0, ',', '.') }}</span>
                                                <span class="badge badge-secondary">
                                                    <i class="fas fa-boxes mr-1"></i>{{ $p->stok }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="col-lg-4 mb-4">
                <div class="simple-card">
                    <div class="card-header-simple">
                        <h5 class="mb-0"><i class="fas fa-info-circle mr-2"></i>Ringkasan Hari Ini</h5>
                    </div>
                    <div class="card-body-simple">
                        <div class="quick-stat">
                            <div class="quick-stat-icon bg-secondary">
                                <i class="fas fa-calendar-day"></i>
                            </div>
                            <div class="quick-stat-content">
                                <h4>{{ $transaksiHariIni }}</h4>
                                <p>Transaksi Hari Ini</p>
                            </div>
                        </div>

                        <div class="quick-stat">
                            <div class="quick-stat-icon bg-secondary">
                                <i class="fas fa-money-bill-wave"></i>
                            </div>
                            <div class="quick-stat-content">
                                <h4>Rp{{ number_format($pendapatanHariIni, 0, ',', '.') }}</h4>
                                <p>Pendapatan Hari Ini</p>
                            </div>
                        </div>

                        @if($stokRendah > 0)
                            <div class="quick-stat">
                                <div class="quick-stat-icon bg-secondary">
                                    <i class="fas fa-exclamation-triangle"></i>
                                </div>
                                <div class="quick-stat-content">
                                    <h4>{{ $stokRendah }}</h4>
                                    <p>Produk Stok Rendah</p>
                                    <a href="{{ route('barangs.index') }}" class="btn-link-sm mt-2">Cek Stok <i class="fas fa-arrow-right ml-1"></i></a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Simple Dashboard Styles */
.stat-card {
    background: rgb(255, 255, 255);
    border-radius: 15px;
    padding: 20px;
    display: flex;
    align-items: center;
    box-shadow: 0 2px 10px rgb(7, 7, 7);
    transition: transform 0.2s, box-shadow 0.2s;
    height: 100%;
    border-left: 4px solid #b4b4b4;
}

.stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 20px #ffffff5e;
    border-left-color: #f1f1f1;
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: rgb(243, 243, 243);
    font-size: 24px;
    margin-right: 15px;
    flex-shrink: 0;
}

.stat-content {
    flex: 1;
}

.stat-number {
    font-size: 28px;
    font-weight: 700;
    margin: 0;
    color: #000000;
}

.stat-label {
    font-size: 14px;
    color: #373b3b;
    margin: 5px 0 0 0;
}

.simple-card {
    background: rgb(255, 255, 255);
    border-radius: 15px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    overflow: hidden;
    height: 100%;
}

.card-header-simple {
    padding: 20px;
    border-bottom: 2px solid #fff9f9;
    background: #4d4c4c;
}

.card-body-simple {
    padding: 20px;
}

.card-footer-simple {
    padding: 15px 20px;
    border-top: 2px solid #6c757d;
    background: #dcedff;
}

.transaction-list {
    max-height: 350px;
    overflow-y: auto;
}

.transaction-item {
    display: flex;
    align-items: center;
    padding: 15px 20px;
    border-bottom: 1px solid #000000;
    transition: background 0.2s;
}

.transaction-item:hover {
    background: #b6d5f5;
}

.transaction-item:last-child {
    border-bottom: none;
}

.transaction-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 15px;
    flex-shrink: 0;
}

.transaction-info {
    flex: 1;
}

.transaction-code {
    font-weight: 600;
    color: #2c3e50;
    font-size: 14px;
}

.transaction-amount {
    font-size: 16px;
    color: #27ae60;
    font-weight: 600;
}

.product-item {
    border: 1px solid #ecf0f1;
    border-radius: 12px;
    overflow: hidden;
    transition: box-shadow 0.2s;
}

.product-item:hover {
    box-shadow: 0 3px 15px rgba(0, 0, 0, 0.2);
    border-color: #000000 !important;
}

.product-image-wrapper {
    position: relative;
    width: 100%;
    height: 150px;
    overflow: hidden;
    background: #f8f9fa;
}

.product-image {
    width: 60%;
    height: 100%;
    object-fit: cover;
}

.product-badge {
    position: absolute;
    top: 10px;
    right: 10px;
}

.product-details {
    padding: 15px;
}

.product-name {
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 5px;
    font-size: 14px;
}

.product-category {
    font-size: 12px;
    color: #7f8c8d;
    margin-bottom: 10px;
}

.product-price {
    font-size: 16px;
    font-weight: 700;
    color: #000000;
}

.quick-stat {
    display: flex;
    align-items: center;
    padding: 15px 0;
    border-bottom: 1px solid #ecf0f1;
}

.quick-stat:last-child {
    border-bottom: none;
}

.quick-stat-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 20px;
    margin-right: 15px;
    flex-shrink: 0;
}

.quick-stat-content h4 {
    font-size: 24px;
    font-weight: 700;
    margin: 0;
    color: #2c3e50;
}

.quick-stat-content p {
    font-size: 13px;
    color: #7f8c8d;
    margin: 3px 0 0 0;
}

.btn-link {
    color: #000000;
    text-decoration: none;
    font-weight: 500;
    transition: color 0.2s;
}

.btn-link:hover {
    color: #333333;
    text-decoration: none;
}

.btn-link-sm {
    color: #000000;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    transition: color 0.2s;
}

.btn-link-sm:hover {
    color: #333333;
    text-decoration: none;
}

/* Scrollbar Styling */
.transaction-list::-webkit-scrollbar {
    width: 6px;
}

.transaction-list::-webkit-scrollbar-track {
    background: #f1f1f1;
}

.transaction-list::-webkit-scrollbar-thumb {
    background: #6c757d;
    border-radius: 3px;
}

.transaction-list::-webkit-scrollbar-thumb:hover {
    background: #495057;
}
</style>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Simple Chart
    const ctx = document.getElementById('simpleChart');
    if (ctx) {
        const chart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($labels),
                datasets: [{
                    label: 'Pendapatan',
                    data: @json($values),
                    borderColor: '#000000',
                    backgroundColor: 'rgba(0, 0, 0, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#000000',
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0,0,0,0.8)',
                        padding: 12,
                        titleFont: { size: 13 },
                        bodyFont: { size: 12 },
                        callbacks: {
                            label: function(context) {
                                return 'Pendapatan: Rp' + context.parsed.y.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0,0,0,0.05)'
                        },
                        ticks: {
                            callback: function(value) {
                                return 'Rp' + value.toLocaleString('id-ID');
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }
});
</script>
@endpush
