@extends('layouts.app')

@section('title', 'Tambah Pelanggan')
@section('page_title', 'Tambah Pelanggan')

@section('content')
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Formulir Pelanggan Baru</h2>
            <a href="{{ route('customers.index') }}" class="btn btn-secondary btn-sm">
                &lsaquo; Kembali
            </a>
        </div>

        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    Periksa kembali input Anda sebelum menyimpan data.
                </div>
            @endif

            <form method="POST" action="{{ route('customers.store') }}" novalidate>
                @csrf

                <div class="form-grid">
                    <div class="form-group">
                        <label for="name" class="form-label">
                            Nama Pelanggan <span class="required-mark">*</span>
                        </label>
                        <input
                            id="name"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            class="form-control @error('name') is-invalid @enderror"
                            placeholder="Contoh: Budi Santoso"
                            maxlength="255"
                            required
                            autofocus
                        >
                        @error('name')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="phone" class="form-label">
                            Nomor HP <span class="required-mark">*</span>
                        </label>
                        <input
                            id="phone"
                            type="text"
                            name="phone"
                            value="{{ old('phone') }}"
                            class="form-control @error('phone') is-invalid @enderror"
                            placeholder="Contoh: 081234567890"
                            maxlength="15"
                            required
                        >
                        <div class="form-help">Maksimal 15 karakter.</div>
                        @error('phone')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group form-group-full">
                        <label for="email" class="form-label">Email (Opsional)</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="form-control @error('email') is-invalid @enderror"
                            placeholder="Contoh: budi@example.com"
                            maxlength="255"
                        >
                        @error('email')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group form-group-full">
                        <label for="address" class="form-label">Alamat (Opsional)</label>
                        <textarea
                            id="address"
                            name="address"
                            class="form-control @error('address') is-invalid @enderror"
                            placeholder="Masukkan alamat lengkap pelanggan..."
                            maxlength="1000"
                        >{{ old('address') }}</textarea>
                        @error('address')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('customers.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Pelanggan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
