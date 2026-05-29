@extends('layouts.app')

@section('content')
    <div class="card gr-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Goods Receipts</h2>
                <p class="text-muted mb-0">Kelola penerimaan fisik barang pesanan dari supplier di gudang.</p>
            </div>
            <a class="btn btn-primary btn-add-gr" href="{{ route('procurement.receipts.create') }}">
                <i class="ti ti-plus me-1"></i>Tambah Goods Receipt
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
                    <th>Ref. PO</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th style="width: 180px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($receipts as $receipt)
                    <tr>
                        <td class="fw-semibold">{{ $receipt->number }}</td>
                        <td>
                            @if ($receipt->purchase_order_id)
                                <a href="{{ route('procurement.orders.show', $receipt->purchase_order_id) }}" class="text-decoration-none fw-semibold">
                                    {{ $receipt->purchaseOrder->number ?? 'Lihat PO' }}
                                </a>
                            @else
                                -
                            @endif
                        </td>
                        <td>{{ $receipt->date->format('d/m/Y') }}</td>
                        <td>
                            @php
                                $statusClass = match($receipt->status) {
                                    'draft' => 'bg-light-secondary text-secondary',
                                    'completed' => 'bg-light-success text-success',
                                    'cancelled' => 'bg-light-danger text-danger',
                                    default => 'bg-light-secondary text-secondary'
                                };
                            @endphp
                            <span class="badge rounded-pill px-3 py-2 fw-semibold {{ $statusClass }}">
                                {{ strtoupper($receipt->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a class="btn btn-sm btn-action btn-outline-info"
                                    href="{{ route('procurement.receipts.show', $receipt) }}">Show</a>
                                @if ($receipt->status === 'draft')
                                    <a class="btn btn-sm btn-action btn-outline-primary"
                                        href="{{ route('procurement.receipts.edit', $receipt) }}">Edit</a>
                                @endif
                                <form action="{{ route('procurement.receipts.destroy', $receipt) }}" method="POST"
                                    data-confirm-delete="true" data-confirm-title="Hapus Receipt?"
                                    data-confirm-text="Penerimaan {{ $receipt->number }} akan dihapus secara permanen."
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
        .gr-card .btn-add-gr {
            border-radius: .65rem;
            font-weight: 600;
            padding: .58rem .95rem;
            box-shadow: 0 8px 18px rgba(37, 99, 235, .22);
        }

        .gr-card .btn-action {
            border-radius: .55rem;
            min-width: 60px;
            font-weight: 600;
        }

        .gr-card .badge {
            letter-spacing: .02em;
            font-size: .72rem;
        }

        @media (max-width: 768px) {
            .gr-card .btn-add-gr {
                width: 100%;
                justify-content: center;
                display: inline-flex;
                align-items: center;
            }
        }
    </style>
@endpush
