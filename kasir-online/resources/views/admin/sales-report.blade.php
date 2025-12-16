    {{-- resources/views/admin/sales-report.blade.php --}}
    {{-- LAPORAN PENJUALAN ADMIN - COFFEE SHOP --}}

    @extends('layouts.app')

    @section('title', 'Laporan Penjualan • Admin Coffee Shop')

    @section('content')
    <div class="min-vh-100 position-relative" style="background: #ffffff; overflow: hidden;">
        <div class="coffee-pattern"></div>

        <div class="container-fluid px-4 py-5 position-relative" style="z-index: 1;">

            <!-- Header -->
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
                <div>
                    <p class="text-uppercase text-muted mb-1 small fw-semibold" style="letter-spacing: 1px;">FazzCoffee</p>
                    <h2 class="fw-bold mb-1" style="color: #6f4e37;">
                        <i class="fas fa-chart-line me-2"></i>Laporan Keuangan
                    </h2>
                    <p class="text-muted mb-0">Analisis penjualan dan performa coffee shop</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.history') }}" class="btn" style="background: linear-gradient(135deg, #8b6f47 0%, #6f4e37 100%); color: #fff; box-shadow: 0 8px 16px rgba(111,78,55,0.18);">
                        <i class="fas fa-receipt me-2"></i>Riwayat Transaksi
                    </a>
                    <a href="{{ route('dashboard') }}" class="btn" style="color: #6f4e37; border: 1px solid #f0e6dc; background: #fff;">
                        <i class="fas fa-arrow-left me-2"></i>Dashboard
                    </a>
                </div>
            </div>

            <!-- Kartu Statistik Utama -->
            <div class="row g-3 mb-5">
                <div class="col-xl-4 col-md-6">
                    <div class="stat-card rounded-4 p-4" style="background: linear-gradient(135deg, #fff9f0 0%, #fff5e8 100%); border: 2px solid #f0e6dc;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted small mb-1 fw-semibold">Total Penjualan Keseluruhan</p>
                                <h3 class="fw-bold mb-0" style="color: #6f4e37;">Rp {{ number_format($totalAllTime) }}</h3>
                                <small class="text-muted"><i class="fas fa-infinity me-1"></i>All Time</small>
                            </div>
                            <div class="stat-icon" style="background: linear-gradient(135deg, #8b6f47 0%, #6f4e37 100%);">
                                <i class="fas fa-wallet"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 col-md-6">
                    <div class="stat-card rounded-4 p-4" style="background: linear-gradient(135deg, #fff9f0 0%, #fff5e8 100%); border: 2px solid #f0e6dc;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted small mb-1 fw-semibold">Penjualan Hari Ini</p>
                                <h3 class="fw-bold mb-0" style="color: #6f4e37;">Rp {{ number_format($salesToday) }}</h3>
                                <small class="text-muted"><i class="fas fa-calendar-day me-1"></i>{{ now()->format('d M Y') }}</small>
                            </div>
                            <div class="stat-icon" style="background: linear-gradient(135deg, #8b6f47 0%, #6f4e37 100%);">
                                <i class="fas fa-calendar-day"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 col-md-6">
                    <div class="stat-card rounded-4 p-4" style="background: linear-gradient(135deg, #fff9f0 0%, #fff5e8 100%); border: 2px solid #f0e6dc;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted small mb-1 fw-semibold">Penjualan Bulan Ini</p>
                                <h3 class="fw-bold mb-0" style="color: #6f4e37;">Rp {{ number_format($salesThisMonth) }}</h3>
                                <small class="text-muted"><i class="fas fa-calendar-alt me-1"></i>{{ now()->format('M Y') }}</small>
                            </div>
                            <div class="stat-icon" style="background: linear-gradient(135deg, #8b6f47 0%, #6f4e37 100%);">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Grafik Penjualan Harian & Bulanan -->
            <div class="row g-4 mb-5">
                <!-- Grafik Harian (30 Hari Terakhir) -->
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm h-100 rounded-4" style="border: 1px solid #f0e6dc;">
                        <div class="card-header border-0 px-4 py-3 rounded-top-4" style="background: linear-gradient(135deg, #fff9f0 0%, #fff5e8 100%);">
                            <h5 class="mb-0 fw-bold" style="color: #6f4e37;">
                                <i class="fas fa-chart-area me-2"></i>Penjualan Harian (30 Hari)
                            </h5>
                        </div>
                        <div class="card-body">
                            <canvas id="dailyChart" height="300"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Grafik Bulanan (12 Bulan Terakhir) -->
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm h-100 rounded-4" style="border: 1px solid #f0e6dc;">
                        <div class="card-header border-0 px-4 py-3 rounded-top-4" style="background: linear-gradient(135deg, #fff9f0 0%, #fff5e8 100%);">
                            <h5 class="mb-0 fw-bold" style="color: #6f4e37;">
                                <i class="fas fa-chart-bar me-2"></i>Penjualan Bulanan (12 Bulan)
                            </h5>
                        </div>
                        <div class="card-body">
                            <canvas id="monthlyChart" height="300"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Top 10 Produk Terlaris -->
            <div class="card border-0 shadow-sm rounded-4" style="border: 1px solid #f0e6dc;">
                <div class="card-header border-0 px-4 py-3 rounded-top-4" style="background: linear-gradient(135deg, #8b6f47 0%, #6f4e37 100%); color: #fff;">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-fire me-2"></i>Top 10 Menu Terlaris
                    </h5>
                </div>
                <div class="card-body p-0">
                    @if($topProducts->count() > 0)
                        <div class="table-responsive">
                            <table class="table align-middle mb-0 coffee-table">
                                <thead>
                                    <tr>
                                        <th width="5%">#</th>
                                        <th>Produk</th>
                                        <th class="text-center">Terjual</th>
                                        <th class="text-end">Pendapatan</th>
                                        <th class="text-end">Persentase</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($topProducts as $index => $item)
                                        <tr>
                                            <td class="fw-bold" style="color: #6f4e37;">{{ $index + 1 }}</td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @if($item->product)
                                                        @if($item->product->image)
                                                            <div class="rounded-3 overflow-hidden me-3" style="width: 50px; height: 50px;">
                                                                <img src="{{ asset('storage/' . $item->product->image) }}"
                                                                    alt="{{ $item->product->name }}"
                                                                    style="object-fit: cover; width: 100%; height: 100%;">
                                                            </div>
                                                        @else
                                                            <div class="rounded-3 me-3 d-flex align-items-center justify-content-center"
                                                                style="width:50px;height:50px; background: #f9f5f0; border: 1px solid #f0e6dc;">
                                                                <i class="fas fa-mug-hot" style="color: #8b6f47;"></i>
                                                            </div>
                                                        @endif
                                                        <div>
                                                            <strong style="color: #6f4e37;">{{ $item->product->name }}</strong>
                                                        </div>
                                                    @else
                                                        <!-- Produk sudah dihapus -->
                                                        <div class="rounded-3 me-3 d-flex align-items-center justify-content-center"
                                                            style="width:50px;height:50px; background: #ffecec;">
                                                            <i class="fas fa-trash text-danger"></i>
                                                        </div>
                                                        <div>
                                                            <strong class="text-muted">Produk Dihapus</strong>
                                                            <small class="text-danger d-block">ID: {{ $item->product_id }}</small>
                                                        </div>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge rounded-pill" style="background: #6f4e37;">{{ number_format($item->total_qty) }} cup</span>
                                            </td>
                                            <td class="text-end fw-bold" style="color: #6f4e37;">Rp {{ number_format($item->total_sales) }}</td>
                                            <td class="text-end">
                                                <span class="badge rounded-pill" style="background: #fff5e8; color: #6f4e37; border: 1px solid #f0e6dc;">
                                                    {{ $totalAllTime > 0 ? number_format(($item->total_sales / $totalAllTime) * 100, 1) : '0' }}%
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-coffee fa-3x mb-3" style="color: #8b6f47; opacity: 0.5;"></i>
                            <p class="text-muted mb-0">Belum ada data penjualan.</p>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
    @endsection

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Data Harian (dengan fallback jika kosong)
            const dailyLabels = @json($dailySales->keys()->map(fn($date) => \Carbon\Carbon::parse($date)->format('d M')) ?? []);
            const dailyData = @json($dailySales->values() ?? []);

            new Chart(document.getElementById('dailyChart'), {
                type: 'line',
                data: {
                    labels: dailyLabels.length ? dailyLabels : ['Tidak ada data'],
                    datasets: [{
                        label: 'Penjualan Harian (Rp)',
                        data: dailyData.length ? dailyData : [0],
                        borderColor: '#6f4e37',
                        backgroundColor: 'rgba(111, 78, 55, 0.1)',
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: '#6f4e37',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: dailyData.length ? 5 : 0,
                        pointHoverRadius: 7
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#6f4e37',
                            callbacks: {
                                label: context => context.parsed.y ? 'Rp ' + context.parsed.y.toLocaleString('id-ID') : 'Rp 0'
                            }
                        }
                    },
                    scales: {
                        y: { 
                            beginAtZero: true,
                            ticks: { 
                                callback: value => 'Rp ' + value.toLocaleString('id-ID'),
                                color: '#6f4e37'
                            },
                            grid: { color: 'rgba(111, 78, 55, 0.1)' }
                        },
                        x: {
                            ticks: { color: '#6f4e37' },
                            grid: { color: 'rgba(111, 78, 55, 0.05)' }
                        }
                    }
                }
            });

            // Data Bulanan (dengan fallback jika kosong)
            const monthlyLabels = @json($monthlySales->keys()->map(fn($month) => \Carbon\Carbon::createFromFormat('Y-m', $month)->translatedFormat('M Y')) ?? []);
            const monthlyData = @json($monthlySales->values() ?? []);

            new Chart(document.getElementById('monthlyChart'), {
                type: 'bar',
                data: {
                    labels: monthlyLabels.length ? monthlyLabels : ['Tidak ada data'],
                    datasets: [{
                        label: 'Penjualan Bulanan (Rp)',
                        data: monthlyData.length ? monthlyData : [0],
                        backgroundColor: '#6f4e37',
                        borderColor: '#8b6f47',
                        borderWidth: 1,
                        borderRadius: 8,
                        borderSkipped: false
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#6f4e37',
                            callbacks: {
                                label: context => context.parsed.y ? 'Rp ' + context.parsed.y.toLocaleString('id-ID') : 'Rp 0'
                            }
                        }
                    },
                    scales: {
                        y: { 
                            beginAtZero: true,
                            ticks: { 
                                callback: value => 'Rp ' + value.toLocaleString('id-ID'),
                                color: '#6f4e37'
                            },
                            grid: { color: 'rgba(111, 78, 55, 0.1)' }
                        },
                        x: {
                            ticks: { color: '#6f4e37' },
                            grid: { color: 'rgba(111, 78, 55, 0.05)' }
                        }
                    }
                }
            });
        });
    </script>
    @endpush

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