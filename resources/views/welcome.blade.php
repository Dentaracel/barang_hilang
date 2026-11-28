@extends('layouts.app')

@section('content')
@php
    $items = [
        ['Dompet Hitam', 'Kantin', 'linear-gradient(135deg,#7f5af0,#16161a)'],
        ['Kunci Motor', 'Parkiran', 'linear-gradient(135deg,#ff6ec7,#2b1b2f)'],
        ['Tas Ransel', 'Perpustakaan', 'linear-gradient(135deg,#4facfe,#06141f)'],
        ['HP Samsung', 'Gedung A', 'linear-gradient(135deg,#43e97b,#0f2a1d)'],
        ['Jaket Biru', 'Aula', 'linear-gradient(135deg,#ff9a44,#2b1b2f)'],
        ['Botol Minum', 'Lab', 'linear-gradient(135deg,#fc6076,#1b1b2f)'],
        ['Kacamata', 'Masjid', 'linear-gradient(135deg,#a18cd1,#16161a)'],
    ];
@endphp

<style>
    /* Scrollbar selalu ada, jadi tengah layar sama di semua halaman */
    html { overflow-y: scroll; }
    body { overflow-x: clip; }

    /* Hero tidak boleh melebihi lebar layar */
    .home-wrap { width: 100%; max-width: 100%; overflow: hidden; }
    .home-wrap .hero {
        max-width: 100%;
        overflow-x: auto;
        justify-content: flex-start;
        scrollbar-width: none;
    }
    .home-wrap .hero::-webkit-scrollbar { display: none; }
    .home-wrap .hero-item { flex: none; }

    @media (min-width: 1000px) {
        .home-wrap .hero { justify-content: center; }
    }
</style>

<div class="home-wrap">
    <section class="hero">
        @foreach (array_slice($items, 0, 5) as $i => $it)
            <div class="hero-item {{ $i === 2 ? 'active' : '' }}" style="background: {{ $it[2] }}">
                <span class="badge">{{ $it[1] }}</span>
                <div class="title">{{ $it[0] }}</div>
            </div>
        @endforeach
    </section>

    <div class="tabs">
        <button class="tab active">Terbaru</button>
        <button class="tab">Hilang</button>
        <button class="tab">Ditemukan</button>
        <button class="tab">Semua</button>
    </div>

    <section class="cards">
        @foreach ($items as $it)
            <div class="card" style="background: {{ $it[2] }}">
                <div class="info">
                    <b>{{ $it[0] }}</b>
                    <small>{{ $it[1] }}</small>
                </div>
            </div>
        @endforeach
    </section>
</div>
@endsection