{{--
    Bacirita Wedding — GALERI BACIRITA WEDDING / BEHIND THE SCENES (Fitur 6)
    Pasang di welcome.blade.php (misalnya setelah section Portofolio):

        @include('partials.bacirita.bts-gallery')

    Anchor: #galeri-bts (submenu "Galeri Bacirita Wedding" di bawah menu "Cerita / Galeri").
    Data dari /admin → Konten Website → Galeri BTS (foto, video upload, atau link YouTube).
--}}
@php
    $bwBts = \App\Support\Bacirita::btsItems();
@endphp

<section id="galeri-bts" class="bw-sans scroll-mt-20 bg-neutral-950 px-5 py-24 text-white sm:py-28"
         x-data="bwBts({ items: @js($bwBts) })"
         @keydown.escape.window="close()"
         @keydown.arrow-right.window="box.open && step(1)"
         @keydown.arrow-left.window="box.open && step(-1)">
    <div class="mx-auto max-w-7xl">
        <div class="grid items-end gap-6 md:grid-cols-2">
            <div>
                <p class="bw-eyebrow text-white/50">Behind The Scenes</p>
                <h2 class="bw-serif mt-4 text-[clamp(34px,5vw,58px)] leading-[1.05]">Galeri <em>Bacirita Wedding</em></h2>
            </div>
            <p class="text-[15px] font-light leading-relaxed text-white/60 md:text-right">
                Di balik setiap momen sakral, ada tim yang bekerja sepenuh hati. Intip keseharian crew Bacirita Wedding saat bertugas di lapangan.
            </p>
        </div>

        @if (count($bwBts))
            <div class="mt-12 flex flex-wrap gap-2" role="tablist" aria-label="Filter galeri">
                <template x-for="f in filters" :key="f.key">
                    <button type="button" @click="filter = f.key; limit = 12" role="tab" :aria-selected="filter === f.key"
                            class="border px-4 py-2 text-[11px] font-medium uppercase tracking-[0.18em] transition"
                            :class="filter === f.key ? 'border-white bg-white text-neutral-900' : 'border-white/25 text-white/70 hover:border-white/60'">
                        <span x-text="f.label"></span> <span class="opacity-60" x-text="count(f.key)"></span>
                    </button>
                </template>
            </div>

            <div class="mt-8 columns-2 gap-3 md:columns-3 lg:columns-4">
                <template x-for="(item, i) in visible()" :key="item.id">
                    <button type="button" @click="show(i)" class="group relative mb-3 block w-full break-inside-avoid overflow-hidden bg-white/5 text-left"
                            :aria-label="(item.type === 'video' ? 'Putar video ' : 'Lihat foto ') + (item.title || '')">
                        <template x-if="item.thumb">
                            <img :src="item.thumb" :alt="item.title || 'Behind the scenes Bacirita Wedding'" loading="lazy" decoding="async"
                                 class="w-full object-cover transition duration-700 group-hover:scale-105" :class="item.type === 'video' && 'aspect-video'">
                        </template>
                        <template x-if="!item.thumb">
                            <div class="grid aspect-video w-full place-items-center bg-white/10 text-xs uppercase tracking-[0.2em] text-white/50">Video</div>
                        </template>
                        <span x-show="item.type === 'video'" class="absolute inset-0 grid place-items-center bg-black/25 transition group-hover:bg-black/40">
                            <span class="grid h-14 w-14 place-items-center rounded-full border border-white/70 bg-black/30 backdrop-blur">
                                <svg class="ml-1 h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.14v13.72a1 1 0 0 0 1.5.86l11-6.86a1 1 0 0 0 0-1.72l-11-6.86A1 1 0 0 0 8 5.14z"/></svg>
                            </span>
                        </span>
                        <span x-show="item.title" class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/80 to-transparent p-3 pt-10 text-sm opacity-0 transition group-hover:opacity-100" x-text="item.title"></span>
                    </button>
                </template>
            </div>

            <div class="mt-10 text-center" x-show="filtered().length > limit" x-cloak>
                <button type="button" @click="limit += 12" class="border border-white/40 px-7 py-3.5 text-[11px] font-medium uppercase tracking-[0.2em] transition hover:bg-white hover:text-neutral-900">Lihat Lebih Banyak</button>
            </div>
        @else
            <p class="mt-12 border border-dashed border-white/20 px-6 py-14 text-center text-sm font-light text-white/50">Dokumentasi behind the scenes akan segera hadir.</p>
        @endif
    </div>

    {{-- Lightbox foto / video --}}
    <div x-show="box.open" x-cloak x-transition.opacity class="fixed inset-0 z-[75] flex flex-col items-center justify-center bg-black/95 p-4"
         role="dialog" aria-modal="true" aria-label="Galeri Bacirita Wedding" @click.self="close()"
         @touchstart.passive="tx = $event.changedTouches[0].clientX" @touchend="swipe($event.changedTouches[0].clientX)">
        <div class="relative w-full max-w-5xl">
            <template x-if="box.open && current().type === 'photo'">
                <img :src="current().src || current().thumb" :alt="current().title" class="mx-auto max-h-[78vh] max-w-full select-none object-contain">
            </template>
            <template x-if="box.open && current().type === 'video' && current().youtube">
                <div class="aspect-video w-full bg-black">
                    <iframe class="h-full w-full" :src="'https://www.youtube-nocookie.com/embed/' + current().youtube + '?autoplay=1&rel=0&playsinline=1'"
                            title="Video Bacirita Wedding" allow="autoplay; encrypted-media; picture-in-picture; fullscreen" allowfullscreen></iframe>
                </div>
            </template>
            <template x-if="box.open && current().type === 'video' && !current().youtube && current().src">
                <video :src="current().src" :poster="current().thumb" class="mx-auto max-h-[78vh] w-full bg-black" controls autoplay playsinline></video>
            </template>
        </div>
        <div class="mt-5 max-w-2xl text-center">
            <p class="bw-serif text-xl" x-show="current().title" x-text="current().title"></p>
            <p class="mt-1 text-sm font-light text-white/60" x-show="current().caption" x-text="current().caption"></p>
            <p class="mt-2 text-[11px] uppercase tracking-[0.25em] text-white/40"><span x-text="current().date || ''"></span> <span x-text="(box.index + 1) + ' / ' + filtered().length"></span></p>
        </div>

        <button type="button" @click="close()" class="absolute right-4 top-4 grid h-11 w-11 place-items-center bg-white/10 text-white hover:bg-white/20" aria-label="Tutup">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
        </button>
        <button type="button" x-show="filtered().length > 1" @click="step(-1)" class="absolute left-3 top-1/2 grid h-11 w-11 -translate-y-1/2 place-items-center bg-white/10 text-white hover:bg-white/20" aria-label="Sebelumnya">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5"/></svg>
        </button>
        <button type="button" x-show="filtered().length > 1" @click="step(1)" class="absolute right-3 top-1/2 grid h-11 w-11 -translate-y-1/2 place-items-center bg-white/10 text-white hover:bg-white/20" aria-label="Berikutnya">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg>
        </button>
    </div>
