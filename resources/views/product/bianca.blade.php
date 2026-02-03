<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Bianca | Brand Kamu</title>

    <style>
        :root {
            --container: 1240px;
            --text: #111;
            --muted: rgba(17, 17, 17, .65);
            --line: rgba(0, 0, 0, .10);
            --bg: #fff;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0
        }

        body {
            font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial;
            color: var(--text);
            background: var(--bg);
        }

        a {
            color: inherit;
            text-decoration: none
        }

        .container {
            max-width: var(--container);
            margin: 0 auto;
            padding: 0 20px
        }

        /* Header */
        header {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: #fff;
            border-bottom: 1px solid var(--line);
        }

        .header-inner {
            height: 72px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px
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
            min-width: 180px
        }

        .logo {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: #e11d2e;
            color: #fff;
            font-weight: 800;
            font-size: 12px;
            display: grid;
            place-items: center
        }

        nav {
            display: flex;
            gap: 28px;
            justify-content: center;
            flex: 1;
            letter-spacing: .18em;
            text-transform: uppercase;
            font-size: 14px
        }

        nav a {
            padding: 10px 2px;
            border-bottom: 2px solid transparent
        }

        nav a:hover {
            border-bottom-color: rgba(0, 0, 0, .25)
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 220px;
            justify-content: flex-end
        }

        .icon-btn {
            appearance: none;
            border: 0;
            background: transparent;
            box-shadow: none;
            cursor: pointer;
            width: 28px;
            height: 32px;
            padding: 0;
            border-radius: 999px;
            display: grid;
            place-items: center;
            transition: background .15s ease, transform .15s ease;
        }

        .icon-btn:hover {
            background: rgba(0, 0, 0, .05);
            transform: translateY(-1px)
        }

        .icon-btn:active {
            transform: translateY(0);
            background: rgba(0, 0, 0, .08)
        }

        .actions svg {
            width: 18px;
            height: 18px;
            display: block;
            color: #111
        }

        .cart-wrap {
            position: relative
        }

        .cart-badge {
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
        }

        /* Page */
        .page {
            padding: 28px 0 60px
        }

        .product-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 420px;
            gap: 34px;
            align-items: start
        }

        /* Gallery 5 kotak (sama seperti areumda final kamu) */
        .product-gallery {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: clamp(24px, 2.7vw, 40px);
            grid-auto-rows: clamp(660px, 93vh, 1215px);
        }

        .product-tile {
            position: relative;
            overflow: hidden;
            border-radius: 18px;
            background: #f2f2f2
        }

        .product-tile img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block
        }

        .product-tile.tile-5 {
            grid-column: 1/2;
            min-height: clamp(687px, 93vh, 1294px);
        }

        /* Right panel */
        .panel {
            position: sticky;
            top: 92px
        }

        .title {
            font-size: 22px;
            font-weight: 700;
            line-height: 1.25;
            margin-bottom: 10px
        }

        .meta {
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 14px
        }

        .section {
            padding: 16px 0;
            border-top: 1px solid var(--line)
        }

        .section:first-of-type {
            border-top: 0;
            padding-top: 0
        }

        .label {
            font-size: 13px;
            color: var(--muted);
            margin-bottom: 10px
        }

        .swatches {
            display: flex;
            flex-wrap: wrap;
            gap: 10px
        }

        .swatch {
            width: 34px;
            height: 34px;
            border-radius: 999px;
            border: 1px solid rgba(0, 0, 0, .18);
            cursor: pointer;
            background: var(--c);
        }

        .swatch[aria-pressed="true"] {
            outline: 2px solid #111;
            outline-offset: 2px
        }

        .sizes {
            display: flex;
            flex-wrap: wrap;
            gap: 10px
        }

        .size-btn {
            min-width: 44px;
            height: 44px;
            padding: 0 10px;
            border: 1px solid rgba(0, 0, 0, .25);
            background: #fff;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 700;
        }

        .size-btn[aria-pressed="true"] {
            background: #111;
            color: #fff;
            border-color: #111
        }

        .price {
            font-size: 34px;
            font-weight: 900;
            margin: 12px 0 6px
        }

        .status {
            color: var(--muted);
            font-size: 13px
        }

        .buy-row {
            display: grid;
            grid-template-columns: 160px 1fr;
            gap: 14px;
            align-items: center;
            margin-top: 18px
        }

        .qty {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border: 1px solid rgba(0, 0, 0, .18);
            border-radius: 999px;
            padding: 8px 10px;
            height: 48px;
        }

        .qty button {
            width: 36px;
            height: 36px;
            border-radius: 999px;
            border: 0;
            background: transparent;
            cursor: pointer;
            font-size: 18px
        }

        .qty span {
            font-weight: 800;
            min-width: 24px;
            text-align: center
        }

        .btn-primary {
            height: 48px;
            border-radius: 999px;
            border: 1px solid #111;
            background: #111;
            color: #fff;
            font-weight: 900;
            letter-spacing: .02em;
            cursor: pointer;
        }

        .btn-primary:hover {
            opacity: .92
        }

        .btn-ghost {
            width: 100%;
            height: 46px;
            margin-top: 12px;
            border-radius: 999px;
            border: 1px solid rgba(0, 0, 0, .20);
            background: #fff;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-weight: 800;
        }

        .btn-ghost svg.wish-icon {
            width: 16px;
            height: 16px;
            flex: 0 0 16px;
            display: block;
        }

        .btn-ghost.is-on .wish-icon {
            fill: #e11d2e;
            stroke: #e11d2e;
        }

        .btn-ghost.is-on .wish-text {
            content: none;
        }

        /* optional: ubah tulisan saat sudah di wishlist */
        .btn-ghost.is-on .wish-text::after {
            content: "SUDAH DI WISHLIST";
        }

        .btn-ghost.is-on .wish-text {
            font-weight: 800;
        }

        .note {
            margin-top: 10px;
            font-size: 12px;
            color: var(--muted)
        }

        /* ===== Cart Modal (Uniqlo-like) ===== */
        .cart-modal {
            position: fixed;
            inset: 0;
            z-index: 3000;
            display: none;
        }

        .cart-modal.is-open {
            display: block;
        }

        .cart-modal__backdrop {
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, .25);
        }

        .cart-modal__panel {
            position: absolute;
            right: 18px;
            top: 18px;
            width: min(980px, calc(100vw - 36px));
            max-height: calc(100vh - 36px);
            background: #fff;
            border-radius: 10px;
            overflow: auto;
            box-shadow: 0 20px 60px rgba(0, 0, 0, .20);
        }

        .cart-modal__top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 22px;
            border-bottom: 1px solid rgba(0, 0, 0, .10);
        }

        .cart-modal__topText {
            font-size: 18px;
            font-weight: 500;
        }

        .cart-modal__close {
            border: 0;
            background: transparent;
            cursor: pointer;
            font-size: 26px;
            line-height: 1;
            padding: 0 6px;
        }

        .cart-modal__summary {
            padding: 16px 22px 4px;
        }

        .cart-modal__total {
            font-weight: 800;
            font-size: 18px;
            margin-bottom: 6px;
        }

        .cart-modal__ship {
            color: rgba(0, 0, 0, .65);
            font-size: 14px;
        }

        .cart-modal__title {
            padding: 10px 22px 14px;
            font-size: 42px;
            font-weight: 500;
            letter-spacing: -0.02em;
        }

        .cart-modal__rail {
            padding: 0 22px 12px;
            display: grid;
            grid-auto-flow: column;
            grid-auto-columns: minmax(220px, 1fr);
            gap: 18px;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
        }

        .cart-modal__rail::-webkit-scrollbar {
            height: 10px;
        }

        .cart-modal__rail::-webkit-scrollbar-thumb {
            background: rgba(0, 0, 0, .15);
            border-radius: 999px;
        }


        .rec-card {
            scroll-snap-align: start;
            border-radius: 10px;
            overflow: hidden;
        }

        .rec-card__img {
            width: 100%;
            height: 280px;
            object-fit: cover;
            display: block;
            background: #f2f2f2;
        }

        .rec-card__row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 2px 0;
        }

        .rec-dots {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .rec-dot {
            width: 16px;
            height: 16px;
            border-radius: 999px;
            border: 1px solid rgba(0, 0, 0, .18);
            background: var(--c);
        }

        .rec-wish {
            width: 28px;
            height: 28px;
            display: grid;
            place-items: center;
            border: 0;
            background: transparent;
            cursor: pointer;
        }

        .rec-wish svg {
            width: 18px;
            height: 18px;
        }

        .rec-card__meta {
            color: rgba(0, 0, 0, .65);
            font-size: 14px;
            padding-top: 8px;
        }

        .rec-card__name {
            font-size: 20px;
            font-weight: 500;
            padding: 6px 0;
            line-height: 1.2;
        }

        .rec-card__price {
            font-size: 20px;
            font-weight: 900;
            padding-bottom: 12px;
        }

        .cart-modal__actions {
            position: sticky;
            bottom: 0;
            background: #fff;
            padding: 16px 22px 18px;
            border-top: 1px solid rgba(0, 0, 0, .10);
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .cart-modal__btn {
            height: 64px;
            border-radius: 999px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            letter-spacing: .02em;
            border: 1px solid #111;
            text-decoration: none;
        }

        .cart-modal__btn--primary {
            background: #111;
            color: #fff;
        }

        .cart-modal__btn--ghost {
            background: #fff;
            color: #111;
            cursor: pointer;
        }

        @media (max-width: 720px) {
            .cart-modal__panel {
                right: 10px;
                left: 10px;
                width: auto;
            }

            .cart-modal__title {
                font-size: 28px;
            }

            .rec-card__img {
                height: 240px;
            }

            .cart-modal__actions {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width:1020px) {
            .product-grid {
                grid-template-columns: 1fr
            }

            .panel {
                position: relative;
                top: auto
            }
        }

        @media (max-width:560px) {
            nav {
                display: none
            }

            .header-inner {
                height: 64px
            }

            .panel {
                top: auto
            }
        }

        @media (max-width:768px) {
            .product-gallery {
                grid-template-columns: 1fr;
                grid-auto-rows: clamp(502px, 106vh, 1154px)
            }

            .product-tile.tile-5 {
                grid-column: auto;
                min-height: clamp(547px, 106vh, 1306px)
            }
        }
    </style>
</head>

<body>
    <header>
        <div class="container">
            <div class="header-inner">
                <a class="brand" href="{{ route('home') }}">
                    <div class="logo">LOGO</div>
                    <div style="font-weight:800;letter-spacing:.5px;">Brand Kamu</div>
                </a>

                <nav aria-label="Navigasi utama">
                    <a href="{{ route('home') }}">WANITA</a>
                    <a href="#">PRIA</a>
                    <a href="#">ANAK</a>
                    <a href="#">KELUARGA</a>
                </nav>

                <div class="actions">
                    <button class="icon-btn" aria-label="Cari" title="Cari">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor">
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
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                            </svg>
                        </a>
                        <span id="cartBadge" class="cart-badge">0</span>
                    </div>

                    <button id="menuBtn" class="icon-btn" type="button" aria-label="Menu" title="Menu"
                        aria-expanded="false" aria-controls="megaMenu">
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

    <!-- ===== MEGA MENU (no-scroll layout like Uniqlo) ===== -->
    <div id="megaMenu" class="mega" aria-hidden="true">
        <div class="mega__backdrop" data-mega-close="1"></div>

        <div class="mega__panel" role="dialog" aria-modal="true" aria-label="Menu Bianca">
            <div class="mega__topbar">
                <div class="mega__search" role="search">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.6"
                        stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                    <input id="megaSearchBianca" type="text" placeholder="Apa yang Anda cari?"
                        aria-label="Cari di Bianca" />
                </div>

                <button class="mega__close" type="button" aria-label="Tutup" data-mega-close="1">x</button>
            </div>

            <div class="mega__content">
                <div class="mega__title">Varian Warna Bianca</div>

                <div class="mega__grid">
                    <!-- Sesuaikan daftar ini dengan swatches di Bianca -->
                    <a class="mega__item" href="/bianca-white" data-name="White" data-slug="white"><span
                            class="mega__dot" style="--c:#ffffff"></span><span class="mega__label">White</span></a>
                    <a class="mega__item" href="/bianca-grey" data-name="Grey" data-slug="grey"><span class="mega__dot"
                            style="--c:#b8b8b8"></span><span class="mega__label">Grey</span></a>
                    <a class="mega__item" href="/bianca-black" data-name="Black" data-slug="black"><span
                            class="mega__dot" style="--c:#111111"></span><span class="mega__label">Black</span></a>
                    <a class="mega__item" href="/bianca-brown" data-name="Brown" data-slug="brown"><span
                            class="mega__dot" style="--c:#6b4f2a"></span><span class="mega__label">Brown</span></a>

                    <a class="mega__item" href="/bianca-army" data-name="Army" data-slug="army"><span class="mega__dot"
                            style="--c:#2f3a2f"></span><span class="mega__label">Army</span></a>
                    <a class="mega__item" href="/bianca-denim" data-name="Denim" data-slug="denim"><span
                            class="mega__dot" style="--c:#4a6fa8"></span><span class="mega__label">Denim</span></a>
                    <a class="mega__item" href="/bianca-yellow" data-name="Yellow" data-slug="yellow"><span
                            class="mega__dot" style="--c:#f5d547"></span><span class="mega__label">Yellow</span></a>
                    <a class="mega__item" href="/bianca-matcha" data-name="Matcha" data-slug="matcha"><span
                            class="mega__dot" style="--c:#7cb342"></span><span class="mega__label">Matcha</span></a>

                    <a class="mega__item" href="/bianca-red" data-name="Red" data-slug="red"><span class="mega__dot"
                            style="--c:#e11d2e"></span><span class="mega__label">Red</span></a>
                    <a class="mega__item" href="/bianca-navy" data-name="Navy" data-slug="navy"><span class="mega__dot"
                            style="--c:#1f2a44"></span><span class="mega__label">Navy</span></a>
                    <a class="mega__item" href="/bianca-olive" data-name="Olive" data-slug="olive"><span
                            class="mega__dot" style="--c:#556b2f"></span><span class="mega__label">Olive</span></a>
                    <a class="mega__item" href="/bianca-pink" data-name="Pink" data-slug="pink"><span class="mega__dot"
                            style="--c:#f3a6b5"></span><span class="mega__label">Pink</span></a>

                    <a class="mega__item" href="/bianca-purple" data-name="Purple" data-slug="purple"><span
                            class="mega__dot" style="--c:#6a4c93"></span><span class="mega__label">Purple</span></a>
                    <a class="mega__item" href="/bianca-skyblue" data-name="Sky Blue" data-slug="sky-blue"><span
                            class="mega__dot" style="--c:#8ecae6"></span><span class="mega__label">Sky Blue</span></a>
                    <a class="mega__item" href="/bianca-violet" data-name="Violet" data-slug="violet"><span
                            class="mega__dot" style="--c:#7f00ff"></span><span class="mega__label">Violet</span></a>
                </div>
            </div>
        </div>
    </div>


    <main class="page">
        <div class="container">
            <div class="product-grid">

                <!-- LEFT: Gallery -->
                <section class="product-gallery" aria-label="Galeri produk">

                    <!-- 1 (berubah sesuai warna) -->
                    <div class="product-tile">
                        <img id="img1" src="{{ asset('images/bianca/bianca-1-white.png') }}" alt="Bianca 1">
                    </div>

                    <!-- 2 -->
                    <div class="product-tile">
                        <img src="{{ asset('images/bianca/bianca-2.png') }}" alt="Bianca 2">
                    </div>

                    <!-- 3 -->
                    <div class="product-tile">
                        <img src="{{ asset('images/bianca/bianca-3.png') }}" alt="Bianca 3">
                    </div>

                    <!-- 4 -->
                    <div class="product-tile">
                        <img src="{{ asset('images/bianca/bianca-4.png') }}" alt="Bianca 4">
                    </div>

                    <!-- 5 (kiri bawah saja) -->
                    <div class="product-tile tile-5">
                        <img src="{{ asset('images/bianca/bianca-5.jpg') }}" alt="Bianca 5">
                    </div>

                </section>

                <!-- RIGHT: Details -->
                <aside class="panel" aria-label="Detail produk">
                    <div class="title">Bianca</div>
                    <div class="meta">Dress • Koleksi Eksklusif</div>

                    <div class="section">
                        <div class="label">Warna: <b id="colorLabel">White</b></div>
                        <div class="swatches" id="swatches">
                            <button class="swatch" style="--c:#ffffff" data-color="White" aria-pressed="true"
                                title="White"></button>
                            <button class="swatch" style="--c:#b8b8b8" data-color="Grey" aria-pressed="false"
                                title="Grey"></button>
                            <button class="swatch" style="--c:#111111" data-color="Black" aria-pressed="false"
                                title="Black"></button>
                            <button class="swatch" style="--c:#8b5a2b" data-color="Brown" aria-pressed="false"
                                title="Brown"></button>

                            <!-- WARNA LAIN -->
                            <button class="swatch" style="--c:#1f3a2e" data-color="Army" aria-pressed="false"
                                title="Army"></button>
                            <button class="swatch" style="--c:#1f4ed8" data-color="Denim" aria-pressed="false"
                                title="Denim"></button>
                            <button class="swatch" style="--c:#f2c94c" data-color="Yellow" aria-pressed="false"
                                title="Yellow"></button>
                            <button class="swatch" style="--c:#6f8f6b" data-color="Matcha" aria-pressed="false"
                                title="Matcha"></button>
                            <button class="swatch" style="--c:#d11a2a" data-color="Red" aria-pressed="false"
                                title="Red"></button>
                            <button class="swatch" style="--c:#0b1f4b" data-color="Navy" aria-pressed="false"
                                title="Navy"></button>
                            <button class="swatch" style="--c:#556b2f" data-color="Olive" aria-pressed="false"
                                title="Olive"></button>
                            <button class="swatch" style="--c:#ff7aa2" data-color="Pink" aria-pressed="false"
                                title="Pink"></button>
                            <button class="swatch" style="--c:#7b61ff" data-color="Purple" aria-pressed="false"
                                title="Purple"></button>
                            <button class="swatch" style="--c:#79b8ff" data-color="Sky Blue" aria-pressed="false"
                                title="Sky Blue"></button>
                            <button class="swatch" style="--c:#8f3cff" data-color="Violet" aria-pressed="false"
                                title="Violet"></button>
                        </div>
                    </div>

                    <div class="section">
                        <div class="label">Ukuran:</div>
                        <div class="sizes" id="sizes">
                            <button class="size-btn" data-size="XS" aria-pressed="false">XS</button>
                            <button class="size-btn" data-size="S" aria-pressed="false">S</button>
                            <button class="size-btn" data-size="M" aria-pressed="true">M</button>
                            <button class="size-btn" data-size="L" aria-pressed="false">L</button>
                            <button class="size-btn" data-size="XL" aria-pressed="false">XL</button>
                            <button class="size-btn" data-size="XXL" aria-pressed="false">XXL</button>
                            <button class="size-btn" data-size="3XL" aria-pressed="false">3XL</button>
                        </div>
                        <div class="note">Klik “Ukuran” hanya UI dulu (logika stok bisa ditambah nanti).</div>
                    </div>

                    <div class="section">
                        <div class="price">Rp499.000</div>
                        <div class="status">Stok tersedia</div>

                        <div class="buy-row">
                            <div class="qty" aria-label="Jumlah">
                                <button id="qtyMinus" type="button" aria-label="Kurangi">-</button>
                                <span id="qtyVal">1</span>
                                <button id="qtyPlus" type="button" aria-label="Tambah">+</button>
                            </div>

                            <button id="addToCart" class="btn-primary" type="button">TAMBAHKAN KE KERANJANG</button>
                        </div>
                        <button id="wishlistBtn" class="btn-ghost js-wishlist-btn" type="button" aria-pressed="false">
                            <svg class="wish-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                            </svg>
                            <span class="wish-text">TAMBAHKAN KE WISHLIST</span>
                        </button>
                        <div class="note">Wishlist: diarahkan ke register/login (logika tidak dibuat sesuai permintaan).
                        </div>
                    </div>
                </aside>

            </div>
        </div>
    </main>

    <!-- ===== ADD TO CART MODAL (Uniqlo-like) ===== -->
    <div id="cartModal" class="cart-modal" aria-hidden="true">
        <div class="cart-modal__backdrop" data-close="1"></div>

        <div class="cart-modal__panel" role="dialog" aria-modal="true" aria-label="Produk ditambahkan ke keranjang">
            <div class="cart-modal__top">
                <div class="cart-modal__topText">
                    Produk ditambahkan ke keranjang Anda
                </div>
                <button class="cart-modal__close" type="button" aria-label="Tutup" data-close="1">x</button>
            </div>

            <div class="cart-modal__summary">
                <div class="cart-modal__total" id="cartModalTotal">
                    Total pesanan: 0 produk Rp0
                </div>
                <div class="cart-modal__ship" id="cartModalShip">
                    Memenuhi syarat untuk pengiriman gratis.
                </div>
            </div>

            <div class="cart-modal__title">Frequently Bought Together</div>

            <div class="cart-modal__rail" id="cartModalRail" aria-label="Rekomendasi produk">
                <!-- cards di-inject via JS -->
            </div>

            <div class="cart-modal__actions">
                <a class="cart-modal__btn cart-modal__btn--primary" href="/cart">LIHAT KERANJANG</a>
                <button class="cart-modal__btn cart-modal__btn--ghost" type="button" data-close="1">
                    LANJUT BELANJA
                </button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            // =========================
            // LOGIN FLAG (blade)
            // =========================
            const isLoggedIn = {{ auth()->check() ? 'true' : 'false' }};

            // =========================
            // CONFIG PRODUK (Bianca)
            // =========================
            const CURRENT_PRODUCT_ID = "bianca";
            const CURRENT_PRODUCT = {
                id: "bianca",
                name: "Bianca Dress",
                price: 499000,
                href: "/bianca",
                imgFallback: "{{ asset('images/bianca/bianca-1-grey.png') }}"
            };

            // =========================
            // Produk rekomendasi (modal)
            // =========================
            const PRODUCTS = {
                areumda: {
                    id: "areumda",
                    name: "Areumda Dress",
                    price: 499000,
                    href: "/areumda",
                    img: "{{ asset('images/areumda/areumda-1-white.png') }}",
                    dots: ["#ffffff", "#b8b8b8", "#8b5a2b", "#f2c94c", "#6f8f6b"]
                },
                bianca: {
                    id: "bianca",
                    name: "Bianca Dress",
                    price: 499000,
                    href: "/bianca",
                    img: "{{ asset('images/bianca/bianca-1-black.png') }}",
                    dots: ["#b8b8b8", "#000000", "#8b5a2b", "#1f3a5f", "#ffffff"]
                },
                chaine: {
                    id: "chaine",
                    name: "Chaine Dress",
                    price: 499000,
                    href: "/chaine",
                    img: "{{ asset('images/chaine/chaine-1-grey.png') }}",
                    dots: ["#b8b8b8", "#6b4f3a", "#7bbf7a", "#d8d3c7", "#f0a6b6"]
                },
                daendra: {
                    id: "daendra",
                    name: "Daendra Dress",
                    price: 499000,
                    href: "/daendra",
                    img: "{{ asset('images/daendra/daendra-1-pink.jpg') }}",
                    dots: ["#b8b8b8", "#b03060", "#2f5aa5", "#d7c6b2", "#f3b1c6"]
                }
            };

            // =========================
            // Guest cart (localStorage)
            // =========================
            const CART_ITEMS_KEY = "cartItems";
            const CART_COUNT_KEY = "cartCount";
            const FREE_SHIP_MIN = 699000;

            const safeJSON = (s, fallback) => { try { return JSON.parse(s); } catch { return fallback; } };
            const fmtIDR = (n) => new Intl.NumberFormat("id-ID").format(n || 0);

            const getGuestItems = () => safeJSON(localStorage.getItem(CART_ITEMS_KEY) || "[]", []);
            const setGuestItems = (items) => {
                localStorage.setItem(CART_ITEMS_KEY, JSON.stringify(items));
                const totalQty = items.reduce((s, x) => s + (x.qty || 0), 0);
                localStorage.setItem(CART_COUNT_KEY, String(totalQty));
            };
            const getGuestCount = () => {
                const n = parseInt(localStorage.getItem(CART_COUNT_KEY) || "0", 10);
                return Number.isFinite(n) ? n : 0;
            };

            // =========================
            // Elements
            // =========================
            const cartBadge = document.getElementById("cartBadge");
            const addBtn = document.getElementById("addToCart");
            const img1 = document.getElementById("img1");

            // variants
            const swatchesEl = document.getElementById("swatches");
            const sizesEl =
                document.getElementById("sizes") ||
                document.querySelector("[data-sizes]") ||
                document.querySelector(".sizes");
            const colorLabelEl = document.getElementById("colorLabel");

            // qty
            const qtyVal =
                document.getElementById("qtyVal") ||
                document.querySelector("[data-qty-value]");
            const qtyMinus =
                document.getElementById("qtyMinus") ||
                document.querySelector('[data-qty="minus"]') ||
                document.querySelector(".qty-minus");
            const qtyPlus =
                document.getElementById("qtyPlus") ||
                document.querySelector('[data-qty="plus"]') ||
                document.querySelector(".qty-plus");

            // modal
            const modal = document.getElementById("cartModal");
            const rail = document.getElementById("cartModalRail");
            const totalEl = document.getElementById("cartModalTotal");
            const shipEl = document.getElementById("cartModalShip");

            // wishlist button (pakai id lama/baru)
            const wishBtn =
                document.getElementById("wishlistBtn") ||
                document.getElementById("addToWishlist") ||
                document.querySelector(".js-wishlist");
            const wishLabelEl =
                wishBtn?.querySelector(".wish-text") || // kalau kamu punya span khusus text
                wishBtn; // fallback: tombolnya sendiri

            // simpan label awal (biar aman)
            const WISH_LABEL_DEFAULT =
                wishBtn?.getAttribute("data-label-default") ||
                (wishLabelEl ? wishLabelEl.textContent.trim() : "TAMBAHKAN KE WISHLIST");

            // set attribute biar konsisten walau reload/partial
            wishBtn?.setAttribute("data-label-default", WISH_LABEL_DEFAULT);

            // =========================
            // Small helpers
            // =========================
            const renderBadge = (count) => {
                if (!cartBadge) return;
                cartBadge.textContent = count;
                cartBadge.style.display = count > 0 ? "inline-block" : "none";
            };

            const setPressed = (groupEl, selector, activeBtn) => {
                if (!groupEl) return;
                groupEl.querySelectorAll(selector).forEach(btn => {
                    btn.setAttribute("aria-pressed", btn === activeBtn ? "true" : "false");
                });
            };

            const getQty = () => {
                const n = parseInt(qtyVal?.textContent || "1", 10);
                return Number.isFinite(n) ? Math.max(1, n) : 1;
            };

            const setQty = (n) => {
                const next = Math.max(1, n);
                if (qtyVal) qtyVal.textContent = String(next);
                const qtyInput = document.querySelector('input[name="qty"], #qtyInput');
                if (qtyInput) qtyInput.value = String(next);
            };

            const getSelectedColor = () =>
                document.querySelector('#swatches .swatch[aria-pressed="true"]')?.getAttribute("data-color") ||
                colorLabelEl?.textContent?.trim() ||
                null;

            const getSelectedSize = () =>
                sizesEl?.querySelector('[aria-pressed="true"]')?.getAttribute("data-size") ||
                sizesEl?.querySelector('[aria-pressed="true"]')?.dataset?.size ||
                null;

            const getImgSrc = () => (img1?.src ? img1.src : CURRENT_PRODUCT.imgFallback);

            // =========================
            // COLOR -> IMG (Bianca)
            // =========================
            const normColor = (s) => String(s || "").trim().toLowerCase().replace(/[\s\-_]+/g, "");

            const COLOR_IMG = {
                army: "{{ asset('images/bianca/bianca-1-army.png') }}",
                black: "{{ asset('images/bianca/bianca-1-black.png') }}",
                brown: "{{ asset('images/bianca/bianca-1-brown.png') }}",
                denim: "{{ asset('images/bianca/bianca-1-denim.png') }}",
                grey: "{{ asset('images/bianca/bianca-1-grey.png') }}",
                matcha: "{{ asset('images/bianca/bianca-1-matcha.png') }}",
                navy: "{{ asset('images/bianca/bianca-1-navy.png') }}",
                olive: "{{ asset('images/bianca/bianca-1-olive.png') }}",
                pink: "{{ asset('images/bianca/bianca-1-pink.png') }}",
                purple: "{{ asset('images/bianca/bianca-1-purple.png') }}",
                red: "{{ asset('images/bianca/bianca-1-red.png') }}",
                skyblue: "{{ asset('images/bianca/bianca-1-skyblue.png') }}",
                violet: "{{ asset('images/bianca/bianca-1-violet.png') }}",
                white: "{{ asset('images/bianca/bianca-1-white.png') }}",
                yellow: "{{ asset('images/bianca/bianca-1-yellow.png') }}"
            };

            const applyColor = (colorRaw) => {
                const key = normColor(colorRaw);
                const src = COLOR_IMG[key] || CURRENT_PRODUCT.imgFallback;
                if (colorLabelEl) colorLabelEl.textContent = colorRaw;
                if (img1) img1.src = src;
            };

            img1?.addEventListener("error", () => {
                if (!img1) return;
                if (img1.src !== CURRENT_PRODUCT.imgFallback) img1.src = CURRENT_PRODUCT.imgFallback;
            });

            // =========================
            // VARIANT EVENTS
            // =========================
            swatchesEl?.addEventListener("click", (e) => {
                const btn = e.target.closest(".swatch");
                if (!btn) return;

                e.preventDefault();
                const color = btn.getAttribute("data-color") || "Grey";
                setPressed(swatchesEl, ".swatch", btn);
                applyColor(color);
                // setelah default swatch & size ter-set
                refreshWish();

            });

            sizesEl?.addEventListener("click", (e) => {
                const btn = e.target.closest(".size-btn, [data-size]");
                if (!btn) return;

                e.preventDefault();
                setPressed(sizesEl, ".size-btn, [data-size]", btn);

                const sizeValue = btn.getAttribute("data-size") || btn.dataset.size || btn.textContent.trim();
                const sizeInput = document.querySelector('input[name="size"], #sizeInput');
                if (sizeInput) sizeInput.value = sizeValue;
                // setelah default swatch & size ter-set
                refreshWish();
            });

            qtyMinus?.addEventListener("click", (e) => { e.preventDefault(); setQty(getQty() - 1); });
            qtyPlus?.addEventListener("click", (e) => { e.preventDefault(); setQty(getQty() + 1); });
            setQty(getQty());

            // default swatch & size
            (() => {
                const defaultColorBtn =
                    swatchesEl?.querySelector('.swatch[aria-pressed="true"]') ||
                    swatchesEl?.querySelector('.swatch[data-color="Grey"]') ||
                    swatchesEl?.querySelector(".swatch");

                if (defaultColorBtn) {
                    setPressed(swatchesEl, ".swatch", defaultColorBtn);
                    applyColor(defaultColorBtn.getAttribute("data-color") || "Grey");
                } else {
                    applyColor("Grey");
                }

                const defaultSizeBtn =
                    sizesEl?.querySelector('[aria-pressed="true"]') ||
                    sizesEl?.querySelector('[data-size="M"]') ||
                    sizesEl?.querySelector(".size-btn, [data-size]");

                if (defaultSizeBtn) setPressed(sizesEl, ".size-btn, [data-size]", defaultSizeBtn);
            })();
            // setelah default swatch & size ter-set
            refreshWish();


            // =========================
            // SERVER CART (badge + add)
            // =========================
            const refreshBadgeFromServer = async () => {
                try {
                    const res = await fetch("{{ route('cart.summary') }}", { headers: { "Accept": "application/json" } });
                    if (!res.ok) return;
                    const data = await res.json();
                    renderBadge(data.count || 0);
                } catch { }
            };

            const addToCartServer = async (payload) => {
                const res = await fetch("{{ route('cart.add') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "Accept": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify(payload)
                });

                const ct = res.headers.get("content-type") || "";
                if (!ct.includes("application/json")) {
                    window.location.href = "{{ route('login') }}";
                    return null;
                }
                return res.json();
            };

            // =========================
            // GUEST CART (add + totals)
            // =========================
            const addToCartGuest = (qty) => {
                const items = getGuestItems();
                const color = getSelectedColor() || "Default";
                const size = getSelectedSize() || "M";
                const imgSrc = getImgSrc();

                const key = `${CURRENT_PRODUCT_ID}__${color}__${size}`;
                const existing = items.find(x => x.key === key);

                if (existing) {
                    existing.qty += qty;
                    existing.img = imgSrc;
                } else {
                    items.push({
                        key,
                        id: CURRENT_PRODUCT_ID,
                        name: CURRENT_PRODUCT.name,
                        color,
                        size,
                        price: CURRENT_PRODUCT.price,
                        qty,
                        img: imgSrc,
                        href: CURRENT_PRODUCT.href
                    });
                }

                setGuestItems(items);
                return items;
            };

            const guestTotals = (items) => {
                const totalQty = items.reduce((s, x) => s + (x.qty || 0), 0);
                const totalPrice = items.reduce((s, x) => s + (x.qty || 0) * (x.price || 0), 0);
                return { totalQty, totalPrice };
            };

            // =========================
            // MODAL
            // =========================
            const recommendedFor = () =>
                Object.keys(PRODUCTS).filter(id => id !== CURRENT_PRODUCT_ID).map(id => PRODUCTS[id]);

            const cardHTML = (p) => {
                const dots = (p.dots || []).slice(0, 5).map(c => `<span class="rec-dot" style="--c:${c}"></span>`).join("");
                return `
      <div class="rec-card">
        <a href="${p.href}" aria-label="Buka ${p.name}">
          <img class="rec-card__img" src="${p.img}" alt="${p.name}">
        </a>
        <div class="rec-card__row">
          <div class="rec-dots">${dots}</div>
          <button class="rec-wish" type="button" title="Wishlist (butuh login)"
            onclick="window.location.href='{{ route('login') }}'">
            <svg class="wish-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
              stroke-width="1.5" stroke="currentColor" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
            </svg>
          </button>
        </div>
        <div class="rec-card__meta">Uniseks, XS-3XL</div>
        <div class="rec-card__name">${p.name}</div>
        <div class="rec-card__price">Rp${fmtIDR(p.price)}</div>
      </div>
    `;
            };

            const openModalWithTotals = (totalQty, totalPrice) => {
                if (!modal || !rail || !totalEl || !shipEl) return;

                totalEl.textContent = `Total pesanan: ${totalQty} produk Rp${fmtIDR(totalPrice)}`;
                shipEl.textContent = (totalPrice >= FREE_SHIP_MIN)
                    ? "Memenuhi syarat untuk pengiriman gratis."
                    : `Belanja Rp${fmtIDR(FREE_SHIP_MIN - totalPrice)} lagi untuk gratis ongkir.`;

                rail.innerHTML = recommendedFor().map(cardHTML).join("");

                modal.classList.add("is-open");
                modal.setAttribute("aria-hidden", "false");
                document.body.style.overflow = "hidden";
            };

            const closeModal = () => {
                if (!modal) return;
                modal.classList.remove("is-open");
                modal.setAttribute("aria-hidden", "true");
                document.body.style.overflow = "";
            };

            modal?.addEventListener("click", (e) => { if (e.target?.dataset?.close) closeModal(); });
            window.addEventListener("keydown", (e) => { if (e.key === "Escape") closeModal(); });

            // =========================
            // INITIAL BADGE
            // =========================
            if (isLoggedIn) refreshBadgeFromServer();
            else renderBadge(getGuestCount());

            // =========================
            // ADD TO CART (SINGLE HANDLER)
            // =========================
            addBtn?.addEventListener("click", async () => {
                const qty = getQty();

                const old = addBtn.textContent;
                addBtn.textContent = "DITAMBAHKAN ✓";
                setTimeout(() => addBtn.textContent = old, 900);

                if (!isLoggedIn) {
                    const items = addToCartGuest(qty);
                    renderBadge(getGuestCount());

                    const { totalQty, totalPrice } = guestTotals(items);
                    openModalWithTotals(totalQty, totalPrice);
                    return;
                }

                const payload = {
                    product_id: CURRENT_PRODUCT_ID,
                    color: getSelectedColor(),
                    size: getSelectedSize(),
                    qty,
                    name: CURRENT_PRODUCT.name,
                    price: CURRENT_PRODUCT.price,
                    img: getImgSrc(),
                    href: CURRENT_PRODUCT.href
                };

                const data = await addToCartServer(payload);
                if (!data) return;

                renderBadge(data.count || 0);
                openModalWithTotals(data.count || 0, data.totalPrice || 0);
            });

            // =========================
            // WISHLIST (toggle heart)
            // =========================
            const setHeart = (on) => {
                if (!wishBtn) return;

                wishBtn.classList.toggle("is-on", !!on);
                wishBtn.classList.toggle("is-active", !!on);
                wishBtn.setAttribute("aria-pressed", on ? "true" : "false");

                // ubah icon
                const svg = wishBtn.querySelector("svg");
                if (svg) {
                    svg.style.fill = on ? "#e11d2e" : "none";
                    svg.style.stroke = on ? "#e11d2e" : "currentColor";
                }

                // FIX: jangan append teks, cukup replace total
                if (wishLabelEl) {
                    wishLabelEl.textContent = on ? "" : WISH_LABEL_DEFAULT;
                }
            };

            // =========================
            // WISHLIST: auto-check on load + on variant change
            // =========================
            let wishAbort = null;

            async function refreshWish() {
                if (!wishBtn) return;

                if (!isLoggedIn) {
                    setHeart(false);
                    return;
                }

                // ambil variant terbaru
                const color = (typeof getSelectedColor === "function") ? getSelectedColor() : null;
                const size = (typeof getSelectedSize === "function") ? getSelectedSize() : null;

                // cancel request sebelumnya biar ga tabrakan
                try { wishAbort?.abort(); } catch { }
                wishAbort = new AbortController();

                const qs = new URLSearchParams({
                    product_id: CURRENT_PRODUCT_ID,
                    color: color ?? "",
                    size: size ?? ""
                });

                try {
                    const res = await fetch(`{{ route('wishlist.status') }}?${qs.toString()}`, {
                        headers: { "Accept": "application/json" },
                        signal: wishAbort.signal
                    });

                    const ct = (res.headers.get("content-type") || "");
                    if (!ct.includes("application/json")) {
                        window.location.href = "{{ route('login') }}";
                        return;
                    }

                    const data = await res.json();
                    if (!res.ok || !data.ok) return;

                    setHeart(!!data.liked);
                } catch (e) {
                    // ignore abort
                    if (e?.name !== "AbortError") console.log("wishlist status error", e);
                }
            }

            const postJSON = async (url, payload) => {
                const res = await fetch(url, {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "Accept": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify(payload)
                });

                const ct = res.headers.get("content-type") || "";
                if (!ct.includes("application/json")) {
                    window.location.href = "{{ route('login') }}";
                    return null;
                }
                return res.json();
            };

            // default heart off
            setHeart(false);

            wishBtn?.addEventListener("click", async (e) => {
                e.preventDefault();

                if (!isLoggedIn) {
                    window.location.href = "{{ route('login') }}";
                    return;
                }

                wishBtn.disabled = true;

                const payload = {
                    product_id: CURRENT_PRODUCT_ID,
                    color: getSelectedColor(),
                    size: getSelectedSize(),
                    name: CURRENT_PRODUCT.name,
                    price: CURRENT_PRODUCT.price,
                    img: getImgSrc(),
                    href: CURRENT_PRODUCT.href
                };

                const data = await postJSON("{{ route('wishlist.toggle') }}", payload);
                wishBtn.disabled = false;

                if (!data || !data.ok) return;

                // liked true => hati merah, liked false => mati
                setHeart(!!(data.liked ?? (data.action === "added")));
            });
        });
    </script>


    <script>
        (() => {
            const menuBtn = document.getElementById("menuBtn");
            const mega = document.getElementById("megaMenu");
            const headerEl = document.querySelector("header");
            if (!menuBtn || !mega || !headerEl) return;

            const setTopFromHeader = () => {
                const h = headerEl.getBoundingClientRect().height || 72;
                document.documentElement.style.setProperty("--mega-top", `${Math.round(h)}px`);
            };

            const openMega = () => {
                setTopFromHeader();
                mega.classList.add("is-open");
                mega.setAttribute("aria-hidden", "false");
                menuBtn.setAttribute("aria-expanded", "true");
                document.body.classList.add("mega-open");
            };

            const closeMega = () => {
                mega.classList.remove("is-open");
                mega.setAttribute("aria-hidden", "true");
                menuBtn.setAttribute("aria-expanded", "false");
                document.body.classList.remove("mega-open");
            };

            const isOpen = () => mega.classList.contains("is-open");

            menuBtn.addEventListener("click", () => {
                isOpen() ? closeMega() : openMega();
            });

            mega.addEventListener("click", (e) => {
                const t = e.target;
                if (t && t.getAttribute && t.getAttribute("data-mega-close") === "1") closeMega();
            });

            window.addEventListener("keydown", (e) => {
                if (e.key === "Escape" && isOpen()) closeMega();
            });

            window.addEventListener("resize", () => {
                if (isOpen()) setTopFromHeader();
            });
            window.addEventListener("scroll", () => {
                if (isOpen()) setTopFromHeader();
            }, { passive: true });

            // Optional: close menu when navigating via any menu link
            mega.querySelectorAll("a").forEach(a => {
                a.addEventListener("click", () => closeMega(), { once: true });
            });
        })();
    </script>

    <script>
        (() => {
            const input = document.getElementById('megaSearchBianca');
            if (!input) return;

            const grid = document.querySelector('.mega__grid');
            if (!grid) return;

            const items = Array.from(grid.querySelectorAll('.mega__item'));

            const normalize = (s) => (s || '').toLowerCase().trim();

            function applyFilter() {
                const q = normalize(input.value);

                items.forEach((a) => {
                    // ambil dari data-attr kalau ada, kalau tidak ambil dari label
                    const name = normalize(a.dataset.name || a.querySelector('.mega__label')?.textContent);
                    const slug = normalize(a.dataset.slug || '');

                    // contains (includes)
                    const match = !q || name.includes(q) || slug.includes(q);
                    a.style.display = match ? '' : 'none';
                });
            }

            input.addEventListener('input', applyFilter);

            // OPTIONAL: reset saat mega menu ditutup (kalau kamu pakai data-mm-close="1")
            const menuRoot = input.closest('.mega') || document; // sesuaikan kalau wrapper beda
            menuRoot.querySelectorAll('[data-mm-close="1"]').forEach(btn => {
                btn.addEventListener('click', () => {
                    input.value = '';
                    items.forEach(a => a.style.display = '');
                });
            });
        })();
    </script>

    <style>
        /* optional: border tombol wishlist jadi kemerahan saat aktif */
        .btn-ghost.is-active,
        .btn-ghost.is-on {
            border-color: rgba(225, 29, 46, .45);
        }


        /* ===== Mega menu (Uniqlo-like, no need scroll for variants) ===== */
        .mega {
            position: fixed;
            inset: 0;
            z-index: 10000;
            display: none;
        }

        .mega.is-open {
            display: block;
        }

        .mega__backdrop {
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, .25);
            opacity: 0;
            transition: opacity 180ms ease;
        }

        .mega__panel {
            position: absolute;
            left: 50%;
            transform: translate3d(-50%, -8px, 0);
            top: var(--mega-top, 72px);
            width: min(var(--container), calc(100vw - 30px));
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, .18);
            overflow: hidden;
            opacity: 0;
            transition: transform 220ms ease, opacity 220ms ease;
        }

        .mega.is-open .mega__backdrop {
            opacity: 1;
        }

        .mega.is-open .mega__panel {
            opacity: 1;
            transform: translate3d(-50%, 0, 0);
        }

        /* Lock scroll halaman saat menu terbuka */
        body.mega-open {
            overflow: hidden;
            height: 100vh;
        }

        /* Matikan blur header saat menu terbuka (biar scroll halus) */
        body.mega-open header {
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
        }

        .mega__topbar {
            height: 74px;
            padding: 0 18px;
            display: flex;
            align-items: center;
            gap: 14px;
            border-bottom: 1px solid rgba(0, 0, 0, .08);
        }

        .mega__search {
            flex: 1;
            display: flex;
            align-items: center;
            gap: 10px;
            border: 1px solid rgba(0, 0, 0, .15);
            border-radius: 999px;
            padding: 12px 14px;
            background: #fff;
        }

        .mega__search svg {
            width: 18px;
            height: 18px;
            opacity: .65;
        }

        .mega__search input {
            width: 100%;
            border: 0;
            outline: 0;
            font-size: 15px;
        }

        .mega__close {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            border: 0;
            background: transparent;
            cursor: pointer;
            display: grid;
            place-items: center;
            font-size: 26px;
            line-height: 1;
            color: rgba(0, 0, 0, .75);
        }

        .mega__close:hover {
            background: rgba(0, 0, 0, .06);
        }

        .mega__content {
            padding: 18px 20px 22px;
        }

        .mega__title {
            font-weight: 800;
            font-size: 14px;
            letter-spacing: .08em;
            text-transform: uppercase;
            margin-bottom: 14px;
            color: rgba(0, 0, 0, .80);
        }

        .mega__grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 12px 16px;
        }

        .mega__item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 14px;
            border: 1px solid rgba(0, 0, 0, .08);
            background: #fff;
            transition: box-shadow .18s ease;
        }

        .mega__item:hover {
            box-shadow: 0 10px 26px rgba(0, 0, 0, .10);
        }

        .mega__dot {
            width: 26px;
            height: 26px;
            border-radius: 999px;
            background: var(--c, #ddd);
            border: 1px solid rgba(0, 0, 0, .12);
            flex-shrink: 0;
        }

        .mega__label {
            font-weight: 700;
            font-size: 14px;
            color: rgba(0, 0, 0, .86);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        @media (max-width: 1000px) {
            .mega__grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 560px) {
            .mega__panel {
                width: calc(100vw - 16px);
            }

            .mega__grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .mega__topbar {
                height: 68px;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .mega__backdrop,
            .mega__panel {
                transition: none !important;
            }
        }
    </style>

</body>

</html>