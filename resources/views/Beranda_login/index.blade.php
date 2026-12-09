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

  .img-carousel {
    position: relative;
    overflow: hidden;
    background: var(--bg);
  }

  .img-carousel-track {
    display: flex;
    transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  }

  .img-carousel .hm-photo {
    min-width: 100%;
    flex-shrink: 0;
  }

  .img-carousel-zones {
    position: absolute;
    inset: 0;
    display: flex;
    z-index: 1;
  }

  .img-carousel-zone {
    flex: 1;
    cursor: pointer;
  }

  .img-carousel-zone.left {
    flex: 1;
    cursor: w-resize;
  }

  .img-carousel-zone.center {
    flex: 2;
    cursor: zoom-in;
  }

  .img-carousel-zone.right {
    flex: 1;
    cursor: e-resize;
  }

  .img-carousel-dots {
    position: absolute;
    bottom: 10px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    gap: 6px;
    z-index: 2;
  }

  .img-carousel-dots .dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.5);
    transition: background 0.2s, width 0.2s;
    cursor: pointer;
  }

  .img-carousel-dots .dot.active {
    background: white;
    width: 20px;
    border-radius: 4px;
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
  
  .lightbox-carousel {
    position: relative;
    max-width: 90vw;
    max-height: 85vh;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  
  .lightbox-carousel img {
    max-width: 95vw; max-height: 90vh; object-fit: contain;
    border-radius: 14px; box-shadow: 0 20px 50px rgb(0 0 0 / 0.45);
  }
  
  .lightbox-carousel .img-carousel-zones {
    position: absolute;
    inset: 0;
    display: flex;
    z-index: 1;
  }
  
  .lightbox-carousel .img-carousel-zone.left {
    flex: 1;
    cursor: w-resize;
  }
  
  .lightbox-carousel .img-carousel-zone.center {
    flex: 2;
    cursor: default;
  }
  
  .lightbox-carousel .img-carousel-zone.right {
    flex: 1;
    cursor: e-resize;
  }
  
  .lightbox-carousel .img-carousel-dots {
    bottom: -40px;
  }
  
  .img-lightbox-close {
    position: fixed; top: 1rem; right: 1rem;
    width: 40px; height: 40px; border-radius: 50%;
    border: 1px solid rgb(255 255 255 / 0.25);
    background: rgb(15 23 42 / 0.65); color: #fff;
    font-size: 1.2rem; cursor: pointer; display: grid; place-items: center;
    z-index: 251;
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

        @if($p->images->count() > 0)
          <div class="img-carousel" data-post-id="{{ $p->id }}">
            <div class="img-carousel-track">
              @foreach($p->images as $img)
                <img class="hm-photo" src="{{ asset('storage/'.$img->path) }}" alt="Foto barang" data-post-id="{{ $p->id }}">
              @endforeach
            </div>
            @if($p->images->count() > 1)
              <div class="img-carousel-zones">
                <div class="img-carousel-zone left" data-action="prev"></div>
                <div class="img-carousel-zone center" data-action="zoom"></div>
                <div class="img-carousel-zone right" data-action="next"></div>
              </div>
              <div class="img-carousel-dots">
                @foreach($p->images as $index => $img)
                  <span class="dot {{ $index === 0 ? 'active' : '' }}"></span>
                @endforeach
              </div>
            @else
              <div class="img-carousel-zones">
                <div class="img-carousel-zone center" data-action="zoom" style="flex: 1;"></div>
              </div>
            @endif
          </div>
        @else
          <img class="hm-photo" src="{{ asset('storage/'.$p->foto) }}" alt="Foto barang" data-post-id="{{ $p->id }}">
        @endif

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
  <div class="lightbox-carousel">
    <img id="lightboxImg" src="" alt="Preview layar penuh">
    <div class="img-carousel-zones" id="lbZones">
      <div class="img-carousel-zone left" data-action="prev"></div>
      <div class="img-carousel-zone center"></div>
      <div class="img-carousel-zone right" data-action="next"></div>
    </div>
    <div class="img-carousel-dots" id="lbDots"></div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const carousels = new Map();

    document.querySelectorAll('.img-carousel').forEach(carousel => {
      const track = carousel.querySelector('.img-carousel-track');
      const images = carousel.querySelectorAll('.hm-photo');
      const dots = carousel.querySelectorAll('.dot');
      const zones = carousel.querySelectorAll('.img-carousel-zone');
      
      if (images.length === 0) return;

      let currentIndex = 0;
      let startX = 0;
      let isDragging = false;

      const postId = carousel.dataset.postId;
      const imageUrls = Array.from(images).map(img => img.src);
      carousels.set(postId, imageUrls);

      const updateCarousel = () => {
        track.style.transform = `translateX(-${currentIndex * 100}%)`;
        dots.forEach((dot, i) => {
          dot.classList.toggle('active', i === currentIndex);
        });
      };

      const goToSlide = (index) => {
        currentIndex = (index + images.length) % images.length;
        updateCarousel();
      };

      zones.forEach(zone => {
        zone.addEventListener('click', (e) => {
          const action = zone.dataset.action;
          if (action === 'prev') {
            goToSlide(currentIndex - 1);
          } else if (action === 'next') {
            goToSlide(currentIndex + 1);
          } else if (action === 'zoom') {
            openLightbox(postId, currentIndex);
          }
        });
      });

      dots.forEach((dot, i) => {
        dot.addEventListener('click', (e) => {
          e.stopPropagation();
          goToSlide(i);
        });
      });

      carousel.addEventListener('touchstart', (e) => {
        startX = e.touches[0].clientX;
        isDragging = true;
      });

      carousel.addEventListener('touchmove', (e) => {
        if (!isDragging) return;
        const currentX = e.touches[0].clientX;
        const diff = startX - currentX;
        if (Math.abs(diff) > 10) {
          e.preventDefault();
        }
      });

      carousel.addEventListener('touchend', (e) => {
        if (!isDragging) return;
        const endX = e.changedTouches[0].clientX;
        const diff = startX - endX;
        
        if (Math.abs(diff) > 50) {
          if (diff > 0) {
            goToSlide(currentIndex + 1);
          } else {
            goToSlide(currentIndex - 1);
          }
        }
        isDragging = false;
      });
    });

    document.querySelectorAll('.hm-photo:not(.img-carousel .hm-photo)').forEach(img => {
      img.addEventListener('click', () => {
        openLightbox(null, 0, img.src);
      });
    });

    const lb = document.getElementById('imgLightbox');
    const lbImg = document.getElementById('lightboxImg');
    const lbZones = document.getElementById('lbZones');
    const lbDots = document.getElementById('lbDots');
    let lbImages = [];
    let lbIndex = 0;

    const openLightbox = (postId, index, singleUrl = null) => {
      if (singleUrl) {
        lbImages = [singleUrl];
        lbIndex = 0;
        lbZones.style.display = 'none';
        lbDots.style.display = 'none';
      } else {
        lbImages = carousels.get(postId) || [];
        lbIndex = index;
        if (lbImages.length > 1) {
          lbZones.style.display = 'flex';
          lbDots.style.display = 'flex';
        } else {
          lbZones.style.display = 'none';
          lbDots.style.display = 'none';
        }
      }
      
      updateLightbox();
      lb.classList.add('show');
      lb.setAttribute('aria-hidden', 'false');
    };

    const updateLightbox = () => {
      if (lbImages.length === 0) return;
      lbImg.src = lbImages[lbIndex];
      
      lbDots.innerHTML = '';
      if (lbImages.length > 1) {
        lbImages.forEach((_, i) => {
          const dot = document.createElement('span');
          dot.className = `dot ${i === lbIndex ? 'active' : ''}`;
          dot.addEventListener('click', () => {
            lbIndex = i;
            updateLightbox();
          });
          lbDots.appendChild(dot);
        });
      }
    };

    const goToLightboxSlide = (direction) => {
      if (lbImages.length <= 1) return;
      lbIndex = (lbIndex + direction + lbImages.length) % lbImages.length;
      updateLightbox();
    };

    lbZones.querySelectorAll('.img-carousel-zone').forEach(zone => {
      zone.addEventListener('click', (e) => {
        e.stopPropagation();
        const action = zone.dataset.action;
        if (action === 'prev') {
          goToLightboxSlide(-1);
        } else if (action === 'next') {
          goToLightboxSlide(1);
        }
      });
    });

    const closeLb = () => {
      lb?.classList.remove('show');
      lb?.setAttribute('aria-hidden', 'true');
    };

    document.getElementById('closeLightbox')?.addEventListener('click', closeLb);
    lb?.addEventListener('click', (e) => { if (e.target === lb || e.target.classList.contains('lightbox-carousel')) closeLb(); });
    document.addEventListener('keydown', (e) => {
      if (!lb?.classList.contains('show')) return;
      if (e.key === 'Escape') closeLb();
      if (e.key === 'ArrowLeft') goToLightboxSlide(-1);
      if (e.key === 'ArrowRight') goToLightboxSlide(1);
    });

    let lbStartX = 0;
    let lbDragging = false;

    lb.addEventListener('touchstart', (e) => {
      lbStartX = e.touches[0].clientX;
      lbDragging = true;
    });

    lb.addEventListener('touchend', (e) => {
      if (!lbDragging) return;
      const endX = e.changedTouches[0].clientX;
      const diff = lbStartX - endX;
      
      if (Math.abs(diff) > 50) {
        if (diff > 0) {
          goToLightboxSlide(1);
        } else {
          goToLightboxSlide(-1);
        }
      }
      lbDragging = false;
    });
  });
</script>
@endsection
