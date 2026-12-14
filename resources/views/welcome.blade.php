<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Bacirita Wedding — Setiap cinta punya cerita. Mari bacirita.</title>
    <meta name="description" content="Bacirita Wedding — Setiap cinta punya cerita. Mari bacirita. Cek ketersediaan tanggal, lihat cerita para pasangan, dan konsultasikan rencana pernikahan Anda.">
    <meta property="og:title" content="Bacirita Wedding">
    <meta property="og:description" content="Setiap cinta punya cerita. Mari bacirita.">
    <meta property="og:image" content="{{ asset('hero-poster.jpg') }}">
    <meta property="og:type" content="website">
    <meta name="theme-color" content="#000000">

    {{-- Favicon Multi-Ukuran (Logo BW) --}}
    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('favicon-putih.png') }}" media="(prefers-color-scheme: dark)">
    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('favicon-tile.png') }}" media="(prefers-color-scheme: light)">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon-bw.png') }}">

    {{-- Google Fonts: Cormorant Garamond (Utama) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300..700;1,300..700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        serif: ['"Cormorant Garamond"', 'Georgia', 'serif'],
                        sans: ['"Cormorant Garamond"', 'Georgia', 'serif'],
                    },
                    colors: {
                        ink: '#000000',
                        paper: '#FFFFFF',
                        mist: '#F5F5F5',
                    },
                },
            },
        };
    </script>

    @includeIf('partials.bacirita.head')
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>

    <style>
        body { font-family: 'Cormorant Garamond', Georgia, serif; -webkit-font-smoothing: antialiased; font-size: 17px; }
        .font-serif { font-family: 'Cormorant Garamond', Georgia, serif; font-feature-settings: "liga" 1, "dlig" 1; }
        section[id], div[id] { scroll-margin-top: 88px; }
        [x-cloak] { display: none !important; }

        /* Preloader Logo BW Besar & Presisi Center */
        #bwPreloader {
            position: fixed !important;
            inset: 0 !important;
            z-index: 9999 !important;
            background-color: #ffffff !important;
            display: grid !important;
            place-items: center !important;
            transition: opacity .5s ease, visibility .5s ease;
        }
        #bwPreloader.is-done {
            opacity: 0 !important;
            visibility: hidden !important;
            pointer-events: none !important;
        }

        /* Navbar Adaptif Kontras (Tidak Transparan) */
        #navbar {
            transition: background-color .3s ease, color .3s ease, border-color .3s ease;
            border-bottom: 1px solid rgba(0, 0, 0, .08);
        }
        #navbar.nav-on-dark {
            background-color: transparent !important;
            color: #ffffff !important;
            border-bottom-color: transparent !important;
        }
        #navbar.nav-on-light {
            background-color: rgba(255, 255, 255, .88) !important;
            color: #000000 !important; backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px);
            border-bottom-color: rgba(0, 0, 0, .08) !important;
        }
        #navbar.nav-on-dark .nav-brand-logo {
            filter: brightness(0) invert(1);
        }
        .nav-link { position: relative; }
        .nav-link::after { content: ""; position: absolute; left: 0; bottom: -4px; width: 0; height: 1px; background: currentColor; transition: width .3s ease; }
        .nav-link:hover::after { width: 100%; }

        /* Eyebrow / label editorial */
        .eyebrow { font-size: 12px; letter-spacing: .26em; text-transform: uppercase; font-weight: 600; }

        /* Chip filter */
        .chip { border: 1px solid #000; padding: .55rem 1.15rem; font-size: 12px; letter-spacing: .2em; text-transform: uppercase; font-weight: 600; transition: all .25s ease; background: #fff; color: #000; }
        .chip:hover { background: #F5F5F5; }
        .chip.is-active { background: #000; color: #fff; }

        /* Tombol */
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: .6rem; padding: 1rem 1.75rem; font-size: 12px; letter-spacing: .22em; text-transform: uppercase; font-weight: 600; transition: all .3s ease; }
        .btn-dark { background: #000; color: #fff; border: 1px solid #000; }
        .btn-dark:hover { background: #fff; color: #000; }
        .btn-outline { background: transparent; color: #000; border: 1px solid #000; }
        .btn-outline:hover { background: #000; color: #fff; }
        .btn-light { background: #fff; color: #000; border: 1px solid #fff; }
        .btn-light:hover { background: transparent; color: #fff; }
        .btn-ghost-light { background: transparent; color: #fff; border: 1px solid rgba(255,255,255,.7); }
        .btn-ghost-light:hover { background: #fff; color: #000; }
        .btn[aria-disabled="true"] { opacity: .35; pointer-events: none; }

        /* Kalender */
        .cal-day { position: relative; aspect-ratio: 1 / 1; display: flex; flex-direction: column; align-items: center; justify-content: center; font-size: 16px; font-weight: 500; transition: all .2s ease; }
        .cal-available { background: #fff; border: 1px solid #000; color: #000; }
        .cal-available:hover { background: #F5F5F5; }
        .cal-limited { background: #fff; border: 1px dashed #000; color: #000; }
        .cal-limited:hover { background: #F5F5F5; }
        .cal-booked { background: #F5F5F5; border: 1px solid #e5e5e5; color: #a3a3a3; text-decoration: line-through; cursor: not-allowed; }
        .cal-past { background: #fff; border: 1px solid #f0f0f0; color: #d4d4d4; cursor: not-allowed; }
        .cal-today::after { content: ""; position: absolute; bottom: 5px; width: 4px; height: 4px; border-radius: 9999px; background: currentColor; }
        .cal-selected { background: #000 !important; color: #fff !important; border-color: #000 !important; }

        /* Form */
        .field { width: 100%; background: transparent; border: 0; border-bottom: 1px solid #000; padding: .75rem 0; font-size: 17px; outline: none; border-radius: 0; }
        .field:focus { border-bottom-width: 2px; }
        .field::placeholder { color: #a3a3a3; }

        /* FAQ */
        .faq-panel { max-height: 0; overflow: hidden; transition: max-height .35s ease; }
        .faq-icon { transition: transform .3s ease; }
        .faq-item.is-open .faq-icon { transform: rotate(45deg); }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            * { transition-duration: .01ms !important; }
        }
    </style>
</head>

@php
    /* ---------------- Data dari HomeController & Model Baru ---------------- */
    $setting             = $setting ?? null;
    $portfolioItems      = collect($portfolioItems ?? []);
    $portfolioCategories = collect($portfolioCategories ?? []);
    $scheduleMap         = $scheduleMap ?? [];
    $reviewItems         = collect($reviewItems ?? []);
    $packageOptions      = collect($packageOptions ?? []);

    /* ---------------- Hitung Jumlah Booking per Tanggal (Kuota Maksimal 2 Klien / Hari) ---------------- */
    $slotCountMap = [];
    foreach ($scheduleMap as $dKey => $dStat) {
        if ($dStat === 'booked') {
            $slotCountMap[$dKey] = 2;
        } elseif ($dStat === 'limited') {
            $slotCountMap[$dKey] = 1;
        }
    }

    if (class_exists(\App\Models\Inquiry::class)) {
        $activeInquiries = \App\Models\Inquiry::query()
            ->whereIn('status', ['soft_hold', 'confirmed'])
            ->get();

        foreach ($activeInquiries as $inq) {
            if ($inq->status === 'soft_hold' && $inq->hold_expires_at && $inq->hold_expires_at->isPast()) {
                continue;
            }
            $rawDate = $inq->preferred_date ?? $inq->event_date ?? null;
            if (! $rawDate) {
                continue;
            }
            $dateStr = \Illuminate\Support\Carbon::parse($rawDate)->toDateString();
            $slotCountMap[$dateStr] = min(2, ($slotCountMap[$dateStr] ?? 0) + 1);
        }
    }

    /* ---------------- Data Vendor Rekanan / Endorsement dari CMS (/admin -> Vendors) ---------------- */
    $vendorCategoriesList = [
        ['key' => 'venue',    'title' => 'Venue',                   'desc' => 'Gedung, hotel, hingga venue outdoor yang sesuai skala acara.'],
        ['key' => 'dekorasi', 'title' => 'Dekorasi & Floral',       'desc' => 'Penataan panggung, pelaminan, dan rangkaian bunga.'],
        ['key' => 'katering', 'title' => 'Katering',                'desc' => 'Pilihan menu dan layanan prasmanan maupun gubukan.'],
        ['key' => 'foto',     'title' => 'Fotografi & Videografi',  'desc' => 'Dokumentasi momen dari persiapan hingga resepsi.'],
        ['key' => 'rias',     'title' => 'Rias & Busana',           'desc' => 'MUA, hairdo, busana pengantin, dan keluarga.'],
        ['key' => 'hiburan',  'title' => 'Hiburan & Musik',         'desc' => 'Band, akustik, MC, dan pengisi acara.'],
        ['key' => 'undangan', 'title' => 'Undangan & Suvenir',      'desc' => 'Undangan cetak maupun digital, serta suvenir tamu.'],
        ['key' => 'sound',    'title' => 'Sound, Lighting & Stage', 'desc' => 'Tata suara, cahaya, dan konstruksi panggung.'],
    ];

    $normalizeVendorCat = function (?string $rawCat): string {
        $c = strtolower(trim((string) $rawCat));
        if (str_contains($c, 'venue') || str_contains($c, 'gedung')) return 'venue';
        if (str_contains($c, 'dekor')) return 'dekorasi';
        if (str_contains($c, 'kater') || str_contains($c, 'cater')) return 'katering';
        if (str_contains($c, 'foto') || str_contains($c, 'video') || str_contains($c, 'dokumen')) return 'foto';
        if (str_contains($c, 'rias') || str_contains($c, 'busana') || str_contains($c, 'mua') || str_contains($c, 'attire')) return 'rias';
        if (str_contains($c, 'hibur') || str_contains($c, 'musik') || str_contains($c, 'mc') || str_contains($c, 'band')) return 'hiburan';
        if (str_contains($c, 'undang') || str_contains($c, 'suvenir') || str_contains($c, 'souvenir')) return 'undangan';
        if (str_contains($c, 'sound') || str_contains($c, 'light') || str_contains($c, 'stage')) return 'sound';
        return $c;
    };

    $vendorsData = collect();
    if (class_exists(\App\Models\Vendor::class)) {
        $vendorQuery = \App\Models\Vendor::query();
        if (\Illuminate\Support\Facades\Schema::hasColumn('vendors', 'is_active')) {
            $vendorQuery->where('is_active', true);
        }
        $vendorsData = $vendorQuery->get()->map(function ($v) use ($normalizeVendorCat) {
            $rawPhotos = $v->portfolio_photos ?? $v->photos ?? $v->gallery ?? [];
            if (is_string($rawPhotos)) {
                $rawPhotos = json_decode($rawPhotos, true) ?: [];
            }

            $photoUrls = collect($rawPhotos)->filter()->map(function ($path) {
                if (\Illuminate\Support\Str::startsWith($path, ['http://', 'https://', '/storage/'])) return $path;
                return asset('storage/' . ltrim($path, '/'));
            })->values()->all();

            $rawLogo = $v->logo ?? $v->image ?? $v->cover ?? null;
            $logoUrl = null;
            if (!empty($rawLogo)) {
                $logoUrl = \Illuminate\Support\Str::startsWith($rawLogo, ['http://', 'https://', '/storage/'])
                    ? $rawLogo
                    : asset('storage/' . ltrim($rawLogo, '/'));
            }

            $rawCat = (string) ($v->category ?? '');

            return [
                'id'            => $v->id,
                'name'          => $v->name ?? 'Vendor Partner',
                'category'      => $rawCat,
                'category_key'  => $normalizeVendorCat($rawCat),
                'description'   => $v->description ?? $v->notes ?? '',
                'instagram_url' => $v->instagram_url ?? $v->instagram ?? $v->website ?? null,
                'logo'          => $logoUrl,
                'photos'        => $photoUrls,
            ];
        })->values();
    }

    /* ---------------- Pengaturan WhatsApp (dari CMS /admin) ---------------- */
    $waNumber         = $setting?->formatted_whatsapp;
    $waEnabled        = (bool) ($setting?->is_whatsapp_active && $waNumber);
    $waButtonText     = $setting?->whatsapp_button_text ?: 'Konsultasi via WhatsApp';
    $waDefaultMessage = $setting?->whatsapp_default_message ?: 'Halo Bacirita Wedding, saya ingin konsultasi mengenai rencana pernikahan saya.';
    $waLink           = $waEnabled ? 'https://wa.me/' . $waNumber . '?text=' . rawurlencode($waDefaultMessage) : null;
    $waConfig         = ['enabled' => $waEnabled, 'number' => $waNumber, 'message' => $waDefaultMessage];

    $instagramUrl    = $setting?->instagram_url;
    $instagramHandle = $instagramUrl ? '@' . trim((string) parse_url($instagramUrl, PHP_URL_PATH), '/') : null;
    $instagramHandle = ($instagramHandle && $instagramHandle !== '@') ? $instagramHandle : 'Instagram';

    /* Endpoint Soft-Hold */
    $inquiryAction = \Illuminate\Support\Facades\Route::has('bacirita.booking.store')
        ? route('bacirita.booking.store')
        : (\Illuminate\Support\Facades\Route::has('inquiries.store')
            ? route('inquiries.store')
            : (\Illuminate\Support\Facades\Route::has('inquiry.store') ? route('inquiry.store') : url('/inquiry')));

    /* Strip Instagram */
    $instagramPhotos = $portfolioItems
        ->flatMap(fn ($p) => array_filter(array_merge([$p['cover']], $p['gallery'])))
        ->unique()
        ->take(6)
        ->values();

    $aboutPillars = [
        ['title' => 'Mendengar', 'desc' => 'Setiap rencana dimulai dari percakapan tentang cerita dan harapan Anda.'],
        ['title' => 'Merangkai', 'desc' => 'Konsep, vendor, dan alur acara disusun rapi sesuai karakter pasangan.'],
        ['title' => 'Menjaga',   'desc' => 'Di hari H, tim kami memastikan setiap detail berjalan sesuai rencana.'],
    ];

    $faqs = [
        ['q' => 'Kapan sebaiknya mulai booking tanggal?', 'a' => 'Semakin awal semakin leluasa memilih tanggal, venue, dan vendor. Silakan cek ketersediaan pada kalender di atas (maksimal 2 acara per tanggal), lalu amankan tanggal pilihan Anda dengan Soft-Hold atau konsultasi langsung via WhatsApp.'],
        ['q' => 'Apa itu Soft-Hold tanggal?', 'a' => 'Soft-Hold adalah penandaan sementara atas tanggal pilihan Anda selama 3x24 jam sambil menunggu sesi konsultasi. Tanggal akan terkunci penuh setelah konfirmasi dan pembayaran DP dengan tim Bacirita.'],
        ['q' => 'Bagaimana cara memulai konsultasi?', 'a' => 'Anda dapat menekan tombol Konsultasi WhatsApp kapan saja untuk langsung terhubung dengan admin kami tanpa harus menentukan tanggal terlebih dahulu, atau mengirim formulir Soft-Hold pada bagian Booking Tanggal.'],
        ['q' => 'Apakah kami bisa menggunakan vendor pilihan sendiri?', 'a' => 'Bisa didiskusikan saat konsultasi. Kami akan menyesuaikan koordinasi agar vendor pilihan Anda dan vendor rekanan Bacirita berjalan selaras.'],
        ['q' => 'Apakah melayani acara di luar kota?', 'a' => 'Silakan sampaikan lokasi acara Anda saat konsultasi, tim kami akan menjelaskan ketentuan layanannya.'],
    ];

    $waIcon = '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" class="w-4 h-4 shrink-0"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>';
@endphp

<body class="bg-white text-black antialiased selection:bg-black selection:text-white">

{{-- =====================================================================
     PRELOADER LOGO BW (BESAR & PRESISI CENTER)
===================================================================== --}}
<div id="bwPreloader" aria-label="Memuat halaman Bacirita Wedding">
    <div class="flex flex-col items-center justify-center text-center px-6">
        <img src="{{ asset('logo-bw.png') }}" alt="Bacirita Wedding" class="w-40 h-40 sm:w-48 sm:h-48 object-contain animate-pulse">
        <span class="mt-4 eyebrow !text-[11px] text-neutral-500">Memuat Cerita...</span>
    </div>
</div>

{{-- =====================================================================
     NAVBAR SOLID ADAPTIF DENGAN LOGO LEBIH BESAR
===================================================================== --}}
<header id="navbar" class="fixed inset-x-0 top-0 z-50 nav-on-dark">
    <div class="max-w-7xl mx-auto px-6 lg:px-10 h-[88px] flex items-center justify-between">
        <a href="#beranda" class="flex items-center gap-3 shrink-0" aria-label="Bacirita Wedding — Beranda">
            <img src="{{ asset('logo.png') }}" alt="Bacirita Wedding" class="nav-brand-logo h-16 sm:h-[76px] w-auto object-contain transition duration-300">
        </a>

        <nav class="hidden lg:flex items-center gap-6 text-[12px] tracking-[.2em] uppercase font-bold whitespace-nowrap" aria-label="Navigasi utama">
            <a href="#tentang" class="nav-link" data-open-about>Tentang</a>

            {{-- Menu Cerita + Submenu Galeri Bacirita Wedding (BTS) --}}
            <div class="relative group py-3">
                <a href="#galeri" class="nav-link inline-flex items-center gap-1.5">
                    Cerita
                    <svg class="w-3 h-3 opacity-70" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"/></svg>
                </a>
                <div class="invisible opacity-0 group-hover:visible group-hover:opacity-100 transition-all duration-200 absolute left-0 top-full pt-1 w-64">
                    <div class="bg-white text-black border border-black shadow-xl py-2">
                        <a href="#galeri" class="block px-5 py-3 text-[12px] tracking-[.18em] uppercase hover:bg-black hover:text-white transition">
                            Cerita Pasangan
                        </a>
                        <a href="#galeri-bts" class="block px-5 py-3 text-[12px] tracking-[.18em] uppercase hover:bg-black hover:text-white transition border-t border-neutral-200">
                            Galeri Bacirita Wedding
                        </a>
                    </div>
                </div>
            </div>

            <a href="#vendor" class="nav-link">Vendor</a>
            <a href="#kalender" class="nav-link">Booking Tanggal</a>
            <a href="#ulasan" class="nav-link">Ulasan Klien</a>
            <a href="#faq" class="nav-link">Tanya Jawab</a>

            @if ($waEnabled)
                <a href="{{ $waLink }}" target="_blank" rel="noopener"
                   class="inline-flex items-center gap-2 px-5 py-3 text-[12px] tracking-[.2em] uppercase border border-current hover:opacity-75 transition">
                    {!! $waIcon !!} Konsultasi
                </a>
            @endif
        </nav>

        <button type="button" class="lg:hidden p-2 -mr-2" data-toggle-menu aria-label="Buka menu" aria-controls="mobileMenu">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
        </button>
    </div>

    {{-- Menu mobile --}}
    <div id="mobileMenu" class="hidden lg:hidden fixed inset-0 bg-black text-white z-50 overflow-y-auto">
        <div class="h-[88px] px-6 flex items-center justify-between border-b border-white/15">
            <img src="{{ asset('logo.png') }}" alt="Bacirita Wedding" class="h-14 w-auto object-contain invert brightness-200">
            <button type="button" class="p-2 -mr-2" data-toggle-menu aria-label="Tutup menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </div>
        <nav class="px-6 py-10 flex flex-col gap-6 font-serif text-3xl" aria-label="Navigasi mobile">
            <a href="#tentang" data-open-about>Tentang</a>
            <a href="#galeri">Cerita Pasangan</a>
            <a href="#galeri-bts" class="text-2xl text-neutral-300 pl-4 border-l border-white/30">Galeri Bacirita Wedding</a>
            <a href="#vendor">Vendor</a>
            <a href="#kalender">Booking Tanggal</a>
            <a href="#ulasan">Ulasan Klien</a>
            <a href="#faq">Tanya Jawab</a>
            @if ($waEnabled)
                <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn btn-light mt-6 !font-sans self-start">
                    {!! $waIcon !!} Konsultasi WhatsApp
                </a>
            @endif
        </nav>
    </div>
</header>

<main>

{{-- =====================================================================
     HERO FULLSCREEN (BACKGROUND GELAP -> NAVBAR PUTIH)
===================================================================== --}}
<section id="beranda" data-surface="dark" class="relative h-[100svh] min-h-[640px] w-full overflow-hidden bg-black text-white">
    @includeIf('partials.bacirita.hero')

    @if (!view()->exists('partials.bacirita.hero'))
        <video id="heroVideo" class="absolute inset-0 w-full h-full object-cover" autoplay muted loop playsinline poster="{{ asset('hero-poster.jpg') }}" preload="metadata">
            <source src="{{ asset('hero-video.mp4') }}" type="video/mp4">
        </video>
        <div class="absolute inset-0 bg-gradient-to-b from-black/55 via-black/35 to-black/75"></div>

        <div class="relative z-10 h-full max-w-7xl mx-auto px-6 lg:px-10 flex flex-col items-center justify-center text-center">
            <p class="eyebrow text-white/80">Wedding Organizer &amp; Planner</p>
            <h1 class="font-serif mt-6 text-[3.5rem] leading-[0.95] sm:text-7xl md:text-8xl lg:text-[8.75rem] font-normal tracking-tight">
                Bacirita <em class="italic font-normal">Wedding</em>
            </h1>
            <p class="mt-8 text-lg md:text-xl font-normal tracking-wide text-white/90 max-w-xl">
                Setiap cinta punya cerita. Mari bacirita.
            </p>
            <div class="mt-12 flex flex-col sm:flex-row items-center gap-4">
                <a href="#kalender" class="btn btn-light">Cek Ketersediaan Tanggal</a>
                @if ($waEnabled)
                    <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn btn-ghost-light">{!! $waIcon !!} {{ $waButtonText }}</a>
                @endif
            </div>
        </div>
    @endif
</section>

{{-- =====================================================================
     01 — GALERI & CERITA MEREKA (BACKGROUND PUTIH -> NAVBAR HITAM)
===================================================================== --}}
<section id="galeri" data-surface="light" class="py-24 md:py-36 bg-white">
    <div class="max-w-7xl mx-auto px-6 lg:px-10">
        <div class="grid md:grid-cols-12 gap-8 items-end">
            <div class="md:col-span-7">
                <p class="eyebrow text-neutral-500">01 — Cerita Mereka</p>
                <h2 class="font-serif text-5xl md:text-7xl leading-[1.02] mt-5">Galeri &amp; <em class="italic">Cerita</em> Mereka</h2>
            </div>
            <p class="md:col-span-5 text-lg text-neutral-600 leading-relaxed font-normal">
                Setiap pasangan datang dengan ceritanya sendiri. Inilah sebagian kisah yang pernah kami rangkai bersama mereka.
            </p>
        </div>

        @if ($portfolioItems->isNotEmpty())
            <div class="mt-14 flex flex-wrap gap-3" role="tablist" aria-label="Filter kategori portofolio">
                <button type="button" class="chip is-active" data-portfolio-filter="__all">Semua Momen</button>
                @foreach ($portfolioCategories as $category)
                    <button type="button" class="chip" data-portfolio-filter="{{ $category }}">{{ $category }}</button>
                @endforeach
            </div>

            <div class="mt-10" id="portfolioList">
                @foreach ($portfolioItems as $item)
                    <article class="portfolio-item group grid md:grid-cols-12 gap-8 md:gap-14 items-center py-12 md:py-16 border-t border-neutral-200" data-category="{{ $item['category'] }}">
                        <div class="md:col-span-7 {{ $loop->even ? 'md:order-2' : '' }}">
                            <button type="button" class="block w-full aspect-[4/3] overflow-hidden bg-mist" data-open-story="{{ $item['index'] }}" aria-label="Lihat cerita {{ $item['title'] }}">
                                @if ($item['cover'])
                                    <img src="{{ $item['cover'] }}" alt="{{ $item['title'] }}" loading="lazy" class="w-full h-full object-cover transition duration-[1200ms] ease-out group-hover:scale-[1.04]">
                                @else
                                    <span class="w-full h-full flex items-center justify-center font-serif italic text-neutral-400 text-2xl">{{ $item['title'] }}</span>
                                @endif
                            </button>
                        </div>
                        <div class="md:col-span-5 {{ $loop->even ? 'md:order-1' : '' }}">
                            <p class="eyebrow text-neutral-500">{{ sprintf('%02d', $loop->iteration) }} &nbsp;/&nbsp; {{ $item['category'] }}</p>
                            <h3 class="font-serif text-4xl md:text-5xl leading-[1.05] mt-5">{{ $item['title'] }}</h3>
                            @if ($item['location'] || $item['date'])
                                <p class="mt-4 text-base tracking-wide text-neutral-500">{{ collect([$item['location'], $item['date']])->filter()->implode(' · ') }}</p>
                            @endif
                            @if ($item['excerpt'])
                                <p class="mt-6 text-lg text-neutral-700 leading-relaxed font-normal">{{ $item['excerpt'] }}</p>
                            @endif
                            <button type="button" class="mt-8 inline-flex items-center gap-3 eyebrow border-b border-black pb-1 hover:gap-5 transition-all" data-open-story="{{ $item['index'] }}">
                                Baca Cerita <span aria-hidden="true">→</span>
                            </button>
                        </div>
                    </article>
                @endforeach
                <p id="portfolioEmpty" class="hidden py-16 text-center text-neutral-500 border-t border-neutral-200">Belum ada cerita untuk kategori ini.</p>
            </div>
        @else
            <p class="mt-16 py-16 text-center text-neutral-500 border-t border-neutral-200">Cerita para pasangan akan segera hadir di sini.</p>
        @endif
    </div>
</section>

{{-- =====================================================================
     SUBMENU: GALERI BEHIND THE SCENES (BTS) BACIRITA WEDDING
===================================================================== --}}
<div id="galeri-bts" data-surface="light">
    @includeIf('partials.bacirita.bts-gallery')
</div>

{{-- =====================================================================
     02 — VENDOR REKANAN / ENDORSED DIRECTORY (TANPA ICON — TEKS SAJA)
===================================================================== --}}
<section id="vendor" data-surface="light" class="py-24 md:py-36 bg-mist">
    <div class="max-w-7xl mx-auto px-6 lg:px-10">
        <div class="grid md:grid-cols-12 gap-8 items-end">
            <div class="md:col-span-7">
                <p class="eyebrow text-neutral-500">02 — Vendor Rekanan</p>
                <h2 class="font-serif text-5xl md:text-7xl leading-[1.02] mt-5">Dirangkai oleh <em class="italic">tangan-tangan</em> terbaik</h2>
            </div>
            <p class="md:col-span-5 text-lg text-neutral-600 leading-relaxed font-normal">
                Klik salah satu kategori di bawah untuk melihat direktori vendor terkurasi yang direkomendasikan oleh Bacirita Wedding.
            </p>
        </div>

        <div class="mt-16 grid grid-cols-2 md:grid-cols-4 border-t border-l border-neutral-300 bg-white">
            @foreach ($vendorCategoriesList as $vCat)
                @php
                    $partnerCount = $vendorsData->where('category_key', $vCat['key'])->count();
                @endphp
                <button type="button"
                        data-open-vendor-cat="{{ $vCat['key'] }}"
                        data-open-vendor-title="{{ $vCat['title'] }}"
                        class="group text-left border-r border-b border-neutral-300 p-6 md:p-8 min-h-[210px] md:min-h-[240px] flex flex-col justify-between hover:bg-black hover:text-white transition-colors duration-300 focus:outline-none">
                    <div class="w-full flex items-center justify-between gap-2">
                        <span class="eyebrow text-neutral-400 group-hover:text-white/60">{{ sprintf('%02d', $loop->iteration) }}</span>
                        @if ($partnerCount > 0)
                            <span class="text-[11px] uppercase tracking-widest px-2 py-0.5 border border-neutral-300 group-hover:border-white/40">
                                {{ $partnerCount }} Partner
                            </span>
                        @endif
                    </div>

                    <div class="mt-6">
                        <h3 class="font-serif text-2xl md:text-3xl leading-tight">{{ $vCat['title'] }}</h3>
                        <p class="mt-3 text-base font-normal text-neutral-600 group-hover:text-white/80 leading-relaxed">{{ $vCat['desc'] }}</p>
                        <p class="mt-5 eyebrow !text-[11px] underline underline-offset-4 opacity-75 group-hover:opacity-100">
                            Lihat Partner
                        </p>
                    </div>
                </button>
            @endforeach
        </div>
    </div>
</section>

{{-- =====================================================================
     03 — KALENDER KETERSEDIAAN TANGGAL (MAKSIMAL 2 KLIEN PER HARI)
===================================================================== --}}
<section id="kalender" data-surface="light" class="py-24 md:py-36 bg-white">
    <div class="max-w-7xl mx-auto px-6 lg:px-10">
        <div class="grid md:grid-cols-12 gap-8 items-end">
            <div class="md:col-span-7">
                <p class="eyebrow text-neutral-500">03 — Booking Tanggal</p>
                <h2 class="font-serif text-5xl md:text-7xl leading-[1.02] mt-5">Ketersediaan <em class="italic">Tanggal</em></h2>
            </div>
            <p class="md:col-span-5 text-lg text-neutral-600 leading-relaxed font-normal">
                Setiap tanggal memiliki kuota maksimal <strong>2 acara per hari</strong>. Pilih tanggal impian Anda, amankan sementara dengan Soft-Hold, atau langsung konsultasikan via WhatsApp.
            </p>
        </div>

        @if (session('success'))
            <div class="mt-12 bg-black text-white px-6 py-5 text-base tracking-wide" role="status">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="mt-12 border border-black px-6 py-5 text-base" role="alert">
                <p class="eyebrow mb-2">Mohon periksa kembali</p>
                <ul class="list-disc pl-5 space-y-1 text-neutral-700">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mt-14 grid lg:grid-cols-12 gap-10 lg:gap-14">
            {{-- Kalender --}}
            <div class="lg:col-span-7">
                <div class="flex items-center justify-between border-b border-black pb-5">
                    <button type="button" id="calPrev" class="w-11 h-11 border border-black flex items-center justify-center hover:bg-black hover:text-white transition disabled:opacity-20 disabled:pointer-events-none" aria-label="Bulan sebelumnya">←</button>
                    <h3 id="calMonth" class="font-serif text-3xl md:text-4xl capitalize" aria-live="polite"></h3>
                    <button type="button" id="calNext" class="w-11 h-11 border border-black flex items-center justify-center hover:bg-black hover:text-white transition disabled:opacity-20 disabled:pointer-events-none" aria-label="Bulan berikutnya">→</button>
                </div>

                <div class="grid grid-cols-7 gap-1.5 md:gap-2 mt-6 text-center eyebrow !text-[11px] text-neutral-500">
                    <span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span><span>Min</span>
                </div>
                <div id="calGrid" class="grid grid-cols-7 gap-1.5 md:gap-2 mt-3" role="grid" aria-label="Kalender ketersediaan"></div>

                <div class="mt-8 flex flex-wrap gap-x-8 gap-y-3 text-sm tracking-wide text-neutral-600">
                    <span class="flex items-center gap-3"><span class="w-5 h-5 border border-black bg-white"></span> Tersedia (2 Slot)</span>
                    <span class="flex items-center gap-3"><span class="w-5 h-5 border border-dashed border-black bg-white"></span> Tersisa 1 Slot</span>
                    <span class="flex items-center gap-3"><span class="w-5 h-5 border border-neutral-200 bg-mist flex items-center justify-center text-[11px] text-neutral-400 line-through">00</span> Penuh (2/2 Terbooking)</span>
                </div>
            </div>

            {{-- Panel kanan --}}
            <aside class="lg:col-span-5 bg-mist p-8 md:p-10">
                <p class="eyebrow text-neutral-500">Tanggal Pilihan</p>
                <p id="selDate" class="font-serif text-3xl mt-3 leading-tight">Belum dipilih</p>
                <p id="selStatus" class="mt-2 text-base text-neutral-600">Klik tanggal pada kalender untuk memilih.</p>

                <form method="POST" action="{{ $inquiryAction }}" class="mt-10 space-y-6" id="softHoldForm" novalidate>
                    @csrf
                    <input type="hidden" name="event_date" id="eventDateInput" value="{{ old('event_date') }}">
                    <div class="hidden" aria-hidden="true">
                        <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                    </div>

                    <div>
                        <label for="f_name" class="eyebrow text-neutral-500">Nama Lengkap *</label>
                        <input id="f_name" name="name" type="text" required maxlength="120" value="{{ old('name') }}" class="field" placeholder="Nama Anda &amp; pasangan">
                    </div>
                    <div class="grid sm:grid-cols-2 gap-6">
                        <div>
                            <label for="f_phone" class="eyebrow text-neutral-500">No. WhatsApp *</label>
                            <input id="f_phone" name="phone" type="tel" required maxlength="30" value="{{ old('phone') }}" class="field" placeholder="08xx xxxx xxxx">
                        </div>
                        <div>
                            <label for="f_email" class="eyebrow text-neutral-500">Email</label>
                            <input id="f_email" name="email" type="email" maxlength="150" value="{{ old('email') }}" class="field" placeholder="opsional">
                        </div>
                    </div>
                    <div class="grid sm:grid-cols-2 gap-6">
                        <div>
                            <label for="f_guest" class="eyebrow text-neutral-500">Perkiraan Tamu</label>
                            <input id="f_guest" name="guest_count" type="number" min="1" value="{{ old('guest_count') }}" class="field" placeholder="opsional">
                        </div>
                        @if ($packageOptions->isNotEmpty())
                            <div>
                                <label for="f_package" class="eyebrow text-neutral-500">Paket Diminati</label>
                                <select id="f_package" name="package_id" class="field">
                                    <option value="">Belum menentukan</option>
                                    @foreach ($packageOptions as $pkg)
                                        <option value="{{ $pkg['id'] }}" @selected(old('package_id') == $pkg['id'])>{{ $pkg['name'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                    </div>
                    <div>
                        <label for="f_message" class="eyebrow text-neutral-500">Ceritakan Rencana Anda</label>
                        <textarea id="f_message" name="message" rows="3" maxlength="2000" class="field resize-none" placeholder="Konsep, lokasi, atau pertanyaan">{{ old('message') }}</textarea>
                    </div>

                    <button type="submit" id="softHoldSubmit" class="btn btn-dark w-full" disabled>Ajukan Soft-Hold Tanggal</button>
                    <p class="text-sm text-neutral-500 leading-relaxed">Soft-Hold berlaku 3x24 jam dan belum mengunci tanggal secara permanen. Tim Bacirita akan menghubungi Anda untuk konfirmasi.</p>
                </form>

                @if ($waEnabled)
                    <div class="mt-8 pt-8 border-t border-neutral-300">
                        <p class="eyebrow text-neutral-500 mb-4">Atau langsung</p>
                        <a href="#" id="calWa" target="_blank" rel="noopener" class="btn btn-outline w-full" aria-disabled="true">
                            {!! $waIcon !!} <span id="calWaLabel">Pilih tanggal terlebih dahulu</span>
                        </a>
                    </div>
                @endif
            </aside>
        </div>
    </div>
</section>

{{-- =====================================================================
     04 — ULASAN KLIEN DI MEDIA SOSIAL
===================================================================== --}}
<section id="ulasan" data-surface="light" class="py-24 md:py-36 bg-mist">
    <div class="max-w-7xl mx-auto px-6 lg:px-10">
        <div class="grid md:grid-cols-12 gap-8 items-end">
            <div class="md:col-span-7">
                <p class="eyebrow text-neutral-500">04 — Ulasan Klien</p>
                <h2 class="font-serif text-5xl md:text-7xl leading-[1.02] mt-5">Kata <em class="italic">Mereka</em> di Media Sosial</h2>
            </div>
            <p class="md:col-span-5 text-lg text-neutral-600 leading-relaxed font-normal">
                Cerita langsung dari para pasangan, tersimpan apa adanya dari Instagram, Bridestory, dan Google.
            </p>
        </div>

        @if ($reviewItems->isNotEmpty())
            <div class="mt-14 flex flex-wrap gap-3" aria-label="Filter platform ulasan">
                <button type="button" class="chip is-active" data-review-filter="all">Semua Ulasan</button>
                <button type="button" class="chip" data-review-filter="instagram">Instagram Story &amp; Feed</button>
                <button type="button" class="chip" data-review-filter="directory">Bridestory &amp; Google</button>
            </div>

            <div class="mt-10 grid sm:grid-cols-2 lg:grid-cols-3 gap-6" id="reviewGrid">
                @foreach ($reviewItems as $review)
                    <article class="review-card bg-white border border-neutral-200 flex flex-col" data-group="{{ $review['group'] }}">
                        @if ($review['image'])
                            <a href="{{ $review['url'] ?: $review['image'] }}" target="_blank" rel="noopener" class="block aspect-[4/5] overflow-hidden bg-mist">
                                <img src="{{ $review['image'] }}" alt="Ulasan {{ $review['name'] }} di {{ $review['platform_label'] }}" loading="lazy" class="w-full h-full object-cover object-top hover:scale-[1.02] transition duration-700">
                            </a>
                        @endif
                        <div class="p-7 flex-1 flex flex-col">
                            <div class="flex items-center justify-between gap-4">
                                <span class="eyebrow text-neutral-500">{{ $review['platform_label'] }}</span>
                                @if (! is_null($review['rating']) && $review['rating'] > 0)
                                    <span class="text-base tracking-[.2em]" aria-label="Rating {{ $review['rating'] }} dari 5">{{ str_repeat('★', $review['rating']) }}<span class="text-neutral-300">{{ str_repeat('★', 5 - $review['rating']) }}</span></span>
                                @endif
                            </div>
                            @if ($review['excerpt'])
                                <p class="font-serif italic text-xl leading-snug mt-5">“{{ $review['excerpt'] }}”</p>
                            @endif
                            <p class="mt-6 text-base tracking-wide">— {{ $review['name'] }}@if ($review['date'])<span class="text-neutral-400">, {{ $review['date'] }}</span>@endif</p>
                            @if ($review['url'])
                                <a href="{{ $review['url'] }}" target="_blank" rel="noopener" class="mt-auto pt-6 eyebrow !text-[11px] underline underline-offset-4 hover:no-underline self-start">Lihat Ulasan Asli ↗</a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
            <p id="reviewEmpty" class="hidden mt-10 py-16 text-center text-neutral-500 border border-neutral-200 bg-white">Belum ada ulasan untuk platform ini.</p>
        @else
            <p class="mt-16 py-16 text-center text-neutral-500 border border-neutral-200 bg-white">Ulasan klien akan segera ditampilkan di sini.</p>
        @endif
    </div>
</section>

{{-- =====================================================================
     05 — FAQ
===================================================================== --}}
<section id="faq" data-surface="light" class="py-24 md:py-36 bg-white">
    <div class="max-w-5xl mx-auto px-6 lg:px-10">
        <div class="text-center">
            <p class="eyebrow text-neutral-500">05 — Tanya Jawab</p>
            <h2 class="font-serif text-5xl md:text-7xl leading-[1.02] mt-5">Yang Sering <em class="italic">Ditanyakan</em></h2>
        </div>

        <div class="mt-16 border-t border-black">
            @foreach ($faqs as $faq)
                <div class="faq-item border-b border-black">
                    <button type="button" class="faq-trigger w-full flex items-center justify-between gap-6 py-7 text-left" aria-expanded="false" aria-controls="faq-{{ $loop->index }}">
                        <span class="font-serif text-2xl md:text-3xl">{{ $faq['q'] }}</span>
                        <span class="faq-icon text-2xl font-light shrink-0" aria-hidden="true">+</span>
                    </button>
                    <div id="faq-{{ $loop->index }}" class="faq-panel" role="region">
                        <p class="pb-8 pr-10 text-lg text-neutral-600 leading-relaxed font-normal">{{ $faq['a'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- =====================================================================
     CTA PENUTUP (BACKGROUND HITAM -> NAVBAR PUTIH)
===================================================================== --}}
<section data-surface="dark" class="bg-black text-white py-28 md:py-40">
    <div class="max-w-5xl mx-auto px-6 lg:px-10 text-center">
        <p class="eyebrow text-white/60">Mari Bacirita</p>
        <h2 class="font-serif text-5xl md:text-7xl lg:text-8xl leading-[1] mt-6">Setiap cinta <em class="italic">punya cerita.</em></h2>
        <p class="mt-8 text-lg text-white/75 font-normal max-w-xl mx-auto leading-relaxed">Ceritakan rencana Anda kepada kami, dan biarkan kami membantu merangkainya menjadi hari yang tak terlupakan.</p>
        <div class="mt-12 flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="#kalender" class="btn btn-light">Cek Tanggal</a>
            @if ($waEnabled)
                <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn btn-ghost-light">{!! $waIcon !!} {{ $waButtonText }}</a>
            @endif
        </div>
    </div>
</section>

{{-- =====================================================================
     STRIP INSTAGRAM (BACKGROUND PUTIH -> NAVBAR HITAM)
===================================================================== --}}
@if ($instagramPhotos->isNotEmpty())
    <section data-surface="light" class="bg-white" aria-label="Instagram">
        <div class="max-w-7xl mx-auto px-6 lg:px-10 py-14 flex flex-col md:flex-row md:items-end md:justify-between gap-4">
            <div>
                <p class="eyebrow text-neutral-500">Ikuti Cerita Kami</p>
                <p class="font-serif text-3xl md:text-4xl mt-3">{{ $instagramHandle }}</p>
            </div>
            @if ($instagramUrl)
                <a href="{{ $instagramUrl }}" target="_blank" rel="noopener" class="eyebrow border-b border-black pb-1 self-start md:self-auto">Kunjungi Instagram ↗</a>
            @endif
        </div>
        <div class="grid grid-cols-3 md:grid-cols-6">
            @foreach ($instagramPhotos as $photo)
                <a href="{{ $instagramUrl ?: '#galeri' }}" @if ($instagramUrl) target="_blank" rel="noopener" @endif class="group relative block aspect-square overflow-hidden bg-mist">
                    <img src="{{ $photo }}" alt="Momen Bacirita Wedding {{ $loop->iteration }}" loading="lazy" class="w-full h-full object-cover grayscale group-hover:grayscale-0 group-hover:scale-105 transition duration-700">
                </a>
            @endforeach
        </div>
    </section>
@endif

</main>

{{-- =====================================================================
     FOOTER
===================================================================== --}}
<footer class="bg-black text-white">
    <div class="max-w-7xl mx-auto px-6 lg:px-10 py-20 grid md:grid-cols-12 gap-12">
        <div class="md:col-span-5">
            <img src="{{ asset('logo.png') }}" alt="Bacirita Wedding" class="h-14 w-auto object-contain invert brightness-200">
            <p class="mt-8 text-lg text-white/65 font-normal leading-relaxed max-w-sm">Setiap cinta punya cerita. Mari bacirita.</p>
        </div>
        <div class="md:col-span-3">
            <p class="eyebrow text-white/50">Jelajahi</p>
            <ul class="mt-6 space-y-3 text-base font-normal">
                <li><a href="#tentang" data-open-about class="hover:underline underline-offset-4">Tentang</a></li>
                <li><a href="#galeri" class="hover:underline underline-offset-4">Cerita Pasangan</a></li>
                <li><a href="#galeri-bts" class="hover:underline underline-offset-4">Galeri Bacirita Wedding</a></li>
                <li><a href="#vendor" class="hover:underline underline-offset-4">Vendor</a></li>
                <li><a href="#kalender" class="hover:underline underline-offset-4">Booking Tanggal</a></li>
                <li><a href="#ulasan" class="hover:underline underline-offset-4">Ulasan Klien</a></li>
                <li><a href="#faq" class="hover:underline underline-offset-4">Tanya Jawab</a></li>
            </ul>
        </div>
        <div class="md:col-span-4">
            <p class="eyebrow text-white/50">Hubungi Kami</p>
            <ul class="mt-6 space-y-3 text-base font-normal">
                @if ($waEnabled)
                    <li><a href="{{ $waLink }}" target="_blank" rel="noopener" class="inline-flex items-center gap-3 hover:underline underline-offset-4">{!! $waIcon !!} Konsultasi WhatsApp (+{{ $waNumber }})</a></li>
                @endif
                @if ($instagramUrl)
                    <li><a href="{{ $instagramUrl }}" target="_blank" rel="noopener" class="hover:underline underline-offset-4">Instagram {{ $instagramHandle !== 'Instagram' ? $instagramHandle : '' }}</a></li>
                @endif
                <li><a href="#kalender" class="hover:underline underline-offset-4">Ajukan Soft-Hold Tanggal</a></li>
            </ul>
        </div>
    </div>
    <div class="border-t border-white/10">
        <div class="max-w-7xl mx-auto px-6 lg:px-10 py-6 flex flex-col sm:flex-row justify-between gap-2 text-sm text-white/45 tracking-wide">
            <p>&copy; {{ date('Y') }} Bacirita Wedding. Seluruh hak cipta dilindungi.</p>
            <a href="#beranda" class="hover:text-white">Kembali ke atas ↑</a>
        </div>
    </div>
</footer>

{{-- =====================================================================
     MODAL POP-UP: ETALASE VENDOR ENDORSEMENT (TANPA TOMBOL WA)
===================================================================== --}}
<div id="vendorPartnerModal" class="hidden fixed inset-0 z-[85] bg-black/75 backdrop-blur-sm overflow-y-auto p-4 sm:p-8" role="dialog" aria-modal="true" aria-labelledby="vendorModalTitle">
    <div class="max-w-5xl mx-auto bg-white text-black border border-black shadow-2xl my-6">
        <div class="sticky top-0 z-10 bg-white border-b border-neutral-200 px-6 sm:px-10 py-5 flex items-center justify-between gap-4">
            <div>
                <p class="eyebrow text-neutral-500">Vendor Rekanan Bacirita Wedding</p>
                <h3 id="vendorModalTitle" class="font-serif text-3xl sm:text-4xl mt-1">Kategori Vendor</h3>
            </div>
            <button type="button" id="closeVendorModal" class="eyebrow px-4 py-2 border border-black hover:bg-black hover:text-white transition">
                Tutup
            </button>
        </div>

        <div id="vendorModalBody" class="p-6 sm:p-10 space-y-8">
            {{-- Diisi dinamis oleh JavaScript dari database CMS --}}
        </div>
    </div>
</div>

{{-- =====================================================================
     MODAL KONFIRMASI BERHASIL HOLD TANGGAL
===================================================================== --}}
@includeIf('partials.bacirita.hold-success-modal')

{{-- =====================================================================
     MODAL FULL-SCREEN: TENTANG BACIRITA WEDDING (10 CREW BW)
===================================================================== --}}
<div id="tentang" class="hidden fixed inset-0 z-[70] bg-white overflow-y-auto" role="dialog" aria-modal="true" aria-labelledby="aboutTitle">
    <div class="sticky top-0 z-10 bg-white/95 backdrop-blur border-b border-neutral-200">
        <div class="max-w-7xl mx-auto px-6 lg:px-10 h-[88px] flex items-center justify-between">
            <img src="{{ asset('logo.png') }}" alt="Bacirita Wedding" class="h-14 w-auto object-contain">
            <button type="button" class="eyebrow flex items-center gap-3 hover:opacity-60" data-close-about>Tutup <span class="text-lg leading-none" aria-hidden="true">✕</span></button>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-6 lg:px-10 py-16 md:py-24">
        <div class="grid md:grid-cols-12 gap-10">
            <div class="md:col-span-5">
                <p class="eyebrow text-neutral-500">Tentang Kami</p>
                <h2 id="aboutTitle" class="font-serif text-5xl md:text-7xl leading-[1.02] mt-5">Tentang <em class="italic">Bacirita</em> Wedding</h2>
            </div>
            <div class="md:col-span-7 md:pt-12 space-y-6 text-neutral-700 font-normal leading-relaxed text-xl">
                <p><em class="font-serif not-italic text-black">“Bacirita”</em> berarti bercerita. Dari kata itulah kami percaya bahwa setiap pernikahan berawal dari sebuah cerita: tentang dua orang, dua keluarga, dan perjalanan yang membawa mereka sampai di hari bahagia.</p>
                <p>Tugas kami adalah mendengarkan cerita itu dengan saksama, lalu menerjemahkannya menjadi rangkaian acara yang tertata, hangat, dan terasa seperti milik Anda sendiri.</p>
            </div>
        </div>

        <div class="mt-20 grid md:grid-cols-3 border-t border-l border-neutral-200">
            @foreach ($aboutPillars as $pillar)
                <div class="border-r border-b border-neutral-200 p-8 md:p-10">
                    <span class="eyebrow text-neutral-400">{{ sprintf('%02d', $loop->iteration) }}</span>
                    <h3 class="font-serif text-3xl mt-6">{{ $pillar['title'] }}</h3>
                    <p class="mt-4 text-lg text-neutral-600 font-normal leading-relaxed">{{ $pillar['desc'] }}</p>
                </div>
            @endforeach
        </div>

        {{-- Grid 10 Foto Crew BW --}}
        @includeIf('partials.bacirita.crew-grid')

        <div class="mt-24 flex flex-col sm:flex-row gap-4">
            <a href="#kalender" class="btn btn-dark" data-close-about>Cek Ketersediaan Tanggal</a>
            @if ($waEnabled)
                <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn btn-outline">{!! $waIcon !!} {{ $waButtonText }}</a>
            @endif
        </div>
    </div>
</div>

{{-- =====================================================================
     LIGHTBOX MODAL: CERITA / PORTOFOLIO
===================================================================== --}}
<div id="storyModal" class="hidden fixed inset-0 z-[80] bg-white overflow-y-auto" role="dialog" aria-modal="true" aria-labelledby="storyTitle">
    <div class="sticky top-0 z-10 bg-white/95 backdrop-blur border-b border-neutral-200">
        <div class="max-w-6xl mx-auto px-6 lg:px-10 h-[88px] flex items-center justify-between gap-6">
            <p id="storyCategory" class="eyebrow text-neutral-500 truncate"></p>
            <button type="button" class="eyebrow flex items-center gap-3 hover:opacity-60 shrink-0" data-close-story>Tutup <span class="text-lg leading-none" aria-hidden="true">✕</span></button>
        </div>
    </div>

    <div class="max-w-6xl mx-auto px-6 lg:px-10 py-12 md:py-16">
        <h2 id="storyTitle" class="font-serif text-4xl md:text-6xl leading-[1.05]"></h2>
        <p id="storyMeta" class="mt-4 text-base tracking-wide text-neutral-500"></p>

        <figure id="storyCoverWrap" class="mt-10 bg-mist overflow-hidden">
            <img id="storyCover" src="" alt="" class="w-full max-h-[78vh] object-cover">
        </figure>

        <div class="grid md:grid-cols-12 gap-10 mt-12">
            <div class="md:col-span-7">
                <p id="storyDesc" class="whitespace-pre-line text-neutral-700 font-normal leading-relaxed text-xl"></p>
            </div>
            <div class="md:col-span-5">
                <div class="bg-mist p-8">
                    <p class="eyebrow text-neutral-500">Suka dengan konsep ini?</p>
                    <p class="font-serif text-3xl mt-3 leading-snug">Kami bisa merangkai cerita serupa untuk hari bahagia Anda.</p>
                    @if ($waEnabled)
                        <a href="#" id="storyWa" target="_blank" rel="noopener" class="btn btn-dark w-full mt-6">{!! $waIcon !!} Konsultasi Konsep Serupa via WhatsApp</a>
                    @endif
                    <a href="#kalender" class="btn btn-outline w-full mt-3" data-close-story>Cek Ketersediaan Tanggal</a>
                </div>
            </div>
        </div>

        <div id="storyGalleryWrap" class="mt-16">
            <div class="flex items-end justify-between border-b border-black pb-5">
                <h3 class="font-serif text-3xl">Galeri</h3>
                <p id="storyCount" class="eyebrow text-neutral-500"></p>
            </div>
            <div id="storyGallery" class="mt-8 columns-1 sm:columns-2 lg:columns-3 gap-4"></div>
        </div>
    </div>
</div>

{{-- =====================================================================
     FLOATING WHATSAPP BUTTON
===================================================================== --}}
@if ($waEnabled)
    <a href="{{ $waLink }}" target="_blank" rel="noopener" id="floatingWa"
       class="fixed bottom-5 right-5 md:bottom-8 md:right-8 z-[60] flex items-center gap-3 bg-black text-white border border-white/20 rounded-full shadow-[0_10px_30px_rgba(0,0,0,.25)] px-4 py-4 md:px-6 hover:bg-white hover:text-black hover:border-black transition-all duration-300"
       aria-label="{{ $waButtonText }}">
        <span class="[&>svg]:w-5 [&>svg]:h-5">{!! $waIcon !!}</span>
        <span class="hidden md:inline text-[12px] tracking-[.2em] uppercase font-semibold">{{ $waButtonText }}</span>
    </a>
@endif

{{-- =====================================================================
     SCRIPT
===================================================================== --}}
<script>
(() => {
    'use strict';

    const WA = @json($waConfig);
    const PORTFOLIOS = @json($portfolioItems->values());
    const VENDORS = @json($vendorsData);
    const SLOT_COUNTS = @json((object) $slotCountMap);
    const MAX_SLOTS = 2;
    const OLD_DATE = @json(old('event_date'));

    const $ = (sel, ctx = document) => ctx.querySelector(sel);
    const $$ = (sel, ctx = document) => Array.from(ctx.querySelectorAll(sel));

    const lockScroll = (on) => {
        document.documentElement.classList.toggle('overflow-hidden', on);
        document.body.classList.toggle('overflow-hidden', on);
    };

    const waUrl = (extra) => {
        if (!WA.enabled || !WA.number) return null;
        const text = extra ? `${WA.message}\n\n${extra}` : WA.message;
        return `https://wa.me/${WA.number}?text=${encodeURIComponent(text)}`;
    };

    /* ---------------- Auto-Crop & Zoom Favicon Tab Browser ---------------- */
    const enhanceFavicon = () => {
        const img = new Image();
        img.crossOrigin = 'anonymous';
        img.src = @json(asset('logo-bw.png'));
        img.onload = () => {
            try {
                const temp = document.createElement('canvas');
                temp.width = img.width;
                temp.height = img.height;
                const tCtx = temp.getContext('2d');
                tCtx.drawImage(img, 0, 0);
                const data = tCtx.getImageData(0, 0, temp.width, temp.height).data;

                let minX = temp.width, minY = temp.height, maxX = 0, maxY = 0;
                for (let y = 0; y < temp.height; y++) {
                    for (let x = 0; x < temp.width; x++) {
                        const alpha = data[(y * temp.width + x) * 4 + 3];
                        if (alpha > 20) {
                            if (x < minX) minX = x;
                            if (x > maxX) maxX = x;
                            if (y < minY) minY = y;
                            if (y > maxY) maxY = y;
                        }
                    }
                }

                if (maxX > minX && maxY > minY) {
                    const cropW = maxX - minX;
                    const cropH = maxY - minY;
                    const size = Math.max(cropW, cropH);
                    const out = document.createElement('canvas');
                    out.width = 192;
                    out.height = 192;
                    const oCtx = out.getContext('2d');
                    const scale = 184 / size;
                    const drawW = cropW * scale;
                    const drawH = cropH * scale;
                    const offsetX = (192 - drawW) / 2;
                    const offsetY = (192 - drawH) / 2;
                    oCtx.drawImage(temp, minX, minY, cropW, cropH, offsetX, offsetY, drawW, drawH);

                    const fav = $('#dynamicFavicon');
                    if (fav) fav.href = out.toDataURL('image/png');
                }
            } catch (e) {}
        };
    };
    enhanceFavicon();

    /* ---------------- Preloader Logo BW ---------------- */
    const preloader = $('#bwPreloader');
    const hidePreloader = () => {
        if (preloader) preloader.classList.add('is-done');
    };
    window.addEventListener('load', () => setTimeout(hidePreloader, 350));
    setTimeout(hidePreloader, 2500);

    /* ---------------- Navbar Solid Adaptif Kontras ---------------- */
    const navbar = $('#navbar');
    const surfaceBlocks = $$('[data-surface]');
    const updateNavbarContrast = () => {
        if (!navbar || !surfaceBlocks.length) return;
        const probeY = navbar.offsetHeight / 2;
        let activeSurface = 'dark';

        for (const block of surfaceBlocks) {
            const rect = block.getBoundingClientRect();
            if (rect.top <= probeY && rect.bottom >= probeY) {
                activeSurface = block.dataset.surface || 'light';
                break;
            }
        }

        navbar.classList.toggle('nav-on-dark', activeSurface === 'dark');
        navbar.classList.toggle('nav-on-light', activeSurface !== 'dark');
    };
    updateNavbarContrast();
    window.addEventListener('scroll', updateNavbarContrast, { passive: true });
    window.addEventListener('resize', updateNavbarContrast, { passive: true });

    /* ---------------- Menu mobile ---------------- */
    const mobileMenu = $('#mobileMenu');
    const closeMobileMenu = () => {
        if (!mobileMenu) return;
        mobileMenu.classList.add('hidden');
        lockScroll(false);
    };
    $$('[data-toggle-menu]').forEach(btn => btn.addEventListener('click', () => {
        if (!mobileMenu) return;
        const willOpen = mobileMenu.classList.contains('hidden');
        mobileMenu.classList.toggle('hidden', !willOpen);
        lockScroll(willOpen);
    }));
    if (mobileMenu) {
        $$('a', mobileMenu).forEach(a => a.addEventListener('click', closeMobileMenu));
    }

    /* ---------------- Pop-Up Etalase Vendor Rekanan / Endorsement (Database CMS) ---------------- */
    const vendorModal = $('#vendorPartnerModal');
    const vendorModalTitle = $('#vendorModalTitle');
    const vendorModalBody = $('#vendorModalBody');
    const closeVendorModalBtn = $('#closeVendorModal');

    const closeVendorModal = () => {
        if (!vendorModal) return;
        vendorModal.classList.add('hidden');
        lockScroll(false);
    };

    const openVendorCategory = (categoryKey, categoryTitle) => {
        if (!vendorModal || !vendorModalBody) return;
        const displayTitle = categoryTitle || categoryKey;
        vendorModalTitle.textContent = displayTitle;

        const list = VENDORS.filter(v => (v.category_key || '').toLowerCase() === categoryKey.toLowerCase());
        vendorModalBody.replaceChildren();

        const banner = document.createElement('div');
        banner.className = 'bg-mist border border-neutral-200 px-5 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2';
        banner.innerHTML = `
            <p class="eyebrow !text-[11px] text-neutral-600">Curated &amp; Endorsed Vendor Directory</p>
            <p class="text-sm text-neutral-500">Rekomendasi vendor terkurasi oleh Bacirita Wedding</p>
        `;
        vendorModalBody.appendChild(banner);

        if (!list.length) {
            const emptyWrap = document.createElement('div');
            emptyWrap.className = 'py-14 px-6 text-center border border-dashed border-neutral-300 space-y-3';
            emptyWrap.innerHTML = `
                <p class="eyebrow !text-[11px] text-neutral-400">Official Partner Slot</p>
                <p class="font-serif text-3xl sm:text-4xl">Etalase Partner ${displayTitle}</p>
                <p class="text-base text-neutral-600 max-w-md mx-auto font-normal leading-relaxed">
                    Daftar vendor terkurasi dan partner resmi untuk kategori ${displayTitle} akan segera ditampilkan di papan rekomendasi ini.
                </p>
            `;
            vendorModalBody.appendChild(emptyWrap);
        } else {
            list.forEach((v) => {
                const card = document.createElement('article');
                card.className = 'border border-neutral-300 bg-white p-6 sm:p-8 space-y-6 transition hover:border-black';

                const header = document.createElement('div');
                header.className = 'flex flex-col sm:flex-row sm:items-start justify-between gap-5';

                const infoWrap = document.createElement('div');
                infoWrap.className = 'flex items-start gap-4 sm:gap-5';

                if (v.logo) {
                    const logoImg = document.createElement('img');
                    logoImg.src = v.logo;
                    logoImg.alt = v.name;
                    logoImg.className = 'w-16 h-16 sm:w-20 sm:h-20 object-contain border border-neutral-200 p-2 bg-white shrink-0';
                    infoWrap.appendChild(logoImg);
                } else {
                    const monogram = document.createElement('div');
                    monogram.className = 'w-16 h-16 sm:w-20 sm:h-20 border border-black bg-black text-white flex items-center justify-center font-serif text-2xl shrink-0';
                    monogram.textContent = (v.name || 'V').charAt(0).toUpperCase();
                    infoWrap.appendChild(monogram);
                }

                const titleBox = document.createElement('div');

                const badge = document.createElement('span');
                badge.className = 'inline-block bg-black text-white text-[10px] tracking-[.22em] uppercase px-2.5 py-1 mb-2.5';
                badge.textContent = 'Endorsed Partner';
                titleBox.appendChild(badge);

                const nameEl = document.createElement('h4');
                nameEl.className = 'font-serif text-3xl sm:text-4xl leading-tight';
                nameEl.textContent = v.name;
                titleBox.appendChild(nameEl);

                if (v.description) {
                    const descEl = document.createElement('p');
                    descEl.className = 'text-base text-neutral-600 font-normal mt-2 leading-relaxed max-w-2xl';
                    descEl.textContent = v.description;
                    titleBox.appendChild(descEl);
                }

                infoWrap.appendChild(titleBox);
                header.appendChild(infoWrap);

                if (v.instagram_url) {
                    const igLink = document.createElement('a');
                    igLink.href = v.instagram_url;
                    igLink.target = '_blank';
                    igLink.rel = 'noopener';
                    igLink.className = 'eyebrow !text-[11px] px-4 py-3 border border-black hover:bg-black hover:text-white transition shrink-0 self-start';
                    igLink.textContent = 'Kunjungi Profil Vendor';
                    header.appendChild(igLink);
                }

                card.appendChild(header);

                if (Array.isArray(v.photos) && v.photos.length > 0) {
                    const galleryWrap = document.createElement('div');
                    galleryWrap.className = 'pt-4 border-t border-neutral-200 space-y-3';

                    const galleryLabel = document.createElement('p');
                    galleryLabel.className = 'eyebrow !text-[11px] text-neutral-500';
                    galleryLabel.textContent = `Portofolio & Hasil Karya (${v.photos.length} Foto)`;
                    galleryWrap.appendChild(galleryLabel);

                    const grid = document.createElement('div');
                    grid.className = 'grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3';
                    v.photos.forEach((src, pIdx) => {
                        const a = document.createElement('a');
                        a.href = src;
                        a.target = '_blank';
                        a.rel = 'noopener';
                        a.className = 'block aspect-[4/3] overflow-hidden bg-mist border border-neutral-200';
                        const img = document.createElement('img');
                        img.src = src;
                        img.loading = 'lazy';
                        img.alt = `${v.name} — Portofolio ${pIdx + 1}`;
                        img.className = 'w-full h-full object-cover hover:scale-105 transition duration-500';
                        a.appendChild(img);
                        grid.appendChild(a);
                    });
                    galleryWrap.appendChild(grid);
                    card.appendChild(galleryWrap);
                }

                vendorModalBody.appendChild(card);
            });
        }

        vendorModal.classList.remove('hidden');
        vendorModal.scrollTop = 0;
        lockScroll(true);
    };

    $$('[data-open-vendor-cat]').forEach(btn => {
        btn.addEventListener('click', () => openVendorCategory(btn.dataset.openVendorCat, btn.dataset.openVendorTitle));
    });
    if (closeVendorModalBtn) closeVendorModalBtn.addEventListener('click', closeVendorModal);
    if (vendorModal) {
        vendorModal.addEventListener('click', (e) => {
            if (e.target === vendorModal) closeVendorModal();
        });
    }

    /* ---------------- Modal Tentang ---------------- */
    const about = $('#tentang');
    const openAbout = (e) => {
        if (e) e.preventDefault();
        if (!about) return;
        about.classList.remove('hidden');
        about.scrollTop = 0;
        lockScroll(true);
        history.replaceState(null, '', '#tentang');
        const closeBtn = $('[data-close-about]', about);
        if (closeBtn) closeBtn.focus({ preventScroll: true });
    };
    const closeAbout = () => {
        if (!about) return;
        about.classList.add('hidden');
        lockScroll(false);
        if (location.hash === '#tentang') history.replaceState(null, '', location.pathname + location.search);
    };
    $$('[data-open-about]').forEach(el => el.addEventListener('click', openAbout));
    if (about) {
        $$('[data-close-about]', about).forEach(el => el.addEventListener('click', closeAbout));
        if (location.hash === '#tentang') openAbout();
    }

    /* ---------------- Filter Galeri ---------------- */
    const portfolioFilters = $$('[data-portfolio-filter]');
    const portfolioItems = $$('.portfolio-item');
    const portfolioEmpty = $('#portfolioEmpty');
    portfolioFilters.forEach(btn => btn.addEventListener('click', () => {
        const filter = btn.dataset.portfolioFilter;
        portfolioFilters.forEach(b => b.classList.toggle('is-active', b === btn));
        let shown = 0;
        portfolioItems.forEach(item => {
            const match = filter === '__all' || item.dataset.category === filter;
            item.classList.toggle('hidden', !match);
            if (match) shown++;
        });
        if (portfolioEmpty) portfolioEmpty.classList.toggle('hidden', shown > 0);
    }));

    /* ---------------- Lightbox Cerita ---------------- */
    const story = $('#storyModal');
    const storyWa = $('#storyWa');
    const openStory = (index) => {
        const p = PORTFOLIOS[index];
        if (!p || !story) return;

        $('#storyCategory').textContent = p.category || '';
        $('#storyTitle').textContent = p.title || '';
        $('#storyMeta').textContent = [p.location, p.date].filter(Boolean).join(' · ');
        $('#storyDesc').textContent = p.description || '';

        const coverWrap = $('#storyCoverWrap');
        const cover = $('#storyCover');
        if (p.cover) {
            cover.src = p.cover;
            cover.alt = p.title || 'Foto sampul';
            coverWrap.classList.remove('hidden');
        } else {
            cover.removeAttribute('src');
            coverWrap.classList.add('hidden');
        }

        const gallery = $('#storyGallery');
        gallery.replaceChildren();
        (p.gallery || []).forEach((src, i) => {
            const a = document.createElement('a');
            a.href = src;
            a.target = '_blank';
            a.rel = 'noopener';
            a.className = 'block mb-4 break-inside-avoid bg-mist overflow-hidden';
            const img = document.createElement('img');
            img.src = src;
            img.loading = 'lazy';
            img.alt = `${p.title} — foto ${i + 1}`;
            img.className = 'w-full h-auto hover:opacity-90 transition';
            a.appendChild(img);
            gallery.appendChild(a);
        });
        const count = (p.gallery || []).length;
        $('#storyGalleryWrap').classList.toggle('hidden', count === 0);
        $('#storyCount').textContent = count ? `${count} Foto` : '';

        if (storyWa) {
            const url = waUrl(`Saya tertarik dengan konsep serupa "${p.title}"${p.category ? ` (${p.category})` : ''}. Boleh konsultasi lebih lanjut?`);
            if (url) { storyWa.href = url; storyWa.classList.remove('hidden'); }
            else { storyWa.classList.add('hidden'); }
        }

        story.classList.remove('hidden');
        story.scrollTop = 0;
        lockScroll(true);
        $('[data-close-story]', story).focus({ preventScroll: true });
    };
    const closeStory = () => {
        if (!story) return;
        story.classList.add('hidden');
        lockScroll(false);
    };
    $$('[data-open-story]').forEach(el => el.addEventListener('click', () => openStory(Number(el.dataset.openStory))));
    if (story) {
        $$('[data-close-story]', story).forEach(el => el.addEventListener('click', closeStory));
    }

    /* ---------------- Kalender (Maksimal 2 Klien per Tanggal) ---------------- */
    const pad = (n) => String(n).padStart(2, '0');
    const toKey = (y, m, d) => `${y}-${pad(m + 1)}-${pad(d)}`;
    const today = new Date(); today.setHours(0, 0, 0, 0);
    const minMonth = new Date(today.getFullYear(), today.getMonth(), 1);
    const maxMonth = new Date(today.getFullYear(), today.getMonth() + 24, 1);

    const getDateInfo = (key) => {
        const used = Number(SLOT_COUNTS[key] || 0);
        const remaining = Math.max(0, MAX_SLOTS - used);
        if (remaining === 0) {
            return { status: 'booked', remaining: 0, text: 'Penuh (2/2 slot sudah terbooking).' };
        }
        if (remaining === 1) {
            return { status: 'limited', remaining: 1, text: 'Tersisa 1 slot dari 2 kuota harian — segera amankan tanggal ini.' };
        }
        return { status: 'available', remaining: 2, text: 'Tersedia (2 slot kosong) — silakan ajukan Soft-Hold atau konsultasi.' };
    };

    let viewMonth = new Date(minMonth);
    let selectedKey = null;

    const calGrid = $('#calGrid');
    const calMonth = $('#calMonth');
    const calPrev = $('#calPrev');
    const calNext = $('#calNext');
    const eventDateInput = $('#eventDateInput');
    const submitBtn = $('#softHoldSubmit');
    const calWa = $('#calWa');
    const calWaLabel = $('#calWaLabel');

    const formatLong = (key) => {
        const [y, m, d] = key.split('-').map(Number);
        return new Date(y, m - 1, d).toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
    };

    const selectDate = (key) => {
        const info = getDateInfo(key);
        if (info.status === 'booked') return;
        selectedKey = key;
        eventDateInput.value = key;
        $('#selDate').textContent = formatLong(key);
        $('#selStatus').textContent = info.text;
        submitBtn.disabled = false;

        if (calWa) {
            const url = waUrl(`Saya ingin booking & konsultasi untuk tanggal ${formatLong(key)}.`);
            if (url) {
                calWa.href = url;
                calWa.setAttribute('aria-disabled', 'false');
                calWaLabel.textContent = 'Booking Tanggal Ini via WhatsApp';
            }
        }
        renderCalendar();
    };

    const renderCalendar = () => {
        const y = viewMonth.getFullYear();
        const m = viewMonth.getMonth();
        calMonth.textContent = viewMonth.toLocaleDateString('id-ID', { month: 'long', year: 'numeric' });
        calPrev.disabled = viewMonth <= minMonth;
        calNext.disabled = viewMonth >= maxMonth;

        calGrid.replaceChildren();
        const offset = (new Date(y, m, 1).getDay() + 6) % 7;
        const daysInMonth = new Date(y, m + 1, 0).getDate();

        for (let i = 0; i < offset; i++) {
            calGrid.appendChild(document.createElement('span'));
        }

        for (let d = 1; d <= daysInMonth; d++) {
            const key = toKey(y, m, d);
            const date = new Date(y, m, d);
            const isPast = date < today;
            const info = getDateInfo(key);

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.dataset.date = key;
            btn.className = 'cal-day ' + (isPast ? 'cal-past' : `cal-${info.status}`);
            if (date.getTime() === today.getTime()) btn.classList.add('cal-today');
            if (key === selectedKey) btn.classList.add('cal-selected');

            const numSpan = document.createElement('span');
            numSpan.textContent = d;
            btn.appendChild(numSpan);

            if (!isPast && info.status === 'limited') {
                const badge = document.createElement('span');
                badge.textContent = '1 slot';
                badge.className = 'text-[10px] leading-none mt-0.5 opacity-70';
                btn.appendChild(badge);
            }

            const label = date.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
            if (isPast) {
                btn.disabled = true;
                btn.setAttribute('aria-label', `${label}, sudah lewat`);
            } else if (info.status === 'booked') {
                btn.disabled = true;
                btn.setAttribute('aria-label', `${label}, penuh`);
            } else {
                btn.setAttribute('aria-label', `${label}, ${info.text}`);
                btn.addEventListener('click', () => selectDate(key));
            }
            calGrid.appendChild(btn);
        }
    };

    calPrev.addEventListener('click', () => { viewMonth = new Date(viewMonth.getFullYear(), viewMonth.getMonth() - 1, 1); renderCalendar(); });
    calNext.addEventListener('click', () => { viewMonth = new Date(viewMonth.getFullYear(), viewMonth.getMonth() + 1, 1); renderCalendar(); });

    if (OLD_DATE && /^\d{4}-\d{2}-\d{2}$/.test(OLD_DATE)) {
        const [oy, om] = OLD_DATE.split('-').map(Number);
        const oldMonth = new Date(oy, om - 1, 1);
        if (oldMonth >= minMonth && oldMonth <= maxMonth) viewMonth = oldMonth;
        renderCalendar();
        selectDate(OLD_DATE);
    } else {
        renderCalendar();
    }

    $('#softHoldForm').addEventListener('submit', (e) => {
        if (!eventDateInput.value) {
            e.preventDefault();
            $('#selStatus').textContent = 'Silakan pilih tanggal pada kalender terlebih dahulu.';
        }
    });

    /* ---------------- Filter Ulasan ---------------- */
    const reviewFilters = $$('[data-review-filter]');
    const reviewCards = $$('.review-card');
    const reviewEmpty = $('#reviewEmpty');
    reviewFilters.forEach(btn => btn.addEventListener('click', () => {
        const filter = btn.dataset.reviewFilter;
        reviewFilters.forEach(b => b.classList.toggle('is-active', b === btn));
        let shown = 0;
        reviewCards.forEach(card => {
            const match = filter === 'all' || card.dataset.group === filter;
            card.classList.toggle('hidden', !match);
            if (match) shown++;
        });
        if (reviewEmpty) reviewEmpty.classList.toggle('hidden', shown > 0);
    }));

    /* ---------------- FAQ Accordion ---------------- */
    $$('.faq-item').forEach(item => {
        const trigger = $('.faq-trigger', item);
        const panel = $('.faq-panel', item);
        trigger.addEventListener('click', () => {
            const isOpen = item.classList.toggle('is-open');
            trigger.setAttribute('aria-expanded', String(isOpen));
            panel.style.maxHeight = isOpen ? `${panel.scrollHeight}px` : '0px';
        });
    });

    /* ---------------- Tombol Esc ---------------- */
    document.addEventListener('keydown', (e) => {
        if (e.key !== 'Escape') return;
        if (vendorModal && !vendorModal.classList.contains('hidden')) closeVendorModal();
        else if (story && !story.classList.contains('hidden')) closeStory();
        else if (about && !about.classList.contains('hidden')) closeAbout();
        else if (mobileMenu && !mobileMenu.classList.contains('hidden')) closeMobileMenu();
    });
})();
</script>
</body>
</html>