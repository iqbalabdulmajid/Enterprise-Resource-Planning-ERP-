@extends('layouts.app')

@section('content')
    <div class="card supplier-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Master Suppliers</h2>
                <p class="text-muted mb-0">Kelola data vendor pemasok untuk kebutuhan pengadaan (procurement) dan stok.</p>
            </div>
            <a class="btn btn-primary btn-add-supplier" href="{{ route('master.suppliers.create') }}">
                <i class="ti ti-plus me-1"></i>Tambah Supplier
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-hover align-middle mb-0" data-datatable>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Supplier</th>
                    <th>PIC (Kontak)</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th>Status</th>
                    <th style="width: 180px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($suppliers as $supplier)
                    <tr>
                        <td>{{ $supplier->code }}</td>
                        <td>{{ $supplier->name }}</td>
                        <td>{{ $supplier->contact ?? '-' }}</td>
                        <td>{{ $supplier->email ?? '-' }}</td>
                        <td>{{ $supplier->phone ?? '-' }}</td>
                        <td>
                            <span
                                class="badge rounded-pill px-3 py-2 fw-semibold {{ $supplier->status === 'active' ? 'bg-light-success text-success' : 'bg-light-secondary text-secondary' }}">
                                {{ strtoupper($supplier->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a class="btn btn-sm btn-action btn-outline-info"
                                    href="{{ route('master.suppliers.show', $supplier) }}">Show</a>
                                <a class="btn btn-sm btn-action btn-outline-primary"
                                    href="{{ route('master.suppliers.edit', $supplier) }}">Edit</a>
                                <form action="{{ route('master.suppliers.destroy', $supplier) }}" method="POST"
                                    data-confirm-delete="true" data-confirm-title="Hapus supplier ini?"
                                    data-confirm-text="Supplier {{ $supplier->name }} akan dihapus secara permanen."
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
        .supplier-card .btn-add-supplier {
            border-radius: .65rem;
            font-weight: 600;
            padding: .58rem .95rem;
            box-shadow: 0 8px 18px rgba(37, 99, 235, .22);
        }

        .supplier-card .btn-action {
            border-radius: .55rem;
            min-width: 64px;
            font-weight: 600;
        }

        .supplier-card .badge {
            letter-spacing: .02em;
            font-size: .72rem;
        }

        @media (max-width: 768px) {
            .supplier-card .btn-add-supplier {
                width: 100%;
                justify-content: center;
                display: inline-flex;
                align-items: center;
            }

            .supplier-card .btn-action {
                min-width: 56px;
                padding-left: .5rem;
                padding-right: .5rem;
            }
        }
    </style>
@endpush
