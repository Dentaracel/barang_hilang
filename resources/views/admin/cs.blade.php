@extends('layouts.app')

@section('content')
@php $me = auth()->user(); @endphp

<style>
  .page-main { padding-top: 1.25rem !important; max-width: 1240px !important; }
  .top-bar { display: none !important; }

  .adm-shell { display: grid; grid-template-columns: 230px 1fr; gap: 1.25rem; min-height: calc(100vh - 2.5rem); }
  .adm-side {
    display: flex; flex-direction: column; justify-content: space-between;
    padding: 1.25rem 1rem; border-radius: 22px;
    background: var(--card); border: 1px solid var(--line); box-shadow: var(--glass-shadow);
    position: sticky; top: 1.25rem; height: calc(100vh - 2.5rem);
  }
  .adm-brand { display: flex; align-items: center; gap: .6rem; font-weight: 800; font-size: 1.08rem; color: var(--text); text-decoration: none; padding: .25rem .5rem 1.25rem; }
  .adm-nav { display: grid; gap: .3rem; }
  .adm-nav a { display: flex; align-items: center; gap: .7rem; padding: .65rem .85rem; border-radius: 12px; color: var(--muted); text-decoration: none; font-size: .9rem; font-weight: 600; transition: background .2s, color .2s; }
  .adm-nav a svg { width: 18px; height: 18px; flex: none; }
  .adm-nav a:hover { background: rgb(255 255 255 / 0.05); color: var(--text); }
  .adm-nav a.active { background: var(--accent-soft); color: #60a5fa; border: 1px solid rgb(59 130 246 / 0.25); }
  .adm-side-box { padding: 1rem; border-radius: 16px; background: linear-gradient(145deg, rgb(37 99 235 / 0.18), rgb(15 23 42 / 0.9)); border: 1px solid rgb(59 130 246 / 0.3); }
  .adm-side-box h4 { margin: 0 0 .3rem; font-size: .92rem; color: var(--text); }
  .adm-side-box p { margin: 0 0 .85rem; font-size: .78rem; color: var(--muted); line-height: 1.45; }
  .adm-side-btn { display: block; text-align: center; padding: .55rem .8rem; border-radius: 10px; background: var(--aurora); color: #fff; text-decoration: none; font-size: .82rem; font-weight: 600; }

  .adm-main { display: flex; flex-direction: column; gap: 1.1rem; min-width: 0; }
  .adm-topbar { display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap; }
  .adm-topbar h1 { margin: 0; font-size: 1.55rem; font-weight: 800; color: var(--text); }
  .adm-topbar p { margin: .2rem 0 0; font-size: .86rem; color: var(--muted); }
  .adm-top-right { display: flex; align-items: center; gap: .65rem; }
  .adm-date-pill { display: inline-flex; align-items: center; gap: .45rem; padding: .48rem .85rem; border-radius: 12px; background: var(--card); border: 1px solid var(--line); color: var(--text); font-size: .82rem; font-weight: 600; }
  .adm-avatar { width: 38px; height: 38px; border-radius: 50%; display: grid; place-items: center; font-weight: 700; color: #fff; background: var(--aurora); border: 2px solid rgb(59 130 246 / 0.45); flex: none; }

  .adm-alert { padding: .75rem 1rem; border-radius: 12px; font-size: .88rem; font-weight: 500; }
  .adm-alert.ok { background: rgb(52 211 153 / 0.14); color: var(--success); border: 1px solid rgb(52 211 153 / 0.3); }

  .adm-kpis { display: grid; grid-template-columns: repeat(3, 1fr); gap: .9rem; }
  .adm-kpi { padding: 1.1rem 1.15rem; border-radius: 18px; background: var(--card); border: 1px solid var(--line); box-shadow: var(--shadow); }
  .adm-kpi-label { font-size: .8rem; color: var(--muted); font-weight: 500; }
  .adm-kpi-val { font-size: 1.65rem; font-weight: 800; color: var(--text); margin: .2rem 0 0; }

  .adm-card { padding: 1.2rem; border-radius: 20px; background: var(--card); border: 1px solid var(--line); box-shadow: var(--shadow); min-width: 0; }
  .cs-filter-bar { display: flex; align-items: center; justify-content: space-between; gap: .75rem; flex-wrap: wrap; margin-bottom: 1rem; }
  .adm-tabs { display: flex; gap: .45rem; flex-wrap: wrap; }
  .adm-tab { padding: .48rem .95rem; border-radius: 999px; text-decoration: none; font-size: .84rem; font-weight: 600; color: var(--muted); background: rgb(6 9 19 / 0.55); border: 1px solid var(--line); }
  .adm-tab.active { background: var(--aurora); color: #fff; border-color: transparent; }
  .cs-search { display: flex; gap: .45rem; }
  .cs-search input { padding: .48rem .85rem; border-radius: 10px; background: rgb(6 9 19 / 0.65); border: 1px solid var(--line); color: var(--text); font-size: .85rem; outline: none; min-width: 220px; }
  .cs-search button { padding: .48rem .9rem; border-radius: 10px; border: 0; background: var(--aurora); color: #fff; font-size: .84rem; font-weight: 600; cursor: pointer; }

  .cs-list { display: grid; gap: .8rem; }
  .cs-item { padding: 1rem; border-radius: 16px; background: rgb(255 255 255 / 0.025); border: 1px solid var(--line-soft); overflow: hidden; min-width: 0; }
  .cs-item-head { display: flex; align-items: center; justify-content: space-between; gap: .75rem; flex-wrap: wrap; margin-bottom: .45rem; }
  .cs-item-title { font-weight: 700; font-size: .96rem; color: var(--text); overflow-wrap: anywhere; word-break: break-word; }
  .cs-item-msg { margin: 0 0 .55rem; font-size: .88rem; color: var(--muted); line-height: 1.5; white-space: pre-line; overflow-wrap: anywhere; word-break: break-word; }
  .cs-item-meta { font-size: .76rem; color: var(--muted); opacity: .85; margin-bottom: .7rem; }
  .cs-reply-box { padding: .75rem .9rem; border-radius: 12px; background: rgb(59 130 246 / 0.09); border: 1px solid rgb(59 130 246 / 0.25); font-size: .85rem; color: #dbeafe; margin-bottom: .75rem; overflow-wrap: anywhere; }
  .cs-attach { display: inline-block; margin-bottom: .7rem; }
  .cs-attach img { max-height: 140px; border-radius: 10px; border: 1px solid var(--line); display: block; }

  .cs-form { display: grid; gap: .55rem; padding-top: .7rem; border-top: 1px solid var(--line-soft); }
  .cs-form-row { display: flex; gap: .5rem; flex-wrap: wrap; align-items: center; }
  .cs-form textarea, .cs-form select { padding: .55rem .75rem; border-radius: 10px; background: rgb(6 9 19 / 0.65); border: 1px solid var(--line); color: var(--text); font-size: .85rem; outline: none; }
  .cs-form textarea { width: 100%; min-height: 68px; resize: vertical; scrollbar-width: none; }
  .cs-form textarea::-webkit-scrollbar { display: none; }

  .adm-badge { display: inline-block; padding: .2rem .58rem; border-radius: 999px; font-size: .72rem; font-weight: 600; }
  .adm-badge.open { background: rgb(245 158 11 / 0.16); color: #fbbf24; }
  .adm-badge.in_progress { background: rgb(59 130 246 / 0.16); color: #60a5fa; }
  .adm-badge.closed { background: rgb(52 211 153 / 0.14); color: var(--success); }
  .adm-badge.cat { background: rgb(148 163 184 / 0.16); color: var(--text); }

  .adm-act-btn { padding: .42rem .8rem; border-radius: 9px; font-size: .78rem; font-weight: 600; border: 1px solid var(--line); background: var(--card-solid); color: var(--text); cursor: pointer; }
  .adm-act-btn.ok { color: #fff; border: 0; background: var(--aurora); }
  .adm-act-btn.danger { color: var(--danger); border-color: rgb(248 113 113 / 0.3); background: rgb(248 113 113 / 0.08); }

  @media (max-width: 960px) {
    .adm-shell { grid-template-columns: 1fr; }
    .adm-side { position: static; height: auto; }
    .adm-kpis { grid-template-columns: 1fr; }
    .cs-search input { min-width: 150px; }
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
        <a href="{{ route('admin.pengguna') }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
          Pengguna
        </a>
        <a href="{{ route('admin.laporan') }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
          Laporan
        </a>
        <a href="{{ route('admin.pemberitahuan') }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
          Pemberitahuan
        </a>
        <a href="{{ route('admin.cs') }}" class="active">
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
        <h1>Customer Service</h1>
        <p>Kelola dan balas pertanyaan atau kendala dari pengguna.</p>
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

    <div class="adm-kpis">
      <div class="adm-kpi"><div class="adm-kpi-label">Total Tiket</div><div class="adm-kpi-val">{{ $totalTickets }}</div></div>
      <div class="adm-kpi"><div class="adm-kpi-label">Menunggu</div><div class="adm-kpi-val">{{ $openTickets }}</div></div>
      <div class="adm-kpi"><div class="adm-kpi-label">Selesai</div><div class="adm-kpi-val">{{ $closedTickets }}</div></div>
    </div>

    <div class="adm-card">
      <div class="cs-filter-bar">
        <div class="adm-tabs">
          <a href="{{ route('admin.cs', ['status' => 'semua', 'q' => $q]) }}" class="adm-tab {{ $status === 'semua' ? 'active' : '' }}">Semua</a>
          <a href="{{ route('admin.cs', ['status' => 'open', 'q' => $q]) }}" class="adm-tab {{ $status === 'open' ? 'active' : '' }}">Menunggu</a>
          <a href="{{ route('admin.cs', ['status' => 'in_progress', 'q' => $q]) }}" class="adm-tab {{ $status === 'in_progress' ? 'active' : '' }}">Diproses</a>
          <a href="{{ route('admin.cs', ['status' => 'closed', 'q' => $q]) }}" class="adm-tab {{ $status === 'closed' ? 'active' : '' }}">Selesai</a>
        </div>
        <form method="GET" action="{{ route('admin.cs') }}" class="cs-search">
          <input type="hidden" name="status" value="{{ $status }}">
          <input type="search" name="q" value="{{ $q }}" placeholder="Cari subjek / pengirim...">
          <button type="submit">Cari</button>
        </form>
      </div>

      <div class="cs-list">
        @forelse ($tickets as $t)
          <div class="cs-item">
            <div class="cs-item-head">
              <div style="display:flex;align-items:center;gap:.45rem;flex-wrap:wrap;">
                <span class="adm-badge {{ $t->status }}">
                  {{ $t->status === 'closed' ? 'Selesai' : ($t->status === 'in_progress' ? 'Diproses' : 'Menunggu') }}
                </span>
                <span class="adm-badge cat">{{ ucfirst($t->category) }}</span>
                <span class="cs-item-title">{{ $t->subject }}</span>
              </div>
              <form method="POST" action="{{ route('admin.cs.destroy', $t) }}" onsubmit="return confirm('Hapus tiket ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="adm-act-btn danger">Hapus</button>
              </form>
            </div>
            <p class="cs-item-msg">{{ $t->message }}</p>
            @if ($t->attachment)
              <a href="{{ asset('storage/'.$t->attachment) }}" target="_blank" class="cs-attach" rel="noopener">
                <img src="{{ asset('storage/'.$t->attachment) }}" alt="Lampiran screenshot">
              </a>
            @endif
            <div class="cs-item-meta">
              Dari {{ $t->user?->name ?? $t->guest_name ?? 'Tamu' }} ({{ $t->user?->email ?? $t->guest_email ?? '-' }}) · {{ $t->created_at?->diffForHumans() }}
            </div>
            @if ($t->admin_reply)
              <div class="cs-reply-box">
                <strong>Balasan Admin:</strong> {{ $t->admin_reply }}
                <div style="font-size:.73rem;opacity:.75;margin-top:.25rem;">{{ $t->replier?->name ?? 'Admin' }} · {{ $t->replied_at?->diffForHumans() }}</div>
              </div>
            @endif
            <form method="POST" action="{{ route('admin.cs.reply', $t) }}" class="cs-form">
              @csrf
              @method('PATCH')
              <textarea name="admin_reply" placeholder="Tulis balasan untuk pengguna...">{{ old('admin_reply', $t->admin_reply) }}</textarea>
              <div class="cs-form-row">
                <select name="status">
                  <option value="open" {{ $t->status === 'open' ? 'selected' : '' }}>Menunggu</option>
                  <option value="in_progress" {{ $t->status === 'in_progress' ? 'selected' : '' }}>Diproses</option>
                  <option value="closed" {{ $t->status === 'closed' ? 'selected' : '' }}>Selesai</option>
                </select>
                <button type="submit" class="adm-act-btn ok">Simpan &amp; Balas</button>
              </div>
            </form>
          </div>
        @empty
          <p style="margin:0;color:var(--muted);font-size:.9rem;">Belum ada tiket masuk.</p>
        @endforelse
      </div>

      @if ($tickets->hasPages())
        <div style="margin-top:1rem;">{{ $tickets->links() }}</div>
      @endif
    </div>
  </section>
</div>
@endsection
