@extends('layouts.app')

@section('title', 'Pembayaran')
@section('page_title', 'Pembayaran')

@section('content')
    <div class="page-toolbar">
        <form method="GET" action="{{ route('payments.index') }}" class="search-form">
            <input
                type="text"
                name="search"
                value="{{ $search }}"
                class="form-control search-input"
                placeholder="Cari kode bayar, kode order, nama, atau HP..."
                aria-label="Cari pembayaran"
            >

            <select name="method" class="form-control select-control" style="width: auto; min-width: 145px;" aria-label="Filter metode pembayaran">
                <option value="">Semua Metode</option>
                @foreach ($methods as $value => $label)
                    <option value="{{ $value }}" {{ $method === $value ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>

            <select name="status" class="form-control select-control" style="width: auto; min-width: 150px;" aria-label="Filter status pembayaran">
                <option value="">Semua Status</option>
                @foreach ($statuses as $value => $label)
                    <option value="{{ $value }}" {{ $status === $value ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="btn btn-primary">Filter</button>

            @if ($search !== '' || $method !== '' || $status !== '')
                <a href="{{ route('payments.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </form>

        <a href="{{ route('payments.create') }}" class="btn btn-primary">
            + Catat Pembayaran
        </a>
    </div>

    @if ($pendingOrders->isNotEmpty())
        <div class="card" style="margin-bottom: 20px;">
            <div class="card-header">
                <h2 class="card-title">Tagihan Order Menunggu Pembayaran</h2>
                <span class="badge badge-warning">{{ $pendingOrders->count() }} order belum lunas</span>
            </div>
            <div class="card-body" style="padding: 0;">
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Kode Order</th>
                                <th>Pelanggan</th>
                                <th>Total Tagihan</th>
                                <th>Sudah Dibayar</th>
                                <th>Sisa Tagihan</th>
                                <th>Status</th>
                                <th style="width: 150px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pendingOrders as $pendingOrder)
                                <tr>
                                    <td>
                                        <a href="{{ route('orders.show', $pendingOrder) }}" style="color: var(--lp-primary); font-weight: 700;">
                                            {{ $pendingOrder->order_code }}
                                        </a>
                                    </td>
                                    <td>{{ $pendingOrder->customer?->name ?? '-' }}</td>
                                    <td>Rp {{ number_format((float) $pendingOrder->total_price, 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format($pendingOrder->totalPaid(), 0, ',', '.') }}</td>
                                    <td>
                                        <strong style="color: var(--lp-danger);">
                                            Rp {{ number_format($pendingOrder->remainingAmount(), 0, ',', '.') }}
                                        </strong>
                                    </td>
                                    <td>
                                        <span class="badge {{ $pendingOrder->paymentBadgeClass() }}">
                                            {{ $pendingOrder->paymentStatusLabel() }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('payments.create', ['order_id' => $pendingOrder->id]) }}" class="btn btn-success btn-sm">
                                            Bayar / Lunasi
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Riwayat Transaksi Pembayaran</h2>
            <span class="badge badge-neutral">Total: {{ $payments->total() }} pembayaran</span>
        </div>

        <div class="card-body" style="padding: 0;">
            @if ($payments->isEmpty())
                <div class="empty-state">
                    @if ($search !== '' || $method !== '' || $status !== '')
                        Tidak ditemukan data pembayaran yang sesuai dengan filter.
                    @else
                        Belum ada pembayaran yang dicatat. Klik <strong>+ Catat Pembayaran</strong> untuk menerima DP atau pelunasan.
                    @endif
                </div>
            @else
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th style="width: 56px;">No</th>
                                <th>Kode Bayar</th>
                                <th>Tanggal</th>
                                <th>Kode Order</th>
                                <th>Pelanggan</th>
                                <th>Metode</th>
                                <th>Nominal</th>
                                <th>Status Order</th>
                                <th style="width: 170px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($payments as $index => $payment)
                                <tr>
                                    <td>{{ $payments->firstItem() + $index }}</td>
                                    <td>
                                        <a href="{{ route('payments.show', $payment) }}" style="color: var(--lp-primary); font-weight: 700;">
                                            {{ $payment->payment_code }}
                                        </a>
                                    </td>
                                    <td>{{ $payment->payment_date?->format('d/m/Y') ?? '-' }}</td>
                                    <td>
                                        @if ($payment->order)
                                            <a href="{{ route('orders.show', $payment->order) }}" style="font-weight: 600;">
                                                {{ $payment->order->order_code }}
                                            </a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>{{ $payment->order?->customer?->name ?? '-' }}</td>
                                    <td>
                                        <span class="badge {{ $payment->methodBadgeClass() }}">
                                            {{ $payment->methodLabel() }}
                                        </span>
                                    </td>
                                    <td><strong>Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}</strong></td>
                                    <td>
                                        @if ($payment->order)
                                            <span class="badge {{ $payment->order->paymentBadgeClass() }}">
                                                {{ $payment->order->paymentStatusLabel() }}
                                            </span>
                                        @else
                                            <span class="badge badge-neutral">{{ $payment->statusLabel() }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="table-actions">
                                            <a href="{{ route('payments.show', $payment) }}" class="btn btn-outline btn-sm">
                                                Detail
                                            </a>
                                            <a href="{{ route('payments.receipt', $payment) }}" class="btn btn-secondary btn-sm">
                                                Struk
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{ $payments->links('components.pagination') }}
            @endif
        </div>
    </div>
@endsection
