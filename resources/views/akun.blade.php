{{-- resources/views/akun.blade.php --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Akun</title>

    {{-- JsBarcode untuk generate barcode (SVG) --}}
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>

    <style>
        :root {
            --container: 980px;
            --line: rgba(0, 0, 0, .12);
            --muted: rgba(0, 0, 0, .65);
            --text: #111;
            --bg: #fff;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial;
            background: var(--bg);
            color: var(--text);
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        /* header simple mirip contoh */
        header {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: #fff;
            border-bottom: 1px solid var(--line);
        }

        .container {
            max-width: var(--container);
            margin: 0 auto;
            padding: 0 22px;
        }

        .header-inner {
            height: 68px;
            display: flex;
            align-items: center;
            justify-content: space-between;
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
            background: #e11d2e;
            color: #fff;
            display: grid;
            place-items: center;
            font-weight: 900;
            font-size: 12px;
        }

        .logo-badge {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background: #e11d2e;
            color: #fff;
            display: grid;
            place-items: center;
            font-weight: 900;
        }

        .icon-btn {
            width: 36px;
            height: 36px;
            border-radius: 999px;
            display: grid;
            place-items: center;
            border: 0;
            background: transparent;
            cursor: pointer;
        }

        .icon-btn:hover {
            background: rgba(0, 0, 0, .06);
        }

        .icon-btn svg {
            width: 20px;
            height: 20px;
            display: block;
        }

        /* page */
        main {
            padding: 26px 0 60px;
        }

        h1 {
            font-size: 42px;
            letter-spacing: -0.02em;
            font-weight: 500;
            margin: 10px 0 22px;
        }

        .card {
            border: 1px solid var(--line);
            border-radius: 2px;
            padding: 28px 22px;
            background: #fff;
        }

        .card-title {
            text-align: center;
            font-size: 22px;
            font-weight: 500;
            margin-bottom: 14px;
        }

        .barcode-wrap {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            padding: 6px 0 14px;
        }

        #memberBarcode {
            width: min(520px, 100%);
            height: 92px;
        }

        .barcode-number {
            font-size: 18px;
            letter-spacing: .14em;
            font-weight: 600;
        }

        .card-desc {
            text-align: center;
            color: var(--muted);
            font-size: 14px;
            margin-top: 6px;
        }

        .btn-print {
            margin-top: 16px;
            height: 42px;
            padding: 0 22px;
            border-radius: 999px;
            border: 1px solid rgba(0, 0, 0, .22);
            background: #fff;
            cursor: pointer;
            font-weight: 700;
            letter-spacing: .03em;
        }

        .btn-print:hover {
            background: rgba(0, 0, 0, .04);
        }

        .section {
            margin-top: 24px;
            border-top: 1px solid var(--line);
            padding-top: 22px;
        }

        .section-title {
            font-size: 14px;
            color: var(--muted);
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: .08em;
        }

        .list {
            border-top: 1px solid var(--line);
        }

        .row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 2px;
            border-bottom: 1px solid var(--line);
            font-size: 16px;
        }

        .row:hover {
            background: rgba(0, 0, 0, .02);
        }

        .row .chev {
            width: 18px;
            height: 18px;
            color: rgba(0, 0, 0, .55);
        }

        /* logout button */
        .logout-btn {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 2px;
            border: 0;
            background: transparent;
            cursor: pointer;
            font-size: 16px;
            text-align: left;
        }

        .logout-btn:hover {
            background: rgba(0, 0, 0, .02);
        }

        /* print only barcode area */
        @media print {

            header,
            .section,
            .no-print {
                display: none !important;
            }

            main {
                padding: 0 !important;
            }

            .card {
                border: 0;
                padding: 0;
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
            </div>
        </div>
    </header>

    <main>
        <div class="container">
            <h1>Keanggotaan</h1>

            {{-- Barcode card --}}
            <div class="card" id="printArea">
                <div class="card-title">Barcode keanggotaan</div>

                <div class="barcode-wrap">
                    <svg id="memberBarcode"></svg>
                    <div class="barcode-number" id="memberNumber">—</div>
                    <div class="card-desc">
                        Silakan tunjukkan barcode keanggotaan Anda di kasir saat Anda berbelanja.
                    </div>

                    <button type="button" class="btn-print no-print" id="btnPrint">
                        CETAK BARCODE
                    </button>
                </div>
            </div>

            {{-- Keanggotaan menu --}}
            <div class="section">
                <div class="list" role="list">
                    <a class="row" role="listitem" href="#">
                        <div>Riwayat pembelian</div>
                        <svg class="chev" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5 15.75 12l-7.5 7.5" />
                        </svg>
                    </a>

                    <a class="row" role="listitem" href="#">
                        <div>Kupon</div>
                        <svg class="chev" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5 15.75 12l-7.5 7.5" />
                        </svg>
                    </a>

                    <a class="row" role="listitem" href="#">
                        <div>Wishlist</div>
                        <svg class="chev" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5 15.75 12l-7.5 7.5" />
                        </svg>
                    </a>

                    <a class="row" role="listitem" href="#">
                        <div>Ulasan yang diposting</div>
                        <svg class="chev" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5 15.75 12l-7.5 7.5" />
                        </svg>
                    </a>
                </div>
            </div>

            {{-- Pengaturan Profil --}}
            <div class="section">
                <div class="section-title">Pengaturan Profil</div>

                <div class="list" role="list">
                    <a class="row" role="listitem" href="#">
                        <div>Profil</div>
                        <svg class="chev" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5 15.75 12l-7.5 7.5" />
                        </svg>
                    </a>

                    <a class="row" role="listitem" href="#">
                        <div>Buku Alamat</div>
                        <svg class="chev" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5 15.75 12l-7.5 7.5" />
                        </svg>
                    </a>

                    <a class="row" role="listitem" href="#">
                        <div>Ubah kata sandi saya</div>
                        <svg class="chev" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5 15.75 12l-7.5 7.5" />
                        </svg>
                    </a>

                    <div class="row" role="listitem" style="padding:0;">
                        <form method="POST" action="{{ route('logout') }}" style="width:100%;">
                            @csrf
                            <button class="logout-btn" type="submit">
                                <span>Logout</span>
                                <svg class="chev" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M8.25 4.5 15.75 12l-7.5 7.5" />
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const userKey = @json(auth()->check() ? ('member_barcode_u_' . auth()->id()) : 'member_barcode_guest');

            // ===== helper: generate EAN-13 valid =====
            function randomDigits(n) {
                let s = "";
                for (let i = 0; i < n; i++) s += Math.floor(Math.random() * 10);
                return s;
            }

            // Hitung checksum EAN-13 dari 12 digit pertama
            function ean13Checksum(first12) {
                let sum = 0;
                for (let i = 0; i < 12; i++) {
                    const d = parseInt(first12[i], 10);
                    sum += (i % 2 === 0) ? d : (d * 3);
                }
                return (10 - (sum % 10)) % 10;
            }

            function makeEan13() {
                // 12 digit random (biar mirip sample, diawali 7)
                const first12 = "7" + randomDigits(11);
                const check = ean13Checksum(first12);
                return first12 + String(check);
            }

            // ===== ambil / simpan agar konsisten tiap refresh =====
            let code = localStorage.getItem(userKey);
            if (!code || code.length !== 13) {
                code = makeEan13();
                localStorage.setItem(userKey, code);
            }

            // render number text
            const numberEl = document.getElementById("memberNumber");
            if (numberEl) numberEl.textContent = code;

            // render barcode SVG
            const svgEl = document.getElementById("memberBarcode");
            if (svgEl && window.JsBarcode) {
                JsBarcode(svgEl, code, {
                    format: "ean13",
                    displayValue: false,
                    margin: 0,
                    height: 70
                });
            }

            // print
            document.getElementById("btnPrint")?.addEventListener("click", () => {
                window.print();
            });
        });
    </script>

</body>

</html>