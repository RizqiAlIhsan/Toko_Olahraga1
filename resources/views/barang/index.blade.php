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
          <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title">Daftar Barang</h3>
            <a href="{{ route('barangs.create') }}" class="btn btn-primary btn-sm">Tambah Barang</a>
          </div>
          <div class="card-body table-responsive p-0">
            <table class="table table-hover text-nowrap">
              <thead>
                <tr>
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
                    <td>{{ $loop->iteration + ($barangs->currentPage()-1)*$barangs->perPage() }}</td>
                    <td>
                      @if ($barang->gambar)
                        <img src="{{ asset('storage/'.$barang->gambar) }}" alt="{{ $barang->nama }}" style="height:40px;width:40px;object-fit:cover;border-radius:4px;">
                      @else
                        <span class="text-muted">-</span>
                      @endif
                    </td>
                    <td><a href="{{ route('barangs.show', $barang) }}">{{ $barang->nama }}</a></td>
                    <td>{{ $barang->kategori ?? '-' }}</td>
                    <td>Rp{{ number_format($barang->harga, 0, ',', '.') }}</td>
                    <td>{{ $barang->stok }}</td>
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
          <div class="card-footer clearfix">
            {{ $barangs->links() }}
          </div>
        </div>
      </div>
    </section>
  </div>
@endsection


