<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors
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
We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
