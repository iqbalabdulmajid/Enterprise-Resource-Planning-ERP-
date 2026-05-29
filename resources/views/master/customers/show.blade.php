@extends('layouts.app')

@section('content')
    <div class="card customer-show-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Detail Customer</h2>
                <p class="text-muted mb-0">Informasi lengkap pelanggan: {{ $customer->name }}.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('master.customers.edit', $customer) }}" class="btn btn-primary btn-edit">
                    <i class="ti ti-edit me-1"></i>Edit
                </a>
                <a href="{{ route('master.customers.index') }}" class="btn btn-light btn-back">Kembali</a>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-4">
                <div class="detail-item">
                    <span class="detail-label">Kode Customer</span>
                    <div class="detail-value text-primary">{{ $customer->code }}</div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="detail-item">
                    <span class="detail-label">Nama Customer</span>
                    <div class="detail-value">{{ $customer->name }}</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="detail-item">
                    <span class="detail-label">PIC (Kontak Person)</span>
                    <div class="detail-value">{{ $customer->contact ?? '-' }}</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="detail-item">
                    <span class="detail-label">Email</span>
                    <div class="detail-value">{{ $customer->email ?? '-' }}</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="detail-item">
                    <span class="detail-label">Telepon</span>
                    <div class="detail-value">{{ $customer->phone ?? '-' }}</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="detail-item">
                    <span class="detail-label">Status</span>
                    <div>
                        <span
                            class="badge rounded-pill px-3 py-2 fw-semibold {{ $customer->status === 'active' ? 'bg-light-success text-success' : 'bg-light-secondary text-secondary' }}">
                            {{ strtoupper($customer->status) }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="detail-item">
                    <span class="detail-label">Keterangan / Deskripsi</span>
                    <div class="detail-value">{{ $customer->description ?? '-' }}</div>
                </div>
            </div>

            <div class="col-12">
                <div class="detail-item">
                    <span class="detail-label">Alamat Lengkap</span>
                    <div class="detail-value" style="white-space: pre-line;">{{ $customer->address ?? '-' }}</div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .customer-show-card .detail-item {
            border: 1px solid #e5eaf2;
            background: #fbfdff;
            border-radius: .8rem;
            padding: .85rem .95rem;
            height: 100%;
        }

        .customer-show-card .detail-label {
            display: block;
            font-size: .72rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: #64748b;
            font-weight: 700;
            margin-bottom: .3rem;
        }

        .customer-show-card .detail-value {
            color: #0f172a;
            font-size: .96rem;
            font-weight: 600;
        }

        .customer-show-card .btn-back,
        .customer-show-card .btn-edit {
            border-radius: .65rem;
            font-weight: 600;
            padding: .55rem .95rem;
        }

        @media (max-width: 768px) {
            .customer-show-card .btn-back,
            .customer-show-card .btn-edit {
                width: 100%;
                justify-content: center;
                display: inline-flex;
                align-items: center;
            }
        }
    </style>
@endpush
