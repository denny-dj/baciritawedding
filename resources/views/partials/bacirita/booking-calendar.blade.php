{{--
    Bacirita Wedding — KALENDER BOOKING + SOFT-HOLD (Fitur 1 & 8)
    Ganti section kalender lama (#kalender) di welcome.blade.php dengan:

        @include('partials.bacirita.booking-calendar')

    - Kuota maks. 2 klien per tanggal (config/bacirita.php → booking.max_slots).
      0 booking aktif = Tersedia · 1 = Limited (1 slot tersisa) · >= 2 = Penuh (tidak bisa dipilih).
    - Booking aktif = inquiries berstatus confirmed, atau soft_hold yang belum lewat hold_expires_at.
    - Form dikirim ke POST /booking/soft-hold (BookingController) → modal konfirmasi + tombol WA admin.
--}}
@php
    $bwPackages = \App\Support\Bacirita::packages();
    $bwAvailUrl = \Illuminate\Support\Facades\Route::has('booking.availability') ? route('booking.availability') : url('/booking/availability');
    $bwHoldUrl = \Illuminate\Support\Facades\Route::has('booking.soft-hold') ? route('booking.soft-hold') : url('/booking/soft-hold');
    $bwMax = \App\Support\BookingSlot::maxSlots();
    $bwHoldHours = \App\Support\BookingSlot::holdHours();
@endphp

<section id="kalender" class="bw-sans scroll-mt-20 border-t border-neutral-200 bg-white px-5 py-24 text-neutral-900 sm:py-28"
         x-data="bwBooking({
            availUrl: @js($bwAvailUrl),
            holdUrl: @js($bwHoldUrl),
            token: @js(csrf_token()),
            today: @js(now()->toDateString()),
            minDate: @js(\App\Support\BookingSlot::minDate()->toDateString()),
            maxSlots: {{ $bwMax }},
         })">
    <div class="mx-auto max-w-6xl">
        <div class="text-center">
            <p class="bw-eyebrow text-neutral-500">Booking Tanggal</p>
            <h2 class="bw-serif mt-4 text-[clamp(34px,5vw,58px)] leading-[1.05]">Cek Ketersediaan <em>Tanggal</em></h2>
            <p class="mx-auto mt-5 max-w-xl text-[15px] font-light leading-relaxed text-neutral-600">
                Setiap tanggal kami batasi maksimal <b class="font-medium text-neutral-900">{{ $bwMax }} acara</b> agar pendampingan tetap maksimal.
                Pilih tanggal, lalu lakukan <i>soft-hold</i> gratis selama {{ $bwHoldHours / 24 }} x 24 jam.
            </p>
            <div class="mx-auto mt-7 h-px w-16 bg-neutral-900"></div>
        </div>

        <div class="mt-14 grid gap-8 lg:grid-cols-[minmax(0,1.15fr)_minmax(0,1fr)] lg:gap-10">

            {{-- ===================== KALENDER ===================== --}}
            <div class="border border-neutral-200 p-5 sm:p-7">
                <div class="flex items-center justify-between">
                    <button type="button" @click="shift(-1)" :disabled="!canPrev()" class="grid h-10 w-10 place-items-center border border-neutral-200 transition hover:border-neutral-900 disabled:cursor-not-allowed disabled:opacity-30" aria-label="Bulan sebelumnya">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5"/></svg>
                    </button>
                    <div class="text-center">
                        <p class="bw-serif text-2xl" x-text="monthLabel()"></p>
                        <p class="mt-1 h-4 text-[11px] text-neutral-400" x-text="loading ? 'Memuat ketersediaan…' : (loadError || '')"></p>
                    </div>
                    <button type="button" @click="shift(1)" :disabled="!canNext()" class="grid h-10 w-10 place-items-center border border-neutral-200 transition hover:border-neutral-900 disabled:cursor-not-allowed disabled:opacity-30" aria-label="Bulan berikutnya">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg>
                    </button>
                </div>

                <div class="mt-6 grid grid-cols-7 text-center text-[10px] font-medium uppercase tracking-[0.15em] text-neutral-400">
                    <template x-for="d in ['Sen','Sel','Rab','Kam','Jum','Sab','Min']" :key="d"><div class="py-2" x-text="d"></div></template>
                </div>

                <div class="grid grid-cols-7 gap-1 sm:gap-1.5" :class="loading && 'opacity-60'" role="grid" aria-label="Kalender ketersediaan">
                    <template x-for="cell in cells()" :key="cell.key">
                        <div>
                            <template x-if="!cell.date"><div class="aspect-square"></div></template>
                            <template x-if="cell.date">
                                <button type="button"
                                        @click="pick(cell)"
                                        :disabled="cell.state === 'past'"
                                        :aria-label="cell.aria"
                                        :aria-pressed="selected === cell.date"
                                        class="relative flex aspect-square w-full flex-col items-center justify-center border text-sm transition focus:outline-none focus-visible:ring-2 focus-visible:ring-neutral-900 focus-visible:ring-offset-1"
                                        :class="cellClass(cell)">
                                    <span class="tabular-nums" :class="cell.state === 'booked' && 'line-through decoration-1'" x-text="cell.day"></span>
                                    <span class="mt-1 flex gap-0.5" x-show="cell.state !== 'past'">
                                        <template x-for="n in maxSlots" :key="n">
                                            <span class="h-1 w-1 rounded-full" :class="n <= cell.count ? (selected === cell.date || cell.state === 'booked' ? 'bg-white' : 'bg-neutral-900') : (selected === cell.date || cell.state === 'booked' ? 'bg-white/35' : 'bg-neutral-300')"></span>
                                        </template>
                                    </span>
                                    <span x-show="cell.date === today" class="absolute right-1 top-1 h-1.5 w-1.5 rounded-full bg-red-500" title="Hari ini"></span>
                                </button>
                            </template>
                        </div>
                    </template>
                </div>

                <div class="mt-6 flex flex-wrap items-center gap-x-5 gap-y-2 border-t border-neutral-100 pt-5 text-xs text-neutral-600">
                    <span class="inline-flex items-center gap-2"><span class="h-3.5 w-3.5 border border-neutral-300 bg-white"></span> Tersedia ({{ $bwMax }} slot)</span>
                    <span class="inline-flex items-center gap-2"><span class="h-3.5 w-3.5 border border-neutral-900 bg-[repeating-linear-gradient(135deg,#e5e5e5_0_3px,#fff_3px_6px)]"></span> Limited (1 slot tersisa)</span>
                    <span class="inline-flex items-center gap-2"><span class="h-3.5 w-3.5 bg-neutral-900"></span> Penuh</span>
                </div>
            </div>

            {{-- ===================== DETAIL + FORM ===================== --}}
            <div x-ref="formPanel" class="scroll-mt-24">
                {{-- Info tanggal terpilih --}}
                <div class="border border-neutral-900 p-6">
                    <template x-if="!selected">
                        <div class="text-center">
                            <p class="bw-eyebrow text-neutral-400">Langkah 1</p>
                            <p class="bw-serif mt-3 text-2xl">Pilih tanggal di kalender</p>
                            <p class="mt-2 text-sm font-light text-neutral-500">Sisa slot akan tampil di sini.</p>
                        </div>
                    </template>
                    <template x-if="selected">
                        <div>
                            <p class="bw-eyebrow text-neutral-400">Tanggal dipilih</p>
                            <p class="bw-serif mt-3 text-3xl leading-tight" x-text="longDate(selected)"></p>
                            <div class="mt-4 flex flex-wrap items-center gap-3">
                                <span class="inline-flex items-center gap-2 px-3 py-1.5 text-[11px] font-medium uppercase tracking-[0.16em]"
                                      :class="{ 'bg-neutral-900 text-white': info(selected).status === 'booked', 'border border-neutral-900': info(selected).status === 'limited', 'border border-neutral-300': info(selected).status === 'available' }"
                                      x-text="statusText(info(selected).status)"></span>
                                <span class="text-sm">
                                    Sisa <b class="bw-serif text-xl" x-text="info(selected).remaining"></b> dari <span x-text="maxSlots"></span> slot
                                </span>
                            </div>
                            <p x-show="info(selected).status === 'booked'" class="mt-4 text-sm text-red-700">Tanggal ini sudah penuh. Silakan pilih tanggal lain atau konsultasikan alternatifnya dengan admin.</p>
                        </div>
                    </template>
                </div>

                {{-- Form soft-hold --}}
                <form @submit.prevent="submit()" method="POST" action="{{ $bwHoldUrl }}" class="mt-5 space-y-4" novalidate>
                    @csrf
                    <input type="hidden" name="preferred_date" :value="selected">
                    <div class="hidden" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off" x-model="form.website"></label></div>

                    <div>
                        <label for="bw-couple" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.18em] text-neutral-500">Nama Pasangan</label>
                        <input id="bw-couple" name="couple_name" type="text" maxlength="150" required x-model="form.couple_name" placeholder="cth. Raka & Nadya"
                               class="w-full border border-neutral-300 bg-white px-4 py-3.5 text-sm outline-none transition placeholder:text-neutral-400 focus:border-neutral-900">
                        <p class="mt-1 text-xs text-red-600" x-show="errors.couple_name" x-text="errors.couple_name?.[0]" x-cloak></p>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="bw-wa" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.18em] text-neutral-500">No. WhatsApp</label>
                            <input id="bw-wa" name="whatsapp" type="tel" inputmode="tel" maxlength="25" required x-model="form.whatsapp" placeholder="08xx xxxx xxxx"
                                   class="w-full border border-neutral-300 bg-white px-4 py-3.5 text-sm outline-none transition placeholder:text-neutral-400 focus:border-neutral-900">
                            <p class="mt-1 text-xs text-red-600" x-show="errors.whatsapp" x-text="errors.whatsapp?.[0]" x-cloak></p>
                        </div>
                        <div>
                            <label for="bw-package" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.18em] text-neutral-500">Paket <span class="normal-case tracking-normal text-neutral-400">(opsional)</span></label>
                            <select id="bw-package" name="package" x-model="form.package"
                                    class="w-full border border-neutral-300 bg-white px-4 py-3.5 text-sm outline-none transition focus:border-neutral-900">
                                <option value="">Belum menentukan</option>
                                @foreach ($bwPackages as $package)
                                    <option value="{{ $package['id'] }}">{{ $package['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="bw-message" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.18em] text-neutral-500">Catatan <span class="normal-case tracking-normal text-neutral-400">(opsional)</span></label>
                        <textarea id="bw-message" name="message" rows="3" maxlength="1000" x-model="form.message" placeholder="Lokasi acara, perkiraan jumlah tamu, dll."
                                  class="w-full resize-none border border-neutral-300 bg-white px-4 py-3.5 text-sm outline-none transition placeholder:text-neutral-400 focus:border-neutral-900"></textarea>
                        <p class="mt-1 text-xs text-red-600" x-show="errors.message" x-text="errors.message?.[0]" x-cloak></p>
                    </div>

                    <p class="text-xs text-red-600" x-show="errors.preferred_date" x-text="errors.preferred_date?.[0]" x-cloak></p>
                    <p class="text-xs text-red-600" x-show="formMessage" x-text="formMessage" x-cloak></p>

                    <button type="submit" :disabled="submitting || !canSubmit()"
                            class="flex w-full items-center justify-center gap-2 bg-neutral-900 px-6 py-4 text-[12px] font-medium uppercase tracking-[0.2em] text-white transition hover:bg-neutral-700 disabled:cursor-not-allowed disabled:opacity-40">
                        <svg x-show="submitting" x-cloak class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-opacity=".25" stroke-width="3"/><path d="M22 12a10 10 0 0 0-10-10" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                        <span x-text="submitting ? 'Memproses…' : (selected ? 'Soft-Hold Tanggal Ini' : 'Pilih Tanggal Terlebih Dahulu')">Soft-Hold Tanggal Ini</span>
                    </button>
                    <p class="text-center text-xs font-light text-neutral-500">Gratis & tanpa DP. Tanggal ditahan {{ $bwHoldHours / 24 }} x 24 jam sambil menunggu konfirmasi admin.</p>
                </form>
            </div>
        </div>
    </div>
</section>

@include('partials.bacirita.hold-success-modal')

@once
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('bwBooking', (opts) => ({
            ...opts,
            months: ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'],
            days: ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'],
            year: 0,
            month: 0, // 0-11
            cache: {},
            loading: false,
            loadError: '',
            selected: null,
            form: { couple_name: '', whatsapp: '', package: '', message: '', website: '' },
            errors: {},
            formMessage: '',
            submitting: false,

            init() {
                const [y, m] = (this.minDate > this.today ? this.minDate : this.today).split('-').map(Number);
                this.year = y; this.month = m - 1;
                this.load();
            },

            // ---------- data ----------
            ym(y = this.year, m = this.month) { return `${y}-${String(m + 1).padStart(2, '0')}`; },
            async load(force = false) {
                const key = this.ym();
                if (this.cache[key] && !force) return;
                this.loading = true; this.loadError = '';
                try {
                    const res = await fetch(`${this.availUrl}?month=${key}`, { headers: { Accept: 'application/json' } });
                    if (!res.ok) throw new Error(res.status);
                    const data = await res.json();
                    this.cache[key] = data.days || {};
                    if (data.min_date) this.minDate = data.min_date;
                    if (data.max_slots) this.maxSlots = data.max_slots;
                } catch (e) {
                    this.cache[key] = this.cache[key] || {};
                    this.loadError = 'Gagal memuat ketersediaan. Coba muat ulang halaman.';
                } finally {
                    this.loading = false;
                }
            },
            info(date) {
                const d = (this.cache[date.slice(0, 7)] || {})[date];
                const count = d ? Math.min(d.count, this.maxSlots) : 0;
                const remaining = Math.max(0, this.maxSlots - count);
                return { count, remaining, status: count >= this.maxSlots ? 'booked' : (count > 0 ? 'limited' : 'available') };
            },

            // ---------- kalender ----------
            monthLabel() { return `${this.months[this.month]} ${this.year}`; },
            canPrev() {
                const [ty, tm] = this.today.split('-').map(Number);
                return this.year * 12 + this.month > ty * 12 + (tm - 1);
            },
            canNext() {
                const [ty, tm] = this.today.split('-').map(Number);
                return this.year * 12 + this.month < ty * 12 + (tm - 1) + 24;
            },
            shift(step) {
                if ((step < 0 && !this.canPrev()) || (step > 0 && !this.canNext())) return;
                const total = this.year * 12 + this.month + step;
                this.year = Math.floor(total / 12); this.month = total % 12;
                this.load();
            },
            cells() {
                const first = new Date(this.year, this.month, 1);
                const lead = (first.getDay() + 6) % 7; // Senin = kolom pertama
                const total = new Date(this.year, this.month + 1, 0).getDate();
                const out = [];
                for (let i = 0; i < lead; i++) out.push({ key: 'e' + i, date: null });
                for (let d = 1; d <= total; d++) {
                    const date = `${this.ym()}-${String(d).padStart(2, '0')}`;
                    const inf = this.info(date);
                    const state = date < this.minDate ? 'past' : inf.status;
                    out.push({
                        key: date, date, day: d, count: inf.count, state,
                        aria: `${this.longDate(date)} — ${state === 'past' ? 'tidak tersedia' : this.statusText(state) + ', sisa ' + inf.remaining + ' slot'}`,
                    });
                }
                return out;
            },
            cellClass(cell) {
                if (cell.state === 'past') return 'border-transparent text-neutral-300 cursor-not-allowed';
                if (this.selected === cell.date) return 'border-neutral-900 bg-neutral-700 text-white';
                if (cell.state === 'booked') return 'border-neutral-900 bg-neutral-900 text-white/80 cursor-not-allowed';
                if (cell.state === 'limited') return 'border-neutral-900 bg-[repeating-linear-gradient(135deg,#ececec_0_4px,#fff_4px_8px)] hover:bg-neutral-100';
                return 'border-neutral-200 hover:border-neutral-900';
            },
            statusText(status) {
                return { available: 'Tersedia', limited: 'Limited · 1 slot tersisa', booked: 'Booked / Penuh' }[status] || '';
            },
            longDate(date) {
                const [y, m, d] = date.split('-').map(Number);
                const dt = new Date(y, m - 1, d);
                return `${this.days[dt.getDay()]}, ${d} ${this.months[m - 1]} ${y}`;
            },
            pick(cell) {
                if (cell.state === 'past') return;
                this.selected = cell.date;
                this.errors = {}; this.formMessage = '';
                if (window.innerWidth < 1024) this.$nextTick(() => this.$refs.formPanel.scrollIntoView({ behavior: 'smooth', block: 'start' }));
            },
            canSubmit() { return this.selected && this.info(this.selected).status !== 'booked'; },

            // ---------- kirim soft-hold ----------
            async submit() {
                if (this.submitting) return;
                this.errors = {}; this.formMessage = '';
                if (!this.selected) { this.formMessage = 'Silakan pilih tanggal di kalender.'; return; }
                if (!this.canSubmit()) { this.formMessage = 'Tanggal ini sudah penuh. Silakan pilih tanggal lain.'; return; }

                this.submitting = true;
                try {
                    const res = await fetch(this.holdUrl, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': this.token },
                        body: JSON.stringify({ ...this.form, preferred_date: this.selected }),
                    });
                    const data = await res.json().catch(() => ({}));

                    if (res.status === 422) {
                        this.errors = data.errors || {};
                        this.formMessage = data.errors ? '' : (data.message || 'Mohon periksa kembali isian Anda.');
                        if (this.errors.preferred_date) this.load(true);
                        return;
                    }
                    if (res.status === 419) { this.formMessage = 'Sesi halaman berakhir. Muat ulang halaman lalu coba lagi.'; return; }
                    if (res.status === 429) { this.formMessage = data.message || 'Terlalu banyak percobaan. Coba lagi dalam 1 menit.'; return; }
                    if (!res.ok || !data.hold) { this.formMessage = data.message || 'Gagal mengirim. Silakan coba lagi.'; return; }

                    window.dispatchEvent(new CustomEvent('bw-hold-success', { detail: data.hold }));
                    this.form = { couple_name: '', whatsapp: '', package: '', message: '', website: '' };
                    this.selected = null;
                    this.load(true);
                } catch (e) {
                    this.formMessage = 'Gagal mengirim. Periksa koneksi internet Anda lalu coba lagi.';
                } finally {
                    this.submitting = false;
                }
            },
        }));
    });
</script>
@endonce
