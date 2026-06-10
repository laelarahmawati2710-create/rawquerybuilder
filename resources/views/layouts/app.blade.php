<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Laravel CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .card { border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.08); border-radius: 12px; }
        .table thead th { background-color: #343a40; color: white; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/"><i class="bi bi-database-fill me-2"></i>Laravel CRUD</a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link {{ request()->routeIs('categories.*') ? 'active fw-bold' : '' }}"
               href="{{ route('categories.index') }}">
                <i class="bi bi-tags me-1"></i>Kategori
                <span class="badge bg-danger ms-1" style="font-size:0.65rem">Raw SQL</span>
            </a>
            <a class="nav-link {{ request()->routeIs('products.*') ? 'active fw-bold' : '' }}"
               href="{{ route('products.index') }}">
                <i class="bi bi-box-seam me-1"></i>Produk
                <span class="badge bg-primary ms-1" style="font-size:0.65rem">Query Builder</span>
            </a>
        </div>
    </div>
</nav>

<div class="container py-4">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>