@extends('layouts.app')

@section('content')
@php $u = auth()->user(); @endphp

<style>
  .pf { max-width: 960px; margin: 0 auto; padding-bottom: 5rem; }

  .pf-hero {
    background: var(--card);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border: 1px solid var(--line);
    border-radius: 24px;
    box-shadow: var(--glass-shadow);
    overflow: hidden;
  }

  .pf-cover {
    height: 190px;
    position: relative;
    background:
      radial-gradient(circle at 18% 25%, rgb(45 212 191 / 0.45) 0, transparent 48%),
      radial-gradient(circle at 82% 20%, rgb(56 189 248 / 0.45) 0, transparent 46%),
      linear-gradient(135deg, #0f766e 0%, #0284c7 52%, #4338ca 100%);
  }

  .pf-head {
    display: flex;
    align-items: flex-end;
    gap: 1.25rem;
    padding: 0 1.5rem 1.5rem;
    margin-top: -54px;
    position: relative;
    flex-wrap: wrap;
  }

  .pf-avatar {
    width: 108px;
    height: 108px;
    border-radius: 50%;
    display: grid;
    place-items: center;
    font-size: 2.4rem;
    font-weight: 700;
    color: #fff;
    flex: none;
    border: 4px solid #fff;
    box-shadow: 0 10px 25px rgb(15 23 42 / 0.14);
    background: var(--aurora);
  }

  .pf-info {
    flex: 1;
    min-width: 200px;
    padding-top: 62px;
  }
  .pf-info h1 {
    margin: 0;
    font-size: 1.55rem;
    line-height: 1.2;
    color: var(--text);
  }
  .pf-info .un {
    color: var(--muted);
    font-size: .95rem;
    margin-top: .15rem;
  }
  .pf-info .since {
    color: var(--muted);
    opacity: .8;
    font-size: .82rem;
    margin-top: .25rem;
  }

  .pf-actions {
    display: flex;
    align-items: center;
    gap: .6rem;
    padding-bottom: .25rem;
  }

  .pf-btn {
    padding: .62rem 1.15rem;
    border-radius: 14px;
    color: #fff;
    text-decoration: none;
    cursor: pointer;
    background: var(--aurora);
    border: 0;
    font-weight: 600;
    font-size: .9rem;
    box-shadow: 0 6px 16px rgb(2 132 199 / 0.22);
    transition: transform .2s, box-shadow .2s, filter .2s;
  }
  .pf-btn:hover {
    transform: translateY(-1px);
    filter: brightness(1.06);
    box-shadow: 0 8px 20px rgb(2 132 199 / 0.28);
  }

  .pf-gear {
    width: 42px;
    height: 42px;
    display: grid;
    place-items: center;
    flex: none;
    border-radius: 14px;
    color: var(--text);
    text-decoration: none;
    background: var(--card-solid);
    border: 1px solid var(--line);
    box-shadow: var(--shadow);
    transition: transform .25s, background .2s, color .2s, border-color .2s;
  }
  .pf-gear svg { width: 20px; height: 20px; transition: transform .45s; }
  .pf-gear:hover {
    background: var(--accent-soft);
    color: var(--accent);
    border-color: rgb(13 148 136 / 0.35);
  }
  .pf-gear:hover svg { transform: rotate(90deg); }

  .pf-stats {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: .9rem;
    margin: 1.15rem 0;
  }
  .pf-stat {
    padding: 1.15rem 1rem;
    text-align: center;
    border-radius: 18px;
  }
  .pf-stat b {
    display: block;
    font-size: 1.5rem;
    font-weight: 700;
    background: var(--aurora);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
  }
  .pf-stat span {
    color: var(--muted);
    font-size: .85rem;
    font-weight: 500;
  }

  .pf-tabs {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: .5rem;
    padding: .35rem;
    border-radius: 16px;
    background: var(--card);
    border: 1px solid var(--line);
    margin: 1rem 0;
  }
  .pf-tab {
    padding: .7rem 1rem;
    border-radius: 12px;
    color: var(--muted);
    cursor: pointer;
    font-weight: 600;
    font-size: .92rem;
    background: transparent;
    border: 0;
    transition: background .2s, color .2s, box-shadow .2s;
  }
  .pf-tab:hover { color: var(--text); }
  .pf-tab.active {
    background: var(--aurora);
    color: #fff;
    box-shadow: 0 4px 12px rgb(2 132 199 / 0.22);
  }

  .pf-panel {
    display: none;
    padding: 2.5rem 1.5rem;
    text-align: center;
    color: var(--muted);
    border-radius: 18px;
  }
  .pf-panel.active { display: block; }

  @media (max-width: 640px) {
    .pf-cover { height: 140px; }
    .pf-head {
      flex-direction: column;
      align-items: flex-start;
      gap: .75rem;
      padding: 0 1.15rem 1.2rem;
      margin-top: -44px;
    }
    .pf-avatar { width: 88px; height: 88px; font-size: 2rem; }
    .pf-info { padding-top: 0; min-width: 0; width: 100%; }
    .pf-actions { width: 100%; padding-bottom: 0; }
    .pf-btn { flex: 1; text-align: center; }
  }
</style>

<div class="pf">
  @if (session('status'))
    <p style="color:var(--success); font-weight:500; margin-bottom:1rem;">{{ session('status') }}</p>
  @endif

  <div class="pf-hero">
    <div class="pf-cover"
      @if($u->banner) style="background:url('{{ asset('storage/'.$u->banner) }}') center/cover no-repeat" @endif></div>

    <div class="pf-head">
      <div class="pf-avatar" @if($u->avatar) style="background:url('{{ asset('storage/'.$u->avatar) }}') center/cover" @endif>
        @unless($u->avatar) {{ strtoupper(mb_substr($u->name, 0, 1)) }} @endunless
      </div>

      <div class="pf-info">
        <h1>{{ $u->name }}</h1>
        <div class="un">{{ '@'.$u->username }}</div>
        <div class="since">Bergabung {{ $u->created_at->locale('id')->diffForHumans() }}</div>
      </div>

      <div class="pf-actions">
        <a href="{{ route('profil.edit') }}" class="pf-btn">Edit profil</a>
        <a href="{{ route('pengaturan') }}" class="pf-gear" title="Pengaturan" aria-label="Pengaturan">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="3"/>
            <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09a1.65 1.65 0 0 0-1-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09a1.65 1.65 0 0 0 1.51-1 1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33h0a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51h0a1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82v0a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>
          </svg>
        </a>
      </div>
    </div>
  </div>

  <div class="pf-stats">
    <div class="glass pf-stat"><b>0</b><span>Kehilangan</span></div>
    <div class="glass pf-stat"><b>0</b><span>Ditemukan</span></div>
  </div>

  <div class="pf-tabs">
    <button class="pf-tab active" data-t="a">Kehilangan</button>
    <button class="pf-tab" data-t="b">Ditemukan</button>
  </div>

  <div class="glass pf-panel active" id="t-a">Belum ada laporan kehilangan.</div>
  <div class="glass pf-panel" id="t-b">Belum ada laporan penemuan.</div>
</div>

<script>
  document.querySelectorAll('.pf-tab').forEach(t => t.addEventListener('click', () => {
    document.querySelectorAll('.pf-tab, .pf-panel').forEach(e => e.classList.remove('active'));
    t.classList.add('active');
    document.getElementById('t-' + t.dataset.t).classList.add('active');
  }));
  const modal = document.getElementById('logoutModal');
  if (modal) {
    const openM = () => { modal.classList.add('show'); modal.setAttribute('aria-hidden', 'false'); };
    const closeM = () => { modal.classList.remove('show'); modal.setAttribute('aria-hidden', 'true'); };
    document.getElementById('openLogout')?.addEventListener('click', openM);
    document.getElementById('cancelLogout')?.addEventListener('click', closeM);
    document.getElementById('confirmLogout')?.addEventListener('click', () => document.getElementById('logoutForm')?.submit());
    modal.addEventListener('click', (e) => { if (e.target === modal) closeM(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeM(); });
  }
</script>
@endsection
