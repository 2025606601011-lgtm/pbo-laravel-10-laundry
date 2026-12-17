@extends('layouts.app')

@section('title', 'Transaksi Order')
@section('page_title', 'Transaksi Order')

@section('content')
    <div class="page-toolbar">
        <form method="GET" action="{{ route('orders.index') }}" class="search-form">
            <input
                type="text"
                name="search"
                value="{{ $search }}"
                class="form-control search-input"
                placeholder="Cari kode order, nama pelanggan, atau HP..."
                aria-label="Cari transaksi order"
            >

            <select name="status" class="form-control select-control" style="width: auto; min-width: 170px;" aria-label="Filter status order">
                <option value="">Semua Status Cucian</option>
                @foreach ($statuses as $value => $label)
                    <option value="{{ $value }}" {{ $status === $value ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="btn btn-primary">Filter</button>

            @if ($search !== '' || $status !== '')
                <a href="{{ route('orders.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </form>

        <a href="{{ route('orders.create') }}" class="btn btn-primary">
            + Transaksi Baru
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Daftar Transaksi Order</h2>
            <span class="badge badge-neutral">Total: {{ $orders->total() }} transaksi</span>
        </div>

        <div class="card-body" style="padding: 0;">
            @if ($orders->isEmpty())
                <div class="empty-state">
                    @if ($search !== '' || $status !== '')
                        Tidak ada transaksi order yang sesuai dengan filter pencarian.
                    @else
                        Belum ada transaksi order. Klik <strong>+ Transaksi Baru</strong> untuk membuat order pertama.
                    @endif
                </div>
            @else
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th style="width: 56px;">No</th>
                                <th>Kode Order</th>
                                <th>Pelanggan</th>
                                <th>Tgl Masuk</th>
                                <th>Estimasi Selesai</th>
                                <th>Item</th>
                                <th>Total</th>
                                <th>Status Cucian</th>
                                <th>Pembayaran</th>
                                <th style="width: 110px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($orders as $index => $order)
                                @php
                                    $paymentLabel = $order->paymentStatusLabel();
                                @endphp
                                <tr>
                                    <td>{{ $orders->firstItem() + $index }}</td>
                                    <td>
                                        <a href="{{ route('orders.show', $order) }}" style="color: var(--lp-primary); font-weight: 700;">
                                            {{ $order->order_code }}
                                        </a>
                                    </td>
                                    <td>
                                        <strong>{{ $order->customer?->name ?? '-' }}</strong>
                                        @if ($order->customer?->phone)
                                            <div style="font-size: 0.78rem; color: var(--lp-text-muted);">
                                                {{ $order->customer->phone }}
                                            </div>
                                        @endif
                                    </td>
                                    <td>{{ $order->order_date?->format('d/m/Y') ?? '-' }}</td>
                                    <td>{{ $order->estimated_finish?->format('d/m/Y') ?? '-' }}</td>
                                    <td>{{ $order->order_details_count }} layanan</td>
                                    <td><strong>Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}</strong></td>
                                    <td>
                                        <span class="badge {{ $order->statusBadgeClass() }}">
                                            {{ $order->statusLabel() }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge {{ $paymentLabel === 'Lunas' ? 'badge-kasir' : ($paymentLabel === 'Belum Lunas (DP)' ? 'badge-warning' : 'badge-danger') }}">
                                            {{ $paymentLabel }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('orders.show', $order) }}" class="btn btn-outline btn-sm">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{ $orders->links('components.pagination') }}
            @endif
        </div>
    </div>
@endsection
