@extends('layouts.app')

@section('content')
    <!-- Header Banner -->
    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="card border-0 overflow-hidden position-relative" style="background: linear-gradient(135deg, #4f46e5 0%, #312e81 100%); box-shadow: 0 10px 30px rgba(79, 70, 229, 0.15);">
                <div class="card-body p-4 p-md-5 position-relative z-index-1 text-white">
                    <span class="badge bg-white/20 text-white rounded-pill px-3 py-1 mb-3 text-uppercase fw-bold letter-spacing-1" style="backdrop-filter: blur(10px); background: rgba(255,255,255,0.15);">Modul Procurement / Pembelian</span>
                    <h2 class="fw-bold text-white mb-2 fs-1">Procurement Dashboard</h2>
                    <p class="mb-0 text-white-50 fs-5 max-w-2xl">Kelola alur rantai pasok pengadaan barang terintegrasi. Pantau permintaan internal, request penawaran harga vendor, pembuatan PO, hingga penerimaan fisik barang.</p>
                </div>
                <div class="position-absolute end-0 bottom-0 opacity-10 translate-middle-y me-5 d-none d-lg-block">
                    <i class="ti ti-shopping-cart text-white" style="font-size: 180px;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- KPI Stats Grid -->
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-5 g-3 mb-4">
        <!-- Purchase Request Card -->
        <div class="col">
            <div class="card stat-card h-100 border-0 shadow-sm transition-all">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="icon-box bg-light-primary text-primary rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                <i class="ti ti-list-check fs-3"></i>
                            </div>
                        </div>
                        <h6 class="text-muted mb-1 fw-medium">Purchase Request</h6>
                        <h3 class="fw-bold mb-0 text-dark">{{ $prCount }}</h3>
                    </div>
                    <div class="mt-4 pt-3 border-top d-flex align-items-center justify-content-between">
                        <small class="text-muted">Draft & Approved</small>
                        <a href="{{ route('procurement.requests.index') }}" class="btn-link text-primary fw-semibold text-decoration-none small">
                            Kelola <i class="ti ti-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- RFQ Card -->
        <div class="col">
            <div class="card stat-card h-100 border-0 shadow-sm transition-all">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="icon-box bg-light-info text-info rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                <i class="ti ti-file-invoice fs-3"></i>
                            </div>
                        </div>
                        <h6 class="text-muted mb-1 fw-medium">RFQ</h6>
                        <h3 class="fw-bold mb-0 text-dark">{{ $rfqCount }}</h3>
                    </div>
                    <div class="mt-4 pt-3 border-top d-flex align-items-center justify-content-between">
                        <small class="text-muted">Penawaran harga</small>
                        <a href="{{ route('procurement.rfqs.index') }}" class="btn-link text-info fw-semibold text-decoration-none small">
                            Kelola <i class="ti ti-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Purchase Order Card -->
        <div class="col">
            <div class="card stat-card h-100 border-0 shadow-sm transition-all">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="icon-box bg-light-success text-success rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                <i class="ti ti-shopping-cart-plus fs-3"></i>
                            </div>
                        </div>
                        <h6 class="text-muted mb-1 fw-medium">Purchase Order</h6>
                        <h3 class="fw-bold mb-0 text-dark">{{ $poCount }}</h3>
                    </div>
                    <div class="mt-4 pt-3 border-top d-flex align-items-center justify-content-between">
                        <small class="text-muted">Pesanan dirilis</small>
                        <a href="{{ route('procurement.orders.index') }}" class="btn-link text-success fw-semibold text-decoration-none small">
                            Kelola <i class="ti ti-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Goods Receipt Card -->
        <div class="col">
            <div class="card stat-card h-100 border-0 shadow-sm transition-all">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="icon-box bg-light-warning text-warning rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                <i class="ti ti-truck-delivery fs-3"></i>
                            </div>
                        </div>
                        <h6 class="text-muted mb-1 fw-medium">Goods Receipt</h6>
                        <h3 class="fw-bold mb-0 text-dark">{{ $grCount }}</h3>
                    </div>
                    <div class="mt-4 pt-3 border-top d-flex align-items-center justify-content-between">
                        <small class="text-muted">Penerimaan gudang</small>
                        <a href="{{ route('procurement.receipts.index') }}" class="btn-link text-warning fw-semibold text-decoration-none small">
                            Kelola <i class="ti ti-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Vendor Bill Card -->
        <div class="col">
            <div class="card stat-card h-100 border-0 shadow-sm transition-all">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="icon-box bg-light-danger text-danger rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                <i class="ti ti-receipt fs-3"></i>
                            </div>
                        </div>
                        <h6 class="text-muted mb-1 fw-medium">Vendor Bill</h6>
                        <h3 class="fw-bold mb-0 text-dark">{{ $billCount }}</h3>
                    </div>
                    <div class="mt-4 pt-3 border-top d-flex align-items-center justify-content-between">
                        <small class="text-muted">Faktur masuk</small>
                        <a href="{{ route('procurement.vendor-bills.index') }}" class="btn-link text-danger fw-semibold text-decoration-none small">
                            Kelola <i class="ti ti-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts & Shortcuts Row -->
    <div class="row g-4 mb-4">
        <!-- Left: Purchase Chart -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div>
                            <h5 class="mb-1 fw-bold text-dark">Grafik Pembelian Bulanan</h5>
                            <p class="text-muted mb-0 small">Ikhtisar total nominal rupiah Purchase Order yang diterbitkan selama 6 bulan terakhir.</p>
                        </div>
                        <span class="badge bg-light-primary text-primary px-3 py-1.5 rounded-pill fw-semibold">Live Data</span>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div id="procurement-orders-chart"></div>
                </div>
            </div>
        </div>

        <!-- Right: Quick Navigation -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                    <h5 class="mb-1 fw-bold text-dark">Aksi Cepat</h5>
                    <p class="text-muted mb-0 small">Tombol pintas untuk memproses pengadaan barang.</p>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex flex-column gap-3 h-100">
                        <a href="{{ route('procurement.requests.create') }}" class="btn btn-primary w-100 py-2.5 d-flex align-items-center justify-content-center gap-2 rounded-3 fw-semibold">
                            <i class="ti ti-circle-plus fs-4"></i>Buat Purchase Request (PR)
                        </a>
                        <a href="{{ route('procurement.rfqs.create') }}" class="btn btn-outline-secondary w-100 py-2.5 d-flex align-items-center justify-content-center gap-2 rounded-3 text-dark fw-semibold">
                            <i class="ti ti-file-text fs-4"></i>Buat RFQ Baru
                        </a>
                        <a href="{{ route('procurement.orders.create') }}" class="btn btn-outline-secondary w-100 py-2.5 d-flex align-items-center justify-content-center gap-2 rounded-3 text-dark fw-semibold">
                            <i class="ti ti-shopping-cart-plus fs-4"></i>Buat Purchase Order (PO)
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Lists Row -->
    <div class="row g-4">
        <!-- Purchase Orders List -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-1 fw-bold text-dark">Purchase Orders Terbaru</h5>
                        <p class="text-muted mb-0 small">Daftar PO yang baru-baru ini dirilis.</p>
                    </div>
                    <a href="{{ route('procurement.orders.index') }}" class="btn btn-sm btn-light-primary fw-semibold rounded-pill px-3">
                        Lihat Semua
                    </a>
                </div>
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Nomor PO</th>
                                    <th>Supplier</th>
                                    <th class="text-end">Total Nominal</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentPOs as $po)
                                    <tr>
                                        <td>
                                            <a href="{{ route('procurement.orders.show', $po) }}" class="fw-bold text-primary text-decoration-none">
                                                {{ $po->number }}
                                            </a>
                                        </td>
                                        <td>
                                            <div class="fw-semibold text-dark">{{ $po->supplier->name }}</div>
                                            <small class="text-muted">{{ $po->date->format('d/m/Y') }}</small>
                                        </td>
                                        <td class="text-end font-monospace fw-semibold text-dark">
                                            Rp {{ number_format($po->total_amount, 0, ',', '.') }}
                                        </td>
                                        <td class="text-center">
                                            @if ($po->status === 'draft')
                                                <span class="badge bg-light-secondary text-secondary rounded-pill px-2.5 py-1">DRAFT</span>
                                            @elseif ($po->status === 'approved')
                                                <span class="badge bg-light-primary text-primary rounded-pill px-2.5 py-1">APPROVED</span>
                                            @elseif ($po->status === 'completed')
                                                <span class="badge bg-light-success text-success rounded-pill px-2.5 py-1">COMPLETED</span>
                                            @else
                                                <span class="badge bg-light-danger text-danger rounded-pill px-2.5 py-1">{{ strtoupper($po->status) }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">Belum ada data PO.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Goods Receipts List -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-1 fw-bold text-dark">Penerimaan Gudang Terbaru</h5>
                        <p class="text-muted mb-0 small">Transaksi Goods Receipt masuk yang baru diproses.</p>
                    </div>
                    <a href="{{ route('procurement.receipts.index') }}" class="btn btn-sm btn-light-info fw-semibold rounded-pill px-3">
                        Lihat Semua
                    </a>
                </div>
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Nomor Penerimaan</th>
                                    <th>Ref. PO</th>
                                    <th>Tanggal</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentReceipts as $gr)
                                    <tr>
                                        <td>
                                            <a href="{{ route('procurement.receipts.show', $gr) }}" class="fw-bold text-info text-decoration-none">
                                                {{ $gr->number }}
                                            </a>
                                        </td>
                                        <td>
                                            @if ($gr->purchaseOrder)
                                                <div class="fw-semibold text-dark">{{ $gr->purchaseOrder->number }}</div>
                                                <small class="text-muted">{{ $gr->purchaseOrder->supplier->name ?? 'No Supplier' }}</small>
                                            @else
                                                <div class="text-muted">-</div>
                                            @endif
                                        </td>
                                        <td class="text-muted small">
                                            {{ $gr->date->format('d/m/Y') }}
                                        </td>
                                        <td class="text-center">
                                            @if ($gr->status === 'draft')
                                                <span class="badge bg-light-secondary text-secondary rounded-pill px-2.5 py-1">DRAFT</span>
                                            @elseif ($gr->status === 'completed')
                                                <span class="badge bg-light-success text-success rounded-pill px-2.5 py-1">COMPLETED</span>
                                            @else
                                                <span class="badge bg-light-danger text-danger rounded-pill px-2.5 py-1">{{ strtoupper($gr->status) }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">Belum ada barang diterima.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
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
            background-color: rgba(79, 70, 229, 0.08) !important;
        }
        .bg-light-info {
            background-color: rgba(6, 182, 212, 0.08) !important;
        }
        .bg-light-success {
            background-color: rgba(16, 185, 129, 0.08) !important;
        }
        .bg-light-warning {
            background-color: rgba(245, 158, 11, 0.08) !important;
        }
        .bg-light-danger {
            background-color: rgba(239, 68, 68, 0.08) !important;
        }
        .text-primary {
            color: #4f46e5 !important;
        }
        .text-info {
            color: #0891b2 !important;
        }
        .text-success {
            color: #059669 !important;
        }
        .text-warning {
            color: #d97706 !important;
        }
        .text-danger {
            color: #dc2626 !important;
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var months = {!! json_encode($monthlyPO->pluck('label')) !!};
            var amounts = {!! json_encode($monthlyPO->pluck('amount')) !!};

            var chart = new ApexCharts(document.querySelector('#procurement-orders-chart'), {
                chart: {
                    height: 330,
                    type: 'area',
                    toolbar: {
                        show: false,
                    },
                    fontFamily: 'Public Sans, sans-serif',
                },
                stroke: {
                    curve: 'smooth',
                    width: 3,
                },
                colors: ['#4f46e5'],
                series: [
                    {
                        name: 'Total PO',
                        data: amounts,
                    }
                ],
                xaxis: {
                    categories: months,
                    labels: {
                        style: {
                            colors: '#64748b',
                        },
                    },
                },
                yaxis: {
                    labels: {
                        style: {
                            colors: '#64748b',
                        },
                        formatter: function (val) {
                            return 'Rp ' + new Intl.NumberFormat('id-ID').format(val);
                        }
                    },
                },
                grid: {
                    strokeDashArray: 4,
                    borderColor: '#e2e8f0',
                },
                tooltip: {
                    shared: true,
                    intersect: false,
                },
            });

            chart.render();
        });
    </script>
@endpush
