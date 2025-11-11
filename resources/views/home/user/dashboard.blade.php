@extends('layouts.master')
@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6 d-flex align-items-center">
            <h1 class="m-0 mr-2">Dashboard</h1>
            <span class="badge badge-primary">Realtime</span>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
              <li class="breadcrumb-item active">Dashboard v1</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <section class="content">
      <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
        <div class="row">
          @php
            $totalBarang = \App\Models\Barang::count();
            $totalPelanggan = \App\Models\User::count();
            $totalTransaksi = \App\Models\Penjualan::count();
            $totalPendapatan = \App\Models\Penjualan::sum('total_harga');
          @endphp
          <div class="col-lg-3 col-6">
            <div class="small-box bg-primary">
              <div class="inner">
                <h3>{{ $totalBarang }}</h3>
                <p>Produk Aktif</p>
              </div>
              <div class="icon"><i class="fas fa-dumbbell"></i></div>
              <a href="{{ route('barangs.index') }}" class="small-box-footer">Detail <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
              <div class="inner">
                <h3>{{ $totalPelanggan }}</h3>
                <p>Total Pelanggan</p>
              </div>
              <div class="icon"><i class="fas fa-users"></i></div>
              <a href="{{ route('pelanggan.index') }}" class="small-box-footer">Detail <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
              <div class="inner">
                <h3>{{ $totalTransaksi }}</h3>
                <p>Total Transaksi</p>
              </div>
              <div class="icon"><i class="fas fa-receipt"></i></div>
              <a href="{{ route('penjualan.index') }}" class="small-box-footer">Detail <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
              <div class="inner">
                <h3>Rp{{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
                <p>Total Pendapatan</p>
              </div>
              <div class="icon"><i class="fas fa-coins"></i></div>
              <a href="{{ route('penjualan.index') }}" class="small-box-footer">Detail <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
        </div>

        <!-- Charts and lists -->
        <div class="row">
          <div class="col-lg-8">
            <div class="card">
              <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title"><i class="fas fa-chart-line mr-2"></i>Tren Penjualan 7 Hari</h3>
                <div>
                  <span class="badge badge-light" id="period-label">7 hari terakhir</span>
                </div>
              </div>
              <div class="card-body">
                @php
                  $labels = [];
                  $values = [];
                  for ($i = 6; $i >= 0; $i--) {
                    $day = now()->subDays($i);
                    $labels[] = $day->format('d M');
                    $values[] = \App\Models\Penjualan::whereDate('tanggal_penjualan', $day->toDateString())->sum('total_harga');
                  }
                @endphp
                <canvas id="salesChart" height="120"></canvas>
              </div>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="card h-100">
              <div class="card-header">
                <h3 class="card-title"><i class="fas fa-star mr-2 text-warning"></i>Produk Terbaru</h3>
              </div>
              <div class="card-body p-0">
                <ul class="products-list product-list-in-card pl-2 pr-2">
                  @foreach(\App\Models\Barang::latest()->take(6)->get() as $p)
                  <li class="item">
                    <div class="product-img">
                      @if($p->gambar)
                        <img src="{{ asset('storage/'.$p->gambar) }}" alt="{{ $p->nama }}" class="img-size-50">
                      @else
                        <img src="{{ asset('assets/img/default-150x150.png') }}" alt="no" class="img-size-50">
                      @endif
                    </div>
                    <div class="product-info">
                      <a href="{{ route('barangs.show', $p) }}" class="product-title">{{ $p->nama }}
                        <span class="badge badge-info float-right">Rp{{ number_format($p->harga,0,',','.') }}</span></a>
                      <span class="product-description">Stok: {{ $p->stok }}</span>
                    </div>
                  </li>
                  @endforeach
                </ul>
              </div>
            </div>
          </div>
        </div>
    </section>


    <section class="content">
      <div class="row">
        <div class="col-lg-6">
          <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
              <h3 class="card-title"><i class="fas fa-sitemap mr-2"></i>Kategori Produk</h3>
            </div>
            <div class="card-body">
              @php
                $kategoriData = \App\Models\Barang::select('kategori', \DB::raw('COUNT(*) as jumlah'))
                  ->groupBy('kategori')->pluck('jumlah','kategori');
                $totalKategoriItem = max(1, $kategoriData->sum());
              @endphp
              <div class="row">
                @forelse($kategoriData as $namaKategori => $jumlah)
                  @php
                    $displayNama = $namaKategori ?: 'Tanpa Kategori';
                    $persen = round(($jumlah / $totalKategoriItem) * 100);
                  @endphp
                  <div class="col-md-6 mb-3">
                    <div class="border rounded p-3 h-100">
                      <div class="d-flex justify-content-between align-items-center mb-1">
                        <strong>{{ $displayNama }}</strong>
                        <span class="badge badge-primary">{{ $jumlah }}</span>
                      </div>
                      <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-info" role="progressbar" style="width: {{ $persen }}%" aria-valuenow="{{ $persen }}" aria-valuemin="0" aria-valuemax="100"></div>
                      </div>
                      <small class="text-muted">{{ $persen }}% dari total produk</small>
                    </div>
                  </div>
                @empty
                  <div class="col-12 text-muted">Belum ada data kategori.</div>
                @endforelse
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
              <h3 class="card-title"><i class="fas fa-clock mr-2"></i>Transaksi Terbaru</h3>
              <a href="{{ route('penjualan.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body">
              @php $recent = \App\Models\Penjualan::latest('tanggal_penjualan')->take(7)->get(); @endphp
              @if($recent->isEmpty())
                <div class="text-center text-muted">Belum ada transaksi</div>
              @else
                <ul class="list-group list-group-flush">
                  @foreach($recent as $trx)
                    <li class="list-group-item px-0">
                      <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                          <span class="badge badge-secondary mr-3"><i class="fas fa-receipt"></i></span>
                          <div>
                            <div class="font-weight-bold">{{ $trx->no_transaksi }}</div>
                            <small class="text-muted">{{ $trx->tanggal_penjualan->diffForHumans() }} • {{ $trx->tanggal_penjualan->format('d M Y H:i') }}</small>
                          </div>
                        </div>
                        <div class="text-right">
                          <div class="font-weight-bold">Rp{{ number_format($trx->total_harga,0,',','.') }}</div>
                          <a href="{{ route('penjualan.struk', $trx->id) }}" class="btn btn-xs btn-outline-secondary mt-1">Struk</a>
                        </div>
                      </div>
                    </li>
                  @endforeach
                </ul>
              @endif
            </div>
          </div>
        </div>
      </div>
    </section>

  </div>
  @endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  // Sales Chart
  const salesCtx = document.getElementById('salesChart').getContext('2d');
  const salesChart = new Chart(salesCtx, {
    type: 'line',
    data: {
      labels: @json($labels),
      datasets: [{
        label: 'Pendapatan (Rp)',
        data: @json($values),
        backgroundColor: 'rgba(54, 162, 235, 0.15)',
        borderColor: 'rgba(54, 162, 235, 1)',
        borderWidth: 2,
        fill: true,
        tension: 0.3,
        pointRadius: 3
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      scales: {
        y: { beginAtZero: true, ticks: { callback: v => 'Rp' + v.toLocaleString('id-ID') } }
      },
      plugins: { legend: { display: false } }
    }
  });

  // Kategori Chart
  // (Chart dihapus; kategori kini tampil sebagai list dengan progress bar)
});
</script>
@endpush