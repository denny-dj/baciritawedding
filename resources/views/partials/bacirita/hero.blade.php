{{--
    Bacirita Wedding — HERO DINAMIS (Fitur 7)
    Ganti hero lama di welcome.blade.php dengan:

        @include('partials.bacirita.hero')

    - Slide dikelola di /admin → Konten Website → Hero / Slideshow (foto klien atau video).
    - Foto: berganti otomatis dengan crossfade + efek zoom halus.  Video: autoplay tanpa suara.
    - Tombol utama per slide (Konsultasi WA / Booking / link khusus) + tombol "Booking Tanggal" (#kalender).
    - Jika belum ada slide di CMS: tampil latar hitam dengan teks bawaan (config/bacirita.php).
--}}
@php
    $bwSlides = \App\Support\Bacirita::heroSlides();
    $bwHeroDefault = [
        'id' => 0, 'type' => 'none', 'image' => null, 'video' => null,
        'eyebrow' => config('bacirita.hero.eyebrow'),
        'title' => config('bacirita.hero.title'),
        'subtitle' => config('bacirita.hero.subtitle'),
        'cta_label' => 'Konsultasi Gratis',
        'cta_href' => \App\Support\Bacirita::consultUrl(),
        'cta_external' => true,
    ];
    if (empty($bwSlides)) {
        $bwSlides = [$bwHeroDefault];
    }
    $bwSlideCount = count($bwSlides);
@endphp

<section
    id="beranda"
    x-data="bwHero({ count: {{ $bwSlideCount }}, interval: {{ (int) config('bacirita.hero.interval_ms', 6500) }} })"
    class="bw-sans relative flex min-h-[640px] h-[100svh] items-end overflow-hidden bg-neutral-950 text-white"
    aria-roledescription="carousel"
    aria-label="Sorotan Bacirita Wedding"
    @touchstart.passive="touchX = $event.changedTouches[0].clientX"
    @touchend="swipe($event.changedTouches[0].clientX)"
>
    {{-- Lapisan media --}}
    @foreach ($bwSlides as $i => $slide)
        <div class="absolute inset-0 transition-opacity duration-[1200ms] ease-in-out"
             :class="active === {{ $i }} ? 'opacity-100 z-[1]' : 'opacity-0 z-0'"
             @if ($i > 0) style="opacity:0" @endif
             aria-hidden="true">
            @if ($slide['type'] === 'video')
                <video x-ref="video{{ $i }}" class="h-full w-full object-cover" muted playsinline preload="{{ $i === 0 ? 'auto' : 'metadata' }}"
                       @if ($bwSlideCount === 1) loop autoplay @endif
                       @if ($slide['image']) poster="{{ $slide['image'] }}" @endif
                       @ended="next()">
                    <source src="{{ $slide['video'] }}" type="{{ str_ends_with(strtolower(strtok($slide['video'], '?')), '.webm') ? 'video/webm' : 'video/mp4' }}">
                </video>
            @elseif ($slide['image'])
                <img src="{{ $slide['image'] }}" alt="" class="h-full w-full object-cover"
                     :class="active === {{ $i }} && 'bw-kenburns'"
                     @if ($i > 0) loading="lazy" @endif decoding="async">
            @else
                <div class="h-full w-full bg-[radial-gradient(120%_90%_at_50%_0%,#2a2a2a_0%,#0b0b0b_70%)]"></div>
            @endif
        </div>
    @endforeach

    <div class="pointer-events-none absolute inset-0 z-[2] bg-gradient-to-b from-black/45 via-black/20 to-black/80"></div>

    {{-- Teks per slide --}}
    <div class="relative z-[3] mx-auto w-full max-w-7xl px-6 pb-24 sm:pb-28 lg:px-8">
        <div class="relative min-h-[300px] sm:min-h-[280px]">
            @foreach ($bwSlides as $i => $slide)
                <div class="absolute inset-x-0 bottom-0 max-w-3xl transition duration-700 ease-out"
                     :class="active === {{ $i }} ? 'opacity-100 translate-y-0' : 'pointer-events-none opacity-0 translate-y-4'"
                     @if ($i > 0) style="opacity:0" @endif>
                    @if ($slide['eyebrow'])
                        <p class="bw-eyebrow text-white/75">{{ $slide['eyebrow'] }}</p>
                    @endif
                    @php($bwTag = $i === 0 ? 'h1' : 'h2')
                    <{{ $bwTag }} class="bw-serif mt-5 text-[clamp(40px,7vw,88px)] leading-[1.02] tracking-[-0.01em]">{{ $slide['title'] }}</{{ $bwTag }}>
                    @if ($slide['subtitle'])
                        <p class="mt-5 max-w-xl text-[15px] font-light leading-relaxed text-white/80 sm:text-base">{{ $slide['subtitle'] }}</p>
                    @endif
                    <div class="mt-9 flex flex-wrap gap-3">
                        <a href="{{ $slide['cta_href'] }}"
                           @if ($slide['cta_external']) target="_blank" rel="noopener" @endif
                           @if (str_starts_with($slide['cta_href'], 'https://wa.me')) data-bw-wa="1" @endif
                           class="inline-flex items-center gap-2 bg-white px-7 py-4 text-[11px] font-medium uppercase tracking-[0.22em] text-neutral-900 transition hover:bg-neutral-200">
                            {{ $slide['cta_label'] }}
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                        </a>
                        @if ($slide['cta_href'] !== '#kalender')
                            <a href="#kalender" class="inline-flex items-center border border-white/70 px-7 py-4 text-[11px] font-medium uppercase tracking-[0.22em] transition hover:bg-white hover:text-neutral-900">Booking Tanggal</a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Kontrol slide --}}
    @if ($bwSlideCount > 1)
        <div class="absolute inset-x-0 bottom-8 z-[4] mx-auto flex max-w-7xl items-center justify-between px-6 lg:px-8">
            <div class="flex items-center gap-2" role="tablist" aria-label="Pilih slide">
                @foreach ($bwSlides as $i => $slide)
                    <button type="button" @click="go({{ $i }})" class="group py-3" role="tab" :aria-selected="active === {{ $i }}" aria-label="Slide {{ $i + 1 }}">
                        <span class="block h-[2px] w-8 overflow-hidden bg-white/30 sm:w-12">
                            <span class="block h-full bg-white" :style="active === {{ $i }} ? 'width:100%;transition:width ' + (current().video ? 0 : interval) + 'ms linear' : 'width:0;transition:none'"></span>
                        </span>
                    </button>
                @endforeach
            </div>
            <div class="flex items-center gap-2">
                <span class="mr-2 text-xs tabular-nums tracking-[0.2em] text-white/70" x-text="String(active + 1).padStart(2, '0') + ' / ' + String(count).padStart(2, '0')"></span>
                <button type="button" @click="prev()" class="grid h-10 w-10 place-items-center border border-white/40 transition hover:bg-white hover:text-neutral-900" aria-label="Slide sebelumnya">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5"/></svg>
                </button>
                <button type="button" @click="next()" class="grid h-10 w-10 place-items-center border border-white/40 transition hover:bg-white hover:text-neutral-900" aria-label="Slide berikutnya">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg>
                </button>
            </div>
        </div>
    @endif
