@extends('layouts.app')

@section('title', 'Chat dengan ' . $target->name . ' · Barang Hilang')

@section('content')
  <style>
    html,
    body {
      height: 100dvh;
      overflow: hidden !important;
      scrollbar-gutter: auto !important;
    }

    .page-main {
      height: 100dvh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding-top: 4.5rem !important;
      padding-bottom: 4.5rem !important;
      box-sizing: border-box;
    }

    .chat-room-wrap {
      width: 100%;
      max-width: 680px;
      margin: 0 auto;
      display: flex;
      flex-direction: column;
      height: 100%;
      min-height: 380px;
      background: rgb(15 23 42 / 0.22);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border: 1px solid var(--line);
      border-radius: 20px;
      box-shadow: var(--glass-shadow);
      overflow: hidden;
    }

    .chat-room-header {
      display: flex;
      align-items: center;
      gap: .75rem;
      padding: .8rem 1rem;
      border-bottom: 1px solid var(--line);
      background: rgb(255 255 255 / 0.03);
    }

    .chat-back-btn {
      width: 34px;
      height: 34px;
      border-radius: 999px;
      display: grid;
      place-items: center;
      color: var(--text);
      text-decoration: none;
      border: 1px solid var(--line);
      flex-shrink: 0;
      transition: background .15s, border-color .15s;
    }

    .chat-back-btn:hover {
      background: var(--accent-soft);
      border-color: var(--accent);
      color: var(--accent);
    }

    .chat-peer {
      display: flex;
      align-items: center;
      gap: .65rem;
      text-decoration: none;
      color: inherit;
      min-width: 0;
      flex: 1;
    }

    .chat-peer-avatar {
      width: 38px;
      height: 38px;
      border-radius: 999px;
      flex-shrink: 0;
      display: grid;
      place-items: center;
      background: var(--aurora);
      color: #fff;
      font-weight: 700;
      font-size: .9rem;
    }

    .chat-peer-meta {
      min-width: 0;
    }

    .chat-peer-name {
      font-weight: 700;
      font-size: .95rem;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .chat-peer-un {
      font-size: .78rem;
      color: var(--muted);
    }

    .chat-ttl-footer {
      text-align: center;
      font-size: .72rem;
      color: var(--muted);
      padding: .35rem .9rem 0;
      background: transparent;
      border-top: 1px solid var(--line);
    }

    .chat-ttl-footer[hidden],
    .chat-notice[hidden] {
      display: none;
    }

    .chat-ttl-footer[hidden]+.chat-composer {
      border-top: 1px solid var(--line);
      padding-top: .75rem;
    }

    .chat-messages {
      flex: 1;
      overflow-y: auto;
      scrollbar-width: none;
      -ms-overflow-style: none;
      padding: 1rem;
      display: flex;
      flex-direction: column;
      gap: .55rem;
      background: transparent;
    }

    .chat-messages::-webkit-scrollbar,
    .chat-input::-webkit-scrollbar {
      display: none;
    }

    .chat-notice {
      align-self: center;
      text-align: center;
      font-size: .76rem;
      color: var(--muted);
      background: var(--card-solid);
      border: 1px solid var(--line);
      border-radius: 999px;
      padding: .3rem .8rem;
      margin-bottom: .35rem;
    }

    .chat-bubble-row {
      display: flex;
      flex-direction: column;
      max-width: 78%;
    }

    .chat-bubble-row.me {
      align-self: flex-end;
      align-items: flex-end;
    }

    .chat-bubble-row.them {
      align-self: flex-start;
      align-items: flex-start;
    }

    .chat-bubble {
      padding: .6rem .9rem;
      border-radius: 16px;
      font-size: .92rem;
      line-height: 1.45;
      word-break: break-word;
      white-space: pre-wrap;
    }

    .chat-bubble.has-image {
      padding: .35rem;
      white-space: normal;
    }

    .chat-bubble-img {
      display: block;
      max-width: 240px;
      max-height: 280px;
      width: 100%;
      object-fit: cover;
      border-radius: 12px;
      cursor: zoom-in;
    }

    .chat-bubble-caption {
      padding: .4rem .55rem .25rem;
      white-space: pre-wrap;
      word-break: break-word;
    }

    .chat-preview-bar {
      display: flex;
      align-items: center;
      gap: .65rem;
      padding: .5rem .9rem 0;
      background: rgb(255 255 255 / 0.03);
    }

    .chat-preview-bar[hidden] {
      display: none;
    }

    .chat-preview-thumb-wrap {
      position: relative;
      display: inline-block;
    }

    .chat-preview-thumb {
      width: 56px;
      height: 56px;
      object-fit: cover;
      border-radius: 10px;
      border: 1px solid var(--line);
      display: block;
    }

    .chat-preview-remove {
      position: absolute;
      top: -6px;
      right: -6px;
      width: 20px;
      height: 20px;
      border-radius: 999px;
      border: 0;
      background: #ef4444;
      color: #fff;
      font-size: .72rem;
      font-weight: 700;
      line-height: 1;
      display: grid;
      place-items: center;
      cursor: pointer;
    }

    .chat-preview-meta {
      font-size: .76rem;
      color: var(--muted);
      min-width: 0;
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
    }

    .chat-attach-btn {
      width: 40px;
      height: 40px;
      border-radius: 14px;
      border: 1px solid var(--line);
      background: var(--bg);
      color: var(--text);
      display: grid;
      place-items: center;
      cursor: pointer;
      flex-shrink: 0;
      transition: border-color .15s, color .15s, background .15s;
    }

    .chat-attach-btn:hover {
      border-color: var(--accent);
      color: var(--accent);
      background: var(--accent-soft);
    }

    .chat-lightbox {
      position: fixed;
      inset: 0;
      z-index: 9999;
      background: rgb(2 6 23 / 0.85);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 1.5rem;
      cursor: zoom-out;
    }

    .chat-lightbox[hidden] {
      display: none;
    }

    .chat-lightbox img {
      max-width: 92vw;
      max-height: 90vh;
      border-radius: 12px;
      box-shadow: 0 20px 60px rgb(0 0 0 / 0.45);
      cursor: default;
    }

    .chat-lightbox-close {
      position: fixed;
      top: 1rem;
      right: 1rem;
      width: 38px;
      height: 38px;
      padding: 0;
      line-height: 0;
      border-radius: 999px;
      border: 1px solid rgb(255 255 255 / 0.25);
      background: rgb(15 23 42 / 0.7);
      color: #fff;
      cursor: pointer;
      display: grid;
      place-items: center;
    }

    .chat-bubble-row.me .chat-bubble {
      background: var(--aurora);
      color: #fff;
      border-bottom-right-radius: 4px;
    }

    .chat-bubble-row.them .chat-bubble {
      background: var(--card-solid);
      color: var(--text);
      border: 1px solid var(--line);
      border-bottom-left-radius: 4px;
    }

    .chat-time {
      display: inline-flex;
      align-items: center;
      gap: .25rem;
      font-size: .7rem;
      color: var(--muted);
      margin-top: .2rem;
      padding: 0 .2rem;
    }

    .chat-tick {
      display: inline-flex;
      align-items: center;
      color: #94a3b8;
      transition: color .2s;
    }

    .chat-tick.read {
      color: #0284c7;
    }

    .chat-composer {
      display: flex;
      align-items: flex-end;
      gap: .55rem;
      padding: .55rem .9rem .75rem;
      background: rgb(255 255 255 / 0.03);
    }

    .chat-input {
      flex: 1;
      resize: none;
      min-height: 40px;
      max-height: 120px;
      overflow-y: auto;
      scrollbar-width: none;
      -ms-overflow-style: none;
      padding: .58rem .9rem;
      border-radius: 14px;
      border: 1px solid var(--line);
      background: var(--bg);
      color: var(--text);
      font-size: .92rem;
      line-height: 1.4;
      outline: none;
    }

    .chat-input:focus {
      border-color: var(--accent);
    }

    .chat-send-btn {
      height: 40px;
      padding: 0 1.05rem;
      border: 0;
      border-radius: 14px;
      background: var(--aurora);
      color: #fff;
      font-weight: 600;
      font-size: .9rem;
      cursor: pointer;
      flex-shrink: 0;
      transition: opacity .15s;
    }

    .chat-send-btn:disabled {
      opacity: .55;
      cursor: not-allowed;
    }
  </style>

  <div class="chat-room-wrap">
    <div class="chat-room-header">
      <a href="{{ route('chat.index') }}" class="chat-back-btn" title="Semua obrolan">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
          stroke-linecap="round" stroke-linejoin="round">
          <path d="M15 18l-6-6 6-6" />
        </svg>
      </a>
      <a href="{{ route('profil.publik', $target->username) }}" class="chat-peer">
        <div class="chat-peer-avatar" @if($target->avatar)
        style="background:url('{{ asset('storage/' . $target->avatar) }}') center/cover" @endif>
          @unless($target->avatar) {{ strtoupper(mb_substr($target->name, 0, 1)) }} @endunless
        </div>
        <div class="chat-peer-meta">
          <div class="chat-peer-name">{{ $target->name }}</div>
          <div class="chat-peer-un">{{ '@' . $target->username }}</div>
        </div>
      </a>
    </div>

    <div class="chat-messages" id="chatMessages">
      <div class="chat-notice" id="chatEmptyNotice" @if($messages->isNotEmpty()) hidden @endif>Pesan di obrolan ini
        otomatis terhapus setelah 24 jam.</div>

      @foreach ($messages as $msg)
        @php $isMe = (int) $msg->sender_id === (int) auth()->id(); @endphp
        <div class="chat-bubble-row {{ $isMe ? 'me' : 'them' }}" data-msg-id="{{ $msg->id }}">
          <div class="chat-bubble{{ $msg->image_url ? ' has-image' : '' }}">@if ($msg->image_url)<img src="{{ $msg->image_url }}" alt="Foto pesan" class="chat-bubble-img" loading="lazy" data-lightbox-src="{{ $msg->image_url }}">@if ($msg->body)<div class="chat-bubble-caption">{{ $msg->body }}</div>@endif @else{{ $msg->body }}@endif</div>
          <div class="chat-time">
            <span>{{ $msg->created_at->timezone('Asia/Jakarta')->format('H:i') }}</span>
            @if ($isMe)
              <span class="chat-tick {{ $msg->read_at ? 'read' : '' }}"
                title="{{ $msg->read_at ? 'Sudah dibaca' : 'Belum dibaca' }}">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"
                  stroke-linecap="round" stroke-linejoin="round">
                  <path d="M18 6 7 17l-5-5" />
                  <path d="m22 10-7.5 7.5L13 16" />
                </svg>
              </span>
            @endif
          </div>
        </div>
      @endforeach
    </div>

    <div class="chat-ttl-footer" id="chatFooterNotice" @if($messages->isEmpty()) hidden @endif>
      Pesan otomatis terhapus setelah 24 jam
    </div>

    <div class="chat-preview-bar" id="chatPreviewBar" hidden>
      <div class="chat-preview-thumb-wrap">
        <img id="chatPreviewImg" class="chat-preview-thumb" src="" alt="Preview foto">
        <button type="button" id="chatPreviewRemove" class="chat-preview-remove" title="Hapus foto" aria-label="Hapus foto">&times;</button>
      </div>
      <div class="chat-preview-meta" id="chatPreviewMeta"></div>
    </div>

    <form class="chat-composer" id="chatForm">
      <input type="file" id="chatImageInput" accept="image/jpeg,image/png,image/webp" hidden>
      <button type="button" id="chatAttachBtn" class="chat-attach-btn" title="Kirim foto (maks 2 MB)" aria-label="Kirim foto">
        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
          <circle cx="8.5" cy="8.5" r="1.5"/>
          <path d="m21 15-5-5L5 21"/>
        </svg>
      </button>
      <textarea id="chatInput" class="chat-input" rows="1" maxlength="2000" placeholder="Tulis pesan..."></textarea>
      <button type="submit" id="chatSendBtn" class="chat-send-btn">Kirim</button>
    </form>
  </div>

  <div class="chat-lightbox" id="chatLightbox" hidden>
    <button type="button" class="chat-lightbox-close" id="chatLightboxClose" aria-label="Tutup">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M18 6 6 18M6 6l12 12" />
      </svg>
    </button>
    <img id="chatLightboxImg" src="" alt="Pratinjau foto">
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const authId = {{ (int) auth()->id() }};
      const conversationId = {{ (int) $conversation->id }};
      window.activeChatConversationId = conversationId;
      const sendUrl = @json(route('chat.send', $conversation));
      const readUrl = @json(route('chat.read', $conversation));
      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

      const messagesEl = document.getElementById('chatMessages');
      const emptyNotice = document.getElementById('chatEmptyNotice');
      const footerNotice = document.getElementById('chatFooterNotice');
      const form = document.getElementById('chatForm');
      const input = document.getElementById('chatInput');
      const sendBtn = document.getElementById('chatSendBtn');
      const attachBtn = document.getElementById('chatAttachBtn');
      const imageInput = document.getElementById('chatImageInput');
      const previewBar = document.getElementById('chatPreviewBar');
      const previewImg = document.getElementById('chatPreviewImg');
      const previewMeta = document.getElementById('chatPreviewMeta');
      const previewRemove = document.getElementById('chatPreviewRemove');
      const lightbox = document.getElementById('chatLightbox');
      const lightboxImg = document.getElementById('chatLightboxImg');
      const lightboxClose = document.getElementById('chatLightboxClose');

      const MAX_IMAGE_BYTES = 2 * 1024 * 1024;
      let selectedFile = null;
      let previewObjectUrl = null;

      const clearSelectedImage = () => {
        selectedFile = null;
        imageInput.value = '';
        if (previewObjectUrl) {
          URL.revokeObjectURL(previewObjectUrl);
          previewObjectUrl = null;
        }
        previewImg.src = '';
        previewMeta.textContent = '';
        previewBar.hidden = true;
      };

      const openLightbox = (src) => {
        if (!src) return;
        lightboxImg.src = src;
        lightbox.hidden = false;
      };

      const closeLightbox = () => {
        lightbox.hidden = true;
        lightboxImg.src = '';
      };

      messagesEl.addEventListener('click', (e) => {
        const img = e.target.closest('[data-lightbox-src]');
        if (img) openLightbox(img.dataset.lightboxSrc);
      });

      lightbox.addEventListener('click', (e) => {
        if (e.target === lightbox || lightboxClose.contains(e.target)) closeLightbox();
      });

      document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !lightbox.hidden) closeLightbox();
      });

      attachBtn.addEventListener('click', () => imageInput.click());
      previewRemove.addEventListener('click', clearSelectedImage);

      imageInput.addEventListener('change', () => {
        const file = imageInput.files?.[0];
        if (!file) return;

        const allowed = ['image/jpeg', 'image/png', 'image/webp'];
        if (!allowed.includes(file.type)) {
          alert('Format foto harus JPG, PNG, atau WEBP.');
          clearSelectedImage();
          return;
        }
        if (file.size > MAX_IMAGE_BYTES) {
          alert('Ukuran foto maksimal 2 MB.');
          clearSelectedImage();
          return;
        }

        if (previewObjectUrl) URL.revokeObjectURL(previewObjectUrl);
        selectedFile = file;
        previewObjectUrl = URL.createObjectURL(file);
        previewImg.src = previewObjectUrl;
        const sizeKb = file.size < 1024 * 1024
          ? `${Math.max(1, Math.round(file.size / 1024))} KB`
          : `${(file.size / (1024 * 1024)).toFixed(2)} MB`;
        previewMeta.textContent = `${file.name} (${sizeKb})`;
        previewBar.hidden = false;
        input.focus();
      });

      const renderedIds = new Set(
        Array.from(messagesEl.querySelectorAll('[data-msg-id]')).map((el) => Number(el.dataset.msgId))
      );

      const scrollToBottom = () => {
        messagesEl.scrollTop = messagesEl.scrollHeight;
      };
      scrollToBottom();

      const appendMessage = (msg) => {
        const id = Number(msg.id);
        if (renderedIds.has(id)) return;
        renderedIds.add(id);

        const isMe = Number(msg.sender_id) === authId;
        const row = document.createElement('div');
        row.className = `chat-bubble-row ${isMe ? 'me' : 'them'}`;
        row.dataset.msgId = String(id);

        const bubble = document.createElement('div');
        bubble.className = msg.image_url ? 'chat-bubble has-image' : 'chat-bubble';

        if (msg.image_url) {
          const img = document.createElement('img');
          img.src = msg.image_url;
          img.alt = 'Foto pesan';
          img.className = 'chat-bubble-img';
          img.loading = 'lazy';
          img.dataset.lightboxSrc = msg.image_url;
          img.addEventListener('load', scrollToBottom);
          bubble.appendChild(img);

          if (msg.body) {
            const cap = document.createElement('div');
            cap.className = 'chat-bubble-caption';
            cap.textContent = msg.body;
            bubble.appendChild(cap);
          }
        } else {
          bubble.textContent = msg.body || '';
        }

        const time = document.createElement('div');
        time.className = 'chat-time';
        const timeSpan = document.createElement('span');
        timeSpan.textContent = msg.time_formatted || '';
        time.appendChild(timeSpan);

        if (isMe) {
          const tick = document.createElement('span');
          tick.className = `chat-tick ${msg.read_at ? 'read' : ''}`;
          tick.title = msg.read_at ? 'Sudah dibaca' : 'Belum dibaca';
          tick.innerHTML = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 7 17l-5-5"/><path d="m22 10-7.5 7.5L13 16"/></svg>';
          time.appendChild(tick);
        }

        row.appendChild(bubble);
        row.appendChild(time);
        messagesEl.appendChild(row);
        if (emptyNotice) emptyNotice.hidden = true;
        if (footerNotice) footerNotice.hidden = false;
        scrollToBottom();
      };

      const submitMessage = async () => {
        const body = input.value.trim();
        if ((!body && !selectedFile) || sendBtn.disabled) return;

        sendBtn.disabled = true;
        try {
          const formData = new FormData();
          if (body) formData.append('body', body);
          if (selectedFile) formData.append('image', selectedFile);

          const res = await fetch(sendUrl, {
            method: 'POST',
            headers: {
              'Accept': 'application/json',
              'X-CSRF-TOKEN': csrfToken,
            },
            body: formData,
          });

          const data = await res.json().catch(() => ({}));
          if (!res.ok) {
            const firstErr = data.errors ? Object.values(data.errors)[0]?.[0] : null;
            throw new Error(firstErr || data.message || 'Gagal mengirim pesan');
          }
          if (data.message) {
            appendMessage(data.message);
          }
          input.value = '';
          input.style.height = 'auto';
          clearSelectedImage();
        } catch (err) {
          alert(err.message || 'Gagal mengirim pesan. Coba lagi.');
        } finally {
          sendBtn.disabled = false;
          input.focus();
        }
      };

      form.addEventListener('submit', (e) => {
        e.preventDefault();
        submitMessage();
      });

      input.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && !e.shiftKey) {
          e.preventDefault();
          submitMessage();
        }
      });

      input.addEventListener('input', () => {
        input.style.height = 'auto';
        input.style.height = `${Math.min(input.scrollHeight, 120)}px`;
      });

      if (window.Echo) {
        window.Echo.private(`chat.${conversationId}`)
          .listen('.message.sent', (e) => {
            appendMessage(e);
            if (Number(e.sender_id) !== authId) {
              fetch(readUrl, {
                method: 'POST',
                headers: {
                  'Accept': 'application/json',
                  'X-CSRF-TOKEN': csrfToken,
                },
              }).catch(() => { });
            }
          })
          .listen('.messages.read', (e) => {
            if (Number(e.reader_id) !== authId) {
              messagesEl.querySelectorAll('.chat-tick:not(.read)').forEach((tick) => {
                tick.classList.add('read');
                tick.title = 'Sudah dibaca';
              });
            }
          });
      }
    });
  </script>
@endsection