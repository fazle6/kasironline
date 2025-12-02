<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game Store - Beli Game Indie Murah!</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; color: white; }
        .card { transition: 0.3s; border: none; border-radius: 20px; overflow: hidden; }
        .card:hover { transform: translateY(-15px); box-shadow: 0 25px 50px rgba(0,0,0,0.4); }
        .price-badge { position: absolute; top: 15px; right: 15px; background: #ff4757; padding: 10px 20px; border-radius: 50px; font-weight: bold; }
        .btn-wa { background: #25d366; color: white; font-size: 1.4rem; padding: 15px 40px; border-radius: 50px; }
        .btn-wa:hover { background: #128c7e; }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold">
            <i class="fas fa-gamepad fa-beat me-3"></i> GAME STORE
        </h1>
        <p class="lead">Beli game indie original — langsung dapat link download via WhatsApp!</p>
    </div>

    @if($games->count() == 0)
        <div class="text-center py-5">
            <i class="fas fa-box-open fa-5x mb-4 opacity-50"></i>
            <h3>Belum ada game tersedia</h3>
            <p>Sedang menambah stok game keren nih!</p>
        </div>
    @else
        <div class="row g-4">
            @foreach($games as $game)
                <div class="col-lg-4 col-md-6">
                    <div class="card bg-dark text-white h-100 position-relative">
                        <div class="bg-secondary d-flex align-items-center justify-content-center" style="height: 250px;">
                            <i class="fas fa-gamepad fa-5x opacity-50"></i>
                        </div>
                        <span class="price-badge">Rp {{ number_format($game->price) }}</span>
                        <div class="card-body text-center d-flex flex-column">
                            <h3 class="h5 fw-bold mt-3">{{ $game->name }}</h3>
                            <p class="small opacity-75">{{ Str::limit($game->description, 80) }}</p>
                            <a href="https://wa.me/628123456789?text=Halo!%20Mau%20beli%20game:%20{{ urlencode($game->name) }}%20-%20Rp{{ $game->price }}%20(%20{{ urlencode($game->itch_url) }}%20)"
                               target="_blank" class="btn btn-wa mt-auto">
                                <i class="fab fa-whatsapp fa-beat"></i> BELI SEKARANG
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <div class="text-center mt-5 text-white-50">
        <small>© 2025 Kasir Online + Game Store</small>
    </div>
</div>
</body>
</html>