{{--
    Bacirita Wedding — GRID 10 CREW (Fitur 4)
    Di section/modal #tentang pada welcome.blade.php, GANTI blok grid crew lama dengan:

        @include('partials.bacirita.crew-grid')

    Data dari /admin → Konten Website → Crew BW (foto, nama, posisi). Tampil 10 crew aktif teratas.
    Opsi: @include('partials.bacirita.crew-grid', ['bwCrewDark' => true])  untuk latar gelap.
--}}
@php
    $bwCrews = \App\Support\Bacirita::crews();
    $bwCrewDark = (bool) ($bwCrewDark ?? false);
@endphp

@if ($bwCrews->isNotEmpty())
    <div class="bw-sans">
        <div class="flex items-end justify-between gap-4 border-b pb-4 {{ $bwCrewDark ? 'border-white/15' : 'border-neutral-200' }}">
            <div>
                <p class="bw-eyebrow {{ $bwCrewDark ? 'text-white/50' : 'text-neutral-500' }}">Tim Kami</p>
                <h3 class="bw-serif mt-2 text-3xl">Crew Bacirita Wedding</h3>
            </div>
            <span class="text-xs tabular-nums {{ $bwCrewDark ? 'text-white/50' : 'text-neutral-400' }}">{{ str_pad((string) $bwCrews->count(), 2, '0', STR_PAD_LEFT) }} orang</span>
        </div>

        <ul class="mt-8 grid grid-cols-2 gap-x-4 gap-y-8 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5" role="list">
            @foreach ($bwCrews as $crew)
                <li class="group">
                    <div class="relative aspect-[3/4] overflow-hidden {{ $bwCrewDark ? 'bg-white/5' : 'bg-neutral-100' }}">
                        @if ($crew->photo_url)
                            <img src="{{ $crew->photo_url }}" alt="{{ $crew->name }}" loading="lazy" decoding="async"
                                 class="h-full w-full object-cover grayscale transition duration-700 group-hover:scale-105 group-hover:grayscale-0">
                        @else
                            <div class="grid h-full w-full place-items-center">
                                <span class="bw-serif text-4xl italic {{ $bwCrewDark ? 'text-white/30' : 'text-neutral-300' }}">{{ $crew->initials }}</span>
                            </div>
                        @endif
                        @if ($crew->instagram_url)
                            <a href="{{ $crew->instagram_url }}" target="_blank" rel="noopener" aria-label="Instagram {{ $crew->name }}"
                               class="absolute bottom-2 right-2 grid h-9 w-9 place-items-center bg-white/90 text-neutral-900 opacity-0 transition group-hover:opacity-100 focus:opacity-100">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".8" fill="currentColor"/></svg>
                            </a>
                        @endif
                    </div>
                    <p class="bw-serif mt-3 text-lg leading-tight">{{ $crew->name }}</p>
                    @if ($crew->position)
                        <p class="mt-1 text-[11px] uppercase tracking-[0.18em] {{ $bwCrewDark ? 'text-white/55' : 'text-neutral-500' }}">{{ $crew->position }}</p>
                    @endif
                </li>
            @endforeach
        </ul>
    </div>
@endif
