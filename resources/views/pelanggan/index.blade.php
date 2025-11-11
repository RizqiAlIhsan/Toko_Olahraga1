@extends('layouts.master')
@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Data Pelanggan</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="/">Home</a></li>
                        <li class="breadcrumb-item active">Data Pelanggan</li>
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
            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    {{ session('info') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <!-- Card Tabel Pelanggan -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-users mr-2"></i>Daftar Pelanggan yang Menggunakan Aplikasi
                    </h3>
                    <div class="card-tools">
                        <span class="badge badge-primary">Total: {{ $pelanggans->total() }} Pelanggan</span>
                    </div>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover text-nowrap">
                        <thead>
                            <tr>
                                <th style="width: 50px">#</th>
                                <th>Nama Pelanggan</th>
                                <th>Email</th>
                                <th style="text-align: center;">Produk Favorit</th>
                                <th>Tanggal Bergabung</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pelanggans as $pelanggan)
                                <tr>
                                    <td>{{ $loop->iteration + ($pelanggans->currentPage()-1) * $pelanggans->perPage() }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @php
                                                // Generate avatar unik berdasarkan ID dan nama
                                                $avatarSeed = $pelanggan->id;
                                                $initials = '';
                                                $nameParts = explode(' ', $pelanggan->name);
                                                if (count($nameParts) >= 2) {
                                                    $initials = strtoupper(substr($nameParts[0], 0, 1) . substr($nameParts[1], 0, 1));
                                                } else {
                                                    $initials = strtoupper(substr($pelanggan->name, 0, 2));
                                                }
                                                
                                                // Warna berbeda berdasarkan ID user
                                                $colors = ['3498db', 'e74c3c', '2ecc71', 'f39c12', '9b59b6', '1abc9c', '34495e', 'e67e22', 'c0392b', '16a085', '27ae60', '2980b9', '8e44ad', 'f1c40f', '95a5a6', 'd35400'];
                                                $colorIndex = $avatarSeed % count($colors);
                                                $bgColor = $colors[$colorIndex];
                                            @endphp
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($pelanggan->name) }}&size=80&background={{ $bgColor }}&color=fff&bold=true&font-size=0.5" 
                                                 onerror="this.onerror=null; this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'80\' height=\'80\'%3E%3Crect width=\'80\' height=\'80\' fill=\'%23{{ $bgColor }}\'/%3E%3Ctext x=\'50%25\' y=\'50%25\' dominant-baseline=\'middle\' text-anchor=\'middle\' fill=\'white\' font-size=\'24\' font-weight=\'bold\'%3E{{ $initials }}%3C/text%3E%3C/svg%3E';"
                                                 class="img-circle mr-2" 
                                                 alt="{{ $pelanggan->name }}"
                                                 style="width: 40px; height: 40px; object-fit: cover; border: 2px solid #ddd;">
                                            <div>
                                                <strong>{{ $pelanggan->name }}</strong>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <i class="fas fa-envelope text-muted mr-1"></i>
                                        {{ $pelanggan->email }}
                                    </td>
                                    <td style="text-align: center;">
                                        <span class="badge badge-info">
                                            <i class="fas fa-heart mr-1"></i>
                                            {{ $pelanggan->favorit_barangs_count }} Produk
                                        </span>
                                    </td>
                                    <td>
                                        <i class="far fa-calendar text-muted mr-1"></i>
                                        {{ $pelanggan->created_at->format('d M Y') }}
                                        <br>
                                        <small class="text-muted">{{ $pelanggan->created_at->diffForHumans() }}</small>
                                    </td>
                                    <td>
                                        <span class="badge badge-success">
                                            <i class="fas fa-check-circle mr-1"></i>Aktif
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">Belum ada pelanggan</h5>
                                        <p class="text-muted">Data pelanggan akan muncul di sini setelah pengguna mendaftar</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($pelanggans->hasPages())
                    <div class="card-footer clearfix">
                        {{ $pelanggans->links() }}
                    </div>
                @endif
            </div>

            <!-- Statistik Card -->
            <div class="row mt-4">
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3>{{ $totalPelanggans }}</h3>
                            <p>Total Pelanggan</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-person-add"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3>{{ $pelangganBulanIni }}</h3>
                            <p>Pelanggan Bulan Ini</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-stats-bars"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3>{{ $totalFavorit }}</h3>
                            <p>Total Produk Favorit</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-heart"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-danger">
                        <div class="inner">
                            <h3>{{ $rataRataFavorit }}</h3>
                            <p>Rata-rata Favorit/Pelanggan</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-pie-graph"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
