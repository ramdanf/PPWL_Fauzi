<!-- resources/views/category/edit.blade.php -->
@extends('layouts.sneat')

@section('title', 'Edit Kategori')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Edit Kategori</h5>
    <a href="{{ route('category.index') }}" class="btn btn-outline-secondary">
      <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
  </div>
  <div class="card-body">
    <form action="{{ route('category.update', $category) }}" method="POST" class="row g-3">
      @csrf @method('PUT')
      <div class="col-md-6">
        <label for="nama" class="form-label fw-bold">Nama Kategori</label>
        <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama', $category->nama) }}" required>
        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>
      <div class="col-12">
        <button type="submit" class="btn btn-primary">
          <i class="bi bi-check2-circle me-1"></i> Update
        </button>
      </div>
    </form>
  </div>
</div>
@endsection