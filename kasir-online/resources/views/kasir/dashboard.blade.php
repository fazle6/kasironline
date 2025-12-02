@extends('layouts.app')

@section('title', 'Dashboard • Kasir Online')

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center bg-light">
    <div class="text-center py-5 px-4">
        <!-- Logo atau Icon Besar -->
        <div class="mb-5">
            <i class="fas fa-cash-register text-primary" style="font-size: 120px;"></i>
        </div>

        <h1 class="display-4 fw-bold text-dark mb-3">
            Selamat Datang, {{ auth()->user()->name }}!
        </h1>
        <p class="lead text-muted mb-5">
            Kasir Online siap digunakan • {{ now()->format('d M Y • H:i') }}
        </p>

        <!-- Tombol Utama - DI-FIX DI SINI -->
        <a href="{{ route('pos.index') }}" class="btn btn-success btn-lg px-5 py-4 shadow-lg">
            <i class="fas fa-play-circle me-3 fa-2x"></i>
            <div>
                <h3 class="mb-0 fw-bold">MULAI TRANSAKSI</h3>
                <small>Buka POS Kasir Sekarang</small>
            </div>
        </a>

        <!-- Info Tambahan -->
        <div class="mt-5 text-muted small">
            <p>
                <i class="fas fa-lightbulb"></i> Tips: Tekan <kbd>F2</kbd> untuk fokus pencarian produk • 
                <kbd>Esc</kbd> untuk kosongkan keranjang
            </p>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .btn-success {
        background: linear-gradient(135deg, #28a745, #20c997);
        border: none;
        transition: all 0.3s ease;
    }
    .btn-success:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(40, 167, 69, 0.4);
    }
</style>
@endpush