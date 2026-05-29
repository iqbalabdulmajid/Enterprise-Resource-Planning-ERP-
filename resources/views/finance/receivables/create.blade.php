@extends('layouts.app')

@section('content')
    <div class="card receivable-pay-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Catat Pembayaran Masuk</h2>
                <p class="text-muted mb-0">Catat penerimaan kas/bank untuk pelunasan piutang invoice.</p>
            </div>
            <a href="{{ route('finance.receivables.index') }}" class="btn btn-light btn-back">
                <i class="ti ti-arrow-left me-1"></i>Kembali
            </a>
        </div>

        <div class="row g-4">
            <!-- Invoice Info Summary Card -->
            <div class="col-md-4">
                <div class="p-3 border rounded-3 bg-light-subtle h-100">
                    <h4 class="fw-semibold mb-3 pb-2 border-bottom">Informasi Invoice</h4>
                    <div class="mb-2.5">
                        <span class="text-muted small d-block text-uppercase fw-bold">Nomor Invoice</span>
                        <span class="fw-bold text-dark fs-6">{{ $invoice->number }}</span>
                    </div>
                    <div class="mb-2.5">
                        <span class="text-muted small d-block text-uppercase fw-bold">Customer</span>
                        <span class="fw-semibold text-dark">{{ $invoice->customer->name }}</span>
                    </div>
                    <div class="mb-2.5">
                        <span class="text-muted small d-block text-uppercase fw-bold">Tanggal Invoice</span>
                        <span class="text-dark">{{ $invoice->date->format('d M Y') }}</span>
                    </div>
                    <div class="mb-2.5">
                        <span class="text-muted small d-block text-uppercase fw-bold">Total Tagihan</span>
                        <span class="text-dark fw-semibold">Rp {{ number_format($invoice->total_amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="mb-2.5 p-2 bg-primary-subtle rounded text-primary">
                        <span class="text-primary-emphasis small d-block text-uppercase fw-bold">Sisa Tagihan Outstanding</span>
                        <span class="fw-bold fs-5">Rp {{ number_format($invoice->remaining_amount, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Payment Input Form -->
            <div class="col-md-8">
                <form method="POST" action="{{ route('finance.receivables.store', $invoice) }}" class="row g-3">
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
                        <label class="form-label">Setor ke Rekening (Kas/Bank)</label>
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
                        <input type="number" name="amount" value="{{ old('amount', $invoice->remaining_amount) }}"
                            step="0.01" min="0.01" max="{{ $invoice->remaining_amount }}"
                            class="form-control text-start fw-bold fs-5 @error('amount') is-invalid @enderror" required>
                        @error('amount')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text text-muted">Jumlah tidak boleh melebihi sisa tagihan (Rp {{ number_format($invoice->remaining_amount, 0, ',', '.') }}).</div>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Keterangan / Narration</label>
                        <input type="text" name="description" value="{{ old('description', 'Penerimaan Pembayaran Invoice ' . $invoice->number) }}"
                            class="form-control @error('description') is-invalid @enderror" placeholder="Keterangan transaksi">
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 d-flex gap-2 flex-wrap pt-3">
                        <button type="submit" class="btn btn-primary btn-save">
                            <i class="ti ti-device-floppy me-1"></i>Simpan Pembayaran
                        </button>
                        <a href="{{ route('finance.receivables.index') }}" class="btn btn-light btn-cancel">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .receivable-pay-card .form-label {
            font-size: .78rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: #64748b;
            font-weight: 700;
            margin-bottom: .4rem;
        }

        .receivable-pay-card .form-control,
        .receivable-pay-card .form-select {
            border: 1px solid #dbe3ef;
            border-radius: .65rem;
            min-height: 42px;
        }

        .receivable-pay-card .form-control:focus,
        .receivable-pay-card .form-select:focus {
            border-color: #bfd3ff;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
        }

        .receivable-pay-card .btn-back,
        .receivable-pay-card .btn-save,
        .receivable-pay-card .btn-cancel {
            border-radius: .65rem;
            font-weight: 600;
            padding: .55rem .95rem;
        }

        .receivable-pay-card .btn-save {
            box-shadow: 0 8px 18px rgba(37, 99, 235, .22);
        }
    </style>
@endpush
