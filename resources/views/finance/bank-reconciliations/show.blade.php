@extends('layouts.app')

@section('content')
    <div class="card reconciliation-show-card p-3 p-md-4 mb-4">
        <!-- Header Section -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Workbench Rekonsiliasi Bank</h2>
                <p class="text-muted mb-0">Sesuaikan mutasi kas/bank di buku besar Anda dengan laporan rekening koran bank.</p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('finance.bank-reconciliations.index') }}" class="btn btn-light btn-back">Kembali</a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <!-- Summary KPI Grid -->
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-5 g-3 mb-4">
            <!-- Bank Account Info -->
            <div class="col">
                <div class="info-tile h-100">
                    <span class="info-label">Akun Rekening</span>
                    <div class="info-value text-dark">{{ $reconciliation->coa->name }}</div>
                    <small class="text-muted font-monospace">{{ $reconciliation->coa->code }}</small>
                </div>
            </div>

            <!-- Statement Date -->
            <div class="col">
                <div class="info-tile h-100">
                    <span class="info-label">Tanggal Laporan</span>
                    <div class="info-value text-dark">{{ $reconciliation->statement_date->format('d F Y') }}</div>
                    <small class="text-muted">Statement Date</small>
                </div>
            </div>

            <!-- Statement Balance (Bank Koran) -->
            <div class="col">
                <div class="info-tile h-100">
                    <span class="info-label">Saldo Rekening Koran</span>
                    <div class="info-value text-info font-monospace">Rp {{ number_format((float) $reconciliation->statement_balance, 0, ',', '.') }}</div>
                    <small class="text-muted">Target Saldo Bank</small>
                </div>
            </div>

            <!-- Cleared Balance (ERP) -->
            <div class="col">
                <div class="info-tile h-100">
                    <span class="info-label">Saldo Klir (ERP)</span>
                    <div id="live-cleared-balance" class="info-value text-primary font-monospace">Rp 0</div>
                    <small class="text-muted">Kalkulasi Saldo ERP</small>
                </div>
            </div>

            <!-- Difference -->
            <div class="col">
                <div class="info-tile h-100">
                    <span class="info-label">Selisih (Difference)</span>
                    <div id="live-difference" class="info-value font-monospace">Rp 0</div>
                    <small id="diff-status-text" class="text-muted">Live update...</small>
                </div>
            </div>
        </div>

        <!-- Workbench Details: Live Toggles Form -->
        <form id="reconciliation-form" method="POST" action="{{ route('finance.bank-reconciliations.update', $reconciliation) }}">
            @csrf
            @method('PUT')

            <div class="row g-4 mb-4">
                <!-- Debits Column (Kas Masuk / Setoran) -->
                <div class="col-lg-6">
                    <div class="border rounded-3 p-3 bg-light-debits h-100">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="fw-bold mb-0 text-success"><i class="ti ti-arrow-down-left me-1"></i>Setoran & Penerimaan (Debet)</h5>
                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill font-monospace" id="debit-cleared-sum">Rp 0</span>
                        </div>
                        <div class="table-responsive bg-white rounded shadow-sm" style="max-height: 400px; overflow-y: auto;">
                            <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                                <thead>
                                    <tr class="table-light">
                                        <th style="width: 40px;" class="text-center">Klir</th>
                                        <th>Tanggal / No. Jurnal</th>
                                        <th>Deskripsi</th>
                                        <th class="text-end">Jumlah</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $hasDebits = false; @endphp
                                    @foreach ($reconciliation->items as $item)
                                        @if ((float) $item->journalItem->debit > 0)
                                            @php $hasDebits = true; @endphp
                                            <tr>
                                                <td class="text-center">
                                                    <input type="checkbox" name="cleared_items[]" value="{{ $item->id }}" 
                                                        data-debit="{{ (float) $item->journalItem->debit }}" 
                                                        data-credit="0" 
                                                        @checked($item->is_cleared) 
                                                        @disabled($reconciliation->status === 'completed')
                                                        class="form-check-input item-checkbox">
                                                </td>
                                                <td>
                                                    <span class="fw-bold text-dark">{{ $item->journalItem->journal->date->format('d/m/Y') }}</span>
                                                    <div class="text-muted small">{{ $item->journalItem->journal->number }}</div>
                                                </td>
                                                <td>
                                                    <div class="text-dark fw-medium text-wrap" style="max-width: 180px;">{{ $item->journalItem->journal->description }}</div>
                                                </td>
                                                <td class="text-end font-monospace fw-bold text-success">
                                                    Rp {{ number_format((float) $item->journalItem->debit, 0, ',', '.') }}
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                    @if (!$hasDebits)
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-4">Tidak ada mutasi penerimaan kas/debet.</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Credits Column (Kas Keluar / Penarikan) -->
                <div class="col-lg-6">
                    <div class="border rounded-3 p-3 bg-light-credits h-100">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="fw-bold mb-0 text-danger"><i class="ti ti-arrow-up-right me-1"></i>Penarikan & Pengeluaran (Kredit)</h5>
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill font-monospace" id="credit-cleared-sum">Rp 0</span>
                        </div>
                        <div class="table-responsive bg-white rounded shadow-sm" style="max-height: 400px; overflow-y: auto;">
                            <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                                <thead>
                                    <tr class="table-light">
                                        <th style="width: 40px;" class="text-center">Klir</th>
                                        <th>Tanggal / No. Jurnal</th>
                                        <th>Deskripsi</th>
                                        <th class="text-end">Jumlah</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $hasCredits = false; @endphp
                                    @foreach ($reconciliation->items as $item)
                                        @if ((float) $item->journalItem->credit > 0)
                                            @php $hasCredits = true; @endphp
                                            <tr>
                                                <td class="text-center">
                                                    <input type="checkbox" name="cleared_items[]" value="{{ $item->id }}" 
                                                        data-debit="0" 
                                                        data-credit="{{ (float) $item->journalItem->credit }}" 
                                                        @checked($item->is_cleared) 
                                                        @disabled($reconciliation->status === 'completed')
                                                        class="form-check-input item-checkbox">
                                                </td>
                                                <td>
                                                    <span class="fw-bold text-dark">{{ $item->journalItem->journal->date->format('d/m/Y') }}</span>
                                                    <div class="text-muted small">{{ $item->journalItem->journal->number }}</div>
                                                </td>
                                                <td>
                                                    <div class="text-dark fw-medium text-wrap" style="max-width: 180px;">{{ $item->journalItem->journal->description }}</div>
                                                </td>
                                                <td class="text-end font-monospace fw-bold text-danger">
                                                    Rp {{ number_format((float) $item->journalItem->credit, 0, ',', '.') }}
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                    @if (!$hasCredits)
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-4">Tidak ada mutasi pengeluaran kas/kredit.</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Notes Section -->
            <div class="row g-3 mb-4">
                <div class="col-12">
                    <label for="notes" class="form-label fw-bold">Keterangan / Catatan Rekonsiliasi</label>
                    <textarea name="notes" id="notes" rows="2" 
                        @disabled($reconciliation->status === 'completed')
                        placeholder="Tambahkan keterangan untuk rekonsiliasi ini..." class="form-control">{{ $reconciliation->notes }}</textarea>
                </div>
            </div>

            <!-- Actions Bar -->
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 border-top pt-3">
                <div>
                    @if ($reconciliation->status === 'draft')
                        <span class="badge bg-light-warning text-warning border border-warning rounded-pill px-3 py-2 fw-semibold">MODE DRAFT</span>
                    @else
                        <span class="badge bg-light-success text-success border border-success rounded-pill px-3 py-2 fw-semibold">MODE SELESAI</span>
                    @endif
                </div>

                <div class="d-flex gap-2">
                    @if ($reconciliation->status === 'draft')
                        <button type="submit" class="btn btn-outline-primary btn-save">
                            <i class="ti ti-device-floppy me-1"></i>Simpan Progress
                        </button>
                    @endif
        </form>

                    @if ($reconciliation->status === 'draft')
                        <!-- Completion Form -->
                        <form id="complete-form" method="POST" action="{{ route('finance.bank-reconciliations.complete', $reconciliation) }}">
                            @csrf
                            <button type="submit" id="complete-btn" class="btn btn-success text-white fw-bold btn-save px-3">
                                <i class="ti ti-circle-check me-1"></i>Selesaikan Rekonsiliasi
                            </button>
                        </form>
                    @endif
                </div>
            </div>
    </div>
