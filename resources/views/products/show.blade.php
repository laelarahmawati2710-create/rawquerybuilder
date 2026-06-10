@extends('layouts.app')
@section('title', 'Detail Produk')
@section('content')

<div class="row justify-content-center">
    <div class="col-md-6">
        <h4 class="mb-3"><i class="bi bi-eye me-2"></i>Detail Produk <span class="badge bg-primary">Query Builder</span></h4>
        <div class="card">
            <div class="card-body p-4">
                <table class="table table-borderless">
                    <tr><td class="text-muted">ID</td><td><strong>#{{ $product->id }}</strong></td></tr>
                    <tr><td class="text-muted">Nama</td><td><strong>{{ $product->name }}</strong></td></tr>
                    <tr><td class="text-muted">Deskripsi</td><td>{{ $product->description ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Harga</td><td class="text-success fw-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</td></tr>
                    <tr><td class="text-muted">Stok</td><td>{{ $product->stock }} pcs</td></tr>
                    <tr><td class="text-muted">Kategori</td><td>{{ $product->category_name ?? '-' }}</td></tr>
                </table>
                <div class="d-flex gap-2">
                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning">Edit</a>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection