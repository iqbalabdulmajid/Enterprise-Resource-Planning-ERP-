@extends('layouts.app')

@section('content')
    <div class="card journal-show-card p-3 p-md-4 mb-4">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <span class="text-primary fw-bold text-uppercase fs-7 letter-spacing-1">Detail Jurnal Umum</span>
                <h2 class="mb-1 fw-semibold">{{ $journal->number }}</h2>
                <p class="text-muted mb-0">Rincian jurnal pembukuan ganda.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('finance.journals.index') }}" class="btn btn-light btn-back">
                    <i class="ti ti-arrow-left me-1"></i>Kembali
                </a>
            </div>
        </div>

        <!-- Metadata Section -->
        <div class="row g-3 mb-4 border-bottom pb-4">
            <div class="col-md-3">
                <div class="text-muted small text-uppercase fw-bold mb-1">Tanggal Transaksi</div>
                <div class="fw-semibold text-dark fs-6">{{ $journal->date->format('d F Y') }}</div>
            </div>
            <div class="col-md-3">
                <div class="text-muted small text-uppercase fw-bold mb-1">Status</div>
                <div>
                    @if ($journal->status === 'posted')
                        <span class="badge bg-light-success text-success rounded-pill px-2.5 py-1 fw-bold fs-7">POSTED</span>
                    @else
                        <span class="badge bg-light-secondary text-secondary rounded-pill px-2.5 py-1 fw-bold fs-7">DRAFT</span>
                    @endif
                </div>
            </div>
            <div class="col-md-3">
                <div class="text-muted small text-uppercase fw-bold mb-1">Referensi</div>
                <div class="fw-semibold text-dark fs-6">
                    @if ($journal->reference_type)
                        <span class="badge bg-light-primary text-primary rounded px-2 py-1 fs-7">
                            {{ strtoupper($journal->reference_type) }} #{{ $journal->reference_id }}
                        </span>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </div>
            </div>
            <div class="col-md-3">
                <div class="text-muted small text-uppercase fw-bold mb-1">Total Nilai</div>
                <div class="fw-bold text-dark fs-6">
                    Rp {{ number_format($journal->items->sum('debit'), 0, ',', '.') }}
                </div>
            </div>
            <div class="col-12 mt-3">
                <div class="text-muted small text-uppercase fw-bold mb-1">Deskripsi / Keterangan</div>
                <div class="text-dark bg-light p-3 rounded-3">{{ $journal->description ?? '-' }}</div>
            </div>
        </div>

        <!-- Ledger/Journal Item Breakdown -->
        <h4 class="mb-3 fw-semibold">Rincian Baris Jurnal</h4>
        <div class="table-responsive">
            <table class="table table-bordered align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 150px;">Kode Akun</th>
                        <th>Nama Rekening (COA)</th>
                        <th class="text-end" style="width: 220px;">Debit</th>
                        <th class="text-end" style="width: 220px;">Kredit</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($journal->items as $item)
                        <tr>
                            <td class="fw-bold text-primary font-monospace">{{ $item->coa->code }}</td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $item->coa->name }}</div>
                                <span class="text-muted small text-uppercase" style="font-size: 10px;">{{ $item->coa->type }}</span>
                            </td>
                            <td class="text-end font-monospace text-success">
                                {{ $item->debit > 0 ? 'Rp ' . number_format($item->debit, 0, ',', '.') : '-' }}
                            </td>
                            <td class="text-end font-monospace text-danger">
                                {{ $item->credit > 0 ? 'Rp ' . number_format($item->credit, 0, ',', '.') : '-' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="table-light fw-bold font-monospace">
                        <td colspan="2" class="text-end">Total:</td>
                        <td class="text-end text-success">Rp {{ number_format($journal->items->sum('debit'), 0, ',', '.') }}</td>
                        <td class="text-end text-danger">Rp {{ number_format($journal->items->sum('credit'), 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .journal-show-card .btn-back {
            border-radius: .65rem;
            font-weight: 600;
            padding: .55rem .95rem;
        }

        .journal-show-card th {
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            color: #64748b;
            font-weight: 700;
            padding: 12px;
        }

        .journal-show-card td {
            padding: 14px 12px;
        }

        .letter-spacing-1 {
            letter-spacing: 0.1em;
        }
    </style>
@endpush
