@extends('layouts.app')

@php
    $coas = \App\Modules\Finance\Models\Coa::query()
        ->where('status', 'active')
        ->orderBy('code')
        ->get();
    $journalService = app(\App\Modules\Finance\Services\JournalService::class);
@endphp

@section('content')
    <div class="card ledger-index-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Buku Besar (General Ledger)</h2>
                <p class="text-muted mb-0">Pilih akun di bawah ini untuk melihat rincian mutasi transaksi dan saldo berjalan secara mendalam.</p>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" data-datatable>
                <thead>
                    <tr>
                        <th style="width: 150px;">Kode Akun</th>
                        <th>Nama Akun</th>
                        <th>Tipe Akun</th>
                        <th>Normal Balance</th>
                        <th class="text-end" style="width: 220px;">Saldo Akhir</th>
                        <th class="text-center" style="width: 180px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($coas as $coa)
                        @php
                            $ledgerData = $journalService->getLedgerForCoa($coa);
                            $endingBalance = $ledgerData['ending_balance'];
                            $isDebitBalance = $ledgerData['is_debit_balance'];
                        @endphp
                        <tr>
                            <td class="fw-bold text-primary font-monospace">{{ $coa->code }}</td>
                            <td>
                                <span class="fw-semibold text-dark">{{ $coa->name }}</span>
                            </td>
                            <td>
                                @php
                                    $typeLabels = [
                                        'asset' => 'Aset / Aktiva',
                                        'liability' => 'Kewajiban / Pasiva',
                                        'equity' => 'Ekuitas / Modal',
                                        'revenue' => 'Pendapatan',
                                        'expense' => 'Beban / Biaya',
                                    ];
                                    $typeColors = [
                                        'asset' => 'primary',
                                        'liability' => 'warning',
                                        'equity' => 'info',
                                        'revenue' => 'success',
                                        'expense' => 'danger',
                                    ];
                                    $label = $typeLabels[$coa->type] ?? $coa->type;
                                    $color = $typeColors[$coa->type] ?? 'secondary';
                                @endphp
                                <span class="badge bg-light-{{ $color }} text-{{ $color }} rounded-pill px-2.5 py-1.5 fw-semibold text-uppercase" style="font-size: 11px;">
                                    {{ $label }}
                                </span>
                            </td>
                            <td>
                                <span class="text-muted small fw-semibold">{{ $isDebitBalance ? 'DEBIT' : 'KREDIT' }}</span>
                            </td>
                            <td class="text-end font-monospace fw-bold text-dark">
                                Rp {{ number_format(abs($endingBalance), 0, ',', '.') }}
                                <span class="text-muted small fw-normal" style="font-size: 11px;">
                                    ({{ $endingBalance >= 0 ? ($isDebitBalance ? 'D' : 'K') : ($isDebitBalance ? 'K' : 'D') }})
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('finance.coas.show', $coa) }}" class="btn btn-sm btn-action btn-outline-primary px-3">
                                    <i class="ti ti-book-2 me-1"></i>Lihat Ledger
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .ledger-index-card .btn-action {
            border-radius: .55rem;
            font-weight: 600;
        }
        .ledger-index-card th {
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            color: #64748b;
            font-weight: 700;
        }
    </style>
@endpush
