@extends('layouts.app')

@section('content')
    <div class="card tax-show-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Detail Pajak</h2>
                <p class="text-muted mb-0">Informasi lengkap tarif pajak: {{ $tax->name }}.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('master.taxes.edit', $tax) }}" class="btn btn-primary btn-edit">
                    <i class="ti ti-edit me-1"></i>Edit
                </a>
                <a href="{{ route('master.taxes.index') }}" class="btn btn-light btn-back">Kembali</a>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-4">
                <div class="detail-item">
                    <span class="detail-label">Kode Pajak</span>
                    <div class="detail-value text-primary">{{ $tax->code }}</div>
                </div>
            </div>

            <div class="col-md-5">
                <div class="detail-item">
                    <span class="detail-label">Nama Pajak</span>
                    <div class="detail-value">{{ $tax->name }}</div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="detail-item">
                    <span class="detail-label">Tarif Pajak</span>
                    <div class="detail-value text-success">{{ number_format((float)$tax->rate, 2) }}%</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="detail-item">
                    <span class="detail-label">Status</span>
                    <div>
                        <span
                            class="badge rounded-pill px-3 py-2 fw-semibold {{ $tax->status === 'active' ? 'bg-light-success text-success' : 'bg-light-secondary text-secondary' }}">
                            {{ strtoupper($tax->status) }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="detail-item">
                    <span class="detail-label">Keterangan / Deskripsi</span>
                    <div class="detail-value">{{ $tax->description ?? '-' }}</div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .tax-show-card .detail-item {
            border: 1px solid #e5eaf2;
            background: #fbfdff;
            border-radius: .8rem;
            padding: .85rem .95rem;
            height: 100%;
        }

        .tax-show-card .detail-label {
            display: block;
            font-size: .72rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: #64748b;
            font-weight: 700;
            margin-bottom: .3rem;
        }

        .tax-show-card .detail-value {
            color: #0f172a;
            font-size: .96rem;
            font-weight: 600;
        }

        .tax-show-card .btn-back,
        .tax-show-card .btn-edit {
            border-radius: .65rem;
            font-weight: 600;
            padding: .55rem .95rem;
        }

        @media (max-width: 768px) {
            .tax-show-card .btn-back,
            .tax-show-card .btn-edit {
                width: 100%;
                justify-content: center;
                display: inline-flex;
                align-items: center;
            }
        }
    </style>
@endpush
