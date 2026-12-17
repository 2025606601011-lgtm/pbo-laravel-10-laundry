@extends('layouts.app')

@section('title', 'Laporan')
@section('page_title', 'Laporan Pendapatan')

@section('content')
    <div class="page-toolbar">
        <form method="GET" action="{{ route('reports.index') }}" class="search-form">
            <input type="date" name="from" value="{{ $from }}" class="form-control" style="width:auto;" aria-label="Dari tanggal">
            <input type="date" name="to" value="{{ $to }}" class="form-control" style="width:auto;" aria-label="Sampai tanggal">
            <select name="type" class="form-control select-control" style="width:auto; min-width:140px;" onchange="this.form.submit()">
                <option value="harian" {{ $type === 'harian' ? 'selected' : '' }}>Per Hari</option>
                <option value="bulanan" {{ $type === 'bulanan' ? 'selected' : '' }}>Per Bulan</option>
                <option value="rentang" {{ $type === 'rentang' ? 'selected' : '' }}>Rentang Tanggal</option>
            </select>
            <button type="submit" class="btn btn-primary">Terapkan</button>
            <button type="button" class="btn btn-secondary" onclick="window.print()">Cetak</button>
        </form>
    </div>

    <div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(180px,1fr)); margin-bottom:20px;">
        <div class="card"><div class="card-body"><div class="stat-value" style="font-size:1.4rem; font-weight:700; color:var(--lp-primary);">Rp {{ number_format($stats['total_pendapatan'],0,',','.') }}</div><div style="font-size:.85rem;color:#64748b">Total Pendapatan</div></div></div>
        <div class="card"><div class="card-body"><div style="font-size:1.4rem;font-weight:700;">{{ $stats['jumlah_pembayaran'] }}</div><div style="font-size:.85rem;color:#64748b">Jumlah Pembayaran</div></div></div>
        <div class="card"><div class="card-body"><div style="font-size:1.4rem;font-weight:700;">{{ $stats['jumlah_order'] }}</div><div style="font-size:.85rem;color:#64748b">Order Masuk</div></div></div>
        <div class="card"><div class="card-body"><div style="font-size:1.4rem;font-weight:700;color:var(--lp-success,#16a34a);">{{ $stats['order_lunas'] }}</div><div style="font-size:.85rem;color:#64748b">Order Lunas</div></div></div>
        <div class="card"><div class="card-body"><div style="font-size:1.4rem;font-weight:700;color:var(--lp-danger);">{{ $stats['order_belum_lunas'] }}</div><div style="font-size:.85rem;color:#64748b">Belum Lunas</div></div></div>
        <div class="card"><div class="card-body"><div style="font-size:1.4rem;font-weight:700;">Rp {{ number_format($stats['rata_rata'],0,',','.') }}</div><div style="font-size:.85rem;color:#64748b">Rata-rata / Bayar</div></div></div>
    </div>

    @if (count($harian) > 0)
    <div class="card" style="margin-bottom:20px;">
        <div class="card-header"><h2 class="card-title">Pendapatan Harian</h2></div>
        <div class="card-body">
            <canvas id="chartHarian" height="90"></canvas>
        </div>
    </div>
    @endif

    <div class="card">
        <div class="card-header"><h2 class="card-title">Detail Pembayaran</h2><span class="badge badge-neutral">{{ $payments->total() }} data</span></div>
        <div class="card-body" style="padding:0;">
            @if ($payments->isEmpty())
                <div class="empty-state">Tidak ada pembayaran pada periode {{ \Carbon\Carbon::parse($from)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($to)->format('d/m/Y') }}.</div>
            @else
                <div class="table-responsive">
                    <table class="data-table">
                        <thead><tr><th>Tanggal</th><th>Kode Bayar</th><th>Order</th><th>Pelanggan</th><th>Metode</th><th>Nominal</th><th>Status</th></tr></thead>
                        <tbody>
                            @foreach ($payments as $p)
                                <tr>
                                    <td>{{ $p->payment_date?->format('d/m/Y') }}</td>
                                    <td><a href="{{ route('payments.show', $p) }}" style="font-weight:700;color:var(--lp-primary)">{{ $p->payment_code }}</a></td>
                                    <td>{{ $p->order?->order_code ?? '-' }}</td>
                                    <td>{{ $p->order?->customer?->name ?? '-' }}</td>
                                    <td><span class="badge {{ $p->methodBadgeClass() }}">{{ $p->methodLabel() }}</span></td>
                                    <td><strong>Rp {{ number_format((float)$p->amount,0,',','.') }}</strong></td>
                                    <td><span class="badge {{ $p->status === 'lunas' ? 'badge-kasir' : 'badge-warning' }}">{{ $p->statusLabel() }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div style="padding:16px;">{{ $payments->links('components.pagination') }}</div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
@if (count($harian) > 0)
new Chart(document.getElementById('chartHarian'), {
    type: 'bar',
    data: {
        labels: @json($harian->pluck('tanggal')),
        datasets: [{ label: 'Pendapatan', data: @json($harian->pluck('total')), backgroundColor: '#2563eb', borderRadius: 6 }]
    },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { callback: v => 'Rp ' + (v/1000) + 'rb' } } } }
});
@endif
</script>
@endpush
