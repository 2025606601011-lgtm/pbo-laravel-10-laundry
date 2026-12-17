@extends('layouts.app')

@section('title', 'Catat Pembayaran')
@section('page_title', 'Catat Pembayaran')

@section('content')
    @if ($unpaidOrders->isEmpty())
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Catat Pembayaran Baru</h2>
                <a href="{{ route('payments.index') }}" class="btn btn-secondary btn-sm">&lsaquo; Kembali</a>
            </div>
            <div class="card-body">
                <div class="empty-state" style="padding: 20px 10px;">
                    Saat ini tidak ada order yang memiliki sisa tagihan (semua order sudah lunas atau belum ada order).
                </div>
                <div style="text-align: center; margin-top: 8px;">
                    <a href="{{ route('orders.create') }}" class="btn btn-primary">+ Buat Transaksi Order Baru</a>
                </div>
            </div>
        </div>
    @else
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        @php
            $activeOrderId = old('order_id', $selectedOrderId);
        @endphp

        <div class="panel-grid">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Formulir Pencatatan Pembayaran</h2>
                    <a href="{{ route('payments.index') }}" class="btn btn-secondary btn-sm">&lsaquo; Kembali</a>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('payments.store') }}" id="paymentForm" novalidate>
                        @csrf

                        <div class="form-grid">
                            <div class="form-group form-group-full">
                                <label for="order_id" class="form-label">
                                    Pilih Transaksi Order <span class="required-mark">*</span>
                                </label>
                                <select
                                    id="order_id"
                                    name="order_id"
                                    class="form-control select-control @error('order_id') is-invalid @enderror"
                                    required
                                >
                                    <option value="" data-total="0" data-paid="0" data-remaining="0" data-status="-">
                                        -- Pilih Order yang Akan Dibayar --
                                    </option>
                                    @foreach ($unpaidOrders as $order)
                                        <option
                                            value="{{ $order->id }}"
                                            data-total="{{ (float) $order->total_price }}"
                                            data-paid="{{ $order->totalPaid() }}"
                                            data-remaining="{{ $order->remainingAmount() }}"
                                            data-status="{{ $order->paymentStatusLabel() }}"
                                            {{ (string) $activeOrderId === (string) $order->id ? 'selected' : '' }}
                                        >
                                            {{ $order->order_code }} - {{ $order->customer?->name ?? '-' }} (Sisa: Rp {{ number_format($order->remainingAmount(), 0, ',', '.') }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('order_id')
                                    <div class="field-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="payment_date" class="form-label">
                                    Tanggal Pembayaran <span class="required-mark">*</span>
                                </label>
                                <input
                                    id="payment_date"
                                    type="date"
                                    name="payment_date"
                                    value="{{ old('payment_date', date('Y-m-d')) }}"
                                    class="form-control @error('payment_date') is-invalid @enderror"
                                    required
                                >
                                @error('payment_date')
                                    <div class="field-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="method" class="form-label">
                                    Metode Pembayaran <span class="required-mark">*</span>
                                </label>
                                <select
                                    id="method"
                                    name="method"
                                    class="form-control select-control @error('method') is-invalid @enderror"
                                    required
                                >
                                    <option value="">-- Pilih Metode --</option>
                                    @foreach ($methods as $value => $label)
                                        <option value="{{ $value }}" {{ old('method') === $value ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('method')
                                    <div class="field-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group form-group-full">
                                <label for="amount" class="form-label">
                                    Nominal Pembayaran (Rp) <span class="required-mark">*</span>
                                </label>
                                <input
                                    id="amount"
                                    type="number"
                                    name="amount"
                                    value="{{ old('amount') }}"
                                    class="form-control @error('amount') is-invalid @enderror"
                                    placeholder="Masukkan nominal pembayaran..."
                                    min="1"
                                    step="100"
                                    required
                                >
                                <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-top: 8px;">
                                    <button type="button" class="btn btn-outline btn-sm" id="fillFullBtn">
                                        Isi Lunas (Sisa Tagihan)
                                    </button>
                                    <button type="button" class="btn btn-outline btn-sm" id="fillHalfBtn">
                                        Isi DP 50%
                                    </button>
                                </div>
                                <div class="form-help">Nominal harus lebih dari Rp0 dan tidak boleh melebihi sisa tagihan.</div>
                                @error('amount')
                                    <div class="field-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group form-group-full" style="margin-bottom: 0;">
                                <label for="notes" class="form-label">Catatan Pembayaran (Opsional)</label>
                                <textarea
                                    id="notes"
                                    name="notes"
                                    class="form-control @error('notes') is-invalid @enderror"
                                    placeholder="Contoh: DP awal, pelunasan via transfer BCA, dll..."
                                    maxlength="1000"
                                >{{ old('notes') }}</textarea>
                                @error('notes')
                                    <div class="field-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-actions">
                            <a href="{{ route('payments.index') }}" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary">Simpan Pembayaran</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Ringkasan Tagihan Order</h2>
                </div>
                <div class="card-body">
                    <div class="detail-grid" style="grid-template-columns: 1fr;">
                        <div class="detail-item">
                            <div class="detail-label">Total Transaksi Order</div>
                            <div class="detail-value" id="summaryTotal">Rp 0</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Akumulasi Sudah Dibayar</div>
                            <div class="detail-value" id="summaryPaid">Rp 0</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Sisa Tagihan</div>
                            <div class="detail-value" id="summaryRemaining" style="font-size: 1.25rem; color: var(--lp-danger);">
                                Rp 0
                            </div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Status Saat Ini</div>
                            <div class="detail-value" id="summaryStatus">-</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            (function () {
                const orderSelect = document.getElementById('order_id');
                const amountInput = document.getElementById('amount');
                const totalEl = document.getElementById('summaryTotal');
                const paidEl = document.getElementById('summaryPaid');
                const remainingEl = document.getElementById('summaryRemaining');
                const statusEl = document.getElementById('summaryStatus');
                const fillFullBtn = document.getElementById('fillFullBtn');
                const fillHalfBtn = document.getElementById('fillHalfBtn');

                if (!orderSelect || !amountInput) return;

                function formatRupiah(value) {
                    return 'Rp ' + Math.round(value).toLocaleString('id-ID');
                }

                function getSelectedMeta() {
                    const option = orderSelect.options[orderSelect.selectedIndex];
                    return {
                        total: parseFloat(option ? option.getAttribute('data-total') || '0' : '0'),
                        paid: parseFloat(option ? option.getAttribute('data-paid') || '0' : '0'),
                        remaining: parseFloat(option ? option.getAttribute('data-remaining') || '0' : '0'),
                        status: option ? (option.getAttribute('data-status') || '-') : '-'
                    };
                }

                function updateSummary(prefillIfEmpty) {
                    const meta = getSelectedMeta();
                    if (totalEl) totalEl.textContent = formatRupiah(meta.total);
                    if (paidEl) paidEl.textContent = formatRupiah(meta.paid);
                    if (remainingEl) remainingEl.textContent = formatRupiah(meta.remaining);
                    if (statusEl) statusEl.textContent = meta.status;

                    if (meta.remaining > 0) {
                        amountInput.max = String(meta.remaining);
                        if (prefillIfEmpty && !amountInput.value) {
                            amountInput.value = String(meta.remaining);
                        }
                    } else {
                        amountInput.removeAttribute('max');
                    }
                }

                orderSelect.addEventListener('change', function () {
                    const meta = getSelectedMeta();
                    if (meta.remaining > 0) {
                        amountInput.value = String(meta.remaining);
                    }
                    updateSummary(false);
                });

                if (fillFullBtn) {
                    fillFullBtn.addEventListener('click', function () {
                        const meta = getSelectedMeta();
                        if (meta.remaining > 0) {
                            amountInput.value = String(meta.remaining);
                        }
                    });
                }

                if (fillHalfBtn) {
                    fillHalfBtn.addEventListener('click', function () {
                        const meta = getSelectedMeta();
                        if (meta.remaining > 0) {
                            amountInput.value = String(Math.max(1, Math.round(meta.remaining / 2)));
                        }
                    });
                }

                updateSummary(true);
            })();
        </script>
    @endif
@endsection
