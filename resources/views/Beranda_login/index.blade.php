@extends('layouts.app')

@section('content')
<style>
  .hm { max-width: 760px; margin: 0 auto; padding-bottom: 5.5rem; }

  .hm-search {
    display: flex; gap: .55rem; padding: .55rem;
    border-radius: 18px; margin-bottom: .9rem;
    background: var(--card);
    border: 1px solid var(--line);
    box-shadow: var(--glass-shadow);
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
  .hm-desc { margin: 0; color: var(--text); font-size: .95rem; line-height: 1.5; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; white-space: pre-wrap; }
  .hm-meta {
    display: flex; flex-wrap: wrap; gap: .45rem .85rem;
    font-size: .8rem; color: var(--muted); align-items: center;
    margin-top: .4rem;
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
  .pdm-comment-username-link {
    position: relative;
    display: inline-block;
    transition: color .2s ease;
  }
  .pdm-comment-username-link::after {
    content: '';
    position: absolute;
    left: 0; right: 0; bottom: -2px;
    height: 1.5px;
    background: var(--aurora);
    transform: scaleX(0);
    transform-origin: left;
    transition: transform .25s cubic-bezier(.22, 1, .36, 1);
  }
  .pdm-comment-username-link:hover {
    color: var(--accent) !important;
  }
  .pdm-comment-username-link:hover::after {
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
    background: var(--card-solid); border: 0;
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

  .pdm-toggle-view {
    position: absolute;
    top: 1rem;
    right: 1rem;
    background: rgba(0, 0, 0, 0.6);
    border: 0;
    color: #fff;
    cursor: pointer;
    font-size: 0.85rem;
    padding: 0.5rem 1rem;
    border-radius: 8px;
    z-index: 10001;
    white-space: nowrap;
  }

  .pdm-toggle-view:hover {
    background: rgba(0, 0, 0, 0.8);
  }

  .pdm-close {
    position: fixed;
    top: 1rem;
    right: 1rem;
    background: rgba(0, 0, 0, 0.4);
    border: 0;
    color: #fff;
    cursor: pointer;
    font-size: 1.2rem;
    padding: 0;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 10001;
  }

  .pdm-close:hover {
    opacity: 0.6;
  }

  .pdm-details-view {
    flex: 1;
    overflow-y: auto;
    padding: 1.2rem;
    display: none;
  }

  .pdm-details-view::-webkit-scrollbar {
    width: 0;
    display: none;
  }

  .pdm-details-view {
    -ms-overflow-style: none;
    scrollbar-width: none;
  }

  .pdm-details-view.show {
    display: block;
  }

  .pdm-details-view.show ~ .pdm-comments-expanded,
  .pdm-details-view.show ~ .pdm-comment-input-wrapper {
    display: none !important;
  }

  .pdm-details-title {
    font-size: 1.3rem;
    font-weight: 700;
    color: var(--text);
    margin-bottom: 0.8rem;
  }

  .pdm-details-desc {
    font-size: 0.95rem;
    color: var(--muted);
    line-height: 1.5;
    margin-bottom: 0.8rem;
    word-wrap: break-word;
    overflow-wrap: break-word;
    white-space: pre-wrap;
  }

  .pdm-details-location {
    font-size: 0.9rem;
    color: var(--text);
    margin-bottom: 0.8rem;
    display: flex;
    align-items: center;
    gap: 0.4rem;
  }

  .pdm-details-rating {
    font-size: 0.95rem;
    color: var(--text);
    display: flex;
    align-items: center;
    gap: 0.3rem;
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
    margin-bottom: 1.15rem;
  }

  .pdm-comment-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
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
    border: 0;
    padding: 0.5rem 0.75rem;
    border-radius: 12px;
    font-size: 0.86rem;
    line-height: 1.45;
    margin-bottom: 0.3rem;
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

  @media (min-width: 769px) {
    .post-detail-modal {
      max-width: 1040px;
      width: 94vw;
      height: min(88vh, 720px);
      display: flex !important;
      flex-direction: row !important;
      overflow: hidden;
    }
    .post-detail-overlay:not(.show),
    .post-detail-overlay:not(.show) * {
      pointer-events: none !important;
    }
    .pdm-header {
      flex: 1.15;
      min-width: 0;
      height: 100% !important;
      background: #0f172a;
      overflow: hidden;
      position: relative;
    }
    .pdm-carousel-track {
      display: flex !important;
      justify-content: flex-start !important;
      width: 100% !important;
      height: 100% !important;
    }
    .pdm-carousel-track img {
      width: 100% !important;
      height: 100% !important;
      max-width: 100% !important;
      flex: 0 0 100% !important;
      object-fit: contain !important;
    }
    .pdm-right {
      flex: 1;
      min-width: 0;
      height: 100%;
      display: flex;
      flex-direction: column;
      background: var(--card-solid);
      border-left: 1px solid var(--line);
    }
    .pdm-right-header {
      display: flex;
      align-items: center;
      gap: .7rem;
      padding: .9rem 1.1rem;
      border-bottom: 1px solid var(--line);
      background: var(--card-solid);
      flex: none;
    }
    .pdm-body {
      display: none !important;
    }
    .pdm-comments {
      display: none !important;
    }
    .pdm-comments-expanded {
      position: static !important;
      flex: 1 !important;
      min-height: 0 !important;
      height: auto !important;
      max-height: none !important;
      display: flex !important;
      flex-direction: column !important;
      transform: none !important;
      background: transparent !important;
      padding: 0 !important;
    }
    .post-detail-overlay.show .pdm-comments-expanded {
      opacity: 1 !important;
      visibility: visible !important;
    }
    .pdm-comments-expanded-header {
      display: none !important;
    }
    .pdm-comments-list {
      flex: 1 !important;
      min-height: 0 !important;
      display: block !important;
      overflow-y: auto !important;
      padding: .85rem 1.1rem;
    }
    .pdm-comment-input-wrapper {
      flex: none;
      border-top: 1px solid var(--line);
      padding: .75rem 1.1rem;
      margin: 0 !important;
      background: var(--card-solid);
    }
  }

  .confirm-overlay {
    position: fixed;
    inset: 0;
    z-index: 10002;
    display: grid;
    place-items: center;
    padding: 1rem;
    background: rgb(20 20 43 / .35);
    backdrop-filter: blur(4px);
    opacity: 0;
    visibility: hidden;
    transition: opacity .25s, visibility .25s;
  }
  .confirm-overlay.show {
    opacity: 1;
    visibility: visible;
  }
  .confirm-box {
    width: 100%;
    max-width: 380px;
    padding: 1.6rem;
    text-align: center;
    background: var(--card);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    border: 1px solid var(--line);
    border-radius: 20px;
    box-shadow: var(--glass-shadow);
    transform: translateY(16px) scale(.96);
    transition: transform .3s cubic-bezier(.2,.8,.2,1);
  }
  .confirm-overlay.show .confirm-box {
    transform: none;
  }
  .confirm-box h2 {
    margin: 0 0 .5rem;
    font-size: 1.25rem;
    color: var(--text);
  }
  .confirm-box p {
    margin: 0 0 1.3rem;
    color: var(--muted);
    font-size: .92rem;
    line-height: 1.5;
  }
  .confirm-actions {
    display: flex;
    gap: .7rem;
  }
  .confirm-actions button {
    flex: 1;
    padding: .75rem;
    border-radius: 14px;
    font-weight: 600;
    cursor: pointer;
    font-family: inherit;
    font-size: .95rem;
  }
  .confirm-back {
    background: var(--card-solid);
    color: var(--text);
    border: 1px solid var(--line);
  }
  .confirm-delete {
    background: #e5484d;
    color: #fff;
    border: 0;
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
      <article class="hm-card" data-user-id="{{ $p->user_id }}" data-username="{{ $p->user->username }}">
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
                <button class="pdm-dropdown-item" data-action="edit"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px; margin-right:6px;"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>Edit deskripsi</button>
                <button class="pdm-dropdown-item danger" data-action="delete"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px; margin-right:6px;"><path d="M3 6h18M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>Hapus postingan</button>
              @else
                <button class="pdm-dropdown-item" data-action="report"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px; margin-right:6px;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>Laporkan postingan</button>
                <button class="pdm-dropdown-item" data-action="view-profile"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px; margin-right:6px;"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>Lihat profil</button>
                <button class="pdm-dropdown-item" data-action="chat"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#0d9488" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px; margin-right:6px;"><path d="M4 5h14a3 3 0 0 1 3 3v8a3 3 0 0 1-3 3H9a3 3 0 0 1-3-3V8.5L3.5 6A.7.7 0 0 1 4 5z"/><path d="M10 10h7"/><path d="M10 14h5"/></svg>Chat pribadi</button>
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

        <div class="hm-body" data-post-id="{{ $p->id }}">
          <div class="hm-body-clickable">
            <div class="hm-badge-row">
              <span class="hm-badge {{ $p->jenis }}" style="flex:none; font-size:.75rem; padding:.2rem .5rem; border-radius:6px; display:inline-block;">{{ $p->jenis === 'ditemukan' ? 'Barang Temuan' : 'Barang Hilang' }}</span>
              <div style="display:flex; align-items:center; gap:.25rem;">
                <button type="button" class="hm-comment-btn js-open-comments" data-post-id="{{ $p->id }}" title="Komentar">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/></svg>
                  <span>{{ $p->comments()->count() }}</span>
                </button>
                @php $isSaved = \Illuminate\Support\Facades\DB::table('saved_posts')->where('user_id', auth()->id())->where('post_id', $p->id)->exists(); @endphp
                <button type="button" class="hm-comment-btn js-save-post {{ $isSaved ? 'saved' : '' }}" data-post-id="{{ $p->id }}" title="Simpan postingan" style="{{ $isSaved ? 'color:var(--accent);' : '' }}">
                  <svg viewBox="0 0 24 24" fill="{{ $isSaved ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:20px; height:20px;"><path d="M6 4h12v16l-6-4-6 4V4z"/></svg>
                </button>
              </div>
            </div>
            <h3 class="hm-title">{{ $p->judul }}</h3>
            <div style="position:relative;">
              <p class="hm-desc js-desc-text">{{ $p->deskripsi }}@if($p->is_edited)<span style="font-size:.7rem; color:var(--muted); margin-left:4px;">(edited)</span>@endif</p>
              <span class="js-desc-toggle" style="display:none; color:var(--accent); cursor:pointer; font-size:.88rem; font-weight:600; margin-top:.3rem;">see more</span>
            </div>
          </div>
          <div class="hm-meta">
            @if ($p->lokasi_nama)<span style="display:inline-flex; align-items:center; gap:.3rem;"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>Lokasi: {{ $p->lokasi_nama }}</span>@endif
            @if ($p->latitude && $p->longitude)
              <button type="button" class="js-view-map" data-lat="{{ $p->latitude }}" data-lng="{{ $p->longitude }}" data-label="{{ $p->lokasi_nama ?: $p->judul }}" style="background:none; border:0; padding:0; color:var(--accent); font-weight:600; cursor:pointer; font-size:inherit;">Lihat Peta</button>
            @endif
            @php
              $rStats = \Illuminate\Support\Facades\DB::table('post_ratings')->where('post_id', $p->id)->selectRaw('AVG(rating) as avg_rating, COUNT(*) as total')->first();
              $rAvg = number_format((float) ($rStats->avg_rating ?? 0), 1);
              $rCount = (int) ($rStats->total ?? 0);
              $myRating = $p->user_id !== auth()->id()
                ? (int) (\Illuminate\Support\Facades\DB::table('post_ratings')->where('post_id', $p->id)->where('user_id', auth()->id())->value('rating') ?? 0)
                : 0;
            @endphp
            <div class="hm-rating" data-post-id="{{ $p->id }}" style="margin-left:auto; display:inline-flex; align-items:center; gap:.3rem; position:relative; z-index:2;">
              <div style="display:inline-flex; align-items:center; gap:1px; line-height:1;">
                @for ($s = 1; $s <= 5; $s++)
                  @if ($p->user_id !== auth()->id())
                    <button type="button" class="js-rate-star" data-post-id="{{ $p->id }}" data-star="{{ $s }}" title="Beri rating {{ $s }}" style="background:none; border:0; padding:0 1px; cursor:pointer !important; user-select:none; font-size:1.05rem; line-height:1; display:inline-flex; align-items:center; justify-content:center; color:{{ $s <= $myRating ? '#f59e0b' : '#cbd5e1' }};">★</button>
                  @else
                    <span style="font-size:1.05rem; line-height:1; display:inline-flex; align-items:center; justify-content:center; color:{{ $s <= round((float)$rAvg) ? '#f59e0b' : '#cbd5e1' }}; user-select:none;">★</span>
                  @endif
                @endfor
              </div>
              <span class="js-rating-text" style="font-size:.85rem; font-weight:600; color:var(--text); display:inline-flex; align-items:center; line-height:1; gap:.25rem;">{{ $rAvg }}<span style="color:#f59e0b; font-size:1rem; display:inline-flex; align-items:center;">★</span><span style="font-weight:400; color:var(--muted);">({{ $rCount }})</span></span>
            </div>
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
      <button type="button" class="pdm-toggle-view" id="pdmToggleView">Lihat Komentar</button>
      <button type="button" class="pdm-close" id="closePdm" aria-label="Tutup">✕</button>
    </div>
    <div class="pdm-right">
      <div class="pdm-right-header">
        <div class="hm-avatar" id="pdmUserAvatar" style="width:36px; height:36px; font-size:.9rem;"></div>
        <div style="min-width:0; flex:1; line-height:1.2;">
          <div id="pdmUserName" style="font-weight:700; font-size:.92rem; color:var(--text); white-space:nowrap; overflow:hidden; text-overflow:ellipsis;"></div>
          <div id="pdmUserSub" style="font-size:.76rem; color:var(--muted);"></div>
        </div>
        <span class="hm-badge" id="pdmBadge" style="flex:none; font-size:.72rem; padding:.2rem .5rem; border-radius:6px;"></span>
        <div class="hm-menu" id="pdmMenu" style="position:relative;">
          <button class="hm-menu-btn" id="pdmMenuBtn">
            <svg xmlns="http://www.w3.org/2000/svg" style="width: 1.2em;height: 1.2em;vertical-align: middle;fill: var(--muted);overflow: hidden;" viewBox="0 0 24 24"><circle cx="12" cy="6" r="2"/><circle cx="12" cy="12" r="2"/><circle cx="12" cy="18" r="2"/></svg>
          </button>
          <div class="pdm-dropdown" id="pdmDropdown"></div>
        </div>
      </div>

      <div class="pdm-details-view" id="pdmDetailsView">
        <h2 class="pdm-details-title" id="pdmDetailsTitle"></h2>
        <p class="pdm-details-desc" id="pdmDetailsDesc"></p>
        <div class="pdm-details-location" id="pdmDetailsLocation"></div>
        <div id="pdmDetailsMapContainer" style="display:none; margin-top:1rem;">
          <div id="pdmDetailsMap" style="width:100%; height:250px; border-radius:12px; overflow:hidden;"></div>
          <a id="pdmDetailsGoogleMapsLink" target="_blank" rel="noopener" style="display:inline-block; margin-top:.5rem; color:var(--accent); font-weight:600; font-size:.9rem; text-decoration:none;">Buka di Google Maps →</a>
        </div>
        <div class="pdm-details-rating" id="pdmDetailsRating" style="margin-top:1rem;"></div>
      </div>

      <div class="pdm-body" style="display:none;">
        <h2 class="pdm-title" id="pdmTitle"></h2>
        <p class="pdm-desc" id="pdmDesc"></p>
        <button type="button" class="pdm-show-more" id="pdmShowMore" style="display:none;"></button>
        <div class="pdm-location" id="pdmLocation"></div>
        <div id="pdmMapContainer" style="display:none;"><div id="pdmMap"></div></div>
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
      </div>
      <div id="pdmReplyBanner" style="display:none; padding:.45rem 1.1rem; font-size:.8rem; color:var(--muted); background:var(--accent-soft); border-top:1px solid var(--line); align-items:center; justify-content:space-between;">
        <span>Membalas <b id="pdmReplyToName" style="color:var(--accent);"></b></span>
        <button type="button" id="pdmCancelReply" style="background:none; border:0; color:var(--muted); cursor:pointer; font-size:.9rem;">✕</button>
      </div>
      <div class="pdm-comment-input-wrapper">
        @php $me = auth()->user(); @endphp
        <div class="hm-avatar" style="width:32px; height:32px; font-size:.8rem; flex:none; pointer-events:none; user-select:none; @if($me->avatar) background:url('{{ asset('storage/'.$me->avatar) }}') center/cover; @endif">
          @unless($me->avatar) {{ strtoupper(mb_substr($me->name, 0, 1)) }} @endunless
        </div>
        <input type="text" class="pdm-comment-input" id="pdmCommentInputExpanded" placeholder="Tambahkan komentar...">
        <button type="button" class="pdm-comment-send" id="pdmCommentSendExpanded" aria-label="Kirim">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/></svg>
        </button>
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

<div class="post-detail-overlay" id="mapOverlay" aria-hidden="true" style="z-index:310;pointer-events:none;">
  <div class="map-modal" style="pointer-events:auto;">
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
  (() => {
    console.log('IIFE started');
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
      const username = card.dataset.username || '';
      const isOwner = userId === '{{ auth()->id() }}';
      const mapButton = card.querySelector('.js-view-map');
      const latitude = mapButton?.dataset.lat || '';
      const longitude = mapButton?.dataset.lng || '';
      
      const userName = card.querySelector('.hm-user-name')?.textContent?.trim() || '';
      const userSub = card.querySelector('.hm-user-sub')?.textContent?.trim() || '';
      const avatarEl = card.querySelector('.hm-avatar');
      const userAvatarBg = avatarEl?.style.background || '';
      const userInitial = avatarEl?.textContent?.trim() || '';

      const ratingWrap = card.querySelector('.hm-rating');
      const ratingText = ratingWrap?.querySelector('.js-rating-text')?.textContent?.trim() || '';
      const ratingAvg = ratingText.split('★')[0]?.trim() || 'N/A';
      const ratingCount = ratingText.match(/\((\d+)\)/)?.[1] || '0';
      const userRating = Array.from(ratingWrap?.querySelectorAll('.js-rate-star') || []).filter(s => s.style.color === 'rgb(245, 158, 11)').length;

      postDataMap.set(postId, { judul, deskripsi, lokasi, images, jenis, isOwner, userId, username, latitude, longitude, userName, userSub, userAvatarBg, userInitial, rating_avg: ratingAvg, rating_count: ratingCount, user_rating: userRating });
    });

    document.querySelectorAll('.js-rate-star').forEach(btn => {
      btn.addEventListener('click', async (e) => {
        e.stopPropagation();
        const postId = btn.dataset.postId;
        const rating = Number(btn.dataset.star);
        const res = await fetch(`/posting/${postId}/rating`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
          },
          body: JSON.stringify({ rating })
        });
        if (!res.ok) return;
        const data = await res.json();
        const wrap = btn.closest('.hm-rating');
        wrap?.querySelectorAll('.js-rate-star').forEach(starBtn => {
          starBtn.style.color = Number(starBtn.dataset.star) <= data.user_rating ? '#f59e0b' : '#cbd5e1';
        });
        const txt = wrap?.querySelector('.js-rating-text');
        if (txt) {
          txt.innerHTML = `${data.avg}<span style="color:#f59e0b; font-size:1rem; display:inline-flex; align-items:center;">★</span><span style="font-weight:400; color:var(--muted);">(${data.count})</span>`;
        }
      });
    });

    document.querySelectorAll('.js-save-post').forEach(btn => {
      btn.addEventListener('click', async (e) => {
        e.stopPropagation();
        const postId = btn.dataset.postId;
        const res = await fetch(`/tersimpan/${postId}`, {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
          }
        });
        if (!res.ok) return;
        const data = await res.json();
        const svg = btn.querySelector('svg');
        if (data.saved) {
          btn.style.color = 'var(--accent)';
          svg?.setAttribute('fill', 'currentColor');
        } else {
          btn.style.color = '';
          svg?.setAttribute('fill', 'none');
        }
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
          showDeleteModal(postId);
        } else if (action === 'edit') {
          showEditPostModal(postId);
        } else if (action === 'report') {
          window.openReportModal('post', postId);
        } else if (action === 'view-profile') {
          if (post.username) window.location.href = `/u/${encodeURIComponent(post.username)}?from=beranda`;
        } else if (action === 'chat') {
          if (post.username) window.location.href = `/chat/${encodeURIComponent(post.username)}`;
        }
        
        document.querySelectorAll('.pdm-dropdown').forEach(d => d.classList.remove('show'));
      });
    });

    let pendingEditPostId = null;

    const showEditPostModal = (postId) => {
      const card = document.querySelector(`.hm-card[data-user-id] .hm-menu[data-post-id="${postId}"]`)?.closest('.hm-card');
      const descEl = card?.querySelector('.js-desc-text');
      const currentDesc = descEl?.textContent || '';
      const mapBtn = card?.querySelector('.js-view-map');
      const currentLat = mapBtn?.dataset.lat || '';
      const currentLng = mapBtn?.dataset.lng || '';
      
      pendingEditPostId = postId;
      document.getElementById('editPostInput').value = currentDesc;
      document.getElementById('editPostLat').value = currentLat;
      document.getElementById('editPostLng').value = currentLng;
      document.getElementById('editPostModal').classList.add('show');
      document.getElementById('editPostModal').setAttribute('aria-hidden', 'false');
    };

    const hideEditPostModal = () => {
      console.log('hideEditPostModal called');
      pendingEditPostId = null;
      const modal = document.getElementById('editPostModal');
      console.log('Modal element:', modal);
      modal.classList.remove('show');
      modal.setAttribute('aria-hidden', 'true');
      console.log('Modal classes after:', modal.className);
    };

    const updatePostDeskripsi = async (postId, deskripsi, latitude, longitude) => {
      try {
        const payload = { deskripsi };
        if (latitude && longitude) {
          payload.latitude = parseFloat(latitude);
          payload.longitude = parseFloat(longitude);
        }
        
        const response = await fetch(`/posting/${postId}`, {
          method: 'PUT',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
            'Accept': 'application/json',
          },
          body: JSON.stringify(payload),
        });

        const data = await response.json();
        if (data.success) {
          location.reload();
        }
      } catch (error) {
        console.error('Error updating post:', error);
        showToast('Gagal mengedit postingan');
      }
    };

    document.getElementById('cancelEditPost')?.addEventListener('click', (e) => {
      e.stopPropagation();
      hideEditPostModal();
    });
    document.getElementById('editPostModal')?.addEventListener('click', (e) => {
      if (e.target.id === 'editPostModal') hideEditPostModal();
    });
    
    document.getElementById('useCurrentLocation')?.addEventListener('click', (e) => {
      e.stopPropagation();
      const btn = document.getElementById('useCurrentLocation');
      if (!navigator.geolocation) {
        showToast('Geolocation tidak didukung di browser ini');
        return;
      }
      
      btn.textContent = '⏳ Mendapatkan lokasi...';
      btn.disabled = true;
      
      navigator.geolocation.getCurrentPosition(
        (position) => {
          document.getElementById('editPostLat').value = position.coords.latitude.toFixed(6);
          document.getElementById('editPostLng').value = position.coords.longitude.toFixed(6);
          btn.textContent = '📍 Gunakan Lokasi Saat Ini';
          btn.disabled = false;
          showToast('Lokasi berhasil didapatkan');
        },
        (error) => {
          btn.textContent = '📍 Gunakan Lokasi Saat Ini';
          btn.disabled = false;
          if (error.code === error.PERMISSION_DENIED) {
            showToast('Izin akses lokasi ditolak');
          } else if (error.code === error.POSITION_UNAVAILABLE) {
            showToast('Lokasi tidak tersedia');
          } else {
            showToast('Gagal mendapatkan lokasi');
          }
        },
        { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
      );
    });
    
    document.getElementById('confirmEditPost')?.addEventListener('click', async () => {
      if (!pendingEditPostId) return;
      const desc = document.getElementById('editPostInput').value.trim();
      const lat = document.getElementById('editPostLat').value.trim();
      const lng = document.getElementById('editPostLng').value.trim();
      
      if (!desc) {
        showToast('Deskripsi tidak boleh kosong');
        return;
      }
      
      if ((lat && !lng) || (!lat && lng)) {
        showToast('Latitude dan Longitude harus diisi keduanya atau kosongkan keduanya');
        return;
      }
      
      if (lat && lng) {
        const latNum = parseFloat(lat);
        const lngNum = parseFloat(lng);
        if (isNaN(latNum) || isNaN(lngNum)) {
          showToast('Format koordinat tidak valid');
          return;
        }
        if (latNum < -90 || latNum > 90 || lngNum < -180 || lngNum > 180) {
          showToast('Koordinat diluar jangkauan yang valid');
          return;
        }
      }
      
      await updatePostDeskripsi(pendingEditPostId, desc, lat, lng);
      hideEditPostModal();
    });

    let pendingDeleteTarget = null; // { id, isComment }

    const showDeleteModal = (id, isComment = false) => {
      pendingDeleteTarget = { id, isComment };
      const titleEl = document.querySelector('#confirmDeleteModal h2');
      const descEl = document.querySelector('#confirmDeleteModal p');
      if (titleEl) titleEl.textContent = isComment ? 'Hapus pesan ini?' : 'Hapus postingan ini?';
      if (descEl) descEl.textContent = isComment ? 'Pesan yang dihapus tidak dapat dikembalikan.' : 'Postingan yang dihapus tidak dapat dikembalikan.';
      document.getElementById('confirmDeleteModal').classList.add('show');
      document.getElementById('confirmDeleteModal').setAttribute('aria-hidden', 'false');
    };

    const hideDeleteModal = () => {
      pendingDeleteTarget = null;
      document.getElementById('confirmDeleteModal').classList.remove('show');
      document.getElementById('confirmDeleteModal').setAttribute('aria-hidden', 'true');
    };

    document.getElementById('cancelDelete')?.addEventListener('click', hideDeleteModal);
    document.getElementById('confirmDeleteModal')?.addEventListener('click', (e) => {
      if (e.target.id === 'confirmDeleteModal') hideDeleteModal();
    });
    document.getElementById('confirmDelete')?.addEventListener('click', async () => {
      if (!pendingDeleteTarget) return;
      const { id, isComment } = pendingDeleteTarget;
      if (isComment) {
        await deleteComment(id);
      } else {
        await deletePost(id);
      }
      hideDeleteModal();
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
          setTimeout(() => location.reload(), 500);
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
    const pdmToggleView = document.getElementById('pdmToggleView');
    const pdmDetailsView = document.getElementById('pdmDetailsView');
    const pdmCommentsExpanded = document.getElementById('pdmCommentsExpanded');
    const pdmCommentInputWrapper = document.querySelector('.pdm-comment-input-wrapper');
    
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

    const resetPdmView = () => {
      pdModal.classList.remove('expanded');
      pdmDetailsView.classList.remove('show');
      pdmCommentsExpanded.style.display = '';
      pdmCommentInputWrapper.style.display = '';
      pdmToggleView.textContent = 'Lihat Komentar';
    };

    pdmToggleView.addEventListener('click', (e) => {
      e.stopPropagation();
      const isExpanded = pdModal.classList.contains('expanded');
      const isShowingDetails = pdmDetailsView.classList.contains('show');

      if (!isExpanded && !isShowingDetails) {
        // Show comments
        pdModal.classList.add('expanded');
        pdmDetailsView.classList.remove('show');
        pdmCommentsExpanded.style.display = '';
        pdmCommentInputWrapper.style.display = '';
        pdmToggleView.textContent = 'Lihat Deskripsi';
      } else if (isExpanded && !isShowingDetails) {
        // Switch to details
        pdModal.classList.remove('expanded');
        pdmDetailsView.classList.add('show');
        pdmCommentsExpanded.style.display = 'none';
        pdmCommentInputWrapper.style.display = 'none';
        pdmToggleView.textContent = 'Lihat Komentar';
        setTimeout(() => {
          const pdmDetailsMap = document.getElementById('pdmDetailsMap');
          if (pdmDetailsMap?._leaflet_map) pdmDetailsMap._leaflet_map.invalidateSize();
        }, 100);
      } else {
        // Back to comments
        pdmDetailsView.classList.remove('show');
        pdmCommentsExpanded.style.display = '';
        pdmCommentInputWrapper.style.display = '';
        pdModal.classList.add('expanded');
        pdmToggleView.textContent = 'Lihat Deskripsi';
      }
    });

    const openPostDetail = (postId, forceComments = false) => {
      currentPostId = postId;
      const data = postDataMap.get(postId);
      if (!data) return;

      pdmTrack.innerHTML = '';
      pdmDots.innerHTML = '';
      pdmTrack.style.transform = 'translateX(0)';
      pdCurrentIndex = 0;
      pdImages = data.images;
      resetPdmView();

      if (forceComments) {
        pdModal.classList.add('expanded');
        pdmDetailsView.classList.remove('show');
        pdmCommentsExpanded.style.display = '';
        pdmCommentInputWrapper.style.display = '';
        pdmToggleView.textContent = 'Lihat Deskripsi';
      }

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
      const uNameEl = document.getElementById('pdmUserName');
      const uSubEl = document.getElementById('pdmUserSub');
      const uAvaEl = document.getElementById('pdmUserAvatar');
      if (uNameEl) uNameEl.textContent = data.userName;
      if (uSubEl) uSubEl.textContent = data.userSub;
      if (uAvaEl) {
        uAvaEl.style.background = data.userAvatarBg || 'var(--aurora)';
        uAvaEl.textContent = data.userAvatarBg ? '' : data.userInitial;
      }
      
      pdmBadge.textContent = data.jenis === 'ditemukan' ? 'Barang Temuan' : 'Barang Hilang';
      pdmBadge.className = `hm-badge ${data.jenis}`;
      
      pdmDropdown.innerHTML = '';
      if (data.isOwner) {
        pdmDropdown.innerHTML = '<button class="pdm-dropdown-item danger" data-action="delete" data-post-id="' + postId + '"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px; margin-right:6px;"><path d="M3 6h18M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>Hapus postingan</button>';
      } else {
        pdmDropdown.innerHTML = `
          <button class="pdm-dropdown-item" data-action="report" data-post-id="${postId}"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px; margin-right:6px;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>Laporkan postingan</button>
          <button class="pdm-dropdown-item" data-action="view-profile" data-post-id="${postId}"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px; margin-right:6px;"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>Lihat profil</button>
          <button class="pdm-dropdown-item" data-action="chat" data-post-id="${postId}"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#0d9488" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px; margin-right:6px;"><path d="M4 5h14a3 3 0 0 1 3 3v8a3 3 0 0 1-3 3H9a3 3 0 0 1-3-3V8.5L3.5 6A.7.7 0 0 1 4 5z"/><path d="M10 10h7"/><path d="M10 14h5"/></svg>Chat pribadi</button>
        `;
      }
      
      pdmDropdown.querySelectorAll('.pdm-dropdown-item').forEach(item => {
        item.addEventListener('click', (e) => {
          e.stopPropagation();
          const action = item.dataset.action;
          const pid = item.dataset.postId;
          
          if (action === 'delete') {
            showDeleteModal(pid);
            pdmDropdown.classList.remove('show');
          } else if (action === 'report') {
            window.openReportModal('post', pid);
            pdmDropdown.classList.remove('show');
          } else if (action === 'view-profile') {
            const p = postDataMap.get(pid);
            if (p?.username) window.location.href = `/u/${encodeURIComponent(p.username)}?from=beranda`;
          } else if (action === 'chat') {
            const p = postDataMap.get(pid);
            if (p?.username) window.location.href = `/chat/${encodeURIComponent(p.username)}`;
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

        // Update details view
        document.getElementById('pdmDetailsTitle').textContent = data.judul;
        document.getElementById('pdmDetailsDesc').textContent = data.deskripsi;
        document.getElementById('pdmDetailsLocation').innerHTML = `<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg> ${data.lokasi || 'Lokasi tidak tersedia'}`;
        
        console.log('Rating debug - isOwner:', data.isOwner, 'userId:', data.userId, 'authId:', '{{ auth()->id() }}');
        const detailsRating = document.getElementById('pdmDetailsRating');
        const ratingNum = parseFloat(data.rating_avg) || 0;
        const roundedRating = Math.round(ratingNum);
        
        let displayStarsHtml = '<div style="display:flex;gap:2px;">';
        for (let i = 1; i <= 5; i++) {
          const color = i <= roundedRating ? '#f59e0b' : '#cbd5e1';
          displayStarsHtml += `<span style="font-size:1.2rem;color:${color};line-height:1;">★</span>`;
        }
        displayStarsHtml += '</div>';
        
        if (data.isOwner) {
          detailsRating.innerHTML = `
            <div style="font-size:.9rem;color:var(--muted);margin-bottom:.5rem;">Rating</div>
            <div style="display:flex;align-items:center;justify-content:space-between;width:100%;">
              ${displayStarsHtml}
              <span style="font-size:.95rem;color:var(--text);">${data.rating_avg} <span style="color:#f59e0b">★</span> (${data.rating_count})</span>
            </div>`;
        } else {
          let interactiveStarsHtml = '<div style="font-size:.9rem;color:var(--muted);margin-bottom:.5rem;">Beri Rating</div><div style="display:flex;align-items:center;justify-content:space-between;width:100%;"><div style="display:flex;gap:2px;">';
          for (let i = 1; i <= 5; i++) {
            const color = i <= data.user_rating ? '#f59e0b' : '#cbd5e1';
            interactiveStarsHtml += `<button type="button" class="js-pdm-rate-star" data-star="${i}" style="background:none;border:0;padding:0;cursor:pointer;font-size:1.2rem;color:${color};line-height:1;">★</button>`;
          }
          interactiveStarsHtml += `</div></div><div style="display:flex;align-items:center;justify-content:space-between;width:100%;margin-top:.5rem;">${displayStarsHtml}<span class="pdm-rating-text" style="font-size:.95rem;color:var(--text);">${data.rating_avg} <span style="color:#f59e0b">★</span> (${data.rating_count})</span></div>`;
          detailsRating.innerHTML = interactiveStarsHtml;

          detailsRating.querySelectorAll('.js-pdm-rate-star').forEach(btn => {
            btn.addEventListener('click', async () => {
              const rating = Number(btn.dataset.star);
              const res = await fetch(`/posting/${postId}/rating`, {
                method: 'POST',
                headers: {
                  'Content-Type': 'application/json',
                  'X-CSRF-TOKEN': '{{ csrf_token() }}',
                  'Accept': 'application/json'
                },
                body: JSON.stringify({ rating })
              });
              if (!res.ok) return;
              const result = await res.json();
              detailsRating.querySelectorAll('.js-pdm-rate-star').forEach(s => {
                s.style.color = Number(s.dataset.star) <= result.user_rating ? '#f59e0b' : '#cbd5e1';
              });
              detailsRating.querySelector('.pdm-rating-text').innerHTML = `${result.avg} <span style="color:#f59e0b">★</span> (${result.count})`;
              
              const roundedNew = Math.round(parseFloat(result.avg) || 0);
              const displayStars = detailsRating.querySelectorAll('div:last-child > div:first-child span');
              displayStars.forEach((star, idx) => {
                star.style.color = (idx + 1) <= roundedNew ? '#f59e0b' : '#cbd5e1';
              });
              
              const mapData = postDataMap.get(postId);
              if (mapData) {
                mapData.rating_avg = result.avg;
                mapData.rating_count = result.count;
                mapData.user_rating = result.user_rating;
              }
            });
          });
        }

        const pdmDetailsMapContainer = document.getElementById('pdmDetailsMapContainer');
        const pdmDetailsMap = document.getElementById('pdmDetailsMap');
        const pdmDetailsGoogleMapsLink = document.getElementById('pdmDetailsGoogleMapsLink');
        console.log('Details map - lat:', data.latitude, 'lng:', data.longitude);
        if (data.latitude && data.longitude) {
          pdmDetailsMapContainer.style.display = 'block';
          pdmDetailsGoogleMapsLink.href = `https://www.google.com/maps?q=${data.latitude},${data.longitude}`;
          if (!pdmDetailsMap._leaflet_id) {
            const detailsMap = L.map(pdmDetailsMap).setView([data.latitude, data.longitude], 15);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
              attribution: '© OpenStreetMap'
            }).addTo(detailsMap);
            L.marker([data.latitude, data.longitude]).addTo(detailsMap);
            pdmDetailsMap._leaflet_map = detailsMap;
            console.log('Details map created');
          } else {
            pdmDetailsMap._leaflet_map.setView([data.latitude, data.longitude], 15);
            console.log('Details map updated');
          }
          setTimeout(() => {
            if (pdmDetailsMap._leaflet_map) pdmDetailsMap._leaflet_map.invalidateSize();
          }, 100);
        } else {
          pdmDetailsMapContainer.style.display = 'none';
          console.log('No lat/lng, hiding details map');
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

      console.log('About to export openPostDetail');
      window.openPostDetail = (postId, forceComments = false) => {
          openPostDetail(postId, forceComments);
      };
      console.log('openPostDetail exported successfully');

      document.addEventListener('click', (e) => {
        const btn = e.target.closest('.js-open-comments');
        if (btn) {
          console.log('Comment button clicked, postId:', btn.dataset.postId);
          e.stopPropagation();
          e.preventDefault();
          openPostDetail(btn.dataset.postId, true);
        }
      });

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
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('from') === 'admin_laporan') {
          window.location.href = '{{ route('admin.laporan', ['tab' => 'postingan']) }}';
          return;
        }
        const backUrl = urlParams.get('back');
        if (backUrl) {
          window.location.href = backUrl;
          return;
        }
        pdOverlay.classList.remove('show');
        pdOverlay.setAttribute('aria-hidden', 'true');
        pdModal.classList.remove('expanded');
        pdmDetailsView.classList.remove('show');
        pdmCommentsExpanded.style.display = '';
        pdmCommentInputWrapper.style.display = '';
        pdmToggleView.textContent = 'Lihat Komentar';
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

    pdmInfo?.addEventListener('wheel', (e) => {
      e.preventDefault();
      pdmInfo.scrollTop += e.deltaY;
    }, { passive: false });

    const mapOverlay = document.getElementById('mapOverlay');
    const mapView = document.getElementById('mapView');
    const closeMapOverlay = document.getElementById('closeMapOverlay');
    let mapInstance = null;

    const openMapOverlay = (lat, lng, label) => {
      const cleanLabel = label.replace(/📍\s*/, '');
      const pdOverlay = document.getElementById('postDetailOverlay');
      if (pdOverlay) pdOverlay.style.display = 'none';
      
      mapOverlay.classList.add('show');
      mapOverlay.setAttribute('aria-hidden', 'false');
      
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
      const pdOverlay = document.getElementById('postDetailOverlay');
      if (pdOverlay && pdOverlay.classList.contains('show')) {
        pdOverlay.style.display = '';
      }
    };

    closeMapOverlay.addEventListener('click', closeMapOverlayFn);

    mapOverlay.addEventListener('click', (e) => {
      if (e.target === mapOverlay) closeMapOverlayFn();
    });

    const pdmCommentsListExpanded = document.getElementById('pdmCommentsListExpanded');
    const pdmCommentInputExpanded = document.getElementById('pdmCommentInputExpanded');
    const pdmCommentSendExpanded = document.getElementById('pdmCommentSendExpanded');

    let replyParentId = null;
    document.getElementById('pdmCancelReply')?.addEventListener('click', () => {
      replyParentId = null;
      const banner = document.getElementById('pdmReplyBanner');
      if (banner) banner.style.display = 'none';
    });

    let commentsData = [];

    async function fetchComments(postId) {
      if (pdmCommentsListExpanded) {
        pdmCommentsListExpanded.innerHTML = '<div style="text-align:center; padding:1.5rem; color:var(--muted); font-size:.9rem;">Memuat komentar...</div>';
      }
      try {
        const response = await fetch(`/api/posts/${postId}/comments`, {
          headers: { 'Accept': 'application/json' }
        });
        if (!response.ok) throw new Error(`HTTP ${response.status}`);
        const data = await response.json();
        commentsData = Array.isArray(data.comments) ? data.comments : [];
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

    // Auto-scroll disabled so hovering over top/bottom comments stays still

    const renderComment = (comment, isReply = false, repliesCount = 0) => {
      const userAvatar = comment.user.avatar 
        ? `<img src="/storage/${comment.user.avatar}" alt="${comment.user.name}">` 
        : comment.user.name.charAt(0).toUpperCase();
      
      const isOwner = comment.user.id === authUserId;
      const postData = postDataMap.get(String(currentPostId));
      const isCreator = postData && String(comment.user.id) === String(postData.userId);
      const isPostCreator = postData && String(authUserId) === String(postData.userId);
      const creatorLabel = isCreator ? ' <span style="font-weight:300; opacity:.75;">(Creator)</span>' : '';
      const replyLabel = comment.reply_to ? ` <span style="font-weight:400; color:var(--muted);">&gt; @${comment.reply_to}</span>` : '';
      const pinnedBadge = comment.is_pinned ? '<span style="font-size:.7rem; font-weight:600; color:var(--accent); background:var(--accent-soft); padding:1px 6px; border-radius:999px; margin-left:6px;">Disematkan</span>' : '';
      const timeAgo = formatTimeAgo(new Date(comment.created_at));
      const editedLabel = comment.is_edited ? '<span style="font-size:.7rem; color:var(--muted); margin-left:4px;">(edited)</span>' : '';
      const likes = comment.likes || 0;
      const dislikes = comment.dislikes || 0;
      const userVote = comment.user_vote || null;

      const pinBtn = isPostCreator
        ? `<button class="pdm-dropdown-item" data-action="pin"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#0d9488" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px; margin-right:6px;"><path d="M12 17v5"/><path d="M9 10.76a2 2 0 0 1-1.11 1.79l-1.78.9A2 2 0 0 0 5 15.24V16a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-.76a2 2 0 0 0-1.11-1.79l-1.78-.9A2 2 0 0 1 15 10.76V7a1 1 0 0 1 1-1 2 2 0 0 0 0-4H8a2 2 0 0 0 0 4 1 1 0 0 1 1 1z"/></svg>${comment.is_pinned ? 'Lepas sematan' : 'Sematkan pesan'}</button>`
        : '';
      const deleteBtn = (isOwner)
        ? `<button class="pdm-dropdown-item danger" data-action="delete"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px; margin-right:6px;"><path d="M3 6h18M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>Hapus pesan</button>`
        : '';

      const menuContent = isOwner
        ? `${pinBtn}<button class="pdm-dropdown-item" data-action="edit"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px; margin-right:6px;"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>Edit pesan</button>${deleteBtn}`
        : `${pinBtn}${deleteBtn}<button class="pdm-dropdown-item" data-action="report"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px; margin-right:6px;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>Laporkan pesan</button>`;
      
      return `
        <div class="pdm-comment" data-comment-id="${comment.id}" data-is-owner="${isOwner ? 'true' : 'false'}" style="${isReply ? 'margin-left:2.25rem; padding-left:.75rem; border-left:2px solid var(--line);' : ''}">
          <div class="pdm-comment-header">
            <div class="pdm-comment-user">
              <div class="pdm-comment-avatar">${userAvatar}</div>
              ${isOwner
            ? `<span class="pdm-comment-username">@${comment.user.username} <span style="font-weight:300; opacity:.75;">(Me)</span>${creatorLabel}${replyLabel}${pinnedBadge}</span>`
            : `<a href="/u/${comment.user.username}?from=komentar&post=${currentPostId}" class="pdm-comment-username pdm-comment-username-link" style="text-decoration:none; color:inherit;">@${comment.user.username}${creatorLabel}${replyLabel}${pinnedBadge}</a>`
          }
            </div>
            <div class="pdm-comment-meta">
              <div class="pdm-comment-menu" style="display:flex; align-items:center; gap:.35rem;">
                <span style="white-space:nowrap;">${timeAgo}</span>
              <button class="pdm-comment-report" data-comment-id="${comment.id}">
                  <svg xmlns="http://www.w3.org/2000/svg" style="width: 1em;height: 1em;vertical-align: middle;fill: var(--muted);overflow: hidden;" viewBox="0 0 24 24"><circle cx="12" cy="6" r="2"/><circle cx="12" cy="12" r="2"/><circle cx="12" cy="18" r="2"/></svg>
                </button>
                <div class="pdm-dropdown" id="pdmDropdown-${comment.id}">
                  ${menuContent}
                </div>
              </div>
            </div>
          </div>
          <div class="pdm-comment-bubble">${escapeHtml(comment.content)}${editedLabel}</div>
          <div class="pdm-comment-actions" style="display:flex; align-items:center; width:100%;">
            <div class="pdm-comment-vote" style="display:flex; align-items:center; width:100%; gap:.35rem;">
              <button class="pdm-vote-btn up ${userVote === 'like' ? 'active' : ''}" data-comment-id="${comment.id}" data-type="like">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px; margin-right:3px;"><path d="M7 10v12"/><path d="M15 5.88 14 10h5.83a2 2 0 0 1 1.92 2.56l-2.33 8A2 2 0 0 1 17.5 22H4a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2h2.76a2 2 0 0 0 1.79-1.11L12 2a3.13 3.13 0 0 1 3 3.88Z"/></svg>${likes}
              </button>
              <button class="pdm-vote-btn down ${userVote === 'dislike' ? 'active' : ''}" data-comment-id="${comment.id}" data-type="dislike">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px; margin-right:3px;"><path d="M17 14V2"/><path d="M9 18.12 10 14H4.17a2 2 0 0 1-1.92-2.56l2.33-8A2 2 0 0 1 6.5 2H20a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2h-2.76a2 2 0 0 0-1.79 1.11L12 22a3.13 3.13 0 0 1-3-3.88Z"/></svg>${dislikes}
              </button>
              <button type="button" class="pdm-comment-reply-btn" data-comment-id="${comment.id}" data-username="${comment.user.username}" style="background:none; border:0; color:var(--muted); font-size:.78rem; font-weight:600; cursor:pointer; padding:2px 6px;">Balas</button>
              ${!isReply && repliesCount > 0 ? `<button type="button" class="js-toggle-replies" data-target="replies-${comment.id}" data-count="${repliesCount}" style="background:none; border:0; color:var(--accent); font-size:.78rem; font-weight:600; cursor:pointer; padding:2px 6px;">Balasan (${repliesCount})</button>` : ''}
            </div>
          </div>
        </div>
      `;
    };

    const renderComments = () => {
      const topLevel = commentsData.filter(c => !c.parent_id).sort((a, b) => {
        if (Boolean(a.is_pinned) !== Boolean(b.is_pinned)) {
          return a.is_pinned ? -1 : 1;
        }
        const scoreA = (a.likes || 0) - (a.dislikes || 0);
        const scoreB = (b.likes || 0) - (b.dislikes || 0);
        return scoreB - scoreA;
      });

      if (topLevel.length === 0 && commentsData.length === 0) {
        pdmCommentsListExpanded.innerHTML = '<div class="pdm-no-comments">Belum ada komentar di postingan ini</div>';
        return;
      }

      const byId = new Map(commentsData.map(c => [String(c.id), c]));
      const getRootId = (c) => {
        let cur = c;
        const seen = new Set();
        while (cur.parent_id && byId.has(String(cur.parent_id)) && !seen.has(String(cur.id))) {
          seen.add(String(cur.id));
          cur = byId.get(String(cur.parent_id));
        }
        return String(cur.id);
      };

      const repliesByRoot = new Map();
      commentsData.filter(c => c.parent_id).forEach(r => {
        const rootId = getRootId(r);
        if (!repliesByRoot.has(rootId)) repliesByRoot.set(rootId, []);
        repliesByRoot.get(rootId).push(r);
      });

      const allComments = topLevel.map(c => {
        const list = (repliesByRoot.get(String(c.id)) || [])
          .sort((a, b) => new Date(a.created_at) - new Date(b.created_at));
        const repliesHtml = list.map(r => renderComment(r, true, 0)).join('');
        const repliesBox = list.length > 0
          ? `<div id="replies-${c.id}" style="display:none;">${repliesHtml}</div>`
          : '';
        return renderComment(c, false, list.length) + repliesBox;
      }).join('');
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
          commentsData = commentsData.filter(c => c.id != commentId);
          renderComments();
        }
      } catch (error) {
        console.error('Error deleting comment:', error);
      }
    };

    let pendingEditCommentId = null;

    const showEditModal = (commentId) => {
      const comment = commentsData.find(c => c.id == commentId);
      if (!comment) return;
      pendingEditCommentId = commentId;
      document.getElementById('editCommentInput').value = comment.content;
      document.getElementById('editCommentModal').classList.add('show');
      document.getElementById('editCommentModal').setAttribute('aria-hidden', 'false');
    };

    const hideEditModal = () => {
      pendingEditCommentId = null;
      document.getElementById('editCommentModal').classList.remove('show');
      document.getElementById('editCommentModal').setAttribute('aria-hidden', 'true');
    };

    const updateComment = async (commentId, content) => {
      try {
        const response = await fetch(`/comments/${commentId}`, {
          method: 'PUT',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
            'Accept': 'application/json',
          },
          body: JSON.stringify({ content }),
        });

        const data = await response.json();
        if (data.success) {
          const idx = commentsData.findIndex(c => c.id == commentId);
          if (idx !== -1) {
            commentsData[idx].content = data.comment.content;
            commentsData[idx].is_edited = true;
          }
          renderComments();
          showToast('Pesan berhasil diedit');
        }
      } catch (error) {
        console.error('Error updating comment:', error);
        showToast('Gagal mengedit pesan');
      }
    };

    document.getElementById('cancelEditComment')?.addEventListener('click', hideEditModal);
    document.getElementById('editCommentModal')?.addEventListener('click', (e) => {
      if (e.target.id === 'editCommentModal') hideEditModal();
    });
    document.getElementById('confirmEditComment')?.addEventListener('click', async () => {
      if (!pendingEditCommentId) return;
      const content = document.getElementById('editCommentInput').value.trim();
      if (!content) {
        showToast('Pesan tidak boleh kosong');
        return;
      }
      await updateComment(pendingEditCommentId, content);
      hideEditModal();
    });

    const attachCommentListeners = () => {
      document.querySelectorAll('.js-toggle-replies').forEach(btn => {
        btn.addEventListener('click', (e) => {
          e.stopPropagation();
          const box = document.getElementById(btn.dataset.target);
          if (!box) return;
          const isHidden = box.style.display === 'none';
          box.style.display = isHidden ? 'block' : 'none';
          btn.textContent = isHidden ? 'Sembunyikan' : `Balasan (${btn.dataset.count})`;
        });
      });

      document.querySelectorAll('.pdm-comment-reply-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
          e.stopPropagation();
          replyParentId = btn.dataset.commentId;
          const banner = document.getElementById('pdmReplyBanner');
          const toName = document.getElementById('pdmReplyToName');
          if (toName) toName.textContent = '@' + btn.dataset.username;
          if (banner) banner.style.display = 'flex';
          pdmCommentInputExpanded?.focus();
        });
      });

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
      const postData = postDataMap.get(String(currentPostId));
      const isCreator = postData && String(comment.user.id) === String(postData.userId);
      const creatorLabel = isCreator ? ' <span style="font-weight:300; opacity:.75;">(Creator)</span>' : '';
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

          if (action === 'pin') {
            fetch(`/comments/${comment.id}/pin`, {
              method: 'POST',
              headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}',
                'Accept': 'application/json'
              }
            }).then(() => fetchComments(currentPostId));
          } else if (action === 'edit') {
            showEditModal(comment.id);
          } else if (action === 'delete') {
            showDeleteModal(comment.id, true);
          } else if (action === 'report') {
            window.openReportModal('comment', comment.id);
          } else if (action === 'view-profile') {
            window.location.href = `/u/${encodeURIComponent(comment.user.username)}`;
          } else if (action === 'chat') {
            window.location.href = `/chat/${encodeURIComponent(comment.user.username)}`;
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
          body: JSON.stringify({ content: content.trim(), parent_id: replyParentId }),
        });

        console.log('Response status:', response.status);
        const data = await response.json();
        console.log('Response data:', data);
        
        if (data.success) {
          replyParentId = null;
          const banner = document.getElementById('pdmReplyBanner');
          if (banner) banner.style.display = 'none';
          commentsData.push(data.comment);
          renderComments();
          if (inputElement) inputElement.value = '';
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

    const openPostDetailWithDetails = (postId) => {
      const data = postDataMap.get(postId);
      if (!data) return;
      openPostDetail(postId, false);
      setTimeout(() => {
        pdModal.classList.remove('expanded');
        pdmDetailsView.classList.add('show');
        pdmCommentsExpanded.style.display = 'none';
        pdmCommentInputWrapper.style.display = 'none';
        pdmToggleView.textContent = 'Lihat Komentar';
        const pdmDetailsMap = document.getElementById('pdmDetailsMap');
        if (pdmDetailsMap?._leaflet_map) pdmDetailsMap._leaflet_map.invalidateSize();
      }, 50);
    };

    const authUserId = {{ auth()->id() ?? '0' }};
    const urlParams = new URLSearchParams(window.location.search);
    const openPostParam = urlParams.get('open_post');
    const viewParam = urlParams.get('view');
    const editParam = urlParams.get('edit');
    
    if (openPostParam && postDataMap.has(String(openPostParam))) {
      if (editParam === 'true') {
        setTimeout(() => {
          showEditPostModal(String(openPostParam));
        }, 100);
      } else if (viewParam === 'details') {
        openPostDetailWithDetails(String(openPostParam));
      } else {
        openPostDetail(String(openPostParam));
        document.getElementById('pdmCommentsExpanded')?.classList.add('show');
      }
    }

    // Check desc overflow and show toggle
    document.querySelectorAll('.js-desc-text').forEach(desc => {
      const toggle = desc.nextElementSibling;
      if (!toggle) return;
      if (desc.scrollHeight > desc.clientHeight) {
        toggle.style.display = 'inline-block';
      }
    });

    // Toggle desc expand
    document.addEventListener('click', (e) => {
      if (e.target.classList.contains('js-desc-toggle')) {
        e.stopPropagation();
        const toggle = e.target;
        const card = toggle.closest('.hm-card');
        const postId = card?.querySelector('.hm-body')?.dataset.postId;
        if (postId && window.openPostDetail) {
          openPostDetailWithDetails(postId);
        }
      }
    });
  })();
