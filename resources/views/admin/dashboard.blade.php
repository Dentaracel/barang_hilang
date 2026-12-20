@extends('layouts.app')

@section('content')
<style>
  .adm { max-width: 1000px; margin: 0 auto; padding-bottom: 5.5rem; }
  .adm-head {
    display: flex; align-items: center; justify-content: space-between; gap: 1rem;
    flex-wrap: wrap; margin-bottom: 1.25rem;
  }
  .adm-head h1 { margin: 0; font-size: 1.65rem; color: var(--text); }
  .adm-head p { margin: .2rem 0 0; color: var(--muted); font-size: .9rem; }
  .adm-grid {
    display: grid; grid-template-columns: repeat(4, 1fr); gap: .9rem; margin-bottom: 1.5rem;
  }
  .adm-stat {
    padding: 1.15rem 1.2rem; border-radius: 18px;
    background: var(--card); border: 1px solid var(--line); box-shadow: var(--shadow);
  }
  .adm-stat-label { font-size: .8rem; color: var(--muted); font-weight: 600; margin-bottom: .35rem; }
  .adm-stat-val { font-size: 1.75rem; font-weight: 800; color: var(--text); line-height: 1.1; }
  .adm-panel {
    border-radius: 20px; padding: 1.25rem;
    background: var(--card); border: 1px solid var(--line); box-shadow: var(--glass-shadow);
  }
  .adm-panel h2 { margin: 0 0 1rem; font-size: 1.1rem; color: var(--text); }
  .adm-list { display: grid; gap: .65rem; }
  .adm-row {
    display: flex; align-items: center; justify-content: space-between; gap: 1rem;
    padding: .85rem 1rem; border-radius: 14px;
    background: rgb(15 23 42 / 0.55); border: 1px solid var(--line-soft);
  }
  .adm-row-main { min-width: 0; flex: 1; }
  .adm-row-title { font-weight: 600; font-size: .94rem; color: var(--text); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .adm-row-sub { font-size: .78rem; color: var(--muted); margin-top: .15rem; }
  .adm-badge {
    flex: none; padding: .25rem .65rem; border-radius: 999px; font-size: .74rem; font-weight: 600;
  }
  .adm-badge.kehilangan { background: rgb(248 113 113 / 0.14); color: var(--danger); }
  .adm-badge.ditemukan { background: rgb(52 211 153 / 0.14); color: var(--success); }

  @media (max-width: 760px) {
    .adm-grid { grid-template-columns: repeat(2, 1fr); }
  }
</style>

<div class="adm">
  <div class="adm-head">
    <div>
      <h1>Dashboard Admin</h1>
      <p>Ringkasan statistik pengguna, postingan, dan aktivitas terbaru.</p>
    </div>
    <a href="{{ route('profil') }}" class="btn" style="width:auto; padding:.6rem 1.15rem; text-decoration:none; background:var(--card-solid); color:var(--text); border:1px solid var(--line);">Kembali ke Profil</a>
  </div>

  <div class="adm-grid">
    <div class="adm-stat">
      <div class="adm-stat-label">Total User</div>
      <div class="adm-stat-val" style="color:#60a5fa;">{{ $totalUsers }}</div>
    </div>
    <div class="adm-stat">
      <div class="adm-stat-label">Barang Hilang</div>
      <div class="adm-stat-val" style="color:var(--danger);">{{ $totalHilang }}</div>
    </div>
    <div class="adm-stat">
      <div class="adm-stat-label">Barang Temuan</div>
      <div class="adm-stat-val" style="color:var(--success);">{{ $totalDitemukan }}</div>
    </div>
    <div class="adm-stat">
      <div class="adm-stat-label">Total Komentar</div>
      <div class="adm-stat-val">{{ $totalComments }}</div>
    </div>
  </div>

  <div class="adm-panel">
    <h2>Postingan Terbaru</h2>
    <div class="adm-list">
      @forelse ($recentPosts as $p)
        <div class="adm-row">
          <div class="adm-row-main">
            <div class="adm-row-title">{{ $p->judul ?: $p->deskripsi }}</div>
            <div class="adm-row-sub">
              {{ $p->user?->name ?? 'User' }} ({{ '@'.($p->user?->username ?? '-') }}) · {{ $p->created_at->locale('id')->diffForHumans() }}
              @if ($p->lokasi_nama) · {{ $p->lokasi_nama }} @endif
            </div>
          </div>
          <span class="adm-badge {{ $p->jenis }}">{{ $p->jenis === 'ditemukan' ? 'Barang Temuan' : 'Barang Hilang' }}</span>
        </div>
      @empty
        <div style="text-align:center; padding:1.5rem; color:var(--muted);">Belum ada postingan.</div>
      @endforelse
    </div>
  </div>
</div>
@endsection
