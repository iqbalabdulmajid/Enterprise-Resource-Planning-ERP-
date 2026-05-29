@extends('layouts.app')

@section('content')
    <div class="card ledger-card p-3 p-md-4 mb-4">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <span class="text-primary fw-bold text-uppercase fs-7 letter-spacing-1">Buku Besar / Ledger</span>
                <h2 class="mb-1 fw-semibold">{{ $coa->code }} - {{ $coa->name }}</h2>
                <p class="text-muted mb-0">Rincian mutasi transaksi dan saldo berjalan akun ini.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('finance.coas.export-ledger', ['coa' => $coa->id, 'start_date' => $startDate, 'end_date' => $endDate, 'format' => 'csv']) }}" class="btn btn-outline-success">
                    <i class="ti ti-download me-1"></i>Ekspor CSV
                </a>
                <a href="{{ route('finance.coas.export-ledger', ['coa' => $coa->id, 'start_date' => $startDate, 'end_date' => $endDate, 'format' => 'excel']) }}" class="btn btn-success text-white">
                    <i class="ti ti-file-spreadsheet me-1"></i>Ekspor Excel
                </a>
                <a href="{{ route('finance.coas.index') }}" class="btn btn-light btn-back">
                    <i class="ti ti-arrow-left me-1"></i>Kembali ke COA
                </a>
            </div>
        </div>

        <!-- Account Info Blocks -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="info-block p-3 border rounded-3 bg-light-subtle">
                    <div class="text-muted small mb-1 text-uppercase fw-bold">Tipe Akun</div>
                    <div class="fw-semibold fs-5 text-dark">
                        @php
                            $typeLabels = [
                                'asset' => 'Aset / Aktiva',
                                'liability' => 'Kewajiban / Pasiva',
                                'equity' => 'Ekuitas / Modal',
                                'revenue' => 'Pendapatan',
                                'expense' => 'Beban / Biaya',
                            ];
                            echo $typeLabels[$coa->type] ?? ucfirst($coa->type);
                        @endphp
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-block p-3 border rounded-3 bg-light-subtle">
                    <div class="text-muted small mb-1 text-uppercase fw-bold">Saldo Normal</div>
                    <div class="fw-semibold fs-5 text-dark">
                        {{ $isDebitBalance ? 'Debit' : 'Kredit' }}
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-block p-3 border rounded-3 bg-primary-subtle text-primary">
                    <div class="text-primary-emphasis small mb-1 text-uppercase fw-bold">Saldo Akhir</div>
                    <div class="fw-bold fs-5">
                        Rp {{ number_format(abs($endingBalance), 0, ',', '.') }}
                        <span class="fs-7 fw-normal">({{ $endingBalance >= 0 ? ($isDebitBalance ? 'D' : 'K') : ($isDebitBalance ? 'K' : 'D') }})</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Form -->
        <form method="GET" action="{{ route('finance.coas.show', $coa) }}" class="row g-3 align-items-end border-bottom pb-4 mb-4">
            <div class="col-md-4">
                <label class="form-label text-muted small fw-bold">Tanggal Mulai</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label text-muted small fw-bold">Tanggal Selesai</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="form-control">
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-fill">
                    <i class="ti ti-filter me-1"></i>Filter
                </button>
                <a href="{{ route('finance.coas.show', $coa) }}" class="btn btn-outline-secondary">
                    Reset
                </a>
            </div>
        </form>

        <!-- Ledger Entries Table -->
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 120px;">Tanggal</th>
                        <th style="width: 160px;">Nomor Jurnal</th>
                        <th>Keterangan</th>
                        <th class="text-end" style="width: 160px;">Debit</th>
                        <th class="text-end" style="width: 160px;">Kredit</th>
                        <th class="text-end" style="width: 180px;">Saldo Berjalan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($entries as $entry)
                        <tr>
                            <td>{{ date('d/m/Y', strtotime($entry['date'])) }}</td>
                            <td>
                                <a href="{{ route('finance.journals.show', ['journal' => \App\Modules\Finance\Models\Journal::where('number', $entry['number'])->first()->id ?? 0]) }}" class="fw-bold text-primary text-decoration-none">
                                    {{ $entry['number'] }}
                                </a>
                            </td>
                            <td>
                                <span class="text-dark">{{ $entry['description'] ?? '-' }}</span>
                            </td>
                            <td class="text-end font-monospace text-success">
                                {{ $entry['debit'] > 0 ? 'Rp ' . number_format($entry['debit'], 0, ',', '.') : '-' }}
                            </td>
                            <td class="text-end font-monospace text-danger">
                                {{ $entry['credit'] > 0 ? 'Rp ' . number_format($entry['credit'], 0, ',', '.') : '-' }}
                            </td>
                            <td class="text-end font-monospace fw-semibold text-dark">
                                Rp {{ number_format(abs($entry['balance']), 0, ',', '.') }}
                                <span class="text-muted small" style="font-size: 10px;">({{ $entry['balance'] >= 0 ? ($isDebitBalance ? 'D' : 'K') : ($isDebitBalance ? 'K' : 'D') }})</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                <i class="ti ti-info-circle fs-3 mb-2 d-block"></i>
                                Tidak ada transaksi untuk rentang waktu ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .ledger-card .btn-back {
            border-radius: .65rem;
            font-weight: 600;
            padding: .55rem .95rem;
        }

        .ledger-card .info-block {
            transition: all 0.2s ease-in-out;
        }

        .ledger-card .info-block:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .ledger-card .form-control {
            border: 1px solid #dbe3ef;
            border-radius: .65rem;
            min-height: 40px;
        }

        .ledger-card .form-control:focus {
            border-color: #bfd3ff;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
        }

        .ledger-card .btn-primary {
            border-radius: .65rem;
            font-weight: 600;
            padding: .55rem .95rem;
            box-shadow: 0 4px 12px rgba(37, 99, 235, .2);
        }

        .ledger-card .btn-outline-secondary {
            border-radius: .65rem;
            font-weight: 600;
            padding: .55rem .95rem;
        }

        .ledger-card th {
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            color: #64748b;
            font-weight: 700;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 12px;
        }

        .ledger-card td {
            padding-top: 14px;
            padding-bottom: 14px;
            border-bottom: 1px solid #f1f5f9;
        }

        .letter-spacing-1 {
            letter-spacing: 0.1em;
        }
    </style>
@endpush