</script>
 <script>
  // Fallback definition in case the main IIFE hasn't executed
  if (typeof window.openPostDetail !== 'function') {
    window.openPostDetail = (postId, forceComments = false) => {
      console.warn('openPostDetail not loaded yet');
    };
  }

  document.addEventListener('click', async (e) => {
    const trigger = e.target.closest('.js-open-comments, .hm-see-more, .hm-body-clickable');
    if (!trigger) return;
    const body = trigger.closest('.hm-body');
    const isCommentBtn = trigger.classList.contains('js-open-comments');
    const postId = trigger.dataset?.postId || body?.dataset?.postId;
    if (!postId) return;

    if (isCommentBtn) {
      window.openPostDetail(postId, true);
    } else if (trigger.classList.contains('hm-body-clickable')) {
      if (typeof openPostDetailWithDetails === 'function') {
        openPostDetailWithDetails(postId);
      } else {
        window.openPostDetail(postId, false);
        setTimeout(() => {
          const pdModal = document.getElementById('postDetailModal');
          const pdmDetailsView = document.getElementById('pdmDetailsView');
          const pdmCommentsExpanded = document.getElementById('pdmCommentsExpanded');
          const pdmCommentInputWrapper = document.querySelector('.pdm-comment-input-wrapper');
          const pdmToggleView = document.getElementById('pdmToggleView');
          if (pdModal && pdmDetailsView) {
            pdModal.classList.remove('expanded');
            pdmDetailsView.classList.add('show');
            if (pdmCommentsExpanded) pdmCommentsExpanded.style.display = 'none';
            if (pdmCommentInputWrapper) pdmCommentInputWrapper.style.display = 'none';
            if (pdmToggleView) pdmToggleView.textContent = 'Lihat Komentar';
            const pdmDetailsMap = document.getElementById('pdmDetailsMap');
            if (pdmDetailsMap?._leaflet_map) pdmDetailsMap._leaflet_map.invalidateSize();
          }
        }, 50);
      }
    } else {
      window.openPostDetail(postId);
    }

    setTimeout(async () => {
      const listEl = document.getElementById('pdmCommentsListExpanded');
      if (!listEl || listEl.children.length > 0) return;
      try {
        const res = await fetch(`/api/posts/${postId}/comments`, { headers: { 'Accept': 'application/json' } });
        const data = await res.json();
        const comments = Array.isArray(data.comments) ? data.comments : [];
        if (!comments.length) {
          listEl.innerHTML = '<div style="text-align:center; padding:1.5rem; color:var(--muted); font-size:.9rem;">Belum ada komentar di postingan ini</div>';
          return;
        }
        listEl.innerHTML = comments.map((c) => {
          const name = c.user?.name || 'User';
          const un = c.user?.username ? '@' + c.user.username : '';
          const ava = c.user?.avatar
            ? `<img src="/storage/${c.user.avatar}" alt="${name}" style="width:32px;height:32px;border-radius:50%;object-fit:cover;flex:none;">`
            : `<div style="width:32px;height:32px;border-radius:50%;background:var(--aurora);color:#fff;display:grid;place-items:center;font-weight:700;font-size:.8rem;flex:none;">${name.charAt(0).toUpperCase()}</div>`;
          return `<div style="display:flex;gap:.65rem;margin-bottom:.85rem;align-items:flex-start;">${ava}<div style="flex:1;min-width:0;"><div style="font-weight:600;font-size:.84rem;color:var(--text);">${name} <span style="font-weight:400;color:var(--muted);font-size:.76rem;">${un}</span></div><div style="font-size:.88rem;color:var(--text);margin-top:.15rem;word-break:break-word;">${(c.content || '').replace(/</g,'&lt;')}</div></div></div>`;
        }).join('');
      } catch (err) {
        console.error(err);
      }
    }, 250);
  });
