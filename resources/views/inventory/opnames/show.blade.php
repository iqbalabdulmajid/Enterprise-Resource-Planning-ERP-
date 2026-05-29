@extends('layouts.app')

@section('content')
    <div class="card opname-show-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Detail Stock Opname</h2>
                <p class="text-muted mb-0">Dokumen audit pemeriksaan fisik stok: {{ $opname->number }}</p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                @if ($opname->status === 'draft')
                    <form action="{{ route('inventory.opnames.complete', $opname) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-success btn-complete text-white">
                            <i class="ti ti-check me-1"></i>Selesaikan Opname
                        </button>
                    </form>
                    <a href="{{ route('inventory.opnames.edit', $opname) }}" class="btn btn-primary btn-edit">
                        <i class="ti ti-edit me-1"></i>Edit
                    </a>
                @endif
                <a href="{{ route('inventory.opnames.index') }}" class="btn btn-light btn-back">Kembali</a>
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
                    <div class="detail-value text-primary">{{ $opname->number }}</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="detail-item">
                    <span class="detail-label">Gudang</span>
                    <div class="detail-value">{{ $opname->warehouse->name }}</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="detail-item">
                    <span class="detail-label">Tanggal</span>
                    <div class="detail-value">{{ $opname->date->format('d F Y') }}</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="detail-item">
                    <span class="detail-label">Status</span>
                    <div>
                        @php
                            $statusClass = match($opname->status) {
                                'draft' => 'bg-light-secondary text-secondary',
                                'completed' => 'bg-light-success text-success',
                                'cancelled' => 'bg-light-danger text-danger',
                                default => 'bg-light-secondary text-secondary'
                            };
                        @endphp
                        <span class="badge {{ $statusClass }} rounded-pill px-2.5 py-1.5 fw-semibold text-uppercase">
                            {{ $opname->status }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="detail-item">
                    <span class="detail-label">Deskripsi / Keterangan</span>
                    <div class="detail-value text-muted">{{ $opname->description ?? 'Tidak ada keterangan.' }}</div>
                </div>
            </div>
        </div>

        <div class="border-top pt-4">
            <h4 class="mb-3 fw-semibold">Item Hasil Pemeriksaan Fisik</h4>
            <div class="table-responsive">
                <table class="table table-striped table-bordered align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th>Produk</th>
                            <th style="width: 150px;" class="text-end">Qty Sistem (Book)</th>
                            <th style="width: 150px;" class="text-end">Qty Fisik (Actual)</th>
                            <th style="width: 150px;" class="text-end">Selisih (Variance)</th>
                            <th style="width: 100px;">Satuan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($opname->items as $item)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $item->product->name }}</div>
                                    <small class="text-muted">{{ $item->product->code }}</small>
                                </td>
                                <td class="text-end text-muted">{{ number_format((float) $item->system_qty, 2, ',', '.') }}</td>
                                <td class="text-end fw-bold text-dark">{{ number_format((float) $item->actual_qty, 2, ',', '.') }}</td>
                                <td class="text-end fw-bold">
                                    @if ($item->variance > 0)
                                        <span class="text-success">+{{ number_format((float) $item->variance, 2, ',', '.') }}</span>
                                    @elseif ($item->variance < 0)
                                        <span class="text-danger">{{ number_format((float) $item->variance, 2, ',', '.') }}</span>
                                    @else
                                        <span class="text-dark">{{ number_format((float) $item->variance, 2, ',', '.') }}</span>
                                    @endif
                                </td>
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
        .opname-show-card .detail-item {
            border: 1px solid #e5eaf2;
            background: #fbfdff;
            border-radius: .8rem;
            padding: .85rem .95rem;
            height: 100%;
        }
        .opname-show-card .detail-label {
            display: block;
            font-size: .72rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: #64748b;
            font-weight: 700;
            margin-bottom: .3rem;
        }
        .opname-show-card .detail-value {
            color: #0f172a;
            font-size: .96rem;
            font-weight: 600;
        }
        .opname-show-card .btn-back,
        .opname-show-card .btn-edit,
        .opname-show-card .btn-complete {
            border-radius: .65rem;
            font-weight: 600;
            padding: .55rem .95rem;
        }
    </style>
@endpush
