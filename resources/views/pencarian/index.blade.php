@extends('layouts.app')

@section('content')
<div style="max-width:760px; margin:0 auto;">
  <form method="GET" action="{{ route('pencarian') }}" class="glass" style="display:flex; gap:.55rem; padding:.55rem; border-radius:18px; margin-bottom:.9rem;">
    <input class="input" type="search" name="q" value="{{ $q }}" placeholder="Cari nama atau @username" autofocus style="flex:1;">
    <button class="btn" type="submit" style="width:auto; padding:.6rem 1.2rem; background:var(--aurora); color:#fff; border:0;">Cari</button>
  </form>

  @if (mb_strlen($q) > 0 && mb_strlen($q) < 2)
    <p style="opacity:.7; margin-top:1rem;">Ketik minimal 2 huruf.</p>
  @endif

  @if ($q === '' && $history->isNotEmpty())
    <div style="margin-top:1.2rem;">
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:.5rem;">
        <strong>Terakhir dilihat</strong>
        <form method="POST" action="{{ route('pencarian.riwayat.bersih') }}">
          @csrf @method('DELETE')
          <button type="submit" style="background:none; border:0; color:var(--danger); cursor:pointer; font-size:.85rem; font-weight:500;">Hapus semua</button>
        </form>
      </div>

      <div style="display:grid; gap:.6rem;">
        @foreach ($history as $h)
          @php $v = $h->viewed; @endphp
          <div class="glass" style="display:flex; align-items:center; gap:.9rem; padding:.7rem 1rem;">
            <a href="{{ route('profil.publik', $v->username) }}"
              style="display:flex; align-items:center; gap:.9rem; flex:1; color:var(--text); text-decoration:none;">
              <div style="width:44px; height:44px; border-radius:50%; flex:none; display:grid; place-items:center; font-weight:700; color:var(--accent);
                  background: @if($v->avatar) url('{{ asset('storage/'.$v->avatar) }}') center/cover @else var(--accent-soft) @endif;">
                @unless($v->avatar) {{ strtoupper(mb_substr($v->name, 0, 1)) }} @endunless
              </div>
              <div>
                <div style="font-weight:600;">{{ $v->name }}</div>
                <div style="opacity:.65; font-size:.85rem;">{{ '@'.$v->username }}</div>
              </div>
            </a>
            <form method="POST" action="{{ route('pencarian.riwayat.hapus', $h) }}">
              @csrf @method('DELETE')
              <button type="submit" title="Hapus" style="background:none; border:0; color:var(--text); opacity:.6; cursor:pointer; font-size:1.2rem;">✕</button>
            </form>
          </div>
        @endforeach
      </div>
    </div>
  @endif

  <div style="display:grid; gap:.7rem; margin-top:1rem;">
    @forelse ($users as $u)
      <a href="{{ route('profil.publik', $u->username) }}" class="glass"
         style="display:flex; align-items:center; gap:.9rem; padding:.8rem 1rem; color:var(--text); text-decoration:none;">
        <div style="width:48px; height:48px; border-radius:50%; flex:none; display:grid; place-items:center; font-weight:700; color:var(--accent);
             background: @if($u->avatar) url('{{ asset('storage/'.$u->avatar) }}') center/cover @else var(--accent-soft) @endif;">
          @unless($u->avatar) {{ strtoupper(mb_substr($u->name, 0, 1)) }} @endunless
        </div>
        <div>
          <div style="font-weight:600;">{{ $u->name }}</div>
          <div style="opacity:.65; font-size:.85rem;">{{ '@'.$u->username }}</div>
        </div>
      </a>
    @empty
      @if (mb_strlen($q) >= 2)
        <p style="opacity:.7;">Tidak ada pengguna ditemukan.</p>
      @endif
    @endforelse
  </div>
</div>
@endsection