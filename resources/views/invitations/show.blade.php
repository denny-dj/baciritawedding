{{--
    Halaman Undangan Digital — Bacirita Wedding
    Route  : /u/{slug}?to=Nama+Tamu
    Stack  : Tailwind CSS CDN + Alpine.js CDN (tanpa @vite)
    Tema   : monochrome-editorial | classic-islamic | pure-ivory | sage-botanical | royal-gold
    Kustom : warna, font & section per undangan dari CMS (kolom JSON custom_settings)
--}}
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">

    <title>The Wedding of {{ $invitation->couple_names }}</title>
    <meta name="description" content="Undangan pernikahan {{ $invitation->couple_names }}{{ $akadDateText ? ' — ' . $akadDateText : '' }}">

    {{-- Pratinjau saat link dibagikan di WhatsApp --}}
    <meta property="og:type" content="website">
    <meta property="og:title" content="The Wedding of {{ $invitation->couple_names }}">
    <meta property="og:description" content="Kepada Yth. {{ $guestName }} — Kami mengundang Anda untuk hadir di hari bahagia kami{{ $akadDateText ? ', ' . $akadDateText : '' }}.">
    <meta property="og:url" content="{{ request()->fullUrl() }}">
    @if ($coverUrl)
        <meta property="og:image" content="{{ $coverUrl }}">
    @endif

    {{-- Favicon & ikon aplikasi: monogram BW --}}
    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('favicon-putih.png') }}" media="(prefers-color-scheme: dark)"><link rel="icon" type="image/png" sizes="96x96" href="{{ asset('favicon-tile.png') }}" media="(prefers-color-scheme: light)">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon-bw.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&{{ $fonts['google'] }}&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        paper: 'rgb(var(--c-bg) / <alpha-value>)',
                        surface: 'rgb(var(--c-surface) / <alpha-value>)',
                        ink: 'rgb(var(--c-ink) / <alpha-value>)',
                        muted: 'rgb(var(--c-muted) / <alpha-value>)',
                        accent: 'rgb(var(--c-accent) / <alpha-value>)',
                        'accent-ink': 'rgb(var(--c-accent-ink) / <alpha-value>)',
                        line: 'rgb(var(--c-line) / <alpha-value>)',
                        'cover-btn': 'rgb(var(--c-cover-btn) / <alpha-value>)',
                        'cover-btn-ink': 'rgb(var(--c-cover-btn-ink) / <alpha-value>)',
                        'cover-accent': 'rgb(var(--c-cover-accent) / <alpha-value>)',
                        hero: 'rgb(var(--c-hero) / <alpha-value>)',
                    },
                    fontFamily: {
                        display: ['var(--font-display)'],
                        sans: ['var(--font-sans)'],
                        arabic: ['Amiri', 'serif'],
                    },
                },
            },
        };
    </script>

    <style>
        /* ============ Palet tema (format "R G B") ============ */
        /* --c-hero = latar gelap sampul/hero (tetap gelap meski warna teks dikustomisasi) */
        .theme-classic-islamic {
            --c-bg: 247 244 236; --c-surface: 255 253 247; --c-ink: 20 54 44; --c-muted: 96 112 102;
            --c-accent: 176 141 72; --c-accent-ink: 255 255 255; --c-line: 226 218 198;
            --c-cover-btn: 196 160 88; --c-cover-btn-ink: 255 255 255; --c-cover-accent: 222 194 132;
            --c-hero: 20 54 44;
        }
        .theme-monochrome-editorial {
            --c-bg: 250 250 248; --c-surface: 255 255 255; --c-ink: 17 17 17; --c-muted: 115 115 115;
            --c-accent: 17 17 17; --c-accent-ink: 255 255 255; --c-line: 224 224 220;
            --c-cover-btn: 255 255 255; --c-cover-btn-ink: 17 17 17; --c-cover-accent: 255 255 255;
            --c-hero: 17 17 17;
        }
        .theme-pure-ivory {
            --c-bg: 251 248 241; --c-surface: 255 253 248; --c-ink: 58 52 46; --c-muted: 140 130 118;
            --c-accent: 160 138 108; --c-accent-ink: 255 255 255; --c-line: 232 224 210;
            --c-cover-btn: 251 248 241; --c-cover-btn-ink: 58 52 46; --c-cover-accent: 226 210 184;
            --c-hero: 58 52 46;
        }
        .theme-sage-botanical {
            --c-bg: 243 245 238; --c-surface: 250 251 247; --c-ink: 47 61 44; --c-muted: 110 124 106;
            --c-accent: 111 138 105; --c-accent-ink: 255 255 255; --c-line: 218 226 210;
            --c-cover-btn: 236 241 229; --c-cover-btn-ink: 47 61 44; --c-cover-accent: 196 214 186;
            --c-hero: 38 52 36;
        }
        .theme-royal-gold {
            --c-bg: 15 27 51; --c-surface: 22 37 68; --c-ink: 244 236 216; --c-muted: 176 170 152;
            --c-accent: 201 162 75; --c-accent-ink: 15 27 51; --c-line: 48 64 96;
            --c-cover-btn: 201 162 75; --c-cover-btn-ink: 15 27 51; --c-cover-accent: 226 196 122;
            --c-hero: 9 17 34;
        }

        [x-cloak] { display: none !important; }
        html { -webkit-tap-highlight-color: transparent; }
        body { font-family: var(--font-sans, 'Jost', ui-sans-serif, system-ui, sans-serif); }

        /* Monochrome: foto hitam-putih ala majalah */
        .theme-monochrome-editorial .photo { filter: grayscale(1) contrast(1.05); }
        .theme-monochrome-editorial .eyebrow { letter-spacing: .45em; }

        /* Classic Islamic: pola geometris bintang 8 yang sangat halus */
        .theme-classic-islamic .pattern {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='64' height='64' viewBox='0 0 64 64'%3E%3Cpath d='M32 8l6.6 10.4L50.6 15.4l-3 11.9L58 32l-10.4 6.6 3 11.9-11.9-3L32 58l-6.6-10.4-11.9 3 3-11.9L6 32l10.4-6.6-3-11.9 11.9 3z' fill='none' stroke='%23b08d48' stroke-opacity='.16'/%3E%3C/svg%3E");
        }
        /* Pure Ivory: tekstur kertas lembut */
        .theme-pure-ivory .pattern {
            background-image: radial-gradient(rgb(var(--c-accent) / .08) 1px, transparent 1px);
            background-size: 18px 18px;
        }
        /* Sage Botanical: siluet daun halus */
        .theme-sage-botanical .pattern {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='80' height='80' viewBox='0 0 80 80'%3E%3Cpath d='M20 60c0-18 12-30 30-34-4 18-14 30-30 34zm0 0l18-22' fill='none' stroke='%236f8a69' stroke-opacity='.18' stroke-linecap='round'/%3E%3C/svg%3E");
        }
        /* Royal Gold: pola belah ketupat emas */
        .theme-royal-gold .pattern {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='48' height='48' viewBox='0 0 48 48'%3E%3Cpath d='M24 4l20 20-20 20L4 24z' fill='none' stroke='%23c9a24b' stroke-opacity='.14'/%3E%3C/svg%3E");
        }
        .theme-royal-gold .section-title, .theme-royal-gold h1, .theme-royal-gold h2 { letter-spacing: .02em; }

        /* Preloader logo BW */
        #bw-preloader { transition: opacity .6s ease, visibility .6s ease; }
        #bw-preloader.is-hidden { opacity: 0; visibility: hidden; }
        @keyframes bwpulse { 0%,100% { transform: scale(.94); opacity: .75; } 50% { transform: scale(1); opacity: 1; } }
        #bw-preloader img { animation: bwpulse 1.6s ease-in-out infinite; }

        /* Animasi muncul saat discroll */
        .reveal { opacity: 0; transform: translateY(24px); transition: opacity .9s ease, transform .9s ease; }
        .reveal.is-visible { opacity: 1; transform: none; }

        @keyframes slowzoom { from { transform: scale(1.04); } to { transform: scale(1.14); } }
        .slowzoom { animation: slowzoom 22s ease-in-out infinite alternate; }

        @media (prefers-reduced-motion: reduce) {
            .reveal { opacity: 1; transform: none; transition: none; }
            .slowzoom { animation: none; }
            #bw-preloader img { animation: none; }
        }

        .no-scrollbar::-webkit-scrollbar { width: 4px; }
        .no-scrollbar::-webkit-scrollbar-thumb { background: rgb(var(--c-line)); border-radius: 9999px; }
    </style>

    <style type="text/tailwindcss">
        @layer components {
            .btn-primary { @apply inline-flex items-center justify-center gap-2 rounded-full bg-accent px-6 py-3 text-xs font-medium uppercase tracking-[0.18em] text-accent-ink shadow-sm transition hover:opacity-90 active:scale-[.98]; }
            .btn-outline { @apply inline-flex items-center justify-center gap-2 rounded-full border border-ink/25 px-6 py-3 text-xs font-medium uppercase tracking-[0.18em] text-ink transition hover:bg-ink hover:text-paper active:scale-[.98]; }
            .eyebrow { @apply text-[11px] font-medium uppercase tracking-[0.35em]; }
            .section-title { @apply font-display text-4xl leading-tight text-ink; }
            .field { @apply w-full rounded-2xl border border-line bg-paper px-4 py-3 text-sm text-ink placeholder:text-muted/70 focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20; }
        }
    </style>

    <noscript><style>.reveal { opacity: 1; transform: none; }</style></noscript>

    <script>
        window.__INVITATION__ = @json($config);

        document.addEventListener('alpine:init', () => {
            Alpine.data('invitation', () => ({
                cfg: window.__INVITATION__,
                opened: false,
                playing: false,
                resumeOnVisible: false,
                status: 'upcoming',
                countdown: { days: '00', hours: '00', minutes: '00', seconds: '00' },
                units: [
                    { key: 'days', label: 'Hari' },
                    { key: 'hours', label: 'Jam' },
                    { key: 'minutes', label: 'Menit' },
                    { key: 'seconds', label: 'Detik' },
                ],
                lightbox: { open: false, index: 0 },
                touchX: null,
                toast: { show: false, text: '' },
                toastTimer: null,
                wishes: [],
                wishesShown: 10,
                form: { guest_name: '', attendance: 'hadir', guest_count: 1, message: '', website: '', to: '' },
                errors: {},
                formMessage: '',
                submitting: false,
                submitted: false,

                init() {
                    this.wishes = Array.isArray(this.cfg.wishes) ? this.cfg.wishes : [];
                    this.form.guest_name = this.cfg.prefillName || '';
                    this.form.to = this.cfg.prefillName || '';

                    this.tick();
                    setInterval(() => this.tick(), 1000);

                    // Jeda musik saat tab disembunyikan, lanjutkan saat kembali.
                    document.addEventListener('visibilitychange', () => {
                        const audio = this.$refs.audio;
                        if (!audio) return;
                        if (document.hidden && this.playing) {
                            audio.pause();
                            this.resumeOnVisible = true;
                        } else if (!document.hidden && this.resumeOnVisible) {
                            this.resumeOnVisible = false;
                            this.playMusic();
                        }
                    });

                    if (this.cfg.skipCover) {
                        this.opened = true;
                        this.$nextTick(() => this.observeReveal());
                    }
                },

                // ---------- Sampul & musik ----------
                openInvitation() {
                    this.opened = true;
                    window.scrollTo({ top: 0 });
                    this.playMusic();
                    this.$nextTick(() => this.observeReveal());
                },
                playMusic() {
                    const audio = this.$refs.audio;
                    if (!audio) return;
                    audio.play().then(() => { this.playing = true; }).catch(() => { this.playing = false; });
                },
                toggleMusic() {
                    const audio = this.$refs.audio;
                    if (!audio) return;
                    if (audio.paused) {
                        this.playMusic();
                    } else {
                        audio.pause();
                        this.playing = false;
                    }
                },

                // ---------- Hitung mundur ----------
                tick() {
                    const start = Date.parse(this.cfg.countdownTarget || '');
                    const end = Date.parse(this.cfg.eventEnd || '');
                    const now = Date.now();

                    if (Number.isNaN(start)) { this.status = 'none'; return; }

                    if (now < start) {
                        let diff = Math.floor((start - now) / 1000);
                        const days = Math.floor(diff / 86400); diff -= days * 86400;
                        const hours = Math.floor(diff / 3600); diff -= hours * 3600;
                        const minutes = Math.floor(diff / 60);
                        const seconds = diff - minutes * 60;
                        const pad = (n) => String(n).padStart(2, '0');
                        this.countdown = { days: pad(days), hours: pad(hours), minutes: pad(minutes), seconds: pad(seconds) };
                        this.status = 'upcoming';
                    } else if (!Number.isNaN(end) && now < end) {
                        this.status = 'today';
                    } else {
                        this.status = 'done';
                    }
                },

                // ---------- Animasi muncul ----------
                observeReveal() {
                    const elements = document.querySelectorAll('.reveal:not(.is-visible)');
                    if (!('IntersectionObserver' in window)) {
                        elements.forEach((el) => el.classList.add('is-visible'));
                        return;
                    }
                    const observer = new IntersectionObserver((entries) => {
                        entries.forEach((entry) => {
                            if (entry.isIntersecting) {
                                entry.target.classList.add('is-visible');
                                observer.unobserve(entry.target);
                            }
                        });
                    }, { threshold: 0.12 });
                    elements.forEach((el) => observer.observe(el));
                },

                // ---------- Salin & notifikasi ----------
                copy(text, message) {
                    const done = () => this.notify(message || 'Berhasil disalin');
                    if (navigator.clipboard && window.isSecureContext) {
                        navigator.clipboard.writeText(text).then(done).catch(() => this.fallbackCopy(text, done));
                    } else {
                        this.fallbackCopy(text, done);
                    }
                },
                fallbackCopy(text, done) {
                    const area = document.createElement('textarea');
                    area.value = text;
                    area.setAttribute('readonly', '');
                    area.style.position = 'fixed';
                    area.style.opacity = '0';
                    document.body.appendChild(area);
                    area.select();
                    try { document.execCommand('copy'); done(); } catch (e) { this.notify('Gagal menyalin, silakan salin manual'); }
                    area.remove();
                },
                notify(text) {
                    this.toast = { show: true, text };
                    clearTimeout(this.toastTimer);
                    this.toastTimer = setTimeout(() => { this.toast.show = false; }, 2200);
                },

                // ---------- Lightbox galeri ----------
                openLightbox(index) { this.lightbox = { open: true, index }; },
                closeLightbox() { this.lightbox.open = false; },
                next() {
                    const total = this.cfg.gallery.length;
                    if (total) this.lightbox.index = (this.lightbox.index + 1) % total;
                },
                prev() {
                    const total = this.cfg.gallery.length;
                    if (total) this.lightbox.index = (this.lightbox.index - 1 + total) % total;
                },
                touchStart(event) { this.touchX = event.changedTouches[0].clientX; },
                touchEnd(event) {
                    if (this.touchX === null) return;
                    const dx = event.changedTouches[0].clientX - this.touchX;
                    if (Math.abs(dx) > 50) { dx < 0 ? this.next() : this.prev(); }
                    this.touchX = null;
                },

                // ---------- RSVP & ucapan ----------
                get visibleWishes() { return this.wishes.slice(0, this.wishesShown); },
                badgeClass(attendance) {
                    return {
                        hadir: 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
                        tidak_hadir: 'bg-rose-50 text-rose-700 ring-rose-600/20',
                        ragu: 'bg-amber-50 text-amber-700 ring-amber-600/20',
                    }[attendance] || 'bg-gray-50 text-gray-600 ring-gray-500/20';
                },
                async submitRsvp() {
                    if (this.submitting) return;
                    this.submitting = true;
                    this.errors = {};
                    this.formMessage = '';

                    try {
                        const response = await fetch(this.cfg.rsvpUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            },
                            body: JSON.stringify(this.form),
                        });
                        const data = await response.json().catch(() => ({}));

                        if (response.status === 422) {
                            this.errors = data.errors || {};
                            this.formMessage = 'Mohon periksa kembali isian Anda.';
                            return;
                        }
                        if (response.status === 419) {
                            this.formMessage = 'Sesi halaman telah berakhir. Silakan muat ulang halaman lalu kirim kembali.';
                            return;
                        }
                        if (response.status === 429) {
                            this.formMessage = 'Terlalu banyak percobaan. Silakan coba lagi dalam 1 menit.';
                            return;
                        }
                        if (!response.ok) throw new Error('Request failed');

                        if (data.rsvp) {
                            this.wishes.unshift(data.rsvp);
                            this.wishesShown += 1;
                        }
                        this.submitted = true;
                        this.form.message = '';
                        this.notify(data.message || 'Terima kasih atas konfirmasi dan doanya.');
                        this.$nextTick(() => {
                            const list = document.getElementById('ucapan');
                            if (list) list.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        });
                    } catch (error) {
                        this.formMessage = 'Gagal mengirim. Periksa koneksi internet Anda lalu coba lagi.';
                    } finally {
                        this.submitting = false;
                    }
                },
            }));
        });
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body
    x-data="invitation"
    class="theme-{{ $theme }} bg-paper text-ink font-sans antialiased selection:bg-accent/20"
    style="--font-display: {{ $fonts['display'] }}; --font-sans: {{ $fonts['sans'] }}; {{ $customCss }}"
    :class="{ 'overflow-hidden': !opened || lightbox.open }"
    @keydown.window.escape="closeLightbox()"
    @keydown.window.arrow-right="lightbox.open && next()"
    @keydown.window.arrow-left="lightbox.open && prev()"
