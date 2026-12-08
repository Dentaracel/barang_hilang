@extends('layouts.app')

@section('content')
<style>
  .hm { max-width: 760px; margin: 0 auto; padding-bottom: 5.5rem; }

  .hm-search {
    display: flex; gap: .55rem; padding: .55rem;
    border-radius: 18px; margin-bottom: .9rem;
  }
  .hm-search .input { flex: 1; }
  .hm-search .btn { width: auto; padding: .6rem 1.2rem; background: var(--aurora); color: #fff; border: 0; }

  .hm-filters {
    display: flex; gap: .5rem; flex-wrap: wrap; margin-bottom: 1.25rem;
  }
  .hm-filter {
    padding: .55rem 1rem; border-radius: 999px;
    text-decoration: none; font-size: .86rem; font-weight: 600;
    color: var(--muted); background: var(--card);
    border: 1px solid var(--line);
    transition: background .2s, color .2s, border-color .2s;
  }
  .hm-filter:hover { color: var(--text); }
  .hm-filter.active {
    background: var(--aurora); color: #fff; border-color: transparent;
    box-shadow: 0 4px 12px rgb(2 132 199 / 0.22);
  }

  .hm-feed { display: grid; gap: 1rem; }
  .hm-card {
    border-radius: 20px; overflow: hidden;
    background: var(--card-solid); border: 1px solid var(--line);
    box-shadow: var(--shadow);
  }
  .hm-card-head {
    display: flex; align-items: center; justify-content: space-between; gap: .75rem;
    padding: .9rem 1.1rem;
  }
  .hm-user {
    display: flex; align-items: center; gap: .7rem;
    text-decoration: none; color: var(--text); min-width: 0;
  }
  .hm-avatar {
    width: 40px; height: 40px; border-radius: 50%; flex: none;
    display: grid; place-items: center; font-weight: 700; color: #fff;
    background: var(--aurora);
  }
  .hm-user-meta { min-width: 0; line-height: 1.25; }
  .hm-user-name { font-weight: 600; font-size: .92rem; display: block; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .hm-user-sub { font-size: .78rem; color: var(--muted); }

  .hm-badge {
    flex: none; padding: .3rem .7rem; border-radius: 999px;
    font-size: .75rem; font-weight: 600;
  }
  .hm-badge.kehilangan { background: rgb(220 38 38 / 0.1); color: var(--danger); }
  .hm-badge.ditemukan { background: var(--accent-soft); color: var(--accent); }

  .hm-photo {
    width: 100%; max-height: 360px; object-fit: cover; display: block; cursor: zoom-in;
    background: #f1f5f9;
  }
  .hm-body { padding: .95rem 1.1rem 1.1rem; }
  .hm-title { margin: 0 0 .3rem; font-size: 1.05rem; font-weight: 700; color: var(--text); }
  .hm-desc { margin: 0 0 .6rem; color: var(--text); font-size: .95rem; line-height: 1.5; }
  .hm-meta {
    display: flex; flex-wrap: wrap; gap: .45rem .85rem;
    font-size: .8rem; color: var(--muted); align-items: center;
  }
  .hm-meta a { color: var(--accent); text-decoration: none; font-weight: 600; }
  .hm-meta a:hover { text-decoration: underline; }

  .hm-empty { padding: 2.5rem 1.5rem; text-align: center; color: var(--muted); border-radius: 20px; }

  .img-lightbox {
    position: fixed; inset: 0; z-index: 250;
    display: grid; place-items: center; padding: 1.25rem;
    background: rgb(15 23 42 / 0.88);
    backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);
    opacity: 0; visibility: hidden;
    transition: opacity .2s ease, visibility .2s ease;
  }
  .img-lightbox.show { opacity: 1; visibility: visible; }
  .img-lightbox img {
    max-width: 95vw; max-height: 90vh; object-fit: contain;
    border-radius: 14px; box-shadow: 0 20px 50px rgb(0 0 0 / 0.45);
  }
  .img-lightbox-close {
    position: fixed; top: 1rem; right: 1rem;
    width: 40px; height: 40px; border-radius: 50%;
    border: 1px solid rgb(255 255 255 / 0.25);
    background: rgb(15 23 42 / 0.65); color: #fff;
    font-size: 1.2rem; cursor: pointer; display: grid; place-items: center;
  }
</style>

<div class="hm">
  <form method="GET" action="{{ route('beranda') }}" class="glass hm-search">
    @if ($jenis !== 'semua')
      <input type="hidden" name="jenis" value="{{ $jenis }}">
    @endif
    <input class="input" type="search" name="q" value="{{ $q }}" placeholder="Cari barang berdasarkan judul...">
    <button class="btn" type="submit">Cari</button>
  </form>

  <div class="hm-filters">
    <a href="{{ route('beranda', array_filter(['q' => $q])) }}" class="hm-filter {{ $jenis === 'semua' ? 'active' : '' }}">Semua</a>
    <a href="{{ route('beranda', array_filter(['q' => $q, 'jenis' => 'kehilangan'])) }}" class="hm-filter {{ $jenis === 'kehilangan' ? 'active' : '' }}">Barang Hilang</a>
    <a href="{{ route('beranda', array_filter(['q' => $q, 'jenis' => 'ditemukan'])) }}" class="hm-filter {{ $jenis === 'ditemukan' ? 'active' : '' }}">Barang Temuan</a>
  </div>

  <div class="hm-feed">
    @forelse ($posts as $p)
      <article class="hm-card">
        <div class="hm-card-head">
          <a href="{{ route('profil.publik', $p->user->username) }}" class="hm-user">
            <div class="hm-avatar" @if($p->user->avatar) style="background:url('{{ asset('storage/'.$p->user->avatar) }}') center/cover" @endif>
              @unless($p->user->avatar) {{ strtoupper(mb_substr($p->user->name, 0, 1)) }} @endunless
            </div>
            <div class="hm-user-meta">
              <span class="hm-user-name">{{ $p->user->name }}</span>
              <span class="hm-user-sub">{{ '@'.$p->user->username }} · {{ $p->created_at->locale('id')->diffForHumans() }}</span>
            </div>
          </a>
          <span class="hm-badge {{ $p->jenis }}">{{ $p->jenis === 'ditemukan' ? 'Barang Temuan' : 'Barang Hilang' }}</span>
        </div>

        <img class="hm-photo" src="{{ asset('storage/'.$p->foto) }}" alt="Foto barang">

        <div class="hm-body">
          @if ($p->judul)<h3 class="hm-title">{{ $p->judul }}</h3>@endif
          <p class="hm-desc">{{ $p->deskripsi }}</p>
          <div class="hm-meta">
            @if ($p->lokasi_nama)<span>📍 {{ $p->lokasi_nama }}</span>@endif
            @if ($p->latitude && $p->longitude)
              <button type="button" class="js-view-map" data-lat="{{ $p->latitude }}" data-lng="{{ $p->longitude }}" data-label="{{ $p->lokasi_nama ?: $p->judul }}" style="background:none; border:0; padding:0; color:var(--accent); font-weight:600; cursor:pointer; font-size:inherit;">Lihat Peta</button>
            @endif
          </div>
        </div>
      </article>
    @empty
      <div class="glass hm-empty">
        {{ $q !== '' ? 'Tidak ada postingan yang cocok dengan pencarian.' : 'Belum ada postingan.' }}
      </div>
    @endforelse
  </div>
</div>

<div class="img-lightbox" id="imgLightbox" aria-hidden="true">
  <button type="button" class="img-lightbox-close" id="closeLightbox" aria-label="Tutup">✕</button>
  <img id="lightboxImg" src="" alt="Preview layar penuh">
</div>

<script>
  const lb = document.getElementById('imgLightbox');
  const lbImg = document.getElementById('lightboxImg');
  const closeLb = () => { lb?.classList.remove('show'); lb?.setAttribute('aria-hidden', 'true'); };
  document.querySelectorAll('.hm-photo').forEach((img) => {
    img.addEventListener('click', () => {
      lbImg.src = img.src;
      lb.classList.add('show');
      lb.setAttribute('aria-hidden', 'false');
    });
  });
  document.getElementById('closeLightbox')?.addEventListener('click', closeLb);
  lb?.addEventListener('click', (e) => { if (e.target === lb) closeLb(); });
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && lb?.classList.contains('show')) closeLb(); });
</script>
@endsection
