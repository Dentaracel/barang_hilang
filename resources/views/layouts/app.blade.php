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
    <meta name="turbo-cache-control" content="no-cache">
    <title>@yield('title', 'Barang Hilang')</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">
    <link rel="preload" as="image" href="{{ asset('images/app-bg.jpg') }}">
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
            background: linear-gradient(to bottom, rgb(255 249 240 / 0.92) 0%, rgb(255 249 240 / 0.55) 55%, transparent 100%);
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
            color: #081F5C;
            background: #FFFFFF;
            border: 1px solid #D0E3FF;
            box-shadow: 0 4px 12px rgb(8 31 92 / 0.06);
            cursor: pointer;
            text-decoration: none;
            transition: background .2s, color .2s, border-color .2s;
        }
        .tb-icon-btn:hover {
            background: #D0E3FF;
            border-color: #7096D1;
            color: #081F5C;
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
        .notif-wrap { position: relative; }
        .notif-count-badge {
            position: absolute;
            top: -4px;
            right: -4px;
            min-width: 18px;
            height: 18px;
            padding: 0 5px;
            border-radius: 999px;
            background: #ef4444;
            color: #fff;
            font-size: 10px;
            font-weight: 800;
            line-height: 18px;
            text-align: center;
            border: 2px solid #FFF9F0;
            box-shadow: 0 2px 6px rgb(239 68 68 / 0.45);
            display: none;
            pointer-events: none;
        }
        .notif-count-badge.show { display: block; }
        .notif-overlay {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 1.25rem;
            background: rgb(8 31 92 / 0.42);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            overscroll-behavior: contain;
        }
        .notif-overlay.open { display: flex; }
        #csConfirmOverlay {
            display: flex !important;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity .22s ease, visibility .22s ease;
        }
        #csConfirmOverlay > div {
            transform: scale(0.94) translateY(10px);
            opacity: 0;
            transition: transform .26s cubic-bezier(.22, 1, .36, 1), opacity .22s ease;
        }
        #csConfirmOverlay.open {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }
        #csConfirmOverlay.open > div {
            transform: scale(1) translateY(0);
            opacity: 1;
        }
        .notif-panel {
            width: min(620px, calc(100vw - 2rem));
            max-height: 82vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            border-radius: 24px;
            background: #FFF9F0;
            border: 1px solid #D0E3FF;
            box-shadow: 0 24px 64px rgb(8 31 92 / 0.18);
            padding: 1.35rem 1.45rem;
        }
        .notif-head {
            display: flex; align-items: center; justify-content: space-between;
            flex: none;
            padding: 0 0 .9rem; margin-bottom: 1rem;
            border-bottom: 1px solid #D0E3FF;
            font-size: 1.1rem; font-weight: 800; color: #081F5C; letter-spacing: -0.02em;
        }
        .notif-close {
            width: 34px; height: 34px; border-radius: 50%;
            border: 1px solid #D0E3FF;
            background: #FFFFFF;
            color: #081F5C; font-size: 1.2rem; line-height: 1;
            display: grid; place-items: center; cursor: pointer;
            transition: background .2s, border-color .2s, transform .2s;
        }
        .notif-close:hover { background: #FEE2E2; border-color: #FCA5A5; color: #DC2626; transform: rotate(90deg); }
        .notif-list {
            display: flex;
            flex-direction: column;
            gap: .8rem;
            flex: 1; min-height: 0;
            overflow-y: auto; overscroll-behavior: contain;
            scrollbar-width: none; -ms-overflow-style: none;
            padding-bottom: .25rem;
        }
        .notif-list::-webkit-scrollbar { display: none; }
        .notif-item {
            padding: 1rem 1.1rem; border-radius: 16px;
            background: #FFFFFF;
            border: 1px solid #E2ECFB;
            box-shadow: 0 6px 18px rgb(8 31 92 / 0.05);
            min-width: 0; flex-shrink: 0;
            transition: border-color .2s, box-shadow .2s, transform .2s;
        }
        .notif-item:hover {
            border-color: #BAD6EB;
            box-shadow: 0 10px 24px rgb(8 31 92 / 0.08);
            transform: translateY(-1px);
        }
        .notif-item-top { display: flex; align-items: center; gap: .55rem; flex-wrap: wrap; margin-bottom: .45rem; min-width: 0; }
        .notif-badge {
            font-size: .71rem; font-weight: 700; padding: .22rem .62rem; border-radius: 999px; flex: none;
            letter-spacing: .01em;
        }
        .notif-badge.info { background: #D0E3FF; color: #334EAC; }
        .notif-badge.warning { background: #FEF3C7; color: #B45309; }
        .notif-badge.success { background: #DCFCE7; color: #15803D; }
        .notif-title { font-size: .96rem; font-weight: 700; color: #081F5C; overflow-wrap: anywhere; word-break: break-word; }
        .notif-msg { font-size: .88rem; color: #4A5D85; line-height: 1.6; margin: 0 0 .5rem; white-space: pre-line; overflow-wrap: anywhere; word-break: break-word; }
        .notif-time { font-size: .75rem; color: #7096D1; font-weight: 500; }
        .notif-empty { font-size: .9rem; color: #4A5D85; text-align: center; padding: 2.2rem .5rem; margin: 0; }
        .cs-panel {
            height: min(560px, 82vh);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        .cs-tabs { display: flex; gap: .4rem; margin-bottom: 1rem; flex-wrap: wrap; flex: none; }
        .cs-tab-btn {
            padding: .46rem .9rem; border-radius: 999px; border: 1px solid #D0E3FF;
            background: #F7F2EB; color: #4A5D85; font-size: .82rem; font-weight: 600; cursor: pointer;
            transition: background .2s, color .2s, border-color .2s;
        }
        .cs-tab-btn.active { background: #334EAC; color: #fff; border-color: transparent; }
        .cs-pane { display: none; flex: 1; min-height: 0; overflow-y: auto; overscroll-behavior: contain; scrollbar-width: none; -ms-overflow-style: none; }
        .cs-pane::-webkit-scrollbar { display: none; }
        .cs-pane.active { display: block; }
        .cs-faq { display: grid; gap: .55rem; }
        .cs-faq details {
            border-radius: 12px; background: #F7F2EB; border: 1px solid #E8F0FC;
            padding: .75rem .9rem;
        }
        .cs-faq summary { font-size: .88rem; font-weight: 700; color: #081F5C; cursor: pointer; list-style: none; }
        .cs-faq details p { margin: .5rem 0 0; font-size: .84rem; color: #4A5D85; line-height: 1.5; }
        .cs-m-form { display: grid; gap: .75rem; }
        .cs-m-field label { display: block; font-size: .78rem; font-weight: 600; color: #4A5D85; margin-bottom: .3rem; }
        .cs-m-input, .cs-m-textarea {
            width: 100%; padding: .62rem .8rem; border-radius: 11px;
            background: #F7F2EB; border: 1px solid #D0E3FF;
            color: #081F5C; font-size: .88rem; outline: none;
        }
        .cs-m-input:focus, .cs-m-textarea:focus { border-color: #334EAC; background: #FFFFFF; }
        .cs-m-textarea { min-height: 86px; resize: vertical; scrollbar-width: none; }
        .cs-m-textarea::-webkit-scrollbar { display: none; }
        .cs-m-submit {
            padding: .65rem 1.2rem; border-radius: 11px; border: 0;
            background: #334EAC; color: #fff;
            font-size: .88rem; font-weight: 700; cursor: pointer; justify-self: start;
        }
        .cs-m-msg { padding: .6rem .85rem; border-radius: 10px; font-size: .83rem; font-weight: 600; display: none; }
        .cs-m-msg.ok { display: block; background: #DCFCE7; color: #15803D; border: 1px solid #86EFAC; }
        .cs-m-msg.err { display: block; background: #FEE2E2; color: #DC2626; border: 1px solid #FCA5A5; }
        .cs-m-foot { margin-top: .95rem; padding-top: .75rem; border-top: 1px solid #E8F0FC; font-size: .78rem; color: #4A5D85; text-align: center; }
        .cs-m-foot a { color: #334EAC; text-decoration: none; font-weight: 600; }
    </style>
    @if (request()->routeIs('admin.*'))
    <style>
        .adm-shell { display: block !important; }
        .adm-side {
            position: fixed !important;
            top: 1.25rem;
            left: max(1rem, calc((100vw - 1240px) / 2 + 1rem));
            width: 230px;
            height: calc(100vh - 2.5rem);
            overflow-y: auto;
            scrollbar-width: none;
            -ms-overflow-style: none;
            z-index: 40;
        }
        .adm-side::-webkit-scrollbar { display: none; }
        .adm-main { margin-left: calc(230px + 1.25rem); }
        @media (max-width: 960px) {
            .adm-side {
                position: static !important;
                width: auto !important;
                height: auto !important;
                margin-bottom: 1rem;
            }
            .adm-main { margin-left: 0 !important; }
        }
    </style>
    @else
    <style>
        .glass,
        .hm-card,
        .pf-hero,
        .pf-card,
        .pf-stat,
        .pf-tabs,
        .pf-panel,
        .pf-post,
        .cs-shell,
        .notif-panel,
        .post-box,
        .post-detail-modal,
        .corner-profile,
        .bottom-nav,
        .tb-icon-btn,
        .back-btn,
        .hm-search,
        .hm-filter,
        .tab,
        .chat-item,
        .chat-search,
        .chat-empty,
        .chat-room-wrap,
        .chat-back-btn,
        .sv-card,
        .sv-filter,
        .sv-empty {
            border-color: #111827 !important;
            border-width: 1.6px !important;
        }
        .glass,
        .hm-card,
        .pf-hero,
        .pf-card,
        .pf-stat,
        .pf-panel,
        .pf-post,
        .cs-shell,
        .notif-panel,
        .post-box,
        .post-detail-modal,
        .chat-item,
        .chat-empty,
        .chat-room-wrap,
        .sv-card,
        .sv-empty {
            box-shadow: 4px 5px 0 rgb(17 24 39 / 0.09), 0 12px 28px rgb(8 31 92 / 0.06) !important;
        }
        .input,
        .cs-compose input,
        .cs-m-input,
        .cs-m-textarea {
            border-color: #111827 !important;
        }
        .btn,
        .nav-center,
        .cs-send,
        .cs-m-submit,
        .hm-search button {
            border: 1.6px solid #111827 !important;
        }
        .hm-filter.active,
        .pf-tab.active,
        .cs-tab-btn.active {
            border-color: #111827 !important;
        }
    </style>
    @endif
</head>
<body style="position:relative;isolation:isolate;">
    <div id="cbAppBg" data-turbo-permanent aria-hidden="true" style="position:fixed;inset:0;z-index:-2;pointer-events:none;background:#FFF9F0 url('{{ asset('images/app-bg.jpg') }}') center / cover no-repeat;opacity:0.35;filter:saturate(0.75);"></div>
    <header class="top-bar">
        <a href="{{ auth()->check() ? route('beranda') : route('home') }}" class="tb-brand">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#334EAC" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"/>
                <path d="m21 21-4.35-4.35"/>
                <path d="M11 7.5a3 3 0 0 1 3 3c0 2-3 4.5-3 4.5s-3-2.5-3-4.5a3 3 0 0 1 3-3z" fill="#334EAC" stroke="none"/>
            </svg>
            <span><span style="color:#081F5C;">Cari</span><span style="color:#334EAC;">Barang</span></span>
        </a>
        <div class="tb-actions">
            <div class="notif-wrap" id="notifWrap">
                <button type="button" class="tb-icon-btn" id="notifToggleBtn" title="Pemberitahuan" aria-label="Pemberitahuan" aria-expanded="false">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
                    <span class="notif-count-badge" id="notifCountBadge"></span>
                </button>
            </div>
            <button type="button" class="tb-icon-btn" id="csToggleBtn" title="Customer Service" aria-label="Customer Service" aria-expanded="false">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 18v-6a9 9 0 0 1 18 0v6"/><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/></svg>
            </button>
        </div>
    </header>
    <div class="notif-overlay" id="csOverlay" role="dialog" aria-modal="true" aria-label="Customer Service">
        <div class="notif-panel cs-panel">
            <div class="notif-head">
                <span>Customer Service</span>
                <button type="button" class="notif-close" id="csCloseBtn" aria-label="Tutup">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
            </div>
            <div class="cs-tabs">
                <button type="button" class="cs-tab-btn active" data-cs-tab="send">Kirim Pesan</button>
                @auth
                <button type="button" class="cs-tab-btn" data-cs-tab="mine">Riwayat Pesan</button>
                @endauth
            </div>
            <div class="cs-pane active" data-cs-pane="send">
                <div id="csFormFeedback" class="cs-m-msg" role="alert"></div>
                <form id="csTicketForm" class="cs-m-form" enctype="multipart/form-data">
                    @csrf
                    @guest
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:.65rem;">
                        <div class="cs-m-field">
                            <label for="cs-gname">Nama</label>
                            <input id="cs-gname" name="guest_name" type="text" class="cs-m-input" maxlength="100" required>
                        </div>
                        <div class="cs-m-field">
                            <label for="cs-gemail">Email</label>
                            <input id="cs-gemail" name="guest_email" type="email" class="cs-m-input" maxlength="150" required>
                        </div>
                    </div>
                    @endguest
                    <div class="cs-m-field">
                        <label for="cs-cat">Kategori</label>
                        <select id="cs-cat" name="category" class="cs-m-input" required>
                            <option value="teknis">Teknis</option>
                            <option value="akun">Akun</option>
                            <option value="laporan">Laporan</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div class="cs-m-field">
                        <label for="cs-subj">Subjek</label>
                        <input id="cs-subj" name="subject" type="text" class="cs-m-input" maxlength="150" placeholder="Ringkasan kendala Anda..." required>
                    </div>
                    <div class="cs-m-field">
                        <label for="cs-msg">Pesan</label>
                        <textarea id="cs-msg" name="message" class="cs-m-textarea" maxlength="2000" placeholder="Jelaskan detail pertanyaan atau kendala Anda..." required></textarea>
                    </div>
                    <div class="cs-m-field">
                        <label for="cs-attach">Lampiran Screenshot (opsional, maks. 2MB)</label>
                        <input id="cs-attach" name="attachment" type="file" accept="image/*" class="cs-m-input" style="padding:.45rem .65rem;">
                    </div>
                    <button type="submit" class="cs-m-submit" id="csSubmitBtn">Kirim Pesan</button>
                </form>
            </div>
            @auth
            <div class="cs-pane" data-cs-pane="mine">
                <div class="notif-list" id="csMineList">
                    <p class="notif-empty">Memuat riwayat tiket...</p>
                </div>
            </div>
            @endauth
            <div class="cs-m-foot">
                Email cadangan: <a href="mailto:support@caribarang.id">support@caribarang.id</a>
            </div>
        </div>
    </div>
    <script>
        (() => {
            const btn = document.getElementById('csToggleBtn');
            const overlay = document.getElementById('csOverlay');
            const closeBtn = document.getElementById('csCloseBtn');
            const form = document.getElementById('csTicketForm');
            const feedback = document.getElementById('csFormFeedback');
            const submitBtn = document.getElementById('csSubmitBtn');
            const mineList = document.getElementById('csMineList');
            if (!btn || !overlay) return;

            const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
            const statusLabel = (s) => s === 'closed' ? 'Selesai' : (s === 'approved' ? 'Disetujui' : (s === 'rejected' ? 'Ditolak' : 'Menunggu'));
            const statusClass = (s) => s === 'closed' ? 'success' : (s === 'approved' ? 'info' : (s === 'rejected' ? 'warning' : 'warning'));

            async function loadMine() {
                if (!mineList) return;
                mineList.innerHTML = '<p class="notif-empty">Memuat riwayat pesan...</p>';
                try {
                    const res = await fetch('{{ route("cs.tickets.mine") }}', { headers: { 'Accept': 'application/json' } });
                    const data = await res.json();
                    const items = data.tickets || [];
                    if (!items.length) {
                        mineList.innerHTML = '<p class="notif-empty">Belum ada pesan yang dikirim.</p>';
                        return;
                    }
                    mineList.innerHTML = items.map((t) => `
                        <div class="notif-item">
                            <div class="notif-item-top" style="justify-content:space-between;">
                                <div style="display:flex;align-items:center;gap:.45rem;flex-wrap:wrap;min-width:0;">
                                    <span class="notif-badge ${statusClass(t.status)}">${statusLabel(t.status)}</span>
                                    <span class="notif-title">${esc(t.subject)}</span>
                                </div>
                                <a href="${esc(t.chat_url)}" style="padding:.3rem .72rem;border-radius:999px;background:#334EAC;color:#fff;font-size:.74rem;font-weight:700;text-decoration:none;flex:none;">Buka Chat</a>
                            </div>
                            <p class="notif-msg">${esc(t.message)}</p>
                            <div class="notif-time">${esc(t.time_ago || '')}</div>
                        </div>
                    `).join('');
                } catch (e) {
                    mineList.innerHTML = '<p class="notif-empty">Gagal memuat riwayat pesan.</p>';
                }
            }

            function closeCs() {
                overlay.classList.remove('open');
                btn.setAttribute('aria-expanded', 'false');
                document.documentElement.style.overflow = '';
                document.body.style.overflow = '';
                document.querySelector('main')?.removeAttribute('inert');
            }

            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                overlay.classList.add('open');
                btn.setAttribute('aria-expanded', 'true');
                document.documentElement.style.overflow = 'hidden';
                document.body.style.overflow = 'hidden';
                document.querySelector('main')?.setAttribute('inert', '');
            });

            closeBtn?.addEventListener('click', closeCs);
            overlay.addEventListener('click', (e) => { if (e.target === overlay) closeCs(); });
            document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && overlay.classList.contains('open')) closeCs(); });

            overlay.querySelectorAll('[data-cs-tab]').forEach((tab) => {
                tab.addEventListener('click', () => {
                    const target = tab.dataset.csTab;
                    overlay.querySelectorAll('[data-cs-tab]').forEach((b) => b.classList.toggle('active', b === tab));
                    overlay.querySelectorAll('[data-cs-pane]').forEach((p) => p.classList.toggle('active', p.dataset.csPane === target));
                    if (target === 'mine') loadMine();
                });
            });

            form?.addEventListener('submit', async (e) => {
                e.preventDefault();
                feedback.className = 'cs-m-msg';
                submitBtn.disabled = true;
                try {
                    const res = await fetch('{{ route("cs.tickets.store") }}', {
                        method: 'POST',
                        headers: { 'Accept': 'application/json' },
                        body: new FormData(form),
                    });
                    const data = await res.json();
                    if (!res.ok) {
                        const firstErr = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Gagal mengirim pesan.');
                        feedback.textContent = firstErr;
                        feedback.className = 'cs-m-msg err';
                    } else {
                        feedback.textContent = data.message || 'Pesan berhasil dikirim.';
                        feedback.className = 'cs-m-msg ok';
                        form.reset();
                    }
                } catch (err) {
                    feedback.textContent = 'Terjadi kesalahan jaringan.';
                    feedback.className = 'cs-m-msg err';
                } finally {
                    submitBtn.disabled = false;
                }
            });
        })();
    </script>
    <div class="notif-overlay" id="notifOverlay" role="dialog" aria-modal="true" aria-label="Daftar pemberitahuan">
        <div class="notif-panel" id="notifPanel">
            <div class="notif-head">
                <span>Pemberitahuan</span>
                <button type="button" class="notif-close" id="notifCloseBtn" aria-label="Tutup">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
            </div>
            <div class="notif-list" id="notifList">
                <p class="notif-empty">Memuat pemberitahuan...</p>
            </div>
        </div>
    </div>
    <script>
        (() => {
            const btn = document.getElementById('notifToggleBtn');
            const badge = document.getElementById('notifCountBadge');
            const overlay = document.getElementById('notifOverlay');
            const closeBtn = document.getElementById('notifCloseBtn');
            const list = document.getElementById('notifList');
            if (!btn || !overlay || !list) return;

            const SEEN_KEY = 'cb_notif_last_seen_id';
            const getSeenId = () => Number(localStorage.getItem(SEEN_KEY) || 0);
            const setSeenId = (id) => {
                if (id > getSeenId()) localStorage.setItem(SEEN_KEY, String(id));
            };
            const updateBadge = (items) => {
                if (!badge) return;
                const seen = getSeenId();
                const unread = items.filter((a) => Number(a.id) > seen).length;
                if (unread > 0) {
                    badge.textContent = unread > 9 ? '9+' : String(unread);
                    badge.classList.add('show');
                } else {
                    badge.classList.remove('show');
                }
            };

            const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
            const labelType = (t) => t === 'warning' ? 'Peringatan' : (t === 'success' ? 'Update' : 'Info');

            async function checkUnread() {
                try {
                    const res = await fetch('{{ route("pemberitahuan.latest") }}', { headers: { 'Accept': 'application/json' } });
                    const data = await res.json();
                    updateBadge(data.announcements || []);
                } catch {}
            }

            async function loadNotif() {
                list.innerHTML = '<p class="notif-empty">Memuat pemberitahuan...</p>';
                try {
                    const res = await fetch('{{ route("pemberitahuan.latest") }}', { headers: { 'Accept': 'application/json' } });
                    const data = await res.json();
                    const items = data.announcements || [];
                    if (items.length) {
                        const maxId = Math.max(...items.map((a) => Number(a.id) || 0));
                        setSeenId(maxId);
                    }
                    badge?.classList.remove('show');
                    if (!items.length) {
                        list.innerHTML = '<p class="notif-empty">Belum ada pemberitahuan baru.</p>';
                        return;
                    }
                    list.innerHTML = items.map((a) => `
                        <div class="notif-item">
                            <div class="notif-item-top">
                                <span class="notif-badge ${esc(a.type)}">${labelType(a.type)}</span>
                                <span class="notif-title">${esc(a.title)}</span>
                            </div>
                            <p class="notif-msg">${esc(a.message)}</p>
                            <div class="notif-time">${esc(a.time_ago || '')}</div>
                        </div>
                    `).join('');
                } catch (e) {
                    list.innerHTML = '<p class="notif-empty">Gagal memuat pemberitahuan.</p>';
                }
            }

            checkUnread();

            function closeNotif() {
                overlay.classList.remove('open');
                btn.setAttribute('aria-expanded', 'false');
                document.documentElement.style.overflow = '';
                document.body.style.overflow = '';
                document.querySelector('main')?.removeAttribute('inert');
            }

            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                overlay.classList.add('open');
                btn.setAttribute('aria-expanded', 'true');
                document.documentElement.style.overflow = 'hidden';
                document.body.style.overflow = 'hidden';
                document.querySelector('main')?.setAttribute('inert', '');
                loadNotif();
            });

            closeBtn?.addEventListener('click', closeNotif);
            overlay.addEventListener('click', (e) => {
                if (e.target === overlay) closeNotif();
            });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && overlay.classList.contains('open')) closeNotif();
            });
        })();
    </script>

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

        (() => {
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
        })();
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

    <canvas id="bubbleCanvas" data-turbo-permanent style="position:fixed;inset:0;width:100vw;height:100vh;pointer-events:none;z-index:-1;"></canvas>
    <script>
        (function () {
            if (!window.matchMedia('(pointer: fine)').matches) return;
            const canvas = document.getElementById('bubbleCanvas');
            if (!canvas) return;
            const ctx = canvas.getContext('2d');
            let w = (canvas.width = window.innerWidth);
            let h = (canvas.height = window.innerHeight);
            window.addEventListener('resize', () => {
                w = canvas.width = window.innerWidth;
                h = canvas.height = window.innerHeight;
            });

            const particles = [];
            let mouseX = w / 2;
            let mouseY = h / 2;
            let tick = 0;
            let lastSpawn = 0;

            const spawn = (x, y, count = 1) => {
                if (particles.length > 28) return;
                for (let i = 0; i < count; i++) {
                    particles.push({
                        x: x + (Math.random() - 0.5) * 18,
                        y: y + (Math.random() - 0.5) * 18,
                        vx: (Math.random() - 0.5) * 0.7,
                        vy: -0.55 - Math.random() * 0.85,
                        r: 7 + Math.random() * 14,
                        alpha: 0.72,
                        lw: 1.6 + Math.random() * 0.9,
                        arcStart: Math.PI * (1.08 + (Math.random() - 0.5) * 0.12),
                        arcLen: Math.PI * (0.42 + Math.random() * 0.12)
                    });
                }
            };

            window.addEventListener('pointermove', (e) => {
                mouseX = e.clientX;
                mouseY = e.clientY;
                const now = performance.now();
                if (now - lastSpawn >= 95) {
                    lastSpawn = now;
                    spawn(mouseX, mouseY, 1);
                }
            }, { passive: true });

            const draw = () => {
                if (++tick % 38 === 0) spawn(mouseX, mouseY, 1);
                ctx.clearRect(0, 0, w, h);
                ctx.lineCap = 'round';
                for (let i = particles.length - 1; i >= 0; i--) {
                    const p = particles[i];
                    p.x += p.vx + Math.sin(tick * 0.04 + i) * 0.15;
                    p.y += p.vy;
                    p.r += 0.08;
                    p.alpha -= 0.008;
                    if (p.alpha <= 0) {
                        particles.splice(i, 1);
                        continue;
                    }
                    ctx.save();
                    ctx.strokeStyle = `rgba(17, 24, 39, ${p.alpha})`;
                    ctx.lineWidth = p.lw;
                    ctx.beginPath();
                    ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                    ctx.stroke();
                    ctx.lineWidth = p.lw * 0.85;
                    ctx.beginPath();
                    ctx.arc(p.x, p.y, p.r * 0.62, p.arcStart, p.arcStart + p.arcLen);
                    ctx.stroke();
                    ctx.restore();
                }
                requestAnimationFrame(draw);
            };
            draw();
        })();
    </script>
    <script>
        (() => {
            const style = document.createElement('style');
            style.textContent = `
                .cb-hist-dd {
                    position: fixed;
                    z-index: 950;
                    background: #FFFFFF;
                    border: 1px solid #D0E3FF;
                    border-radius: 14px;
                    box-shadow: 0 14px 34px rgb(8 31 92 / 0.12);
                    padding: .35rem;
                    display: none;
                    overflow: hidden;
                }
                .cb-hist-dd.open { display: block; }
                .cb-hist-item {
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    gap: .5rem;
                    padding: .5rem .7rem;
                    border-radius: 10px;
                    font-size: .88rem;
                    color: #081F5C;
                    cursor: pointer;
                    transition: background .15s ease;
                }
                .cb-hist-item:hover { background: #F7F2EB; }
                .cb-hist-text {
                    display: flex;
                    align-items: center;
                    gap: .5rem;
                    min-width: 0;
                    flex: 1;
                    overflow: hidden;
                    text-overflow: ellipsis;
                    white-space: nowrap;
                }
                .cb-hist-del {
                    width: 22px;
                    height: 22px;
                    border: 0;
                    border-radius: 6px;
                    background: transparent;
                    color: #7096D1;
                    cursor: pointer;
                    display: grid;
                    place-items: center;
                    flex: none;
                }
                .cb-hist-del:hover { background: #FEE2E2; color: #DC2626; }
            `;
            document.head.appendChild(style);

            const dd = document.createElement('div');
            dd.className = 'cb-hist-dd';
            document.body.appendChild(dd);

            let activeInput = null;
            const keyFor = (el) => `cb_hist_${location.pathname}_${el.name || 'q'}`;
            const load = (k) => {
                try { return JSON.parse(localStorage.getItem(k) || '[]'); } catch { return []; }
            };
            const save = (k, arr) => {
                try { localStorage.setItem(k, JSON.stringify(arr.slice(0, 6))); } catch {}
            };

            const position = (el) => {
                const r = el.getBoundingClientRect();
                dd.style.left = `${r.left}px`;
                dd.style.top = `${r.bottom + 6}px`;
                dd.style.width = `${r.width}px`;
            };

            const render = (el) => {
                const k = keyFor(el);
                const q = el.value.trim().toLowerCase();
                const items = load(k).filter((t) => !q || t.toLowerCase().includes(q));
                if (!items.length) {
                    dd.classList.remove('open');
                    return;
                }
                dd.innerHTML = '';
                items.forEach((term) => {
                    const row = document.createElement('div');
                    row.className = 'cb-hist-item';

                    const text = document.createElement('span');
                    text.className = 'cb-hist-text';
                    text.innerHTML = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#7096D1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 15"/></svg>';
                    const label = document.createElement('span');
                    label.textContent = term;
                    text.appendChild(label);

                    text.addEventListener('mousedown', (e) => {
                        e.preventDefault();
                        el.value = term;
                        dd.classList.remove('open');
                        el.form?.submit();
                    });

                    const del = document.createElement('button');
                    del.type = 'button';
                    del.className = 'cb-hist-del';
                    del.setAttribute('aria-label', 'Hapus riwayat');
                    del.innerHTML = '&times;';
                    del.addEventListener('mousedown', (e) => {
                        e.preventDefault();
                        e.stopPropagation();
                        save(k, load(k).filter((x) => x !== term));
                        render(el);
                    });

                    row.append(text, del);
                    dd.appendChild(row);
                });
                position(el);
                dd.classList.add('open');
            };

            document.querySelectorAll('input[type="search"], input[name="q"], input[type="text"]').forEach((el) => {
                el.setAttribute('autocomplete', 'off');
            });

            document.querySelectorAll('input[type="search"], input[name="q"]').forEach((el) => {
                el.addEventListener('focus', () => { activeInput = el; render(el); });
                el.addEventListener('input', () => { if (activeInput === el) render(el); });
                el.addEventListener('blur', () => setTimeout(() => { if (activeInput === el) dd.classList.remove('open'); }, 120));
                el.addEventListener('keydown', (e) => { if (e.key === 'Escape') dd.classList.remove('open'); });
                el.form?.addEventListener('submit', () => {
                    const v = el.value.trim();
                    if (!v) return;
                    const k = keyFor(el);
                    save(k, [v, ...load(k).filter((x) => x !== v)]);
                });
            });

            window.addEventListener('resize', () => {
                if (activeInput && dd.classList.contains('open')) position(activeInput);
            });
            window.addEventListener('scroll', () => {
                if (activeInput && dd.classList.contains('open')) position(activeInput);
            }, { passive: true });
        })();
    </script>
</body>
</html>