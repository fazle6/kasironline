@extends('layouts.app')

@section('title', 'Struk Transaksi #' . str_pad($transaction->id, 6, '0', STR_PAD_LEFT))

@section('content')
<div class="min-vh-100 position-relative" style="background: #ffffff; overflow: hidden;">
    <div style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; pointer-events: none; background-image: 
        radial-gradient(circle at 20% 50%, rgba(111,78,55,0.03) 0%, transparent 50%),
        radial-gradient(circle at 80% 80%, rgba(111,78,55,0.03) 0%, transparent 50%),
        radial-gradient(circle at 40% 80%, rgba(111,78,55,0.03) 0%, transparent 50%);
        z-index: 0;"></div>

    <div class="container py-5 position-relative" style="z-index: 1;">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8 col-12">
                <!-- Pesan Sukses -->
                @if(session('success'))
                    <div class="alert text-center fw-bold fs-5 mb-4 shadow-sm rounded-4" style="background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%); color: #155724; border: 1px solid #c3e6cb;">
                        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    </div>
                @endif

                <!-- Area Struk -->
                <div id="print-area" class="rounded-4 shadow-lg p-5 mx-auto" style="max-width: 400px; background: linear-gradient(135deg, #fff9f0 0%, #fff5e8 100%); border: 2px solid #f0e6dc;">
                    <div class="text-center mb-4">
                        <i class="fas fa-mug-hot me-2" style="font-size: 2rem; color: #6f4e37;"></i>
                        <h3 class="fw-bold mb-0" style="color: #6f4e37;">FAZZCOFFEE</h3>
                        <p class="mb-0" style="color: #8b6f47;">Kopi Berkualitas • Nyaman • Berkesan!</p>
                    </div>

                    <div class="text-center my-4">
                        <h4 class="fw-bold mb-1" style="color: #6f4e37;">STRUK #{{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}</h4>
                        <p style="color: #8b6f47; margin: 0;">{{ $transaction->created_at->format('d M Y • H:i') }}</p>
                        <p style="color: #8b6f47;">Kasir: {{ auth()->user()->name }}</p>
                    </div>

                    <hr style="border-style: dashed; border-color: #f0e6dc;">

                    <!-- Daftar Item -->
                    @foreach($transaction->items as $item)
                        <div class="d-flex justify-content-between mb-3">
                            <div>
                                <div class="fw-bold" style="color: #6f4e37;">{{ $item->product->name }}</div>
                                <small style="color: #8b6f47;">{{ $item->quantity }} × Rp {{ number_format($item->price_at_sale) }}</small>
                            </div>
                            <div class="fw-bold text-end" style="color: #6f4e37;">Rp {{ number_format($item->subtotal) }}</div>
                        </div>
                    @endforeach

                    <hr style="border-style: dashed; border-color: #f0e6dc;">

                    <!-- Total -->
                    <div class="fs-5 mb-4">
                        <div class="d-flex justify-content-between fw-bold fs-4 mb-2" style="color: #6f4e37;">
                            <span>TOTAL BELANJA</span>
                            <span>Rp {{ number_format($transaction->total_amount) }}</span>
                        </div>
                        <div class="d-flex justify-content-between" style="color: #8b6f47;">
                            <span>Dibayar</span>
                            <span>Rp {{ number_format($transaction->paid_amount) }}</span>
                        </div>
                        <div class="d-flex justify-content-between fw-bold mt-2" style="color: #6f4e37;">
                            <span>Kembalian</span>
                            <span>Rp {{ number_format($transaction->change_amount) }}</span>
                        </div>
                    </div>

                    <hr style="border-style: dashed; border-color: #f0e6dc;">

                    <div class="text-center mt-4">
                        <h4 class="fw-bold mb-2" style="color: #6f4e37;">TERIMA KASIH!</h4>
                        <p class="mb-0" style="color: #8b6f47;">Sudah menikmati</p>
                        <p class="fw-bold mb-0" style="color: #6f4e37;">FazzCoffee</p>
                        <p style="color: #8b6f47; margin-top: 0.5rem;">Sampai jumpa lagi ☕</p>
                    </div>
                </div>

                <!-- Tombol Print -->
                <div class="text-center mt-3 mb-3">
                    <button onclick="window.print()" class="btn btn-lg px-4 shadow" style="background: linear-gradient(135deg, #8b6f47 0%, #6f4e37 100%); color: white; border: none; max-width: 400px;">
                        <i class="fas fa-print me-2"></i> CETAK STRUK
                    </button>
                </div>

                <!-- Tombol Kembali ke POS -->
                <div class="text-center">
                    <a href="{{ route('pos.index') }}" class="btn btn-lg px-5 shadow w-100" style="background: linear-gradient(135deg, #8b6f47 0%, #6f4e37 100%); color: white; border: none; max-width: 400px;">
                        <i class="fas fa-arrow-left me-2"></i> KEMBALI KE POS
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    @media print {
        body * { visibility: hidden; }
        #print-area, #print-area * { visibility: visible; }
        #print-area { 
            position: absolute; 
            left: 0; 
            top: 0; 
            width: 100%; 
            box-shadow: none; 
            border-radius: 0; 
            background: white;
            border: none;
        }
        .alert, .btn, .text-center.mt-5 { display: none !important; }
    }
</style>
@endpush