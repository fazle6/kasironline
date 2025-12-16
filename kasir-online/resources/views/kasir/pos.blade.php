{{-- resources/views/kasir/pos.blade.php --}}

@extends('layouts.app')
@section('title', 'POS Kasir • ' . auth()->user()->name)

@section('content')
<style>
    html, body {
        background: #ffffff !important;
        margin: 0 !important;
        padding: 0 !important;
        min-height: 100vh;
    }

    body {
        background-attachment: fixed;
    }

    main {
        background: #ffffff !important;
    }

    .d-flex.flex-column {
        background: transparent;
    }

    .bg-light {
        background: transparent !important;
    }

    .coffee-pattern {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        pointer-events: none;
        background-image: 
            radial-gradient(circle at 20% 50%, rgba(111,78,55,0.03) 0%, transparent 50%),
            radial-gradient(circle at 80% 80%, rgba(111,78,55,0.03) 0%, transparent 50%),
            radial-gradient(circle at 40% 80%, rgba(111,78,55,0.03) 0%, transparent 50%);
        z-index: 0;
    }

    .bg-primary {
        background: linear-gradient(135deg, #6f4e37 0%, #8b6f47 100%) !important;
        border-bottom: 2px solid #f0e6dc;
        position: relative;
        z-index: 10;
    }

    .text-white {
        color: white !important;
    }

    .bg-white {
        background: rgba(255, 255, 255, 0.95) !important;
        border-top: 1px solid #f0e6dc !important;
        color: #6f4e37 !important;
        position: relative;
        z-index: 5;
    }

    .card {
        border: 1px solid #f0e6dc !important;
        background: rgba(255, 255, 255, 0.9) !important;
        color: #6f4e37 !important;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 2px 12px rgba(111,78,55,0.08) !important;
    }

    .card:hover {
        background: rgba(255, 249, 240, 0.95) !important;
        transform: translateY(-5px);
        box-shadow: 0 12px 30px rgba(111,78,55,0.12) !important;
    }

    .form-control, .input-group-text {
        background: rgba(255, 255, 255, 0.95) !important;
        border: 1px solid #f0e6dc !important;
        color: #6f4e37 !important;
    }

    .form-control::placeholder {
        color: rgba(111,78,55,0.5) !important;
    }

    .form-select {
        background: rgba(255, 255, 255, 0.95) !important;
        border: 1px solid #f0e6dc !important;
        color: #6f4e37 !important;
    }

    .input-group-text {
        background: rgba(255, 255, 255, 0.9) !important;
        color: #6f4e37 !important;
    }

    .badge {
        background: linear-gradient(135deg, #8b6f47 0%, #6f4e37 100%) !important;
        color: white !important;
        box-shadow: 0 2px 8px rgba(111,78,55,0.2);
    }

    .modal-content {
        background: linear-gradient(135deg, rgba(255, 249, 240, 0.98) 0%, rgba(255, 245, 232, 0.98) 100%) !important;
        border: 2px solid #f0e6dc !important;
        color: #6f4e37 !important;
        box-shadow: 0 20px 60px rgba(111,78,55,0.15) !important;
    }

    .modal-header, .modal-footer {
        border-color: #f0e6dc !important;
        background: transparent !important;
    }

    .text-muted {
        color: rgba(111,78,55,0.6) !important;
    }

    .text-success {
        color: #6f4e37 !important;
    }

    .text-primary {
        color: #6f4e37 !important;
    }

    .btn-outline-primary {
        color: #6f4e37;
        border-color: #6f4e37;
    }

    .btn-outline-primary:hover {
        background: #6f4e37;
        color: white;
    }

    .btn-outline-danger {
        color: #dc3545;
        border-color: #dc3545;
    }

    .btn-outline-danger:hover {
        background: #dc3545;
        color: white;
    }

    .btn-success {
        background: linear-gradient(135deg, #8b6f47 0%, #6f4e37 100%) !important;
        border: none;
        color: white !important;
    }

    .btn-success:hover {
        box-shadow: 0 6px 20px rgba(111,78,55,0.3) !important;
    }

    .btn-outline-secondary {
        color: #8b6f47;
        border-color: #8b6f47;
    }

    .btn-outline-secondary:hover {
        background: #8b6f47;
        color: white;
    }

    .cursor-pointer {
        cursor: pointer;
    }

    .min-vh-100 {
        min-height: 100vh;
        position: relative;
        z-index: 1;
    }

    #productGrid {
        display: grid;
        gap: 1.5rem;
    }

    .product-item {
        animation: fadeIn 0.3s ease;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .sticky-top {
        background: linear-gradient(to bottom, rgba(255, 255, 255, 0.95), rgba(255, 249, 240, 0.9)) !important;
        backdrop-filter: blur(10px);
        position: relative;
        z-index: 5;
    }

    .container-fluid {
        max-width: 1400px;
        margin: 0 auto;
    }

    .shadow-sm {
        box-shadow: 0 2px 8px rgba(111,78,55,0.1) !important;
    }

    .shadow-lg {
        box-shadow: 0 8px 20px rgba(111,78,55,0.12) !important;
    }

    .border-top {
        border-color: #f0e6dc !important;
    }
</style>

<div class="coffee-pattern"></div>
<div class="d-flex flex-column min-vh-100">

    <!-- HEADER -->
    <div class="bg-primary text-white p-3 shadow-sm">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="mb-0 fw-bold"><i class="fas fa-mug-hot me-2"></i> POS KASIR • FazzCoffee</h3>
                </div>
                <div class="d-flex gap-2 align-items-center">
                    <a href="{{ route('transactions.history') }}" class="btn btn-sm text-white fw-500" style="background: rgba(255,255,255,0.2); border: 1px solid rgba(255,255,255,0.3);">
                        <i class="fas fa-history me-1"></i> Riwayat
                    </a>

                  
                        @if(count(session('cart', [])) > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">
                                {{ count(session('cart', [])) }}
                            </span>
                        @endif
                    </a>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <script>
            alert('{{ session('success') }}');
        </script>
    @endif

    @if(session('print_receipt'))
        <script>
            window.open('{{ route('transactions.receipt', session('print_receipt')) }}', '_blank');
        </script>
    @endif

    <!-- SEARCH & FILTER BAR -->
    <div class="p-3 bg-white shadow-sm" style="z-index: 50;">
        <div class="container-fluid">
            <div class="row g-2">
                <div class="col-md-8">
                    <div class="input-group input-group-lg">
                        <span class="input-group-text"><i class="fas fa-search text-primary"></i></span>
                        <input type="text" id="searchInput" class="form-control" 
                               placeholder="🔍 Cari menu..." autocomplete="off">
                    </div>
                </div>
                <div class="col-md-4">
                    <select id="categoryFilter" class="form-select form-select-lg">
                        <option value="">Semua Kategori</option>
                        @foreach(\App\Models\Category::all() as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- DAFTAR PRODUK & KERANJANG SAMPING -->
    <div class="flex-grow-1 px-3 py-4">
        <div class="container-fluid">
            <div class="row g-4">
                <div class="col-lg-8">
                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 1.5rem; min-height: min-content;" id="productGrid">
                        @foreach($products as $p)
                        <div class="product-item" data-category-id="{{ $p->category_id }}" data-product-name="{{ $p->name }}">
                            <div class="card h-100 cursor-pointer"
                                 onclick="showQtyModal({{ $p->id }}, '{{ addslashes($p->name) }}', {{ $p->price }}, {{ $p->stock }})">
                                
                                @if($p->image)
                                    <img src="{{ asset('storage/'.$p->image) }}" class="card-img-top" style="height:140px; object-fit:cover; border-radius: 0.5rem 0.5rem 0 0;">
                                @else
                                    <div class="d-flex align-items-center justify-content-center" style="height:140px; background: linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%); border-radius: 0.5rem 0.5rem 0 0;">
                                        <i class="fas fa-bowl-food text-muted fa-3x"></i>
                                    </div>
                                @endif
                                
                                <div class="card-body p-2 text-center d-flex flex-column justify-content-between">
                                    <div>
                                        <h6 class="mb-1 fw-bold text-dark" style="font-size: 0.85rem; word-break: break-word;">{{ $p->name }}</h6>
                                        <p class="text-dark fw-bold mb-2" style="font-size: 0.95rem;">Rp {{ number_format($p->price) }}</p>
                                    </div>
                                    <div>
                                        <span class="badge w-100" style="background: {{ $p->stock > 0 ? '#28a745' : '#dc3545' }}; color: white; font-size: 0.75rem;">
                                            Stok {{ $p->stock }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    @if($products->isEmpty())
                    <div class="text-center text-muted py-5">
                        <i class="fas fa-box-open fa-5x mb-3" style="opacity: 0.5;"></i>
                        <h4>Belum ada produk</h4>
                        <p class="text-muted">Tambah produk dulu di menu Admin</p>
                    </div>
                    @endif
                </div>

                <div class="col-lg-4">
                    <div id="cartPanel" class="card shadow-lg h-100 position-sticky" style="top: 90px; background: linear-gradient(135deg, #fff9f0 0%, #fff5e8 100%); border: 2px solid #f0e6dc !important;">
                        <div class="card-header bg-transparent border-bottom" style="border-color: #f0e6dc !important;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="fas fa-shopping-cart" style="color: #6f4e37; font-size: 1.3rem;"></i>
                                    <h5 class="mb-0" style="color: #6f4e37;">{{ $showCheckout ? 'Pembayaran' : 'Keranjang' }}</h5>
                                </div>
                                @if(!$showCheckout)
                                    <span class="badge rounded-pill px-3" style="background: linear-gradient(135deg, #8b6f47 0%, #6f4e37 100%); color: white;">{{ count($cart ?? []) }} item</span>
                                @endif
                            </div>
                        </div>
                        <div class="card-body p-3">
                            @if($showCheckout)
                                <!-- CHECKOUT FORM -->
                                <form action="{{ route('pos.checkout') }}" method="POST" id="checkoutForm">
                                    @csrf
                                    <div class="mb-4">
                                        <label class="form-label fw-bold" style="color: #8b6f47; font-size: 0.9rem;">Total Belanja</label>
                                        <div class="form-control form-control-lg text-end fw-bold fs-4 bg-white" style="color: #6f4e37; border: 1px solid #f0e6dc;">
                                            Rp <span id="checkoutTotal">{{ number_format($cartTotal ?? 0) }}</span>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-4">
                                        <label class="form-label fw-bold" style="color: #6f4e37;">Uang Dibayar</label>
                                        <input type="number" name="paid_amount" id="paidAmount" 
                                               class="form-control form-control-lg text-end fs-4 fw-bold" 
                                               required min="{{ $cartTotal ?? 0 }}" placeholder="0" step="1000"
                                               value="{{ $cartTotal ?? 0 }}"
                                               style="border: 1px solid #f0e6dc; color: #6f4e37;">
                                        @error('paid_amount')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="mb-4 p-3 rounded-3" style="background: #ffffff; border: 1px solid #f0e6dc;">
                                        <div class="d-flex justify-content-between mb-2">
                                            <span style="color: #8b6f47;">Kembalian</span>
                                            <span class="fw-bold fs-5" style="color: #6f4e37;">Rp <span id="changeAmount">0</span></span>
                                        </div>
                                    </div>

                                    <button type="submit" class="btn btn-success btn-lg w-100 fw-bold shadow">
                                        <i class="fas fa-check-circle me-2"></i> Proses Bayar
                                    </button>
                                    
                                    <button type="button" class="btn btn-outline-secondary w-100 mt-2" onclick="cancelCheckout()">
                                        <i class="fas fa-arrow-left me-1"></i> Kembali
                                    </button>
                                </form>
                            @elseif(!empty($cart ?? []))
                                <!-- CART LIST -->
                                <div class="d-flex flex-column gap-3">
                                    @foreach($cart as $id => $item)
                                    <div class="rounded-3 p-3" style="background: #ffffff; border: 1px solid #f0e6dc;">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <div class="fw-bold" style="color: #6f4e37;">{{ $item['name'] }}</div>
                                                <small style="color: #8b6f47;">Rp {{ number_format($item['price']) }}</small>
                                            </div>
                                            <button class="btn btn-sm" style="color: #dc3545; border-color: #dc3545; background: transparent;" onclick="removeFromCart('{{ $id }}')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center mt-3">
                                            <div class="btn-group btn-group-sm" role="group" aria-label="Atur jumlah">
                                                <button type="button" class="btn" style="color: #8b6f47; border-color: #8b6f47; background: transparent;" onclick="updateCartQty('{{ $id }}', -1)">−</button>
                                                <span class="px-3 fw-bold" id="qty-{{ $id }}" style="color: #6f4e37;">{{ $item['quantity'] ?? 1 }}</span>
                                                <button type="button" class="btn" style="color: #8b6f47; border-color: #8b6f47; background: transparent;" onclick="updateCartQty('{{ $id }}', 1)">+</button>
                                            </div>
                                            <div class="fw-bold" style="color: #6f4e37;">Rp {{ number_format($item['price'] * ($item['quantity'] ?? 1)) }}</div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>

                                <div class="mt-4" style="border-top: 1px solid #f0e6dc; padding-top: 1rem;">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span style="color: #8b6f47;">Total</span>
                                        <h4 class="mb-0" style="color: #6f4e37;">Rp <span id="cartTotal">{{ number_format($cartTotal ?? 0) }}</span></h4>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <small id="cartCount" style="color: #8b6f47;">{{ count($cart ?? []) }} item</small>
                                        <button class="btn btn-link p-0" style="color: #dc3545; text-decoration: none;" onclick="clearCart()">Kosongkan</button>
                                    </div>
                                    <button type="button" onclick="showCheckoutPanel()" class="btn btn-success w-100 btn-lg fw-bold shadow">
                                        <i class="fas fa-credit-card me-2"></i> Bayar
                                    </button>
                                </div>
                            @else
                                <!-- EMPTY CART -->
                                <div class="text-center py-5">
                                    <i class="fas fa-shopping-cart fa-3x mb-3" style="opacity: 0.3; color: #8b6f47;"></i>
                                    <p class="mb-1" style="color: #6f4e37; font-weight: 600;">Keranjang kosong</p>
                                    <small style="color: #8b6f47;">Pilih produk di kiri untuk mulai</small>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Jumlah -->
<div class="modal fade" id="qtyModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content rounded-4">
            <div class="modal-header border-0 pb-2">
                <h5 class="modal-title fw-bold" style="color: #6f4e37;">
                    <i class="fas fa-shopping-bag me-2" style="color: #8b6f47;"></i>
                    <span id="modalProductName"></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-5">
                <p style="color: #8b6f47;" class="mb-3">Pilih jumlah pembelian</p>
                <h1 class="display-4 fw-bold mb-3" style="color: #6f4e37;" id="modalQty">1</h1>
                <p style="color: #8b6f47;" class="small mb-4">Stok tersisa: <strong id="modalStock" style="color: #6f4e37;">0</strong></p>
                <div class="btn-group btn-group-lg w-100" role="group">
                    <button class="btn flex-grow-1" onclick="changeQty(-1)" style="font-size: 1.8rem; font-weight: bold; color: #dc3545; border-color: #dc3545; background: transparent;">
                        −
                    </button>
                    <button class="btn flex-grow-1" onclick="changeQty(1)" style="font-size: 1.8rem; font-weight: bold; color: #8b6f47; border-color: #8b6f47; background: transparent;">
                        +
                    </button>
                </div>
            </div>
            <div class="modal-footer border-0 pt-2">
                <button class="btn btn-success btn-lg w-100" onclick="addToCartConfirm()">
                    <i class="fas fa-check-circle me-2"></i> Tambah ke Keranjang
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

function changeQty(delta) {
    const newQty = currentQty + delta;
    if (newQty >= 1 && newQty <= currentStock) {
        currentQty = newQty;
        document.getElementById('modalQty').textContent = currentQty;
    }
}

function addToCartConfirm() {
    fetch("{{ route('pos.add') }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            product_id: currentProductId,
            quantity: currentQty
        })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            document.getElementById('pling')?.play();
            location.reload();
        } else {
            alert(data.error || 'Gagal menambah ke keranjang');
        }
    })
    .catch(() => alert('Error koneksi'));
}

function removeFromCart(productId) {
    if (!confirm('Hapus item dari keranjang?')) return;
    
    fetch("{{ route('pos.remove') }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ product_id: productId })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Gagal menghapus item');
        }
    })
    .catch(() => alert('Error koneksi'));
}