>

{{-- ================================================================
     0. PRELOADER (logo BW) — hilang otomatis setelah halaman siap
================================================================ --}}
<div id="bw-preloader" class="fixed inset-0 z-[90] grid place-items-center bg-hero" role="status" aria-label="Memuat undangan">
    <div class="flex flex-col items-center gap-5">
        <img src="{{ asset('logo-bw.png') }}" alt="Bacirita Wedding" class="h-20 w-20 object-contain">
        <span class="h-px w-16 overflow-hidden bg-white/20"><span class="block h-full w-1/2 animate-pulse bg-white/70"></span></span>
    </div>
</div>
<script>
    (function () {
        var done = false;
        function hide() {
            if (done) return; done = true;
            var el = document.getElementById('bw-preloader');
            if (!el) return;
            el.classList.add('is-hidden');
            setTimeout(function () { el.remove(); }, 700);
        }
        window.addEventListener('load', function () { setTimeout(hide, 250); });
        setTimeout(hide, 3500); // pengaman bila ada aset lambat
    })();
</script>

{{-- ================================================================
     1. OPENING COVER (SAMPUL)
================================================================ --}}
<section
    x-show="!opened"
    x-transition:leave="transition duration-[1100ms] ease-in-out"
    x-transition:leave-start="translate-y-0 opacity-100"
    x-transition:leave-end="-translate-y-full opacity-0"
    class="fixed inset-0 z-50 flex items-center justify-center overflow-hidden bg-hero text-white"
    aria-label="Sampul undangan"
