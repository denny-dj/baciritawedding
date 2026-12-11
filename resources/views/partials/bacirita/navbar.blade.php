{{--
    Bacirita Wedding — NAVBAR (Fitur 6, 10, 11)
    Ganti navbar lama di welcome.blade.php dengan:

        @include('partials.bacirita.navbar')

    - Logo utama: public/logo.png
    - Submenu "Cerita / Galeri" → Portofolio Klien, Galeri Bacirita Wedding (BTS), Testimoni
    - "Konsultasi Gratis" → WhatsApp admin (tab baru);  "Booking Tanggal" → #kalender
    - Anchor menu bisa disesuaikan dengan id section di halaman Anda, contoh:
        @include('partials.bacirita.navbar', ['bwNav' => [ ['label' => 'Paket', 'href' => '#paket'], ... ]])
    - Navbar transparan di atas hero gelap lalu putih saat discroll. Paksa putih: ['bwNavSolid' => true]
--}}
@php
    $bwNav = $bwNav ?? [
        ['label' => 'Beranda', 'href' => '#beranda'],
        ['label' => 'Tentang', 'href' => '#tentang'],
        ['label' => 'Paket', 'href' => '#paket'],
        ['label' => 'Cerita / Galeri', 'children' => [
            ['label' => 'Portofolio Klien', 'href' => '#portofolio', 'desc' => 'Cerita pernikahan klien kami'],
            ['label' => 'Galeri Bacirita Wedding', 'href' => '#galeri-bts', 'desc' => 'Behind the scenes tim di lapangan'],
            ['label' => 'Testimoni', 'href' => '#testimoni', 'desc' => 'Kata mereka tentang kami'],
        ]],
        ['label' => 'Vendor', 'href' => '#vendor'],
        ['label' => 'Undangan Digital', 'href' => '#undangan-digital'],
    ];
    $bwNavSolid = (bool) ($bwNavSolid ?? false);
    $bwConsult = \App\Support\Bacirita::consultUrl();
@endphp

<header
    x-data="{ scrolled: {{ $bwNavSolid ? 'true' : 'false' }}, open: false, sub: null }"
    x-init="const s = () => scrolled = {{ $bwNavSolid ? 'true' : 'false' }} || window.scrollY > 40; s(); window.addEventListener('scroll', s, { passive: true })"
    @keydown.escape.window="open = false; sub = null"
    :class="scrolled || open ? 'bg-white/95 text-neutral-900 shadow-[0_1px_0_rgba(0,0,0,.08)] backdrop-blur' : 'bg-transparent text-white'"
    class="bw-sans fixed inset-x-0 top-0 z-50 transition-colors duration-300"
