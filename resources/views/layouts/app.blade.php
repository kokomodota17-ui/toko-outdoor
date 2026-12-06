<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Basecamp Gear - Sistem Informasi Toko Outdoor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f5; }
        .navbar-outdoor { background-color: #1b4332; }
        .btn-outdoor { background-color: #2d6a4f; color: white; }
        .btn-outdoor:hover { background-color: #1b4332; color: white; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-outdoor shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
            <i class="bi bi-compass me-1"></i> BASECAMP GEAR
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-bold' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                </li>

                {{-- Menu muncul otomatis sesuai centang permission RBAC --}}
                @if(Auth::user()->hasPermission('manage_categories'))
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('categories.*') ? 'active fw-bold' : '' }}" href="{{ route('categories.index') }}">Kategori</a>
                </li>
                @endif

                @if(Auth::user()->hasPermission('manage_products'))
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('products.*') ? 'active fw-bold' : '' }}" href="{{ route('products.index') }}">Produk Gear</a>
                </li>
                @endif

                @if(Auth::user()->hasPermission('manage_orders'))
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('orders.*') ? 'active fw-bold' : '' }}" href="{{ route('orders.index') }}">Pesanan Masuk</a>
                </li>
                @endif

                @if(Auth::user()->hasPermission('create_order'))
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('catalog.*') ? 'active fw-bold' : '' }}" href="{{ route('catalog.index') }}">Katalog & Belanja</a>
                </li>
                @endif

                @if(Auth::user()->hasPermission('manage_users'))
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('users.*') ? 'active fw-bold' : '' }}" href="{{ route('users.index') }}">Kelola User</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('rbac.*') ? 'active fw-bold' : '' }}" href="{{ route('rbac.index') }}">
                        <i class="bi bi-shield-lock"></i> Pengaturan RBAC
                    </a>
                </li>
                @endif
            </ul>

            <div class="d-flex align-items-center">
                <span class="badge bg-warning text-dark me-2 text-uppercase">{{ Auth::user()->role->name ?? 'No Role' }}</span>
                <span class="navbar-text text-white me-3 small">{{ Auth::user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-outline-light btn-sm" type="submit">Logout</button>
                </form>
            </div>
        </div>
    </div>
</nav>

<div class="container pb-5">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>