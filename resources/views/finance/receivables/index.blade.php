@extends('layouts.app')

@section('content')
    <div class="card receivables-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Piutang Usaha (Receivables)</h2>
                <p class="text-muted mb-0">Kelola penagihan pembayaran dari customer atas faktur penjualan yang masih outstanding.</p>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <table class="table table-hover align-middle mb-0" data-datatable>
            <thead>
                <tr>
                    <th style="width: 150px;">Nomor Invoice</th>
                    <th>Customer</th>
                    <th style="width: 120px;">Tanggal</th>
                    <th style="width: 120px;">Jatuh Tempo</th>
                    <th class="text-end" style="width: 160px;">Total Tagihan</th>
                    <th class="text-end" style="width: 160px;">Sisa Tagihan</th>
                    <th class="text-center" style="width: 120px;">Status</th>
                    <th class="text-center" style="width: 180px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($invoices as $invoice)
                    <tr>
                        <td>
                            <span class="fw-bold text-dark">{{ $invoice->number }}</span>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $invoice->customer->name }}</div>
                            <span class="text-muted small">{{ $invoice->customer->code }}</span>
                        </td>
                        <td>{{ $invoice->date->format('d/m/Y') }}</td>
                        <td>
                            @php
                                $isOverdue = $invoice->due_date->isPast() && $invoice->status !== 'paid';
                            @endphp
                            <span class="{{ $isOverdue ? 'text-danger fw-semibold' : 'text-muted' }}">
                                {{ $invoice->due_date->format('d/m/Y') }}
                            </span>
                        </td>
                        <td class="text-end font-monospace fw-semibold text-dark">
                            Rp {{ number_format($invoice->total_amount, 0, ',', '.') }}
                        </td>
                        <td class="text-end font-monospace fw-bold text-primary">
                            Rp {{ number_format($invoice->remaining_amount, 0, ',', '.') }}
                        </td>
                        <td class="text-center">
                            @if ($invoice->status === 'paid')
                                <span class="badge bg-light-success text-success rounded-pill px-2.5 py-1 fw-bold fs-7">LUNAS</span>
                            @elseif ($invoice->status === 'partial')
                                <span class="badge bg-light-warning text-warning rounded-pill px-2.5 py-1 fw-bold fs-7">SEBAGIAN</span>
                            @else
                                <span class="badge bg-light-danger text-danger rounded-pill px-2.5 py-1 fw-bold fs-7">BELUM BAYAR</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if ($invoice->remaining_amount > 0.01)
                                <a href="{{ route('finance.receivables.create', $invoice) }}" class="btn btn-sm btn-action btn-primary px-3">
                                    <i class="ti ti-cash me-1"></i>Bayar
                                </a>
                            @else
                                <span class="text-muted small fw-semibold">Lunas</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection

@push('styles')
    <style>
        .receivables-card .btn-action {
            border-radius: .55rem;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(37, 99, 235, .15);
        }
        .receivables-card th {
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            color: #64748b;
            font-weight: 700;
        }
    </style>
@endpush
