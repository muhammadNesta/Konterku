# KonterKu

Sistem manajemen konter untuk HP, pulsa, paket data, dan aksesoris.

## Stack
- Laravel 12
- PHP 8.2+
- MySQL / MariaDB
- Blade, Bootstrap 5, JavaScript

## Fitur tahap awal
- Login admin
- Dashboard ringkasan
- Manajemen produk fisik, pulsa, dan paket data
- Stok minimum dan peringatan stok menipis
- Restock dengan riwayat pergerakan stok
- Pencatatan transaksi penjualan

## Menjalankan di Windows + Laragon
1. Clone repository ke `C:\laragon\www\konterku`.
2. Jalankan `composer install`.
3. Salin `.env.example` menjadi `.env` lalu atur koneksi MySQL.
4. Jalankan `php artisan key:generate`.
5. Buat database `konterku` melalui HeidiSQL/phpMyAdmin.
6. Jalankan `php artisan migrate --seed`.
7. Jalankan `php artisan serve` atau buka melalui Laragon.

Akun demo setelah seeding:
- Email: `admin@konterku.test`
- Password: `password`

Segera ganti password demo sebelum aplikasi dipakai sungguhan. Jangan commit file `.env` atau kredensial asli.

## Catatan
Aplikasi ini masih dalam tahap pengembangan. Integrasi transaksi pulsa/data ke penyedia PPOB dan pembayaran online belum termasuk dalam tahap awal.
