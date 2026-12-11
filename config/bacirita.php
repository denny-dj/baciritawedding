<?php

/*
|--------------------------------------------------------------------------
| Konfigurasi Modul Bacirita Wedding (revisi 12 fitur)
|--------------------------------------------------------------------------
| Semua nilai di bawah bisa diubah tanpa menyentuh kode lain.
| Setelah mengubah file ini jalankan: php artisan config:clear
*/

return [

    // ------------------------------------------------------------------
    // 1. Kuota booking per tanggal (kalender & validasi soft-hold)
    // ------------------------------------------------------------------
    'booking' => [
        // Maksimal acara/klien per tanggal.
        'max_slots' => (int) env('BW_MAX_SLOTS', 2),

        // Lama soft-hold (jam). 72 jam = 3 x 24 jam.
        'hold_hours' => (int) env('BW_HOLD_HOURS', 72),

        // Batas tanggal paling cepat yang bisa di-hold (hari dari hari ini).
        'min_days_ahead' => (int) env('BW_MIN_DAYS_AHEAD', 1),

        // Nilai kolom inquiries.status
        'status_soft_hold' => 'soft_hold',
        'status_confirmed' => 'confirmed',

        // Tabel schedules ikut dihitung sebagai "booking aktif"?
        // - Baris yang punya inquiry_id (jika kolomnya ada) TIDAK dihitung agar tidak dobel.
        // - Baris berstatus di 'schedule_ignored_statuses' tidak dihitung.
        // - Baris berstatus di 'schedule_full_statuses' langsung membuat tanggal PENUH (blokir manual admin).
        'count_schedules' => (bool) env('BW_COUNT_SCHEDULES', true),
        'schedule_ignored_statuses' => ['available', 'tersedia', 'open', 'cancelled', 'canceled', 'batal', 'expired', 'rejected', 'ditolak'],
        'schedule_full_statuses' => ['full', 'penuh', 'blocked', 'closed', 'libur'],
    ],

    // ------------------------------------------------------------------
    // 7. Hero section (dipakai bila belum ada slide di CMS)
    // ------------------------------------------------------------------
    'hero' => [
        'eyebrow' => 'Islamic Wedding & Planner',
        'title' => 'Setiap cinta punya cerita.',
        'subtitle' => 'Mari bacirita. Kami rancang hari bahagia Anda dengan tenang, rapi, dan sesuai syariat.',
        'interval_ms' => 6500,
    ],

    // ------------------------------------------------------------------
    // 11. Template pesan WhatsApp tombol "Konsultasi"
    // ------------------------------------------------------------------
    'whatsapp' => [
        'consult_text' => "Assalamu'alaikum Admin Bacirita Wedding, saya ingin konsultasi gratis mengenai rencana pernikahan kami.",
    ],
];
