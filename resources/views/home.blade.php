<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Home | Brand Kamu</title>

    <style>
        :root {
            --container: 1200px;
            --text: #111;
            --muted: rgba(17, 17, 17, .65);
            --white: #fff;
            --shadow: 0 10px 30px rgba(0, 0, 0, .15);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, "Apple Color Emoji", "Segoe UI Emoji";
            color: var(--text);
            background: #fff;
            padding-top: 0;
        }

        @media (max-width:720px) {
            body {
                padding-top: 0;
            }
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .container {
            max-width: var(--container);
            margin: 0 auto;
            padding: 0 20px;
        }

        /* ===== Header ===== */
        header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 9999;
            background: rgba(255, 255, 255, 0);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, .12);
            transition: background 0.3s ease, box-shadow 0.3s ease;
        }

        header .header-inner {
            flex-wrap: nowrap;
        }

        header .brand,
        header .actions {
            flex-shrink: 0;
            gap: 12px;
            min-width: 220px;
        }

        header.scrolled {
            background: rgba(255, 255, 255, .98);
            box-shadow: 0 2px 10px rgba(0, 0, 0, .08);
        }

        header nav {
            display: flex !important;
            min-width: 0;
            justify-content: center;
        }

        header .brand-name,
        header .nav-link {
            color: rgba(255, 255, 255, .92) !important;
        }


        header .nav-link:hover {
            border-bottom-color: rgba(0, 0, 0, .35);
        }

        header.is-footer .brand-name,
        header.is-footer .nav-link {
            color: rgba(17, 17, 17, .90) !important;
        }

        header.is-footer .nav-link:hover {
            border-bottom-color: rgba(0, 0, 0, .35);
        }

        header .icon-btn {
            width: 36px;
            height: 36px;
            border-radius: 10px;

            background: transparent !important;
            border: 0 !important;
            box-shadow: none !important;

            display: grid;
            place-items: center;
            padding: 0;
            cursor: pointer;

            color: rgba(255, 255, 255, .92);
            /* saat di hero (header transparan) */
            transition: transform .2s ease, opacity .2s ease;
        }

        header .icon-btn svg {
            width: 20px;
            height: 20px;
            display: block;
        }




        header .icon-btn:hover {
            transform: translateY(-1px);
            opacity: .85;
        }

        header.is-footer .icon-btn {
            color: rgba(17, 17, 17, .90);
        }

        header .icon-btn:focus-visible {
            outline: 2px solid rgba(255, 255, 255, .55);
            outline-offset: 3px;
        }

        header.is-footer .icon-btn:focus-visible {
            outline: 2px solid rgba(0, 0, 0, .25);
        }

        .header-inner {
            height: 72px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        /* Cart badge (HOME) */
        header .cart-wrap {
            position: relative;
            display: inline-block;
        }

        header .cart-badge {
            position: absolute;
            top: -6px;
            right: -6px;
            min-width: 16px;
            height: 16px;
            padding: 0 5px;
            border-radius: 999px;
            background: #111;
            color: #fff;
            font-size: 11px;
            line-height: 16px;
            text-align: center;
            display: none;
            /* akan di-show oleh JS */
            pointer-events: none;
            /* supaya kliknya tembus ke <a> keranjang */
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 160px;
        }

        .logo {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: #e11d2e;
            display: grid;
            place-items: center;
            color: #fff;
            font-weight: 800;
            font-size: 12px;
            letter-spacing: .5px;
        }

        .brand-name {
            font-weight: 700;
            letter-spacing: .5px;
        }

        nav {
            display: flex;
            gap: 26px;
            align-items: center;
            justify-content: center;
            flex: 1;
        }

        .nav-link {
            font-size: 14px;
            letter-spacing: .18em;
            text-transform: uppercase;
            padding: 10px 2px;
            border-bottom: 2px solid transparent;
            color: rgba(0, 0, 0, .85);
            transition: border-color 0.3s ease;
        }

        .nav-link:hover {
            border-bottom-color: rgba(0, 0, 0, .35);
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 180px;
            justify-content: flex-end;
        }

        .icon-btn {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            border: 1px solid rgba(0, 0, 0, .08);
            background: #fff;
            display: grid;
            place-items: center;
            cursor: pointer;
            transition: box-shadow 0.3s ease, transform 0.2s ease;
        }

        .icon-btn:hover {
            box-shadow: 0 6px 16px rgba(0, 0, 0, .10);
            transform: translateY(-1px);
        }

        /* ===== Hero Viewport & Track ===== */
        #heroViewport {
            margin-top: -72px;
            height: 100vh;
            overflow: hidden;
            position: relative;
            margin-top: 0;
        }

        @media (max-width:720px) {
            #heroViewport {
                margin-top: -64px;
                height: calc(100vh - 64px);
            }
        }

        #heroTrack {
            height: 100%;
            will-change: transform;
            transform: translate3d(0, 0, 0);
            transition: transform 1200ms cubic-bezier(0.25, 0.1, 0.25, 1);
        }

        /* ===== Hero Slides ===== */
        .hero-slide {
            position: relative;
            height: 100vh;
            display: flex;
            align-items: flex-start;
            overflow: hidden;
        }


        .hero-slide .hero-link-overlay {
            position: absolute;
            inset: 0;
            z-index: 6;
        }

        .hero-slide .hero-content {
            padding-top: 0;
            /* biar gak ngangkat */
            padding-bottom: 90px;
            /* jarak dari bawah */
            display: flex;
            align-items: flex-end;
            /* pastikan konten nempel bawah */
        }

        /* Geser sedikit ke bawah (angka bisa kamu adjust) */
        .hero-slide .hero-content .container {
            transform: translateY(40px);
            /* ✅ turunkan teks */
        }

        /* Kalau hero offer, biasanya butuh lebih turun sedikit */
        .hero-slide .hero-content.offer-content .container {
            transform: translateY(55px);
        }

        @media (max-width: 720px) {
            .hero-slide {
                height: calc(100vh - 64px);
            }
        }

        @media (max-width: 720px) {
            .hero-slide .hero-content {
                padding-bottom: 70px;
            }

            .hero-slide .hero-content .container {
                transform: translateY(22px);
            }

            .hero-slide .hero-content.offer-content .container {
                transform: translateY(28px);
            }
        }

        .hero-bg {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            transform: scale(1.02);
        }

        .hero-soft {
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(0, 0, 0, .10) 0%, rgba(0, 0, 0, .05) 35%, rgba(0, 0, 0, 0) 70%);
            pointer-events: none;
        }

        .hero-textshade {
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at 18% 78%, rgba(0, 0, 0, .45) 0%, rgba(0, 0, 0, .18) 35%, rgba(0, 0, 0, 0) 62%);
            pointer-events: none;
        }

        .hero-content {
            position: relative;
            width: 100%;
            padding: 72px 0;
            color: #fff;
            text-shadow: 0 1px 6px rgba(0, 0, 0, .18);
            z-index: 7;
            padding-top: 110px;
            padding-bottom: 72px;
            pointer-events: none;
        }

        .hero-content .container {
            max-width: 1100px;
        }

        .hero-kicker {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 999px;
            background: rgba(0, 0, 0, .22);
            backdrop-filter: blur(6px);
            margin-left: 0;
            font-size: 14px;
            margin-bottom: 16px;
        }

        .hero-title {
            font-size: clamp(34px, 5vw, 60px);
            font-weight: 500;
            margin-bottom: 12px;
            letter-spacing: -0.02em;
        }

        .hero-subtitle {
            font-size: 16px;
            line-height: 1.7;
            max-width: 520px;
            opacity: 1;
            color: rgba(255, 255, 255, .92);
        }

        /* ===== Triptych Layout - FIXED ===== */
        .hero-triptych {
            position: absolute;
            inset: 0;
            display: grid;
            grid-template-columns: 1fr minmax(420px, 520px) 1fr;
            gap: 0;
            background: transparent;
        }

        .hero-triptych .panel {
            position: relative;
            background-clip: padding-box;
            background-position: center;
            background-repeat: no-repeat;
            /* PERBAIKAN: Semua panel menggunakan background-size: cover */
            background-size: cover;
        }

        .hero-triptych .panel::after {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, .06);
            pointer-events: none;
        }

        .hero-triptych .side-right::after {
            background: rgba(0, 0, 0, .05);
        }

        .hero-triptych .side-left::after {
            background: rgba(0, 0, 0, .05);
        }

        /* Filter hanya untuk panel side */
        .hero-triptych .panel.side {
            filter: brightness(1.03) contrast(1.03) saturate(1.03);
        }

        .hero-triptych .side-left {
            filter: brightness(1.07) contrast(1.03) saturate(1.03);
        }

        .hero-triptych .side-right {
            filter: brightness(1.05) contrast(1.03) saturate(1.03);
        }

        .hero-kicker:empty,
        .hero-title:empty,
        .hero-subtitle:empty,
        .hero-cta:empty {
            display: none !important;
        }

        .hero-content:has(.hero-kicker:empty):has(.hero-title:empty):has(.hero-subtitle:empty) {
            display: none;
        }

        /* ===== Mobile ===== */
        @media (max-width: 720px) {
            .header-inner {
                height: 64px;
            }

            .actions {
                min-width: auto;
            }

            nav {
                display: none;
            }

            .hero-content {
                padding-top: 96px;
            }

            .hero-triptych {
                grid-template-columns: 1fr;
            }

            .hero-triptych .panel.side {
                display: none;
            }

            .hero-triptych .panel.main {
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
                background-color: transparent;
            }
        }

        /* ===== CTA Button ===== */
        .hero-cta {
            display: inline-block;
            margin-top: 16px;
            padding: 10px 16px;
            border-radius: 10px;
            background: #fff;
            color: #111;
            font-weight: 700;
            font-size: 14px;
            border: 1px solid rgba(0, 0, 0, .12);
            box-shadow: 0 8px 20px rgba(0, 0, 0, .10);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            pointer-events: auto;
            position: relative;
            z-index: 8;
        }

        .hero-cta:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 26px rgba(0, 0, 0, .14);
        }

        /* ===== Offer Triptych Overlay ===== */
        .offer-soft {
            position: absolute;
            inset: 0;
            background: none !important;
            pointer-events: none;
        }

        .offer-soft::before {
            content: "";
            position: absolute;
            top: 0;
            bottom: 0;
            left: 0;
            width: 46%;
            background: linear-gradient(90deg,
                    rgba(0, 0, 0, .50) 0%,
                    rgba(0, 0, 0, .22) 70%,
                    rgba(0, 0, 0, 0) 100%);
            pointer-events: none;
        }

        .offer-textshade {
            position: absolute;
            inset: 0;
            background: none !important;
            pointer-events: none;
        }

        .offer-textshade::before {
            content: "";
            position: absolute;
            top: 0;
            bottom: 0;
            left: 0;
            width: 52%;
            background: radial-gradient(circle at 30% 75%,
                    rgba(0, 0, 0, .55) 0%,
                    rgba(0, 0, 0, .20) 45%,
                    rgba(0, 0, 0, 0) 75%);
            pointer-events: none;
        }

        .offer-nav {
            display: inline-block;
            margin-bottom: 12px;
            font-size: 14px;
            letter-spacing: .18em;
            text-transform: uppercase;
            opacity: .95;
            border-bottom: 2px solid rgba(255, 255, 255, .65);
            padding-bottom: 6px;
        }

        .offer-title {
            font-size: clamp(28px, 4vw, 48px);
            font-weight: 500;
            margin-bottom: 10px;
            color: rgba(255, 255, 255, .95);
        }

        .offer-subtitle {
            font-size: 16px;
            line-height: 1.7;
            max-width: 520px;
            color: rgba(255, 255, 255, .90);
            margin-bottom: 18px;
        }

        .offer-price {
            font-size: 34px;
            font-weight: 800;
            color: #ff2a2a;
            margin-bottom: 10px;
        }

        .offer-oldprice {
            font-size: 16px;
            color: rgba(255, 255, 255, .70);
            text-decoration: line-through;
            margin-bottom: 10px;
            margin-top: -2px;
        }

        .offer-period {
            font-size: 14px;
            color: rgba(255, 255, 255, .85);
            margin-bottom: 16px;
            margin-top: 6px;
        }

        .offer-badge {
            color: #ff2a2a;
            font-weight: 700;
            margin-right: 8px;
        }

        @media (max-width: 720px) {
            .offer-soft::before {
                width: 100%;
                background: linear-gradient(180deg, rgba(0, 0, 0, .55) 0%, rgba(0, 0, 0, .20) 55%, rgba(0, 0, 0, 0) 100%);
            }

            .offer-textshade::before {
                width: 100%;
            }

            .offer-subtitle {
                max-width: 92%;
            }
        }

        /* ===== Footer Slide ===== */
        .footer-slide {
            height: 100%;
            padding-top: 72px;
            box-sizing: border-box;
            display: flex;
            align-items: flex-start;
            background: #fafafa;
            overflow: hidden;
        }

        @media (max-width:720px) {
            .footer-slide {
                height: calc(100vh - 64px);
                padding-top: 64px;
            }
        }

        .footer-inner {
            height: 100%;
            width: 100%;
            padding: 56px 0 28px;
            display: flex;
            flex-direction: column;
            box-sizing: border-box;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 40px;
            margin-bottom: 24px;
        }

        .footer-title {
            font-weight: 800;
            margin-bottom: 16px;
            font-size: 16px;
        }

        .footer-links a {
            display: block;
            padding: 8px 0;
            color: rgba(0, 0, 0, .75);
            font-size: 14px;
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: #000;
        }

        .footer-bottom {
            padding-top: 20px;
            border-top: 1px solid rgba(0, 0, 0, .08);
            color: rgba(0, 0, 0, .60);
            font-size: 13px;
            display: flex;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: auto;
        }

        .section-desc {
            color: var(--muted);
            font-size: 14px;
        }

        /* ===== Floating sidebar menu (4 produk) ===== */
        .mm {
            position: fixed;
            inset: 0;
            z-index: 10000;
            display: none;
        }

        .mm.is-open {
            display: block;
        }

        /* backdrop */
        .mm__backdrop {
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, .38);
            opacity: 0;
            transition: opacity 220ms ease;
        }

        /* panel sidebar yang "mengambang" */
        .mm__panel {
            position: absolute;
            top: 10px;
            bottom: 10px;
            right: 10px;
            width: min(420px, calc(100vw - 20px));
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, .22);
            overflow: hidden;

            display: flex;
            flex-direction: column;

            transform: translateX(110%);
            transition: transform 260ms ease;
        }

        .mm.is-open .mm__backdrop {
            opacity: 1;
        }

        .mm.is-open .mm__panel {
            transform: translateX(0);
        }

        /* Top bar */
        .mm__topbar {
            height: 64px;
            padding: 0 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid rgba(0, 0, 0, .08);
        }

        .mm__brand {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .mm__logo {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: #e11d2e;
            display: grid;
            place-items: center;
            color: #fff;
            font-weight: 800;
            font-size: 10px;
            letter-spacing: .5px;
            flex-shrink: 0;
        }

        .mm__close {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            border: 0;
            background: transparent;
            cursor: pointer;
            font-size: 26px;
            line-height: 1;
            color: rgba(0, 0, 0, .75);
            display: grid;
            place-items: center;
            transition: background .2s ease, transform .2s ease;
        }

        .mm__close:hover {
            background: rgba(0, 0, 0, .06);
            transform: translateY(-1px);
        }

        .mm__content {
            padding: 16px;
            overflow: auto;
        }

        .mm__sectionTitle {
            font-weight: 800;
            font-size: 14px;
            letter-spacing: .08em;
            text-transform: uppercase;
            margin-bottom: 12px;
            color: rgba(0, 0, 0, .85);
        }

        .mm__products {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .mm__product {
            border: 1px solid rgba(0, 0, 0, .08);
            border-radius: 14px;
            background: #fff;
            padding: 10px;
            display: grid;
            gap: 10px;
            transition: box-shadow .25s ease, transform .2s ease;
        }

        .mm__product:hover {
            box-shadow: 0 10px 26px rgba(0, 0, 0, .12);
            transform: translateY(-1px);
        }

        .mm__pimg {
            width: 100%;
            aspect-ratio: 1 / 1;
            background: rgba(0, 0, 0, .04);
            border-radius: 12px;
            overflow: hidden;
        }

        .mm__pimg img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .mm__pname {
            font-weight: 700;
            font-size: 14px;
            text-align: center;
            color: rgba(0, 0, 0, .85);
        }

        @media (max-width: 520px) {
            .mm__products {
                grid-template-columns: 1fr;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .mm__backdrop,
            .mm__panel {
                transition: none !important;
            }
        }

        @media (max-width: 900px) {
            .footer-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 520px) {
            .footer-grid {
                grid-template-columns: 1fr;
            }
        }

        /* === Paksa teks di triptych & offer_triptych jadi kiri-bawah === */
        .hero-slide .hero-content {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            padding: 0 0 90px 0;
            /* jarak dari bawah (atur sesuai selera) */
            display: block;
            /* jangan flex biar nggak ke-center */
        }

        /* container jangan auto-center untuk hero content */
        .hero-slide .hero-content .container {
            margin-left: 60px;
            /* posisi kiri (atur) */
            margin-right: 0;
            max-width: 560px;
            /* supaya teks nggak kepanjangan */
            transform: none;
            /* matikan translate yang bikin geser aneh */
        }

        /* Mobile: rapatin kiri */
        @media (max-width: 720px) {
            .hero-slide .hero-content {
                padding-bottom: 70px;
            }

            .hero-slide .hero-content .container {
                margin-left: 20px;
                max-width: 92%;
            }
        }
    </style>
</head>

<body>
    {{-- HEADER --}}
    <header>
        <div class="container">
            <div class="header-inner">
                <a class="brand" href="{{ route('home') }}">
                    <div class="logo">LOGO</div>
                    <div class="brand-name">Brand Kamu</div>
                </a>

                {{-- NAV (Bayi diganti jadi Keluarga) --}}
                <nav aria-label="Navigasi utama">
                    <a class="nav-link" href="{{ route('home') }}">Wanita</a>
                    <a class="nav-link" href="#">Pria</a>
                    <a class="nav-link" href="#">Anak</a>
                    <a class="nav-link" href="#">Keluarga</a>
                </nav>

                {{-- ACTIONS (placeholder: search, wishlist, account, cart, sidebar/menu) --}}
                <div class="actions">
                    <button class="icon-btn" aria-label="Cari" title="Cari">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                    </button>
                    <a class="icon-btn" href="{{ auth()->check() ? route('wishlist') : route('login') }}"
                        aria-label="Disukai" title="Disukai">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                        </svg>
                    </a>
                    <a class="icon-btn" href="{{ auth()->check() ? route('akun') : route('login') }}" aria-label="Akun"
                        title="Akun">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>
                    </a>
                    <div class="cart-wrap">
                        <a class="icon-btn" href="{{ route('cart') }}" aria-label="Keranjang" title="Keranjang">
                            <!-- SVG keranjang kamu -->
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                            </svg>
                        </a>
                        <span id="cartBadge" class="cart-badge">0</span>
                    </div>
                    <button id="menuBtn" class="icon-btn" type="button" aria-label="Menu" title="Menu"
                        aria-expanded="false" aria-controls="miniMenu">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <main>
        <div id="heroViewport">
            <div id="heroTrack">

                {{-- HERO SLIDES --}}
                @foreach($heroSlides as $slide)
                    <section class="hero-slide {{ !empty($slide['is_footer']) ? 'footer-slide' : '' }}">

                        {{-- OVERLAY LINK: bikin seluruh hero clickable (kecuali footer) --}}
                        @if(empty($slide['plain']) || (($slide['layout'] ?? 'single') !== 'footer'))
                            @if(!empty($slide['link']) || !empty($slide['cta_link']))
                                <a class="hero-link-overlay" href="{{ $slide['link'] ?? $slide['cta_link'] }}"
                                    aria-label="Buka {{ $slide['title'] ?? 'produk' }}"></a>
                            @endif
                        @endif

                        @if(($slide['layout'] ?? 'single') === 'triptych')

                            <div class="hero-triptych">
                                <div class="panel side side-left" aria-hidden="true"
                                    style="background-image:url('{{ asset('images/home/' . ($slide['left'] ?? 'fallback.jpg')) }}')">
                                </div>

                                <div class="panel main" aria-hidden="true"
                                    style="background-image:url('{{ asset('images/home/' . ($slide['main'] ?? 'fallback.jpg')) }}')">
                                </div>

                                <div class="panel side side-right" aria-hidden="true"
                                    style="background-image:url('{{ asset('images/home/' . ($slide['right'] ?? 'fallback.jpg')) }}')">
                                </div>
                            </div>

                            @if(empty($slide['plain']))
                                <div class="hero-soft" aria-hidden="true"></div>
                                <div class="hero-textshade" aria-hidden="true"></div>

                                <div class="hero-content">
                                    <div class="container">
                                        @if(!empty($slide['kicker']))
                                            <div class="hero-kicker">{{ $slide['kicker'] }}</div>
                                        @endif

                                        @if(!empty($slide['title']))
                                            <h1 class="hero-title">{{ $slide['title'] }}</h1>
                                        @endif

                                        @if(!empty($slide['subtitle']))
                                            <p class="hero-subtitle">{{ $slide['subtitle'] }}</p>
                                        @endif

                                        @if(!empty($slide['cta_text']))
                                            {{-- CTA tetap clickable --}}
                                            <a class="hero-cta" href="{{ $slide['cta_link'] ?? ($slide['link'] ?? '#') }}">
                                                {{ $slide['cta_text'] }}
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @endif

                        @elseif(($slide['layout'] ?? 'single') === 'offer_triptych')

                            <div class="hero-triptych">
                                <div class="panel side side-left" aria-hidden="true"
                                    style="background-image:url('{{ asset('images/home/' . ($slide['left'] ?? 'fallback.jpg')) }}')">
                                </div>

                                <div class="panel main" aria-hidden="true"
                                    style="background-image:url('{{ asset('images/home/' . ($slide['main'] ?? 'fallback.jpg')) }}')">
                                </div>

                                <div class="panel side side-right" aria-hidden="true"
                                    style="background-image:url('{{ asset('images/home/' . ($slide['right'] ?? 'fallback.jpg')) }}')">
                                </div>
                            </div>

                            <div class="offer-soft" aria-hidden="true"></div>
                            <div class="offer-textshade" aria-hidden="true"></div>

                            <div class="hero-content offer-content">
                                <div class="container">
                                    @if(!empty($slide['nav']))
                                        <div class="offer-nav">{{ $slide['nav'] }}</div>
                                    @endif

                                    @if(!empty($slide['title']))
                                        <h1 class="offer-title">{{ $slide['title'] }}</h1>
                                    @endif

                                    @if(!empty($slide['subtitle']))
                                        <p class="offer-subtitle">{{ $slide['subtitle'] }}</p>
                                    @endif

                                    @if(!empty($slide['price']))
                                        <div class="offer-price">{{ $slide['price'] }}</div>
                                    @endif

                                    @if(!empty($slide['old_price']))
                                        <div class="offer-oldprice">{{ $slide['old_price'] }}</div>
                                    @endif

                                    @if(!empty($slide['period']))
                                        <div class="offer-period">
                                            <span class="offer-badge">Limited Offers</span>
                                            <span>{{ $slide['period'] }}</span>
                                        </div>
                                    @endif

                                    @if(!empty($slide['cta_text']))
                                        <a class="hero-cta" href="{{ $slide['cta_link'] ?? ($slide['link'] ?? '#') }}">
                                            {{ $slide['cta_text'] }}
                                        </a>
                                    @endif
                                </div>
                            </div>

                        @else

                            {{-- layout single --}}
                            <div class="hero-bg" aria-hidden="true"
                                style="background-image:url('{{ asset('images/home/' . ($slide['image'] ?? 'fallback.jpg')) }}')">
                            </div>

                            <div class="hero-soft" aria-hidden="true"></div>
                            <div class="hero-textshade" aria-hidden="true"></div>

                            <div class="hero-content">
                                <div class="container">
                                    @if(!empty($slide['kicker']))
                                        <div class="hero-kicker">{{ $slide['kicker'] }}</div>
                                    @endif
                                    @if(!empty($slide['title']))
                                        <h1 class="hero-title">{{ $slide['title'] }}</h1>
                                    @endif
                                    @if(!empty($slide['subtitle']))
                                        <p class="hero-subtitle">{{ $slide['subtitle'] }}</p>
                                    @endif
                                </div>
                            </div>

                        @endif
                    </section>
                @endforeach

                {{-- FOOTER AS A SLIDE (HARUS DI DALAM #heroTrack) --}}
                <section class="hero-slide footer-slide" aria-label="Footer">
                    <div class="footer-inner">
                        <div class="container">
                            <div class="footer-grid">
                                <div>
                                    <div class="footer-title">Brand Kamu</div>
                                    <div class="section-desc">
                                        Toko pakaian berbasis web. Tampilan minimalis, fokus ke koleksi.
                                    </div>
                                </div>

                                <div class="footer-links">
                                    <div class="footer-title">Bantuan</div>
                                    <a href="#">FAQ</a>
                                    <a href="#">Pengiriman</a>
                                    <a href="#">Pengembalian</a>
                                </div>

                                <div class="footer-links">
                                    <div class="footer-title">Perusahaan</div>
                                    <a href="#">Tentang</a>
                                    <a href="#">Karier</a>
                                    <a href="#">Kontak</a>
                                </div>

                                <div class="footer-links">
                                    <div class="footer-title">Sosial</div>
                                    <a href="#">Instagram</a>
                                    <a href="#">TikTok</a>
                                    <a href="#">YouTube</a>
                                </div>
                            </div>

                            <div class="footer-bottom">
                                <div>© {{ date('Y') }} Brand Kamu. All rights reserved.</div>
                                <div>Privacy • Terms • Cookies</div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
        <!-- ===== FLOATING MENU (4 produk saja) ===== -->
        <div id="miniMenu" class="mm" aria-hidden="true">
            <div class="mm__backdrop" data-mm-close="1"></div>

            <div class="mm__panel" role="dialog" aria-modal="true" aria-label="Menu Produk">
                <div class="mm__topbar">
                    <div class="mm__brand">
                        <div class="mm__logo">LOGO</div>
                        <div style="font-weight:800;">Brand Kamu</div>
                    </div>

                    <button class="mm__close" type="button" aria-label="Tutup" data-mm-close="1">×</button>
                </div>

                <div class="mm__content">
                    <div class="mm__wrap">
                        <div class="mm__sectionTitle">Produk Wanita</div>

                        <div class="mm__products">
                            <!-- Areumda -->
                            <a class="mm__product" href="/areumda">
                                <div class="mm__pimg">
                                    <img src="{{ asset('images/areumda/areumda-1-white.png') }}" alt="Areumda" />
                                </div>
                                <div class="mm__pname">Areumda</div>
                            </a>

                            <!-- Bianca -->
                            <a class="mm__product" href="/bianca">
                                <div class="mm__pimg">
                                    <img src="{{ asset('images/bianca/bianca-1-grey.png') }}" alt="Bianca" />
                                </div>
                                <div class="mm__pname">Bianca</div>
                            </a>

                            <!-- Chaine -->
                            <a class="mm__product" href="/chaine">
                                <div class="mm__pimg">
                                    <img src="{{ asset('images/chaine/chaine-1-pink.jpg') }}" alt="Chaine" />
                                </div>
                                <div class="mm__pname">Chaine</div>
                            </a>

                            <!-- Daendra -->
                            <a class="mm__product" href="/daendra">
                                <div class="mm__pimg">
                                    <img src="{{ asset('images/daendra/daendra-1-wardah.jpg') }}" alt="Daendra" />
                                </div>
                                <div class="mm__pname">Daendra</div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        (() => {
            const viewport = document.getElementById('heroViewport');
            const track = document.getElementById('heroTrack');
            if (!viewport || !track) return;

            let realSlides = Array.from(track.children);
            if (!realSlides.length) return;

            const TRANS_MS = 1200;

            const realFooterIndex = realSlides.findIndex(el => el.classList.contains('footer-slide'));
            if (realFooterIndex === -1) {
                console.warn('Tidak menemukan .footer-slide di dalam #heroTrack');
                return;
            }

            // Clone untuk infinite loop
            const footerReal = realSlides[realFooterIndex];
            const footerCloneTop = footerReal.cloneNode(true);
            footerCloneTop.setAttribute('data-clone', 'footer');
            track.insertBefore(footerCloneTop, track.firstChild);

            const hero1Real = realSlides[0];
            const hero1CloneBottom = hero1Real.cloneNode(true);
            hero1CloneBottom.setAttribute('data-clone', 'hero1');
            track.appendChild(hero1CloneBottom);

            const slides = Array.from(track.children);
            const headerEl = document.querySelector('header');

            const REAL_START = 1;
            const REAL_FOOTER = realFooterIndex + 1;
            const CLONE_TOP = 0;
            const CLONE_BOTTOM = slides.length - 1;

            let idx = REAL_START;
            let locked = false;
            let acc = 0;
            let lastTs = 0;
            let pendingStep = 0;
            let gateUntil = 0;

            // ===== TUNING UNTUK HP VICTUS 15 =====
            const RESET_GAP = 300;        // Reset akumulasi setelah 300ms tidak ada input

            // Trackpad settings (disesuaikan untuk Victus 15)
            const TH_TRACKPAD = 480;      // Threshold: butuh 480 akumulasi untuk pindah slide
            const CLAMP_TRACKPAD = 180;   // Clamp: maksimal 180 per event (cegah lompat terlalu cepat)
            const COOL_TRACKPAD = 350;    // Cooldown: 350ms setelah slide berpindah

            // Mouse wheel settings
            const COOL_WHEEL = 200;       // Cooldown untuk mouse wheel

            const slideH = () => window.innerHeight;  // ✅ full 100vh

            function apply(animate = true) {
                if (!animate) track.style.transition = 'none';
                track.style.transform = `translate3d(0, ${-idx * slideH()}px, 0)`;

                if (!animate) {
                    track.offsetHeight;
                    track.style.transition = `transform ${TRANS_MS}ms cubic-bezier(0.25, 0.1, 0.25, 1)`;
                }

                syncHeaderColor();
            }

            function syncHeaderColor() {
                const active = slides[idx];
                const isFooter = active && active.classList.contains('footer-slide');
                headerEl && headerEl.classList.toggle('is-footer', !!isFooter);
            }

            function normDelta(e) {
                let d = e.deltaY;
                if (e.deltaMode === 1) d *= 16;
                else if (e.deltaMode === 2) d *= window.innerHeight;
                return d;
            }

            function afterMove() {
                if (idx === CLONE_BOTTOM) {
                    idx = REAL_START;
                    apply(false);
                }
                if (idx === CLONE_TOP) {
                    idx = REAL_FOOTER;
                    apply(false);
                }

                if (pendingStep !== 0) {
                    const step = pendingStep;
                    pendingStep = 0;
                    move(step);
                }
            }

            function lockFor(ms = TRANS_MS) {
                locked = true;
                setTimeout(() => {
                    locked = false;
                    afterMove();
                }, ms);
            }

            function move(step) {
                const next = Math.max(CLONE_TOP, Math.min(CLONE_BOTTOM, idx + step));
                if (next === idx) return false;
                idx = next;
                apply(true);
                lockFor(TRANS_MS);
                return true;
            }

            apply(false);
            syncHeaderColor();

            window.addEventListener('resize', () => apply(false), { passive: true });

            // Wheel event handler
            window.addEventListener('wheel', (e) => {
                const d = normDelta(e);
                const now = Date.now();

                if (Math.abs(d) < 6) return;

                const isWheel = (e.deltaMode === 1) || (Math.abs(d) >= 120);

                // Hanya prevent default jika di dalam viewport hero
                if (e.target.closest('#heroViewport')) {
                    e.preventDefault();
                }

                if (now < gateUntil) return;
                if (locked) return;

                // Mouse wheel: 1 notch = 1 slide
                if (isWheel) {
                    gateUntil = now + COOL_WHEEL;
                    move(d > 0 ? +1 : -1);
                    return;
                }

                // Trackpad: akumulasi
                if (now - lastTs > RESET_GAP) acc = 0;
                lastTs = now;

                const clamped = Math.max(-CLAMP_TRACKPAD, Math.min(CLAMP_TRACKPAD, d));
                acc += clamped;

                if (acc > TH_TRACKPAD) {
                    acc = 0;
                    gateUntil = now + COOL_TRACKPAD;
                    move(+1);
                } else if (acc < -TH_TRACKPAD) {
                    acc = 0;
                    gateUntil = now + COOL_TRACKPAD;
                    move(-1)
                }
            }, { passive: false });

            // Keyboard handler
            window.addEventListener('keydown', (e) => {
                const down = ['ArrowDown', 'PageDown', ' '];
                const up = ['ArrowUp', 'PageUp'];
                const all = [...down, ...up];

                if (!all.includes(e.key)) return;
                e.preventDefault();

                if (locked) {
                    if (down.includes(e.key)) pendingStep = 1;
                    if (up.includes(e.key)) pendingStep = -1;
                    return;
                }

                if (down.includes(e.key)) move(+1);
                if (up.includes(e.key)) move(-1);
            });
        })();
    </script>


    <script>
        (() => {
            const isLoggedIn = {{ auth()->check() ? 'true' : 'false' }};

            const CART_COUNT_KEY = "cartCount";
            const CART_ITEMS_KEY = "cartItems";
            const cartBadge = document.getElementById("cartBadge");
            if (!cartBadge) return;

            function safeParse(json, fallback) {
                try { return JSON.parse(json); } catch { return fallback; }
            }

            function getGuestCount() {
                const direct = parseInt(localStorage.getItem(CART_COUNT_KEY) || "0", 10);
                if (!Number.isNaN(direct) && direct > 0) return direct;
                const items = safeParse(localStorage.getItem(CART_ITEMS_KEY) || "[]", []);
                return items.reduce((a, it) => a + (parseInt(it.qty || 0, 10) || 0), 0);
            }

            function render(count) {
                cartBadge.textContent = count;
                cartBadge.style.display = count > 0 ? "inline-block" : "none";
            }

            async function refreshFromServer() {
                try {
                    const res = await fetch("{{ route('cart.summary') }}", { headers: { "Accept": "application/json" } });
                    if (!res.ok) { render(0); return; }
                    const data = await res.json();
                    render(data.count || 0);
                } catch {
                    render(0);
                }
            }

            if (isLoggedIn) {
                refreshFromServer();
            } else {
                render(getGuestCount());
                window.addEventListener("storage", (e) => {
                    if (e.key === CART_COUNT_KEY || e.key === CART_ITEMS_KEY) render(getGuestCount());
                });
            }
        })();
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const menuBtn = document.getElementById("menuBtn");      // tombol hamburger
            const mm = document.getElementById("miniMenu");

            if (!menuBtn || !mm) return;

            const openMM = () => {
                mm.classList.add("is-open");
                mm.setAttribute("aria-hidden", "false");
                menuBtn.setAttribute("aria-expanded", "true");
                document.body.style.overflow = "hidden";
            };

            const closeMM = () => {
                mm.classList.remove("is-open");
                mm.setAttribute("aria-hidden", "true");
                menuBtn.setAttribute("aria-expanded", "false");
                document.body.style.overflow = "";
            };

            // klik hamburger
            menuBtn.addEventListener("click", (e) => {
                e.preventDefault();
                mm.classList.contains("is-open") ? closeMM() : openMM();
            });

            // klik backdrop / tombol close
            mm.addEventListener("click", (e) => {
                if (e.target?.dataset?.mmClose) closeMM();
            });

            // ESC
            window.addEventListener("keydown", (e) => {
                if (e.key === "Escape" && mm.classList.contains("is-open")) closeMM();
            });
        });
    </script>

</body>

</html>