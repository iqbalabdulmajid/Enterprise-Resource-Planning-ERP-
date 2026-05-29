@extends('layouts.app')

@section('content')
    <div class="card invoice-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Invoices</h2>
                <p class="text-muted mb-0">Kelola tagihan / faktur penjualan untuk pelanggan.</p>
            </div>
            <a class="btn btn-primary btn-add-invoice" href="{{ route('sales.invoices.create') }}">
                <i class="ti ti-plus me-1"></i>Tambah Invoice
            </a>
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
                    <th>Nomor</th>
                    <th>Customer</th>
                    <th>Tanggal</th>
                    <th>Jatuh Tempo</th>
                    <th class="text-end">Total</th>
                    <th>Status</th>
                    <th style="width: 180px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($invoices as $invoice)
                    <tr>
                        <td class="fw-semibold">{{ $invoice->number }}</td>
                        <td>{{ $invoice->customer->name }}</td>
                        <td>{{ $invoice->date->format('d/m/Y') }}</td>
                        <td>{{ $invoice->due_date ? $invoice->due_date->format('d/m/Y') : '-' }}</td>
                        <td class="text-end fw-semibold">Rp {{ number_format((float) $invoice->total_amount, 0, ',', '.') }}</td>
                        <td>
                            @php
                                $statusClass = match($invoice->status) {
                                    'draft' => 'bg-light-secondary text-secondary',
                                    'unpaid' => 'bg-light-danger text-danger',
                                    'partial' => 'bg-light-warning text-warning',
                                    'paid' => 'bg-light-success text-success',
                                    'void' => 'bg-light-secondary text-decoration-line-through text-muted',
                                    default => 'bg-light-secondary text-secondary'
                                };
                            @endphp
                            <span class="badge rounded-pill px-3 py-2 fw-semibold {{ $statusClass }}">
                                {{ strtoupper($invoice->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a class="btn btn-sm btn-action btn-outline-info"
                                    href="{{ route('sales.invoices.show', $invoice) }}">Show</a>
                                @if ($invoice->status === 'draft' || $invoice->status === 'unpaid')
                                    <a class="btn btn-sm btn-action btn-outline-primary"
                                        href="{{ route('sales.invoices.edit', $invoice) }}">Edit</a>
                                @endif
                                <form action="{{ route('sales.invoices.destroy', $invoice) }}" method="POST"
                                    data-confirm-delete="true" data-confirm-title="Hapus invoice?"
                                    data-confirm-text="Invoice {{ $invoice->number }} akan dihapus secara permanen."
                                    data-confirm-button="Ya, hapus">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-action btn-outline-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection

@push('styles')
    <style>
        .invoice-card .btn-add-invoice {
            border-radius: .65rem;
            font-weight: 600;
            padding: .58rem .95rem;
            box-shadow: 0 8px 18px rgba(37, 99, 235, .22);
        }

        .invoice-card .btn-action {
            border-radius: .55rem;
            min-width: 60px;
            font-weight: 600;
        }

        .invoice-card .badge {
            letter-spacing: .02em;
            font-size: .72rem;
        }

        @media (max-width: 768px) {
            .invoice-card .btn-add-invoice {
                width: 100%;
                justify-content: center;
                display: inline-flex;
                align-items: center;
            }
        }
    </style>
@endpush
