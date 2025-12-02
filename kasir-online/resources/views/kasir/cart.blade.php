@extends('layouts.app')
@section('title', 'Keranjang Belanja • POS Kasir')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4 fw-bold text-primary">
                <i class="fas fa-shopping-cart me-2"></i>Keranjang Belanja
            </h2>

            @if(session('cart'))
                <div class="card border-0 shadow-lg rounded-4">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th width="40%">Produk</th>
                                        <th width="15%">Harga</th>
                                        <th width="15%">Jumlah</th>
                                        <th width="15%">Subtotal</th>
                                        <th width="15%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach(session('cart') as $id => $item)
                                    <tr id="row-{{ $id }}">
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($item['image'])
                                                    <img src="{{ asset('storage/'.$item['image']) }}" 
                                                         class="rounded me-3" width="60" height="60" style="object-fit:cover;">
                                                @else
                                                    <div class="bg-light rounded me-3 d-flex align-items-center justify-content-center" 
                                                         style="width:60px;height:60px;">
                                                        <i class="fas fa-box text-muted"></i>
                                                    </div>
                                                @endif
                                                <div>
                                                    <h6 class="mb-0 fw-bold">{{ $item['name'] }}</h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-success fw-bold">Rp {{ number_format($item['price']) }}</td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <button onclick="updateQty({{ $id }}, -1)" class="btn btn-sm btn-outline-secondary">−</button>
                                                <span class="fw-bold fs-5 w-px-50 text-center">{{ $item['quantity'] }}</span>
                                                <button onclick="updateQty({{ $id }}, 1)" class="btn btn-sm btn-outline-secondary">+</button>
                                            </div>
                                        </td>
                                        <td class="text-primary fw-bold">Rp {{ number_format($item['price'] * $item['quantity']) }}</td>
                                        <td>
                                            <button onclick="removeFromCart({{ $id }})" 
                                                    class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="mt-4 d-flex justify-content-between align-items-center bg-light p-4 rounded-4 shadow">
                    <div>
                        <h3 class="mb-0 text-primary">
                            Total: Rp <span id="grandTotal">{{ number_format(collect(session('cart'))->sum(fn($i)=>$i['price']*$i['quantity'])) }}</span>
                        </h3>
                        <small class="text-muted">{{ count(session('cart')) }} item</small>
                    </div>
                    <div class="d-flex gap-3">
                        <button onclick="clearCart()" class="btn btn-outline-danger btn-lg">
                            <i class="fas fa-trash"></i> Kosongkan
                        </button>
                        <a href="{{ route('pos.checkout.show') }}" class="btn btn-success btn-lg px-5 fw-bold">
                            <i class="fas fa-credit-card"></i> LANJUT BAYAR
                        </a>
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-shopping-cart fa-5x text-muted mb-4 opacity-50"></i>
                    <h4 class="text-muted">Keranjang kosong</h4>
                    <a href="{{ route('pos.index') }}" class="btn btn-primary btn-lg mt-3">
                        <i class="fas fa-arrow-left"></i> Kembali Belanja
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Hapus 1 item
function removeFromCart(id) {
    if(confirm('Hapus item ini dari keranjang?')) {
        fetch("{{ route('pos.remove') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ product_id: id })
        })
        .then(() => {
            document.getElementById('row-' + id).remove();
            updateTotal();
            checkEmptyCart();
        });
    }
}

// Update jumlah (+ / -)
function updateQty(id, change) {
    fetch("{{ route('pos.add') }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ product_id: id, quantity: change })
    })
    .then(() => location.reload());
}

// Kosongkan seluruh keranjang
function clearCart() {
    if(confirm('Kosongkan seluruh keranjang?')) {
        fetch("{{ route('pos.clear') }}", {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
        })
        .then(() => location.reload());
    }
}

// Update total otomatis
function updateTotal() {
    const total = {{ collect(session('cart'))->sum(fn($i)=>$i['price']*$i['quantity']) }};
    document.getElementById('grandTotal').textContent = total.toLocaleString('id-ID');
}

function checkEmptyCart() {
    if({{ count(session('cart')) }} <= 1) {
        location.reload();
    }
}
</script>
@endpush

@push('styles')
<style>
.w-px-50 { width: 50px; }
.table th { font-weight: 600; }
</style>
@endpush