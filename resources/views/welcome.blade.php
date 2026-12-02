@extends('layouts.app')

@section('content')
@php
    $items = [
        ['Dompet Hitam', 'Kantin', '#1e293b'],
        ['Kunci Motor', 'Parkiran', '#334155'],
        ['Tas Ransel', 'Perpustakaan', '#0f172a'],
        ['HP Samsung', 'Gedung A', '#1e3a5f'],
        ['Jaket Biru', 'Aula', '#1e293b'],
        ['Botol Minum', 'Lab', '#27364b'],
        ['Kacamata', 'Masjid', '#334155'],
    ];
@endphp

<style>
    html { overflow-y: scroll; }
    body { overflow-x: clip; }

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