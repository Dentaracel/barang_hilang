@extends('layouts.app')

@section('content')
@php $u = auth()->user(); @endphp

<style>
  .pf { max-width: 1000px; margin: 0 auto; }
  .pf-cover { height: 180px; border-radius: 22px; position: relative;
    background: linear-gradient(135deg, hsl(260 70% 50% / .5), hsl(210 80% 55% / .4)); }
  .pf-head { display: flex; align-items: flex-end; gap: 1.25rem; margin: -56px 1rem 0; position: relative; flex-wrap: wrap; }
  .pf-avatar { width: 112px; height: 112px; border-radius: 50%; display: grid; place-items: center;
    font-size: 2.6rem; font-weight: 700; flex: none; border: 4px solid hsl(250 30% 12%);
    background: linear-gradient(135deg, hsl(260 90% 70%), hsl(220 90% 65%)); }
  .pf-info { flex: 1; min-width: 180px; padding-bottom: .4rem; }
  .pf-info h1 { margin: 0; font-size: 1.6rem; }
  .pf-info .un { opacity: .75; }
  .pf-info .since { opacity: .5; font-size: .85rem; }
  .pf-actions { display: flex; gap: .6rem; padding-bottom: .4rem; }
  .pf-btn { padding: .6rem 1rem; border-radius: 14px; color: #fff; text-decoration: none; cursor: pointer;
    background: hsl(0 0% 100% / .1); border: 1px solid hsl(0 0% 100% / .18); font-weight: 500; transition: background .25s; }
  .pf-btn:hover { background: hsl(0 0% 100% / .2); }
  .pf-stats { display: grid; grid-template-columns: repeat(2, 1fr); gap: .8rem; margin: 1.5rem 0 1rem; }
  .pf-stat { padding: 1rem; text-align: center; }
  .pf-stat b { display: block; font-size: 1.4rem; }
  .pf-stat span { opacity: .7; font-size: .85rem; }
  .pf-tabs { display: grid; grid-template-columns: repeat(2, 1fr); gap: .6rem; margin: 1.2rem 0; }
  .pf-tab { padding: .8rem; border-radius: 14px; color: #fff; cursor: pointer; font-weight: 600;
    background: hsl(0 0% 100% / .06); border: 1px solid hsl(0 0% 100% / .12); }
  .pf-tab.active { background: linear-gradient(135deg, hsl(260 90% 68%), hsl(220 90% 62%)); border-color: transparent; }
  .pf-panel { display: none; padding: 2rem; text-align: center; opacity: .75; }
  .pf-panel.active { display: block; }
  .pf-logout {
  width: 100%;
  padding: .8rem 1rem;
  border-radius: 14px;
  color: #fff;
  font-weight: 600;
  cursor: pointer;
  background: hsl(0 85% 55% / .22);
  backdrop-filter: blur(8px) saturate(140%);
  -webkit-backdrop-filter: blur(8px) saturate(140%);
  border: 1px solid hsl(0 90% 70% / .4);
  box-shadow:
    inset 0 0 8px 1px hsl(0 90% 75% / .18),
    inset 0 1px 0 hsl(0 100% 90% / .35),
    0 6px 18px hsl(0 80% 40% / .25);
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
.pf-logout:active { transform: translateY(0) scale(.98); }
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
      <a href="{{ route('profil.edit') }}" class="pf-btn">Ubah avatar</a>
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

  <form method="POST" action="{{ route('logout') }}" style="margin-top:1.2rem;">
    @csrf
    <button class="pf-logout" type="submit">Keluar</button>
  </form>
</div>

<script>
  document.querySelectorAll('.pf-tab').forEach(t => t.addEventListener('click', () => {
    document.querySelectorAll('.pf-tab, .pf-panel').forEach(e => e.classList.remove('active'));
    t.classList.add('active');
    document.getElementById('t-' + t.dataset.t).classList.add('active');
  }));
</script>
@endsection