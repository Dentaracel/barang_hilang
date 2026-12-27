<p align="center">
  <picture>
    <source media="(prefers-color-scheme: dark)" srcset="public/images/caribarang-banner-dark.jpg">
    <source media="(prefers-color-scheme: light)" srcset="public/images/caribarang-banner-light.png">
    <img src="public/images/caribarang-banner-dark.jpg" alt="Banner CariBarang" width="420">
  </picture>
</p>

<h1 align="center">CariBarang</h1>

**CariBarang** adalah platform **Lost & Found Real-Time** berbasis web untuk melaporkan, mencari, dan mendiskusikan barang hilang atau temuan secara cepat bersama komunitas.

## Fitur Utama

### Pengguna
- **Beranda Interaktif**: landing page pra-login dengan animasi 3D kartu fitur, scroll reveal, dan efek gelembung kursor.
- **Autentikasi Lengkap**: login/register, OTP, lupa sandi, serta login dengan **Google OAuth**.
- **Laporan Barang Hilang & Temuan**: buat, edit, hapus postingan lengkap dengan multi-foto, kategori, dan **pin lokasi di peta interaktif**.
- **Pencarian & Filter**: cari postingan berdasarkan judul dan filter `Semua`, `Barang Hilang`, atau `Barang Temuan`, lengkap dengan riwayat pencarian.
- **Komentar, Simpan & Rating**: diskusi real-time pada setiap postingan (pin, balas, like/dislike), simpan postingan favorit, dan beri rating keakuratan.
- **Chat Real-Time (Laravel Reverb)**: chat pribadi antar pengguna maupun chat langsung dengan **Customer Service**.
- **Pemberitahuan**: pengumuman dari admin yang tampil pada lonceng navbar atas lengkap dengan badge angka pesan belum dibaca.
- **Customer Service**: kirim pesan/keluhan (opsional lampiran screenshot), lihat riwayat pesan, dan ruang chat interaktif setelah disetujui admin.

### Admin
- **Dashboard Analitik**: ringkasan total pengguna, laporan hilang/temuan, komentar, dan grafik performa.
- **Manajemen Pengguna**: pencarian, filter role, dan hapus akun pengguna.
- **Laporan & Aduan**: kelola aduan masuk serta moderasi seluruh postingan.
- **Pemberitahuan**: kirim dan kelola pengumuman untuk semua role (`Info` / `Peringatan`).
- **Customer Service**: setujui, tolak, selesaikan, atau hapus tiket/riwayat chat pengguna.

## Tech Stack

- **Backend**: Laravel 13, PHP 8.2+
- **Frontend**: Blade, Tailwind CSS v4, Vite
- **Real-Time**: Laravel Reverb + Laravel Echo
- **Database**: MySQL / SQLite

## Cara Menjalankan Proyek

1. **Clone repository & masuk ke folder proyek**
   ```bash
   git clone <url-repo>
   cd barang_hilang
   ```

2. **Install dependensi PHP & JavaScript**
   ```bash
   composer install
   npm install
   ```

3. **Salin file environment & generate app key**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi `.env`**
   Atur koneksi database, mail/OTP, Google OAuth (jika digunakan), dan variabel Reverb:
   ```env
   BROADCAST_CONNECTION=reverb
   REVERB_APP_ID=your_app_id
   REVERB_APP_KEY=your_app_key
   REVERB_APP_SECRET=your_app_secret
   REVERB_HOST="localhost"
   REVERB_PORT=8080
   REVERB_SCHEME=http

   VITE_REVERB_APP_KEY="${REVERB_APP_KEY}"
   VITE_REVERB_HOST="${REVERB_HOST}"
   VITE_REVERB_PORT="${REVERB_PORT}"
   VITE_REVERB_SCHEME="${REVERB_SCHEME}"
   ```

5. **Jalankan migrasi & storage link**
   ```bash
   php artisan migrate
   php artisan storage:link
   ```

6. **Jalankan server aplikasi, Reverb, dan Vite**
   Buka 3 terminal terpisah:
   ```bash
   php artisan serve
   php artisan reverb:start
   npm run dev
   ```
   Untuk build produksi:
   ```bash
   npm run build
   ```

## Aset Logo

| Versi | Banner | Logo |
|---|---|---|
| **Gelap** | `public/images/caribarang-banner-dark.jpg` | `public/images/caribarang-logo-dark.jpg` |
| **Terang** | `public/images/caribarang-banner-light.png` | `public/images/caribarang-logo-light.png` |

## Lisensi

Proyek ini dibuat untuk kebutuhan pembelajaran dan pengembangan platform **CariBarang**.
