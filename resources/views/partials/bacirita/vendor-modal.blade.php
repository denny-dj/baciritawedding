{{--
    Bacirita Wedding — POP-UP VENDOR REKANAN (Fitur 5 & 12)
    Sudah otomatis ikut di partials.bacirita.vendor-section.
    Jika Anda TETAP memakai kartu kategori vendor lama, cukup:
      1) pasang  @include('partials.bacirita.vendor-modal')  di welcome.blade.php, dan
      2) tambahkan atribut  data-bw-vendor="venue"  (atau label: "Venue", "Dekorasi", "Katering", "Busana",
         "Rias Pengantin", "Foto & Video", "Undangan", "Hiburan") pada kartu/menu lama. Klik → pop-up muncul.
    Dari JS: window.dispatchEvent(new CustomEvent('bw-open-vendor', { detail: 'katering' }))
--}}
@once
@php
    $bwVendorCats = collect(\App\Models\Vendor::CATEGORIES)->map(fn ($c, $k) => ['key' => $k, 'label' => $c['label'], 'desc' => $c['desc']])->values();
    $bwVendors = \App\Support\Bacirita::vendorsByCategory();
    $bwVendorAsk = "Assalamu'alaikum Admin Bacirita Wedding, saya ingin bertanya tentang vendor rekanan kategori ";
@endphp

<div
    x-data="bwVendorModal({ cats: @js($bwVendorCats), vendors: @js((object) $bwVendors), ask: @js(\App\Support\Bacirita::waLink('')), askText: @js($bwVendorAsk) })"
    @bw-open-vendor.window="openCat($event.detail)"
    @keydown.escape.window="photo.open ? (photo.open = false) : close()"
    @keydown.arrow-right.window="photo.open && step(1)"
    @keydown.arrow-left.window="photo.open && step(-1)"
    x-show="open"
    x-cloak
    class="bw-sans fixed inset-0 z-[70] flex items-end justify-center sm:items-center sm:p-6"
    role="dialog" aria-modal="true" aria-labelledby="bw-vendor-title"