@if ($bwSlideCount > 1)
<button type="button" @click="prev()" class="absolute left-3 top-1/2 z-[5] grid h-11 w-11 -translate-y-1/2 place-items-center rounded-full border border-white/60 bg-black/30 text-white backdrop-blur-sm transition hover:bg-white hover:text-neutral-900 sm:left-6 sm:h-14 sm:w-14" aria-label="Foto sebelumnya"><svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5"/></svg></button>
<button type="button" @click="next()" class="absolute right-3 top-1/2 z-[5] grid h-11 w-11 -translate-y-1/2 place-items-center rounded-full border border-white/60 bg-black/30 text-white backdrop-blur-sm transition hover:bg-white hover:text-neutral-900 sm:right-6 sm:h-14 sm:w-14" aria-label="Foto berikutnya"><svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg></button>
@endif
</section>

@once
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('bwHero', ({ count, interval }) => ({
            count,
            interval,
            active: 0,
            timer: null,
            touchX: null,
            slides: @js(collect($bwSlides)->map(fn ($s) => ['video' => $s['type'] === 'video'])->values()),

            init() {
                // Hapus inline style awal (anti-kedip sebelum Alpine aktif).
                this.$el.querySelectorAll('[style="opacity:0"]').forEach((el) => el.removeAttribute('style'));
                this.play();
                document.addEventListener('visibilitychange', () => document.hidden ? this.stop() : this.play());
            },
            current() { return this.slides[this.active] || {}; },
            video(i) { return this.$refs['video' + i] || null; },
            play() {
                this.stop();
                const v = this.video(this.active);
                if (v) {
                    v.currentTime = 0;
                    v.play().catch(() => this.schedule()); // autoplay diblokir → lanjut seperti foto
                    if (this.count > 1 && !v.loop) return; // lanjut saat video selesai (@ended)
                }
                this.schedule();
            },
            schedule() {
                if (this.count < 2) return;
                this.timer = setTimeout(() => this.next(), this.interval);
            },
            stop() {
                clearTimeout(this.timer);
                Object.keys(this.$refs).forEach((k) => k.startsWith('video') && this.$refs[k].pause());
            },
            go(i) {
                if (i === this.active) return;
                this.stop();
                this.active = (i + this.count) % this.count;
                this.$nextTick(() => this.play());
            },
            next() { this.go(this.active + 1); },
            prev() { this.go(this.active - 1); },
            swipe(x) {
                if (this.touchX === null) return;
                const dx = x - this.touchX;
                if (Math.abs(dx) > 50) dx < 0 ? this.next() : this.prev();
                this.touchX = null;
            },
        }));
    });
</script>
@endonce
