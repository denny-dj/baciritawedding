<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bacirita Wedding — Segera Hadir Januari 2027</title>
    <meta name="description" content="Bacirita Wedding — Setiap cinta punya cerita. Mari bacirita. Peluncuran resmi situs digital kami pada Januari 2027. Konsultasi awal & amankan tanggal pernikahan 2027 Anda.">
    <meta name="theme-color" content="#000000">

    <!-- Favicon Monogram BW -->
    <link rel="icon" type="image/png" href="logo-bw.png" onerror="this.remove()">

    <!-- Google Fonts: Cormorant Garamond -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400;1,500;1,600&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        serif: ['"Cormorant Garamond"', 'Georgia', 'serif'],
                        sans: ['"Cormorant Garamond"', 'Georgia', 'serif'],
                    },
                    colors: {
                        ink: '#000000',
                        paper: '#FFFFFF',
                        mist: '#F5F5F5',
                    },
                },
            },
        };
    </script>

    <style>
        body {
            font-family: 'Cormorant Garamond', Georgia, serif;
            background-color: #FFFFFF;
            color: #000000;
            -webkit-font-smoothing: antialiased;
            font-feature-settings: "liga" 1, "dlig" 1;
        }

        .eyebrow {
            font-size: 11.5px;
            letter-spacing: 0.26em;
            text-transform: uppercase;
            font-weight: 600;
        }

        /* Tombol Editorial Tajam 1px */
        .btn-editorial {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.65rem;
            padding: 1rem 1.85rem;
            font-size: 12px;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            font-weight: 600;
            border: 1px solid #000000;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            cursor: pointer;
        }
        .btn-dark {
            background-color: #000000;
            color: #FFFFFF;
        }
        .btn-dark:hover {
            background-color: #FFFFFF;
            color: #000000;
        }
        .btn-outline {
            background-color: #FFFFFF;
            color: #000000;
        }
        .btn-outline:hover {
            background-color: #000000;
            color: #FFFFFF;
        }

        /* Input Editorial Garis Bawah */
        .field-editorial {
            width: 100%;
            background: transparent;
            border: 0;
            border-bottom: 1px solid #000000;
            padding: 0.7rem 0;
            font-size: 18px;
            outline: none;
            border-radius: 0;
            transition: border-color 0.2s ease;
        }
        .field-editorial:focus {
            border-bottom-width: 2px;
        }
        .field-editorial::placeholder {
            color: #A3A3A3;
        }

        /* Animasi Masuk Halus */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(18px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .reveal {
            opacity: 0;
            animation: fadeUp 0.9s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.22s; }
        .delay-3 { animation-delay: 0.34s; }
        .delay-4 { animation-delay: 0.46s; }

        /* Tekstur Garis Halus Latar Belakang */
        .editorial-grid-bg {
            background-image: linear-gradient(to right, rgba(0, 0, 0, 0.03) 1px, transparent 1px);
            background-size: 25% 100%;
        }

        @media (prefers-reduced-motion: reduce) {
            .reveal { opacity: 1; animation: none; }
            * { transition-duration: 0.01ms !important; }
        }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-between selection:bg-black selection:text-white editorial-grid-bg">

    <!-- =================================================================
         HEADER MINIMALIS
    ================================================================= -->
    <header class="w-full border-b border-black/15 bg-white/90 backdrop-blur-sm sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-6 lg:px-10 h-[84px] flex items-center justify-between gap-4">
            <!-- Emblem Brand -->
            <a href="#" class="flex items-center gap-3.5 group" aria-label="Bacirita Wedding">
                <img src="logo.png" alt="Bacirita Wedding" class="h-12 sm:h-14 w-auto object-contain"
                     onerror="this.style.display='none'; document.getElementById('fallbackMonogram').classList.remove('hidden');">
                <div id="fallbackMonogram" class="hidden flex items-center gap-3">
                    <span class="w-10 h-10 border border-black flex items-center justify-center text-2xl font-semibold tracking-tighter bg-black text-white">bw</span>
                    <div class="leading-none">
                        <span class="block text-xl font-semibold tracking-wide">Bacirita Wedding</span>
                        <span class="block text-[9.5px] tracking-[0.26em] uppercase text-neutral-500 mt-1">Organizer &amp; Planner</span>
                    </div>
                </div>
            </a>

            <!-- Indikator Peluncuran -->
            <div class="flex items-center gap-3">
                <span class="hidden sm:inline-flex items-center gap-2.5 px-4 py-2 border border-black text-[11px] tracking-[0.22em] uppercase font-semibold bg-white">
                    <span class="w-2 h-2 bg-black animate-pulse"></span>
                    Grand Digital Launch &bull; Januari 2027
                </span>
                <span class="sm:hidden eyebrow !text-[10px] border border-black px-2.5 py-1.5">
                    Januari 2027
                </span>
            </div>
        </div>
    </header>

    <!-- =================================================================
         HERO UTAMA COMING SOON + COUNTDOWN
    ================================================================= -->
    <main class="flex-1 flex flex-col justify-center">
        <section class="max-w-6xl mx-auto w-full px-6 lg:px-10 py-16 md:py-24 text-center">
            <p class="eyebrow text-neutral-500 reveal">
                Wedding Organizer &amp; Planner &mdash; Official Website Launch
            </p>

            <h1 class="reveal delay-1 mt-6 text-5xl sm:text-7xl md:text-8xl lg:text-[6.25rem] font-normal leading-[0.98] tracking-tight text-black">
                Merangkai <em class="italic font-normal">Cerita Baru</em><br class="hidden sm:inline">
                di Januari <em class="italic font-normal">2027.</em>
            </h1>

            <p class="reveal delay-2 mt-8 text-xl sm:text-2xl text-neutral-700 font-normal leading-relaxed max-w-2xl mx-auto">
                Setiap cinta punya cerita. Mari bacirita. Situs digital kami sedang disiapkan dengan penuh ketelitian&mdash;namun konsultasi pernikahan dan pemesanan tanggal untuk musim 2027 tetap terbuka lebih awal.
            </p>

            <!-- HITUNG MUNDUR MENUJU 1 JANUARI 2027 (00:00 WITA) -->
            <div class="reveal delay-3 mt-12 max-w-3xl mx-auto" aria-label="Hitung mundur menuju peluncuran Januari 2027">
                <div class="grid grid-cols-4 border-t border-l border-black bg-white">
                    <div class="border-r border-b border-black py-6 px-2 sm:py-8 sm:px-6">
                        <span id="cdDays" class="block text-4xl sm:text-6xl md:text-7xl font-normal leading-none tabular-nums">00</span>
                        <span class="block eyebrow !text-[10px] sm:!text-[11px] text-neutral-500 mt-3">Hari</span>
                    </div>
                    <div class="border-r border-b border-black py-6 px-2 sm:py-8 sm:px-6">
                        <span id="cdHours" class="block text-4xl sm:text-6xl md:text-7xl font-normal leading-none tabular-nums">00</span>
                        <span class="block eyebrow !text-[10px] sm:!text-[11px] text-neutral-500 mt-3">Jam</span>
                    </div>
                    <div class="border-r border-b border-black py-6 px-2 sm:py-8 sm:px-6">
                        <span id="cdMinutes" class="block text-4xl sm:text-6xl md:text-7xl font-normal leading-none tabular-nums">00</span>
                        <span class="block eyebrow !text-[10px] sm:!text-[11px] text-neutral-500 mt-3">Menit</span>
                    </div>
                    <div class="border-r border-b border-black py-6 px-2 sm:py-8 sm:px-6">
                        <span id="cdSeconds" class="block text-4xl sm:text-6xl md:text-7xl font-normal leading-none tabular-nums">00</span>
                        <span class="block eyebrow !text-[10px] sm:!text-[11px] text-neutral-500 mt-3">Detik</span>
                    </div>
                </div>
                <p id="countdownCaption" class="mt-3 text-sm tracking-wide text-neutral-500 italic">
                    Menuju 01 Januari 2027 &bull; Pukul 00.00 WITA
                </p>
            </div>

            <!-- TOMBOL AKSI UTAMA (WHATSAPP & VIP DATE HOLD 2027) -->
            <div class="reveal delay-4 mt-12 flex flex-col sm:flex-row items-center justify-center gap-4">
                <a id="directWaBtn"
                   href="https://wa.me/6281234567890?text=Halo%20Bacirita%20Wedding%2C%20saya%20ingin%20konsultasi%20awal%20mengenai%20rencana%20pernikahan%20kami%20di%20tahun%202027."
                   target="_blank" rel="noopener"
                   class="btn-editorial btn-dark w-full sm:w-auto">
                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" class="w-4 h-4 shrink-0">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                    </svg>
                    <span>Konsultasi Awal via WhatsApp</span>
                </a>

                <button type="button" onclick="openVipModal()" class="btn-editorial btn-outline w-full sm:w-auto">
                    <span>Amankan Tanggal 2027 (VIP Priority)</span>
                </button>
            </div>
        </section>

        <!-- =================================================================
             STRIP EDITORIAL: 3 PILAR BACIRITA WEDDING
        ================================================================= -->
        <section class="border-t border-black bg-white" aria-label="Filosofi Bacirita Wedding">
            <div class="max-w-7xl mx-auto px-6 lg:px-10 py-14 md:py-16">
                <div class="grid md:grid-cols-3 border-t border-l border-neutral-300">
                    <div class="border-r border-b border-neutral-300 p-7 sm:p-9 bg-white">
                        <span class="eyebrow text-neutral-400">01 &mdash; Mendengar</span>
                        <h2 class="text-3xl font-normal mt-4">Percakapan Pertama</h2>
                        <p class="mt-3 text-lg text-neutral-600 leading-relaxed">
                            Setiap rencana dimulai dari percakapan hangat tentang cerita, nilai keluarga, dan harapan Anda berdua.
                        </p>
                    </div>
                    <div class="border-r border-b border-neutral-300 p-7 sm:p-9 bg-white">
                        <span class="eyebrow text-neutral-400">02 &mdash; Merangkai</span>
                        <h2 class="text-3xl font-normal mt-4">Kurasi &amp; Konsep</h2>
                        <p class="mt-3 text-lg text-neutral-600 leading-relaxed">
                            Konsep acara, vendor rekanan terkurasi, dan alur waktu disusun presisi sesuai karakter pasangan.
                        </p>
                    </div>
                    <div class="border-r border-b border-neutral-300 p-7 sm:p-9 bg-white">
                        <span class="eyebrow text-neutral-400">03 &mdash; Menjaga</span>
                        <h2 class="text-3xl font-normal mt-4">Ketelitian di Hari H</h2>
                        <p class="mt-3 text-lg text-neutral-600 leading-relaxed">
                            Di hari bahagia, tim kami menjaga setiap detail agar Anda dan keluarga dapat menikmati momen sepenuhnya.
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- =================================================================
         FOOTER EDITORIAL + CATATAN ADMIN
    ================================================================= -->
    <footer class="bg-black text-white border-t border-black">
        <div class="max-w-7xl mx-auto px-6 lg:px-10 py-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div>
                <p class="text-2xl font-normal">Bacirita Wedding</p>
                <p class="text-base text-white/65 italic mt-1">Setiap cinta punya cerita. Mari bacirita.</p>
            </div>

            <div class="flex flex-wrap items-center gap-6 eyebrow !text-[11px]">
                <a href="https://instagram.com/baciritawedding" target="_blank" rel="noopener" class="hover:underline underline-offset-4">
                    Instagram @baciritawedding &#8599;
                </a>
                <a href="mailto:hello@baciritawedding.com" class="hover:underline underline-offset-4">
                    hello@baciritawedding.com
                </a>
                <a href="/admin" class="text-white/60 hover:text-white underline underline-offset-4">
                    Akses Admin Panel
                </a>
            </div>
        </div>

        <div class="border-t border-white/15">
            <div class="max-w-7xl mx-auto px-6 lg:px-10 py-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2 text-sm text-white/50">
                <p>&copy; 2026&ndash;2027 Bacirita Wedding. Seluruh hak cipta dilindungi.</p>
                <p class="text-xs text-white/45">
                    Mode Halaman Sementara &bull; Admin dapat mengaktifkan situs penuh kapan saja melalui route utama Laravel.
                </p>
            </div>
        </div>
    </footer>

    <!-- =================================================================
         MODAL VIP PRIORITY: AMANKAN TANGGAL PERNIKAHAN 2027
    ================================================================= -->
    <div id="vipDateModal" class="hidden fixed inset-0 z-50 bg-black/75 backdrop-blur-xs overflow-y-auto p-4 sm:p-8 flex items-center justify-center" role="dialog" aria-modal="true" aria-labelledby="vipModalTitle">
        <div class="bg-white text-black border border-black max-w-xl w-full p-7 sm:p-10 relative shadow-2xl my-auto">
            <div class="flex items-start justify-between gap-4 border-b border-neutral-200 pb-5">
                <div>
                    <p class="eyebrow text-neutral-500">Early Access &bull; Musim 2027</p>
                    <h2 id="vipModalTitle" class="text-3xl sm:text-4xl font-normal mt-1">Amankan Tanggal <em class="italic">2027</em></h2>
                </div>
                <button type="button" onclick="closeVipModal()" class="eyebrow !text-[11px] px-3.5 py-2 border border-black hover:bg-black hover:text-white transition" aria-label="Tutup modal">
                    Tutup
                </button>
            </div>

            <!-- Form Pengajuan -->
            <form id="vipReserveForm" onsubmit="handleVipSubmit(event)" class="mt-7 space-y-6">
                <p class="text-base text-neutral-600 leading-relaxed">
                    Daftarkan rencana tanggal pernikahan Anda lebih awal sebelum peluncuran publik Januari 2027 (kuota terbatas maksimal <strong>2 acara per hari</strong>).
                </p>

                <div>
                    <label for="vipNames" class="eyebrow !text-[10.5px] text-neutral-500">Nama Pasangan *</label>
                    <input id="vipNames" type="text" required placeholder="Contoh: Raka & Nadya" class="field-editorial">
                </div>

                <div class="grid sm:grid-cols-2 gap-6">
                    <div>
                        <label for="vipPhone" class="eyebrow !text-[10.5px] text-neutral-500">Nomor WhatsApp *</label>
                        <input id="vipPhone" type="tel" required placeholder="08xx xxxx xxxx" class="field-editorial">
                    </div>
                    <div>
                        <label for="vipGuests" class="eyebrow !text-[10.5px] text-neutral-500">Perkiraan Jumlah Tamu</label>
                        <input id="vipGuests" type="number" min="20" placeholder="Contoh: 350" class="field-editorial">
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-6">
                    <div>
                        <label for="vipDate" class="eyebrow !text-[10.5px] text-neutral-500">Target Tanggal / Bulan 2027 *</label>
                        <input id="vipDate" type="date" min="2027-01-01" max="2028-12-31" required class="field-editorial">
                    </div>
                    <div>
                        <label for="vipPackage" class="eyebrow !text-[10.5px] text-neutral-500">Kebutuhan Layanan</label>
                        <select id="vipPackage" class="field-editorial bg-white">
                            <option value="Full Wedding Planning">Full Wedding Planning</option>
                            <option value="Intimate Wedding">Intimate Wedding</option>
                            <option value="Day-Of Coordination">Day-Of Coordination</option>
                            <option value="Belum Menentukan (Konsultasi)">Belum Menentukan</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="vipNotes" class="eyebrow !text-[10.5px] text-neutral-500">Catatan / Lokasi Impian</label>
                    <textarea id="vipNotes" rows="2" placeholder="Ceritakan konsep atau kota/venue yang diinginkan" class="field-editorial resize-none"></textarea>
                </div>

                <div class="pt-2">
                    <button type="submit" class="btn-editorial btn-dark w-full">
                        Kirim Permintaan Prioritas 2027
                    </button>
                </div>
            </form>

            <!-- Tampilan Konfirmasi Sukses -->
            <div id="vipSuccessState" class="hidden mt-8 space-y-6">
                <div class="bg-mist border border-black p-6 space-y-2">
                    <p class="eyebrow !text-[10.5px] text-neutral-500">Permintaan Tercatat</p>
                    <h3 class="text-3xl font-normal">Terima Kasih, <span id="confirmCoupleName" class="italic">Pasangan</span></h3>
                    <p class="text-base text-neutral-700 leading-relaxed">
                        Permintaan pengecekan tanggal <strong id="confirmDateText">2027</strong> untuk layanan <strong id="confirmPackageText">Wedding Planning</strong> telah siap diteruskan ke tim admin Bacirita Wedding.
                    </p>
                </div>

                <a id="vipForwardWaLink" href="#" target="_blank" rel="noopener" class="btn-editorial btn-dark w-full">
                    Lanjutkan Konfirmasi ke WhatsApp Admin &#8599;
                </a>

                <button type="button" onclick="resetVipModal()" class="btn-editorial btn-outline w-full">
                    Ubah Data Tanggal
                </button>
            </div>
        </div>
    </div>

    <!-- =================================================================
         SCRIPT HITUNG MUNDUR & INTERAKSI VIP
    ================================================================= -->
    <script>
        (() => {
            'use strict';

            // Nomor WhatsApp Admin Bacirita Wedding (sesuaikan dengan CMS SiteSetting)
            const ADMIN_WA_NUMBER = '6281234567890';

            // Target Peluncuran: 1 Januari 2027 Pukul 00:00:00 WITA (+08:00)
            const LAUNCH_TIMESTAMP = new Date('2027-01-01T00:00:00+08:00').getTime();

            const elDays = document.getElementById('cdDays');
            const elHours = document.getElementById('cdHours');
            const elMinutes = document.getElementById('cdMinutes');
            const elSeconds = document.getElementById('cdSeconds');
            const elCaption = document.getElementById('countdownCaption');

            const pad = (num) => String(num).padStart(2, '0');

            function updateCountdown() {
                const now = Date.now();
                const diff = LAUNCH_TIMESTAMP - now;

                if (diff <= 0) {
                    elDays.textContent = '00';
                    elHours.textContent = '00';
                    elMinutes.textContent = '00';
                    elSeconds.textContent = '00';
                    if (elCaption) {
                        elCaption.textContent = 'Waktu Peluncuran Resmi Telah Tiba — Bacirita Wedding 2027';
                    }
                    return;
                }

                const days = Math.floor(diff / (1000 * 60 * 60 * 24));
                const hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
                const minutes = Math.floor((diff / (1000 * 60)) % 60);
                const seconds = Math.floor((diff / 1000) % 60);

                elDays.textContent = pad(days);
                elHours.textContent = pad(hours);
                elMinutes.textContent = pad(minutes);
                elSeconds.textContent = pad(seconds);
            }

            updateCountdown();
            setInterval(updateCountdown, 1000);

            // Kontrol Modal VIP Priority 2027
            const modal = document.getElementById('vipDateModal');
            const form = document.getElementById('vipReserveForm');
            const successBox = document.getElementById('vipSuccessState');

            window.openVipModal = () => {
                modal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            };

            window.closeVipModal = () => {
                modal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            };

            window.resetVipModal = () => {
                successBox.classList.add('hidden');
                form.classList.remove('hidden');
            };

            window.handleVipSubmit = (e) => {
                e.preventDefault();
                const names = document.getElementById('vipNames').value.trim();
                const phone = document.getElementById('vipPhone').value.trim();
                const guests = document.getElementById('vipGuests').value.trim();
                const rawDate = document.getElementById('vipDate').value;
                const pkg = document.getElementById('vipPackage').value;
                const notes = document.getElementById('vipNotes').value.trim();

                let formattedDate = rawDate;
                if (rawDate) {
                    const [y, m, d] = rawDate.split('-').map(Number);
                    formattedDate = new Date(y, m - 1, d).toLocaleDateString('id-ID', {
                        weekday: 'long',
                        day: 'numeric',
                        month: 'long',
                        year: 'numeric'
                    });
                }

                document.getElementById('confirmCoupleName').textContent = names;
                document.getElementById('confirmDateText').textContent = formattedDate;
                document.getElementById('confirmPackageText').textContent = pkg;

                const waText = [
                    `Halo Bacirita Wedding, kami ingin mengamankan tanggal pernikahan (VIP Priority 2027):`,
                    ``,
                    `• Nama Pasangan: ${names}`,
                    `• No. WhatsApp: ${phone}`,
                    `• Target Tanggal: ${formattedDate}`,
                    `• Layanan: ${pkg}`,
                    guests ? `• Perkiraan Tamu: ± ${guests} orang` : null,
                    notes ? `• Catatan: ${notes}` : null,
                    ``,
                    `Mohon informasi ketersediaan slot pada tanggal tersebut. Terima kasih.`
                ].filter(Boolean).join('\n');

                document.getElementById('vipForwardWaLink').href =
                    `https://wa.me/${ADMIN_WA_NUMBER}?text=${encodeURIComponent(waText)}`;

                form.classList.add('hidden');
                successBox.classList.remove('hidden');
            };

            // Tutup modal saat klik backdrop atau tekan Escape
            modal.addEventListener('click', (e) => {
                if (e.target === modal) closeVipModal();
            });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                    closeVipModal();
                }
            });
        })();
    </script>
</body>
</html>