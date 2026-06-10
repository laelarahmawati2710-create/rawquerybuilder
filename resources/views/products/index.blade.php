@extends('layouts.app')
@section('title', 'Produk')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="bi bi-box-seam me-2"></i>Produk <span class="badge bg-primary">Query Builder</span></h4>
    <a href="{{ route('products.create') }}" class="btn btn-dark">
        <i class="bi bi-plus-circle me-1"></i>Tambah
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>No</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $i => $product)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td class="fw-semibold">{{ $product->name }}</td>
                    <td>{{ $product->category_name ?? '-' }}</td>
                    <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td>
                        <span class="badge {{ $product->stock > 0 ? 'bg-success' : 'bg-danger' }}">
                            {{ $product->stock }} pcs
                        </span>
                    </td>
                    <td class="text-center">
                        <a href="{{ route('products.show', $product->id) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection