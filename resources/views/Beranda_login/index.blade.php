@extends('layouts.app')

@section('content')
<style>
  .hm { max-width: 760px; margin: 0 auto; padding-bottom: 5.5rem; }

  .hm-search {
    display: flex; gap: .55rem; padding: .55rem;
    border-radius: 18px; margin-bottom: .9rem;
  }
  .hm-search .input { flex: 1; }
  .hm-search .btn { width: auto; padding: .6rem 1.2rem; background: var(--aurora); color: #fff; border: 0; }

  .hm-filters {
    display: flex; gap: .5rem; flex-wrap: wrap; margin-bottom: 1.25rem;
  }
  .hm-filter {
    padding: .55rem 1rem; border-radius: 999px;
    text-decoration: none; font-size: .86rem; font-weight: 600;
    color: var(--muted); background: var(--card);
    border: 1px solid var(--line);
    transition: background .2s, color .2s, border-color .2s;
  }
  .hm-filter:hover { color: var(--text); }
  .hm-filter.active {
    background: var(--aurora); color: #fff; border-color: transparent;
    box-shadow: 0 4px 12px rgb(2 132 199 / 0.22);
  }

  .hm-feed { display: grid; gap: 1rem; }
  .hm-card {
    border-radius: 20px; overflow: hidden;
    background: var(--card-solid); border: 1px solid var(--line);
    box-shadow: var(--shadow);
  }
  .hm-card-head {
    display: flex; align-items: center; justify-content: space-between; gap: .75rem;
    padding: .9rem 1.1rem;
  }
  .hm-user {
    display: flex; align-items: center; gap: .7rem;
    text-decoration: none; color: var(--text); min-width: 0;
  }
  .hm-avatar {
    width: 40px; height: 40px; border-radius: 50%; flex: none;
    display: grid; place-items: center; font-weight: 700; color: #fff;
    background: var(--aurora);
  }
  .hm-user-meta { min-width: 0; line-height: 1.25; }
  .hm-user-name { font-weight: 600; font-size: .92rem; display: block; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .hm-user-sub { font-size: .78rem; color: var(--muted); }

  .hm-badge {
    flex: none; padding: .3rem .7rem; border-radius: 999px;
    font-size: .75rem; font-weight: 600;
  }
  .hm-badge.kehilangan { background: rgb(220 38 38 / 0.1); color: var(--danger); }
  .hm-badge.ditemukan { background: var(--accent-soft); color: var(--accent); }

  .hm-menu {
    position: relative;
  }

  .hm-menu-btn {
    background: none; border: 0; cursor: pointer;
    padding: 0.4rem; display: flex; align-items: center; justify-content: center;
    transition: background 0.2s; border-radius: 6px;
    width: 28px; height: 28px;
  }
  .hm-menu-btn:hover { background: rgba(0, 0, 0, 0.1); }

  .pdm-dropdown {
    position: absolute; top: calc(100% + 6px); right: 0;
    background: var(--card);
    backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px);
    border: 1px solid var(--line);
    border-radius: 14px;
    box-shadow: var(--glass-shadow);
    padding: 0.4rem; min-width: 180px; z-index: 100;
    opacity: 0; visibility: hidden; pointer-events: none;
    transform: translateY(-8px) scale(0.95); transform-origin: top right;
    transition: opacity 0.24s cubic-bezier(0.16, 1, 0.3, 1), transform 0.26s cubic-bezier(0.16, 1, 0.3, 1), visibility 0.24s ease;
  }
  .pdm-dropdown.show { opacity: 1; visibility: visible; pointer-events: auto; transform: none; }

  .pdm-dropdown-item {
    padding: 0.55rem 0.85rem; cursor: pointer; font-size: 0.9rem;
    color: var(--text); border: 0; border-radius: 8px; background: transparent;
    transition: background 0.18s; display: flex; align-items: center; gap: 0.5rem;
    white-space: nowrap; width: 100%; text-align: left;
    min-width: 200px;
  }
  .pdm-dropdown-item:hover { background: var(--accent-soft); }
  .pdm-dropdown-item.danger { color: var(--danger); }
  .pdm-dropdown-item.danger:hover { background: rgb(220 38 38 / 0.1); }

  .hm-photo {
    width: 100%; max-height: 360px; object-fit: cover; display: block; cursor: zoom-in;
    background: #f1f5f9;
  }

  .img-carousel {
    position: relative;
    overflow: hidden;
    background: var(--bg);
  }

  .img-carousel-track {
    display: flex;
    transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  }

  .img-carousel .hm-photo {
    min-width: 100%;
    flex-shrink: 0;
  }

  .img-carousel-zones {
    position: absolute;
    inset: 0;
    display: flex;
    z-index: 1;
  }

  .img-carousel-zone {
    flex: 1;
    cursor: pointer;
  }

  .img-carousel-zone.left {
    flex: 1;
    cursor: w-resize;
  }

  .img-carousel-zone.center {
    flex: 2;
    cursor: zoom-in;
  }

  .img-carousel-zone.right {
    flex: 1;
    cursor: e-resize;
  }

  .img-carousel-dots {
    position: absolute;
    bottom: 10px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    gap: 6px;
    z-index: 2;
  }

  .img-carousel-dots .dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.5);
    transition: background 0.2s, width 0.2s;
    cursor: pointer;
  }

  .img-carousel-dots .dot.active {
    background: white;
    width: 20px;
    border-radius: 4px;
  }

  .hm-body { padding: .95rem 1.1rem 1.1rem; }
  .hm-body:first-of-type { padding: 0; border-top: 1px solid var(--line); }
   .hm-title { margin: 0 0 .3rem; font-size: 1.05rem; font-weight: 700; color: var(--text); }
  .hm-desc { margin: 0 0 .6rem; color: var(--text); font-size: .95rem; line-height: 1.5; }
  .hm-meta {
    display: flex; flex-wrap: wrap; gap: .45rem .85rem;
    font-size: .8rem; color: var(--muted); align-items: center;
  }
  .hm-meta a { color: var(--accent); text-decoration: none; font-weight: 600; }
  .hm-meta a:hover { text-decoration: underline; }
  .hm-see-more {
    margin-left: auto;
    font-weight: 600;
    color: var(--muted);
    position: relative;
    transition: color .2s ease, transform .25s cubic-bezier(.22, 1, .36, 1);
  }
  .hm-see-more::after {
    content: '';
    position: absolute;
    left: 0; right: 0; bottom: -2px;
    height: 1.5px;
    background: var(--aurora);
    transform: scaleX(0);
    transform-origin: left;
    transition: transform .25s cubic-bezier(.22, 1, .36, 1);
  }
  .hm-see-more:hover {
    color: var(--accent);
    transform: translateX(3px);
  }
  .hm-see-more:hover::after {
    transform: scaleX(1);
  }
  .hm-badge-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: .5rem;
    margin-bottom: .35rem;
  }
  .hm-comment-btn {
    display: inline-flex;
    align-items: center;
    gap: .35rem;
    background: none;
    border: 0;
    padding: .2rem .45rem;
    border-radius: 8px;
    color: var(--muted);
    font-size: .82rem;
    font-weight: 600;
    cursor: pointer;
    transition: color .2s ease, background .2s ease;
  }
  .hm-comment-btn:hover {
    color: var(--accent);
    background: var(--accent-soft);
  }
  .hm-comment-btn svg {
    width: 22px;
    height: 22px;
  }

  .hm-empty { padding: 2.5rem 1.5rem; text-align: center; color: var(--muted); border-radius: 20px; }

  .post-detail-overlay {
    position: fixed; inset: 0; z-index: 300;
    display: grid; place-items: center; padding: 1rem;
    background: rgb(15 23 42 / 0.6);
    backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);
    opacity: 0; visibility: hidden;
    transition: opacity .2s ease, visibility .2s ease;
  }
  .post-detail-overlay.show { opacity: 1; visibility: visible; }
  
  .post-detail-modal {
    width: 100%; max-width: 600px; max-height: 85vh;
    background: var(--card-solid); border: 1px solid var(--line);
    border-radius: 20px; overflow: hidden;
    display: flex; flex-direction: column;
    box-shadow: 0 20px 50px rgb(0 0 0 / 0.3);
  }

  .pdm-header {
    position: relative;
    aspect-ratio: 16 / 9;
    background: var(--bg);
    overflow: hidden;
  }

  .pdm-carousel-track {
    display: flex;
    transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    height: 100%;
  }

  .pdm-carousel-track img {
    min-width: 100%;
    flex-shrink: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  .pdm-zones {
    position: absolute;
    inset: 0;
    display: flex;
    z-index: 1;
  }

  .pdm-zone {
    flex: 1;
    cursor: pointer;
  }

  .pdm-zone.left {
    flex: 1;
    cursor: w-resize;
  }

  .pdm-zone.center {
    flex: 2;
    cursor: zoom-in;
  }

  .pdm-zone.right {
    flex: 1;
    cursor: e-resize;
  }

  .pdm-dots {
    position: absolute;
    bottom: 10px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    gap: 6px;
    z-index: 2;
  }

  .pdm-dots .dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.5);
    transition: background 0.2s, width 0.2s;
    cursor: pointer;
  }

  .pdm-dots .dot.active {
    background: white;
    width: 20px;
    border-radius: 4px;
  }

  .pdm-close {
    position: absolute;
    top: 10px;
    right: 1rem;
    background: none;
    border: 0;
    color: var(--text);
    cursor: pointer;
    font-size: 1.2rem;
    padding: 0;
    z-index: 3;
  }

  .pdm-close:hover {
    opacity: 0.6;
  }

  .pdm-body {
    flex: 1;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
  }

  .pdm-info {
    padding: 1.2rem;
    border-bottom: 1px solid var(--line);
    max-height: 45vh;
    overflow-y: scroll;
    overflow-x: hidden;
    scrollbar-width: none;
  }

  .pdm-info::-webkit-scrollbar {
    display: none;
  }

  .pdm-title {
    margin: 0 0 0.6rem;
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--text);
  }

  .pdm-desc {
    margin: 0;
    color: var(--text);
    font-size: 0.95rem;
    line-height: 1.5;
    max-height: 100px;
    overflow: hidden;
  }

  .pdm-desc.expanded {
    max-height: none;
  }

  .pdm-show-more {
    background: none;
    border: 0;
    color: var(--accent);
    padding: 0.4rem 0 0;
    font-size: 0.9rem;
    font-weight: 600;
    cursor: pointer;
  }

  .pdm-location {
    display: none;
    margin-top: 0.8rem;
    padding-top: 0.8rem;
    border-top: 1px solid var(--line);
    font-size: 0.9rem;
    color: var(--text);
  }

  .pdm-location.show {
    display: block;
  }

  .pdm-comments {
    padding: 0.4rem 1.2rem;
    flex-shrink: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 25px;
    border-top: 1px solid var(--line);
    cursor: pointer;
  }

  .pdm-comments-swipe-hint {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0;
    color: var(--muted);
    font-size: 0.85rem;
  }

  .pdm-comments-swipe-hint svg {
    opacity: 0.6;
    margin-top: 0.2rem;
  }

  .pdm-comments-title {
    font-size: 0.95rem;
    font-weight: 600;
    margin-bottom: 0.8rem;
    color: var(--text);
  }

  .pdm-comments-list {
    flex: 1;
    overflow-y: scroll;
    overflow-x: hidden;
    margin-bottom: 0.8rem;
    scrollbar-width: none;
  }

  .pdm-comments-list::-webkit-scrollbar {
    display: none;
  }

  .pdm-comment {
    margin-bottom: 1rem;
  }

  .pdm-comment-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 0.4rem;
  }

  .pdm-comment-user {
    display: flex;
    align-items: center;
    gap: 0.5rem;
  }

  .pdm-comment-avatar {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: var(--aurora);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 600;
    font-size: 0.75rem;
  }

  .pdm-comment-avatar img {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
  }

  .pdm-comment-username {
    font-size: 0.85rem;
    font-weight: 600;
    color: var(--text);
  }

  .pdm-comment-meta {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.75rem;
    color: var(--muted);
    position: relative;
  }

  .pdm-comment-report {
    background: none;
    border: 0;
    cursor: pointer;
    font-size: 1.2rem;
    padding: 0.4rem;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: transform 0.2s;
    position: relative;
  }

  .pdm-comment-report:hover {
    background: rgba(0, 0, 0, 0.1);
    border-radius: 6px;
  }

  .pdm-comment-report svg {
    width: 1.2em;
    height: 1.2em;
  }

  .pdm-comment-bubble {
    background: var(--card);
    border: 1px solid var(--line);
    border-radius: 12px;
    padding: 0.8rem;
    font-size: 0.9rem;
    line-height: 1.5;
    color: var(--text);
  }

  .pdm-comment-actions {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-top: 0.4rem;
  }

  .pdm-comment-vote {
    display: flex;
    align-items: center;
    gap: 0.25rem;
  }

  .pdm-vote-btn {
    background: none;
    border: 0;
    padding: 0.4rem 0.6rem;
    border-radius: 8px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.25rem;
    font-size: 14px;
    font-weight: 600;
    color: var(--muted);
    transition: background 0.2s, color 0.2s;
  }

  .pdm-vote-btn:hover {
    background: var(--line);
  }

  .pdm-vote-btn.active.up {
    color: var(--accent);
    background: var(--accent-soft);
  }

  .pdm-vote-btn.active.down {
    color: var(--danger);
    background: rgb(220 38 38 / 0.1);
  }

  .pdm-comment-input-wrapper {
    display: flex;
    gap: 0.5rem;
    align-items: center;
  }

  .pdm-comment-input {
    flex: 1;
    padding: 0.6rem 1rem;
    border: 1px solid var(--line);
    border-radius: 20px;
    background: var(--card);
    color: var(--text);
    font-size: 0.9rem;
    outline: none;
    transition: border-color 0.2s;
  }

  .pdm-comment-input:focus {
    border-color: var(--accent);
  }

  .pdm-comment-send {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: var(--aurora);
    border: 0;
    color: white;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    transition: transform 0.2s;
  }

  .pdm-comment-send:hover {
    transform: scale(1.05);
  }

  .pdm-show-more-comments {
    background: none;
    border: 0;
    color: var(--accent);
    font-size: 0.85rem;
    font-weight: 600;
    cursor: pointer;
    padding: 0.5rem 0;
  }

  .post-detail-modal.expanded {
    height: 85vh;
  }

  .post-detail-modal.expanded .pdm-header {
    flex-shrink: 0;
  }

  .post-detail-modal.expanded .pdm-body {
    display: none;
  }

  .post-detail-modal.expanded .pdm-comments {
    display: none;
  }

  .pdm-comments-expanded {
    display: none;
  }

  .pdm-comments-expanded-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 0.8rem;
  }

  .pdm-comments-back {
    background: none;
    border: none;
    color: var(--accent);
    font-weight: 600;
    cursor: pointer;
    font-size: 0.9rem;
    padding: 0;
  }

  .post-detail-modal.expanded .pdm-comments-expanded {
    display: flex;
    flex-direction: column;
    flex: 1;
    padding: 1.2rem;
    overflow: hidden;
  }

  .post-detail-modal.expanded .pdm-comments-expanded .pdm-comments-list {
    flex: 1;
    overflow-y: auto;
  }

  .pdm-comments-expanded .pdm-comments-list {
    flex: 1;
  }

  .pdm-no-comments {
    text-align: center;
    color: var(--muted);
    font-size: 0.9rem;
    padding: 1rem 0;
  }

  .pdm-toast {
    position: fixed;
    bottom: 80px;
    left: 50%;
    transform: translateX(-50%);
    background: rgb(220 38 38 / 0.95);
    color: white;
    padding: 0.8rem 1.5rem;
    border-radius: 12px;
    font-size: 0.9rem;
    font-weight: 500;
    box-shadow: 0 4px 12px rgb(0 0 0 / 0.2);
    z-index: 400;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.3s, visibility 0.3s;
  }

  .pdm-toast.show {
    opacity: 1;
    visibility: visible;
  }

  .img-lightbox {
    position: fixed; inset: 0; z-index: 350;
    display: grid; place-items: center; padding: 1.25rem;
    background: rgb(15 23 42 / 0.88);
    backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);
    opacity: 0; visibility: hidden;
    transition: opacity .2s ease, visibility .2s ease;
  }
  .img-lightbox.show { opacity: 1; visibility: visible; }
  
  .lightbox-carousel {
    position: relative;
    max-width: 90vw;
    max-height: 85vh;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  
  .lightbox-carousel img {
    max-width: 95vw; max-height: 90vh; object-fit: contain;
    border-radius: 14px; box-shadow: 0 20px 50px rgb(0 0 0 / 0.45);
  }
  
  .lightbox-carousel .img-carousel-zones {
    position: absolute;
    inset: 0;
    display: flex;
    z-index: 1;
  }
  
  .lightbox-carousel .img-carousel-zone.left {
    flex: 1;
    cursor: w-resize;
  }
  
  .lightbox-carousel .img-carousel-zone.center {
    flex: 2;
    cursor: default;
  }
  
  .lightbox-carousel .img-carousel-zone.right {
    flex: 1;
    cursor: e-resize;
  }
  
  .lightbox-carousel .img-carousel-dots {
    bottom: -40px;
  }
  
  .img-lightbox-close {
    position: fixed; top: 1rem; right: 1rem;
    width: 40px; height: 40px; border-radius: 50%;
    border: 1px solid rgb(255 255 255 / 0.25);
    background: rgb(15 23 42 / 0.65); color: #fff;
    font-size: 1.2rem; cursor: pointer; display: grid; place-items: center;
    z-index: 251;
  }

  .map-modal {
    width: 100%; max-width: 500px; max-height: 85vh;
    background: var(--card-solid); border: 1px solid var(--line);
    border-radius: 20px; overflow: hidden;
    display: flex; flex-direction: column;
    box-shadow: 0 20px 50px rgb(0 0 0 / 0.3);
  }

  .map-modal-header {
    padding: 0.6rem 1rem;
    display: flex; align-items: center; justify-content: space-between;
    height: 50px;
    border-bottom: 1px solid var(--line);
  }

  .map-modal-header h3 {
    margin: 0; font-size: 1rem; font-weight: 600;
  }

  .map-modal-close {
    position: static;
    font-size: 1rem; padding: 0;
    background: none; border: none;
    cursor: pointer; color: var(--text);
  }

  .map-modal-view {
    height: 320px; width: 100%;
  }

  .map-modal-footer {
    padding: 0.6rem 1rem;
    display: flex; align-items: center; justify-content: center;
    height: 50px;
    border-top: 1px solid var(--line);
  }

  .map-modal-footer a {
    color: var(--accent); font-weight: 600;
    text-decoration: none; font-size: 0.9rem;
  }

  .pdm-inline-map {
    width: 100%; height: 250px;
    border-radius: 12px; overflow: hidden;
    background: #ddd;
  }
</style>

<div class="hm">
  <form method="GET" action="{{ route('beranda') }}" class="glass hm-search">
    @if ($jenis !== 'semua')
      <input type="hidden" name="jenis" value="{{ $jenis }}">
    @endif
    <input class="input" type="search" name="q" value="{{ $q }}" placeholder="Cari barang berdasarkan judul...">
    <button class="btn" type="submit">Cari</button>
  </form>

  <div class="hm-filters">
    <a href="{{ route('beranda', array_filter(['q' => $q])) }}" class="hm-filter {{ $jenis === 'semua' ? 'active' : '' }}">Semua</a>
    <a href="{{ route('beranda', array_filter(['q' => $q, 'jenis' => 'kehilangan'])) }}" class="hm-filter {{ $jenis === 'kehilangan' ? 'active' : '' }}">Barang Hilang</a>
    <a href="{{ route('beranda', array_filter(['q' => $q, 'jenis' => 'ditemukan'])) }}" class="hm-filter {{ $jenis === 'ditemukan' ? 'active' : '' }}">Barang Temuan</a>
  </div>

  <div class="hm-feed">
    @forelse ($posts as $p)
      <article class="hm-card" data-user-id="{{ $p->user_id }}">
        <div class="hm-card-head" style="display:flex; align-items:center; gap:.5rem;">
          <a href="{{ $p->user_id === auth()->id() ? route('profil') : route('profil.publik', [$p->user->username, 'from' => 'beranda']) }}" class="hm-user">
            <div class="hm-avatar" @if($p->user->avatar) style="background:url('{{ asset('storage/'.$p->user->avatar) }}') center/cover" @endif>
              @unless($p->user->avatar) {{ strtoupper(mb_substr($p->user->name, 0, 1)) }} @endunless
            </div>
            <div class="hm-user-meta">
              <span class="hm-user-name">{{ $p->user->name }}</span>
              <span class="hm-user-sub">{{ '@'.$p->user->username }}@if($p->user_id === auth()->id()) <span style="font-weight:300; opacity:.75;">(Me)</span>@endif · {{ $p->created_at->locale('id')->diffForHumans() }}</span>
            </div>
          </a>
          <div class="hm-menu" data-post-id="{{ $p->id }}" style="margin-left:auto;">
            <button class="hm-menu-btn">
              <svg xmlns="http://www.w3.org/2000/svg" style="width: 1.2em;height: 1.2em;vertical-align: middle;fill: var(--muted);overflow: hidden;" viewBox="0 0 24 24"><circle cx="12" cy="6" r="2"/><circle cx="12" cy="12" r="2"/><circle cx="12" cy="18" r="2"/></svg>
            </button>
            <div class="pdm-dropdown" id="hmDropdown-{{ $p->id }}">
              @if(auth()->id() === $p->user_id)
                <button class="pdm-dropdown-item danger" data-action="delete"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px; margin-right:6px;"><path d="M3 6h18M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>Hapus postingan</button>
              @else
                <button class="pdm-dropdown-item" data-action="report"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px; margin-right:6px;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>Laporkan postingan</button>
                <button class="pdm-dropdown-item" data-action="view-profile"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px; margin-right:6px;"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>Lihat profil</button>
                <button class="pdm-dropdown-item" data-action="chat"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#0d9488" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px; margin-right:6px;"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/></svg>Chat pribadi</button>
              @endif
            </div>
          </div>
        </div>

        @if($p->images->count() > 0)
          <div class="img-carousel" data-post-id="{{ $p->id }}">
            <div class="img-carousel-track">
              @foreach($p->images as $img)
                <img class="hm-photo" src="{{ asset('storage/'.$img->path) }}" alt="Foto barang" data-post-id="{{ $p->id }}">
              @endforeach
            </div>
            @if($p->images->count() > 1)
              <div class="img-carousel-zones">
                <div class="img-carousel-zone left" data-action="prev"></div>
                <div class="img-carousel-zone center" data-action="zoom"></div>
                <div class="img-carousel-zone right" data-action="next"></div>
              </div>
              <div class="img-carousel-dots">
                @foreach($p->images as $index => $img)
                  <span class="dot {{ $index === 0 ? 'active' : '' }}"></span>
                @endforeach
              </div>
            @else
              <div class="img-carousel-zones">
                <div class="img-carousel-zone center" data-action="zoom" style="flex: 1;"></div>
              </div>
            @endif
          </div>
        @else
          <img class="hm-photo" src="{{ asset('storage/'.$p->foto) }}" alt="Foto barang" data-post-id="{{ $p->id }}">
        @endif

        <div class="hm-body" data-post-id="{{ $p->id }}" style="cursor: pointer;">
          <div class="hm-badge-row">
            <span class="hm-badge {{ $p->jenis }}" style="flex:none; font-size:.75rem; padding:.2rem .5rem; border-radius:6px; display:inline-block;">{{ $p->jenis === 'ditemukan' ? 'Barang Temuan' : 'Barang Hilang' }}</span>
            <button type="button" class="hm-comment-btn js-open-comments" data-post-id="{{ $p->id }}" title="Komentar">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/></svg>
              <span>{{ $p->comments()->count() }}</span>
            </button>
          </div>
          <h3 class="hm-title">{{ $p->judul }}</h3>
          <p class="hm-desc">{{ $p->deskripsi }}</p>
          <div class="hm-meta">
            @if ($p->lokasi_nama)<span>📍 {{ $p->lokasi_nama }}</span>@endif
            @if ($p->latitude && $p->longitude)
              <button type="button" class="js-view-map" data-lat="{{ $p->latitude }}" data-lng="{{ $p->longitude }}" data-label="{{ $p->lokasi_nama ?: $p->judul }}" style="background:none; border:0; padding:0; color:var(--accent); font-weight:600; cursor:pointer; font-size:inherit;">Lihat Peta</button>
            @endif
            <span class="hm-see-more">Lihat selengkapnya</span>
          </div>
        </div>
      </article>
    @empty
      <div class="glass hm-empty">
        {{ $q !== '' ? 'Tidak ada postingan yang cocok dengan pencarian.' : 'Belum ada postingan.' }}
      </div>
    @endforelse
  </div>
</div>

<div class="post-detail-overlay" id="postDetailOverlay" aria-hidden="true">
  <div class="post-detail-modal" id="postDetailModal">
    <div class="pdm-header">
      <div class="pdm-carousel-track" id="pdmTrack"></div>
      <div class="pdm-zones" id="pdmZones">
        <div class="pdm-zone left" data-action="prev"></div>
        <div class="pdm-zone center" data-action="zoom"></div>
        <div class="pdm-zone right" data-action="next"></div>
      </div>
      <div class="pdm-dots" id="pdmDots"></div>
      <button type="button" class="pdm-close" id="closePdm" aria-label="Tutup">✕</button>
    </div>
     <div class="pdm-body">
       <div class="pdm-info">
         <div class="pdm-header-row" style="display:flex; align-items:center; gap:.5rem; margin-bottom:0.6rem;">
           <span class="hm-badge" id="pdmBadge" style="flex:none; font-size:.75rem; padding:.2rem .5rem; border-radius:6px;"></span>
           <div class="hm-menu" id="pdmMenu" style="position:relative; margin-left:auto;">
             <button class="hm-menu-btn" id="pdmMenuBtn">
               <svg xmlns="http://www.w3.org/2000/svg" style="width: 1.2em;height: 1.2em;vertical-align: middle;fill: var(--muted);overflow: hidden;" viewBox="0 0 24 24"><circle cx="12" cy="6" r="2"/><circle cx="12" cy="12" r="2"/><circle cx="12" cy="18" r="2"/></svg>
             </button>
             <div class="pdm-dropdown" id="pdmDropdown"></div>
           </div>
         </div>
         <h2 class="pdm-title" id="pdmTitle" style="margin:0 0 0.6rem;"></h2>
         <p class="pdm-desc" id="pdmDesc"></p>
         <button type="button" class="pdm-show-more" id="pdmShowMore" style="display:none;">Tampilkan Selengkapnya</button>
         <div class="pdm-location" id="pdmLocation"></div>
         <div id="pdmMapContainer" style="display:none; margin-top:1rem;">
           <div id="pdmMap" class="pdm-inline-map"></div>
         </div>
       </div>
     </div>
     <div class="pdm-comments" id="pdmCommentsSection">
       <div class="pdm-comments-swipe-hint" id="pdmCommentsSwipeHint">
         <svg width="7" height="6" viewBox="5 5 14 7" fill="none" stroke="currentColor" stroke-width="2">
           <path d="M5 12l7-7 7 7"/>
         </svg>
         <span>Lihat komentar</span>
       </div>
     </div>
     <div class="pdm-comments-expanded" id="pdmCommentsExpanded">
       <div class="pdm-comments-expanded-header">
         <span class="pdm-comments-title">Komentar</span>
         <button type="button" class="pdm-comments-back" id="pdmCommentsBack">Kembali</button>
       </div>
       <div class="pdm-comments-list" id="pdmCommentsListExpanded"></div>
       <div class="pdm-comment-input-wrapper">
         <input type="text" class="pdm-comment-input" id="pdmCommentInputExpanded" placeholder="Tambahkan komentar...">
         <button type="button" class="pdm-comment-send" id="pdmCommentSendExpanded">→</button>
       </div>
     </div>
  </div>
</div>

<div class="pdm-toast" id="pdmToast"></div>

<div class="img-lightbox" id="imgLightbox" aria-hidden="true">
  <button type="button" class="img-lightbox-close" id="closeLightbox" aria-label="Tutup">✕</button>
  <div class="lightbox-carousel">
    <img id="lightboxImg" src="" alt="Preview layar penuh">
    <div class="img-carousel-zones" id="lbZones">
      <div class="img-carousel-zone left" data-action="prev"></div>
      <div class="img-carousel-zone center"></div>
      <div class="img-carousel-zone right" data-action="next"></div>
    </div>
    <div class="img-carousel-dots" id="lbDots"></div>
  </div>
</div>

<div class="post-detail-overlay" id="mapOverlay" aria-hidden="true">
  <div class="map-modal">
    <div class="map-modal-header">
      <h3>Lokasi</h3>
      <button type="button" class="map-modal-close" id="closeMapOverlay" aria-label="Tutup">✕</button>
    </div>
    <div id="mapView" class="map-modal-view"></div>
    <div class="map-modal-footer">
      <a id="googleMapsLink" target="_blank" rel="noopener">Buka di Google Maps</a>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const carousels = new Map();

    document.querySelectorAll('.img-carousel').forEach(carousel => {
      const track = carousel.querySelector('.img-carousel-track');
      const images = carousel.querySelectorAll('.hm-photo');
      const dots = carousel.querySelectorAll('.dot');
      const zones = carousel.querySelectorAll('.img-carousel-zone');
      
      if (images.length === 0) return;

      let currentIndex = 0;
      let startX = 0;
      let isDragging = false;

      const postId = carousel.dataset.postId;
      const imageUrls = Array.from(images).map(img => img.src);
      carousels.set(postId, imageUrls);

      const updateCarousel = () => {
        track.style.transform = `translateX(-${currentIndex * 100}%)`;
        dots.forEach((dot, i) => {
          dot.classList.toggle('active', i === currentIndex);
        });
      };

      const goToSlide = (index) => {
        currentIndex = (index + images.length) % images.length;
        updateCarousel();
      };

      zones.forEach(zone => {
        zone.addEventListener('click', (e) => {
          const action = zone.dataset.action;
          if (action === 'prev') {
            goToSlide(currentIndex - 1);
          } else if (action === 'next') {
            goToSlide(currentIndex + 1);
          } else if (action === 'zoom') {
            openLightbox(postId, currentIndex);
          }
        });
      });

      dots.forEach((dot, i) => {
        dot.addEventListener('click', (e) => {
          e.stopPropagation();
          goToSlide(i);
        });
      });

      carousel.addEventListener('touchstart', (e) => {
        startX = e.touches[0].clientX;
        isDragging = true;
      });

      carousel.addEventListener('touchmove', (e) => {
        if (!isDragging) return;
        const currentX = e.touches[0].clientX;
        const diff = startX - currentX;
        if (Math.abs(diff) > 10) {
          e.preventDefault();
        }
      });

      carousel.addEventListener('touchend', (e) => {
        if (!isDragging) return;
        const endX = e.changedTouches[0].clientX;
        const diff = startX - endX;
        
        if (Math.abs(diff) > 50) {
          if (diff > 0) {
            goToSlide(currentIndex + 1);
          } else {
            goToSlide(currentIndex - 1);
          }
        }
        isDragging = false;
      });
    });

    document.querySelectorAll('.hm-photo:not(.img-carousel .hm-photo)').forEach(img => {
      img.addEventListener('click', () => {
        openLightbox(null, 0, img.src);
      });
    });

    const lb = document.getElementById('imgLightbox');
    const lbImg = document.getElementById('lightboxImg');
    const lbZones = document.getElementById('lbZones');
    const lbDots = document.getElementById('lbDots');
    let lbImages = [];
    let lbIndex = 0;

    const openLightbox = (postId, index, singleUrl = null) => {
      if (singleUrl) {
        lbImages = [singleUrl];
        lbIndex = 0;
        lbZones.style.display = 'none';
        lbDots.style.display = 'none';
      } else {
        lbImages = carousels.get(postId) || [];
        lbIndex = index;
        if (lbImages.length > 1) {
          lbZones.style.display = 'flex';
          lbDots.style.display = 'flex';
        } else {
          lbZones.style.display = 'none';
          lbDots.style.display = 'none';
        }
      }
      
      updateLightbox();
      lb.classList.add('show');
      lb.setAttribute('aria-hidden', 'false');
    };

    const updateLightbox = () => {
      if (lbImages.length === 0) return;
      lbImg.src = lbImages[lbIndex];
      
      lbDots.innerHTML = '';
      if (lbImages.length > 1) {
        lbImages.forEach((_, i) => {
          const dot = document.createElement('span');
          dot.className = `dot ${i === lbIndex ? 'active' : ''}`;
          dot.addEventListener('click', () => {
            lbIndex = i;
            updateLightbox();
          });
          lbDots.appendChild(dot);
        });
      }
    };

    const goToLightboxSlide = (direction) => {
      if (lbImages.length <= 1) return;
      lbIndex = (lbIndex + direction + lbImages.length) % lbImages.length;
      updateLightbox();
    };

    lbZones.querySelectorAll('.img-carousel-zone').forEach(zone => {
      zone.addEventListener('click', (e) => {
        e.stopPropagation();
        const action = zone.dataset.action;
        if (action === 'prev') {
          goToLightboxSlide(-1);
        } else if (action === 'next') {
          goToLightboxSlide(1);
        }
      });
    });
    const closeLb = () => {
      lb?.classList.remove('show');
      lb?.setAttribute('aria-hidden', 'true');
    };

    document.getElementById('closeLightbox')?.addEventListener('click', closeLb);
    lb?.addEventListener('click', (e) => { if (e.target === lb || e.target.classList.contains('lightbox-carousel')) closeLb(); });
    
    document.addEventListener('keydown', (e) => {
      if (!lb?.classList.contains('show')) return;
      if (e.key === 'Escape') closeLb();
      if (e.key === 'ArrowLeft') goToLightboxSlide(-1);
      if (e.key === 'ArrowRight') goToLightboxSlide(1);
    });

    let lbStartX = 0;
    let lbDragging = false;

    lb.addEventListener('touchstart', (e) => {
      lbStartX = e.touches[0].clientX;
      lbDragging = true;
    });

    lb.addEventListener('touchend', (e) => {
      if (!lbDragging) return;
      const endX = e.changedTouches[0].clientX;
      const diff = lbStartX - endX;
      
      if (Math.abs(diff) > 50) {
        if (diff > 0) {
          goToLightboxSlide(1);
        } else {
          goToLightboxSlide(-1);
        }
      }
      lbDragging = false;
    });

    const postDataMap = new Map();
    let currentPostId = null;

    document.querySelectorAll('.hm-body').forEach((body, index) => {
      const postId = body.dataset.postId;
      const card = body.closest('.hm-card');
      const judul = card.querySelector('.hm-title')?.textContent || '';
      const deskripsi = card.querySelector('.hm-desc')?.textContent || '';
      const lokasi = card.querySelector('.hm-meta span')?.textContent || '';
      const images = Array.from(card.querySelectorAll('.img-carousel img, .hm-photo')).map(img => img.src).filter(src => !src.includes('avatar'));
      const badge = card.querySelector('.hm-badge');
      const jenis = badge ? badge.classList.contains('kehilangan') ? 'kehilangan' : 'ditemukan' : '';
      const userId = card.dataset.userId || '';
      const isOwner = userId === '{{ auth()->id() }}';
      const mapButton = card.querySelector('.js-view-map');
      const latitude = mapButton?.dataset.lat || '';
      const longitude = mapButton?.dataset.lng || '';
      
      postDataMap.set(postId, { judul, deskripsi, lokasi, images, jenis, isOwner, latitude, longitude });

      body.addEventListener('click', (e) => {
        if (e.target.closest('button, a')) return;
        openPostDetail(postId);
      });
    });

    document.querySelectorAll('.js-open-comments').forEach(btn => {
      btn.addEventListener('click', (e) => {
        e.stopPropagation();
        openPostDetail(btn.dataset.postId);
        setTimeout(() => {
          document.getElementById('pdmComments')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }, 120);
      });
    });

    document.querySelectorAll('.hm-menu-btn').forEach(btn => {
      btn.addEventListener('click', (e) => {
        e.stopPropagation();
        const postId = btn.closest('.hm-menu').dataset.postId;
        const dropdown = document.getElementById(`hmDropdown-${postId}`);
        document.querySelectorAll('.pdm-dropdown').forEach(d => {
          if (d.id !== `hmDropdown-${postId}`) d.classList.remove('show');
        });
        dropdown.classList.toggle('show');
      });
    });

    document.addEventListener('click', (e) => {
      if (!e.target.closest('.hm-menu')) {
        document.querySelectorAll('.pdm-dropdown.show').forEach(d => d.classList.remove('show'));
      }
    });

    document.querySelectorAll('.pdm-dropdown-item').forEach(item => {
      item.addEventListener('click', (e) => {
        e.stopPropagation();
        const action = item.dataset.action;
        const postId = item.closest('.pdm-dropdown').id.replace('hmDropdown-', '');
        const post = postDataMap.get(postId);
        
        if (!post) return;

        if (action === 'delete') {
          if (confirm('Hapus postingan ini?')) {
            deletePost(postId);
          }
        } else if (action === 'report') {
          alert('Laporkan postingan');
        } else if (action === 'view-profile') {
          window.location.href = `/u/${post.user?.username || ''}`;
        } else if (action === 'chat') {
          alert('Chat pribadi (fitur akan segera hadir)');
        }
        
        document.querySelectorAll('.pdm-dropdown').forEach(d => d.classList.remove('show'));
      });
    });

    const deletePost = async (postId) => {
      try {
        const response = await fetch(`/posting/${postId}`, {
          method: 'DELETE',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
            'Accept': 'application/json',
          },
        });

        const data = await response.json();
        if (data.success) {
          const card = document.querySelector(`.hm-card[data-post-id="${postId}"]`);
          if (card) card.remove();
        }
      } catch (error) {
        console.error('Error deleting post:', error);
      }
    };

    const pdOverlay = document.getElementById('postDetailOverlay');
    const pdModal = document.getElementById('postDetailModal');
    const pdmTrack = document.getElementById('pdmTrack');
    const pdmZones = document.getElementById('pdmZones');
    const pdmDots = document.getElementById('pdmDots');
    const pdmTitle = document.getElementById('pdmTitle');
    const pdmDesc = document.getElementById('pdmDesc');
    const pdmShowMore = document.getElementById('pdmShowMore');
    const pdmLocation = document.getElementById('pdmLocation');
    const pdmBadge = document.getElementById('pdmBadge');
    const pdmMenu = document.getElementById('pdmMenu');
    const pdmMenuBtn = document.getElementById('pdmMenuBtn');
    const pdmDropdown = document.getElementById('pdmDropdown');
    const pdmInfo = document.querySelector('.pdm-info');
    const closePdm = document.getElementById('closePdm');
    
    let pdCurrentIndex = 0;
    let pdStartX = 0;
    let pdIsDragging = false;
    let pdImages = [];

    const updatePdCarousel = () => {
      pdmTrack.style.transform = `translateX(-${pdCurrentIndex * 100}%)`;
      pdmDots.querySelectorAll('.dot').forEach((dot, i) => {
        dot.classList.toggle('active', i === pdCurrentIndex);
      });
    };

    const goToPdSlide = (index) => {
      pdCurrentIndex = (index + pdImages.length) % pdImages.length;
      updatePdCarousel();
    };

    const openPostDetail = (postId) => {
      currentPostId = postId;
      const data = postDataMap.get(postId);
      if (!data) return;

      pdmTrack.innerHTML = '';
      pdmDots.innerHTML = '';
      pdmTrack.style.transform = 'translateX(0)';
      pdCurrentIndex = 0;
      pdImages = data.images;

      data.images.forEach((img) => {
        const imgEl = document.createElement('img');
        imgEl.src = img;
        imgEl.alt = 'Foto';
        pdmTrack.appendChild(imgEl);
      });

      data.images.forEach((_, i) => {
        const dot = document.createElement('span');
        dot.className = `dot ${i === 0 ? 'active' : ''}`;
        dot.addEventListener('click', (e) => {
          e.stopPropagation();
          goToPdSlide(i);
        });
        pdmDots.appendChild(dot);
      });

      pdmTitle.textContent = data.judul;
      
      pdmBadge.textContent = data.jenis === 'ditemukan' ? 'Barang Temuan' : 'Barang Hilang';
      pdmBadge.className = `hm-badge ${data.jenis}`;
      
      pdmDropdown.innerHTML = '';
      if (data.isOwner) {
        pdmDropdown.innerHTML = '<button class="pdm-dropdown-item danger" data-action="delete" data-post-id="' + postId + '"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px; margin-right:6px;"><path d="M3 6h18M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>Hapus postingan</button>';
      } else {
        pdmDropdown.innerHTML = `
          <button class="pdm-dropdown-item" data-action="report" data-post-id="${postId}"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px; margin-right:6px;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>Laporkan postingan</button>
          <button class="pdm-dropdown-item" data-action="view-profile" data-post-id="${postId}"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px; margin-right:6px;"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>Lihat profil</button>
          <button class="pdm-dropdown-item" data-action="chat" data-post-id="${postId}"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#0d9488" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px; margin-right:6px;"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/></svg>Chat pribadi</button>
        `;
      }
      
      pdmDropdown.querySelectorAll('.pdm-dropdown-item').forEach(item => {
        item.addEventListener('click', (e) => {
          e.stopPropagation();
          const action = item.dataset.action;
          const pid = item.dataset.postId;
          
          if (action === 'delete') {
            if (confirm('Hapus postingan ini?')) {
              deletePost(pid);
              pdOverlay.classList.remove('show');
            }
          } else if (action === 'report') {
            alert('Laporkan postingan');
          } else if (action === 'view-profile') {
            alert('View profile');
          } else if (action === 'chat') {
            alert('Chat pribadi (fitur akan segera hadir)');
          }
          
          pdmDropdown.classList.remove('show');
        });
      });
      
      pdmDesc.textContent = data.deskripsi;
       pdmDesc.classList.remove('expanded');
       
       const isLong = data.deskripsi.length > 150;
       if (isLong) {
         pdmDesc.style.maxHeight = '100px';
         pdmShowMore.style.display = 'block';
         pdmShowMore.textContent = 'Tampilkan Selengkapnya';
       } else {
         pdmShowMore.style.display = 'none';
       }

       if (data.lokasi) {
         pdmLocation.innerHTML = data.lokasi;
         pdmLocation.classList.add('show');
       } else {
         pdmLocation.classList.remove('show');
       }

       const pdmMapContainer = document.getElementById('pdmMapContainer');
       const pdmMap = document.getElementById('pdmMap');
       if (data.latitude && data.longitude) {
         pdmMapContainer.style.display = 'block';
         if (!pdmMap._leaflet_id) {
           const inlineMap = L.map(pdmMap).setView([data.latitude, data.longitude], 15);
           L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
             attribution: '© OpenStreetMap'
           }).addTo(inlineMap);
           L.marker([data.latitude, data.longitude]).addTo(inlineMap);
           pdmMap._leaflet_map = inlineMap;
         } else {
           pdmMap._leaflet_map.setView([data.latitude, data.longitude], 15);
         }
         setTimeout(() => pdmMap._leaflet_map.invalidateSize(), 100);
       } else {
         pdmMapContainer.style.display = 'none';
       }

       pdOverlay.classList.add('show');
       pdOverlay.setAttribute('aria-hidden', 'false');
       document.documentElement.style.overflow = 'hidden';
       document.body.style.overflow = 'hidden';
       
        pdmZones.querySelectorAll('.pdm-zone').forEach(zone => {
          zone.addEventListener('click', (e) => {
            if (pdIsDragging) return;
            const action = zone.dataset.action;
            if (action === 'prev') {
              if (pdImages.length <= 1) return;
              goToPdSlide(pdCurrentIndex - 1);
            } else if (action === 'next') {
              if (pdImages.length <= 1) return;
              goToPdSlide(pdCurrentIndex + 1);
            } else if (action === 'zoom') {
              if (pdImages.length > 0) {
                openLightbox(null, 0, pdImages[pdCurrentIndex]);
              }
            }
          });

         zone.addEventListener('touchstart', (e) => {
           pdStartX = e.touches[0].clientX;
           pdIsDragging = true;
         });
       });
       
       fetchComments(postId);
     };

    pdmTrack.addEventListener('touchmove', (e) => {
      if (!pdIsDragging) return;
      const currentX = e.touches[0].clientX;
      const diff = pdStartX - currentX;
      if (Math.abs(diff) > 10) {
        e.preventDefault();
      }
    });

    pdmTrack.addEventListener('touchend', (e) => {
      if (!pdIsDragging || pdImages.length <= 1) return;
      const endX = e.changedTouches[0].clientX;
      const diff = pdStartX - endX;
      
      if (Math.abs(diff) > 50) {
        if (diff > 0) {
          goToPdSlide(pdCurrentIndex + 1);
        } else {
          goToPdSlide(pdCurrentIndex - 1);
        }
      }
      pdIsDragging = false;
    });

     pdmShowMore.addEventListener('click', (e) => {
       e.stopPropagation();
       pdmDesc.classList.toggle('expanded');
       if (pdmDesc.classList.contains('expanded')) {
         pdmDesc.style.maxHeight = 'none';
         pdmShowMore.textContent = 'Sembunyikan';
         pdmLocation.classList.add('show');
       } else {
         pdmDesc.style.maxHeight = '100px';
         pdmShowMore.textContent = 'Tampilkan Selengkapnya';
       }
     });

     const pdmCommentsSection = document.getElementById('pdmCommentsSection');
     const pdmCommentsBack = document.getElementById('pdmCommentsBack');

     pdmCommentsSection.addEventListener('click', () => {
       pdModal.classList.add('expanded');
     });

     pdmCommentsBack.addEventListener('click', (e) => {
       e.stopPropagation();
       pdModal.classList.remove('expanded');
     });

      const closePdDetail = () => {
        pdOverlay.classList.remove('show');
        pdOverlay.setAttribute('aria-hidden', 'true');
        pdModal.classList.remove('expanded');
        document.documentElement.style.overflow = '';
        document.body.style.overflow = '';
      };

    closePdm.addEventListener('click', closePdDetail);
    pdOverlay.addEventListener('click', (e) => {
      if (e.target === pdOverlay) closePdDetail();
    });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && pdOverlay.classList.contains('show')) closePdDetail();
    });

    pdmMenuBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      pdmDropdown.classList.toggle('show');
    });

    document.addEventListener('click', (e) => {
      if (!e.target.closest('#pdmMenu')) {
        pdmDropdown.classList.remove('show');
      }
    });

    pdmInfo.addEventListener('wheel', (e) => {
      e.preventDefault();
      pdmInfo.scrollTop += e.deltaY;
    }, { passive: false });

    const mapOverlay = document.getElementById('mapOverlay');
    const mapView = document.getElementById('mapView');
    const closeMapOverlay = document.getElementById('closeMapOverlay');
    let mapInstance = null;

    const openMapOverlay = (lat, lng, label) => {
      const cleanLabel = label.replace(/📍\s*/, '');
      mapOverlay.classList.add('show');
      mapOverlay.setAttribute('aria-hidden', 'false');
      document.documentElement.style.overflow = 'hidden';
      document.body.style.overflow = 'hidden';
      
      document.querySelector('#mapOverlay h3').textContent = cleanLabel;
      document.getElementById('googleMapsLink').href = `https://www.google.com/maps?q=${lat},${lng}`;
      
      if (!mapInstance) {
        mapInstance = L.map(mapView).setView([lat, lng], 15);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
          attribution: '© OpenStreetMap'
        }).addTo(mapInstance);
      } else {
        mapInstance.setView([lat, lng], 15);
      }
      
      L.marker([lat, lng]).addTo(mapInstance).bindPopup(cleanLabel).openPopup();
      setTimeout(() => mapInstance.invalidateSize(), 100);
    };

    const closeMapOverlayFn = () => {
      mapOverlay.classList.remove('show');
      mapOverlay.setAttribute('aria-hidden', 'true');
      document.documentElement.style.overflow = '';
      document.body.style.overflow = '';
    };

    closeMapOverlay.addEventListener('click', closeMapOverlayFn);

    mapOverlay.addEventListener('click', (e) => {
      if (e.target === mapOverlay) closeMapOverlayFn();
    });

    const pdmCommentsListExpanded = document.getElementById('pdmCommentsListExpanded');
    const pdmCommentInputExpanded = document.getElementById('pdmCommentInputExpanded');
    const pdmCommentSendExpanded = document.getElementById('pdmCommentSendExpanded');

    let commentsData = [];

    const fetchComments = async (postId) => {
      try {
        const response = await fetch(`/api/posts/${postId}/comments`);
        const data = await response.json();
        commentsData = data.comments || [];
        renderComments();
      } catch (error) {
        console.error('Error fetching comments:', error);
        commentsData = [];
        renderComments();
      }
    };

    const setupAutoScroll = (element) => {
      let scrollInterval;
      element.addEventListener('mousemove', (e) => {
        const rect = element.getBoundingClientRect();
        const mouseY = e.clientY - rect.top;
        const elementHeight = rect.height;
        
        if (mouseY < elementHeight * 0.2) {
          if (!scrollInterval) {
            scrollInterval = setInterval(() => {
              element.scrollTop = Math.max(0, element.scrollTop - 2);
            }, 50);
          }
        } else if (mouseY > elementHeight * 0.8) {
          if (!scrollInterval) {
            scrollInterval = setInterval(() => {
              element.scrollTop = Math.min(element.scrollHeight - element.clientHeight, element.scrollTop + 2);
            }, 50);
          }
        } else {
          if (scrollInterval) {
            clearInterval(scrollInterval);
            scrollInterval = null;
          }
        }
      });

      element.addEventListener('mouseout', () => {
        if (scrollInterval) {
          clearInterval(scrollInterval);
          scrollInterval = null;
        }
      });
    };

    setupAutoScroll(pdmCommentsListExpanded);

    const renderComment = (comment) => {
      const userAvatar = comment.user.avatar 
        ? `<img src="/storage/${comment.user.avatar}" alt="${comment.user.name}">` 
        : comment.user.name.charAt(0).toUpperCase();
      
      const isOwner = comment.user.id === authUserId;
      const timeAgo = formatTimeAgo(new Date(comment.created_at));
      const likes = comment.likes || 0;
      const dislikes = comment.dislikes || 0;
      const userVote = comment.user_vote || null;
      
      const menuContent = isOwner
        ? `<button class="pdm-dropdown-item" data-action="edit"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px; margin-right:6px;"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>Edit pesan</button>
           <button class="pdm-dropdown-item danger" data-action="delete"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px; margin-right:6px;"><path d="M3 6h18M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>Hapus pesan</button>`
        : `<button class="pdm-dropdown-item" data-action="report"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px; margin-right:6px;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>Laporkan pesan</button>
           <button class="pdm-dropdown-item" data-action="view-profile"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px; margin-right:6px;"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>Lihat profil</button>
           <button class="pdm-dropdown-item" data-action="chat"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#0d9488" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px; margin-right:6px;"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/></svg>Chat pribadi</button>`;
      
      return `
        <div class="pdm-comment" data-comment-id="${comment.id}" data-is-owner="${isOwner ? 'true' : 'false'}">
          <div class="pdm-comment-header">
            <div class="pdm-comment-user">
              <div class="pdm-comment-avatar">${userAvatar}</div>
              <span class="pdm-comment-username">@${comment.user.username}</span>
            </div>
            <div class="pdm-comment-meta">
              <span>${timeAgo}</span>
              <div class="pdm-comment-menu">
                <button class="pdm-comment-report" data-comment-id="${comment.id}">
                  <svg xmlns="http://www.w3.org/2000/svg" style="width: 1em;height: 1em;vertical-align: middle;fill: var(--muted);overflow: hidden;" viewBox="0 0 24 24"><circle cx="12" cy="6" r="2"/><circle cx="12" cy="12" r="2"/><circle cx="12" cy="18" r="2"/></svg>
                </button>
                <div class="pdm-dropdown" id="pdmDropdown-${comment.id}">
                  ${menuContent}
                </div>
              </div>
            </div>
          </div>
          <div class="pdm-comment-bubble">${escapeHtml(comment.content)}</div>
          <div class="pdm-comment-actions">
            <div class="pdm-comment-vote">
              <button class="pdm-vote-btn up ${userVote === 'like' ? 'active' : ''}" data-comment-id="${comment.id}" data-type="like">
                ↑ ${likes}
              </button>
              <button class="pdm-vote-btn down ${userVote === 'dislike' ? 'active' : ''}" data-comment-id="${comment.id}" data-type="dislike">
                ↓ ${dislikes}
              </button>
            </div>
          </div>
        </div>
      `;
    };

    const renderComments = () => {
      const sortedComments = [...commentsData].sort((a, b) => {
        const scoreA = (a.likes || 0) - (a.dislikes || 0);
        const scoreB = (b.likes || 0) - (b.dislikes || 0);
        return scoreB - scoreA;
      });

      if (sortedComments.length === 0) {
        pdmCommentsListExpanded.innerHTML = '<div class="pdm-no-comments">Belum ada komentar di postingan ini</div>';
        return;
      }

      const allComments = sortedComments.map(c => renderComment(c)).join('');
      pdmCommentsListExpanded.innerHTML = allComments;

      attachCommentListeners();
    };

    const deleteComment = async (commentId) => {
      try {
        const response = await fetch(`/comments/${commentId}`, {
          method: 'DELETE',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
            'Accept': 'application/json',
          },
        });

        const data = await response.json();
        if (data.success) {
          commentsData = commentsData.filter(c => c.id !== commentId);
          renderComments();
        }
      } catch (error) {
        console.error('Error deleting comment:', error);
      }
    };

    const attachCommentListeners = () => {
      document.querySelectorAll('.pdm-vote-btn').forEach(btn => {
        btn.addEventListener('click', async (e) => {
          e.stopPropagation();
          const commentId = btn.dataset.commentId;
          const type = btn.dataset.type;
          await voteComment(commentId, type);
        });
      });

      document.querySelectorAll('.pdm-comment-report').forEach(btn => {
        btn.addEventListener('click', (e) => {
          e.stopPropagation();
          const commentId = btn.dataset.commentId;
          const comment = commentsData.find(c => c.id == commentId);
          if (!comment) return;

          const isOwner = comment.user.id === authUserId;
          const dropdown = document.getElementById(`pdmDropdown-${commentId}`);
          document.querySelectorAll('.pdm-dropdown').forEach(d => {
            if (d.id !== `pdmDropdown-${commentId}`) d.classList.remove('show');
          });
          dropdown.classList.toggle('show');
        });
      });

      document.querySelectorAll('.pdm-dropdown-item').forEach(item => {
        item.addEventListener('click', (e) => {
          e.stopPropagation();
          const action = item.dataset.action;
          const comment = commentsData.find(c => c.id == item.closest('.pdm-comment').dataset.commentId);
          
          if (!comment) return;

          if (action === 'edit') {
            alert('Edit pesan (fitur akan segera hadir)');
          } else if (action === 'delete') {
            if (confirm('Hapus komentar ini?')) {
              deleteComment(comment.id);
            }
          } else if (action === 'report') {
            alert('Laporkan pesan');
          } else if (action === 'view-profile') {
            window.location.href = `/u/${comment.user.username}`;
          } else if (action === 'chat') {
            alert('Chat pribadi (fitur akan segera hadir)');
          }
          
          document.querySelectorAll('.pdm-dropdown').forEach(d => d.classList.remove('show'));
        });
      });
    };

    const pdmToast = document.getElementById('pdmToast');
    let toastTimeout = null;

    const showToast = (message) => {
      pdmToast.textContent = message;
      pdmToast.classList.add('show');
      if (toastTimeout) clearTimeout(toastTimeout);
      toastTimeout = setTimeout(() => {
        pdmToast.classList.remove('show');
      }, 3000);
    };

    const postComment = async (content, inputElement) => {
      console.log('postComment called with:', content);
      
      if (!content.trim()) {
        showToast('Komentar tidak boleh kosong');
        return;
      }

      if (!currentPostId) {
        console.error('No currentPostId');
        showToast('Post ID tidak ditemukan');
        return;
      }

      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
      console.log('CSRF Token:', csrfToken);
      console.log('Posting to:', `/comments/${currentPostId}`);

      try {
        const response = await fetch(`/comments/${currentPostId}`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken || '',
            'Accept': 'application/json',
          },
          body: JSON.stringify({ content: content.trim() }),
        });

        console.log('Response status:', response.status);
        const data = await response.json();
        console.log('Response data:', data);
        
        if (data.success) {
          commentsData.push(data.comment);
          renderComments();
          if (inputElement) inputElement.value = '';
          showToast('Komentar berhasil ditambahkan');
        } else {
          showToast(data.message || 'Gagal mengirim komentar');
        }
      } catch (error) {
        console.error('Error posting comment:', error);
        showToast('Gagal mengirim komentar');
      }
    };

    const voteComment = async (commentId, type) => {
      try {
        const response = await fetch(`/comments/${commentId}/vote`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
            'Accept': 'application/json',
          },
          body: JSON.stringify({ type }),
        });

        const data = await response.json();
        if (data.success) {
          const comment = commentsData.find(c => c.id == commentId);
          if (comment) {
            comment.likes = data.likes;
            comment.dislikes = data.dislikes;
            comment.user_vote = data.user_vote;
            renderComments();
          }
        }
      } catch (error) {
        console.error('Error voting comment:', error);
      }
    };

    pdmCommentSendExpanded.addEventListener('click', () => {
      postComment(pdmCommentInputExpanded.value, pdmCommentInputExpanded);
    });

    pdmCommentInputExpanded.addEventListener('keypress', (e) => {
      if (e.key === 'Enter') {
        e.preventDefault();
        postComment(pdmCommentInputExpanded.value, pdmCommentInputExpanded);
      }
    });

    const formatTimeAgo = (date) => {
      const seconds = Math.floor((new Date() - date) / 1000);
      if (seconds < 60) return 'baru saja';
      const minutes = Math.floor(seconds / 60);
      if (minutes < 60) return `${minutes} menit lalu`;
      const hours = Math.floor(minutes / 60);
      if (hours < 24) return `${hours} jam lalu`;
      const days = Math.floor(hours / 24);
      if (days < 7) return `${days} hari lalu`;
      return date.toLocaleDateString('id-ID');
    };

    const escapeHtml = (text) => {
      const div = document.createElement('div');
      div.textContent = text;
      return div.innerHTML;
    };

    const authUserId = {{ auth()->id() ?? '0' }};
  });
</script>
@endsection
