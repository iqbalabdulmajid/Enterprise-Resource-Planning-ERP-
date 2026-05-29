@extends('layouts.app')

@section('content')

<div class="report-page">
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-3">
        <div>
            <h2 class="mb-1 fw-semibold">Laporan Keuangan</h2>
            <p class="text-muted mb-0">Laba Rugi & Neraca real-time berdasarkan jurnal yang tercatat.</p>
        </div>

        {{-- Period Filter --}}
        <form method="GET" action="{{ route('finance.reports.index') }}" class="d-flex align-items-center gap-2 flex-wrap" id="period-form">
            <div class="input-group input-group-sm" style="width:auto;">
                <span class="input-group-text bg-transparent fw-semibold">Periode</span>
                <input type="date" name="period_start" class="form-control" value="{{ $periodStart }}" required>
                <span class="input-group-text bg-transparent">s/d</span>
                <input type="date" name="period_end" class="form-control" value="{{ $periodEnd }}" required>
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="ti ti-filter me-1"></i>Terapkan
                </button>
            </div>
        </form>
    </div>

    {{-- Summary KPI --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="kpi-card kpi-revenue">
                <div class="kpi-icon"><i class="ti ti-trending-up"></i></div>
                <div class="kpi-label">Total Pendapatan</div>
                <div class="kpi-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="kpi-card kpi-expense">
                <div class="kpi-icon"><i class="ti ti-trending-down"></i></div>
                <div class="kpi-label">Total Beban</div>
                <div class="kpi-value">Rp {{ number_format($totalExpense, 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="kpi-card {{ $netIncome >= 0 ? 'kpi-profit' : 'kpi-loss' }}">
                <div class="kpi-icon"><i class="ti ti-moneybag"></i></div>
                <div class="kpi-label">Laba / (Rugi) Bersih</div>
                <div class="kpi-value">Rp {{ number_format(abs($netIncome), 0, ',', '.') }}</div>
                @if ($netIncome < 0)
                    <span class="kpi-badge-loss">RUGI</span>
                @endif
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="kpi-card kpi-balance">
                <div class="kpi-icon"><i class="ti ti-scale"></i></div>
                <div class="kpi-label">Total Aset</div>
                <div class="kpi-value">Rp {{ number_format($totalAssets, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    <div class="row g-4">

        {{-- ===== LABA RUGI ===== --}}
        <div class="col-lg-6">
            <div class="report-card">
                <div class="report-card-header">
                    <div>
                        <i class="ti ti-report-money me-2"></i>Laporan Laba Rugi
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="report-period d-none d-sm-inline">{{ \Carbon\Carbon::parse($periodStart)->format('d M Y') }} – {{ \Carbon\Carbon::parse($periodEnd)->format('d M Y') }}</span>
                        <a href="{{ route('finance.reports.export-laba-rugi', ['period_start' => $periodStart, 'period_end' => $periodEnd, 'format' => 'csv']) }}" class="btn btn-sm btn-outline-light py-0 px-2 text-white border-white-50 text-decoration-none" style="font-size: 11px; border-color: rgba(255,255,255,0.4) !important;">
                            <i class="ti ti-download me-1"></i>Ekspor CSV
                        </a>
                        <a href="{{ route('finance.reports.export-laba-rugi', ['period_start' => $periodStart, 'period_end' => $periodEnd, 'format' => 'excel']) }}" class="btn btn-sm btn-light py-0 px-2 text-dark text-decoration-none shadow-sm" style="font-size: 11px;">
                            <i class="ti ti-file-spreadsheet me-1"></i>Ekspor Excel
                        </a>
                    </div>
                </div>
                <div class="report-card-body">

                    {{-- Revenue --}}
                    <div class="report-section-label">Pendapatan</div>
                    @forelse ($revenueItems as $item)
                        <div class="report-row">
                            <span class="report-code">{{ $item->coa_code }}</span>
                            <span class="report-name">{{ $item->coa_name }}</span>
                            <span class="report-amount text-success">Rp {{ number_format($item->balance, 0, ',', '.') }}</span>
                        </div>
                    @empty
                        <div class="report-empty">Tidak ada data pendapatan pada periode ini.</div>
                    @endforelse
                    <div class="report-subtotal">
                        <span>Total Pendapatan</span>
                        <span class="fw-bold text-success">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</span>
                    </div>

                    <div class="report-divider"></div>

                    {{-- Expenses --}}
                    <div class="report-section-label">Beban</div>
                    @forelse ($expenseItems as $item)
                        <div class="report-row">
                            <span class="report-code">{{ $item->coa_code }}</span>
                            <span class="report-name">{{ $item->coa_name }}</span>
                            <span class="report-amount text-danger">Rp {{ number_format($item->balance, 0, ',', '.') }}</span>
                        </div>
                    @empty
                        <div class="report-empty">Tidak ada data beban pada periode ini.</div>
                    @endforelse
                    <div class="report-subtotal">
                        <span>Total Beban</span>
                        <span class="fw-bold text-danger">Rp {{ number_format($totalExpense, 0, ',', '.') }}</span>
                    </div>

                    <div class="report-divider"></div>

                    {{-- Net Income --}}
                    <div class="report-net-income {{ $netIncome >= 0 ? 'net-profit' : 'net-loss' }}">
                        <span>{{ $netIncome >= 0 ? 'Laba Bersih' : 'Rugi Bersih' }}</span>
                        <span>Rp {{ number_format(abs($netIncome), 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- ===== NERACA ===== --}}
        <div class="col-lg-6">
            <div class="report-card">
                <div class="report-card-header">
                    <div>
                        <i class="ti ti-scale me-2"></i>Neraca (Balance Sheet)
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="report-period d-none d-sm-inline">Per {{ \Carbon\Carbon::parse($periodEnd)->format('d M Y') }}</span>
                        <a href="{{ route('finance.reports.export-neraca', ['period_start' => $periodStart, 'period_end' => $periodEnd, 'format' => 'csv']) }}" class="btn btn-sm btn-outline-light py-0 px-2 text-white border-white-50 text-decoration-none" style="font-size: 11px; border-color: rgba(255,255,255,0.4) !important;">
                            <i class="ti ti-download me-1"></i>Ekspor CSV
                        </a>
                        <a href="{{ route('finance.reports.export-neraca', ['period_start' => $periodStart, 'period_end' => $periodEnd, 'format' => 'excel']) }}" class="btn btn-sm btn-light py-0 px-2 text-dark text-decoration-none shadow-sm" style="font-size: 11px;">
                            <i class="ti ti-file-spreadsheet me-1"></i>Ekspor Excel
                        </a>
                    </div>
                </div>
                <div class="report-card-body">

                    {{-- Assets --}}
                    <div class="report-section-label">Aset</div>
                    @forelse ($assetItems as $item)
                        <div class="report-row">
                            <span class="report-code">{{ $item->coa_code }}</span>
                            <span class="report-name">{{ $item->coa_name }}</span>
                            <span class="report-amount">Rp {{ number_format($item->balance, 0, ',', '.') }}</span>
                        </div>
                    @empty
                        <div class="report-empty">Tidak ada data aset.</div>
                    @endforelse
                    <div class="report-subtotal">
                        <span>Total Aset</span>
                        <span class="fw-bold">Rp {{ number_format($totalAssets, 0, ',', '.') }}</span>
                    </div>

                    <div class="report-divider"></div>

                    {{-- Liabilities --}}
                    <div class="report-section-label">Kewajiban</div>
                    @forelse ($liabilityItems as $item)
                        <div class="report-row">
                            <span class="report-code">{{ $item->coa_code }}</span>
                            <span class="report-name">{{ $item->coa_name }}</span>
                            <span class="report-amount">Rp {{ number_format($item->balance, 0, ',', '.') }}</span>
                        </div>
                    @empty
                        <div class="report-empty">Tidak ada data kewajiban.</div>
                    @endforelse
                    <div class="report-subtotal">
                        <span>Total Kewajiban</span>
                        <span class="fw-bold">Rp {{ number_format($totalLiabilities, 0, ',', '.') }}</span>
                    </div>

                    <div class="report-divider"></div>

                    {{-- Equity --}}
                    <div class="report-section-label">Ekuitas</div>
                    @forelse ($equityItems as $item)
                        <div class="report-row">
                            <span class="report-code">{{ $item->coa_code }}</span>
                            <span class="report-name">{{ $item->coa_name }}</span>
                            <span class="report-amount">Rp {{ number_format($item->balance, 0, ',', '.') }}</span>
                        </div>
                    @empty
                        <div class="report-empty">Tidak ada data ekuitas dasar.</div>
                    @endforelse
                    {{-- Add net income line --}}
                    @if (abs($netIncome) > 0)
                        <div class="report-row">
                            <span class="report-code">—</span>
                            <span class="report-name">{{ $netIncome >= 0 ? 'Laba Bersih (ditambahkan)' : 'Rugi Bersih (dikurangkan)' }}</span>
                            <span class="report-amount {{ $netIncome >= 0 ? 'text-success' : 'text-danger' }}">
                                Rp {{ number_format(abs($netIncome), 0, ',', '.') }}
                            </span>
                        </div>
                    @endif
                    <div class="report-subtotal">
                        <span>Total Ekuitas</span>
                        <span class="fw-bold">Rp {{ number_format($totalEquity, 0, ',', '.') }}</span>
                    </div>

                    <div class="report-divider"></div>

                    {{-- Balance check --}}
                    @php $liabilityAndEquity = $totalLiabilities + $totalEquity; @endphp
                    <div class="report-net-income {{ abs($totalAssets - $liabilityAndEquity) < 1 ? 'net-profit' : 'net-loss' }}">
                        <span>Total Kewajiban + Ekuitas</span>
                        <span>Rp {{ number_format($liabilityAndEquity, 0, ',', '.') }}</span>
                    </div>
                    @if (abs($totalAssets - $liabilityAndEquity) > 1)
                        <div class="text-danger small mt-2">
                            <i class="ti ti-alert-triangle me-1"></i>Neraca belum seimbang — periksa pencatatan jurnal.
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
    .report-page { padding: .25rem 0; }

    /* KPI Cards */
    .kpi-card {
        background: #fff;
        border-radius: .75rem;
        padding: 1.25rem 1.5rem;
        display: flex;
        flex-direction: column;
        gap: .35rem;
        border: 1px solid rgba(0,0,0,.07);
        box-shadow: 0 2px 12px rgba(0,0,0,.05);
        transition: transform .2s ease, box-shadow .2s ease;
        position: relative;
        overflow: hidden;
    }
    .kpi-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        border-radius: .75rem .75rem 0 0;
    }
    .kpi-card:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(0,0,0,.1); }
    .kpi-revenue::before  { background: linear-gradient(90deg, #22c55e, #16a34a); }
    .kpi-expense::before  { background: linear-gradient(90deg, #ef4444, #b91c1c); }
    .kpi-profit::before   { background: linear-gradient(90deg, #3b82f6, #1d4ed8); }
    .kpi-loss::before     { background: linear-gradient(90deg, #ef4444, #7f1d1d); }
    .kpi-balance::before  { background: linear-gradient(90deg, #8b5cf6, #6d28d9); }

    .kpi-icon { font-size: 1.6rem; color: #64748b; line-height: 1; }
    .kpi-label { font-size: .8rem; text-transform: uppercase; letter-spacing: .06em; color: #94a3b8; font-weight: 700; }
    .kpi-value { font-size: 1.25rem; font-weight: 700; color: #1e293b; font-variant-numeric: tabular-nums; }
    .kpi-badge-loss { display: inline-block; background: #fef2f2; color: #b91c1c; font-size: .7rem; font-weight: 700; padding: .1rem .5rem; border-radius: 99px; }

    /* Report Cards */
    .report-card {
        background: #fff;
        border-radius: .75rem;
        border: 1px solid rgba(0,0,0,.07);
        box-shadow: 0 2px 12px rgba(0,0,0,.05);
        overflow: hidden;
    }
    .report-card-header {
        padding: 1rem 1.5rem;
        background: linear-gradient(135deg, hsl(220,60%,18%), hsl(220,60%,24%));
        color: #fff;
        font-weight: 700;
        font-size: .95rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .report-period {
        font-size: .75rem;
        font-weight: 400;
        color: rgba(255,255,255,.7);
    }
    .report-card-body { padding: 1rem 1.5rem; }

    .report-section-label {
        font-size: .72rem;
        text-transform: uppercase;
        letter-spacing: .1em;
        font-weight: 700;
        color: #94a3b8;
        margin: .75rem 0 .5rem;
    }
    .report-row {
        display: flex;
        align-items: center;
        gap: .75rem;
        padding: .35rem 0;
        border-bottom: 1px dashed rgba(0,0,0,.05);
    }
    .report-code { font-size: .8rem; color: #94a3b8; min-width: 56px; font-variant-numeric: tabular-nums; }
    .report-name { flex: 1; font-size: .88rem; color: #374151; }
    .report-amount { font-size: .88rem; font-weight: 600; font-variant-numeric: tabular-nums; min-width: 130px; text-align: right; color: #1e293b; }

    .report-subtotal {
        display: flex;
        justify-content: space-between;
        padding: .5rem 0 .4rem;
        font-size: .88rem;
        color: #374151;
        border-top: 1.5px solid #e2e8f0;
        margin-top: .35rem;
    }
    .report-divider { height: 1px; background: #e2e8f0; margin: .75rem 0; }

    .report-empty { color: #94a3b8; font-size: .85rem; padding: .4rem 0; font-style: italic; }

    .report-net-income {
        display: flex;
        justify-content: space-between;
        padding: .65rem 1rem;
        border-radius: .5rem;
        font-size: .95rem;
        font-weight: 700;
        margin-top: .35rem;
    }
    .net-profit { background: #f0fdf4; color: #15803d; }
    .net-loss   { background: #fef2f2; color: #b91c1c; }

    @media (prefers-color-scheme: dark) {
        .kpi-card, .report-card { background: hsl(220,20%,16%); border-color: rgba(255,255,255,.07); }
        .kpi-value, .report-name, .report-amount { color: #f1f5f9; }
    }
</style>
@endpush
