# Revisi 12 Fitur — Bacirita Wedding

Paket ini **menambah** file baru dan **memperbarui 6 file modul Undangan Digital** saja. File inti lama (`welcome.blade.php`, `HomeController`, `InquiryResource`, model `Inquiry`/`Schedule`/`SiteSetting`, dll.) **tidak ditimpa**. Di file lama itu Anda cukup menambah beberapa baris `@include` / `use` sesuai langkah di bawah.

Semua migrasi bersifat **aditif**: hanya membuat tabel baru dan menambah 1 kolom nullable. Tidak ada kolom yang diubah atau dihapus, jadi data lama aman.

---

## 1. Isi paket

### File BARU (47)

| File | Fitur |
|---|---|
| `config/bacirita.php` | Pengaturan kuota (2 slot), lama hold (72 jam), teks hero & pesan WA |
| `routes/bacirita.php` | `GET /booking/availability`, `POST /booking/soft-hold` |
| `app/Support/BookingSlot.php` | Logika kuota per tanggal + ringkasan soft-hold |
| `app/Support/Bacirita.php` | Helper nomor WA admin, link Konsultasi, data CMS untuk partial |
| `app/Support/SimpleXlsx.php` | Penulis file Excel .xlsx tanpa library tambahan |
| `app/Rules/DateHasAvailableSlot.php` | Rule validasi kuota (dipakai di `storeInquiry`) |
| `app/Http/Controllers/BookingController.php` | Kalender ketersediaan & soft-hold (JSON) |
| `app/Filament/Actions/InquiryExportActions.php` | Export Excel/CSV/PDF untuk `InquiryResource` |
| `app/Models/Crew.php`, `Vendor.php`, `BtsGallery.php`, `HeroSlide.php`, `Concerns/HasPublicMedia.php` | Model konten baru |
| `app/Filament/Resources/CrewResource.php` (+ Pages) | Menu **Crew BW** |
| `app/Filament/Resources/VendorResource.php` (+ Pages) | Menu **Vendor Rekanan** |
| `app/Filament/Resources/BtsGalleryResource.php` (+ Pages) | Menu **Galeri BTS** |
| `app/Filament/Resources/HeroSlideResource.php` (+ Pages) | Menu **Hero / Slideshow** |
| `database/migrations/2026_12_11_1000xx_*.php` (5 file) | `custom_settings` + tabel `crews`, `vendors`, `bts_galleries`, `hero_slides` |
| `database/seeders/CrewSeeder.php` | 10 slot crew kosong untuk diisi admin |
| `resources/views/partials/bacirita/*.blade.php` (11 file) | Head, preloader, navbar, hero, kalender, modal soft-hold, crew, vendor, galeri BTS, footer |
| `resources/views/exports/inquiries-pdf.blade.php` | Laporan PDF / siap cetak |

### File DIPERBARUI (6, semuanya dari modul Undangan Digital)

| File | Perubahan |
|---|---|
| `app/Models/Invitation.php` | 5 tema, warna bawaan tiap tema, 5 pasangan font, helper `custom_settings` |
| `app/Filament/Resources/InvitationResource.php` | Tab baru **5. Kustomisasi Tampilan** (warna, font, tampil/sembunyi section) |
| `app/Http/Controllers/InvitationController.php` | Mengirim font, warna kustom & visibilitas section ke view |
| `resources/views/invitations/show.blade.php` | Tema Sage Botanical & Royal Gold, kustomisasi, favicon `logo-bw.png`, preloader, logo `logo.png` di footer |
| `resources/views/partials/undangan-digital.blade.php` | Preview 5 tema di landing page |
| `database/seeders/InvitationDemoSeeder.php` | Demo untuk 5 tema |

---

## 2. Langkah pemasangan

> **Backup dulu:** salin folder proyek & export database dari HeidiSQL/phpMyAdmin Laragon.

### Langkah 1 — Logo
Pastikan dua file ini ada di folder `public/`:
- `public/logo-bw.png` (monogram BW: favicon & preloader)
- `public/logo.png` (logo lengkap: navbar & footer)

### Langkah 2 — Ekstrak ZIP
Ekstrak di root proyek (folder yang berisi `artisan`). Jika diminta, pilih **Replace** untuk 6 file modul undangan.

### Langkah 3 — Daftarkan rute (1 baris)
Di `routes/web.php`, letakkan sebelum rute catch-all (jika ada):
```php
require __DIR__ . '/bacirita.php';
```

### Langkah 4 — Pasang partial di `resources/views/welcome.blade.php`
Ganti bagian lama dengan `@include` berikut. Bagian yang tidak disebut tetap seperti semula.

```blade
<head>
    ...
    <script src="https://cdn.tailwindcss.com"></script>
    @include('partials.bacirita.head')            {{-- F9, F10, F11: favicon, font, auto-link Konsultasi --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body>
    @include('partials.bacirita.preloader')       {{-- F9: tepat setelah <body> --}}
    @include('partials.bacirita.navbar')          {{-- F6, F10, F11: ganti navbar lama --}}
    @include('partials.bacirita.hero')            {{-- F7: ganti hero lama --}}

    {{-- Section #tentang lama tetap. Di dalamnya, ganti grid crew lama dengan: --}}
    @include('partials.bacirita.crew-grid')       {{-- F4 --}}

    ... section Paket / Portofolio / Testimoni lama ...
    @include('partials.bacirita.bts-gallery')     {{-- F6: section #galeri-bts --}}
    @include('partials.bacirita.vendor-section')  {{-- F5 & F12: ganti section #vendor lama --}}
    @include('partials.undangan-digital')
    @include('partials.bacirita.booking-calendar'){{-- F1 & F8: ganti section #kalender lama --}}
    @include('partials.bacirita.footer')          {{-- F10, F11: ganti footer lama --}}
</body>
```

Penting:
- Alpine.js harus dimuat dengan `defer`, atau partial ditaruh **sebelum** tag `<script>` Alpine.
- Anchor menu navbar memakai `#beranda`, `#tentang`, `#paket`, `#portofolio`, `#galeri-bts`, `#testimoni`, `#vendor`, `#undangan-digital`, `#kalender`. Jika id section Anda berbeda, kirim menu sendiri:
  `@include('partials.bacirita.navbar', ['bwNav' => [['label' => 'Paket', 'href' => '#paket-wedding'], ...]])`
- **Ingin mempertahankan kartu vendor lama?** Jangan pasang `vendor-section`. Pasang `@include('partials.bacirita.vendor-modal')` saja, lalu beri atribut `data-bw-vendor="Katering"` (atau Venue, Dekorasi, dll.) pada kartu lama.

### Langkah 5 — Export di `InquiryResource` (F2)
Di `app/Filament/Resources/InquiryResource.php`, method `table()`:
```php
->headerActions([
    ...\App\Filament\Actions\InquiryExportActions::headerActions(),
])
->bulkActions([
    Tables\Actions\BulkActionGroup::make([
        Tables\Actions\DeleteBulkAction::make(),   // aksi lama tetap
        ...\App\Filament\Actions\InquiryExportActions::bulkActions(),
    ]),
])
```
- **Export Data** (tombol di atas tabel) mengunduh semua data sesuai filter/pencarian yang aktif.
- **Export terpilih** (bulk) mengunduh baris yang dicentang saja.
- **PDF:** jika `barryvdh/laravel-dompdf` sudah terpasang, hasilnya file .pdf. Jika belum, yang terunduh adalah file .html siap cetak (buka → Ctrl+P → Simpan sebagai PDF), tanpa error. Untuk PDF langsung jalankan `composer require barryvdh/laravel-dompdf`.

### Langkah 6 — Form soft-hold LAMA (opsional)
Kalender baru (Langkah 4) sudah memakai endpoint sendiri, jadi langkah ini **hanya perlu** jika form lama di `HomeController::storeInquiry` masih dipakai. Tambahkan 2 hal:
```php
// a) rule kuota pada validasi
'preferred_date' => ['required', 'date', new \App\Rules\DateHasAvailableSlot()],

// b) sebelum return redirect, agar modal konfirmasi muncul
\App\Support\BookingSlot::flashHold($inquiry);
```
Pasang juga `@include('partials.bacirita.hold-success-modal')` di `welcome.blade.php`.

### Langkah 7 — Jalankan perintah
```bash
php artisan migrate
php artisan db:seed --class=CrewSeeder             # 10 slot crew kosong (hanya jika tabel crews masih kosong)
php artisan db:seed --class=InvitationDemoSeeder   # opsional: demo 5 tema undangan
php artisan storage:link                           # lewati jika public/storage sudah ada
php artisan optimize:clear
```

### Langkah 8 — Upload video (opsional)
Livewire membatasi upload sementara 12 MB. Untuk video hero/BTS yang lebih besar:
```bash
php artisan livewire:publish --config
```
Lalu di `config/livewire.php` ubah `'rules' => null` menjadi `'rules' => ['required', 'file', 'max:51200']`, dan pastikan `upload_max_filesize` & `post_max_size` di php.ini ≥ 52M. Alternatif paling ringan: pakai **link YouTube** (galeri BTS) atau URL MP4.

---

## 3. Peta 12 fitur

| # | Fitur | Di mana |
|---|---|---|
| 1 | Kuota 2 klien/tanggal (Tersedia / Limited / Penuh + sisa slot) | `BookingSlot`, `DateHasAvailableSlot`, `booking-calendar` |
| 2 | Export Excel (.xlsx & .csv) dan PDF | `InquiryExportActions` → InquiryResource |
| 3 | 5 tema + kustom warna, font, section per undangan | Tab **5. Kustomisasi Tampilan** di Undangan Digital |
| 4 | Grid 10 crew dikelola dari CMS | `/admin` → **Crew BW** + `crew-grid` |
| 5 & 12 | Vendor rekanan + pop-up galeri kolaborasi per kategori | `/admin` → **Vendor Rekanan** + `vendor-section` / `vendor-modal` |
| 6 | Submenu & section Galeri Bacirita Wedding (BTS) | `/admin` → **Galeri BTS** + `bts-gallery` + submenu navbar |
| 7 | Hero video / slideshow foto klien | `/admin` → **Hero / Slideshow** + `hero` |
| 8 | Modal konfirmasi soft-hold + tombol WA admin | `hold-success-modal` |
| 9 | Preloader logo BW | `preloader` |
| 10 | Favicon `logo-bw.png`, logo `logo.png` di navbar & footer | `head`, `navbar`, `footer`, `invitations/show` |
| 11 | Semua tombol "Konsultasi" ke WhatsApp admin (tab baru); `#kalender` khusus "Booking Tanggal" | `head` (otomatis untuk tombol lama) + `navbar`, `hero`, `footer` |

---

## 4. Asumsi & catatan teknis

- **Nama kolom** mengikuti struktur lama: `inquiries.couple_name, whatsapp, preferred_date, package, status, hold_expires_at, message` dan `site_settings.formatted_whatsapp`. Kode hanya mengisi kolom yang benar-benar ada di tabel, jadi tidak error jika ada kolom yang tidak dipakai.
- **Paket:** jika tabel `inquiries` memakai `package_id`, id paket yang disimpan; jika memakai `package` (teks), nama paket yang disimpan.
- **Status booking aktif:** `confirmed`, atau `soft_hold` yang `hold_expires_at`-nya belum lewat (soft_hold tanpa batas waktu tetap dihitung aktif). Nilai status bisa diganti di `config/bacirita.php`.
- **Tabel `schedules`** ikut dihitung sebagai entri manual admin (kolom tanggal dideteksi otomatis: `date`, `event_date`, `schedule_date`, dll.). Baris yang punya `inquiry_id` tidak dihitung dua kali. Status `full/penuh/blocked/closed/libur` langsung membuat tanggal **Penuh**. Status `available/cancelled/batal/expired` diabaikan. Matikan dengan `BW_COUNT_SCHEDULES=false` di `.env` jika tidak diperlukan.
- **Anti double-booking:** soft-hold memakai lock per tanggal dan cek ulang kuota sebelum menyimpan.
- **Nomor WhatsApp pelanggan** dari form baru disimpan dalam format `62…`.
- **Tombol "Konsultasi" lama** di halaman otomatis diarahkan ke WA admin oleh script di `head`. Tombol `submit` form dan teks yang mengandung "booking/tanggal/kalender" tidak disentuh. Kecualikan elemen tertentu dengan `data-bw-konsultasi="off"`.
- **Undangan lama** tanpa `custom_settings` tampil persis seperti sebelumnya (semua section tampil, warna & font bawaan tema).
- File foto/video lama di storage otomatis dihapus saat diganti atau datanya dihapus dari CMS.

## 5. Yang sudah diuji

- Semua file PHP & Blade lolos lint dan kompilasi Blade.
- Logika kuota diuji di SQLite: 0/1/2 booking, soft_hold kedaluwarsa, cancelled, schedules manual & blokir penuh, tanpa dobel hitung. Pembuatan inquiry, ringkasan soft-hold, dan baris export juga diuji.
- File .xlsx dibuka dengan LibreOffice & openpyxl tanpa error.
- Halaman depan & undangan (5 tema + 1 kustom) dirender dan diklik di Chrome headless: preloader, hero slide, submenu, crew, galeri BTS + lightbox, pop-up vendor + foto, kalender (Limited/Penuh, sisa slot, validasi 422), modal soft-hold, menu mobile, serta redirect tombol Konsultasi ke WA.
- Panel `/admin` tidak bisa dijalankan di lingkungan uji. Metode Filament yang dipakai sudah dicocokkan dengan source resmi Filament v3. Mohon cek sekali setelah pemasangan.
