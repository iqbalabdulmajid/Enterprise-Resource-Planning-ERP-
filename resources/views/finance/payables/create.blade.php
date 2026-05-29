@extends('layouts.app')

@section('content')
    <div class="card payable-pay-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Catat Pembayaran Keluar</h2>
                <p class="text-muted mb-0">Catat pengeluaran kas/bank untuk pelunasan hutang bill vendor.</p>
            </div>
            <a href="{{ route('finance.payables.index') }}" class="btn btn-light btn-back">
                <i class="ti ti-arrow-left me-1"></i>Kembali
            </a>
        </div>

        <div class="row g-4">
            <!-- Bill Info Summary Card -->
            <div class="col-md-4">
                <div class="p-3 border rounded-3 bg-light-subtle h-100">
                    <h4 class="fw-semibold mb-3 pb-2 border-bottom">Informasi Bill Vendor</h4>
                    <div class="mb-2.5">
                        <span class="text-muted small d-block text-uppercase fw-bold">Nomor Bill</span>
                        <span class="fw-bold text-dark fs-6">{{ $bill->number }}</span>
                    </div>
                    <div class="mb-2.5">
                        <span class="text-muted small d-block text-uppercase fw-bold">Supplier</span>
                        <span class="fw-semibold text-dark">{{ $bill->supplier->name }}</span>
                    </div>
                    <div class="mb-2.5">
                        <span class="text-muted small d-block text-uppercase fw-bold">Tanggal Bill</span>
                        <span class="text-dark">{{ $bill->date->format('d M Y') }}</span>
                    </div>
                    <div class="mb-2.5">
                        <span class="text-muted small d-block text-uppercase fw-bold">Total Tagihan</span>
                        <span class="text-dark fw-semibold">Rp {{ number_format($bill->total_amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="mb-2.5 p-2 bg-danger-subtle rounded text-danger">
                        <span class="text-danger-emphasis small d-block text-uppercase fw-bold">Sisa Hutang Outstanding</span>
                        <span class="fw-bold fs-5">Rp {{ number_format($bill->remaining_amount, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Payment Input Form -->
            <div class="col-md-8">
                <form method="POST" action="{{ route('finance.payables.store', $bill) }}" class="row g-3">
                    @csrf

                    <div class="col-md-6">
                        <label class="form-label">Tanggal Bayar</label>
                        <input type="date" name="date" value="{{ old('date', now()->toDateString()) }}"
                            class="form-control @error('date') is-invalid @enderror" required>
                        @error('date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Bayar dari Rekening (Kas/Bank)</label>
                        <select name="coa_id" class="form-select @error('coa_id') is-invalid @enderror" required>
                            <option value="" disabled selected>Pilih Kas/Bank...</option>
                            @foreach ($cashAccounts as $account)
                                <option value="{{ $account->id }}" @selected(old('coa_id') == $account->id)>
                                    {{ $account->code }} - {{ $account->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('coa_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label">Jumlah Pembayaran (Rp)</label>
                        <input type="number" name="amount" value="{{ old('amount', $bill->remaining_amount) }}"
                            step="0.01" min="0.01" max="{{ $bill->remaining_amount }}"
                            class="form-control text-start fw-bold fs-5 @error('amount') is-invalid @enderror" required>
                        @error('amount')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text text-muted">Jumlah tidak boleh melebihi sisa hutang (Rp {{ number_format($bill->remaining_amount, 0, ',', '.') }}).</div>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Keterangan / Narration</label>
                        <input type="text" name="description" value="{{ old('description', 'Pengeluaran Kas Pembayaran Bill ' . $bill->number) }}"
                            class="form-control @error('description') is-invalid @enderror" placeholder="Keterangan transaksi">
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 d-flex gap-2 flex-wrap pt-3">
                        <button type="submit" class="btn btn-danger btn-save text-white">
                            <i class="ti ti-device-floppy me-1"></i>Simpan Pembayaran
                        </button>
                        <a href="{{ route('finance.payables.index') }}" class="btn btn-light btn-cancel">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .payable-pay-card .form-label {
            font-size: .78rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: #64748b;
            font-weight: 700;
            margin-bottom: .4rem;
        }

        .payable-pay-card .form-control,
        .payable-pay-card .form-select {
            border: 1px solid #dbe3ef;
            border-radius: .65rem;
            min-height: 42px;
        }

        .payable-pay-card .form-control:focus,
        .payable-pay-card .form-select:focus {
            border-color: #bfd3ff;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
        }

        .payable-pay-card .btn-back,
        .payable-pay-card .btn-save,
        .payable-pay-card .btn-cancel {
            border-radius: .65rem;
            font-weight: 600;
            padding: .55rem .95rem;
        }

        .payable-pay-card .btn-save {
            box-shadow: 0 8px 18px rgba(220, 38, 38, .22);
        }
    </style>
@endpush
