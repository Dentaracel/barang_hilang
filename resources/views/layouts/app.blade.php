@php
    $current = request()->route()?->getName();
    $backMap = [
        'profil.publik' => 'pencarian',  // profil orang lain -> pencarian
        'pengaturan'    => 'profil',     // pengaturan -> profil sendiri
        'profil.edit'   => 'profil',     // edit profil -> profil sendiri
    ];
    $showBack = isset($backMap[$current]);
    $backRoute = $backMap[$current] ?? 'home';
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Barang Hilang')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        html { overflow-y: scroll; }
        body { overflow-x: clip; }

        .back-wrap {
            position: fixed;
            top: calc(1rem + env(safe-area-inset-top));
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
        .page-main { padding-top: 4rem; }
        h1, h2 {
            font-weight: 700;
            letter-spacing: -0.02em;
        }
        button, input, select, textarea { font-family: inherit; }
    </style>
</head>
<body>
    <main class="container page-main">
                @if ($showBack)
            <div class="back-wrap">
                <a href="{{ route($backRoute) }}" class="back-btn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
                    Kembali
                </a>
            </div>
        @endif

        @yield('content')
    </main>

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
            <a href="/" class="nav-item {{ request()->is('/') ? 'active' : '' }}" title="Beranda">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6h-6v6H4a1 1 0 0 1-1-1z"/></svg>
            </a>

            {{-- Pencarian --}}
            <a href="{{ route('pencarian') }}" class="nav-item {{ request()->is('pencarian*') ? 'active' : '' }}" title="Pencarian">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
            </a>

            {{-- Chating --}}
            <a href="#" class="nav-item {{ request()->is('chat*') ? 'active' : '' }}" title="Chating">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/></svg>
            </a>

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
        </button>
    </nav>

    @auth
    <div class="post-overlay" id="postModal" aria-hidden="true">
        <div class="post-box glass" role="dialog" aria-modal="true" aria-labelledby="postModalTitle">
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
                    <label style="display:block; font-weight:600; font-size:.85rem; margin-bottom:.35rem;">Upload Foto</label>
                    <input class="input" type="file" name="foto" id="postFotoInput" accept="image/*" required>
                    <img id="postFotoPreview" alt="Preview foto" style="display:none; width:100%; max-height:180px; object-fit:cover; border-radius:12px; margin-top:.6rem;">
                </div>

                <div class="field" style="margin-bottom:.9rem;">
                    <label style="display:block; font-weight:600; font-size:.85rem; margin-bottom:.35rem;">Shareloc</label>
                    <div style="display:flex; gap:.5rem; align-items:center; margin-bottom:.45rem;">
                        <button type="button" id="btnShareloc" class="btn" style="width:auto; padding:.5rem .9rem; font-size:.82rem; background:var(--accent-soft); color:var(--accent); border:1px solid rgb(13 148 136 / 0.25);">
                            Ambil Lokasi Saat Ini
                        </button>
                        <span id="sharelocStatus" style="font-size:.8rem; color:var(--muted);">Belum diambil</span>
                    </div>
                    <input class="input" type="text" name="lokasi_nama" placeholder="Patokan lokasi (opsional, mis. Kantin)">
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
            width: 100%; max-width: 440px; padding: 1.4rem;
            max-height: calc(100dvh - 2rem); overflow-y: auto; overscroll-behavior: contain;
            border-radius: 22px; background: var(--card-solid);
            border: 1px solid var(--line); box-shadow: var(--glass-shadow);
            transform: translateY(12px) scale(.97);
            transition: transform .25s cubic-bezier(.22, 1, .36, 1);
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
                const file = fotoInput.files?.[0];
                if (!file) { fotoPreview.style.display = 'none'; return; }
                fotoPreview.src = URL.createObjectURL(file);
                fotoPreview.style.display = 'block';
            });

            const btnLoc = document.getElementById('btnShareloc');
            const locStatus = document.getElementById('sharelocStatus');
            const latInput = document.getElementById('postLat');
            const lngInput = document.getElementById('postLng');
            btnLoc?.addEventListener('click', () => {
                if (!navigator.geolocation) {
                    locStatus.textContent = 'Browser tidak mendukung lokasi.';
                    return;
                }
                locStatus.textContent = 'Mengambil lokasi...';
                navigator.geolocation.getCurrentPosition(
                    (pos) => {
                        latInput.value = pos.coords.latitude.toFixed(7);
                        lngInput.value = pos.coords.longitude.toFixed(7);
                        locStatus.textContent = `Tersimpan (${latInput.value}, ${lngInput.value})`;
                        locStatus.style.color = 'var(--success)';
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
    </nav>

    @auth
    <div class="post-overlay" id="postModal" aria-hidden="true">
        <div class="post-box glass" role="dialog" aria-modal="true" aria-labelledby="postModalTitle">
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
                    <label style="display:block; font-weight:600; font-size:.85rem; margin-bottom:.35rem;">Upload Foto</label>
                    <input class="input" type="file" name="foto" id="postFotoInput" accept="image/*" required>
                    <img id="postFotoPreview" alt="Preview foto" style="display:none; width:100%; max-height:180px; object-fit:cover; border-radius:12px; margin-top:.6rem;">
                </div>

                <div class="field" style="margin-bottom:.9rem;">
                    <label style="display:block; font-weight:600; font-size:.85rem; margin-bottom:.35rem;">Shareloc</label>
                    <div style="display:flex; gap:.5rem; align-items:center; margin-bottom:.45rem;">
                        <button type="button" id="btnShareloc" class="btn" style="width:auto; padding:.5rem .9rem; font-size:.82rem; background:var(--accent-soft); color:var(--accent); border:1px solid rgb(13 148 136 / 0.25);">
                            Ambil Lokasi Saat Ini
                        </button>
                        <span id="sharelocStatus" style="font-size:.8rem; color:var(--muted);">Belum diambil</span>
                    </div>
                    <input class="input" type="text" name="lokasi_nama" placeholder="Patokan lokasi (opsional, mis. Kantin)">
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
            width: 100%; max-width: 440px; padding: 1.4rem;
            max-height: calc(100dvh - 2rem); overflow-y: auto; overscroll-behavior: contain;
            border-radius: 22px; background: var(--card-solid);
            border: 1px solid var(--line); box-shadow: var(--glass-shadow);
            transform: translateY(12px) scale(.97);
            transition: transform .25s cubic-bezier(.22, 1, .36, 1);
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
                const file = fotoInput.files?.[0];
                if (!file) { fotoPreview.style.display = 'none'; return; }
                fotoPreview.src = URL.createObjectURL(file);
                fotoPreview.style.display = 'block';
            });

            const btnLoc = document.getElementById('btnShareloc');
            const locStatus = document.getElementById('sharelocStatus');
            const latInput = document.getElementById('postLat');
            const lngInput = document.getElementById('postLng');
            btnLoc?.addEventListener('click', () => {
                if (!navigator.geolocation) {
                    locStatus.textContent = 'Browser tidak mendukung lokasi.';
                    return;
                }
                locStatus.textContent = 'Mengambil lokasi...';
                navigator.geolocation.getCurrentPosition(
                    (pos) => {
                        latInput.value = pos.coords.latitude.toFixed(7);
                        lngInput.value = pos.coords.longitude.toFixed(7);
                        locStatus.textContent = `Tersimpan (${latInput.value}, ${lngInput.value})`;
                        locStatus.style.color = 'var(--success)';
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