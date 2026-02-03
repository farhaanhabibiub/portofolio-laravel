<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Buat akun | Brand Kamu</title>

    <style>
        :root {
            --container: 1180px;
            --text: #111;
            --muted: rgba(17, 17, 17, .65);
            --line: rgba(0, 0, 0, .12);
            --bg: #fff;
            --green: #0f8a2b;
            --red: #e11d2e;
            --link: #0b57d0;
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
            padding: 0 24px
        }

        /* Header simple */
        header {
            position: sticky;
            top: 0;
            z-index: 50;
            background: #fff;
            border-bottom: 1px solid var(--line)
        }

        .header-inner {
            height: 72px;
            display: flex;
            align-items: center;
            justify-content: space-between
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px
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
            place-items: center
        }

        .icon-btn {
            border: 0;
            background: transparent;
            cursor: pointer;
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            border-radius: 999px
        }

        .icon-btn:hover {
            background: rgba(0, 0, 0, .05)
        }

        .icon-btn svg {
            width: 20px;
            height: 20px;
            display: block
        }

        /* Promo bar */
        .promo {
            background: #111;
            color: #fff;
            height: 44px;
            display: flex;
            align-items: center
        }

        .promo .container {
            display: flex;
            align-items: center;
            justify-content: space-between
        }

        .promo .txt {
            font-size: 14px
        }

        .promo .arrow {
            opacity: .9;
            font-size: 18px;
            line-height: 1
        }

        /* Page */
        .page {
            padding: 42px 0 90px
        }

        h1 {
            font-size: 52px;
            font-weight: 600;
            letter-spacing: -.02em;
            margin: 10px 0 14px
        }

        .divider {
            height: 1px;
            background: var(--line);
            margin: 12px 0 34px
        }

        .section-title {
            font-size: 36px;
            font-weight: 600;
            margin: 18px 0 20px
        }

        .right-note {
            float: right;
            font-size: 14px;
            color: var(--muted);
            margin-top: 10px
        }

        .right-note b {
            color: #0b57d0;
            font-weight: 700
        }

        .grid {
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 56px;
            align-items: start;
        }

        .field {
            margin-bottom: 22px
        }

        label {
            display: block;
            font-size: 14px;
            margin-bottom: 10px
        }

        .req {
            color: #0b57d0;
            margin-left: 6px;
            font-weight: 700
        }

        .input {
            width: 100%;
            height: 46px;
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
            opacity: .7
        }

        .pw-toggle:hover {
            opacity: 1
        }

        .pw-toggle svg {
            width: 20px;
            height: 20px
        }

        .checks {
            margin: 14px 0 0;
            display: grid;
            gap: 10px
        }

        .check {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 15px;
            line-height: 1.35
        }

        .dot {
            width: 18px;
            height: 18px;
            border-radius: 999px;
            border: 2px solid var(--green);
            display: grid;
            place-items: center;
            flex: 0 0 18px;
            margin-top: 1px;
        }

        .dot svg {
            width: 12px;
            height: 12px;
            display: block;
            color: var(--green)
        }

        .check.muted .dot {
            border-color: rgba(0, 0, 0, .18)
        }

        .check.muted .dot svg {
            display: none
        }

        .check.muted {
            color: var(--muted)
        }

        .row2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px
        }

        /* Radios / checkbox blocks */
        .radio-row,
        .cb-row {
            display: flex;
            gap: 22px;
            flex-wrap: wrap
        }

        .pill {
            display: flex;
            align-items: center;
            gap: 10px;
            border: 1px solid rgba(0, 0, 0, .22);
            padding: 10px 12px;
            border-radius: 10px;
            cursor: pointer;
            user-select: none;
        }

        .pill input {
            accent-color: #111
        }

        .cb-line {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            margin-top: 10px;
            font-size: 14px;
            line-height: 1.5
        }

        .cb-line input {
            margin-top: 3px;
            accent-color: #111
        }

        .cb-line .small {
            color: var(--muted)
        }

        .btn-primary {
            margin-top: 22px;
            width: 320px;
            height: 56px;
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

        .hint {
            font-size: 12px;
            color: var(--muted);
            margin-top: 8px
        }

        @media (max-width: 980px) {
            .grid {
                grid-template-columns: 1fr;
                gap: 28px
            }

            h1 {
                font-size: 40px
            }

            .section-title {
                font-size: 28px
            }

            .btn-primary {
                width: 100%
            }

            .right-note {
                float: none;
                margin: 0 0 10px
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
                    <div style="font-weight:900;letter-spacing:.02em">Brand Kamu</div>
                </a>

                {{-- ikon akun di kanan (opsional) --}}
                <a class="icon-btn" href="{{ route('login') }}" aria-label="Akun" title="Akun">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.6"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15.75 7.5a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.25a7.5 7.5 0 0 1 15 0" />
                    </svg>
                </a>
            </div>
        </div>
    </header>

    <div class="promo">
        <div class="container">
            <div class="txt">Dapatkan harga spesial untuk produk pilihan. Gratis ongkir dengan min. pembelian Rp699.000
            </div>
            <div class="arrow">></div>
        </div>
    </div>

    <main class="page">
        <div class="container">
            <h1>Buat akun</h1>
            <div class="divider"></div>

            <div class="section-title">Detail profil</div>
            <div class="right-note">Wajib diisi <b>*</b></div>

            <section class="grid">
                {{-- FORM --}}
                <form method="POST" action="{{ route('register.submit') }}" id="registerForm">
                    @csrf

                    <div class="field">
                        <label for="email">Alamat email <span class="req">*</span></label>
                        <input class="input" type="email" id="email" name="email"
                            placeholder="Masukkan alamat email Anda" required>
                    </div>

                    <div class="field">
                        <label for="password">Kata sandi <span class="req">*</span></label>
                        <div class="pw-wrap">
                            <input class="input" type="password" id="password" name="password"
                                placeholder="Silakan masukkan kata sandi." minlength="8" maxlength="20" required>
                            <button class="pw-toggle" type="button" id="togglePw"
                                aria-label="Tampilkan/Sembunyikan kata sandi">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.7" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 12s3.5-7 9-7 9 7 9 7-3.5 7-9 7-9-7-9-7Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
                                </svg>
                            </button>
                        </div>

                        {{-- Checklist password --}}
                        <div class="checks" aria-label="Kriteria kata sandi">
                            <div class="check muted" id="chkLen">
                                <span class="dot">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M16.704 5.29a1 1 0 0 1 .006 1.414l-7.5 7.57a1 1 0 0 1-1.42 0L3.29 9.78a1 1 0 1 1 1.42-1.4l3.06 3.1 6.79-6.87a1 1 0 0 1 1.414-.02Z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </span>
                                Antara 8 hingga 20 karakter
                            </div>

                            <div class="check muted" id="chkMix">
                                <span class="dot">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M16.704 5.29a1 1 0 0 1 .006 1.414l-7.5 7.57a1 1 0 0 1-1.42 0L3.29 9.78a1 1 0 1 1 1.42-1.4l3.06 3.1 6.79-6.87a1 1 0 0 1 1.414-.02Z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </span>
                                Gunakan kombinasi angka dan huruf
                            </div>

                            <div class="check muted" id="chkSpec">
                                <span class="dot">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M16.704 5.29a1 1 0 0 1 .006 1.414l-7.5 7.57a1 1 0 0 1-1.42 0L3.29 9.78a1 1 0 1 1 1.42-1.4l3.06 3.1 6.79-6.87a1 1 0 0 1 1.414-.02Z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </span>
                                Boleh menggunakan karakter khusus seperti: !"#$%&'()*+,-./:;&lt;=&gt;?@[\]^_`{|}~
                            </div>
                        </div>
                    </div>

                    <div class="field">
                        <label for="dob">Tanggal lahir</label>
                        <input class="input" type="text" id="dob" name="dob" inputmode="numeric" autocomplete="bday"
                            maxlength="10" placeholder="DD/MM/YYYY">
                        <div class="hint">Contoh: 21/05/2005</div>
                    </div>


                    {{-- TAMBAHAN: Jenis kelamin --}}
                    <div class="field">
                        <label>Jenis kelamin</label>
                        <div class="radio-row">
                            <label class="pill">
                                <input type="radio" name="gender" value="Wanita">
                                Wanita
                            </label>
                            <label class="pill">
                                <input type="radio" name="gender" value="Pria">
                                Pria
                            </label>
                        </div>
                    </div>

                    {{-- TAMBAHAN: Informasi dipersonalisasi (centang saja) --}}
                    <div class="field">
                        <label>Informasi yang dipersonalisasi</label>
                        <div class="cb-line">
                            <input type="checkbox" id="personalized" name="personalized" checked>
                            <div>
                                <div>Saya ingin menerima rekomendasi & informasi yang dipersonalisasi.</div>
                                <div class="small">Contoh: saran produk berdasarkan aktivitas belanja Anda.</div>
                            </div>
                        </div>
                    </div>

                    {{-- TAMBAHAN: Persetujuan keanggotaan --}}
                    <div class="field">
                        <label>Persetujuan keanggotaan <span class="req">*</span></label>
                        <div class="cb-line">
                            <input type="checkbox" id="membership" name="membership" required>
                            <div>
                                <div>Saya setuju dengan Syarat & Ketentuan Keanggotaan dan Kebijakan Privasi.</div>
                                <div class="small">
                                    Dummy deskripsi: Keanggotaan memberi akses ke riwayat pesanan, kupon, promo khusus,
                                    dan pengaturan akun.
                                    Data Anda digunakan untuk layanan akun dan peningkatan pengalaman belanja.
                                </div>
                            </div>
                        </div>
                    </div>

                    <button class="btn-primary" type="submit">DAFTARKAN AKUN</button>
                </form>

                {{-- KANAN KOSONG (buat ruang seperti UI asli) --}}
                <div></div>
            </section>
        </div>
    </main>

    <script>
        // show/hide password
        const togglePw = document.getElementById('togglePw');
        const password = document.getElementById('password');

        togglePw?.addEventListener('click', () => {
            password.type = (password.type === 'password') ? 'text' : 'password';
        });

        // checklist password (live)
        const chkLen = document.getElementById('chkLen');
        const chkMix = document.getElementById('chkMix');
        const chkSpec = document.getElementById('chkSpec');

        function setCheck(el, ok) {
            el.classList.toggle('muted', !ok);
            const dot = el.querySelector('.dot');
            if (!dot) return;
            dot.style.borderColor = ok ? 'var(--green)' : 'rgba(0,0,0,.18)';
            const svg = dot.querySelector('svg');
            if (svg) svg.style.display = ok ? 'block' : 'none';
        }

        function validatePw(v) {
            const lenOk = v.length >= 8 && v.length <= 20;
            const mixOk = /[A-Za-z]/.test(v) && /[0-9]/.test(v);
            const specOk = /[!"#$%&'()*+,\-./:;<=>?@[\\\]^_`{|}~]/.test(v); // minimal 1 spesial
            setCheck(chkLen, lenOk);
            setCheck(chkMix, mixOk);
            setCheck(chkSpec, specOk);
        }

        validatePw(password?.value || "");
        password?.addEventListener('input', (e) => validatePw(e.target.value));
    </script>

    <script>
        const dob = document.getElementById('dob');

        function formatDOB(raw) {
            const digits = (raw || '').replace(/\D/g, '').slice(0, 8);
            const dd = digits.slice(0, 2);
            const mm = digits.slice(2, 4);
            const yy = digits.slice(4, 8);

            if (digits.length === 0) return '';

            if (digits.length <= 2) {
                let out = dd;
                if (digits.length === 2) out += '/';
                return out;
            }

            if (digits.length <= 4) {
                let out = dd + '/' + mm;
                if (digits.length === 4) out += '/';
                return out;
            }

            return dd + '/' + mm + '/' + yy;
        }

        function setCaret(el, pos) {
            requestAnimationFrame(() => el.setSelectionRange(pos, pos));
        }

        function digitsBeforePos(value, pos) {
            return value.slice(0, pos).replace(/\D/g, '').length;
        }

        function caretFromDigitsCount(dCount) {
            // dCount = jumlah digit sebelum caret (0..8)
            // pos tampilan = digit + slash (setelah 2 digit dan 4 digit)
            let p = dCount;
            if (dCount >= 2) p += 1;
            if (dCount >= 4) p += 1;
            return p;
        }

        // Format saat input biasa
        dob?.addEventListener('input', (e) => {
            const el = e.target;
            const oldPos = el.selectionStart || 0;
            const dCount = digitsBeforePos(el.value, oldPos);

            el.value = formatDOB(el.value);

            let newPos = caretFromDigitsCount(dCount);
            newPos = Math.min(newPos, el.value.length);
            setCaret(el, newPos);
        });

        // ✅ Hapus yang “tidak nyangkut slash”
        dob?.addEventListener('keydown', (e) => {
            const el = e.target;
            const pos = el.selectionStart || 0;
            const posEnd = el.selectionEnd || 0;

            // kalau sedang select range, biarkan normal
            if (pos !== posEnd) return;

            // Backspace: kalau tepat setelah '/', geser 1 langkah ke kiri (melewati slash)
            if (e.key === 'Backspace') {
                if (pos > 0 && el.value[pos - 1] === '/') {
                    e.preventDefault();
                    const newPos = pos - 1; // lompat sebelum slash
                    // hapus 1 digit sebelum slash
                    const dCount = digitsBeforePos(el.value, newPos);
                    const digits = el.value.replace(/\D/g, '');
                    const newDigits = digits.slice(0, Math.max(0, dCount - 1)) + digits.slice(dCount);
                    el.value = formatDOB(newDigits);
                    setCaret(el, caretFromDigitsCount(Math.max(0, dCount - 1)));
                }
                return;
            }

            // Delete: kalau tepat di depan '/', geser 1 langkah ke kanan (melewati slash)
            if (e.key === 'Delete') {
                if (pos < el.value.length && el.value[pos] === '/') {
                    e.preventDefault();
                    const newPos = pos + 1; // lompat setelah slash
                    // hapus 1 digit setelah slash
                    const dCount = digitsBeforePos(el.value, newPos);
                    const digits = el.value.replace(/\D/g, '');
                    const newDigits = digits.slice(0, dCount) + digits.slice(dCount + 1);
                    el.value = formatDOB(newDigits);
                    setCaret(el, caretFromDigitsCount(dCount));
                }
                return;
            }
        });
    </script>
    <script>
        const form = document.getElementById('registerForm');
        form?.addEventListener('submit', (e) => {
            window.location.href = "{{ route('login') }}"; // arahkan ke login
        });
    </script>
</body>

</html>