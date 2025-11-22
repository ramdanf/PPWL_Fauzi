@extends('layouts.sneat')

@section('title', 'Login')

@section('content')
<div class="card mx-auto" style="max-width: 500px;">
  <div class="card-header text-center">
    <h5 class="mb-0">Welcome</h5>
  </div>
  <div class="card-body">
    <form method="POST" action="{{ route('login') }}" class="row g-3">
      @csrf
      <div class="col-12">
        <label class="form-label fw-bold">Email</label>
        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" required autofocus>
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>
      <div class="col-12">
        <label class="form-label fw-bold">Password</label>
        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>
      <div class="col-12 d-flex justify-content-between align-items-center">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="remember" id="remember">
          <label class="form-check-label" for="remember">Ingat saya</label>
        </div>
        <button type="submit" class="btn btn-primary">
          <i class="bi bi-box-arrow-in-right me-1"></i> Login
        </button>
      </div>
    </form>

    <div class="text-center mt-3">
      <small>Belum punya akun? <a href="{{ route('register') }}">Register di sini</a></small>
    </div>
  </div>
</div>
@endsection