<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Areumda Matcha | Brand Kamu</title>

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

        /* ===== Header ===== */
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
            gap: 16px;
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
            place-items: center;
        }

        nav {
            display: flex;
            gap: 28px;
            justify-content: center;
            flex: 1;
            letter-spacing: .18em;
            text-transform: uppercase;
            font-size: 14px;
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
            justify-content: flex-end;
        }

        .icon-btn {
            appearance: none;
            border: 0;
            background: transparent;
            box-shadow: none;
            cursor: pointer;
            width: 27px;
            height: 32px;
            padding: 0;
            border-radius: 999px;
            display: grid;
            place-items: center;
            transition: background .15s ease, transform .15s ease;
        }

        .icon-btn:hover {
            background: rgba(0, 0, 0, .05);
            transform: translateY(-1px);
        }

        .icon-btn:active {
            transform: translateY(0px);
            background: rgba(0, 0, 0, .08);
        }

        .icon-btn svg {
            width: 20px;
            height: 20px;
            display: block;
            color: #111;
        }

        .cart-wrap {
            position: relative;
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
            pointer-events: none;
        }

        /* ===== Page Layout ===== */
        .page {
            padding: 28px 0 60px;
        }

        .product-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 420px;
            gap: 34px;
            align-items: start;
        }

        /* ===== Gallery ===== */
        .product-gallery {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: clamp(18px, 2vw, 30px);
            grid-auto-rows: clamp(500px, 70vh, 920px);
        }

        .product-tile {
            position: relative;
            overflow: hidden;
            border-radius: 18px;
            background: #f2f2f2;
        }

        .product-tile.tile-5 {
            grid-column: 1 / 2;
            min-height: clamp(520px, 70vh, 980px);
        }

        .product-tile img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;

            .tile-placeholder {
                display: grid;
                place-items: center;
                border: 2px dashed rgba(0, 0, 0, .18);
                background: linear-gradient(180deg, rgba(0, 0, 0, .03), rgba(0, 0, 0, .06));
            }

            .tile-label {
                font-weight: 800;
                letter-spacing: .06em;
                text-transform: uppercase;
                font-size: 13px;
                color: rgba(0, 0, 0, .55);
                background: rgba(255, 255, 255, .72);
                padding: 10px 14px;
                border-radius: 999px;
                backdrop-filter: blur(6px);
            }
        }

        .product-tile.is-wide {
            grid-column: 1 / -1;
            min-height: clamp(320px, 48vh, 680px);
        }

        @media (max-width: 768px) {
            .product-gallery {
                grid-template-columns: 1fr;
                grid-auto-rows: clamp(380px, 80vh, 900px);
            }

            .product-tile.is-wide {
                grid-column: auto;
                min-height: clamp(260px, 52vh, 560px);
            }

            .product-tile.tile-5 {
                grid-column: auto;
                min-height: clamp(598px, 80.5vh, 1127px);
            }
        }

        /* Right panel */
        .panel {
            position: sticky;
            top: 92px;
        }

        .title {
            font-size: 22px;
            font-weight: 700;
            line-height: 1.25;
            margin-bottom: 10px;
        }

        .meta {
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 14px;
        }

        .section {
            padding: 16px 0;
            border-top: 1px solid var(--line);
        }

        .section:first-of-type {
            border-top: 0;
            padding-top: 0
        }

        .label {
            font-size: 13px;
            color: var(--muted);
            margin-bottom: 10px;
        }

        /* Color swatches - FIXED */
        .swatches {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .swatch {
            width: 34px;
            height: 34px;
            border-radius: 999px;
            border: 1px solid rgba(0, 0, 0, .18);
            cursor: pointer;
            position: relative;
            background: var(--c);
            padding: 0;
            appearance: none;
            transition: all 0.2s ease;
        }

        .swatch:hover {
            transform: scale(1.1);
        }

        .swatch[aria-pressed="true"] {
            outline: 2px solid #111;
            outline-offset: 2px;
        }

        /* Size buttons - FIXED */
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
            transition: all 0.2s ease;
            appearance: none;
        }

        .size-btn:hover {
            border-color: #111;
        }

        .size-btn[aria-pressed="true"] {
            background: #111;
            color: #fff;
            border-color: #111;
        }

        .price {
            font-size: 34px;
            font-weight: 900;
            margin: 12px 0 6px;
        }

        .status {
            color: var(--muted);
            font-size: 13px
        }

        /* Qty + Add to cart row */
        .buy-row {
            display: grid;
            grid-template-columns: 160px 1fr;
            gap: 14px;
            align-items: center;
            margin-top: 18px;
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
            font-size: 18px;
            transition: background 0.2s ease;
        }

        .qty button:hover {
            background: rgba(0, 0, 0, .05);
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
            transition: opacity 0.2s ease;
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
            transition: all 0.2s ease;
        }

        .btn-ghost:hover {
            background: rgba(0, 0, 0, .02);
        }

        .btn-ghost svg.wish-icon {
            width: 16px;
            height: 16px;
            flex: 0 0 16px;
            display: block;
        }

        .note {
            margin-top: 10px;
            font-size: 12px;
            color: var(--muted);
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

        @media (max-width: 1020px) {
            .product-grid {
                grid-template-columns: 1fr;
            }

            .panel {
                position: relative;
                top: auto
            }
        }

        @media (max-width: 560px) {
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


        /* ===== Variant Menu (Areumda) ===== */
        .variant-strip {
            display: flex;
            gap: 10px;
            overflow-x: auto;
            padding: 6px 2px 2px;
            scroll-snap-type: x mandatory;
        }

        .variant-strip::-webkit-scrollbar {
            height: 8px;
        }

        .variant-strip::-webkit-scrollbar-thumb {
            background: rgba(0, 0, 0, .12);
            border-radius: 999px;
        }

        .variant-card {
            scroll-snap-align: start;
            flex: 0 0 auto;
            width: 108px;
            border: 1px solid rgba(0, 0, 0, .10);
            border-radius: 14px;
            padding: 10px;
            background: #fff;
            display: grid;
            gap: 8px;
            text-align: center;
            transition: transform .2s ease, box-shadow .25s ease, border-color .2s ease;
        }

        .variant-card:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 26px rgba(0, 0, 0, .10);
        }

        .variant-card.is-active {
            border-color: rgba(225, 29, 46, .65);
            box-shadow: 0 12px 26px rgba(225, 29, 46, .10);
        }

        .variant-card .vimg {
            width: 100%;
            aspect-ratio: 1 / 1;
            border-radius: 12px;
            background: rgba(0, 0, 0, .04);
            overflow: hidden;
        }

        .variant-card .vimg img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .variant-card .vname {
            font-weight: 700;
            font-size: 12px;
            color: rgba(0, 0, 0, .82);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* ===== Model Detail Rail (Horizontal) ===== */
        .model-rail-wrap {
            position: relative;
            margin-top: 10px;
        }

        .model-rail {
            display: flex;
            gap: 12px;
            overflow-x: auto;
            padding: 6px 2px 10px;
            scroll-snap-type: x mandatory;
            scroll-behavior: smooth;
        }

        .model-rail::-webkit-scrollbar {
            height: 8px;
        }

        .model-rail::-webkit-scrollbar-thumb {
            background: rgba(0, 0, 0, .12);
            border-radius: 999px;
        }

        .model-card {
            scroll-snap-align: start;
            flex: 0 0 auto;
            width: 220px;
            border: 1px solid rgba(0, 0, 0, .10);
            border-radius: 16px;
            background: #fff;
            overflow: hidden;
            transition: transform .2s ease, box-shadow .25s ease;
        }

        .model-card:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 26px rgba(0, 0, 0, .10);
        }

        .model-thumb {
            width: 100%;
            height: 160px;
            background: rgba(0, 0, 0, .04);
            display: grid;
            place-items: center;
            color: rgba(0, 0, 0, .55);
            font-size: 12px;
        }

        .model-info {
            padding: 12px;
        }

        .model-title {
            font-weight: 800;
            font-size: 13px;
        }

        .model-sub {
            margin-top: 4px;
            font-size: 12px;
            color: rgba(0, 0, 0, .60);
        }

        .rail-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 38px;
            height: 38px;
            border-radius: 12px;
            border: 1px solid rgba(0, 0, 0, .10);
            background: rgba(255, 255, 255, .95);
            box-shadow: 0 10px 24px rgba(0, 0, 0, .12);
            cursor: pointer;
            display: grid;
            place-items: center;
            z-index: 3;
        }

        .rail-btn:hover {
            background: #fff;
        }

        .rail-btn svg {
            width: 18px;
            height: 18px;
        }

        .rail-btn.left {
            left: -6px;
        }

        .rail-btn.right {
            right: -6px;
        }

        @media (max-width: 720px) {
            .variant-card {
                width: 96px;
            }

            .model-card {
                width: 200px;
            }

            .rail-btn {
                display: none;
            }

            /* mobile geser aja */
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

        /* ===== Menu subview (Areumda variants) ===== */
        .mm__view[hidden] {
            display: none !important;
        }

        .mm__subhead {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 12px;
        }

        .mm__back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: 0;
            background: transparent;
            padding: 8px 10px;
            border-radius: 10px;
            cursor: pointer;
            color: rgba(0, 0, 0, .75);
            font-weight: 700;
            font-size: 13px;
        }

        .mm__back:hover {
            background: rgba(0, 0, 0, .06);
        }

        /* button memakai style card yang sama */
        button.mm__product {
            width: 100%;
            text-align: left;
            appearance: none;
            -webkit-appearance: none;
            border: 1px solid rgba(0, 0, 0, .08);
            background: #fff;
            cursor: pointer;
            font: inherit;
        }
    </style>
