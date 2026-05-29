@extends('layouts.app')

@section('content')
    <div class="card customer-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Master Customers</h2>
                <p class="text-muted mb-0">Kelola data pelanggan untuk kebutuhan penjualan dan penagihan.</p>
            </div>
            <a class="btn btn-primary btn-add-customer" href="{{ route('master.customers.create') }}">
                <i class="ti ti-plus me-1"></i>Tambah Customer
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-hover align-middle mb-0" data-datatable>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Customer</th>
                    <th>PIC (Kontak)</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th>Status</th>
                    <th style="width: 180px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($customers as $customer)
                    <tr>
                        <td>{{ $customer->code }}</td>
                        <td>{{ $customer->name }}</td>
                        <td>{{ $customer->contact ?? '-' }}</td>
                        <td>{{ $customer->email ?? '-' }}</td>
                        <td>{{ $customer->phone ?? '-' }}</td>
                        <td>
                            <span
                                class="badge rounded-pill px-3 py-2 fw-semibold {{ $customer->status === 'active' ? 'bg-light-success text-success' : 'bg-light-secondary text-secondary' }}">
                                {{ strtoupper($customer->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a class="btn btn-sm btn-action btn-outline-info"
                                    href="{{ route('master.customers.show', $customer) }}">Show</a>
                                <a class="btn btn-sm btn-action btn-outline-primary"
                                    href="{{ route('master.customers.edit', $customer) }}">Edit</a>
                                <form action="{{ route('master.customers.destroy', $customer) }}" method="POST"
                                    data-confirm-delete="true" data-confirm-title="Hapus customer ini?"
                                    data-confirm-text="Customer {{ $customer->name }} akan dihapus secara permanen."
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
        .customer-card .btn-add-customer {
            border-radius: .65rem;
            font-weight: 600;
            padding: .58rem .95rem;
            box-shadow: 0 8px 18px rgba(37, 99, 235, .22);
        }

        .customer-card .btn-action {
            border-radius: .55rem;
            min-width: 64px;
            font-weight: 600;
        }

        .customer-card .badge {
            letter-spacing: .02em;
            font-size: .72rem;
        }

        @media (max-width: 768px) {
            .customer-card .btn-add-customer {
                width: 100%;
                justify-content: center;
                display: inline-flex;
                align-items: center;
            }

            .customer-card .btn-action {
                min-width: 56px;
                padding-left: .5rem;
                padding-right: .5rem;
            }
        }
    </style>
@endpush
