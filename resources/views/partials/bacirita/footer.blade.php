{{--
    Bacirita Wedding — FOOTER (Fitur 10 & 11)
    Ganti footer lama di welcome.blade.php dengan:

        @include('partials.bacirita.footer')

    Logo full branding: public/logo.png (ditampilkan putih di atas latar hitam).
--}}
@php
    $bwSetting = \App\Support\Bacirita::setting();
    $bwWaNumber = \App\Support\Bacirita::whatsappNumber();
    $bwInstagram = $bwSetting?->instagram_url ?? $bwSetting?->instagram ?? null;
    if ($bwInstagram && ! str_starts_with($bwInstagram, 'http')) {
        $bwInstagram = 'https://instagram.com/' . ltrim($bwInstagram, '@');
    }
    $bwAddress = $bwSetting?->address ?? $bwSetting?->alamat ?? null;
    $bwFooterLinks = $bwFooterLinks ?? [
        ['label' => 'Tentang Kami', 'href' => '#tentang'],
        ['label' => 'Paket Wedding', 'href' => '#paket'],
        ['label' => 'Portofolio', 'href' => '#portofolio'],
        ['label' => 'Galeri Bacirita Wedding', 'href' => '#galeri-bts'],
        ['label' => 'Vendor Rekanan', 'href' => '#vendor'],
        ['label' => 'Undangan Digital', 'href' => '#undangan-digital'],
    ];
@endphp

<footer class="bw-sans bg-neutral-950 px-6 pb-10 pt-20 text-white">
    <div class="mx-auto max-w-7xl">
        <div class="grid gap-12 md:grid-cols-[1.4fr_1fr_1fr]">
            <div>
                <a href="#beranda" aria-label="Bacirita Wedding">
                    <img src="{{ asset('logo.png') }}" alt="Bacirita Wedding" class="h-14 w-auto object-contain brightness-0 invert" loading="lazy">
                </a>
                <p class="bw-serif mt-6 max-w-sm text-2xl leading-snug">Setiap cinta punya cerita. <em class="text-white/70">Mari bacirita.</em></p>
                <p class="mt-4 max-w-sm text-sm font-light leading-relaxed text-white/55">Islamic Wedding & Planner — merancang hari bahagia yang tenang, rapi, dan sesuai syariat.</p>
            </div>

            <div>
                <p class="bw-eyebrow text-white/45">Jelajahi</p>
                <ul class="mt-5 space-y-3 text-sm font-light text-white/75">
                    @foreach ($bwFooterLinks as $link)
                        <li><a href="{{ $link['href'] }}" class="transition hover:text-white">{{ $link['label'] }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div>
                <p class="bw-eyebrow text-white/45">Hubungi Kami</p>
                <ul class="mt-5 space-y-3 text-sm font-light text-white/75">
                    @if ($bwWaNumber)
                        <li>WhatsApp: <a href="{{ \App\Support\Bacirita::waLink() }}" target="_blank" rel="noopener" data-bw-wa="1" class="transition hover:text-white">+{{ $bwWaNumber }}</a></li>
                    @endif
                    @if ($bwInstagram)
                        <li><a href="{{ $bwInstagram }}" target="_blank" rel="noopener" class="transition hover:text-white">Instagram</a></li>
                    @endif
                    @if ($bwAddress)
                        <li class="whitespace-pre-line leading-relaxed">{{ $bwAddress }}</li>
                    @endif
                </ul>
                <div class="mt-7 flex flex-wrap gap-2">
                    <a href="{{ \App\Support\Bacirita::consultUrl() }}" target="_blank" rel="noopener" data-bw-wa="1" class="bg-white px-5 py-3 text-[11px] font-medium uppercase tracking-[0.18em] text-neutral-900 transition hover:bg-neutral-200">Konsultasi Gratis</a>
                    <a href="#kalender" class="border border-white/40 px-5 py-3 text-[11px] font-medium uppercase tracking-[0.18em] transition hover:bg-white hover:text-neutral-900">Booking Tanggal</a>
                </div>
            </div>
        </div>

        <div class="mt-16 flex flex-col items-center justify-between gap-4 border-t border-white/10 pt-8 text-xs text-white/40 sm:flex-row">
            <p>&copy; {{ now()->year }} Bacirita Wedding. Seluruh hak cipta dilindungi.</p>
            <img src="{{ asset('logo-bw.png') }}" alt="" class="h-8 w-8 object-contain opacity-60 brightness-0 invert" loading="lazy" aria-hidden="true">
        </div>
    </div>
</footer>
