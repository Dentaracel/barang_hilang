@extends('layouts.app')

@section('content')
@php
    $u = auth()->user();
    $menu = [
        'info'     => ['Informasi pribadi', 'M20 21a8 8 0 0 0-16 0M12 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8z'],
        'keamanan' => ['Keamanan', 'M5 11h14v10H5zM8 11V7a4 4 0 0 1 8 0v4'],
        'laporan'  => ['Laporan', 'M6 2h9l5 5v15H6zM14 2v6h6'],
        'panduan'  => ['Panduan', 'M12 22a10 10 0 1 0 0-20 10 10 0 0 0 0 20zM9.5 9a2.5 2.5 0 1 1 3.5 2.3c-.7.4-1 1-1 1.7M12 17h.01'],
    ];
@endphp

<style>
  .st { max-width: 1000px; margin: 0 auto; display: grid; grid-template-columns: 240px 1fr; gap: 1.2rem; align-items: start; }
  .st-side { padding: .8rem; position: sticky; top: 1rem; }
  .st-side a { display: flex; align-items: center; gap: .75rem; padding: .75rem .9rem; border-radius: 12px;
    color: var(--text, #14142b); text-decoration: none; font-weight: 600; margin-bottom: .2rem; transition: background .2s; }
  .st-side a svg { width: 20px; height: 20px; flex: none; }
  .st-side a:hover { background: var(--accent-soft, #eceafd); }
  .st-side a.on { background: var(--accent-soft, #eceafd); color: var(--accent, #4f46e5); }
  .st-main { padding: 1.6rem; min-height: 380px; }
  .st-main h1 { margin: 0 0 1.2rem; font-size: 1.6rem; }
  .st-sec { border-top: 1px solid var(--line, #e8eaf3); padding: 1rem 0; }
  .st-sec:first-of-type { border-top: 0; }
  .st-sec h3 { margin: 0 0 .7rem; font-size: 1.05rem; }
  .st-sec p { margin: .2rem 0 .8rem; color: var(--muted, #6b6f85); font-size: .9rem; }
  .st-danger { color: #e5484d; }
  .st-btn-danger { width: 100%; padding: .8rem; border-radius: 14px; background: #e5484d; color: #fff; border: 0; font-weight: 600; cursor: pointer; }
  .st-item { padding: .8rem 1rem; margin-bottom: .6rem; }
  .st-item small { color: var(--muted, #6b6f85); }
  .st-ok { color: #16a34a; margin-bottom: 1rem; }
  .st-guide li { margin-bottom: .7rem; line-height: 1.5; }

  .st-logout { display: flex; align-items: center; gap: .75rem; width: 100%; margin-top: .6rem; padding: .75rem .9rem;
    border-radius: 12px; font-weight: 600; cursor: pointer; font-size: 1rem; font-family: inherit;
    color: var(--danger); background: rgb(248 113 113 / 0.14); border: 1px solid rgb(248 113 113 / 0.3); transition: background .2s; }
  .st-logout svg { width: 20px; height: 20px; flex: none; }
  .st-logout:hover { background: #ffe3e4; }

  .lg-overlay { position: fixed; inset: 0; z-index: 300; display: grid; place-items: center; padding: 1rem;
    background: rgb(20 20 43 / .35); backdrop-filter: blur(4px);
    opacity: 0; visibility: hidden; transition: opacity .25s, visibility .25s; }
  .lg-overlay.show { opacity: 1; visibility: visible; }
  .lg-box { width: 100%; max-width: 380px; padding: 1.6rem; text-align: center;
    transform: translateY(16px) scale(.96); transition: transform .3s cubic-bezier(.2,.8,.2,1); }
  .lg-overlay.show .lg-box { transform: none; }
  .lg-box h2 { margin: 0 0 .5rem; font-size: 1.25rem; }
  .lg-box p { margin: 0 0 1.3rem; color: var(--muted, #6b6f85); font-size: .92rem; }
  .lg-actions { display: flex; gap: .7rem; }
  .lg-actions button { flex: 1; padding: .75rem; border-radius: 14px; font-weight: 600; cursor: pointer; font-family: inherit; }
  .lg-back { background: var(--card-solid); color: var(--text); border: 1px solid var(--line); }
  .lg-confirm { background: #e5484d; color: #fff; border: 0; }

.st-burger, .st-dr, .st-bg { display: none; }

@media (max-width: 760px) {
  .st { grid-template-columns: 1fr; padding-top: 3.5rem; }
  .st-side { display: none !important; }

  .st-burger { display: flex !important; align-items: center; justify-content: center; position: fixed;
    top: calc(1rem + env(safe-area-inset-top)); right: 1rem; z-index: 120; width: 46px; height: 46px; padding: 0;
    border-radius: 999px; cursor: pointer; background: #14142b; color: #fff; border: 0; box-shadow: 0 6px 16px rgb(0 0 0 / .25); }
  .st-burger svg { width: 22px; height: 22px; }

  .st-bg { display: block !important; position: fixed; inset: 0; z-index: 200; background: rgb(20 20 43 / .4);
    opacity: 0; visibility: hidden; transition: opacity .25s, visibility .25s; }
  .st-dr { display: block !important; position: fixed; top: 0; right: 0; bottom: 0; z-index: 210; width: min(82vw, 340px);
    padding: 1.2rem; overflow-y: auto; background: var(--card-solid); box-shadow: -10px 0 30px rgb(0 0 0 / .45);
    transform: translateX(100%); transition: transform .35s cubic-bezier(.2,.8,.2,1); }
  .st-dr-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; }
  .st-dr-head button { background: none; border: 0; font-size: 1.3rem; cursor: pointer; }
  .st-dr-item { display: flex; justify-content: space-between; align-items: center; padding: .9rem .6rem;
    border-radius: 12px; color: #14142b; text-decoration: none; font-weight: 600; }
  .st-dr-item span { display: flex; align-items: center; gap: .75rem; }
  .st-dr-item svg { width: 20px; height: 20px; }
  .st-dr-item i { font-style: normal; color: #a0a4ba; font-size: 1.4rem; }
  .st-dr-item.on { background: var(--accent-soft); color: var(--accent); }
  .st-dr-line { height: 1px; background: #e8eaf3; margin: .8rem 0; }

  body.menu-open .st-dr { transform: none; }
  body.menu-open .st-bg { opacity: 1; visibility: visible; }
}
</style>

<div class="st">
    <button type="button" class="st-burger" id="openMenu" aria-label="Menu">
  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
</button>

<div class="st-bg" id="drawerBg"></div>
<aside class="st-dr" id="drawer">
  <div class="st-dr-head"><strong>Pengaturan</strong><button type="button" id="closeMenu" aria-label="Tutup">✕</button></div>
  @foreach ($menu as $key => [$label, $icon])
    <a href="{{ route('pengaturan', ['tab' => $key]) }}" class="st-dr-item {{ $tab === $key ? 'on' : '' }}">
      <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icon }}"/></svg>{{ $label }}</span><i>›</i>
    </a>
  @endforeach
  <div class="st-dr-line"></div>
  <button type="button" class="st-logout" data-open-logout>Keluar</button>
</aside>
  <aside class="glass st-side">
    @foreach ($menu as $key => [$label, $icon])
      <a href="{{ route('pengaturan', ['tab' => $key]) }}" class="{{ $tab === $key ? 'on' : '' }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icon }}"/></svg>
        {{ $label }}
      </a>
    @endforeach
    <button type="button" class="st-logout" id="openLogout">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>
      Keluar
    </button>
  </aside>

  <section class="glass st-main">
    @if (session('status')) <div class="st-ok">{{ session('status') }}</div> @endif

    @if ($tab === 'info')
      <h1>Informasi pribadi</h1>
      <form method="POST" action="{{ route('pengaturan.info') }}">
        @csrf
        <div class="field"><label>Nama</label>
          <input class="input" name="name" value="{{ old('name', $u->name) }}" required>
          @error('name') <div class="error">{{ $message }}</div> @enderror</div>
        <div class="field"><label>Username</label>
          <input class="input" name="username" value="{{ old('username', $u->username) }}" required>
          @error('username') <div class="error">{{ $message }}</div> @enderror</div>
        <div class="field"><label>No. HP</label>
          <input class="input" type="tel" name="no_hp" value="{{ old('no_hp', $u->no_hp) }}" required>
          @error('no_hp') <div class="error">{{ $message }}</div> @enderror</div>
        <div class="field"><label>Email (tidak bisa diubah)</label>
          <input class="input" value="{{ $u->email }}" disabled></div>
        <button class="btn" type="submit">Simpan</button>
      </form>

    @elseif ($tab === 'keamanan')
      <h1>Keamanan</h1>
      <div class="st-sec">
        <h3>Ganti sandi</h3>
        <form method="POST" action="{{ route('pengaturan.sandi') }}">
          @csrf
          <div class="field"><label>Sandi lama</label>
            <input class="input" type="password" name="current_password" required>
            @error('current_password', 'updatePassword') <div class="error">{{ $message }}</div> @enderror</div>
          <div class="field"><label>Sandi baru</label>
            <input class="input" type="password" name="password" required>
            @error('password', 'updatePassword') <div class="error">{{ $message }}</div> @enderror</div>
          <div class="field"><label>Konfirmasi sandi baru</label>
            <input class="input" type="password" name="password_confirmation" required></div>
          <button class="btn" type="submit">Ganti sandi</button>
        </form>
      </div>
      <div class="st-sec">
        <h3 class="st-danger">Hapus akun</h3>
        <p>Akun dan datamu dihapus permanen dan tidak bisa dikembalikan. Masukkan sandi untuk konfirmasi.</p>
        <form method="POST" action="{{ route('pengaturan.hapus') }}" id="deleteAccountForm">
          @csrf @method('DELETE')
          <div class="field">
            <input class="input" type="password" name="password" placeholder="Sandi kamu" required>
            @error('password', 'deleteAccount') <div class="error">{{ $message }}</div> @enderror</div>
          <button class="st-btn-danger" type="button" id="openDeleteAccount">Hapus akun</button>
        </form>
      </div>

    @elseif ($tab === 'laporan')
      @php
        $hilangPosts = \App\Models\Post::where('user_id', $u->id)->where('jenis', 'kehilangan')->latest()->get();
        $ditemukanPosts = \App\Models\Post::where('user_id', $u->id)->where('jenis', 'ditemukan')->latest()->get();
      @endphp
      <h1>Laporan</h1>
      <div class="st-sec">
        <h3>Kehilangan ({{ $hilangPosts->count() }})</h3>
        @forelse ($hilangPosts as $p)
          <div class="glass st-item" style="display:flex; justify-content:space-between; align-items:center; gap:.75rem;">
            <div>
              <b>{{ $p->judul ?: $p->deskripsi }}</b>
              @if ($p->judul)<div style="font-size:.86rem; color:var(--text); margin-top:.15rem;">{{ $p->deskripsi }}</div>@endif
              <small>
                @if ($p->lokasi_nama)<span style="display:inline-flex; align-items:center; gap:.25rem; vertical-align:middle;"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>{{ $p->lokasi_nama }}</span> · @endif
                @if ($p->latitude && $p->longitude)<a href="https://maps.google.com/?q={{ $p->latitude }},{{ $p->longitude }}" target="_blank" rel="noopener" style="color:var(--accent); font-weight:600;">Lihat Maps</a> · @endif
                {{ $p->created_at->locale('id')->diffForHumans() }}
              </small>
            </div>
            <form method="POST" action="{{ route('posting.destroy', $p) }}" class="js-delete-post-form">
              @csrf @method('DELETE')
              <button type="button" class="js-open-delete-post" style="background:none; border:0; color:var(--danger); cursor:pointer; font-size:.82rem; font-weight:600;">Hapus</button>
            </form>
          </div>
        @empty <p>Belum ada laporan kehilangan.</p> @endforelse
      </div>
      <div class="st-sec">
        <h3>Ditemukan ({{ $ditemukanPosts->count() }})</h3>
        @forelse ($ditemukanPosts as $p)
          <div class="glass st-item" style="display:flex; justify-content:space-between; align-items:center; gap:.75rem;">
            <div>
              <b>{{ $p->judul ?: $p->deskripsi }}</b>
              @if ($p->judul)<div style="font-size:.86rem; color:var(--text); margin-top:.15rem;">{{ $p->deskripsi }}</div>@endif
              <small>
                @if ($p->lokasi_nama)<span style="display:inline-flex; align-items:center; gap:.25rem; vertical-align:middle;"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>{{ $p->lokasi_nama }}</span> · @endif
                @if ($p->latitude && $p->longitude)<a href="https://maps.google.com/?q={{ $p->latitude }},{{ $p->longitude }}" target="_blank" rel="noopener" style="color:var(--accent); font-weight:600;">Lihat Maps</a> · @endif
                {{ $p->created_at->locale('id')->diffForHumans() }}
              </small>
            </div>
            <form method="POST" action="{{ route('posting.destroy', $p) }}" class="js-delete-post-form">
              @csrf @method('DELETE')
              <button type="button" class="js-open-delete-post" style="background:none; border:0; color:var(--danger); cursor:pointer; font-size:.82rem; font-weight:600;">Hapus</button>
            </form>
          </div>
        @empty <p>Belum ada laporan penemuan.</p> @endforelse
      </div>

    @else
      <h1>Panduan</h1>
      <ol class="st-guide">
        <li><b>Melaporkan barang hilang:</b> tekan tombol + di navigasi bawah, pilih Kehilangan, isi nama, lokasi, tanggal, dan foto.</li>
        <li><b>Melaporkan barang ditemukan:</b> tekan tombol +, pilih Ditemukan, lalu isi detail barang.</li>
        <li><b>Mencari pengguna:</b> buka ikon pencarian, ketik nama atau username.</li>
        <li><b>Menghubungi pemilik:</b> buka profilnya lalu tekan tombol Chat.</li>
        <li><b>Mengubah profil:</b> tekan Edit profil untuk mengganti foto dan banner.</li>
        <li><b>Keamanan:</b> jangan bagikan kode OTP kepada siapa pun.</li>
      </ol>
    @endif
  </section>
</div>

<form method="POST" action="{{ route('logout') }}" id="logoutForm">@csrf</form>

<div class="lg-overlay" id="logoutModal" aria-hidden="true">
  <div class="lg-box glass" role="dialog" aria-modal="true">
    <h2>Keluar dari akun?</h2>
    <p>Kamu perlu masuk lagi dengan email, password, dan kode OTP.</p>
    <div class="lg-actions">
      <button type="button" class="lg-back" id="cancelLogout">Kembali</button>
      <button type="submit" form="logoutForm" class="lg-confirm">Ya, Keluar</button>
    </div>
  </div>
</div>

<script>
  (function () {
    const modal = document.getElementById('logoutModal');
    const closeM = () => { modal.classList.remove('show'); modal.setAttribute('aria-hidden', 'true'); };
    document.getElementById('openLogout').addEventListener('click', () => { modal.classList.add('show'); modal.setAttribute('aria-hidden', 'false'); });
    document.getElementById('cancelLogout').addEventListener('click', closeM);
    modal.addEventListener('click', (e) => { if (e.target === modal) closeM(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeM(); });
  })();

(() => {
  const closeD = () => document.body.classList.remove('menu-open');
document.getElementById('openMenu')?.addEventListener('click', () => document.body.classList.add('menu-open'));
document.getElementById('closeMenu')?.addEventListener('click', closeD);
document.getElementById('drawerBg').addEventListener('click', closeD);
document.querySelectorAll('[data-open-logout]').forEach(b =>
  b.addEventListener('click', () => { closeD(); modal.classList.add('show'); modal.setAttribute('aria-hidden', 'false'); }));
})();
</script>
<div class="lg-overlay" id="deletePostModal" aria-hidden="true">
  <div class="glass lg-box">
    <h2>Hapus postingan?</h2>
    <p>Postingan yang dihapus tidak dapat dikembalikan.</p>
    <div class="lg-actions">
      <button type="button" class="lg-back" id="cancelDeletePost">Batal</button>
      <button type="button" class="lg-confirm" id="confirmDeletePost">Hapus</button>
    </div>
  </div>
</div>

<script>
(() => {
  const delModal = document.getElementById('deletePostModal');
  let targetDeleteForm = null;
  const openDel = (form) => { targetDeleteForm = form; delModal?.classList.add('show'); delModal?.setAttribute('aria-hidden', 'false'); };
  const closeDel = () => { targetDeleteForm = null; delModal?.classList.remove('show'); delModal?.setAttribute('aria-hidden', 'true'); };
  document.querySelectorAll('.js-open-delete-post').forEach((btn) => btn.addEventListener('click', () => openDel(btn.closest('form'))));
  document.getElementById('cancelDeletePost')?.addEventListener('click', closeDel);
  document.getElementById('confirmDeletePost')?.addEventListener('click', () => targetDeleteForm?.submit());
  delModal?.addEventListener('click', (e) => { if (e.target === delModal) closeDel(); });
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && delModal?.classList.contains('show')) closeDel(); });
})();
</script>
<div class="lg-overlay" id="deleteAccountModal" aria-hidden="true">
  <div class="glass lg-box">
    <h2>Hapus akun?</h2>
    <p>Tindakan ini permanen dan semua data akunmu akan dihapus.</p>
    <div class="lg-actions">
      <button type="button" class="lg-back" id="cancelDeleteAccount">Batal</button>
      <button type="button" class="lg-confirm" id="confirmDeleteAccount">Hapus</button>
    </div>
  </div>
</div>

<script>
(() => {
  const delAccModal = document.getElementById('deleteAccountModal');
  const delAccForm = document.getElementById('deleteAccountForm');
  const openDelAcc = () => {
    if (delAccForm && !delAccForm.reportValidity()) return;
    delAccModal?.classList.add('show');
    delAccModal?.setAttribute('aria-hidden', 'false');
  };
  const closeDelAcc = () => {
    delAccModal?.classList.remove('show');
    delAccModal?.setAttribute('aria-hidden', 'true');
  };
  document.getElementById('openDeleteAccount')?.addEventListener('click', openDelAcc);
  document.getElementById('cancelDeleteAccount')?.addEventListener('click', closeDelAcc);
  document.getElementById('confirmDeleteAccount')?.addEventListener('click', () => delAccForm?.submit());
  delAccModal?.addEventListener('click', (e) => { if (e.target === delAccModal) closeDelAcc(); });
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && delAccModal?.classList.contains('show')) closeDelAcc(); });
})();
</script>
@endsection