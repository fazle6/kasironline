@extends('layouts.app')
@section('title', 'POS Kasir • ' . auth()->user()->name)

@section('content')
<div class="d-flex flex-column min-vh-100 bg-light">

    <!-- HEADER -->
    <div class="bg-primary text-white p-3 shadow">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center">
                <h3 class="mb-0 fw-bold"><i class="fas fa-cash-register me-2"></i> POS KASIR</h3>
                <div class="d-flex gap-2 align-items-center">
                    <span class="badge bg-light text-primary fs-6 px-3">{{ auth()->user()->name }}</span>
                    <a href="{{ route('pos.cart') }}" class="btn btn-success position-relative">
                        <i class="fas fa-shopping-cart"></i> Keranjang
                        @if(count(session('cart', [])) > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                {{ count(session('cart', [])) }}
                            </span>
                        @endif
                    </a>
                    <a href="{{ route('kasir.history') }}" class="btn btn-outline-light btn-sm">
                        <i class="fas fa-history"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- SEARCH BAR -->
    <div class="p-4 bg-white shadow-sm sticky-top" style="z-index: 100;">
        <div class="container-fluid">
            <div class="input-group input-group-lg rounded-pill shadow">
                <span class="input-group-text bg-white border-0"><i class="fas fa-search text-primary"></i></span>
                <input type="text" id="searchProduct" class="form-control border-0 fw-bold fs-5" 
                       placeholder="Cari produk atau scan barcode..." autocomplete="off">
            </div>
        </div>
    </div>

    <!-- DAFTAR PRODUK UTAMA -->
    <div class="container-fluid px-4 pb-5 flex-grow-1 overflow-auto">
        <div class="row g-3" id="productGrid">
            @foreach($products as $p)
            <div class="col-6 col-md-4 col-lg-3 product-item">
                <div class="card h-100 border-0 shadow hover-shadow cursor-pointer" onclick="showQtyModal({{ $p->id }}, '{{ addslashes($p->name) }}', {{ $p->price }}, {{ $p->stock }})">
                    @if($p->image)
                        <img src="{{ asset('storage/'.$p->image) }}" class="card-img-top" style="height:140px; object-fit:cover;">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center" style="height:140px;">
                            <i class="fas fa-box text-muted fa-3x"></i>
                        </div>
                    @endif
                    <div class="card-body p-3 text-center">
                        <h6 class="mb-2 fw-bold">{{ $p->name }}</h6>
                        <p class="text-success fw-bold fs-5 mb-1">Rp {{ number_format($p->price) }}</p>
                        <small class="badge bg-{{ $p->stock > 0 ? 'success' : 'danger' }}">
                            Stok: {{ $p->stock }}
                        </small>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- TOTAL & TOMBOL BAYAR -->
    <div class="bg-white border-top shadow-lg p-3">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-7">
                    <h2 class="mb-0 text-primary">Rp <span id="totalAmount">0</span></h2>
                    <small class="text-muted">{{ count(session('cart', [])) }} item di keranjang</small>
                </div>
                <div class="col-5 text-end">
                    <a href="{{ route('pos.cart') }}" class="btn btn-outline-primary btn-lg me-2 {{ empty(session('cart')) ? 'disabled' : '' }}">
                        <i class="fas fa-shopping-cart"></i> Keranjang
                    </a>
                    <a href="{{ route('pos.checkout.show') }}" class="btn btn-success btn-lg px-4 {{ empty(session('cart')) ? 'disabled' : '' }}">
                        <i class="fas fa-credit-card"></i> BAYAR
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL JUMLAH -->
<div class="modal fade" id="qtyModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalProductName"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <p class="text-muted mb-3">Masukkan jumlah</p>
                <div class="d-flex align-items-center justify-content-center gap-3">
                    <button class="btn btn-outline-secondary btn-lg" onclick="changeQty(-1)">−</button>
                    <h2 class="mb-0 w-px-100 text-center" id="modalQty">1</h2>
                    <button class="btn btn-outline-secondary btn-lg" onclick="changeQty(1)">+</button>
                </div>
                <small class="text-muted d-block mt-2">Stok tersedia: <span id="modalStock">0</span></small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-success btn-lg px-4" onclick="addToCartConfirm()">
                    <i class="fas fa-cart-plus"></i> Masukkan Keranjang
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let currentProductId = 0;
let currentQty = 1;
let currentStock = 0;

function showQtyModal(id, name, price, stock) {
    currentProductId = id;
    currentQty = 1;
    currentStock = stock;
    document.getElementById('modalProductName').textContent = name;
    document.getElementById('modalQty').textContent = '1';
    document.getElementById('modalStock').textContent = stock;
    new bootstrap.Modal(document.getElementById('qtyModal')).show();
}

function changeQty(change) {
    const newQty = currentQty + change;
    if (newQty >= 1 && newQty <= currentStock) {
        currentQty = newQty;
        document.getElementById('modalQty').textContent = currentQty;
    }
}

function addToCartConfirm() {
    document.getElementById('pling').play();
    fetch("{{ route('pos.add') }}", {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ product_id: currentProductId, quantity: currentQty })
    }).then(() => {
        location.reload();
    });
}

function updateTotal() {
    const cart = @json(session('cart', []));
    let total = 0;
    Object.values(cart).forEach(i => total += i.price * i.quantity);
    document.getElementById('totalAmount').innerHTML = total.toLocaleString('id-ID');
}
updateTotal();

// Live Search
document.getElementById('searchProduct').addEventListener('input', function() {
    const q = this.value.toLowerCase().trim();
    document.querySelectorAll('.product-item').forEach(item => {
        const name = item.querySelector('h6').textContent.toLowerCase();
        item.style.display = q === '' || name.includes(q) ? 'block' : 'none';
    });
});
</script>
<audio id="pling" src="{{ asset('sounds/pling.mp3') }}" preload="auto"></audio>
@endpush

@push('styles')
<style>
.hover-shadow:hover { 
    transform: translateY(-10px); 
    box-shadow: 0 20px 40px rgba(0,0,0,0.2)!important; 
    transition: all 0.3s ease;
}
.cursor-pointer { cursor: pointer; }
.w-px-100 { width: 100px; }
</style>
@endpush