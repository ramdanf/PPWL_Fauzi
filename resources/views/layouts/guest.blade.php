<!DOCTYPE html>
<html lang="id" class="light-style" dir="ltr" data-theme="theme-default">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>@yield('title', 'Auth')</title>

  <!-- Sneat CSS -->
  <link rel="stylesheet" href="{{ asset('sneat/assets/vendor/css/core.css') }}">
  <link rel="stylesheet" href="{{ asset('sneat/assets/vendor/css/theme-default.css') }}">
  <link rel="stylesheet" href="{{ asset('sneat/assets/css/demo.css') }}">
</head>
<body>
  <div class="container-xxl d-flex justify-content-center align-items-center" style="min-height:100vh;">
    <div class="w-100" style="max-width:500px;">
      @yield('content')
    </div>
  </div>

  <!-- Sneat JS -->
  <script src="{{ asset('sneat/assets/vendor/js/helpers.js') }}"></script>
  <script src="{{ asset('sneat/assets/js/config.js') }}"></script>
  <script src="{{ asset('sneat/assets/vendor/js/bootstrap.js') }}"></script>
</body>
</html>