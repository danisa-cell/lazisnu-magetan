<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Super Admin - LAZISNU Magetan</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}?v=2">
    <link rel="stylesheet" href="{{ asset('front/plugins/bootstrap/css/bootstrap.min.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --hitam: #040a07;
            --hijau-gelap: #002917;
            --hijau-nu: #007a3d;
            --hijau-terang: #12b863;
            --emas: #ffc107;
            --emas-lembut: #ffe596;
            --putih: #ffffff;
            --teks-gelap: #0d1f16;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--putih);
            background:
                radial-gradient(circle at 50% 10%, rgba(18, 184, 99, 0.25), transparent 45%),
                radial-gradient(circle at 85% 22%, rgba(255, 193, 7, 0.16), transparent 36%),
                linear-gradient(160deg, var(--hitam) 0%, var(--hijau-gelap) 55%, #020c07 100%);
            position: relative;
            overflow-x: hidden;
            display: flex;
            align-items: center;
            padding: 32px 14px;
        }

        /* Pola geometris Islami bergerak pelan */
        .bg-pola {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            opacity: 0.42;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='76' height='76' viewBox='0 0 76 76'%3E%3Cg fill='none' stroke='%23ffc107' stroke-opacity='0.16' stroke-width='1'%3E%3Crect x='20' y='20' width='36' height='36'/%3E%3Crect x='20' y='20' width='36' height='36' transform='rotate(45 38 38)'/%3E%3Ccircle cx='38' cy='38' r='7'/%3E%3C/g%3E%3C/svg%3E");
            animation: geserPola 40s linear infinite;
        }

        /* Siluet Masjid di bagian bawah layar */
        .siluet-masjid {
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100%;
            height: 150px;
            z-index: 0;
            pointer-events: none;
            opacity: 0.25;
            filter: drop-shadow(0 -6px 24px rgba(18, 184, 99, 0.18));
        }

        /* Untaian benang kelap-kelip di atas */
        .benang-cahaya {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 150px;
            pointer-events: none;
            z-index: 1;
        }

        .titik-kelip {
            animation: kelipBenang 2.6s ease-in-out infinite;
        }

        /* Lentera / Lampu Ramadan gantung */
        .lentera-wrap {
            position: fixed;
            top: 0;
            z-index: 1;
            pointer-events: none;
            transform-origin: top center;
            animation: goyangLentera 4.8s ease-in-out infinite;
        }

        .lentera-kiri { left: 5%; }
        .lentera-kiri-2 { left: 13%; animation-delay: -1.8s; }
        .lentera-kanan { right: 5%; animation-delay: -1.1s; }
        .lentera-kanan-2 { right: 13%; animation-delay: -2.9s; }

        .tali-lentera {
            width: 2px;
            margin: 0 auto;
            background: linear-gradient(to bottom, rgba(255, 193, 7, 0.25), var(--emas));
        }

        .badan-lentera {
            width: 26px;
            height: 38px;
            margin: 0 auto;
            border-radius: 50% 50% 34% 34%;
            border: 1.5px solid #ffd866;
            background: radial-gradient(circle at 50% 42%, #fffbe0 0%, #ffc107 58%, #9e6600 100%);
            box-shadow: 0 0 24px 8px rgba(255, 193, 7, 0.45), 0 0 48px 16px rgba(18, 184, 99, 0.2);
            animation: pendarLampu 3s ease-in-out infinite;
        }

        .badan-lentera.kecil {
            width: 20px;
            height: 30px;
        }

        /* Bulan sabit & bintang */
        .hiasan-bulan {
            position: fixed;
            top: 42px;
            right: 22%;
            width: 68px;
            height: 68px;
            border-radius: 50%;
            box-shadow: -15px 9px 0 0 rgba(255, 224, 130, 0.78);
            transform: rotate(-14deg);
            pointer-events: none;
            z-index: 0;
            animation: ayunBulan 7s ease-in-out infinite;
        }

        .bintang-islami {
            position: fixed;
            color: var(--emas-lembut);
            pointer-events: none;
            z-index: 1;
            user-select: none;
            animation: kelipBenang 3.4s ease-in-out infinite;
        }

        /* Kontainer utama */
        .login-wrapper {
            position: relative;
            z-index: 3;
            width: 100%;
            max-width: 960px;
            margin: 0 auto;
        }

        /* Bingkai luar gradasi hitam + hijau tua + putih dengan bayangan cerah & hitam */
        .kotak-gradasi {
            border-radius: 26px;
            padding: 3px;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.55), rgba(18, 184, 99, 0.8), rgba(255, 193, 7, 0.75));
            box-shadow:
                0 0 45px rgba(18, 184, 99, 0.28),
                0 28px 65px rgba(0, 0, 0, 0.78);
            animation: munculHalus 0.75s ease both;
        }

        .panel-dalam {
            border-radius: 24px;
            overflow: hidden;
            background: linear-gradient(145deg, #030906 0%, #002b18 52%, #074427 100%);
        }

        /* Sisi kiri: Nuansa Islami & Ayat Al-Qur'an */
        .panel-islami {
            padding: 38px 30px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;
            position: relative;
            background:
                radial-gradient(circle at 20% 15%, rgba(18, 184, 99, 0.2), transparent 55%),
                linear-gradient(180deg, rgba(4, 10, 7, 0.45), rgba(0, 38, 21, 0.88));
        }

        .badge-lembaga {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            width: fit-content;
            padding: 7px 15px;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.4px;
            color: var(--emas-lembut);
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 193, 7, 0.38);
        }

        .kartu-ayat {
            background: linear-gradient(160deg, rgba(255, 255, 255, 0.09), rgba(0, 41, 23, 0.55));
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-left: 4px solid var(--emas);
            border-radius: 18px;
            padding: 22px 18px;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.35);
            transition: opacity 0.35s ease;
        }

        .kartu-ayat.fade-out {
            opacity: 0;
        }

        .arab-qurani {
            font-family: 'Amiri', serif;
            direction: rtl;
            color: var(--emas-lembut);
            font-size: 1.65rem;
            line-height: 2;
            text-align: center;
            margin-bottom: 10px;
            text-shadow: 0 2px 16px rgba(255, 193, 7, 0.3);
        }

        .nav-ayat {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 20px;
        }

        .titik-indikator {
            display: flex;
            gap: 6px;
        }

        .titik-indikator button {
            width: 24px;
            height: 6px;
            border: 0;
            border-radius: 99px;
            background: rgba(255, 255, 255, 0.25);
            cursor: pointer;
            transition: all 0.25s ease;
            padding: 0;
        }

        .titik-indikator button.aktif {
            width: 34px;
            background: var(--emas);
        }

        .btn-ganti-ayat {
            background: rgba(255, 255, 255, 0.1);
            color: var(--putih);
            border: 1px solid rgba(255, 255, 255, 0.26);
            border-radius: 999px;
            padding: 6px 14px;
            font-size: 0.76rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-ganti-ayat:hover {
            background: var(--emas);
            color: var(--teks-gelap);
            border-color: var(--emas);
        }

        /* Sisi kanan: Kotak Form gradasi putih -> kehijauan lembut */
        .panel-form {
            background: linear-gradient(165deg, #ffffff 0%, #f1faf5 52%, #d9efe3 100%);
            color: var(--teks-gelap);
            padding: 40px 34px;
            border-radius: 22px;
            margin: 12px;
            border: 1.5px solid rgba(255, 255, 255, 0.9);
            box-shadow:
                0 0 34px rgba(18, 184, 99, 0.36),
                0 18px 42px rgba(0, 0, 0, 0.65),
                inset 0 2px 10px rgba(255, 255, 255, 0.95);
        }

        /* Logo besar di atas panel form */
        .logo-login {
            display: block;
            width: auto;
            height: 110px;
            max-width: 100%;
            margin: 0 auto 12px;
            object-fit: contain;
            filter: drop-shadow(0 4px 8px rgba(0, 77, 38, 0.18));
        }

        .judul-login {
            font-weight: 800;
            font-size: 1.48rem;
            letter-spacing: 0.3px;
            background: linear-gradient(90deg, #031a0f, #007a3d);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 4px;
        }

        .subjudul-login {
            color: #3f584a;
            font-size: 0.86rem;
            font-weight: 600;
        }

        .garis-pemisah-nu {
            height: 3.5px;
            width: 68px;
            margin: 12px auto 24px;
            border-radius: 99px;
            background: linear-gradient(90deg, var(--hijau-nu), var(--emas));
        }

        .form-label-nu {
            font-size: 0.82rem;
            font-weight: 700;
            color: var(--hijau-gelap);
            margin-bottom: 6px;
        }

        .input-nu {
            border: 1.5px solid #bdd8c9;
            border-radius: 12px;
            padding: 11px 14px;
            font-size: 0.92rem;
            background-color: rgba(255, 255, 255, 0.94);
            color: var(--teks-gelap);
            transition: all 0.2s ease;
        }

        .input-nu:focus {
            border-color: var(--hijau-nu);
            box-shadow: 0 0 0 3.5px rgba(0, 122, 61, 0.18);
            background-color: var(--putih);
            color: var(--teks-gelap);
        }

        .btn-intip {
            border: 1.5px solid #bdd8c9;
            border-left: 0;
            border-radius: 0 12px 12px 0;
            background: rgba(255, 255, 255, 0.94);
            color: #2f4d3d;
            font-size: 0.78rem;
            font-weight: 700;
            padding: 0 13px;
            cursor: pointer;
        }

        .btn-intip:hover {
            background: #e3f3ea;
            color: var(--hijau-gelap);
        }

        .input-group .input-nu.dengan-tombol {
            border-radius: 12px 0 0 12px;
        }

        .btn-masuk-nu {
            border: 0;
            border-radius: 12px;
            padding: 13px 18px;
            font-weight: 800;
            font-size: 0.95rem;
            letter-spacing: 0.3px;
            color: var(--putih);
            background: linear-gradient(135deg, #041c10 0%, #006b35 55%, #10a85b 100%);
            box-shadow: 0 10px 24px rgba(0, 77, 38, 0.36);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .btn-masuk-nu:hover {
            color: var(--emas-lembut);
            transform: translateY(-2px);
            box-shadow: 0 14px 28px rgba(0, 41, 23, 0.48);
        }

        .link-beranda {
            color: var(--hijau-gelap);
            font-weight: 700;
            font-size: 0.82rem;
            text-decoration: none;
        }

        .link-beranda:hover {
            color: var(--hijau-nu);
            text-decoration: underline;
        }

        @keyframes munculHalus {
            from { opacity: 0; transform: translateY(18px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes geserPola {
            from { background-position: 0 0; }
            to { background-position: 152px 152px; }
        }

        @keyframes goyangLentera {
            0%, 100% { transform: rotate(4deg); }
            50% { transform: rotate(-4deg); }
        }

        @keyframes pendarLampu {
            0%, 100% { filter: brightness(1); }
            50% { filter: brightness(1.22); }
        }

        @keyframes kelipBenang {
            0%, 100% { opacity: 0.25; transform: scale(0.85); }
            50% { opacity: 1; transform: scale(1.25); }
        }

        @keyframes ayunBulan {
            0%, 100% { transform: rotate(-14deg) translateY(0); }
            50% { transform: rotate(-8deg) translateY(8px); }
        }

        /* =========================================
           RESPONSIVE LOGIN
           Desktop: dua kolom
           Tablet & HP: panel ditumpuk vertikal
        ========================================= */

        /* Laptop/desktop: skala tampilan setara zoom browser 75% */
        @media (min-width: 992px) {
            html {
                zoom: 0.75;
            }

            body {
                /* dibagi 0.75 supaya tetap setinggi layar penuh setelah di-zoom */
                min-height: calc(100vh / 0.75);
                background-attachment: fixed;
            }
        }

        /* Mencegah elemen melebar keluar layar */
        html,
        body {
            width: 100%;
            max-width: 100%;
        }

        img,
        svg {
            max-width: 100%;
        }

        .login-wrapper,
        .kotak-gradasi,
        .panel-dalam,
        .panel-form {
            min-width: 0;
        }

        /* Tablet dan layar di bawah desktop */
        @media (max-width: 991.98px) {
            body {
                min-height: 100vh;
                min-height: 100svh;
                padding: 28px 18px;
                align-items: center;
            }

            .login-wrapper {
                width: 100%;
                max-width: 620px;
            }

            /* Susun panel kiri dan kanan ke bawah */
            .login-wrapper .panel-dalam > .row {
                display: flex;
                flex-direction: column;
                margin-left: 0;
                margin-right: 0;
            }

            .login-wrapper .panel-dalam > .row > .col-md-6 {
                flex: 0 0 100%;
                width: 100%;
                max-width: 100%;
                padding-left: 0;
                padding-right: 0;
            }

            .panel-islami {
                height: auto;
                padding: 28px 26px;
            }

            .panel-form {
                width: auto;
                margin: 10px;
                padding: 32px 28px;
            }

            .kartu-ayat {
                margin-top: 18px !important;
            }
        }

        /* Smartphone */
        @media (max-width: 767.98px) {
            body {
                padding: 18px 12px;
                align-items: flex-start;
            }

            .login-wrapper {
                width: 100%;
                max-width: 480px;
                margin: auto;
            }

            .kotak-gradasi {
                border-radius: 20px;
                padding: 2px;
            }

            .panel-dalam {
                border-radius: 18px;
            }

            .panel-islami {
                padding: 22px 18px;
            }

            .badge-lembaga {
                max-width: 100%;
                font-size: 10px;
                padding: 6px 11px;
                gap: 6px;
            }

            .kartu-ayat {
                padding: 16px 13px;
                border-radius: 14px;
            }

            .arab-qurani {
                font-size: 1.35rem;
                line-height: 1.9;
            }

            .nav-ayat {
                gap: 10px;
                flex-wrap: wrap;
                margin-top: 16px;
            }

            .titik-indikator {
                gap: 5px;
            }

            .titik-indikator button {
                width: 20px;
            }

            .titik-indikator button.aktif {
                width: 30px;
            }

            .btn-ganti-ayat {
                font-size: 11px;
                padding: 6px 11px;
            }

            .panel-form {
                margin: 8px;
                padding: 26px 18px;
                border-radius: 16px;
            }

            .logo-login {
                height: 82px;
                margin-bottom: 10px;
            }

            .judul-login {
                font-size: 1.22rem;
            }

            .subjudul-login {
                font-size: 0.78rem;
            }

            .garis-pemisah-nu {
                margin: 12px auto 20px;
            }

            .input-nu {
                min-width: 0;
                font-size: 16px !important;
                padding: 12px;
            }

            .input-group {
                width: 100%;
                flex-wrap: nowrap;
            }

            .input-group .form-control {
                min-width: 0;
                width: 1%;
                flex: 1 1 auto;
            }

            .input-group-append {
                display: flex;
            }

            .btn-intip {
                font-size: 12px;
                padding: 0 11px;
                white-space: nowrap;
            }

            .btn-masuk-nu {
                padding: 13px;
                font-size: 14px;
            }

            .link-beranda {
                font-size: 11px;
            }

            .lentera-kiri-2,
            .lentera-kanan-2,
            .hiasan-bulan {
                display: none;
            }

            .benang-cahaya {
                height: 90px;
            }

            .siluet-masjid {
                opacity: 0.2;
            }
        }

        /* Smartphone dengan lebar sangat kecil */
        @media (max-width: 380px) {
            body {
                padding: 14px 8px;
            }

            .panel-islami {
                padding: 18px 14px;
            }

            .panel-form {
                padding: 22px 14px;
            }

            .judul-login {
                font-size: 1.08rem;
            }

            .logo-login {
                height: 72px;
            }

            .arab-qurani {
                font-size: 1.2rem;
            }

            .badge-lembaga {
                font-size: 9px;
            }

            .nav-ayat {
                justify-content: space-between;
            }
        }

        /* Layar pendek agar form tetap bisa di-scroll */
        @media (max-height: 650px) and (max-width: 991.98px) {
            body {
                align-items: flex-start;
                padding-top: 14px;
                padding-bottom: 14px;
            }

            .panel-islami {
                padding-top: 18px;
                padding-bottom: 18px;
            }

            .panel-form {
                padding-top: 22px;
                padding-bottom: 22px;
            }

            .logo-login {
                height: 65px;
            }
        }

        /* Hormati pengaturan pengurangan animasi perangkat */
        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                scroll-behavior: auto !important;
            }
        }
    </style>
</head>

<body>
    <!-- Latar Pola Geometris -->
    <div class="bg-pola"></div>

    <!-- Untaian Benang Kelap-Kelip Atas -->
    <svg class="benang-cahaya" viewBox="0 0 1440 150" preserveAspectRatio="none">
        <path d="M0,18 Q180,82 360,24 T720,28 T1080,24 T1440,18" fill="none" stroke="rgba(255, 214, 102, 0.35)" stroke-width="1.5"/>
        <circle class="titik-kelip" cx="120" cy="44" r="3.5" fill="#ffe596" style="animation-delay:0s"/>
        <circle class="titik-kelip" cx="240" cy="50" r="3" fill="#7cf5b4" style="animation-delay:.6s"/>
        <circle class="titik-kelip" cx="360" cy="24" r="4" fill="#ffc107" style="animation-delay:1.2s"/>
        <circle class="titik-kelip" cx="500" cy="52" r="3.5" fill="#ffffff" style="animation-delay:.4s"/>
        <circle class="titik-kelip" cx="620" cy="48" r="3" fill="#ffe596" style="animation-delay:1.6s"/>
        <circle class="titik-kelip" cx="820" cy="48" r="3.5" fill="#7cf5b4" style="animation-delay:.9s"/>
        <circle class="titik-kelip" cx="960" cy="50" r="3" fill="#ffc107" style="animation-delay:1.9s"/>
        <circle class="titik-kelip" cx="1180" cy="46" r="3.5" fill="#ffffff" style="animation-delay:.3s"/>
        <circle class="titik-kelip" cx="1320" cy="42" r="4" fill="#ffe596" style="animation-delay:1.4s"/>
    </svg>

    <!-- Lampu / Lentera Ramadan Gantung -->
    <div class="lentera-wrap lentera-kiri">
        <div class="tali-lentera" style="height: 68px;"></div>
        <div class="badan-lentera"></div>
    </div>

    <div class="lentera-wrap lentera-kiri-2">
        <div class="tali-lentera" style="height: 44px;"></div>
        <div class="badan-lentera kecil"></div>
    </div>

    <div class="lentera-wrap lentera-kanan">
        <div class="tali-lentera" style="height: 74px;"></div>
        <div class="badan-lentera"></div>
    </div>

    <div class="lentera-wrap lentera-kanan-2">
        <div class="tali-lentera" style="height: 46px;"></div>
        <div class="badan-lentera kecil"></div>
    </div>

    <!-- Bulan & Bintang -->
    <div class="hiasan-bulan"></div>
    <span class="bintang-islami" style="top:18%; left:22%; font-size:15px;">✦</span>
    <span class="bintang-islami" style="top:32%; right:19%; font-size:18px; animation-delay:1.1s;">✦</span>
    <span class="bintang-islami" style="bottom:26%; left:10%; font-size:14px; animation-delay:2s;">✦</span>
    <span class="bintang-islami" style="bottom:22%; right:12%; font-size:17px; animation-delay:2.7s;">✦</span>

    <!-- Siluet Masjid di Latar Bawah: tanpa balok horizontal -->
    <svg class="siluet-masjid" viewBox="0 0 1440 210" preserveAspectRatio="none" aria-hidden="true">
        <g fill="#0b5e36">
            <path d="M90 210 V95 L102 65 L114 95 V210 Z"/>
            <path d="M230 210 V165 C230 115 285 82 325 52 C365 82 420 115 420 165 V210 Z"/>
            <path d="M560 210 V165 C560 128 605 102 635 80 C665 102 710 128 710 165 V210 Z"/>
            <path d="M730 210 V72 L742 40 L754 72 V210 Z"/>
            <path d="M890 210 V165 C890 110 950 74 995 42 C1040 74 1100 110 1100 165 V210 Z"/>
            <path d="M1270 210 V88 L1282 58 L1294 88 V210 Z"/>
        </g>
    </svg>

    <div class="login-wrapper">
        <div class="kotak-gradasi">
            <div class="panel-dalam">
                <div class="row no-gutters align-items-stretch">

                    <!-- Sisi Kiri: Ayat Al-Qur'an & Identitas Lembaga -->
                    <div class="col-md-6">
                        <div class="panel-islami">
                            <div>
                                <div class="badge-lembaga">
                                    <span>☪</span>
                                    <span>NU CARE - LAZISNU MAGETAN</span>
                                </div>

                                <div class="kartu-ayat mt-4" id="kartuAyat">
                                    <div class="arab-qurani" id="teksArab">
                                        خُذْ مِنْ اَمْوَالِهِمْ صَدَقَةً تُطَهِّرُهُمْ وَتُزَكِّيْهِمْ بِهَا
                                    </div>

                                    <p class="mb-2 small text-center" style="color: #eef7f1; line-height: 1.7;" id="teksArti">
                                        “Ambillah zakat dari sebagian harta mereka, dengan zakat itu kamu membersihkan dan menyucikan mereka.”
                                    </p>

                                    <div class="text-center">
                                        <span class="badge badge-warning text-dark px-3 py-1 font-weight-bold" id="teksSurat">
                                            QS. At-Taubah: 103
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="nav-ayat">
                                <div class="titik-indikator" id="indikatorAyat">
                                    <button type="button" class="aktif" data-index="0" aria-label="Ayat 1"></button>
                                    <button type="button" data-index="1" aria-label="Ayat 2"></button>
                                    <button type="button" data-index="2" aria-label="Ayat 3"></button>
                                </div>

                                <button type="button" class="btn-ganti-ayat" id="btnGantiAyat">
                                    Ganti Ayat →
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Sisi Kanan: Form Login -->
                    <div class="col-md-6 d-flex">
                        <div class="panel-form w-100 d-flex flex-column justify-content-center">
                            <div class="text-center">
                                <img src="{{ asset('images/logo1.png') }}?v=2" alt="Logo LAZISNU" class="logo-login">

                                <div class="judul-login">SUPER ADMIN LAZISNU</div>
                                <div class="subjudul-login">PCNU Kabupaten Magetan</div>
                                <div class="garis-pemisah-nu"></div>
                            </div>

                            @if($errors->any())
                                <div class="alert alert-danger small py-2 px-3" style="border-radius: 10px;">
                                    {{ $errors->first() }}
                                </div>
                            @endif

                            <form method="POST" action="{{ route('admin.login.submit') }}">
                                @csrf

                                <div class="form-group">
                                    <label class="form-label-nu" for="emailInput">Email</label>
                                    <input
                                        id="emailInput"
                                        type="email"
                                        name="email"
                                        class="form-control input-nu"
                                        value="{{ old('email') }}"
                                        placeholder="adminlaziznu@gmail.com"
                                        required
                                        autofocus
                                    >
                                </div>

                                <div class="form-group">
                                    <label class="form-label-nu" for="passwordInput">Password</label>

                                    <div class="input-group">
                                        <input
                                            id="passwordInput"
                                            type="password"
                                            name="password"
                                            class="form-control input-nu dengan-tombol"
                                            placeholder="Masukkan password"
                                            required
                                        >

                                        <div class="input-group-append">
                                            <button type="button" class="btn-intip" id="togglePassword">
                                                Lihat
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mb-3 small">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="rememberMe" name="remember">

                                        <label class="custom-control-label" style="color: #2f4b3c;" for="rememberMe">
                                            Ingat sesi
                                        </label>
                                    </div>

                                    <a href="{{ url('/') }}" class="link-beranda">← Ke Beranda</a>
                                </div>

                                <button type="submit" class="btn btn-masuk-nu btn-block">
                                    Masuk Dashboard
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script>
        const daftarAyat = [
            {
                arab: 'خُذْ مِنْ اَمْوَالِهِمْ صَدَقَةً تُطَهِّرُهُمْ وَتُزَكِّيْهِمْ بِهَا',
                arti: '“Ambillah zakat dari sebagian harta mereka, dengan zakat itu kamu membersihkan dan menyucikan mereka.”',
                surat: 'QS. At-Taubah: 103'
            },
            {
                arab: 'وَاَقِيْمُوا الصَّلٰوةَ وَاٰتُوا الزَّكٰوةَ وَارْكَعُوْا مَعَ الرّٰكِعِيْنَ',
                arti: '“Dan laksanakanlah salat, tunaikanlah zakat, dan rukuklah beserta orang-orang yang rukuk.”',
                surat: 'QS. Al-Baqarah: 43'
            },
            {
                arab: 'مَثَلُ الَّذِيْنَ يُنْفِقُوْنَ اَمْوَالَهُمْ فِيْ سَبِيْلِ اللّٰهِ كَمَثَلِ حَبَّةٍ',
                arti: '“Perumpamaan orang yang menginfakkan hartanya di jalan Allah seperti sebutir biji yang menumbuhkan tujuh tangkai...”',
                surat: 'QS. Al-Baqarah: 261'
            }
        ];

        let idxAktif = 0;

        const kartuAyat = document.getElementById('kartuAyat');
        const teksArab = document.getElementById('teksArab');
        const teksArti = document.getElementById('teksArti');
        const teksSurat = document.getElementById('teksSurat');
        const tombolTitik = document.querySelectorAll('#indikatorAyat button');

        function tampilkanAyat(index) {
            idxAktif = (index + daftarAyat.length) % daftarAyat.length;
            kartuAyat.classList.add('fade-out');

            setTimeout(() => {
                const item = daftarAyat[idxAktif];

                teksArab.textContent = item.arab;
                teksArti.textContent = item.arti;
                teksSurat.textContent = item.surat;

                tombolTitik.forEach((btn, i) => {
                    btn.classList.toggle('aktif', i === idxAktif);
                });

                kartuAyat.classList.remove('fade-out');
            }, 220);
        }

        document.getElementById('btnGantiAyat').addEventListener('click', () => {
            tampilkanAyat(idxAktif + 1);
        });

        tombolTitik.forEach(btn => {
            btn.addEventListener('click', () => {
                tampilkanAyat(Number(btn.dataset.index));
            });
        });

        setInterval(() => {
            tampilkanAyat(idxAktif + 1);
        }, 7000);

        const pwdInput = document.getElementById('passwordInput');
        const togglePwd = document.getElementById('togglePassword');

        togglePwd.addEventListener('click', () => {
            const isPwd = pwdInput.type === 'password';
            pwdInput.type = isPwd ? 'text' : 'password';
            togglePwd.textContent = isPwd ? 'Sembunyi' : 'Lihat';
        });
    </script>
</body>
</html>