<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Bacirita Wedding Organizer') }} — Hari Bahagia, Dirancang Dengan Tenang</title>

    <!-- Google Fonts: Cormorant Garamond & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN & Palet Warna Editorial -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        ivory: '#FAF8F5',
                        sage: '#5C6B57',
                        champagne: '#C5A059',
                        charcoal: '#232320',
                    },
                    fontFamily: {
                        serif: ['"Cormorant Garamond"', 'Georgia', 'serif'],
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- Alpine.js + Collapse Plugin -->
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-ivory text-charcoal font-sans antialiased selection:bg-sage selection:text-white"
      x-data="weddingApp()">

    <!-- Notifikasi Sukses Booking -->
    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)"
             class="fixed top-6 right-6 z-50 bg-sage text-white px-6 py-4 rounded-2xl shadow-xl flex items-center gap-3 max-w-md">
            <svg class="w-5 h-5 shrink-0 text-champagne" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <p class="text-sm">{{ session('success') }}</p>
            <button @click="show = false" class="ml-auto text-white/70 hover:text-white">&times;</button>
        </div>
    @endif

    <!-- NAVBAR -->
    <header class="sticky top-0 z-40 bg-ivory/90 backdrop-blur-md border-b border-charcoal/10">
        <div class="max-w-7xl mx-auto px-6 lg:px-10 h-20 flex items-center justify-between">
            <a href="#" class="font-serif text-2xl font-semibold tracking-wide text-charcoal">
                {{ config('app.name', 'Bacirita Wedding') }}
            </a>
            <nav class="hidden md:flex items-center gap-8 text-xs uppercase tracking-[0.2em] text-charcoal/70">
                <a href="#packages" class="hover:text-charcoal transition">Paket</a>
                <a href="#portfolio" class="hover:text-charcoal transition">Portofolio</a>
                <a href="#calendar" class="hover:text-charcoal transition">Ketersediaan</a>
                <a href="#reviews" class="hover:text-charcoal transition">Ulasan</a>
            </nav>
            <a href="#calendar"
               class="px-5 py-2.5 rounded-full border border-charcoal text-xs uppercase tracking-[0.15em] hover:bg-charcoal hover:text-ivory transition">
                Cek Tanggal
            </a>
        </div>
    </header>

    <!-- HERO SECTION -->
    <section class="relative bg-charcoal text-ivory overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-charcoal via-charcoal/95 to-sage/40"></div>
        <div class="relative max-w-7xl mx-auto px-6 lg:px-10 py-24 lg:py-36">
            <div class="max-w-3xl">
                <p class="text-xs uppercase tracking-[0.25em] text-champagne mb-6">Bespoke Wedding Organizer</p>
                <h1 class="font-serif text-5xl sm:text-6xl lg:text-7xl font-normal leading-[1.08] mb-8">
                    Hari bahagia, <span class="italic font-light">dirancang</span> dengan tenang.
                </h1>
                <p class="text-ivory/75 text-base sm:text-lg leading-relaxed max-w-xl mb-10 font-light">
                    Kurasi pernikahan menyeluruh mulai dari konsep, manajemen vendor, hingga hari-H — agar Anda dan keluarga cukup hadir menikmati setiap momen berharga.
                </p>
                <div class="flex flex-wrap items-center gap-4">
                    <a href="#calendar" class="px-8 py-4 rounded-full bg-champagne text-charcoal text-xs font-semibold uppercase tracking-[0.2em] hover:bg-champagne/90 transition">
                        Cek Ketersediaan Tanggal
                    </a>
                    <a href="#packages" class="px-8 py-4 rounded-full border border-ivory/30 text-ivory text-xs uppercase tracking-[0.2em] hover:bg-ivory/10 transition">
                        Lihat Layanan Paket
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-6 max-w-2xl mt-16 pt-10 border-t border-ivory/15">
                <div>
                    <p class="font-serif text-3xl sm:text-4xl text-champagne">{{ ($portfolios ?? collect())->count() }}+</p>
                    <p class="text-xs uppercase tracking-widest text-ivory/60 mt-1">Pernikahan Terkurasi</p>
                </div>
                <div>
                    <p class="font-serif text-3xl sm:text-4xl text-champagne">{{ ($packages ?? collect())->count() }}</p>
                    <p class="text-xs uppercase tracking-widest text-ivory/60 mt-1">Pilihan Paket</p>
                </div>
                <div>
                    <p class="font-serif text-3xl sm:text-4xl text-champagne">100%</p>
                    <p class="text-xs uppercase tracking-widest text-ivory/60 mt-1">Pendampingan Tim</p>
                </div>
            </div>
        </div>
    </section>

    <!-- KATALOG LAYANAN PAKET -->
    <section id="packages" class="py-24 lg:py-32 max-w-7xl mx-auto px-6 lg:px-10">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-16 gap-6">
            <div>
                <p class="text-xs uppercase tracking-[0.25em] text-sage mb-3">Layanan & Investasi</p>
                <h2 class="font-serif text-4xl sm:text-5xl font-normal">Paket yang dirancang <span class="italic">untuk Anda</span></h2>
            </div>
            <p class="text-sm text-charcoal/70 max-w-md leading-relaxed">
                Setiap paket dapat disesuaikan kembali mengikuti skala tamu, lokasi venue, serta kebutuhan tradisi keluarga Anda.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-stretch">
            @forelse($packages ?? [] as $package)
                @php
                    $isPopular = !empty($package->highlight_badge) || !empty($package->is_popular) || !empty($package->is_featured);
                    $features = is_array($package->features) ? $package->features : (json_decode($package->features ?? '[]', true) ?: []);
                @endphp
                <div class="rounded-3xl p-8 lg:p-10 flex flex-col justify-between transition duration-300 {{ $isPopular ? 'bg-sage text-ivory shadow-2xl ring-2 ring-champagne/60' : 'bg-white text-charcoal border border-charcoal/10 shadow-sm hover:shadow-md' }}">
                    <div>
                        @if($isPopular)
                            <span class="inline-block px-3.5 py-1 rounded-full bg-champagne text-charcoal text-[10px] font-semibold uppercase tracking-[0.2em] mb-5">
                                {{ $package->highlight_badge ?? 'Most Popular' }}
                            </span>
                        @endif

                        <h3 class="font-serif text-3xl mb-2">{{ $package->name }}</h3>
                        <p class="text-sm {{ $isPopular ? 'text-ivory/80' : 'text-charcoal/65' }} mb-6">{{ $package->tagline }}</p>

                        <div class="py-5 border-y {{ $isPopular ? 'border-ivory/20' : 'border-charcoal/10' }} mb-6">
                            <p class="text-[11px] uppercase tracking-widest {{ $isPopular ? 'text-ivory/70' : 'text-charcoal/50' }}">Mulai dari</p>
                            <p class="font-serif text-3xl sm:text-4xl font-semibold mt-1">
                                Rp {{ number_format($package->price_start ?? 0, 0, ',', '.') }}
                            </p>
                            @if(!empty($package->guest_capacity))
                                <p class="text-xs {{ $isPopular ? 'text-champagne' : 'text-sage' }} mt-1.5">
                                    Estimasi {{ $package->guest_capacity }}
                                </p>
                            @endif
                        </div>

                        <ul class="space-y-3 text-sm mb-8">
                            @foreach($features as $feature)
                                <li class="flex items-start gap-3">
                                    <svg class="w-4 h-4 mt-0.5 shrink-0 {{ $isPopular ? 'text-champagne' : 'text-sage' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    <span>{{ is_array($feature) ? ($feature['item'] ?? $feature['name'] ?? implode(' ', $feature)) : $feature }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <a href="#calendar"
                       @click="selectedPackage = {{ \Illuminate\Support\Js::from($package->name) }}"
                       class="w-full text-center py-3.5 rounded-full text-xs font-semibold uppercase tracking-[0.2em] transition {{ $isPopular ? 'bg-ivory text-charcoal hover:bg-champagne' : 'border border-charcoal text-charcoal hover:bg-charcoal hover:text-ivory' }}">
                        Pilih Paket
                    </a>
                </div>
            @empty
                <div class="col-span-3 text-center py-12 bg-white rounded-3xl border border-charcoal/10">
                    <p class="text-charcoal/60 text-sm">Belum ada paket layanan yang ditambahkan. Silakan input melalui CMS Admin.</p>
                </div>
            @endforelse
        </div>
    </section>

    <!-- PORTOFOLIO & GALERI FOTO KLIEN -->
    <section id="portfolio" class="py-24 lg:py-32 bg-white border-y border-charcoal/10">
        <div class="max-w-7xl mx-auto px-6 lg:px-10">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <p class="text-xs uppercase tracking-[0.25em] text-sage mb-3">Portofolio Klien</p>
                <h2 class="font-serif text-4xl sm:text-5xl font-normal">Kisah yang telah <span class="italic">kami rangkai</span></h2>
            </div>

            <!-- Filter Kategori -->
            @php
                $allPortfolios = collect($portfolios ?? []);
                $categories = $allPortfolios->pluck('category')->filter()->unique()->values();
            @endphp
            <div class="flex flex-wrap items-center justify-center gap-2.5 mb-14">
                <button @click="activeCategory = 'all'"
                        :class="activeCategory === 'all' ? 'bg-charcoal text-ivory border-charcoal' : 'bg-transparent text-charcoal/70 border-charcoal/20 hover:border-charcoal'"
                        class="px-5 py-2 rounded-full border text-xs uppercase tracking-widest transition">
                    Semua ({{ $allPortfolios->count() }})
                </button>
                @foreach($categories as $cat)
                    <button @click="activeCategory = {{ \Illuminate\Support\Js::from($cat) }}"
                            :class="activeCategory === {{ \Illuminate\Support\Js::from($cat) }} ? 'bg-charcoal text-ivory border-charcoal' : 'bg-transparent text-charcoal/70 border-charcoal/20 hover:border-charcoal'"
                            class="px-5 py-2 rounded-full border text-xs uppercase tracking-widest transition">
                        {{ $cat }} ({{ $allPortfolios->where('category', $cat)->count() }})
                    </button>
                @endforeach
            </div>

            <!-- Grid Galeri Foto -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($allPortfolios as $item)
                    @php
                        $coverUrl = $item->cover_image
                            ? (str_starts_with($item->cover_image, 'http') ? $item->cover_image : asset('storage/' . $item->cover_image))
                            : 'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=900&q=80';

                        $rawGallery = is_array($item->gallery_images) ? $item->gallery_images : (json_decode($item->gallery_images ?? '[]', true) ?: []);
                        $galleryUrls = collect($rawGallery)->map(function($img) {
                            return str_starts_with($img, 'http') ? $img : asset('storage/' . $img);
                        })->prepend($coverUrl)->unique()->values()->all();

                        $lightboxPayload = [
                            'couple' => $item->couple_name,
                            'venue' => $item->venue,
                            'category' => $item->category,
                            'date' => $item->event_date ? \Carbon\Carbon::parse($item->event_date)->translatedFormat('d F Y') : '',
                            'description' => $item->description,
                            'images' => $galleryUrls,
                        ];
                    @endphp
                    <div x-show="activeCategory === 'all' || activeCategory === {{ \Illuminate\Support\Js::from($item->category) }}"
                         x-transition
                         @click="openLightbox({{ \Illuminate\Support\Js::from($lightboxPayload) }})"
                         class="group relative aspect-[4/5] min-h-[420px] w-full overflow-hidden rounded-3xl bg-charcoal/10 cursor-pointer shadow-sm hover:shadow-xl transition duration-500">
                        <img src="{{ $coverUrl }}"
                             alt="{{ $item->couple_name }}"
                             class="w-full h-full object-cover object-center transition duration-700 group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-charcoal/85 via-charcoal/20 to-transparent p-7 flex flex-col justify-end text-ivory">
                            <span class="text-[11px] uppercase tracking-[0.2em] text-champagne mb-1.5">{{ $item->category }}</span>
                            <h3 class="font-serif text-3xl leading-tight">{{ $item->couple_name }}</h3>
                            <p class="text-xs text-ivory/75 mt-1">{{ $item->venue }}</p>
                            <div class="mt-4 pt-3 border-t border-ivory/15 flex items-center justify-between text-[11px] uppercase tracking-widest text-ivory/80">
                                <span>{{ count($galleryUrls) }} Foto Galeri</span>
                                <span class="group-hover:translate-x-1 transition">Lihat Detail &rarr;</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-16 bg-ivory rounded-3xl border border-charcoal/10">
                        <p class="text-charcoal/60 text-sm">Belum ada portofolio foto klien. Silakan tambahkan melalui CMS Admin.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- KALENDER KETERSEDIAAN JADWAL & SOFT-HOLD -->
    <section id="calendar" class="py-24 lg:py-32 max-w-7xl mx-auto px-6 lg:px-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            <!-- Panel Kiri: Keterangan & Form Kunci Tanggal -->
            <div class="lg:col-span-5 space-y-6">
                <p class="text-xs uppercase tracking-[0.25em] text-sage">Availability</p>
                <h2 class="font-serif text-4xl sm:text-5xl font-normal leading-tight">Cek tanggal <span class="italic">pernikahan</span></h2>
                <p class="text-sm text-charcoal/70 leading-relaxed">
                    Pilih tanggal pada kalender untuk memeriksa ketersediaan tim kami atau melakukan penguncian tanggal sementara (*soft-hold*).
                </p>

                <!-- Legenda Status -->
                <div class="flex flex-wrap gap-5 pt-2 text-xs">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-emerald-600"></span>
                        <span>Tersedia</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-amber-500"></span>
                        <span>1 Slot Tersisa</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-rose-500"></span>
                        <span>Penuh (Booked)</span>
                    </div>
                </div>

                <!-- Form Reservasi / Soft-Hold -->
                <form action="{{ url('/inquiries') }}" method="POST" class="bg-white p-7 rounded-3xl border border-charcoal/10 shadow-sm space-y-4">
                    @csrf
                    <h3 class="font-serif text-2xl">Kunci Tanggal (Soft-Hold)</h3>

                    <div>
                        <label class="block text-xs uppercase tracking-wider text-charcoal/60 mb-1.5">Tanggal Pilihan</label>
                        <input type="date" name="event_date" x-model="selectedDate" required
                               class="w-full rounded-xl border border-charcoal/20 px-4 py-2.5 text-sm focus:outline-none focus:border-sage">
                    </div>

                    <div>
                        <label class="block text-xs uppercase tracking-wider text-charcoal/60 mb-1.5">Nama Pasangan</label>
                        <input type="text" name="couple_name" placeholder="Contoh: Raka & Nadya" required
                               class="w-full rounded-xl border border-charcoal/20 px-4 py-2.5 text-sm focus:outline-none focus:border-sage">
                    </div>

                    <div>
                        <label class="block text-xs uppercase tracking-wider text-charcoal/60 mb-1.5">Nomor WhatsApp</label>
                        <input type="text" name="whatsapp" placeholder="0812xxxxxxxx" required
                               class="w-full rounded-xl border border-charcoal/20 px-4 py-2.5 text-sm focus:outline-none focus:border-sage">
                    </div>

                    <div>
                        <label class="block text-xs uppercase tracking-wider text-charcoal/60 mb-1.5">Paket Diminati</label>
                        <select name="package_name" x-model="selectedPackage"
                                class="w-full rounded-xl border border-charcoal/20 px-4 py-2.5 text-sm focus:outline-none focus:border-sage bg-white">
                            <option value="">-- Pilih Paket (Opsional) --</option>
                            @foreach($packages ?? [] as $pkg)
                                <option value="{{ $pkg->name }}">{{ $pkg->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit"
                            class="w-full py-3.5 rounded-full bg-charcoal text-ivory text-xs font-semibold uppercase tracking-[0.2em] hover:bg-sage transition">
                        Ajukan Kunci Tanggal
                    </button>
                </form>
            </div>

            <!-- Panel Kanan: Kalender Interaktif -->
            <div class="lg:col-span-7 bg-white p-6 sm:p-10 rounded-3xl border border-charcoal/10 shadow-sm">
                <div class="flex items-center justify-between mb-8">
                    <button type="button" @click="prevMonth()" class="w-10 h-10 rounded-full border border-charcoal/15 flex items-center justify-center hover:bg-ivory transition">&larr;</button>
                    <div class="text-center">
                        <h3 class="font-serif text-2xl sm:text-3xl" x-text="monthYearLabel"></h3>
                        <p class="text-[11px] uppercase tracking-widest text-charcoal/50 mt-0.5">Klik tanggal tersedia untuk memilih</p>
                    </div>
                    <button type="button" @click="nextMonth()" class="w-10 h-10 rounded-full border border-charcoal/15 flex items-center justify-center hover:bg-ivory transition">&rarr;</button>
                </div>

                <!-- Nama Hari -->
                <div class="grid grid-cols-7 text-center text-[11px] uppercase tracking-widest text-charcoal/50 mb-4">
                    <div>Min</div><div>Sen</div><div>Sel</div><div>Rab</div><div>Kam</div><div>Jum</div><div>Sab</div>
                </div>

                <!-- Grid Tanggal -->
                <div class="grid grid-cols-7 gap-2">
                    <template x-for="blank in blankDays" :key="'b'+blank">
                        <div class="aspect-square"></div>
                    </template>

                    <template x-for="day in daysInMonth" :key="day.dateStr">
                        <button type="button"
                                :disabled="day.status === 'booked'"
                                @click="selectedDate = day.dateStr"
                                :class="{
                                    'bg-rose-50 text-rose-400 border-rose-200 cursor-not-allowed line-through': day.status === 'booked',
                                    'bg-amber-50 text-amber-800 border-amber-300 hover:border-amber-500': day.status === 'limited',
                                    'bg-ivory/60 text-charcoal border-charcoal/10 hover:border-sage': day.status === 'available',
                                    'ring-2 ring-sage bg-sage text-white font-semibold': selectedDate === day.dateStr
                                }"
                                class="aspect-square rounded-2xl border flex flex-col items-center justify-center text-sm transition relative">
                            <span x-text="day.dayNumber"></span>
                            <span class="w-1.5 h-1.5 rounded-full mt-1"
                                  :class="{
                                      'bg-rose-500': day.status === 'booked',
                                      'bg-amber-500': day.status === 'limited',
                                      'bg-emerald-600': day.status === 'available'
                                  }"></span>
                        </button>
                    </template>
                </div>
            </div>
        </div>
    </section>

    <!-- ULASAN & SOCIAL PROOF KLIEN -->
    <section id="reviews" class="py-24 lg:py-32 bg-charcoal text-ivory">
        <div class="max-w-7xl mx-auto px-6 lg:px-10">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-16 gap-6">
                <div>
                    <p class="text-xs uppercase tracking-[0.25em] text-champagne mb-3">Cerita Mereka</p>
                    <h2 class="font-serif text-4xl sm:text-5xl font-normal">Langsung dari <span class="italic">pengantin kami</span></h2>
                </div>
                <p class="text-sm text-ivory/70 max-w-md leading-relaxed">
                    Kutipan asli dari Instagram Story, unggahan feed, dan ulasan terverifikasi pasangan yang telah mempercayakan hari bahagianya bersama kami.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($reviews ?? [] as $review)
                    <div class="bg-ivory text-charcoal rounded-3xl p-8 flex flex-col justify-between shadow-lg">
                        <div>
                            <div class="flex items-center justify-between mb-5">
                                <span class="px-3 py-1 rounded-full bg-sage/15 text-sage text-[11px] font-medium tracking-wider uppercase">
                                    {{ $review->platform ?? 'Instagram' }}
                                </span>
                                <span class="text-champagne text-sm tracking-widest">★★★★★</span>
                            </div>

                            @if(!empty($review->screenshot_image))
                                <div class="mb-5 rounded-2xl overflow-hidden border border-charcoal/10 aspect-video">
                                    <img src="{{ str_starts_with($review->screenshot_image, 'http') ? $review->screenshot_image : asset('storage/' . $review->screenshot_image) }}"
                                         alt="Review {{ $review->couple_name }}"
                                         class="w-full h-full object-cover">
                                </div>
                            @endif

                            <p class="font-serif text-xl sm:text-2xl leading-relaxed text-charcoal/90 italic mb-6">
                                "{{ $review->quote }}"
                            </p>
                        </div>

                        <div class="pt-5 border-t border-charcoal/10 flex items-center justify-between gap-4">
                            <div>
                                <p class="font-semibold text-sm">{{ $review->couple_name }}</p>
                                @if(!empty($review->package_name))
                                    <p class="text-xs text-charcoal/60">{{ $review->package_name }}</p>
                                @endif
                            </div>

                            @if(!empty($review->source_url))
                                <a href="{{ $review->source_url }}" target="_blank" rel="noopener noreferrer"
                                   class="text-xs font-medium text-sage hover:text-charcoal underline underline-offset-4 shrink-0">
                                    Lihat Sumber Asli &nearr;
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-12 bg-ivory/5 rounded-3xl border border-ivory/10">
                        <p class="text-ivory/60 text-sm">Belum ada ulasan klien yang ditampilkan. Tambahkan melalui CMS Admin.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="py-16 bg-ivory border-t border-charcoal/10 text-center">
        <div class="max-w-3xl mx-auto px-6">
            <p class="font-serif text-3xl mb-3">{{ config('app.name', 'Bacirita Wedding Organizer') }}</p>
            <p class="text-xs text-charcoal/60 uppercase tracking-[0.2em] mb-8">Curated Weddings &bull; Intimate &bull; Ballroom &bull; Destination</p>
            <p class="text-xs text-charcoal/50">&copy; {{ date('Y') }} {{ config('app.name', 'Bacirita Wedding Organizer') }}. All rights reserved.</p>
        </div>
    </footer>

    <!-- MODAL LIGHTBOX GALERI PORTOFOLIO -->
    <div x-show="lightboxOpen" x-cloak
         class="fixed inset-0 z-50 bg-charcoal/90 backdrop-blur-sm flex items-center justify-center p-4 sm:p-8"
         @keydown.escape.window="lightboxOpen = false">
        <div @click.away="lightboxOpen = false"
             class="bg-ivory text-charcoal rounded-3xl max-w-4xl w-full overflow-hidden shadow-2xl grid grid-cols-1 md:grid-cols-12 max-h-[90vh]">
            <!-- Area Foto -->
            <div class="md:col-span-7 bg-charcoal relative flex items-center justify-center min-h-[320px]">
                <img :src="activePortfolio.images[activeImageIdx]" class="w-full h-full max-h-[75vh] object-contain">
                <template x-if="activePortfolio.images.length > 1">
                    <div class="absolute inset-x-4 flex justify-between">
                        <button @click="activeImageIdx = (activeImageIdx - 1 + activePortfolio.images.length) % activePortfolio.images.length"
                                class="w-10 h-10 rounded-full bg-ivory/90 text-charcoal flex items-center justify-center shadow">&larr;</button>
                        <button @click="activeImageIdx = (activeImageIdx + 1) % activePortfolio.images.length"
                                class="w-10 h-10 rounded-full bg-ivory/90 text-charcoal flex items-center justify-center shadow">&rarr;</button>
                    </div>
                </template>
            </div>
            <!-- Area Detail Konsep -->
            <div class="md:col-span-5 p-7 sm:p-8 flex flex-col justify-between overflow-y-auto">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-xs uppercase tracking-widest text-sage" x-text="activePortfolio.category"></span>
                        <button @click="lightboxOpen = false" class="text-2xl leading-none text-charcoal/50 hover:text-charcoal">&times;</button>
                    </div>
                    <h3 class="font-serif text-3xl mb-1" x-text="activePortfolio.couple"></h3>
                    <p class="text-xs text-charcoal/60 mb-6" x-text="activePortfolio.venue + (activePortfolio.date ? ' • ' + activePortfolio.date : '')"></p>
                    <p class="text-sm text-charcoal/80 leading-relaxed" x-text="activePortfolio.description || 'Dokumentasi rangkaian acara pernikahan yang terkurasi dengan hangat dan penuh makna.'"></p>
                </div>
                <div class="pt-6 mt-6 border-t border-charcoal/10">
                    <a href="#calendar" @click="lightboxOpen = false"
                       class="block w-full text-center py-3 rounded-full bg-charcoal text-ivory text-xs uppercase tracking-widest hover:bg-sage transition">
                        Konsultasi Konsep Serupa
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- SCRIPT ALPINE.JS UNTUK KALENDER & LIGHTBOX -->
    @php
        $scheduleMap = ($schedules ?? collect())->mapWithKeys(function ($s) {
            return [\Carbon\Carbon::parse($s->event_date)->format('Y-m-d') => $s->status];
        });
    @endphp
    <script>
        function weddingApp() {
            const today = new Date();
            return {
                activeCategory: 'all',
                selectedDate: '',
                selectedPackage: '',
                lightboxOpen: false,
                activeImageIdx: 0,
                activePortfolio: { couple: '', venue: '', category: '', date: '', description: '', images: [] },
                currentMonth: today.getMonth(),
                currentYear: today.getFullYear(),
                schedulesData: {{ \Illuminate\Support\Js::from($scheduleMap) }},

                openLightbox(data) {
                    this.activePortfolio = data;
                    this.activeImageIdx = 0;
                    this.lightboxOpen = true;
                },

                get monthYearLabel() {
                    const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                    return `${months[this.currentMonth]} ${this.currentYear}`;
                },

                get blankDays() {
                    return new Date(this.currentYear, this.currentMonth, 1).getDay();
                },

                get daysInMonth() {
                    const totalDays = new Date(this.currentYear, this.currentMonth + 1, 0).getDate();
                    const days = [];
                    for (let d = 1; d <= totalDays; d++) {
                        const mm = String(this.currentMonth + 1).padStart(2, '0');
                        const dd = String(d).padStart(2, '0');
                        const dateStr = `${this.currentYear}-${mm}-${dd}`;
                        days.push({
                            dayNumber: d,
                            dateStr: dateStr,
                            status: this.schedulesData[dateStr] || 'available'
                        });
                    }
                    return days;
                },

                prevMonth() {
                    if (this.currentMonth === 0) {
                        this.currentMonth = 11;
                        this.currentYear--;
                    } else {
                        this.currentMonth--;
                    }
                },

                nextMonth() {
                    if (this.currentMonth === 11) {
                        this.currentMonth = 0;
                        this.currentYear++;
                    } else {
                        this.currentMonth++;
                    }
                }
            }
        }
    </script>
</body>
</html>