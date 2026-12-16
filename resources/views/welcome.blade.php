<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Barang Hilang — Temukan & Laporkan dengan Cepat</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        html, body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            background: #060913;
            color: #f8fafc;
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        /* Cobalt blue diagonal light beam & ambient glow */
        .bg-glow {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            background:
                radial-gradient(ellipse 60% 50% at 68% 38%, rgb(37 99 235 / 0.28) 0%, transparent 70%),
                radial-gradient(ellipse 45% 40% at 50% 55%, rgb(59 130 246 / 0.16) 0%, transparent 65%),
                linear-gradient(125deg, transparent 42%, rgb(37 99 235 / 0.12) 56%, transparent 72%);
        }

        .wrap {
            position: relative;
            z-index: 1;
            max-width: 1140px;
            margin: 0 auto;
            padding: 1.25rem 1.25rem 3.5rem;
        }

        /* Floating glass top navbar */
        .top-nav {
            max-width: 880px;
            margin: 0 auto 4rem;
            padding: .55rem .6rem .55rem 1.25rem;
            border-radius: 999px;
            background: rgb(15 23 42 / 0.65);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgb(255 255 255 / 0.12);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            box-shadow: 0 12px 32px rgb(0 0 0 / 0.35);
        }
        .brand {
            display: flex;
            align-items: center;
            gap: .55rem;
            font-weight: 700;
            font-size: 1rem;
            color: #fff;
            text-decoration: none;
        }
        .brand-dot {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            border: 2px solid #60a5fa;
            display: grid;
            place-items: center;
        }
        .brand-dot::after {
            content: '';
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #60a5fa;
        }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 1.5rem;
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
            padding: .55rem 1.15rem;
            border-radius: 999px;
            background: #fff;
            color: #0f172a;
            text-decoration: none;
            font-weight: 600;
            font-size: .86rem;
            transition: transform .2s, background .2s;
        }
        .nav-cta:hover { transform: translateY(-1px); background: #e2e8f0; }

        /* Hero */
        .hero {
            text-align: center;
            max-width: 720px;
            margin: 0 auto 3.5rem;
        }
        .hero h1 {
            margin: 0 0 1rem;
            font-size: clamp(2.1rem, 5vw, 3.4rem);
            font-weight: 800;
            letter-spacing: -0.03em;
            line-height: 1.12;
            background: linear-gradient(180deg, #ffffff 0%, #cbd5e1 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .hero p {
            margin: 0 auto 2rem;
            max-width: 540px;
            color: #94a3b8;
            font-size: 1rem;
            line-height: 1.6;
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
            box-shadow: 0 0 30px rgb(37 99 235 / 0.45), inset 0 1px 0 rgb(255 255 255 / 0.25);
            transition: transform .2s, box-shadow .2s;
        }
        .hero-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 40px rgb(37 99 235 / 0.65), inset 0 1px 0 rgb(255 255 255 / 0.3);
        }
        .hero-btn-icon {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #fff;
            color: #0f172a;
            display: grid;
            place-items: center;
        }

        /* 5 Fanned Dark Glass Cards */
        .cards-fan {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            padding: 1rem 0 2rem;
        }
        .f-card {
            width: 210px;
            min-height: 250px;
            padding: 1.25rem;
            border-radius: 20px;
            background: linear-gradient(160deg, rgb(15 23 42 / 0.85) 0%, rgb(9 13 26 / 0.92) 100%);
            border: 1px solid rgb(255 255 255 / 0.1);
            box-shadow: 0 20px 45px rgb(0 0 0 / 0.5), inset 0 1px 0 rgb(255 255 255 / 0.08);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform .3s ease, border-color .3s ease;
        }
        .f-card:hover {
            border-color: rgb(96 165 250 / 0.45);
            transform: translateY(-8px) !important;
        }
        .f-card.c1 { transform: rotate(-6deg) translateY(18px); }
        .f-card.c2 { transform: rotate(-3deg) translateY(6px); }
        .f-card.c3 {
            width: 240px;
            min-height: 275px;
            border-color: rgb(59 130 246 / 0.45);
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

        @media (max-width: 900px) {
            .nav-links { display: none; }
            .cards-fan { flex-wrap: wrap; }
            .f-card, .f-card.c1, .f-card.c2, .f-card.c3, .f-card.c4, .f-card.c5 {
                transform: none;
                width: calc(50% - .5rem);
                min-height: 200px;
            }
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
                <span class="brand-dot"></span>
                <span>Barang Hilang</span>
            </a>
            @auth
                <a href="{{ route('beranda') }}" class="nav-cta">Buka Beranda</a>
            @else
                <a href="{{ route('login') }}" class="nav-cta">Masuk gratis</a>
            @endauth
        </header>

        <section class="hero">
            <h1>Temukan & Laporkan Barang dengan Cepat.</h1>
            <p>
                Platform komunitas untuk melaporkan barang hilang atau temuan lengkap dengan titik peta, komentar real-time, dan chat langsung dengan pemiliknya.
            </p>
            @auth
                <a href="{{ route('beranda') }}" class="hero-btn">
                    <span>Buka Beranda</span>
                    <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg></span>
                </a>
            @else
                <a href="{{ route('login') }}" class="hero-btn">
                    <span>Masuk Sekarang</span>
                    <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg></span>
                </a>
            @endauth
        </section>

        <section class="cards-fan" id="fitur">
            <div class="f-card c1">
                <span class="f-tag">01 · Lapor</span>
                <div>
                    <div class="f-icon">📷</div>
                    <h3 class="f-title">Upload Cepat</h3>
                    <p class="f-desc">Unggah foto barang hilang atau temuan dalam hitungan detik.</p>
                </div>
                <span class="f-status">Aktif</span>
            </div>

            <div class="f-card c2">
                <span class="f-tag">02 · Lokasi</span>
                <div>
                    <div class="f-icon">📍</div>
                    <h3 class="f-title">Pin Peta</h3>
                    <p class="f-desc">Tandai titik lokasi kejadian langsung di peta interaktif.</p>
                </div>
                <span class="f-status">Akurat</span>
            </div>

            <div class="f-card c3">
                <span class="f-tag">03 · Pencarian</span>
                <div>
                    <div class="f-icon">🔍</div>
                    <h3 class="f-title">Cari & Filter</h3>
                    <p class="f-desc">Temukan laporan terbaru berdasarkan judul, barang hilang, atau temuan.</p>
                </div>
                <span class="f-status">Real-time</span>
            </div>

            <div class="f-card c4">
                <span class="f-tag">04 · Diskusi</span>
                <div>
                    <div class="f-icon">💬</div>
                    <h3 class="f-title">Komentar & Chat</h3>
                    <p class="f-desc">Diskusi di kolom komentar atau hubungi langsung lewat chat pribadi.</p>
                </div>
                <span class="f-status">Terhubung</span>
            </div>

            <div class="f-card c5">
                <span class="f-tag">05 · Simpan</span>
                <div>
                    <div class="f-icon">🔖</div>
                    <h3 class="f-title">Simpan & Rating</h3>
                    <p class="f-desc">Simpan postingan penting dan beri rating keakuratan laporan.</p>
                </div>
                <span class="f-status">Tersedia</span>
            </div>
        </section>
    </div>
</body>
</html>
