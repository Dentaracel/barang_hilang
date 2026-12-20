@extends('layouts.app')

@section('content')
@php
  $u = auth()->user();
  $totalPosts = max(1, $totalHilang + $totalDitemukan);
  $hilangPct = round(($totalHilang / $totalPosts) * 100);
  $temuanPct = 100 - $hilangPct;
@endphp

<style>
  .page-main { padding-top: 1.25rem !important; max-width: 1240px !important; }
  .top-bar { display: none !important; }

  .adm-shell {
    display: grid;
    grid-template-columns: 230px 1fr;
    gap: 1.25rem;
    min-height: calc(100vh - 2.5rem);
  }

  /* Sidebar */
  .adm-side {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 1.25rem 1rem;
    border-radius: 22px;
    background: var(--card);
    border: 1px solid var(--line);
    box-shadow: var(--glass-shadow);
    position: sticky;
    top: 1.25rem;
    height: calc(100vh - 2.5rem);
  }
  .adm-brand {
    display: flex; align-items: center; gap: .6rem;
    font-weight: 800; font-size: 1.08rem; color: var(--text);
    text-decoration: none; padding: .25rem .5rem 1.25rem;
  }
  .adm-nav { display: grid; gap: .3rem; }
  .adm-nav a {
    display: flex; align-items: center; gap: .7rem;
    padding: .65rem .85rem; border-radius: 12px;
    color: var(--muted); text-decoration: none;
    font-size: .9rem; font-weight: 600;
    transition: background .2s, color .2s;
  }
  .adm-nav a svg { width: 18px; height: 18px; flex: none; }
  .adm-nav a:hover { background: rgb(255 255 255 / 0.05); color: var(--text); }
  .adm-nav a.active {
    background: var(--accent-soft);
    color: #60a5fa;
    border: 1px solid rgb(59 130 246 / 0.25);
  }
  .adm-side-box {
    padding: 1rem;
    border-radius: 16px;
    background: linear-gradient(145deg, rgb(37 99 235 / 0.18), rgb(15 23 42 / 0.9));
    border: 1px solid rgb(59 130 246 / 0.3);
  }
  .adm-side-box h4 { margin: 0 0 .3rem; font-size: .92rem; color: var(--text); }
  .adm-side-box p { margin: 0 0 .85rem; font-size: .78rem; color: var(--muted); line-height: 1.45; }
  .adm-side-btn {
    display: block; text-align: center; padding: .55rem .8rem;
    border-radius: 10px; background: var(--aurora); color: #fff;
    text-decoration: none; font-size: .82rem; font-weight: 600;
  }

  /* Main Area */
  .adm-main { display: flex; flex-direction: column; gap: 1.1rem; min-width: 0; }

  .adm-topbar {
    display: flex; align-items: center; justify-content: space-between; gap: 1rem;
    flex-wrap: wrap;
  }
  .adm-topbar h1 { margin: 0; font-size: 1.55rem; font-weight: 800; color: var(--text); }
  .adm-topbar p { margin: .2rem 0 0; font-size: .86rem; color: var(--muted); }
  .adm-top-right { display: flex; align-items: center; gap: .65rem; }
  .adm-date-pill {
    display: inline-flex; align-items: center; gap: .45rem;
    padding: .48rem .85rem; border-radius: 12px;
    background: var(--card); border: 1px solid var(--line);
    color: var(--text); font-size: .82rem; font-weight: 600;
  }
  .adm-avatar {
    width: 38px; height: 38px; border-radius: 50%;
    display: grid; place-items: center; font-weight: 700; color: #fff;
    background: var(--aurora); border: 2px solid rgb(59 130 246 / 0.45);
  }

  /* 4 KPI Cards */
  .adm-kpis {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: .9rem;
  }
  .adm-kpi {
    padding: 1.1rem 1.15rem;
    border-radius: 18px;
    background: var(--card);
    border: 1px solid var(--line);
    box-shadow: var(--shadow);
  }
  .adm-kpi-icon {
    width: 32px; height: 32px; border-radius: 10px;
    display: grid; place-items: center;
    background: var(--accent-soft); color: #60a5fa;
    margin-bottom: .65rem;
  }
  .adm-kpi-label { font-size: .8rem; color: var(--muted); font-weight: 500; }
  .adm-kpi-val { font-size: 1.65rem; font-weight: 800; color: var(--text); margin: .2rem 0; }
  .adm-kpi-sub { font-size: .76rem; font-weight: 600; color: var(--success); }

  /* Middle Charts Row */
  .adm-mid {
    display: grid;
    grid-template-columns: 1.65fr 1fr;
    gap: 1rem;
  }
  .adm-card {
    padding: 1.2rem;
    border-radius: 20px;
    background: var(--card);
    border: 1px solid var(--line);
    box-shadow: var(--shadow);
    min-width: 0;
  }
  .adm-card-head {
    display: flex; align-items: center; justify-content: space-between;
    margin-bottom: .85rem;
  }
  .adm-card-head h3 { margin: 0; font-size: 1rem; font-weight: 700; color: var(--text); }
  .adm-donut-wrap {
    display: flex; align-items: center; gap: 1.25rem; flex-wrap: wrap; justify-content: center;
    padding: .5rem 0;
  }
  .adm-donut {
    width: 136px; height: 136px; border-radius: 50%;
    background: conic-gradient(#f87171 0% {{ $hilangPct }}%, #34d399 {{ $hilangPct }}% 100%);
    display: grid; place-items: center; position: relative;
  }
  .adm-donut-inner {
    width: 90px; height: 90px; border-radius: 50%;
    background: var(--card-solid);
    display: grid; place-items: center; text-align: center;
  }
  .adm-legend { display: grid; gap: .55rem; font-size: .84rem; }
  .adm-legend-item { display: flex; align-items: center; gap: .5rem; color: var(--text); }
  .adm-dot { width: 10px; height: 10px; border-radius: 50%; flex: none; }

  /* Bottom Row */
  .adm-bot {
    display: grid;
    grid-template-columns: 1.5fr 1fr;
    gap: 1rem;
  }
  .adm-table { width: 100%; border-collapse: collapse; font-size: .85rem; }
  .adm-table th {
    text-align: left; color: var(--muted); font-weight: 600;
    padding: .5rem .4rem; border-bottom: 1px solid var(--line);
  }
  .adm-table td {
    padding: .65rem .4rem; border-bottom: 1px solid var(--line-soft); color: var(--text);
  }
  .adm-table tr:last-child td { border-bottom: 0; }
  .adm-badge {
    padding: .2rem .55rem; border-radius: 999px; font-size: .72rem; font-weight: 600;
  }
  .adm-badge.kehilangan { background: rgb(248 113 113 / 0.14); color: var(--danger); }
  .adm-badge.ditemukan { background: rgb(52 211 153 / 0.14); color: var(--success); }

  .adm-bar-row { margin-bottom: .9rem; }
  .adm-bar-row:last-child { margin-bottom: 0; }
  .adm-bar-top { display: flex; justify-content: space-between; font-size: .84rem; margin-bottom: .35rem; }
  .adm-bar-track { height: 8px; border-radius: 999px; background: rgb(255 255 255 / 0.08); overflow: hidden; }
  .adm-bar-fill {
    height: 100%; border-radius: 999px; background: var(--aurora);
    transition: width 1s cubic-bezier(.16, 1, .3, 1);
  }

  /* Per-section tailored animations */
  @keyframes admKpiIn {
    from { opacity: 0; transform: translateY(14px) scale(.97); }
    to { opacity: 1; transform: none; }
  }
  .adm-kpi { animation: admKpiIn .65s cubic-bezier(.16, 1, .3, 1) backwards; }
  .adm-kpi:nth-child(1) { animation-delay: .05s; }
  .adm-kpi:nth-child(2) { animation-delay: .12s; }
  .adm-kpi:nth-child(3) { animation-delay: .19s; }
  .adm-kpi:nth-child(4) { animation-delay: .26s; }

  @keyframes admAreaIn {
    from { opacity: 0; }
    to { opacity: 1; }
  }
  @keyframes admDotPop {
    0% { opacity: 0; transform: scale(0); }
    70% { opacity: 1; transform: scale(1.25); }
    100% { opacity: 1; transform: scale(1); }
  }
  .adm-chart-area { opacity: 0; animation: admAreaIn .9s .45s ease forwards; }
  .adm-chart-dot {
    opacity: 0;
    transform-origin: 310px 65px;
    animation: admDotPop .5s .95s cubic-bezier(.16, 1, .3, 1) forwards;
  }

  @keyframes admRowIn {
    from { opacity: 0; transform: translateX(-16px); }
    to { opacity: 1; transform: none; }
  }
  .adm-table tbody tr {
    animation: admRowIn .55s cubic-bezier(.16, 1, .3, 1) backwards;
  }
  .adm-table tbody tr:nth-child(1) { animation-delay: .25s; }
  .adm-table tbody tr:nth-child(2) { animation-delay: .35s; }
  .adm-table tbody tr:nth-child(3) { animation-delay: .45s; }
  .adm-table tbody tr:nth-child(4) { animation-delay: .55s; }
  .adm-table tbody tr:nth-child(5) { animation-delay: .65s; }

  @media (prefers-reduced-motion: reduce) {
    .adm-kpi, .adm-chart-area, .adm-chart-dot, .adm-table tbody tr { animation: none; opacity: 1; transform: none; }
    .adm-bar-fill { transition: none; }
  }

  @media (max-width: 960px) {
    .adm-shell { grid-template-columns: 1fr; }
    .adm-side { position: static; height: auto; }
    .adm-kpis { grid-template-columns: repeat(2, 1fr); }
    .adm-mid, .adm-bot { grid-template-columns: 1fr; }
  }
</style>

<div class="adm-shell">
  <aside class="adm-side">
    <div>
      <a href="{{ route('beranda') }}" class="adm-brand">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#38bdf8" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
        <span>Cari<span style="color:#38bdf8;">Barang</span></span>
      </a>
      <nav class="adm-nav">
        <a href="{{ route('admin.dashboard') }}" class="active">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6h-6v6H4a1 1 0 0 1-1-1z"/></svg>
          Dashboard
        </a>
        <a href="{{ route('admin.pengguna') }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
          Pengguna
        </a>
        <a href="{{ route('admin.laporan') }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
          Laporan
        </a>
        <a href="{{ route('pengaturan') }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09a1.65 1.65 0 0 0-1-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09a1.65 1.65 0 0 0 1.51-1 1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33h0a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51h0a1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82v0a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
          Pengaturan
        </a>
      </nav>
    </div>

    <div class="adm-side-box">
      <h4>Mode Admin</h4>
      <p>Pantau laporan dan aktivitas komunitas secara real-time.</p>
      <a href="{{ route('profil') }}" class="adm-side-btn">Kembali ke Profil</a>
    </div>
  </aside>

  <section class="adm-main">
    <div class="adm-topbar">
      <div>
        <h1>Hey, {{ $u->name }}</h1>
        <p>Ringkasan performa & laporan CariBarang hari ini.</p>
      </div>
      <div class="adm-top-right">
        <div class="adm-date-pill">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
          <span>{{ now()->locale('id')->translatedFormat('d M Y') }}</span>
        </div>
        <div class="adm-avatar" @if($u->avatar) style="background:url('{{ asset('storage/'.$u->avatar) }}') center/cover" @endif>
          @unless($u->avatar) {{ strtoupper(mb_substr($u->name, 0, 1)) }} @endunless
        </div>
      </div>
    </div>

    <div class="adm-kpis">
      <div class="adm-kpi">
        <div class="adm-kpi-icon"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg></div>
        <div class="adm-kpi-label">Total User</div>
        <div class="adm-kpi-val js-count-up" data-count="{{ $totalUsers }}">{{ $totalUsers }}</div>
        <div class="adm-kpi-sub">Pengguna terdaftar</div>
      </div>
      <div class="adm-kpi">
        <div class="adm-kpi-icon" style="color:var(--danger); background:rgb(248 113 113 / 0.14);"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg></div>
        <div class="adm-kpi-label">Barang Hilang</div>
        <div class="adm-kpi-val js-count-up" data-count="{{ $totalHilang }}">{{ $totalHilang }}</div>
        <div class="adm-kpi-sub" style="color:var(--danger);">{{ $hilangPct }}% dari laporan</div>
      </div>
      <div class="adm-kpi">
        <div class="adm-kpi-icon" style="color:var(--success); background:rgb(52 211 153 / 0.14);"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></div>
        <div class="adm-kpi-label">Barang Temuan</div>
        <div class="adm-kpi-val js-count-up" data-count="{{ $totalDitemukan }}">{{ $totalDitemukan }}</div>
        <div class="adm-kpi-sub">{{ $temuanPct }}% dari laporan</div>
      </div>
      <div class="adm-kpi">
        <div class="adm-kpi-icon"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></div>
        <div class="adm-kpi-label">Total Komentar</div>
        <div class="adm-kpi-val js-count-up" data-count="{{ $totalComments }}">{{ $totalComments }}</div>
        <div class="adm-kpi-sub">Interaksi aktif</div>
      </div>
    </div>

    <div class="adm-mid">
      <div class="adm-card">
        <div class="adm-card-head">
          <h3>Pertumbuhan Aktivitas</h3>
          <span style="font-size:.8rem; color:var(--success); font-weight:600;">{{ $totalHilang + $totalDitemukan }} Laporan</span>
        </div>
        <svg viewBox="0 0 500 160" style="width:100%; height:160px; display:block;">
          <defs>
            <linearGradient id="admGrad" x1="0" y1="0" x2="0" y2="1">
              <stop offset="0%" stop-color="#3b82f6" stop-opacity="0.38"/>
              <stop offset="100%" stop-color="#3b82f6" stop-opacity="0"/>
            </linearGradient>
          </defs>
          <path class="adm-chart-area" d="M0,130 C60,120 90,85 150,90 C210,95 250,55 310,65 C370,75 420,30 500,22 L500,160 L0,160 Z" fill="url(#admGrad)"/>
          <path id="admChartLine" d="M0,130 C60,120 90,85 150,90 C210,95 250,55 310,65 C370,75 420,30 500,22" fill="none" stroke="#60a5fa" stroke-width="3" stroke-linecap="round"/>
          <circle class="adm-chart-dot" cx="310" cy="65" r="5" fill="#fff" stroke="#3b82f6" stroke-width="3"/>
        </svg>
      </div>

      <div class="adm-card">
        <div class="adm-card-head">
          <h3>Distribusi Laporan</h3>
        </div>
        <div class="adm-donut-wrap">
          <div class="adm-donut" id="admDonut" data-hilang="{{ $hilangPct }}">
            <div class="adm-donut-inner">
              <div>
                <div class="js-count-up" data-count="{{ $totalHilang + $totalDitemukan }}" style="font-size:1.2rem; font-weight:800; color:var(--text);">{{ $totalHilang + $totalDitemukan }}</div>
                <div style="font-size:.72rem; color:var(--muted);">Total</div>
              </div>
            </div>
          </div>
          <div class="adm-legend">
            <div class="adm-legend-item"><span class="adm-dot" style="background:#f87171;"></span>Barang Hilang ({{ $hilangPct }}%)</div>
            <div class="adm-legend-item"><span class="adm-dot" style="background:#34d399;"></span>Barang Temuan ({{ $temuanPct }}%)</div>
          </div>
        </div>
      </div>
    </div>

    <div class="adm-bot">
      <div class="adm-card">
        <div class="adm-card-head">
          <h3>Postingan Terbaru</h3>
        </div>
        <table class="adm-table">
          <thead>
            <tr>
              <th>Judul</th>
              <th>Pengguna</th>
              <th>Tipe</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($recentPosts->take(5) as $p)
              <tr>
                <td style="font-weight:600;">{{ \Illuminate\Support\Str::limit($p->judul ?: $p->deskripsi, 34) }}</td>
                <td style="color:var(--muted);">{{ '@'.($p->user?->username ?? '-') }}</td>
                <td><span class="adm-badge {{ $p->jenis }}">{{ $p->jenis === 'ditemukan' ? 'Temuan' : 'Hilang' }}</span></td>
              </tr>
            @empty
              <tr><td colspan="3" style="text-align:center; color:var(--muted);">Belum ada postingan.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="adm-card">
        <div class="adm-card-head">
          <h3>Ringkasan</h3>
        </div>
        <div class="adm-bar-row">
          <div class="adm-bar-top"><span>Barang Hilang</span><b>{{ $hilangPct }}%</b></div>
          <div class="adm-bar-track"><div class="adm-bar-fill js-bar-fill" data-width="{{ $hilangPct }}%" style="width:{{ $hilangPct }}%; background:var(--danger);"></div></div>
        </div>
        <div class="adm-bar-row">
          <div class="adm-bar-top"><span>Barang Temuan</span><b>{{ $temuanPct }}%</b></div>
          <div class="adm-bar-track"><div class="adm-bar-fill js-bar-fill" data-width="{{ $temuanPct }}%" style="width:{{ $temuanPct }}%; background:var(--success);"></div></div>
        </div>
        <div class="adm-bar-row">
          <div class="adm-bar-top"><span>Komentar</span><b>{{ $totalComments }}</b></div>
          <div class="adm-bar-track"><div class="adm-bar-fill js-bar-fill" data-width="{{ min(100, $totalComments * 5) }}%" style="width:{{ min(100, $totalComments * 5) }}%;"></div></div>
        </div>
      </div>
    </div>
  </section>
</div>

<script>
  (function () {
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReduced) return;

    const duration = 900;
    document.querySelectorAll('.js-count-up').forEach((el) => {
      const target = Number(el.dataset.count) || 0;
      if (target <= 0) {
        el.textContent = '0';
        return;
      }

      el.textContent = '0';
      const startTime = performance.now();

      const step = (now) => {
        const progress = Math.min((now - startTime) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        const value = Math.round(eased * target);
        el.textContent = value.toLocaleString('id-ID');

        if (progress < 1) {
          requestAnimationFrame(step);
        } else {
          el.textContent = target.toLocaleString('id-ID');
        }
      };

      requestAnimationFrame(step);
    });

    // 1. Line chart draw from left to right
    const line = document.getElementById('admChartLine');
    if (line && typeof line.getTotalLength === 'function') {
      const len = line.getTotalLength();
      line.style.strokeDasharray = `${len}`;
      line.style.strokeDashoffset = `${len}`;
      line.style.transition = 'stroke-dashoffset 1.15s .15s cubic-bezier(.16, 1, .3, 1)';
      requestAnimationFrame(() => {
        requestAnimationFrame(() => {
          line.style.strokeDashoffset = '0';
        });
      });
    }

    // 2. Donut chart circular sweep animation
    const donut = document.getElementById('admDonut');
    if (donut) {
      const targetPct = Math.max(0, Math.min(100, Number(donut.dataset.hilang) || 0));
      const sweepDuration = 1000;
      const sweepStart = performance.now() + 120;

      const sweep = (now) => {
        if (now < sweepStart) {
          donut.style.background = 'conic-gradient(rgb(255 255 255 / 0.08) 0% 100%)';
          requestAnimationFrame(sweep);
          return;
        }
        const p = Math.min((now - sweepStart) / sweepDuration, 1);
        const eased = 1 - Math.pow(1 - p, 3);
        const angle = eased * 100;
        const redEnd = Math.min(angle, targetPct);
        const greenEnd = angle;
        donut.style.background = `conic-gradient(#f87171 0% ${redEnd}%, #34d399 ${redEnd}% ${greenEnd}%, rgb(255 255 255 / 0.08) ${greenEnd}% 100%)`;
        if (p < 1) {
          requestAnimationFrame(sweep);
        } else {
          donut.style.background = `conic-gradient(#f87171 0% ${targetPct}%, #34d399 ${targetPct}% 100%)`;
        }
      };
      requestAnimationFrame(sweep);
    }

    // 3. Summary bars grow from left to right
    const bars = document.querySelectorAll('.js-bar-fill');
    bars.forEach((bar) => {
      bar.style.width = '0%';
    });
    bars.forEach((bar, idx) => {
      setTimeout(() => {
        bar.style.width = bar.dataset.width || '0%';
      }, 220 + idx * 140);
    });
  })();
</script>
@endsection
