@extends('layouts.master')

@section('content')
  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6"><h1>Kelola Jenis</h1></div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
              <li class="breadcrumb-item active">Jenis</li>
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
          <div class="card-header d-flex align-items-center flex-wrap">
            <h3 class="card-title mr-auto">Daftar Jenis</h3>
            <form method="GET" class="input-group input-group-sm mr-2" style="max-width: 260px;">
              <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama jenis...">
              <div class="input-group-append">
                <button class="btn btn-outline-secondary" type="submit"><i class="fas fa-search"></i></button>
              </div>
            </form>
            <a href="{{ route('jenisCrud.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus mr-1"></i> Tambah Jenis</a>
          </div>
          <div class="card-body p-0 table-responsive">
            <table class="table table-hover mb-0">
              <thead>
                <tr>
                  <th style="width:60px">#</th>
                  <th>Nama</th>
                  <th>Slug</th>
                  <th style="width:160px">Aksi</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($items as $i => $item)
                  <tr>
                    <td>{{ $items->firstItem() + $i }}</td>
                    <td>{{ $item->nama }}</td>
                    <td><code>{{ $item->slug }}</code></td>
                    <td class="text-nowrap">
                      <a href="{{ route('jenisCrud.edit', ['jenis' => $item]) }}" class="btn btn-sm btn-warning" title="Edit">
                        <i class="fas fa-edit"></i>
                      </a>
                      <form action="{{ route('jenisCrud.destroy', ['jenis' => $item]) }}" method="POST" style="display:inline-block" onsubmit="confirmDelete(event, 'Apakah Anda yakin ingin menghapus jenis ini?'); return false;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus"><i class="fas fa-trash"></i></button>
                      </form>
                    </td>
                  </tr>
                @empty
                  <tr><td colspan="4" class="text-center text-muted">Belum ada data.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
          <div class="card-footer">
            {{ $items->links() }}
          </div>
        </div>
      </div>
    </section>
  </div>
@endsection


