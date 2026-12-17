@extends('layouts.app')

@section('title', 'Layanan Laundry')
@section('page_title', 'Layanan Laundry')

@section('content')
    <div class="page-toolbar">
        <form method="GET" action="{{ route('services.index') }}" class="search-form">
            <input
                type="text"
                name="search"
                value="{{ $search }}"
                class="form-control search-input"
                placeholder="Cari nama layanan atau satuan..."
                aria-label="Cari layanan"
            >

            <select name="type" class="form-control select-control" style="width: auto; min-width: 140px;" aria-label="Filter tipe">
                <option value="">Semua Tipe</option>
                <option value="kiloan" {{ $type === 'kiloan' ? 'selected' : '' }}>Kiloan</option>
                <option value="satuan" {{ $type === 'satuan' ? 'selected' : '' }}>Satuan</option>
            </select>

            <select name="status" class="form-control select-control" style="width: auto; min-width: 140px;" aria-label="Filter status">
                <option value="">Semua Status</option>
                <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Aktif</option>
                <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
            </select>

            <button type="submit" class="btn btn-primary">Filter</button>

            @if ($search !== '' || $type !== '' || $status !== '')
                <a href="{{ route('services.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </form>

        <a href="{{ route('services.create') }}" class="btn btn-primary">
            + Tambah Layanan
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Daftar Layanan Laundry</h2>
            <span class="badge badge-admin">Khusus Admin &middot; Total: {{ $services->total() }} layanan</span>
        </div>

        <div class="card-body" style="padding: 0;">
            @if ($services->isEmpty())
                <div class="empty-state">
                    Tidak ada layanan laundry yang sesuai dengan filter saat ini.
                </div>
            @else
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th style="width: 56px;">No</th>
                                <th>Nama Layanan</th>
                                <th>Tipe</th>
                                <th>Satuan</th>
                                <th>Harga</th>
                                <th>Status</th>
                                <th style="width: 220px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($services as $index => $service)
                                <tr>
                                    <td>{{ $services->firstItem() + $index }}</td>
                                    <td>
                                        <strong>{{ $service->name }}</strong>
                                        @if ($service->description)
                                            <div style="font-size: 0.78rem; color: var(--lp-text-muted); margin-top: 2px;">
                                                {{ \Illuminate\Support\Str::limit($service->description, 70) }}
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge {{ $service->type === 'kiloan' ? 'badge-admin' : 'badge-warning' }}">
                                            {{ ucfirst($service->type) }}
                                        </span>
                                    </td>
                                    <td>{{ $service->unit }}</td>
                                    <td><strong>Rp {{ number_format((float) $service->price, 0, ',', '.') }}</strong></td>
                                    <td>
                                        @if ($service->is_active)
                                            <span class="badge badge-kasir">Aktif</span>
                                        @else
                                            <span class="badge badge-danger">Nonaktif</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="table-actions">
                                            <a href="{{ route('services.edit', $service) }}" class="btn btn-warning btn-sm">
                                                Edit
                                            </a>

                                            <form
                                                method="POST"
                                                action="{{ route('services.toggle-status', $service) }}"
                                                class="inline-form"
                                            >
                                                @csrf
                                                @method('PATCH')
                                                <button
                                                    type="submit"
                                                    class="btn btn-sm {{ $service->is_active ? 'btn-secondary' : 'btn-success' }}"
                                                >
                                                    {{ $service->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{ $services->links('components.pagination') }}
            @endif
        </div>
    </div>
@endsection