@endsection

@push('styles')
    <style>
        .reconciliation-show-card .info-tile {
            border: 1px solid #e5eaf2;
            background: #fbfdff;
            border-radius: .8rem;
            padding: .85rem .95rem;
        }

        .reconciliation-show-card .info-label {
            display: block;
            font-size: .72rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: #64748b;
            font-weight: 700;
            margin-bottom: .3rem;
        }

        .reconciliation-show-card .info-value {
            font-size: .96rem;
            font-weight: 700;
        }

        .reconciliation-show-card .btn-back,
        .reconciliation-show-card .btn-save {
            border-radius: .65rem;
            font-weight: 600;
            padding: .55rem .95rem;
        }

        .bg-light-debits {
            background-color: #f0fdf4 !important;
            border-color: #bbf7d0 !important;
        }
        .bg-light-credits {
            background-color: #fef2f2 !important;
            border-color: #fecaca !important;
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const openingBalance = {{ $openingBalance }};
            const statementBalance = {{ (float) $reconciliation->statement_balance }};
            const status = "{{ $reconciliation->status }}";

            function formatCurrency(val) {
                const isNegative = val < 0;
                const absVal = Math.abs(val);
                const formatted = new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 0
                }).format(absVal);
                return isNegative ? '-' + formatted : formatted;
            }

            function calculateTotals() {
                let clearedDebits = 0;
                let clearedCredits = 0;

                document.querySelectorAll('.item-checkbox:checked').forEach(cb => {
                    clearedDebits += parseFloat(cb.getAttribute('data-debit') || 0);
                    clearedCredits += parseFloat(cb.getAttribute('data-credit') || 0);
                });

                const clearedBalance = openingBalance + clearedDebits - clearedCredits;
                const difference = statementBalance - clearedBalance;

                // Update UI elements
                const liveClearedBalanceEl = document.getElementById('live-cleared-balance');
                if (liveClearedBalanceEl) {
                    liveClearedBalanceEl.innerText = formatCurrency(clearedBalance);
                }

                const liveDifferenceEl = document.getElementById('live-difference');
                if (liveDifferenceEl) {
                    liveDifferenceEl.innerText = formatCurrency(difference);
                    if (Math.abs(difference) < 0.01) {
                        liveDifferenceEl.className = 'info-value text-success font-monospace';
                    } else {
                        liveDifferenceEl.className = 'info-value text-danger font-monospace';
                    }
                }

                const diffStatusTextEl = document.getElementById('diff-status-text');
                const completeBtn = document.getElementById('complete-btn');

                if (diffStatusTextEl) {
                    if (Math.abs(difference) < 0.01) {
                        diffStatusTextEl.innerHTML = '<span class="text-success fw-semibold"><i class="ti ti-circle-check-filled me-1"></i> Balance Cocok!</span>';
                        if (completeBtn) completeBtn.removeAttribute('disabled');
                    } else {
                        diffStatusTextEl.innerHTML = '<span class="text-danger fw-semibold"><i class="ti ti-alert-circle-filled me-1"></i> Selisih wajib Rp 0</span>';
                        if (completeBtn) completeBtn.setAttribute('disabled', 'true');
                    }
                }

                // Update badge totals
                const debitClearedSumEl = document.getElementById('debit-cleared-sum');
                if (debitClearedSumEl) {
                    debitClearedSumEl.innerText = formatCurrency(clearedDebits);
                }

                const creditClearedSumEl = document.getElementById('credit-cleared-sum');
                if (creditClearedSumEl) {
                    creditClearedSumEl.innerText = formatCurrency(clearedCredits);
                }
            }

            // Register checkbox change listeners
            document.querySelectorAll('.item-checkbox').forEach(cb => {
                cb.addEventListener('change', calculateTotals);
            });

            // Initial calculation
            calculateTotals();

            // Intercept complete form with sweetalert
            const completeForm = document.getElementById('complete-form');
            if (completeForm) {
                completeForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    Swal.fire({
                        title: 'Selesaikan Rekonsiliasi?',
                        text: 'Anda akan menandai dokumen rekonsiliasi bank ini sebagai selesai. Tindakan ini tidak dapat dibatalkan.',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#10b981',
                        cancelButtonColor: '#64748b',
                        confirmButtonText: 'Ya, Selesaikan!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            completeForm.submit();
                        }
                    });
                });
            }
        });
    </script>
@endpush