</head>

<body>


    @php
        // ===== AREUMDA VARIANTS (warna) =====
        // URL format: /areumda-{key}  (contoh: /areumda-matcha)
        $AREUMDA_VARIANTS = [
            'white' => ['label' => 'White', 'img' => 'images/areumda/areumda-1-matcha.jpg'],
            'grey' => ['label' => 'Grey', 'img' => 'images/areumda/areumda-1-grey.png'],
            'brown' => ['label' => 'Brown', 'img' => 'images/areumda/areumda-1-brown.jpg'],
            'yellow' => ['label' => 'Yellow', 'img' => 'images/areumda/areumda-1-yellow.png'],
            'matcha' => ['label' => 'Matcha', 'img' => 'images/areumda/areumda-1-matcha.jpg'],
            'red' => ['label' => 'Red', 'img' => 'images/areumda/areumda-1-red.png'],
            'pink' => ['label' => 'Pink', 'img' => 'images/areumda/areumda-1-pink.png'],
            'skyblue' => ['label' => 'Sky Blue', 'img' => 'images/areumda/areumda-1-skyblue.png'],
            'purple' => ['label' => 'Purple', 'img' => 'images/areumda/areumda-1-purple.png'],
            'violet' => ['label' => 'Violet', 'img' => 'images/areumda/areumda-1-violet.png'],
        ];

        // Halaman khusus varian Matcha
        $initialVariantKey = 'matcha';
        $initialVariantLabel = $AREUMDA_VARIANTS[$initialVariantKey]['label'] ?? 'Matcha';
    @endphp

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
                            <span id="cartBadge" class="cart-badge">0</span>
                        </a>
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

    <main class="page">
        <div class="container">
            <div class="product-grid">

                <!-- LEFT: Gallery -->
                <section class="product-gallery" aria-label="Galeri model Areumda Matcha">
                    <!-- 6 kotak gambar khusus model warna putih (silakan isi gambar sendiri) -->
                    <div class="product-tile tile-placeholder">
                        <img src="{{ asset('images/areumda/matcha/model-1.jpg') }}" alt="Model Matcha 1">
                    </div>
                    <div class="product-tile tile-placeholder">
                        <img src="{{ asset('images/areumda/matcha/model-2.jpg') }}" alt="Model Matcha 2">
                    </div>
                    <div class="product-tile tile-placeholder">
                        <img src="{{ asset('images/areumda/matcha/model-3.jpg') }}" alt="Model Matcha 3">
                    </div>
                    <div class="product-tile tile-placeholder">
                        <img src="{{ asset('images/areumda/matcha/model-4.jpg') }}" alt="Model Matcha 4">
                    </div>
                    <div class="product-tile tile-placeholder">
                        <img src="{{ asset('images/areumda/matcha/model-5.jpg') }}" alt="Model Matcha 5">
                    </div>
                    <div class="product-tile tile-placeholder">
                        <img src="{{ asset('images/areumda/matcha/model-6.jpg') }}" alt="Model Matcha 6">
                    </div>
                </section>


                <!-- RIGHT: Details -->
                <aside class="panel" aria-label="Detail produk varian Matcha">
                    <div class="title">Areumda Matcha</div>
                    <div class="meta">Dress • Koleksi Eksklusif</div>

                    <div class="section">



                        <div class="section">
                            <div class="label">Warna: <b id="colorLabel">Matcha</b></div>

                        </div>

                        <div class="section">
                            <div class="label">Ukuran:</div>
                            <div id="sizes">
                                <button class="size-btn" data-size="XS" aria-pressed="false" type="button">XS</button>
                                <button class="size-btn" data-size="S" aria-pressed="false" type="button">S</button>
                                <button class="size-btn" data-size="M" aria-pressed="true" type="button">M</button>
                                <button class="size-btn" data-size="L" aria-pressed="false" type="button">L</button>
                                <button class="size-btn" data-size="XL" aria-pressed="false" type="button">XL</button>
                                <button class="size-btn" data-size="XXL" aria-pressed="false" type="button">XXL</button>
                                <button class="size-btn" data-size="3XL" aria-pressed="false" type="button">3XL</button>
                            </div>
                            <div class="note">Pilih ukuran yang sesuai dengan kebutuhan Anda.</div>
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

                                <button id="addToCart" class="btn-primary" type="button">
                                    TAMBAHKAN KE KERANJANG
                                </button>
                            </div>
                            <button id="wishlistBtn" class="btn-ghost js-wishlist-btn" type="button"
                                aria-pressed="false">
                                <svg class="wish-icon" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                                </svg>
                                <span class="wish-text">TAMBAHKAN KE WISHLIST</span>
                            </button>
                            <div class="note">Gratis ongkir untuk pembelian di atas Rp200.000</div>
                            <div class="section">
                                <div class="label">Detail model warna: <b id="modelColorLabel">Matcha</b></div>
                            </div>
                        </div>
                </aside>
            </div>
        </div>

        <!-- ===== FLOATING MENU (4 produk + Areumda variants) ===== -->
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
                        <div class="mm__sectionTitle">Pilih Warna Areumda</div>

                        <div class="mm__products">
                            @foreach($AREUMDA_VARIANTS as $k => $v)
                                <a class="mm__product" href="/areumda-{{ $k }}">
                                    <div class="mm__pimg">
                                        <img src="{{ asset($v['img']) }}" alt="Areumda {{ $v['label'] }}" />
                                    </div>
                                    <div class="mm__pname">{{ $v['label'] }}</div>
                                </a>
                            @endforeach
                        </div>
                    </div>

                </div>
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
            // CONFIG PRODUK (ubah per halaman)
            // =========================
            const CURRENT_PRODUCT_ID = "areumda";
            const CURRENT_PRODUCT = {
                id: "areumda",
                name: "Areumda Matcha",
                price: 499000,
                href: "/areumda-matcha",
                imgFallback: "{{ asset('images/areumda/areumda-1-matcha.jpg') }}"
            };
            // =========================
            // INITIAL VARIANT (dari URL)
            // =========================
            const INITIAL_VARIANT_KEY = "{{ $initialVariantKey }}";
            const INITIAL_VARIANT_LABEL = "Matcha";

            // Gunakan URL sekarang sebagai href (biar cart item nyambung ke varian yang sedang dibuka)
            try { CURRENT_PRODUCT.href = window.location.pathname || CURRENT_PRODUCT.href; } catch { }


            // =========================
            // Produk rekomendasi (modal)
            // =========================
            const PRODUCTS = {
                areumda: {
                    id: "areumda",
                    name: "Areumda Matcha",
                    price: 499000,
                    href: "/areumda-matcha",
                    img: "{{ asset('images/areumda/areumda-1-matcha.jpg') }}",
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

            // wishlist
            const wishBtn = document.getElementById("wishlistBtn");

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

            // =========================
            // Helpers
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
            // COLOR -> IMG (sesuai folder kamu)
            // =========================
            const normColor = (s) => String(s || "").trim().toLowerCase().replace(/[\s\-_]+/g, "");
            const COLOR_IMG = {
                white: "{{ asset('images/areumda/areumda-1-matcha.jpg') }}",
                grey: "{{ asset('images/areumda/areumda-1-grey.png') }}",
                brown: "{{ asset('images/areumda/areumda-1-brown.jpg') }}",
                yellow: "{{ asset('images/areumda/areumda-1-yellow.png') }}",
                matcha: "{{ asset('images/areumda/areumda-1-matcha.jpg') }}",
                red: "{{ asset('images/areumda/areumda-1-red.png') }}",
                pink: "{{ asset('images/areumda/areumda-1-pink.png') }}",
                skyblue: "{{ asset('images/areumda/areumda-1-skyblue.png') }}",
                purple: "{{ asset('images/areumda/areumda-1-purple.png') }}",
                violet: "{{ asset('images/areumda/areumda-1-violet.png') }}"
            };

            const applyColor = (colorRaw, opts = { pushUrl: false }) => {
                const key = normColor(colorRaw);

                const src = COLOR_IMG[key] || COLOR_IMG.white || CURRENT_PRODUCT.imgFallback;

                // label + image
                if (colorLabelEl) colorLabelEl.textContent = colorRaw;
                if (img1) img1.src = src;

                // model label
                const modelLabel = document.getElementById("modelColorLabel");
                if (modelLabel) modelLabel.textContent = colorRaw;

                // active card highlight
                const strip = document.getElementById("variantStrip");
                if (strip) {
                    strip.querySelectorAll("[data-variant]").forEach((a) => {
                        const k = a.getAttribute("data-variant");
                        a.classList.toggle("is-active", k === key);
                    });
                }

                // update URL (tanpa reload) -> /areumda-{key}
                if (opts && opts.pushUrl) {
                    try {
                        const next = `/areumda-${key}`;
                        history.replaceState({ variant: key }, "", next);
                        // update product href untuk cart link
                        CURRENT_PRODUCT.href = next;
                    } catch { }
                }
            };

            img1?.addEventListener("error", () => {
                if (!img1) return;
                if (img1.src !== CURRENT_PRODUCT.imgFallback) img1.src = CURRENT_PRODUCT.imgFallback;
            });

            // =========================
            // ✅ WISHLIST UI helper
            // =========================
            const setWishActive = (active) => {
                if (!wishBtn) return;
                const svg = wishBtn.querySelector("svg");
                wishBtn.classList.toggle("is-active", !!active);
                wishBtn.setAttribute("aria-pressed", active ? "true" : "false");
                if (svg) {
                    svg.style.fill = active ? "#e11d2e" : "none";
                    svg.style.stroke = active ? "#e11d2e" : "currentColor";
                }
            };

            // =========================
            // ✅ [PERUBAHAN] AUTO CHECK WISHLIST dari server
            // - Saat refresh halaman (default variant)
            // - Saat user ganti warna / ukuran
            // =========================
            let wishAbort = null;
            const refreshWishFromServer = async () => {
                if (!wishBtn) return;

                if (!isLoggedIn) {
                    setWishActive(false);
                    return;
                }

                // ambil variant terbaru
                const color = getSelectedColor();
                const size = getSelectedSize();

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

                    setWishActive(!!data.liked);
                } catch (e) {
                    if (e?.name !== "AbortError") console.log("wishlist status error", e);
                }
            };

            // =========================
            // VARIANT EVENTS
            // =========================
            swatchesEl?.addEventListener("click", (e) => {
                const btn = e.target.closest(".swatch");
                if (!btn) return;

                e.preventDefault();
                const color = btn.getAttribute("data-color") || "Matcha";
                setPressed(swatchesEl, ".swatch", btn);
                applyColor(color, { pushUrl: true });

                // ✅ [PERUBAHAN] cek wishlist sesuai warna baru
                refreshWishFromServer();
            });

            // =========================
            // VARIANT CARD EVENTS (menu varian)
            // =========================
            const variantStrip = document.getElementById("variantStrip");
            variantStrip?.addEventListener("click", (e) => {
                const a = e.target.closest("[data-variant]");
                if (!a) return;

                // biar ctrl/cmd click tetap bisa buka tab baru
                if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;

                e.preventDefault();
                const key = a.getAttribute("data-variant") || "matcha";

                // set swatch pressed yg matching label
                const label = (a.querySelector(".vname")?.textContent || "").replace(/^Areumda\s+/i, "").trim() || key;
                const sw = swatchesEl?.querySelector(`.swatch[data-color="${label}"]`) || swatchesEl?.querySelector(`.swatch[data-color="${label.replace(/\s+/g, ' ')}"]`);
                if (swatchesEl && sw) setPressed(swatchesEl, ".swatch", sw);

                applyColor(label, { pushUrl: true });
                refreshWishFromServer();
            });

            // Back/forward: sync UI
            window.addEventListener("popstate", () => {
                try {
                    const path = (window.location.pathname || "").replace(/^\//, "");
                    const m = path.match(/^areumda-([a-z0-9]+)$/);
                    if (!m) return;
                    const key = m[1];
                    // mapping label dari key (fallback: key)
                    const map = {
                        white: "White",
                        grey: "Grey",
                        brown: "Brown",
                        yellow: "Yellow",
                        matcha: "Matcha",
                        red: "Red",
                        pink: "Pink",
                        skyblue: "Sky Blue",
                        purple: "Purple",
                        violet: "Violet"
                    };
                    const label = map[key] || key;
                    const sw = swatchesEl?.querySelector(`.swatch[data-color="${label}"]`) || swatchesEl?.querySelector(".swatch");
                    if (swatchesEl && sw) setPressed(swatchesEl, ".swatch", sw);
                    applyColor(label, { pushUrl: false });
                    refreshWishFromServer();
                } catch { }
            });


            sizesEl?.addEventListener("click", (e) => {
                const btn = e.target.closest(".size-btn, [data-size]");
                if (!btn) return;

                e.preventDefault();
                setPressed(sizesEl, ".size-btn, [data-size]", btn);

                const sizeValue = btn.getAttribute("data-size") || btn.dataset.size || btn.textContent.trim();
                const sizeInput = document.querySelector('input[name="size"], #sizeInput');
                if (sizeInput) sizeInput.value = sizeValue;

                // ✅ [PERUBAHAN] cek wishlist sesuai size baru
                refreshWishFromServer();
            });

            qtyMinus?.addEventListener("click", (e) => { e.preventDefault(); setQty(getQty() - 1); });
            qtyPlus?.addEventListener("click", (e) => { e.preventDefault(); setQty(getQty() + 1); });
            setQty(getQty());

            // default swatch & size
            (() => {
                const defaultColorBtn =
                    swatchesEl?.querySelector('.swatch[aria-pressed="true"]') ||
                    swatchesEl?.querySelector(`.swatch[data-color="${INITIAL_VARIANT_LABEL}"]`) ||
                    swatchesEl?.querySelector(".swatch");

                if (defaultColorBtn) {
                    setPressed(swatchesEl, ".swatch", defaultColorBtn);
                    applyColor(defaultColorBtn.getAttribute("data-color") || INITIAL_VARIANT_LABEL, { pushUrl: false });
                } else {
                    applyColor(INITIAL_VARIANT_LABEL, { pushUrl: false });
                }

                const defaultSizeBtn =
                    sizesEl?.querySelector('[aria-pressed="true"]') ||
                    sizesEl?.querySelector('[data-size="M"]') ||
                    sizesEl?.querySelector(".size-btn, [data-size]");

                if (defaultSizeBtn) setPressed(sizesEl, ".size-btn, [data-size]", defaultSizeBtn);
            })();

            // ✅ [PERUBAHAN] setelah default variant terset, cek apakah sudah di wishlist
            setWishActive(false);
            refreshWishFromServer();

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
            wishBtn?.addEventListener("click", async (e) => {
                e.preventDefault();

                if (!isLoggedIn) {
                    window.location.href = "{{ route('login') }}";
                    return;
                }

                const payload = {
                    product_id: CURRENT_PRODUCT_ID,
                    name: CURRENT_PRODUCT.name,
                    price: CURRENT_PRODUCT.price,
                    href: CURRENT_PRODUCT.href,
                    img: getImgSrc(),
                    color: getSelectedColor(),
                    size: getSelectedSize(),
                };

                try {
                    const res = await fetch("{{ route('wishlist.toggle') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "Accept": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: JSON.stringify(payload)
                    });

                    const ct = (res.headers.get("content-type") || "");
                    if (!ct.includes("application/json")) {
                        window.location.href = "{{ route('login') }}";
                        return;
                    }

                    const data = await res.json();
                    if (!res.ok || !data.ok) throw new Error("toggle failed");

                    // gunakan action agar tetap kompatibel walaupun controller belum kirim liked
                    setWishActive(data.liked ?? (data.action === "added"));

                    // ✅ [PERUBAHAN] biar state selalu sinkron setelah toggle
                    // (misalnya ada kasus race condition / variant berubah cepat)
                    refreshWishFromServer();
                } catch {
                    alert("Gagal menambahkan ke wishlist. Coba lagi.");
                }
            });


            // =========================
            // MODEL RAIL (horizontal scroll)
            // =========================
            const modelRail = document.getElementById("modelRail");
            const modelLeft = document.getElementById("modelLeft");
            const modelRight = document.getElementById("modelRight");

            const scrollRailBy = (dir) => {
                if (!modelRail) return;
                const step = Math.min(360, Math.max(240, modelRail.clientWidth * 0.8));
                modelRail.scrollBy({ left: dir * step, behavior: "smooth" });
            };

            modelLeft?.addEventListener("click", () => scrollRailBy(-1));
            modelRight?.addEventListener("click", () => scrollRailBy(1));

            // Drag-to-scroll (desktop)
            (() => {
                if (!modelRail) return;
                let isDown = false;
                let startX = 0;
                let scrollLeft = 0;

                modelRail.addEventListener("mousedown", (e) => {
                    isDown = true;
                    startX = e.pageX - modelRail.offsetLeft;
                    scrollLeft = modelRail.scrollLeft;
                    modelRail.style.cursor = "grabbing";
                    modelRail.style.userSelect = "none";
                });

                window.addEventListener("mouseup", () => {
                    isDown = false;
                    if (modelRail) {
                        modelRail.style.cursor = "";
                        modelRail.style.userSelect = "";
                    }
                });

                modelRail.addEventListener("mouseleave", () => {
                    isDown = false;
                    modelRail.style.cursor = "";
                    modelRail.style.userSelect = "";
                });

                modelRail.addEventListener("mousemove", (e) => {
                    if (!isDown) return;
                    e.preventDefault();
                    const x = e.pageX - modelRail.offsetLeft;
                    const walk = (x - startX) * 1.2;
                    modelRail.scrollLeft = scrollLeft - walk;
                });
            })();

        });
    </script>

    <style>
        .btn-ghost.is-active {
            border-color: rgba(225, 29, 46, .45);
        }
    </style>


    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const menuBtn = document.getElementById("menuBtn");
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

            const isOpen = () => mm.classList.contains("is-open");

            menuBtn.addEventListener("click", (e) => {
                e.preventDefault();
                isOpen() ? closeMM() : openMM();
            });

            // close on backdrop / close button
            mm.addEventListener("click", (e) => {
                const el = e.target.closest("[data-mm-close]");
                if (el) closeMM();
            });

            // close on ESC
            window.addEventListener("keydown", (e) => {
                if (e.key === "Escape" && isOpen()) closeMM();
            });
        });
    </script>

</body>

</html>