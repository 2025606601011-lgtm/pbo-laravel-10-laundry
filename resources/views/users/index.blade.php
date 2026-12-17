@extends('layouts.app')

@section('title', 'Manajemen Pengguna')
@section('page_title', 'Manajemen Pengguna')

@section('content')
    <div class="page-toolbar">
        <form method="GET" action="{{ route('users.index') }}" class="search-form">
            <input type="text" name="search" value="{{ $search }}" class="form-control search-input" placeholder="Cari nama atau email...">
            <button type="submit" class="btn btn-primary">Cari</button>
            @if ($search !== '')<a href="{{ route('users.index') }}" class="btn btn-secondary">Reset</a>@endif
        </form>
        <button type="button" class="btn btn-primary" onclick="document.getElementById('formTambah').classList.toggle('hidden')">+ Tambah Pengguna</button>
    </div>

    @if (session('status'))
        <div class="alert alert-success" style="margin-bottom:16px;padding:12px 16px;background:#dcfce7;color:#166534;border-radius:10px;">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger" style="margin-bottom:16px;padding:12px 16px;background:#fee2e2;color:#991b1b;border-radius:10px;">
            <ul style="margin:0;padding-left:18px;">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="card hidden" id="formTambah" style="margin-bottom:20px;">
        <div class="card-header"><h2 class="card-title">Tambah Pengguna Baru</h2></div>
        <div class="card-body">
            <form method="POST" action="{{ route('users.store') }}">
                @csrf
                <div class="form-grid" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px;">
                    <input type="text" name="name" class="form-control" placeholder="Nama" required>
                    <input type="email" name="email" class="form-control" placeholder="Email" required>
                    <select name="role" class="form-control">
                        <option value="kasir">Kasir</option>
                        <option value="admin">Admin</option>
                    </select>
                    <input type="password" name="password" class="form-control" placeholder="Password (min 6)" required minlength="6">
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi Password" required>
                </div>
                <button type="submit" class="btn btn-primary" style="margin-top:14px;">Simpan</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h2 class="card-title">Daftar Pengguna</h2><span class="badge badge-neutral">{{ $users->total() }} pengguna</span></div>
        <div class="card-body" style="padding:0;">
            @if ($users->isEmpty())
                <div class="empty-state">Belum ada pengguna.</div>
            @else
                <div class="table-responsive">
                    <table class="data-table">
                        <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Bergabung</th><th style="width:200px">Aksi</th></tr></thead>
                        <tbody>
                            @foreach ($users as $u)
                                <tr>
                                    <td class="fw-semibold">{{ $u->name }} @if($u->id === auth()->id())<span class="badge badge-neutral">Anda</span>@endif</td>
                                    <td>{{ $u->email }}</td>
                                    <td><span class="badge {{ $u->isAdmin() ? 'badge-admin' : 'badge-kasir' }}">{{ $u->roleLabel() }}</span></td>
                                    <td>{{ $u->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <button type="button" class="btn btn-outline btn-sm" onclick="toggleEdit({{ $u->id }})">Edit</button>
                                        @if ($u->id !== auth()->id())
                                        <form method="POST" action="{{ route('users.destroy', $u) }}" class="d-inline" onsubmit="return confirm('Hapus pengguna {{ $u->name }}?')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                        @endif
                                    </td>
                                </tr>
                                <tr id="edit-{{ $u->id }}" class="hidden">
                                    <td colspan="5" style="background:#f8fafc;">
                                        <form method="POST" action="{{ route('users.update', $u) }}" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:10px;align-items:end;">
                                            @csrf @method('PUT')
                                            <input type="text" name="name" value="{{ $u->name }}" class="form-control" required>
                                            <input type="email" name="email" value="{{ $u->email }}" class="form-control" required>
                                            <select name="role" class="form-control">
                                                <option value="kasir" {{ $u->role==='kasir'?'selected':'' }}>Kasir</option>
                                                <option value="admin" {{ $u->role==='admin'?'selected':'' }}>Admin</option>
                                            </select>
                                            <input type="password" name="password" class="form-control" placeholder="Password baru (kosongkan jika tidak diubah)">
                                            <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password baru">
                                            <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div style="padding:16px;">{{ $users->links('components.pagination') }}</div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
<script>
function toggleEdit(id){ document.getElementById('edit-'+id).classList.toggle('hidden'); }
</script>
@endpush
