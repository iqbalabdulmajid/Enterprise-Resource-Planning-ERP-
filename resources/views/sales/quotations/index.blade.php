@extends('layouts.app')

@section('content')
    <div class="card quotation-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Sales Quotations</h2>
                <p class="text-muted mb-0">Kelola penawaran harga penjualan kepada pelanggan.</p>
            </div>
            <a class="btn btn-primary btn-add-quotation" href="{{ route('sales.quotations.create') }}">
                <i class="ti ti-plus me-1"></i>Tambah Penawaran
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
                    <th>Masa Berlaku</th>
                    <th class="text-end">Total</th>
                    <th>Status</th>
                    <th style="width: 220px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($quotations as $quotation)
                    <tr>
                        <td class="fw-semibold">{{ $quotation->number }}</td>
                        <td>{{ $quotation->customer->name }}</td>
                        <td>{{ $quotation->date->format('d/m/Y') }}</td>
                        <td>{{ $quotation->expiry_date ? $quotation->expiry_date->format('d/m/Y') : '-' }}</td>
                        <td class="text-end fw-semibold">Rp {{ number_format((float) $quotation->total_amount, 0, ',', '.') }}</td>
                        <td>
                            @php
                                $statusClass = match($quotation->status) {
                                    'draft' => 'bg-light-secondary text-secondary',
                                    'sent' => 'bg-light-info text-info',
                                    'accepted' => 'bg-light-success text-success',
                                    'rejected', 'expired' => 'bg-light-danger text-danger',
                                    default => 'bg-light-secondary text-secondary'
                                };
                            @endphp
                            <span class="badge rounded-pill px-3 py-2 fw-semibold {{ $statusClass }}">
                                {{ strtoupper($quotation->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a class="btn btn-sm btn-action btn-outline-info"
                                    href="{{ route('sales.quotations.show', $quotation) }}">Show</a>
                                @if ($quotation->status === 'draft' || $quotation->status === 'sent')
                                    <a class="btn btn-sm btn-action btn-outline-primary"
                                        href="{{ route('sales.quotations.edit', $quotation) }}">Edit</a>
                                    <form action="{{ route('sales.quotations.convert', $quotation) }}" method="POST"
                                        style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-action btn-outline-success">Convert</button>
                                    </form>
                                @endif
                                <form action="{{ route('sales.quotations.destroy', $quotation) }}" method="POST"
                                    data-confirm-delete="true" data-confirm-title="Hapus penawaran?"
                                    data-confirm-text="Dokumen penawaran {{ $quotation->number }} akan dihapus permanen."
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
        .quotation-card .btn-add-quotation {
            border-radius: .65rem;
            font-weight: 600;
            padding: .58rem .95rem;
            box-shadow: 0 8px 18px rgba(37, 99, 235, .22);
        }

        .quotation-card .btn-action {
            border-radius: .55rem;
            min-width: 60px;
            font-weight: 600;
        }

        .quotation-card .badge {
            letter-spacing: .02em;
            font-size: .72rem;
        }

        @media (max-width: 768px) {
            .quotation-card .btn-add-quotation {
                width: 100%;
                justify-content: center;
                display: inline-flex;
                align-items: center;
            }
        }
    </style>
@endpush
