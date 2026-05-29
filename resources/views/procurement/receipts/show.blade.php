@extends('layouts.app')

@section('content')
    <div class="card gr-show-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Detail Goods Receipt</h2>
                <p class="text-muted mb-0">Dokumen penerimaan fisik barang: {{ $receipt->number }}</p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('procurement.receipts.print', $receipt) }}" target="_blank" class="btn btn-outline-dark btn-print">
                    <i class="ti ti-printer me-1"></i>Cetak Dokumen
                </a>
                <a href="{{ route('procurement.receipts.edit', $receipt) }}" class="btn btn-primary btn-edit">
                    <i class="ti ti-edit me-1"></i>Edit
                </a>
                <a href="{{ route('procurement.receipts.index') }}" class="btn btn-light btn-back">Kembali</a>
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
                    <span class="detail-label">Nomor Goods Receipt</span>
                    <div class="detail-value text-primary">{{ $receipt->number }}</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="detail-item">
                    <span class="detail-label">Referensi PO</span>
                    <div class="detail-value">
                        @if ($receipt->purchase_order_id)
                            <a href="{{ route('procurement.orders.show', $receipt->purchase_order_id) }}" class="text-decoration-none fw-semibold">
                                {{ $receipt->purchaseOrder->number ?? 'Lihat PO' }}
                            </a>
                        @else
                            -
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="detail-item">
                    <span class="detail-label">Tanggal Penerimaan</span>
                    <div class="detail-value">{{ $receipt->date->format('d F Y') }}</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="detail-item">
                    <span class="detail-label">Status</span>
                    <div>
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
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="detail-item">
                    <span class="detail-label">Keterangan / Deskripsi</span>
                    <div class="detail-value">{{ $receipt->description ?? '-' }}</div>
                </div>
            </div>
        </div>

        <div class="border-top pt-4">
            <h4 class="mb-3 fw-semibold">Item Barang Diterima</h4>
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th>Produk</th>
                            <th class="text-end" style="width: 150px;">Qty Diterima</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($receipt->items as $item)
                            <tr>
                                <td>
                                    <span class="fw-semibold">{{ $item->product->code }}</span> - {{ $item->product->name }}
                                </td>
                                <td class="text-end">{{ number_format((float) $item->qty, 2, ',', '.') }} {{ $item->product->unit ?? 'PCS' }}</td>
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
        .gr-show-card .detail-item {
            border: 1px solid #e5eaf2;
            background: #fbfdff;
            border-radius: .8rem;
            padding: .85rem .95rem;
            height: 100%;
        }

        .gr-show-card .detail-label {
            display: block;
            font-size: .72rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: #64748b;
            font-weight: 700;
            margin-bottom: .3rem;
        }

        .gr-show-card .detail-value {
            color: #0f172a;
            font-size: .96rem;
            font-weight: 600;
        }

        .gr-show-card .btn-back,
        .gr-show-card .btn-edit {
            border-radius: .65rem;
            font-weight: 600;
            padding: .55rem .95rem;
        }
    </style>
@endpush
