{{-- resources/views/admin/dashboard.blade.php --}}
{{-- VERSI FINAL BERSIH – KHUSUS COFFEE SHOP & MINUMAN --}}

@extends('layouts.app')
@section('title', 'Dashboard Admin • FazzCoffee')

@section('content')
<div class="min-vh-100" style="background: #ffffff; position: relative; overflow: hidden;">
    <!-- Coffee Bean Pattern Background -->
    <div class="coffee-pattern"></div>
    
    <div class="container-fluid px-4 py-5" style="position: relative; z-index: 1;">

        <!-- Header Selamat Datang -->
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <div class="mb-3">
                    <i class="fas fa-mug-hot me-2" style="font-size: 2.5rem; color: #6f4e37;"></i>
                    <span style="font-size: 1.2rem; color: #8b6f47; font-weight: 600; letter-spacing: 1px;">FAZZCOFFEE</span>
                </div>
                <h1 class="h2 mb-2" style="color: #6f4e37; font-weight: 700;">
                    ☕ Selamat Datang, {{ auth()->user()->name }}
                </h1>
                <p class="text-muted mb-0">
                    <i class="fas fa-calendar me-2"></i>{{ now()->format('l, d F Y • H:i') }} WIB
                </p>
            </div>
            <span class="badge px-4 py-3 shadow-sm rounded-3" style="background: linear-gradient(135deg, #8b6f47 0%, #6f4e37 100%); font-size: 0.95rem; font-weight: 600;">
                <i class="fas fa-crown me-2"></i>ADMIN
            </span>
        </div>

        <!-- Coffee Shop Stats -->
        <div class="mb-5">
            <h5 class="mb-4 fw-bold" style="color: #6f4e37;">
                <i class="fas fa-chart-pie me-2"></i>Ringkasan Coffee Shop Hari Ini
            </h5>
            <div class="row g-3">
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card rounded-4 p-4" style="background: linear-gradient(135deg, #fff9f0 0%, #fff5e8 100%); border: 2px solid #f0e6dc;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted small mb-1 fw-semibold">Total Penjualan Hari Ini</p>
                                <h3 class="fw-bold mb-0" style="color: #6f4e37;">{{ $todayTransactions ?? 0 }}</h3>
                                <small class="text-muted"><i class="fas fa-receipt me-1"></i>Transaksi</small>
                            </div>
                            <div class="stat-icon" style="background: linear-gradient(135deg, #8b6f47 0%, #6f4e37 100%);">
                                <i class="fas fa-cash-register"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card rounded-4 p-4" style="background: linear-gradient(135deg, #fff9f0 0%, #fff5e8 100%); border: 2px solid #f0e6dc;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted small mb-1 fw-semibold">Total Menu Kopi</p>
                                <h3 class="fw-bold mb-0" style="color: #6f4e37;">{{ $totalProducts ?? 0 }}</h3>
                                <small class="text-muted"><i class="fas fa-mug-hot me-1"></i>Menu Tersedia</small>
                            </div>
                            <div class="stat-icon" style="background: linear-gradient(135deg, #8b6f47 0%, #6f4e37 100%);">
                                <i class="fas fa-coffee"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card rounded-4 p-4" style="background: linear-gradient(135deg, #fff9f0 0%, #fff5e8 100%); border: 2px solid #f0e6dc;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted small mb-1 fw-semibold">Kategori Menu</p>
                                <h3 class="fw-bold mb-0" style="color: #6f4e37;">{{ $totalCategories ?? 0 }}</h3>
                                <small class="text-muted"><i class="fas fa-th-large me-1"></i>Kategori</small>
                            </div>
                            <div class="stat-icon" style="background: linear-gradient(135deg, #8b6f47 0%, #6f4e37 100%);">
                                <i class="fas fa-layer-group"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card rounded-4 p-4" style="background: linear-gradient(135deg, #fff9f0 0%, #fff5e8 100%); border: 2px solid #f0e6dc;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted small mb-1 fw-semibold">Stok Rendah</p>
                                <h3 class="fw-bold mb-0" style="color: #6f4e37;">{{ $lowStockProducts ?? 0 }}</h3>
                                <small class="text-muted"><i class="fas fa-exclamation-triangle me-1"></i>Perlu Restock</small>
                            </div>
                            <div class="stat-icon" style="background: linear-gradient(135deg, #8b6f47 0%, #6f4e37 100%);">
                                <i class="fas fa-boxes"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Menu Utama Admin -->
        <div class="mb-5">
            <h4 class="mb-4 fw-bold" style="color: #6f4e37;">
                <i class="fas fa-tasks me-2"></i>Kelola Coffee Shop
            </h4>
            <div class="row g-4">

                <!-- KELOLA KATEGORI -->
                <div class="col-lg-3 col-md-6">
                    <a href="{{ route('categories.index') }}" class="text-decoration-none">
                        <div class="card border-0 h-100 text-center py-4 hover-lift rounded-4 transition-all" style="background: #ffffff; box-shadow: 0 2px 12px rgba(111, 78, 55, 0.08); border: 1px solid #f0e6dc;">
                            <div class="mb-3">
                                <div class="menu-icon-wrapper mx-auto" style="width: 80px; height: 80px; background: linear-gradient(135deg, #fff9f0 0%, #fff5e8 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 3px solid #f0e6dc;">
                                    <i class="fas fa-folder fa-3x" style="color: #8b6f47;"></i>
                                </div>
                            </div>
                            <h5 class="fw-bold mb-2" style="color: #6f4e37;">Kategori Menu</h5>
                            <p class="text-muted small mb-0 px-3">Atur kategori kopi & minuman</p>
                        </div>
                    </a>
                </div>

                <!-- KELOLA PRODUK -->
                <div class="col-lg-3 col-md-6">
                    <a href="{{ route('products.index') }}" class="text-decoration-none">
                        <div class="card border-0 h-100 text-center py-4 hover-lift rounded-4 transition-all" style="background: #ffffff; box-shadow: 0 2px 12px rgba(111, 78, 55, 0.08); border: 1px solid #f0e6dc;">
                            <div class="mb-3">
                                <div class="menu-icon-wrapper mx-auto" style="width: 80px; height: 80px; background: linear-gradient(135deg, #fff9f0 0%, #fff5e8 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 3px solid #f0e6dc;">
                                    <i class="fas fa-mug-hot fa-3x" style="color: #8b6f47;"></i>
                                </div>
                            </div>
                            <h5 class="fw-bold mb-2" style="color: #6f4e37;">Menu Coffee</h5>
                            <p class="text-muted small mb-0 px-3">Kelola resep & harga menu</p>
                        </div>
                    </a>
                </div>

                <!-- RIWAYAT TRANSAKSI -->
                <div class="col-lg-3 col-md-6">
                    <a href="{{ route('admin.history') }}" class="text-decoration-none">
                        <div class="card border-0 h-100 text-center py-4 hover-lift rounded-4 transition-all" style="background: #ffffff; box-shadow: 0 2px 12px rgba(111, 78, 55, 0.08); border: 1px solid #f0e6dc;">
                            <div class="mb-3">
                                <div class="menu-icon-wrapper mx-auto" style="width: 80px; height: 80px; background: linear-gradient(135deg, #fff9f0 0%, #fff5e8 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 3px solid #f0e6dc;">
                                    <i class="fas fa-receipt fa-3x" style="color: #8b6f47;"></i>
                                </div>
                            </div>
                            <h5 class="fw-bold mb-2" style="color: #6f4e37;">Riwayat Order</h5>
                            <p class="text-muted small mb-0 px-3">Pantau pesanan pelanggan</p>
                        </div>
                    </a>
                </div>

                <!-- LAPORAN PENJUALAN -->
                <div class="col-lg-3 col-md-6">
                    <a href="{{ route('admin.sales-report') }}" class="text-decoration-none">
                        <div class="card border-0 h-100 text-center py-4 hover-lift rounded-4 transition-all" style="background: #ffffff; box-shadow: 0 2px 12px rgba(111, 78, 55, 0.08); border: 1px solid #f0e6dc;">
                            <div class="mb-3">
                                <div class="menu-icon-wrapper mx-auto" style="width: 80px; height: 80px; background: linear-gradient(135deg, #fff9f0 0%, #fff5e8 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 3px solid #f0e6dc;">
                                    <i class="fas fa-chart-line fa-3x" style="color: #8b6f47;"></i>
                                </div>
                            </div>
                            <h5 class="fw-bold mb-2" style="color: #6f4e37;">Laporan Keuangan</h5>
                            <p class="text-muted small mb-0 px-3">Analisis performa shop</p>
                        </div>
                    </a>
                </div>

            </div>
        </div>

        <!-- Separator -->
        <hr class="my-5" style="border-color: #e8d5c4; opacity: 0.5;">

        <!-- Produk Terbaru yang Ditambahkan -->
        <div>
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold mb-0" style="color: #6f4e37;">
                    <i class="fas fa-sparkles me-2"></i>Menu Terbaru di FazzCoffee
                </h4>
                <span class="badge rounded-pill px-3 py-2" style="background: linear-gradient(135deg, #fff9f0 0%, #fff5e8 100%); color: #6f4e37; border: 1px solid #f0e6dc;">
                    <i class="fas fa-fire me-1"></i>Fresh Brewed
                </span>
            </div>
            <div class="row g-3">
                @forelse($recentProducts as $product)
                    <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                        <a href="{{ route('products.index') }}" class="text-decoration-none">
                            <div class="card border-0 h-100 hover-card rounded-3 overflow-hidden transition-all" style="box-shadow: 0 2px 8px rgba(111, 78, 55, 0.08); border: 1px solid #f0e6dc;">
                                <!-- Gambar Produk -->
                                <div style="height: 130px; background: #f9f5f0;">
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" 
                                             alt="{{ $product->name }}" 
                                             style="width: 100%; height: 100%; object-fit: cover;">
                                    @else
                                        <div class="d-flex align-items-center justify-content-center h-100">
                                            <i class="fas fa-mug-hot fa-2x" style="color: #8b6f47; opacity: 0.5;"></i>
                                        </div>
                                    @endif
                                </div>

                                <!-- Info Produk -->
                                <div class="card-body p-3" style="background: #ffffff;">
                                    <h6 class="card-title fw-bold mb-2 text-truncate small" style="color: #6f4e37;" title="{{ $product->name }}">
                                        {{ $product->name }}
                                    </h6>
                                    
                                    <div class="mb-3">
                                        <small class="text-muted d-block mb-2">
                                            <i class="fas fa-tag me-1"></i>{{ $product->category->name ?? '-' }}
                                        </small>
                                        <strong class="d-block" style="color: #6f4e37;">Rp {{ number_format($product->price) }}</strong>
                                    </div>

                                    <div class="d-flex gap-2">
                                        <small class="text-muted flex-grow-1">Stok:</small>
                                        @if($product->stock < 5)
                                            <span class="badge bg-danger rounded-pill">{{ $product->stock }}</span>
                                        @elseif($product->stock < 10)
                                            <span class="badge rounded-pill" style="background: #8b6f47;">{{ $product->stock }}</span>
                                        @else
                                            <span class="badge rounded-pill" style="background: #6f4e37;">{{ $product->stock }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert border-0 rounded-4 py-5 text-center" style="background: #f9f5f0; border: 1px solid #e8d5c4;">
                            <i class="fas fa-inbox fa-3x mb-3 d-block" style="color: #8b6f47;"></i>
                            <p class="mb-0" style="color: #6f4e37;">Belum ada produk. <a href="{{ route('products.index') }}" class="fw-bold" style="color: #8b6f47;">Tambah produk baru</a></p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>

    </div>
</div>
@endsection

@push('styles')
<style>
    /* Body background */
    html, body {
        background: #ffffff !important;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* Coffee Pattern Background */
    .coffee-pattern {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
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

    /* Stats Card */
    .stat-card {
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(111, 78, 55, 0.12) !important;
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        box-shadow: 0 4px 12px rgba(111, 78, 55, 0.15);
    }

    /* Menu Icon Wrapper Animation */
    .menu-icon-wrapper {
        transition: all 0.3s ease;
    }

    .hover-lift:hover .menu-icon-wrapper {
        transform: scale(1.1) rotate(5deg);
    }

    /* Hover effects untuk menu cards */
    .hover-lift {
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .hover-lift:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 30px rgba(111, 78, 55, 0.15) !important;
    }

    /* Hover effects untuk produk cards */
    .hover-card {
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .hover-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(111, 78, 55, 0.12) !important;
    }

    /* Rounded corners */
    .rounded-4 {
        border-radius: 1.5rem !important;
    }

    .rounded-3 {
        border-radius: 1rem !important;
    }

    /* Smooth transitions */
    .transition-all {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Icon styling */
    .fa-4x {
        font-size: 3rem;
    }

    .fa-3x {
        font-size: 2.5rem;
    }

    /* Badge styling */
    .badge {
        font-weight: 600;
        padding: 0.4rem 0.8rem;
    }

    /* Separator line */
    hr {
        margin: 2rem 0;
    }

    /* Subtle pulse animation for fresh brewed badge */
    @keyframes pulse {
        0%, 100% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.05);
        }
    }

    .badge:hover {
        animation: pulse 1s ease-in-out infinite;
    }
</style>
@endpush