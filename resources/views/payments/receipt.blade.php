<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk Pembayaran {{ $payment->payment_code }} - {{ config('app.name', 'LaundryPro') }}</title>
    <link rel="stylesheet" href="{{ asset('css/laundrypro.css') }}">
    <style>
        .receipt-page {
            min-height: 100vh;
            padding: 28px 16px;
            background: var(--lp-bg);
        }

        .receipt-actions {
            max-width: 720px;
            margin: 0 auto 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .receipt-sheet {
            max-width: 720px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid var(--lp-border);
            border-radius: 14px;
            padding: 32px;
            box-shadow: var(--lp-shadow);
        }

        .receipt-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            padding-bottom: 18px;
            border-bottom: 2px dashed var(--lp-border);
            margin-bottom: 20px;
        }

        .receipt-brand h1 {
            margin: 0 0 4px;
            font-size: 1.4rem;
            color: var(--lp-text);
        }

        .receipt-brand p {
            margin: 0;
            font-size: 0.85rem;
            color: var(--lp-text-muted);
        }

        .receipt-meta {
            text-align: right;
            font-size: 0.86rem;
        }

        .receipt-section-title {
            margin: 20px 0 10px;
            font-size: 0.84rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--lp-text-muted);
        }

        .receipt-summary {
            margin-top: 20px;
            padding: 16px 18px;
            border-radius: 10px;
            background: var(--lp-surface-muted);
            border: 1px solid var(--lp-border);
            display: grid;
            gap: 8px;
        }

        .receipt-summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.92rem;
        }

        .receipt-summary-row.total {
            padding-top: 8px;
            border-top: 1px solid var(--lp-border);
            font-weight: 800;
            font-size: 1.05rem;
        }

        .receipt-footer {
            margin-top: 24px;
            padding-top: 16px;
            border-top: 2px dashed var(--lp-border);
            text-align: center;
            font-size: 0.82rem;
            color: var(--lp-text-muted);
        }

        @media print {
            .no-print {
                display: none !important;
            }

            .receipt-page {
                background: #ffffff;
                padding: 0;
            }

            .receipt-sheet {
                border: none;
                box-shadow: none;
                padding: 0;
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
    @php
        $totalPrice = (float) $order->total_price;
        $totalPaid = $order->totalPaid();
        $remainingAmount = $order->remainingAmount();
    @endphp

    <main class="receipt-page">
        <div class="receipt-actions no-print">
            <a href="{{ route('payments.show', $payment) }}" class="btn btn-secondary">
                &lsaquo; Kembali ke Detail Pembayaran
            </a>
            <button type="button" class="btn btn-primary" onclick="window.print()">
                Cetak Bukti / Struk
            </button>
        </div>

        <article class="receipt-sheet">
            <header class="receipt-header">
                <div class="receipt-brand">
                    <h1>{{ config('app.name', 'LaundryPro') }}</h1>
                    <p>Bukti Resmi Pembayaran Transaksi Laundry</p>
                </div>
                <div class="receipt-meta">
                    <div><strong>{{ $payment->payment_code }}</strong></div>
                    <div>Tgl Bayar: {{ $payment->payment_date?->format('d/m/Y') ?? '-' }}</div>
                    <div>Kode Order: <strong>{{ $order->order_code }}</strong></div>
                </div>
            </header>

            <div class="detail-grid" style="margin-bottom: 18px;">
                <div class="detail-item">
                    <div class="detail-label">Pelanggan</div>
                    <div class="detail-value">{{ $order->customer?->name ?? '-' }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Nomor HP</div>
                    <div class="detail-value">{{ $order->customer?->phone ?? '-' }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Tanggal Masuk / Estimasi</div>
                    <div class="detail-value">
                        {{ $order->order_date?->format('d/m/Y') ?? '-' }}
                        @if ($order->estimated_finish)
                            &ndash; {{ $order->estimated_finish->format('d/m/Y') }}
                        @endif
                    </div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Status Pembayaran Order</div>
                    <div class="detail-value">
                        <span class="badge {{ $order->paymentBadgeClass() }}">
                            {{ $order->paymentStatusLabel() }}
                        </span>
                    </div>
                </div>
            </div>

            <h2 class="receipt-section-title">Rincian Layanan Order</h2>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Layanan</th>
                            <th>Qty</th>
                            <th>Tarif</th>
                            <th style="text-align: right;">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->orderDetails as $detail)
                            <tr>
                                <td>{{ $detail->service?->name ?? 'Layanan' }}</td>
                                <td>
                                    {{ rtrim(rtrim(number_format((float) $detail->quantity, 2, ',', '.'), '0'), ',') }}
                                    {{ $detail->service?->unit ?? '' }}
                                </td>
                                <td>Rp {{ number_format((float) $detail->unit_price, 0, ',', '.') }}</td>
                                <td style="text-align: right;">Rp {{ number_format((float) $detail->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="receipt-summary">
                <div class="receipt-summary-row">
                    <span>Total Transaksi Order</span>
                    <strong>Rp {{ number_format($totalPrice, 0, ',', '.') }}</strong>
                </div>
                <div class="receipt-summary-row">
                    <span>Pembayaran Ini ({{ $payment->payment_code }} &middot; {{ $payment->methodLabel() }})</span>
                    <strong>Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}</strong>
                </div>
                <div class="receipt-summary-row">
                    <span>Total Akumulasi Sudah Dibayar</span>
                    <strong>Rp {{ number_format($totalPaid, 0, ',', '.') }}</strong>
                </div>
                <div class="receipt-summary-row total">
                    <span>Sisa Tagihan</span>
                    <span style="color: {{ $remainingAmount > 0 ? 'var(--lp-danger)' : 'var(--lp-success)' }};">
                        Rp {{ number_format($remainingAmount, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            @if ($order->payments->count() > 1)
                <h2 class="receipt-section-title">Riwayat Pembayaran Order</h2>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Tanggal</th>
                                <th>Metode</th>
                                <th style="text-align: right;">Nominal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->payments as $item)
                                <tr>
                                    <td>{{ $item->payment_code }}</td>
                                    <td>{{ $item->payment_date?->format('d/m/Y') ?? '-' }}</td>
                                    <td>{{ $item->methodLabel() }}</td>
                                    <td style="text-align: right;">Rp {{ number_format((float) $item->amount, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            <footer class="receipt-footer">
                Terima kasih telah mempercayakan cucian Anda kepada {{ config('app.name', 'LaundryPro') }}.<br>
                Dicetak pada {{ now()->format('d/m/Y H:i') }}.
            </footer>
        </article>
    </main>
</body>
</html>
