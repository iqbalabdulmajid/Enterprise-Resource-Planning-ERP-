@extends('layouts.app')

@section('content')
    <div class="card product-show-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Detail Produk</h2>
                <p class="text-muted mb-0">Informasi lengkap produk pada master data ERP.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('master.products.edit', $product) }}" class="btn btn-primary btn-action">
                    <i class="ti ti-edit me-1"></i>Edit
                </a>
                <a href="{{ route('master.products.index') }}" class="btn btn-light btn-action">Kembali</a>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <div class="product-info-item">
                    <span class="info-label">Kode</span>
                    <div class="info-value">{{ $product->code }}</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="product-info-item">
                    <span class="info-label">Nama</span>
                    <div class="info-value">{{ $product->name }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="product-info-item">
                    <span class="info-label">Satuan</span>
                    <div class="info-value">{{ $product->unit }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="product-info-item">
                    <span class="info-label">Harga</span>
                    <div class="info-value">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="product-info-item">
                    <span class="info-label">Status</span>
                    <div class="info-value">
                        <span
                            class="badge rounded-pill px-3 py-2 fw-semibold {{ $product->status === 'active' ? 'bg-light-success text-success' : 'bg-light-secondary text-secondary' }}">
                            {{ strtoupper($product->status) }}
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="product-info-item">
                    <span class="info-label">Deskripsi</span>
                    <div class="info-value text-muted">{{ $product->description ?: '-' }}</div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .product-show-card .btn-action {
            border-radius: .65rem;
            font-weight: 600;
            padding: .55rem .9rem;
        }

        .product-show-card .product-info-item {
            border: 1px solid #e5eaf2;
            background: #fbfdff;
            border-radius: .8rem;
            padding: .85rem .95rem;
            height: 100%;
        }

        .product-show-card .info-label {
            display: block;
            font-size: .72rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: #64748b;
            font-weight: 700;
            margin-bottom: .3rem;
        }

        .product-show-card .info-value {
            color: #0f172a;
            font-size: .97rem;
            font-weight: 600;
            line-height: 1.45;
        }

        @media (max-width: 768px) {
            .product-show-card .btn-action {
                width: 100%;
            }
        }
    </style>
@endpush
