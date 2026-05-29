@extends('layouts.app')

@section('content')
    <div class="card quotation-show-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Detail Penawaran</h2>
                <p class="text-muted mb-0">Dokumen penawaran harga penjualan: {{ $quotation->number }}</p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                @if ($quotation->status !== 'accepted')
                    <form action="{{ route('sales.quotations.convert', $quotation) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success btn-convert text-white">
                            <i class="ti ti-check me-1"></i>Convert ke Sales Order
                        </button>
                    </form>
                @endif
                <a href="{{ route('sales.quotations.print', $quotation) }}" target="_blank" class="btn btn-outline-dark btn-print">
                    <i class="ti ti-printer me-1"></i>Cetak Dokumen
                </a>
                <a href="{{ route('sales.quotations.edit', $quotation) }}" class="btn btn-primary btn-edit">
                    <i class="ti ti-edit me-1"></i>Edit
                </a>
                <a href="{{ route('sales.quotations.index') }}" class="btn btn-light btn-back">Kembali</a>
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
                    <span class="detail-label">Nomor Penawaran</span>
                    <div class="detail-value text-primary">{{ $quotation->number }}</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="detail-item">
                    <span class="detail-label">Customer</span>
                    <div class="detail-value">{{ $quotation->customer->name }}</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="detail-item">
                    <span class="detail-label">Tanggal Penawaran</span>
                    <div class="detail-value">{{ $quotation->date->format('d F Y') }}</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="detail-item">
                    <span class="detail-label">Masa Berlaku</span>
                    <div class="detail-value">{{ $quotation->expiry_date ? $quotation->expiry_date->format('d F Y') : '-' }}</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="detail-item">
                    <span class="detail-label">Status</span>
                    <div>
                        @php
                            $statusClass = match($quotation->status) {
                                'draft' => 'bg-light-secondary text-secondary',
                                'sent' => 'bg-light-info text-info',
                                'accepted' => 'bg-light-success text-success',
                                'rejected', 'expired' => 'bg-light-danger text-danger',
                                default => 'bg-light-secondary text-secondary'
                            };
                        @endphp
                        <span class="badge rounded-pill px-3 py-2 fw-semibold {{ $statusClass }}">
                            {{ strtoupper($quotation->status) }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="detail-item">
                    <span class="detail-label">Keterangan / Deskripsi</span>
                    <div class="detail-value">{{ $quotation->description ?? '-' }}</div>
                </div>
            </div>
        </div>

        <div class="border-top pt-4">
            <h4 class="mb-3 fw-semibold">Item Penawaran</h4>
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
                        @foreach ($quotation->items as $item)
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
                            <td class="text-end fw-bold">Rp {{ number_format((float) $quotation->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td colspan="5" class="text-end fw-bold">Total Pajak:</td>
                            <td class="text-end fw-bold">Rp {{ number_format((float) $quotation->tax_amount, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td colspan="5" class="text-end fw-bold text-primary">Grand Total:</td>
                            <td class="text-end fw-bold text-primary">Rp {{ number_format((float) $quotation->total_amount, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .quotation-show-card .detail-item {
            border: 1px solid #e5eaf2;
            background: #fbfdff;
            border-radius: .8rem;
            padding: .85rem .95rem;
            height: 100%;
        }

        .quotation-show-card .detail-label {
            display: block;
            font-size: .72rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: #64748b;
            font-weight: 700;
            margin-bottom: .3rem;
        }

        .quotation-show-card .detail-value {
            color: #0f172a;
            font-size: .96rem;
            font-weight: 600;
        }

        .quotation-show-card .btn-back,
        .quotation-show-card .btn-edit,
        .quotation-show-card .btn-convert {
            border-radius: .65rem;
            font-weight: 600;
            padding: .55rem .95rem;
        }
    </style>
@endpush
