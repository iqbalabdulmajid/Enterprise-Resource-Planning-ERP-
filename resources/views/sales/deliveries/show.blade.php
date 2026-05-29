@extends('layouts.app')

@section('content')
    <div class="card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-1">
                        <li class="breadcrumb-item"><a href="{{ route('sales.deliveries.index') }}">Surat Jalan</a></li>
                        <li class="breadcrumb-item active">{{ $delivery->number }}</li>
                    </ol>
                </nav>
                <h2 class="mb-1 fw-semibold">{{ $delivery->number }}</h2>
                <span class="text-muted">{{ $delivery->date->format('d F Y') }}</span>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('sales.deliveries.print', $delivery) }}" target="_blank" class="btn btn-outline-dark fw-semibold">
                    <i class="ti ti-printer me-1"></i>Cetak Surat Jalan
                </a>
                @if ($delivery->status === 'draft' || $delivery->status === 'shipped')
                    <form action="{{ route('sales.deliveries.complete', $delivery) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success fw-semibold">
                            <i class="ti ti-check me-1"></i>Selesaikan & Kurangi Stok
                        </button>
                    </form>
                    <form action="{{ route('sales.deliveries.destroy', $delivery) }}" method="POST">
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

        {{-- Status Banner --}}
        <div class="do-status-banner mb-4
            @if ($delivery->status === 'completed') do-status-completed
            @elseif ($delivery->status === 'shipped') do-status-shipped
            @elseif ($delivery->status === 'cancelled') do-status-cancelled
            @else do-status-draft @endif">
            <i class="ti ti-truck-delivery me-2"></i>
            Status:
            <strong>
                @if ($delivery->status === 'completed') SELESAI
                @elseif ($delivery->status === 'shipped') DIKIRIM
                @elseif ($delivery->status === 'cancelled') DIBATALKAN
                @else DRAFT @endif
            </strong>
        </div>

        {{-- Info Grid --}}
        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-md-3">
                <div class="info-tile">
                    <span class="info-label">Customer</span>
                    <span class="info-val fw-semibold">{{ $delivery->customer->name }}</span>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="info-tile">
                    <span class="info-label">Gudang</span>
                    <span class="info-val">{{ $delivery->warehouse->name }}</span>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="info-tile">
                    <span class="info-label">Referensi SO</span>
                    <span class="info-val">{{ $delivery->salesOrder?->number ?? '-' }}</span>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="info-tile">
                    <span class="info-label">Catatan</span>
                    <span class="info-val">{{ $delivery->notes ?: '-' }}</span>
                </div>
            </div>
        </div>

        {{-- Items Table --}}
        <h5 class="fw-semibold mb-3">Daftar Barang</h5>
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
                    @foreach ($delivery->items as $i => $item)
                        <tr>
                            <td class="text-muted">{{ $i + 1 }}</td>
                            <td>
                                <div class="fw-semibold">{{ $item->product->name }}</div>
                                <span class="text-muted small">{{ $item->product->code ?? '' }}</span>
                            </td>
                            <td class="text-end font-monospace fw-semibold">
                                {{ number_format($item->qty, 2, ',', '.') }} {{ $item->product->unit ?? '' }}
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
    .do-status-banner {
        padding: .75rem 1.25rem;
        border-radius: .55rem;
        font-size: .95rem;
        border-left: 4px solid;
    }
    .do-status-completed { background: #f0fdf4; border-color: #22c55e; color: #15803d; }
    .do-status-shipped   { background: #eff6ff; border-color: #3b82f6; color: #1d4ed8; }
    .do-status-cancelled { background: #fef2f2; border-color: #ef4444; color: #b91c1c; }
    .do-status-draft     { background: #fffbeb; border-color: #f59e0b; color: #92400e; }

    .info-tile {
        background: var(--bs-body-bg, #f8fafc);
        border: 1px solid rgba(0,0,0,.06);
        border-radius: .55rem;
        padding: .75rem 1rem;
        display: flex;
        flex-direction: column;
        gap: .2rem;
    }
    .info-label { font-size: .75rem; text-transform: uppercase; letter-spacing: .05em; color: #64748b; font-weight: 700; }
    .info-val   { font-size: .9rem; color: #1e293b; }
</style>
@endpush