>
    <div x-show="open" x-transition.opacity class="absolute inset-0 bg-black/70 backdrop-blur-sm" @click="close()"></div>

    <div x-show="open" x-transition:enter="transition duration-500 ease-out" x-transition:enter-start="translate-y-10 opacity-0" x-transition:enter-end="translate-y-0 opacity-100"
         class="relative flex max-h-[94svh] w-full max-w-5xl flex-col bg-white text-neutral-900 shadow-2xl">

        {{-- Header + tab kategori --}}
        <div class="border-b border-neutral-200 px-6 pb-0 pt-6 sm:px-8">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="bw-eyebrow text-neutral-400">Vendor Rekanan Bacirita Wedding</p>
                    <h3 id="bw-vendor-title" class="bw-serif mt-2 text-3xl sm:text-4xl" x-text="cat().label"></h3>
                    <p class="mt-1 text-sm font-light text-neutral-500"><span x-text="cat().desc"></span> · <span x-text="list().length + ' vendor'"></span></p>
                </div>
                <button type="button" @click="close()" class="grid h-10 w-10 shrink-0 place-items-center border border-neutral-200 transition hover:border-neutral-900" aria-label="Tutup">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="bw-scrollbar -mx-1 mt-5 flex gap-1 overflow-x-auto pb-px">
                <template x-for="c in cats" :key="c.key">
                    <button type="button" @click="active = c.key; $refs.body.scrollTop = 0"
                            class="shrink-0 border-b-2 px-3 py-3 text-[11px] font-medium uppercase tracking-[0.16em] transition"
                            :class="active === c.key ? 'border-neutral-900 text-neutral-900' : 'border-transparent text-neutral-400 hover:text-neutral-700'">
                        <span x-text="c.label"></span>
                        <span class="ml-1 text-neutral-400" x-text="(vendors[c.key] || []).length || ''"></span>
                    </button>
                </template>
            </div>
        </div>

        {{-- Daftar vendor --}}
        <div x-ref="body" class="bw-scrollbar flex-1 overflow-y-auto px-6 py-7 sm:px-8">
            <template x-if="!list().length">
                <div class="border border-dashed border-neutral-300 px-6 py-14 text-center">
                    <p class="bw-serif text-2xl">Segera hadir</p>
                    <p class="mx-auto mt-2 max-w-sm text-sm font-light text-neutral-500">Daftar vendor rekanan untuk kategori ini sedang kami perbarui. Tanyakan rekomendasi langsung ke admin.</p>
                    <a :href="ask + '?text=' + encodeURIComponent(askText + cat().label + '.')" target="_blank" rel="noopener" data-bw-wa="1"
                       class="mt-6 inline-block bg-neutral-900 px-6 py-3.5 text-[11px] font-medium uppercase tracking-[0.18em] text-white">Tanya Admin via WhatsApp</a>
                </div>
            </template>

            <div class="space-y-12">
                <template x-for="v in list()" :key="v.id">
                    <article class="grid gap-6 border-b border-neutral-100 pb-12 last:border-0 last:pb-0 md:grid-cols-[220px_minmax(0,1fr)]">
                        <div>
                            <div class="grid h-20 w-20 place-items-center overflow-hidden border border-neutral-200 bg-white">
                                <template x-if="v.logo"><img :src="v.logo" :alt="'Logo ' + v.name" class="h-full w-full object-contain p-2" loading="lazy"></template>
                                <template x-if="!v.logo"><span class="bw-serif text-2xl italic text-neutral-300" x-text="v.name.slice(0, 1)"></span></template>
                            </div>
                            <h4 class="bw-serif mt-4 text-2xl leading-tight" x-text="v.name"></h4>
                            <p class="mt-2 whitespace-pre-line text-sm font-light leading-relaxed text-neutral-600" x-show="v.description" x-text="v.description"></p>
                            <a x-show="v.instagram" :href="v.instagram" target="_blank" rel="noopener" class="mt-4 inline-flex items-center gap-2 text-xs uppercase tracking-[0.16em] underline-offset-4 hover:underline">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".8" fill="currentColor"/></svg>
                                Instagram
                            </a>
                        </div>
                        <div>
                            <p class="bw-eyebrow text-neutral-400">Hasil kerja sama dengan Bacirita Wedding</p>
                            <template x-if="v.photos.length">
                                <div class="mt-4 grid grid-cols-2 gap-2 sm:grid-cols-3">
                                    <template x-for="(src, i) in v.photos" :key="src">
                                        <button type="button" @click="viewPhoto(v, i)" class="group relative aspect-[4/3] overflow-hidden bg-neutral-100" :aria-label="'Lihat foto ' + (i + 1) + ' ' + v.name">
                                            <img :src="src" alt="" loading="lazy" decoding="async" class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                                        </button>
                                    </template>
                                </div>
                            </template>
                            <p x-show="!v.photos.length" class="mt-4 text-sm font-light text-neutral-400">Foto kolaborasi belum diunggah.</p>
                        </div>
                    </article>
                </template>
            </div>
        </div>
    </div>

    {{-- Lightbox foto kolaborasi --}}
    <div x-show="photo.open" x-cloak x-transition.opacity class="fixed inset-0 z-[75] flex items-center justify-center bg-black/95" @click.self="photo.open = false"
         @touchstart.passive="tx = $event.changedTouches[0].clientX" @touchend="swipe($event.changedTouches[0].clientX)">
        <img :src="photo.list[photo.index]" alt="" class="max-h-[84vh] max-w-[92vw] select-none object-contain">
        <p class="absolute left-1/2 top-5 -translate-x-1/2 text-center text-xs uppercase tracking-[0.25em] text-white/70" x-text="photo.title"></p>
        <p class="absolute bottom-6 left-1/2 -translate-x-1/2 text-xs tracking-[0.3em] text-white/60" x-text="(photo.index + 1) + ' / ' + photo.list.length"></p>
        <button type="button" @click="photo.open = false" class="absolute right-4 top-4 grid h-11 w-11 place-items-center bg-white/10 text-white hover:bg-white/20" aria-label="Tutup foto">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
        </button>
        <button type="button" x-show="photo.list.length > 1" @click="step(-1)" class="absolute left-3 top-1/2 grid h-11 w-11 -translate-y-1/2 place-items-center bg-white/10 text-white hover:bg-white/20" aria-label="Sebelumnya">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5"/></svg>
        </button>
        <button type="button" x-show="photo.list.length > 1" @click="step(1)" class="absolute right-3 top-1/2 grid h-11 w-11 -translate-y-1/2 place-items-center bg-white/10 text-white hover:bg-white/20" aria-label="Berikutnya">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg>
        </button>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('bwVendorModal', ({ cats, vendors, ask, askText }) => ({
            cats, vendors, ask, askText,
            open: false,
            active: cats[0] ? cats[0].key : null,
            photo: { open: false, list: [], index: 0, title: '' },
            tx: null,

            init() {
                // Kartu/menu lama cukup diberi atribut data-bw-vendor="Katering" (key atau label).
                document.addEventListener('click', (e) => {
                    const el = e.target.closest ? e.target.closest('[data-bw-vendor]') : null;
                    if (!el) return;
                    e.preventDefault();
                    this.openCat(el.getAttribute('data-bw-vendor'));
                });
            },
            resolve(value) {
                const v = String(value || '').trim().toLowerCase();
                const found = this.cats.find((c) => c.key === v || c.label.toLowerCase() === v);
                return found ? found.key : (this.cats[0] && this.cats[0].key);
            },
            openCat(value) {
                this.active = this.resolve(value);
                this.open = true;
                document.documentElement.classList.add('bw-no-scroll');
                this.$nextTick(() => { if (this.$refs.body) this.$refs.body.scrollTop = 0; });
            },
            close() {
                this.open = false;
                this.photo.open = false;
                document.documentElement.classList.remove('bw-no-scroll');
            },
            cat() { return this.cats.find((c) => c.key === this.active) || { label: '', desc: '' }; },
            list() { return this.vendors[this.active] || []; },
            viewPhoto(vendor, index) { this.photo = { open: true, list: vendor.photos, index, title: vendor.name }; },
            step(n) {
                const t = this.photo.list.length;
                if (t) this.photo.index = (this.photo.index + n + t) % t;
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
