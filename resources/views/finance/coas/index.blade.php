@extends('layouts.app')

@section('content')
    <div class="card coa-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Daftar Akun (Chart of Accounts)</h2>
                <p class="text-muted mb-0">Kelola master rekening / akun akuntansi untuk pembukuan sistem.</p>
            </div>
            <a class="btn btn-primary btn-add-coa" href="{{ route('finance.coas.create') }}">
                <i class="ti ti-plus me-1"></i>Tambah Akun
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <table class="table table-hover align-middle mb-0" data-datatable>
            <thead>
                <tr>
                    <th style="width: 120px;">Kode</th>
                    <th>Nama Akun</th>
                    <th>Tipe Akun</th>
                    <th>Induk Akun</th>
                    <th class="text-center" style="width: 100px;">Status</th>
                    <th class="text-center" style="width: 220px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($coas as $coa)
                    <tr>
                        <td class="fw-bold text-primary">{{ $coa->code }}</td>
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
                            @if ($coa->parent)
                                <span class="text-muted small">{{ $coa->parent->code }} - {{ $coa->parent->name }}</span>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if ($coa->status === 'active')
                                <span class="badge bg-light-success text-success rounded-pill px-2.5 py-1 fw-bold fs-7">AKTIF</span>
                            @else
                                <span class="badge bg-light-secondary text-secondary rounded-pill px-2.5 py-1 fw-bold fs-7">NON-AKTIF</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-flex gap-1 justify-content-center flex-wrap">
                                <a href="{{ route('finance.coas.show', $coa) }}" class="btn btn-sm btn-action btn-outline-info">Buku Besar</a>
                                <a href="{{ route('finance.coas.edit', $coa) }}" class="btn btn-sm btn-action btn-outline-primary">Edit</a>
                                <form action="{{ route('finance.coas.destroy', $coa) }}" method="POST"
                                    data-confirm-delete="true" data-confirm-title="Hapus akun?"
                                    data-confirm-text="Akun {{ $coa->code }} - {{ $coa->name }} akan dihapus secara permanen."
                                    data-confirm-button="Ya, hapus">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-action btn-outline-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection

@push('styles')
    <style>
        .coa-card .btn-add-coa {
            border-radius: .65rem;
            font-weight: 600;
            padding: .58rem .95rem;
            box-shadow: 0 8px 18px rgba(37, 99, 235, .22);
        }
        .coa-card .btn-action {
            border-radius: .55rem;
            min-width: 58px;
            font-weight: 600;
        }
        .coa-card .badge {
            letter-spacing: .02em;
        }
    </style>
@endpush
