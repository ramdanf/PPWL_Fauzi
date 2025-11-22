<!-- resources/views/category/index.blade.php -->
@extends('layouts.sneat')

@section('title', 'Kategori')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Daftar Kategori</h5>
    <div class="d-flex gap-2">
      <input type="text" id="search" class="form-control" placeholder="🔍 Cari kategori..." style="min-width:250px">
      <a href="{{ route('category.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> Tambah
      </a>
    </div>
  </div>

  <div class="card-body">
    <table class="table table-hover" id="category-table">
      <thead class="table-light">
        <tr>
          <th style="width:80px">No</th>
          <th>Nama Kategori</th>
          <th style="width:160px">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($categories as $index => $category)
          <tr>
            <td>{{ $index + 1 }}</td>
            <td><span class="badge bg-label-primary">{{ $category->nama }}</span></td>
            <td>
              <a href="{{ route('category.edit', $category) }}" class="btn btn-sm btn-warning">
                <i class="bi bi-pencil-square"></i>
              </a>
              <form action="{{ route('category.destroy', $category) }}" method="POST" class="d-inline">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin hapus kategori ini?')">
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
  const tbody = document.querySelector('#category-table tbody');

  function renderRows(data) {
    tbody.innerHTML = '';
    data.forEach((cat, i) => {
      tbody.innerHTML += `
        <tr>
          <td>${i + 1}</td>
          <td><span class="badge bg-label-primary">${cat.nama}</span></td>
          <td>
            <a href="/category/${cat.id}/edit" class="btn btn-sm btn-warning">
              <i class="bi bi-pencil-square"></i>
            </a>
            <form action="/category/${cat.id}" method="POST" class="d-inline">
              <input type="hidden" name="_token" value="{{ csrf_token() }}">
              <input type="hidden" name="_method" value="DELETE">
              <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin hapus kategori ini?')">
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
      fetch(`{{ route('category.search') }}?q=${encodeURIComponent(this.value)}`)
        .then(r => r.json())
        .then(renderRows);
    }, 300);
  });
</script>
@endsection