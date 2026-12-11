{{--
    Bacirita Wedding — SECTION VENDOR REKANAN (Fitur 5 & 12)
    Ganti section #vendor lama di welcome.blade.php dengan:

        @include('partials.bacirita.vendor-section')

    Klik kartu kategori (Venue, Dekorasi, Katering, Busana, Rias Pengantin, Foto & Video, Undangan, Hiburan)
    → pop-up daftar vendor partner + galeri foto hasil kolaborasi. Data dari /admin → Vendor Rekanan.
--}}
@php
    $bwVendorData = \App\Support\Bacirita::vendorsByCategory();
@endphp

<section id="vendor" class="bw-sans scroll-mt-20 border-t border-neutral-200 bg-neutral-50 px-5 py-24 text-neutral-900 sm:py-28">
    <div class="mx-auto max-w-7xl">
        <div class="grid items-end gap-6 md:grid-cols-2">
            <div>
                <p class="bw-eyebrow text-neutral-500">Jaringan Kami</p>
                <h2 class="bw-serif mt-4 text-[clamp(34px,5vw,58px)] leading-[1.05]">Vendor <em>Rekanan</em></h2>
            </div>
            <p class="text-[15px] font-light leading-relaxed text-neutral-600 md:text-right">
                Mitra terpercaya yang telah berkolaborasi bersama Bacirita Wedding. Klik kategori untuk melihat vendor dan hasil kerja sama kami.
            </p>
        </div>

        <ul class="mt-14 grid grid-cols-2 border-l border-t border-neutral-200 md:grid-cols-4" role="list">
            @foreach (\App\Models\Vendor::CATEGORIES as $key => $cat)
                @php($bwCount = count($bwVendorData[$key] ?? []))
                <li class="border-b border-r border-neutral-200">
                    <button type="button" data-bw-vendor="{{ $key }}"
                            class="group flex h-full w-full flex-col items-start bg-white p-6 text-left transition duration-300 hover:bg-neutral-900 hover:text-white sm:p-8">
                        <svg class="h-8 w-8 transition group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.1" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $cat['icon'] }}"/></svg>
                        <span class="bw-serif mt-8 text-2xl leading-tight">{{ $cat['label'] }}</span>
                        <span class="mt-2 text-[13px] font-light text-neutral-500 transition group-hover:text-white/70">{{ $cat['desc'] }}</span>
                        <span class="mt-6 inline-flex items-center gap-2 text-[10px] font-medium uppercase tracking-[0.2em] text-neutral-400 transition group-hover:text-white">
                            {{ $bwCount ? $bwCount . ' vendor' : 'Lihat' }}
                            <svg class="h-3.5 w-3.5 transition group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                        </span>
                    </button>
                </li>
            @endforeach
        </ul>
    </div>
</section>

@include('partials.bacirita.vendor-modal')
