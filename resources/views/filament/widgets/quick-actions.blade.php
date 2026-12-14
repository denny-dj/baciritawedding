<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">Pintasan Aksi Cepat</x-slot>

        <style>
            .bw-qa { display: grid; gap: 8px; }
            .bw-qa a { display: flex; align-items: center; gap: 12px; padding: 12px 14px; border: 1px solid #000; background: #fff; color: #000; text-decoration: none; transition: background .15s, color .15s; }
            .bw-qa a:hover { background: #000; color: #fff; }
            .bw-qa a:hover .bw-qa-hint { color: #d4d4d4; }
            .bw-qa-icon { flex: none; width: 20px; height: 20px; }
            .bw-qa-label { display: block; font-size: 13px; font-weight: 700; letter-spacing: .02em; }
            .bw-qa-hint { display: block; font-size: 11px; color: #737373; margin-top: 1px; }
        </style>

        <div class="bw-qa">
            @forelse ($actions as $action)
                <a href="{{ $action['url'] }}">
                    <x-filament::icon :icon="$action['icon']" class="bw-qa-icon" />
                    <span>
                        <span class="bw-qa-label">{{ ($action['plus'] ?? true) ? '+ ' : '' }}{{ $action['label'] }}</span>
                        <span class="bw-qa-hint">{{ $action['hint'] }}</span>
                    </span>
                </a>
            @empty
                <p style="font-size:13px;color:#525252">Tidak ada pintasan yang tersedia untuk akun ini.</p>
            @endforelse
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
