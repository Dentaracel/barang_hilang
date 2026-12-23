@extends('layouts.app')

@section('content')
@php $me = auth()->user(); @endphp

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

  /* Main */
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
    flex: none;
  }

  .adm-alert {
    padding: .75rem 1rem;
    border-radius: 12px;
    font-size: .88rem;
    font-weight: 500;
  }
  .adm-alert.ok { background: rgb(52 211 153 / 0.14); color: var(--success); border: 1px solid rgb(52 211 153 / 0.3); }
  .adm-alert.err { background: rgb(248 113 113 / 0.14); color: var(--danger); border: 1px solid rgb(248 113 113 / 0.3); }

  /* 3 KPI cards */
  .adm-kpis-3 {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: .9rem;
  }
  .adm-kpi {
    padding: 1.1rem 1.15rem;
    border-radius: 18px;
    background: var(--card);
    border: 1px solid var(--line);
    box-shadow: var(--shadow);
    animation: admKpiIn .6s cubic-bezier(.16, 1, .3, 1) backwards;
  }
  .adm-kpi:nth-child(1) { animation-delay: .05s; }
  .adm-kpi:nth-child(2) { animation-delay: .12s; }
  .adm-kpi:nth-child(3) { animation-delay: .19s; }
  .adm-kpi-icon {
    width: 32px; height: 32px; border-radius: 10px;
    display: grid; place-items: center;
    background: var(--accent-soft); color: #60a5fa;
    margin-bottom: .65rem;
  }
  .adm-kpi-label { font-size: .8rem; color: var(--muted); font-weight: 500; }
  .adm-kpi-val { font-size: 1.65rem; font-weight: 800; color: var(--text); margin: .2rem 0 0; }

  /* Search & filter */
  .adm-controls {
    display: flex; align-items: center; justify-content: space-between;
    gap: .75rem; flex-wrap: wrap;
  }
  .adm-search {
    display: flex; gap: .5rem; flex: 1; min-width: 240px; max-width: 440px;
  }
  .adm-search .input { flex: 1; padding: .58rem .9rem; }
  .adm-search .btn {
    width: auto; padding: .58rem 1.1rem;
    background: var(--aurora); color: #fff; border: 0; border-radius: 12px;
  }
  .adm-filters { display: flex; gap: .45rem; flex-wrap: wrap; }
  .adm-filter {
    padding: .5rem .95rem; border-radius: 999px;
    text-decoration: none; font-size: .84rem; font-weight: 600;
    color: var(--muted); background: var(--card); border: 1px solid var(--line);
    transition: background .2s, color .2s, border-color .2s;
  }
  .adm-filter:hover { color: var(--text); }
  .adm-filter.active {
    background: var(--aurora); color: #fff; border-color: transparent;
    box-shadow: 0 4px 12px rgb(37 99 235 / 0.28);
  }

  /* Table card */
  .adm-card {
    padding: 1.2rem;
    border-radius: 20px;
    background: var(--card);
    border: 1px solid var(--line);
    box-shadow: var(--shadow);
    min-width: 0;
  }
  .adm-table-wrap { overflow-x: auto; }
  .adm-table { width: 100%; border-collapse: collapse; font-size: .86rem; min-width: 680px; }
  .adm-table th {
    text-align: left; color: var(--muted); font-weight: 600;
    padding: .6rem .5rem; border-bottom: 1px solid var(--line);
    white-space: nowrap;
  }
  .adm-table td {
    padding: .75rem .5rem; border-bottom: 1px solid var(--line-soft);
    color: var(--text); vertical-align: middle;
  }
  .adm-table tr:last-child td { border-bottom: 0; }
  .adm-user-cell { display: flex; align-items: center; gap: .65rem; min-width: 0; }
  .adm-user-ava {
    width: 36px; height: 36px; border-radius: 50%; flex: none;
    display: grid; place-items: center; font-weight: 700; font-size: .85rem; color: #fff;
    background: var(--aurora);
  }
  .adm-user-name { font-weight: 600; color: var(--text); white-space: nowrap; }
  .adm-user-un { font-size: .78rem; color: var(--muted); }

  .adm-badge {
    display: inline-block; padding: .22rem .6rem; border-radius: 999px;
    font-size: .73rem; font-weight: 600;
  }
  .adm-badge.admin { background: var(--accent-soft); color: #60a5fa; border: 1px solid rgb(59 130 246 / 0.3); }
  .adm-badge.user { background: rgb(52 211 153 / 0.14); color: var(--success); }

  .adm-actions { display: flex; align-items: center; gap: .45rem; white-space: nowrap; }
  .adm-act-btn {
    display: inline-flex; align-items: center; gap: .3rem;
    padding: .38rem .7rem; border-radius: 9px;
    font-size: .78rem; font-weight: 600; text-decoration: none;
    border: 1px solid var(--line); background: var(--card-solid); color: var(--text);
    cursor: pointer; transition: background .2s, border-color .2s;
  }
  .adm-act-btn:hover { background: var(--accent-soft); border-color: rgb(59 130 246 / 0.4); color: #60a5fa; }
  .adm-act-btn.danger { color: var(--danger); border-color: rgb(248 113 113 / 0.25); background: rgb(248 113 113 / 0.08); }
  .adm-act-btn.danger:hover { background: rgb(248 113 113 / 0.18); border-color: rgb(248 113 113 / 0.45); color: var(--danger); }

  /* Pagination */
  .adm-pagination { margin-top: 1rem; display: flex; justify-content: flex-end; gap: .4rem; flex-wrap: wrap; }
  .adm-page-link {
    padding: .4rem .75rem; border-radius: 9px; font-size: .82rem; font-weight: 600;
    color: var(--muted); background: var(--card-solid); border: 1px solid var(--line);
    text-decoration: none;
  }
  .adm-page-link.active { background: var(--aurora); color: #fff; border-color: transparent; }
  .adm-page-link.disabled { opacity: .4; pointer-events: none; }

  /* Confirm delete modal */
  .adm-overlay {
    position: fixed; inset: 0; z-index: 300;
    display: grid; place-items: center; padding: 1rem;
    background: rgb(6 9 19 / 0.72); backdrop-filter: blur(6px);
    opacity: 0; visibility: hidden; transition: opacity .22s ease, visibility .22s ease;
  }
  .adm-overlay.show { opacity: 1; visibility: visible; }
  .adm-modal {
    width: 100%; max-width: 390px; padding: 1.5rem; text-align: center;
    border-radius: 20px; background: var(--card-solid); border: 1px solid var(--line);
    box-shadow: var(--glass-shadow);
    transform: translateY(14px) scale(.96); transition: transform .25s cubic-bezier(.16, 1, .3, 1);
  }
  .adm-overlay.show .adm-modal { transform: none; }
  .adm-modal h2 { margin: 0 0 .45rem; font-size: 1.2rem; color: var(--text); }
  .adm-modal p { margin: 0 0 1.25rem; color: var(--muted); font-size: .88rem; line-height: 1.5; }
  .adm-modal-actions { display: flex; gap: .65rem; }
  .adm-modal-actions button {
    flex: 1; padding: .7rem; border-radius: 12px; font-weight: 600; cursor: pointer; font-family: inherit;
  }
  .adm-modal-cancel { background: var(--card); color: var(--text); border: 1px solid var(--line); }
  .adm-modal-confirm { background: #dc2626; color: #fff; border: 0; }

  /* Animations */
  @keyframes admKpiIn {
    from { opacity: 0; transform: translateY(14px) scale(.97); }
    to { opacity: 1; transform: none; }
  }
  @keyframes admRowIn {
    from { opacity: 0; transform: translateX(-16px); }
    to { opacity: 1; transform: none; }
  }
  .adm-table tbody tr { animation: admRowIn .5s cubic-bezier(.16, 1, .3, 1) backwards; }
  .adm-table tbody tr:nth-child(1) { animation-delay: .06s; }
  .adm-table tbody tr:nth-child(2) { animation-delay: .11s; }
  .adm-table tbody tr:nth-child(3) { animation-delay: .16s; }
  .adm-table tbody tr:nth-child(4) { animation-delay: .21s; }
  .adm-table tbody tr:nth-child(5) { animation-delay: .26s; }
  .adm-table tbody tr:nth-child(n+6) { animation-delay: .31s; }

  @media (prefers-reduced-motion: reduce) {
    .adm-kpi, .adm-table tbody tr { animation: none; opacity: 1; transform: none; }
  }
  @media (max-width: 960px) {
    .adm-shell { grid-template-columns: 1fr; }
    .adm-side { position: static; height: auto; }
    .adm-kpis-3 { grid-template-columns: 1fr; }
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
        <a href="{{ route('admin.dashboard') }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6h-6v6H4a1 1 0 0 1-1-1z"/></svg>
          Dashboard
        </a>
        <a href="{{ route('admin.pengguna') }}" class="active">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
          Pengguna
        </a>
        <a href="{{ route('admin.laporan') }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
          Laporan
        </a>
        <a href="{{ route('admin.pemberitahuan') }}" class="{{ request()->routeIs('admin.pemberitahuan*') ? 'active' : '' }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
          Pemberitahuan
        </a>
        <a href="{{ route('admin.cs') }}" class="{{ request()->routeIs('admin.cs*') ? 'active' : '' }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 18v-6a9 9 0 0 1 18 0v6"/><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/></svg>
          Customer Service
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
        <h1>Pengguna</h1>
        <p>Kelola seluruh akun terdaftar di CariBarang.</p>
      </div>
      <div class="adm-top-right">
        <div class="adm-date-pill">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
          <span>{{ now()->locale('id')->translatedFormat('d M Y') }}</span>
        </div>
        <div class="adm-avatar" @if($me->avatar) style="background:url('{{ asset('storage/'.$me->avatar) }}') center/cover" @endif>
          @unless($me->avatar) {{ strtoupper(mb_substr($me->name, 0, 1)) }} @endunless
        </div>
      </div>
    </div>

    @if (session('status'))
      <div class="adm-alert ok">{{ session('status') }}</div>
    @endif
    @if (session('error'))
      <div class="adm-alert err">{{ session('error') }}</div>
    @endif

    <div class="adm-kpis-3">
      <div class="adm-kpi">
        <div class="adm-kpi-icon"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg></div>
        <div class="adm-kpi-label">Total Pengguna</div>
        <div class="adm-kpi-val js-count-up" data-count="{{ $totalUsers }}">{{ $totalUsers }}</div>
      </div>
      <div class="adm-kpi">
        <div class="adm-kpi-icon" style="color:var(--success); background:rgb(52 211 153 / 0.14);"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg></div>
        <div class="adm-kpi-label">User Biasa</div>
        <div class="adm-kpi-val js-count-up" data-count="{{ $totalRegular }}">{{ $totalRegular }}</div>
      </div>
      <div class="adm-kpi">
        <div class="adm-kpi-icon" style="color:#60a5fa; background:var(--accent-soft);"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div>
        <div class="adm-kpi-label">Admin</div>
        <div class="adm-kpi-val js-count-up" data-count="{{ $totalAdmins }}">{{ $totalAdmins }}</div>
      </div>
    </div>

    <div class="adm-controls">
      <form method="GET" action="{{ route('admin.pengguna') }}" class="adm-search">
        @if ($role !== 'semua')
          <input type="hidden" name="role" value="{{ $role }}">
        @endif
        <input class="input" type="search" name="q" value="{{ $q }}" placeholder="Cari nama, @username, atau email...">
        <button class="btn" type="submit">Cari</button>
      </form>

      <div class="adm-filters">
        <a href="{{ route('admin.pengguna', array_filter(['q' => $q])) }}" class="adm-filter {{ $role === 'semua' ? 'active' : '' }}">Semua</a>
        <a href="{{ route('admin.pengguna', array_filter(['q' => $q, 'role' => 'user'])) }}" class="adm-filter {{ $role === 'user' ? 'active' : '' }}">User</a>
        <a href="{{ route('admin.pengguna', array_filter(['q' => $q, 'role' => 'admin'])) }}" class="adm-filter {{ $role === 'admin' ? 'active' : '' }}">Admin</a>
      </div>
    </div>

    <div class="adm-card">
      <div class="adm-table-wrap">
        <table class="adm-table">
          <thead>
            <tr>
              <th>Pengguna</th>
              <th>Email</th>
              <th>No. HP</th>
              <th>Postingan</th>
              <th>Bergabung</th>
              <th>Role</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($users as $usr)
              <tr>
                <td>
                  <div class="adm-user-cell">
                    <div class="adm-user-ava" @if($usr->avatar) style="background:url('{{ asset('storage/'.$usr->avatar) }}') center/cover" @endif>
                      @unless($usr->avatar) {{ strtoupper(mb_substr($usr->name, 0, 1)) }} @endunless
                    </div>
                    <div>
                      <div class="adm-user-name">{{ $usr->name }}</div>
                      <div class="adm-user-un">{{ $usr->username ? '@'.$usr->username : 'Belum ada username' }}</div>
                    </div>
                  </div>
                </td>
                <td style="color:var(--muted);">{{ $usr->email }}</td>
                <td style="color:var(--muted);">{{ $usr->no_hp ?: '-' }}</td>
                <td><b>{{ $usr->posts_count }}</b></td>
                <td style="color:var(--muted); white-space:nowrap;">{{ $usr->created_at->locale('id')->translatedFormat('d M Y') }}</td>
                <td>
                  <span class="adm-badge {{ $usr->isAdmin() ? 'admin' : 'user' }}">
                    {{ $usr->isAdmin() ? 'Admin' : 'User' }}
                  </span>
                </td>
                <td>
                  <div class="adm-actions">
                    @if ($usr->id === $me->id)
                      <a href="{{ route('profil') }}" class="adm-act-btn">Lihat</a>
                    @elseif ($usr->username)
                      <a href="{{ route('profil.publik', [$usr->username, 'from' => 'admin_pengguna']) }}" class="adm-act-btn">Lihat</a>
                    @else
                      <span class="adm-act-btn" style="opacity:.45; pointer-events:none;">Lihat</span>
                    @endif
                    @if ($usr->id !== $me->id)
                      <form method="POST" action="{{ route('admin.pengguna.destroy', $usr) }}" class="js-del-user-form">
                        @csrf @method('DELETE')
                        <button type="button" class="adm-act-btn danger js-open-del-user" data-name="{{ $usr->name }}">Hapus</button>
                      </form>
                    @endif
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" style="text-align:center; padding:2rem; color:var(--muted);">
                  {{ $q !== '' ? 'Tidak ada pengguna yang cocok dengan pencarian.' : 'Belum ada pengguna.' }}
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if ($users->hasPages())
        <div class="adm-pagination">
          @if ($users->onFirstPage())
            <span class="adm-page-link disabled">‹ Sebelumnya</span>
          @else
            <a href="{{ $users->previousPageUrl() }}" class="adm-page-link">‹ Sebelumnya</a>
          @endif

          <span class="adm-page-link active">{{ $users->currentPage() }} / {{ $users->lastPage() }}</span>

          @if ($users->hasMorePages())
            <a href="{{ $users->nextPageUrl() }}" class="adm-page-link">Berikutnya ›</a>
          @else
            <span class="adm-page-link disabled">Berikutnya ›</span>
          @endif
        </div>
      @endif
    </div>
  </section>
</div>

<div class="adm-overlay" id="delUserModal" aria-hidden="true">
  <div class="adm-modal" role="dialog" aria-modal="true">
    <h2>Hapus akun pengguna?</h2>
    <p>Akun <b id="delUserName" style="color:var(--text);"></b> beserta seluruh data dan postingannya akan dihapus permanen.</p>
    <div class="adm-modal-actions">
      <button type="button" class="adm-modal-cancel" id="cancelDelUser">Batal</button>
      <button type="button" class="adm-modal-confirm" id="confirmDelUser">Hapus</button>
    </div>
  </div>
</div>

<script>
  (function () {
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (!prefersReduced) {
      const duration = 800;
      document.querySelectorAll('.js-count-up').forEach((el) => {
        const target = Number(el.dataset.count) || 0;
        if (target <= 0) { el.textContent = '0'; return; }
        el.textContent = '0';
        const start = performance.now();
        const step = (now) => {
          const p = Math.min((now - start) / duration, 1);
          const eased = 1 - Math.pow(1 - p, 3);
          el.textContent = Math.round(eased * target).toLocaleString('id-ID');
          if (p < 1) requestAnimationFrame(step);
          else el.textContent = target.toLocaleString('id-ID');
        };
        requestAnimationFrame(step);
      });
    }

    const modal = document.getElementById('delUserModal');
    const nameEl = document.getElementById('delUserName');
    let targetForm = null;

    const closeModal = () => {
      targetForm = null;
      modal?.classList.remove('show');
      modal?.setAttribute('aria-hidden', 'true');
    };

    document.querySelectorAll('.js-open-del-user').forEach((btn) => {
      btn.addEventListener('click', () => {
        targetForm = btn.closest('form');
        if (nameEl) nameEl.textContent = btn.dataset.name || 'pengguna ini';
        modal?.classList.add('show');
        modal?.setAttribute('aria-hidden', 'false');
      });
    });

    document.getElementById('cancelDelUser')?.addEventListener('click', closeModal);
    document.getElementById('confirmDelUser')?.addEventListener('click', () => targetForm?.submit());
    modal?.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && modal?.classList.contains('show')) closeModal(); });
  })();
</script>
@endsection
