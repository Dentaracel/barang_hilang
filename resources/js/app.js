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