@extends('layouts.app')
@section('title', 'Keranjang Belanja • POS Kasir')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4 fw-bold text-primary">
                <i class="fas fa-shopping-cart me-2"></i>Keranjang Belanja
            </h2>

            @if(session('cart') && count(session('cart')) > 0)
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-primary text-white">
                                    <tr>
                                        <th width="40%" class="ps-4">Produk</th>
                                        <th width="15%">Harga</th>
                                        <th width="15%">Jumlah</th>
                                        <th width="15%">Subtotal</th>
                                        <th width="15%" class="text-end pe-4">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach(session('cart') as $key => $item)
                                    @php
                                        $isGame = str_starts_with($key, 'game_');
                                        $quantity = $isGame ? 1 : ($item['quantity'] ?? 1);
                                    @endphp
                                    <tr id="row-{{ $key }}">
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center">
                                                <!-- GAMBAR / IKON -->
                                                @if(!$isGame && isset($item['image']) && $item['image'])
                                                    <img src="{{ asset('storage/'.$item['image']) }}" 
                                                         class="rounded me-3" width="60" height="60" style="object-fit:cover;">
                                                @elseif($isGame)
                                                    <div class="bg-gradient rounded me-3 d-flex align-items-center justify-content-center text-white"
                                                         style="width:60px;height:60px;background:linear-gradient(135deg,#667eea,#764ba2);">
                                                        <i class="fas fa-gamepad fa-2x"></i>
                                                    </div>
                                                @else
                                                    <div class="bg-light rounded me-3 d-flex align-items-center justify-content-center"
                                                         style="width:60px;height:60px;">
                                                        <i class="fas fa-box text-muted fa-2x"></i>
                                                    </div>
                                                @endif

                                                <div>
                                                    <h6 class="mb-0 fw-bold">{{ $item['name'] }}</h6>
                                                    @if($isGame)
                                                        <span class="badge bg-success text-white mt-1">
                                                            Game Digital • Instant Delivery
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-success fw-bold">Rp {{ number_format($item['price']) }}</td>
                                        <td class="text-center">
                                            @if($isGame)
                                                <span class="badge bg-info fs-6">1</span>
                                            @else
                                                <div class="d-flex align-items-center justify-content-center gap-2">
                                                    <button onclick="updateQty('{{ $key }}', -1)" 
                                                            class="btn btn-sm btn-outline-secondary">−</button>
                                                    <span class="fw-bold fs-5 w-px-50">{{ $quantity }}</span>
                                                    <button onclick="updateQty('{{ $key }}', 1)" 
                                                            class="btn btn-sm btn-outline-secondary">+</button>
                                                </div>
                                            @endif
                                        </td>
                                        <td class="text-primary fw-bold">
                                            Rp {{ number_format($item['price'] * $quantity) }}
                                        </td>
                                        <td class="text-end pe-4">
                                            <button onclick="removeFromCart('{{ $key }}')" 
                                                    class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- TOTAL & TOMBOL -->
                <div class="mt-4 d-flex flex-column flex-md-row justify-content-between align-items-center bg-light p-4 rounded-4 shadow-lg">
                    <div class="text-center text-md-start mb-3 mb-md-0">
                        <h3 class="mb-0 text-primary">
                            Total: Rp <span id="grandTotal">
                                {{ number_format(collect(session('cart'))->sum(fn($i) => $i['price'] * ($i['quantity'] ?? 1))) }}
                            </span>
                        </h3>
                        <small class="text-muted">{{ count(session('cart')) }} item di keranjang</small>
                    </div>
                    <div class="d-flex gap-3">
                        <button onclick="clearCart()" class="btn btn-outline-danger btn-lg">
                            <i class="fas fa-trash"></i> Kosongkan
                        </button>
                        <a href="{{ route('pos.checkout.show') }}" class="btn btn-success btn-lg px-5 fw-bold shadow">
                            <i class="fas fa-credit-card me-2"></i>LANJUT BAYAR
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
function removeFromCart(key) {
    if(!confirm('Hapus item ini dari keranjang?')) return;

    fetch("{{ route('pos.remove') }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ product_id: key })
    })
    .then(r => r.json())
    .then(data => {
        if(data.success) {
            document.getElementById('row-' + key).remove();
            updateTotalDisplay();
            if(Object.keys(@json(session('cart') ?? [])).length <= 1) {
                location.reload();
            }
        }
    });
}

function updateQty(key, change) {
    if(key.startsWith('game_')) {
        alert('Jumlah game digital tidak bisa diubah!');
        return;
    }

    fetch("{{ route('pos.add') }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ 
            product_id: key, 
            quantity: change,
            type: 'product'
        })
    })
    .then(() => location.reload());
}

function clearCart() {
    if(confirm('Kosongkan seluruh keranjang?')) {
        fetch("{{ route('pos.clear') }}", {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
        })
        .then(() => location.reload());
    }
}

function updateTotalDisplay() {
    const total = {{ collect(session('cart') ?? [])->sum(fn($i) => $i['price'] * ($i['quantity'] ?? 1)) }};
    document.getElementById('grandTotal').textContent = total.toLocaleString('id-ID');
}
</script>
@endpush

@push('styles')
<style>
.w-px-50 { width: 50px; }
.bg-gradient { background: linear-gradient(135deg, #667eea, #764ba2); }
.table th { font-weight: 600; }
.rounded-4 { border-radius: 1rem !important; }
</style>
@endpush