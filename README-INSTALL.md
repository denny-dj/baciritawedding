# Wedding Organizer Premium — Laravel 11 + Filament v3

Paket ini berisi file **override** untuk project Laravel 11 baru. Ikuti langkah 1 → 6 berurutan.

---

## 1. Instalasi dari nol (terminal)

```bash
# 1) Project Laravel 11 (PHP 8.2+, Composer 2, Node 18+)
composer create-project laravel/laravel:^11.0 wo-premium
cd wo-premium

# 2) FilamentPHP v3 (admin panel di /admin)
composer require filament/filament:"^3.2" -W
php artisan filament:install --panels      # jawab ID panel: admin

# 3) Tailwind CSS v3 + Alpine.js
npm install -D tailwindcss@3 postcss autoprefixer @tailwindcss/forms
npm install alpinejs @alpinejs/collapse
```

## 2. Salin file dari paket ini

Ekstrak zip, lalu salin isinya ke root project (timpa file yang sudah ada):

| File | Keterangan |
|---|---|
| `database/migrations/2026_01_01_00000{1-5}_*.php` | 5 tabel: packages, portfolios, schedules, reviews, inquiries |
| `app/Models/*.php` | Package, Portfolio, Schedule, Review, Inquiry, **User** (implements FilamentUser) |
| `app/Filament/Resources/*` | 5 Resource + halaman List/Create/Edit |
| `app/Filament/Widgets/ReservationStats.php` | Kartu statistik di dashboard admin |
| `app/Providers/Filament/AdminPanelProvider.php` | Warna brand, font, grup navigasi |
| `app/Http/Controllers/HomeController.php` | Landing page + endpoint soft-hold |
| `routes/web.php` | `/` dan `POST /inquiry` (throttle 5/menit) |
| `resources/views/welcome.blade.php` | Landing page lengkap + komponen Alpine.js |
| `resources/css/app.css`, `resources/js/app.js` | Entry Tailwind & Alpine |
| `tailwind.config.js`, `postcss.config.js` | Palet Ivory / Sage / Champagne / Charcoal |
| `config/wedding.php` | Pengaturan brand, nomor WA, durasi soft-hold |
| `database/seeders/DatabaseSeeder.php` | Data **contoh fiktif** untuk uji tampilan |

## 3. Konfigurasi `.env`

```dotenv
APP_NAME="Maison Ivoire Wedding"
APP_URL=http://localhost:8000
APP_LOCALE=id
APP_FAKER_LOCALE=id_ID
APP_TIMEZONE=Asia/Jakarta        # Laravel 11: atur juga 'timezone' di config/app.php jika tidak membaca env

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=wo_premium
DB_USERNAME=root
DB_PASSWORD=

FILESYSTEM_DISK=public

# --- Wedding settings (config/wedding.php) ---
WEDDING_BRAND_NAME="Maison Ivoire Wedding"
WEDDING_TAGLINE="Curated Weddings, Quietly Unforgettable"
WEDDING_WHATSAPP=6281234567890     # format 62..., tanpa "+"
WEDDING_INSTAGRAM=https://instagram.com/akunanda
WEDDING_ADDRESS="Jakarta, Indonesia"
WEDDING_SOFT_HOLD_HOURS=48
WEDDING_CALENDAR_MONTHS=18
WEDDING_EMPTY_DATE_AVAILABLE=true  # tanggal tanpa data = Tersedia
WEDDING_ADMIN_EMAIL_DOMAINS=       # contoh: maisonivoire.id (wajib diisi di production)
```

## 4. Database, storage, user admin

```bash
php artisan migrate
php artisan db:seed                # opsional: data contoh (admin@example.com / password)
php artisan storage:link           # wajib agar foto upload tampil di website
php artisan make:filament-user     # buat akun admin asli
```

Taruh foto cadangan Hero di `public/images/hero.jpg` (dipakai jika belum ada portofolio bertanda "Jadikan background Hero").

## 5. Jalankan

```bash
npm run dev          # atau: npm run build (production)
php artisan serve
```

- Website publik: http://localhost:8000
- Admin CMS: http://localhost:8000/admin

## 6. Alur kerja admin

1. **Paket Wedding** → isi harga, benefit (drag untuk urutan), badge "Most Popular" (kartu tampil menonjol).
2. **Portofolio & Galeri** → upload sampul + banyak foto galeri, seret thumbnail untuk urutan lightbox.
3. **Kalender Jadwal** → tandai tanggal `Tersedia / Sisa 1 Slot / Booked`. Catatan internal **tidak pernah** dikirim ke browser (`$hidden` + query hanya ambil `event_date, status`).
4. **Booking Inquiries** → soft-hold dari website masuk dengan status `Soft-Hold` + batas waktu. Tombol **Konfirmasi Booking** otomatis menandai tanggal di kalender sebagai Booked.
5. **Review Sosial Media** → isi `URL Postingan Asli` agar tombol "Lihat Postingan Asli ↗" muncul.

## Catatan & asumsi

- Soft-hold **tidak** mengubah status kalender otomatis — admin yang memutuskan setelah follow-up (mencegah tanggal terkunci oleh spam). Inquiry yang lewat batas hold ditandai merah di tabel & widget dashboard.
- Tanggal yang belum diinput admin dianggap **Tersedia** (`WEDDING_EMPTY_DATE_AVAILABLE=true`). Set `false` jika hanya ingin membuka tanggal yang diinput manual.
- Proteksi form: CSRF, validasi server, throttle 5 request/menit/IP, honeypot field.
- Data seeder bersifat fiktif — hapus sebelum go-live; review harus berasal dari klien nyata dengan link yang bisa diverifikasi.