</section>

@once
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('bwBts', ({ items }) => ({
            items,
            filter: 'all',
            limit: 12,
            filters: [{ key: 'all', label: 'Semua' }, { key: 'photo', label: 'Foto' }, { key: 'video', label: 'Video' }],
            box: { open: false, index: 0 },
            tx: null,
            filtered() { return this.filter === 'all' ? this.items : this.items.filter((i) => i.type === this.filter); },
            visible() { return this.filtered().slice(0, this.limit); },
            count(key) { return key === 'all' ? this.items.length : this.items.filter((i) => i.type === key).length; },
            current() { return this.filtered()[this.box.index] || {}; },
            show(i) {
                this.box = { open: true, index: i };
                document.documentElement.classList.add('bw-no-scroll');
            },
            close() {
                if (!this.box.open) return;
                this.box.open = false;
                document.documentElement.classList.remove('bw-no-scroll');
            },
            step(n) {
                const t = this.filtered().length;
                if (!t) return;
                // tutup-buka singkat agar video/iframe sebelumnya berhenti
                const next = (this.box.index + n + t) % t;
                this.box.open = false;
                this.$nextTick(() => { this.box = { open: true, index: next }; });
            },
            swipe(x) {
                if (this.tx === null) return;
                const dx = x - this.tx;
                if (Math.abs(dx) > 50) this.step(dx < 0 ? 1 : -1);
                this.tx = null;
            },
        }));
    });
</script>
@endonce
