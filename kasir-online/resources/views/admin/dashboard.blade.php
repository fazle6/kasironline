@extends('layouts.app')
@section('title', 'Dashboard Admin • Kasir Online')

@section('content')
<div class="container-fluid px-4 py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800">
                Selamat Datang, <strong>{{ auth()->user()->name }}</strong>
            </h1>
            <p class="text-muted mb-0">{{ now()->format('l, d F Y • H:i') }} WIB</p>
        </div>
        <span class="badge bg-primary fs-6 px-4 py-2 shadow-sm">ADMIN</span>
    </div>

    <!-- Kartu Statistik -->
    <div class="row g-4 mb-5">
        <div class="col-xl-4 col-md-6">
            <div class="card border-0 shadow-sm h-100 text-white position-relative overflow-hidden" 
                 style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); border-radius: 18px;">
                <div class="card-body d-flex justify-content-between align-items-center position-relative z-index-2">
                    <div>
                        <h6 class="mb-2 opacity-90">Total Penjualan</h6>
                        <h2 class="mb-0 fw-bold">Rp {{ number_format($totalSales ?? 0) }}</h2>
                        <small class="opacity-75">Semua waktu</small>
                    </div>
                    <i class="fas fa-wallet fa-4x opacity-25"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="card border-0 shadow-sm h-100 text-white position-relative overflow-hidden"
                 style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 18px;">
                <div class="card-body d-flex justify-content-between align-items-center position-relative z-index-2">
                    <div>
                        <h6 class="mb-2 opacity-90">Penjualan Hari Ini</h6>
                        <h2 class="mb-0 fw-bold">Rp {{ number_format($todaySales ?? 0) }}</h2>
                        <small class="opacity-75">{{ now()->format('d M Y') }}</small>
                    </div>
                    <i class="fas fa-calendar-day fa-4x opacity-25"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="card border-0 shadow-sm h-100 text-white position-relative overflow-hidden"
                 style="background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%); border-radius: 18px;">
                <div class="card-body d-flex justify-content-between align-items-center position-relative z-index-2">
                    <div>
                        <h6 class="mb-2 opacity-90 text-dark">Total Produk</h6>
                        <h2 class="mb-0 fw-bold text-dark">{{ $totalProducts ?? 0 }}</h2>
                        <small class="text-dark opacity-80">item terdaftar</small>
                    </div>
                    <i class="fas fa-boxes fa-4x opacity-30"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Menu Utama -->
    <h4 class="mb-4 text-gray-700">
        <i class="fas fa-tachometer-alt me-2"></i> Menu Utama
    </h4>
    <div class="row g-4 mb-5">
        <div class="col-lg-4 col-md-6">
            <a href="{{ route('products.index') }}" class="text-decoration-none">
                <div class="card border-0 shadow-lg h-100 text-center py-5 hover-lift rounded-4 bg-white">
                    <i class="fas fa-box-open fa-4x text-primary mb-3"></i>
                    <h5 class="fw-bold text-dark">Kelola Produk</h5>
                    <p class="text-muted small">Tambah • Edit • Hapus Produk</p>
                </div>
            </a>
        </div>

        <div class="col-lg-4 col-md-6">
            <a href="{{ route('users.index') }}" class="text-decoration-none">
                <div class="card border-0 shadow-lg h-100 text-center py-5 hover-lift rounded-4 bg-white">
                    <i class="fas fa-users-cog fa-4x text-info mb-3"></i>
                    <h5 class="fw-bold text-dark">Kelola Kasir</h5>
                    <p class="text-muted small">Buat • Edit • Hapus Akun</p>
                </div>
            </a>
        </div>

        <div class="col-lg-4 col-md-6">
            <a href="{{ route('reports.index') }}" class="text-decoration-none">
                <div class="card border-0 shadow-lg h-100 text-center py-5 hover-lift rounded-4 bg-white">
                    <i class="fas fa-file-invoice-dollar fa-4x text-success mb-3"></i>
                    <h5 class="fw-bold text-dark">Laporan Penjualan</h5>
                    <p class="text-muted small">Harian • Export PDF/Excel</p>
                </div>
            </a>
        </div>
    </div>

    <!-- TOMBOL POS — INI YANG DI-FIX! -->
    <div class="text-center my-5">
        <a href="{{ route('pos.index') }}" class="btn btn-success btn-lg px-5 py-4 shadow-lg rounded-pill fw-bold fs-5">
            <i class="fas fa-cash-register me-3 fa-2x"></i>
            BUKA HALAMAN KASIR (POS)
        </a>
        <p class="text-muted mt-3">Klik di atas untuk mulai jualan Nasgor sekarang!</p>
    </div>
</div>
@endsection

@push('styles')
<style>
    .hover-lift {
        transition: all 0.3s ease;
    }
    .hover-lift:hover {
        transform: translateY(-12px);
        box-shadow: 0 25px 50px rgba(0,0,0,0.15) !important;
    }
    .z-index-2 { z-index: 2; }
    .rounded-4 { border-radius: 1.2rem !important; }
</style>
@endpush