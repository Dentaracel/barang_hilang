<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Barang Hilang')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>html { overflow-y: scroll; } body { overflow-x: clip; }</style>
</head>
<body>
    <main class="container page-main">
        @yield('content')
    </main>

    <nav class="bottom-nav" id="bottomNav">
        <span class="nav-indicator" id="navIndicator"></span>

        {{-- Beranda --}}
        <a href="/" class="nav-item {{ request()->is('/') ? 'active' : '' }}" title="Beranda">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6h-6v6H4a1 1 0 0 1-1-1z"/></svg>
        </a>

        {{-- Pencarian --}}
        <a href="#" class="nav-item {{ request()->is('pencarian*') ? 'active' : '' }}" title="Pencarian">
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