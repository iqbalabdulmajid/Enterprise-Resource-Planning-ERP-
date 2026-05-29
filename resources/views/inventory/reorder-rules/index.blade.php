@extends('layouts.app')

@section('content')
    <div class="card rule-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Aturan Pemesanan Ulang (Reorder Rules)</h2>
                <p class="text-muted mb-0">Tentukan batas minimum dan maksimum stok per produk di setiap gudang.</p>
            </div>
            <a class="btn btn-primary btn-add-rule" href="{{ route('inventory.reorder-rules.create') }}">
                <i class="ti ti-plus me-1"></i>Tambah Aturan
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
                    <th>Gudang</th>
                    <th>Produk</th>
                    <th class="text-end">Min Qty</th>
                    <th class="text-end">Max Qty</th>
                    <th class="text-end">Stok Aktual</th>
                    <th class="text-end">Saran Order</th>
                    <th>Status</th>
                    <th style="width: 180px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rules as $rule)
                    <tr>
                        <td>
                            <span class="badge bg-light-info text-info rounded-pill px-2.5 py-1.5 fw-semibold">{{ $rule->warehouse->code }}</span>
                            <span class="ms-1">{{ $rule->warehouse->name }}</span>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $rule->product->name }}</div>
                            <small class="text-muted">{{ $rule->product->code }}</small>
                        </td>
                        <td class="text-end">{{ number_format((float) $rule->min_qty, 2, ',', '.') }}</td>
                        <td class="text-end">{{ number_format((float) $rule->max_qty, 2, ',', '.') }}</td>
                        <td class="text-end fw-bold">{{ number_format((float) $rule->status_info['stock_qty'], 2, ',', '.') }}</td>
                        <td class="text-end fw-bold text-primary">
                            @if ($rule->status_info['suggested_qty'] > 0)
                                {{ number_format((float) $rule->status_info['suggested_qty'], 2, ',', '.') }}
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            @if ($rule->status_info['is_understocked'])
                                <span class="badge bg-light-danger text-danger rounded-pill px-2.5 py-1.5 fw-bold">BUTUH REORDER</span>
                            @else
                                <span class="badge bg-light-success text-success rounded-pill px-2.5 py-1.5 fw-bold">STOK AMAN</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-1 flex-wrap">
                                <a href="{{ route('inventory.reorder-rules.show', $rule) }}" class="btn btn-sm btn-action btn-outline-info">Detail</a>
                                <a href="{{ route('inventory.reorder-rules.edit', $rule) }}" class="btn btn-sm btn-action btn-outline-primary">Edit</a>
                                <form action="{{ route('inventory.reorder-rules.destroy', $rule) }}" method="POST"
                                    data-confirm-delete="true" data-confirm-title="Hapus aturan?"
                                    data-confirm-text="Aturan pemesanan ulang untuk {{ $rule->product->name }} akan dihapus secara permanen."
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
        .rule-card .btn-add-rule {
            border-radius: .65rem;
            font-weight: 600;
            padding: .58rem .95rem;
            box-shadow: 0 8px 18px rgba(37, 99, 235, .22);
        }
        .rule-card .btn-action {
            border-radius: .55rem;
            min-width: 58px;
            font-weight: 600;
        }
        .rule-card .badge {
            letter-spacing: .02em;
            font-size: .72rem;
        }
    </style>
@endpush
