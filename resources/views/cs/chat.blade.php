@extends('layouts.app')

@section('title', 'Chat Customer Service — ' . $ticket->subject)

@section('content')
@php
  $me = auth()->user();
  $isAdmin = $me->isAdmin();
  $statusLabels = [
      'pending' => 'Menunggu',
      'approved' => 'Disetujui',
      'rejected' => 'Ditolak',
      'closed' => 'Selesai',
  ];
  $statusText = $statusLabels[$ticket->status] ?? ucfirst($ticket->status);
  $peerName = $isAdmin ? ($ticket->user?->name ?? $ticket->guest_name ?? 'Tamu') : 'Customer Service';
  $peerSub = $isAdmin ? ('@' . ($ticket->user?->username ?? 'tamu') . ' · ' . $ticket->subject) : ($ticket->subject . ' · ' . $statusText);
  $peerAvatar = $isAdmin ? $ticket->user?->avatar : null;
  $peerInitial = strtoupper(mb_substr($peerName, 0, 1));
@endphp

<style>
  html, body { overflow: hidden !important; height: 100vh !important; }
  .page-main { padding-bottom: 1rem !important; }
  .cs-shell {
    max-width: 780px;
    margin: 0 auto;
    height: calc(100vh - 6.25rem);
    min-height: 440px;
    display: flex;
    flex-direction: column;
    background: rgb(255 255 255 / 0.85);
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);
    border: 1px solid #D0E3FF;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 14px 36px rgb(8 31 92 / 0.08);
  }
  .cs-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: .85rem;
    padding: .9rem 1.15rem;
    border-bottom: 1px solid #D0E3FF;
    background: rgb(255 255 255 / 0.72);
    flex: none;
  }
  .cs-head-left { display: flex; align-items: center; gap: .75rem; min-width: 0; }
  .cs-back {
    width: 36px; height: 36px; border-radius: 50%; flex: none;
    display: grid; place-items: center;
    border: 1px solid #D0E3FF; background: #FFFFFF; color: #081F5C;
    text-decoration: none; font-weight: 700; transition: background .2s;
  }
  .cs-back:hover { background: #F7F2EB; }
  .cs-avatar {
    width: 40px; height: 40px; border-radius: 50%; flex: none;
    display: grid; place-items: center; font-weight: 700; color: #fff;
    background: #334EAC;
  }
  .cs-peer { min-width: 0; }
  .cs-peer-name {
    font-size: .96rem; font-weight: 800; color: #081F5C;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
  }
  .cs-peer-sub {
    font-size: .78rem; color: #4A5D85;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
  }
  .cs-head-actions { display: flex; align-items: center; gap: .45rem; flex: none; }
  .cs-act {
    padding: .42rem .85rem; border-radius: 10px; font-size: .78rem; font-weight: 700;
    border: 0; cursor: pointer; white-space: nowrap;
  }
  .cs-act.approve { background: #334EAC; color: #fff; }
  .cs-act.reject { background: #FEE2E2; color: #DC2626; border: 1px solid #FCA5A5; }
  .cs-act.done { background: #15803D; color: #fff; }
  .cs-badge {
    padding: .22rem .65rem; border-radius: 999px; font-size: .72rem; font-weight: 700;
  }
  .cs-badge.pending { background: #FEF3C7; color: #B45309; }
  .cs-badge.approved { background: #D0E3FF; color: #334EAC; }
  .cs-badge.rejected { background: #FEE2E2; color: #DC2626; }
  .cs-badge.closed { background: #DCFCE7; color: #15803D; }

  .cs-body {
    flex: 1; min-height: 0;
    padding: 1.25rem;
    overflow-y: auto;
    overscroll-behavior: contain;
    display: flex;
    flex-direction: column;
    gap: .85rem;
    scrollbar-width: none;
    -ms-overflow-style: none;
  }
  .cs-body::-webkit-scrollbar { display: none; }

  .cs-row { display: flex; flex-direction: column; max-width: 75%; }
  .cs-row.mine { align-self: flex-end; align-items: flex-end; }
  .cs-row.other { align-self: flex-start; align-items: flex-start; }

  .cs-bubble {
    padding: .62rem .95rem;
    border-radius: 16px;
    font-size: .92rem;
    line-height: 1.45;
    white-space: pre-line;
    overflow-wrap: anywhere;
  }
  .cs-row.mine .cs-bubble {
    background: #334EAC;
    color: #fff;
    border-bottom-right-radius: 4px;
  }
  .cs-row.other .cs-bubble {
    background: #FFFFFF;
    color: #081F5C;
    border: 1px solid #D0E3FF;
    border-bottom-left-radius: 4px;
  }
  .cs-time {
    display: inline-flex;
    align-items: center;
    gap: .25rem;
    margin-top: .28rem;
    font-size: .72rem;
    color: #4A5D85;
  }
  .cs-attach-img {
    max-width: 240px;
    border-radius: 10px;
    margin-top: .45rem;
    display: block;
  }

  .cs-foot {
    flex: none;
    border-top: 1px solid #D0E3FF;
    background: rgb(255 255 255 / 0.72);
    padding: .85rem 1.1rem;
  }
  .cs-compose {
    display: flex;
    gap: .6rem;
    align-items: center;
  }
  .cs-compose input {
    flex: 1;
    padding: .68rem 1.1rem;
    border-radius: 999px;
    border: 1.5px solid #334EAC;
    background: #FFFFFF;
    color: #081F5C;
    font-size: .9rem;
    outline: none;
  }
  .cs-compose input::placeholder { color: #7A8BB0; }
  .cs-send {
    padding: .68rem 1.3rem;
    border-radius: 999px;
    border: 0;
    background: #334EAC;
    color: #fff;
    font-size: .9rem;
    font-weight: 700;
    cursor: pointer;
    flex: none;
  }
  .cs-notice {
    text-align: center;
    font-size: .84rem;
    font-weight: 600;
    color: #4A5D85;
    padding: .3rem 0;
  }
</style>

@if (session('status'))
  <div style="max-width:780px;margin:0 auto .75rem;padding:.7rem 1rem;border-radius:12px;background:#DCFCE7;color:#15803D;border:1px solid #86EFAC;font-size:.86rem;font-weight:600;">
    {{ session('status') }}
  </div>
@endif

<div class="cs-shell">
  <div class="cs-head">
    <div class="cs-head-left">
      <a href="{{ $isAdmin ? route('admin.cs') : route('beranda') }}" class="cs-back" aria-label="Kembali">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
      </a>
      <div class="cs-avatar" @if($peerAvatar) style="background:url('{{ asset('storage/'.$peerAvatar) }}') center/cover" @endif>
        @unless($peerAvatar) {{ $peerInitial }} @endunless
      </div>
      <div class="cs-peer">
        <div class="cs-peer-name">{{ $peerName }}</div>
        <div class="cs-peer-sub">{{ $peerSub }}</div>
      </div>
    </div>

    <div class="cs-head-actions">
      @if ($isAdmin)
        @if ($ticket->status === 'pending')
          <form method="POST" action="{{ route('admin.cs.status', $ticket) }}">
            @csrf @method('PATCH')
            <input type="hidden" name="status" value="approved">
            <button type="submit" class="cs-act approve">Setujui</button>
          </form>
          <form method="POST" action="{{ route('admin.cs.status', $ticket) }}" data-confirm="1" data-confirm-title="Tolak Permintaan Chat?" data-confirm-msg="User tidak akan dapat mengirim pesan pada tiket ini." data-confirm-ok="Ya, Tolak" data-confirm-tone="danger">
            @csrf @method('PATCH')
            <input type="hidden" name="status" value="rejected">
            <button type="submit" class="cs-act reject">Tolak</button>
          </form>
        @elseif ($ticket->status === 'approved')
          <form method="POST" action="{{ route('admin.cs.status', $ticket) }}" data-confirm="1" data-confirm-title="Selesaikan Chat?" data-confirm-msg="Chat akan ditutup dan user tidak dapat mengirim pesan lagi." data-confirm-ok="Ya, Selesaikan" data-confirm-tone="success">
            @csrf @method('PATCH')
            <input type="hidden" name="status" value="closed">
            <button type="submit" class="cs-act done">Selesaikan Chat</button>
          </form>
        @else
          <span class="cs-badge {{ $ticket->status }}">{{ $statusText }}</span>
        @endif
      @else
        <span class="cs-badge {{ $ticket->status }}">{{ $statusText }}</span>
      @endif
    </div>
  </div>

  <div class="cs-body" id="csBody">
    <div class="cs-row {{ $isAdmin ? 'other' : 'mine' }}">
      <div class="cs-bubble">{{ trim($ticket->message) }}@if ($ticket->attachment)<a href="{{ asset('storage/'.$ticket->attachment) }}" target="_blank" rel="noopener"><img src="{{ asset('storage/'.$ticket->attachment) }}" alt="Lampiran" class="cs-attach-img"></a>@endif</div>
      <div class="cs-time">
        <span>{{ $ticket->created_at?->format('H:i') }}</span>
        @unless($isAdmin)
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#7096D1" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 7 17l-5-5"/><path d="m22 10-7.5 7.5L13 16"/></svg>
        @endunless
      </div>
    </div>

    @foreach ($ticket->messages as $m)
      @php $isMine = $isAdmin ? $m->is_admin : !$m->is_admin; @endphp
      <div class="cs-row {{ $isMine ? 'mine' : 'other' }}" data-msg-id="{{ $m->id }}">
        <div class="cs-bubble">{{ $m->body }}</div>
        <div class="cs-time">
          <span>{{ $m->created_at?->timezone('Asia/Jakarta')->format('H:i') }}</span>
          @if($isMine)
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#7096D1" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 7 17l-5-5"/><path d="m22 10-7.5 7.5L13 16"/></svg>
          @endif
        </div>
      </div>
    @endforeach
  </div>

  <div class="cs-foot">
    @if ($ticket->status === 'approved')
      <form method="POST" action="{{ route('cs.chat.send', $ticket) }}" class="cs-compose" id="csComposeForm">
        @csrf
        <input type="text" name="body" id="csBodyInput" placeholder="Tulis pesan..." maxlength="2000" required autocomplete="off">
        <button type="submit" class="cs-send" id="csSendBtn">Kirim</button>
      </form>
    @elseif ($ticket->status === 'pending')
      <div class="cs-notice">Menunggu persetujuan admin sebelum chat dapat dimulai.</div>
    @elseif ($ticket->status === 'rejected')
      <div class="cs-notice" style="color:#DC2626;">Permintaan chat ini telah ditolak oleh admin.</div>
    @else
      <div class="cs-notice" style="color:#15803D;">Chat ini telah diselesaikan oleh admin. Anda tidak dapat mengirim pesan lagi.</div>
    @endif
  </div>
</div>

<script>
  (() => {
    const box = document.getElementById('csBody');
    const form = document.getElementById('csComposeForm');
    const input = document.getElementById('csBodyInput');
    const sendBtn = document.getElementById('csSendBtn');
    const ticketId = {{ (int) $ticket->id }};
    const isAdmin = {{ $isAdmin ? 'true' : 'false' }};
    const tickSvg = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#7096D1" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 7 17l-5-5"/><path d="m22 10-7.5 7.5L13 16"/></svg>';

    if (box) box.scrollTop = box.scrollHeight;

    const appendMsg = (m) => {
      if (!box || !m || !m.id) return;
      if (box.querySelector(`[data-msg-id="${m.id}"]`)) return;

      const isMine = isAdmin ? Boolean(m.is_admin) : !Boolean(m.is_admin);
      const row = document.createElement('div');
      row.className = `cs-row ${isMine ? 'mine' : 'other'}`;
      row.dataset.msgId = String(m.id);

      const bubble = document.createElement('div');
      bubble.className = 'cs-bubble';
      bubble.textContent = m.body || '';

      const time = document.createElement('div');
      time.className = 'cs-time';
      const span = document.createElement('span');
      span.textContent = m.time_formatted || '';
      time.appendChild(span);
      if (isMine) time.insertAdjacentHTML('beforeend', tickSvg);

      row.append(bubble, time);
      box.appendChild(row);
      box.scrollTop = box.scrollHeight;
    };

    form?.addEventListener('submit', async (e) => {
      e.preventDefault();
      const body = input.value.trim();
      if (!body) return;
      sendBtn.disabled = true;
      try {
        const res = await fetch(form.action, {
          method: 'POST',
          headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
          },
          body: new FormData(form),
        });
        if (res.ok) {
          const data = await res.json();
          appendMsg(data);
          input.value = '';
        }
      } finally {
        sendBtn.disabled = false;
        input.focus();
      }
    });

    const subscribe = () => {
      if (!window.Echo) return false;
      window.Echo.private(`cs.chat.${ticketId}`)
        .listen('.support.message.sent', (e) => appendMsg(e));
      return true;
    };

    if (!subscribe()) {
      window.addEventListener('DOMContentLoaded', () => {
        if (!subscribe()) {
          const timer = setInterval(() => {
            if (subscribe()) clearInterval(timer);
          }, 250);
          setTimeout(() => clearInterval(timer), 8000);
        }
      });
    }
  })();
</script>

<div class="notif-overlay" id="csConfirmOverlay" role="dialog" aria-modal="true" aria-labelledby="csConfirmTitle">
  <div style="width:min(400px,calc(100vw - 2rem));border-radius:22px;background:#FFF9F0;border:1px solid #D0E3FF;box-shadow:0 24px 64px rgb(8 31 92 / 0.22);padding:1.4rem;text-align:center;">
    <h3 id="csConfirmTitle" style="margin:0 0 .45rem;font-size:1.1rem;font-weight:800;color:#081F5C;">Konfirmasi</h3>
    <p id="csConfirmMsg" style="margin:0 0 1.25rem;font-size:.88rem;color:#4A5D85;line-height:1.5;">Apakah Anda yakin?</p>
    <div style="display:flex;gap:.6rem;justify-content:center;">
      <button type="button" id="csConfirmCancel" style="flex:1;padding:.62rem 1rem;border-radius:12px;border:1px solid #D0E3FF;background:#FFFFFF;color:#081F5C;font-size:.88rem;font-weight:700;cursor:pointer;">Batal</button>
      <button type="button" id="csConfirmOk" style="flex:1;padding:.62rem 1rem;border-radius:12px;border:0;background:#DC2626;color:#fff;font-size:.88rem;font-weight:700;cursor:pointer;">Ya</button>
    </div>
  </div>
</div>
<script>
  (() => {
    const ov = document.getElementById('csConfirmOverlay');
    const titleEl = document.getElementById('csConfirmTitle');
    const msgEl = document.getElementById('csConfirmMsg');
    const cancelBtn = document.getElementById('csConfirmCancel');
    const okBtn = document.getElementById('csConfirmOk');
    let pendingForm = null;
    if (!ov) return;

    const close = () => {
      ov.classList.remove('open');
      pendingForm = null;
    };

    document.querySelectorAll('form[data-confirm]').forEach((f) => {
      f.addEventListener('submit', (e) => {
        if (f.dataset.confirmed === '1') return;
        e.preventDefault();
        pendingForm = f;
        titleEl.textContent = f.dataset.confirmTitle || 'Konfirmasi';
        msgEl.textContent = f.dataset.confirmMsg || 'Apakah Anda yakin?';
        okBtn.textContent = f.dataset.confirmOk || 'Ya';
        okBtn.style.background = f.dataset.confirmTone === 'success' ? '#15803D' : '#DC2626';
        ov.classList.add('open');
      });
    });

    cancelBtn.addEventListener('click', close);
    ov.addEventListener('click', (e) => { if (e.target === ov) close(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && ov.classList.contains('open')) close(); });
    okBtn.addEventListener('click', () => {
      if (!pendingForm) return;
      pendingForm.dataset.confirmed = '1';
      pendingForm.submit();
    });
  })();
</script>
@endsection
