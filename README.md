# 🚗 LSP Rental Kendaraan

LSP Rental Kendaraan merupakan aplikasi berbasis web yang dikembangkan menggunakan Laravel untuk membantu pengelolaan proses penyewaan kendaraan. Sistem ini menyediakan fitur mulai dari pengelolaan data kendaraan, verifikasi penyewa, transaksi rental, pembayaran, hingga pengembalian kendaraan dalam satu aplikasi.

## Fitur

### Admin

- Mengelola data kota
- Mengelola data kendaraan
- Mengelola akun bank
- Mengelola pengumuman
- Memverifikasi data penyewa
- Memverifikasi transaksi rental
- Memverifikasi pembayaran

### Penyewa

- Registrasi akun
- Melihat daftar kendaraan
- Melihat detail kendaraan
- Mengajukan penyewaan kendaraan
- Mengunggah bukti pembayaran
- Melihat riwayat dan status penyewaan
- Melihat riwayat dan status pembayaran
- Melihat pengumuman

---

## Struktur data utama
 
| Tabel | Isi singkat |
|---|---|
| `users` | akun login, punya kolom `role` (admin/renter) |
| `renters` | profil penyewa: nama, NIK, no HP, alamat, foto KTP, status verifikasi |
| `cities` | daftar kota tempat kendaraan tersedia |
| `vehicles` | data kendaraan: jenis (motor/mobil), warna, transmisi, bahan bakar, jumlah kursi, harga per hari, status, foto |
| `rentals` | transaksi sewa: renter, kendaraan, tanggal, total hari, total harga, status |
| `bank_accounts` | rekening tujuan pembayaran |
| `payments` | bukti bayar: nominal, pengirim, tanggal, foto bukti, status |
| `announcements` | judul + isi pengumuman |

---

# Teknologi yang Digunakan

- Laravel 12
- PHP 8.2
- MySQL
- Blade Template Engine
- Bootstrap 5.3
- Bootstrap Icons
- SweetAlert2

---

# Persyaratan Sistem

Sebelum menjalankan aplikasi, pastikan perangkat telah terpasang:

- PHP 8.2 atau lebih baru
- Composer
- MySQL / MariaDB
- Node.js & NPM *(dibutuhkan untuk instalasi dependency Laravel, meskipun aset frontend pada aplikasi ini menggunakan Bootstrap melalui CDN)*
- Git

---

# Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/username/LSP_RentalKendaraan.git
```

Masuk ke folder project.

```bash
cd LSP_RentalKendaraan
```

---

### 2. Install Dependency PHP

```bash
composer install
```

---

### 3. Install Dependency JavaScript

```bash
npm install
```

---

### 4. Salin File Environment

Linux / macOS

```bash
cp .env.example .env
```

Windows

```cmd
copy .env.example .env
```

---

### 5. Generate Application Key

```bash
php artisan key:generate
```

---

### 6. Konfigurasi Database

Sesuaikan konfigurasi database pada file `.env`.

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=rental_kendaraan
DB_USERNAME=root
DB_PASSWORD=
```

---

### 7. Jalankan Migrasi Database

```bash
php artisan migrate
```

Apabila project telah menyediakan data seeder:

```bash
php artisan db:seed
```

atau

```bash
php artisan migrate:fresh --seed
```

---

### 8. Menjalankan Aplikasi

```bash
php artisan serve
```

Aplikasi dapat diakses melalui:

```
http://127.0.0.1:8000
```

---

# Dependensi Utama

## Backend

- Laravel Framework
- Laravel Tinker

## Frontend

- Bootstrap 5.3 (CDN)
- Bootstrap Icons
- SweetAlert2

---

# Akun Default

Apabila menggunakan database seeder, akun berikut dapat digunakan untuk login.

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@gmail.com | admin |

> Data akun dapat berubah apabila isi seeder telah dimodifikasi.

# Lisensi

Project ini dikembangkan sebagai bagian dari tugas **LSP** dan digunakan untuk keperluan pembelajaran.

---

# Pengembang

**Fellycia Caroline**

Program Studi Informatika  
Universitas Multi Data Palembang