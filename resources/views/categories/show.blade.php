@extends('layouts.app')
@section('title', 'Detail Kategori')
@section('content')

<div class="row justify-content-center">
    <div class="col-md-6">
        <h4 class="mb-3"><i class="bi bi-eye me-2"></i>Detail Kategori <span class="badge bg-danger">Raw SQL</span></h4>
        <div class="card">
            <div class="card-body p-4">
                <table class="table table-borderless">
                    <tr><td class="text-muted">ID</td><td><strong>#{{ $category->id }}</strong></td></tr>
                    <tr><td class="text-muted">Nama</td><td><strong>{{ $category->name }}</strong></td></tr>
                    <tr><td class="text-muted">Deskripsi</td><td>{{ $category->description ?? '-' }}</td></tr>
                </table>
                <div class="d-flex gap-2">
                    <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-warning">Edit</a>
                    <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection