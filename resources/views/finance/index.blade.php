@extends('layouts.app')

@section('content')
    <!-- Header Banner -->
    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="card border-0 overflow-hidden position-relative" style="background: linear-gradient(135deg, #0d9488 0%, #0f766e 100%); box-shadow: 0 10px 30px rgba(13, 148, 136, 0.15);">
                <div class="card-body p-4 p-md-5 position-relative z-index-1 text-white">
                    <span class="badge bg-white/20 text-white rounded-pill px-3 py-1 mb-3 text-uppercase fw-bold letter-spacing-1" style="backdrop-filter: blur(10px); background: rgba(255,255,255,0.15);">Modul Finance & Accounting</span>
                    <h2 class="fw-bold text-white mb-2 fs-1">Finance Dashboard</h2>
                    <p class="mb-0 text-white-50 fs-5 max-w-2xl">Pantau arus kas perusahaan, kelola piutang customer, kewajiban hutang supplier, entri jurnal umum, dan generate laporan keuangan laba rugi secara otomatis.</p>
                </div>
                <div class="position-absolute end-0 bottom-0 opacity-10 translate-middle-y me-5 d-none d-lg-block">
                    <i class="ti ti-report-money text-white" style="font-size: 180px;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- KPI Stats Cards (4 Columns) -->
    <div class="row g-3 mb-4">
        <!-- Cash & Bank Card -->
        <div class="col-md-6 col-xl-3">
            <div class="card stat-card h-100 border-0 shadow-sm transition-all">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="icon-box bg-light-primary text-primary rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                <i class="ti ti-wallet fs-3"></i>
                            </div>
                        </div>
                        <h6 class="text-muted mb-1 fw-medium">Kas & Bank</h6>
                        <h3 class="fw-bold mb-0 text-dark">Rp {{ number_format($cashBalance, 0, ',', '.') }}</h3>
                    </div>
                    <div class="mt-4 pt-3 border-top d-flex align-items-center justify-content-between">
                        <small class="text-muted">Total Likuiditas</small>
                        <a href="{{ route('finance.coas.index') }}" class="btn-link text-primary fw-semibold text-decoration-none small">
                            Lihat COA <i class="ti ti-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Receivables Card -->
        <div class="col-md-6 col-xl-3">
            <div class="card stat-card h-100 border-0 shadow-sm transition-all">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="icon-box bg-light-info text-info rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                <i class="ti ti-receipt fs-3"></i>
                            </div>
                        </div>
                        <h6 class="text-muted mb-1 fw-medium">Piutang Dagang (AR)</h6>
                        <h3 class="fw-bold mb-0 text-info">Rp {{ number_format($totalReceivables, 0, ',', '.') }}</h3>
                    </div>
                    <div class="mt-4 pt-3 border-top d-flex align-items-center justify-content-between">
                        <small class="text-muted">Outstanding Invoice</small>
                        <a href="{{ route('finance.receivables.index') }}" class="btn-link text-info fw-semibold text-decoration-none small">
                            Tagih <i class="ti ti-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payables Card -->
        <div class="col-md-6 col-xl-3">
            <div class="card stat-card h-100 border-0 shadow-sm transition-all">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="icon-box bg-light-warning text-warning rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                <i class="ti ti-cash-banknote fs-3"></i>
                            </div>
                        </div>
                        <h6 class="text-muted mb-1 fw-medium">Hutang Usaha (AP)</h6>
                        <h3 class="fw-bold mb-0 text-warning">Rp {{ number_format($totalPayables, 0, ',', '.') }}</h3>
                    </div>
                    <div class="mt-4 pt-3 border-top d-flex align-items-center justify-content-between">
                        <small class="text-muted">Tagihan Vendor Outstanding</small>
                        <a href="{{ route('finance.payables.index') }}" class="btn-link text-warning fw-semibold text-decoration-none small">
                            Bayar <i class="ti ti-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Net Income Card -->
        <div class="col-md-6 col-xl-3">
            <div class="card stat-card h-100 border-0 shadow-sm transition-all">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="icon-box bg-light-success text-success rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                <i class="ti ti-trending-up fs-3"></i>
                            </div>
                        </div>
                        <h6 class="text-muted mb-1 fw-medium">Laba Bersih (Bulan Ini)</h6>
                        <h3 class="fw-bold mb-0 {{ $netIncomeThisMonth >= 0 ? 'text-success' : 'text-danger' }}">
                            Rp {{ number_format($netIncomeThisMonth, 0, ',', '.') }}
                        </h3>
                    </div>
                    <div class="mt-4 pt-3 border-top d-flex align-items-center justify-content-between">
                        <small class="text-muted">Pendapatan - Beban</small>
                        <a href="{{ route('finance.reports.index') }}" class="btn-link text-success fw-semibold text-decoration-none small">
                            Laporan <i class="ti ti-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts and Quick Actions -->
    <div class="row g-4 mb-4">
        <!-- Left: Cashflow Chart -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div>
                            <h5 class="mb-1 fw-bold text-dark">Arus Pendapatan vs Beban</h5>
                            <p class="text-muted mb-0 small">Perbandingan total kredit pendapatan dengan debit beban selama 6 bulan terakhir.</p>
                        </div>
                        <span class="badge bg-light-teal text-teal px-3 py-1.5 rounded-pill fw-semibold" style="color: #0d9488; background: rgba(13, 148, 136, 0.08);">Akuntansi Riil</span>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div id="finance-overview-chart"></div>
                </div>
            </div>
        </div>

        <!-- Right: Quick Navigation -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                    <h5 class="mb-1 fw-bold text-dark">Navigasi Pintas</h5>
                    <p class="text-muted mb-0 small">Akses langsung ke menu-menu utama akuntansi.</p>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex flex-column gap-3 h-100">
                        <a href="{{ route('finance.journals.create') }}" class="btn btn-primary w-100 py-2.5 d-flex align-items-center justify-content-center gap-2 rounded-3 fw-semibold">
                            <i class="ti ti-circle-plus fs-4"></i>Buat Entri Jurnal Baru
                        </a>
                        <a href="{{ route('finance.coas.index') }}" class="btn btn-outline-secondary w-100 py-2.5 d-flex align-items-center justify-content-center gap-2 rounded-3 text-dark fw-semibold">
                            <i class="ti ti-notebook fs-4"></i>Daftar Rekening (COA)
                        </a>
                        <a href="{{ route('finance.ui', ['feature' => 'ledgers']) }}" class="btn btn-outline-secondary w-100 py-2.5 d-flex align-items-center justify-content-center gap-2 rounded-3 text-dark fw-semibold">
                            <i class="ti ti-book fs-4"></i>Buku Besar (Ledgers)
                        </a>
                        <a href="{{ route('finance.reports.index') }}" class="btn btn-outline-secondary w-100 py-2.5 d-flex align-items-center justify-content-center gap-2 rounded-3 text-dark fw-semibold">
                            <i class="ti ti-chart-bar fs-4"></i>Laporan Keuangan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Journals Table -->
    <div class="row g-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-1 fw-bold text-dark">Transaksi Jurnal Terbaru</h5>
                        <p class="text-muted mb-0 small">Daftar entri jurnal transaksi keuangan yang baru saja diposting.</p>
                    </div>
                    <a href="{{ route('finance.journals.index') }}" class="btn btn-sm btn-light-teal fw-semibold rounded-pill px-3" style="color: #0f766e; background: rgba(13, 148, 136, 0.08);">
                        Lihat Jurnal Umum
                    </a>
                </div>
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 120px;">Tanggal</th>
                                    <th style="width: 150px;">Nomor Jurnal</th>
                                    <th>Keterangan</th>
                                    <th>Referensi</th>
                                    <th class="text-end" style="width: 160px;">Total Debit</th>
                                    <th class="text-end" style="width: 160px;">Total Kredit</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentJournals as $journal)
                                    @php
                                        $totalD = $journal->items->sum('debit');
                                        $totalC = $journal->items->sum('credit');
                                    @endphp
                                    <tr>
                                        <td class="text-muted small">{{ \Carbon\Carbon::parse($journal->date)->format('d/m/Y') }}</td>
                                        <td>
                                            <a href="{{ route('finance.journals.show', $journal) }}" class="fw-bold text-teal text-decoration-none">
                                                {{ $journal->number }}
                                            </a>
                                        </td>
                                        <td class="text-dark fw-semibold small">{{ $journal->description }}</td>
                                        <td>
                                            @if ($journal->reference_type)
                                                <span class="badge bg-light-secondary text-secondary rounded-pill px-2 py-0.5" style="font-size: 11px;">
                                                    {{ strtoupper(str_replace('_', ' ', $journal->reference_type)) }}
                                                </span>
                                            @else
                                                <span class="text-muted small">—</span>
                                            @endif
                                        </td>
                                        <td class="text-end font-monospace fw-semibold text-dark">
                                            Rp {{ number_format($totalD, 0, ',', '.') }}
                                        </td>
                                        <td class="text-end font-monospace fw-semibold text-dark">
                                            Rp {{ number_format($totalC, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            <i class="ti ti-inbox fs-1 d-block mb-2 opacity-40"></i>
                                            Belum ada transaksi jurnal tercatat.
                                        </td>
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
        .text-teal {
            color: #0d9488 !important;
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var months = {!! json_encode($monthlyRevenue->pluck('label')) !!};
            var revenue = {!! json_encode($monthlyRevenue->pluck('amount')) !!};
            var expense = {!! json_encode($monthlyExpense->pluck('amount')) !!};

            var chart = new ApexCharts(document.querySelector('#finance-overview-chart'), {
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
                colors: ['#0d9488', '#ef4444'],
                series: [
                    {
                        name: 'Pendapatan',
                        data: revenue,
                    },
                    {
                        name: 'Beban',
                        data: expense,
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
