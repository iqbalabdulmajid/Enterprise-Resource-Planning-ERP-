@extends('layouts.app')

@section('content')
    <div class="card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-1">
                        <li class="breadcrumb-item"><a href="{{ route('procurement.returns.index') }}">Retur Pembelian</a></li>
                        <li class="breadcrumb-item active">{{ $return->number }}</li>
                    </ol>
                </nav>
                <h2 class="mb-1 fw-semibold">{{ $return->number }}</h2>
                <span class="text-muted">{{ $return->date->format('d F Y') }}</span>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                @if ($return->status !== 'completed')
                    <form action="{{ route('procurement.returns.complete', $return) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success fw-semibold">
                            <i class="ti ti-check me-1"></i>Selesaikan & Kurangi Stok
                        </button>
                    </form>
                    <form action="{{ route('procurement.returns.destroy', $return) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-light-danger fw-semibold" data-confirm-delete="true">
                            <i class="ti ti-trash me-1"></i>Hapus
                        </button>
                    </form>
                @endif
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="return-status-banner mb-4
            @if ($return->status === 'completed') rtn-completed
            @elseif ($return->status === 'confirmed') rtn-confirmed
            @else rtn-draft @endif">
            <i class="ti ti-arrow-forward-up me-2"></i>Status: <strong>
                @if ($return->status === 'completed') SELESAI (Stok Sudah Dikurangi)
                @elseif ($return->status === 'confirmed') DIKONFIRMASI
                @else DRAFT @endif
            </strong>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-md-3">
                <div class="info-tile">
                    <span class="info-label">Supplier</span>
                    <span class="info-val fw-semibold">{{ $return->supplier->name }}</span>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="info-tile">
                    <span class="info-label">Gudang</span>
                    <span class="info-val">{{ $return->warehouse->name }}</span>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="info-tile">
                    <span class="info-label">Ref. PO</span>
                    <span class="info-val">{{ $return->purchaseOrder?->number ?? '-' }}</span>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="info-tile">
                    <span class="info-label">Alasan</span>
                    <span class="info-val">{{ $return->reason ?: '-' }}</span>
                </div>
            </div>
        </div>

        <h5 class="fw-semibold mb-3">Daftar Barang Diretur</h5>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Produk</th>
                        <th class="text-end">Qty</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($return->items as $i => $item)
                        <tr>
                            <td class="text-muted">{{ $i + 1 }}</td>
                            <td>
                                <div class="fw-semibold">{{ $item->product->name }}</div>
                                <span class="text-muted small">{{ $item->product->code ?? '' }}</span>
                            </td>
                            <td class="text-end font-monospace fw-semibold">
                                {{ number_format($item->qty, 2, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('styles')
<style>
    .return-status-banner { padding: .75rem 1.25rem; border-radius: .55rem; font-size: .95rem; border-left: 4px solid; }
    .rtn-completed { background: #f0fdf4; border-color: #22c55e; color: #15803d; }
    .rtn-confirmed { background: #eff6ff; border-color: #3b82f6; color: #1d4ed8; }
    .rtn-draft     { background: #fffbeb; border-color: #f59e0b; color: #92400e; }
    .info-tile { background: var(--bs-body-bg, #f8fafc); border: 1px solid rgba(0,0,0,.06); border-radius: .55rem; padding: .75rem 1rem; display: flex; flex-direction: column; gap: .2rem; }
    .info-label { font-size: .75rem; text-transform: uppercase; letter-spacing: .05em; color: #64748b; font-weight: 700; }
    .info-val   { font-size: .9rem; color: #1e293b; }
</style>
@endpush
