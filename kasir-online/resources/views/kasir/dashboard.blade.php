@extends('layouts.app')

@section('title', 'Dashboard Kasir • FazzCoffee')

@section('content')
<div class="min-vh-100 position-relative" style="background: #ffffff; overflow: hidden;">
    <div class="coffee-pattern"></div>
    
    <div class="container-fluid px-4 py-5 position-relative" style="z-index: 1;">
        
        <!-- Header -->
        <div class="mb-5">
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

        <!-- Main Content -->
        <div class="row g-4 justify-content-center">
            <!-- KARTU UTAMA - POS -->
            <div class="col-lg-6 col-md-6">
                <a href="{{ route('pos.index') }}" class="text-decoration-none">
                    <div class="card border-0 rounded-4 overflow-hidden shadow-lg h-100 hover-card" 
                         style="min-height: 400px; background: linear-gradient(135deg, #fff9f0 0%, #fff5e8 100%); border: 2px solid #f0e6dc !important;">
                        <div class="card-body p-5 position-relative d-flex flex-column justify-content-center align-items-center text-center">
                            <div class="mb-4" style="width: 100px; height: 100px; background: linear-gradient(135deg, #8b6f47 0%, #6f4e37 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 20px rgba(111,78,55,0.2);">
                                <i class="fas fa-cash-register fa-3x" style="color: #fff;"></i>
                            </div>
                            <h2 class="fw-bold mb-2" style="color: #6f4e37;">Mulai Transaksi</h2>
                            <p class="lead mb-4 text-muted">Point of Sale - Kasir Coffee Shop</p>
                            <div class="btn fw-bold px-5 py-3 rounded-pill" style="background: linear-gradient(135deg, #8b6f47 0%, #6f4e37 100%); color: #fff; box-shadow: 0 8px 16px rgba(111,78,55,0.2);">
                                <i class="fas fa-arrow-right me-2"></i>Buka POS
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Info Kasir Section -->
            <div class="col-lg-6 col-md-6">
                <div class="card border-0 rounded-4 shadow-lg h-100" style="min-height: 400px; background: linear-gradient(135deg, #fff9f0 0%, #fff5e8 100%); border: 2px solid #f0e6dc !important;">
                    <div class="card-body p-5 d-flex flex-column">
                        <div class="text-center mb-4">
                            <div class="mb-3" style="width: 80px; height: 80px; background: linear-gradient(135deg, #8b6f47 0%, #6f4e37 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; box-shadow: 0 8px 20px rgba(111,78,55,0.2);">
                                <i class="fas fa-user-circle fa-3x" style="color: #fff;"></i>
                            </div>
                            <h4 class="fw-bold mb-0" style="color: #6f4e37;">
                                Informasi Kasir
                            </h4>
                        </div>
                        
                        <div class="d-flex flex-column gap-4 flex-grow-1 justify-content-center">
                            <div class="p-3 rounded-3" style="background: #ffffff;">
                                <div class="mb-2">
                                    <small class="text-uppercase" style="color: #8b6f47; font-weight: 600; letter-spacing: 0.5px;">Nama Kasir</small>
                                </div>
                                <div style="color: #6f4e37; font-weight: 700; font-size: 1.1rem;">
                                    {{ auth()->user()->name }}
                                </div>
                            </div>
                            
                            <div class="p-3 rounded-3" style="background: #ffffff;">
                                <div class="mb-2">
                                    <small class="text-uppercase" style="color: #8b6f47; font-weight: 600; letter-spacing: 0.5px;">Email</small>
                                </div>
                                <div style="color: #6f4e37; font-weight: 600;">
                                    {{ auth()->user()->email }}
                                </div>
                            </div>
                            
                            <div class="p-3 rounded-3" style="background: #ffffff;">
                                <div class="mb-2">
                                    <small class="text-uppercase" style="color: #8b6f47; font-weight: 600; letter-spacing: 0.5px;">Role</small>
                                </div>
                                <div>
                                    <span class="badge rounded-pill px-4 py-2" style="background: linear-gradient(135deg, #8b6f47 0%, #6f4e37 100%); color: white; font-size: 0.95rem;">
                                        <i class="fas fa-user me-2"></i>User
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('styles')
<style>
    * {
        margin: 0;
        padding: 0;
    }

    html, body {
        background: #ffffff !important;
        margin: 0 !important;
        padding: 0 !important;
        min-height: 100vh;
        color: #000000;
    }

    body {
        background-attachment: fixed;
    }

    #app {
        background: #ffffff !important;
        min-height: 100vh;
    }

    /* Navbar styling */
    nav {
        background: transparent !important;
    }

    /* Main content */
    main {
        background: #ffffff !important;
    }

    .container-fluid {
        background: transparent;
    }

    .bg-gradient {
        background: #ffffff !important;
    }

    /* Hover card effect */
    .hover-card {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
    }
    
    .hover-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15) !important;
    }

    /* Button style */
    .btn-success {
        background: linear-gradient(135deg, #28a745, #20c997) !important;
        border: none;
    }

    .btn-white {
        background: white !important;
        border: 2px solid #333 !important;
        color: #333 !important;
    }

    .btn-white:hover {
        background: #f8f9fa !important;
    }

    /* Rounded corners */
    .rounded-4 {
        border-radius: 1.5rem !important;
    }

    /* Transition class */
    .transition-all {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Card styling */
    .card {
        border: 2px solid #d0d0d0;
        background: #ffffff !important;
    }

    /* KBD styling */
    kbd {
        font-family: 'SF Mono', Monaco, 'Cascadia Code', 'Roboto Mono', Consolas, 'Courier New', monospace;
        font-size: 0.85rem;
        background: #f0f0f0 !important;
        border: 1px solid #d0d0d0 !important;
        color: #333 !important;
    }

    /* Shadow improvements */
    .shadow-lg {
        box-shadow: 0 4px 12px rgba(0,0,0,0.1) !important;
    }

    .shadow-sm {
        box-shadow: 0 2px 8px rgba(0,0,0,0.08) !important;
    }

    /* Text improvements */
    .lead {
        font-size: 1.1rem;
        color: #000000;
    }

    .display-5 {
        letter-spacing: -0.5px;
        color: #000000;
    }

    /* Badge styling */
    .badge {
        background: #333333 !important;
        color: white !important;
        border: none;
    }

    /* Text color adjustments */
    .text-white {
        color: #000000 !important;
    }

    .text-muted {
        color: #000000 !important;
    }

    .text-dark {
        color: #000000 !important;
    }

    h1, h2, h3, h4, h5, h6 {
        color: #000000 !important;
    }

    .opacity-90 {
        opacity: 0.9;
        color: #000000;
    }

    .opacity-80 {
        opacity: 0.8;
    }

    /* List styling */
    .list-unstyled {
        color: #000000;
    }

    /* Heading styling */
    .fw-bold {
        color: #000000 !important;
    }
    
    /* Span and div text */
    span, div, p, small, strong {
        color: #000000;
    }
</style>
@endpush