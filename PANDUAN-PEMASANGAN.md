# Modul Undangan Digital — Bacirita Wedding

Modul ini **hanya menambah file baru**. Tabel, model, dan halaman lama (packages, portfolios, schedules, reviews, inquiries, site_settings) tidak diubah. File yang sudah ada hanya perlu ditambah **2 baris**: satu di `routes/web.php`, satu di `welcome.blade.php`.

## Isi paket

| File | Fungsi |
|---|---|
| `database/migrations/2026_12_10_100000_create_invitations_table.php` | Tabel `invitations` + `invitation_rsvps` |
| `database/seeders/InvitationDemoSeeder.php` | 3 undangan demo untuk tombol *Preview* di landing page |
| `app/Models/Invitation.php`, `app/Models/InvitationRsvp.php` | Model + relasi, link tamu, pesan WA, Google Calendar/Maps |
| `app/Filament/Resources/InvitationResource.php` (+ `Pages/`, `RelationManagers/`) | Menu **Undangan Digital** di `/admin` |
| `app/Http/Controllers/InvitationController.php` | `show` & `storeRsvp` |
| `routes/invitations.php` | Rute `/u/{slug}` & `/u/{slug}/rsvp` |
| `resources/views/invitations/show.blade.php` | Halaman undangan publik (Tailwind CDN + Alpine.js) |
| `resources/views/partials/undangan-digital.blade.php` | Section `#undangan-digital` untuk landing page |

## Langkah pemasangan

1. **Ekstrak ZIP di root proyek Laravel** (folder yang berisi `artisan`). Strukturnya sudah sesuai.

2. **Daftarkan rute.** Tambahkan satu baris ini di `routes/web.php`, letakkan **sebelum** rute catch-all seperti `/{slug}` (kalau ada):
   ```php
   require __DIR__ . '/invitations.php';
   ```

3. **Pasang section di landing page.** Di `resources/views/welcome.blade.php`, sisipkan di posisi yang diinginkan (misalnya setelah section Paket):
   ```blade
   @include('partials.undangan-digital')
   ```
   Jika menu navigasi landing page punya anchor, tambahkan link ke `#undangan-digital`.

4. **Jalankan perintah berikut:**
   ```bash
   php artisan migrate
   php artisan storage:link          # lewati jika public/storage sudah ada
   php artisan db:seed --class=InvitationDemoSeeder   # opsional: demo untuk tombol Preview
   php artisan optimize:clear
   ```

5. **Cek `.env`:** `APP_URL` harus berisi domain asli (misalnya `https://baciritawedding.com`). Nilai ini dipakai untuk URL foto/musik dan link tamu.

6. **Batas upload server** (untuk MP3 hingga 10 MB): pastikan `upload_max_filesize` dan `post_max_size` di php.ini ≥ 12M. Di hosting, pengaturan ini biasanya ada di menu *PHP Configuration*.

## Cara pakai (tim admin)

1. `/admin` → **Undangan Digital** → **Buat Undangan Digital**.
2. Isi 4 tab: *Pengaturan & Tema*, *Data Mempelai*, *Waktu & Lokasi Acara*, *Galeri, Musik & Amplop Digital*. Slug terisi otomatis dari nama mempelai.
3. Di tabel atau halaman Edit:
   - **Buka Undangan**: membuka `/u/{slug}` di tab baru.
   - **Buat Link Tamu**: tulis satu nama per baris. Nomor WA boleh ditambahkan setelah tanda `|`, misalnya `Bapak Ahmad & Keluarga | 081234567890`. Daftar 2 kolom dari Excel juga bisa langsung ditempel. Setiap tamu mendapat tombol **Salin Link** dan **Kirim via WhatsApp** dengan teks undangan Islami otomatis.
4. Tab **RSVP & Ucapan Tamu** di halaman Edit: memantau kehadiran (ringkasan jumlah hadir/orang), menyembunyikan ucapan yang tidak pantas, menambah RSVP manual, dan **Unduh CSV**.

## Catatan teknis & asumsi

- **Kolom tambahan `timezone`** (WIB/WITA/WIT, default **WITA**) dipakai agar hitung mundur dan Google Calendar akurat. Default bisa diganti di form atau di `Invitation::DEFAULT_TIMEZONE`.
- **Durasi acara** di Google Calendar diasumsikan **2 jam (akad)** dan **3 jam (resepsi)**, karena skema hanya menyimpan jam mulai. Ubah di `Invitation::EVENT_DURATION_HOURS`.
- **Harga & isi paket** di landing page (Rp 350.000 / Rp 650.000) ada di bagian `@php` paling atas `partials/undangan-digital.blade.php`. Daftar fitur di kedua kartu sengaja dibuat **sama** (sesuai fitur yang benar-benar tersedia). Silakan sesuaikan jika ada pembeda antar paket.
- **Nomor WA admin** diambil dari `$setting->formatted_whatsapp`. Format `08…`, `+62…`, maupun `62…` semua otomatis dirapikan menjadi `62…`.
- Undangan **non-aktif** menampilkan 404 untuk publik, tetapi tetap bisa di-preview oleh admin yang sedang login.
- RSVP otomatis **tampil** (`is_approved = true`). Admin bisa menyembunyikannya dari CMS. Ada proteksi spam (honeypot + batas 10 kiriman/menit per IP).
- Saat foto/musik diganti atau undangan dihapus, file lama di `storage/app/public/invitations/` ikut dibersihkan.
- Halaman undangan diberi `noindex` agar tidak muncul di Google.
- Tombol **Salin** butuh HTTPS untuk Clipboard API. Di HTTP (lokal) sudah disediakan cara cadangan.
- Section landing page memakai **CSS ter-scope** (`#undangan-digital …`), jadi tidak perlu `npm run build` dan tidak mengganggu style section lain.
