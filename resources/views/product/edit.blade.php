<!-- resources/views/product/edit.blade.php -->
@extends('layouts.sneat')

@section('title', 'Edit Produk')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Edit Produk</h5>
    <a href="{{ route('product.index') }}" class="btn btn-outline-secondary">
      <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
  </div>
  <div class="card-body">
    <form action="{{ route('product.update', $product) }}" method="POST" class="row g-3">
      @csrf @method('PUT')
      <div class="col-md-6">
        <label class="form-label fw-bold">Nama Produk</label>
        <input type="text" name="nama" value="{{ old('nama', $product->nama) }}" class="form-control @error('nama') is-invalid @enderror" required>
        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="col-md-6">
        <label class="form-label fw-bold">Kategori</label>
        <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
          <option value="">-- Pilih Kategori --</option>
          @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->nama }}</option>
          @endforeach
        </select>
        @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="col-md-6">
        <label class="form-label fw-bold">Harga</label>
        <div class="input-group">
          <span class="input-group-text">Rp</span>
          <input type="number" name="harga" id="harga" value="{{ old('harga', $product->harga) }}" class="form-control @error('harga') is-invalid @enderror" required>
        </div>
        @error('harga') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
      </div>

      <div class="col-12">
        <label class="form-label fw-bold">Deskripsi</label>
        <textarea name="deskripsi" rows="3" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $product->deskripsi) }}</textarea>
        @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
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