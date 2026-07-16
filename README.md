# 🚗 LSP Rental Kendaraan

Sistem Rental Kendaraan berbasis web yang dikembangkan menggunakan **Laravel 12**. Aplikasi ini digunakan untuk mengelola proses penyewaan kendaraan mulai dari pengelolaan data kendaraan, pelanggan, transaksi rental, hingga proses pengembalian kendaraan.

---

# 📌 Fitur

- Login & Authentication
- Manajemen Data Kendaraan
- Manajemen Data Penyewa
- Manajemen Kategori Kendaraan
- Proses Penyewaan Kendaraan
- Pengembalian Kendaraan
- Riwayat Transaksi
- Dashboard Admin
- Upload Gambar Kendaraan
- Validasi Data

---

# 🛠 Tech Stack

| Teknologi | Versi |
|-----------|--------|
| PHP | >= 8.2 |
| Laravel | 12.x |
| MySQL | 8.x |
| Composer | 2.x |
| Node.js | >=20 |
| NPM | >=10 |
| Vite | 7.x |
| Tailwind CSS | 4.x |
| Axios | 1.x |

---

# 📂 Struktur Project

```
app/
bootstrap/
config/
database/
public/
resources/
routes/
storage/
tests/
vendor/
```

---

# ⚙️ Persyaratan Sistem

Sebelum menjalankan project, pastikan perangkat telah menginstall:

- PHP 8.2 atau lebih baru
- Composer
- Node.js
- NPM
- MySQL Server
- Git

---

# 📥 Instalasi

## 1. Clone Repository

```bash
git clone https://github.com/username/LSP_RentalKendaraan.git
```

Masuk ke folder project

```bash
cd LSP_RentalKendaraan
```

---

## 2. Install Dependency PHP

```bash
composer install
```

---

## 3. Install Dependency Javascript

```bash
npm install
```

---

## 4. Copy Environment

```bash
cp .env.example .env
```

atau pada Windows

```bash
copy .env.example .env
```

---

## 5. Generate Application Key

```bash
php artisan key:generate
```

---

## 6. Konfigurasi Database

Edit file `.env`

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=rental_kendaraan
DB_USERNAME=root
DB_PASSWORD=
```

---

## 7. Jalankan Migrasi

```bash
php artisan migrate
```

Jika menggunakan Seeder

```bash
php artisan db:seed
```

atau

```bash
php artisan migrate --seed
```

---

## 8. Build Asset

Mode Development

```bash
npm run dev
```

Mode Production

```bash
npm run build
```

---

## 9. Jalankan Server

```bash
php artisan serve
```

Aplikasi dapat diakses melalui

```
http://127.0.0.1:8000
```

---

# 📦 Dependensi Utama

## PHP

- laravel/framework ^12
- laravel/tinker

## Development

- fakerphp/faker
- laravel/pint
- laravel/pail
- phpunit

## Frontend

- Vite
- Tailwind CSS
- Axios
- Laravel Vite Plugin

---

# 📁 Environment

Pastikan file `.env` telah dikonfigurasi.

Contoh:

```env
APP_NAME="Rental Kendaraan"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000
```

---

# 🔐 Authentication

Project menggunakan authentication bawaan Laravel.

Pastikan telah menjalankan migration agar tabel users tersedia.

---

# 🚀 Menjalankan Project

Jalankan dua terminal.

Terminal pertama

```bash
php artisan serve
```

Terminal kedua

```bash
npm run dev
```

---

# 📸 Screenshot

Tambahkan screenshot aplikasi pada folder berikut

```
docs/
│
├── dashboard.png
├── login.png
├── kendaraan.png
└── transaksi.png
```

Lalu tampilkan

```md
## Dashboard

![Dashboard](docs/dashboard.png)

## Login

![Login](docs/login.png)
```

---

# 🧪 Testing

Menjalankan seluruh testing

```bash
php artisan test
```

atau

```bash
vendor/bin/phpunit
```

---

# 📄 Lisensi

Project ini dikembangkan sebagai bagian dari proyek **LSP / Tugas Akhir** dan hanya digunakan untuk kebutuhan akademik.

---

# 👨‍💻 Developer

**Nama:** Fellycia Caroline

Universitas Multi Data Palembang

Program Studi Informatika

---

# 🤝 Kontribusi

1. Fork repository
2. Buat branch baru

```bash
git checkout -b feature/nama-feature
```

3. Commit perubahan

```bash
git commit -m "Menambahkan fitur"
```

4. Push

```bash
git push origin feature/nama-feature
```

5. Buat Pull Request

---

# 📞 Kontak

Apabila terdapat pertanyaan terkait project ini, silakan menghubungi developer melalui GitHub atau email yang tertera pada profil.