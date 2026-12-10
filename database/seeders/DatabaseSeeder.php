<?php

namespace Database\Seeders;

use App\Models\Package;
use App\Models\Review;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * DATA CONTOH untuk uji tampilan. Semua nama, harga, dan review di bawah ini FIKTIF —
 * hapus/ganti lewat panel admin sebelum website go-live.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin WO', 'password' => 'password'] // ganti segera setelah login pertama
        );

        $intimate = Package::create([
            'name'           => 'Intimate',
            'tagline'        => 'Perayaan hangat bersama orang-orang terdekat',
            'price_start'    => 45000000,
            'guest_estimate' => '50 – 100 tamu',
            'benefits'       => ['Konsultasi konsep & moodboard', 'Dekorasi pelaminan minimalis', 'Koordinator hari-H (4 crew)', 'Dokumentasi foto 1 fotografer'],
            'sort_order'     => 1,
        ]);

        $signature = Package::create([
            'name'           => 'Signature',
            'tagline'        => 'Paket terlengkap untuk resepsi berkesan',
            'price_start'    => 120000000,
            'guest_estimate' => '300 – 500 tamu',
            'benefits'       => ['Full wedding planning 6 bulan', 'Dekorasi venue & photobooth', 'Koordinator hari-H (10 crew)', 'Foto & video cinematic', 'MUA & busana pengantin', 'Entertainment akustik'],
            'badge'          => 'Most Popular',
            'sort_order'     => 2,
        ]);

        Package::create([
            'name'           => 'Grand Ballroom',
            'tagline'        => 'Kemewahan penuh untuk perayaan berskala besar',
            'price_start'    => 250000000,
            'guest_estimate' => '800 – 1.500 tamu',
            'benefits'       => ['Semua benefit Signature', 'Manajemen vendor end-to-end', 'Koordinator hari-H (20 crew)', 'Live band & stage lighting', 'Same-day edit video'],
            'sort_order'     => 3,
        ]);

        // Kalender: beberapa tanggal contoh di 2 bulan ke depan
        $statuses = ['booked', 'limited', 'booked', 'available', 'limited', 'booked'];
        foreach ($statuses as $i => $status) {
            Schedule::updateOrCreate(
                ['event_date' => now()->addDays(7 + $i * 6)->toDateString()],
                ['status' => $status, 'internal_note' => $status === 'booked' ? 'Contoh: Klien A — Venue B' : null]
            );
        }

        Review::create([
            'couple_name'      => 'Contoh: Nadia & Rizky',
            'package_id'       => $signature->id,
            'platform'         => 'instagram_story',
            'quote'            => 'Tim-nya tenang banget di hari-H, kami tinggal menikmati acara.',
            'instagram_handle' => 'contoh.akun',
            'source_url'       => 'https://www.instagram.com/',
            'posted_at'        => now()->subWeeks(3),
        ]);

        Review::create([
            'couple_name' => 'Contoh: Sarah & Dimas',
            'package_id'  => $intimate->id,
            'platform'    => 'google',
            'quote'       => 'Detail dekorasinya persis seperti moodboard. Komunikasi cepat dan rapi.',
            'rating'      => 5,
            'source_url'  => 'https://www.google.com/maps',
            'posted_at'   => now()->subMonths(2),
        ]);
    }
}
