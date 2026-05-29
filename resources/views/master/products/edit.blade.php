@extends('layouts.app')

@section('content')
    <div class="card product-edit-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Edit Produk</h2>
                <p class="text-muted mb-0">Perbarui detail produk agar data tetap akurat.</p>
            </div>
            <a href="{{ route('master.products.show', $product) }}" class="btn btn-light btn-back">Kembali</a>
        </div>

        <form method="POST" action="{{ route('master.products.update', $product) }}" class="row g-3">
            @csrf
            @method('PUT')

            <div class="col-md-4">
                <label class="form-label">Kode</label>
                <input type="text" name="code" value="{{ old('code', $product->code) }}"
                    class="form-control @error('code') is-invalid @enderror" required>
                @error('code')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-8">
                <label class="form-label">Nama Produk</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}"
                    class="form-control @error('name') is-invalid @enderror" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-3">
                <label class="form-label">Satuan</label>
                <input type="text" name="unit" value="{{ old('unit', $product->unit) }}"
                    class="form-control @error('unit') is-invalid @enderror" required>
                @error('unit')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-3">
                <label class="form-label">Harga</label>
                <input type="number" step="0.01" min="0" name="price"
                    value="{{ old('price', $product->price) }}" class="form-control @error('price') is-invalid @enderror"
                    required>
                @error('price')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select @error('status') is-invalid @enderror">
                    <option value="active" @selected(old('status', $product->status) === 'active')>Active</option>
                    <option value="inactive" @selected(old('status', $product->status) === 'inactive')>Inactive</option>
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label class="form-label">Deskripsi</label>
                <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $product->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 d-flex gap-2 flex-wrap pt-2">
                <button type="submit" class="btn btn-primary btn-save">
                    <i class="ti ti-device-floppy me-1"></i>Update
                </button>
                <a href="{{ route('master.products.index') }}" class="btn btn-light btn-cancel">Batal</a>
            </div>
        </form>
    </div>
@endsection

@push('styles')
    <style>
        .product-edit-card .form-label {
            font-size: .78rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: #64748b;
            font-weight: 700;
            margin-bottom: .4rem;
        }

        .product-edit-card .form-control,
        .product-edit-card .form-select {
            border: 1px solid #dbe3ef;
            border-radius: .65rem;
            min-height: 42px;
            padding-left: .8rem;
            padding-right: .8rem;
        }

        .product-edit-card textarea.form-control {
            min-height: 110px;
            resize: vertical;
        }

        .product-edit-card .form-control:focus,
        .product-edit-card .form-select:focus {
            border-color: #bfd3ff;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
        }

        .product-edit-card .btn-back,
        .product-edit-card .btn-save,
        .product-edit-card .btn-cancel {
            border-radius: .65rem;
            font-weight: 600;
            padding: .55rem .95rem;
        }

        .product-edit-card .btn-save {
            box-shadow: 0 8px 18px rgba(37, 99, 235, .22);
        }

        @media (max-width: 768px) {

            .product-edit-card .btn-back,
            .product-edit-card .btn-save,
            .product-edit-card .btn-cancel {
                width: 100%;
                justify-content: center;
                display: inline-flex;
                align-items: center;
            }
        }
    </style>
@endpush
