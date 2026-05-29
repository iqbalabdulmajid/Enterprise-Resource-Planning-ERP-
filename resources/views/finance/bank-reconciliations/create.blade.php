@extends('layouts.app')

@section('content')
    <div class="card reconciliation-create-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Buat Rekonsiliasi Baru</h2>
                <p class="text-muted mb-0">Inisialisasi sesi pencocokan kas & bank baru.</p>
            </div>
            <a href="{{ route('finance.bank-reconciliations.index') }}" class="btn btn-light btn-back">Kembali</a>
        </div>

        <form method="POST" action="{{ route('finance.bank-reconciliations.store') }}" class="row g-3">
            @csrf

            <div class="col-md-6">
                <label for="coa_id" class="form-label fw-bold">Akun Kas / Bank <span class="text-danger">*</span></label>
                <select name="coa_id" id="coa_id" class="form-select @error('coa_id') is-invalid @enderror" required>
                    <option value="" disabled selected>Pilih Rekening Kas/Bank...</option>
                    @foreach ($coas as $coa)
                        <option value="{{ $coa->id }}" @selected(old('coa_id') == $coa->id)>
                            {{ $coa->code }} - {{ $coa->name }}
                        </option>
                    @endforeach
                </select>
                @error('coa_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="form-text">Pilih akun Aset Lancar berjenis Kas/Bank yang ingin direkonsiliasikan.</div>
            </div>

            <div class="col-md-6">
                <label for="statement_date" class="form-label fw-bold">Tanggal Laporan (Statement Date) <span class="text-danger">*</span></label>
                <input type="date" name="statement_date" id="statement_date" value="{{ old('statement_date', date('Y-m-d')) }}" class="form-select @error('statement_date') is-invalid @enderror" required>
                @error('statement_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="form-text">Tanggal akhir periode laporan rekening koran fisik dari bank.</div>
            </div>

            <div class="col-md-6">
                <label for="statement_balance" class="form-label fw-bold">Saldo Akhir Rekening Koran <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-dark fw-semibold">Rp</span>
                    <input type="number" step="0.01" min="0" name="statement_balance" id="statement_balance" value="{{ old('statement_balance') }}" placeholder="0.00" class="form-control @error('statement_balance') is-invalid @enderror" required>
                    @error('statement_balance')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-text">Nilai saldo akhir yang tercantum secara fisik pada lembar rekening koran bank Anda.</div>
            </div>

            <div class="col-12">
                <label for="notes" class="form-label fw-bold">Catatan Tambahan</label>
                <textarea name="notes" id="notes" rows="3" placeholder="Masukkan keterangan (misal: Rekonsiliasi bulanan Mandiri Mei 2026)..." class="form-control @error('notes') is-invalid @enderror">{{ old('notes') }}</textarea>
                @error('notes')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 mt-4 border-top pt-3 d-flex justify-content-end gap-2">
                <a href="{{ route('finance.bank-reconciliations.index') }}" class="btn btn-light btn-cancel">Batal</a>
                <button type="submit" class="btn btn-primary btn-save">
                    <i class="ti ti-device-floppy me-1"></i>Buat Rekonsiliasi
                </button>
            </div>
        </form>
    </div>
@endsection

@push('styles')
    <style>
        .reconciliation-create-card .btn-back,
        .reconciliation-create-card .btn-cancel,
        .reconciliation-create-card .btn-save {
            border-radius: .65rem;
            font-weight: 600;
            padding: .55rem .95rem;
        }
    </style>
@endpush
