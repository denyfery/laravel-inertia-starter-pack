# Laravel Premium Starter

A premium starter kit built on Laravel 13 with Inertia.js, React 18, Tailwind CSS, and Spatie packages for permissions and activity logging.

## 🚀 Ringkasan

Proyek ini adalah starter application yang siap dikembangkan untuk kebutuhan web modern dengan:

- Laravel 13 + PHP 8.3
- Inertia.js + React 18
- Tailwind CSS + Vite
- Laravel Sanctum authentication
- Laravel Breeze scaffolding
- Spatie Permission untuk role/permission management
- Spatie Activity Log untuk audit trail
- Ziggy untuk route helper di frontend
- Pest untuk testing

## 📦 Fitur Utama

- Otentikasi dan registrasi pengguna
- Role dan permission management
- Activity log untuk menangkap aktivitas pengguna
- Frontend React yang terintegrasi dengan Laravel melalui Inertia
- Build asset modern dengan Vite

## ⚙️ Persyaratan Sistem

- PHP `^8.3`
- Composer
- Node.js `18+`
- NPM atau Yarn
- Database MySQL, PostgreSQL, SQLite, atau database lain yang didukung Laravel

## 🧩 Instalasi

1. Clone repository:

   ```bash
git clone https://github.com/denyfery/Laravel-Premium-Starter.git
cd laravel-premium-starter
```


2. Install dependency PHP:

   ```bash
composer install
```

3. Copy environment file dan generate application key:

   ```bash
cp .env.example .env
php artisan key:generate
```

4. Set konfigurasi database di `.env`.

5. Jalankan migrasi:

   ```bash
php artisan migrate
```

6. Install dependency frontend:

   ```bash
npm install
```

7. Build asset:

   ```bash
npm run build
```

## 🧪 Pengembangan Lokal

Jalankan mode development dengan frontend hot reload dan backend:

```bash
npm run dev
```

Atau gunakan script Composer untuk menjalankan stack development jika sudah dikonfigurasi:

```bash
composer dev
```

## ✅ Testing

Jalankan test suite dengan:

```bash
composer test
```

## 🗂️ Struktur Proyek

- `app/` - logika aplikasi Laravel
- `routes/` - definisi route
- `resources/js/` - frontend React + Inertia
- `resources/css/` - Tailwind CSS
- `database/migrations/` - migrasi database
- `database/seeders/` - seeder data awal
- `tests/` - unit dan feature tests

## 📦 Perintah Composer Penting

- `composer install` - install dependency PHP
- `composer setup` - install dependency, buat env, generate key, migrasi, dan build asset
- `composer dev` - jalankan environment development
- `composer test` - jalankan test

## 🚀 Rilis ke GitHub

1. Buat repository di GitHub.
2. Tambahkan remote origin:

   ```bash
git remote add origin https://github.com/<username>/<repository>.git
```

3. Commit semua perubahan:

   ```bash
git add .
git commit -m "Initial release"
```

4. Push ke GitHub:

   ```bash
git push -u origin main
```

## 📄 Lisensi

Proyek ini menggunakan lisensi `MIT`.
