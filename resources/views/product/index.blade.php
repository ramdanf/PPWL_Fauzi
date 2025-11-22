<!-- resources/views/product/index.blade.php -->
@extends('layouts.sneat')

@section('title', 'Produk')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Daftar Produk</h5>
    <div class="d-flex gap-2">
      <input type="text" id="search" class="form-control" placeholder="🔍 Cari produk..." style="min-width:250px">
      <a href="{{ route('product.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> Tambah
      </a>
    </div>
  </div>

  <div class="card-body">
    <table class="table table-hover" id="product-table">
      <thead class="table-light">
        <tr>
          <th style="width:80px">No</th>
          <th>Nama</th>
          <th>Harga</th>
          <th>Kategori</th>
          <th style="width:160px">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($products as $index => $product)
          <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $product->nama }}</td>
            <td><span class="badge bg-label-success">Rp {{ number_format($product->harga, 0, ',', '.') }}</span></td>
            <td><span class="badge bg-label-primary">{{ $product->category->nama ?? '-' }}</span></td>
            <td>
              <a href="{{ route('product.edit', $product) }}" class="btn btn-sm btn-warning">
                <i class="bi bi-pencil-square"></i>
              </a>
              <form action="{{ route('product.destroy', $product) }}" method="POST" class="d-inline">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin hapus produk ini?')">
                  <i class="bi bi-trash"></i>
                </button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

<script>
  const searchInput = document.getElementById('search');
  const tbody = document.querySelector('#product-table tbody');

  function rupiah(n) {
    const x = parseInt(n || 0);
    return 'Rp ' + x.toLocaleString('id-ID');
  }

  function renderRows(data) {
    tbody.innerHTML = '';
    data.forEach((p, i) => {
      tbody.innerHTML += `
        <tr>
          <td>${i + 1}</td>
          <td>${p.nama}</td>
          <td><span class="badge bg-label-success">${rupiah(p.harga)}</span></td>
          <td><span class="badge bg-label-primary">${p.category ? p.category.nama : '-'}</span></td>
          <td>
            <a href="/product/${p.id}/edit" class="btn btn-sm btn-warning">
              <i class="bi bi-pencil-square"></i>
            </a>
            <form action="/product/${p.id}" method="POST" class="d-inline">
              <input type="hidden" name="_token" value="{{ csrf_token() }}">
              <input type="hidden" name="_method" value="DELETE">
              <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin hapus produk ini?')">
                <i class="bi bi-trash"></i>
              </button>
            </form>
          </td>
        </tr>`;
    });
  }

  let timer;
  searchInput.addEventListener('input', function () {
    clearTimeout(timer);
    timer = setTimeout(() => {
      fetch(`{{ route('product.search') }}?q=${encodeURIComponent(this.value)}`)
        .then(r => r.json())
        .then(renderRows);
    }, 300);
  });
</script>
@endsection