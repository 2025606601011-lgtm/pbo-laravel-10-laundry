@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
    <section class="welcome-card">
        <div>
            <h2>Selamat datang, {{ $user->name }}</h2>
            <p>
                @if ($user->isAdmin())
                    Anda masuk sebagai <strong>Admin</strong> dengan akses penuh ke seluruh pengelolaan pelanggan, layanan, transaksi, pembayaran, laporan, dan pengguna.
                @else
                    Anda masuk sebagai <strong>Kasir</strong> dengan akses operasional untuk pengelolaan pelanggan, transaksi cucian, dan pembayaran.
                @endif
            </p>
        </div>
        <span class="badge {{ $user->isAdmin() ? 'badge-admin' : 'badge-kasir' }}" style="background: rgba(255,255,255,0.18); color: #ffffff; padding: 8px 14px; font-size: 0.82rem;">
            Role: {{ $user->roleLabel() }}
        </span>
    </section>

    <section class="stats-grid" aria-label="Ringkasan Data LaundryPro">
        <article class="stat-card">
            <div class="stat-label">Total Pelanggan</div>
            <div class="stat-value">{{ number_format($stats['customers_count']) }}</div>
            <div class="stat-hint">Pelanggan terdaftar di sistem</div>
        </article>

        <article class="stat-card">
            <div class="stat-label">Layanan Aktif</div>
            <div class="stat-value">{{ number_format($stats['active_services_count']) }}</div>
            <div class="stat-hint">Tarif kiloan &amp; satuan tersedia</div>
        </article>

        <article class="stat-card">
            <div class="stat-label">Total Transaksi Order</div>
            <div class="stat-value">{{ number_format($stats['orders_count']) }}</div>
            <div class="stat-hint">Seluruh order masuk</div>
        </article>

        <article class="stat-card">
            <div class="stat-label">Total Pembayaran Lunas</div>
            <div class="stat-value">Rp {{ number_format($stats['paid_total'], 0, ',', '.') }}</div>
            <div class="stat-hint">Akumulasi pembayaran lunas</div>
        </article>
    </section>

    <section class="panel-grid">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Order Terbaru</h3>
                <a href="{{ route('orders.index') }}" class="btn btn-outline" style="padding: 6px 12px; font-size: 0.82rem;">
                    Lihat Transaksi
                </a>
            </div>
            <div class="card-body" style="padding: 0;">
                @if ($recentOrders->isEmpty())
                    <div class="empty-state">
                        Belum ada data transaksi order. Modul transaksi akan dilengkapi pada tahap CRUD berikutnya.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Kode Order</th>
                                    <th>Pelanggan</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentOrders as $order)
                                    <tr>
                                        <td>
                                            <a href="{{ route('orders.show', $order) }}" style="color: var(--lp-primary); font-weight: 700;">
                                                {{ $order->order_code }}
                                            </a>
                                        </td>
                                        <td>{{ $order->customer?->name ?? '-' }}</td>
                                        <td>{{ $order->order_date?->format('d/m/Y') ?? '-' }}</td>
                                        <td><span class="badge {{ $order->statusBadgeClass() }}">{{ $order->statusLabel() }}</span></td>
                                        <td>Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Hak Akses Role Anda</h3>
            </div>
            <div class="card-body">
                <ul class="access-list">
                    <li class="access-item">
                        <span>Dashboard</span>
                        <span class="badge badge-kasir">Diizinkan</span>
                    </li>
                    <li class="access-item">
                        <span>Data Pelanggan</span>
                        <span class="badge badge-kasir">Diizinkan</span>
                    </li>
                    <li class="access-item">
                        <span>Layanan Laundry</span>
                        @if ($user->isAdmin())
                            <span class="badge badge-admin">Khusus Admin</span>
                        @else
                            <span class="badge badge-neutral">Dibatasi</span>
                        @endif
                    </li>
                    <li class="access-item">
                        <span>Transaksi</span>
                        <span class="badge badge-kasir">Diizinkan</span>
                    </li>
                    <li class="access-item">
                        <span>Pembayaran</span>
                        <span class="badge badge-kasir">Diizinkan</span>
                    </li>
                    <li class="access-item">
                        <span>Laporan</span>
                        @if ($user->isAdmin())
                            <span class="badge badge-admin">Khusus Admin</span>
                        @else
                            <span class="badge badge-neutral">Dibatasi</span>
                        @endif
                    </li>
                    <li class="access-item">
                        <span>Manajemen Pengguna</span>
                        @if ($user->isAdmin())
                            <span class="badge badge-admin">Khusus Admin</span>
                        @else
                            <span class="badge badge-neutral">Dibatasi</span>
                        @endif
                    </li>
                </ul>
            </div>
        </div>
    </section>
@endsection
