// Tombol loading saat form dikirim
document.querySelectorAll('.auth-box form').forEach((form) => {
  form.addEventListener('submit', () => {
    const btn = form.querySelector('button[type="submit"]');
    if (btn) {
      setTimeout(() => btn.classList.add('loading'), 0);
    }
  });
});

// Transisi halus saat pindah halaman lewat tautan
document.querySelectorAll('.auth-box a[href]').forEach((a) => {
  a.addEventListener('click', (e) => {
    const url = a.getAttribute('href');
    if (!url || url.startsWith('#') || a.target === '_blank' || e.metaKey || e.ctrlKey) return;
    e.preventDefault();
    document.body.classList.add('leaving');
    setTimeout(() => (window.location = a.href), 280);
  });
});

// Kembali dari riwayat browser: hilangkan efek keluar
window.addEventListener('pageshow', () => {
  document.body.classList.remove('leaving');
  document.querySelectorAll('.btn.loading').forEach((b) => b.classList.remove('loading'));
});

(function () {
  const nav = document.getElementById('bottomNav');
  const ind = document.getElementById('navIndicator');
  if (!nav || !ind) return;

  function moveTo(item) {
    if (!item) { ind.classList.remove('show'); return; }
    const n = nav.getBoundingClientRect();
    const r = item.getBoundingClientRect();
    ind.style.transform = `translateX(${r.left - n.left + r.width / 2 - ind.offsetWidth / 2}px)`;
    ind.classList.add('show');
  }

  const active = () => nav.querySelector('.nav-item.active');

  moveTo(active());
  window.addEventListener('resize', () => moveTo(active()));

  nav.querySelectorAll('.nav-item').forEach((item) => {
    item.addEventListener('mouseenter', () => moveTo(item));
  });
  nav.addEventListener('mouseleave', () => moveTo(active()));
})();

// Interactive Aurora Cursor Glow (desktop)
if (window.matchMedia('(pointer: fine)').matches) {
  let raf = 0;
  let mx = '50%';
  let my = '30%';

  window.addEventListener('pointermove', (e) => {
    mx = `${e.clientX}px`;
    my = `${e.clientY}px`;
    if (raf) return;
    raf = requestAnimationFrame(() => {
      document.documentElement.style.setProperty('--mx', mx);
      document.documentElement.style.setProperty('--my', my);
      raf = 0;
    });
  }, { passive: true });
}
/**
 * Echo exposes an expressive API for subscribing to channels and listening
 * for events that are broadcast by Laravel. Echo and event broadcasting
 * allow your team to quickly build robust real-time web applications.
 */

import './echo';
