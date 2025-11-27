@extends('layouts.master')

@section('content')
  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Kelola Data Barang</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
              <li class="breadcrumb-item active">Barang</li>
            </ol>
          </div>
        </div>
      </div>
    </section>

    <section class="content">
      <div class="container-fluid">
        @if (session('success'))
          <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card">
          <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-md-center">
            <h3 class="card-title mb-2 mb-md-0">Daftar Barang</h3>
            <div class="d-flex flex-column flex-md-row align-items-md-center">
              <form method="GET" class="mb-2 mb-md-0 mr-md-2">
                <div class="input-group input-group-sm">
                  <input type="text"
                         name="search"
                         class="form-control"
                         placeholder="Cari nama, kategori, atau deskripsi..."
                         value="{{ $search ?? '' }}">
                  <div class="input-group-append">
                    <button class="btn btn-outline-light" type="submit">
                      <i class="fas fa-search"></i>
                    </button>
                  </div>
                </div>
              </form>
              <form id="bulkDeleteForm"
                    action="{{ route('barangs.bulk-destroy') }}"
                    method="POST"
                    class="mb-2 mb-md-0 mr-md-2"
                    onsubmit="confirmDelete(event, 'Apakah Anda yakin ingin menghapus semua barang yang dipilih?'); return false;">
                @csrf
                @method('DELETE')
                <button type="submit"
                        id="bulkDeleteBtn"
                        class="btn btn-danger btn-sm"
                        disabled>
                  <i class="fas fa-trash-alt mr-1"></i> Hapus Terpilih
                </button>
              </form>
              <a href="{{ route('barangs.create') }}" class="btn btn-primary btn-sm">Tambah Barang</a>
            </div>
          </div>
          <div class="card-body table-responsive p-0">
            <table class="table table-hover text-nowrap">
              <thead>
                <tr>
                  <th style="width: 40px;">
                    <input type="checkbox" id="selectAllBarang">
                  </th>
                  <th>#</th>
                  <th>Gambar</th>
                  <th>Nama</th>
                  <th>Kategori</th>
                  <th>Harga</th>
                  <th>Stok</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($barangs as $barang)
                  <tr>
                    <td>
                      <input type="checkbox"
                             class="barang-checkbox"
                             name="ids[]"
                             value="{{ $barang->id }}"
                             form="bulkDeleteForm">
                    </td>
                    <td>{{ $loop->iteration + ($barangs->currentPage()-1)*$barangs->perPage() }}</td>
                    <td>
                      <img src="{{ $barang->image_url }}" alt="{{ $barang->nama }}" style="height:40px;width:40px;object-fit:cover;border-radius:4px;">
                    </td>
                    <td>{{ $barang->nama }}</a></td>
                    <td>{{ $barang->kategori ?? '-' }}</td>
                    <td>Rp{{ number_format($barang->harga, 0, ',', '.') }}</td>
                    <td>
                      @if($barang->stok <= 0)
                        <span class="badge badge-danger">Habis</span>
                      @else
                        <span class="badge badge-success">{{ $barang->stok }}</span>
                      @endif
                    </td>
                    <td>
                      <a href="{{ route('barangs.edit', $barang) }}" class="btn btn-warning btn-sm">Edit</a>
                      <form action="{{ route('barangs.destroy', $barang) }}" method="POST" class="d-inline" onsubmit="confirmDelete(event, 'Apakah Anda yakin ingin menghapus barang ini?'); return false;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                      </form>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="7" class="text-center">Belum ada data</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
          @if($barangs->hasPages())
          <div class="card-footer d-flex justify-content-center">
            {{ $barangs->links() }}
          </div>
          @endif
        </div>
      </div>
    </section>
  </div>
@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    var selectAll = document.getElementById('selectAllBarang');
    var checkboxes = document.querySelectorAll('.barang-checkbox');
    var bulkDeleteBtn = document.getElementById('bulkDeleteBtn');

    function updateBulkButton() {
      var anyChecked = false;
      checkboxes.forEach(function (cb) {
        if (cb.checked) anyChecked = true;
      });
      if (bulkDeleteBtn) {
        bulkDeleteBtn.disabled = !anyChecked;
      }
    }

    if (selectAll) {
      selectAll.addEventListener('change', function () {
        var checked = this.checked;
        checkboxes.forEach(function (cb) {
          cb.checked = checked;
        });
        updateBulkButton();
      });
    }

    checkboxes.forEach(function (cb) {
      cb.addEventListener('change', function () {
        if (!this.checked && selectAll) {
          selectAll.checked = false;
        }
        updateBulkButton();
      });
    });

    updateBulkButton();
  });
</script>
@endpush
@endsection

