<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Barang Hilang')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="navbar">
        <div class="container">
            <span class="logo">BARANG HILANG</span>
            <nav class="menu">
                <a href="/">Beranda</a>
                <a href="#">Hilang</a>
                <a href="#">Ditemukan</a>
                <a href="#">Lapor</a>
            </nav>
            <div class="avatar">👤</div>
        </div>
    </header>

    <main class="container">
        @yield('content')
    </main>
</body>
</html>