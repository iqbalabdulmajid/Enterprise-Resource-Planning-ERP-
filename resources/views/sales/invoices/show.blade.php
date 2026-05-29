@extends('layouts.app')

@section('content')
    <div class="card invoice-show-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Detail Invoice</h2>
                <p class="text-muted mb-0">Dokumen faktur penagihan penjualan: {{ $invoice->number }}</p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('sales.invoices.print', $invoice) }}" target="_blank" class="btn btn-outline-dark btn-print">
                    <i class="ti ti-printer me-1"></i>Cetak Dokumen
                </a>
                <a href="{{ route('sales.invoices.edit', $invoice) }}" class="btn btn-primary btn-edit">
                    <i class="ti ti-edit me-1"></i>Edit
                </a>
                <a href="{{ route('sales.invoices.index') }}" class="btn btn-light btn-back">Kembali</a>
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
                    <span class="detail-label">Nomor Invoice</span>
                    <div class="detail-value text-primary">{{ $invoice->number }}</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="detail-item">
                    <span class="detail-label">Customer</span>
                    <div class="detail-value">{{ $invoice->customer->name }}</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="detail-item">
                    <span class="detail-label">Tanggal Invoice</span>
                    <div class="detail-value">{{ $invoice->date->format('d F Y') }}</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="detail-item">
                    <span class="detail-label">Tanggal Jatuh Tempo</span>
                    <div class="detail-value">{{ $invoice->due_date ? $invoice->due_date->format('d F Y') : '-' }}</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="detail-item">
                    <span class="detail-label">Referensi Sales Order</span>
                    <div class="detail-value">
                        @if ($invoice->sales_order_id)
                            <a href="{{ route('sales.orders.show', $invoice->sales_order_id) }}" class="text-decoration-none fw-semibold">
                                {{ $invoice->salesOrder->number ?? 'Lihat Sales Order' }}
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
                            $statusClass = match($invoice->status) {
                                'draft' => 'bg-light-secondary text-secondary',
                                'unpaid' => 'bg-light-danger text-danger',
                                'partial' => 'bg-light-warning text-warning',
                                'paid' => 'bg-light-success text-success',
                                'void' => 'bg-light-secondary text-decoration-line-through text-muted',
                                default => 'bg-light-secondary text-secondary'
                            };
                        @endphp
                        <span class="badge rounded-pill px-3 py-2 fw-semibold {{ $statusClass }}">
                            {{ strtoupper($invoice->status) }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <div class="detail-item">
                    <span class="detail-label">Keterangan / Deskripsi</span>
                    <div class="detail-value">{{ $invoice->description ?? '-' }}</div>
                </div>
            </div>
        </div>

        <div class="border-top pt-4">
            <h4 class="mb-3 fw-semibold">Item Invoice</h4>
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
                        @foreach ($invoice->items as $item)
                            <tr>
                                <td>
                                    <span class="fw-semibold">{{ $item->product->code }}</span> - {{ $item->product->name }}
                                </td>
                                <td class="text-end">{{ number_format((float) $item->qty, 2, ',', '.') }}</td>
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
                            <td class="text-end fw-bold">Rp {{ number_format((float) $invoice->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td colspan="5" class="text-end fw-bold">Total Pajak:</td>
                            <td class="text-end fw-bold">Rp {{ number_format((float) $invoice->tax_amount, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td colspan="5" class="text-end fw-bold text-primary">Grand Total:</td>
                            <td class="text-end fw-bold text-primary">Rp {{ number_format((float) $invoice->total_amount, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .invoice-show-card .detail-item {
            border: 1px solid #e5eaf2;
            background: #fbfdff;
            border-radius: .8rem;
            padding: .85rem .95rem;
            height: 100%;
        }

        .invoice-show-card .detail-label {
            display: block;
            font-size: .72rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: #64748b;
            font-weight: 700;
            margin-bottom: .3rem;
        }

        .invoice-show-card .detail-value {
            color: #0f172a;
            font-size: .96rem;
            font-weight: 600;
        }

        .invoice-show-card .btn-back,
        .invoice-show-card .btn-edit {
            border-radius: .65rem;
            font-weight: 600;
            padding: .55rem .95rem;
        }
    </style>
@endpush
