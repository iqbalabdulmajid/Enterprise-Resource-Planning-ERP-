@extends('layouts.app')

@section('content')
    <div class="row g-4 mb-4">
        <!-- Reconciled Statements Stats Card -->
        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm bg-light-success text-success h-100 p-4 transition-all">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-muted-success mb-1 fw-semibold text-uppercase" style="letter-spacing: .05em; font-size: 11px;">Reconciliation Completed</h6>
                        <h3 class="fw-bold mb-0 text-success">{{ $completedCount }} Dokumen</h3>
                    </div>
                    <div class="icon-box bg-success text-white rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                        <i class="ti ti-circle-check fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending Drafts Stats Card -->
        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm bg-light-warning text-warning h-100 p-4 transition-all">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-muted-warning mb-1 fw-semibold text-uppercase" style="letter-spacing: .05em; font-size: 11px;">Draft Reconciliations</h6>
                        <h3 class="fw-bold mb-0 text-warning">{{ $draftCount }} Dokumen</h3>
                    </div>
                    <div class="icon-box bg-warning text-white rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                        <i class="ti ti-file-text fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Create New Link Card -->
        <div class="col-md-12 col-xl-4">
            <div class="card border-0 shadow-sm bg-primary text-white h-100 p-4 d-flex align-items-center justify-content-center transition-all action-card" style="cursor: pointer;" onclick="window.location.href='{{ route('finance.bank-reconciliations.create') }}'">
                <div class="text-center">
                    <i class="ti ti-circle-plus fs-2 mb-2"></i>
                    <h6 class="mb-0 fw-bold">Mulai Rekonsiliasi Baru</h6>
                </div>
            </div>
        </div>
    </div>

    <div class="card reconciliation-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Rekonsiliasi Bank</h2>
                <p class="text-muted mb-0">Sesuaikan saldo pencatatan buku besar kas/bank dengan laporan rekening koran.</p>
            </div>
            <a class="btn btn-primary btn-add-statement" href="{{ route('finance.bank-reconciliations.create') }}">
                <i class="ti ti-plus me-1"></i>Buat Rekonsiliasi
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" data-datatable>
                <thead>
                    <tr>
                        <th>Akun Bank/Kas</th>
                        <th>Tanggal Laporan</th>
                        <th class="text-end">Saldo Koran (Bank)</th>
                        <th class="text-end">Saldo Buku Besar</th>
                        <th class="text-end">Selisih</th>
                        <th class="text-center">Status</th>
                        <th style="width: 180px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reconciliations as $rec)
                        <tr>
                            <td>
                                <div class="fw-semibold text-dark">{{ $rec->coa->name }}</div>
                                <span class="font-monospace text-muted small">{{ $rec->coa->code }}</span>
                            </td>
                            <td>{{ $rec->statement_date->format('d/m/Y') }}</td>
                            <td class="text-end font-monospace">Rp {{ number_format((float) $rec->statement_balance, 0, ',', '.') }}</td>
                            <td class="text-end font-monospace">Rp {{ number_format((float) $rec->ledger_balance, 0, ',', '.') }}</td>
                            <td class="text-end font-monospace">
                                @if (abs((float) $rec->difference) < 0.01)
                                    <span class="text-success fw-bold">Rp 0</span>
                                @else
                                    <span class="text-danger fw-bold">Rp {{ number_format((float) $rec->difference, 0, ',', '.') }}</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if ($rec->status === 'draft')
                                    <span class="badge bg-light-warning text-warning rounded-pill px-3 py-2 fw-semibold">DRAFT</span>
                                @else
                                    <span class="badge bg-light-success text-success rounded-pill px-3 py-2 fw-semibold">COMPLETED</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    @if ($rec->status === 'draft')
                                        <a class="btn btn-sm btn-action btn-outline-primary"
                                            href="{{ route('finance.bank-reconciliations.show', $rec) }}">Buka Workbench</a>
                                        <form action="{{ route('finance.bank-reconciliations.destroy', $rec) }}" method="POST"
                                            data-confirm-delete="true" data-confirm-title="Hapus Rekonsiliasi?"
                                            data-confirm-text="Draft rekonsiliasi untuk {{ $rec->coa->name }} pada tanggal {{ $rec->statement_date->format('d/m/Y') }} akan dihapus."
                                            data-confirm-button="Ya, hapus">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-action btn-outline-danger">Hapus</button>
                                        </form>
                                    @else
                                        <a class="btn btn-sm btn-action btn-outline-info"
                                            href="{{ route('finance.bank-reconciliations.show', $rec) }}">Lihat Detail</a>
                                    @endif
                                </div>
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
        .reconciliation-card .btn-add-statement {
            border-radius: .65rem;
            font-weight: 600;
            padding: .58rem .95rem;
            box-shadow: 0 8px 18px rgba(37, 99, 235, .22);
        }

        .reconciliation-card .btn-action {
            border-radius: .55rem;
            min-width: 60px;
            font-weight: 600;
        }

        .action-card {
            border: 1px solid transparent;
        }
        .action-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(37, 99, 235, 0.15) !important;
            background-color: #1d4ed8 !important;
        }

        .bg-light-success {
            background-color: rgba(16, 185, 129, 0.08) !important;
        }
        .text-muted-success {
            color: rgba(5, 150, 105, 0.7) !important;
        }
        .bg-light-warning {
            background-color: rgba(245, 158, 11, 0.08) !important;
        }
        .text-muted-warning {
            color: rgba(217, 119, 6, 0.7) !important;
        }
    </style>
@endpush
