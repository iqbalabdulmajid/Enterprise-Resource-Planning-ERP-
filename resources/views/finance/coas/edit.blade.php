@extends('layouts.app')

@section('content')
    <div class="card coa-edit-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Edit Akun</h2>
                <p class="text-muted mb-0">Ubah informasi akun akuntansi di Chart of Accounts (COA).</p>
            </div>
            <a href="{{ route('finance.coas.index') }}" class="btn btn-light btn-back">
                <i class="ti ti-arrow-left me-1"></i>Kembali
            </a>
        </div>

        <form method="POST" action="{{ route('finance.coas.update', $coa) }}" class="row g-3">
            @csrf
            @method('PUT')

            <div class="col-md-6">
                <label class="form-label">Kode Akun</label>
                <input type="text" name="code" value="{{ old('code', $coa->code) }}"
                    class="form-control @error('code') is-invalid @enderror" required placeholder="Contoh: 1101, 2101">
                @error('code')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Nama Akun</label>
                <input type="text" name="name" value="{{ old('name', $coa->name) }}"
                    class="form-control @error('name') is-invalid @enderror" required placeholder="Contoh: Kas Utama, Piutang Dagang">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Tipe Akun</label>
                <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                    <option value="" disabled>Pilih Tipe Akun...</option>
                    <option value="asset" @selected(old('type', $coa->type) === 'asset')>Aset / Aktiva</option>
                    <option value="liability" @selected(old('type', $coa->type) === 'liability')>Kewajiban / Pasiva</option>
                    <option value="equity" @selected(old('type', $coa->type) === 'equity')>Ekuitas / Modal</option>
                    <option value="revenue" @selected(old('type', $coa->type) === 'revenue')>Pendapatan</option>
                    <option value="expense" @selected(old('type', $coa->type) === 'expense')>Beban / Biaya</option>
                </select>
                @error('type')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Induk Akun (Opsional)</label>
                <select name="parent_id" class="form-select @error('parent_id') is-invalid @enderror">
                    <option value="">-- Tanpa Induk (Akun Utama) --</option>
                    @foreach ($parents as $parent)
                        <option value="{{ $parent->id }}" @selected(old('parent_id', $coa->parent_id) == $parent->id)>
                            {{ $parent->code }} - {{ $parent->name }} ({{ strtoupper($parent->type) }})
                        </option>
                    @endforeach
                </select>
                @error('parent_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="form-text text-muted">Gunakan ini jika ingin menjadikan akun ini sebagai sub-akun.</div>
            </div>

            <div class="col-md-6">
                <label class="form-label">Status</label>
                <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                    <option value="active" @selected(old('status', $coa->status) === 'active')>Aktif</option>
                    <option value="inactive" @selected(old('status', $coa->status) === 'inactive')>Non-Aktif</option>
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 d-flex gap-2 flex-wrap pt-3">
                <button type="submit" class="btn btn-primary btn-save">
                    <i class="ti ti-device-floppy me-1"></i>Simpan Perubahan
                </button>
                <a href="{{ route('finance.coas.index') }}" class="btn btn-light btn-cancel">Batal</a>
            </div>
        </form>
    </div>
@endsection

@push('styles')
    <style>
        .coa-edit-card .form-label {
            font-size: .78rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: #64748b;
            font-weight: 700;
            margin-bottom: .4rem;
        }

        .coa-edit-card .form-control,
        .coa-edit-card .form-select {
            border: 1px solid #dbe3ef;
            border-radius: .65rem;
            min-height: 42px;
            padding-left: .8rem;
            padding-right: .8rem;
        }

        .coa-edit-card .form-control:focus,
        .coa-edit-card .form-select:focus {
            border-color: #bfd3ff;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
        }

        .coa-edit-card .btn-back,
        .coa-edit-card .btn-save,
        .coa-edit-card .btn-cancel {
            border-radius: .65rem;
            font-weight: 600;
            padding: .55rem .95rem;
        }

        .coa-edit-card .btn-save {
            box-shadow: 0 8px 18px rgba(37, 99, 235, .22);
        }

        @media (max-width: 768px) {
            .coa-edit-card .btn-back,
            .coa-edit-card .btn-save,
            .coa-edit-card .btn-cancel {
                width: 100%;
                justify-content: center;
                display: inline-flex;
                align-items: center;
            }
        }
    </style>
@endpush
