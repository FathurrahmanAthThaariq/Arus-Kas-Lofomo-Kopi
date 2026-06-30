# Arus Kas Lofomo Kopi

Aplikasi web berbasis Laravel untuk mencatat kas masuk dan kas keluar, mengelola kategori, melihat laporan arus kas, dan mengatur user oleh owner aplikasi.

## Fitur Utama

### Autentikasi

- Login
- Logout
- Manajemen user khusus owner

### Manajemen User

- Owner dapat melihat daftar user
- Owner dapat menambah akun staff baru
- Owner dapat mencari dan memfilter user
- Proteksi hapus untuk akun owner, akun aktif, dan user yang sudah punya transaksi

### Dashboard

- Ringkasan kas masuk, kas keluar, dan saldo
- Grafik tren arus kas
- Daftar transaksi terbaru

### Transaksi

- CRUD transaksi kas masuk dan kas keluar
- Relasi transaksi ke kategori
- Filter data transaksi

### Kategori

- CRUD kategori pemasukan dan pengeluaran
- Filter berdasarkan tipe kategori
- Proteksi hapus bila kategori sudah dipakai transaksi
- Menu khusus owner

### Laporan Arus Kas

- Rekap harian, mingguan, dan bulanan
- Filter rentang tanggal
- Grafik laporan dan tabel rekap

## Teknologi

- Laravel
- Blade
- Tailwind via CDN
- Chart.js via CDN

> Catatan: project ini tidak membutuhkan Node.js atau Vite untuk dijalankan karena styling dan chart memakai CDN.

## Akun Default

Seeder menyediakan akun berikut:

- Owner: `owner@lofomokopi.com`
- Staff: `staff@lofomokopi.com`
- Password default: `password`

## Instalasi

### Prasyarat

- PHP 8.2+
- Composer
- Database MySQL/MariaDB atau sesuai konfigurasi `.env`

### Setup

```bash
cd laravel
composer install
copy .env.example .env
php artisan key:generate
```

### Konfigurasi Database

Sesuaikan nilai berikut di file `.env`:

- `DB_DATABASE`
- `DB_USERNAME`
- `DB_PASSWORD`
- `DB_HOST`
- `DB_PORT`

### Migrasi dan Seed

```bash
php artisan migrate --seed
```

### Jalankan Aplikasi

```bash
php artisan serve
```

Kemudian buka:

- http://127.0.0.1:8000

## Catatan Penggunaan

- Menu user hanya muncul untuk owner.
- Halaman manajemen user ada di `/users`.
- Route `/register` tetap ada sebagai alias kompatibilitas dan akan diarahkan ke halaman manajemen user.

## Struktur Singkat

- `app/Http/Controllers/` : controller aplikasi
- `resources/views/` : Blade template
- `database/seeders/` : data awal

## Lisensi

Tambahkan lisensi jika diperlukan.
