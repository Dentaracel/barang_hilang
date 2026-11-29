<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') - Barang Hilang</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        html { overflow-y: scroll; }
        body { overflow-x: clip; }

        .adm-bar {
            position: sticky; top: 1rem; z-index: 50;
            max-width: 1100px; margin: 1rem auto 1.5rem;
            padding: .7rem 1.2rem;
            display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap;
        }
        .adm-logo { font-weight: 800; letter-spacing: -.3px; }
        .adm-logo small {
            margin-left: .5rem; padding: .15rem .55rem; border-radius: 99px; font-size: .7rem; font-weight: 600;
            background: hsl(0 85% 55% / .3); border: 1px solid hsl(0 90% 70% / .4);
        }
        .adm-menu { display: flex; gap: .3rem; flex-wrap: wrap; }
        .adm-menu a {
            padding: .5rem 1rem; border-radius: 99px; color: #fff; text-decoration: none;
            font-weight: 500; opacity: .85; transition: background .25s, opacity .25s;
        }
        .adm-menu a:hover { background: hsl(0 0% 100% / .14); opacity: 1; }
        .adm-menu a.active { background: hsl(0 0% 100% / .22); opacity: 1; }
        .adm-out {
            padding: .5rem 1rem; border-radius: 99px; color: #fff; cursor: pointer; font-weight: 600;
            background: hsl(0 85% 55% / .25); border: 1px solid hsl(0 90% 70% / .4);
        }
        .adm-out:hover { background: hsl(0 85% 55% / .4); }
        .adm-main { max-width: 1100px; margin: 0 auto; padding: 0 1rem 3rem; }
    </style>
</head>
<body>
    <header class="adm-bar glass">
        <span class="adm-logo">BARANG HILANG <small>ADMIN</small></span>

        <nav class="adm-menu">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
            {{-- Tambah menu admin lain di sini, mis. Pengguna, Laporan --}}
        </nav>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="adm-out">Keluar</button>
        </form>
    </header>

    <main class="adm-main">
        @yield('content')
    </main>
</body>
</html>