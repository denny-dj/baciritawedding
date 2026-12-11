{{--
    Bacirita Wedding — MODAL KONFIRMASI SOFT-HOLD (Fitur 8)
    Sudah otomatis ikut di partials.bacirita.booking-calendar.
    Jika Anda tetap memakai form soft-hold LAMA (HomeController::storeInquiry), pasang juga di welcome.blade.php:

        @include('partials.bacirita.hold-success-modal')

    lalu di storeInquiry, sebelum return redirect, tambahkan 1 baris:
        \App\Support\BookingSlot::flashHold($inquiry);

    Modal muncul dari: (1) event JS "bw-hold-success" (form AJAX baru) atau (2) session flash "bw_hold".
--}}
@once
<div
    x-data="bwHoldModal(@js(session('bw_hold')))"
    @bw-hold-success.window="show($event.detail)"
    @keydown.escape.window="close()"
    x-show="open"
    x-cloak
    class="bw-sans fixed inset-0 z-[80] flex items-end justify-center p-0 sm:items-center sm:p-6"
    role="dialog"
    aria-modal="true"
    aria-labelledby="bw-hold-title"
>
    <div x-show="open" x-transition.opacity.duration.300ms class="absolute inset-0 bg-black/70 backdrop-blur-sm" @click="close()"></div>

    <div x-show="open"
         x-transition:enter="transition duration-500 ease-out" x-transition:enter-start="translate-y-8 opacity-0 sm:scale-95" x-transition:enter-end="translate-y-0 opacity-100 sm:scale-100"
         x-transition:leave="transition duration-200 ease-in" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="relative max-h-[92svh] w-full max-w-lg overflow-y-auto bg-white text-neutral-900 shadow-2xl">

        <div class="bg-neutral-950 px-7 pb-8 pt-10 text-center text-white">
            <span class="mx-auto grid h-16 w-16 place-items-center rounded-full border border-white/30">
                <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
            </span>
            <p class="bw-eyebrow mt-6 text-white/60">Soft-Hold Berhasil</p>
            <h3 id="bw-hold-title" class="bw-serif mt-3 text-3xl leading-tight sm:text-4xl">Alhamdulillah, tanggal Anda sudah kami tahan.</h3>
        </div>

        <div class="px-7 py-7">
            <dl class="divide-y divide-neutral-200 border-y border-neutral-200 text-sm">
                <div class="flex justify-between gap-4 py-3.5"><dt class="text-neutral-500">Nama Pasangan</dt><dd class="text-right font-medium" x-text="hold.couple_name"></dd></div>
                <div class="flex justify-between gap-4 py-3.5"><dt class="text-neutral-500">Tanggal di-Hold</dt><dd class="bw-serif text-right text-lg" x-text="hold.date_text"></dd></div>
                <div class="flex justify-between gap-4 py-3.5" x-show="hold.package"><dt class="text-neutral-500">Paket</dt><dd class="text-right" x-text="hold.package"></dd></div>
                <div class="flex justify-between gap-4 py-3.5"><dt class="text-neutral-500">Berlaku Hingga</dt><dd class="text-right font-medium" x-text="hold.expires_text"></dd></div>
            </dl>

            <div class="mt-5 flex items-start gap-3 bg-neutral-100 p-4 text-[13px] leading-relaxed text-neutral-700">
                <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                <p>
                    Soft-hold berlaku <b x-text="(hold.hold_hours / 24) + ' x 24 jam'"></b>
                    <span x-show="left">(sisa <b class="tabular-nums" x-text="left"></b>)</span>.
                    Mohon segera konfirmasi ke admin via WhatsApp. Jika tidak dikonfirmasi hingga batas waktu, tanggal otomatis dilepas untuk calon klien lain.
                </p>
            </div>

            <a :href="hold.wa_url" target="_blank" rel="noopener" data-bw-wa="1"
               class="mt-6 flex w-full items-center justify-center gap-2.5 bg-[#16a34a] px-6 py-4 text-[12px] font-medium uppercase tracking-[0.18em] text-white transition hover:bg-[#12843d]">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.03-.52-.07-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.06 2.88 1.21 3.08c.15.2 2.1 3.2 5.08 4.48.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.08 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35zM12.04 21.5h-.01a9.43 9.43 0 0 1-4.8-1.31l-.35-.2-3.57.93.95-3.48-.22-.36a9.41 9.41 0 0 1-1.45-5.03c0-5.2 4.24-9.44 9.45-9.44 2.52 0 4.89.98 6.67 2.77a9.37 9.37 0 0 1 2.76 6.68c0 5.2-4.24 9.44-9.43 9.44zm8.03-17.47A11.3 11.3 0 0 0 12.04.7C5.78.7.68 5.8.68 12.06c0 2 .52 3.95 1.52 5.67L.58 23.3l5.7-1.5a11.33 11.33 0 0 0 5.75 1.47h.01c6.26 0 11.36-5.1 11.36-11.36 0-3.03-1.18-5.89-3.33-8.03z"/></svg>
                Konfirmasi ke WhatsApp Admin
            </a>
            <button type="button" @click="close()" class="mt-3 w-full border border-neutral-300 px-6 py-3.5 text-[11px] font-medium uppercase tracking-[0.18em] text-neutral-700 transition hover:border-neutral-900">Tutup</button>
        </div>

        <button type="button" @click="close()" class="absolute right-3 top-3 grid h-10 w-10 place-items-center text-white/70 transition hover:text-white" aria-label="Tutup">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
        </button>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('bwHoldModal', (initial) => ({
            open: false,
            hold: { couple_name: '', date_text: '', package: null, expires_text: '', expires_at: null, hold_hours: 72, wa_url: '#' },
            left: '',
            timer: null,
            init() {
                if (initial && initial.date) {
                    this.$nextTick(() => this.show(initial));
                }
            },
            show(hold) {
                if (!hold) return;
                this.hold = Object.assign({}, this.hold, hold);
                this.open = true;
                document.documentElement.classList.add('bw-no-scroll');
                this.tick();
                clearInterval(this.timer);
                this.timer = setInterval(() => this.tick(), 1000);
            },
            tick() {
                const end = Date.parse(this.hold.expires_at || '');
                if (Number.isNaN(end)) { this.left = ''; return; }
                let s = Math.max(0, Math.floor((end - Date.now()) / 1000));
                const h = Math.floor(s / 3600); s -= h * 3600;
                const m = Math.floor(s / 60); s -= m * 60;
                const p = (n) => String(n).padStart(2, '0');
                this.left = `${h} jam ${p(m)} menit ${p(s)} detik`;
            },
            close() {
                this.open = false;
                clearInterval(this.timer);
                document.documentElement.classList.remove('bw-no-scroll');
            },
        }));
    });
</script>
@endonce
