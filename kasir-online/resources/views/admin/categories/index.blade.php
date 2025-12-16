@extends('layouts.app')
@section('title', 'Kelola Kategori')

@section('content')
<div class="min-vh-100 position-relative" style="background: #ffffff; overflow: hidden;">
    <div class="coffee-pattern"></div>

    <div class="container py-5 position-relative" style="z-index: 1;">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
            <div>
                <p class="text-uppercase text-muted mb-1 small fw-semibold" style="letter-spacing: 1px;">Coffee Shop</p>
                <h2 class="fw-bold mb-1" style="color: #6f4e37;">
                    <i class="fas fa-folder-open me-2"></i>Kelola Kategori
                </h2>
                <p class="text-muted mb-0">Atur kategori menu kopi & minuman untuk FazzCoffee</p>
            </div>
            <div class="d-flex gap-2 align-items-center">
                <span class="badge rounded-pill px-3 py-2" style="background: #fff5e8; color: #6f4e37; border: 1px solid #f0e6dc;">
                    <i class="fas fa-layer-group me-2"></i>{{ $categories->total() }} Kategori
                </span>
                <a href="{{ route('categories.create') }}" class="btn" style="background: linear-gradient(135deg, #8b6f47 0%, #6f4e37 100%); color: #fff; box-shadow: 0 8px 16px rgba(111,78,55,0.18);">
                    <i class="fas fa-plus me-2"></i>Tambah Kategori
                </a>
            </div>
        </div>

        @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 d-flex align-items-center" role="alert" style="background: #e8fff1; color: #1f7a4d;">
            <i class="fas fa-check-circle me-2"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm rounded-4 d-flex align-items-center" role="alert" style="background: #ffecec; color: #b00020;">
            <i class="fas fa-exclamation-circle me-2"></i>
            <div>{{ session('error') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if($categories->count() > 0)
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden" style="background: #ffffff; border: 1px solid #f0e6dc;">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0 coffee-table">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th>Nama Kategori</th>
                                <th>Deskripsi</th>
                                <th width="20%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categories as $category)
                            <tr>
                                <td class="fw-semibold" style="color: #6f4e37;">{{ $loop->iteration + ($categories->currentPage() - 1) * $categories->perPage() }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="badge rounded-pill px-3 py-2" style="background: #fff5e8; color: #6f4e37; border: 1px solid #f0e6dc;">
                                            <i class="fas fa-mug-hot me-2"></i>{{ $category->name }}
                                        </div>
                                    </div>
                                </td>
                                <td class="text-muted">
                                    {{ $category->description ?: 'Belum ada deskripsi' }}
                                </td>
                                <td class="text-center">
                                    <div class="d-inline-flex gap-2">
                                        <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm text-white px-3" style="background: linear-gradient(135deg, #8b6f47 0%, #6f4e37 100%); box-shadow: 0 6px 12px rgba(111,78,55,0.15);">
                                            <i class="fas fa-edit me-1"></i> Edit
                                        </a>
                                        <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm" style="background: #ffecec; color: #b00020; border: 1px solid #f5c2c7;" onclick="return confirm('Yakin hapus?')">
                                                <i class="fas fa-trash me-1"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="mt-4">
            {{ $categories->links() }}
        </div>
        @else
        <div class="card border-0 shadow-sm rounded-4 text-center py-5" style="background: #f9f5f0; border: 1px solid #e8d5c4;">
            <i class="fas fa-seedling fa-3x mb-3" style="color: #8b6f47;"></i>
            <h4 class="fw-bold" style="color: #6f4e37;">Belum ada kategori</h4>
            <p class="text-muted mb-3">Mulai dengan membuat kategori baru untuk mengorganisir menu kopi Anda</p>
            <a href="{{ route('categories.create') }}" class="btn" style="background: linear-gradient(135deg, #8b6f47 0%, #6f4e37 100%); color: #fff; box-shadow: 0 8px 16px rgba(111,78,55,0.18);">
                <i class="fas fa-plus me-2"></i> Buat Kategori Pertama
            </a>
        </div>
        @endif

        <div class="mt-4 d-flex justify-content-end">
            <a href="{{ route('dashboard') }}" class="btn" style="color: #6f4e37; border: 1px solid #f0e6dc; background: #fff;">
                <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
            </a>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    html, body { background: #ffffff !important; }
    body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }

    .coffee-pattern {
        position: absolute;
        inset: 0;
        opacity: 0.03;
        background-image:
            radial-gradient(circle at 20% 30%, #6f4e37 2px, transparent 2px),
            radial-gradient(circle at 60% 70%, #8b6f47 2px, transparent 2px),
            radial-gradient(circle at 80% 10%, #6f4e37 1.5px, transparent 1.5px),
            radial-gradient(circle at 40% 80%, #8b6f47 1.5px, transparent 1.5px);
        background-size: 200px 200px, 150px 150px, 180px 180px, 220px 220px;
        background-position: 0 0, 50px 60px, 110px 20px, 70px 100px;
        pointer-events: none;
    }

    .coffee-table thead {
        background: linear-gradient(135deg, #8b6f47 0%, #6f4e37 100%);
        color: #fff;
    }

    .coffee-table tbody tr:hover {
        background: #fff9f2;
    }

    .coffee-table th, .coffee-table td {
        vertical-align: middle;
        border-color: #f0e6dc;
    }

    .btn:focus { box-shadow: none !important; }
</style>
@endpush