</script>

<div class="confirm-overlay" id="editPostModal" aria-hidden="true">
  <div class="confirm-box" style="text-align:left; max-width:500px;">
    <h2 style="margin-bottom:1rem;">Edit Postingan</h2>
    <textarea id="editPostInput" class="input" rows="4" style="width:100%; margin-bottom:1rem; resize:vertical;" placeholder="Tulis deskripsi..."></textarea>
    <div style="margin-bottom:1rem;">
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:.5rem;">
        <label style="font-weight:600; font-size:.9rem; color:var(--text);">Koordinat (opsional)</label>
        <button type="button" id="useCurrentLocation" style="background:none; border:0; color:var(--accent); font-size:.8rem; font-weight:600; cursor:pointer; padding:.25rem .5rem;">📍 Gunakan Lokasi Saat Ini</button>
      </div>
      <div style="display:flex; gap:.5rem;">
        <input type="text" id="editPostLat" class="input" placeholder="Latitude" style="flex:1; font-size:.9rem;">
        <input type="text" id="editPostLng" class="input" placeholder="Longitude" style="flex:1; font-size:.9rem;">
      </div>
      <div style="margin-top:.5rem; font-size:.8rem; color:var(--muted);">Contoh: -6.2088, 106.8456</div>
    </div>
    <div class="confirm-actions">
      <button type="button" class="confirm-back" id="cancelEditPost">Batal</button>
      <button type="button" class="confirm-delete" id="confirmEditPost" style="background:var(--aurora);">Simpan</button>
    </div>
  </div>
</div>

<div class="confirm-overlay" id="editCommentModal" aria-hidden="true">
  <div class="confirm-box" style="text-align:left;">
    <h2 style="margin-bottom:1rem;">Edit pesan</h2>
    <textarea id="editCommentInput" class="input" rows="4" style="width:100%; margin-bottom:1rem; resize:vertical;" placeholder="Tulis pesan..."></textarea>
    <div class="confirm-actions">
      <button type="button" class="confirm-back" id="cancelEditComment">Batal</button>
      <button type="button" class="confirm-delete" id="confirmEditComment" style="background:var(--aurora);">Simpan</button>
    </div>
  </div>
</div>

<div class="confirm-overlay" id="confirmDeleteModal" aria-hidden="true">
  <div class="confirm-box">
    <h2>Hapus postingan ini?</h2>
    <p>Postingan yang dihapus tidak dapat dikembalikan.</p>
    <div class="confirm-actions">
      <button type="button" class="confirm-back" id="cancelDelete">Kembali</button>
      <button type="button" class="confirm-delete" id="confirmDelete">Ya, Hapus</button>
    </div>
  </div>
</div>

<div class="post-overlay" id="reportModal" aria-hidden="true" style="position:fixed; inset:0; z-index:320; display:grid; place-items:center; padding:1rem; background:rgb(6 9 19 / 0.72); backdrop-filter:blur(6px); -webkit-backdrop-filter:blur(6px); opacity:0; visibility:hidden; transition:opacity .25s ease, visibility .25s ease;">
  <div class="post-box glass" id="reportModalBox" role="dialog" aria-modal="true" style="width:100%; max-width:430px; padding:1.4rem; border-radius:20px; background:var(--card-solid); border:1px solid var(--line); box-shadow:var(--glass-shadow); transform:translateY(18px) scale(.94); transition:transform .3s cubic-bezier(.16, 1, .3, 1);">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
      <h2 id="reportModalTitle" style="margin:0; font-size:1.2rem; color:var(--text);">Laporkan Postingan</h2>
      <button type="button" id="closeReportModal" aria-label="Tutup" style="background:none; border:0; font-size:1.2rem; color:var(--muted); cursor:pointer;">✕</button>
    </div>

    <form id="reportForm">
      <div style="display:grid; gap:.5rem; margin-bottom:.9rem;">
        <label style="display:flex; align-items:center; gap:.55rem; padding:.6rem .8rem; border-radius:12px; border:1px solid var(--line); cursor:pointer; font-size:.88rem; color:var(--text);">
          <input type="radio" name="report_reason" value="Spam atau iklan" checked> Spam atau iklan
        </label>
        <label style="display:flex; align-items:center; gap:.55rem; padding:.6rem .8rem; border-radius:12px; border:1px solid var(--line); cursor:pointer; font-size:.88rem; color:var(--text);">
          <input type="radio" name="report_reason" value="Informasi palsu / hoaks"> Informasi palsu / hoaks
        </label>
        <label style="display:flex; align-items:center; gap:.55rem; padding:.6rem .8rem; border-radius:12px; border:1px solid var(--line); cursor:pointer; font-size:.88rem; color:var(--text);">
          <input type="radio" name="report_reason" value="Penipuan atau mencurigakan"> Penipuan atau mencurigakan
        </label>
        <label style="display:flex; align-items:center; gap:.55rem; padding:.6rem .8rem; border-radius:12px; border:1px solid var(--line); cursor:pointer; font-size:.88rem; color:var(--text);">
          <input type="radio" name="report_reason" value="Konten tidak pantas"> Konten tidak pantas
        </label>
        <label style="display:flex; align-items:center; gap:.55rem; padding:.6rem .8rem; border-radius:12px; border:1px solid var(--line); cursor:pointer; font-size:.88rem; color:var(--text);">
          <input type="radio" name="report_reason" value="Lainnya"> Lainnya
        </label>
      </div>

      <div class="field" style="margin-bottom:1rem;">
        <textarea class="input" id="reportDetail" rows="3" placeholder="Jelaskan detail laporan (opsional)..." style="resize:vertical;"></textarea>
      </div>

      <div id="reportFeedback" style="display:none; font-size:.84rem; margin-bottom:.85rem; padding:.55rem .75rem; border-radius:10px;"></div>

      <div style="display:flex; gap:.6rem;">
        <button type="button" id="cancelReportModal" class="btn" style="background:var(--card); color:var(--text); border:1px solid var(--line);">Batal</button>
        <button type="submit" id="submitReportBtn" class="btn" style="background:#dc2626; color:#fff; border:0;">Kirim Laporan</button>
      </div>
    </form>
  </div>
</div>

<script>
  (function () {
    const modal = document.getElementById('reportModal');
    const modalBox = document.getElementById('reportModalBox');
    const titleEl = document.getElementById('reportModalTitle');
    const form = document.getElementById('reportForm');
    const detailEl = document.getElementById('reportDetail');
    const feedback = document.getElementById('reportFeedback');
    const submitBtn = document.getElementById('submitReportBtn');
    let targetType = 'post';
    let targetId = null;

    const closeModal = () => {
      modal.style.opacity = '0';
      modal.style.visibility = 'hidden';
      if (modalBox) modalBox.style.transform = 'translateY(18px) scale(.94)';
      modal.setAttribute('aria-hidden', 'true');
      feedback.style.display = 'none';
      detailEl.value = '';
    };

    window.openReportModal = (type, id) => {
      targetType = type;
      targetId = Number(id);
      titleEl.textContent = type === 'comment' ? 'Laporkan Komentar' : 'Laporkan Postingan';
      feedback.style.display = 'none';
      detailEl.value = '';
      modal.style.opacity = '1';
      modal.style.visibility = 'visible';
      if (modalBox) modalBox.style.transform = 'translateY(0) scale(1)';
      modal.setAttribute('aria-hidden', 'false');
    };

    document.getElementById('closeReportModal')?.addEventListener('click', closeModal);
    document.getElementById('cancelReportModal')?.addEventListener('click', closeModal);
    modal?.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && modal?.getAttribute('aria-hidden') === 'false') closeModal(); });

    form?.addEventListener('submit', async (e) => {
      e.preventDefault();
      if (!targetId) return;
      const selected = form.querySelector('input[name="report_reason"]:checked')?.value || 'Lainnya';
      const detail = detailEl.value.trim();
      const reason = detail ? `${selected}: ${detail}` : selected;

      submitBtn.disabled = true;
      submitBtn.textContent = 'Mengirim...';
      try {
        const res = await fetch('{{ route('reports.store') }}', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}',
            'Accept': 'application/json'
          },
          body: JSON.stringify({ target_type: targetType, target_id: targetId, reason })
        });
        const data = await res.json();
        if (!res.ok) throw new Error(data.message || 'Gagal mengirim laporan.');
        feedback.style.display = 'block';
        feedback.style.background = 'rgb(52 211 153 / 0.14)';
        feedback.style.color = 'var(--success)';
        feedback.textContent = data.message || 'Aduan berhasil dikirim ke admin.';
        setTimeout(closeModal, 900);
      } catch (err) {
        feedback.style.display = 'block';
        feedback.style.background = 'rgb(248 113 113 / 0.14)';
        feedback.style.color = 'var(--danger)';
        feedback.textContent = err.message || 'Terjadi kesalahan.';
      } finally {
        submitBtn.disabled = false;
        submitBtn.textContent = 'Kirim Laporan';
      }
    });
  })();
