@extends('layouts.app')

@section('content')
    <div class="card tax-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Master Taxes (Pajak)</h2>
                <p class="text-muted mb-0">Kelola tarif pajak penjualan/pembelian.</p>
            </div>
            <a class="btn btn-primary btn-add-tax" href="{{ route('master.taxes.create') }}">
                <i class="ti ti-plus me-1"></i>Tambah Pajak
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-hover align-middle mb-0" data-datatable>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Pajak</th>
                    <th class="text-end">Tarif (%)</th>
                    <th>Deskripsi</th>
                    <th>Status</th>
                    <th style="width: 180px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($taxes as $tax)
                    <tr>
                        <td>{{ $tax->code }}</td>
                        <td>{{ $tax->name }}</td>
                        <td class="text-end fw-semibold">{{ number_format((float)$tax->rate, 2) }}%</td>
                        <td>{{ $tax->description ?? '-' }}</td>
                        <td>
                            <span
                                class="badge rounded-pill px-3 py-2 fw-semibold {{ $tax->status === 'active' ? 'bg-light-success text-success' : 'bg-light-secondary text-secondary' }}">
                                {{ strtoupper($tax->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a class="btn btn-sm btn-action btn-outline-info"
                                    href="{{ route('master.taxes.show', $tax) }}">Show</a>
                                <a class="btn btn-sm btn-action btn-outline-primary"
                                    href="{{ route('master.taxes.edit', $tax) }}">Edit</a>
                                <form action="{{ route('master.taxes.destroy', $tax) }}" method="POST"
                                    data-confirm-delete="true" data-confirm-title="Hapus pajak ini?"
                                    data-confirm-text="Pajak {{ $tax->name }} akan dihapus secara permanen."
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
        .tax-card .btn-add-tax {
            border-radius: .65rem;
            font-weight: 600;
            padding: .58rem .95rem;
            box-shadow: 0 8px 18px rgba(37, 99, 235, .22);
        }

        .tax-card .btn-action {
            border-radius: .55rem;
            min-width: 64px;
            font-weight: 600;
        }

        .tax-card .badge {
            letter-spacing: .02em;
            font-size: .72rem;
        }

        @media (max-width: 768px) {
            .tax-card .btn-add-tax {
                width: 100%;
                justify-content: center;
                display: inline-flex;
                align-items: center;
            }

            .tax-card .btn-action {
                min-width: 56px;
                padding-left: .5rem;
                padding-right: .5rem;
            }
        }
    </style>
@endpush
