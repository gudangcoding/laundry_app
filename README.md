Laravel Laundry App (Multi-Branch)
=================================

Aplikasi Laundry antar-jemput multi cabang berbasis Laravel. Mendukung manajemen cabang, pelanggan, kategori, produk (harga per cabang), order + item, pembayaran, kasir (POS ringan), driver dan penugasan pickup/delivery, serta RBAC (role & permission).

Fitur Utama
-----------
- Multi Cabang: tabel `branches`, relasi ke pelanggan, produk (via pivot `product_branch`), order.
- RBAC: Role, Permission, Menu, dan proteksi via Gate dinamis.
- Master Data: Kategori, Produk (harga dasar + harga per cabang), Pelanggan.
- Kasir (POS): Pencarian produk, kartu produk, keranjang, subtotal realtime, buat order.
- Order: Nomor order, status (pending, processing, ready, delivered, cancelled), item, total.
- Pembayaran: Multi pembayaran per order, Quick Pay, struk cetak (print-friendly).
- Driver: Master driver per cabang, penugasan driver + jadwal pickup/delivery per order.

Teknologi
---------
- PHP 8.3, Laravel 12
- MySQL/MariaDB
- Blade, Bootstrap (tema Mazer)

Persiapan Lingkungan
--------------------
1) Clone / Extract project ke `C:\laragon\www\laundry_app` (atau lokasi pilihan).
2) Salin `.env` dari `.env.example` dan set koneksi database:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laundry_app
DB_USERNAME=your_mysql_user
DB_PASSWORD=your_mysql_password
```

3) Generate key (jika belum):

```
php artisan key:generate
```

Instalasi & Seed Data
---------------------
1) Install dependency (jika pakai npm untuk asset sudah ter-compile di public/assets):

```
composer install
```

2) Buat database `laundry_app` secara manual (via Laragon/PhpMyAdmin) lalu jalankan migrasi + seeder:

```
php artisan migrate --seed
```

Seeder akan membuat: role, permission, menu, user, cabang contoh, kategori, produk (beserta harga per cabang), driver contoh.

Login & Set Cabang User
-----------------------
1) Login via `/login` menggunakan akun dari seeder `UserSeeder` (lihat file untuk kredensial, atau buat user baru).
2) Buka menu Profile → pilih Cabang → Simpan. Ini mengisi `users.branch_id` agar fitur cabang berjalan.

Menjalankan Aplikasi
--------------------
- Dev server (Laragon): akses `http://laundry_app.test` (atau domain lokal Anda).
- Atau built-in server:

```
php artisan serve
```

Alur Utama
----------
- Kasir: menu Kasir → cari pelanggan → Order Baru → pilih produk, tambah ke keranjang → Buat Order.
- Orders: lihat daftar order, detail order (items, pembayaran, status), Quick Pay, Print Struk, penugasan driver.
- Master: kelola Cabang, Pelanggan, Kategori, Produk (beserta harga per cabang di form produk).

Izin & Menu
-----------
- Gate dibangkitkan dari record Permission secara dinamis (lihat `AuthServiceProvider`).
- Admin (role `admin`) mendapatkan semua izin via `Gate::before`.
- Jika role non-admin, pastikan permission berikut ada: `order.view`, `order.create`, `order.edit`, dsb. Seeder telah menyiapkan default.

Struktur Tabel Baru (utama)
---------------------------
- branches, customers (fk branch), categories, products (fk category), product_branch (harga per cabang),
  orders (fk branch, customer, user, driver), order_items, payments, drivers, users.branch_id.

Cetak Struk
-----------
- Halaman print: `orders/{order}/print` (auto membuka dialog print). Akses dari halaman detail order.

Troubleshooting
---------------
- Tidak bisa akses Create Order dan kembali ke index: pastikan user sudah memiliki `branch_id` (set dari Profile) dan role/permission memadai. Cek flash error merah di halaman order.
- Harga cabang tidak muncul: pastikan relasi produk-ke-cabang terisi (terisi oleh `ProductSeeder` atau edit produk dan set harga per cabang).
- Error migrasi: pastikan database ada dan kredensial `.env` benar.

Lisensi
-------
Proyek ini untuk keperluan pengembangan internal. Sesuaikan lisensi sesuai kebutuhan Anda.


