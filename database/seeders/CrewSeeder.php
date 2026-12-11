<?php

namespace Database\Seeders;

use App\Models\Crew;
use Illuminate\Database\Seeder;

/**
 * Membuat 10 SLOT crew kosong (placeholder) agar admin tinggal mengganti foto, nama & posisi di /admin → Crew BW.
 * Hanya berjalan jika tabel crews masih kosong (aman dijalankan ulang).
 *
 * Jalankan: php artisan db:seed --class=CrewSeeder
 */
class CrewSeeder extends Seeder
{
    public function run(): void
    {
        if (Crew::query()->exists()) {
            $this->command?->info('Tabel crews sudah berisi data — seeder dilewati.');

            return;
        }

        foreach (range(1, Crew::DISPLAY_LIMIT) as $i) {
            Crew::create([
                'name' => 'Crew BW ' . str_pad((string) $i, 2, '0', STR_PAD_LEFT),
                'position' => 'Posisi (ubah di CMS)',
                'sort_order' => $i,
                'is_active' => true,
            ]);
        }
    }
}
