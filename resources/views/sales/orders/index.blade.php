@extends('layouts.app')

@section('content')
    <div class="card order-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Sales Orders</h2>
                <p class="text-muted mb-0">Kelola dokumen pesanan penjualan resmi dari pelanggan.</p>
            </div>
            <a class="btn btn-primary btn-add-order" href="{{ route('sales.orders.create') }}">
                <i class="ti ti-plus me-1"></i>Tambah Sales Order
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
                    <th class="text-end">Total</th>
                    <th>Status</th>
                    <th style="width: 220px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orders as $order)
                    <tr>
                        <td class="fw-semibold">{{ $order->number }}</td>
                        <td>{{ $order->customer->name }}</td>
                        <td>{{ $order->date->format('d/m/Y') }}</td>
                        <td class="text-end fw-semibold">Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}</td>
                        <td>
                            @php
                                $statusClass = match($order->status) {
                                    'draft' => 'bg-light-secondary text-secondary',
                                    'approved' => 'bg-light-success text-success',
                                    'completed' => 'bg-light-info text-info',
                                    'cancelled' => 'bg-light-danger text-danger',
                                    default => 'bg-light-secondary text-secondary'
                                };
                            @endphp
                            <span class="badge rounded-pill px-3 py-2 fw-semibold {{ $statusClass }}">
                                {{ strtoupper($order->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a class="btn btn-sm btn-action btn-outline-info"
                                    href="{{ route('sales.orders.show', $order) }}">Show</a>
                                @if ($order->status === 'draft' || $order->status === 'approved')
                                    <a class="btn btn-sm btn-action btn-outline-primary"
                                        href="{{ route('sales.orders.edit', $order) }}">Edit</a>
                                    <form action="{{ route('sales.orders.convert', $order) }}" method="POST"
                                        style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-action btn-outline-success">Bill / Invoice</button>
                                    </form>
                                @endif
                                <form action="{{ route('sales.orders.destroy', $order) }}" method="POST"
                                    data-confirm-delete="true" data-confirm-title="Hapus order?"
                                    data-confirm-text="Pesanan {{ $order->number }} akan dihapus secara permanen."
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
        .order-card .btn-add-order {
            border-radius: .65rem;
            font-weight: 600;
            padding: .58rem .95rem;
            box-shadow: 0 8px 18px rgba(37, 99, 235, .22);
        }

        .order-card .btn-action {
            border-radius: .55rem;
            min-width: 60px;
            font-weight: 600;
        }

        .order-card .badge {
            letter-spacing: .02em;
            font-size: .72rem;
        }

        @media (max-width: 768px) {
            .order-card .btn-add-order {
                width: 100%;
                justify-content: center;
                display: inline-flex;
                align-items: center;
            }
        }
    </style>
@endpush
