@extends('layouts.app')

@section('title', 'Riwayat Transaksi')

@section('content')
<div class="min-vh-100 position-relative" style="background: #ffffff; overflow: hidden;">
    <div style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; pointer-events: none; background-image: 
        radial-gradient(circle at 20% 50%, rgba(111,78,55,0.03) 0%, transparent 50%),
        radial-gradient(circle at 80% 80%, rgba(111,78,55,0.03) 0%, transparent 50%),
        radial-gradient(circle at 40% 80%, rgba(111,78,55,0.03) 0%, transparent 50%);
        z-index: 0;"></div>

    <div class="container py-5 position-relative" style="z-index: 1;">
        <!-- Header -->
        <div class="mb-5">
            <div class="mb-3 d-flex align-items-center gap-2">
                <i class="fas fa-mug-hot" style="font-size: 2rem; color: #6f4e37;"></i>
                <span style="font-size: 1rem; color: #8b6f47; font-weight: 600; letter-spacing: 1px;">FAZZCOFFEE</span>
            </div>
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="h2 mb-0" style="color: #6f4e37; font-weight: 700;">
                    <i class="fas fa-history me-2"></i>Riwayat Transaksi
                </h1>
                <a href="{{ route('pos.index') }}" class="btn" style="background: linear-gradient(135deg, #8b6f47 0%, #6f4e37 100%); color: white; border: none;">
                    <i class="fas fa-arrow-left me-2"></i>Kembali ke POS
                </a>
            </div>
        </div>

        <div class="card border-0 shadow-lg rounded-4 overflow-hidden" style="background: #ffffff; border: 2px solid #f0e6dc !important;">
            <div class="card-body p-0">
                @if($transactions->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="color: #6f4e37;">
                            <thead style="background: linear-gradient(135deg, #8b6f47 0%, #6f4e37 100%); color: white;">
                                <tr>
                                    <th class="ps-4">Tanggal & Waktu</th>
                                    <th>Jumlah Item</th>
                                    <th>Total Belanja</th>
                                    <th>Dibayar</th>
                                    <th>Kembalian</th>
                                    <th class="text-end pe-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($transactions as $t)
                                    <tr style="border-color: #f0e6dc;">
                                        <td class="ps-4">
                                            <div class="fw-bold" style="color: #6f4e37;">{{ $t->created_at->format('d M Y') }}</div>
                                            <small style="color: #8b6f47;">{{ $t->created_at->format('H:i') }}</small>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge rounded-pill px-3 py-2" style="background: linear-gradient(135deg, #8b6f47 0%, #6f4e37 100%); color: white;">{{ $t->items->count() }} item</span>
                                        </td>
                                        <td class="fw-bold" style="color: #6f4e37;">Rp {{ number_format($t->total_amount) }}</td>
                                        <td style="color: #8b6f47;">Rp {{ number_format($t->paid_amount) }}</td>
                                        <td class="fw-bold" style="color: #6f4e37;">Rp {{ number_format($t->change_amount) }}</td>
                                        <td class="text-end pe-4">
                                            <a href="{{ route('transactions.receipt', $t->id) }}" 
                                               target="_blank" 
                                               class="btn btn-sm shadow" style="background: linear-gradient(135deg, #8b6f47 0%, #6f4e37 100%); color: white; border: none;">
                                                <i class="fas fa-print me-1"></i> Struk
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="p-3" style="background: #ffffff; border-top: 1px solid #f0e6dc;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="btn-group" role="group" aria-label="Pagination">
                                <a href="{{ $transactions->url(1) }}" class="btn btn-sm" style="color: #6f4e37; border-color: #8b6f47; {{ $transactions->currentPage() === 1 ? 'background: linear-gradient(135deg, #8b6f47 0%, #6f4e37 100%); color: white;' : '' }}">1</a>
                                @if($transactions->lastPage() >= 2)
                                    <a href="{{ $transactions->url(2) }}" class="btn btn-sm" style="color: #6f4e37; border-color: #8b6f47; {{ $transactions->currentPage() === 2 ? 'background: linear-gradient(135deg, #8b6f47 0%, #6f4e37 100%); color: white;' : '' }}">2</a>
                                @endif
                            </div>
                            <small style="color: #8b6f47;">Halaman {{ $transactions->currentPage() }} dari {{ $transactions->lastPage() }}</small>
                        </div>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-history fa-5x mb-4" style="color: #8b6f47; opacity: 0.3;"></i>
                        <h4 style="color: #6f4e37;">Belum ada transaksi hari ini</h4>
                        <p style="color: #8b6f47;">Transaksi akan muncul di sini setelah pembayaran selesai.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection