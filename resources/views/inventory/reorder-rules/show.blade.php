@extends('layouts.app')

@section('content')
    <div class="card rule-show-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Detail Aturan Pemesanan</h2>
                <p class="text-muted mb-0">Aturan pemesanan ulang otomatis per produk di gudang terpilih.</p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('inventory.reorder-rules.edit', $rule) }}" class="btn btn-primary btn-edit">
                    <i class="ti ti-edit me-1"></i>Edit
                </a>
                <a href="{{ route('inventory.reorder-rules.index') }}" class="btn btn-light btn-back">Kembali</a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="detail-item">
                    <span class="detail-label">Gudang</span>
                    <div class="detail-value">{{ $rule->warehouse->code }} - {{ $rule->warehouse->name }}</div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-item">
                    <span class="detail-label">Produk</span>
                    <div class="detail-value">{{ $rule->product->code }} - {{ $rule->product->name }}</div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="detail-item">
                    <span class="detail-label">Batas Minimum (Min Qty)</span>
                    <div class="detail-value text-danger">{{ number_format((float) $rule->min_qty, 2, ',', '.') }} {{ $rule->product->unit }}</div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="detail-item">
                    <span class="detail-label">Batas Maksimum (Max Qty)</span>
                    <div class="detail-value text-success">{{ number_format((float) $rule->max_qty, 2, ',', '.') }} {{ $rule->product->unit }}</div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="detail-item">
                    <span class="detail-label">Stok Aktual Saat Ini</span>
                    <div class="detail-value fw-bold text-dark">{{ number_format((float) $rule->status_info['stock_qty'], 2, ',', '.') }} {{ $rule->product->unit }}</div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="detail-item">
                    <span class="detail-label">Status Persediaan</span>
                    <div>
                        @if ($rule->status_info['is_understocked'])
                            <span class="badge bg-light-danger text-danger rounded-pill px-2.5 py-1.5 fw-bold text-uppercase">BUTUH REORDER</span>
                        @else
                            <span class="badge bg-light-success text-success rounded-pill px-2.5 py-1.5 fw-bold text-uppercase">STOK AMAN</span>
                        @endif
                    </div>
                </div>
            </div>

            @if ($rule->status_info['is_understocked'])
                <div class="col-12">
                    <div class="alert alert-warning border-0 rounded-3 mb-0">
                        <i class="ti ti-alert-triangle me-2"></i>
                        Stok aktual produk saat ini di bawah batas minimum. Disarankan untuk melakukan pemesanan ulang sebanyak <strong>{{ number_format((float) $rule->status_info['suggested_qty'], 2, ',', '.') }} {{ $rule->product->unit }}</strong> untuk mencapai batas maksimum.
                    </div>
                </div>
            @endif

            <div class="col-12">
                <div class="detail-item">
                    <span class="detail-label">Deskripsi / Catatan Penetapan</span>
                    <div class="detail-value text-muted fw-normal fs-6">{{ $rule->description ?? 'Tidak ada deskripsi.' }}</div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .rule-show-card .detail-item {
            border: 1px solid #e5eaf2;
            background: #fbfdff;
            border-radius: .8rem;
            padding: .85rem .95rem;
            height: 100%;
        }
        .rule-show-card .detail-label {
            display: block;
            font-size: .72rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: #64748b;
            font-weight: 700;
            margin-bottom: .3rem;
        }
        .rule-show-card .detail-value {
            color: #0f172a;
            font-size: .96rem;
            font-weight: 600;
        }
        .rule-show-card .btn-back,
        .rule-show-card .btn-edit {
            border-radius: .65rem;
            font-weight: 600;
            padding: .55rem .95rem;
        }
    </style>
@endpush