</script>

<style>
  .cb-wp-overlay {
    position: fixed;
    inset: 0;
    z-index: 9998;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 1.25rem;
    background: rgb(8 31 92 / 0.45);
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    transition: opacity .35s ease, visibility .35s ease;
  }
  .cb-wp-overlay.open {
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
  }
  .cb-wp-card {
    position: relative;
    width: min(760px, calc(100vw - 2rem));
    border-radius: 24px;
    overflow: hidden;
    background: #FFF9F0;
    border: 1px solid #D0E3FF;
    box-shadow: 0 28px 70px rgb(8 31 92 / 0.25);
    transform: scale(0.92) translateY(16px);
    opacity: 0;
    transition: transform .42s cubic-bezier(.22, 1, .36, 1), opacity .35s ease;
  }
  .cb-wp-overlay.open .cb-wp-card {
    transform: scale(1) translateY(0);
    opacity: 1;
  }
  .cb-wp-card img {
    display: block;
    width: 100%;
    height: auto;
  }
  .cb-wp-close {
    position: absolute;
    top: .85rem;
    right: .85rem;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    border: 1px solid #D0E3FF;
    background: rgb(255 255 255 / 0.92);
    color: #081F5C;
    display: grid;
    place-items: center;
    cursor: pointer;
    box-shadow: 0 6px 16px rgb(8 31 92 / 0.14);
    transition: background .2s, color .2s, transform .25s ease;
  }
  .cb-wp-close:hover {
    background: #FEE2E2;
    color: #DC2626;
  }
</style>

<div class="cb-wp-overlay" id="cbWelcomePopup" role="dialog" aria-modal="true" aria-label="Selamat datang di CariBarang">
  <div class="cb-wp-card">
    <button type="button" class="cb-wp-close" id="cbWpClose" aria-label="Tutup">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
    </button>
    <img src="{{ asset('images/welcome-popup.jpg') }}" alt="CariBarang — Temukan Kembali Barangmu">
  </div>
</div>

<script>
  (() => {
    const ov = document.getElementById('cbWelcomePopup');
    const closeBtn = document.getElementById('cbWpClose');
    if (!ov) return;

    const KEY = 'cb_welcome_popup_shown';
    if (sessionStorage.getItem(KEY)) return;

    const openPopup = () => {
      ov.classList.add('open');
      document.body.style.overflow = 'hidden';
      sessionStorage.setItem(KEY, '1');
    };
    const closePopup = () => {
      ov.classList.remove('open');
      document.body.style.overflow = '';
    };

    setTimeout(openPopup, 260);
    closeBtn?.addEventListener('click', closePopup);
    ov.addEventListener('click', (e) => { if (e.target === ov) closePopup(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && ov.classList.contains('open')) closePopup(); });
  })();
</script>
@endsection
