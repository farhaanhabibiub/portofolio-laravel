@php
    // $items is a collection from WishlistController@index
    $count = isset($items) ? count($items) : 0;
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Wishlist | Brand Kamu</title>

    <style>
        :root {
            --container: 1240px;
            --text: #111;
            --muted: rgba(17, 17, 17, .65);
            --line: rgba(0, 0, 0, .10);
            --bg: #fff;
            --card: #f6f6f6;
            --danger: #e11d2e;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial;
            color: var(--text);
            background: var(--bg);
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

        /* Header (ringkas) */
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
            min-width: 180px;
        }

        .logo {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: var(--danger);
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
            border-bottom: 2px solid transparent;
        }

        nav a:hover {
            border-bottom-color: rgba(0, 0, 0, .25);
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
            transform: translateY(-1px);
        }

        .icon-btn svg {
            width: 18px;
            height: 18px;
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
        }

        /* Layout */
        .page {
            padding: 34px 0 80px;
        }

        .layout {
            display: grid;
            grid-template-columns: 260px minmax(0, 1fr);
            gap: 36px;
            align-items: start;
        }

        /* Sidebar */
        .side h3 {
            font-size: 32px;
            font-weight: 500;
            letter-spacing: -.02em;
            margin: 6px 0 18px;
        }

        .side .section-title {
            font-size: 13px;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: rgba(0, 0, 0, .55);
            margin-top: 26px;
            margin-bottom: 10px;
        }

        .side a,
        .side button {
            display: block;
            width: 100%;
            text-align: left;
            padding: 10px 0;
            font-size: 16px;
            color: rgba(0, 0, 0, .85);
            border: 0;
            background: transparent;
            cursor: pointer;
        }

        .side a:hover,
        .side button:hover {
            text-decoration: underline;
        }

        .side .meta {
            color: rgba(0, 0, 0, .55);
        }

        /* Main */
        .main h1 {
            font-size: 44px;
            font-weight: 500;
            letter-spacing: -.02em;
            margin: 6px 0 18px;
        }

        .tabs {
            display: flex;
            gap: 22px;
            align-items: flex-end;
            border-bottom: 1px solid var(--line);
            margin-bottom: 20px;
        }

        .tab {
            padding: 12px 2px;
            font-size: 16px;
            border-bottom: 2px solid transparent;
            color: rgba(0, 0, 0, .75);
        }

        .tab.is-active {
            color: #111;
            border-bottom-color: #111;
        }

        .top-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 0;
            border-bottom: 1px solid var(--line);
            margin-bottom: 16px;
            color: rgba(0, 0, 0, .75);
        }

        .sort {
            display: flex;
            gap: 8px;
            align-items: center;
            color: rgba(0, 0, 0, .75);
            cursor: pointer;
            user-select: none;
        }

        .sort svg {
            width: 18px;
            height: 18px;
        }

        /* Wishlist item row */
        .witem {
            display: grid;
            grid-template-columns: 220px minmax(0, 1fr) 44px;
            gap: 22px;
            padding: 18px 0;
            border-bottom: 1px solid var(--line);
            align-items: start;
        }

        .wthumb {
            width: 220px;
            height: 220px;
            border-radius: 12px;
            overflow: hidden;
            background: #f2f2f2;
        }

        .wthumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .wname {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .wmeta {
            font-size: 15px;
            color: rgba(0, 0, 0, .75);
            line-height: 1.6;
        }

        .wprice {
            font-size: 20px;
            font-weight: 900;
            margin-top: 14px;
        }

        .wactions {
            margin-top: 18px;
        }

        .btn-pill {
            height: 44px;
            padding: 0 18px;
            border-radius: 999px;
            border: 1px solid #111;
            background: #111;
            color: #fff;
            font-weight: 900;
            cursor: pointer;
        }

        .btn-pill:hover {
            opacity: .92;
        }

        .heart {
            width: 40px;
            height: 40px;
            border-radius: 999px;
            display: grid;
            place-items: center;
            border: 0;
            background: transparent;
            cursor: pointer;
        }

        .heart:hover {
            background: rgba(0, 0, 0, .05);
        }

        .heart svg {
            width: 22px;
            height: 22px;
        }

        .heart.is-active svg {
            fill: var(--danger);
            stroke: var(--danger);
        }

        .empty {
            padding: 24px 0;
            color: rgba(0, 0, 0, .65);
            font-size: 16px;
        }

        @media (max-width: 980px) {
            nav {
                display: none;
            }

            .layout {
                grid-template-columns: 1fr;
            }

            .side h3 {
                font-size: 28px;
            }

            .main h1 {
                font-size: 36px;
            }
        }

        @media (max-width: 560px) {
            .witem {
                grid-template-columns: 140px minmax(0, 1fr) 40px;
            }

            .wthumb {
                width: 140px;
                height: 140px;
            }

            .wname {
                font-size: 18px;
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
                    <a href="#">WANITA</a>
                    <a href="#">PRIA</a>
                    <a href="#">ANAK</a>
                    <a href="#">BAYI</a>
                </nav>

                <div class="actions">
                    <a class="icon-btn" href="{{ route('home') }}" aria-label="Cari" title="Cari">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                    </a>

                    <a class="icon-btn" href="{{ route('wishlist') }}" aria-label="Disukai" title="Disukai">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                        </svg>
                    </a>

                    <a class="icon-btn" href="{{ route('home') }}" aria-label="Akun" title="Akun">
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
                </div>
            </div>
        </div>
    </header>

    <main class="page">
        <div class="container">
            <div class="layout">
                <!-- Sidebar -->
                <aside class="side" aria-label="Menu akun">
                    <h3>Keanggotaan</h3>

                    <a href="javascript:void(0)">Riwayat pembelian <span class="meta">(#)</span></a>
                    <a href="javascript:void(0)">Kupon <span class="meta">(#)</span></a>
                    <a href="{{ route('wishlist') }}">Wishlist</a>
                    <a href="javascript:void(0)">Ulasan yang diposting <span class="meta">(#)</span></a>

                    <div class="section-title">Pengaturan profil</div>
                    <a href="javascript:void(0)">Profil <span class="meta">(#)</span></a>
                    <a href="javascript:void(0)">Buku Alamat <span class="meta">(#)</span></a>
                    <a href="javascript:void(0)">Ubah kata sandi saya <span class="meta">(#)</span></a>

                    <form action="{{ route('logout') }}" method="POST" style="margin-top:8px;">
                        @csrf
                        <button type="submit">Logout</button>
                    </form>
                </aside>

                <!-- Main -->
                <section class="main">
                    <h1>Wishlist</h1>

                    <div class="tabs" role="tablist" aria-label="Tab wishlist">
                        <a class="tab is-active" href="javascript:void(0)" role="tab" aria-selected="true">Produk</a>
                        <a class="tab" href="javascript:void(0)" role="tab" aria-selected="false">Penataan Gaya</a>
                    </div>

                    <div class="top-row">
                        <div>Hasil: <span id="wishCount">{{ $count }}</span> produk</div>
                        <div class="sort" title="Pilih berdasarkan">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 4.5h18M6 9h12M10 13.5h4M4 18h16" />
                            </svg>
                            Pilih berdasarkan
                        </div>
                    </div>

                    @if($count === 0)
                        <div class="empty">Wishlist kamu masih kosong.</div>
                    @else
                        @foreach($items as $it)
                            <article class="witem" data-product-id="{{ $it->product_id }}" data-color="{{ $it->color }}"
                                data-size="{{ $it->size }}">
                                <a class="wthumb" href="{{ $it->href ?: '#' }}"
                                    aria-label="Buka {{ $it->name ?: $it->product_id }}">
                                    <img src="{{ $it->img ?: '' }}" alt="{{ $it->name ?: $it->product_id }}">
                                </a>

                                <div>
                                    <div class="wname">{{ $it->name ?: $it->product_id }}</div>
                                    <div class="wmeta">Kode Produk: {{ $it->product_id }}</div>
                                    <div class="wmeta">Warna: {{ $it->color ?: '-' }}</div>
                                    <div class="wmeta">Ukuran: {{ $it->size ?: '-' }}</div>
                                    <div class="wprice">Rp{{ number_format((int) ($it->price ?: 0), 0, ',', '.') }}</div>

                                    <div class="wactions">
                                        <button class="btn-pill js-add-to-cart" type="button">TAMBAHKAN KE KERANJANG</button>
                                    </div>
                                </div>

                                <button class="heart is-active js-toggle-wish" type="button" aria-label="Hapus dari wishlist"
                                    title="Hapus dari wishlist">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                        stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                                    </svg>
                                </button>
                            </article>
                        @endforeach
                    @endif
                </section>
            </div>
        </div>
    </main>

    <script>
        (() => {
            // cart badge: untuk user login, pakai summary dari server (kalau route ada).
            const cartBadge = document.getElementById("cartBadge");
            const renderBadge = (n) => {
                if (!cartBadge) return;
                cartBadge.textContent = String(n || 0);
                cartBadge.style.display = (n || 0) > 0 ? "inline-block" : "none";
            };

            async function refreshCartBadge() {
                try {
                    const res = await fetch("{{ route('cart.summary') }}", { headers: { "Accept": "application/json" } });
                    if (!res.ok) return;
                    const data = await res.json();
                    renderBadge(data.count || 0);
                } catch { }
            }
            refreshCartBadge();

            const wishCountEl = document.getElementById("wishCount");
            const decWishCount = () => {
                if (!wishCountEl) return;
                const n = Math.max(0, parseInt(wishCountEl.textContent || "0", 10) - 1);
                wishCountEl.textContent = String(n);
            };

            document.addEventListener("click", async (e) => {
                const toggleBtn = e.target.closest(".js-toggle-wish");
                if (toggleBtn) {
                    const row = toggleBtn.closest(".witem");
                    if (!row) return;

                    const payload = {
                        product_id: row.getAttribute("data-product-id"),
                        color: row.getAttribute("data-color") || null,
                        size: row.getAttribute("data-size") || null,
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
                        const data = await res.json();
                        if (!res.ok || !data.ok) throw new Error("toggle failed");
                        if (data.action === "removed") {
                            row.remove();
                            decWishCount();
                        }
                    } catch {
                        alert("Gagal menghapus dari wishlist. Coba lagi.");
                    }
                    return;
                }

                const addBtn = e.target.closest(".js-add-to-cart");
                if (addBtn) {
                    const row = addBtn.closest(".witem");
                    if (!row) return;

                    const payload = {
                        product_id: row.getAttribute("data-product-id"),
                        color: row.getAttribute("data-color") || null,
                        size: row.getAttribute("data-size") || null,
                        qty: 1
                    };

                    addBtn.disabled = true;
                    const old = addBtn.textContent;
                    addBtn.textContent = "MENAMBAHKAN...";

                    try {
                        const res = await fetch("{{ route('cart.add') }}", {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                                "Accept": "application/json",
                                "X-CSRF-TOKEN": "{{ csrf_token() }}"
                            },
                            body: JSON.stringify(payload)
                        });
                        const data = await res.json();
                        if (!res.ok || !data.ok) throw new Error("add failed");

                        renderBadge(data.count || 0);
                        addBtn.textContent = "DITAMBAHKAN ✓";
                        setTimeout(() => {
                            addBtn.disabled = false;
                            addBtn.textContent = old;
                        }, 900);
                    } catch {
                        addBtn.disabled = false;
                        addBtn.textContent = old;
                        alert("Gagal menambahkan ke keranjang. Coba lagi.");
                    }
                }
            });
        })();
    </script>

</body>

</html>