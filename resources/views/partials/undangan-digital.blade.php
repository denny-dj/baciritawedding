{{--
    Section "Undangan Digital Eksklusif" — Landing Page Bacirita Wedding
    Pasang di resources/views/welcome.blade.php pada posisi yang diinginkan:

        @include('partials.undangan-digital')

    Catatan:
    - Gaya ditulis sebagai CSS ter-scope (#undangan-digital), jadi TIDAK bergantung pada build Tailwind/Vite
      dan tidak mengubah tampilan section lain.
    - Nomor WA diambil dari $setting->formatted_whatsapp. Jika $setting tidak dikirim ke view,
      partial ini mengambil SiteSetting::first() sendiri.
    - Tombol "Preview" membuka undangan demo /u/demo-{tema} (buat dengan InvitationDemoSeeder).
      Jika demo belum ada, tombol otomatis berubah menjadi "Minta Contoh via WA".
--}}
@php
    $udgSetting = $setting ?? (class_exists(\App\Models\SiteSetting::class) ? \App\Models\SiteSetting::query()->first() : null);

    $udgWa = preg_replace('/\D+/', '', (string) ($udgSetting->formatted_whatsapp ?? ''));
    if (str_starts_with($udgWa, '0')) {
        $udgWa = '62' . substr($udgWa, 1);
    }

    $udgWaLink = function (string $text) use ($udgWa): string {
        return $udgWa !== ''
            ? 'https://wa.me/' . $udgWa . '?text=' . rawurlencode($text)
            : 'https://wa.me/?text=' . rawurlencode($text);
    };

    $udgThemes = [
        'monochrome-editorial' => [
            'name' => 'Monochrome Editorial',
            'tagline' => 'Hitam-putih ala majalah, tegas & timeless.',
        ],
        'classic-islamic' => [
            'name' => 'Classic Islamic',
            'tagline' => 'Hijau zamrud, aksen emas & ornamen geometris.',
        ],
        'pure-ivory' => [
            'name' => 'Pure Ivory Minimalist',
            'tagline' => 'Gading lembut, bersih & menenangkan.',
        ],
        'sage-botanical' => [
            'name' => 'Sage Botanical',
            'tagline' => 'Hijau sage & krem dengan nuansa dedaunan.',
        ],
        'royal-gold' => [
            'name' => 'Royal Gold',
            'tagline' => 'Navy pekat berpadu emas, megah & berkelas.',
        ],
    ];

    // Slug demo yang tersedia & aktif (1 query).
    $udgDemoSlugs = class_exists(\App\Models\Invitation::class)
        ? \App\Models\Invitation::query()
            ->whereIn('slug', collect(array_keys($udgThemes))->map(fn ($key) => 'demo-' . $key)->all())
            ->where('is_active', true)
            ->pluck('slug')
            ->all()
        : [];

    $udgFeatures = [
        'Pilihan 5 tema + kustom warna, font & section',
        'Sampul dengan nama tamu personal',
        'Musik latar & hitung mundur hari H',
        'Detail akad & resepsi + Google Maps',
        'Galeri foto prewedding',
        'Amplop digital (rekening & e-wallet)',
        'RSVP & daftar doa restu tamu',
        'Link tamu personal & kirim via WhatsApp',
    ];

    $udgPackages = [
        [
            'name' => 'Add-On Paket Wedding',
            'badge' => 'Khusus Klien WO',
            'price' => 350000,
            'note' => 'Harga spesial bagi klien yang menggunakan jasa Wedding Organizer Bacirita Wedding.',
            'featured' => true,
        ],
        [
            'name' => 'Undangan Digital Reguler',
            'badge' => 'Pemesanan Reguler',
            'price' => 650000,
            'note' => 'Untuk pemesanan undangan digital saja, tanpa paket Wedding Organizer.',
            'featured' => false,
        ],
    ];
@endphp

@once
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Bodoni+Moda:ital,opsz,wght@0,6..96,400..900;1,6..96,400..900&family=Jost:wght@300;400;500;600&family=Cormorant+Garamond:ital,wght@0,500;1,500&family=Cinzel:wght@500&display=swap" rel="stylesheet">
@endonce

<style>
    #undangan-digital { --udg-ink: #111111; --udg-paper: #ffffff; --udg-soft: #f5f5f3; --udg-line: #e3e3df; --udg-muted: #6b6b6b;
        background: var(--udg-paper); color: var(--udg-ink); font-family: 'Jost', ui-sans-serif, system-ui, sans-serif;
        padding: 96px 20px; border-top: 1px solid var(--udg-line); scroll-margin-top: 80px; }
    #undangan-digital * { box-sizing: border-box; }
    #undangan-digital .udg-wrap { max-width: 1180px; margin: 0 auto; }
    #undangan-digital .udg-eyebrow { font-size: 11px; font-weight: 500; letter-spacing: .42em; text-transform: uppercase; color: var(--udg-muted); }
    #undangan-digital .udg-title { font-family: 'Bodoni Moda', serif; font-weight: 400; font-size: clamp(36px, 5.4vw, 64px); line-height: 1.04; margin: 18px 0 0; letter-spacing: -.01em; }
    #undangan-digital .udg-title em { font-style: italic; }
    #undangan-digital .udg-lead { max-width: 560px; margin: 20px auto 0; font-size: 15px; line-height: 1.75; color: var(--udg-muted); font-weight: 300; }
    #undangan-digital .udg-head { text-align: center; }
    #undangan-digital .udg-rule { width: 64px; height: 1px; background: var(--udg-ink); margin: 28px auto 0; }

    /* --- Kartu tema (scroll-snap di mobile, grid di desktop) --- */
    #undangan-digital .udg-themes { margin-top: 64px; display: grid; grid-auto-flow: column; grid-auto-columns: 82%; gap: 20px;
        overflow-x: auto; scroll-snap-type: x mandatory; padding: 4px 4px 24px; -webkit-overflow-scrolling: touch; scrollbar-width: none; }
    #undangan-digital .udg-themes::-webkit-scrollbar { display: none; }
    @media (min-width: 640px) { #undangan-digital .udg-themes { grid-auto-columns: 46%; } }
    @media (min-width: 1024px) { #undangan-digital .udg-themes { grid-auto-columns: calc((100% - 40px) / 3); } }

    #undangan-digital .udg-card { scroll-snap-align: center; border: 1px solid var(--udg-line); background: var(--udg-soft); padding: 36px 24px 28px;
        display: flex; flex-direction: column; align-items: center; text-align: center; transition: transform .4s ease, box-shadow .4s ease; }
    #undangan-digital .udg-card:hover { transform: translateY(-6px); box-shadow: 0 24px 48px -24px rgba(0,0,0,.25); }
    #undangan-digital .udg-num { align-self: flex-start; font-family: 'Bodoni Moda', serif; font-style: italic; font-size: 14px; color: var(--udg-muted); }

    /* Mockup HP */
    #undangan-digital .udg-phone { position: relative; width: 210px; height: 430px; border-radius: 36px; background: #0b0b0b; padding: 9px;
        box-shadow: 0 30px 60px -28px rgba(0,0,0,.55), inset 0 0 0 1.5px #2a2a2a; margin-top: 8px; }
    #undangan-digital .udg-phone::before { content: ''; position: absolute; top: 16px; left: 50%; transform: translateX(-50%);
        width: 64px; height: 18px; border-radius: 12px; background: #0b0b0b; z-index: 3; }
    #undangan-digital .udg-screen { position: relative; height: 100%; border-radius: 28px; overflow: hidden; display: flex; flex-direction: column;
        align-items: center; justify-content: space-between; padding: 54px 18px 26px; text-align: center; }
    #undangan-digital .udg-s-eyebrow { font-size: 7px; letter-spacing: .38em; text-transform: uppercase; }
    #undangan-digital .udg-s-names { font-family: 'Bodoni Moda', serif; font-size: 30px; line-height: 1.05; }
    #undangan-digital .udg-s-amp { display: block; font-style: italic; font-size: 20px; margin: 4px 0; }
    #undangan-digital .udg-s-date { font-size: 8px; letter-spacing: .35em; margin-top: 12px; }
    #undangan-digital .udg-s-guest { font-size: 7px; opacity: .75; }
    #undangan-digital .udg-s-guestname { font-family: 'Bodoni Moda', serif; font-size: 13px; margin-top: 4px; }
    #undangan-digital .udg-s-btn { display: inline-block; margin-top: 12px; font-size: 7px; letter-spacing: .22em; text-transform: uppercase; padding: 7px 14px; border-radius: 999px; }

    /* Tema 1: Monochrome Editorial */
    #undangan-digital .udg-mono { background: linear-gradient(180deg, #1b1b1b 0%, #000 100%); color: #fff; }
    #undangan-digital .udg-mono .udg-frame { position: absolute; inset: 40px 12px 14px; border: 1px solid rgba(255,255,255,.22); pointer-events: none; }
    #undangan-digital .udg-mono .udg-s-btn { background: #fff; color: #111; }

    /* Tema 2: Classic Islamic */
    #undangan-digital .udg-islamic { background: radial-gradient(120% 80% at 50% 0%, #1f5a48 0%, #123a2f 60%, #0c2a22 100%); color: #f3e7c9; }
    #undangan-digital .udg-islamic .udg-arch { position: absolute; inset: 44px 16px 16px; border: 1px solid rgba(212,178,106,.55); border-radius: 999px 999px 16px 16px; pointer-events: none; }
    #undangan-digital .udg-islamic .udg-arch::after { content: ''; position: absolute; inset: 6px; border: 1px solid rgba(212,178,106,.25); border-radius: 999px 999px 12px 12px; }
    #undangan-digital .udg-islamic .udg-s-amp, #undangan-digital .udg-islamic .udg-s-eyebrow { color: #d4b26a; }
    #undangan-digital .udg-islamic .udg-bismillah { font-family: 'Amiri', serif; font-size: 15px; color: #d4b26a; }
    #undangan-digital .udg-islamic .udg-s-btn { background: #c4a058; color: #fff; }

    /* Tema 3: Pure Ivory Minimalist */
    #undangan-digital .udg-ivory { background: #fbf8f1; color: #3a342e;
        background-image: radial-gradient(rgba(160,138,108,.12) 1px, transparent 1px); background-size: 12px 12px; }
    #undangan-digital .udg-ivory .udg-circle { width: 92px; height: 92px; border-radius: 999px; border: 1px solid rgba(160,138,108,.5); display: grid; place-items: center; }
    #undangan-digital .udg-ivory .udg-circle span { font-family: 'Bodoni Moda', serif; font-style: italic; font-size: 26px; color: #a08a6c; }
    #undangan-digital .udg-ivory .udg-s-amp { color: #a08a6c; }
    #undangan-digital .udg-ivory .udg-s-btn { background: transparent; color: #3a342e; border: 1px solid #a08a6c; }

    /* Tema 4: Sage Botanical */
    #undangan-digital .udg-sage { background: linear-gradient(180deg, #f3f5ee 0%, #e4eadb 100%); color: #2f3d2c; }
    #undangan-digital .udg-sage .udg-leaf { position: absolute; width: 120px; height: 120px; border-radius: 0 100% 0 100%; border: 1px solid rgba(111,138,105,.45); pointer-events: none; }
    #undangan-digital .udg-sage .udg-leaf.l1 { top: 30px; left: -40px; transform: rotate(-20deg); }
    #undangan-digital .udg-sage .udg-leaf.l2 { bottom: -30px; right: -40px; transform: rotate(160deg); }
    #undangan-digital .udg-sage .udg-s-names { font-family: 'Cormorant Garamond', 'Bodoni Moda', serif; }
    #undangan-digital .udg-sage .udg-s-amp, #undangan-digital .udg-sage .udg-s-eyebrow { color: #6f8a69; }
    #undangan-digital .udg-sage .udg-s-btn { background: #6f8a69; color: #fff; }

    /* Tema 5: Royal Gold */
    #undangan-digital .udg-royal { background: radial-gradient(120% 80% at 50% 0%, #1b2c52 0%, #0f1b33 60%, #091122 100%); color: #f4ecd8; }
    #undangan-digital .udg-royal .udg-frame { position: absolute; inset: 40px 12px 14px; border: 1px solid rgba(201,162,75,.6); pointer-events: none; }
    #undangan-digital .udg-royal .udg-frame::after { content: ''; position: absolute; inset: 5px; border: 1px solid rgba(201,162,75,.25); }
    #undangan-digital .udg-royal .udg-s-names { font-family: 'Cinzel', 'Bodoni Moda', serif; font-size: 24px; letter-spacing: .04em; }
    #undangan-digital .udg-royal .udg-s-amp, #undangan-digital .udg-royal .udg-s-eyebrow { color: #c9a24b; }
    #undangan-digital .udg-royal .udg-s-btn { background: #c9a24b; color: #0f1b33; }

    #undangan-digital .udg-card-name { font-family: 'Bodoni Moda', serif; font-size: 26px; margin: 28px 0 0; font-weight: 400; }
    #undangan-digital .udg-card-tag { font-size: 14px; color: var(--udg-muted); margin: 8px 0 0; font-weight: 300; min-height: 42px; }
    #undangan-digital .udg-actions { display: flex; gap: 10px; margin-top: 22px; width: 100%; }
    #undangan-digital .udg-btn { flex: 1; display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 13px 14px; font-size: 11px;
        font-weight: 500; letter-spacing: .18em; text-transform: uppercase; text-decoration: none; border: 1px solid var(--udg-ink); transition: background .25s, color .25s; white-space: nowrap; }
    #undangan-digital .udg-btn-dark { background: var(--udg-ink); color: #fff; }
    #undangan-digital .udg-btn-dark:hover { background: #fff; color: var(--udg-ink); }
    #undangan-digital .udg-btn-light { background: transparent; color: var(--udg-ink); }
    #undangan-digital .udg-btn-light:hover { background: var(--udg-ink); color: #fff; }
    #undangan-digital .udg-hint { display: block; margin-top: 4px; font-size: 12px; color: var(--udg-muted); text-align: center; }


    /* --- Harga --- */
    #undangan-digital .udg-pricing { margin-top: 96px; display: grid; gap: 20px; }
    @media (min-width: 900px) { #undangan-digital .udg-pricing { grid-template-columns: 1fr 1fr; max-width: 980px; margin-left: auto; margin-right: auto; } }
    #undangan-digital .udg-price { position: relative; border: 1px solid var(--udg-ink); padding: 40px 32px 32px; display: flex; flex-direction: column; background: #fff; }
    #undangan-digital .udg-price.is-featured { background: var(--udg-ink); color: #fff; }
    #undangan-digital .udg-badge { align-self: flex-start; font-size: 10px; letter-spacing: .3em; text-transform: uppercase; padding: 6px 12px; border: 1px solid currentColor; }
    #undangan-digital .udg-price h3 { font-family: 'Bodoni Moda', serif; font-weight: 400; font-size: 30px; margin: 22px 0 0; }
    #undangan-digital .udg-amount { display: flex; align-items: baseline; gap: 6px; margin-top: 14px; }
    #undangan-digital .udg-amount small { font-size: 14px; opacity: .7; }
    #undangan-digital .udg-amount strong { font-family: 'Bodoni Moda', serif; font-weight: 500; font-size: 48px; letter-spacing: -.01em; }
    #undangan-digital .udg-note { margin: 12px 0 0; font-size: 14px; line-height: 1.7; opacity: .72; font-weight: 300; }
    #undangan-digital .udg-list { list-style: none; padding: 0; margin: 26px 0 0; border-top: 1px solid rgba(127,127,127,.3); }
    #undangan-digital .udg-list li { display: flex; gap: 12px; align-items: flex-start; padding: 12px 0; border-bottom: 1px solid rgba(127,127,127,.18); font-size: 14px; font-weight: 300; }
    #undangan-digital .udg-list svg { flex-shrink: 0; margin-top: 3px; }
    #undangan-digital .udg-cta { margin-top: 30px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 16px 20px; font-size: 12px; font-weight: 500;
        letter-spacing: .2em; text-transform: uppercase; text-decoration: none; border: 1px solid currentColor; transition: background .25s, color .25s; }
    #undangan-digital .udg-price .udg-cta { background: var(--udg-ink); color: #fff; border-color: var(--udg-ink); }
    #undangan-digital .udg-price .udg-cta:hover { background: #fff; color: var(--udg-ink); }
    #undangan-digital .udg-price.is-featured .udg-cta { background: #fff; color: var(--udg-ink); border-color: #fff; }
    #undangan-digital .udg-price.is-featured .udg-cta:hover { background: transparent; color: #fff; }
    #undangan-digital .udg-foot { text-align: center; margin-top: 28px; font-size: 13px; color: var(--udg-muted); font-weight: 300; }

    @media (prefers-reduced-motion: reduce) { #undangan-digital .udg-card { transition: none; } }
</style>

<section id="undangan-digital" aria-labelledby="undangan-digital-title">
    <div class="udg-wrap">

        {{-- Judul --}}
        <div class="udg-head">
            <p class="udg-eyebrow">Digital Invitation</p>
            <h2 id="undangan-digital-title" class="udg-title">Undangan Digital <em>Eksklusif</em></h2>
            <p class="udg-lead">
                Sampaikan kabar bahagia dengan undangan digital yang elegan dan Islami: nama tamu personal, RSVP, amplop digital, hingga peta lokasi dalam satu tautan.
            </p>
            <div class="udg-rule"></div>
        </div>

        {{-- 5 Preview Tema --}}
        <div class="udg-themes" role="list">
            @foreach ($udgThemes as $key => $themeItem)
                @php
                    $demoSlug = 'demo-' . $key;
                    $hasDemo = in_array($demoSlug, $udgDemoSlugs, true);
                    $chooseText = "Assalamu'alaikum Admin Bacirita Wedding, saya tertarik memesan Undangan Digital dengan tema *{$themeItem['name']}*. Mohon info lebih lanjut.";
                    $sampleText = "Assalamu'alaikum Admin Bacirita Wedding, boleh minta contoh Undangan Digital tema *{$themeItem['name']}*?";
                @endphp

                <article class="udg-card" role="listitem">
                    <span class="udg-num">0{{ $loop->iteration }}</span>

                    <div class="udg-phone" aria-hidden="true">
                        @if ($key === 'monochrome-editorial')
                            <div class="udg-screen udg-mono">
                                <div class="udg-frame"></div>
                                <p class="udg-s-eyebrow">The Wedding of</p>
                                <div>
                                    <p class="udg-s-names">Raka<span class="udg-s-amp">&amp;</span>Nadya</p>
                                    <p class="udg-s-date">12 . 06 . 2027</p>
                                </div>
                                <div>
                                    <p class="udg-s-guest">Kepada Yth.</p>
                                    <p class="udg-s-guestname">Nama Tamu</p>
                                    <span class="udg-s-btn">Buka Undangan</span>
                                </div>
                            </div>
                        @elseif ($key === 'classic-islamic')
                            <div class="udg-screen udg-islamic">
                                <div class="udg-arch"></div>
                                <p class="udg-bismillah" dir="rtl" lang="ar">بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْمِ</p>
                                <div>
                                    <p class="udg-s-eyebrow">Walimatul 'Ursy</p>
                                    <p class="udg-s-names" style="margin-top:8px;">Raka<span class="udg-s-amp">&amp;</span>Nadya</p>
                                    <p class="udg-s-date">12 . 06 . 2027</p>
                                </div>
                                <div>
                                    <p class="udg-s-guest">Kepada Yth.</p>
                                    <p class="udg-s-guestname">Nama Tamu</p>
                                    <span class="udg-s-btn">Buka Undangan</span>
                                </div>
                            </div>
                        @elseif ($key === 'sage-botanical')
                            <div class="udg-screen udg-sage">
                                <div class="udg-leaf l1"></div>
                                <div class="udg-leaf l2"></div>
                                <p class="udg-s-eyebrow">Bismillah · The Wedding of</p>
                                <div>
                                    <p class="udg-s-names">Raka<span class="udg-s-amp">&amp;</span>Nadya</p>
                                    <p class="udg-s-date" style="color:#6e7c6a;">12 . 06 . 2027</p>
                                </div>
                                <div>
                                    <p class="udg-s-guest">Kepada Yth.</p>
                                    <p class="udg-s-guestname">Nama Tamu</p>
                                    <span class="udg-s-btn">Buka Undangan</span>
                                </div>
                            </div>
                        @elseif ($key === 'royal-gold')
                            <div class="udg-screen udg-royal">
                                <div class="udg-frame"></div>
                                <p class="udg-s-eyebrow">Walimatul 'Ursy</p>
                                <div>
                                    <p class="udg-s-names">Raka<span class="udg-s-amp">&amp;</span>Nadya</p>
                                    <p class="udg-s-date">12 . 06 . 2027</p>
                                </div>
                                <div>
                                    <p class="udg-s-guest">Kepada Yth.</p>
                                    <p class="udg-s-guestname">Nama Tamu</p>
                                    <span class="udg-s-btn">Buka Undangan</span>
                                </div>
                            </div>
                        @else
                            <div class="udg-screen udg-ivory">
                                <div class="udg-circle"><span>R&amp;N</span></div>
                                <div>
                                    <p class="udg-s-eyebrow" style="color:#8c8276;">The Wedding of</p>
                                    <p class="udg-s-names" style="margin-top:8px;">Raka<span class="udg-s-amp">&amp;</span>Nadya</p>
                                    <p class="udg-s-date" style="color:#8c8276;">12 . 06 . 2027</p>
                                </div>
                                <div>
                                    <p class="udg-s-guest">Kepada Yth.</p>
                                    <p class="udg-s-guestname">Nama Tamu</p>
                                    <span class="udg-s-btn">Buka Undangan</span>
                                </div>
                            </div>
                        @endif
                    </div>

                    <h3 class="udg-card-name">{{ $themeItem['name'] }}</h3>
                    <p class="udg-card-tag">{{ $themeItem['tagline'] }}</p>

                    <div class="udg-actions">
                        @if ($hasDemo)
                            <a href="{{ url('/u/' . $demoSlug) . '?to=' . urlencode('Tamu Undangan') }}" target="_blank" rel="noopener" class="udg-btn udg-btn-light">Preview</a>
                        @else
                            <a href="{{ $udgWaLink($sampleText) }}" target="_blank" rel="noopener" class="udg-btn udg-btn-light">Minta Contoh</a>
                        @endif
                        <a href="{{ $udgWaLink($chooseText) }}" target="_blank" rel="noopener" class="udg-btn udg-btn-dark">Pilih via WA</a>
                    </div>
                </article>
            @endforeach
        </div>
        <span class="udg-hint">Geser untuk melihat tema lainnya →</span>

        {{-- 2 Paket Harga --}}
        <div class="udg-head" style="margin-top:96px;">
            <p class="udg-eyebrow">Pilihan Paket</p>
            <h2 class="udg-title" style="font-size:clamp(30px,4.2vw,48px);">Harga <em>Undangan Digital</em></h2>
        </div>

        <div class="udg-pricing" style="margin-top:48px;">
            @foreach ($udgPackages as $package)
                @php
                    $priceText = 'Rp ' . number_format($package['price'], 0, ',', '.');
                    $orderText = "Assalamu'alaikum Admin Bacirita Wedding, saya ingin memesan *Undangan Digital — {$package['name']}* ({$priceText}). Mohon info langkah selanjutnya.";
                @endphp

                <article class="udg-price {{ $package['featured'] ? 'is-featured' : '' }}">
                    <span class="udg-badge">{{ $package['badge'] }}</span>
                    <h3>{{ $package['name'] }}</h3>
                    <div class="udg-amount">
                        <small>Rp</small>
                        <strong>{{ number_format($package['price'], 0, ',', '.') }}</strong>
                    </div>
                    <p class="udg-note">{{ $package['note'] }}</p>

                    <ul class="udg-list">
                        @foreach ($udgFeatures as $feature)
                            <li>
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                {{ $feature }}
                            </li>
                        @endforeach
                    </ul>

                    <a href="{{ $udgWaLink($orderText) }}" target="_blank" rel="noopener" class="udg-cta">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.03-.52-.07-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.06 2.88 1.21 3.08c.15.2 2.1 3.2 5.08 4.48.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.08 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35zM12.04 21.5h-.01a9.43 9.43 0 0 1-4.8-1.31l-.35-.2-3.57.93.95-3.48-.22-.36a9.41 9.41 0 0 1-1.45-5.03c0-5.2 4.24-9.44 9.45-9.44 2.52 0 4.89.98 6.67 2.77a9.37 9.37 0 0 1 2.76 6.68c0 5.2-4.24 9.44-9.43 9.44zm8.03-17.47A11.3 11.3 0 0 0 12.04.7C5.78.7.68 5.8.68 12.06c0 2 .52 3.95 1.52 5.67L.58 23.3l5.7-1.5a11.33 11.33 0 0 0 5.75 1.47h.01c6.26 0 11.36-5.1 11.36-11.36 0-3.03-1.18-5.89-3.33-8.03z"/></svg>
                        Pesan via WhatsApp
                    </a>
                </article>
            @endforeach
        </div>

        <p class="udg-foot">Undangan dibuat oleh tim Bacirita Wedding & siap dibagikan ke tamu melalui WhatsApp.</p>
    </div>
</section>
