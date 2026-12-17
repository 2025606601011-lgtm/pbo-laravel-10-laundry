<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - {{ config('app.name', 'LaundryPro') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/laundrypro.css') }}">
</head>
<body>
    <main class="login-page">
        <section class="login-shell" aria-label="Halaman Masuk LaundryPro">
            <div class="login-brand-panel">
                <div>
                    <div class="brand-mark">
                        <span class="brand-icon" aria-hidden="true">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="2" width="18" height="20" rx="3" />
                                <path d="M3 7h18" />
                                <circle cx="12" cy="14" r="4" />
                                <circle cx="7.5" cy="4.5" r="0.7" fill="currentColor" />
                                <circle cx="10.5" cy="4.5" r="0.7" fill="currentColor" />
                            </svg>
                        </span>
                        <div>
                            <div class="brand-title">{{ config('app.name', 'LaundryPro') }}</div>
                            <div class="brand-subtitle">Sistem Operasional &amp; Kasir Laundry</div>
                        </div>
                    </div>

                    <div class="login-hero">
                        <h1>Kelola order cucian lebih cepat, rapi, dan terkontrol.</h1>
                        <p>
                            Pantau pelanggan, transaksi kiloan maupun satuan, status pengerjaan, hingga pembayaran dalam satu dashboard terintegrasi.
                        </p>

                        <div class="login-highlights">
                            <div class="login-highlight-item">
                                <span class="login-highlight-dot"></span>
                                <span>Kontrol akses terpisah untuk Admin dan Kasir</span>
                            </div>
                            <div class="login-highlight-item">
                                <span class="login-highlight-dot"></span>
                                <span>Pencatatan transaksi &amp; pembayaran Tunai, Transfer, QRIS</span>
                            </div>
                            <div class="login-highlight-item">
                                <span class="login-highlight-dot"></span>
                                <span>Pelacakan status cucian dari diterima hingga diambil</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="login-footer-note">
                    &copy; {{ date('Y') }} LaundryPro. Akses internal karyawan.
                </div>
            </div>

            <div class="login-form-panel">
                <div class="login-form-header">
                    <h2>Masuk ke Akun Anda</h2>
                    <p>Silakan masukkan email dan kata sandi yang terdaftar.</p>
                </div>

                @if (session('status'))
                    <div class="alert alert-success" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.attempt') }}" novalidate>
                    @csrf

                    <div class="form-group">
                        <label for="email" class="form-label">Alamat Email</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="form-control @error('email') is-invalid @enderror"
                            placeholder="nama@laundrypro.test"
                            autocomplete="email"
                            required
                            autofocus
                        >
                        @error('email')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">Kata Sandi</label>
                        <div class="input-wrapper">
                            <input
                                id="password"
                                type="password"
                                name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Masukkan kata sandi"
                                autocomplete="current-password"
                                required
                                style="padding-right: 92px;"
                            >
                            <button
                                type="button"
                                class="password-toggle"
                                id="togglePasswordBtn"
                                aria-label="Tampilkan atau sembunyikan kata sandi"
                            >
                                Tampilkan
                            </button>
                        </div>
                        @error('password')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-row-between">
                        <label class="checkbox-label">
                            <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                            <span>Ingat sesi saya</span>
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">
                        Masuk ke Dashboard
                    </button>
                </form>
            </div>
        </section>
    </main>

    <script>
        (function () {
            const passwordInput = document.getElementById('password');
            const toggleButton = document.getElementById('togglePasswordBtn');

            if (!passwordInput || !toggleButton) return;

            toggleButton.addEventListener('click', function () {
                const isHidden = passwordInput.type === 'password';
                passwordInput.type = isHidden ? 'text' : 'password';
                toggleButton.textContent = isHidden ? 'Sembunyikan' : 'Tampilkan';
            });
        })();
    </script>
</body>
</html>
