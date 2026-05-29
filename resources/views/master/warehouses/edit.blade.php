@extends('layouts.app')

@section('content')
    <div class="card warehouse-edit-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Edit Gudang</h2>
                <p class="text-muted mb-0">Ubah data gudang {{ $warehouse->name }}.</p>
            </div>
            <a href="{{ route('master.warehouses.index') }}" class="btn btn-light btn-back">Kembali</a>
        </div>

        <form method="POST" action="{{ route('master.warehouses.update', $warehouse) }}" class="row g-3">
            @csrf
            @method('PUT')

            <div class="col-md-4">
                <label class="form-label">Kode Gudang</label>
                <input type="text" name="code" value="{{ old('code', $warehouse->code) }}"
                    class="form-control @error('code') is-invalid @enderror" required>
                @error('code')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-8">
                <label class="form-label">Nama Gudang</label>
                <input type="text" name="name" value="{{ old('name', $warehouse->name) }}"
                    class="form-control @error('name') is-invalid @enderror" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select @error('status') is-invalid @enderror">
                    <option value="active" @selected(old('status', $warehouse->status) === 'active')>Active</option>
                    <option value="inactive" @selected(old('status', $warehouse->status) === 'inactive')>Inactive</option>
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-8">
                <label class="form-label">Deskripsi</label>
                <input type="text" name="description" value="{{ old('description', $warehouse->description) }}"
                    class="form-control @error('description') is-invalid @enderror">
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label class="form-label">Alamat Gudang</label>
                <textarea name="address" rows="3" class="form-control @error('address') is-invalid @enderror">{{ old('address', $warehouse->address) }}</textarea>
                @error('address')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 d-flex gap-2 flex-wrap pt-2">
                <button type="submit" class="btn btn-primary btn-save">
                    <i class="ti ti-device-floppy me-1"></i>Simpan Perubahan
                </button>
                <a href="{{ route('master.warehouses.index') }}" class="btn btn-light btn-cancel">Batal</a>
            </div>
        </form>
    </div>
@endsection

@push('styles')
    <style>
        .warehouse-edit-card .form-label {
            font-size: .78rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: #64748b;
            font-weight: 700;
            margin-bottom: .4rem;
        }

        .warehouse-edit-card .form-control,
        .warehouse-edit-card .form-select {
            border: 1px solid #dbe3ef;
            border-radius: .65rem;
            min-height: 42px;
            padding-left: .8rem;
            padding-right: .8rem;
        }

        .warehouse-edit-card textarea.form-control {
            min-height: 110px;
            resize: vertical;
        }

        .warehouse-edit-card .form-control:focus,
        .warehouse-edit-card .form-select:focus {
            border-color: #bfd3ff;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
        }

        .warehouse-edit-card .btn-back,
        .warehouse-edit-card .btn-save,
        .warehouse-edit-card .btn-cancel {
            border-radius: .65rem;
            font-weight: 600;
            padding: .55rem .95rem;
        }

        .warehouse-edit-card .btn-save {
            box-shadow: 0 8px 18px rgba(37, 99, 235, .22);
        }

        @media (max-width: 768px) {
            .warehouse-edit-card .btn-back,
            .warehouse-edit-card .btn-save,
            .warehouse-edit-card .btn-cancel {
                width: 100%;
                justify-content: center;
                display: inline-flex;
                align-items: center;
            }
        }
    </style>
@endpush
