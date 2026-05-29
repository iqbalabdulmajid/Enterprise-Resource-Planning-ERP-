@extends('layouts.app')

@section('content')
    <div class="card transfer-show-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Detail Transfer Stok</h2>
                <p class="text-muted mb-0">Dokumen transfer barang fisik: {{ $transfer->number }}</p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                @if ($transfer->status === 'draft')
                    <form action="{{ route('inventory.transfers.complete', $transfer) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-success btn-complete text-white">
                            <i class="ti ti-check me-1"></i>Selesaikan Transfer
                        </button>
                    </form>
                    <a href="{{ route('inventory.transfers.edit', $transfer) }}" class="btn btn-primary btn-edit">
                        <i class="ti ti-edit me-1"></i>Edit
                    </a>
                @endif
                <a href="{{ route('inventory.transfers.index') }}" class="btn btn-light btn-back">Kembali</a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="detail-item">
                    <span class="detail-label">Nomor Dokumen</span>
                    <div class="detail-value text-primary">{{ $transfer->number }}</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="detail-item">
                    <span class="detail-label">Gudang Asal</span>
                    <div class="detail-value">{{ $transfer->sourceWarehouse->name }}</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="detail-item">
                    <span class="detail-label">Gudang Tujuan</span>
                    <div class="detail-value">{{ $transfer->destinationWarehouse->name }}</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="detail-item">
                    <span class="detail-label">Tanggal</span>
                    <div class="detail-value">{{ $transfer->date->format('d F Y') }}</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="detail-item">
                    <span class="detail-label">Status</span>
                    <div>
                        @php
                            $statusClass = match($transfer->status) {
                                'draft' => 'bg-light-secondary text-secondary',
                                'completed' => 'bg-light-success text-success',
                                'cancelled' => 'bg-light-danger text-danger',
                                default => 'bg-light-secondary text-secondary'
                            };
                        @endphp
                        <span class="badge {{ $statusClass }} rounded-pill px-2.5 py-1.5 fw-semibold text-uppercase">
                            {{ $transfer->status }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <div class="detail-item">
                    <span class="detail-label">Deskripsi / Keterangan</span>
                    <div class="detail-value text-muted">{{ $transfer->description ?? 'Tidak ada keterangan.' }}</div>
                </div>
            </div>
        </div>

        <div class="border-top pt-4">
            <h4 class="mb-3 fw-semibold">Item Barang Transfer</h4>
            <div class="table-responsive">
                <table class="table table-striped table-bordered align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th>Produk</th>
                            <th style="width: 180px;" class="text-end">Kuantitas (Qty)</th>
                            <th style="width: 120px;">Satuan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transfer->items as $item)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $item->product->name }}</div>
                                    <small class="text-muted">{{ $item->product->code }}</small>
                                </td>
                                <td class="text-end fw-bold">{{ number_format((float) $item->qty, 2, ',', '.') }}</td>
                                <td>{{ $item->product->unit }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .transfer-show-card .detail-item {
            border: 1px solid #e5eaf2;
            background: #fbfdff;
            border-radius: .8rem;
            padding: .85rem .95rem;
            height: 100%;
        }
        .transfer-show-card .detail-label {
            display: block;
            font-size: .72rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: #64748b;
            font-weight: 700;
            margin-bottom: .3rem;
        }
        .transfer-show-card .detail-value {
            color: #0f172a;
            font-size: .96rem;
            font-weight: 600;
        }
        .transfer-show-card .btn-back,
        .transfer-show-card .btn-edit,
        .transfer-show-card .btn-complete {
            border-radius: .65rem;
            font-weight: 600;
            padding: .55rem .95rem;
        }
    </style>
@endpush
