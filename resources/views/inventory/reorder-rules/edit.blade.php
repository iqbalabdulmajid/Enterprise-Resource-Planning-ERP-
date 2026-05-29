@extends('layouts.app')

@section('content')
    <div class="card rule-edit-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Edit Aturan Pemesanan</h2>
                <p class="text-muted mb-0">Ubah aturan pemesanan ulang untuk produk {{ $rule->product->name }} di {{ $rule->warehouse->name }}.</p>
            </div>
            <a href="{{ route('inventory.reorder-rules.index') }}" class="btn btn-light btn-back">Kembali</a>
        </div>

        <form method="POST" action="{{ route('inventory.reorder-rules.update', $rule) }}" class="row g-3">
            @csrf
            @method('PUT')

            <div class="col-md-6">
                <label class="form-label">Gudang</label>
                <select name="warehouse_id" class="form-select @error('warehouse_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Gudang --</option>
                    @foreach ($warehouses as $warehouse)
                        <option value="{{ $warehouse->id }}" @selected(old('warehouse_id', $rule->warehouse_id) == $warehouse->id)>
                            {{ $warehouse->code }} - {{ $warehouse->name }}
                        </option>
                    @endforeach
                </select>
                @error('warehouse_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Produk</label>
                <select name="product_id" class="form-select @error('product_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Produk --</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}" @selected(old('product_id', $rule->product_id) == $product->id)>
                            {{ $product->code }} - {{ $product->name }}
                        </option>
                    @endforeach
                </select>
                @error('product_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Batas Minimum (Min Qty)</label>
                <input type="number" name="min_qty" value="{{ old('min_qty', $rule->min_qty) }}" step="0.01" min="0"
                    class="form-control @error('min_qty') is-invalid @enderror" required>
                @error('min_qty')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Batas Maksimum (Max Qty)</label>
                <input type="number" name="max_qty" value="{{ old('max_qty', $rule->max_qty) }}" step="0.01" min="0"
                    class="form-control @error('max_qty') is-invalid @enderror" required>
                @error('max_qty')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label class="form-label">Deskripsi / Keterangan</label>
                <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="3"
                    placeholder="Tulis alasan penetapan batas minimum/maksimum ini...">{{ old('description', $rule->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 d-flex gap-2 flex-wrap pt-3">
                <button type="submit" class="btn btn-primary btn-save">
                    <i class="ti ti-device-floppy me-1"></i>Simpan
                </button>
                <a href="{{ route('inventory.reorder-rules.index') }}" class="btn btn-light btn-cancel">Batal</a>
            </div>
        </form>
    </div>
@endsection

@push('styles')
    <style>
        .rule-edit-card .form-label {
            font-size: .78rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: #64748b;
            font-weight: 700;
            margin-bottom: .4rem;
        }
        .rule-edit-card .form-control,
        .rule-edit-card .form-select {
            border: 1px solid #dbe3ef;
            border-radius: .65rem;
            min-height: 42px;
        }
        .rule-edit-card textarea.form-control {
            min-height: 90px;
        }
        .rule-edit-card .form-control:focus,
        .rule-edit-card .form-select:focus {
            border-color: #bfd3ff;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
        }
        .rule-edit-card .btn-back,
        .rule-edit-card .btn-save,
        .rule-edit-card .btn-cancel {
            border-radius: .65rem;
            font-weight: 600;
            padding: .55rem .95rem;
        }
        .rule-edit-card .btn-save {
            box-shadow: 0 8px 18px rgba(37, 99, 235, .22);
        }
    </style>
@endpush
