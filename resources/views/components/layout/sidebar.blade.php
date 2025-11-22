<!-- resources/views/layouts/partials/sidebar.blade.php -->
<aside id="layout-menu" class="layout-menu menu-vertical bg-menu-theme">
  <div class="app-brand mt-3 px-3">
    <a href="{{ url('/') }}" class="app-brand-link">
      <span class="app-brand-text demo menu-text fw-bolder">Admin</span>
    </a>
  </div>

  <div class="menu-inner mt-3">
    <ul class="menu-inner py-1">
      <li class="menu-item {{ request()->is('category*') ? 'active' : '' }}">
        <a href="{{ route('category.index') }}" class="menu-link">
          <i class="menu-icon bi bi-tags"></i>
          <div>Kategori</div>
        </a>
      </li>
      <li class="menu-item {{ request()->is('product*') ? 'active' : '' }}">
        <a href="{{ route('product.index') }}" class="menu-link">
          <i class="menu-icon bi bi-bag"></i>
          <div>Produk</div>
        </a>
      </li>
      <li class="menu-item {{ request()->is('profile*') ? 'active' : '' }}">
        <a href="{{ route('profile.edit') }}" class="menu-link">
          <i class="menu-icon bi bi-person"></i>
          <div>Profile</div>
        </a>
      </li>
    </ul>
  </div>
</aside>