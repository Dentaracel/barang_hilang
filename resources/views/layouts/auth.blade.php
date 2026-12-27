<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Barang Hilang')</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">
    <link rel="preload" as="image" href="{{ asset('images/bg-pattern.jpg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="position:relative;isolation:isolate;">
    <div aria-hidden="true" style="position:fixed;inset:0;z-index:-2;pointer-events:none;background:#FFF9F0 url('{{ asset('images/bg-pattern.jpg') }}') center / cover no-repeat;opacity:0.24;filter:saturate(0.55);"></div>
    <main class="auth-page">
        @yield('content')
    </main>
</body>
</html>