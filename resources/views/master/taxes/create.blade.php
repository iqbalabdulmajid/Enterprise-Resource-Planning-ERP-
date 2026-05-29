@extends('layouts.app')

@section('content')
    <div class="card tax-create-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Tambah Pajak</h2>
                <p class="text-muted mb-0">Tambahkan tarif pajak baru ke master data ERP.</p>
            </div>
            <a href="{{ route('master.taxes.index') }}" class="btn btn-light btn-back">Kembali</a>
        </div>

        <form method="POST" action="{{ route('master.taxes.store') }}" class="row g-3">
            @csrf

            <div class="col-md-4">
                <label class="form-label">Kode Pajak</label>
                <input type="text" name="code" value="{{ old('code') }}"
                    class="form-control @error('code') is-invalid @enderror" required placeholder="Contoh: PPN-11">
                @error('code')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-5">
                <label class="form-label">Nama Pajak</label>
                <input type="text" name="name" value="{{ old('name') }}"
                    class="form-control @error('name') is-invalid @enderror" required placeholder="Nama Pajak / Deskripsi Pajak">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-3">
                <label class="form-label">Tarif Pajak (%)</label>
                <input type="number" step="0.01" min="0" max="100" name="rate" value="{{ old('rate', 0.00) }}"
                    class="form-control @error('rate') is-invalid @enderror" required>
                @error('rate')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select @error('status') is-invalid @enderror">
                    <option value="active" @selected(old('status', 'active') === 'active')>Active</option>
                    <option value="inactive" @selected(old('status') === 'inactive')>Inactive</option>
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-8">
                <label class="form-label">Deskripsi</label>
                <input type="text" name="description" value="{{ old('description') }}"
                    class="form-control @error('description') is-invalid @enderror" placeholder="Keterangan singkat pajak">
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 d-flex gap-2 flex-wrap pt-2">
                <button type="submit" class="btn btn-primary btn-save">
                    <i class="ti ti-device-floppy me-1"></i>Simpan
                </button>
                <a href="{{ route('master.taxes.index') }}" class="btn btn-light btn-cancel">Batal</a>
            </div>
        </form>
    </div>
@endsection

@push('styles')
    <style>
        .tax-create-card .form-label {
            font-size: .78rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: #64748b;
            font-weight: 700;
            margin-bottom: .4rem;
        }

        .tax-create-card .form-control,
        .tax-create-card .form-select {
            border: 1px solid #dbe3ef;
            border-radius: .65rem;
            min-height: 42px;
            padding-left: .8rem;
            padding-right: .8rem;
        }

        .tax-create-card .form-control:focus,
        .tax-create-card .form-select:focus {
            border-color: #bfd3ff;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
        }

        .tax-create-card .btn-back,
        .tax-create-card .btn-save,
        .tax-create-card .btn-cancel {
            border-radius: .65rem;
            font-weight: 600;
            padding: .55rem .95rem;
        }

        .tax-create-card .btn-save {
            box-shadow: 0 8px 18px rgba(37, 99, 235, .22);
        }

        @media (max-width: 768px) {
            .tax-create-card .btn-back,
            .tax-create-card .btn-save,
            .tax-create-card .btn-cancel {
                width: 100%;
                justify-content: center;
                display: inline-flex;
                align-items: center;
            }
        }
    </style>
@endpush
