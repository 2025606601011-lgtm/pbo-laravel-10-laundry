@extends('layouts.app')

@section('title', 'Tambah Layanan Laundry')
@section('page_title', 'Tambah Layanan Laundry')

@section('content')
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Formulir Layanan Laundry Baru</h2>
            <a href="{{ route('services.index') }}" class="btn btn-secondary btn-sm">
                &lsaquo; Kembali
            </a>
        </div>

        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    Periksa kembali input Anda sebelum menyimpan layanan.
                </div>
            @endif

            <form method="POST" action="{{ route('services.store') }}" novalidate>
                @csrf

                <div class="form-grid">
                    <div class="form-group">
                        <label for="name" class="form-label">
                            Nama Layanan <span class="required-mark">*</span>
                        </label>
                        <input
                            id="name"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            class="form-control @error('name') is-invalid @enderror"
                            placeholder="Contoh: Cuci Kilat 6 Jam"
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
                            <option value="kiloan" {{ old('type', 'kiloan') === 'kiloan' ? 'selected' : '' }}>Kiloan</option>
                            <option value="satuan" {{ old('type') === 'satuan' ? 'selected' : '' }}>Satuan</option>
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
                            value="{{ old('unit', 'kg') }}"
                            class="form-control @error('unit') is-invalid @enderror"
                            placeholder="Contoh: kg, pcs, pasang"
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
                            value="{{ old('price') }}"
                            class="form-control @error('price') is-invalid @enderror"
                            placeholder="Contoh: 10000"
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
                            placeholder="Keterangan singkat layanan laundry..."
                            maxlength="1000"
                        >{{ old('description') }}</textarea>
                        @error('description')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group form-group-full">
                        <label class="checkbox-label">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                            <span>Layanan aktif dan tersedia untuk transaksi</span>
                        </label>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('services.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Layanan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
