@extends('layouts.app')

@section('content')
<style>
  .sv { max-width: 760px; margin: 0 auto; padding-bottom: 5.5rem; }
  .sv-filters { display: flex; gap: .5rem; flex-wrap: wrap; margin-bottom: 1.25rem; }
  .sv-filter {
    padding: .55rem 1rem; border-radius: 999px;
    text-decoration: none; font-size: .86rem; font-weight: 600;
    color: var(--muted); background: var(--card); border: 1px solid var(--line);
    transition: background .2s, color .2s, border-color .2s;
  }
  .sv-filter:hover { color: var(--text); }
  .sv-filter.active {
    background: var(--aurora); color: #fff; border-color: transparent;
    box-shadow: 0 4px 12px rgb(2 132 199 / 0.22);
  }
  .sv-grid { display: grid; gap: 1rem; }
  .sv-card {
    border-radius: 20px; overflow: visible;
    background: var(--card-solid); border: 1px solid var(--line);
    box-shadow: var(--shadow);
  }
  .sv-card-head {
    display: flex; align-items: center; justify-content: space-between; gap: .75rem;
    padding: .9rem 1.1rem;
  }
  .sv-user {
    display: flex; align-items: center; gap: .7rem;
    text-decoration: none; color: var(--text); min-width: 0;
  }
  .sv-avatar {
    width: 38px; height: 38px; border-radius: 50%; flex: none;
    display: grid; place-items: center; font-weight: 700; color: #fff;
    background: var(--aurora);
  }
  .sv-menu { position: relative; margin-left: auto; }
  .sv-menu-btn {
    background: none; border: 0; cursor: pointer; padding: .4rem;
    border-radius: 50%; display: flex; align-items: center; justify-content: center;
  }
  .sv-menu-btn:hover { background: rgb(0 0 0 / 0.06); }
  .sv-dropdown {
    position: absolute; top: calc(100% + 4px); right: 0;
    background: var(--card); backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px);
    border: 1px solid var(--line); border-radius: 14px; box-shadow: var(--glass-shadow);
    padding: .4rem; min-width: 190px; z-index: 100;
    opacity: 0; visibility: hidden; pointer-events: none;
    transform: translateY(-6px) scale(.96); transform-origin: top right;
    transition: opacity .2s ease, transform .2s cubic-bezier(.16, 1, .3, 1), visibility .2s ease;
  }
  .sv-dropdown.show { opacity: 1; visibility: visible; pointer-events: auto; transform: none; }
  .sv-dropdown-item {
    display: flex; align-items: center; gap: .5rem; width: 100%;
    padding: .55rem .85rem; border: 0; border-radius: 8px; background: transparent;
    color: var(--text); font-size: .88rem; cursor: pointer; text-align: left;
    white-space: nowrap;
  }
  .sv-dropdown-item:hover { background: var(--accent-soft); }
  .sv-dropdown-item.danger { color: var(--danger); }
  .sv-dropdown-item.danger:hover { background: rgb(220 38 38 / 0.1); }

  .sv-photo { width: 100%; max-height: 360px; object-fit: cover; display: block; background: #f1f5f9; }
  .sv-body { padding: .95rem 1.1rem 1.1rem; }
  .sv-badge-row { display: flex; align-items: center; justify-content: space-between; gap: .5rem; margin-bottom: .35rem; }
  .hm-badge.kehilangan { background: rgb(220 38 38 / 0.1); color: #dc2626; font-weight: 600; }
  .hm-badge.ditemukan { background: rgb(16 185 129 / 0.12); color: #059669; font-weight: 600; }
  .sv-icon-btn {
    display: inline-flex; align-items: center; gap: .35rem;
    background: none; border: 0; color: var(--muted); font-size: .82rem; font-weight: 600;
    padding: .2rem .45rem; border-radius: 8px; cursor: pointer;
  }
  .sv-icon-btn:hover { color: var(--accent); background: var(--accent-soft); }
  .sv-title { margin: .35rem 0 .25rem; font-size: 1.05rem; font-weight: 700; color: var(--text); }
  .sv-desc { margin: 0 0 .6rem; color: var(--text); font-size: .94rem; line-height: 1.5; }
  .sv-meta { display: flex; flex-wrap: wrap; gap: .45rem .85rem; font-size: .8rem; color: var(--muted); align-items: center; }
  .sv-empty { padding: 2.5rem 1.5rem; text-align: center; color: var(--muted); border-radius: 20px; }

  .sv-modal-overlay {
    position: fixed; inset: 0; z-index: 260; display: grid; place-items: center; padding: 1rem;
    background: rgb(15 23 42 / 0.65); backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px);
    opacity: 0; visibility: hidden; transition: opacity .22s ease, visibility .22s ease;
  }
  .sv-modal-overlay.show { opacity: 1; visibility: visible; }
  .sv-modal {
    width: min(94vw, 980px); height: min(86vh, 660px);
    background: var(--card-solid); border-radius: 20px; overflow: hidden;
    display: flex; box-shadow: 0 24px 60px rgb(0 0 0 / 0.35);
  }
  .sv-modal-left {
    flex: 1.15; min-width: 0; background: #0f172a;
    display: flex; align-items: center; justify-content: center;
  }
  .sv-modal-left img { width: 100%; height: 100%; object-fit: contain; }
  .sv-modal-right {
    flex: 1; min-width: 0; display: flex; flex-direction: column;
    background: var(--card-solid); border-left: 1px solid var(--line);
  }
  .sv-modal-head {
    display: flex; align-items: center; gap: .65rem; padding: .85rem 1rem;
    border-bottom: 1px solid var(--line);
  }
  .sv-modal-list { flex: 1; min-height: 0; overflow-y: auto; padding: .85rem 1rem; }
  .sv-modal-form {
    display: flex; align-items: center; gap: .55rem; padding: .75rem 1rem;
    border-top: 1px solid var(--line);
  }
  @media (max-width: 768px) {
    .sv-modal { flex-direction: column; height: 90vh; }
    .sv-modal-left { flex: none; height: 220px; }
  }
</style>

<div class="sv">
  <div class="sv-filters">
    <a href="{{ route('tersimpan.index') }}" class="sv-filter {{ $jenis === 'semua' ? 'active' : '' }}">Semua</a>
    <a href="{{ route('tersimpan.index', ['jenis' => 'kehilangan']) }}" class="sv-filter {{ $jenis === 'kehilangan' ? 'active' : '' }}">Barang Hilang</a>
    <a href="{{ route('tersimpan.index', ['jenis' => 'ditemukan']) }}" class="sv-filter {{ $jenis === 'ditemukan' ? 'active' : '' }}">Barang Temuan</a>
  </div>

  <div class="sv-grid">
    @forelse ($posts as $p)
      @php
        $imgPath = $p->images->first()?->path ?? $p->foto;
        $rStats = \Illuminate\Support\Facades\DB::table('post_ratings')->where('post_id', $p->id)->selectRaw('AVG(rating) as avg_rating, COUNT(*) as total')->first();
        $rAvg = number_format((float) ($rStats->avg_rating ?? 0), 1);
        $rCount = (int) ($rStats->total ?? 0);
        $myRating = $p->user_id !== auth()->id()
          ? (int) (\Illuminate\Support\Facades\DB::table('post_ratings')->where('post_id', $p->id)->where('user_id', auth()->id())->value('rating') ?? 0)
          : 0;
      @endphp
      <article class="sv-card" id="saved-card-{{ $p->id }}">
        <div class="sv-card-head">
          <a href="{{ $p->user_id === auth()->id() ? route('profil') : route('profil.publik', [$p->user->username, 'from' => 'tersimpan']) }}" class="sv-user">
            <div class="sv-avatar" @if($p->user->avatar) style="background:url('{{ asset('storage/'.$p->user->avatar) }}') center/cover" @endif>
              @unless($p->user->avatar) {{ strtoupper(mb_substr($p->user->name, 0, 1)) }} @endunless
            </div>
            <div style="min-width:0; line-height:1.25;">
              <div style="font-weight:600; font-size:.92rem; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $p->user->name }}</div>
              <div style="font-size:.78rem; color:var(--muted);">{{ '@'.$p->user->username }}@if($p->user_id === auth()->id()) <span style="font-weight:300; opacity:.75;">(Me)</span>@endif · {{ $p->created_at->locale('id')->diffForHumans() }}</div>
            </div>
          </a>

          <div class="sv-menu">
            <button type="button" class="sv-menu-btn js-sv-menu-btn" aria-label="Menu">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="var(--muted)"><circle cx="12" cy="6" r="2"/><circle cx="12" cy="12" r="2"/><circle cx="12" cy="18" r="2"/></svg>
            </button>
            <div class="sv-dropdown">
              @if ($p->user_id === auth()->id())
                <button type="button" class="sv-dropdown-item danger js-unsave-post" data-post-id="{{ $p->id }}"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex:none;"><path d="M3 6h18M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>Hapus dari tersimpan</button>
              @else
                <button type="button" class="sv-dropdown-item" onclick="fetch('/reports',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}','Accept':'application/json'},body:JSON.stringify({target_type:'post',target_id:{{ $p->id }},reason:'Dilaporkan dari postingan tersimpan'})}).then(()=>alert('Aduan berhasil dikirim ke admin.'))"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex:none;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>Laporkan postingan</button>
                <button type="button" class="sv-dropdown-item" onclick="window.location.href='{{ route('profil.publik', [$p->user->username, 'from' => 'tersimpan']) }}'"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex:none;"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>Lihat profil</button>
                <button type="button" class="sv-dropdown-item" onclick="window.location.href='{{ route('chat.show', $p->user->username) }}'"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#0d9488" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex:none;"><path d="M4 5h14a3 3 0 0 1 3 3v8a3 3 0 0 1-3 3H9a3 3 0 0 1-3-3V8.5L3.5 6A.7.7 0 0 1 4 5z"/><path d="M10 10h7"/><path d="M10 14h5"/></svg>Chat pribadi</button>
              @endif
            </div>
          </div>
        </div>

        @if ($imgPath)
          <img class="sv-photo" src="{{ asset('storage/'.$imgPath) }}" alt="Foto barang">
        @endif

        <div class="sv-body">
          <div class="sv-badge-row">
            <span class="hm-badge {{ $p->jenis }}" style="font-size:.75rem; padding:.2rem .5rem; border-radius:6px; display:inline-block;">
              {{ $p->jenis === 'ditemukan' ? 'Barang Temuan' : 'Barang Hilang' }}
            </span>
            <div style="display:flex; align-items:center; gap:.25rem;">
              <button type="button" class="sv-icon-btn js-sv-open-comments"
                data-post-id="{{ $p->id }}"
                data-user-id="{{ $p->user_id }}"
                data-jenis="{{ $p->jenis }}"
                data-img="{{ $imgPath ? asset('storage/'.$imgPath) : '' }}"
                data-name="{{ $p->user->name }}"
                data-username="{{ $p->user->username }}"
                title="Komentar">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/></svg>
                <span>{{ $p->comments()->count() }}</span>
              </button>
              <button type="button" class="sv-icon-btn js-unsave-post" data-post-id="{{ $p->id }}" title="Hapus dari tersimpan" style="color:var(--accent);">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 4h12v16l-6-4-6 4V4z"/></svg>
              </button>
            </div>
          </div>

          @if ($p->judul)<h3 class="sv-title">{{ $p->judul }}</h3>@endif
          <p class="sv-desc">{{ $p->deskripsi }}</p>
          <div class="sv-meta">
            @if ($p->lokasi_nama)<span style="display:inline-flex; align-items:center; gap:.3rem;"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>{{ $p->lokasi_nama }}</span>@endif
            @if ($p->latitude && $p->longitude)
              <button type="button" class="js-view-map" data-lat="{{ $p->latitude }}" data-lng="{{ $p->longitude }}" data-label="{{ $p->lokasi_nama ?: $p->judul }}" style="background:none; border:0; padding:0; color:var(--accent); font-weight:600; cursor:pointer; font-size:inherit;">Lihat Peta</button>
            @endif
            <div class="hm-rating" data-post-id="{{ $p->id }}" style="margin-left:auto; display:inline-flex; align-items:center; gap:.3rem;">
              <div style="display:inline-flex; align-items:center; gap:1px;">
                @for ($s = 1; $s <= 5; $s++)
                  @if ($p->user_id !== auth()->id())
                    <button type="button" class="js-rate-star" data-post-id="{{ $p->id }}" data-star="{{ $s }}" title="Beri rating {{ $s }}" style="background:none; border:0; padding:0 1px; cursor:pointer; font-size:.95rem; line-height:1; color:{{ $s <= $myRating ? '#f59e0b' : '#cbd5e1' }};">★</button>
                  @else
                    <span style="font-size:.95rem; line-height:1; color:{{ $s <= round((float)$rAvg) ? '#f59e0b' : '#cbd5e1' }};">★</span>
                  @endif
                @endfor
              </div>
              <span class="js-rating-text" style="font-size:.78rem; font-weight:600; color:var(--text);">{{ $rAvg }} <span style="font-weight:400; color:var(--muted);">({{ $rCount }})</span></span>
            </div>
          </div>
        </div>
      </article>
    @empty
      <div class="glass sv-empty">Belum ada postingan yang disimpan.</div>
    @endforelse
  </div>
</div>

<div class="sv-modal-overlay" id="svCommentOverlay" aria-hidden="true">
  <div class="sv-modal" role="dialog" aria-modal="true">
    <div class="sv-modal-left">
      <img id="svModalImg" src="" alt="Foto postingan">
    </div>
    <div class="sv-modal-right">
      <div class="sv-modal-head">
        <div style="flex:1; min-width:0;">
          <div id="svModalName" style="font-weight:700; font-size:.92rem;"></div>
          <div id="svModalUsername" style="font-size:.78rem; color:var(--muted);"></div>
        </div>
        <span class="hm-badge" id="svModalBadge" style="font-size:.72rem; padding:.2rem .5rem; border-radius:6px;"></span>
        <button type="button" id="svModalClose" aria-label="Tutup" style="background:none; border:0; font-size:1.2rem; color:var(--muted); cursor:pointer;">✕</button>
      </div>
      <div class="sv-modal-list" id="svModalList"></div>
      <div id="svReplyBanner" style="display:none; padding:.45rem 1rem; font-size:.8rem; color:var(--muted); background:var(--accent-soft); border-top:1px solid var(--line); align-items:center; justify-content:space-between;">
        <span>Membalas <b id="svReplyToName" style="color:var(--accent);"></b></span>
        <button type="button" id="svCancelReply" style="background:none; border:0; color:var(--muted); cursor:pointer; font-size:.9rem;">✕</button>
      </div>
      <form class="sv-modal-form" id="svModalForm">
        @php $me = auth()->user(); @endphp
        <div class="sv-avatar" style="width:32px; height:32px; font-size:.8rem; flex:none; pointer-events:none; user-select:none; @if($me->avatar) background:url('{{ asset('storage/'.$me->avatar) }}') center/cover; @endif">
          @unless($me->avatar) {{ strtoupper(mb_substr($me->name, 0, 1)) }} @endunless
        </div>
        <input type="text" id="svModalInput" placeholder="Tambahkan komentar..." required style="flex:1; padding:.6rem 1rem; border-radius:999px; border:1px solid var(--line); background:var(--card-solid); color:var(--text); font-size:.9rem; outline:none;">
        <button type="submit" aria-label="Kirim" style="width:38px; height:38px; border-radius:50%; flex:none; display:grid; place-items:center; background:var(--aurora); color:#fff; border:0; cursor:pointer;">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/></svg>
        </button>
      </form>
    </div>
  </div>
</div>

<script>
  document.querySelectorAll('.js-sv-menu-btn').forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.stopPropagation();
      const dd = btn.nextElementSibling;
      document.querySelectorAll('.sv-dropdown.show').forEach(d => { if (d !== dd) d.classList.remove('show'); });
      dd?.classList.toggle('show');
    });
  });
  document.addEventListener('click', (e) => {
    if (!e.target.closest('.sv-menu')) {
      document.querySelectorAll('.sv-dropdown.show').forEach(d => d.classList.remove('show'));
    }
  });

  document.querySelectorAll('.js-rate-star').forEach(btn => {
    btn.addEventListener('click', async () => {
      const postId = btn.dataset.postId;
      const rating = Number(btn.dataset.star);
      const res = await fetch(`/posting/${postId}/rating`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
        body: JSON.stringify({ rating })
      });
      if (!res.ok) return;
      const data = await res.json();
      const wrap = btn.closest('.hm-rating');
      wrap?.querySelectorAll('.js-rate-star').forEach(starBtn => {
        starBtn.style.color = Number(starBtn.dataset.star) <= data.user_rating ? '#f59e0b' : '#cbd5e1';
      });
      const txt = wrap?.querySelector('.js-rating-text');
      if (txt) txt.innerHTML = `${data.avg} <span style="font-weight:400; color:var(--muted);">(${data.count})</span>`;
    });
  });

  document.querySelectorAll('.js-unsave-post').forEach((btn) => {
    btn.addEventListener('click', async () => {
      const id = btn.dataset.postId;
      const res = await fetch(`/tersimpan/${id}`, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
      });
      if (res.ok) document.getElementById(`saved-card-${id}`)?.remove();
    });
  });

  const svOverlay = document.getElementById('svCommentOverlay');
  const svList = document.getElementById('svModalList');
  let activeSvPostId = null;
  let activeSvPostOwnerId = null;
  let svReplyParentId = null;
  let svCommentsData = [];
  const svAuthId = {{ auth()->id() ?? 0 }};

  const svTimeAgo = (d) => {
    const s = Math.floor((new Date() - new Date(d)) / 1000);
    if (s < 60) return 'baru saja';
    const m = Math.floor(s / 60);
    if (m < 60) return `${m} menit lalu`;
    const h = Math.floor(m / 60);
    if (h < 24) return `${h} jam lalu`;
    return `${Math.floor(h / 24)} hari lalu`;
  };

  const renderSvComment = (c, isReply = false, repliesCount = 0) => {
    const name = c.user?.name || 'User';
    const un = c.user?.username || 'user';
    const isMe = c.user?.id === svAuthId;
    const isCreator = String(c.user?.id) === String(activeSvPostOwnerId);
    const ava = c.user?.avatar
      ? `<img src="/storage/${c.user.avatar}" style="width:30px;height:30px;border-radius:50%;object-fit:cover;flex:none;">`
      : `<div style="width:30px;height:30px;border-radius:50%;background:var(--aurora);color:#fff;display:grid;place-items:center;font-weight:700;font-size:.78rem;flex:none;">${name.charAt(0).toUpperCase()}</div>`;
    const meTag = isMe ? ' <span style="font-weight:300; opacity:.75;">(Me)</span>' : '';
    const creatorTag = isCreator ? ' <span style="font-weight:300; opacity:.75;">(Creator)</span>' : '';
    const pinTag = c.is_pinned ? '<span style="font-size:.7rem; font-weight:600; color:var(--accent); background:var(--accent-soft); padding:1px 6px; border-radius:999px; margin-left:6px;">Disematkan</span>' : '';
    const replyTag = c.reply_to ? ` <span style="font-weight:400; color:var(--muted);">&gt; @${c.reply_to}</span>` : '';
    return `
      <div style="margin-bottom:.85rem; ${isReply ? 'margin-left:2.25rem; padding-left:.75rem; border-left:2px solid var(--line);' : ''}">
        <div style="display:flex; align-items:center; gap:.55rem; margin-bottom:.3rem;">
          ${ava}
          <div style="flex:1; min-width:0; font-size:.85rem; font-weight:600;">
            ${isMe ? `@${un}${meTag}${creatorTag}${replyTag}${pinTag}` : `<a href="/u/${un}?from=tersimpan" style="text-decoration:none; color:inherit;">@${un}${creatorTag}${replyTag}${pinTag}</a>`}
          </div>
          <span style="font-size:.75rem; color:var(--muted); white-space:nowrap;">${svTimeAgo(c.created_at)}</span>
          <div class="sv-menu" style="margin-left:0;">
            <button type="button" class="sv-menu-btn js-sv-comment-menu-btn" style="padding:6px; width:32px; height:32px;" aria-label="Menu komentar">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="var(--muted)"><circle cx="12" cy="6" r="2"/><circle cx="12" cy="12" r="2"/><circle cx="12" cy="18" r="2"/></svg>
            </button>
            <div class="sv-dropdown">
              ${isMe
                ? `<button type="button" class="sv-dropdown-item js-sv-comment-edit"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex:none;"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>Edit pesan</button>
                   <button type="button" class="sv-dropdown-item danger js-sv-comment-delete" data-id="${c.id}"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex:none;"><path d="M3 6h18M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>Hapus pesan</button>`
                : `<button type="button" class="sv-dropdown-item js-sv-comment-report"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex:none;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>Laporkan pesan</button>`
              }
            </div>
          </div>
        </div>
        <div style="background:var(--card); padding:.5rem .75rem; border-radius:12px; font-size:.86rem; line-height:1.45; color:var(--text); margin-bottom:.3rem;">${(c.content || '').replace(/</g,'&lt;')}</div>
        <div style="display:flex; align-items:center; gap:.5rem; font-size:.78rem; color:var(--muted);">
          <button type="button" class="js-sv-vote" data-id="${c.id}" data-type="like" style="background:none; border:0; color:${c.user_vote === 'like' ? 'var(--accent)' : 'var(--muted)'}; cursor:pointer; display:inline-flex; align-items:center; gap:3px; padding:2px 4px;"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 10v12"/><path d="M15 5.88 14 10h5.83a2 2 0 0 1 1.92 2.56l-2.33 8A2 2 0 0 1 17.5 22H4a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2h2.76a2 2 0 0 0 1.79-1.11L12 2a3.13 3.13 0 0 1 3 3.88Z"/></svg>${c.likes || 0}</button>
          <button type="button" class="js-sv-vote" data-id="${c.id}" data-type="dislike" style="background:none; border:0; color:${c.user_vote === 'dislike' ? 'var(--danger)' : 'var(--muted)'}; cursor:pointer; display:inline-flex; align-items:center; gap:3px; padding:2px 4px;"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 14V2"/><path d="M9 18.12 10 14H4.17a2 2 0 0 1-1.92-2.56l2.33-8A2 2 0 0 1 6.5 2H20a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2h-2.76a2 2 0 0 0-1.79 1.11L12 22a3.13 3.13 0 0 1-3-3.88Z"/></svg>${c.dislikes || 0}</button>
          <button type="button" class="js-sv-reply" data-id="${c.id}" data-username="${un}" style="background:none; border:0; color:var(--muted); font-weight:600; cursor:pointer; padding:2px 6px;">Balas</button>
          ${!isReply && repliesCount > 0 ? `<button type="button" class="js-sv-toggle-replies" data-target="sv-replies-${c.id}" data-count="${repliesCount}" style="background:none; border:0; color:var(--accent); font-weight:600; cursor:pointer; padding:2px 6px;">Balasan (${repliesCount})</button>` : ''}
        </div>
      </div>
    `;
  };

  const renderSvComments = () => {
    const top = svCommentsData.filter(c => !c.parent_id).sort((a, b) => {
      if (Boolean(a.is_pinned) !== Boolean(b.is_pinned)) return a.is_pinned ? -1 : 1;
      return ((b.likes || 0) - (b.dislikes || 0)) - ((a.likes || 0) - (a.dislikes || 0));
    });
    if (!top.length) {
      svList.innerHTML = '<div style="text-align:center; padding:1.5rem; color:var(--muted);">Belum ada komentar di postingan ini</div>';
      return;
    }
    const byId = new Map(svCommentsData.map(c => [String(c.id), c]));
    const getRootId = (c) => {
      let cur = c; const seen = new Set();
      while (cur.parent_id && byId.has(String(cur.parent_id)) && !seen.has(String(cur.id))) { seen.add(String(cur.id)); cur = byId.get(String(cur.parent_id)); }
      return String(cur.id);
    };
    const repliesMap = new Map();
    svCommentsData.filter(c => c.parent_id).forEach(r => {
      const rid = getRootId(r);
      if (!repliesMap.has(rid)) repliesMap.set(rid, []);
      repliesMap.get(rid).push(r);
    });
    svList.innerHTML = top.map(c => {
      const list = (repliesMap.get(String(c.id)) || []).sort((a, b) => new Date(a.created_at) - new Date(b.created_at));
      const box = list.length ? `<div id="sv-replies-${c.id}" style="display:none;">${list.map(r => renderSvComment(r, true, 0)).join('')}</div>` : '';
      return renderSvComment(c, false, list.length) + box;
    }).join('');

    svList.querySelectorAll('.js-sv-comment-menu-btn').forEach(b => b.addEventListener('click', (e) => {
      e.stopPropagation();
      const dd = b.nextElementSibling;
      document.querySelectorAll('.sv-dropdown.show').forEach(d => { if (d !== dd) d.classList.remove('show'); });
      dd?.classList.toggle('show');
    }));
    svList.querySelectorAll('.js-sv-comment-edit').forEach(b => b.addEventListener('click', () => {
      alert('Edit pesan (fitur akan segera hadir)');
    }));
    svList.querySelectorAll('.js-sv-comment-report').forEach(b => b.addEventListener('click', () => {
      const cid = b.closest('[data-id]')?.dataset?.id || activeSvPostId;
      fetch('/reports', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
        body: JSON.stringify({ target_type: 'comment', target_id: Number(cid), reason: 'Komentar dilaporkan dari postingan tersimpan' })
      }).then(() => alert('Aduan berhasil dikirim ke admin.'));
    }));
    svList.querySelectorAll('.js-sv-comment-delete').forEach(b => b.addEventListener('click', async () => {
      const res = await fetch(`/comments/${b.dataset.id}`, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
      });
      if (res.ok) loadSvComments(activeSvPostId);
    }));

    svList.querySelectorAll('.js-sv-toggle-replies').forEach(b => b.addEventListener('click', () => {
      const box = document.getElementById(b.dataset.target);
      if (!box) return;
      const hidden = box.style.display === 'none';
      box.style.display = hidden ? 'block' : 'none';
      b.textContent = hidden ? 'Sembunyikan' : `Balasan (${b.dataset.count})`;
    }));
    svList.querySelectorAll('.js-sv-reply').forEach(b => b.addEventListener('click', () => {
      svReplyParentId = b.dataset.id;
      document.getElementById('svReplyToName').textContent = '@' + b.dataset.username;
      document.getElementById('svReplyBanner').style.display = 'flex';
      document.getElementById('svModalInput')?.focus();
    }));
    svList.querySelectorAll('.js-sv-vote').forEach(b => b.addEventListener('click', async () => {
      const res = await fetch(`/comments/${b.dataset.id}/vote`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
        body: JSON.stringify({ type: b.dataset.type })
      });
      if (!res.ok) return;
      const d = await res.json();
      const c = svCommentsData.find(x => x.id == b.dataset.id);
      if (c) { c.likes = d.likes; c.dislikes = d.dislikes; c.user_vote = d.user_vote; renderSvComments(); }
    }));
  };

  const loadSvComments = async (postId) => {
    svList.innerHTML = '<div style="text-align:center; padding:1.5rem; color:var(--muted);">Memuat komentar...</div>';
    const res = await fetch(`/api/posts/${postId}/comments`, { headers: { 'Accept': 'application/json' } });
    const data = await res.json();
    svCommentsData = Array.isArray(data.comments) ? data.comments : [];
    renderSvComments();
  };

  document.querySelectorAll('.js-sv-open-comments').forEach(btn => {
    btn.addEventListener('click', () => {
      activeSvPostId = btn.dataset.postId;
      activeSvPostOwnerId = btn.dataset.userId;
      svReplyParentId = null;
      document.getElementById('svReplyBanner').style.display = 'none';
      document.getElementById('svModalImg').src = btn.dataset.img || '';
      document.getElementById('svModalName').textContent = btn.dataset.name || '';
      document.getElementById('svModalUsername').textContent = '@' + (btn.dataset.username || '');
      const badge = document.getElementById('svModalBadge');
      badge.textContent = btn.dataset.jenis === 'ditemukan' ? 'Barang Temuan' : 'Barang Hilang';
      badge.className = `hm-badge ${btn.dataset.jenis}`;
      svOverlay.classList.add('show');
      svOverlay.setAttribute('aria-hidden', 'false');
      document.documentElement.style.overflow = 'hidden';
      document.body.style.overflow = 'hidden';
      loadSvComments(activeSvPostId);
    });
  });

  document.getElementById('svCancelReply')?.addEventListener('click', () => {
    svReplyParentId = null;
    document.getElementById('svReplyBanner').style.display = 'none';
  });

  const closeSvModal = () => {
    svOverlay.classList.remove('show');
    svOverlay.setAttribute('aria-hidden', 'true');
    document.documentElement.style.overflow = '';
    document.body.style.overflow = '';
  };
  document.getElementById('svModalClose')?.addEventListener('click', closeSvModal);
  svOverlay?.addEventListener('click', (e) => { if (e.target === svOverlay) closeSvModal(); });
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && svOverlay?.classList.contains('show')) closeSvModal(); });

  document.getElementById('svModalForm')?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const input = document.getElementById('svModalInput');
    const content = input.value.trim();
    if (!content || !activeSvPostId) return;
    const res = await fetch(`/comments/${activeSvPostId}`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
      body: JSON.stringify({ content, parent_id: svReplyParentId })
    });
    if (res.ok) {
      input.value = '';
      svReplyParentId = null;
      document.getElementById('svReplyBanner').style.display = 'none';
      loadSvComments(activeSvPostId);
    }
  });
</script>
@endsection
