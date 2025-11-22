@extends('layouts.guest')

@section('title', 'Register')

@section('content')
<div class="card">
  <div class="card-header text-center">
    <h5 class="mb-0">Register</h5>
  </div>
  <div class="card-body">
    <form method="POST" action="{{ route('register') }}" class="row g-3">
      @csrf
      <div class="col-12">
        <label class="form-label fw-bold">Nama</label>
        <input type="text" name="name" class="form-control" required>
      </div>
      <div class="col-12">
        <label class="form-label fw-bold">Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <div class="col-12">
        <label class="form-label fw-bold">Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <div class="col-12">
        <label class="form-label fw-bold">Konfirmasi Password</label>
        <input type="password" name="password_confirmation" class="form-control" required>
      </div>
      <div class="col-12">
        <button type="submit" class="btn btn-success w-100">
          <i class="bi bi-person-plus me-1"></i> Register
        </button>
      </div>
    </form>
    <div class="text-center mt-3">
      <small>Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a></small>
    </div>
  </div>
</div>
@endsection