function updateCartQty(productId, delta) {
    const qtyElement = document.getElementById('qty-' + productId);
    if (!qtyElement) return;
    
    const currentQty = parseInt(qtyElement.textContent);
    const newQty = currentQty + delta;
    
    if (newQty < 1) {
        removeFromCart(productId);
        return;
    }
    
    fetch("{{ route('pos.add') }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            product_id: productId,
            quantity: newQty
        })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.error || 'Gagal update jumlah');
        }
    })
    .catch(() => alert('Error koneksi'));
}

function clearCart() {
    if (!confirm('Kosongkan keranjang?')) return;
    
    fetch("{{ route('pos.clear') }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Gagal mengosongkan keranjang');
        }
    })
    .catch(() => alert('Error koneksi'));
}

function cancelCheckout() {
    // Redirect ke cancel checkout endpoint yang akan reset session
    window.location.href = "{{ route('pos.checkout.cancel') }}";
}

function showCheckoutPanel() {
    // Redirect ke pos.checkout.show yang akan set session dan reload
    window.location.href = "{{ route('pos.checkout.show') }}";
}

// Hitung kembalian untuk checkout form
const paidInput = document.getElementById('paidAmount');
if (paidInput) {
    paidInput.addEventListener('input', function() {
        const total = parseInt(this.min) || 0;
        const paid = parseInt(this.value) || 0;
        const change = Math.max(0, paid - total);
        document.getElementById('changeAmount').textContent = change.toLocaleString('id-ID');
    });
}

