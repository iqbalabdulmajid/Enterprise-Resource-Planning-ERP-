@extends('layouts.app')

@section('content')
    <div class="card supplier-create-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Tambah Supplier</h2>
                <p class="text-muted mb-0">Tambahkan vendor pemasok baru ke master data ERP.</p>
            </div>
            <a href="{{ route('master.suppliers.index') }}" class="btn btn-light btn-back">Kembali</a>
        </div>

        <form method="POST" action="{{ route('master.suppliers.store') }}" class="row g-3">
            @csrf

            <div class="col-md-4">
                <label class="form-label">Kode Supplier</label>
                <input type="text" name="code" value="{{ old('code') }}"
                    class="form-control @error('code') is-invalid @enderror" required placeholder="Contoh: SUP-001">
                @error('code')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-8">
                <label class="form-label">Nama Supplier</label>
                <input type="text" name="name" value="{{ old('name') }}"
                    class="form-control @error('name') is-invalid @enderror" required placeholder="Nama Vendor/Penyedia">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">PIC (Kontak Person)</label>
                <input type="text" name="contact" value="{{ old('contact') }}"
                    class="form-control @error('contact') is-invalid @enderror" placeholder="Nama Kontak Person">
                @error('contact')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                    class="form-control @error('email') is-invalid @enderror" placeholder="email@domain.com">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Telepon</label>
                <input type="text" name="phone" value="{{ old('phone') }}"
                    class="form-control @error('phone') is-invalid @enderror" placeholder="08123456789">
                @error('phone')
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
                    class="form-control @error('description') is-invalid @enderror" placeholder="Keterangan singkat produk/jasa penyedia">
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label class="form-label">Alamat Kantor/Gudang</label>
                <textarea name="address" rows="3" class="form-control @error('address') is-invalid @enderror" placeholder="Alamat lengkap supplier">{{ old('address') }}</textarea>
                @error('address')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 d-flex gap-2 flex-wrap pt-2">
                <button type="submit" class="btn btn-primary btn-save">
                    <i class="ti ti-device-floppy me-1"></i>Simpan
                </button>
                <a href="{{ route('master.suppliers.index') }}" class="btn btn-light btn-cancel">Batal</a>
            </div>
        </form>
    </div>
@endsection

@push('styles')
    <style>
        .supplier-create-card .form-label {
            font-size: .78rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: #64748b;
            font-weight: 700;
            margin-bottom: .4rem;
        }

        .supplier-create-card .form-control,
        .supplier-create-card .form-select {
            border: 1px solid #dbe3ef;
            border-radius: .65rem;
            min-height: 42px;
            padding-left: .8rem;
            padding-right: .8rem;
        }

        .supplier-create-card textarea.form-control {
            min-height: 110px;
            resize: vertical;
        }

        .supplier-create-card .form-control:focus,
        .supplier-create-card .form-select:focus {
            border-color: #bfd3ff;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
        }

        .supplier-create-card .btn-back,
        .supplier-create-card .btn-save,
        .supplier-create-card .btn-cancel {
            border-radius: .65rem;
            font-weight: 600;
            padding: .55rem .95rem;
        }

        .supplier-create-card .btn-save {
            box-shadow: 0 8px 18px rgba(37, 99, 235, .22);
        }

        @media (max-width: 768px) {
            .supplier-create-card .btn-back,
            .supplier-create-card .btn-save,
            .supplier-create-card .btn-cancel {
                width: 100%;
                justify-content: center;
                display: inline-flex;
                align-items: center;
            }
        }
    </style>
@endpush
