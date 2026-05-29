@extends('layouts.app')

@section('content')
    <div class="card warehouse-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Master Warehouses (Gudang)</h2>
                <p class="text-muted mb-0">Kelola lokasi penyimpanan inventaris barang.</p>
            </div>
            <a class="btn btn-primary btn-add-warehouse" href="{{ route('master.warehouses.create') }}">
                <i class="ti ti-plus me-1"></i>Tambah Gudang
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-hover align-middle mb-0" data-datatable>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Gudang</th>
                    <th>Alamat</th>
                    <th>Deskripsi</th>
                    <th>Status</th>
                    <th style="width: 180px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($warehouses as $warehouse)
                    <tr>
                        <td>{{ $warehouse->code }}</td>
                        <td>{{ $warehouse->name }}</td>
                        <td>{{ $warehouse->address ?? '-' }}</td>
                        <td>{{ $warehouse->description ?? '-' }}</td>
                        <td>
                            <span
                                class="badge rounded-pill px-3 py-2 fw-semibold {{ $warehouse->status === 'active' ? 'bg-light-success text-success' : 'bg-light-secondary text-secondary' }}">
                                {{ strtoupper($warehouse->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a class="btn btn-sm btn-action btn-outline-info"
                                    href="{{ route('master.warehouses.show', $warehouse) }}">Show</a>
                                <a class="btn btn-sm btn-action btn-outline-primary"
                                    href="{{ route('master.warehouses.edit', $warehouse) }}">Edit</a>
                                <form action="{{ route('master.warehouses.destroy', $warehouse) }}" method="POST"
                                    data-confirm-delete="true" data-confirm-title="Hapus gudang ini?"
                                    data-confirm-text="Gudang {{ $warehouse->name }} akan dihapus secara permanen."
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
        .warehouse-card .btn-add-warehouse {
            border-radius: .65rem;
            font-weight: 600;
            padding: .58rem .95rem;
            box-shadow: 0 8px 18px rgba(37, 99, 235, .22);
        }

        .warehouse-card .btn-action {
            border-radius: .55rem;
            min-width: 64px;
            font-weight: 600;
        }

        .warehouse-card .badge {
            letter-spacing: .02em;
            font-size: .72rem;
        }

        @media (max-width: 768px) {
            .warehouse-card .btn-add-warehouse {
                width: 100%;
                justify-content: center;
                display: inline-flex;
                align-items: center;
            }

            .warehouse-card .btn-action {
                min-width: 56px;
                padding-left: .5rem;
                padding-right: .5rem;
            }
        }
    </style>
@endpush
