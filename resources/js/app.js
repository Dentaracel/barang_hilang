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

// Continuous Blue-Black Smoke Cursor Effect (all pages)
if (window.matchMedia('(pointer: fine)').matches && !document.getElementById('smokeCanvas')) {
  const canvas = document.createElement('canvas');
  canvas.id = 'smokeCanvas';
  canvas.style.cssText = 'position:fixed;inset:0;width:100%;height:100%;pointer-events:none;z-index:-1;';
  document.body.prepend(canvas);

  const ctx = canvas.getContext('2d');
  let w = (canvas.width = window.innerWidth);
  let h = (canvas.height = window.innerHeight);
  window.addEventListener('resize', () => {
    w = canvas.width = window.innerWidth;
    h = canvas.height = window.innerHeight;
  });

  const particles = [];
  const colors = ['37, 99, 235', '56, 189, 248', '15, 23, 42'];
  let mouseX = w / 2;
  let mouseY = h / 2;
  let tick = 0;

  const spawn = (x, y, count = 1) => {
    for (let i = 0; i < count; i++) {
      particles.push({
        x: x + (Math.random() - 0.5) * 10,
        y: y + (Math.random() - 0.5) * 10,
        vx: (Math.random() - 0.5) * 0.9,
        vy: (Math.random() - 0.5) * 0.9 - 0.35,
        r: 18 + Math.random() * 22,
        alpha: 0.22,
        color: colors[Math.floor(Math.random() * colors.length)],
      });
    }
  };

  window.addEventListener('pointermove', (e) => {
    mouseX = e.clientX;
    mouseY = e.clientY;
    spawn(mouseX, mouseY, 2);
  }, { passive: true });

  const draw = () => {
    if (++tick % 3 === 0) spawn(mouseX, mouseY, 1);
    ctx.clearRect(0, 0, w, h);
    for (let i = particles.length - 1; i >= 0; i--) {
      const p = particles[i];
      p.x += p.vx;
      p.y += p.vy;
      p.r += 0.65;
      p.alpha -= 0.0045;
      if (p.alpha <= 0) {
        particles.splice(i, 1);
        continue;
      }
      const grad = ctx.createRadialGradient(p.x, p.y, 0, p.x, p.y, p.r);
      grad.addColorStop(0, `rgba(${p.color}, ${p.alpha})`);
      grad.addColorStop(1, `rgba(${p.color}, 0)`);
      ctx.fillStyle = grad;
      ctx.beginPath();
      ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
      ctx.fill();
    }
    requestAnimationFrame(draw);
  };
  draw();
}
/**
 * Echo exposes an expressive API for subscribing to channels and listening
 * for events that are broadcast by Laravel. Echo and event broadcasting
 * allow your team to quickly build robust real-time web applications.
 */

import './echo';
