{{-- resources/views/login.blade.php --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Masuk | Brand Kamu</title>

    <style>
        :root {
            --container: 1040px;
            --text: #111;
            --muted: rgba(17, 17, 17, .65);
            --line: rgba(0, 0, 0, .12);
            --bg: #fff;
            --red: #e11d2e;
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

        /* Header (simple) */
        header {
            position: sticky;
            top: 0;
            z-index: 50;
            background: #fff;
            border-bottom: 1px solid var(--line);
        }

        .header-inner {
            height: 72px;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 14px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: var(--red);
            color: #fff;
            font-weight: 900;
            font-size: 12px;
            display: grid;
            place-items: center;
            letter-spacing: .06em;
        }

        .brand-name {
            font-weight: 900;
            letter-spacing: .02em;
        }

        /* Page */
        .page {
            padding: 42px 0 80px
        }

        h1 {
            font-size: 44px;
            font-weight: 600;
            letter-spacing: -.02em;
            margin: 18px 0 22px;
        }

        .divider {
            height: 1px;
            background: var(--line);
            margin: 10px 0 34px
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: start;
        }

        /* Right panel */
        .panel {
            border-left: 1px solid var(--line);
            padding-left: 50px;
            min-height: 380px;
        }

        /* Form */
        .field {
            margin-bottom: 22px
        }

        label {
            display: block;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .input {
            width: 100%;
            height: 44px;
            padding: 0 12px;
            border: 1px solid rgba(0, 0, 0, .28);
            border-radius: 0;
            outline: none;
            font-size: 14px;
            background: #fff;
        }

        .input:focus {
            border-color: #111
        }

        .pw-wrap {
            position: relative
        }

        .pw-toggle {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            border: 0;
            background: transparent;
            cursor: pointer;
            padding: 6px;
            color: #111;
            opacity: .75;
        }

        .pw-toggle:hover {
            opacity: 1
        }

        .link {
            display: inline-block;
            margin-top: 6px;
            font-size: 14px;
            color: #0b57d0;
        }

        .link:hover {
            text-decoration: underline
        }

        .btn-primary {
            margin-top: 18px;
            width: 240px;
            height: 54px;
            border: 0;
            border-radius: 999px;
            background: #111;
            color: #fff;
            font-weight: 900;
            letter-spacing: .02em;
            cursor: pointer;
        }

        .btn-primary:hover {
            opacity: .92
        }

        /* Create account */
        .btn-ghost {
            width: 100%;
            height: 54px;
            border-radius: 999px;
            border: 1px solid #111;
            background: #fff;
            color: #111;
            font-weight: 900;
            letter-spacing: .02em;
            cursor: pointer;
        }

        .btn-ghost:hover {
            background: rgba(0, 0, 0, .04)
        }

        .desc {
            margin-top: 16px;
            font-size: 14px;
            line-height: 1.6;
            color: var(--text);
        }

        .desc span {
            color: var(--muted)
        }

        @media (max-width: 860px) {
            .grid {
                grid-template-columns: 1fr;
                gap: 32px
            }

            .panel {
                border-left: 0;
                padding-left: 0;
                border-top: 1px solid var(--line);
                padding-top: 28px;
            }

            h1 {
                font-size: 34px
            }

            .btn-primary {
                width: 100%
            }
        }
    </style>
</head>

<body>
    <header>
        <div class="container">
            <div class="header-inner">
                {{-- Klik logo/brand kembali ke home (WANITA) --}}
                <a class="brand" href="{{ route('home') }}">
                    <div class="logo">LOGO</div>
                    <div class="brand-name">Brand Kamu</div>
                </a>
            </div>
        </div>
    </header>

    <main class="page">
        <div class="container">
            <h1>Masuk</h1>
            <div class="divider"></div>

            <section class="grid">
                {{-- KIRI: Form login --}}
                <div>
                    @if(session('success'))
                        <div style="margin-bottom:16px;color:#0f8a2b;font-size:14px;">
                            {{ session('success') }}
                        </div>
                    @endif
                    <form method="POST" action="{{ route('login.submit') }}">
                        @csrf
                        <div class="field">
                            <label for="email">Alamat email</label>
                            @if ($errors->any())
                                <div style="margin-bottom:16px;color:#b00020;font-size:14px;">
                                    {{ $errors->first() }}
                                </div>
                            @endif
                            <input id="email" name="email" class="input" type="email"
                                placeholder="Masukkan alamat email Anda" required />
                        </div>

                        <div class="field">
                            <label for="password">Kata sandi</label>
                            <div class="pw-wrap">
                                <input id="password" name="password" class="input" type="password"
                                    placeholder="Silakan masukkan kata sandi." required />
                                <button class="pw-toggle" type="button" aria-label="Tampilkan/Sembunyikan kata sandi"
                                    id="togglePw">
                                    {{-- icon mata --}}
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3 12s3.5-7 9-7 9 7 9 7-3.5 7-9 7-9-7-9-7Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
                                    </svg>
                                </button>
                            </div>
                            <a class="link" href="{{ route('password.request') }}">Lupa sandi Anda?</a>
                        </div>

                        <button class="btn-primary" type="submit">MASUK</button>
                    </form>
                </div>

                {{-- KANAN: Buat akun --}}
                <aside class="panel">
                    <a href="{{ route('register') }}">
                        <button class="btn-ghost" type="button">BUAT AKUN</button>
                    </a>

                    <p class="desc">
                        Jika Anda membuat akun, Anda bisa mendapatkan layanan yang dipersonalisasi seperti melihat
                        riwayat pembelian dan mendapatkan kupon diskon dengan keanggotaan Anda.
                        <span>Daftar hari ini, gratis! Buat akun dan dapatkan kupon.</span>
                    </p>
                </aside>
            </section>
        </div>
    </main>

    <script>
        // toggle password visibility
        const btn = document.getElementById('togglePw');
        const pw = document.getElementById('password');
        btn?.addEventListener('click', () => {
            pw.type = (pw.type === 'password') ? 'text' : 'password';
        });
    </script>
</body>

</html>