@extends('layouts.app')

@section('content')
    <div class="card transfer-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Transfer Stok</h2>
                <p class="text-muted mb-0">Kelola perpindahan barang fisik antar gudang penyimpanan.</p>
            </div>
            <a class="btn btn-primary btn-add-transfer" href="{{ route('inventory.transfers.create') }}">
                <i class="ti ti-plus me-1"></i>Tambah Transfer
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
                    <th>Nomor</th>
                    <th>Gudang Asal</th>
                    <th>Gudang Tujuan</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th style="width: 220px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transfers as $transfer)
                    <tr>
                        <td class="fw-semibold">{{ $transfer->number }}</td>
                        <td>{{ $transfer->sourceWarehouse->name }}</td>
                        <td>{{ $transfer->destinationWarehouse->name }}</td>
                        <td>{{ $transfer->date->format('d/m/Y') }}</td>
                        <td>
                            @php
                                $statusClass = match($transfer->status) {
                                    'draft' => 'bg-light-secondary text-secondary',
                                    'completed' => 'bg-light-success text-success',
                                    'cancelled' => 'bg-light-danger text-danger',
                                    default => 'bg-light-secondary text-secondary'
                                };
                            @endphp
                            <span class="badge {{ $statusClass }} rounded-pill px-2.5 py-1.5 fw-semibold text-uppercase">
                                {{ $transfer->status }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1.5 flex-wrap">
                                <a href="{{ route('inventory.transfers.show', $transfer) }}" class="btn btn-sm btn-action btn-outline-info">Detail</a>
                                @if ($transfer->status === 'draft')
                                    <a href="{{ route('inventory.transfers.edit', $transfer) }}" class="btn btn-sm btn-action btn-outline-primary">Edit</a>
                                    <form action="{{ route('inventory.transfers.complete', $transfer) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-action btn-outline-success">Selesai</button>
                                    </form>
                                    <form action="{{ route('inventory.transfers.destroy', $transfer) }}" method="POST"
                                        data-confirm-delete="true" data-confirm-title="Hapus transfer?"
                                        data-confirm-text="Dokumen transfer {{ $transfer->number }} akan dihapus secara permanen."
                                        data-confirm-button="Ya, hapus">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-action btn-outline-danger">Delete</button>
                                    </form>
                                @endif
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
        .transfer-card .btn-add-transfer {
            border-radius: .65rem;
            font-weight: 600;
            padding: .58rem .95rem;
            box-shadow: 0 8px 18px rgba(37, 99, 235, .22);
        }
        .transfer-card .btn-action {
            border-radius: .55rem;
            min-width: 58px;
            font-weight: 600;
        }
        .transfer-card .badge {
            letter-spacing: .02em;
            font-size: .72rem;
        }
    </style>
@endpush
