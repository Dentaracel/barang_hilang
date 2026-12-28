<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CariBarang — Temukan & Laporkan Barang dengan Cepat</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        html, body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            background: #FFF9F0;
            color: #081F5C;
            position: relative;
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }
        body::before {
            content: '';
            position: absolute;
            inset: 0;
            background: #FFF9F0 url('/images/bg-pattern.jpg') top center / 100% auto repeat-y;
            opacity: 0.24;
            filter: saturate(0.55);
            z-index: 0;
            pointer-events: none;
        }
        html::-webkit-scrollbar, body::-webkit-scrollbar { display: none; }

        .bg-glow {
            display: none;
        }

        .wrap {
            position: relative;
            z-index: 1;
            max-width: 1140px;
            margin: 0 auto;
            padding: 6.5rem 1.25rem 4rem;
        }

        /* Floating glass top navbar */
        .top-nav {
            position: fixed;
            top: 1rem;
            left: 1.25rem;
            right: 1.25rem;
            z-index: 50;
            max-width: 880px;
            margin: 0 auto;
            padding: .55rem .6rem .55rem 1.25rem;
            border-radius: 999px;
            background: rgb(255 255 255 / 0.88);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1.8px solid #111827;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            box-shadow: 0 10px 28px rgb(8 31 92 / 0.08);
        }
        .brand {
            display: flex;
            align-items: center;
            gap: .55rem;
            font-weight: 800;
            font-size: 1.02rem;
            color: #081F5C;
            text-decoration: none;
        }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 1.6rem;
        }
        .nav-links a {
            color: #4A5D85;
            text-decoration: none;
            font-size: .88rem;
            font-weight: 500;
            transition: color .2s;
        }
        .nav-links a:hover { color: #334EAC; }
        .nav-cta {
            padding: .55rem 1.2rem;
            border-radius: 999px;
            background: #334EAC;
            color: #fff;
            border: 1.8px solid #111827;
            text-decoration: none;
            font-weight: 700;
            font-size: .85rem;
            transition: transform .2s, background .2s;
        }
        .nav-cta:hover { transform: translateY(-1px); background: #263d8d; }

        /* Hero */
        .hero {
            text-align: center;
            max-width: 760px;
            margin: 0 auto 3.5rem;
        }
        .hero-pill {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            padding: .35rem .9rem;
            border-radius: 999px;
            background: #D0E3FF;
            border: 1.6px solid #111827;
            color: #334EAC;
            font-size: .78rem;
            font-weight: 600;
            margin-bottom: 1.25rem;
            animation: pill-blink 1.6s ease-in-out infinite;
        }
        @keyframes pill-blink {
            0%, 100% { opacity: 1; box-shadow: 0 0 14px rgb(59 130 246 / 0.35); }
            50% { opacity: .35; box-shadow: none; }
        }
        .hero h1 {
            margin: 0 0 1.1rem;
            font-size: clamp(2.2rem, 5.2vw, 3.6rem);
            font-weight: 800;
            letter-spacing: -0.03em;
            line-height: 1.1;
            color: #081F5C;
        }
        .hero p {
            margin: 0 auto 2rem;
            max-width: 560px;
            color: #4A5D85;
            font-size: 1.02rem;
            line-height: 1.65;
        }
        .hero-actions {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .9rem;
            flex-wrap: wrap;
        }
        .hero-btn {
            display: inline-flex;
            align-items: center;
            gap: .75rem;
            padding: .45rem .45rem .45rem 1.35rem;
            border-radius: 999px;
            background: linear-gradient(135deg, #334EAC 0%, #4A68C2 100%);
            color: #fff;
            border: 1.8px solid #111827;
            text-decoration: none;
            font-weight: 600;
            font-size: .95rem;
            box-shadow: 0 10px 26px rgb(51 78 172 / 0.28);
            transition: transform .2s, box-shadow .2s;
        }
        .hero-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 32px rgb(51 78 172 / 0.36);
        }
        .hero-btn-icon {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #fff;
            color: #334EAC;
            border: 1.6px solid #111827;
            display: grid;
            place-items: center;
            font-weight: 700;
        }

        /* 5 Fanned Clean Cards */
        .cards-fan {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            padding: 1rem 0 4.5rem;
        }
        .f-card {
            width: 210px;
            min-height: 255px;
            padding: 1.25rem;
            border-radius: 22px 18px 24px 16px / 18px 24px 16px 22px;
            background: rgb(255 255 255 / 0.94);
            border: 1.8px solid #111827;
            box-shadow: 4px 5px 0 rgb(51 78 172 / 0.08), 0 12px 28px rgb(8 31 92 / 0.06);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform .45s cubic-bezier(.22, 1, .36, 1), border-color .35s ease, box-shadow .45s ease;
        }
        .f-card:hover {
            border-color: #334EAC;
            box-shadow: 6px 8px 0 rgb(51 78 172 / 0.14), 0 18px 36px rgb(8 31 92 / 0.10);
        }
        .f-card.c1:hover { transform: rotate(-3deg) translateY(-10px) scale(1.02); }
        .f-card.c2:hover { transform: rotate(-1.5deg) translateY(-12px) scale(1.02); }
        .f-card.c3:hover { transform: translateY(-12px) scale(1.03); }
        .f-card.c4:hover { transform: rotate(1.5deg) translateY(-12px) scale(1.02); }
        .f-card.c5:hover { transform: rotate(3deg) translateY(-10px) scale(1.02); }
        .f-card.c1 { transform: rotate(-6deg) translateY(18px); }
        .f-card.c2 { transform: rotate(-3deg) translateY(6px); }
        .f-card.c3 {
            width: 240px;
            min-height: 280px;
            border-color: #111827;
            box-shadow: 5px 6px 0 rgb(17 24 39 / 0.14), 0 18px 44px rgb(51 78 172 / 0.12);
        }
        .f-card.c4 { transform: rotate(3deg) translateY(6px); }
        .f-card.c5 { transform: rotate(6deg) translateY(18px); }

        .f-tag {
            font-size: .68rem;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: #7096D1;
            font-weight: 700;
        }
        .f-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: #D0E3FF;
            border: 1.6px solid #111827;
            color: #334EAC;
            display: grid;
            place-items: center;
            margin: 1rem 0;
        }
        .f-title { font-size: 1rem; font-weight: 700; margin: 0 0 .35rem; color: #081F5C; }
        .f-desc { font-size: .82rem; color: #4A5D85; line-height: 1.45; margin: 0; }
        .f-status {
            margin-top: 1rem;
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            font-size: .75rem;
            color: #34d399;
            font-weight: 600;
        }
        .f-status::before {
            content: '';
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #34d399;
        }
        .card-sketch {
            position: absolute;
            right: -6px;
            bottom: -6px;
            width: 112px;
            height: 112px;
            color: #7096D1;
            opacity: 0.16;
            pointer-events: none;
            transition: opacity .35s ease, transform .45s cubic-bezier(.22, 1, .36, 1);
            transform: translateZ(6px);
        }
        .f-card:hover .card-sketch,
        .step-card:hover .card-sketch {
            opacity: 0.28;
            transform: translateZ(10px) scale(1.06) rotate(-4deg);
        }

        /* Workflow Section */
        .section {
            margin: 2rem auto 4rem;
            max-width: 980px;
        }
        .section-head {
            text-align: center;
            margin-bottom: 2.25rem;
        }
        .section-head h2 {
            margin: 0 0 .5rem;
            font-size: clamp(1.6rem, 3.2vw, 2.2rem);
            font-weight: 800;
            letter-spacing: -0.02em;
        }
        .section-head p {
            margin: 0;
            color: #4A5D85;
            font-size: .95rem;
        }
        .steps-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.15rem;
        }
        .step-card {
            padding: 1.5rem;
            border-radius: 20px 24px 18px 22px / 22px 18px 24px 20px;
            background: rgb(255 255 255 / 0.94);
            border: 1.8px solid #111827;
            box-shadow: 4px 5px 0 rgb(51 78 172 / 0.08), 0 10px 24px rgb(8 31 92 / 0.05);
        }
        .step-num {
            display: inline-grid;
            place-items: center;
            width: 32px;
            height: 32px;
            border-radius: 10px;
            background: #D0E3FF;
            border: 1.6px solid #111827;
            color: #334EAC;
            font-weight: 700;
            font-size: .85rem;
            margin-bottom: .9rem;
        }
        .step-card h3 { margin: 0 0 .4rem; font-size: 1.05rem; color: #081F5C; }
        .step-card p { margin: 0; color: #4A5D85; font-size: .88rem; line-height: 1.55; }

        /* Footer CTA */
        .cta-box {
            max-width: 980px;
            margin: 0 auto;
            padding: 2.5rem 1.5rem;
            border-radius: 26px 20px 24px 18px / 20px 26px 18px 24px;
            text-align: center;
            background: linear-gradient(135deg, #D0E3FF 0%, #F7F2EB 100%);
            border: 1.8px solid #111827;
            box-shadow: 5px 6px 0 rgb(51 78 172 / 0.08);
        }
        .cta-box h2 { margin: 0 0 .6rem; font-size: 1.65rem; color: #081F5C; }
        .cta-box p { margin: 0 0 1.5rem; color: #4A5D85; font-size: .95rem; }

        @media (max-width: 900px) {
            .nav-links { display: none; }
            .cards-fan { flex-wrap: wrap; }
            .f-card, .f-card.c1, .f-card.c2, .f-card.c3, .f-card.c4, .f-card.c5 {
                transform: none;
                width: calc(50% - .5rem);
                min-height: 200px;
            }
            .steps-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 540px) {
            .f-card, .f-card.c1, .f-card.c2, .f-card.c3, .f-card.c4, .f-card.c5 {
                width: 100%;
            }
        }
        @keyframes fadeDown {
            from { opacity: 0; transform: translateY(-18px); }
            to { opacity: 1; transform: none; }
        }
        @keyframes fadeBlur {
            from { opacity: 0; filter: blur(8px); transform: translateY(8px); }
            to { opacity: 1; filter: blur(0); transform: none; }
        }
        @keyframes fadeScale {
            from { opacity: 0; transform: scale(0.94); }
            to { opacity: 1; transform: scale(1); }
        }
        @keyframes fadeLeft {
            from { opacity: 0; transform: translateX(-28px); }
            to { opacity: 1; transform: none; }
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(28px); }
            to { opacity: 1; transform: none; }
        }
        .top-nav { animation: fadeDown 1.05s cubic-bezier(.16, 1, .3, 1) both; }
        .hero { animation: fadeBlur 1.2s .22s cubic-bezier(.16, 1, .3, 1) both; }
        .cta-box { animation: fadeUp 1.25s 1.15s cubic-bezier(.16, 1, .3, 1) both; }

        .step-card {
            transition: opacity .9s cubic-bezier(.16, 1, .3, 1), transform .9s cubic-bezier(.16, 1, .3, 1), filter .9s ease;
        }
        .step-card.step-1 { opacity: 0; transform: translateX(-48px); }
        .step-card.step-2 { opacity: 0; filter: blur(6px); transform: scale(0.96); transition-delay: .15s; }
        .step-card.step-3 { opacity: 0; transform: translateX(48px); transition-delay: .3s; }
        .step-card.in-view { opacity: 1; transform: none; filter: blur(0); }

        @keyframes dealC3 {
            from { opacity: 0; transform: scale(0.82) translateY(20px); }
            to { opacity: 1; transform: none; }
        }
        @keyframes dealC2 {
            from { opacity: 0; transform: translateX(220px) scale(0.85) rotate(0deg); }
            to { opacity: 1; transform: rotate(-3deg) translateY(6px); }
        }
        @keyframes dealC4 {
            from { opacity: 0; transform: translateX(-220px) scale(0.85) rotate(0deg); }
            to { opacity: 1; transform: rotate(3deg) translateY(6px); }
        }
        @keyframes dealC1 {
            from { opacity: 0; transform: translateX(440px) scale(0.85) rotate(0deg); }
            to { opacity: 1; transform: rotate(-6deg) translateY(18px); }
        }
        @keyframes dealC5 {
            from { opacity: 0; transform: translateX(-440px) scale(0.85) rotate(0deg); }
            to { opacity: 1; transform: rotate(6deg) translateY(18px); }
        }
        @media (min-width: 901px) {
            .f-card.c3 { animation: dealC3 .9s .35s cubic-bezier(.16, 1, .3, 1) backwards; }
            .f-card.c2 { animation: dealC2 .95s .55s cubic-bezier(.16, 1, .3, 1) backwards; }
            .f-card.c4 { animation: dealC4 .95s .55s cubic-bezier(.16, 1, .3, 1) backwards; }
            .f-card.c1 { animation: dealC1 1s .75s cubic-bezier(.16, 1, .3, 1) backwards; }
            .f-card.c5 { animation: dealC5 1s .75s cubic-bezier(.16, 1, .3, 1) backwards; }
        }
    </style>
</head>
<body>
    <div class="bg-glow"></div>
    <canvas id="smokeCanvas" style="position:fixed; inset:0; width:100%; height:100%; pointer-events:none; z-index:0;"></canvas>

    <div class="wrap">
        <header class="top-nav">
            <a href="{{ route('home') }}" class="brand">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#38bdf8" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
                </svg>
                <span>Cari<span style="color:#38bdf8;">Barang</span></span>
            </a>
            <nav class="nav-links">
                <a href="#fitur">Fitur</a>
                <a href="#cara-kerja">Cara Kerja</a>
                <a href="{{ route('login') }}">Laporan</a>
            </nav>
            @auth
                <a href="{{ route('beranda') }}" class="nav-cta">Buka Beranda</a>
            @else
                <a href="{{ route('login') }}" class="nav-cta">Masuk gratis</a>
            @endauth
        </header>

        <section class="hero">
            <span class="hero-pill">Platform Lost & Found Real-Time</span>
            <h1>Temukan & Laporkan Barang <span id="heroTitle" style="font-family:'JetBrains Mono', monospace; color:#334EAC; display:inline-block; min-height:1.15em;">dengan Cepat.</span></h1>
            <p>
                Laporkan barang hilang atau temuan lengkap dengan titik lokasi peta, komentar real-time, dan chat langsung bersama komunitas.
            </p>
            <div class="hero-actions">
                @auth
                    <a href="{{ route('beranda') }}" class="hero-btn">
                        <span>Buka Beranda</span>
                        <span class="hero-btn-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg></span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="hero-btn">
                        <span>Masuk / Daftar Sekarang</span>
                        <span class="hero-btn-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg></span>
                    </a>
                @endauth
            </div>
        </section>

        <section class="cards-fan" id="fitur">
            <div class="f-card c1">
                <span class="f-tag">01 · Lapor</span>
                <div>
                    <div class="f-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z"/><circle cx="12" cy="13" r="3"/></svg></div>
                    <h3 class="f-title">Upload Cepat</h3>
                    <p class="f-desc">Unggah foto barang hilang atau temuan dalam hitungan detik.</p>
                </div>
                <span class="f-status">Aktif</span>
                <svg class="card-sketch" viewBox="0 0 100 100" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="14" y="28" width="72" height="50" rx="10" stroke-dasharray="4 3"/>
                    <path d="M35 28l6-10h18l6 10"/>
                    <circle cx="50" cy="53" r="14"/>
                    <circle cx="50" cy="53" r="6"/>
                    <path d="M74 38h2"/>
                </svg>
            </div>

            <div class="f-card c2">
                <span class="f-tag">02 · Lokasi</span>
                <div>
                    <div class="f-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg></div>
                    <h3 class="f-title">Pin Peta</h3>
                    <p class="f-desc">Tandai titik lokasi kejadian langsung di peta interaktif.</p>
                </div>
                <span class="f-status">Akurat</span>
                <svg class="card-sketch" viewBox="0 0 100 100" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 72l24-12 28 12 24-12v22L64 94 36 82 12 94z" stroke-dasharray="4 3"/>
                    <path d="M50 14c-12 0-20 8-20 19 0 15 20 33 20 33s20-18 20-33c0-11-8-19-20-19z"/>
                    <circle cx="50" cy="33" r="7"/>
                </svg>
            </div>

            <div class="f-card c3">
                <span class="f-tag">03 · Pencarian</span>
                <div>
                    <div class="f-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg></div>
                    <h3 class="f-title">Cari & Filter</h3>
                    <p class="f-desc">Temukan laporan terbaru berdasarkan judul, barang hilang, atau temuan.</p>
                </div>
                <span class="f-status">Real-time</span>
                <svg class="card-sketch" viewBox="0 0 100 100" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="44" cy="44" r="26" stroke-dasharray="4 3"/>
                    <circle cx="44" cy="44" r="18"/>
                    <path d="M63 63l22 22"/>
                    <path d="M36 38h16M36 46h10"/>
                </svg>
            </div>

            <div class="f-card c4">
                <span class="f-tag">04 · Diskusi</span>
                <div>
                    <div class="f-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></div>
                    <h3 class="f-title">Komentar & Chat</h3>
                    <p class="f-desc">Diskusi di kolom komentar atau hubungi langsung lewat chat pribadi.</p>
                </div>
                <span class="f-status">Terhubung</span>
                <svg class="card-sketch" viewBox="0 0 100 100" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M16 24h52a10 10 0 0 1 10 10v22a10 10 0 0 1-10 10H36L20 80V66h-4a10 10 0 0 1-10-10V34a10 10 0 0 1 10-10z" stroke-dasharray="4 3"/>
                    <path d="M26 42h30M26 52h20"/>
                    <path d="M84 56h4a6 6 0 0 1 6 6v14l-12-8h-8"/>
                </svg>
            </div>

            <div class="f-card c5">
                <span class="f-tag">05 · Simpan</span>
                <div>
                    <div class="f-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z"/></svg></div>
                    <h3 class="f-title">Simpan & Rating</h3>
                    <p class="f-desc">Simpan postingan penting dan beri rating keakuratan laporan.</p>
                </div>
                <span class="f-status">Tersedia</span>
                <svg class="card-sketch" viewBox="0 0 100 100" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M26 16h48v68L50 66 26 84z" stroke-dasharray="4 3"/>
                    <path d="M50 30l4 8 9 1-6.5 6 1.5 9-8-4.5-8 4.5 1.5-9-6.5-6 9-1z"/>
                </svg>
            </div>
        </section>

        <section class="section" id="cara-kerja">
            <div class="section-head">
                <h2>Cara Kerja CariBarang</h2>
                <p>Tiga langkah mudah untuk menemukan atau mengembalikan barang.</p>
            </div>
            <div class="steps-grid" id="stepsGrid">
                <div class="step-card step-1">
                    <span class="step-num">1</span>
                    <h3>Masuk atau Daftar</h3>
                    <p>Masuk dengan akunmu atau Google untuk mulai membuat laporan dan berinteraksi.</p>
                    <svg class="card-sketch" viewBox="0 0 100 100" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="44" cy="34" r="14" stroke-dasharray="4 3"/>
                        <path d="M18 80c0-14 12-22 26-22s26 8 26 22"/>
                        <path d="M72 36l6 6 12-12"/>
                    </svg>
                </div>
                <div class="step-card step-2">
                    <span class="step-num">2</span>
                    <h3>Buat Laporan & Pin Lokasi</h3>
                    <p>Unggah foto barang, tulis deskripsi singkat, lalu tandai titik lokasi di peta.</p>
                    <svg class="card-sketch" viewBox="0 0 100 100" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="18" y="18" width="52" height="66" rx="8" stroke-dasharray="4 3"/>
                        <path d="M30 34h28M30 46h28M30 58h18"/>
                        <circle cx="72" cy="68" r="14"/>
                        <path d="M72 62v12M66 68h12"/>
                    </svg>
                </div>
                <div class="step-card step-3">
                    <span class="step-num">3</span>
                    <h3>Terhubung Secara Real-Time</h3>
                    <p>Diskusikan lewat komentar atau hubungi langsung pemilik barang melalui chat.</p>
                    <svg class="card-sketch" viewBox="0 0 100 100" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="30" cy="40" r="12"/>
                        <circle cx="70" cy="60" r="12"/>
                        <path d="M40 46l20 8" stroke-dasharray="3 3"/>
                        <path d="M22 22c14-10 38-8 52 4" stroke-dasharray="4 3"/>
                    </svg>
                </div>
            </div>
        </section>

        <section class="cta-box">
            <h2>Siap Membantu Menemukan Barang?</h2>
            <p>Gabung sekarang dan pantau laporan terbaru di sekitarmu.</p>
            @auth
                <a href="{{ route('beranda') }}" class="hero-btn">
                    <span>Buka Beranda</span>
                    <span class="hero-btn-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg></span>
                </a>
            @else
                <a href="{{ route('login') }}" class="hero-btn">
                    <span>Masuk Sekarang</span>
                    <span class="hero-btn-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg></span>
                </a>
            @endauth
        </section>
    </div>

    <style>
        .cb-footer {
            position: relative;
            z-index: 2;
            width: 100%;
            margin-top: 5rem;
            padding: 3.5rem 1.5rem 2.75rem;
            background: #F7F2EB;
            border-top: 1px solid #D0E3FF;
            text-align: center;
            color: #4A5D85;
        }
        .cb-footer-inner {
            max-width: 1120px;
            margin: 0 auto;
            position: relative;
        }
        .cb-footer-globe {
            position: absolute;
            top: 0;
            right: 0;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            border: 1.6px solid #111827;
            background: #FFFFFF;
            color: #334EAC;
            display: grid;
            place-items: center;
            transition: border-color .2s, color .2s, transform .2s;
        }
        .cb-footer-globe:hover { border-color: #334EAC; color: #081F5C; transform: scale(1.06); }
        .cb-footer-logo {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            font-size: 1.35rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: #081F5C;
            text-decoration: none;
            margin-bottom: 1.5rem;
        }
        .cb-footer-links {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: .75rem 1.65rem;
            margin-bottom: 1.35rem;
        }
        .cb-footer-links a {
            color: #4A5D85;
            text-decoration: none;
            font-size: .82rem;
            font-weight: 500;
            transition: color .2s;
        }
        .cb-footer-links a:hover { color: #334EAC; }
        .cb-footer-note {
            max-width: 720px;
            margin: 0 auto 2rem;
            font-size: .74rem;
            line-height: 1.6;
            color: #64748b;
        }
        .cb-footer-wordmark {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .18rem;
            font-size: clamp(1.35rem, 3vw, 1.9rem);
            font-weight: 800;
            letter-spacing: .24em;
            color: #081F5C;
            margin-bottom: 1.25rem;
            user-select: none;
        }
        .cb-footer-ring {
            display: inline-block;
            width: 1.05em;
            height: 1.05em;
            border-radius: 50%;
            border: 3px solid transparent;
            background:
                linear-gradient(#F7F2EB, #F7F2EB) padding-box,
                conic-gradient(from 180deg, #334EAC, #7096D1, #BAD6EB, #334EAC) border-box;
            box-shadow: 0 0 14px rgb(51 78 172 / 0.25);
            margin-right: .16em;
        }
        .cb-footer-copy {
            font-size: .76rem;
            color: #4A5D85;
            margin: 0;
        }
        @media (max-width: 640px) {
            .cb-footer-globe { position: static; margin: 0 auto 1.25rem; }
        }
    </style>

    <footer class="cb-footer">
        <div class="cb-footer-inner">
            <div class="cb-footer-globe" title="Bahasa Indonesia" aria-label="Bahasa Indonesia">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M2 12h20"/>
                    <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
                </svg>
            </div>

            <div>
                <a href="{{ route('home') }}" class="cb-footer-logo">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#38bdf8" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"/>
                        <path d="m21 21-4.35-4.35"/>
                    </svg>
                    <span>Cari<span style="color:#38bdf8;">Barang</span></span>
                </a>
            </div>

            <nav class="cb-footer-links" aria-label="Tautan footer">
                <a href="#fitur">Kebijakan Privasi</a>
                <a href="#cara-kerja">Syarat Layanan</a>
                <a href="#fitur">Tentang Kami</a>
                <a href="mailto:support@caribarang.id">Hubungi Kami</a>
                <a href="{{ route('login') }}">Pusat Bantuan</a>
            </nav>

            <p class="cb-footer-note">
                CariBarang adalah platform komunitas lost &amp; found real-time untuk membantu melaporkan dan menemukan barang hilang dengan cepat.
                Pastikan selalu memverifikasi kepemilikan barang sebelum melakukan serah terima.
            </p>

            <div class="cb-footer-wordmark" aria-label="CariBarang">
                <span class="cb-footer-ring" aria-hidden="true"></span>
                <span>CARIBARANG</span>
            </div>

            <p class="cb-footer-copy">Copyright &copy; {{ date('Y') }} CariBarang. All Rights Reserved.</p>
        </div>
    </footer>

    <script>
        (function typing() {
            const el = document.getElementById('heroTitle');
            if (!el) return;
            const full = el.textContent.trim();
            el.style.borderRight = '2.5px solid #334EAC';
            el.style.paddingRight = '4px';
            el.style.transition = 'opacity .35s ease';
            let i = 0;
            let deleting = false;

            const caretStyle = document.createElement('style');
            caretStyle.textContent = '@keyframes cbCaret{0%,100%{border-color:#334EAC}50%{border-color:transparent}}#heroTitle{animation:cbCaret .95s ease-in-out infinite;}';
            document.head.appendChild(caretStyle);

            function step() {
                let delay;
                if (deleting) {
                    i--;
                    el.textContent = full.substring(0, i) || '\u00A0';
                    delay = 55;
                } else {
                    i++;
                    el.textContent = full.substring(0, i);
                    delay = 85 + Math.random() * 45;
                }

                if (!deleting && i === full.length) {
                    deleting = true;
                    delay = 2200;
                } else if (deleting && i === 0) {
                    deleting = false;
                    delay = 550;
                }
                setTimeout(step, delay);
            }
            setTimeout(step, 350);
        })();

        (function () {
            const grid = document.getElementById('stepsGrid');
            if (grid) {
                const obs = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        grid.querySelectorAll('.step-card').forEach((c) => {
                            c.classList.toggle('in-view', entry.isIntersecting);
                        });
                    });
                }, { threshold: 0.15 });
                obs.observe(grid);
            }

            const fan = document.getElementById('fitur');
            if (fan) {
                fan.style.transition = 'opacity .6s ease, transform .6s ease';
                const fanObs = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        fan.style.opacity = entry.isIntersecting ? '1' : '0.18';
                        fan.style.transform = entry.isIntersecting ? 'translateY(0)' : 'translateY(28px)';
                    });
                }, { threshold: 0.12 });
                fanObs.observe(fan);
            }
        })();

        (function () {
            if (!window.matchMedia('(pointer: fine)').matches) return;
            const canvas = document.getElementById('smokeCanvas');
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
                    // Outer bubble ring
                    ctx.beginPath();
                    ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                    ctx.stroke();
                    // Inner curved highlight arc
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

        // Interactive polish: scroll progress bar, card spotlight glow, magnetic CTA button
        (() => {
            const bar = document.createElement('div');
            bar.style.cssText = 'position:fixed;top:0;left:0;height:2.5px;width:0;z-index:999;pointer-events:none;background:linear-gradient(90deg,#2563eb,#38bdf8);box-shadow:0 0 10px rgba(56,189,248,0.65);transition:width .08s linear;';
            document.body.appendChild(bar);

            const updateBar = () => {
                const max = document.documentElement.scrollHeight - window.innerHeight;
                bar.style.width = max > 0 ? `${Math.min(100, (window.scrollY / max) * 100)}%` : '0%';
            };
            window.addEventListener('scroll', updateBar, { passive: true });
            updateBar();

            const style = document.createElement('style');
            style.textContent = `
                .f-card, .step-card { position: relative; overflow: hidden; }
                .f-card::after, .step-card::after {
                    content: ''; position: absolute; inset: 0; pointer-events: none;
                    opacity: 0; transition: opacity .3s ease;
                    background: radial-gradient(240px circle at var(--mx, 50%) var(--my, 50%), rgba(56, 189, 248, 0.16), transparent 65%);
                }
                .f-card:hover::after, .step-card:hover::after { opacity: 1; }
                .hero-btn { transition: transform .22s cubic-bezier(.2,.8,.2,1), box-shadow .22s ease; }
            `;
            document.head.appendChild(style);

            document.querySelectorAll('.f-card, .step-card').forEach((card) => {
                card.addEventListener('pointermove', (e) => {
                    const r = card.getBoundingClientRect();
                    card.style.setProperty('--mx', `${e.clientX - r.left}px`);
                    card.style.setProperty('--my', `${e.clientY - r.top}px`);
                });
            });

            document.querySelectorAll('.hero-btn').forEach((btn) => {
                btn.addEventListener('pointermove', (e) => {
                    const r = btn.getBoundingClientRect();
                    const x = (e.clientX - r.left - r.width / 2) * 0.18;
                    const y = (e.clientY - r.top - r.height / 2) * 0.22;
                    btn.style.transform = `translate(${x.toFixed(1)}px, ${y.toFixed(1)}px)`;
                });
                btn.addEventListener('pointerleave', () => {
                    btn.style.transform = '';
                });
            });

            // 3D interactive tilt for the 5 feature cards and 3 step cards
            const tiltStyle = document.createElement('style');
            tiltStyle.textContent = `
                .cards-fan, .steps-grid { perspective: 1100px; }
                .f-card, .step-card {
                    transform-style: preserve-3d;
                    will-change: transform;
                }
                .f-card .f-icon, .f-card .f-title, .step-card .step-num, .step-card h3 {
                    transform: translateZ(22px);
                }
                .f-card .f-desc, .f-card .f-status, .step-card p {
                    transform: translateZ(12px);
                }
                .f-card.is-tilting, .step-card.is-tilting {
                    transition: transform .08s ease-out, box-shadow .2s ease, border-color .2s ease !important;
                }
            `;
            document.head.appendChild(tiltStyle);

            document.querySelectorAll('.f-card, .step-card').forEach((card) => {
                card.addEventListener('pointermove', (e) => {
                    const r = card.getBoundingClientRect();
                    const px = (e.clientX - r.left) / r.width;
                    const py = (e.clientY - r.top) / r.height;
                    const rx = (0.5 - py) * 18;
                    const ry = (px - 0.5) * 18;
                    card.classList.add('is-tilting');
                    card.style.transform = `rotateX(${rx.toFixed(2)}deg) rotateY(${ry.toFixed(2)}deg) translateY(-10px) scale(1.03)`;
                });
                card.addEventListener('pointerleave', () => {
                    card.classList.remove('is-tilting');
                    card.style.transform = '';
                });
            });
        })();
    </script>
</body>
</html>
