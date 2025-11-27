<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome-free/css/all.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/adminlte.min.css') }}">
  <!-- SweetAlert2 -->
  <link rel="stylesheet" href="{{ asset('assets/plugins/sweetalert2/sweetalert2.min.css') }}">
</head>
<style>
  body.login-page {
    background: linear-gradient(135deg, #oho 0%,rgb(14, 14, 14) 100%);
    min-height: 100vh;
    font-family: 'Source Sans Pro', sans-serif;
  }
  .login-box {
    margin: 5% auto;
  }
  .card.card-outline.card-primary {
    background: #fff;
    border: 1.5px solid #000;
    box-shadow: 0 4px 24px rgba(0,0,0,0.12);
    color: #000;
  }
  .card-header {
    background: #f5f5f5;
    border-bottom: 1.5px solid #000;
    color: #000;
  }
  .card-header .h1 {
    color: #000;
    letter-spacing: 2px;
  }
  .login-box-msg {
    color: #444;
    font-weight: 500;
  }
  .form-control {
    background: #fff;
    border: 1px solid #000;
    color: #000;
  }
  .form-control:focus {
    border-color: #000;
    box-shadow: 0 0 0 0.2rem rgba(0,0,0,0.10);
  }
  .btn-primary {
    background: #000;
    border-color: #000;
    color: #fff;
    font-weight: 600;
    transition: background 0.2s;
  }
  .btn-primary:hover {
    background: #444;
    border-color: #222;
    color: #fff;
  }
  .icheck-primary input[type="checkbox"]:checked + label::before {
    background-color: #000;
    border-color: #000;
  }
  .icheck-primary label {
    color: #000;
  }
  .text-danger {
    color: #e74c3c !important;
  }
</style>
<body class="login-page">
<div class="login-box">
  <div class="card card-outline card-primary">
    <div class="card-header text-center">
      <a href="{{ url('/') }}" class="h1"><b>Gym</b>Fits</a>
    </div>
    <div class="card-body">
      <p class="login-box-msg">Silakan masuk untuk memulai sesi</p>
      <form action="{{ url('/login') }}" method="post">
        @csrf
        <div class="input-group mb-3">
          <input type="email" name="email" class="form-control" placeholder="Email" value="{{ old('email') }}">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-envelope"></span>
            </div>
          </div>
        </div>
        @error('email')<small class="text-danger d-block mb-2">{{ $message }}</small>@enderror
        <div class="input-group mb-3">
          <input type="password" name="password" class="form-control" placeholder="Password">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        @error('password')<small class="text-danger d-block mb-2">{{ $message }}</small>@enderror
        <div class="row">
          <div class="col-8">
            <div class="icheck-primary">
              
              </label>
            </div>
          </div>
          <div class="col-4">
            <button type="submit" class="btn btn-primary btn-block">Masuk</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
<script src="{{ asset('assets/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('assets/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/js/adminlte.min.js') }}"></script>
<!-- SweetAlert2 -->
<script src="{{ asset('assets/plugins/sweetalert2/sweetalert2.min.js') }}"></script>

<script>
  @if($errors->any())
    Swal.fire({
      icon: 'error',
      title: 'Login Gagal!',
      html: '<ul style="text-align: left;">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>',
      showConfirmButton: true
    });
  @endif
</script>
</body>
</html>


