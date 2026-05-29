@extends('layouts.app')

@section('content')
<div class="sales-dashboard">

    {{-- Header --}}
    <div class="sd-header mb-4">
        <div>
            <h2 class="fw-semibold mb-1">Dashboard Sales</h2>
            <p class="text-muted mb-0">Selamat datang kembali. Berikut ringkasan performa penjualan Anda.</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('sales.orders.create') }}" class="btn btn-primary fw-semibold">
                <i class="ti ti-plus me-1"></i>Sales Order Baru
            </a>
            <a href="{{ route('sales.invoices.create') }}" class="btn btn-light-primary fw-semibold">
                <i class="ti ti-file-invoice me-1"></i>Invoice Baru
            </a>
        </div>
    </div>

    {{-- KPI Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="sd-kpi-card sd-kpi-blue">
                <div class="sd-kpi-icon"><i class="ti ti-shopping-cart"></i></div>
                <div class="sd-kpi-data">
                    <span class="sd-kpi-label">Order Bulan Ini</span>
                    <span class="sd-kpi-value">{{ number_format($ordersThisMonth) }}</span>
                    <span class="sd-kpi-sub">Sales Orders aktif</span>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="sd-kpi-card sd-kpi-green">
                <div class="sd-kpi-icon"><i class="ti ti-trending-up"></i></div>
                <div class="sd-kpi-data">
                    <span class="sd-kpi-label">Revenue Bulan Ini</span>
                    <span class="sd-kpi-value">Rp {{ number_format($revenueThisMonth, 0, ',', '.') }}</span>
                    <span class="sd-kpi-sub">Dari invoice terbayar</span>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="sd-kpi-card sd-kpi-amber">
                <div class="sd-kpi-icon"><i class="ti ti-wallet"></i></div>
                <div class="sd-kpi-data">
                    <span class="sd-kpi-label">Piutang Outstanding</span>
                    <span class="sd-kpi-value">Rp {{ number_format($outstanding, 0, ',', '.') }}</span>
                    <span class="sd-kpi-sub">Belum / sebagian terbayar</span>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="sd-kpi-card {{ $overdueCount > 0 ? 'sd-kpi-red' : 'sd-kpi-teal' }}">
                <div class="sd-kpi-icon"><i class="ti ti-alert-triangle"></i></div>
                <div class="sd-kpi-data">
                    <span class="sd-kpi-label">Invoice Jatuh Tempo</span>
                    <span class="sd-kpi-value">{{ $overdueCount }}</span>
                    <span class="sd-kpi-sub">Invoice melewati batas</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">

        {{-- Revenue Chart --}}
        <div class="col-xl-7">
            <div class="sd-card">
                <div class="sd-card-header">
                    <span><i class="ti ti-chart-bar me-2"></i>Tren Revenue 6 Bulan</span>
                </div>
                <div class="sd-card-body">
                    <canvas id="revenueChart" style="height:220px;"></canvas>
                </div>
            </div>
        </div>

        {{-- Top Customers --}}
        <div class="col-xl-5">
            <div class="sd-card">
                <div class="sd-card-header">
                    <span><i class="ti ti-star me-2"></i>Top 5 Customer</span>
                </div>
                <div class="sd-card-body">
                    @forelse ($topCustomers as $i => $c)
                        <div class="sd-top-row">
                            <span class="sd-rank">{{ $i + 1 }}</span>
                            <span class="sd-cname">{{ $c->name }}</span>
                            <span class="sd-camt">Rp {{ number_format($c->total, 0, ',', '.') }}</span>
                        </div>
                        @php
                            $maxTotal = $topCustomers->max('total');
                            $pct = $maxTotal > 0 ? round($c->total / $maxTotal * 100) : 0;
                        @endphp
                        <div class="sd-bar-wrap"><div class="sd-bar" style="width: {{ $pct }}%"></div></div>
                    @empty
                        <p class="text-muted text-center py-4">Belum ada data penjualan.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Recent Orders --}}
        <div class="col-xl-7">
            <div class="sd-card">
                <div class="sd-card-header">
                    <span><i class="ti ti-clipboard-list me-2"></i>Sales Order Terbaru</span>
                    <a href="{{ route('sales.orders.index') }}" class="sd-view-all">Lihat Semua →</a>
                </div>
                <div class="sd-card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Nomor</th>
                                    <th>Customer</th>
                                    <th>Tanggal</th>
                                    <th class="text-end">Total</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentOrders as $order)
                                    <tr>
                                        <td>
                                            <a href="{{ route('sales.orders.show', $order) }}" class="fw-semibold text-decoration-none text-primary">
                                                {{ $order->number }}
                                            </a>
                                        </td>
                                        <td>{{ $order->customer->name }}</td>
                                        <td class="text-muted small">{{ $order->date->format('d/m/Y') }}</td>
                                        <td class="text-end font-monospace fw-semibold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                        <td class="text-center">
                                            @php
                                                $cls = match($order->status) {
                                                    'draft'       => 'bg-light-secondary text-secondary',
                                                    'confirmed'   => 'bg-light-primary text-primary',
                                                    'in_progress' => 'bg-light-info text-info',
                                                    'completed'   => 'bg-light-success text-success',
                                                    'cancelled'   => 'bg-light-danger text-danger',
                                                    default       => 'bg-light-secondary text-secondary',
                                                };
                                            @endphp
                                            <span class="badge rounded-pill px-2 py-1 fw-bold fs-7 {{ $cls }}">
                                                {{ strtoupper($order->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada sales order.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Unpaid Invoices --}}
        <div class="col-xl-5">
            <div class="sd-card">
                <div class="sd-card-header">
                    <span><i class="ti ti-receipt me-2"></i>Invoice Belum Terbayar</span>
                    <a href="{{ route('sales.invoices.index') }}" class="sd-view-all">Lihat Semua →</a>
                </div>
                <div class="sd-card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Invoice</th>
                                    <th>Jatuh Tempo</th>
                                    <th class="text-end">Sisa</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($unpaidInvoices as $inv)
                                    @php
                                        $isOverdue = $inv->due_date && $inv->due_date->isPast();
                                    @endphp
                                    <tr>
                                        <td>
                                            <a href="{{ route('sales.invoices.show', $inv) }}" class="fw-semibold text-decoration-none">{{ $inv->number }}</a>
                                            <div class="text-muted small">{{ $inv->customer->name }}</div>
                                        </td>
                                        <td class="{{ $isOverdue ? 'text-danger fw-semibold' : 'text-muted' }} small">
                                            {{ $inv->due_date ? $inv->due_date->format('d/m/Y') : '-' }}
                                            @if ($isOverdue)<br><span class="badge bg-light-danger text-danger fs-8">OVERDUE</span>@endif
                                        </td>
                                        <td class="text-end font-monospace fw-semibold text-primary">
                                            Rp {{ number_format($inv->total_amount, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="text-center text-muted py-4">Semua invoice sudah terbayar!</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('styles')
<style>
    .sales-dashboard { padding: .25rem 0; }

    .sd-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 1rem;
    }

    /* KPI Cards */
    .sd-kpi-card {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1.25rem 1.4rem;
        border-radius: .75rem;
        border: 1px solid rgba(0,0,0,.06);
        box-shadow: 0 2px 12px rgba(0,0,0,.05);
        transition: transform .2s, box-shadow .2s;
        overflow: hidden;
        position: relative;
    }
    .sd-kpi-card::after {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        border-radius: .75rem .75rem 0 0;
    }
    .sd-kpi-card:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(0,0,0,.1); }

    .sd-kpi-blue   { background: linear-gradient(135deg,hsl(220,60%,98%),hsl(220,60%,95%)); }
    .sd-kpi-blue::after   { background: linear-gradient(90deg,hsl(220,80%,55%),hsl(220,70%,45%)); }
    .sd-kpi-green  { background: linear-gradient(135deg,hsl(142,60%,98%),hsl(142,60%,95%)); }
    .sd-kpi-green::after  { background: linear-gradient(90deg,#22c55e,#16a34a); }
    .sd-kpi-amber  { background: linear-gradient(135deg,hsl(38,80%,98%),hsl(38,80%,94%)); }
    .sd-kpi-amber::after  { background: linear-gradient(90deg,#f59e0b,#d97706); }
    .sd-kpi-red    { background: linear-gradient(135deg,hsl(0,70%,98%),hsl(0,70%,95%)); }
    .sd-kpi-red::after    { background: linear-gradient(90deg,#ef4444,#b91c1c); }
    .sd-kpi-teal   { background: linear-gradient(135deg,hsl(174,60%,98%),hsl(174,60%,95%)); }
    .sd-kpi-teal::after   { background: linear-gradient(90deg,#14b8a6,#0d9488); }

    .sd-kpi-icon {
        font-size: 2rem;
        opacity: .7;
        flex-shrink: 0;
    }
    .sd-kpi-data { display: flex; flex-direction: column; gap: .1rem; min-width: 0; }
    .sd-kpi-label { font-size: .75rem; text-transform: uppercase; letter-spacing: .06em; color: #64748b; font-weight: 700; }
    .sd-kpi-value { font-size: 1.3rem; font-weight: 800; color: #1e293b; font-variant-numeric: tabular-nums; line-height: 1.2; }
    .sd-kpi-sub   { font-size: .75rem; color: #94a3b8; }

    /* Cards */
    .sd-card { background:#fff; border-radius:.75rem; border:1px solid rgba(0,0,0,.07); box-shadow:0 2px 12px rgba(0,0,0,.05); overflow:hidden; height: 100%; display: flex; flex-direction: column; }
    .sd-card-header { padding:.85rem 1.25rem; font-size:.9rem; font-weight:700; color:#1e293b; border-bottom:1px solid #f1f5f9; display:flex; align-items:center; justify-content:space-between; }
    .sd-card-body { padding:1.25rem; flex:1; }

    .sd-view-all { font-size:.8rem; color:#3b82f6; font-weight:600; text-decoration:none; }
    .sd-view-all:hover { text-decoration: underline; }

    table thead th { text-transform:uppercase; font-size:.7rem; letter-spacing:.06em; color:#94a3b8; font-weight:700; padding:.65rem 1rem; }
    table tbody td { padding:.65rem 1rem; }

    /* Top Customers */
    .sd-top-row { display:flex; align-items:center; gap:.65rem; margin-bottom:.2rem; }
    .sd-rank { display:inline-flex; align-items:center; justify-content:center; width:22px; height:22px; border-radius:50%; background:hsl(220,60%,94%); color:hsl(220,60%,45%); font-size:.7rem; font-weight:800; flex-shrink:0; }
    .sd-cname { flex:1; font-size:.88rem; font-weight:600; color:#374151; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
    .sd-camt  { font-size:.82rem; font-weight:700; color:#1e293b; font-variant-numeric:tabular-nums; white-space:nowrap; }
    .sd-bar-wrap { height:4px; background:#f1f5f9; border-radius:99px; margin-bottom:.75rem; }
    .sd-bar { height:100%; background:linear-gradient(90deg,hsl(220,70%,55%),hsl(220,60%,70%)); border-radius:99px; transition:width .4s ease; }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const labels  = @json($monthlyRevenue->pluck('label'));
    const amounts = @json($monthlyRevenue->pluck('amount'));

    const ctx = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels,
            datasets: [{
                label: 'Revenue (Rp)',
                data: amounts,
                backgroundColor: 'hsla(220,70%,55%,.18)',
                borderColor: 'hsl(220,70%,55%)',
                borderWidth: 2,
                borderRadius: 6,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: ctx => ' Rp ' + ctx.parsed.y.toLocaleString('id-ID')
                    }
                }
            },
            scales: {
                x: { grid: { display: false }, ticks: { font: { size: 11 } } },
                y: {
                    grid: { color: 'rgba(0,0,0,.05)' },
                    ticks: {
                        font: { size: 11 },
                        callback: v => 'Rp ' + (v >= 1e6 ? (v/1e6).toFixed(1)+'jt' : v.toLocaleString('id-ID'))
                    }
                }
            }
        }
    });
});
</script>
@endpush
