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

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:ital,opsz,wght@0,6..96,400..700;1,6..96,400..700&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        serif: ['"Bodoni Moda"', 'Georgia', 'serif'],
                        sans: ['Jost', 'ui-sans-serif', 'system-ui', 'sans-serif'],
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

    <style>
        body { font-family: 'Jost', ui-sans-serif, system-ui, sans-serif; -webkit-font-smoothing: antialiased; }
        .font-serif { font-feature-settings: "liga" 1, "dlig" 1; }
        section[id] { scroll-margin-top: 72px; }

        /* Navbar transparan -> gelap saat scroll */
        #navbar { transition: background-color .4s ease, backdrop-filter .4s ease, padding .4s ease, border-color .4s ease; border-bottom: 1px solid transparent; }
        #navbar.is-scrolled { background-color: rgba(0, 0, 0, .55); -webkit-backdrop-filter: blur(12px); backdrop-filter: blur(12px); border-bottom-color: rgba(255, 255, 255, .08); }
        .nav-link { position: relative; }
        .nav-link::after { content: ""; position: absolute; left: 0; bottom: -4px; width: 0; height: 1px; background: currentColor; transition: width .3s ease; }
        .nav-link:hover::after { width: 100%; }

        /* Eyebrow / label editorial */
        .eyebrow { font-size: 11px; letter-spacing: .32em; text-transform: uppercase; }

        /* Chip filter */
        .chip { border: 1px solid #000; padding: .55rem 1.1rem; font-size: 11px; letter-spacing: .22em; text-transform: uppercase; transition: all .25s ease; background: #fff; color: #000; }
        .chip:hover { background: #F5F5F5; }
        .chip.is-active { background: #000; color: #fff; }

        /* Tombol */
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: .6rem; padding: 1rem 1.75rem; font-size: 11px; letter-spacing: .28em; text-transform: uppercase; transition: all .3s ease; }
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
        .cal-day { position: relative; aspect-ratio: 1 / 1; display: flex; align-items: center; justify-content: center; font-size: 14px; transition: all .2s ease; }
        .cal-available { background: #fff; border: 1px solid #000; color: #000; }
        .cal-available:hover { background: #F5F5F5; }
        .cal-limited { background: #fff; border: 1px dashed #000; color: #000; }
        .cal-limited:hover { background: #F5F5F5; }
        .cal-booked { background: #F5F5F5; border: 1px solid #e5e5e5; color: #a3a3a3; text-decoration: line-through; cursor: not-allowed; }
        .cal-past { background: #fff; border: 1px solid #f0f0f0; color: #d4d4d4; cursor: not-allowed; }
        .cal-today::after { content: ""; position: absolute; bottom: 6px; width: 4px; height: 4px; border-radius: 9999px; background: currentColor; }
        .cal-selected { background: #000 !important; color: #fff !important; border-color: #000 !important; }

        /* Form */
        .field { width: 100%; background: transparent; border: 0; border-bottom: 1px solid #000; padding: .75rem 0; font-size: 15px; outline: none; border-radius: 0; }
        .field:focus { border-bottom-width: 2px; }
        .field::placeholder { color: #a3a3a3; }

        /* FAQ */
        .faq-panel { max-height: 0; overflow: hidden; transition: max-height .35s ease; }
        .faq-icon { transition: transform .3s ease; }
        .faq-item.is-open .faq-icon { transform: rotate(45deg); }

        /* Hero scroll cue */
        @keyframes scrollCue { 0% { transform: scaleY(0); transform-origin: top; } 50% { transform: scaleY(1); transform-origin: top; } 51% { transform-origin: bottom; } 100% { transform: scaleY(0); transform-origin: bottom; } }
        .scroll-cue { animation: scrollCue 2.2s ease-in-out infinite; }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            .scroll-cue { animation: none; }
            * { transition-duration: .01ms !important; }
        }
    </style>
</head>

@php
    /* ---------------- Data dari HomeController (dengan fallback aman) ---------------- */
    $setting             = $setting ?? null;
    $portfolioItems      = collect($portfolioItems ?? []);
    $portfolioCategories = collect($portfolioCategories ?? []);
    $scheduleMap         = $scheduleMap ?? [];
    $reviewItems         = collect($reviewItems ?? []);
    $packageOptions      = collect($packageOptions ?? []);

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

    /* Endpoint Soft-Hold (pakai route yang sudah ada bila tersedia) */
    $inquiryAction = \Illuminate\Support\Facades\Route::has('inquiries.store')
        ? route('inquiries.store')
        : (\Illuminate\Support\Facades\Route::has('inquiry.store') ? route('inquiry.store') : url('/inquiry'));

    /* Strip Instagram: ambil foto dari portofolio */
    $instagramPhotos = $portfolioItems
        ->flatMap(fn ($p) => array_filter(array_merge([$p['cover']], $p['gallery'])))
        ->unique()
        ->take(6)
        ->values();

    /* ---------------- Konten statis (sesuaikan dengan copy pada bacirita_wedding.html) ---------------- */
    $crew = [
        ['name' => 'Nama Crew', 'role' => 'Founder & Lead Planner', 'photo' => null],
        ['name' => 'Nama Crew', 'role' => 'Creative Director',      'photo' => null],
        ['name' => 'Nama Crew', 'role' => 'Wedding Coordinator',    'photo' => null],
        ['name' => 'Nama Crew', 'role' => 'Client Relations',       'photo' => null],
    ];

    $aboutPillars = [
        ['title' => 'Mendengar', 'desc' => 'Setiap rencana dimulai dari percakapan tentang cerita dan harapan Anda.'],
        ['title' => 'Merangkai', 'desc' => 'Konsep, vendor, dan alur acara disusun rapi sesuai karakter pasangan.'],
        ['title' => 'Menjaga',   'desc' => 'Di hari H, tim kami memastikan setiap detail berjalan sesuai rencana.'],
    ];

    $vendorCategories = [
        ['title' => 'Venue',                    'desc' => 'Gedung, hotel, hingga venue outdoor yang sesuai skala acara.'],
        ['title' => 'Dekorasi & Floral',        'desc' => 'Penataan panggung, pelaminan, dan rangkaian bunga.'],
        ['title' => 'Katering',                 'desc' => 'Pilihan menu dan layanan prasmanan maupun gubukan.'],
        ['title' => 'Fotografi & Videografi',   'desc' => 'Dokumentasi momen dari persiapan hingga resepsi.'],
        ['title' => 'Rias & Busana',            'desc' => 'MUA, hairdo, busana pengantin, dan keluarga.'],
        ['title' => 'Hiburan & Musik',          'desc' => 'Band, akustik, MC, dan pengisi acara.'],
        ['title' => 'Undangan & Suvenir',       'desc' => 'Undangan cetak maupun digital, serta suvenir tamu.'],
        ['title' => 'Sound, Lighting & Stage',  'desc' => 'Tata suara, cahaya, dan konstruksi panggung.'],
    ];

    $faqs = [
        ['q' => 'Kapan sebaiknya mulai booking tanggal?', 'a' => 'Semakin awal semakin leluasa memilih tanggal, venue, dan vendor. Silakan cek ketersediaan pada kalender di atas, lalu amankan tanggal pilihan Anda dengan Soft-Hold atau konsultasi langsung via WhatsApp.'],
        ['q' => 'Apa itu Soft-Hold tanggal?', 'a' => 'Soft-Hold adalah penandaan sementara atas tanggal pilihan Anda sambil menunggu sesi konsultasi. Tanggal belum terkunci sampai dikonfirmasi oleh tim Bacirita.'],
        ['q' => 'Bagaimana cara memulai konsultasi?', 'a' => 'Anda dapat mengirim formulir Soft-Hold pada bagian Booking Tanggal, atau menekan tombol konsultasi WhatsApp. Tim kami akan menghubungi Anda untuk membahas konsep, jumlah tamu, dan kebutuhan acara.'],
        ['q' => 'Apakah kami bisa menggunakan vendor pilihan sendiri?', 'a' => 'Bisa didiskusikan saat konsultasi. Kami akan menyesuaikan koordinasi agar vendor pilihan Anda dan vendor rekanan Bacirita berjalan selaras.'],
        ['q' => 'Apakah melayani acara di luar kota?', 'a' => 'Silakan sampaikan lokasi acara Anda saat konsultasi, tim kami akan menjelaskan ketentuan layanannya.'],
    ];

    $waIcon = '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" class="w-4 h-4 shrink-0"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>';
@endphp

<body class="bg-white text-black antialiased selection:bg-black selection:text-white">

{{-- =====================================================================
     NAVBAR
===================================================================== --}}
<header id="navbar" class="fixed inset-x-0 top-0 z-50">
    <div class="max-w-7xl mx-auto px-6 lg:px-10 h-[72px] flex items-center justify-between text-white">
        <a href="#beranda" class="flex flex-col leading-none" aria-label="Bacirita Wedding — Beranda">
            <span class="font-serif text-2xl tracking-wide">Bacirita</span>
            <span class="text-[9px] tracking-[.55em] uppercase mt-1 opacity-80">Wedding</span>
        </a>

        <nav class="hidden lg:flex items-center gap-8 text-[11px] tracking-[.24em] uppercase" aria-label="Navigasi utama">
            <a href="#tentang" class="nav-link" data-open-about>Tentang</a>
            <a href="#galeri" class="nav-link">Cerita</a>
            <a href="#vendor" class="nav-link">Vendor</a>
            <a href="#kalender" class="nav-link">Booking Tanggal</a>
            <a href="#ulasan" class="nav-link">Ulasan Klien</a>
            <a href="#faq" class="nav-link">Tanya Jawab</a>
            @if ($waEnabled)
                <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn btn-ghost-light !py-3 !px-5">
                    {!! $waIcon !!} Konsultasi WA
                </a>
            @else
                <a href="#kalender" class="btn btn-ghost-light !py-3 !px-5">Konsultasi</a>
            @endif
        </nav>

        <button type="button" class="lg:hidden p-2 -mr-2" data-toggle-menu aria-label="Buka menu" aria-controls="mobileMenu">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
        </button>
    </div>

    {{-- Menu mobile --}}
    <div id="mobileMenu" class="hidden lg:hidden fixed inset-0 bg-black/95 text-white z-50">
        <div class="h-[72px] px-6 flex items-center justify-between">
            <span class="font-serif text-2xl">Bacirita</span>
            <button type="button" class="p-2 -mr-2" data-toggle-menu aria-label="Tutup menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </div>
        <nav class="px-6 pt-10 flex flex-col gap-7 font-serif text-3xl" aria-label="Navigasi mobile">
            <a href="#tentang" data-open-about>Tentang</a>
            <a href="#galeri">Cerita</a>
            <a href="#vendor">Vendor</a>
            <a href="#kalender">Booking Tanggal</a>
            <a href="#ulasan">Ulasan Klien</a>
            <a href="#faq">Tanya Jawab</a>
            @if ($waEnabled)
                <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn btn-light mt-6 !font-sans self-start">{!! $waIcon !!} Konsultasi WA</a>
            @endif
        </nav>
    </div>
</header>

<main>

{{-- =====================================================================
     HERO FULLSCREEN VIDEO
===================================================================== --}}
<section id="beranda" class="relative h-[100svh] min-h-[620px] w-full overflow-hidden bg-black text-white">
    <video id="heroVideo" class="absolute inset-0 w-full h-full object-cover" autoplay muted loop playsinline poster="{{ asset('hero-poster.jpg') }}" preload="metadata">
        <source src="{{ asset('hero-video.mp4') }}" type="video/mp4">
    </video>
    <div class="absolute inset-0 bg-gradient-to-b from-black/50 via-black/30 to-black/70"></div>

    <div class="relative z-10 h-full max-w-7xl mx-auto px-6 lg:px-10 flex flex-col items-center justify-center text-center">
        <p class="eyebrow text-white/80">Wedding Organizer &amp; Planner</p>
        <h1 class="font-serif mt-6 text-[3.25rem] leading-[0.95] sm:text-7xl md:text-8xl lg:text-[8.5rem] font-normal tracking-tight">
            Bacirita <em class="italic font-normal">Wedding</em>
        </h1>
        <p class="mt-8 text-base md:text-lg font-light tracking-wide text-white/85 max-w-xl">
            Setiap cinta punya cerita. Mari bacirita.
        </p>
        <div class="mt-12 flex flex-col sm:flex-row items-center gap-4">
            <a href="#kalender" class="btn btn-light">Cek Ketersediaan Tanggal</a>
            @if ($waEnabled)
                <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn btn-ghost-light">{!! $waIcon !!} {{ $waButtonText }}</a>
            @endif
        </div>
    </div>

    <a href="#galeri" class="absolute bottom-8 left-1/2 -translate-x-1/2 z-10 flex flex-col items-center gap-3 text-white/70" aria-label="Gulir ke bawah">
        <span class="eyebrow !text-[9px]">Gulir</span>
        <span class="block w-px h-12 bg-white/70 scroll-cue"></span>
    </a>
</section>

{{-- =====================================================================
     GALERI & CERITA MEREKA
===================================================================== --}}
<section id="galeri" class="py-24 md:py-36 bg-white">
    <div class="max-w-7xl mx-auto px-6 lg:px-10">
        <div class="grid md:grid-cols-12 gap-8 items-end">
            <div class="md:col-span-7">
                <p class="eyebrow text-neutral-500">01 — Cerita Mereka</p>
                <h2 class="font-serif text-5xl md:text-7xl leading-[1.02] mt-5">Galeri &amp; <em class="italic">Cerita</em> Mereka</h2>
            </div>
            <p class="md:col-span-5 text-neutral-600 leading-relaxed font-light">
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
                                <p class="mt-4 text-sm tracking-wide text-neutral-500">{{ collect([$item['location'], $item['date']])->filter()->implode(' · ') }}</p>
                            @endif
                            @if ($item['excerpt'])
                                <p class="mt-6 text-neutral-700 leading-relaxed font-light">{{ $item['excerpt'] }}</p>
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
     VENDOR REKANAN
===================================================================== --}}
<section id="vendor" class="py-24 md:py-36 bg-mist">
    <div class="max-w-7xl mx-auto px-6 lg:px-10">
        <div class="grid md:grid-cols-12 gap-8 items-end">
            <div class="md:col-span-7">
                <p class="eyebrow text-neutral-500">02 — Vendor Rekanan</p>
                <h2 class="font-serif text-5xl md:text-7xl leading-[1.02] mt-5">Dirangkai oleh <em class="italic">tangan-tangan</em> terbaik</h2>
            </div>
            <p class="md:col-span-5 text-neutral-600 leading-relaxed font-light">
                Kami berkoordinasi dengan jaringan vendor rekanan pada setiap lini, agar seluruh detail hari bahagia Anda berjalan selaras.
            </p>
        </div>

        <div class="mt-16 grid grid-cols-2 md:grid-cols-4 border-t border-l border-neutral-200 bg-white">
            @foreach ($vendorCategories as $vendor)
                <div class="group border-r border-b border-neutral-200 p-6 md:p-8 min-h-[200px] md:min-h-[240px] flex flex-col justify-between hover:bg-black hover:text-white transition-colors duration-500">
                    <span class="eyebrow text-neutral-400 group-hover:text-white/60">{{ sprintf('%02d', $loop->iteration) }}</span>
                    <div>
                        <h3 class="font-serif text-xl md:text-2xl leading-tight">{{ $vendor['title'] }}</h3>
                        <p class="mt-3 text-sm font-light text-neutral-500 group-hover:text-white/70 leading-relaxed">{{ $vendor['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- =====================================================================
     KALENDER KETERSEDIAAN TANGGAL
===================================================================== --}}
<section id="kalender" class="py-24 md:py-36 bg-white">
    <div class="max-w-7xl mx-auto px-6 lg:px-10">
        <div class="grid md:grid-cols-12 gap-8 items-end">
            <div class="md:col-span-7">
                <p class="eyebrow text-neutral-500">03 — Booking Tanggal</p>
                <h2 class="font-serif text-5xl md:text-7xl leading-[1.02] mt-5">Ketersediaan <em class="italic">Tanggal</em></h2>
            </div>
            <p class="md:col-span-5 text-neutral-600 leading-relaxed font-light">
                Pilih tanggal impian Anda, amankan sementara dengan Soft-Hold, atau langsung konsultasikan via WhatsApp.
            </p>
        </div>

        @if (session('success'))
            <div class="mt-12 bg-black text-white px-6 py-5 text-sm tracking-wide" role="status">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="mt-12 border border-black px-6 py-5 text-sm" role="alert">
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
                    <h3 id="calMonth" class="font-serif text-2xl md:text-3xl capitalize" aria-live="polite"></h3>
                    <button type="button" id="calNext" class="w-11 h-11 border border-black flex items-center justify-center hover:bg-black hover:text-white transition disabled:opacity-20 disabled:pointer-events-none" aria-label="Bulan berikutnya">→</button>
                </div>

                <div class="grid grid-cols-7 gap-1.5 md:gap-2 mt-6 text-center eyebrow !text-[10px] text-neutral-500">
                    <span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span><span>Min</span>
                </div>
                <div id="calGrid" class="grid grid-cols-7 gap-1.5 md:gap-2 mt-3" role="grid" aria-label="Kalender ketersediaan"></div>

                <div class="mt-8 flex flex-wrap gap-x-8 gap-y-3 text-xs tracking-wide text-neutral-600">
                    <span class="flex items-center gap-3"><span class="w-5 h-5 border border-black bg-white"></span> Tersedia</span>
                    <span class="flex items-center gap-3"><span class="w-5 h-5 border border-dashed border-black bg-white"></span> Slot Terbatas</span>
                    <span class="flex items-center gap-3"><span class="w-5 h-5 border border-neutral-200 bg-mist flex items-center justify-center text-[10px] text-neutral-400 line-through">00</span> Sudah Terbooking</span>
                </div>
            </div>

            {{-- Panel kanan --}}
            <aside class="lg:col-span-5 bg-mist p-8 md:p-10">
                <p class="eyebrow text-neutral-500">Tanggal Pilihan</p>
                <p id="selDate" class="font-serif text-3xl mt-3 leading-tight">Belum dipilih</p>
                <p id="selStatus" class="mt-2 text-sm text-neutral-500">Klik tanggal pada kalender untuk memilih.</p>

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
                    <p class="text-xs text-neutral-500 leading-relaxed">Soft-Hold bersifat sementara dan belum mengunci tanggal. Tim Bacirita akan menghubungi Anda untuk konfirmasi.</p>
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
     ULASAN KLIEN DI MEDIA SOSIAL
===================================================================== --}}
<section id="ulasan" class="py-24 md:py-36 bg-mist">
    <div class="max-w-7xl mx-auto px-6 lg:px-10">
        <div class="grid md:grid-cols-12 gap-8 items-end">
            <div class="md:col-span-7">
                <p class="eyebrow text-neutral-500">04 — Ulasan Klien</p>
                <h2 class="font-serif text-5xl md:text-7xl leading-[1.02] mt-5">Kata <em class="italic">Mereka</em> di Media Sosial</h2>
            </div>
            <p class="md:col-span-5 text-neutral-600 leading-relaxed font-light">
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
                                    <span class="text-sm tracking-[.2em]" aria-label="Rating {{ $review['rating'] }} dari 5">{{ str_repeat('★', $review['rating']) }}<span class="text-neutral-300">{{ str_repeat('★', 5 - $review['rating']) }}</span></span>
                                @endif
                            </div>
                            @if ($review['excerpt'])
                                <p class="font-serif italic text-lg leading-snug mt-5">“{{ $review['excerpt'] }}”</p>
                            @endif
                            <p class="mt-6 text-sm tracking-wide">— {{ $review['name'] }}@if ($review['date'])<span class="text-neutral-400">, {{ $review['date'] }}</span>@endif</p>
                            @if ($review['url'])
                                <a href="{{ $review['url'] }}" target="_blank" rel="noopener" class="mt-auto pt-6 eyebrow !text-[10px] underline underline-offset-4 hover:no-underline self-start">Lihat Ulasan Asli ↗</a>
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
     FAQ
===================================================================== --}}
<section id="faq" class="py-24 md:py-36 bg-white">
    <div class="max-w-5xl mx-auto px-6 lg:px-10">
        <div class="text-center">
            <p class="eyebrow text-neutral-500">05 — Tanya Jawab</p>
            <h2 class="font-serif text-5xl md:text-7xl leading-[1.02] mt-5">Yang Sering <em class="italic">Ditanyakan</em></h2>
        </div>

        <div class="mt-16 border-t border-black">
            @foreach ($faqs as $faq)
                <div class="faq-item border-b border-black">
                    <button type="button" class="faq-trigger w-full flex items-center justify-between gap-6 py-7 text-left" aria-expanded="false" aria-controls="faq-{{ $loop->index }}">
                        <span class="font-serif text-xl md:text-2xl">{{ $faq['q'] }}</span>
                        <span class="faq-icon text-2xl font-light shrink-0" aria-hidden="true">+</span>
                    </button>
                    <div id="faq-{{ $loop->index }}" class="faq-panel" role="region">
                        <p class="pb-8 pr-10 text-neutral-600 leading-relaxed font-light">{{ $faq['a'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- =====================================================================
     CTA PENUTUP
===================================================================== --}}
<section class="bg-black text-white py-28 md:py-40">
    <div class="max-w-5xl mx-auto px-6 lg:px-10 text-center">
        <p class="eyebrow text-white/60">Mari Bacirita</p>
        <h2 class="font-serif text-5xl md:text-7xl lg:text-8xl leading-[1] mt-6">Setiap cinta <em class="italic">punya cerita.</em></h2>
        <p class="mt-8 text-white/70 font-light max-w-xl mx-auto leading-relaxed">Ceritakan rencana Anda kepada kami, dan biarkan kami membantu merangkainya menjadi hari yang tak terlupakan.</p>
        <div class="mt-12 flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="#kalender" class="btn btn-light">Cek Tanggal</a>
            @if ($waEnabled)
                <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn btn-ghost-light">{!! $waIcon !!} {{ $waButtonText }}</a>
            @endif
        </div>
    </div>
</section>

{{-- =====================================================================
     STRIP INSTAGRAM
===================================================================== --}}
@if ($instagramPhotos->isNotEmpty())
    <section class="bg-white" aria-label="Instagram">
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
            <p class="font-serif text-4xl">Bacirita</p>
            <p class="eyebrow !text-[9px] mt-2 text-white/60 !tracking-[.55em]">Wedding</p>
            <p class="mt-8 text-white/60 font-light leading-relaxed max-w-sm">Setiap cinta punya cerita. Mari bacirita.</p>
        </div>
        <div class="md:col-span-3">
            <p class="eyebrow text-white/50">Jelajahi</p>
            <ul class="mt-6 space-y-3 text-sm font-light">
                <li><a href="#tentang" data-open-about class="hover:underline underline-offset-4">Tentang</a></li>
                <li><a href="#galeri" class="hover:underline underline-offset-4">Cerita</a></li>
                <li><a href="#vendor" class="hover:underline underline-offset-4">Vendor</a></li>
                <li><a href="#kalender" class="hover:underline underline-offset-4">Booking Tanggal</a></li>
                <li><a href="#ulasan" class="hover:underline underline-offset-4">Ulasan Klien</a></li>
                <li><a href="#faq" class="hover:underline underline-offset-4">Tanya Jawab</a></li>
            </ul>
        </div>
        <div class="md:col-span-4">
            <p class="eyebrow text-white/50">Hubungi Kami</p>
            <ul class="mt-6 space-y-3 text-sm font-light">
                @if ($waEnabled)
                    <li><a href="{{ $waLink }}" target="_blank" rel="noopener" class="inline-flex items-center gap-3 hover:underline underline-offset-4">{!! $waIcon !!} +{{ $waNumber }}</a></li>
                @endif
                @if ($instagramUrl)
                    <li><a href="{{ $instagramUrl }}" target="_blank" rel="noopener" class="hover:underline underline-offset-4">Instagram {{ $instagramHandle !== 'Instagram' ? $instagramHandle : '' }}</a></li>
                @endif
                <li><a href="#kalender" class="hover:underline underline-offset-4">Ajukan Soft-Hold Tanggal</a></li>
            </ul>
        </div>
    </div>
    <div class="border-t border-white/10">
        <div class="max-w-7xl mx-auto px-6 lg:px-10 py-6 flex flex-col sm:flex-row justify-between gap-2 text-xs text-white/40 tracking-wide">
            <p>&copy; {{ date('Y') }} Bacirita Wedding. Seluruh hak cipta dilindungi.</p>
            <a href="#beranda" class="hover:text-white">Kembali ke atas ↑</a>
        </div>
    </div>
</footer>

{{-- =====================================================================
     MODAL FULL-SCREEN: TENTANG BACIRITA WEDDING
===================================================================== --}}
<div id="tentang" class="hidden fixed inset-0 z-[70] bg-white overflow-y-auto" role="dialog" aria-modal="true" aria-labelledby="aboutTitle">
    <div class="sticky top-0 z-10 bg-white/90 backdrop-blur border-b border-neutral-200">
        <div class="max-w-7xl mx-auto px-6 lg:px-10 h-[72px] flex items-center justify-between">
            <span class="font-serif text-2xl">Bacirita</span>
            <button type="button" class="eyebrow flex items-center gap-3 hover:opacity-60" data-close-about>Tutup <span class="text-lg leading-none" aria-hidden="true">✕</span></button>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-6 lg:px-10 py-16 md:py-24">
        <div class="grid md:grid-cols-12 gap-10">
            <div class="md:col-span-5">
                <p class="eyebrow text-neutral-500">Tentang Kami</p>
                <h2 id="aboutTitle" class="font-serif text-5xl md:text-7xl leading-[1.02] mt-5">Tentang <em class="italic">Bacirita</em> Wedding</h2>
            </div>
            <div class="md:col-span-7 md:pt-12 space-y-6 text-neutral-700 font-light leading-relaxed text-lg">
                <p><em class="font-serif not-italic text-black">“Bacirita”</em> berarti bercerita. Dari kata itulah kami percaya bahwa setiap pernikahan berawal dari sebuah cerita: tentang dua orang, dua keluarga, dan perjalanan yang membawa mereka sampai di hari bahagia.</p>
                <p>Tugas kami adalah mendengarkan cerita itu dengan saksama, lalu menerjemahkannya menjadi rangkaian acara yang tertata, hangat, dan terasa seperti milik Anda sendiri.</p>
            </div>
        </div>

        <div class="mt-20 grid md:grid-cols-3 border-t border-l border-neutral-200">
            @foreach ($aboutPillars as $pillar)
                <div class="border-r border-b border-neutral-200 p-8 md:p-10">
                    <span class="eyebrow text-neutral-400">{{ sprintf('%02d', $loop->iteration) }}</span>
                    <h3 class="font-serif text-3xl mt-6">{{ $pillar['title'] }}</h3>
                    <p class="mt-4 text-neutral-600 font-light leading-relaxed">{{ $pillar['desc'] }}</p>
                </div>
            @endforeach
        </div>

        <div class="mt-24">
            <div class="flex items-end justify-between gap-6 border-b border-black pb-6">
                <h3 class="font-serif text-4xl md:text-5xl">Crew <em class="italic">Bacirita</em></h3>
                <p class="eyebrow text-neutral-500 hidden sm:block">Tim di balik cerita</p>
            </div>
            <div class="mt-10 grid grid-cols-2 md:grid-cols-4 gap-6 md:gap-8">
                @foreach ($crew as $member)
                    <figure>
                        <div class="aspect-[3/4] bg-mist overflow-hidden flex items-center justify-center">
                            @if ($member['photo'])
                                <img src="{{ asset($member['photo']) }}" alt="{{ $member['name'] }}" loading="lazy" class="w-full h-full object-cover grayscale">
                            @else
                                <span class="font-serif italic text-5xl text-neutral-300">B</span>
                            @endif
                        </div>
                        <figcaption class="mt-4">
                            <p class="font-serif text-xl">{{ $member['name'] }}</p>
                            <p class="eyebrow !text-[10px] text-neutral-500 mt-1">{{ $member['role'] }}</p>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>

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
    <div class="sticky top-0 z-10 bg-white/90 backdrop-blur border-b border-neutral-200">
        <div class="max-w-6xl mx-auto px-6 lg:px-10 h-[72px] flex items-center justify-between gap-6">
            <p id="storyCategory" class="eyebrow text-neutral-500 truncate"></p>
            <button type="button" class="eyebrow flex items-center gap-3 hover:opacity-60 shrink-0" data-close-story>Tutup <span class="text-lg leading-none" aria-hidden="true">✕</span></button>
        </div>
    </div>

    <div class="max-w-6xl mx-auto px-6 lg:px-10 py-12 md:py-16">
        <h2 id="storyTitle" class="font-serif text-4xl md:text-6xl leading-[1.05]"></h2>
        <p id="storyMeta" class="mt-4 text-sm tracking-wide text-neutral-500"></p>

        <figure id="storyCoverWrap" class="mt-10 bg-mist overflow-hidden">
            <img id="storyCover" src="" alt="" class="w-full max-h-[78vh] object-cover">
        </figure>

        <div class="grid md:grid-cols-12 gap-10 mt-12">
            <div class="md:col-span-7">
                <p id="storyDesc" class="whitespace-pre-line text-neutral-700 font-light leading-relaxed text-lg"></p>
            </div>
            <div class="md:col-span-5">
                <div class="bg-mist p-8">
                    <p class="eyebrow text-neutral-500">Suka dengan konsep ini?</p>
                    <p class="font-serif text-2xl mt-3 leading-snug">Kami bisa merangkai cerita serupa untuk hari bahagia Anda.</p>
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
        <span class="hidden md:inline text-[11px] tracking-[.22em] uppercase">{{ $waButtonText }}</span>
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
    const SCHEDULE = @json((object) $scheduleMap);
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

    /* ---------------- Navbar ---------------- */
    const navbar = $('#navbar');
    const onScroll = () => navbar.classList.toggle('is-scrolled', window.scrollY > 40);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });

    /* ---------------- Menu mobile ---------------- */
    const mobileMenu = $('#mobileMenu');
    const closeMobileMenu = () => { mobileMenu.classList.add('hidden'); lockScroll(false); };
    $$('[data-toggle-menu]').forEach(btn => btn.addEventListener('click', () => {
        const willOpen = mobileMenu.classList.contains('hidden');
        mobileMenu.classList.toggle('hidden', !willOpen);
        lockScroll(willOpen);
    }));
    $$('a', mobileMenu).forEach(a => a.addEventListener('click', closeMobileMenu));

    /* ---------------- Modal Tentang ---------------- */
    const about = $('#tentang');
    const openAbout = (e) => {
        if (e) e.preventDefault();
        about.classList.remove('hidden');
        about.scrollTop = 0;
        lockScroll(true);
        history.replaceState(null, '', '#tentang');
        $('[data-close-about]', about).focus({ preventScroll: true });
    };
    const closeAbout = () => {
        about.classList.add('hidden');
        lockScroll(false);
        if (location.hash === '#tentang') history.replaceState(null, '', location.pathname + location.search);
    };
    $$('[data-open-about]').forEach(el => el.addEventListener('click', openAbout));
    $$('[data-close-about]', about).forEach(el => el.addEventListener('click', closeAbout));
    if (location.hash === '#tentang') openAbout();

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
        if (!p) return;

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
    const closeStory = () => { story.classList.add('hidden'); lockScroll(false); };
    $$('[data-open-story]').forEach(el => el.addEventListener('click', () => openStory(Number(el.dataset.openStory))));
    $$('[data-close-story]', story).forEach(el => el.addEventListener('click', closeStory));

    /* ---------------- Kalender ---------------- */
    const pad = (n) => String(n).padStart(2, '0');
    const toKey = (y, m, d) => `${y}-${pad(m + 1)}-${pad(d)}`;
    const today = new Date(); today.setHours(0, 0, 0, 0);
    const minMonth = new Date(today.getFullYear(), today.getMonth(), 1);
    const maxMonth = new Date(today.getFullYear(), today.getMonth() + 24, 1);
    const STATUS_LABEL = {
        available: 'Tersedia — silakan ajukan Soft-Hold atau konsultasi.',
        limited: 'Slot terbatas — segera amankan tanggal ini.',
        booked: 'Sudah terbooking.',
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
        const status = SCHEDULE[key] || 'available';
        if (status === 'booked') return;
        selectedKey = key;
        eventDateInput.value = key;
        $('#selDate').textContent = formatLong(key);
        $('#selStatus').textContent = STATUS_LABEL[status];
        submitBtn.disabled = false;

        if (calWa) {
            const url = waUrl(`Saya ingin booking & konsultasi untuk tanggal ${formatLong(key)}.`);
            if (url) {
                calWa.href = url;
                calWa.setAttribute('aria-disabled', 'false');
                calWaLabel.textContent = 'Booking & Konsultasi Tanggal Ini via WhatsApp';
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
        const offset = (new Date(y, m, 1).getDay() + 6) % 7; // Senin sebagai awal minggu
        const daysInMonth = new Date(y, m + 1, 0).getDate();

        for (let i = 0; i < offset; i++) {
            calGrid.appendChild(document.createElement('span'));
        }

        for (let d = 1; d <= daysInMonth; d++) {
            const key = toKey(y, m, d);
            const date = new Date(y, m, d);
            const isPast = date < today;
            const status = SCHEDULE[key] || 'available';

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.textContent = d;
            btn.dataset.date = key;
            btn.className = 'cal-day ' + (isPast ? 'cal-past' : `cal-${status}`);
            if (date.getTime() === today.getTime()) btn.classList.add('cal-today');
            if (key === selectedKey) btn.classList.add('cal-selected');

            const label = date.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
            if (isPast) {
                btn.disabled = true;
                btn.setAttribute('aria-label', `${label}, sudah lewat`);
            } else if (status === 'booked') {
                btn.disabled = true;
                btn.setAttribute('aria-label', `${label}, sudah terbooking`);
            } else {
                btn.setAttribute('aria-label', `${label}, ${status === 'limited' ? 'slot terbatas' : 'tersedia'}`);
                btn.addEventListener('click', () => selectDate(key));
            }
            calGrid.appendChild(btn);
        }
    };

    calPrev.addEventListener('click', () => { viewMonth = new Date(viewMonth.getFullYear(), viewMonth.getMonth() - 1, 1); renderCalendar(); });
    calNext.addEventListener('click', () => { viewMonth = new Date(viewMonth.getFullYear(), viewMonth.getMonth() + 1, 1); renderCalendar(); });

    // Pulihkan tanggal setelah validasi gagal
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
        if (!story.classList.contains('hidden')) closeStory();
        else if (!about.classList.contains('hidden')) closeAbout();
        else if (!mobileMenu.classList.contains('hidden')) closeMobileMenu();
    });

    /* ---------------- Hormati prefers-reduced-motion ---------------- */
    const heroVideo = $('#heroVideo');
    if (heroVideo && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        heroVideo.pause();
    }
})();
</script>
</body>
</html>
