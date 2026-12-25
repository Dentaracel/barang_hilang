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
  const toggle = document.getElementById('navToggle');
  const backdrop = document.getElementById('navBackdrop');
  if (!nav || !toggle) return;

  const setOpen = (open) => {
    nav.classList.toggle('open', open);
    backdrop?.classList.toggle('show', open);
    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
  };

  toggle.addEventListener('click', (e) => {
    e.stopPropagation();
    setOpen(!nav.classList.contains('open'));
  });

  document.addEventListener('click', (e) => {
    if (nav.classList.contains('open') && !nav.contains(e.target)) {
      setOpen(false);
    }
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && nav.classList.contains('open')) {
      setOpen(false);
    }
  });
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
