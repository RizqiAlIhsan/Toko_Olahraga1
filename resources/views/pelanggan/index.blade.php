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

            <div class="card card-dark">
                <div class="card-header d-flex flex-column flex-lg-row align-items-lg-center justify-content-between">
                    <div>
                        <h3 class="card-title mb-1"><i class="fas fa-users mr-2"></i>Daftar Pelanggan</h3>
                        <small class="text-muted">Kelola data pelanggan, edit profil, dan pantau status.</small>
                    </div>
                    <div class="mt-3 mt-lg-0">
                        <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#createPelangganModal">
                            <i class="fas fa-user-plus mr-1"></i> Tambah Pelanggan
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form method="GET" class="mb-3">
                        <div class="form-row">
                            <div class="col-md-6 mb-2">
                                <div class="input-icon">
                                    <i class="fas fa-search"></i>
                                    <input type="text" name="search" class="form-control" placeholder="Cari nama, email, atau telepon..." value="{{ $search }}">
                                </div>
                            </div>
                            <div class="col-md-3 mb-2">
                                <select name="status" class="form-control">
                                    <option value="">Semua Status</option>
                                    <option value="aktif" {{ $statusFilter === 'aktif' ? 'selected' : '' }}>Aktif</option>
                                    <option value="nonaktif" {{ $statusFilter === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                                </select>
                            </div>
                            <div class="col-md-3 mb-2 d-flex">

                                <a href="{{ route('pelanggan.index') }}" class="btn btn-outline-light mr-2 flex-grow-1"><i class="fas fa-sync mr-1"></i>Reset</a>
                            </div>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-hover text-nowrap">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Identitas</th>
                                    <th>Kontak</th>
                                    <th>Info Lainnya</th>
                                    <th>Favorit</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pelanggans as $pelanggan)
                                    <tr>
                                        <td>{{ $loop->iteration + ($pelanggans->currentPage()-1) * $pelanggans->perPage() }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @php
                                                    $avatarSeed = $pelanggan->id;
                                                    $colors = ['3498db', 'e74c3c', '2ecc71', 'f39c12', '9b59b6', '1abc9c', '34495e', 'e67e22', 'c0392b', '16a085', '27ae60', '2980b9', '8e44ad', 'f1c40f', '95a5a6', 'd35400'];
                                                    $colorIndex = $avatarSeed % count($colors);
                                                    $bgColor = $colors[$colorIndex];
                                                @endphp
                                                <img src="https://ui-avatars.com/api/?name={{ urlencode($pelanggan->name) }}&size=80&background={{ $bgColor }}&color=fff&bold=true&font-size=0.5"
                                                     onerror="this.onerror=null; this.src='{{ asset('assets/img/user2-160x160.jpeg') }}';"
                                                     class="img-circle mr-2"
                                                     alt="{{ $pelanggan->name }}"
                                                     style="width: 40px; height: 40px; object-fit: cover; border: 2px solid #ddd;">
                                                <div>
                                                    <strong>{{ $pelanggan->name }}</strong><br>
                                                    <small class="text-muted">Bergabung {{ $pelanggan->created_at->format('d M Y') }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div><i class="fas fa-envelope text-muted mr-1"></i>{{ $pelanggan->email }}</div>
                                            @if($pelanggan->phone)
                                                <div><i class="fas fa-phone text-muted mr-1"></i>{{ $pelanggan->phone }}</div>
                                            @endif
                                        </td>
                                        <td>
                                            @if($pelanggan->address)
                                                <div><i class="fas fa-map-marker-alt text-muted mr-1"></i>{{ Str::limit($pelanggan->address, 40) }}</div>
                                            @endif
                                            <small class="text-muted">Last update {{ $pelanggan->updated_at->diffForHumans() }}</small>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge badge-info">
                                                <i class="fas fa-heart mr-1"></i>
                                                {{ $pelanggan->favorit_barangs_count }} Produk
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge badge-{{ $pelanggan->status === 'aktif' ? 'success' : 'secondary' }}">
                                                {{ ucfirst($pelanggan->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm" role="group">
                                                <button class="btn btn-outline-light" data-toggle="modal" data-target="#editPelangganModal{{ $pelanggan->id }}">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn btn-outline-light" data-toggle="modal" data-target="#deletePelangganModal{{ $pelanggan->id }}">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </div>
                                            @include('pelanggan.partials.edit-modal', ['pelanggan' => $pelanggan])
                                            @include('pelanggan.partials.delete-modal', ['pelanggan' => $pelanggan])
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-5">
                                            <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">Belum ada pelanggan</h5>
                                            <p class="text-muted">Data pelanggan akan muncul di sini setelah pengguna ditambahkan.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($pelanggans->hasPages())
                    <div class="card-footer d-flex justify-content-center">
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

@include('pelanggan.partials.create-modal')

@push('styles')
<style>
.input-icon {
    position: relative;
}
.input-icon i {
    position: absolute;
    top: 50%;
    left: 12px;
    transform: translateY(-50%);
    color: rgba(255, 255, 255, 0.4);
}
.input-icon .form-control {
    padding-left: 36px;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.08);
    color: #fff;
}
.btn-outline-light {
    border-color: rgba(255, 255, 255, 0.15);
    color: #fff;
}
.btn-outline-light:hover {
    background: rgba(255, 255, 255, 0.08);
}
.modal-content {
    background: var(--mono-charcoal, #212121);
    color: #fff;
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 14px;
}
.form-control {
    background: rgba(255, 255, 255, 0.02);
    border: 1px solid rgba(255, 255, 255, 0.08);
    color: #fff;
}
.form-control:focus {
    background: rgba(255, 255, 255, 0.05);
}
.modal-header {
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
}
.modal-footer {
    border-top: 1px solid rgba(255, 255, 255, 0.05);
}
.table td {
    vertical-align: middle;
}
.btn-group .btn {
    min-width: 38px;
}
</style>
@endpush
@endsection
