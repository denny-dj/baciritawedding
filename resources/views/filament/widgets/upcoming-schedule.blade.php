<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">Jadwal Acara 30 Hari ke Depan</x-slot>
        <x-slot name="description">{{ $rangeLabel }} · kuota maksimal {{ $max }} klien per hari</x-slot>

        @if ($calendarUrl)
            <x-slot name="headerEnd">
                <x-filament::link :href="$calendarUrl" icon="heroicon-m-arrow-up-right" icon-position="after" size="sm">
                    Kalender lengkap
                </x-filament::link>
            </x-slot>
        @endif

        <style>
            .bw-days { display: grid; grid-template-columns: repeat(10, minmax(0, 1fr)); gap: 4px; }
            @media (max-width: 640px) { .bw-days { grid-template-columns: repeat(6, minmax(0, 1fr)); } }
            .bw-day { border: 1px solid #000; padding: 6px 4px; text-align: center; line-height: 1.15; background: #fff; color: #000; }
            .bw-day.is-weekend { background: #f5f5f5; }
            .bw-day.is-partial { background: repeating-linear-gradient(135deg, #fff 0 4px, #e5e5e5 4px 5px); }
            .bw-day.is-full { background: #000; color: #fff; }
            .bw-day small { display: block; font-size: 9px; letter-spacing: .1em; text-transform: uppercase; opacity: .7; }
            .bw-day b { display: block; font-size: 15px; }
            .bw-day span { display: block; font-size: 10px; font-weight: 700; }
            .bw-legend { display: flex; flex-wrap: wrap; gap: 14px; font-size: 11px; margin-top: 10px; color: #404040; }
            .bw-legend i { display: inline-block; width: 12px; height: 12px; border: 1px solid #000; vertical-align: -2px; margin-right: 5px; }
            .bw-list { margin-top: 18px; border-top: 1px solid #000; }
            .bw-row { display: grid; grid-template-columns: 170px 1fr auto; gap: 12px; align-items: center; padding: 9px 0; border-bottom: 1px solid #e5e5e5; font-size: 13px; }
            @media (max-width: 640px) { .bw-row { grid-template-columns: 1fr auto; } .bw-row .bw-names { grid-column: 1 / -1; } }
            .bw-pill { border: 1px solid #000; padding: 2px 8px; font-size: 11px; font-weight: 700; letter-spacing: .04em; white-space: nowrap; }
            .bw-pill.is-full { background: #000; color: #fff; }
        </style>

        <div class="bw-days">
            @foreach ($days as $day)
                <div
                    class="bw-day {{ $day['is_weekend'] ? 'is-weekend' : '' }} {{ $day['state'] === 'partial' ? 'is-partial' : '' }} {{ $day['state'] === 'full' ? 'is-full' : '' }}"
                    title="{{ $day['full_label'] }} — {{ $day['label'] }}{{ $day['names'] ? ': ' . implode(', ', $day['names']) : '' }}"
                >
                    <small>{{ $day['weekday'] }}</small>
                    <b>{{ $day['day'] }}</b>
                    <span>{{ $day['count'] }}/{{ $max }}</span>
                </div>
            @endforeach
        </div>

        <div class="bw-legend">
            <span><i style="background:#fff"></i>Kosong</span>
            <span><i style="background:repeating-linear-gradient(135deg,#fff 0 3px,#d4d4d4 3px 4px)"></i>Terisi sebagian</span>
            <span><i style="background:#000"></i>Penuh ({{ $max }}/{{ $max }})</span>
            <span><i style="background:#f5f5f5"></i>Sabtu / Minggu</span>
            <span style="margin-left:auto;font-weight:700">{{ $fullCount }} tanggal penuh</span>
        </div>

        <div class="bw-list">
            @forelse ($filled as $day)
                <div class="bw-row">
                    <div style="font-weight:700">{{ $day['full_label'] }}</div>
                    <div class="bw-names" style="color:#404040">
                        {{ $day['names'] ? implode(' · ', $day['names']) : '' }}
                        @if ($day['blocked'])
                            <em style="opacity:.7">{{ $day['names'] ? ' · ' : '' }}ditandai manual di kalender</em>
                        @endif
                    </div>
                    <div><span class="bw-pill {{ $day['state'] === 'full' ? 'is-full' : '' }}">{{ $day['count'] }}/{{ $max }} {{ $day['state'] === 'full' ? 'Penuh' : 'Slot Terisi' }}</span></div>
                </div>
            @empty
                <p style="padding:14px 0;font-size:13px;color:#525252">Belum ada acara terkonfirmasi atau soft-hold aktif dalam 30 hari ke depan.</p>
            @endforelse
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
