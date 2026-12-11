{{--
    Bacirita Wedding — PRELOADER (Fitur 9)
    Letakkan TEPAT setelah tag <body> di welcome.blade.php:

        @include('partials.bacirita.preloader')

    Menampilkan logo monogram BW (public/logo-bw.png) lalu fade-out halus setelah halaman siap.
    Pengaman: tetap hilang maksimal 4 detik walau ada aset lambat.
--}}
<div id="bw-preloader" role="status" aria-live="polite" aria-label="Memuat halaman Bacirita Wedding">
    <div>
        <img src="{{ asset('logo-bw.png') }}" alt="Bacirita Wedding" class="bw-pre-logo" width="96" height="96">
        <div class="bw-pre-bar"></div>
        <p class="bw-pre-text">Bacirita Wedding</p>
    </div>
</div>
<script>
    (function () {
        var start = Date.now(), done = false;
        document.documentElement.classList.add('bw-loading');
        function hide() {
            if (done) return;
            done = true;
            var wait = Math.max(0, 700 - (Date.now() - start)); // tampil minimal ±0,7 detik agar tidak "berkedip"
            setTimeout(function () {
                var el = document.getElementById('bw-preloader');
                document.documentElement.classList.remove('bw-loading');
                if (!el) return;
                el.classList.add('is-hidden');
                setTimeout(function () { el.parentNode && el.parentNode.removeChild(el); }, 800);
            }, wait);
        }
        if (document.readyState === 'complete') hide();
        else window.addEventListener('load', hide);
        setTimeout(hide, 4000);
    })();
</script>
