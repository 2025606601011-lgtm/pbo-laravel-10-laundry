@extends('layouts.app')

@section('title', $title)
@section('page_title', $title)

@section('content')
    <div class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title">{{ $title }}</h2>
                <div style="font-size: 0.85rem; color: var(--lp-text-muted); margin-top: 2px;">
                    {{ $subtitle }}
                </div>
            </div>
            <span class="badge {{ $accessScope === 'Khusus Admin' ? 'badge-admin' : 'badge-kasir' }}">
                Akses: {{ $accessScope }}
            </span>
        </div>
        <div class="card-body">
            <p style="margin: 0 0 18px; color: #334155;">
                {{ $description }}
            </p>
            <a href="{{ route('dashboard') }}" class="btn btn-primary">
                Kembali ke Dashboard
            </a>
        </div>
    </div>
@endsection
