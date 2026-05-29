@extends('layouts.app')

@section('content')
    <div class="card delivery-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Surat Jalan (Deliveries)</h2>
                <p class="text-muted mb-0">Kelola pengiriman barang ke customer berdasarkan Sales Order.</p>
            </div>
            <a href="{{ route('sales.deliveries.create') }}" class="btn btn-primary btn-action">
                <i class="ti ti-truck-delivery me-1"></i>Buat Surat Jalan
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
                    <th style="width: 160px;">Nomor DO</th>
                    <th>Customer</th>
                    <th>Gudang</th>
                    <th style="width: 120px;">Tanggal</th>
                    <th class="text-center" style="width: 120px;">Status</th>
                    <th class="text-center" style="width: 180px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($deliveries as $delivery)
                    <tr>
                        <td>
                            <span class="fw-bold text-dark">{{ $delivery->number }}</span>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $delivery->customer->name }}</div>
                            <span class="text-muted small">{{ $delivery->customer->code ?? '' }}</span>
                        </td>
                        <td class="text-muted">{{ $delivery->warehouse->name }}</td>
                        <td>{{ $delivery->date->format('d/m/Y') }}</td>
                        <td class="text-center">
                            @if ($delivery->status === 'completed')
                                <span class="badge bg-light-success text-success rounded-pill px-2 py-1 fw-bold fs-7">SELESAI</span>
                            @elseif ($delivery->status === 'shipped')
                                <span class="badge bg-light-info text-info rounded-pill px-2 py-1 fw-bold fs-7">DIKIRIM</span>
                            @elseif ($delivery->status === 'cancelled')
                                <span class="badge bg-light-danger text-danger rounded-pill px-2 py-1 fw-bold fs-7">BATAL</span>
                            @else
                                <span class="badge bg-light-warning text-warning rounded-pill px-2 py-1 fw-bold fs-7">DRAFT</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-flex align-items-center justify-content-center gap-2">
                                <a href="{{ route('sales.deliveries.show', $delivery) }}" class="btn btn-sm btn-icon btn-light-primary" title="Detail">
                                    <i class="ti ti-eye"></i>
                                </a>
                                @if ($delivery->status !== 'completed' && $delivery->status !== 'cancelled')
                                    <form action="{{ route('sales.deliveries.destroy', $delivery) }}" method="POST" class="d-inline">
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
                            <i class="ti ti-truck-off fs-2 d-block mb-2 opacity-50"></i>
                            Belum ada surat jalan. <a href="{{ route('sales.deliveries.create') }}">Buat sekarang</a>.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

@push('styles')
    <style>
        .delivery-card th {
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            color: #64748b;
            font-weight: 700;
        }
        .delivery-card .btn-action {
            border-radius: .55rem;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(37,99,235,.15);
        }
    </style>
@endpush
