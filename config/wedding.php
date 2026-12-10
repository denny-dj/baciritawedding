<?php

return [

    // Identitas brand (tampil di landing page)
    'brand_name' => env('WEDDING_BRAND_NAME', 'Maison Ivoire Wedding'),
    'tagline'    => env('WEDDING_TAGLINE', 'Curated Weddings, Quietly Unforgettable'),
    'instagram'  => env('WEDDING_INSTAGRAM', 'https://instagram.com/'),
    'address'    => env('WEDDING_ADDRESS', 'Jakarta, Indonesia'),

    // Nomor WhatsApp admin, format internasional TANPA "+" (contoh: 6281234567890)
    'whatsapp' => env('WEDDING_WHATSAPP', '6281234567890'),

    // Lama soft-hold tanggal sebelum otomatis dianggap kedaluwarsa (jam)
    'soft_hold_hours' => (int) env('WEDDING_SOFT_HOLD_HOURS', 48),

    // Berapa bulan ke depan kalender publik bisa dinavigasi
    'calendar_months_ahead' => (int) env('WEDDING_CALENDAR_MONTHS', 18),

    // Tanggal tanpa data di tabel schedules dianggap "available" (true) atau disembunyikan (false)
    'empty_date_is_available' => (bool) env('WEDDING_EMPTY_DATE_AVAILABLE', true),

    // Batasi akses panel admin ke domain email tertentu, pisahkan koma (contoh: "maisonivoire.id")
    'admin_email_domains' => env('WEDDING_ADMIN_EMAIL_DOMAINS', ''),
];
