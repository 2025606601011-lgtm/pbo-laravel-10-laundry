@extends('layouts.app')

@section('title', 'Detail Pelanggan')
@section('page_title', 'Detail Pelanggan')

@section('content')
    <div class="card" style="margin-bottom: 20px;">
        <div class="card-header">
            <h2 class="card-title">Profil Pelanggan</h2>
            <div class="table-actions">
                <a href="{{ route('customers.edit', $customer) }}" class="btn btn-warning btn-sm">Edit</a>
                <a href="{{ route('customers.index') }}" class="btn btn-secondary btn-sm">&lsaquo; Kembali</a>
            </div>
        </div>

        <div class="card-body">
            <div class="detail-grid">
                <div class="detail-item">
                    <div class="detail-label">Nama Lengkap</div>
                    <div class="detail-value">{{ $customer->name }}</div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Nomor HP</div>
                    <div class="detail-value">{{ $customer->phone }}</div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Email</div>
                    <div class="detail-value">{{ $customer->email ?: '-' }}</div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Total Transaksi Order</div>
                    <div class="detail-value">{{ $customer->orders_count }} order</div>
                </div>

                <div class="detail-item form-group-full">
                    <div class="detail-label">Alamat</div>
                    <div class="detail-value">{{ $customer->address ?: '-' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Riwayat Order Pelanggan</h3>
        </div>
        <div class="card-body" style="padding: 0;">
            @if ($recentOrders->isEmpty())
                <div class="empty-state">
                    Pelanggan ini belum memiliki riwayat transaksi order.
                </div>
            @else
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Kode Order</th>
                                <th>Tanggal Masuk</th>
                                <th>Estimasi Selesai</th>
                                <th>Status</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentOrders as $order)
                                <tr>
                                    <td><strong>{{ $order->order_code }}</strong></td>
                                    <td>{{ $order->order_date?->format('d/m/Y') ?? '-' }}</td>
                                    <td>{{ $order->estimated_finish?->format('d/m/Y') ?? '-' }}</td>
                                    <td><span class="badge badge-neutral">{{ ucfirst($order->status) }}</span></td>
                                    <td>Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
