@extends('layouts.app')

@section('content')
    <div class="card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Retur Pembelian</h2>
                <p class="text-muted mb-0">Kelola pengembalian barang ke supplier. Stok akan dikurangi saat retur diselesaikan.</p>
            </div>
            <a href="{{ route('procurement.returns.create') }}" class="btn btn-primary btn-action">
                <i class="ti ti-arrow-forward-up me-1"></i>Buat Retur Pembelian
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
                    <th style="width: 200px;">Nomor Retur</th>
                    <th>Supplier</th>
                    <th>Gudang</th>
                    <th style="width: 120px;">Tanggal</th>
                    <th class="text-center" style="width: 120px;">Status</th>
                    <th class="text-center" style="width: 180px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($returns as $return)
                    <tr>
                        <td><span class="fw-bold text-dark">{{ $return->number }}</span></td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $return->supplier->name }}</div>
                        </td>
                        <td class="text-muted">{{ $return->warehouse->name }}</td>
                        <td>{{ $return->date->format('d/m/Y') }}</td>
                        <td class="text-center">
                            @if ($return->status === 'completed')
                                <span class="badge bg-light-success text-success rounded-pill px-2 py-1 fw-bold fs-7">SELESAI</span>
                            @elseif ($return->status === 'confirmed')
                                <span class="badge bg-light-info text-info rounded-pill px-2 py-1 fw-bold fs-7">DIKONFIRMASI</span>
                            @else
                                <span class="badge bg-light-warning text-warning rounded-pill px-2 py-1 fw-bold fs-7">DRAFT</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-flex align-items-center justify-content-center gap-2">
                                <a href="{{ route('procurement.returns.show', $return) }}" class="btn btn-sm btn-icon btn-light-primary" title="Detail">
                                    <i class="ti ti-eye"></i>
                                </a>
                                @if ($return->status !== 'completed')
                                    <form action="{{ route('procurement.returns.destroy', $return) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-icon btn-light-danger" title="Hapus" data-confirm-delete="true">
                                            <i class="ti ti-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="ti ti-arrow-forward-up fs-2 d-block mb-2 opacity-50"></i>
                            Belum ada retur pembelian.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

@push('styles')
<style>
    .btn-action { border-radius: .55rem; font-weight: 600; box-shadow: 0 4px 12px rgba(37,99,235,.15); }
    table thead th { text-transform: uppercase; font-size: .75rem; letter-spacing: .05em; color: #64748b; font-weight: 700; }
</style>
@endpush
