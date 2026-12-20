@php
    $current = request()->route()?->getName();
    $backMap = [
        'profil.publik' => 'pencarian',  // profil orang lain -> pencarian
        'pengaturan'    => 'profil',     // pengaturan -> profil sendiri
        'profil.edit'   => 'profil',     // edit profil -> profil sendiri
    ];
    $showBack = isset($backMap[$current]);
    $backRoute = $backMap[$current] ?? 'home';
    $backUrl = null;
    if ($current === 'profil.publik' && request()->query('from') === 'beranda') {
        $backRoute = 'beranda';
    } elseif ($current === 'profil.publik' && request()->query('from') === 'tersimpan') {
        $backRoute = 'tersimpan.index';
    } elseif ($current === 'profil.publik' && request()->query('from') === 'admin_pengguna') {
        $backRoute = 'admin.pengguna';
    } elseif ($current === 'profil.publik' && request()->query('from') === 'komentar' && request()->query('post')) {
        $backUrl = route('beranda', ['open_post' => request()->query('post')]);
    }
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Barang Hilang')</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        html { overflow-y: scroll; scrollbar-width: none; -ms-overflow-style: none; }
        body { overflow-x: clip; scrollbar-width: none; -ms-overflow-style: none; }
        html::-webkit-scrollbar, body::-webkit-scrollbar { display: none; }

        .back-wrap {
            position: fixed;
            top: calc(4.5rem + env(safe-area-inset-top));
            left: 1rem;
            z-index: 90;
        }
        .back-btn {
            display: inline-flex; align-items: center; gap: .35rem;
            padding: .5rem 1rem .5rem .7rem; border-radius: 999px;
            color: var(--text); text-decoration: none; font-weight: 600; font-size: .9rem;
            background: var(--card-solid);
            border: 1px solid var(--line);
            box-shadow: var(--shadow);
            transition: background .2s, border-color .2s, transform .2s;
        }
        .back-btn:hover { background: var(--accent-soft); border-color: var(--accent); color: var(--accent); }
        .page-main { padding-top: 4.75rem; }
        .top-bar {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 80;
            padding: calc(.75rem + env(safe-area-inset-top)) 1.5rem 1.4rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            pointer-events: none;
        }
        .top-bar::before {
            content: '';
            position: absolute;
            inset: 0;
            z-index: -1;
            background: linear-gradient(to bottom, rgb(6 9 19 / 0.85) 0%, rgb(6 9 19 / 0.45) 55%, transparent 100%);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            mask-image: linear-gradient(to bottom, black 45%, transparent 100%);
            -webkit-mask-image: linear-gradient(to bottom, black 45%, transparent 100%);
        }
        .top-bar > * { pointer-events: auto; }
        .tb-brand {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            text-decoration: none;
            font-weight: 800;
            font-size: 1.05rem;
            letter-spacing: -0.02em;
        }
        .tb-actions {
            display: inline-flex;
            align-items: center;
            gap: .65rem;
        }
        .tb-icon-btn {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            color: #e2e8f0;
            background: rgb(15 23 42 / 0.55);
            border: 1px solid rgb(255 255 255 / 0.12);
            cursor: pointer;
            text-decoration: none;
            transition: background .2s, color .2s, border-color .2s;
        }
        .tb-icon-btn:hover {
            background: rgb(37 99 235 / 0.25);
            border-color: rgb(59 130 246 / 0.5);
            color: #fff;
        }
        .tb-icon-btn svg { width: 18px; height: 18px; }
        .post-overlay { opacity: 0; visibility: hidden; }
        .nav-chat-link { position: relative; }
        .nav-dot {
            position: absolute;
            top: 6px;
            right: 6px;
            width: 9px;
            height: 9px;
            border-radius: 999px;
            background: #ef4444;
            border: 2px solid var(--card-solid);
            display: none;
            pointer-events: none;
        }
        .nav-dot.show { display: block; }
        .nav-center { position: relative; }
        .nav-toggle-dot { top: 4px; right: 4px; border-color: #0284c7; }
        h1, h2 {
            font-weight: 700;
            letter-spacing: -0.02em;
        }
        button, input, select, textarea { font-family: inherit; }
    </style>
</head>
<body>
    <header class="top-bar">
        <a href="{{ auth()->check() ? route('beranda') : route('home') }}" class="tb-brand">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#38bdf8" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"/>
                <path d="m21 21-4.35-4.35"/>
                <path d="M11 7.5a3 3 0 0 1 3 3c0 2-3 4.5-3 4.5s-3-2.5-3-4.5a3 3 0 0 1 3-3z" fill="#38bdf8" stroke="none"/>
            </svg>
            <span><span style="color:#fff;">Cari</span><span style="color:#38bdf8;">Barang</span></span>
        </a>
        <div class="tb-actions">
            <button type="button" class="tb-icon-btn" title="Pemberitahuan" aria-label="Pemberitahuan" onclick="alert('Belum ada pemberitahuan baru')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
            </button>
            <button type="button" class="tb-icon-btn" title="Customer Service" aria-label="Customer Service" onclick="alert('Hubungi Customer Service: support@caribarang.id')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 18v-6a9 9 0 0 1 18 0v6"/><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/></svg>
            </button>
        </div>
    </header>

    <main class="container page-main">
                @if ($showBack)
            <div class="back-wrap">
                <a href="{{ $backUrl ?? route($backRoute) }}" class="back-btn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
                    Kembali
                </a>
            </div>
        @endif

        @yield('content')
    </main>

    @unless (request()->routeIs('admin.*'))
    @auth
        @php $navUser = auth()->user(); @endphp
        <a href="{{ route('profil') }}" class="corner-profile" title="{{ $navUser->name }}">
            <div class="corner-avatar" @if($navUser->avatar) style="background:url('{{ asset('storage/'.$navUser->avatar) }}') center/cover" @endif>
                @unless($navUser->avatar) {{ strtoupper(mb_substr($navUser->name, 0, 1)) }} @endunless
            </div>
            <div class="corner-meta">
                <span class="corner-name">{{ $navUser->name }}</span>
                <span class="corner-un">{{ '@'.$navUser->username }}</span>
            </div>
        </a>
    @endauth

    <div class="nav-backdrop" id="navBackdrop" aria-hidden="true"></div>

    <nav class="bottom-nav" id="bottomNav">
        <div class="nav-items" id="navItems">
            {{-- Beranda --}}
            @auth
                <a href="{{ route('beranda') }}" class="nav-item {{ request()->is('beranda') ? 'active' : '' }}" title="Beranda">
            @else
                <a href="{{ route('home') }}" class="nav-item {{ request()->is('/') ? 'active' : '' }}" title="Beranda">
            @endauth
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6h-6v6H4a1 1 0 0 1-1-1z"/></svg>
            </a>

            {{-- Pencarian --}}
            <a href="{{ route('pencarian') }}" class="nav-item {{ request()->is('pencarian*') ? 'active' : '' }}" title="Pencarian">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
            </a>

            {{-- Chating --}}
            <a href="{{ route('chat.index') }}" class="nav-item nav-chat-link {{ request()->is('chat*') ? 'active' : '' }}" title="Chating">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5h14a3 3 0 0 1 3 3v8a3 3 0 0 1-3 3H9a3 3 0 0 1-3-3V8.5L3.5 6A.7.7 0 0 1 4 5z"/><path d="M10 10h7"/><path d="M10 14h5"/></svg>
                <span class="nav-dot {{ !empty($hasUnreadChat) ? 'show' : '' }}" id="navChatDot" aria-label="Pesan belum dibaca"></span>
            </a>

            {{-- Tersimpan --}}
            @auth
                <a href="{{ route('tersimpan.index') }}" class="nav-item {{ request()->is('tersimpan*') ? 'active' : '' }}" title="Postingan Disimpan">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 4h12v16l-6-4-6 4V4z"/></svg>
                </a>
            @endauth

            {{-- Posting --}}
            @auth
                <button type="button" class="nav-item" id="openPostModal" title="Posting" style="background:transparent; border:0; cursor:pointer;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="4"/><path d="M12 8v8M8 12h8"/></svg>
                </button>
            @else
                <a href="{{ route('login') }}" class="nav-item" title="Posting">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="4"/><path d="M12 8v8M8 12h8"/></svg>
                </a>
            @endauth
        </div>

        {{-- Toggle (+) --}}
        <button type="button" class="nav-item nav-center" id="navToggle" aria-expanded="false" aria-controls="navItems" title="Menu">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
            <span class="nav-dot nav-toggle-dot {{ !empty($hasUnreadChat) ? 'show' : '' }}" id="navToggleDot" aria-hidden="true"></span>
        </button>
    </nav>
    @endunless

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <div class="post-overlay" id="viewMapModal" aria-hidden="true">
        <div class="post-box glass" role="dialog" aria-modal="true" style="max-width:500px; max-height:400px;">
            <div style="display:flex; justify-content:space-between; align-items:center; padding:.6rem 1rem; height:50px;">
                <h2 id="viewMapTitle" style="margin:0; font-size:1rem;">Lokasi</h2>
                <button type="button" id="closeViewMap" aria-label="Tutup" style="background:none; border:0; font-size:1rem; color:var(--text); cursor:pointer; padding:0;">✕</button>
            </div>
            <div id="viewMapCanvas" style="height:300px; width:100%;"></div>
            <div style="padding:.6rem 1rem; display:flex; align-items:center; justify-content:center; height:50px; border-top:1px solid var(--line);">
                <a id="viewMapExternal" href="#" target="_blank" rel="noopener" style="color:var(--accent); font-weight:600; text-decoration:none; font-size:.9rem;">Buka di Google Maps</a>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const modal = document.getElementById('viewMapModal');
            const canvas = document.getElementById('viewMapCanvas');
            const titleEl = document.getElementById('viewMapTitle');
            const extLink = document.getElementById('viewMapExternal');
            let vMap = null;
            let vMarker = null;

            const closeMap = () => { modal?.classList.remove('show'); modal?.setAttribute('aria-hidden', 'true'); };
            document.getElementById('closeViewMap')?.addEventListener('click', closeMap);
            modal?.addEventListener('click', (e) => { if (e.target === modal) closeMap(); });
            document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && modal?.classList.contains('show')) closeMap(); });

            document.addEventListener('click', (e) => {
                const btn = e.target.closest('.js-view-map');
                if (!btn) return;
                const lat = parseFloat(btn.dataset.lat);
                const lng = parseFloat(btn.dataset.lng);
                const label = btn.dataset.label || 'Lokasi Barang';
                if (isNaN(lat) || isNaN(lng)) return;

                const cleanLabel = label.replace(/📍\s*/, '');
                titleEl.textContent = cleanLabel;
                extLink.href = `https://www.google.com/maps?q=${lat},${lng}`;
                modal.classList.add('show');
                modal.setAttribute('aria-hidden', 'false');

                setTimeout(() => {
                    if (!vMap) {
                        vMap = L.map(canvas).setView([lat, lng], 16);
                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap' }).addTo(vMap);
                        vMarker = L.marker([lat, lng]).addTo(vMap);
                    } else {
                        vMap.setView([lat, lng], 16);
                        vMarker.setLatLng([lat, lng]);
                    }
                    vMap.invalidateSize();
                }, 150);
            });
        })();

        document.addEventListener('DOMContentLoaded', () => {
            if (!window.Echo) return;
            const dot = document.getElementById('navChatDot');
            const toggleDot = document.getElementById('navToggleDot');
            if (!dot && !toggleDot) return;

            const isChatPage = @json(request()->is('chat*'));

            window.Echo.private('App.Models.User.{{ auth()->id() }}')
                .listen('.message.sent', (e) => {
                    if (isChatPage || window.activeChatConversationId === Number(e.conversation_id)) return;
                    dot?.classList.add('show');
                    toggleDot?.classList.add('show');
                });
        });
    </script>

    @auth
    <div class="post-overlay" id="postModal" aria-hidden="true">
        <div class="post-box glass" role="dialog" aria-modal="true" aria-labelledby="postModalTitle" style="padding: 1.4rem; overflow-y: auto;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
                <h2 id="postModalTitle" style="margin:0; font-size:1.25rem;">Buat Posting</h2>
                <button type="button" id="closePostModal" aria-label="Tutup" style="background:none; border:0; font-size:1.25rem; color:var(--muted); cursor:pointer;">✕</button>
            </div>

            <form method="POST" action="{{ route('posting.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="field" style="margin-bottom:.9rem;">
                    <label style="display:block; font-weight:600; font-size:.85rem; margin-bottom:.35rem;">Jenis Laporan</label>
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:.5rem;">
                        <label style="display:flex; align-items:center; justify-content:center; gap:.4rem; padding:.55rem; border-radius:12px; border:1px solid var(--line); cursor:pointer; font-size:.88rem; font-weight:600;">
                            <input type="radio" name="jenis" value="kehilangan" checked> Kehilangan
                        </label>
                        <label style="display:flex; align-items:center; justify-content:center; gap:.4rem; padding:.55rem; border-radius:12px; border:1px solid var(--line); cursor:pointer; font-size:.88rem; font-weight:600;">
                            <input type="radio" name="jenis" value="ditemukan"> Ditemukan
                        </label>
                    </div>
                </div>

                <div class="field" style="margin-bottom:.9rem;">
                    <label style="display:block; font-weight:600; font-size:.85rem; margin-bottom:.35rem;">Upload Foto (Max 5)</label>
                    <input class="input" type="file" name="foto[]" id="postFotoInput" accept="image/*" multiple required>
                    <div id="postFotoPreview" style="display:none; gap:.5rem; margin-top:.6rem; overflow-x:auto; white-space:nowrap;"></div>
                </div>

                <div class="field" style="margin-bottom:.9rem;">
                    <label style="display:block; font-weight:600; font-size:.85rem; margin-bottom:.35rem;">Shareloc</label>
                    <div style="display:flex; gap:.5rem; align-items:center; flex-wrap:wrap; margin-bottom:.45rem;">
                        <button type="button" id="btnShareloc" class="btn" style="width:auto; padding:.5rem .9rem; font-size:.82rem; background:var(--accent-soft); color:var(--accent); border:1px solid rgb(13 148 136 / 0.25);">
                            Lokasi Saat Ini
                        </button>
                        <button type="button" id="btnPickMap" class="btn" style="width:auto; padding:.5rem .9rem; font-size:.82rem; background:var(--card-solid); color:var(--text); border:1px solid var(--line);">
                            Pilih di Peta
                        </button>
                        <span id="sharelocStatus" style="font-size:.8rem; color:var(--muted);">Belum diambil</span>
                        <button type="button" id="btnResetLoc" title="Pilih ulang lokasi" style="display:none; background:rgb(248 113 113 / 0.14); color:var(--danger); border:1px solid rgb(248 113 113 / 0.3); border-radius:999px; width:24px; height:24px; font-size:.78rem; line-height:1; cursor:pointer; place-items:center;">✕</button>
                    </div>
                    <div id="sharelocMap" style="display:none; height:200px; border-radius:12px; margin-bottom:.5rem; border:1px solid var(--line); overflow:hidden;"></div>
                    <input class="input" type="text" name="lokasi_nama" id="postLokasiNama" placeholder="Nama tempat / patokan (mis. Kantin)">
                    <input type="hidden" name="latitude" id="postLat">
                    <input type="hidden" name="longitude" id="postLng">
                </div>

                <div class="field" style="margin-bottom:.9rem;">
                    <label style="display:block; font-weight:600; font-size:.85rem; margin-bottom:.35rem;">Judul</label>
                    <input class="input" type="text" name="judul" maxlength="120" placeholder="Contoh: Dompet kulit hitam di kantin" required>
                </div>

                <div class="field" style="margin-bottom:1.1rem;">
                    <label style="display:block; font-weight:600; font-size:.85rem; margin-bottom:.35rem;">Deskripsi</label>
                    <textarea class="input" name="deskripsi" id="postDeskripsi" rows="3" maxlength="3000" placeholder="Jelaskan barang yang hilang atau ditemukan..." required style="resize:vertical;"></textarea>
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-top:.3rem;">
                        <span id="postError" style="font-size:.8rem; color:var(--danger); display:none;"></span>
                        <span id="postCharCount" style="font-size:.8rem; color:var(--muted); margin-left:auto;">0/3000</span>
                    </div>
                </div>

                <div style="display:flex; gap:.6rem;">
                    <button type="button" id="cancelPostModal" class="btn" style="background:var(--card-solid); color:var(--text); border:1px solid var(--line);">Batal</button>
                    <button type="submit" id="postSubmitBtn" class="btn" style="background:var(--aurora); color:#fff; border:0;">Kirim</button>
                </div>
            </form>
        </div>
    </div>

    <style>
        .post-overlay {
            position: fixed; inset: 0; z-index: 210;
            display: grid; place-items: center; padding: 1rem;
            background: rgb(15 23 42 / 0.45);
            backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px);
            opacity: 0; visibility: hidden;
            transition: opacity .25s ease, visibility .25s ease;
        }
        .post-overlay.show { opacity: 1; visibility: visible; }
        .post-box {
            width: 100%; max-width: 440px; padding: 0;
            max-height: calc(100dvh - 2rem); overflow-y: scroll; overscroll-behavior: contain;
            scrollbar-width: none;
            border-radius: 22px; background: var(--card-solid);
            border: 1px solid var(--line); box-shadow: var(--glass-shadow);
            transform: translateY(12px) scale(.97);
            transition: transform .25s cubic-bezier(.22, 1, .36, 1);
        }
        .post-box::-webkit-scrollbar {
            display: none;
        }
        .post-overlay.show .post-box { transform: none; }
    </style>

    <script>
        (function () {
            const modal = document.getElementById('postModal');
            const openBtn = document.getElementById('openPostModal');
            const closeBtn = document.getElementById('closePostModal');
            const cancelBtn = document.getElementById('cancelPostModal');
            const nav = document.getElementById('bottomNav');
            const backdrop = document.getElementById('navBackdrop');
            if (!modal || !openBtn) return;

            const openModal = () => {
                nav?.classList.remove('open');
                backdrop?.classList.remove('show');
                modal.classList.add('show');
                modal.setAttribute('aria-hidden', 'false');
            };
            const closeModal = () => {
                modal.classList.remove('show');
                modal.setAttribute('aria-hidden', 'true');
            };

            openBtn.addEventListener('click', openModal);
            closeBtn?.addEventListener('click', closeModal);
            cancelBtn?.addEventListener('click', closeModal);
            modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
            document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && modal.classList.contains('show')) closeModal(); });

            const fotoInput = document.getElementById('postFotoInput');
            const fotoPreview = document.getElementById('postFotoPreview');
            fotoInput?.addEventListener('change', () => {
                fotoPreview.innerHTML = '';
                const files = Array.from(fotoInput.files || []);
                if (!files.length) { fotoPreview.style.display = 'none'; return; }
                if (files.length > 5) {
                    alert('Maksimal 5 foto');
                    fotoInput.value = '';
                    return;
                }
                fotoPreview.style.display = 'flex';
                files.forEach(file => {
                    const img = document.createElement('img');
                    img.src = URL.createObjectURL(file);
                    img.alt = 'Preview';
                    img.style.cssText = 'width:120px; height:120px; object-fit:cover; border-radius:12px; flex-shrink:0;';
                    fotoPreview.appendChild(img);
                });
            });

            const btnLoc = document.getElementById('btnShareloc');
            const btnPickMap = document.getElementById('btnPickMap');
            const mapEl = document.getElementById('sharelocMap');
            const locStatus = document.getElementById('sharelocStatus');
            const latInput = document.getElementById('postLat');
            const lngInput = document.getElementById('postLng');

            let map = null;
            let marker = null;

            const setCoords = async (lat, lng) => {
                latInput.value = Number(lat).toFixed(7);
                lngInput.value = Number(lng).toFixed(7);
                locStatus.textContent = 'Mencari alamat...';
                locStatus.style.color = 'var(--muted)';
                try {
                    const res = await fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${latInput.value}&lon=${lngInput.value}&accept-language=id`);
                    const data = await res.json();
                    const a = data?.address || {};
                    const parts = [a.road || a.pedestrian, a.village || a.suburb || a.neighbourhood, a.county || a.city_district || a.district, a.city || a.town || a.regency].filter(Boolean);
                    const readable = parts.length ? parts.join(', ') : (data?.display_name || 'Lokasi tersimpan');
                    locStatus.textContent = readable;
                    locStatus.style.color = 'var(--success)';
                    const locInput = document.getElementById('postLokasiNama');
                    if (locInput && !locInput.value.trim()) locInput.value = readable;
                } catch (_) {
                    locStatus.textContent = 'Lokasi tersimpan';
                    locStatus.style.color = 'var(--success)';
                }
            };

            const initMap = (lat = -6.200000, lng = 106.816666) => {
                mapEl.style.display = 'block';
                if (!map) {
                    map = L.map(mapEl).setView([lat, lng], 15);
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '© OpenStreetMap'
                    }).addTo(map);
                    marker = L.marker([lat, lng], { draggable: true }).addTo(map);
                    marker.on('dragend', () => {
                        const p = marker.getLatLng();
                        setCoords(p.lat, p.lng);
                    });
                    map.on('click', (e) => {
                        marker.setLatLng(e.latlng);
                        setCoords(e.latlng.lat, e.latlng.lng);
                    });
                } else {
                    map.setView([lat, lng], 15);
                    marker.setLatLng([lat, lng]);
                }
                setTimeout(() => map.invalidateSize(), 150);
            };

            const btnResetLoc = document.getElementById('btnResetLoc');
            const disableLocBtn = (btn) => {
                if (!btn) return;
                btn.disabled = true;
                btn.style.opacity = '.45';
                btn.style.cursor = 'not-allowed';
                btn.style.pointerEvents = 'none';
                if (btnResetLoc) btnResetLoc.style.display = 'inline-grid';
            };
            const resetLocChoice = () => {
                [btnLoc, btnPickMap].forEach((b) => {
                    if (!b) return;
                    b.disabled = false;
                    b.style.opacity = '';
                    b.style.cursor = '';
                    b.style.pointerEvents = '';
                });
                latInput.value = '';
                lngInput.value = '';
                mapEl.style.display = 'none';
                locStatus.textContent = 'Belum diambil';
                locStatus.style.color = 'var(--muted)';
                if (btnResetLoc) btnResetLoc.style.display = 'none';
            };
            btnResetLoc?.addEventListener('click', resetLocChoice);

            btnPickMap?.addEventListener('click', () => {
                disableLocBtn(btnLoc);
                const lat = parseFloat(latInput.value) || -6.200000;
                const lng = parseFloat(lngInput.value) || 106.816666;
                initMap(lat, lng);
                setCoords(lat, lng);
            });

            btnLoc?.addEventListener('click', () => {
                disableLocBtn(btnPickMap);
                if (!navigator.geolocation) {
                    locStatus.textContent = 'Browser tidak mendukung lokasi.';
                    return;
                }
                locStatus.textContent = 'Mengambil lokasi...';
                locStatus.style.color = 'var(--muted)';
                navigator.geolocation.getCurrentPosition(
                    (pos) => {
                        setCoords(pos.coords.latitude, pos.coords.longitude);
                        if (mapEl.style.display === 'block') {
                            initMap(pos.coords.latitude, pos.coords.longitude);
                        }
                    },
                    () => {
                        locStatus.textContent = 'Gagal mengambil lokasi.';
                        locStatus.style.color = 'var(--danger)';
                    }
                );
            });

            const deskripsi = document.getElementById('postDeskripsi');
            const charCount = document.getElementById('postCharCount');
            deskripsi?.addEventListener('input', () => {
                const len = deskripsi.value.length;
                charCount.textContent = `${len}/3000`;
            });

            const form = modal.querySelector('form');
            const submitBtn = document.getElementById('postSubmitBtn');
            const errorEl = document.getElementById('postError');
            form?.addEventListener('submit', (e) => {
                if (submitBtn.disabled) {
                    e.preventDefault();
                    return;
                }
                errorEl.style.display = 'none';
                submitBtn.disabled = true;
                submitBtn.textContent = 'Mengirim...';
            });

            @if($errors->hasAny(['jenis', 'judul', 'foto', 'fotos', 'deskripsi', 'lokasi_nama', 'latitude', 'longitude']))
                errorEl.textContent = '{{ $errors->first() }}';
                errorEl.style.display = 'block';
                submitBtn.disabled = false;
                submitBtn.textContent = 'Kirim';
                modal.classList.add('show');
            @endif
        })();

        document.addEventListener('DOMContentLoaded', () => {
            if (!window.Echo) return;
            const dot = document.getElementById('navChatDot');
            const toggleDot = document.getElementById('navToggleDot');
            if (!dot && !toggleDot) return;

            const isChatPage = @json(request()->is('chat*'));

            window.Echo.private('App.Models.User.{{ auth()->id() }}')
                .listen('.message.sent', (e) => {
                    if (isChatPage || window.activeChatConversationId === Number(e.conversation_id)) return;
                    dot?.classList.add('show');
                    toggleDot?.classList.add('show');
                });
        });
    </script>
    @endauth
    </nav>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <div class="post-overlay" id="viewMapModal" aria-hidden="true">
        <div class="post-box glass" role="dialog" aria-modal="true" style="max-width:500px; max-height:400px;">
            <div style="display:flex; justify-content:space-between; align-items:center; padding:.6rem 1rem; height:50px;">
                <h2 id="viewMapTitle" style="margin:0; font-size:1rem;">Lokasi</h2>
                <button type="button" id="closeViewMap" aria-label="Tutup" style="background:none; border:0; font-size:1rem; color:var(--text); cursor:pointer; padding:0;">✕</button>
            </div>
            <div id="viewMapCanvas" style="height:300px; width:100%;"></div>
            <div style="padding:.6rem 1rem; display:flex; align-items:center; justify-content:center; height:50px; border-top:1px solid var(--line);">
                <a id="viewMapExternal" href="#" target="_blank" rel="noopener" style="color:var(--accent); font-weight:600; text-decoration:none; font-size:.9rem;">Buka di Google Maps</a>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const modal = document.getElementById('viewMapModal');
            const canvas = document.getElementById('viewMapCanvas');
            const titleEl = document.getElementById('viewMapTitle');
            const extLink = document.getElementById('viewMapExternal');
            let vMap = null;
            let vMarker = null;

            const closeMap = () => { modal?.classList.remove('show'); modal?.setAttribute('aria-hidden', 'true'); };
            document.getElementById('closeViewMap')?.addEventListener('click', closeMap);
            modal?.addEventListener('click', (e) => { if (e.target === modal) closeMap(); });
            document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && modal?.classList.contains('show')) closeMap(); });

            document.addEventListener('click', (e) => {
                const btn = e.target.closest('.js-view-map');
                if (!btn) return;
                const lat = parseFloat(btn.dataset.lat);
                const lng = parseFloat(btn.dataset.lng);
                const label = btn.dataset.label || 'Lokasi Barang';
                if (isNaN(lat) || isNaN(lng)) return;

                const cleanLabel = label.replace(/📍\s*/, '');
                titleEl.textContent = cleanLabel;
                extLink.href = `https://www.google.com/maps?q=${lat},${lng}`;
                modal.classList.add('show');
                modal.setAttribute('aria-hidden', 'false');

                setTimeout(() => {
                    if (!vMap) {
                        vMap = L.map(canvas).setView([lat, lng], 16);
                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap' }).addTo(vMap);
                        vMarker = L.marker([lat, lng]).addTo(vMap);
                    } else {
                        vMap.setView([lat, lng], 16);
                        vMarker.setLatLng([lat, lng]);
                    }
                    vMap.invalidateSize();
                }, 150);
            });
        })();

        document.addEventListener('DOMContentLoaded', () => {
            if (!window.Echo) return;
            const dot = document.getElementById('navChatDot');
            const toggleDot = document.getElementById('navToggleDot');
            if (!dot && !toggleDot) return;

            const isChatPage = @json(request()->is('chat*'));

            window.Echo.private('App.Models.User.{{ auth()->id() }}')
                .listen('.message.sent', (e) => {
                    if (isChatPage || window.activeChatConversationId === Number(e.conversation_id)) return;
                    dot?.classList.add('show');
                    toggleDot?.classList.add('show');
                });
        });
    </script>

    @auth
    <div class="post-overlay" id="postModal" aria-hidden="true">
        <div class="post-box glass" role="dialog" aria-modal="true" aria-labelledby="postModalTitle" style="padding: 1.4rem; overflow-y: auto;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
                <h2 id="postModalTitle" style="margin:0; font-size:1.25rem;">Buat Posting</h2>
                <button type="button" id="closePostModal" aria-label="Tutup" style="background:none; border:0; font-size:1.25rem; color:var(--muted); cursor:pointer;">✕</button>
            </div>

            <form method="POST" action="{{ route('posting.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="field" style="margin-bottom:.9rem;">
                    <label style="display:block; font-weight:600; font-size:.85rem; margin-bottom:.35rem;">Jenis Laporan</label>
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:.5rem;">
                        <label style="display:flex; align-items:center; justify-content:center; gap:.4rem; padding:.55rem; border-radius:12px; border:1px solid var(--line); cursor:pointer; font-size:.88rem; font-weight:600;">
                            <input type="radio" name="jenis" value="kehilangan" checked> Kehilangan
                        </label>
                        <label style="display:flex; align-items:center; justify-content:center; gap:.4rem; padding:.55rem; border-radius:12px; border:1px solid var(--line); cursor:pointer; font-size:.88rem; font-weight:600;">
                            <input type="radio" name="jenis" value="ditemukan"> Ditemukan
                        </label>
                    </div>
                </div>

                <div class="field" style="margin-bottom:.9rem;">
                    <label style="display:block; font-weight:600; font-size:.85rem; margin-bottom:.35rem;">Upload Foto (Max 5)</label>
                    <input class="input" type="file" name="foto[]" id="postFotoInput" accept="image/*" multiple required>
                    <div id="postFotoPreview" style="display:none; gap:.5rem; margin-top:.6rem; overflow-x:auto; white-space:nowrap;"></div>
                </div>

                <div class="field" style="margin-bottom:.9rem;">
                    <label style="display:block; font-weight:600; font-size:.85rem; margin-bottom:.35rem;">Shareloc</label>
                    <div style="display:flex; gap:.5rem; align-items:center; flex-wrap:wrap; margin-bottom:.45rem;">
                        <button type="button" id="btnShareloc" class="btn" style="width:auto; padding:.5rem .9rem; font-size:.82rem; background:var(--accent-soft); color:var(--accent); border:1px solid rgb(13 148 136 / 0.25);">
                            Lokasi Saat Ini
                        </button>
                        <button type="button" id="btnPickMap" class="btn" style="width:auto; padding:.5rem .9rem; font-size:.82rem; background:var(--card-solid); color:var(--text); border:1px solid var(--line);">
                            Pilih di Peta
                        </button>
                        <span id="sharelocStatus" style="font-size:.8rem; color:var(--muted);">Belum diambil</span>
                        <button type="button" id="btnResetLoc" title="Pilih ulang lokasi" style="display:none; background:rgb(248 113 113 / 0.14); color:var(--danger); border:1px solid rgb(248 113 113 / 0.3); border-radius:999px; width:24px; height:24px; font-size:.78rem; line-height:1; cursor:pointer; place-items:center;">✕</button>
                    </div>
                    <div id="sharelocMap" style="display:none; height:200px; border-radius:12px; margin-bottom:.5rem; border:1px solid var(--line); overflow:hidden;"></div>
                    <input class="input" type="text" name="lokasi_nama" id="postLokasiNama" placeholder="Nama tempat / patokan (mis. Kantin)">
                    <input type="hidden" name="latitude" id="postLat">
                    <input type="hidden" name="longitude" id="postLng">
                </div>

                <div class="field" style="margin-bottom:.9rem;">
                    <label style="display:block; font-weight:600; font-size:.85rem; margin-bottom:.35rem;">Judul</label>
                    <input class="input" type="text" name="judul" maxlength="120" placeholder="Contoh: Dompet kulit hitam di kantin" required>
                </div>

                <div class="field" style="margin-bottom:1.1rem;">
                    <label style="display:block; font-weight:600; font-size:.85rem; margin-bottom:.35rem;">Deskripsi</label>
                    <textarea class="input" name="deskripsi" rows="3" placeholder="Jelaskan barang yang hilang atau ditemukan..." required style="resize:vertical;"></textarea>
                </div>

                <div style="display:flex; gap:.6rem;">
                    <button type="button" id="cancelPostModal" class="btn" style="background:var(--card-solid); color:var(--text); border:1px solid var(--line);">Batal</button>
                    <button type="submit" class="btn" style="background:var(--aurora); color:#fff; border:0;">Kirim</button>
                </div>
            </form>
        </div>
    </div>

    <style>
        .post-overlay {
            position: fixed; inset: 0; z-index: 210;
            display: grid; place-items: center; padding: 1rem;
            background: rgb(15 23 42 / 0.45);
            backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px);
            opacity: 0; visibility: hidden;
            transition: opacity .25s ease, visibility .25s ease;
        }
        .post-overlay.show { opacity: 1; visibility: visible; }
        .post-box {
            width: 100%; max-width: 440px; padding: 0;
            max-height: calc(100dvh - 2rem); overflow-y: scroll; overscroll-behavior: contain;
            scrollbar-width: none;
            border-radius: 22px; background: var(--card-solid);
            border: 1px solid var(--line); box-shadow: var(--glass-shadow);
            transform: translateY(12px) scale(.97);
            transition: transform .25s cubic-bezier(.22, 1, .36, 1);
        }
        .post-box::-webkit-scrollbar {
            display: none;
        }
        .post-overlay.show .post-box { transform: none; }
    </style>

    <script>
        (function () {
            const modal = document.getElementById('postModal');
            const openBtn = document.getElementById('openPostModal');
            const closeBtn = document.getElementById('closePostModal');
            const cancelBtn = document.getElementById('cancelPostModal');
            const nav = document.getElementById('bottomNav');
            const backdrop = document.getElementById('navBackdrop');
            if (!modal || !openBtn) return;

            const openModal = () => {
                nav?.classList.remove('open');
                backdrop?.classList.remove('show');
                modal.classList.add('show');
                modal.setAttribute('aria-hidden', 'false');
            };
            const closeModal = () => {
                modal.classList.remove('show');
                modal.setAttribute('aria-hidden', 'true');
            };

            openBtn.addEventListener('click', openModal);
            closeBtn?.addEventListener('click', closeModal);
            cancelBtn?.addEventListener('click', closeModal);
            modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
            document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && modal.classList.contains('show')) closeModal(); });

            const fotoInput = document.getElementById('postFotoInput');
            const fotoPreview = document.getElementById('postFotoPreview');
            fotoInput?.addEventListener('change', () => {
                fotoPreview.innerHTML = '';
                const files = Array.from(fotoInput.files || []);
                if (!files.length) { fotoPreview.style.display = 'none'; return; }
                if (files.length > 5) {
                    alert('Maksimal 5 foto');
                    fotoInput.value = '';
                    return;
                }
                fotoPreview.style.display = 'flex';
                files.forEach(file => {
                    const img = document.createElement('img');
                    img.src = URL.createObjectURL(file);
                    img.alt = 'Preview';
                    img.style.cssText = 'width:120px; height:120px; object-fit:cover; border-radius:12px; flex-shrink:0;';
                    fotoPreview.appendChild(img);
                });
            });

            const btnLoc = document.getElementById('btnShareloc');
            const btnPickMap = document.getElementById('btnPickMap');
            const mapEl = document.getElementById('sharelocMap');
            const locStatus = document.getElementById('sharelocStatus');
            const latInput = document.getElementById('postLat');
            const lngInput = document.getElementById('postLng');

            let map = null;
            let marker = null;

            const setCoords = async (lat, lng) => {
                latInput.value = Number(lat).toFixed(7);
                lngInput.value = Number(lng).toFixed(7);
                locStatus.textContent = 'Mencari alamat...';
                locStatus.style.color = 'var(--muted)';
                try {
                    const res = await fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${latInput.value}&lon=${lngInput.value}&accept-language=id`);
                    const data = await res.json();
                    const a = data?.address || {};
                    const parts = [a.road || a.pedestrian, a.village || a.suburb || a.neighbourhood, a.county || a.city_district || a.district, a.city || a.town || a.regency].filter(Boolean);
                    const readable = parts.length ? parts.join(', ') : (data?.display_name || 'Lokasi tersimpan');
                    locStatus.textContent = readable;
                    locStatus.style.color = 'var(--success)';
                    const locInput = document.getElementById('postLokasiNama');
                    if (locInput && !locInput.value.trim()) locInput.value = readable;
                } catch (_) {
                    locStatus.textContent = 'Lokasi tersimpan';
                    locStatus.style.color = 'var(--success)';
                }
            };

            const initMap = (lat = -6.200000, lng = 106.816666) => {
                mapEl.style.display = 'block';
                if (!map) {
                    map = L.map(mapEl).setView([lat, lng], 15);
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '© OpenStreetMap'
                    }).addTo(map);
                    marker = L.marker([lat, lng], { draggable: true }).addTo(map);
                    marker.on('dragend', () => {
                        const p = marker.getLatLng();
                        setCoords(p.lat, p.lng);
                    });
                    map.on('click', (e) => {
                        marker.setLatLng(e.latlng);
                        setCoords(e.latlng.lat, e.latlng.lng);
                    });
                } else {
                    map.setView([lat, lng], 15);
                    marker.setLatLng([lat, lng]);
                }
                setTimeout(() => map.invalidateSize(), 150);
            };

            const btnResetLoc = document.getElementById('btnResetLoc');
            const disableLocBtn = (btn) => {
                if (!btn) return;
                btn.disabled = true;
                btn.style.opacity = '.45';
                btn.style.cursor = 'not-allowed';
                btn.style.pointerEvents = 'none';
                if (btnResetLoc) btnResetLoc.style.display = 'inline-grid';
            };
            const resetLocChoice = () => {
                [btnLoc, btnPickMap].forEach((b) => {
                    if (!b) return;
                    b.disabled = false;
                    b.style.opacity = '';
                    b.style.cursor = '';
                    b.style.pointerEvents = '';
                });
                latInput.value = '';
                lngInput.value = '';
                mapEl.style.display = 'none';
                locStatus.textContent = 'Belum diambil';
                locStatus.style.color = 'var(--muted)';
                if (btnResetLoc) btnResetLoc.style.display = 'none';
            };
            btnResetLoc?.addEventListener('click', resetLocChoice);

            btnPickMap?.addEventListener('click', () => {
                disableLocBtn(btnLoc);
                const lat = parseFloat(latInput.value) || -6.200000;
                const lng = parseFloat(lngInput.value) || 106.816666;
                initMap(lat, lng);
                setCoords(lat, lng);
            });

            btnLoc?.addEventListener('click', () => {
                disableLocBtn(btnPickMap);
                if (!navigator.geolocation) {
                    locStatus.textContent = 'Browser tidak mendukung lokasi.';
                    return;
                }
                locStatus.textContent = 'Mengambil lokasi...';
                locStatus.style.color = 'var(--muted)';
                navigator.geolocation.getCurrentPosition(
                    (pos) => {
                        setCoords(pos.coords.latitude, pos.coords.longitude);
                        if (mapEl.style.display === 'block') {
                            initMap(pos.coords.latitude, pos.coords.longitude);
                        }
                    },
                    () => {
                        locStatus.textContent = 'Gagal mengambil lokasi.';
                        locStatus.style.color = 'var(--danger)';
                    }
                );
            });
        })();
    </script>
    @endauth
</body>
</html>