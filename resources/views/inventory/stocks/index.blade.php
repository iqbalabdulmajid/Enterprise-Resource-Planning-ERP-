@extends('layouts.app')

@section('content')
    <div class="card stock-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Saldo Stok (Stock Balance)</h2>
                <p class="text-muted mb-0">Lihat kuantitas stok produk real-time di seluruh gudang aktif.</p>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-hover align-middle mb-0" data-datatable>
            <thead>
                <tr>
                    <th>Gudang</th>
                    <th>Kode Produk</th>
                    <th>Nama Produk</th>
                    <th class="text-end">Kuantitas Stok</th>
                    <th>Satuan</th>
                    <th style="width: 150px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($stocks as $stock)
                    <tr>
                        <td class="fw-semibold">
                            <span class="badge bg-light-info text-info rounded-pill px-2.5 py-1.5">{{ $stock->warehouse->code }}</span>
                            <span class="ms-1">{{ $stock->warehouse->name }}</span>
                        </td>
                        <td class="fw-semibold">{{ $stock->product->code }}</td>
                        <td>{{ $stock->product->name }}</td>
                        <td class="text-end fw-bold text-dark">{{ number_format((float) $stock->qty, 2, ',', '.') }}</td>
                        <td>
                            <span class="badge bg-light text-dark">{{ $stock->product->unit }}</span>
                        </td>
                        <td>
                            <a class="btn btn-sm btn-outline-primary btn-action" href="{{ route('inventory.stocks.ledger', ['warehouse' => $stock->warehouse_id, 'product' => $stock->product_id]) }}">
                                <i class="ti ti-history me-1"></i>Ledger
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection

@push('styles')
    <style>
        .stock-card .btn-action {
            border-radius: .55rem;
            font-weight: 600;
        }
        .stock-card .badge {
            letter-spacing: .02em;
            font-size: .72rem;
        }
    </style>
@endpush
