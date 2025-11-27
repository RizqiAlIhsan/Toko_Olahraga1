@extends('layouts.master')
@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Profil Saya</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="/">Home</a></li>
                        <li class="breadcrumb-item active">Profil</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-4">
                    <div class="card card-secondary card-outline">
                        <div class="card-body box-" style="background-color: #5f5f5f; color: #ffffff;">
                            <div class="text-center">
                                <img class="-user-img img-fluid img-circle" src="{{ asset('assets/img/user2-160x160.jpeg') }}" onerror="this.onerror=null;this.src='{{ asset('assets/img/default-150x150.png') }}';" alt="User  picture">
                            </div>
                            <h2 class="-username text-center" style="color: #ffffff;">{{ $user->name ?? 'User' }}</h2>
                            <p class="text text-center" style="color: #ffffff;">Member</p>
                            <ul class="list-group list-group-unbordered mb-3">
                                <li class="list-group-item" style="background-color: #5f5f5f; color: #ffffff;">
                                    <b>Transaksi</b> <span class="float-right">12</span>
                                </li>
                                <li class="list-group-item" style="background-color: #5f5f5f; color: #ffffff;">
                                    <b>Wishlist</b> <span class="float-right">5</span>
                                </li>
                                <li class="list-group-item" style="background-color: #5f5f5f; color: #ffffff;">
                                    <b>Poin</b> <span class="float-right">320</span>
                                </li>
                            </ul>

                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="card" style="background-color: #ffffff; color: #000000;">
                        <div class="card-header p-2">
                            <ul class="nav nav-pills">
                                <li class="nav-item"><a class="nav-link active" href="#info" data-toggle="tab">Informasi</a></li>
                                <li class="nav-item"><a class="nav-link" href="#password" data-toggle="tab">Ubah Password</a></li>
                            </ul>
                        </div>
                        <div class="card-body">
                            <div class="tab-content">
                                <div class="active tab-pane" id="info">
                                    @if(session('status'))
                                        <div class="alert alert-secondary">{{ session('status') }}</div>
                                    @endif
                                    <form class="form-horizontal" method="POST" action="{{ route('profile.update') }}">
                                        @csrf
                                        @method('PUT')
                                        <div class="form-group row">
                                            <label for="inputName" class="col-sm-3 col-form-label">Nama</label>
                                            <div class="col-sm-9">
                                                <input type="text" name="name" class="form-control" id="inputName" placeholder="Nama Lengkap" value="{{ old('name', $user->name ?? '') }}">
                                                @error('name')<small class="text-danger">{{ $message }}</small>@enderror
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="inputEmail" class="col-sm-3 col-form-label">Email</label>
                                            <div class="col-sm-9">
                                                <input type="email" name="email" class="form-control" id="inputEmail" placeholder="email@contoh.com" value="{{ old('email', $user->email ?? '') }}">
                                                @error('email')<small class="text-danger">{{ $message }}</small>@enderror
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <div class="offset-sm-3 col-sm-9">
                                                <button type="submit" class="btn btn-secondary">Simpan Perubahan</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <div class="tab-pane" id="password">
                                    @if(session('status_password'))
                                        <div class="alert alert-secondary">{{ session('status_password') }}</div>
                                    @endif
                                    <form class="form-horizontal" method="POST" action="{{ route('profile.updatePassword') }}">
                                        @csrf
                                        @method('PUT')
                                        <div class="form-group row">
                                            <label for="inputPasswordOld" class="col-sm-4 col-form-label">Password Lama</label>
                                            <div class="col-sm-8">
                                                <input type="password" name="current_password" class="form-control" id="inputPasswordOld" placeholder="••••••••">
                                                @error('current_password')<small class="text-danger">{{ $message }}</small>@enderror
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="inputPasswordNew" class="col-sm-4 col-form-label">Password Baru</label>
                                            <div class="col-sm-8">
                                                <input type="password" name="password" class="form-control" id="inputPasswordNew" placeholder="Minimal 8 karakter">
                                                @error('password')<small class="text-danger">{{ $message }}</small>@enderror
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="inputPasswordConfirm" class="col-sm-4 col-form-label">Konfirmasi Password</label>
                                            <div class="col-sm-8">
                                                <input type="password" name="password_confirmation" class="form-control" id="inputPasswordConfirm" placeholder="Ulangi password baru">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="offset-sm-4 col-sm-8">
                                                <button type="submit" class="btn btn-secondary">Ubah Password</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection


