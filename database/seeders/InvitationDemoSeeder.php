<?php

namespace Database\Seeders;

use App\Models\Invitation;
use Illuminate\Database\Seeder;

/**
 * Membuat 5 undangan DEMO (1 per tema) untuk tombol "Preview" di landing page:
 *   /u/demo-monochrome-editorial
 *   /u/demo-classic-islamic
 *   /u/demo-pure-ivory
 *   /u/demo-sage-botanical
 *   /u/demo-royal-gold
 *
 * Jalankan: php artisan db:seed --class=InvitationDemoSeeder
 * Aman dijalankan ulang (updateOrCreate berdasarkan slug).
 * Semua data di bawah adalah CONTOH fiktif — silakan ganti foto & teks lewat CMS /admin.
 */
class InvitationDemoSeeder extends Seeder
{
    public function run(): void
    {
        $akad = now()->addMonths(3)->startOfWeek()->addDays(5); // Sabtu, ±3 bulan dari sekarang

        foreach (array_keys(Invitation::THEMES) as $theme) {
            Invitation::updateOrCreate(
                ['slug' => 'demo-' . $theme],
                [
                    'theme' => $theme,
                    'timezone' => Invitation::DEFAULT_TIMEZONE,
                    'is_active' => true,

                    'groom_name' => 'Raka',
                    'groom_full_name' => 'Raka Pratama, S.T.',
                    'groom_parents' => "Putra pertama dari\nBapak Ahmad (Contoh) & Ibu Fatimah (Contoh)",

                    'bride_name' => 'Nadya',
                    'bride_full_name' => 'Nadya Salsabila, S.Pd.',
                    'bride_parents' => "Putri kedua dari\nBapak Yusuf (Contoh) & Ibu Aisyah (Contoh)",

                    'quote_title' => Invitation::DEFAULT_QUOTE_TITLE,
                    'quote_text' => Invitation::DEFAULT_QUOTE_TEXT,

                    'akad_date' => $akad->toDateString(),
                    'akad_time' => '08:00',
                    'akad_venue' => 'Masjid Contoh',
                    'akad_address' => 'Jl. Contoh No. 1 (alamat demo)',
                    'akad_maps_url' => null,

                    'resepsi_date' => $akad->toDateString(),
                    'resepsi_time' => '11:00',
                    'resepsi_venue' => 'Gedung Contoh',
                    'resepsi_address' => 'Jl. Contoh No. 2 (alamat demo)',
                    'resepsi_maps_url' => null,

                    'bank_accounts' => [
                        ['bank_name' => 'Bank Contoh', 'account_number' => '0000000000', 'account_holder' => 'Raka Pratama (Demo)'],
                    ],
                ]
            );
        }
    }
}
