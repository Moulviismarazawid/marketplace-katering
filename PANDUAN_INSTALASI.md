# Panduan Instalasi Marketplace Katering

## 1. Gambaran Singkat

Ini adalah aplikasi marketplace katering berbasis Laravel 12. User bisa register sebagai merchant (penjual katering) atau customer (kantor yang mau pesan katering). Ada juga role admin untuk manage merchant dan banner. Untuk jalan, kamu butuh PHP 8.2+, Composer, Node.js, dan MySQL (atau SQLite buat development).

---

## 2. Persiapan Alat

Siapkan ini dulu di laptop kamu:

- **PHP 8.2 atau lebih tinggi** — cek dengan `php -v`
- **Composer** — buat install dependency PHP, cek dengan `composer --version`
- **Node.js + NPM** — buat compile assets (Tailwind), cek dengan `node -v` dan `npm -v`
- **MySQL atau MariaDB** — buat database. Kalau mau yang lebih ringan, bisa pakai SQLite (sudah default Laravel).
- **Ekstensi PHP** — Pastikan installed: `pdo_mysql` (kalau pakai MySQL), `mbstring`, `xml`, `gd`, `zip`.

---

## 3. Cara Install dari Nol

Langsung aja, ikutin langkah ini:

```
bash
# 1. Clone repo
git clone <url-repo> marketplace-katering
cd marketplace-katering

# 2. Install dependency PHP
composer install

# 3. Copy .env
copy .env.example .env   # Windows
# atau cp .env.example .env   # Linux/Mac

# 4. Generate APP_KEY
php artisan key:generate

# 5. Setup database
# Pilih salah satu:

# Opsi A: SQLite (gak perlu install MySQL)
# Buat file database.sqlite di folder database
touch database/database.sqlite
# Edit .env: DB_CONNECTION=sqlite
# Edit .env: DB_DATABASE=/full/path/ke/database/database.sqlite

# Opsi B: MySQL
# Buat database baru di MySQL (nama: marketplace_katering)
# Edit .env sesuai koneksi MySQL kamu:
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=marketplace_katering
# DB_USERNAME=root
# DB_PASSWORD=password_kamu

# 6. Jalankan migration dan seeder
php artisan migrate --seed

# 7. Buat link untuk storage (wajib buat foto banner/menu bisa muncul)
php artisan storage:link

# 8. Install dan build frontend (Tailwind)
npm install
npm run build

# 9. Jalanin server
php artisan serve
```

Buka browser ke `http://127.0.0.1:8000` — web harusnya sudah bisa diakses.

---

## 4. Library dan Fitur yang Dipakai

### Laravel Breeze (Auth)

- **Cara install**: Sudah include di `require-dev` composer.json, jadi waktu `composer install` sudah keinstall otomatis.
- **Fungsi**: Login, register, reset password.
- **Catatan**: Breeze sudah terintegrasi sama Blade views di `resources/views/auth/`.

### TailwindCSS + Lucide Icons

- **Cara install**: Tidak perlu install via NPM karena sudah pake CDN di layout.
- **Lihat di**: `resources/views/layouts/app.blade.php` dan `guest.blade.php`.
- **Pakai CDN**:

```
html
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>

```

- **Tidak perlu build** karena langsung dari CDN.

### Storage untuk Upload Gambar

- **Fungsi**: Simpen foto banner, menu, dan bukti pembayaran (proof payment).
- **Lokasi**: `storage/app/public/`
- **Wajib**: Jalankan `php artisan storage:link` agar bisa diakses dari browser.

### Doctrine DBAL

- **Dari composer.json**: `doctrine/dbal: ^4.4`
- **Fungsi**: Untuk migration yang butuh modify column.
- **Cara install**: Sudah include waktu `composer install`.

### Invoice (Download HTML)

- **Catatan**: Invoice di-download sebagai file HTML, bukan PDF. Tidak perlu DomPDF atau library PDF lain.
- **Lihat**: `app/Http/Controllers/Merchant/InvoiceController.php` dan `Customer/InvoiceController.php` — method `download()` merender Blade jadi HTML.

### Queue dan Cache

- **Status**: Tidak terlihat ada penggunaan queue (job) atau cache di codebase ini.
- **Kalau suatu saat butuh**: Install Redis, lalu edit `.env`:

```
  QUEUE_CONNECTION=redis
  CACHE_STORE=redis

```

---

## 5. Checklist Error yang Mungkin Terjadi

### 500 Error / Page Error

```
bash
# Cek log error
cat storage/logs/laravel.log
```

Cari bagian "exception" buat tau penyebabnya.

### Gambar Tidak Muncul

1. Pastikan sudah jalankan `php artisan storage:link`
2. Cek folder `storage/app/public/` — file harus ada di situ
3. Kalau pakai MySQL, pastikan folder `storage` writable (`chmod -R 775 storage`)

### Menu Tidak Muncul di Landing Page

- Cek di database: tabel `merchants` — kolom `approved_at` harus tidak null dan `is_active` harus `1`.
- Kalau belum di-approve login sebagai admin, terus approve merchant lewat dashboard admin.

### Route Tidak Ketemu

```
bash
php artisan route:list
```

Cek apakah route yang kamu akses sudah benar.

### Migration Gagal

1. Cek konfigurasi database di `.env`
2. Kalau pakai MySQL, pastikan database sudah dibuat:

```
sql
   CREATE DATABASE marketplace_katering;

```

3. Kalau error duplicate column, hapus dulu:

```
bash
   php artisan migrate:fresh --seed

```

---

## 6. Akun Demo

Setelah seeding, kamu bisa login pakai akun-akun ini:

| Role        | Email                  | Password   |
| ----------- | ---------------------- | ---------- |
| Super Admin | `superadmin@demo.test` | `password` |
| Merchant    | `merchant@demo.test`   | `password` |
| Merchant    | `tapis@demo.test`      | `password` |
| Merchant    | `krakatau@demo.test`   | `password` |
| Customer    | `customer@demo.test`   | `password` |

**Catatan**:

- Akun merchant dari DemoLampungSeeder (tapis@demo.test dan krakatau@demo.test) sudah di-approve, jadi menu mereka langsung muncul di landing page.
- Akun merchant dari DemoSeeder (merchant@demo.test) belum di-approve, jadi menu belum muncul di landing page.
- Login sebagai super admin buat approve merchant yang belum di-approve.

---

## 7. Catatan Tambahan

- **Akses Landing Page**: `http://127.0.0.1:8000/`
- **Menu baru muncul kalau**: merchant sudah di-approve oleh admin.
- **Upload bukti pembayaran**: Customer upload lewat halaman invoice (route `customer.payments.store`).
- **Banner di landing**: Manage dari dashboard admin (`admin/banners`).

---

Enjoy! Kalau ada masalah lain, cek log atau tanya developer sebelumnya ya.
