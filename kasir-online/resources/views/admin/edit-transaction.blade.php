{{-- resources/views/admin/edit-transaction.blade.php --}}
@extends('layouts.app')

@section('title', 'Edit Transaksi • Admin Coffee Shop')

@section('content')
<div class="container-fluid px-4 py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800">Edit Transaksi</h1>
            <p class="text-muted mb-0">ID Transaksi: #{{ $transaction->id }}</p>
        </div>
        <a href="{{ route('admin.history') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <!-- Form Edit -->
    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold text-dark">Detail Transaksi</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.transaction.update', $transaction->id) }}" method="POST" id="editForm">
                        @csrf
                        @method('PUT')

                        <!-- Info Transaksi -->
                        <div class="mb-4">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Tanggal Transaksi</label>
                                    <input type="text" class="form-control" 
                                           value="{{ $transaction->created_at->format('d M Y H:i') }}" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Kasir</label>
                                    <input type="text" class="form-control" 
                                           value="{{ $transaction->user->name ?? 'Unknown' }}" readonly>
                                </div>
                            </div>
                        </div>

                        <!-- Item Produk -->
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="mb-0 fw-bold">Item Produk</h6>
                                <button type="button" class="btn btn-sm btn-primary" onclick="addItem()">
                                    <i class="fas fa-plus me-1"></i>Tambah Item
                                </button>
                            </div>
                            
                            <div id="itemsContainer">
                                @foreach($transaction->items as $index => $item)
                                <div class="card mb-2 item-row">
                                    <div class="card-body">
                                        <div class="row g-2 align-items-center">
                                            <div class="col-md-4">
                                                <label class="form-label small">Produk</label>
                                                <select name="items[{{ $index }}][product_id]" class="form-select product-select" required>
                                                    <option value="">Pilih Produk</option>
                                                    @foreach($products as $product)
                                                        <option value="{{ $product->id }}" 
                                                                data-price="{{ $product->price }}"
                                                                {{ $item->product_id == $product->id ? 'selected' : '' }}>
                                                            {{ $product->name }} (Stok: {{ $product->stock }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-2">
                                                <label class="form-label small">Qty</label>
                                                <input type="number" name="items[{{ $index }}][quantity]" 
                                                       class="form-control quantity-input" 
                                                       value="{{ $item->quantity }}" min="1" required>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label small">Harga</label>
                                                <input type="number" name="items[{{ $index }}][price]" 
                                                       class="form-control price-input" 
                                                       value="{{ $item->price_at_sale }}" min="0" required>
                                            </div>
                                            <div class="col-md-2">
                                                <label class="form-label small">Subtotal</label>
                                                <input type="text" class="form-control subtotal-display" 
                                                       value="Rp {{ number_format($item->subtotal) }}" readonly>
                                            </div>
                                            <div class="col-md-1">
                                                <label class="form-label small">&nbsp;</label>
                                                <button type="button" class="btn btn-sm btn-danger w-100" onclick="removeItem(this)">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Pembayaran -->
                        <div class="card bg-light border-0">
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Total Belanja</label>
                                        <input type="text" id="totalDisplay" class="form-control form-control-lg" 
                                               value="Rp {{ number_format($transaction->total_amount) }}" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Uang Dibayar <span class="text-danger">*</span></label>
                                        <input type="number" name="paid_amount" id="paidAmount" 
                                               class="form-control form-control-lg" 
                                               value="{{ $transaction->paid_amount }}" min="0" required>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label fw-bold">Kembalian</label>
                                        <input type="text" id="changeDisplay" class="form-control form-control-lg" 
                                               value="Rp {{ number_format($transaction->change_amount) }}" readonly>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-success btn-lg px-5">
                                <i class="fas fa-save me-2"></i>Simpan Perubahan
                            </button>
                            <a href="{{ route('admin.history') }}" class="btn btn-outline-secondary btn-lg px-5 ms-2">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Info Sidebar -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-warning text-white py-3">
                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informasi Penting</h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Stok produk akan disesuaikan otomatis</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Pastikan semua data sudah benar</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Uang dibayar harus >= total belanja</li>
                        <li class="mb-0"><i class="fas fa-exclamation-triangle text-warning me-2"></i>Perubahan tidak bisa dibatalkan</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let itemCounter = {{ count($transaction->items) }};

function addItem() {
    const container = document.getElementById('itemsContainer');
    const newItem = `
        <div class="card mb-2 item-row">
            <div class="card-body">
                <div class="row g-2 align-items-center">
                    <div class="col-md-4">
                        <label class="form-label small">Produk</label>
                        <select name="items[${itemCounter}][product_id]" class="form-select product-select" required>
                            <option value="">Pilih Produk</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" data-price="{{ $product->price }}">
                                    {{ $product->name }} (Stok: {{ $product->stock }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small">Qty</label>
                        <input type="number" name="items[${itemCounter}][quantity]" 
                               class="form-control quantity-input" value="1" min="1" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Harga</label>
                        <input type="number" name="items[${itemCounter}][price]" 
                               class="form-control price-input" value="0" min="0" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small">Subtotal</label>
                        <input type="text" class="form-control subtotal-display" value="Rp 0" readonly>
                    </div>
                    <div class="col-md-1">
                        <label class="form-label small">&nbsp;</label>
                        <button type="button" class="btn btn-sm btn-danger w-100" onclick="removeItem(this)">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', newItem);
    itemCounter++;
    attachEventListeners();
}

function removeItem(button) {
    const items = document.querySelectorAll('.item-row');
    if (items.length <= 1) {
        alert('Minimal harus ada 1 item!');
        return;
    }
    button.closest('.item-row').remove();
    calculateTotal();
}

function attachEventListeners() {
    // Event ketika produk dipilih
    document.querySelectorAll('.product-select').forEach(select => {
        select.removeEventListener('change', handleProductChange);
        select.addEventListener('change', handleProductChange);
    });

    // Event ketika quantity atau price berubah
    document.querySelectorAll('.quantity-input, .price-input').forEach(input => {
        input.removeEventListener('input', calculateTotal);
        input.addEventListener('input', calculateTotal);
    });

    // Event ketika paid amount berubah
    document.getElementById('paidAmount').removeEventListener('input', calculateChange);
    document.getElementById('paidAmount').addEventListener('input', calculateChange);
}

function handleProductChange(e) {
    const selectedOption = e.target.options[e.target.selectedIndex];
    const price = selectedOption.getAttribute('data-price') || 0;
    const row = e.target.closest('.item-row');
    const priceInput = row.querySelector('.price-input');
    priceInput.value = price;
    calculateTotal();
}

function calculateTotal() {
    let total = 0;
    document.querySelectorAll('.item-row').forEach(row => {
        const quantity = parseInt(row.querySelector('.quantity-input').value) || 0;
        const price = parseFloat(row.querySelector('.price-input').value) || 0;
        const subtotal = quantity * price;
        
        row.querySelector('.subtotal-display').value = 'Rp ' + subtotal.toLocaleString('id-ID');
        total += subtotal;
    });

    document.getElementById('totalDisplay').value = 'Rp ' + total.toLocaleString('id-ID');
    calculateChange();
}

function calculateChange() {
    const totalText = document.getElementById('totalDisplay').value.replace(/[^0-9]/g, '');
    const total = parseInt(totalText) || 0;
    const paid = parseInt(document.getElementById('paidAmount').value) || 0;
    const change = paid - total;
    
    document.getElementById('changeDisplay').value = 'Rp ' + change.toLocaleString('id-ID');
    
    // Validasi
    if (paid > 0 && paid < total) {
        document.getElementById('changeDisplay').classList.add('text-danger', 'fw-bold');
    } else {
        document.getElementById('changeDisplay').classList.remove('text-danger', 'fw-bold');
    }
}

// Form validation
document.getElementById('editForm').addEventListener('submit', function(e) {
    const totalText = document.getElementById('totalDisplay').value.replace(/[^0-9]/g, '');
    const total = parseInt(totalText) || 0;
    const paid = parseInt(document.getElementById('paidAmount').value) || 0;
    
    if (paid < total) {
        e.preventDefault();
        alert('Uang dibayar tidak boleh kurang dari total belanja!');
        return false;
    }
});

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    attachEventListeners();
    calculateTotal();
});
</script>
@endpush

@push('styles')
<style>
    .item-row {
        transition: all 0.3s ease;
    }
    .item-row:hover {
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
</style>
@endpush