>
    @if ($coverUrl)
        <img src="{{ $coverUrl }}" alt="" class="photo slowzoom absolute inset-0 h-full w-full object-cover">
    @endif
    <div class="absolute inset-0 bg-gradient-to-b from-black/55 via-black/30 to-black/85"></div>

    <div class="relative z-10 flex h-full w-full max-w-md flex-col items-center justify-between px-8 pb-14 pt-16 text-center">
        <p class="eyebrow text-white/80">The Wedding of</p>

        <div>
            <h1 class="font-display text-5xl leading-[1.05] sm:text-6xl">
                {{ $invitation->groom_name }}
                <span class="my-2 block font-display text-3xl italic text-cover-accent">&amp;</span>
                {{ $invitation->bride_name }}
            </h1>
            @if ($akadDateShort)
                <p class="mt-6 text-xs tracking-[0.4em] text-white/80">{{ $akadDateShort }}</p>
            @endif
        </div>

        <div class="w-full">
            <p class="text-xs text-white/70">Kepada Yth. Bapak/Ibu/Saudara/i</p>
            <p class="mt-2 font-display text-2xl leading-snug">{{ $guestName }}</p>
            <p class="mx-auto mt-2 max-w-xs text-[11px] italic text-white/55">Mohon maaf apabila ada kesalahan penulisan nama dan gelar</p>

            <button
                type="button"
                @click="openInvitation()"
                class="mt-8 inline-flex items-center gap-2 rounded-full bg-cover-btn px-7 py-3.5 text-xs font-medium uppercase tracking-[0.2em] text-cover-btn-ink shadow-xl shadow-black/30 transition hover:opacity-90 active:scale-95"
            >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 9v.906a2.25 2.25 0 0 1-1.183 1.981l-6.478 3.488M2.25 9v.906a2.25 2.25 0 0 0 1.183 1.981l6.478 3.488m8.839 2.51-4.66-2.51m0 0-1.023-.55a2.25 2.25 0 0 0-2.134 0l-1.022.55m0 0-4.661 2.51m16.5 1.615a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V8.844a2.25 2.25 0 0 1 1.183-1.981l7.5-4.039a2.25 2.25 0 0 1 2.134 0l7.5 4.039a2.25 2.25 0 0 1 1.183 1.98V19.5Z" />
                </svg>
                Buka Undangan
            </button>
        </div>
    </div>
</section>

{{-- ================================================================
     LAYOUT: panel foto (desktop) + kolom undangan (mobile-first)
================================================================ --}}
<div class="lg:grid lg:grid-cols-[minmax(0,1fr)_480px]">

    {{-- Panel kiri khusus desktop --}}
    <aside class="relative hidden overflow-hidden bg-hero text-white lg:sticky lg:top-0 lg:block lg:h-screen">
        @if ($coverUrl)
            <img src="{{ $coverUrl }}" alt="" class="photo absolute inset-0 h-full w-full object-cover">
        @endif
        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-black/30"></div>
        <div class="absolute inset-x-0 bottom-0 p-14">
            <p class="eyebrow text-white/70">The Wedding of</p>
            <h2 class="mt-4 font-display text-6xl leading-tight xl:text-7xl">
                {{ $invitation->groom_name }} <span class="italic text-cover-accent">&amp;</span> {{ $invitation->bride_name }}
            </h2>
            @if ($akadDateText)
                <p class="mt-5 text-sm tracking-[0.3em] text-white/75">{{ strtoupper($akadDateText) }}</p>
            @endif
        </div>
    </aside>

    <main class="relative mx-auto w-full max-w-[480px] overflow-hidden bg-paper lg:max-w-none lg:shadow-2xl">

        {{-- ============================================================
             2. HERO
        ============================================================ --}}
        <section class="relative flex min-h-[100svh] items-end overflow-hidden bg-hero text-white">
            @if ($coverUrl)
                <img src="{{ $coverUrl }}" alt="Foto {{ $invitation->couple_names }}" class="photo absolute inset-0 h-full w-full object-cover">
            @endif
            <div class="absolute inset-0 bg-gradient-to-b from-black/20 via-black/25 to-black/85"></div>

            <div class="relative z-10 w-full px-8 pb-20 text-center">
                <p class="eyebrow text-white/75">Walimatul 'Ursy</p>
                <h2 class="mt-4 font-display text-5xl leading-tight">
                    {{ $invitation->groom_name }} <span class="italic text-cover-accent">&amp;</span> {{ $invitation->bride_name }}
                </h2>
                @if ($akadDateText)
                    <p class="mt-4 text-sm tracking-[0.2em] text-white/80">{{ $akadDateText }}</p>
                @endif
                <a href="#salam" class="mx-auto mt-10 flex h-10 w-6 items-start justify-center rounded-full border border-white/50 p-1.5" aria-label="Gulir ke bawah">
                    <span class="h-2 w-1 animate-bounce rounded-full bg-white/80"></span>
                </a>
            </div>
        </section>

        {{-- ============================================================
             3. SALAM PEMBUKA
        ============================================================ --}}
        <section id="salam" class="pattern px-8 pb-10 pt-20 text-center">
            <p class="reveal font-arabic text-3xl leading-loose text-accent" dir="rtl" lang="ar">بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْمِ</p>
            <p class="reveal mt-6 font-display text-xl italic">Assalamu'alaikum Warahmatullahi Wabarakatuh</p>
            <p class="reveal mx-auto mt-5 max-w-sm text-sm leading-relaxed text-muted">
                Dengan memohon rahmat dan ridho Allah Subhanahu wa Ta'ala, kami bermaksud menyelenggarakan pernikahan putra-putri kami:
            </p>
        </section>

        {{-- ============================================================
             4. PROFIL MEMPELAI
        ============================================================ --}}
        @php
            $couple = [
                [
                    'role' => 'Mempelai Pria',
                    'nick' => $invitation->groom_name,
                    'full' => $invitation->groom_full_name,
                    'parents' => $invitation->groom_parents,
                    'photo' => $invitation->groom_photo_url,
                ],
                [
                    'role' => 'Mempelai Wanita',
                    'nick' => $invitation->bride_name,
                    'full' => $invitation->bride_full_name,
                    'parents' => $invitation->bride_parents,
                    'photo' => $invitation->bride_photo_url,
                ],
            ];
        @endphp

        <section class="px-8 pb-20 text-center">
            @foreach ($couple as $index => $person)
                <div class="reveal">
                    <div class="mx-auto h-72 w-56 rounded-t-full border border-accent/40 p-2">
                        <div class="flex h-full w-full items-center justify-center overflow-hidden rounded-t-full bg-line/60">
                            @if ($person['photo'])
                                <img src="{{ $person['photo'] }}" alt="{{ $person['role'] }} {{ $person['nick'] }}" loading="lazy" class="photo h-full w-full object-cover">
                            @else
                                <span class="font-display text-7xl italic text-accent/70">{{ mb_substr($person['nick'], 0, 1) }}</span>
                            @endif
                        </div>
                    </div>
                    <p class="eyebrow mt-7 text-accent">{{ $person['role'] }}</p>
                    <h3 class="mt-3 font-display text-4xl">{{ $person['nick'] }}</h3>
                    @if ($person['full'])
                        <p class="mt-2 text-base tracking-wide">{{ $person['full'] }}</p>
                    @endif
                    @if ($person['parents'])
                        <p class="mx-auto mt-3 max-w-xs whitespace-pre-line text-sm leading-relaxed text-muted">{{ $person['parents'] }}</p>
                    @endif
                </div>

                @if ($index === 0)
                    <div class="reveal my-12 flex items-center justify-center gap-4 text-accent">
                        <span class="h-px w-16 bg-accent/40"></span>
                        <span class="font-display text-5xl italic">&amp;</span>
                        <span class="h-px w-16 bg-accent/40"></span>
                    </div>
                @endif
            @endforeach
        </section>

        {{-- ============================================================
             5. KUTIPAN DOA
        ============================================================ --}}
        @if ($invitation->quote_text && $show['quote'])
            <section class="px-6 pb-20">
                <figure class="reveal relative rounded-[2rem] border border-line bg-surface px-7 pb-10 pt-12 text-center shadow-sm">
                    <svg class="absolute left-1/2 top-0 h-8 w-8 -translate-x-1/2 -translate-y-1/2 rounded-full bg-paper p-1.5 text-accent" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M12 2l2.4 4.2L19 5l-1.2 4.6L22 12l-4.2 2.4L19 19l-4.6-1.2L12 22l-2.4-4.2L5 19l1.2-4.6L2 12l4.2-2.4L5 5l4.6 1.2z"/>
                    </svg>
                    <blockquote class="font-display text-lg italic leading-relaxed text-ink/90">“{{ $invitation->quote_text }}”</blockquote>
                    @if ($invitation->quote_title)
                        <figcaption class="eyebrow mt-6 text-accent">{{ $invitation->quote_title }}</figcaption>
                    @endif
                </figure>
            </section>
        @endif

        {{-- ============================================================
             6. COUNTDOWN
        ============================================================ --}}
        @if ($config['countdownTarget'] && $show['countdown'])
            <section id="countdown" class="bg-ink px-8 py-20 text-center text-paper">
                <p class="eyebrow text-paper/60">Menuju Hari Bahagia</p>
                <h2 class="mt-4 font-display text-4xl">Save the Date</h2>
                @if ($akadDateText)
                    <p class="mt-3 text-sm text-paper/70">{{ $akadDateText }}</p>
                @endif

                <div x-show="status === 'upcoming'" class="mt-10 grid grid-cols-4 gap-3">
                    <template x-for="unit in units" :key="unit.key">
                        <div class="rounded-2xl border border-paper/15 bg-paper/5 py-4">
                            <span class="block font-display text-3xl tabular-nums" x-text="countdown[unit.key]">00</span>
                            <span class="mt-1 block text-[10px] uppercase tracking-[0.2em] text-paper/60" x-text="unit.label"></span>
                        </div>
                    </template>
                </div>
                <p x-show="status === 'today'" x-cloak class="mt-10 font-display text-2xl italic">Alhamdulillah, hari bahagia telah tiba.</p>
                <p x-show="status === 'done'" x-cloak class="mx-auto mt-10 max-w-xs font-display text-xl italic leading-relaxed">Alhamdulillah, acara telah terlaksana. Terima kasih atas doa restunya.</p>

                @if ($events->first() && $events->first()['calendar_url'])
                    <a href="{{ $events->first()['calendar_url'] }}" target="_blank" rel="noopener"
                       class="mt-10 inline-flex items-center gap-2 rounded-full border border-paper/30 px-6 py-3 text-xs uppercase tracking-[0.18em] transition hover:bg-paper hover:text-ink">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
                        Simpan ke Google Calendar
                    </a>
                @endif
            </section>
        @endif

        {{-- ============================================================
             7. DETAIL AKAD & RESEPSI
        ============================================================ --}}
        <section id="acara" class="pattern px-6 py-20">
            <div class="text-center">
                <p class="eyebrow text-accent">Rangkaian Acara</p>
                <h2 class="section-title mt-3">Waktu &amp; Tempat</h2>
            </div>

            @foreach ($events as $event)
                <article class="reveal mt-10 rounded-[2rem] border border-line bg-surface px-7 py-10 text-center shadow-sm">
                    <p class="eyebrow text-accent">{{ $event['label'] }}</p>
                    <p class="mt-4 font-display text-3xl">{{ $event['day'] }}</p>
                    <p class="mt-1 text-base">{{ $event['date'] }}</p>

                    <div class="mx-auto my-6 h-px w-20 bg-accent/40"></div>

                    <p class="flex items-center justify-center gap-2 text-sm">
                        <svg class="h-4 w-4 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                        {{ $event['time'] }}
                    </p>
                    @if ($event['venue'])
                        <p class="mt-5 font-medium">{{ $event['venue'] }}</p>
                    @endif
                    @if ($event['address'])
                        <p class="mx-auto mt-1 max-w-xs whitespace-pre-line text-sm leading-relaxed text-muted">{{ $event['address'] }}</p>
                    @endif

                    <div class="mt-8 flex flex-col items-center gap-3">
                        @if ($event['maps_url'])
                            <a href="{{ $event['maps_url'] }}" target="_blank" rel="noopener" class="btn-primary w-full max-w-[260px]">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" /></svg>
                                Buka Google Maps
                            </a>
                        @endif
                        @if ($event['calendar_url'])
                            <a href="{{ $event['calendar_url'] }}" target="_blank" rel="noopener" class="btn-outline w-full max-w-[260px]">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                                Simpan ke Google Calendar
                            </a>
                        @endif
                    </div>
                </article>
            @endforeach
        </section>

        {{-- ============================================================
             8. GALERI + LIGHTBOX
        ============================================================ --}}
        @if (count($gallery) && $show['gallery'])
            <section id="galeri" class="px-4 py-20">
                <div class="text-center">
                    <p class="eyebrow text-accent">Our Moments</p>
                    <h2 class="section-title mt-3">Galeri</h2>
                </div>

                <div class="mt-10 columns-2 gap-3">
                    @foreach ($gallery as $i => $url)
                        <button
                            type="button"
                            @click="openLightbox({{ $i }})"
                            class="reveal group mb-3 block w-full break-inside-avoid overflow-hidden rounded-2xl bg-line/50"
                            aria-label="Lihat foto {{ $i + 1 }}"
                        >
                            <img src="{{ $url }}" alt="Foto prewedding {{ $i + 1 }}" loading="lazy" decoding="async"
                                 class="photo w-full object-cover transition duration-700 group-hover:scale-105">
                        </button>
                    @endforeach
                </div>
            </section>

            <div
                x-show="lightbox.open"
                x-cloak
                x-transition.opacity.duration.300ms
                class="fixed inset-0 z-[60] flex items-center justify-center bg-black/95"
                @click.self="closeLightbox()"
                @touchstart.passive="touchStart($event)"
                @touchend="touchEnd($event)"
                role="dialog"
                aria-modal="true"
                aria-label="Galeri foto"
            >
                <img :src="cfg.gallery[lightbox.index]" alt="" class="max-h-[85vh] max-w-[92vw] select-none rounded-lg object-contain">

                <button type="button" @click="closeLightbox()" class="absolute right-4 top-4 grid h-11 w-11 place-items-center rounded-full bg-white/10 text-white hover:bg-white/20" aria-label="Tutup">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                </button>
                <button type="button" @click="prev()" class="absolute left-3 top-1/2 grid h-11 w-11 -translate-y-1/2 place-items-center rounded-full bg-white/10 text-white hover:bg-white/20" aria-label="Sebelumnya">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" /></svg>
                </button>
                <button type="button" @click="next()" class="absolute right-3 top-1/2 grid h-11 w-11 -translate-y-1/2 place-items-center rounded-full bg-white/10 text-white hover:bg-white/20" aria-label="Berikutnya">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                </button>
                <p class="absolute bottom-6 left-1/2 -translate-x-1/2 text-xs tracking-[0.3em] text-white/70" x-text="(lightbox.index + 1) + ' / ' + cfg.gallery.length"></p>
            </div>
        @endif

        {{-- ============================================================
             9. AMPLOP DIGITAL
        ============================================================ --}}
        @if ($banks->isNotEmpty() && $show['gift'])
            <section id="hadiah" class="bg-surface px-6 py-20 text-center">
                <p class="eyebrow text-accent">Wedding Gift</p>
                <h2 class="section-title mt-3">Amplop Digital</h2>
                <p class="mx-auto mt-4 max-w-sm text-sm leading-relaxed text-muted">
                    Doa restu Anda merupakan karunia yang sangat berarti bagi kami. Namun jika memberi adalah ungkapan tanda kasih Anda, Anda dapat memberi kado secara cashless.
                </p>

                <div class="mt-10 space-y-5">
                    @foreach ($banks as $bank)
                        @php $copyNumber = preg_replace('/[\s\-.]/', '', (string) $bank['account_number']); @endphp
                        <div class="reveal relative mx-auto max-w-sm overflow-hidden rounded-3xl bg-ink p-7 text-left text-paper shadow-xl">
                            <div class="pointer-events-none absolute -right-10 -top-10 h-40 w-40 rounded-full border border-paper/10"></div>
                            <div class="pointer-events-none absolute -right-4 -top-16 h-40 w-40 rounded-full border border-paper/10"></div>

                            <div class="flex items-start justify-between">
                                <p class="text-sm font-semibold uppercase tracking-[0.25em]">{{ $bank['bank_name'] ?? 'Rekening' }}</p>
                                <svg class="h-8 w-10 text-paper/40" viewBox="0 0 40 32" fill="none" stroke="currentColor" aria-hidden="true"><rect x="1" y="1" width="38" height="30" rx="5"/><path d="M1 11h12M27 11h12M1 21h12M27 21h12M13 1v30M27 1v30"/></svg>
                            </div>
                            <p class="mt-8 font-display text-2xl tracking-wider tabular-nums">{{ $bank['account_number'] }}</p>
                            @if (! empty($bank['account_holder']))
                                <p class="mt-1 text-sm text-paper/75">a.n. {{ $bank['account_holder'] }}</p>
                            @endif

                            <button
                                type="button"
                                @click="copy(@js($copyNumber), 'Nomor rekening berhasil disalin')"
                                class="mt-6 inline-flex items-center gap-2 rounded-full border border-paper/30 px-5 py-2.5 text-[11px] uppercase tracking-[0.18em] transition hover:bg-paper hover:text-ink active:scale-95"
                            >
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 0 1-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 0 1 1.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 0 0-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 0 1-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 0 0-3.375-3.375h-1.5a1.125 1.125 0 0 1-1.125-1.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H9.75" /></svg>
                                Salin Nomor Rekening
                            </button>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- ============================================================
             10. RSVP & DOA RESTU
        ============================================================ --}}
        @if ($show['rsvp'])
        <section id="rsvp" class="px-6 py-20">
            <div class="text-center">
                <p class="eyebrow text-accent">RSVP</p>
                <h2 class="section-title mt-3">Konfirmasi Kehadiran</h2>
                <p class="mx-auto mt-4 max-w-sm text-sm leading-relaxed text-muted">Mohon konfirmasi kehadiran Anda sekaligus titipkan doa terbaik untuk kedua mempelai.</p>
            </div>

            @if (session('rsvp_success'))
                <div class="mt-8 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-800">{{ session('rsvp_success') }}</div>
            @endif

            <form
                method="POST"
                action="{{ route('invitations.rsvp', ['slug' => $invitation->slug]) }}"
                @submit.prevent="submitRsvp()"
                class="reveal mt-10 space-y-5 rounded-[2rem] border border-line bg-surface p-6 shadow-sm"
                novalidate
            >
                @csrf
                <input type="hidden" name="to" value="{{ $config['prefillName'] }}">

                {{-- Honeypot anti-spam (jangan diisi) --}}
                <div class="hidden" aria-hidden="true">
                    <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off" x-model="form.website"></label>
                </div>

                <div>
                    <label for="guest_name" class="mb-2 block text-xs font-medium uppercase tracking-[0.18em] text-muted">Nama</label>
                    <input id="guest_name" name="guest_name" type="text" maxlength="100" required
                           value="{{ old('guest_name', $config['prefillName']) }}"
                           x-model="form.guest_name" placeholder="Nama Anda" class="field">
                    <p class="mt-1.5 text-xs text-rose-600" x-show="errors.guest_name" x-text="errors.guest_name && errors.guest_name[0]" x-cloak></p>
                    @error('guest_name') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <fieldset>
                    <legend class="mb-2 block text-xs font-medium uppercase tracking-[0.18em] text-muted">Kehadiran</legend>
                    <div class="grid grid-cols-3 gap-2">
                        @foreach (\App\Models\InvitationRsvp::ATTENDANCE as $value => $label)
                            <label class="cursor-pointer">
                                <input type="radio" name="attendance" value="{{ $value }}" x-model="form.attendance" class="peer sr-only" @checked(old('attendance', 'hadir') === $value)>
                                <span class="block rounded-2xl border border-line bg-paper px-2 py-3 text-center text-xs font-medium transition peer-checked:border-accent peer-checked:bg-accent peer-checked:text-accent-ink peer-focus-visible:ring-2 peer-focus-visible:ring-accent/30">
                                    {{ $label }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                    <p class="mt-1.5 text-xs text-rose-600" x-show="errors.attendance" x-text="errors.attendance && errors.attendance[0]" x-cloak></p>
                </fieldset>

                <div x-show="form.attendance !== 'tidak_hadir'" x-transition>
                    <label for="guest_count" class="mb-2 block text-xs font-medium uppercase tracking-[0.18em] text-muted">Jumlah Tamu</label>
                    <select id="guest_count" name="guest_count" x-model.number="form.guest_count" class="field">
                        @for ($i = 1; $i <= 5; $i++)
                            <option value="{{ $i }}">{{ $i }} orang</option>
                        @endfor
                    </select>
                    <p class="mt-1.5 text-xs text-rose-600" x-show="errors.guest_count" x-text="errors.guest_count && errors.guest_count[0]" x-cloak></p>
                </div>

                <div>
                    <label for="message" class="mb-2 block text-xs font-medium uppercase tracking-[0.18em] text-muted">Ucapan &amp; Doa</label>
                    <textarea id="message" name="message" rows="4" maxlength="1000" x-model="form.message"
                              placeholder="Barakallahu lakuma wa baraka 'alaikuma wa jama'a bainakuma fii khair..." class="field resize-none">{{ old('message') }}</textarea>
                    <p class="mt-1.5 text-xs text-rose-600" x-show="errors.message" x-text="errors.message && errors.message[0]" x-cloak></p>
                </div>

                <p class="text-xs text-rose-600" x-show="formMessage" x-text="formMessage" x-cloak></p>

                <button type="submit" class="btn-primary w-full py-4 disabled:cursor-wait disabled:opacity-60" :disabled="submitting">
                    <svg x-show="submitting" x-cloak class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-opacity=".25" stroke-width="3"/><path d="M22 12a10 10 0 0 0-10-10" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                    <span x-text="submitting ? 'Mengirim...' : (submitted ? 'Kirim Ucapan Lagi' : 'Kirim Konfirmasi')">Kirim Konfirmasi</span>
                </button>
            </form>

            {{-- Daftar ucapan --}}
            <div id="ucapan" class="mt-14 scroll-mt-6">
                <div class="flex items-end justify-between border-b border-line pb-4">
                    <h3 class="font-display text-2xl">Doa &amp; Ucapan</h3>
                    <span class="text-xs text-muted" x-text="wishes.length + ' ucapan'"></span>
                </div>

                <div class="no-scrollbar mt-5 max-h-[34rem] space-y-3 overflow-y-auto pr-1">
                    <template x-for="wish in visibleWishes" :key="wish.id">
                        <article class="rounded-2xl border border-line bg-surface p-5">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex min-w-0 items-center gap-3">
                                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-accent/15 font-display text-lg text-accent" x-text="wish.initial"></span>
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-medium" x-text="wish.name"></p>
                                        <p class="text-[11px] text-muted" x-text="wish.time"></p>
                                    </div>
                                </div>
                                <span class="shrink-0 rounded-full px-2.5 py-1 text-[10px] font-medium ring-1 ring-inset" :class="badgeClass(wish.attendance)" x-text="wish.attendance_label"></span>
                            </div>
                            <p x-show="wish.message" class="mt-3 whitespace-pre-line break-words text-sm leading-relaxed text-ink/80" x-text="wish.message"></p>
                        </article>
                    </template>

                    <p x-show="!wishes.length" class="rounded-2xl border border-dashed border-line px-5 py-10 text-center text-sm text-muted">
                        Jadilah yang pertama mengirimkan doa &amp; ucapan.
                    </p>
                </div>

                <div class="mt-5 text-center" x-show="wishes.length > wishesShown" x-cloak>
                    <button type="button" @click="wishesShown += 10" class="btn-outline">Tampilkan Lebih Banyak</button>
                </div>
            </div>
        </section>
        @endif

        {{-- ============================================================
             11. PENUTUP
        ============================================================ --}}
        <section class="pattern px-8 py-20 text-center">
            <p class="reveal mx-auto max-w-sm text-sm leading-relaxed text-muted">
                Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu kepada kedua mempelai.
            </p>
            <p class="reveal mt-6 font-display text-xl italic">Wassalamu'alaikum Warahmatullahi Wabarakatuh</p>
            <p class="eyebrow reveal mt-12 text-muted">Kami yang berbahagia</p>
            <p class="reveal mt-4 font-display text-4xl">{{ $invitation->groom_name }} <span class="italic text-accent">&amp;</span> {{ $invitation->bride_name }}</p>
        </section>

        {{-- ============================================================
             12. FOOTER BRANDING
        ============================================================ --}}
        <footer class="border-t border-line px-6 pb-24 pt-10 text-center">
            <a href="{{ url('/') }}" class="group inline-flex flex-col items-center gap-3" aria-label="Bacirita Wedding">
                <span class="text-[10px] uppercase tracking-[0.3em] text-muted transition group-hover:text-accent">Digital Invitation by</span>
                <span class="inline-flex items-center rounded-full bg-white px-5 py-2.5 shadow-sm ring-1 ring-black/5 transition group-hover:shadow-md">
                    <img src="{{ asset('logo.png') }}" alt="Bacirita Wedding" class="h-8 w-auto object-contain" loading="lazy">
                </span>
            </a>
        </footer>
    </main>
</div>

{{-- Tombol musik --}}
@if ($audioUrl)
    <audio x-ref="audio" src="{{ $audioUrl }}" loop preload="none"></audio>
    <button
        type="button"
        x-show="opened"
        x-cloak
        x-transition
        @click="toggleMusic()"
        class="fixed bottom-5 right-5 z-40 grid h-12 w-12 place-items-center rounded-full bg-ink text-paper shadow-lg shadow-black/20 ring-1 ring-paper/20"
        :aria-label="playing ? 'Jeda musik' : 'Putar musik'"
    >
        <svg x-show="playing" class="h-5 w-5 animate-spin [animation-duration:4s]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
            <circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="2.5"/><path d="M12 3a9 9 0 0 1 9 9" stroke-linecap="round"/>
        </svg>
        <svg x-show="!playing" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M8 5.14v13.72a1 1 0 0 0 1.5.86l11-6.86a1 1 0 0 0 0-1.72l-11-6.86A1 1 0 0 0 8 5.14z"/>
        </svg>
    </button>
@endif

{{-- Notifikasi kecil (toast) --}}
<div x-show="toast.show" x-cloak x-transition class="pointer-events-none fixed inset-x-0 bottom-24 z-[70] flex justify-center px-4" role="status" aria-live="polite">
    <div class="rounded-full bg-ink px-5 py-2.5 text-sm text-paper shadow-lg" x-text="toast.text"></div>
</div>

</body>
</html>
