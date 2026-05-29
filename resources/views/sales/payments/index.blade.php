@extends('layouts.app')

@section('content')
    <div class="card payments-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-start mb-3 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Riwayat Pembayaran Penjualan</h2>
                <p class="text-muted mb-0">Semua pembayaran yang telah diterima dari customer atas invoice penjualan.</p>
            </div>
            <div class="payments-total-badge">
                <span class="badge-label">Total Diterima</span>
                <span class="badge-amount">Rp {{ number_format($totalReceived, 0, ',', '.') }}</span>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" data-datatable>
                <thead>
                    <tr>
                        <th style="width: 130px;">Tanggal</th>
                        <th style="width: 190px;">Invoice</th>
                        <th>Customer</th>
                        <th>Akun Pembayaran</th>
                        <th>Keterangan</th>
                        <th class="text-end" style="width: 180px;">Jumlah Diterima</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payments as $payment)
                        <tr>
                            <td class="text-muted small">
                                {{ \Carbon\Carbon::parse($payment->date)->format('d/m/Y') }}
                            </td>
                            <td>
                                <a href="{{ route('sales.invoices.show', $payment->invoice_id) }}"
                                    class="fw-semibold text-primary text-decoration-none">
                                    {{ $payment->invoice_number }}
                                </a>
                            </td>
                            <td>
                                <span class="fw-semibold text-dark">{{ $payment->customer_name }}</span>
                            </td>
                            <td>
                                <span class="badge bg-light-info text-info rounded-pill px-2 py-1">
                                    {{ $payment->payment_account ?? '—' }}
                                </span>
                            </td>
                            <td class="text-muted small">{{ $payment->description ?: '—' }}</td>
                            <td class="text-end font-monospace fw-bold text-success">
                                Rp {{ number_format($payment->amount, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="ti ti-cash-off fs-2 d-block mb-2 opacity-40"></i>
                                Belum ada pembayaran yang tercatat.
                                <br>
                                <small>Pembayaran dicatat melalui menu <a href="{{ route('finance.receivables.index') }}">Piutang Usaha</a> di modul Finance.</small>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if ($payments->isNotEmpty())
                    <tfoot>
                        <tr class="payments-footer">
                            <td colspan="5" class="fw-bold text-end">Grand Total Diterima</td>
                            <td class="text-end font-monospace fw-bold text-success">
                                Rp {{ number_format($totalReceived, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>

        <div class="mt-3 d-flex gap-2">
            <a href="{{ route('finance.receivables.index') }}" class="btn btn-light-primary fw-semibold">
                <i class="ti ti-wallet me-1"></i>Catat Pembayaran Baru (Finance)
            </a>
        </div>
    </div>
@endsection

@push('styles')
<style>
    .payments-card thead th {
        text-transform: uppercase;
        font-size: .72rem;
        letter-spacing: .05em;
        color: #64748b;
        font-weight: 700;
    }

    .payments-total-badge {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        background: linear-gradient(135deg, hsl(142,60%,96%), hsl(142,60%,92%));
        border: 1px solid hsl(142,40%,80%);
        border-radius: .65rem;
        padding: .65rem 1.1rem;
    }
    .badge-label {
        font-size: .7rem;
        text-transform: uppercase;
        letter-spacing: .07em;
        color: hsl(142,40%,40%);
        font-weight: 700;
    }
    .badge-amount {
        font-size: 1.2rem;
        font-weight: 800;
        color: hsl(142,50%,30%);
        font-variant-numeric: tabular-nums;
    }

    .payments-footer td {
        background: #f8fafc;
        border-top: 2px solid #e2e8f0;
        padding: .75rem 1rem;
    }
</style>
@endpush
