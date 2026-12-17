<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Akses Ditolak - {{ config('app.name', 'LaundryPro') }}</title>
    <link rel="stylesheet" href="{{ asset('css/laundrypro.css') }}">
</head>
<body>
    <main class="error-page">
        <section class="error-card">
            <div class="error-code">403</div>
            <h1 style="margin: 0 0 8px; font-size: 1.35rem;">Akses Tidak Diizinkan</h1>
            <p style="margin: 0 0 22px; color: var(--lp-text-muted); font-size: 0.92rem;">
                {{ $exception->getMessage() ?: 'Role akun Anda tidak memiliki hak akses untuk membuka halaman ini.' }}
            </p>
            <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="btn btn-primary">
                {{ auth()->check() ? 'Kembali ke Dashboard' : 'Masuk ke Sistem' }}
            </a>
        </section>
    </main>
</body>
</html>
