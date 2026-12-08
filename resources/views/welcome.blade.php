@extends('layouts.app')

@section('content')
<div style="min-height:calc(100vh - 10rem); display:grid; place-items:center; padding:1rem;">
  <div class="glass" style="max-width:460px; width:100%; padding:2.2rem 1.8rem; border-radius:24px; text-align:center;">
    <span style="display:inline-block; padding:.35rem .85rem; border-radius:999px; font-size:.78rem; font-weight:600; background:var(--accent-soft); color:var(--accent); margin-bottom:1rem;">
      Barang Hilang & Temuan
    </span>
    <h1 style="margin:0 0 .7rem; font-size:1.75rem; line-height:1.25; color:var(--text);">
      Temukan atau Laporkan Barang dengan Cepat
    </h1>
    <p style="margin:0 0 1.5rem; color:var(--muted); font-size:.95rem; line-height:1.55;">
      Masuk ke akunmu untuk melihat laporan terbaru, memposting barang hilang atau ditemukan, dan menghubungi pemiliknya.
    </p>
    @auth
      <a href="{{ route('beranda') }}" class="btn" style="display:inline-block; width:auto; padding:.8rem 2rem; text-decoration:none; background:var(--aurora); color:#fff; border:0;">
        Buka Beranda
      </a>
    @else
      <a href="{{ route('login') }}" class="btn" style="display:inline-block; width:auto; padding:.8rem 2rem; text-decoration:none; background:var(--aurora); color:#fff; border:0;">
        Masuk sekarang
      </a>
    @endauth
  </div>
</div>
@endsection
