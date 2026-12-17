@extends('layouts.app')

@section('title', 'Data Pelanggan')
@section('page_title', 'Data Pelanggan')

@section('content')
    <div class="page-toolbar">
        <form method="GET" action="{{ route('customers.index') }}" class="search-form">
            <input
                type="text"
                name="search"
                value="{{ $search }}"
                class="form-control search-input"
                placeholder="Cari nama, nomor HP, atau alamat..."
                aria-label="Cari pelanggan"
            >
            <button type="submit" class="btn btn-primary">Cari</button>
            @if ($search !== '')
                <a href="{{ route('customers.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </form>

        <a href="{{ route('customers.create') }}" class="btn btn-primary">
            + Tambah Pelanggan
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Daftar Pelanggan</h2>
            <span class="badge badge-neutral">Total: {{ $customers->total() }} pelanggan</span>
        </div>

        <div class="card-body" style="padding: 0;">
            @if ($customers->isEmpty())
                <div class="empty-state">
                    @if ($search !== '')
                        Tidak ditemukan pelanggan yang cocok dengan kata kunci <strong>"{{ $search }}"</strong>.
                    @else
                        Belum ada data pelanggan. Klik <strong>+ Tambah Pelanggan</strong> untuk menambahkan data baru.
                    @endif
                </div>
            @else
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th style="width: 56px;">No</th>
                                <th>Nama</th>
                                <th>Nomor HP</th>
                                <th>Email</th>
                                <th>Alamat</th>
                                <th>Jumlah Order</th>
                                <th style="width: 230px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($customers as $index => $customer)
                                <tr>
                                    <td>{{ $customers->firstItem() + $index }}</td>
                                    <td>
                                        <strong>{{ $customer->name }}</strong>
                                    </td>
                                    <td>{{ $customer->phone }}</td>
                                    <td>{{ $customer->email ?: '-' }}</td>
                                    <td>{{ \Illuminate\Support\Str::limit($customer->address ?: '-', 60) }}</td>
                                    <td>
                                        <span class="badge {{ $customer->orders_count > 0 ? 'badge-admin' : 'badge-neutral' }}">
                                            {{ $customer->orders_count }} order
                                        </span>
                                    </td>
                                    <td>
                                        <div class="table-actions">
                                            <a href="{{ route('customers.show', $customer) }}" class="btn btn-outline btn-sm">
                                                Detail
                                            </a>
                                            <a href="{{ route('customers.edit', $customer) }}" class="btn btn-warning btn-sm">
                                                Edit
                                            </a>
                                            <form
                                                method="POST"
                                                action="{{ route('customers.destroy', $customer) }}"
                                                class="inline-form"
                                                onsubmit="return confirm('Yakin ingin menghapus pelanggan {{ addslashes($customer->name) }}?');"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="submit"
                                                    class="btn btn-danger btn-sm"
                                                    @if ($customer->orders_count > 0)
                                                        title="Pelanggan memiliki transaksi dan tidak dapat dihapus"
                                                    @endif
                                                >
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{ $customers->links('components.pagination') }}
            @endif
        </div>
    </div>
@endsection
