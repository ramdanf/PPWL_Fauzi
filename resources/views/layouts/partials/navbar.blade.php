<!-- resources/views/layouts/partials/navbar.blade.php -->
<nav class="layout-navbar navbar navbar-expand-xl navbar-detached bg-navbar-theme">
  <div class="container-xxl">
    <a class="navbar-brand fw-bold" href="{{ url('/') }}">UTS PPWL - Muhammad Ramdan Fauzi</a>

    <ul class="navbar-nav ms-auto align-items-center">
      <li class="nav-item me-3">
        <span class="badge bg-label-primary">Hi, {{ Auth::user()->name ?? 'User' }}</span>
      </li>
      <li class="nav-item">
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="btn btn-sm btn-outline-danger">
            <i class="bi bi-box-arrow-right me-1"></i> Logout
          </button>
        </form>
      </li>
    </ul>
  </div>
</nav>