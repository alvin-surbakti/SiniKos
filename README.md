# SiniKos

**SiniKos** adalah aplikasi web pencarian dan pengelolaan properti kos berbasis **Laravel 12** dan **Tailwind CSS v4**. Aplikasi ini menghubungkan pencari kos (**User**) dengan pemilik atau pengelola kos (**Mitra**) dalam satu platform.

## Fitur Utama

### Pencari Kos (User & Pengunjung)
- **Beranda & Informasi**: Halaman utama (`/beranda`) dan halaman tentang kami (`/about`).
- **Cari Kos (`/cari_kos`)**: Menelusuri daftar kos yang tersedia beserta filter pencarian berdasarkan nama atau lokasi (`keyword`).
- **Detail Kos (`/kos/{id}`)**: Menampilkan informasi lengkap kos, termasuk harga, lokasi, status ketersediaan (`tersedia` / `penuh`), fasilitas (WiFi, laundry, jumlah kamar tidur & kamar mandi), distribusi rating, serta ulasan penghuni.
- **Ulasan & Rating**: Pengguna yang sudah login dapat memberikan rating (1–5) dan komentar ulasan pada halaman detail kos.
- **Autentikasi & Akun**: Registrasi (`/register`), login (`/login`), logout, profil pengguna (`/profile`), dashboard (`/dashboard`), serta fitur lupa & reset password dengan verifikasi kode token.

### Pemilik Kos (Mitra)
- **Portal Mitra**: Halaman registrasi (`/mitra/register`) dan login (`/mitra/login`) khusus mitra.
- **Dashboard Mitra (`/mitra/dashboard`)**: Ringkasan statistik jumlah properti kos, total kamar tidur, dan rata-rata rating ulasan.
- **Kelola Kos (`/mitra/kelola`)**: Operasi CRUD lengkap untuk menambah, mengubah, dan menghapus data kos (nama, lokasi, harga, gambar/foto, status, fasilitas WiFi & laundry, jumlah kamar tidur & kamar mandi).
- **Ulasan & Profil Mitra**: Memantau ulasan pada kos yang dikelola (`/mitra/review`) dan halaman profil mitra (`/mitra/profile_mitra`).

## Teknologi yang Digunakan

- **Backend**: PHP `^8.2`, Laravel Framework `^12.0`
- **Frontend**: Blade Templates, Tailwind CSS `^4.0` (`@tailwindcss/vite`), Vite `^7.0.7`, Axios
- **Database**: SQLite (default di `.env`, dapat diubah ke MySQL/PostgreSQL)

## Instalasi & Menjalankan Proyek

1. **Instal dependensi PHP dan JavaScript**
   ```bash
   composer install
   npm install
   ```

2. **Konfigurasi Environment (`.env`)**
   Pastikan file `.env` sudah tersedia (salin dari `.env.example` jika belum ada) dan `APP_KEY` sudah terisi:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Siapkan Database & Jalankan Migrasi + Seeder**
   Jika menggunakan SQLite (default), pastikan file `database/database.sqlite` sudah ada:
   ```bash
   # Windows PowerShell
   New-Item -ItemType File -Path database/database.sqlite -Force

   # Jalankan migrasi dan seeder
   php artisan migrate --seed
   ```
   *(Jika ingin menggunakan MySQL, ubah pengaturan `DB_CONNECTION=mysql` dan detail database di `.env` terlebih dahulu.)*

4. **Jalankan Server Pengembangan**
   ```bash
   composer run dev
   ```
   Atau jalankan secara terpisah:
   ```bash
   php artisan serve
   npm run dev
   ```

## Akun Demo (Seeder)

Setelah menjalankan `php artisan migrate --seed`, Anda dapat masuk menggunakan akun demo berikut:

| Role | Email | Password |
| :--- | :--- | :--- |
| **User** | `user@example.com` | `user123` |
| **Mitra** | `mitra@sinikos.com` | `mitra123` |

## Pengujian

Jalankan test suite dengan perintah:
```bash
composer run test
```

## Lisensi

Proyek ini menggunakan lisensi [MIT](https://opensource.org/licenses/MIT).
