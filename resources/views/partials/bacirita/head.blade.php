{{--
    Bacirita Wedding — HEAD partial (Fitur 9, 10, 11)
    Letakkan di dalam <head> welcome.blade.php, SEBELUM <script> Alpine.js:

        @include('partials.bacirita.head')

    Isi:
    - Favicon & Apple Touch Icon: public/logo-bw.png
    - Font Bodoni Moda + Jost (gaya editorial monokrom)
    - CSS dasar komponen .bw-* (preloader, modal, kalender)
    - Fitur 11: semua tombol/link bertuliskan "Konsultasi" / "Konsultasi Gratis" otomatis diarahkan
      ke WhatsApp admin (tab baru). Jalur #kalender khusus tombol "Booking Tanggal".
      Kecualikan elemen tertentu dengan atribut data-bw-konsultasi="off".
--}}
@php($bwConsultUrl = \App\Support\Bacirita::consultUrl())

<link rel="icon" type="image/png" sizes="96x96" href="{{ asset('favicon-putih.png') }}" media="(prefers-color-scheme: dark)"><link rel="icon" type="image/png" sizes="96x96" href="{{ asset('favicon-tile.png') }}" media="(prefers-color-scheme: light)">
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon-bw.png') }}">
<meta name="theme-color" content="#111111">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:ital,opsz,wght@0,6..96,400..900;1,6..96,400..900&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
    .bw-serif { font-family: 'Bodoni Moda', Georgia, serif; }
    .bw-sans { font-family: 'Jost', ui-sans-serif, system-ui, sans-serif; }
    .bw-eyebrow { font-family: 'Jost', ui-sans-serif, system-ui, sans-serif; font-size: 11px; font-weight: 500; letter-spacing: .38em; text-transform: uppercase; }
    [x-cloak] { display: none !important; }
    .bw-no-scroll { overflow: hidden !important; }
    .bw-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
    .bw-scrollbar::-webkit-scrollbar-thumb { background: rgba(127,127,127,.35); border-radius: 999px; }

    /* ---------- Preloader (Fitur 9) ---------- */
    #bw-preloader { position: fixed; inset: 0; z-index: 9999; display: grid; place-items: center; background: #fff;
        transition: opacity .7s ease, visibility .7s ease; }
    #bw-preloader.is-hidden { opacity: 0; visibility: hidden; pointer-events: none; }
    #bw-preloader .bw-pre-logo { width: 96px; height: 96px; object-fit: contain; animation: bwPreIn 1.1s ease both, bwPrePulse 2.2s ease-in-out 1.1s infinite; }
    #bw-preloader .bw-pre-bar { width: 72px; height: 1px; background: #e5e5e5; margin: 26px auto 0; overflow: hidden; position: relative; }
    #bw-preloader .bw-pre-bar::after { content: ''; position: absolute; inset: 0; width: 40%; background: #111; animation: bwPreBar 1.2s ease-in-out infinite; }
    #bw-preloader .bw-pre-text { margin-top: 14px; font-family: 'Jost', sans-serif; font-size: 10px; letter-spacing: .45em; text-transform: uppercase; color: #777; text-align: center; }
    @keyframes bwPreIn { from { opacity: 0; transform: scale(.9); } to { opacity: 1; transform: none; } }
    @keyframes bwPrePulse { 0%, 100% { transform: scale(1); } 50% { transform: scale(.95); } }
    @keyframes bwPreBar { 0% { left: -40%; } 100% { left: 100%; } }

    /* ---------- Hero (Fitur 7) ---------- */
    @keyframes bwKenBurns { from { transform: scale(1.02); } to { transform: scale(1.12); } }
    .bw-kenburns { animation: bwKenBurns 14s ease-out both; }

    @media (prefers-reduced-motion: reduce) {
        #bw-preloader .bw-pre-logo, #bw-preloader .bw-pre-bar::after, .bw-kenburns { animation: none !important; }
    }
</style>

<script>
    /* Fitur 11 — Tombol "Konsultasi" => WhatsApp admin (tab baru) */
    (function () {
        var WA = @js($bwConsultUrl);
        window.BW_CONSULT_URL = WA;

        function isConsult(el) {
            if (!el || el.getAttribute('data-bw-konsultasi') === 'off') return false;
            if (el.hasAttribute('data-bw-konsultasi')) return true;
            if (el.tagName === 'BUTTON' && (el.type || '').toLowerCase() === 'submit') return false;
            var text = (el.textContent || '').replace(/\s+/g, ' ').trim().toLowerCase();
            return /\bkonsultasi\b/.test(text) && !/(booking|tanggal|kalender|hold)/.test(text) && text.length <= 40;
        }

        function rewrite(root) {
            (root || document).querySelectorAll('a').forEach(function (a) {
                if (!isConsult(a)) return;
                a.setAttribute('href', WA);
                a.setAttribute('target', '_blank');
                a.setAttribute('rel', 'noopener');
                a.setAttribute('data-bw-wa', '1');
            });
        }

        // Pengaman untuk tombol/elemen yang dirender belakangan (Alpine, modal, dsb).
        document.addEventListener('click', function (event) {
            var el = event.target.closest ? event.target.closest('a, button') : null;
            if (!el || el.getAttribute('data-bw-wa') === '1' || !isConsult(el)) return;
            event.preventDefault();
            event.stopImmediatePropagation();
            window.open(WA, '_blank', 'noopener');
        }, true);

        document.addEventListener('DOMContentLoaded', function () { rewrite(); });
        window.addEventListener('load', function () { rewrite(); });
    })();
</script>
