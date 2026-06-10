@extends('layouts.app')
@section('title', 'Kategori')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="bi bi-tags me-2"></i>Kategori <span class="badge bg-danger">Raw SQL</span></h4>
    <a href="{{ route('categories.create') }}" class="btn btn-dark">
        <i class="bi bi-plus-circle me-1"></i>Tambah
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>No</th><th>Nama</th><th>Deskripsi</th><th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $i => $cat)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td class="fw-semibold">{{ $cat->name }}</td>
                    <td class="text-muted">{{ $cat->description ?? '-' }}</td>
                    <td class="text-center">
                        <a href="{{ route('categories.show', $cat->id) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('categories.edit', $cat->id) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('categories.destroy', $cat->id) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection