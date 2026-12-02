@php
    $current = request()->route()?->getName();
    $backMap = [
        'profil.publik' => 'pencarian',  // profil orang lain -> pencarian
        'pengaturan'    => 'profil',     // pengaturan -> profil sendiri
    ];
    $showBack = isset($backMap[$current]);
    $backRoute = $backMap[$current] ?? 'home';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Barang Hilang')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=DM+Serif+Display&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        html { overflow-y: scroll; }
        body { overflow-x: clip; }

        .back-wrap {
            position: fixed;
            top: calc(1rem + env(safe-area-inset-top));
            left: 1rem;
            z-index: 90;
        }
        .back-btn {
            display: inline-flex; align-items: center; gap: .35rem;
            padding: .5rem 1rem .5rem .7rem; border-radius: 999px;
            color: #fff; text-decoration: none; font-weight: 500; font-size: .9rem;
            background: hsl(0 0% 100% / .08);
            backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);
            border: 1px solid hsl(0 0% 100% / .18);
            box-shadow: inset 0 1px 0 hsl(0 0% 100% / .2);
            transition: background .25s, transform .25s;
        }
        .back-btn { color: var(--text); background: linear-gradient(135deg, hsl(260 90% 70%), hsl(220 90% 65%)); box-shadow: var(--shadow); backdrop-filter: none; }
        .back-btn:hover { background: var(--accent-soft); }
        .page-main { padding-top: 4rem; }
        body {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif !important;
            -webkit-font-smoothing: antialiased;
            letter-spacing: -0.005em;
        }
        h1, h2 {
            font-family: 'DM Serif Display', Georgia, serif;
            font-weight: 400;
            letter-spacing: -0.01em;
        }
        button, input, select, textarea { font-family: inherit; }
    </style>
</head>
<body>
    <main class="container page-main">
                @if ($showBack)
            <div class="back-wrap">
                <a href="{{ route($backRoute) }}" class="back-btn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
                    Kembali
                </a>
            </div>
        @endif

        @yield('content')
    </main>

    <nav class="bottom-nav" id="bottomNav">
        <span class="nav-indicator" id="navIndicator"></span>

        {{-- Beranda --}}
        <a href="/" class="nav-item {{ request()->is('/') ? 'active' : '' }}" title="Beranda">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6h-6v6H4a1 1 0 0 1-1-1z"/></svg>
        </a>

        {{-- Pencarian --}}
        <a href="{{ route('pencarian') }}" class="nav-item {{ request()->is('pencarian*') ? 'active' : '' }}" title="Pencarian">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
        </a>

        {{-- Posting (tengah) --}}
        <a href="#" class="nav-item nav-center" title="Posting">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
        </a>

        {{-- Chating --}}
        <a href="#" class="nav-item {{ request()->is('chat*') ? 'active' : '' }}" title="Chating">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/></svg>
        </a>

        {{-- Profil --}}
        @auth
            <a href="{{ route('profil') }}" class="nav-item {{ request()->is('profil') ? 'active' : '' }}" title="Profil">
        @else
            <a href="{{ route('login') }}" class="nav-item" title="Profil">
        @endauth
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
        </a>
    </nav>
</body>
</html>