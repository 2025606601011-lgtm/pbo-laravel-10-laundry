@extends('layouts.app')

@section('title', 'Detail Pembayaran ' . $payment->payment_code)
@section('page_title', 'Detail Pembayaran')

@section('content')
    @php
        $totalPrice = (float) $order->total_price;
        $totalPaid = $order->totalPaid();
        $remainingAmount = $order->remainingAmount();
    @endphp

    <div class="page-toolbar">
        <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
            <span style="font-size: 1.15rem; font-weight: 800; color: var(--lp-text);">{{ $payment->payment_code }}</span>
            <span class="badge {{ $payment->methodBadgeClass() }}">{{ $payment->methodLabel() }}</span>
            <span class="badge {{ $order->paymentBadgeClass() }}">Order: {{ $order->paymentStatusLabel() }}</span>
        </div>

        <div class="table-actions">
            <a href="{{ route('payments.receipt', $payment) }}" class="btn btn-primary btn-sm">
                Cetak Bukti / Struk
            </a>
            @if (! $order->isPaidOff())
                <a href="{{ route('payments.create', ['order_id' => $order->id]) }}" class="btn btn-success btn-sm">
                    + Bayar Sisa Tagihan
                </a>
            @endif
            <a href="{{ route('orders.show', $order) }}" class="btn btn-outline btn-sm">Detail Order</a>
            <a href="{{ route('payments.index') }}" class="btn btn-secondary btn-sm">&lsaquo; Daftar Pembayaran</a>
        </div>
    </div>

    <div class="panel-grid" style="margin-bottom: 20px;">
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Informasi Pembayaran Ini</h2>
            </div>
            <div class="card-body">
                <div class="detail-grid">
                    <div class="detail-item">
                        <div class="detail-label">Kode Pembayaran</div>
                        <div class="detail-value">{{ $payment->payment_code }}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Tanggal Pembayaran</div>
                        <div class="detail-value">{{ $payment->payment_date?->format('d/m/Y') ?? '-' }}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Metode Pembayaran</div>
                        <div class="detail-value">{{ $payment->methodLabel() }}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Nominal Dibayarkan</div>
                        <div class="detail-value" style="color: var(--lp-primary); font-size: 1.15rem;">
                            Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="detail-item form-group-full">
                        <div class="detail-label">Catatan</div>
                        <div class="detail-value">{{ $payment->notes ?: '-' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Ringkasan Tagihan Order</h2>
            </div>
            <div class="card-body">
                <div class="detail-grid" style="grid-template-columns: 1fr;">
                    <div class="detail-item">
                        <div class="detail-label">Order &amp; Pelanggan</div>
                        <div class="detail-value">
                            {{ $order->order_code }} &middot; {{ $order->customer?->name ?? '-' }}
                        </div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Total Tagihan Order</div>
                        <div class="detail-value">Rp {{ number_format($totalPrice, 0, ',', '.') }}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Total Akumulasi Dibayar</div>
                        <div class="detail-value" style="color: var(--lp-success);">
                            Rp {{ number_format($totalPaid, 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Sisa Tagihan</div>
                        <div class="detail-value" style="color: {{ $remainingAmount > 0 ? 'var(--lp-danger)' : 'var(--lp-success)' }};">
                            Rp {{ number_format($remainingAmount, 0, ',', '.') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Riwayat Pembayaran Order {{ $order->order_code }}</h2>
            <span class="badge badge-neutral">{{ $order->payments->count() }} kali pembayaran</span>
        </div>
        <div class="card-body" style="padding: 0;">
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Kode Pembayaran</th>
                            <th>Tanggal</th>
                            <th>Metode</th>
                            <th>Nominal</th>
                            <th>Catatan</th>
                            <th style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->payments as $item)
                            <tr @if ($item->id === $payment->id) style="background: #f0f9ff;" @endif>
                                <td>
                                    <strong>{{ $item->payment_code }}</strong>
                                    @if ($item->id === $payment->id)
                                        <span class="badge badge-admin" style="margin-left: 6px;">Aktif</span>
                                    @endif
                                </td>
                                <td>{{ $item->payment_date?->format('d/m/Y') ?? '-' }}</td>
                                <td>
                                    <span class="badge {{ $item->methodBadgeClass() }}">
                                        {{ $item->methodLabel() }}
                                    </span>
                                </td>
                                <td><strong>Rp {{ number_format((float) $item->amount, 0, ',', '.') }}</strong></td>
                                <td>{{ $item->notes ?: '-' }}</td>
                                <td>
                                    <a href="{{ route('payments.receipt', $item) }}" class="btn btn-outline btn-sm">
                                        Struk
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
