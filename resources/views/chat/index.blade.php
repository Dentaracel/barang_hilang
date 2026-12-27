@extends('layouts.app')

@section('title', 'Obrolan · Barang Hilang')

@section('content')
<style>
  .chat-inbox-wrap {
    max-width: 680px;
    margin: 0 auto 5.5rem;
    display: flex;
    flex-direction: column;
    gap: .9rem;
  }
  .chat-inbox-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: .75rem;
  }
  .chat-inbox-head h1 {
    margin: 0;
    font-size: 1.5rem;
  }
  .chat-ttl-note {
    text-align: center;
    padding: .55rem .8rem;
    border-radius: 12px;
    background: var(--accent-soft);
    color: var(--accent);
    font-size: .78rem;
    font-weight: 500;
    margin-top: .25rem;
  }
  .chat-search {
    width: 100%;
    box-sizing: border-box;
    padding: .75rem 1rem;
    border-radius: 14px;
    border: 1px solid var(--line);
    background: var(--card-solid);
    color: var(--text);
    font-size: .92rem;
    box-shadow: var(--shadow);
    outline: none;
    transition: border-color .2s;
  }
  .chat-search:focus {
    border-color: var(--accent);
  }
  .chat-list {
    display: flex;
    flex-direction: column;
    gap: .55rem;
  }
  .chat-item {
    display: flex;
    align-items: center;
    gap: .85rem;
    padding: .85rem 1rem;
    border-radius: 16px;
    background: var(--card-solid);
    border: 1px solid var(--line);
    box-shadow: var(--shadow);
    text-decoration: none;
    color: inherit;
    transition: transform .15s, border-color .15s;
  }
  .chat-item:hover {
    transform: translateY(-1px);
    border-color: var(--accent);
  }
  .chat-avatar {
    width: 46px;
    height: 46px;
    border-radius: 999px;
    flex-shrink: 0;
    display: grid;
    place-items: center;
    background: var(--aurora);
    color: #fff;
    font-weight: 700;
    font-size: 1rem;
  }
  .chat-item-body {
    flex: 1;
    min-width: 0;
  }
  .chat-item-top {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    gap: .5rem;
  }
  .chat-item-name {
    font-weight: 700;
    font-size: .96rem;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .chat-item-un {
    font-weight: 500;
    font-size: .82rem;
    color: var(--muted);
    margin-left: .25rem;
  }
  .chat-item-time {
    font-size: .76rem;
    color: var(--muted);
    flex-shrink: 0;
  }
  .chat-item-bottom {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: .5rem;
    margin-top: .2rem;
  }
  .chat-item-preview {
    font-size: .86rem;
    color: var(--muted);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .chat-item-preview.expired {
    font-style: italic;
    opacity: .8;
  }
  .chat-unread {
    min-width: 20px;
    height: 20px;
    padding: 0 6px;
    border-radius: 999px;
    background: var(--aurora);
    color: #fff;
    font-size: .72rem;
    font-weight: 700;
    display: inline-grid;
    place-items: center;
    flex-shrink: 0;
  }
  .chat-empty {
    text-align: center;
    padding: 2.5rem 1.25rem;
    border-radius: 18px;
    background: var(--card-solid);
    border: 1px solid var(--line);
    box-shadow: var(--shadow);
    color: var(--muted);
  }
  .chat-empty-cta {
    display: inline-block;
    margin-top: .9rem;
    padding: .6rem 1.15rem;
    border-radius: 12px;
    background: var(--aurora);
    color: #fff;
    text-decoration: none;
    font-weight: 600;
    font-size: .88rem;
  }
</style>

<div class="chat-inbox-wrap">
  <div class="chat-inbox-head">
    <h1>Obrolan</h1>
  </div>

  @if ($conversations->isNotEmpty())
    <input type="search" id="chatSearchInput" class="chat-search" placeholder="Cari nama atau @username..." autocomplete="off">
  @endif

  <div class="chat-list" id="chatList">
    @forelse ($conversations as $conv)
      @php
        $other = $conv->otherUser((int) auth()->id());
        $latest = $conv->latestActiveMessage;
      @endphp
      <a href="{{ route('chat.show', $other->username) }}"
         class="chat-item"
         data-conv-id="{{ $conv->id }}"
         data-search="{{ strtolower($other->name.' '.$other->username) }}">
        <div class="chat-avatar" @if($other->avatar) style="background:url('{{ asset('storage/'.$other->avatar) }}') center/cover" @endif>
          @unless($other->avatar) {{ strtoupper(mb_substr($other->name, 0, 1)) }} @endunless
        </div>
        <div class="chat-item-body">
          <div class="chat-item-top">
            <div class="chat-item-name">
              {{ $other->name }}<span class="chat-item-un">{{ '@'.$other->username }}</span>
            </div>
            <span class="chat-item-time" data-ts="{{ $conv->last_message_at?->toIso8601String() }}">
              @if ($conv->last_message_at && $conv->last_message_at->gt(now()->subMinute()))
                Baru saja
              @else
                {{ $conv->last_message_at?->locale('id')->diffForHumans() }}
              @endif
            </span>
          </div>
          <div class="chat-item-bottom">
            @if ($latest)
              <span class="chat-item-preview">
                @php
                  $prefix = $latest->sender_id === auth()->id() ? 'Kamu: ' : '';
                  $previewText = $latest->image_path
                    ? ($latest->body ? '📷 ' . \Illuminate\Support\Str::limit($latest->body, 55) : '📷 Foto')
                    : \Illuminate\Support\Str::limit($latest->body, 60);
                @endphp
                {{ $prefix }}{{ $previewText }}
              </span>
            @else
              <span class="chat-item-preview expired">Riwayat pesan telah kedaluwarsa</span>
            @endif

            @if ($conv->unread_count > 0)
              <span class="chat-unread">{{ $conv->unread_count }}</span>
            @endif
          </div>
        </div>
      </a>
    @empty
      <div class="chat-empty">
        <p style="margin:0; font-weight:600; color:var(--text);">Belum ada riwayat obrolan</p>
        <p style="margin:.35rem 0 0; font-size:.88rem;">Mulai chat langsung dari postingan barang atau profil pengguna lain.</p>
        <a href="{{ route('beranda') }}" class="chat-empty-cta">Jelajahi Beranda</a>
      </div>
    @endforelse
  </div>

  <div class="chat-ttl-note">
    Pesan otomatis terhapus setelah 24 jam, riwayat kontak tetap tersimpan.
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('chatSearchInput');
    const chatList = document.getElementById('chatList');

    if (searchInput && chatList) {
      searchInput.addEventListener('input', () => {
        const q = searchInput.value.trim().toLowerCase();
        chatList.querySelectorAll('.chat-item').forEach((item) => {
          const hay = item.dataset.search || '';
          item.style.display = hay.includes(q) ? '' : 'none';
        });
      });
    }

    const formatRelativeTime = (iso) => {
      if (!iso) return '';
      const diffSec = Math.max(0, Math.floor((Date.now() - new Date(iso).getTime()) / 1000));
      if (diffSec < 60) return 'Baru saja';
      const diffMin = Math.floor(diffSec / 60);
      if (diffMin < 60) return `${diffMin} menit yang lalu`;
      const diffHour = Math.floor(diffMin / 60);
      if (diffHour < 24) return `${diffHour} jam yang lalu`;
      return `${Math.floor(diffHour / 24)} hari yang lalu`;
    };

    const refreshTimes = () => {
      chatList?.querySelectorAll('.chat-item-time[data-ts]').forEach((el) => {
        el.textContent = formatRelativeTime(el.dataset.ts);
      });
    };
    setInterval(refreshTimes, 30000);

    if (window.Echo) {
      window.Echo.private('App.Models.User.{{ auth()->id() }}')
        .listen('.message.sent', (e) => {
          const existing = chatList?.querySelector(`.chat-item[data-conv-id="${e.conversation_id}"]`);
          if (!existing) {
            window.location.reload();
            return;
          }

          const preview = existing.querySelector('.chat-item-preview');
          if (preview) {
            preview.classList.remove('expired');
            const bodyText = e.body || '';
            if (e.image_url) {
              preview.textContent = bodyText
                ? '📷 ' + (bodyText.length > 55 ? bodyText.slice(0, 55) + '…' : bodyText)
                : '📷 Foto';
            } else {
              preview.textContent = bodyText.length > 60 ? bodyText.slice(0, 60) + '…' : bodyText;
            }
          }

          const timeEl = existing.querySelector('.chat-item-time');
          if (timeEl) {
            timeEl.dataset.ts = e.created_at || new Date().toISOString();
            timeEl.textContent = 'Baru saja';
          }

          let badge = existing.querySelector('.chat-unread');
          if (!badge) {
            badge = document.createElement('span');
            badge.className = 'chat-unread';
            badge.textContent = '1';
            existing.querySelector('.chat-item-bottom')?.appendChild(badge);
          } else {
            badge.textContent = String((parseInt(badge.textContent, 10) || 0) + 1);
          }

          chatList.prepend(existing);
        });
    }
  });
</script>
@endsection
