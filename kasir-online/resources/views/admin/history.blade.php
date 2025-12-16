{{-- resources/views/admin/history.blade.php --}}
@extends('layouts.app')
@section('title', 'Riwayat Penjualan • Admin Coffee Shop')

@section('content')
<div class="min-vh-100 position-relative" style="background: #ffffff; overflow: hidden;">
    <div class="coffee-pattern"></div>
    
    <div class="container-fluid px-4 py-5 position-relative" style="z-index: 1;">
        
        <!-- Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
            <div>
                <p class="text-uppercase text-muted mb-1 small fw-semibold" style="letter-spacing: 1px;">FazzCoffee</p>
                <h2 class="fw-bold mb-1" style="color: #6f4e37;">
                    <i class="fas fa-receipt me-2"></i>Riwayat Order
                </h2>
                <p class="text-muted mb-0">Kelola dan pantau semua transaksi penjualan coffee shop</p>
            </div>
            <div class="d-flex gap-2 align-items-center">
                <span class="badge rounded-pill px-3 py-2" style="background: #fff5e8; color: #6f4e37; border: 1px solid #f0e6dc;">
                    <i class="fas fa-coffee me-2"></i>{{ $transactions->total() ?? 0 }} Transaksi
                </span>
                <a href="{{ route('admin.sales-report') }}" class="btn" style="color: #6f4e37; border: 1px solid #f0e6dc; background: #fff;">
                    <i class="fas fa-chart-line me-2"></i>Laporan
                </a>
                <a href="{{ route('dashboard') }}" class="btn" style="color: #6f4e37; border: 1px solid #f0e6dc; background: #fff;">
                    <i class="fas fa-arrow-left me-2"></i>Dashboard
                </a>
            </div>
        </div>

        <!-- Statistik Hari Ini -->
        <div class="row g-3 mb-4">
            <div class="col-xl-4 col-md-6">
                <div class="stat-card rounded-4 p-4" style="background: linear-gradient(135deg, #fff9f0 0%, #fff5e8 100%); border: 2px solid #f0e6dc;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1 fw-semibold">Penjualan Hari Ini</p>
                            <h3 class="fw-bold mb-0" style="color: #6f4e37;">Rp {{ number_format($totalSalesToday ?? 0) }}</h3>
                            <small class="text-muted"><i class="fas fa-receipt me-1"></i>{{ $totalTransactionsToday ?? 0 }} transaksi</small>
                        </div>
                        <div class="stat-icon" style="background: linear-gradient(135deg, #8b6f47 0%, #6f4e37 100%);">
                            <i class="fas fa-cash-register"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-6">
                <div class="stat-card rounded-4 p-4" style="background: linear-gradient(135deg, #fff9f0 0%, #fff5e8 100%); border: 2px solid #f0e6dc;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1 fw-semibold">Total Kembalian Hari Ini</p>
                            <h3 class="fw-bold mb-0" style="color: #6f4e37;">Rp {{ number_format($totalChangeToday ?? 0) }}</h3>
                            <small class="text-muted"><i class="fas fa-coins me-1"></i>Kembalian pelanggan</small>
                        </div>
                        <div class="stat-icon" style="background: linear-gradient(135deg, #8b6f47 0%, #6f4e37 100%);">
                            <i class="fas fa-hand-holding-usd"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-6">
                <div class="stat-card rounded-4 p-4" style="background: linear-gradient(135deg, #fff9f0 0%, #fff5e8 100%); border: 2px solid #f0e6dc;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1 fw-semibold">Total Semua Transaksi</p>
                            <h3 class="fw-bold mb-0" style="color: #6f4e37;">{{ $transactions->total() ?? 0 }}</h3>
                            <small class="text-muted"><i class="fas fa-list me-1"></i>Transaksi tercatat</small>
                        </div>
                        <div class="stat-icon" style="background: linear-gradient(135deg, #8b6f47 0%, #6f4e37 100%);">
                            <i class="fas fa-receipt"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Riwayat Transaksi -->
        <div class="card border-0 shadow-sm rounded-4" style="background: #ffffff; border: 1px solid #f0e6dc;">
            <div class="card-header border-0 px-4 py-3 rounded-top-4" style="background: linear-gradient(135deg, #8b6f47 0%, #6f4e37 100%); color: #fff;">
                <h5 class="mb-0 fw-bold">
                    <i class="fas fa-list me-2"></i>Daftar Transaksi
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0 coffee-table">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="10%">ID Transaksi</th>
                                <th width="13%">Tanggal & Jam</th>
                                <th width="12%">Kasir</th>
                                <th width="8%" class="text-center">Jumlah Item</th>
                                <th width="12%" class="text-end">Total Bayar</th>
                                <th width="12%" class="text-end">Uang Dibayar</th>
                                <th width="12%" class="text-end">Kembalian</th>
                                <th width="16%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $index => $transaction)
                                <tr>
                                    <td class="fw-semibold" style="color: #6f4e37;">{{ $transactions->firstItem() + $index }}</td>
                                    <td>
                                        <span class="badge rounded-pill px-3 py-2" style="background: #fff5e8; color: #6f4e37; border: 1px solid #f0e6dc;">
                                            #{{ str_pad($transaction->id, 5, '0', STR_PAD_LEFT) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div style="color: #6f4e37;">
                                            <i class="fas fa-calendar me-1"></i>
                                            {{ $transaction->created_at->format('d/m/Y') }}
                                        </div>
                                        <small class="text-muted">
                                            <i class="fas fa-clock me-1"></i>{{ $transaction->created_at->format('H:i') }}
                                        </small>
                                    </td>
                                    <td>
                                        <i class="fas fa-user-circle me-1" style="color: #8b6f47;"></i>
                                        {{ $transaction->user->name ?? 'Unknown' }}
                                    </td>
                                    <td class="text-center">
                                        <span class="badge rounded-pill" style="background: #6f4e37;">
                                            {{ $transaction->items->sum('quantity') }} item
                                        </span>
                                    </td>
                                    <td class="text-end fw-bold" style="color: #6f4e37;">
                                        Rp {{ number_format($transaction->total_amount) }}
                                    </td>
                                    <td class="text-end text-muted">
                                        Rp {{ number_format($transaction->paid_amount) }}
                                    </td>
                                    <td class="text-end fw-bold" style="color: #6f4e37;">
                                        @if($transaction->change_amount > 0)
                                            Rp {{ number_format($transaction->change_amount) }}
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="d-inline-flex gap-2">
                                            <a href="{{ route('admin.transaction.edit', $transaction) }}" 
                                               class="btn btn-sm text-white px-3" style="background: linear-gradient(135deg, #8b6f47 0%, #6f4e37 100%); box-shadow: 0 6px 12px rgba(111,78,55,0.15);" title="Edit Transaksi">
                                                <i class="fas fa-edit me-1"></i>Edit
                                            </a>
                                            <form action="{{ route('admin.transaction.delete', $transaction) }}" 
                                                  method="POST" style="display:inline;" 
                                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus transaksi ini? Stok akan dikembalikan otomatis.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm" style="background: #ffecec; color: #b00020; border: 1px solid #f5c2c7;" title="Hapus Transaksi">
                                                    <i class="fas fa-trash me-1"></i>Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <div class="d-flex flex-column align-items-center gap-2" style="color: #6f4e37;">
                                            <i class="fas fa-coffee fa-2x" style="color: #8b6f47;"></i>
                                            <div class="fw-semibold">Belum ada transaksi tercatat</div>
                                            <small class="text-muted">Transaksi penjualan akan muncul di sini</small>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    </div>

                <!-- Navigation Buttons -->
                @if($transactions->hasPages())
                    <div class="mt-0 px-4 py-3 border-top" style="border-color: #f0e6dc !important;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="text-muted small">
                                Halaman {{ $transactions->currentPage() }} dari {{ $transactions->lastPage() }}
                            </div>
                            <div class="d-flex gap-2">
                                @if($transactions->onFirstPage())
                                    <button class="btn btn-sm" style="color: #6f4e37; border: 1px solid #f0e6dc; background: #fff; opacity: 0.5;" disabled>
                                        <i class="fas fa-chevron-left me-1"></i>Sebelumnya
                                    </button>
                                @else
                                    <a href="{{ $transactions->previousPageUrl() }}" class="btn btn-sm" style="background: linear-gradient(135deg, #8b6f47 0%, #6f4e37 100%); color: #fff;">
                                        <i class="fas fa-chevron-left me-1"></i>Sebelumnya
                                    </a>
                                @endif

                                @if($transactions->hasMorePages())
                                    <a href="{{ $transactions->nextPageUrl() }}" class="btn btn-sm" style="background: linear-gradient(135deg, #8b6f47 0%, #6f4e37 100%); color: #fff;">
                                        Selanjutnya<i class="fas fa-chevron-right ms-1"></i>
                                    </a>
                                @else
                                    <button class="btn btn-sm" style="color: #6f4e37; border: 1px solid #f0e6dc; background: #fff; opacity: 0.5;" disabled>
                                        Selanjutnya<i class="fas fa-chevron-right ms-1"></i>
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif
            </div>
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