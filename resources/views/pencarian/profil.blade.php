@extends('layouts.app')

@section('content')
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
    padding: 1.25rem;
    border-radius: 18px;
  }
  .pf-panel.active { display: block; }
  .pf-empty { text-align: center; color: var(--muted); padding: 1.25rem .8rem; }
  .pf-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: .9rem; }
  .pf-post {
    border-radius: 16px; overflow: hidden; background: var(--card-solid);
    border: 1px solid var(--line); box-shadow: var(--shadow); text-align: left;
  }
  .pf-post img { width: 100%; height: 170px; object-fit: cover; display: block; cursor: zoom-in; }
  .pf-post-body { padding: .85rem 1rem; }
  .pf-post-title { margin: 0 0 .25rem; font-size: 1rem; font-weight: 700; color: var(--text); }
  .pf-post-desc { margin: 0 0 .5rem; color: var(--text); font-size: .92rem; line-height: 1.45; }
  .pf-post-meta { font-size: .78rem; color: var(--muted); display: flex; flex-wrap: wrap; gap: .4rem .75rem; align-items: center; }
  .pf-post-meta a { color: var(--accent); text-decoration: none; font-weight: 600; }
  .pf-post-meta a:hover { text-decoration: underline; }
  .img-lightbox {
    position: fixed; inset: 0; z-index: 350;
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
  <div class="pf-hero">
    <div class="pf-cover"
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
          <a href="{{ route('chat.show', $user->username) }}" class="pf-btn" style="display:inline-flex; align-items:center; justify-content:center; gap:.4rem;"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5h14a3 3 0 0 1 3 3v8a3 3 0 0 1-3 3H9a3 3 0 0 1-3-3V8.5L3.5 6A.7.7 0 0 1 4 5z"/><path d="M10 10h7"/><path d="M10 14h5"/></svg>Chat</a>
        </div>
      @endif
    </div>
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
    @if ($hilang->isEmpty())
      <div class="pf-empty">Belum ada laporan kehilangan.</div>
    @else
      <div class="pf-grid">
        @foreach ($hilang as $p)
          <article class="pf-post">
            @if($p->images->count() > 0)
              <div class="img-carousel" data-post-id="{{ $p->id }}">
                <div class="img-carousel-track">
                  @foreach($p->images as $img)
                    <img src="{{ asset('storage/'.$img->path) }}" alt="Foto laporan" data-post-id="{{ $p->id }}">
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
              <img src="{{ asset('storage/'.$p->foto) }}" alt="Foto laporan kehilangan" data-post-id="single-{{ $p->id }}">
            @endif
            <div class="pf-post-body">
              @if ($p->judul)<h3 class="pf-post-title">{{ $p->judul }}</h3>@endif
              <p class="pf-post-desc">{{ $p->deskripsi }}</p>
              <div class="pf-post-meta">
                @if ($p->lokasi_nama)<span style="display:inline-flex; align-items:center; gap:.3rem;"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>{{ $p->lokasi_nama }}</span>@endif
                @if ($p->latitude && $p->longitude)
                  <button type="button" class="js-view-map" data-lat="{{ $p->latitude }}" data-lng="{{ $p->longitude }}" data-label="{{ $p->lokasi_nama ?: $p->judul }}" style="background:none; border:0; padding:0; color:var(--accent); font-weight:600; cursor:pointer; font-size:inherit;">Lihat Peta</button>
                @endif
                <span>{{ $p->created_at->locale('id')->diffForHumans() }}</span>
              </div>
            </div>
          </article>
        @endforeach
      </div>
    @endif
  </div>

  <div class="glass pf-panel" id="t-b">
    @if ($ditemukan->isEmpty())
      <div class="pf-empty">Belum ada laporan penemuan.</div>
    @else
      <div class="pf-grid">
        @foreach ($ditemukan as $p)
          <article class="pf-post">
            @if($p->images->count() > 0)
              <div class="img-carousel" data-post-id="{{ $p->id }}">
                <div class="img-carousel-track">
                  @foreach($p->images as $img)
                    <img src="{{ asset('storage/'.$img->path) }}" alt="Foto laporan" data-post-id="{{ $p->id }}">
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
              <img src="{{ asset('storage/'.$p->foto) }}" alt="Foto laporan penemuan" data-post-id="single-{{ $p->id }}">
            @endif
            <div class="pf-post-body">
              @if ($p->judul)<h3 class="pf-post-title">{{ $p->judul }}</h3>@endif
              <p class="pf-post-desc">{{ $p->deskripsi }}</p>
              <div class="pf-post-meta">
                @if ($p->lokasi_nama)<span style="display:inline-flex; align-items:center; gap:.3rem;"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>{{ $p->lokasi_nama }}</span>@endif
                @if ($p->latitude && $p->longitude)
                  <button type="button" class="js-view-map" data-lat="{{ $p->latitude }}" data-lng="{{ $p->longitude }}" data-label="{{ $p->lokasi_nama ?: $p->judul }}" style="background:none; border:0; padding:0; color:var(--accent); font-weight:600; cursor:pointer; font-size:inherit;">Lihat Peta</button>
                @endif
                <span>{{ $p->created_at->locale('id')->diffForHumans() }}</span>
              </div>
            </div>
          </article>
        @endforeach
      </div>
    @endif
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
  document.querySelectorAll('.pf-tab').forEach(t => t.addEventListener('click', () => {
    document.querySelectorAll('.pf-tab, .pf-panel').forEach(e => e.classList.remove('active'));
    t.classList.add('active');
    document.getElementById('t-' + t.dataset.t).classList.add('active');
  }));

  const lb = document.getElementById('imgLightbox');
  const lbImg = document.getElementById('lightboxImg');
  const lbZones = document.getElementById('lbZones');
  const lbDots = document.getElementById('lbDots');
  const carousels = new Map();
  let lbImages = [];
  let lbIndex = 0;

  document.querySelectorAll('.img-carousel').forEach(carousel => {
    const track = carousel.querySelector('.img-carousel-track');
    const images = carousel.querySelectorAll('img');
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

  document.querySelectorAll('.pf-post img:not(.img-carousel img)').forEach(img => {
    img.addEventListener('click', () => {
      openLightbox(null, 0, img.src);
    });
  });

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
</script>
@endsection
