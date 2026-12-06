@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body p-4">
        <h4 class="fw-bold mb-1">Selamat Datang, {{ Auth::user()->name }}!</h4>
        <p class="text-muted mb-3">
            Anda login menggunakan Role: <span class="badge bg-success">{{ Auth::user()->role->label ?? 'Tidak ada role' }}</span>
        </p>

        <h6 class="fw-bold">Daftar Hak Akses (Permissions) Aktif Anda Saat Ini:</h6>
        <div>
            @forelse(Auth::user()->role->permissions ?? [] as $perm)
                <span class="badge bg-primary me-1 mb-1">{{ $perm->label }} ({{ $perm->name }})</span>
            @empty
                <span class="text-danger small">Role Anda belum memiliki hak akses apa pun.</span>
            @endforelse
        </div>
    </div>
</div>
@endsection