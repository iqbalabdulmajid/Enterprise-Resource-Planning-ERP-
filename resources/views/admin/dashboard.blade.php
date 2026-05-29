@extends('layouts.app')

@section('content')
    @php
        $kpis = [
            ['label' => 'Total Users', 'value' => $totalUsers, 'icon' => 'ti ti-users', 'trend' => 'Semua staf'],
            ['label' => 'Produk Aktif', 'value' => $activeProducts, 'icon' => 'ti ti-box', 'trend' => 'Katalog produk'],
            ['label' => 'PO Pending', 'value' => $pendingPOs, 'icon' => 'ti ti-shopping-cart', 'trend' => 'Menunggu approval/proses'],
            [
                'label' => 'Revenue Bulan Ini',
                'value' => 'Rp ' . number_format($revenueThisMonth, 0, ',', '.'),
                'icon' => 'ti ti-report-money',
                'trend' => 'Invoice penjualan',
            ],
        ];
    @endphp

    <div class="row g-3 mb-3">
        @foreach ($kpis as $kpi)
            <div class="col-md-6 col-xl-3">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="rounded-circle bg-light-primary text-primary d-inline-flex align-items-center justify-content-center"
                                style="width: 48px; height: 48px;">
                                <i class="{{ $kpi['icon'] }} fs-4"></i>
                            </div>
                            <span class="badge bg-light-success text-success">{{ $kpi['trend'] }}</span>
                        </div>
                        <h6 class="text-muted mb-1">{{ $kpi['label'] }}</h6>
                        <h3 class="mb-0">{{ $kpi['value'] }}</h3>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-3">
        <div class="col-xl-8">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-header bg-white border-0 pb-0">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div>
                            <h5 class="mb-1">Grafik Transaksi ERP</h5>
                            <p class="mb-0 text-muted">Pergerakan total aktivitas sales, inventory, procurement, dan finance enam bulan terakhir.</p>
                        </div>
                        <span class="badge bg-light-primary text-primary">Live overview</span>
                    </div>
                </div>
                <div class="card-body">
                    <div id="erp-overview-chart"></div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-header bg-white border-0 pb-0">
                    <h5 class="mb-1">Prioritas Hari Ini</h5>
                    <p class="mb-0 text-muted">Ringkasan pekerjaan lintas modul.</p>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center py-3 border-bottom">
                        <div>
                            <h6 class="mb-1">Approval Purchase Request</h6>
                            <small class="text-muted">Procurement</small>
                        </div>
                        <span class="badge bg-warning-subtle text-warning">{{ $pendingPRsCount }} item</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center py-3 border-bottom">
                        <div>
                            <h6 class="mb-1">Stok Menipis (Batas Min)</h6>
                            <small class="text-muted">Inventory</small>
                        </div>
                        <span class="badge bg-danger-subtle text-danger">{{ $lowStockCount }} SKU</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center py-3 border-bottom">
                        <div>
                            <h6 class="mb-1">Invoice Jatuh Tempo</h6>
                            <small class="text-muted">Finance</small>
                        </div>
                        <span class="badge bg-info-subtle text-info">{{ $unpaidInvoicesCount }} invoice</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center py-3">
                        <div>
                            <h6 class="mb-1">Order Siap Kirim</h6>
                            <small class="text-muted">Sales</small>
                        </div>
                        <span class="badge bg-success-subtle text-success">{{ $readyDeliveriesCount }} order</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var chart = new ApexCharts(document.querySelector('#erp-overview-chart'), {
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
                colors: ['#1890ff', '#13c2c2', '#f59e0b', '#10b981'],
                series: [{
                        name: 'Sales (Order)',
                        data: {!! json_encode($salesData) !!},
                    },
                    {
                        name: 'Inventory (Mutasi)',
                        data: {!! json_encode($inventoryData) !!},
                    },
                    {
                        name: 'Procurement (PO)',
                        data: {!! json_encode($procurementData) !!},
                    },
                    {
                        name: 'Finance (Jurnal)',
                        data: {!! json_encode($financeData) !!},
                    },
                ],
                xaxis: {
                    categories: {!! json_encode($months) !!},
                    labels: {
                        style: {
                            colors: '#6b7280',
                        },
                    },
                },
                yaxis: {
                    labels: {
                        style: {
                            colors: '#6b7280',
                        },
                    },
                },
                grid: {
                    strokeDashArray: 4,
                    borderColor: '#e5e7eb',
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
