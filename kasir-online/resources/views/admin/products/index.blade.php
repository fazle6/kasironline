@extends('layouts.app')
@section('title', 'Kelola Produk')

@section('content')
<div class="min-vh-100 position-relative" style="background: #ffffff; overflow: hidden;">
    <div class="coffee-pattern"></div>

    <div class="container py-5 position-relative" style="z-index: 1;">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
            <div>
                <p class="text-uppercase text-muted mb-1 small fw-semibold" style="letter-spacing: 1px;">FazzCoffee</p>
                <h2 class="fw-bold mb-1" style="color: #6f4e37;">
                    <i class="fas fa-mug-hot me-2"></i>Kelola Menu Coffee
                </h2>
                <p class="text-muted mb-0">Atur daftar menu kopi, harga, stok, dan kategori</p>
            </div>
            <div class="d-flex gap-2 align-items-center">
                <span class="badge rounded-pill px-3 py-2" style="background: #fff5e8; color: #6f4e37; border: 1px solid #f0e6dc;">
                    <i class="fas fa-coffee me-2"></i>{{ $products->total() }} Menu
                </span>
                <a href="{{ route('products.create') }}" class="btn" style="background: linear-gradient(135deg, #8b6f47 0%, #6f4e37 100%); color: #fff; box-shadow: 0 8px 16px rgba(111,78,55,0.18);">
                    <i class="fas fa-plus me-2"></i>Tambah Produk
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

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden" style="background: #ffffff; border: 1px solid #f0e6dc;">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0 coffee-table">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="12%">Gambar</th>
                                <th>Nama</th>
                                <th>Harga</th>
                                <th>Kategori</th>
                                <th>Stok</th>
                                <th width="15%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($products as $i => $product)
                            <tr>
                                <td class="fw-semibold" style="color: #6f4e37;">{{ ($products->currentPage()-1)*$products->perPage() + $i + 1 }}</td>
                                <td>
                                    <div class="ratio ratio-1x1" style="width: 70px;">
                                        <div class="rounded-3 overflow-hidden border" style="border-color: #f0e6dc !important; background: #f9f5f0;">
                                            @if($product->image)
                                                <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" style="object-fit: cover; width: 100%; height: 100%;">
                                            @else
                                                <div class="d-flex align-items-center justify-content-center h-100">
                                                    <i class="fas fa-mug-hot" style="color: #8b6f47; opacity: 0.6;"></i>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="fw-semibold" style="color: #6f4e37;">
                                    {{ $product->name }}
                                    <div class="small text-muted">Rp {{ number_format($product->price) }}</div>
                                </td>
                                <td style="color: #6f4e37;">Rp {{ number_format($product->price) }}</td>
                                <td>
                                    @if($product->category)
                                        <span class="badge rounded-pill px-3 py-2" style="background: #fff5e8; color: #6f4e37; border: 1px solid #f0e6dc;">
                                            <i class="fas fa-layer-group me-1"></i>{{ $product->category->name }}
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">Tanpa Kategori</span>
                                    @endif
                                </td>
                                <td>
                                    @if($product->stock > 10)
                                        <span class="badge rounded-pill" style="background: #6f4e37;">{{ $product->stock }}</span>
                                    @elseif($product->stock > 0)
                                        <span class="badge rounded-pill" style="background: #8b6f47;">{{ $product->stock }}</span>
                                    @else
                                        <span class="badge bg-danger rounded-pill">0</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="d-inline-flex gap-2">
                                        <a href="{{ route('products.edit', $product) }}" class="btn btn-sm text-white px-3" style="background: linear-gradient(135deg, #8b6f47 0%, #6f4e37 100%); box-shadow: 0 6px 12px rgba(111,78,55,0.15);">
                                            <i class="fas fa-edit me-1"></i> Edit
                                        </a>
                                        <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm" style="background: #ffecec; color: #b00020; border: 1px solid #f5c2c7;" onclick="return confirm('Yakin hapus?')">
                                                <i class="fas fa-trash me-1"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="d-flex flex-column align-items-center gap-2" style="color: #6f4e37;">
                                        <i class="fas fa-inbox fa-2x" style="color: #8b6f47;"></i>
                                        <div class="fw-semibold">Belum ada produk</div>
                                        <small class="text-muted">Tambahkan menu kopi pertama Anda</small>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="mt-4 d-flex justify-content-end">
            {{ $products->links() }}
        </div>

        <div class="mt-3 d-flex justify-content-end">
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