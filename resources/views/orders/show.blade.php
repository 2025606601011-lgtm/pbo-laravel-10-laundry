@extends('layouts.app')

@section('title', 'Detail Order ' . $order->order_code)
@section('page_title', 'Detail Transaksi Order')

@section('content')
    @php
        $statusKeys = array_keys($statuses);
        $currentStatusIdx = array_search($order->status, $statusKeys, true);
        $totalPaid = $order->totalPaid();
        $totalPrice = (float) $order->total_price;
        $remainingAmount = max(0, $totalPrice - $totalPaid);
        $paymentLabel = $order->paymentStatusLabel();
    @endphp

    <div class="page-toolbar">
        <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
            <span style="font-size: 1.15rem; font-weight: 800; color: var(--lp-text);">{{ $order->order_code }}</span>
            <span class="badge {{ $order->statusBadgeClass() }}">Status: {{ $order->statusLabel() }}</span>
            <span class="badge {{ $paymentLabel === 'Lunas' ? 'badge-kasir' : ($paymentLabel === 'Belum Lunas (DP)' ? 'badge-warning' : 'badge-danger') }}">
                {{ $paymentLabel }}
            </span>
        </div>

        <div class="table-actions">
            <a href="{{ route('orders.create') }}" class="btn btn-primary btn-sm">+ Transaksi Baru</a>
            <a href="{{ route('orders.index') }}" class="btn btn-secondary btn-sm">&lsaquo; Daftar Transaksi</a>
        </div>
    </div>

    <div class="card" style="margin-bottom: 20px;">
        <div class="card-header">
            <h2 class="card-title">Progres Status Cucian</h2>
        </div>
        <div class="card-body">
            <div class="status-stepper">
                @foreach ($statuses as $key => $label)
                    @php
                        $stepIdx = array_search($key, $statusKeys, true);
                        $isDone = $currentStatusIdx !== false && $stepIdx < $currentStatusIdx;
                        $isCurrent = $key === $order->status;
                    @endphp
                    <div class="step-item {{ $isDone ? 'done' : '' }} {{ $isCurrent ? 'current' : '' }}">
                        <span class="step-dot">{{ $stepIdx + 1 }}</span>
                        <span class="step-label">{{ $label }}</span>
                    </div>
                @endforeach
            </div>

            <form method="POST" action="{{ route('orders.update-status', $order) }}" class="status-update-form">
                @csrf
                @method('PATCH')

                <label for="status" class="form-label" style="margin: 0;">Ubah Status Order:</label>
                <select
                    id="status"
                    name="status"
                    class="form-control select-control @error('status') is-invalid @enderror"
                    style="width: auto; min-width: 200px;"
                >
                    @foreach ($statuses as $value => $label)
                        <option value="{{ $value }}" {{ $order->status === $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary btn-sm">Simpan Status</button>
            </form>
            @error('status')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="panel-grid" style="margin-bottom: 20px;">
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Informasi Pelanggan &amp; Order</h2>
                @if ($order->customer)
                    <a href="{{ route('customers.show', $order->customer) }}" class="btn btn-outline btn-sm">
                        Profil Pelanggan
                    </a>
                @endif
            </div>
            <div class="card-body">
                <div class="detail-grid">
                    <div class="detail-item">
                        <div class="detail-label">Nama Pelanggan</div>
                        <div class="detail-value">{{ $order->customer?->name ?? '-' }}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Nomor HP</div>
                        <div class="detail-value">{{ $order->customer?->phone ?? '-' }}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Tanggal Masuk</div>
                        <div class="detail-value">{{ $order->order_date?->format('d/m/Y') ?? '-' }}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Estimasi Selesai</div>
                        <div class="detail-value">{{ $order->estimated_finish?->format('d/m/Y') ?? '-' }}</div>
                    </div>
                    <div class="detail-item form-group-full">
                        <div class="detail-label">Catatan Order</div>
                        <div class="detail-value">{{ $order->notes ?: '-' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Ringkasan Tagihan</h2>
            </div>
            <div class="card-body">
                <div class="detail-grid" style="grid-template-columns: 1fr;">
                    <div class="detail-item">
                        <div class="detail-label">Total Transaksi</div>
                        <div class="detail-value" style="font-size: 1.25rem; color: var(--lp-primary);">
                            Rp {{ number_format($totalPrice, 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Total Dibayar</div>
                        <div class="detail-value">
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

                <div style="margin-top: 14px; font-size: 0.82rem; color: var(--lp-text-muted);">
                    Pencatatan pembayaran &amp; cetak struk akan dilengkapi pada <strong>Tahap 4C (Modul Pembayaran)</strong>.
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Rincian Layanan</h2>
            <span class="badge badge-neutral">{{ $order->orderDetails->count() }} item</span>
        </div>

        <div class="card-body" style="padding: 0;">
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width: 56px;">No</th>
                            <th>Layanan</th>
                            <th>Tipe</th>
                            <th>Harga Satuan (Snapshot)</th>
                            <th>Qty / Berat</th>
                            <th>Subtotal</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->orderDetails as $index => $detail)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><strong>{{ $detail->service?->name ?? 'Layanan' }}</strong></td>
                                <td>
                                    @if ($detail->service)
                                        <span class="badge {{ $detail->service->type === 'kiloan' ? 'badge-admin' : 'badge-warning' }}">
                                            {{ ucfirst($detail->service->type) }}
                                        </span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    Rp {{ number_format((float) $detail->unit_price, 0, ',', '.') }}
                                    @if ($detail->service?->unit)
                                        / {{ $detail->service->unit }}
                                    @endif
                                </td>
                                <td>
                                    {{ rtrim(rtrim(number_format((float) $detail->quantity, 2, ',', '.'), '0'), ',') }}
                                    {{ $detail->service?->unit ?? '' }}
                                </td>
                                <td><strong>Rp {{ number_format((float) $detail->subtotal, 0, ',', '.') }}</strong></td>
                                <td>{{ $detail->notes ?: '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr style="background: var(--lp-surface-muted);">
                            <td colspan="5" style="text-align: right; font-weight: 700;">Total Transaksi</td>
                            <td colspan="2" style="font-size: 1.05rem; font-weight: 800; color: var(--lp-primary);">
                                Rp {{ number_format($totalPrice, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
@endsection
