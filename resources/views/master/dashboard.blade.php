@extends('layouts.app')

@section('content')
    <!-- Header Banner -->
    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="card border-0 overflow-hidden position-relative" style="background: linear-gradient(135deg, #0f172a 0%, #334155 100%); box-shadow: 0 10px 30px rgba(15, 23, 42, 0.15);">
                <div class="card-body p-4 p-md-5 position-relative z-index-1 text-white">
                    <span class="badge bg-white/20 text-white rounded-pill px-3 py-1 mb-3 text-uppercase fw-bold letter-spacing-1" style="backdrop-filter: blur(10px); background: rgba(255,255,255,0.15);">Modul Master Data</span>
                    <h2 class="fw-bold text-white mb-2 fs-1">Master Data Dashboard</h2>
                    <p class="mb-0 text-white-50 fs-5 max-w-2xl">Kelola data dasar sistem seperti katalog produk, database customer dan supplier, konfigurasi pajak, satuan unit, serta manajemen gudang penyimpanan.</p>
                </div>
                <div class="position-absolute end-0 bottom-0 opacity-10 translate-middle-y me-5 d-none d-lg-block">
                    <i class="ti ti-database text-white" style="font-size: 180px;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- KPI Stats Grid -->
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-5 g-3 mb-4">
        <!-- Products Card -->
        <div class="col">
            <div class="card stat-card h-100 border-0 shadow-sm transition-all">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="icon-box bg-light-primary text-primary rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                <i class="ti ti-box fs-3"></i>
                            </div>
                        </div>
                        <h6 class="text-muted mb-1 fw-medium">Total Produk</h6>
                        <h3 class="fw-bold mb-0 text-dark">{{ $productCount }}</h3>
                    </div>
                    <div class="mt-4 pt-3 border-top d-flex align-items-center justify-content-between">
                        <small class="text-muted">Katalog aktif</small>
                        <a href="{{ route('master.products.index') }}" class="btn-link text-primary fw-semibold text-decoration-none small">
                            Kelola <i class="ti ti-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Customers Card -->
        <div class="col">
            <div class="card stat-card h-100 border-0 shadow-sm transition-all">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="icon-box bg-light-success text-success rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                <i class="ti ti-users fs-3"></i>
                            </div>
                        </div>
                        <h6 class="text-muted mb-1 fw-medium">Customer</h6>
                        <h3 class="fw-bold mb-0 text-dark">{{ $customerCount }}</h3>
                    </div>
                    <div class="mt-4 pt-3 border-top d-flex align-items-center justify-content-between">
                        <small class="text-muted">Mitra usaha</small>
                        <a href="{{ route('master.customers.index') }}" class="btn-link text-success fw-semibold text-decoration-none small">
                            Kelola <i class="ti ti-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Suppliers Card -->
        <div class="col">
            <div class="card stat-card h-100 border-0 shadow-sm transition-all">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="icon-box bg-light-warning text-warning rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                <i class="ti ti-building-store fs-3"></i>
                            </div>
                        </div>
                        <h6 class="text-muted mb-1 fw-medium">Supplier</h6>
                        <h3 class="fw-bold mb-0 text-dark">{{ $supplierCount }}</h3>
                    </div>
                    <div class="mt-4 pt-3 border-top d-flex align-items-center justify-content-between">
                        <small class="text-muted">Penyedia barang</small>
                        <a href="{{ route('master.suppliers.index') }}" class="btn-link text-warning fw-semibold text-decoration-none small">
                            Kelola <i class="ti ti-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Warehouses Card -->
        <div class="col">
            <div class="card stat-card h-100 border-0 shadow-sm transition-all">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="icon-box bg-light-info text-info rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                <i class="ti ti-building-warehouse fs-3"></i>
                            </div>
                        </div>
                        <h6 class="text-muted mb-1 fw-medium">Gudang</h6>
                        <h3 class="fw-bold mb-0 text-dark">{{ $warehouseCount }}</h3>
                    </div>
                    <div class="mt-4 pt-3 border-top d-flex align-items-center justify-content-between">
                        <small class="text-muted">Lokasi stok</small>
                        <a href="{{ route('master.warehouses.index') }}" class="btn-link text-info fw-semibold text-decoration-none small">
                            Kelola <i class="ti ti-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Categories & Settings Card -->
        <div class="col">
            <div class="card stat-card h-100 border-0 shadow-sm transition-all">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="icon-box bg-light-danger text-danger rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                <i class="ti ti-settings fs-3"></i>
                            </div>
                        </div>
                        <h6 class="text-muted mb-1 fw-medium">Konfigurasi</h6>
                        <h3 class="fw-bold mb-0 text-dark">{{ $categoryCount + $taxCount + $unitCount }}</h3>
                    </div>
                    <div class="mt-4 pt-3 border-top d-flex align-items-center justify-content-between">
                        <small class="text-muted">Kategori, Pajak, Satuan</small>
                        <a href="{{ route('master.categories.index') }}" class="btn-link text-danger fw-semibold text-decoration-none small">
                            Kelola <i class="ti ti-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts and Data Tables -->
    <div class="row g-4 mb-4">
        <!-- Left: Category Distribution Chart -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                    <h5 class="mb-1 fw-bold text-dark">Distribusi Produk per Kategori</h5>
                    <p class="text-muted mb-0 small">Grafik porsi kategori produk yang terdaftar di sistem.</p>
                </div>
                <div class="card-body p-4 d-flex align-items-center justify-content-center">
                    @if ($categoryDistribution->isNotEmpty())
                        <div id="category-distribution-chart" style="width: 100%; min-height: 300px;"></div>
                    @else
                        <div class="text-center py-5">
                            <i class="ti ti-chart-pie text-muted opacity-40 fs-1 mb-2"></i>
                            <p class="text-muted small">Belum ada data distribusi produk.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right: Quick Actions -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                    <h5 class="mb-1 fw-bold text-dark">Aksi Cepat & Pintasan</h5>
                    <p class="text-muted mb-0 small">Pintasan instan untuk menambahkan data baru.</p>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-6">
                            <a href="{{ route('master.products.create') }}" class="quick-action-btn bg-light-primary text-primary text-decoration-none d-flex flex-column align-items-center p-4 rounded-3 h-100">
                                <i class="ti ti-circle-plus fs-1 mb-2"></i>
                                <span class="fw-semibold">Tambah Produk</span>
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('master.customers.create') }}" class="quick-action-btn bg-light-success text-success text-decoration-none d-flex flex-column align-items-center p-4 rounded-3 h-100">
                                <i class="ti ti-user-plus fs-1 mb-2"></i>
                                <span class="fw-semibold">Tambah Customer</span>
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('master.suppliers.create') }}" class="quick-action-btn bg-light-warning text-warning text-decoration-none d-flex flex-column align-items-center p-4 rounded-3 h-100">
                                <i class="ti ti-building-store fs-1 mb-2"></i>
                                <span class="fw-semibold">Tambah Supplier</span>
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('master.warehouses.create') }}" class="quick-action-btn bg-light-info text-info text-decoration-none d-flex flex-column align-items-center p-4 rounded-3 h-100">
                                <i class="ti ti-building-warehouse fs-1 mb-2"></i>
                                <span class="fw-semibold">Tambah Gudang</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Tables Row -->
    <div class="row g-4">
        <!-- Products list -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-1 fw-bold text-dark">Produk Terbaru</h5>
                        <p class="text-muted mb-0 small">Katalog produk yang baru saja didaftarkan.</p>
                    </div>
                    <a href="{{ route('master.products.index') }}" class="btn btn-sm btn-light-primary fw-semibold rounded-pill px-3">
                        Lihat Semua
                    </a>
                </div>
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama Produk</th>
                                    <th class="text-end">Harga</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($latestProducts as $prod)
                                    <tr>
                                        <td><span class="font-monospace fw-bold text-dark">{{ $prod->code }}</span></td>
                                        <td>
                                            <div class="fw-semibold text-dark">{{ $prod->name }}</div>
                                            <small class="text-muted">{{ $prod->unit ?? 'Unit' }}</small>
                                        </td>
                                        <td class="text-end font-monospace fw-semibold text-dark">
                                            Rp {{ number_format($prod->price, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-4 text-muted">Belum ada data produk.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Customers & Suppliers lists -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                    <h5 class="mb-1 fw-bold text-dark">Mitra Baru</h5>
                    <p class="text-muted mb-0 small">Customer & supplier yang baru ditambahkan.</p>
                </div>
                <div class="card-body p-4">
                    <ul class="nav nav-tabs border-bottom mb-3" id="partnerTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active fw-semibold" id="customers-tab" data-bs-toggle="tab" data-bs-target="#customers-content" type="button" role="tab" aria-selected="true">Customer</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-semibold" id="suppliers-tab" data-bs-toggle="tab" data-bs-target="#suppliers-content" type="button" role="tab" aria-selected="false">Supplier</button>
                        </li>
                    </ul>
                    <div class="tab-content" id="partnerTabContent">
                        <!-- Customers Tab -->
                        <div class="tab-pane fade show active" id="customers-content" role="tabpanel" aria-labelledby="customers-tab">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <tbody>
                                        @forelse ($latestCustomers as $cust)
                                            <tr>
                                                <td>
                                                    <div class="fw-semibold text-dark">{{ $cust->name }}</div>
                                                    <small class="text-muted">{{ $cust->code }}</small>
                                                </td>
                                                <td class="text-end">
                                                    <span class="badge bg-light-success text-success rounded-pill px-2.5 py-1">Aktif</span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="2" class="text-center py-4 text-muted">Belum ada data customer.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <!-- Suppliers Tab -->
                        <div class="tab-pane fade" id="suppliers-content" role="tabpanel" aria-labelledby="suppliers-tab">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <tbody>
                                        @forelse ($latestSuppliers as $supp)
                                            <tr>
                                                <td>
                                                    <div class="fw-semibold text-dark">{{ $supp->name }}</div>
                                                    <small class="text-muted">{{ $supp->code }}</small>
                                                </td>
                                                <td class="text-end">
                                                    <span class="badge bg-light-success text-success rounded-pill px-2.5 py-1">Aktif</span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="2" class="text-center py-4 text-muted">Belum ada data supplier.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .card {
            border: 1px solid #e5eaf2 !important;
            border-radius: 12px !important;
        }
        
        .stat-card {
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            background: #ffffff;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(15, 23, 42, 0.08) !important;
        }
        .bg-light-primary {
            background-color: rgba(37, 99, 235, 0.08) !important;
        }
        .bg-light-info {
            background-color: rgba(6, 182, 212, 0.08) !important;
        }
        .bg-light-warning {
            background-color: rgba(245, 158, 11, 0.08) !important;
        }
        .bg-light-success {
            background-color: rgba(16, 185, 129, 0.08) !important;
        }
        .bg-light-danger {
            background-color: rgba(239, 68, 68, 0.08) !important;
        }
        .text-primary {
            color: #2563eb !important;
        }
        .text-info {
            color: #0891b2 !important;
        }
        .text-warning {
            color: #d97706 !important;
        }
        .text-success {
            color: #059669 !important;
        }
        .text-danger {
            color: #dc2626 !important;
        }
        .quick-action-btn {
            border: 1px solid transparent;
            transition: all 0.2s ease-in-out;
        }
        .quick-action-btn:hover {
            transform: scale(1.03);
            box-shadow: 0 8px 16px rgba(15, 23, 42, 0.06);
            border-color: rgba(0,0,0,0.05);
        }
    </style>
@endpush

@push('scripts')
    @if ($categoryDistribution->isNotEmpty())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var categories = {!! json_encode($categoryDistribution->pluck('category_name')) !!};
                var counts = {!! json_encode($categoryDistribution->pluck('count')->map(fn($c) => (int)$c)) !!};

                var chart = new ApexCharts(document.querySelector('#category-distribution-chart'), {
                    chart: {
                        type: 'donut',
                        height: 320,
                        fontFamily: 'Public Sans, sans-serif',
                    },
                    series: counts,
                    labels: categories,
                    colors: ['#2563eb', '#10b981', '#f59e0b', '#06b6d4', '#ef4444', '#8b5cf6', '#ec4899'],
                    legend: {
                        position: 'bottom',
                    },
                    dataLabels: {
                        enabled: true,
                        formatter: function (val) {
                            return Math.round(val) + "%"
                        }
                    },
                    plotOptions: {
                        pie: {
                            donut: {
                                size: '70%',
                                labels: {
                                    show: true,
                                    total: {
                                        show: true,
                                        label: 'Total SKU',
                                        formatter: function (w) {
                                            return w.globals.seriesTotals.reduce((a, b) => a + b, 0)
                                        }
                                    }
                                }
                            }
                        }
                    }
                });

                chart.render();
            });
        </script>
    @endif
@endpush
