@extends('layouts.app')

@section('content')
@php $me = auth()->user(); @endphp

<style>
  .page-main { padding-top: 1.25rem !important; max-width: 1240px !important; }
  .top-bar { display: none !important; }

  .adm-shell {
    display: grid;
    grid-template-columns: 230px 1fr;
    gap: 1.25rem;
    min-height: calc(100vh - 2.5rem);
  }
  .adm-side {
    display: flex; flex-direction: column; justify-content: space-between;
    padding: 1.25rem 1rem; border-radius: 22px;
    background: var(--card); border: 1px solid var(--line); box-shadow: var(--glass-shadow);
    position: sticky; top: 1.25rem; height: calc(100vh - 2.5rem);
  }
  .adm-brand {
    display: flex; align-items: center; gap: .6rem;
    font-weight: 800; font-size: 1.08rem; color: var(--text);
    text-decoration: none; padding: .25rem .5rem 1.25rem;
  }
  .adm-nav { display: grid; gap: .3rem; }
  .adm-nav a {
    display: flex; align-items: center; gap: .7rem;
    padding: .65rem .85rem; border-radius: 12px;
    color: var(--muted); text-decoration: none;
    font-size: .9rem; font-weight: 600; transition: background .2s, color .2s;
  }
  .adm-nav a svg { width: 18px; height: 18px; flex: none; }
  .adm-nav a:hover { background: rgb(255 255 255 / 0.05); color: var(--text); }
  .adm-nav a.active {
    background: var(--accent-soft); color: #60a5fa;
    border: 1px solid rgb(59 130 246 / 0.25);
  }
  .adm-side-box {
    padding: 1rem; border-radius: 16px;
    background: linear-gradient(145deg, rgb(37 99 235 / 0.18), rgb(15 23 42 / 0.9));
    border: 1px solid rgb(59 130 246 / 0.3);
  }
  .adm-side-box h4 { margin: 0 0 .3rem; font-size: .92rem; color: var(--text); }
  .adm-side-box p { margin: 0 0 .85rem; font-size: .78rem; color: var(--muted); line-height: 1.45; }
  .adm-side-btn {
    display: block; text-align: center; padding: .55rem .8rem;
    border-radius: 10px; background: var(--aurora); color: #fff;
    text-decoration: none; font-size: .82rem; font-weight: 600;
  }

  .adm-main { display: flex; flex-direction: column; gap: 1.1rem; min-width: 0; }
  .adm-topbar { display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap; }
  .adm-topbar h1 { margin: 0; font-size: 1.55rem; font-weight: 800; color: var(--text); }
  .adm-topbar p { margin: .2rem 0 0; font-size: .86rem; color: var(--muted); }
  .adm-top-right { display: flex; align-items: center; gap: .65rem; }
  .adm-date-pill {
    display: inline-flex; align-items: center; gap: .45rem;
    padding: .48rem .85rem; border-radius: 12px;
    background: var(--card); border: 1px solid var(--line);
    color: var(--text); font-size: .82rem; font-weight: 600;
  }
  .adm-avatar {
    width: 38px; height: 38px; border-radius: 50%;
    display: grid; place-items: center; font-weight: 700; color: #fff;
    background: var(--aurora); border: 2px solid rgb(59 130 246 / 0.45); flex: none;
  }

  .adm-alert { padding: .75rem 1rem; border-radius: 12px; font-size: .88rem; font-weight: 500; }
  .adm-alert.ok { background: rgb(52 211 153 / 0.14); color: var(--success); border: 1px solid rgb(52 211 153 / 0.3); }

  .adm-kpis { display: grid; grid-template-columns: repeat(4, 1fr); gap: .9rem; }
  .adm-kpi {
    padding: 1.1rem 1.15rem; border-radius: 18px;
    background: var(--card); border: 1px solid var(--line); box-shadow: var(--shadow);
  }
  .adm-kpi-label { font-size: .8rem; color: var(--muted); font-weight: 500; }
  .adm-kpi-val { font-size: 1.65rem; font-weight: 800; color: var(--text); margin: .2rem 0 0; }

  .adm-tabs { display: flex; gap: .5rem; flex-wrap: wrap; }
  .adm-tab {
    padding: .55rem 1.1rem; border-radius: 999px;
    text-decoration: none; font-size: .86rem; font-weight: 600;
    color: var(--muted); background: var(--card); border: 1px solid var(--line);
  }
  .adm-tab.active { background: var(--aurora); color: #fff; border-color: transparent; }

  .adm-card {
    padding: 1.2rem; border-radius: 20px;
    background: var(--card); border: 1px solid var(--line); box-shadow: var(--shadow); min-width: 0;
  }
  .adm-table-wrap { overflow-x: auto; }
  .adm-table { width: 100%; border-collapse: collapse; font-size: .85rem; min-width: 720px; }
  .adm-table th { text-align: left; color: var(--muted); font-weight: 600; padding: .6rem .5rem; border-bottom: 1px solid var(--line); white-space: nowrap; }
  .adm-table td { padding: .75rem .5rem; border-bottom: 1px solid var(--line-soft); color: var(--text); vertical-align: middle; }
  .adm-table tr:last-child td { border-bottom: 0; }

  .adm-badge { display: inline-block; padding: .22rem .6rem; border-radius: 999px; font-size: .73rem; font-weight: 600; }
  .adm-badge.pending { background: rgb(245 158 11 / 0.16); color: #fbbf24; }
  .adm-badge.resolved { background: rgb(52 211 153 / 0.14); color: var(--success); }
  .adm-badge.dismissed { background: rgb(148 163 184 / 0.16); color: var(--muted); }
  .adm-badge.kehilangan { background: rgb(248 113 113 / 0.14); color: var(--danger); }
  .adm-badge.ditemukan { background: rgb(52 211 153 / 0.14); color: var(--success); }

  .adm-actions { display: flex; align-items: center; gap: .4rem; white-space: nowrap; }
  .adm-act-btn {
    padding: .35rem .65rem; border-radius: 9px; font-size: .76rem; font-weight: 600;
    border: 1px solid var(--line); background: var(--card-solid); color: var(--text);
    cursor: pointer; text-decoration: none;
  }
  .adm-act-btn.ok { color: var(--success); border-color: rgb(52 211 153 / 0.35); background: rgb(52 211 153 / 0.1); }
  .adm-act-btn.danger { color: var(--danger); border-color: rgb(248 113 113 / 0.3); background: rgb(248 113 113 / 0.08); }

  .adm-thumb { width: 46px; height: 46px; border-radius: 10px; object-fit: cover; display: block; }

  @media (max-width: 960px) {
    .adm-shell { grid-template-columns: 1fr; }
    .adm-side { position: static; height: auto; }
    .adm-kpis { grid-template-columns: repeat(2, 1fr); }
  }
</style>

<div class="adm-shell">
  <aside class="adm-side">
    <div>
      <a href="{{ route('beranda') }}" class="adm-brand">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#38bdf8" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
        <span>Cari<span style="color:#38bdf8;">Barang</span></span>
      </a>
      <nav class="adm-nav">
        <a href="{{ route('admin.dashboard') }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6h-6v6H4a1 1 0 0 1-1-1z"/></svg>
          Dashboard
        </a>
        <a href="{{ route('admin.pengguna') }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
          Pengguna
        </a>
        <a href="{{ route('admin.laporan') }}" class="active">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
          Laporan
        </a>
        <a href="{{ route('admin.pemberitahuan') }}" class="{{ request()->routeIs('admin.pemberitahuan*') ? 'active' : '' }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
          Pemberitahuan
        </a>
        <a href="{{ route('admin.cs') }}" class="{{ request()->routeIs('admin.cs*') ? 'active' : '' }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 18v-6a9 9 0 0 1 18 0v6"/><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/></svg>
          Customer Service
        </a>
      </nav>
    </div>

    <div class="adm-side-box">
      <h4>Mode Admin</h4>
      <p>Pantau laporan dan aktivitas komunitas secara real-time.</p>
      <a href="{{ route('profil') }}" class="adm-side-btn">Kembali ke Profil</a>
    </div>
  </aside>

  <section class="adm-main">
    <div class="adm-topbar">
      <div>
        <h1>Laporan & Aduan</h1>
        <p>Kelola semua aduan pengguna serta postingan barang hilang/temuan.</p>
      </div>
      <div class="adm-top-right">
        <div class="adm-date-pill">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
          <span>{{ now()->locale('id')->translatedFormat('d M Y') }}</span>
        </div>
        <div class="adm-avatar" @if($me->avatar) style="background:url('{{ asset('storage/'.$me->avatar) }}') center/cover" @endif>
          @unless($me->avatar) {{ strtoupper(mb_substr($me->name, 0, 1)) }} @endunless
        </div>
      </div>
    </div>

    @if (session('status'))
      <div class="adm-alert ok">{{ session('status') }}</div>
    @endif

    <div class="adm-kpis">
      <div class="adm-kpi">
        <div class="adm-kpi-label">Total Aduan</div>
        <div class="adm-kpi-val">{{ $totalReports }}</div>
      </div>
      <div class="adm-kpi">
        <div class="adm-kpi-label">Aduan Pending</div>
        <div class="adm-kpi-val" style="color:#fbbf24;">{{ $pendingReports }}</div>
      </div>
      <div class="adm-kpi">
        <div class="adm-kpi-label">Barang Hilang</div>
        <div class="adm-kpi-val" style="color:var(--danger);">{{ $totalHilang }}</div>
      </div>
      <div class="adm-kpi">
        <div class="adm-kpi-label">Barang Temuan</div>
        <div class="adm-kpi-val" style="color:var(--success);">{{ $totalDitemukan }}</div>
      </div>
    </div>

    <div style="display:flex; align-items:center; justify-content:space-between; gap:.75rem; flex-wrap:wrap;">
      <div class="adm-tabs">
        <a href="{{ route('admin.laporan', ['tab' => 'aduan']) }}" class="adm-tab {{ $tab === 'aduan' ? 'active' : '' }}">Aduan Masuk ({{ $pendingReports }})</a>
        <a href="{{ route('admin.laporan', ['tab' => 'postingan']) }}" class="adm-tab {{ $tab === 'postingan' ? 'active' : '' }}">Semua Postingan</a>
      </div>

      <form method="GET" action="{{ route('admin.laporan') }}" style="display:flex; gap:.5rem; flex:1; min-width:220px; max-width:380px;">
        <input type="hidden" name="tab" value="{{ $tab }}">
        @if ($tab === 'postingan' && $jenis !== 'semua')
          <input type="hidden" name="jenis" value="{{ $jenis }}">
        @endif
        <input class="input" type="search" name="q" value="{{ $q }}" placeholder="{{ $tab === 'aduan' ? 'Cari pelapor atau alasan aduan...' : 'Cari judul, deskripsi, atau lokasi...' }}" style="flex:1; padding:.55rem .9rem;">
        <button class="btn" type="submit" style="width:auto; padding:.55rem 1.05rem; background:var(--aurora); color:#fff; border:0; border-radius:12px;">Cari</button>
      </form>
    </div>

    @if ($tab === 'aduan')
      <div class="adm-card">
        <div class="adm-table-wrap">
          <table class="adm-table">
            <thead>
              <tr>
                <th>Pelapor</th>
                <th>Tipe</th>
                <th>Target</th>
                <th>Alasan</th>
                <th>Status</th>
                <th>Waktu</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($reports as $r)
                <tr>
                  <td><b>{{ $r->reporter?->name ?? 'User' }}</b><br><small style="color:var(--muted);">{{ '@'.($r->reporter?->username ?? '-') }}</small></td>
                  <td>{{ $r->target_type === 'comment' ? 'Komentar' : 'Postingan' }}</td>
                  <td><b>{{ $r->target_user_name }}</b><br><small style="color:var(--muted);">{{ $r->target_post_title }}</small></td>
                  <td>{{ $r->reason }}</td>
                  <td><span class="adm-badge {{ $r->status }}">{{ ucfirst($r->status) }}</span></td>
                  <td style="color:var(--muted); white-space:nowrap;">{{ $r->created_at->locale('id')->diffForHumans() }}</td>
                  <td>
                    <div class="adm-actions">
                      @if ($r->status !== 'resolved')
                        <form method="POST" action="{{ route('admin.laporan.aduan.status', $r) }}">
                          @csrf @method('PATCH')
                          <input type="hidden" name="status" value="resolved">
                          <button type="submit" class="adm-act-btn ok">Selesai</button>
                        </form>
                      @endif
                      <form method="POST" action="{{ route('admin.laporan.aduan.destroy', $r) }}">
                        @csrf @method('DELETE')
                        <button type="submit" class="adm-act-btn danger">Hapus</button>
                      </form>
                    </div>
                  </td>
                </tr>
              @empty
                <tr><td colspan="7" style="text-align:center; padding:2rem; color:var(--muted);">Belum ada aduan masuk.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    @else
      <div class="adm-card">
        <div class="adm-table-wrap">
          <table class="adm-table">
            <thead>
              <tr>
                <th>Foto</th>
                <th>Judul</th>
                <th>Pelapor</th>
                <th>Tipe</th>
                <th>Komentar</th>
                <th>Waktu</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($posts as $p)
                @php $imgPath = $p->images->first()?->path ?? $p->foto; @endphp
                <tr>
                  <td>@if($imgPath)<img class="adm-thumb" src="{{ asset('storage/'.$imgPath) }}" alt="">@else - @endif</td>
                  <td style="font-weight:600;">{{ \Illuminate\Support\Str::limit($p->judul ?: $p->deskripsi, 38) }}</td>
                  <td style="color:var(--muted);">{{ '@'.($p->user?->username ?? '-') }}</td>
                  <td><span class="adm-badge {{ $p->jenis }}">{{ $p->jenis === 'ditemukan' ? 'Temuan' : 'Hilang' }}</span></td>
                  <td>{{ $p->comments_count }}</td>
                  <td style="color:var(--muted); white-space:nowrap;">{{ $p->created_at->locale('id')->diffForHumans() }}</td>
                  <td>
                    <div class="adm-actions">
                      <a href="{{ route('beranda', ['open_post' => $p->id, 'from' => 'admin_laporan']) }}" class="adm-act-btn">Lihat</a>
                      <form method="POST" action="{{ route('admin.laporan.post.destroy', $p) }}" onsubmit="return confirm('Hapus postingan ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="adm-act-btn danger">Hapus</button>
                      </form>
                    </div>
                  </td>
                </tr>
              @empty
                <tr><td colspan="7" style="text-align:center; padding:2rem; color:var(--muted);">Belum ada postingan.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    @endif
  </section>
</div>
@endsection
