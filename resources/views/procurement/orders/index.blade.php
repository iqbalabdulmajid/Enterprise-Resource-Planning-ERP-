@extends('layouts.app')

@section('content')
    <div class="card po-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Purchase Orders</h2>
                <p class="text-muted mb-0">Kelola dokumen pesanan pembelian resmi kepada supplier.</p>
            </div>
            <a class="btn btn-primary btn-add-po" href="{{ route('procurement.orders.create') }}">
                <i class="ti ti-plus me-1"></i>Tambah Purchase Order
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
                    <th>Supplier</th>
                    <th>Tanggal</th>
                    <th class="text-end">Total</th>
                    <th>Status</th>
                    <th style="width: 250px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orders as $order)
                    <tr>
                        <td class="fw-semibold">{{ $order->number }}</td>
                        <td>{{ $order->supplier->name }}</td>
                        <td>{{ $order->date->format('d/m/Y') }}</td>
                        <td class="text-end fw-semibold">Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}</td>
                        <td>
                            @php
                                $statusClass = match($order->status) {
                                    'draft' => 'bg-light-secondary text-secondary',
                                    'approved' => 'bg-light-info text-info',
                                    'completed' => 'bg-light-success text-success',
                                    'cancelled' => 'bg-light-danger text-danger',
                                    default => 'bg-light-secondary text-secondary'
                                };
                            @endphp
                            <span class="badge rounded-pill px-3 py-2 fw-semibold {{ $statusClass }}">
                                {{ strtoupper($order->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-2 flex-wrap">
                                <a class="btn btn-sm btn-action btn-outline-info"
                                    href="{{ route('procurement.orders.show', $order) }}">Show</a>
                                @if ($order->status === 'draft' || $order->status === 'approved')
                                    <a class="btn btn-sm btn-action btn-outline-primary"
                                        href="{{ route('procurement.orders.edit', $order) }}">Edit</a>
                                    <form action="{{ route('procurement.orders.convert-receipt', $order) }}" method="POST"
                                        style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-action btn-outline-warning" title="Penerimaan Barang">Receipt</button>
                                    </form>
                                    <form action="{{ route('procurement.orders.convert-bill', $order) }}" method="POST"
                                        style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-action btn-outline-success" title="Tagihan Vendor">Bill</button>
                                    </form>
                                @endif
                                <form action="{{ route('procurement.orders.destroy', $order) }}" method="POST"
                                    data-confirm-delete="true" data-confirm-title="Hapus PO?"
                                    data-confirm-text="Pesanan PO {{ $order->number }} akan dihapus secara permanen."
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
        .po-card .btn-add-po {
            border-radius: .65rem;
            font-weight: 600;
            padding: .58rem .95rem;
            box-shadow: 0 8px 18px rgba(37, 99, 235, .22);
        }

        .po-card .btn-action {
            border-radius: .55rem;
            min-width: 60px;
            font-weight: 600;
        }

        .po-card .badge {
            letter-spacing: .02em;
            font-size: .72rem;
        }

        @media (max-width: 768px) {
            .po-card .btn-add-po {
                width: 100%;
                justify-content: center;
                display: inline-flex;
                align-items: center;
            }
        }
    </style>
@endpush
