@extends('layouts.app')

@section('title', 'Transaksi Order Baru')
@section('page_title', 'Transaksi Order Baru')

@section('content')
    @if ($customers->isEmpty() || $services->isEmpty())
        <div class="alert alert-danger" role="alert">
            @if ($customers->isEmpty())
                Belum ada data pelanggan. Silakan <a href="{{ route('customers.create') }}" style="text-decoration: underline; font-weight: 700;">tambahkan pelanggan</a> terlebih dahulu.
            @endif
            @if ($services->isEmpty())
                Belum ada layanan aktif yang tersedia. Silakan aktifkan layanan terlebih dahulu.
            @endif
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            {{ $errors->first() }}
        </div>
    @endif

    @php
        $oldItems = old('items', [
            ['service_id' => '', 'quantity' => '1', 'notes' => ''],
        ]);
        if (! is_array($oldItems) || count($oldItems) === 0) {
            $oldItems = [['service_id' => '', 'quantity' => '1', 'notes' => '']];
        }
    @endphp

    <form method="POST" action="{{ route('orders.store') }}" id="orderForm" novalidate>
        @csrf

        <div class="card" style="margin-bottom: 20px;">
            <div class="card-header">
                <h2 class="card-title">Informasi Order &amp; Pelanggan</h2>
                <a href="{{ route('orders.index') }}" class="btn btn-secondary btn-sm">
                    &lsaquo; Kembali
                </a>
            </div>

            <div class="card-body">
                <div class="form-grid">
                    <div class="form-group form-group-full">
                        <label for="customer_id" class="form-label">
                            Pelanggan <span class="required-mark">*</span>
                        </label>
                        <select
                            id="customer_id"
                            name="customer_id"
                            class="form-control select-control @error('customer_id') is-invalid @enderror"
                            required
                        >
                            <option value="">-- Pilih Pelanggan --</option>
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}" {{ (string) old('customer_id') === (string) $customer->id ? 'selected' : '' }}>
                                    {{ $customer->name }} ({{ $customer->phone }})
                                </option>
                            @endforeach
                        </select>
                        @error('customer_id')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="order_date" class="form-label">
                            Tanggal Masuk <span class="required-mark">*</span>
                        </label>
                        <input
                            id="order_date"
                            type="date"
                            name="order_date"
                            value="{{ old('order_date', date('Y-m-d')) }}"
                            class="form-control @error('order_date') is-invalid @enderror"
                            required
                        >
                        @error('order_date')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="estimated_finish" class="form-label">
                            Estimasi Selesai (Opsional)
                        </label>
                        <input
                            id="estimated_finish"
                            type="date"
                            name="estimated_finish"
                            value="{{ old('estimated_finish') }}"
                            class="form-control @error('estimated_finish') is-invalid @enderror"
                        >
                        @error('estimated_finish')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group form-group-full" style="margin-bottom: 0;">
                        <label for="notes" class="form-label">Catatan Order (Opsional)</label>
                        <textarea
                            id="notes"
                            name="notes"
                            class="form-control @error('notes') is-invalid @enderror"
                            placeholder="Contoh: Pisahkan pakaian luntur, pewangi lavender..."
                            maxlength="1000"
                        >{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Rincian Layanan Cucian</h2>
                    <div style="font-size: 0.82rem; color: var(--lp-text-muted); margin-top: 2px;">
                        Tarif layanan dikunci sebagai snapshot pada transaksi saat disimpan.
                    </div>
                </div>
                <button type="button" class="btn btn-success btn-sm" id="addItemBtn">
                    + Tambah Layanan
                </button>
            </div>

            <div class="card-body" style="padding: 0;">
                <div class="table-responsive">
                    <table class="data-table" id="orderItemsTable">
                        <thead>
                            <tr>
                                <th style="min-width: 220px;">Layanan <span class="required-mark">*</span></th>
                                <th style="width: 140px;">Harga Satuan</th>
                                <th style="width: 130px;">Qty / Berat <span class="required-mark">*</span></th>
                                <th style="width: 150px;">Subtotal</th>
                                <th style="min-width: 170px;">Catatan Item</th>
                                <th style="width: 84px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="orderItemsBody">
                            @foreach ($oldItems as $idx => $item)
                                <tr class="order-item-row" data-index="{{ $idx }}">
                                    <td>
                                        <select
                                            name="items[{{ $idx }}][service_id]"
                                            class="form-control select-control item-service-select @error("items.{$idx}.service_id") is-invalid @enderror"
                                            required
                                        >
                                            <option value="" data-price="0" data-unit="">-- Pilih Layanan --</option>
                                            @foreach ($services as $service)
                                                <option
                                                    value="{{ $service->id }}"
                                                    data-price="{{ (float) $service->price }}"
                                                    data-unit="{{ $service->unit }}"
                                                    {{ (string) ($item['service_id'] ?? '') === (string) $service->id ? 'selected' : '' }}
                                                >
                                                    {{ $service->name }} ({{ ucfirst($service->type) }} - Rp {{ number_format((float) $service->price, 0, ',', '.') }}/{{ $service->unit }})
                                                </option>
                                            @endforeach
                                        </select>
                                        @error("items.{$idx}.service_id")
                                            <div class="field-error">{{ $message }}</div>
                                        @enderror
                                    </td>
                                    <td>
                                        <span class="item-unit-price" style="font-weight: 600; color: #334155;">Rp 0</span>
                                    </td>
                                    <td>
                                        <div class="input-wrapper">
                                            <input
                                                type="number"
                                                name="items[{{ $idx }}][quantity]"
                                                value="{{ $item['quantity'] ?? '1' }}"
                                                class="form-control item-qty-input @error("items.{$idx}.quantity") is-invalid @enderror"
                                                min="0.01"
                                                step="0.01"
                                                required
                                            >
                                        </div>
                                        <div class="form-help item-unit-label">-</div>
                                        @error("items.{$idx}.quantity")
                                            <div class="field-error">{{ $message }}</div>
                                        @enderror
                                    </td>
                                    <td>
                                        <strong class="item-subtotal" style="color: var(--lp-primary);">Rp 0</strong>
                                    </td>
                                    <td>
                                        <input
                                            type="text"
                                            name="items[{{ $idx }}][notes]"
                                            value="{{ $item['notes'] ?? '' }}"
                                            class="form-control"
                                            placeholder="Opsional..."
                                            maxlength="500"
                                        >
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-danger btn-sm remove-item-btn">
                                            Hapus
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="order-summary-footer">
                    <div>
                        <div style="font-size: 0.82rem; color: var(--lp-text-muted);">
                            Total dihitung ulang secara akurat di server saat order disimpan.
                        </div>
                    </div>
                    <div class="order-grand-total">
                        <span style="font-size: 0.9rem; color: var(--lp-text-muted); font-weight: 600;">Total Transaksi:</span>
                        <strong id="grandTotalDisplay" style="font-size: 1.45rem; color: var(--lp-primary);">Rp 0</strong>
                    </div>
                </div>

                <div style="padding: 0 20px 20px;">
                    <div class="form-actions" style="margin-top: 0;">
                        <a href="{{ route('orders.index') }}" class="btn btn-secondary">Batal</a>
                        <button
                            type="submit"
                            class="btn btn-primary"
                            @if ($customers->isEmpty() || $services->isEmpty()) disabled @endif
                        >
                            Simpan Transaksi Order
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <template id="orderItemRowTemplate">
        <tr class="order-item-row" data-index="__INDEX__">
            <td>
                <select name="items[__INDEX__][service_id]" class="form-control select-control item-service-select" required>
                    <option value="" data-price="0" data-unit="">-- Pilih Layanan --</option>
                    @foreach ($services as $service)
                        <option
                            value="{{ $service->id }}"
                            data-price="{{ (float) $service->price }}"
                            data-unit="{{ $service->unit }}"
                        >
                            {{ $service->name }} ({{ ucfirst($service->type) }} - Rp {{ number_format((float) $service->price, 0, ',', '.') }}/{{ $service->unit }})
                        </option>
                    @endforeach
                </select>
            </td>
            <td>
                <span class="item-unit-price" style="font-weight: 600; color: #334155;">Rp 0</span>
            </td>
            <td>
                <input
                    type="number"
                    name="items[__INDEX__][quantity]"
                    value="1"
                    class="form-control item-qty-input"
                    min="0.01"
                    step="0.01"
                    required
                >
                <div class="form-help item-unit-label">-</div>
            </td>
            <td>
                <strong class="item-subtotal" style="color: var(--lp-primary);">Rp 0</strong>
            </td>
            <td>
                <input
                    type="text"
                    name="items[__INDEX__][notes]"
                    value=""
                    class="form-control"
                    placeholder="Opsional..."
                    maxlength="500"
                >
            </td>
            <td>
                <button type="button" class="btn btn-danger btn-sm remove-item-btn">
                    Hapus
                </button>
            </td>
        </tr>
    </template>

    <script>
        (function () {
            const tbody = document.getElementById('orderItemsBody');
            const template = document.getElementById('orderItemRowTemplate');
            const addBtn = document.getElementById('addItemBtn');
            const grandTotalEl = document.getElementById('grandTotalDisplay');

            if (!tbody || !template || !addBtn || !grandTotalEl) return;

            let nextIndex = tbody.querySelectorAll('.order-item-row').length;

            function formatRupiah(amount) {
                return 'Rp ' + Math.round(amount).toLocaleString('id-ID');
            }

            function recalculate() {
                let grandTotal = 0;
                const rows = tbody.querySelectorAll('.order-item-row');

                rows.forEach(function (row) {
                    const select = row.querySelector('.item-service-select');
                    const qtyInput = row.querySelector('.item-qty-input');
                    const unitPriceEl = row.querySelector('.item-unit-price');
                    const unitLabelEl = row.querySelector('.item-unit-label');
                    const subtotalEl = row.querySelector('.item-subtotal');

                    const selected = select && select.options[select.selectedIndex];
                    const price = selected ? parseFloat(selected.getAttribute('data-price') || '0') : 0;
                    const unit = selected ? (selected.getAttribute('data-unit') || '') : '';
                    const qty = qtyInput ? parseFloat(qtyInput.value || '0') : 0;

                    const validQty = isNaN(qty) || qty < 0 ? 0 : qty;
                    const subtotal = price * validQty;

                    if (unitPriceEl) {
                        unitPriceEl.textContent = unit ? formatRupiah(price) + ' / ' + unit : 'Rp 0';
                    }
                    if (unitLabelEl) {
                        unitLabelEl.textContent = unit ? 'Satuan: ' + unit : '-';
                    }
                    if (subtotalEl) {
                        subtotalEl.textContent = formatRupiah(subtotal);
                    }

                    grandTotal += subtotal;
                });

                grandTotalEl.textContent = formatRupiah(grandTotal);

                const removeBtns = tbody.querySelectorAll('.remove-item-btn');
                removeBtns.forEach(function (btn) {
                    btn.disabled = rows.length <= 1;
                });
            }

            function bindRowEvents(row) {
                const select = row.querySelector('.item-service-select');
                const qtyInput = row.querySelector('.item-qty-input');
                const removeBtn = row.querySelector('.remove-item-btn');

                if (select) select.addEventListener('change', recalculate);
                if (qtyInput) qtyInput.addEventListener('input', recalculate);
                if (removeBtn) {
                    removeBtn.addEventListener('click', function () {
                        if (tbody.querySelectorAll('.order-item-row').length <= 1) return;
                        row.remove();
                        recalculate();
                    });
                }
            }

            addBtn.addEventListener('click', function () {
                const html = template.innerHTML.replace(/__INDEX__/g, String(nextIndex++));
                const wrapper = document.createElement('tbody');
                wrapper.innerHTML = html.trim();
                const newRow = wrapper.firstElementChild;
                if (!newRow) return;
                tbody.appendChild(newRow);
                bindRowEvents(newRow);
                recalculate();
            });

            tbody.querySelectorAll('.order-item-row').forEach(bindRowEvents);
            recalculate();
        })();
    </script>
@endsection
