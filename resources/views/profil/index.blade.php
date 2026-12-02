@extends('layouts.app')

@section('content')
@php $u = auth()->user(); @endphp

<style>
  .pf { max-width: 1000px; margin: 0 auto; }
  .pf-cover { height: 180px; border-radius: 22px; position: relative;
    background: linear-gradient(135deg, hsl(260 70% 50% / .5), hsl(210 80% 55% / .4)); linear-gradient(135deg, #c7d2fe, #ddd6fe) }
  .pf-head { display: flex; align-items: flex-end; gap: 1.25rem; margin: -56px 1rem 0; position: relative; flex-wrap: wrap; }
  .pf-avatar { width: 112px; height: 112px; border-radius: 50%; display: grid; place-items: center;
    font-size: 2.6rem; font-weight: 700; flex: none; border: 4px solid hsl(250 30% 12%);
    background: linear-gradient(135deg, hsl(260 90% 70%), hsl(220 90% 65%)); }
  .pf-info { flex: 1; min-width: 180px; padding-bottom: 0; margin-bottom: -.2rem; padding-top: 70px; }
  .pf-info h1 { margin: 0; font-size: 1.6rem; }
  .pf-info .un { opacity: .75; }
  .pf-info .since { opacity: .5; font-size: .85rem; }
  .pf-actions { display: flex; gap: .6rem; padding-bottom: .4rem; }
  .pf-btn { padding: .6rem 1rem; border-radius: 14px; color: #fff; text-decoration: none; cursor: pointer;
    background: var(--accent); color:#fff; border: 1px solid hsl(0 0% 100% / .18); font-weight: 500; transition: background .25s; }
  .pf-btn:hover { background: hsl(0 0% 100% / .2); }
  .pf-stats { display: grid; grid-template-columns: repeat(2, 1fr); gap: .8rem; margin: 1.5rem 0 1rem; }
  .pf-stat { padding: 1rem; text-align: center; }
  .pf-stat b { display: block; font-size: 1.4rem; }
  .pf-stat span { opacity: .7; font-size: .85rem; }
  .pf-tabs { display: grid; grid-template-columns: repeat(2, 1fr); gap: .6rem; margin: 1.2rem 0; }
  .pf-tab { padding: .8rem; border-radius: 14px; color: #1f0505; cursor: pointer; font-weight: 600;
    background: hsl(0 0% 100% / .06); border: 1px solid hsl(0 0% 100% / .12); }
  .pf-tab.active { background: linear-gradient(135deg, hsl(260 90% 68%), hsl(220 90% 62%)); border-color: transparent; }
    background: hsl(0 0% 100% / .06); border: 1px solid hsl(0 0% 100% / .12); }
  .pf-tab.active { var(--accent-soft); color: var(--accent); border-color: transparent; }
  .pf-panel { display: none; padding: 2rem; text-align: center; opacity: .75; }
  .pf-panel.active { display: block; }
  .pf-gear {
  width: 42px; height: 42px; display: grid; place-items: center; flex: none;
  border-radius: 14px; color: var(--text, #14142b); text-decoration: none;
  background: #fff; border: 1px solid var(--line, #e8eaf3);
  box-shadow: 0 4px 12px rgb(30 30 80 / .06);
  transition: transform .3s, background .25s, color .25s;
}
.pf-gear svg { width: 22px; height: 22px; transition: transform .5s; }
.pf-gear:hover { background: var(--accent-soft, #eceafd); color: var(--accent, #4f46e5); }
.pf-gear:hover svg { transform: rotate(90deg); }
  .pf-logout {
  width: 100%;
  padding: .8rem 1rem;
  border-radius: 14px;
  color: var(--text)
  font-weight: 600;
  cursor: pointer;
  background: #fff; border: 1px solid var(--line)
  backdrop-filter: blur(8px) saturate(140%);
  -webkit-backdrop-filter: blur(8px) saturate(140%);
  border: 1px solid var(--line);
  box-shadow:
    inset 0 0 8px 1px var(--shadow),
    inset 0 1px 0 var(--highlight),
    0 6px 18px var(--drop-shadow);
  transition: background .25s, transform .25s, box-shadow .25s;
}
.pf-logout:hover {
  background: hsl(0 85% 55% / .38);
  transform: translateY(-2px);
  box-shadow:
    inset 0 0 10px 1px hsl(0 90% 75% / .25),
    inset 0 1px 0 hsl(0 100% 90% / .45),
    0 10px 26px hsl(0 80% 45% / .4);
}
.pf-logout { margin-top: 1.2rem; }
.pf-logout:active { transform: translateY(0) scale(.98); }
.lg-overlay { position: fixed; inset: 0; z-index: 200; display: grid; place-items: center; padding: 1rem;
  background: rgb(0 0 0 / .55); backdrop-filter: blur(4px); -webkit-backdrop-filter: blur(4px);
  opacity: 0; visibility: hidden; transition: opacity .25s, visibility .25s; }
.lg-overlay.show { opacity: 1; visibility: visible; }
.lg-box { width: 100%; max-width: 380px; padding: 1.6rem; text-align: center;
  transform: translateY(16px) scale(.96); transition: transform .3s cubic-bezier(.2,.8,.2,1); }
.lg-overlay.show .lg-box { transform: none; }
.lg-box h2 { margin: 0 0 .5rem; font-size: 1.25rem; }
.lg-box p { margin: 0 0 1.3rem; opacity: .75; font-size: .92rem; }
.lg-actions { display: flex; gap: .7rem; }
.lg-actions button { flex: 1; padding: .75rem; border-radius: 14px; color: #fff; font-weight: 600; cursor: pointer;
  transition: transform .2s, background .25s; }
.lg-actions button:hover { transform: translateY(-2px); }
.lg-back { background: hsl(0 0% 100% / .1); border: 1px solid hsl(0 0% 100% / .2); }
.lg-confirm { background: hsl(0 85% 55% / .35); border: 1px solid hsl(0 90% 70% / .45); }
.lg-confirm:hover { background: hsl(0 85% 55% / .5); }
</style>

  <div class="pf">
    @if (session('status')) <p style="color:#9ff0b5;">{{ session('status') }}</p> @endif

  <div class="pf-cover glass"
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
      {{-- TODO: ganti "#" dengan route pengaturan, mis. route('pengaturan') --}}
      <a href="#" class="pf-gear" title="Pengaturan" aria-label="Pengaturan">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="3"/>
          <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09a1.65 1.65 0 0 0-1-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09a1.65 1.65 0 0 0 1.51-1 1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33h0a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51h0a1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82v0a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>
        </svg>
      </a>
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

  <button type="button" class="pf-logout" id="openLogout">Keluar</button>

  <form method="POST" action="{{ route('logout') }}" id="logoutForm">
    @csrf
  </form>
</div>

<div class="lg-overlay" id="logoutModal" aria-hidden="true">
  <div class="lg-box glass" role="dialog" aria-modal="true" aria-labelledby="lgTitle">
    <h2 id="lgTitle">Keluar dari akun?</h2>
    <p>Kamu perlu masuk lagi dengan email, password, dan Verifikasi Email. Harap ingat serta simpan username dan password kamu.</p>
    <div class="lg-actions">
      <button type="button" class="lg-back" id="cancelLogout">Kembali</button>
      <button type="button" class="lg-confirm" id="confirmLogout">Ya, Keluar</button>
    </div>
  </div>
</div>

<script>
  document.querySelectorAll('.pf-tab').forEach(t => t.addEventListener('click', () => {
    document.querySelectorAll('.pf-tab, .pf-panel').forEach(e => e.classList.remove('active'));
    t.classList.add('active');
    document.getElementById('t-' + t.dataset.t).classList.add('active');
  }));
  const modal = document.getElementById('logoutModal');
  const openM = () => { modal.classList.add('show'); modal.setAttribute('aria-hidden', 'false'); };
  const closeM = () => { modal.classList.remove('show'); modal.setAttribute('aria-hidden', 'true'); };

  document.getElementById('openLogout').addEventListener('click', openM);
  document.getElementById('cancelLogout').addEventListener('click', closeM);
  document.getElementById('confirmLogout').addEventListener('click', () => document.getElementById('logoutForm').submit());
  modal.addEventListener('click', (e) => { if (e.target === modal) closeM(); });
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeM(); });
</script>
@endsection