>
    <nav class="mx-auto flex h-[72px] max-w-7xl items-center justify-between gap-6 px-5 lg:px-8" aria-label="Navigasi utama">
        {{-- Logo --}}
        <a href="#beranda" class="flex shrink-0 items-center" aria-label="Bacirita Wedding — Beranda">
            <img src="{{ asset('logo.png') }}" alt="Bacirita Wedding" class="h-10 w-auto object-contain transition duration-300 sm:h-11"
                 :class="scrolled || open ? '' : 'brightness-0 invert'">
        </a>

        {{-- Menu desktop --}}
        <ul class="hidden items-center gap-1 lg:flex">
            @foreach ($bwNav as $i => $item)
                @if (! empty($item['children']))
                    <li class="relative" @mouseenter="sub = {{ $i }}" @mouseleave="sub = null">
                        <button type="button" @click="sub = sub === {{ $i }} ? null : {{ $i }}" :aria-expanded="sub === {{ $i }}"
                                class="inline-flex items-center gap-1 px-3 py-2 text-[13px] tracking-wide transition hover:opacity-70">
                            {{ $item['label'] }}
                            <svg class="h-3.5 w-3.5 transition" :class="sub === {{ $i }} && 'rotate-180'" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.17l3.71-3.94a.75.75 0 1 1 1.08 1.04l-4.25 4.5a.75.75 0 0 1-1.08 0l-4.25-4.5a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd"/></svg>
                        </button>
                        <div x-show="sub === {{ $i }}" x-cloak x-transition.opacity.duration.200ms class="absolute left-1/2 top-full w-72 -translate-x-1/2 pt-3">
                            <ul class="border border-neutral-200 bg-white p-2 text-neutral-900 shadow-xl">
                                @foreach ($item['children'] as $child)
                                    <li>
                                        <a href="{{ $child['href'] }}" @click="sub = null" class="block px-4 py-3 transition hover:bg-neutral-50">
                                            <span class="block text-sm font-medium">{{ $child['label'] }}</span>
                                            @if (! empty($child['desc']))
                                                <span class="mt-0.5 block text-xs text-neutral-500">{{ $child['desc'] }}</span>
                                            @endif
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </li>
                @else
                    <li><a href="{{ $item['href'] }}" class="px-3 py-2 text-[13px] tracking-wide transition hover:opacity-70">{{ $item['label'] }}</a></li>
                @endif
            @endforeach
        </ul>

        {{-- CTA desktop --}}
        <div class="hidden items-center gap-2 lg:flex">
            <a href="#kalender" class="border px-4 py-2.5 text-[11px] font-medium uppercase tracking-[0.2em] transition"
               :class="scrolled ? 'border-neutral-900 hover:bg-neutral-900 hover:text-white' : 'border-white/70 hover:bg-white hover:text-neutral-900'">Booking Tanggal</a>
            <a href="{{ $bwConsult }}" target="_blank" rel="noopener" data-bw-wa="1" class="px-4 py-2.5 text-[11px] font-medium uppercase tracking-[0.2em] transition"
               :class="scrolled ? 'bg-neutral-900 text-white hover:bg-neutral-700' : 'bg-white text-neutral-900 hover:bg-neutral-200'">Konsultasi Gratis</a>
        </div>

        {{-- Tombol menu mobile --}}
        <button type="button" class="grid h-11 w-11 place-items-center lg:hidden" @click="open = !open" :aria-expanded="open" aria-label="Buka menu">
            <svg x-show="!open" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" d="M3.75 7.5h16.5M3.75 12h16.5M3.75 16.5h16.5"/></svg>
            <svg x-show="open" x-cloak class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" d="M6 18 18 6M6 6l12 12"/></svg>
        </button>
    </nav>

    {{-- Menu mobile --}}
    <div x-show="open" x-cloak x-transition.origin.top class="max-h-[calc(100svh-72px)] overflow-y-auto border-t border-neutral-200 bg-white text-neutral-900 lg:hidden">
        <ul class="px-5 py-3">
            @foreach ($bwNav as $i => $item)
                @if (! empty($item['children']))
                    <li class="border-b border-neutral-100" x-data="{ o: false }">
                        <button type="button" @click="o = !o" class="flex w-full items-center justify-between py-4 text-left text-[15px]">
                            {{ $item['label'] }}
                            <svg class="h-4 w-4 transition" :class="o && 'rotate-180'" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.17l3.71-3.94a.75.75 0 1 1 1.08 1.04l-4.25 4.5a.75.75 0 0 1-1.08 0l-4.25-4.5a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd"/></svg>
                        </button>
                        <ul x-show="o" x-transition x-cloak class="pb-3 pl-4">
                            @foreach ($item['children'] as $child)
                                <li><a href="{{ $child['href'] }}" @click="open = false" class="block py-2.5 text-sm text-neutral-600">{{ $child['label'] }}</a></li>
                            @endforeach
                        </ul>
                    </li>
                @else
                    <li class="border-b border-neutral-100"><a href="{{ $item['href'] }}" @click="open = false" class="block py-4 text-[15px]">{{ $item['label'] }}</a></li>
                @endif
            @endforeach
        </ul>
        <div class="grid grid-cols-2 gap-2 px-5 pb-6">
            <a href="#kalender" @click="open = false" class="border border-neutral-900 py-3.5 text-center text-[11px] font-medium uppercase tracking-[0.18em]">Booking Tanggal</a>
            <a href="{{ $bwConsult }}" target="_blank" rel="noopener" data-bw-wa="1" class="bg-neutral-900 py-3.5 text-center text-[11px] font-medium uppercase tracking-[0.18em] text-white">Konsultasi Gratis</a>
        </div>
    </div>
</header>
