@extends('layouts.app')

@section('content')
    <!-- Header Banner -->
    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="card border-0 overflow-hidden position-relative" style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); box-shadow: 0 10px 30px rgba(30, 58, 138, 0.15);">
                <div class="card-body p-4 p-md-5 position-relative z-index-1 text-white">
                    <span class="badge bg-white/20 text-white rounded-pill px-3 py-1 mb-3 text-uppercase fw-bold letter-spacing-1" style="backdrop-filter: blur(10px); background: rgba(255,255,255,0.15);">Modul Inventory</span>
                    <h2 class="fw-bold text-white mb-2 fs-1">Inventory Dashboard</h2>
                    <p class="mb-0 text-white-50 fs-5 max-w-2xl">Pantau dan kelola seluruh pergerakan stok fisik barang, transfer antar gudang, penyesuaian stok, serta penetapan batas minimum pemesanan ulang (Reorder Rules) secara terpusat.</p>
                </div>
                <div class="position-absolute end-0 bottom-0 opacity-10 translate-middle-y me-5 d-none d-lg-block">
                    <i class="ti ti-package text-white" style="font-size: 180px;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- KPI Stats Cards (5 Columns) -->
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-5 g-3 mb-4">
        <!-- Stock Balance Card -->
        <div class="col">
            <div class="card stat-card h-100 border-0 shadow-sm transition-all">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="icon-box bg-light-primary text-primary rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                <i class="ti ti-stack-2 fs-3"></i>
                            </div>
                        </div>
                        <h6 class="text-muted mb-1 fw-medium">Saldo Stok</h6>
                        <h3 class="fw-bold mb-0 text-dark">{{ $stockCount }}</h3>
                    </div>
                    <div class="mt-4 pt-3 border-top d-flex align-items-center justify-content-between">
                        <small class="text-muted">Item stok</small>
                        <a href="{{ route('inventory.stocks.index') }}" class="btn-link text-primary fw-semibold text-decoration-none small">
                            Detail <i class="ti ti-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stock Transfer Card -->
        <div class="col">
            <div class="card stat-card h-100 border-0 shadow-sm transition-all">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="icon-box bg-light-info text-info rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                <i class="ti ti-exchange fs-3"></i>
                            </div>
                        </div>
                        <h6 class="text-muted mb-1 fw-medium">Transfer Stok</h6>
                        <h3 class="fw-bold mb-0 text-dark">{{ $transferCount }}</h3>
                    </div>
                    <div class="mt-4 pt-3 border-top d-flex align-items-center justify-content-between">
                        <small class="text-muted">Transaksi</small>
                        <a href="{{ route('inventory.transfers.index') }}" class="btn-link text-info fw-semibold text-decoration-none small">
                            Detail <i class="ti ti-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stock Adjustment Card -->
        <div class="col">
            <div class="card stat-card h-100 border-0 shadow-sm transition-all">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="icon-box bg-light-warning text-warning rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                <i class="ti ti-adjustments-horizontal fs-3"></i>
                            </div>
                        </div>
                        <h6 class="text-muted mb-1 fw-medium">Penyesuaian</h6>
                        <h3 class="fw-bold mb-0 text-dark">{{ $adjustmentCount }}</h3>
                    </div>
                    <div class="mt-4 pt-3 border-top d-flex align-items-center justify-content-between">
                        <small class="text-muted">Transaksi</small>
                        <a href="{{ route('inventory.adjustments.index') }}" class="btn-link text-warning fw-semibold text-decoration-none small">
                            Detail <i class="ti ti-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stock Opname Card -->
        <div class="col">
            <div class="card stat-card h-100 border-0 shadow-sm transition-all">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="icon-box bg-light-success text-success rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                <i class="ti ti-clipboard-check fs-3"></i>
                            </div>
                        </div>
                        <h6 class="text-muted mb-1 fw-medium">Stock Opname</h6>
                        <h3 class="fw-bold mb-0 text-dark">{{ $opnameCount }}</h3>
                    </div>
                    <div class="mt-4 pt-3 border-top d-flex align-items-center justify-content-between">
                        <small class="text-muted">Transaksi</small>
                        <a href="{{ route('inventory.opnames.index') }}" class="btn-link text-success fw-semibold text-decoration-none small">
                            Detail <i class="ti ti-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reorder Rules Card -->
        <div class="col">
            <div class="card stat-card h-100 border-0 shadow-sm transition-all">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="icon-box bg-light-danger text-danger rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                <i class="ti ti-route fs-3"></i>
                            </div>
                            @if ($understockedCount > 0)
                                <span class="badge bg-danger text-white rounded-pill px-2.5 py-1 fw-bold fs-7">{{ $understockedCount }} BUTUH</span>
                            @endif
                        </div>
                        <h6 class="text-muted mb-1 fw-medium">Reorder Rules</h6>
                        <h3 class="fw-bold mb-0 text-dark">{{ $reorderRulesCount }}</h3>
                    </div>
                    <div class="mt-4 pt-3 border-top d-flex align-items-center justify-content-between">
                        <small class="text-muted">Total aturan</small>
                        <a href="{{ route('inventory.reorder-rules.index') }}" class="btn-link text-danger fw-semibold text-decoration-none small">
                            Detail <i class="ti ti-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert / Understocked List -->
    @if ($understockedCount > 0)
        <div class="row g-4 mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm border-start border-4 border-danger">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
                            <div class="d-flex align-items-center gap-2">
                                <div class="bg-light-danger text-danger rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                    <i class="ti ti-alert-triangle fs-4"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-semibold text-dark">Peringatan Kritis: Stok di Bawah Batas Minimum</h5>
                                    <p class="text-muted mb-0 small">Segera lakukan pemesanan ulang untuk item-item di bawah ini agar stok kembali ke batas aman.</p>
                                </div>
                            </div>
                            <span class="badge bg-danger rounded-pill px-3 py-1.5 fw-bold">{{ $understockedCount }} Item Butuh Order</span>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Gudang</th>
                                        <th>Produk</th>
                                        <th class="text-end">Min Qty</th>
                                        <th class="text-end">Max Qty</th>
                                        <th class="text-end">Stok Saat Ini</th>
                                        <th class="text-end">Rekomendasi Order</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($understockedRules as $rule)
                                        <tr>
                                            <td>
                                                <span class="badge bg-light-info text-info rounded-pill px-2.5 py-1.5 fw-semibold">{{ $rule->warehouse->code }}</span>
                                                <span class="ms-1 text-dark">{{ $rule->warehouse->name }}</span>
                                            </td>
                                            <td>
                                                <div class="fw-semibold text-dark">{{ $rule->product->name }}</div>
                                                <small class="text-muted">{{ $rule->product->code }}</small>
                                            </td>
                                            <td class="text-end">{{ number_format((float) $rule->min_qty, 2, ',', '.') }}</td>
                                            <td class="text-end">{{ number_format((float) $rule->max_qty, 2, ',', '.') }}</td>
                                            <td class="text-end fw-bold text-danger">{{ number_format((float) $rule->status_info['stock_qty'], 2, ',', '.') }}</td>
                                            <td class="text-end fw-bold text-primary">{{ number_format((float) $rule->status_info['suggested_qty'], 2, ',', '.') }}</td>
                                            <td class="text-center">
                                                <a href="{{ route('inventory.reorder-rules.show', $rule) }}" class="btn btn-sm btn-light text-primary rounded-pill px-3 fw-semibold">
                                                    Proses Reorder
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="row g-4 mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm border-start border-4 border-success">
                    <div class="card-body p-4 d-flex align-items-center gap-3">
                        <div class="bg-light-success text-success rounded-circle d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; flex-shrink: 0;">
                            <i class="ti ti-circle-check fs-2"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 fw-semibold text-dark">Stok dalam Batas Aman</h5>
                            <p class="text-muted mb-0 small">Seluruh produk yang dipetakan pada aturan pemesanan ulang (reorder rules) memiliki stok di atas batas minimum.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Main Dashboard Row -->
    <div class="row g-4">
        <!-- Left: Inventory Movement Charts or Status -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div>
                            <h5 class="mb-1 fw-bold text-dark">Aktivitas & Pergerakan Barang</h5>
                            <p class="text-muted mb-0 small">Ikhtisar mutasi pergerakan barang, transfer gudang, dan audit opname.</p>
                        </div>
                        <span class="badge bg-light-primary text-primary px-3 py-1.5 rounded-pill fw-semibold">Live Report</span>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div id="inventory-activities-chart"></div>
                </div>
            </div>
        </div>

        <!-- Right: Recent Activity Log Feed -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                    <h5 class="mb-1 fw-bold text-dark">Aktivitas Terkini</h5>
                    <p class="text-muted mb-0 small">Transaksi persediaan terbaru yang diproses oleh sistem.</p>
                </div>
                <div class="card-body p-4">
                    <div class="timeline-container">
                        @php
                            $allActivities = [];
                            foreach ($latestTransfers as $t) {
                                $allActivities[] = [
                                    'title' => 'Transfer: ' . $t->number,
                                    'desc' => "Dari {$t->sourceWarehouse->name} ke {$t->destinationWarehouse->name}",
                                    'date' => $t->date,
                                    'status' => $t->status,
                                    'type' => 'transfer',
                                    'icon' => 'ti ti-exchange',
                                    'color' => 'info'
                                ];
                            }
                            foreach ($latestAdjustments as $a) {
                                $allActivities[] = [
                                    'title' => 'Adjustment: ' . $a->number,
                                    'desc' => "Lokasi: {$a->warehouse->name} - " . ($a->description ?? 'Penyesuaian stok'),
                                    'date' => $a->date,
                                    'status' => $a->status,
                                    'type' => 'adjustment',
                                    'icon' => 'ti ti-adjustments-horizontal',
                                    'color' => 'warning'
                                ];
                            }
                            foreach ($latestOpnames as $o) {
                                $allActivities[] = [
                                    'title' => 'Opname: ' . $o->number,
                                    'desc' => "Lokasi: {$o->warehouse->name} - Audit fisik berkala",
                                    'date' => $o->date,
                                    'status' => $o->status,
                                    'type' => 'opname',
                                    'icon' => 'ti ti-clipboard-check',
                                    'color' => 'success'
                                ];
                            }
                            // Sort by date descending
                            usort($allActivities, function($x, $y) {
                                return $y['date'] <=> $x['date'];
                            });
                            // Take top 5
                            $allActivities = array_slice($allActivities, 0, 5);
                        @endphp

                        @if (count($allActivities) > 0)
                            <div class="position-relative ps-3" style="border-left: 2px solid #e2e8f0; margin-left: 10px;">
                                @foreach ($allActivities as $act)
                                    <div class="mb-4 position-relative">
                                        <!-- Timeline dot -->
                                        <div class="position-absolute rounded-circle d-flex align-items-center justify-content-center bg-light-{{ $act['color'] }} text-{{ $act['color'] }}" 
                                             style="width: 28px; height: 28px; left: -24px; top: 0; border: 2px solid #fff; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">
                                            <i class="{{ $act['icon'] }} fs-6"></i>
                                        </div>
                                        <div class="ps-3">
                                            <div class="d-flex justify-content-between align-items-baseline">
                                                <h6 class="mb-1 fw-bold text-dark">{{ $act['title'] }}</h6>
                                                <small class="text-muted text-nowrap" style="font-size: 10px;">{{ $act['date']->format('d M') }}</small>
                                            </div>
                                            <p class="text-muted mb-1 small">{{ $act['desc'] }}</p>
                                            <span class="badge bg-light-{{ $act['status'] === 'completed' ? 'success text-success' : 'secondary text-secondary' }} rounded-pill px-2 py-0.5" style="font-size: 9px;">
                                                {{ strtoupper($act['status']) }}
                                            </span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-5">
                                <div class="text-muted mb-2"><i class="ti ti-inbox fs-1"></i></div>
                                <p class="text-muted small mb-0">Belum ada aktivitas persediaan tercatat.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        /* Force rectangular shapes for all cards and sections on this page */
        .card, 
        .pc-container .card,
        div.card {
            border: 1px solid #e5eaf2 !important;
            border-radius: 12px !important;
            aspect-ratio: auto !important;
            height: auto !important;
        }
        
        .stat-card {
            border: 1px solid #e5eaf2 !important;
            border-radius: 12px !important;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            background: #ffffff;
            aspect-ratio: auto !important;
            height: auto !important;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(15, 23, 42, 0.08) !important;
        }
        .stat-card .icon-box {
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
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
        .timeline-container {
            position: relative;
        }
        @media (max-width: 991.98px) {
            .row-cols-lg-5 > * {
                flex: 0 0 33.333333%;
                max-width: 33.333333%;
            }
        }
        @media (max-width: 767.98px) {
            .row-cols-lg-5 > * {
                flex: 0 0 50%;
                max-width: 50%;
            }
        }
        @media (max-width: 575.98px) {
            .row-cols-lg-5 > * {
                flex: 0 0 100%;
                max-width: 100%;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var chart = new ApexCharts(document.querySelector('#inventory-activities-chart'), {
                chart: {
                    height: 360,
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
                dataLabels: {
                    enabled: false,
                },
                colors: ['#2563eb', '#d97706', '#059669'],
                series: [
                    {
                        name: 'Transfer Stok',
                        data: [12, 19, 15, 27, 22, 31],
                    },
                    {
                        name: 'Penyesuaian',
                        data: [5, 8, 4, 11, 7, 10],
                    },
                    {
                        name: 'Stock Opname',
                        data: [2, 3, 2, 4, 3, 5],
                    }
                ],
                xaxis: {
                    categories: ['Okt', 'Nov', 'Des', 'Jan', 'Feb', 'Mar'],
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
                    },
                },
                grid: {
                    strokeDashArray: 4,
                    borderColor: '#e2e8f0',
                },
                legend: {
                    position: 'top',
                    horizontalAlign: 'left',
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
