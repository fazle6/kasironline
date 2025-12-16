@extends('layouts.app')
@section('title', 'Checkout')

@section('content')
<div class="container py-5">
    <h2 class="mb-4 fw-bold text-primary">
        <i class="fas fa-credit-card me-2"></i>Pembayaran
    </h2>
    
    <div class="row">
        <div class="col-md-8">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-body">
                    <h4 class="mb-4">Rincian Belanja</h4>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th>Produk</th>
                                    <th class="text-center">Harga Satuan</th>
                                    <th class="text-center">Jumlah</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cart as $id => $item)
                                <tr>
                                    <td>
                                        <strong>{{ $item['name'] }}</strong>
                                    </td>
                                    <td class="text-center text-success fw-bold">
                                        Rp {{ number_format($item['price']) }}
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-info fs-6">{{ $item['quantity'] ?? 1 }}</span>
                                    </td>
                                    <td class="text-end text-primary fw-bold">
                                        Rp {{ number_format($item['price'] * ($item['quantity'] ?? 1)) }}
                                    </td>
                                </tr>
                                @endforeach
                                <tr class="table-success fw-bold">
                                    <td colspan="3" class="text-end">Total Belanja</td>
                                    <td class="text-end fs-4">Rp {{ number_format($total) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-body">
                    <h4 class="mb-4 text-center">Pembayaran</h4>
                    <form action="{{ route('pos.checkout') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="form-label fw-bold fs-5">Total yang Harus Dibayar</label>
                            <div class="form-control form-control-lg text-end text-primary fw-bold fs-3 bg-light">
                                Rp {{ number_format($total) }}
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Uang Dibayar</label>
                            <input type="number" name="paid_amount" class="form-control form-control-lg text-end fs-3" 
                                   required min="{{ $total }}" placeholder="0" step="1000"
                                   value="{{ old('paid_amount', $total) }}">
                            @error('paid_amount')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-success btn-lg w-100 fw-bold shadow">
                            <i class="fas fa-print me-2"></i>BAYAR & CETAK STRUK
                        </button>
                    </form>
                    
                    <a href="{{ route('pos.index') }}" class="btn btn-outline-secondary btn-lg w-100 fw-bold mt-2">
                        <i class="fas fa-arrow-left me-2"></i>Kembali
                    </a>
                    
                    <div class="mt-3 text-center text-muted small">
                        Minimal bayar: Rp {{ number_format($total) }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection