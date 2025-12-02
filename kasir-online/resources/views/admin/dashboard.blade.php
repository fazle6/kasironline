@extends('layouts.app')
@section('title', 'Dashboard Admin • Kasir Online + Game Store')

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
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 text-white" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); border-radius: 18px;">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-2 opacity-90">Total Penjualan</h6>
                        <h2 class="mb-0 fw-bold">Rp {{ number_format($totalSales ?? 0) }}</h2>
                    </div>
                    <i class="fas fa-wallet fa-4x opacity-25"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 18px;">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-2 opacity-90">Penjualan Hari Ini</h6>
                        <h2 class="mb-0 fw-bold">Rp {{ number_format($todaySales ?? 0) }}</h2>
                    </div>
                    <i class="fas fa-calendar-day fa-4x opacity-25"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 text-white" style="background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%); border-radius: 18px;">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-2 opacity-90 text-dark">Produk Fisik</h6>
                        <h2 class="mb-0 fw-bold text-dark">{{ $totalProducts ?? 0 }}</h2>
                    </div>
                    <i class="fas fa-boxes fa-4x opacity-30"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 text-white" style="background: linear-gradient(135deg, #667eea 0%, #f093fb 100%); border-radius: 18px;">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-2 opacity-90">Game Digital</h6>
                        <h2 class="mb-0 fw-bold">{{ $totalGames ?? 0 }}</h2>
                    </div>
                    <i class="fas fa-gamepad fa-4x opacity-25"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Menu Utama -->
    <h4 class="mb-4 text-gray-700">Menu Utama</h4>
    <div class="row g-4 mb-5">

        <!-- KELOLA PRODUK FISIK -->
        <div class="col-lg-4 col-md-6">
            <a href="{{ route('products.index') }}" class="text-decoration-none">
                <div class="card border-0 shadow-lg h-100 text-center py-5 hover-lift rounded-4 bg-white">
                    <i class="fas fa-utensils fa-4x text-success mb-3"></i>
                    <h5 class="fw-bold text-dark">Kelola Produk Fisik</h5>
                    <p class="text-muted small">Nasgor • Minuman • Snack</p>
                </div>
            </a>
        </div>

        <!-- KELOLA GAME DIGITAL — ADMIN -->
        <div class="col-lg-4 col-md-6">
            <a href="{{ route('games.index') }}" class="text-decoration-none">
                <div class="card border-0 shadow-lg h-100 text-center py-5 hover-lift rounded-4 bg-white">
                    <i class="fas fa-gamepad fa-4x text-purple mb-3"></i>
                    <h5 class="fw-bold text-dark">Kelola Produk Game</h5>
                    <p class="text-muted small">Tambah • Edit • Hapus Game</p>
                </div>
            </a>
        </div>

        <!-- POS KASIR -->
        <div class="col-lg-4 col-md-6">
            <a href="{{ route('pos.index') }}" class="text-decoration-none">
                <div class="card border-0 shadow-lg h-100 text-center py-5 hover-lift rounded-4 bg-white">
                    <i class="fas fa-cash-register fa-4x text-primary mb-3"></i>
                    <h5 class="fw-bold text-dark">Buka POS Kasir</h5>
                    <p class="text-muted small">Jual Nasgor & Minuman</p>
                </div>
            </a>
        </div>
    </div>

    <!-- TOMBOL BUKA TOKO GAME SUDAH DIHAPUS SESUAI PERMINTAAN -->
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
    .text-purple { 
        color: #9c27b0 !important; 
    }
    .btn-purple {
        background: linear-gradient(135deg, #9c27b0, #e040fb);
        color: white;
        border: none;
    }
    .btn-purple:hover { 
        background: linear-gradient(135deg, #7b1fa2, #c2185b); 
        color: white;
    }
    .rounded-4 { 
        border-radius: 1.2rem !important; 
    }
</style>
@endpush