<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>UTS PPWL</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">
    @include('components.layout.navbar')
    <div class="d-flex">
        @include('components.layout.sidebar')
        <main class="p-4 w-100">
            @yield('content')
        </main>
    </div>
    @include('components.layout.footer')
</body>
</html>