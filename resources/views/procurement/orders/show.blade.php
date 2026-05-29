@extends('layouts.app')

@section('content')
    <div class="card po-show-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Detail Purchase Order</h2>
                <p class="text-muted mb-0">Dokumen pesanan pembelian resmi: {{ $order->number }}</p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                @if ($order->status !== 'completed' && $order->status !== 'cancelled')
                    <form action="{{ route('procurement.orders.convert-receipt', $order) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-outline-warning btn-convert">
                            <i class="ti ti-truck-delivery me-1"></i>Convert ke Receipt
                        </button>
                    </form>
                    <form action="{{ route('procurement.orders.convert-bill', $order) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-success btn-convert text-white">
                            <i class="ti ti-receipt me-1"></i>Convert ke Bill
                        </button>
                    </form>
                @endif
                <a href="{{ route('procurement.orders.print', $order) }}" target="_blank" class="btn btn-outline-dark btn-print">
                    <i class="ti ti-printer me-1"></i>Cetak Dokumen
                </a>
                <a href="{{ route('procurement.orders.edit', $order) }}" class="btn btn-primary btn-edit">
                    <i class="ti ti-edit me-1"></i>Edit
                </a>
                <a href="{{ route('procurement.orders.index') }}" class="btn btn-light btn-back">Kembali</a>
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
                    <span class="detail-label">Nomor PO</span>
                    <div class="detail-value text-primary">{{ $order->number }}</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="detail-item">
                    <span class="detail-label">Supplier</span>
                    <div class="detail-value">{{ $order->supplier->name }}</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="detail-item">
                    <span class="detail-label">Tanggal Order</span>
                    <div class="detail-value">{{ $order->date->format('d F Y') }}</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="detail-item">
                    <span class="detail-label">Referensi PR</span>
                    <div class="detail-value">
                        @if ($order->procurement_request_id)
                            <a href="{{ route('procurement.requests.show', $order->procurement_request_id) }}" class="text-decoration-none fw-semibold">
                                {{ $order->purchaseRequest->number ?? 'Lihat PR' }}
                            </a>
                        @else
                            -
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="detail-item">
                    <span class="detail-label">Referensi RFQ</span>
                    <div class="detail-value">
                        @if ($order->procurement_rfq_id)
                            <a href="{{ route('procurement.rfqs.show', $order->procurement_rfq_id) }}" class="text-decoration-none fw-semibold">
                                {{ $order->rfq->number ?? 'Lihat RFQ' }}
                            </a>
                        @else
                            -
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="detail-item">
                    <span class="detail-label">Status</span>
                    <div>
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
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="detail-item">
                    <span class="detail-label">Keterangan / Deskripsi</span>
                    <div class="detail-value">{{ $order->description ?? '-' }}</div>
                </div>
            </div>
        </div>

        <div class="border-top pt-4">
            <h4 class="mb-3 fw-semibold">Item Order</h4>
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th>Produk</th>
                            <th class="text-end" style="width: 120px;">Qty</th>
                            <th class="text-end" style="width: 180px;">Harga Satuan</th>
                            <th class="text-end" style="width: 100px;">Pajak</th>
                            <th class="text-end" style="width: 160px;">Nilai Pajak</th>
                            <th class="text-end" style="width: 200px;">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->items as $item)
                            <tr>
                                <td>
                                    <span class="fw-semibold">{{ $item->product->code }}</span> - {{ $item->product->name }}
                                </td>
                                <td class="text-end">{{ number_format((float) $item->qty, 2, ',', '.') }} {{ $item->product->unit ?? 'PCS' }}</td>
                                <td class="text-end">Rp {{ number_format((float) $item->price, 0, ',', '.') }}</td>
                                <td class="text-end">{{ number_format((float) $item->tax_rate, 2, ',', '.') }}%</td>
                                <td class="text-end">Rp {{ number_format((float) $item->tax_amount, 0, ',', '.') }}</td>
                                <td class="text-end fw-semibold">Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="5" class="text-end fw-bold">Subtotal:</td>
                            <td class="text-end fw-bold">Rp {{ number_format((float) $order->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td colspan="5" class="text-end fw-bold">Total Pajak:</td>
                            <td class="text-end fw-bold">Rp {{ number_format((float) $order->tax_amount, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td colspan="5" class="text-end fw-bold text-primary">Grand Total:</td>
                            <td class="text-end fw-bold text-primary">Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .po-show-card .detail-item {
            border: 1px solid #e5eaf2;
            background: #fbfdff;
            border-radius: .8rem;
            padding: .85rem .95rem;
            height: 100%;
        }

        .po-show-card .detail-label {
            display: block;
            font-size: .72rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: #64748b;
            font-weight: 700;
            margin-bottom: .3rem;
        }

        .po-show-card .detail-value {
            color: #0f172a;
            font-size: .96rem;
            font-weight: 600;
        }

        .po-show-card .btn-back,
        .po-show-card .btn-edit,
        .po-show-card .btn-convert {
            border-radius: .65rem;
            font-weight: 600;
            padding: .55rem .95rem;
        }
    </style>
@endpush
