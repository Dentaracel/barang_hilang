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
  .adm-alert.err { background: rgb(248 113 113 / 0.14); color: var(--danger); border: 1px solid rgb(248 113 113 / 0.3); }

  .adm-card {
    padding: 1.25rem; border-radius: 20px;
    background: var(--card); border: 1px solid var(--line); box-shadow: var(--shadow); min-width: 0;
  }
  .adm-card h2 { margin: 0 0 1rem; font-size: 1.05rem; font-weight: 700; color: var(--text); }

  .ann-form { display: grid; gap: .85rem; }
  .ann-row { display: grid; grid-template-columns: 1fr auto; gap: .85rem; align-items: end; }
  .ann-field label { display: block; font-size: .8rem; font-weight: 600; color: var(--muted); margin-bottom: .35rem; }
  .ann-input, .ann-textarea {
    width: 100%; padding: .68rem .85rem; border-radius: 12px;
    background: rgb(6 9 19 / 0.65); border: 1px solid var(--line);
    color: var(--text); font-size: .9rem; outline: none; transition: border-color .2s;
  }
  .ann-input:focus, .ann-textarea:focus { border-color: var(--accent); }
  .ann-seg {
    display: inline-flex; padding: .24rem; border-radius: 12px; gap: .24rem;
    background: rgb(6 9 19 / 0.72); border: 1px solid var(--line);
  }
  .ann-seg input { position: absolute; opacity: 0; pointer-events: none; }
  .ann-seg label {
    margin: 0; padding: .48rem .95rem; border-radius: 9px;
    font-size: .84rem; font-weight: 600; color: var(--muted);
    cursor: pointer; transition: background .2s, color .2s, box-shadow .2s;
    user-select: none; white-space: nowrap;
  }
  .ann-seg label:hover { color: var(--text); }
  .ann-seg input[value="info"]:checked + label {
    background: rgb(59 130 246 / 0.22); color: #60a5fa;
    box-shadow: inset 0 0 0 1px rgb(59 130 246 / 0.45);
  }
  .ann-seg input[value="warning"]:checked + label {
    background: rgb(245 158 11 / 0.2); color: #fbbf24;
    box-shadow: inset 0 0 0 1px rgb(245 158 11 / 0.42);
  }
  .ann-textarea { resize: vertical; min-height: 92px; scrollbar-width: none; -ms-overflow-style: none; }
  .ann-textarea::-webkit-scrollbar { display: none; }
  .ann-submit {
    justify-self: start; padding: .68rem 1.35rem; border-radius: 12px; border: 0;
    background: var(--aurora); color: #fff; font-size: .9rem; font-weight: 600; cursor: pointer;
    transition: transform .15s, opacity .15s;
  }
  .ann-submit:hover { opacity: .94; transform: translateY(-1px); }

  .ann-list { display: grid; gap: .75rem; }
  .ann-item {
    display: flex; align-items: flex-start; justify-content: space-between; gap: 1rem;
    padding: 1rem; border-radius: 16px;
    background: rgb(255 255 255 / 0.025); border: 1px solid var(--line-soft);
    overflow: hidden; min-width: 0;
  }
  .ann-item > div { flex: 1; min-width: 0; }
  .ann-item-head { display: flex; align-items: center; gap: .55rem; flex-wrap: wrap; margin-bottom: .35rem; min-width: 0; }
  .ann-item-title { font-weight: 700; font-size: .96rem; color: var(--text); overflow-wrap: anywhere; word-break: break-word; }
  .ann-item-msg { margin: 0 0 .45rem; font-size: .88rem; color: var(--muted); line-height: 1.5; white-space: pre-line; overflow-wrap: anywhere; word-break: break-word; }
  .ann-item-meta { font-size: .76rem; color: var(--muted); opacity: .8; }

  .adm-badge { display: inline-block; padding: .2rem .58rem; border-radius: 999px; font-size: .72rem; font-weight: 600; }
  .adm-badge.info { background: rgb(59 130 246 / 0.16); color: #60a5fa; }
  .adm-badge.warning { background: rgb(245 158 11 / 0.16); color: #fbbf24; }
  .adm-badge.success { background: rgb(52 211 153 / 0.16); color: var(--success); }

  .adm-act-btn {
    padding: .38rem .7rem; border-radius: 9px; font-size: .76rem; font-weight: 600;
    border: 1px solid rgb(248 113 113 / 0.3); background: rgb(248 113 113 / 0.08);
    color: var(--danger); cursor: pointer; flex: none;
  }

  @media (max-width: 960px) {
    .adm-shell { grid-template-columns: 1fr; }
    .adm-side { position: static; height: auto; }
    .ann-row { grid-template-columns: 1fr; }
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
        <a href="{{ route('admin.laporan') }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
          Laporan
        </a>
        <a href="{{ route('admin.pemberitahuan') }}" class="active">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
          Pemberitahuan
        </a>
        <a href="{{ route('admin.cs') }}">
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
        <h1>Pemberitahuan</h1>
        <p>Kirim informasi & pengumuman yang tampil di lonceng navbar atas untuk semua role.</p>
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
    @if ($errors->any())
      <div class="adm-alert err">{{ $errors->first() }}</div>
    @endif

    <div class="adm-card">
      <h2>Buat Pemberitahuan Baru</h2>
      <form method="POST" action="{{ route('admin.pemberitahuan.store') }}" class="ann-form">
        @csrf
        <div class="ann-row">
          <div class="ann-field">
            <label for="ann-title">Judul</label>
            <input id="ann-title" name="title" type="text" class="ann-input" value="{{ old('title') }}" maxlength="150" placeholder="Contoh: Pemeliharaan Server Minggu Ini" required>
          </div>
          <div class="ann-field">
            <label>Kategori</label>
            <div class="ann-seg" role="radiogroup" aria-label="Kategori pemberitahuan">
              <input id="ann-type-info" type="radio" name="type" value="info" {{ old('type', 'info') === 'info' ? 'checked' : '' }}>
              <label for="ann-type-info">Info</label>
              <input id="ann-type-warning" type="radio" name="type" value="warning" {{ old('type') === 'warning' ? 'checked' : '' }}>
              <label for="ann-type-warning">Peringatan</label>
            </div>
          </div>
        </div>
        <div class="ann-field">
          <label for="ann-message">Isi Pemberitahuan</label>
          <textarea id="ann-message" name="message" class="ann-textarea" maxlength="2000" placeholder="Tulis informasi yang ingin disampaikan ke seluruh pengguna..." required>{{ old('message') }}</textarea>
        </div>
        <button type="submit" class="ann-submit">Kirim ke Semua Pengguna</button>
      </form>
    </div>

    <div class="adm-card">
      <h2>Riwayat Pemberitahuan ({{ $announcements->total() }})</h2>
      <div class="ann-list">
        @forelse ($announcements as $item)
          <div class="ann-item">
            <div style="min-width:0;">
              <div class="ann-item-head">
                <span class="adm-badge {{ $item->type }}">
                  {{ $item->type === 'warning' ? 'Peringatan' : ($item->type === 'success' ? 'Update' : 'Info') }}
                </span>
                <span class="ann-item-title">{{ $item->title }}</span>
              </div>
              <p class="ann-item-msg">{{ $item->message }}</p>
              <div class="ann-item-meta">
                Oleh {{ $item->user?->name ?? 'Admin' }} · {{ $item->created_at?->diffForHumans() }}
              </div>
            </div>
            <form method="POST" action="{{ route('admin.pemberitahuan.destroy', $item) }}" onsubmit="return confirm('Hapus pemberitahuan ini?')">
              @csrf
              @method('DELETE')
              <button type="submit" class="adm-act-btn">Hapus</button>
            </form>
          </div>
        @empty
          <p style="margin:0;color:var(--muted);font-size:.9rem;">Belum ada pemberitahuan yang dikirim.</p>
        @endforelse
      </div>

      @if ($announcements->hasPages())
        <div style="margin-top:1rem;">{{ $announcements->links() }}</div>
      @endif
    </div>
  </section>
</div>
@endsection
