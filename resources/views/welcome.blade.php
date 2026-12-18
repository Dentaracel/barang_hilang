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
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        html, body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            background: #060913;
            color: #f8fafc;
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }
        html::-webkit-scrollbar, body::-webkit-scrollbar { display: none; }

        .bg-glow {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            background:
                radial-gradient(ellipse 60% 50% at 68% 30%, rgb(37 99 235 / 0.28) 0%, transparent 70%),
                radial-gradient(ellipse 45% 40% at 30% 70%, rgb(59 130 246 / 0.14) 0%, transparent 65%),
                linear-gradient(125deg, transparent 42%, rgb(37 99 235 / 0.11) 56%, transparent 72%);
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
            background: rgb(15 23 42 / 0.72);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgb(255 255 255 / 0.12);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            box-shadow: 0 12px 32px rgb(0 0 0 / 0.45);
        }
        .brand {
            display: flex;
            align-items: center;
            gap: .55rem;
            font-weight: 800;
            font-size: 1.02rem;
            color: #fff;
            text-decoration: none;
        }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 1.6rem;
        }
        .nav-links a {
            color: #cbd5e1;
            text-decoration: none;
            font-size: .88rem;
            font-weight: 500;
            transition: color .2s;
        }
        .nav-links a:hover { color: #fff; }
        .nav-cta {
            padding: .55rem 1.2rem;
            border-radius: 999px;
            background: #fff;
            color: #0f172a;
            text-decoration: none;
            font-weight: 700;
            font-size: .85rem;
            transition: transform .2s, background .2s;
        }
        .nav-cta:hover { transform: translateY(-1px); background: #e2e8f0; }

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
            background: rgb(37 99 235 / 0.15);
            border: 1px solid rgb(59 130 246 / 0.35);
            color: #93c5fd;
            font-size: .78rem;
            font-weight: 600;
            margin-bottom: 1.25rem;
        }
        .hero h1 {
            margin: 0 0 1.1rem;
            font-size: clamp(2.2rem, 5.2vw, 3.6rem);
            font-weight: 800;
            letter-spacing: -0.03em;
            line-height: 1.1;
            background: linear-gradient(180deg, #ffffff 0%, #cbd5e1 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .hero p {
            margin: 0 auto 2rem;
            max-width: 560px;
            color: #94a3b8;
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
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: #fff;
            text-decoration: none;
            font-weight: 600;
            font-size: .95rem;
            box-shadow: 0 0 32px rgb(37 99 235 / 0.45);
            transition: transform .2s, box-shadow .2s;
        }
        .hero-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 42px rgb(37 99 235 / 0.65);
        }
        .hero-btn-icon {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #fff;
            color: #0f172a;
            display: grid;
            place-items: center;
            font-weight: 700;
        }

        /* 5 Fanned Dark Glass Cards */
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
            border-radius: 20px;
            background: linear-gradient(160deg, rgb(15 23 42 / 0.88) 0%, rgb(9 13 26 / 0.94) 100%);
            border: 1px solid rgb(255 255 255 / 0.1);
            box-shadow: 0 20px 45px rgb(0 0 0 / 0.5);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform .3s ease, border-color .3s ease;
        }
        .f-card:hover {
            border-color: rgb(96 165 250 / 0.5);
            transform: translateY(-8px) !important;
        }
        .f-card.c1 { transform: rotate(-6deg) translateY(18px); }
        .f-card.c2 { transform: rotate(-3deg) translateY(6px); }
        .f-card.c3 {
            width: 240px;
            min-height: 280px;
            border-color: rgb(59 130 246 / 0.48);
            box-shadow: 0 0 45px rgb(37 99 235 / 0.28), 0 24px 50px rgb(0 0 0 / 0.6);
        }
        .f-card.c4 { transform: rotate(3deg) translateY(6px); }
        .f-card.c5 { transform: rotate(6deg) translateY(18px); }

        .f-tag {
            font-size: .68rem;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: #64748b;
            font-weight: 700;
        }
        .f-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: rgb(37 99 235 / 0.16);
            border: 1px solid rgb(59 130 246 / 0.3);
            color: #60a5fa;
            display: grid;
            place-items: center;
            margin: 1rem 0;
        }
        .f-title { font-size: 1rem; font-weight: 700; margin: 0 0 .35rem; color: #f8fafc; }
        .f-desc { font-size: .82rem; color: #94a3b8; line-height: 1.45; margin: 0; }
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
            color: #94a3b8;
            font-size: .95rem;
        }
        .steps-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.15rem;
        }
        .step-card {
            padding: 1.5rem;
            border-radius: 20px;
            background: rgb(15 23 42 / 0.65);
            border: 1px solid rgb(255 255 255 / 0.1);
        }
        .step-num {
            display: inline-grid;
            place-items: center;
            width: 32px;
            height: 32px;
            border-radius: 10px;
            background: rgb(37 99 235 / 0.2);
            color: #60a5fa;
            font-weight: 700;
            font-size: .85rem;
            margin-bottom: .9rem;
        }
        .step-card h3 { margin: 0 0 .4rem; font-size: 1.05rem; }
        .step-card p { margin: 0; color: #94a3b8; font-size: .88rem; line-height: 1.55; }

        /* Footer CTA */
        .cta-box {
            max-width: 980px;
            margin: 0 auto;
            padding: 2.5rem 1.5rem;
            border-radius: 24px;
            text-align: center;
            background: linear-gradient(135deg, rgb(37 99 235 / 0.18) 0%, rgb(15 23 42 / 0.85) 100%);
            border: 1px solid rgb(59 130 246 / 0.35);
        }
        .cta-box h2 { margin: 0 0 .6rem; font-size: 1.65rem; }
        .cta-box p { margin: 0 0 1.5rem; color: #94a3b8; font-size: .95rem; }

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
    </style>
</head>
<body>
    <div class="bg-glow"></div>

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
            <h1>Temukan & Laporkan Barang dengan Cepat.</h1>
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
            </div>

            <div class="f-card c2">
                <span class="f-tag">02 · Lokasi</span>
                <div>
                    <div class="f-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg></div>
                    <h3 class="f-title">Pin Peta</h3>
                    <p class="f-desc">Tandai titik lokasi kejadian langsung di peta interaktif.</p>
                </div>
                <span class="f-status">Akurat</span>
            </div>

            <div class="f-card c3">
                <span class="f-tag">03 · Pencarian</span>
                <div>
                    <div class="f-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg></div>
                    <h3 class="f-title">Cari & Filter</h3>
                    <p class="f-desc">Temukan laporan terbaru berdasarkan judul, barang hilang, atau temuan.</p>
                </div>
                <span class="f-status">Real-time</span>
            </div>

            <div class="f-card c4">
                <span class="f-tag">04 · Diskusi</span>
                <div>
                    <div class="f-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></div>
                    <h3 class="f-title">Komentar & Chat</h3>
                    <p class="f-desc">Diskusi di kolom komentar atau hubungi langsung lewat chat pribadi.</p>
                </div>
                <span class="f-status">Terhubung</span>
            </div>

            <div class="f-card c5">
                <span class="f-tag">05 · Simpan</span>
                <div>
                    <div class="f-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z"/></svg></div>
                    <h3 class="f-title">Simpan & Rating</h3>
                    <p class="f-desc">Simpan postingan penting dan beri rating keakuratan laporan.</p>
                </div>
                <span class="f-status">Tersedia</span>
            </div>
        </section>

        <section class="section" id="cara-kerja">
            <div class="section-head">
                <h2>Cara Kerja CariBarang</h2>
                <p>Tiga langkah mudah untuk menemukan atau mengembalikan barang.</p>
            </div>
            <div class="steps-grid">
                <div class="step-card">
                    <span class="step-num">1</span>
                    <h3>Masuk atau Daftar</h3>
                    <p>Masuk dengan akunmu atau Google untuk mulai membuat laporan dan berinteraksi.</p>
                </div>
                <div class="step-card">
                    <span class="step-num">2</span>
                    <h3>Buat Laporan & Pin Lokasi</h3>
                    <p>Unggah foto barang, tulis deskripsi singkat, lalu tandai titik lokasi di peta.</p>
                </div>
                <div class="step-card">
                    <span class="step-num">3</span>
                    <h3>Terhubung Secara Real-Time</h3>
                    <p>Diskusikan lewat komentar atau hubungi langsung pemilik barang melalui chat.</p>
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
</body>
</html>
