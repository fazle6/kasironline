{{-- resources/views/kasir/pos.blade.php --}}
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
                </div>
            </div>
        </div>
    </div>

    <!-- TAB MENU -->
    <div class="bg-white border-bottom sticky-top" style="top: 70px; z-index: 99;">
        <div class="container-fluid">
            <ul class="nav nav-pills nav-fill py-2">
                <li class="nav-item">
                    <a class="nav-link active fs-5" data-bs-toggle="pill" href="#tab-makanan">
                        <i class="fas fa-utensils me-2"></i> Makanan & Minuman
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fs-5" data-bs-toggle="pill" href="#tab-game">
                        <i class="fas fa-gamepad me-2"></i> Game Digital
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <!-- SEARCH BAR -->
    <div class="p-3 bg-white shadow-sm">
        <div class="container-fluid">
            <div class="input-group input-group-lg rounded-pill shadow">
                <span class="input-group-text bg-white border-0"><i class="fas fa-search text-primary"></i></span>
                <input type="text" id="searchInput" class="form-control border-0 fw-bold" 
                       placeholder="Cari produk atau game..." autocomplete="off">
            </div>
        </div>
    </div>

    <!-- ISI TAB -->
    <div class="container-fluid px-4 pb-5 flex-grow-1 overflow-auto">
        <div class="tab-content mt-3">

            <!-- TAB MAKANAN -->
            <div class="tab-pane fade show active" id="tab-makanan">
                <div class="row g-3" id="productGrid">
                    @foreach($products as $p)
                    <div class="col-6 col-md-4 col-lg-3 col-xl-2 product-item">
                        <div class="card h-100 border-0 shadow hover-shadow cursor-pointer"
                             onclick="showQtyModal({{ $p->id }}, '{{ addslashes($p->name) }}', {{ $p->price }}, {{ $p->stock }}, 'product')">
                            @if($p->image)
                                <img src="{{ asset('storage/'.$p->image) }}" class="card-img-top" style="height:130px; object-fit:cover;">
                            @else
                                <div class="bg-light d-flex align-items-center justify-content-center" style="height:130px;">
                                    <i class="fas fa-bowl-food text-muted fa-3x"></i>
                                </div>
                            @endif
                            <div class="card-body p-3 text-center">
                                <h6 class="mb-1 fw-bold small">{{ $p->name }}</h6>
                                <p class="text-success fw-bold fs-6 mb-1">Rp {{ number_format($p->price) }}</p>
                                <small class="badge bg-{{ $p->stock > 0 ? 'success' : 'danger' }}">Stok {{ $p->stock }}</small>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- TAB GAME DIGITAL – FIX AMAN 100% -->
            <div class="tab-pane fade" id="tab-game">
                <div class="row g-3" id="gameGrid">
                    @foreach($games as $game)
                    <div class="col-6 col-md-4 col-lg-3 col-xl-2">
                        <div class="card h-100 border-0 shadow-lg hover-shadow cursor-pointer bg-gradient text-white"
                             style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);"
                             data-game-id="{{ $game->id }}"
                             data-purchased="{{ auth()->check() && auth()->user()->hasPurchasedGame($game->id) ? '1' : '0' }}"
                             onclick="handleGameClick(this)">
                             
                            <div class="card-body p-4 text-center">
                                <i class="fas fa-gamepad fa-4x mb-3 opacity-80"></i>
                                <h6 class="fw-bold">{{ $game->name }}</h6>
                                <p class="fs-5 mb-2">Rp {{ number_format($game->price) }}</p>

                                @if(auth()->check() && auth()->user()->hasPurchasedGame($game->id))
                                    <span class="badge bg-success fs-6 px-4">SUDAH DIBELI – KLIK UNTUK MAIN!</span>
                                @else
                                    <span class="badge bg-light text-dark">Instant Delivery</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>

    <!-- TOTAL & BAYAR -->
    <div class="bg-white border-top shadow-lg p-3">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-7">
                    <h2 class="mb-0 text-primary">Rp <span id="totalAmount">0</span></h2>
                    <small class="text-muted">{{ count(session('cart', [])) }} item</small>
                </div>
                <div class="col-5 text-end">
                    <a href="{{ route('pos.cart') }}" class="btn btn-outline-primary btn-lg me-2 {{ empty(session('cart')) ? 'disabled' : '' }}">
                        Keranjang
                    </a>
                    <a href="{{ route('pos.checkout.show') }}" class="btn btn-success btn-lg px-4 {{ empty(session('cart')) ? 'disabled' : '' }}">
                        BAYAR
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Qty Produk Fisik -->
<div class="modal fade" id="qtyModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Jumlah <span id="modalProductName"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <h1 class="display-1 fw-bold" id="modalQty">1</h1>
                <p>Stok tersisa: <span id="modalStock"></span></p>
                <div class="btn-group btn-group-lg">
                    <button class="btn btn-outline-danger" onclick="changeQty(-1)">-</button>
                    <button class="btn btn-outline-primary" onclick="changeQty(1)">+</button>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-success btn-lg w-100" onclick="addToCartConfirm()">TAMBAH KE KERANJANG</button>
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
let currentType = '';

function showQtyModal(id, name, price, stock, type = 'product') {
    currentProductId = id;
    currentQty = 1;
    currentStock = stock;
    currentType = type;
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
    fetch("{{ route('pos.add') }}", {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ 
            product_id: currentProductId, 
            quantity: currentQty,
            type: currentType 
        })
    }).then(() => location.reload());
}

// === FITUR BARU: KLIK CARD GAME LANGSUNG MAIN KALAU SUDAH DIBELI ===
function handleGameClick(element) {
    const purchased = element.getAttribute('data-purchased') === '1';
    const gameId = element.getAttribute('data-game-id');

    if (purchased) {
        window.location.href = `/play/${gameId}`;
    } else {
        const name = element.querySelector('h6').textContent.trim();
        const price = element.querySelector('p.fs-5').textContent.replace(/[^0-9]/g, '');
        if (confirm(`Tambahkan game "${name}" ke keranjang?`)) {
            fetch("{{ route('pos.add') }}", {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({ 
                    product_id: gameId, 
                    quantity: 1,
                    type: 'game'
                })
            }).then(() => location.reload());
        }
    }
}

// Update total
function updateTotal() {
    const cart = @json(session('cart', []));
    let total = 0;
    Object.values(cart).forEach(i => total += i.price * (i.quantity || 1));
    document.getElementById('totalAmount').innerHTML = total.toLocaleString('id-ID');
}
updateTotal();

// Live search
document.getElementById('searchInput').addEventListener('input', function() {
    const q = this.value.toLowerCase();
    document.querySelectorAll('.product-item, #gameGrid .col').forEach(el => {
        const text = el.textContent.toLowerCase();
        el.style.display = text.includes(q) ? '' : 'none';
    });
});
</script>
<audio id="pling" src="{{ asset('sounds/pling.mp3') }}" preload="auto"></audio>
@endpush