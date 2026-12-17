@extends('layouts.app')

@section('title', 'Edit Layanan Laundry')
@section('page_title', 'Edit Layanan Laundry')

@section('content')
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Ubah Layanan: {{ $service->name }}</h2>
            <a href="{{ route('services.index') }}" class="btn btn-secondary btn-sm">
                &lsaquo; Kembali
            </a>
        </div>

        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    Periksa kembali input Anda sebelum menyimpan perubahan.
                </div>
            @endif

            <form method="POST" action="{{ route('services.update', $service) }}" novalidate>
                @csrf
                @method('PUT')

                <div class="form-grid">
                    <div class="form-group">
                        <label for="name" class="form-label">
                            Nama Layanan <span class="required-mark">*</span>
                        </label>
                        <input
                            id="name"
                            type="text"
                            name="name"
                            value="{{ old('name', $service->name) }}"
                            class="form-control @error('name') is-invalid @enderror"
                            maxlength="255"
                            required
                            autofocus
                        >
                        @error('name')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="type" class="form-label">
                            Tipe Layanan <span class="required-mark">*</span>
                        </label>
                        <select
                            id="type"
                            name="type"
                            class="form-control select-control @error('type') is-invalid @enderror"
                            required
                        >
                            <option value="kiloan" {{ old('type', $service->type) === 'kiloan' ? 'selected' : '' }}>Kiloan</option>
                            <option value="satuan" {{ old('type', $service->type) === 'satuan' ? 'selected' : '' }}>Satuan</option>
                        </select>
                        @error('type')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="unit" class="form-label">
                            Satuan <span class="required-mark">*</span>
                        </label>
                        <input
                            id="unit"
                            type="text"
                            name="unit"
                            value="{{ old('unit', $service->unit) }}"
                            class="form-control @error('unit') is-invalid @enderror"
                            maxlength="20"
                            required
                        >
                        <div class="form-help">Maksimal 20 karakter (misal: kg, pcs).</div>
                        @error('unit')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="price" class="form-label">
                            Harga (Rp) <span class="required-mark">*</span>
                        </label>
                        <input
                            id="price"
                            type="number"
                            name="price"
                            value="{{ old('price', (float) $service->price) }}"
                            class="form-control @error('price') is-invalid @enderror"
                            min="0"
                            step="100"
                            required
                        >
                        <div class="form-help">Harga tidak boleh negatif.</div>
                        @error('price')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group form-group-full">
                        <label for="description" class="form-label">Deskripsi (Opsional)</label>
                        <textarea
                            id="description"
                            name="description"
                            class="form-control @error('description') is-invalid @enderror"
                            maxlength="1000"
                        >{{ old('description', $service->description) }}</textarea>
                        @error('description')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group form-group-full">
                        <label class="checkbox-label">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $service->is_active) ? 'checked' : '' }}>
                            <span>Layanan aktif dan tersedia untuk transaksi</span>
                        </label>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('services.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
