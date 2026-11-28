@extends('layouts.app')

@section('content')
<style>
  .pf { max-width: 1000px; margin: 0 auto; }
  .pf-cover { height: 180px; border-radius: 22px;
    background: linear-gradient(135deg, hsl(260 70% 50% / .5), hsl(210 80% 55% / .4)); }
  .pf-head { display: flex; align-items: flex-end; gap: 1.25rem; margin: -56px 1rem 0; position: relative; flex-wrap: wrap; }
  .pf-avatar { width: 112px; height: 112px; border-radius: 50%; display: grid; place-items: center;
    font-size: 2.6rem; font-weight: 700; flex: none; border: 4px solid hsl(250 30% 12%);
    background: linear-gradient(135deg, hsl(260 90% 70%), hsl(220 90% 65%)); }
  .pf-info { flex: 1; min-width: 180px; padding-bottom: .4rem; }
  .pf-info h1 { margin: 0; font-size: 1.6rem; }
  .pf-info .un { opacity: .75; }
  .pf-info .since { opacity: .5; font-size: .85rem; }
  .pf-stats { display: grid; grid-template-columns: repeat(2, 1fr); gap: .8rem; margin: 1.5rem 0 1rem; }
  .pf-stat { padding: 1rem; text-align: center; }
  .pf-stat b { display: block; font-size: 1.4rem; }
  .pf-stat span { opacity: .7; font-size: .85rem; }
  .pf-tabs { display: grid; grid-template-columns: repeat(2, 1fr); gap: .6rem; margin: 1.2rem 0; }
  .pf-tab { padding: .8rem; border-radius: 14px; color: #fff; cursor: pointer; font-weight: 600;
    background: hsl(0 0% 100% / .06); border: 1px solid hsl(0 0% 100% / .12); }
  .pf-tab.active { background: linear-gradient(135deg, hsl(260 90% 68%), hsl(220 90% 62%)); border-color: transparent; }
  .pf-panel { display: none; padding: 1.2rem; }
  .pf-panel.active { display: block; }
  .pf-empty { text-align: center; opacity: .75; padding: .8rem; }
  .pf-item { padding: .8rem 1rem; margin-bottom: .6rem; }
  .pf-item small { opacity: .65; }
  .pf-actions { display: flex; gap: .6rem; padding-bottom: .4rem; }
  .pf-btn { padding: .6rem 1.2rem; border-radius: 14px; color: #fff; text-decoration: none; font-weight: 600;
    background: linear-gradient(135deg, hsl(260 90% 68% / .85), hsl(220 90% 62% / .85));
    border: 1px solid hsl(0 0% 100% / .25); transition: transform .25s, box-shadow .25s; }
  .pf-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 20px hsl(250 80% 50% / .4); }
</style>

<div class="pf">
  <div class="pf-cover glass"
       @if($user->banner) style="background:url('{{ asset('storage/'.$user->banner) }}') center/cover no-repeat" @endif></div>

  <div class="pf-head">
    <div class="pf-avatar" @if($user->avatar) style="background:url('{{ asset('storage/'.$user->avatar) }}') center/cover" @endif>
      @unless($user->avatar) {{ strtoupper(mb_substr($user->name, 0, 1)) }} @endunless
    </div>
    <div class="pf-info">
      <h1>{{ $user->name }}</h1>
      <div class="un">{{ '@'.$user->username }}</div>
      <div class="since">Bergabung {{ $user->created_at->locale('id')->diffForHumans() }}</div>
    </div>
    @if ($user->id !== auth()->id())
      <div class="pf-actions">
        {{-- TODO (tim chat): ganti "#" dengan route chat, mis. route('chat.show', $user->username) --}}
        <a href="#" class="pf-btn">💬 Chat</a>
      </div>
    @endif
  </div>

  <div class="pf-stats">
    <div class="glass pf-stat"><b>{{ $hilang->count() }}</b><span>Kehilangan</span></div>
    <div class="glass pf-stat"><b>{{ $ditemukan->count() }}</b><span>Ditemukan</span></div>
  </div>

  <div class="pf-tabs">
    <button class="pf-tab active" data-t="a">Kehilangan</button>
    <button class="pf-tab" data-t="b">Ditemukan</button>
  </div>

  <div class="glass pf-panel active" id="t-a">
    @forelse ($hilang as $b)
      <div class="glass pf-item"><b>{{ $b->nama }}</b><br><small>{{ $b->lokasi }} · {{ $b->tanggal->format('d M Y') }}</small></div>
    @empty
      <div class="pf-empty">Belum ada laporan kehilangan.</div>
    @endforelse
  </div>

  <div class="glass pf-panel" id="t-b">
    @forelse ($ditemukan as $b)
      <div class="glass pf-item"><b>{{ $b->nama }}</b><br><small>{{ $b->lokasi }} · {{ $b->tanggal->format('d M Y') }}</small></div>
    @empty
      <div class="pf-empty">Belum ada laporan penemuan.</div>
    @endforelse
  </div>

  <a href="{{ route('pencarian') }}" class="btn" style="display:block; text-align:center; text-decoration:none; margin-top:1.2rem;">Kembali ke pencarian</a>
</div>

<script>
  document.querySelectorAll('.pf-tab').forEach(t => t.addEventListener('click', () => {
    document.querySelectorAll('.pf-tab, .pf-panel').forEach(e => e.classList.remove('active'));
    t.classList.add('active');
    document.getElementById('t-' + t.dataset.t).classList.add('active');
  }));
</script>
@endsection