function updateTotal() {
    const totalElement = document.getElementById('totalAmount');
    if (!totalElement) return; // Skip jika element tidak ada
    
    const cart = @json(session('cart', []));
    let total = 0;
    Object.values(cart).forEach(item => total += item.price * (item.quantity ?? 1));
    totalElement.textContent = total.toLocaleString('id-ID');
}
updateTotal();

// Get all product names untuk suggestions
const allProducts = @json($products->map(fn($p) => ['id' => $p->id, 'name' => $p->name])->unique('name')->values());

const categoryFilter = document.getElementById('categoryFilter');
const searchInput = document.getElementById('searchInput');

console.log('categoryFilter element:', categoryFilter);
console.log('searchInput element:', searchInput);

if (categoryFilter) {
    categoryFilter.addEventListener('change', function() {
        console.log('Category changed to:', this.value);
        filterProducts();
    });
}

if (searchInput) {
    searchInput.addEventListener('input', function() {
        console.log('Search input:', this.value);
        filterProducts();
    });
}

function filterProducts() {
    const categoryFilter = document.getElementById('categoryFilter');
    const searchInput = document.getElementById('searchInput');
    
    const categoryId = categoryFilter ? categoryFilter.value : '';
    const searchQuery = searchInput ? searchInput.value.toLowerCase() : '';
    
    console.log('=== Filter Products ===');
    console.log('Category ID:', categoryId);
    console.log('Search Query:', searchQuery);
    
    const items = document.querySelectorAll('.product-item');
    console.log('Found', items.length, 'product items');
    
    items.forEach(card => {
        const productName = (card.getAttribute('data-product-name') || '').toLowerCase();
        const categoryAttr = card.getAttribute('data-category-id');
        
        const matchesSearch = searchQuery === '' || productName.includes(searchQuery);
        const matchesCategory = categoryId === '' || (categoryAttr && categoryAttr === categoryId);
        
        const shouldDisplay = matchesSearch && matchesCategory;
        console.log(`${productName}: search=${matchesSearch}, category=${matchesCategory}, display=${shouldDisplay}`);
        
        card.style.display = shouldDisplay ? '' : 'none';
    });
}
</script>
<audio id="pling" src="{{ asset('sounds/pling.mp3') }}" preload="auto"></audio>
@endpush