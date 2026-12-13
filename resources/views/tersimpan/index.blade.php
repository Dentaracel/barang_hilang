@extends('layouts.app')

@section('content')
<style>
  .sv { max-width: 760px; margin: 0 auto; padding-bottom: 5.5rem; }
  .sv-head { margin: 0 0 1.1rem; font-size: 1.5rem; color: var(--text); }
  .sv-grid { display: grid; gap: 1rem; }
  .sv-card {
    border-radius: 20px; overflow: hidden;
    background: var(--card-solid); border: 1px solid var(--line);
    box-shadow: var(--shadow);
  }
  .sv-card-head {
    display: flex; align-items: center; justify-content: space-between; gap: .75rem;
    padding: .9rem 1.1rem;
  }
  .sv-user {
    display: flex; align-items: center; gap: .7rem;
    text-decoration: none; color: var(--text); min-width: 0;
  }
  .sv-avatar {
    width: 38px; height: 38px; border-radius: 50%; flex: none;
    display: grid; place-items: center; font-weight: 700; color: #fff;
    background: var(--aurora);
  }
  .sv-photo { width: 100%; max-height: 320px; object-fit: cover; display: block; background: #f1f5f9; }
  .sv-body { padding: .95rem 1.1rem 1.1rem; }
  .sv-title { margin: .35rem 0 .25rem; font-size: 1.05rem; font-weight: 700; color: var(--text); }
  .sv-desc { margin: 0 0 .6rem; color: var(--text); font-size: .94rem; line-height: 1.5; }
  .sv-meta { display: flex; flex-wrap: wrap; gap: .45rem .85rem; font-size: .8rem; color: var(--muted); align-items: center; }
  .sv-empty { padding: 2.5rem 1.5rem; text-align: center; color: var(--muted); border-radius: 20px; }
</style>

<div class="sv">
  <h1 class="sv-head">Postingan Disimpan</h1>

  <div class="sv-grid">
    @forelse ($posts as $p)
      @php
        $imgPath = $p->images->first()?->path ?? $p->foto;
      @endphp
      <article class="sv-card" id="saved-card-{{ $p->id }}">
        <div class="sv-card-head">
          <a href="{{ $p->user_id === auth()->id() ? route('profil') : route('profil.publik', $p->user->username) }}" class="sv-user">
            <div class="sv-avatar" @if($p->user->avatar) style="background:url('{{ asset('storage/'.$p->user->avatar) }}') center/cover" @endif>
              @unless($p->user->avatar) {{ strtoupper(mb_substr($p->user->name, 0, 1)) }} @endunless
            </div>
            <div style="min-width:0; line-height:1.25;">
              <div style="font-weight:600; font-size:.92rem; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $p->user->name }}</div>
              <div style="font-size:.78rem; color:var(--muted);">{{ '@'.$p->user->username }} · {{ $p->created_at->locale('id')->diffForHumans() }}</div>
            </div>
          </a>
          <button type="button" class="js-unsave-post" data-post-id="{{ $p->id }}" title="Hapus dari tersimpan" style="background:none; border:0; color:var(--accent); cursor:pointer; padding:.25rem;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 4h12v16l-6-4-6 4V4z"/></svg>
          </button>
        </div>

        @if ($imgPath)
          <img class="sv-photo" src="{{ asset('storage/'.$imgPath) }}" alt="Foto barang">
        @endif

        <div class="sv-body">
          <span class="hm-badge {{ $p->jenis }}" style="font-size:.75rem; padding:.2rem .5rem; border-radius:6px; display:inline-block;">
            {{ $p->jenis === 'ditemukan' ? 'Barang Temuan' : 'Barang Hilang' }}
          </span>
          @if ($p->judul)<h3 class="sv-title">{{ $p->judul }}</h3>@endif
          <p class="sv-desc">{{ $p->deskripsi }}</p>
          <div class="sv-meta">
            @if ($p->lokasi_nama)<span>📍 {{ $p->lokasi_nama }}</span>@endif
            @if ($p->latitude && $p->longitude)
              <button type="button" class="js-view-map" data-lat="{{ $p->latitude }}" data-lng="{{ $p->longitude }}" data-label="{{ $p->lokasi_nama ?: $p->judul }}" style="background:none; border:0; padding:0; color:var(--accent); font-weight:600; cursor:pointer; font-size:inherit;">Lihat Peta</button>
            @endif
          </div>
        </div>
      </article>
    @empty
      <div class="glass sv-empty">Belum ada postingan yang disimpan.</div>
    @endforelse
  </div>
</div>

<script>
  document.querySelectorAll('.js-unsave-post').forEach((btn) => {
    btn.addEventListener('click', async () => {
      const id = btn.dataset.postId;
      const res = await fetch(`/tersimpan/${id}`, {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': '{{ csrf_token() }}',
          'Accept': 'application/json'
        }
      });
      if (res.ok) {
        document.getElementById(`saved-card-${id}`)?.remove();
      }
    });
  });
</script>
@endsection
