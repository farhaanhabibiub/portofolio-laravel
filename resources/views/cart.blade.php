<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Keranjang Belanja | Brand Kamu</title>

    <style>
        :root {
            --container: 1240px;
            --text: #111;
            --muted: rgba(17, 17, 17, .65);
            --line: rgba(0, 0, 0, .10);
            --bg: #fff;
            --card: #f6f6f6;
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
            cursor: pointer;
            width: 30px;
            height: 30px;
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

        .icon-btn svg {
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

        /* ===== Page ===== */
        .page {
            padding: 30px 0 80px;
        }

        .page-title {
            font-size: 44px;
            font-weight: 500;
            letter-spacing: -.02em;
            margin: 10px 0 24px;
        }

        .divider {
            height: 1px;
            background: var(--line);
            margin: 0 0 24px;
        }

        .grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 420px;
            gap: 34px;
            align-items: start;
        }

        /* Left list */
        .cart-list {
            display: flex;
            flex-direction: column;
            gap: 18px;
            align-items: stretch;
        }

        /* ✅ FIX: pakai flex, bukan grid (biar teks pasti di kanan gambar) */
        .item {
            display: flex;
            gap: 18px;
            align-items: flex-start;
            padding-bottom: 22px;
            border-bottom: 1px solid var(--line);
        }

        .thumb {
            width: 300px;
            height: 300px;
            border-radius: 14px;
            overflow: hidden;
            background: #f2f2f2;
            flex: 0 0 300px;
        }

        .thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .item-main {
            flex: 1;
            min-width: 0;
            padding-top: 6px;
        }

        .item-name {
            font-size: 18px;
            font-weight: 700;
            line-height: 1.25;
            margin-bottom: 8px;
        }

        .item-meta {
            font-size: 14px;
            color: var(--muted);
            line-height: 1.6
        }

        .item-price {
            font-size: 22px;
            font-weight: 800;
            margin-top: 12px;
        }

        .remove {
            color: #0a58ca;
            font-size: 14px;
            cursor: pointer;
            display: inline-block;
            margin-top: 10px;
        }

        .remove:hover {
            text-decoration: underline;
        }

        /* tombol wishlist ikon di paling kanan */
        .fav {
            margin-left: auto;
            display: grid;
            place-items: center;
            width: 32px;
            height: 32px;
            border-radius: 999px;
            cursor: pointer;
            flex: 0 0 auto;
        }

        .fav:hover {
            background: rgba(0, 0, 0, .05)
        }

        .fav svg {
            width: 20px;
            height: 20px
        }

        /* Qty pill */
        .qty {
            margin-top: 14px;
            width: 170px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #f3f3f3;
            border-radius: 999px;
            padding: 10px 12px;
        }

        .qty button {
            width: 34px;
            height: 34px;
            border-radius: 999px;
            border: 0;
            background: transparent;
            cursor: pointer;
            font-size: 18px;
            line-height: 1;
        }

        .qty span {
            font-weight: 800;
            min-width: 20px;
            text-align: center;
        }

        .subtotal {
            margin-top: 8px;
            font-size: 16px;
        }

        .subtotal b {
            font-weight: 900;
        }

        /* Right summary */
        .summary {
            position: sticky;
            top: 92px;
            background: #f3f3f3;
            padding: 22px;
            border-radius: 10px;
        }

        .sum-head {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            font-size: 22px;
            font-weight: 800;
            margin-bottom: 16px;
        }

        .sum-row {
            display: flex;
            justify-content: space-between;
            gap: 14px;
            padding: 14px 0;
            border-top: 1px solid rgba(0, 0, 0, .08);
            font-size: 15px;
        }

        .sum-row strong {
            font-weight: 900
        }

        .sum-total {
            font-size: 18px;
            font-weight: 900;
        }

        .sum-ppn {
            display: flex;
            justify-content: space-between;
            padding-top: 14px;
            border-top: 1px solid rgba(0, 0, 0, .08);
            margin-top: 6px;
            color: var(--muted);
            font-size: 14px;
        }

        .coupon {
            margin-top: 18px;
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid rgba(0, 0, 0, .10);
        }

        .coupon a {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 14px;
            font-weight: 700;
        }

        .coupon a:hover {
            background: rgba(0, 0, 0, .03)
        }

        .coupon .left {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #111
        }

        .coupon svg {
            width: 18px;
            height: 18px;
            color: #111
        }

        /* Bottom actions */
        .bottom-actions {
            margin-top: 26px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .btn {
            height: 64px;
            border-radius: 999px;
            font-weight: 900;
            letter-spacing: .02em;
            cursor: pointer;
            border: 1px solid #111;
            background: #fff;
        }

        .btn.primary {
            background: #111;
            color: #fff;
        }

        .btn.primary:hover {
            opacity: .92
        }

        .btn.ghost:hover {
            background: rgba(0, 0, 0, .04)
        }

        @media (max-width: 1020px) {
            .grid {
                grid-template-columns: 1fr
            }

            .summary {
                position: relative;
                top: auto
            }
        }

        @media (max-width: 560px) {
            .header-inner {
                height: 64px
            }

            .page-title {
                font-size: 34px
            }

            .item {
                gap: 12px;
            }

            .thumb {
                width: 140px;
                height: 140px;
                flex-basis: 140px;
            }

            .qty {
                width: 140px
            }

            .bottom-actions {
                grid-template-columns: 1fr
            }

            .btn {
                height: 58px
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

                <div class="actions">
                    <!-- Account (silakan ganti href kalau sudah punya route account) -->
                    <a class="icon-btn" href="{{ auth()->check() ? route('wishlist') : route('login') }}"
                        aria-label="Akun" title="Akun / Wishlist">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>
                    </a>

                    <div class="cart-wrap">
                        <!-- <a class="icon-btn" href="{{ route('cart') }}" aria-label="Keranjang" title="Keranjang">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                            </svg>
                        </a> -->
                        <span id="cartBadge" class="cart-badge">0</span>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main class="page">
        <div class="container">
            <div class="page-title">Keranjang belanja</div>
            @if(empty($items) || count($items) === 0)
                <p>Keranjang kamu kosong.</p>
            @endif

            <div class="divider"></div>

            <div class="grid">
                <!-- LEFT -->
                <section>
                    @if(auth()->check())
                        <div class="cart-list" id="serverCartList">
                            @php $serverItems = $items ?? []; @endphp

                            @if(empty($serverItems) || count($serverItems) === 0)
                                <div id="serverEmpty" style="color:rgba(0,0,0,.65);font-size:16px;">Keranjang kamu masih kosong.
                                </div>
                            @else
                                <div id="serverEmpty" style="display:none;color:rgba(0,0,0,.65);font-size:16px;">Keranjang kamu
                                    masih kosong.</div>

                                @foreach($serverItems as $it)
                                    <div class="item">
                                        <div class="thumb">
                                            <img src="{{ data_get($it, 'img', '') }}"
                                                alt="{{ data_get($it, 'name', data_get($it, 'product_id', '')) }}">
                                        </div>

                                        <div class="item-main">
                                            <div class="item-name">
                                                {{ data_get($it, 'name', data_get($it, 'product_id', '')) }}
                                            </div>
                                            <div class="item-meta">Warna: {{ data_get($it, 'color', '-') }}</div>
                                            <div class="item-meta">Ukuran: {{ data_get($it, 'size', '-') }}</div>

                                            <div class="item-price">
                                                Rp{{ number_format((int) data_get($it, 'price', 0), 0, ',', '.') }}
                                            </div>

                                            <div class="subtotal">
                                                Subtotal:
                                                <b>Rp{{ number_format(((int) data_get($it, 'qty', 0)) * ((int) data_get($it, 'price', 0)), 0, ',', '.') }}</b>
                                            </div>

                                            <div class="remove js-remove-server" data-item-id="{{ data_get($it, 'id') }}">
                                                Hapus
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    @else
                        <div id="cartList" class="cart-list"></div>
                    @endif
                </section>

                <!-- RIGHT -->
                <aside class="summary" aria-label="Ringkasan pesanan">
                    <div class="sum-head">
                        <div>Ringkasan pesanan</div>
                        <div><span id="sumCount">{{ auth()->check() ? ($totalQty ?? 0) : 0 }}</span> Produk</div>
                    </div>

                    <div class="sum-row">
                        <div>Total Item</div>
                        <div>
                            <strong id="sumItems">
                                {{ auth()->check() ? ("Rp" . number_format(($totalPrice ?? 0), 0, ",", ".")) : "Rp0" }}
                            </strong>
                        </div>
                    </div>

                    <div class="sum-row">
                        <div>Pengiriman</div>
                        <div><strong>TBD</strong></div>
                    </div>

                    <div class="sum-row sum-total">
                        <div>Total pesanan</div>
                        <div id="sumTotal">
                            {{ auth()->check() ? ("Rp" . number_format(($totalPrice ?? 0), 0, ",", ".")) : "Rp0" }}
                        </div>
                    </div>

                    <div class="sum-ppn">
                        <div>Termasuk PPN</div>
                        <div id="sumPPN">
                            {{ auth()->check() ? ("Rp" . number_format((int) round(($totalPrice ?? 0) * 0.11), 0, ",", ".")) : "Rp0" }}
                        </div>
                    </div>

                    <div class="coupon" aria-label="Kupon">
                        <a href="javascript:void(0)">
                            <div class="left">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M9 3.75h6A2.25 2.25 0 0 1 17.25 6v.75a2.25 2.25 0 0 0 0 4.5V12a2.25 2.25 0 0 0 0 4.5V18A2.25 2.25 0 0 1 15 20.25H9A2.25 2.25 0 0 1 6.75 18v-.75a2.25 2.25 0 0 0 0-4.5V12a2.25 2.25 0 0 0 0-4.5V6A2.25 2.25 0 0 1 9 3.75Z" />
                                </svg>
                                Kupon
                            </div>
                            <div style="opacity:.55">›</div>
                        </a>
                    </div>

                    <div class="bottom-actions">
                        <button class="btn primary" type="button"
                            onclick="alert('Halaman checkout belum dibuat')">LANJUTKAN KE PEMBAYARAN</button>
                        <button class="btn ghost" type="button"
                            onclick="window.location.href='{{ route('home') }}'">LANJUT BELANJA</button>
                    </div>
                </aside>
            </div>
        </div>
    </main>

    <!-- =========================
         GUEST CART SCRIPT
         ========================= -->
    <script>
        (() => {
            const isLoggedIn = {{ auth()->check() ? 'true' : 'false' }};
            if (isLoggedIn) return;

            const CART_COUNT_KEY = "cartCount";
            const CART_ITEMS_KEY = "cartItems";

            const PRODUCTS = {
                areumda: { id: "areumda", name: "Areumda Dress", price: 499000, href: "/areumda", img: "{{ asset('images/areumda/areumda-1-white.png') }}" },
                bianca: { id: "bianca", name: "Bianca Dress", price: 499000, href: "/bianca", img: "{{ asset('images/bianca/bianca-1-grey.png') }}" },
                chaine: { id: "chaine", name: "Chaine Dress", price: 499000, href: "/chaine", img: "{{ asset('images/chaine/chaine-1-grey.png') }}" },
                daendra: { id: "daendra", name: "Daendra Dress", price: 499000, href: "/daendra", img: "{{ asset('images/daendra/daendra-1-grey.jpg') }}" }
            };

            const cartList = document.getElementById("cartList");
            const cartBadge = document.getElementById("cartBadge");

            const sumCount = document.getElementById("sumCount");
            const sumItems = document.getElementById("sumItems");
            const sumTotal = document.getElementById("sumTotal");
            const sumPPN = document.getElementById("sumPPN");

            const fmtIDR = (n) => "Rp" + new Intl.NumberFormat("id-ID").format(n || 0);

            function getItems() {
                try { return JSON.parse(localStorage.getItem(CART_ITEMS_KEY) || "[]"); }
                catch { return []; }
            }

            function setItems(items) {
                localStorage.setItem(CART_ITEMS_KEY, JSON.stringify(items));
                const totalQty = items.reduce((a, it) => a + (it.qty || 0), 0);
                localStorage.setItem(CART_COUNT_KEY, String(totalQty));
                renderHeaderBadge(totalQty);
            }

            function renderHeaderBadge(count = null) {
                if (!cartBadge) return;
                const c = (count !== null) ? count : parseInt(localStorage.getItem(CART_COUNT_KEY) || "0", 10);
                cartBadge.textContent = c;
                cartBadge.style.display = c > 0 ? "inline-block" : "none";
            }

            function normalizeItems(items) {
                let changed = false;

                const fixed = (items || []).map((it) => {
                    const id =
                        it.id || it.product_id || it.productId || it.sku ||
                        (typeof it.key === "string" ? it.key.split("__")[0] : null);

                    const p = id ? PRODUCTS[id] : null;
                    const next = { ...it };

                    if (!next.id && id) { next.id = id; changed = true; }
                    if (!next.qty || next.qty < 1) { next.qty = 1; changed = true; }
                    if ((!next.price || next.price <= 0) && p?.price) { next.price = p.price; changed = true; }

                    if ((!next.name || next.name === "Produk") && p?.name) { next.name = p.name; changed = true; }
                    if (!next.href && p?.href) { next.href = p.href; changed = true; }
                    if (!next.img && p?.img) { next.img = p.img; changed = true; }

                    if (!next.color) { next.color = "Default"; changed = true; }
                    if (!next.size) { next.size = "M"; changed = true; }

                    const key = `${next.id}__${next.color}__${next.size}`;
                    if (!next.key || next.key !== key) { next.key = key; changed = true; }

                    return next;
                });

                const merged = [];
                for (const it of fixed) {
                    const ex = merged.find(x => x.key === it.key);
                    if (ex) { ex.qty += (it.qty || 0); changed = true; }
                    else merged.push(it);
                }

                if (changed) setItems(merged);
                return merged;
            }

            function calcAndRenderSummary(items) {
                const totalQty = items.reduce((a, it) => a + (it.qty || 0), 0);
                const subtotal = items.reduce((a, it) => a + (it.price || 0) * (it.qty || 0), 0);
                const ppn = Math.round(subtotal * 0.11);

                if (sumCount) sumCount.textContent = String(totalQty);
                if (sumItems) sumItems.textContent = fmtIDR(subtotal);
                if (sumTotal) sumTotal.textContent = fmtIDR(subtotal);
                if (sumPPN) sumPPN.textContent = fmtIDR(ppn);

                localStorage.setItem(CART_COUNT_KEY, String(totalQty));
                renderHeaderBadge(totalQty);
            }

            function render() {
                if (!cartList) return;

                const items = normalizeItems(getItems());
                cartList.innerHTML = "";
                calcAndRenderSummary(items);

                if (!items.length || items.reduce((s, it) => s + (it.qty || 0), 0) === 0) {
                    cartList.innerHTML = `
                        <div style="color:rgba(0,0,0,.65);font-size:16px;">
                            Keranjang kamu masih kosong.
                        </div>
                    `;
                    return;
                }

                items.forEach((it) => {
                    const row = document.createElement("div");
                    row.className = "item";
                    row.setAttribute("data-key", it.key);

                    row.innerHTML = `
                        <div class="thumb">
                            <img src="${it.img || ""}" alt="${it.name || "Produk"}">
                        </div>

                        <div class="item-main">
                            <div class="item-name">${it.name || "Produk"}</div>
                            <div class="item-meta">Warna: ${it.color || "-"}</div>
                            <div class="item-meta">Ukuran: ${it.size || "-"}</div>

                            <div class="item-price">${fmtIDR(it.price || 0)}</div>

                            <div class="qty" aria-label="Jumlah">
                                <button type="button" data-act="minus" data-key="${it.key}" aria-label="Kurangi">−</button>
                                <span>${it.qty || 1}</span>
                                <button type="button" data-act="plus" data-key="${it.key}" aria-label="Tambah">+</button>
                            </div>

                            <div class="remove" data-act="remove" data-key="${it.key}">Hapus</div>
                            <div class="subtotal">Subtotal: <b>${fmtIDR((it.price || 0) * (it.qty || 1))}</b></div>
                        </div>

                        <button class="fav" type="button" data-act="wish" title="Wishlist (butuh login)">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                            </svg>
                        </button>
                    `;

                    cartList.appendChild(row);
                });
            }

            cartList?.addEventListener("click", (e) => {
                const btn = e.target.closest("[data-act]");
                if (!btn) return;

                const act = btn.getAttribute("data-act");

                if (act === "wish") {
                    window.location.href = "{{ route('login') }}";
                    return;
                }

                const key = btn.getAttribute("data-key");
                if (!key) return;

                const items = normalizeItems(getItems());
                const idx = items.findIndex(it => it.key === key);
                if (idx < 0) return;

                if (act === "minus") {
                    items[idx].qty = Math.max(1, (items[idx].qty || 1) - 1);
                    setItems(items);
                    render();
                    return;
                }

                if (act === "plus") {
                    items[idx].qty = Math.min(99, (items[idx].qty || 1) + 1);
                    setItems(items);
                    render();
                    return;
                }

                if (act === "remove") {
                    items.splice(idx, 1);
                    setItems(items);
                    render();
                    return;
                }
            });

            renderHeaderBadge();
            render();
        })();
    </script>

    <!-- =========================
         LOGGED-IN REMOVE (DB)
         Catatan: pastikan route POST /cart/remove ada di web.php
         ========================= -->
    <script>
        (() => {
            const isLoggedIn = {{ auth()->check() ? 'true' : 'false' }};
            if (!isLoggedIn) return;

            const sumCount = document.getElementById("sumCount");
            const sumItems = document.getElementById("sumItems");
            const sumTotal = document.getElementById("sumTotal");
            const sumPPN = document.getElementById("sumPPN");

            const fmtIDR = (n) => "Rp" + new Intl.NumberFormat("id-ID").format(n || 0);

            document.addEventListener("click", async (e) => {
                const btn = e.target.closest(".js-remove-server");
                if (!btn) return;

                const itemId = btn.getAttribute("data-item-id");
                if (!itemId) return;

                const oldText = btn.textContent;
                btn.textContent = "Menghapus...";
                btn.style.pointerEvents = "none";

                try {
                    const res = await fetch("{{ url('/cart/remove') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "Accept": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: JSON.stringify({ item_id: itemId })
                    });

                    const ct = res.headers.get("content-type") || "";
                    if (!ct.includes("application/json")) {
                        window.location.href = "{{ route('login') }}";
                        return;
                    }

                    const data = await res.json();
                    if (!res.ok || !data.ok) throw new Error("remove failed");

                    const row = btn.closest(".item");
                    row?.remove();

                    const totalQty = data.count || 0;
                    const totalPrice = data.totalPrice || 0;

                    if (sumCount) sumCount.textContent = String(totalQty);
                    if (sumItems) sumItems.textContent = fmtIDR(totalPrice);
                    if (sumTotal) sumTotal.textContent = fmtIDR(totalPrice);
                    if (sumPPN) sumPPN.textContent = fmtIDR(Math.round(totalPrice * 0.11));

                    const cartBadge = document.getElementById("cartBadge");
                    if (cartBadge) {
                        cartBadge.textContent = String(totalQty);
                        cartBadge.style.display = totalQty > 0 ? "inline-block" : "none";
                    }

                    if (totalQty === 0) {
                        const empty = document.getElementById("serverEmpty");
                        if (empty) empty.style.display = "block";
                    }
                } catch (err) {
                    btn.textContent = oldText || "Hapus";
                    btn.style.pointerEvents = "";
                    alert("Gagal menghapus item. Coba lagi.");
                }
            });
        })();
    </script>

</body>

</html>