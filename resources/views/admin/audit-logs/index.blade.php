@extends('layouts.app')

@section('content')
    <!-- Header Banner -->
    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="card border-0 overflow-hidden position-relative" style="background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); box-shadow: 0 10px 30px rgba(2, 132, 199, 0.15);">
                <div class="card-body p-4 p-md-5 position-relative z-index-1 text-white">
                    <span class="badge bg-white/20 text-white rounded-pill px-3 py-1 mb-3 text-uppercase fw-bold letter-spacing-1" style="backdrop-filter: blur(10px); background: rgba(255,255,255,0.15);">Akses Kontrol</span>
                    <h2 class="fw-bold text-white mb-2 fs-1">Audit Logs Keamanan</h2>
                    <p class="mb-0 text-white-50 fs-5 max-w-2xl">Log aktivitas sistem terpusat untuk melacak tindakan user, log masuk staf, mutasi data, dan perubahan pengaturan keamanan.</p>
                </div>
                <div class="position-absolute end-0 bottom-0 opacity-10 translate-middle-y me-5 d-none d-lg-block">
                    <i class="ti ti-file-search text-white" style="font-size: 180px;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Audit logs table -->
    <div class="card border-0 shadow-sm p-4">
        <h5 class="fw-bold mb-3 text-dark border-bottom pb-2">Log Aktivitas Staf</h5>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" data-datatable>
                <thead>
                    <tr>
                        <th style="width: 170px;">Waktu Kejadian</th>
                        <th style="width: 180px;">Pengguna (User)</th>
                        <th style="width: 160px;">Event / Tindakan</th>
                        <th>Keterangan Aksi</th>
                        <th style="width: 120px;">IP Address</th>
                        <th style="width: 180px;">User Agent</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        <tr>
                            <td class="text-muted small">
                                {{ $log->created_at->format('d/m/Y H:i:s') }}
                                <br>
                                <small class="text-muted-light">{{ $log->created_at->diffForHumans() }}</small>
                            </td>
                            <td>
                                @if ($log->user)
                                    <div class="fw-bold text-dark">{{ $log->user->name }}</div>
                                    <small class="text-muted">{{ $log->user->email }}</small>
                                @else
                                    <span class="text-muted italic">Sistem Otomatis</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $eventColor = match($log->event) {
                                        'LOGIN' => 'success',
                                        'CREATE_USER', 'CREATE_SALES_ORDER' => 'primary',
                                        'UPDATE_SETTINGS', 'UPDATE_USER' => 'warning',
                                        'DELETE_USER' => 'danger',
                                        'STOCK_TRANSFER' => 'info',
                                        'POST_JOURNAL' => 'teal',
                                        default => 'secondary'
                                    };
                                @endphp
                                @if ($eventColor === 'teal')
                                    <span class="badge rounded-pill px-2.5 py-1 fw-bold fs-7" style="color: #0f766e; background: rgba(13, 148, 136, 0.08);">
                                        {{ $log->event }}
                                    </span>
                                @else
                                    <span class="badge bg-light-{{ $eventColor }} text-{{ $eventColor }} rounded-pill px-2.5 py-1 fw-bold fs-7">
                                        {{ $log->event }}
                                    </span>
                                @endif
                            </td>
                            <td class="text-dark small lh-base">{{ $log->description }}</td>
                            <td><span class="font-monospace text-dark small">{{ $log->ip_address ?? '—' }}</span></td>
                            <td class="text-muted small text-truncate" style="max-width: 180px;" title="{{ $log->user_agent }}">
                                {{ $log->user_agent ?? '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="ti ti-inbox fs-1 d-block mb-2 opacity-40"></i>
                                Belum ada log aktivitas tercatat.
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
        .card {
            border: 1px solid #e5eaf2 !important;
            border-radius: 12px !important;
        }
        .table th {
            text-transform: uppercase;
            font-size: 0.72rem;
            letter-spacing: 0.05em;
            color: #64748b;
            font-weight: 700;
        }
        .text-muted-light {
            font-size: 0.65rem;
            color: #94a3b8;
        }
        .bg-light-primary {
            background-color: rgba(37, 99, 235, 0.08) !important;
        }
        .bg-light-info {
            background-color: rgba(6, 182, 212, 0.08) !important;
        }
        .bg-light-warning {
            background-color: rgba(245, 158, 11, 0.08) !important;
        }
        .bg-light-success {
            background-color: rgba(16, 185, 129, 0.08) !important;
        }
        .bg-light-danger {
            background-color: rgba(239, 68, 68, 0.08) !important;
        }
        .bg-light-secondary {
            background-color: rgba(100, 116, 139, 0.08) !important;
        }
        .text-primary {
            color: #2563eb !important;
        }
        .text-info {
            color: #0891b2 !important;
        }
        .text-warning {
            color: #d97706 !important;
        }
        .text-success {
            color: #059669 !important;
        }
        .text-danger {
            color: #dc2626 !important;
        }
        .text-secondary {
            color: #475569 !important;
        }
    </style>
@endpush
