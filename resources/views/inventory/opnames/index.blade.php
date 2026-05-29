@extends('layouts.app')

@section('content')
    <div class="card opname-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Stock Opname (Stocktake)</h2>
                <p class="text-muted mb-0">Kelola proses audit fisik stok berkala per gudang untuk mencocokkan kuantitas sistem.</p>
            </div>
            <a class="btn btn-primary btn-add-opname" href="{{ route('inventory.opnames.create') }}">
                <i class="ti ti-plus me-1"></i>Tambah Stock Opname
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
                    <th>Gudang</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th style="width: 220px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($opnames as $opname)
                    <tr>
                        <td class="fw-semibold">{{ $opname->number }}</td>
                        <td>{{ $opname->warehouse->name }}</td>
                        <td>{{ $opname->date->format('d/m/Y') }}</td>
                        <td>
                            @php
                                $statusClass = match($opname->status) {
                                    'draft' => 'bg-light-secondary text-secondary',
                                    'completed' => 'bg-light-success text-success',
                                    'cancelled' => 'bg-light-danger text-danger',
                                    default => 'bg-light-secondary text-secondary'
                                };
                            @endphp
                            <span class="badge {{ $statusClass }} rounded-pill px-2.5 py-1.5 fw-semibold text-uppercase">
                                {{ $opname->status }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1.5 flex-wrap">
                                <a href="{{ route('inventory.opnames.show', $opname) }}" class="btn btn-sm btn-action btn-outline-info">Detail</a>
                                @if ($opname->status === 'draft')
                                    <a href="{{ route('inventory.opnames.edit', $opname) }}" class="btn btn-sm btn-action btn-outline-primary">Edit</a>
                                    <form action="{{ route('inventory.opnames.complete', $opname) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-action btn-outline-success">Selesai</button>
                                    </form>
                                    <form action="{{ route('inventory.opnames.destroy', $opname) }}" method="POST"
                                        data-confirm-delete="true" data-confirm-title="Hapus opname?"
                                        data-confirm-text="Dokumen stock opname {{ $opname->number }} akan dihapus secara permanen."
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
        .opname-card .btn-add-opname {
            border-radius: .65rem;
            font-weight: 600;
            padding: .58rem .95rem;
            box-shadow: 0 8px 18px rgba(37, 99, 235, .22);
        }
        .opname-card .btn-action {
            border-radius: .55rem;
            min-width: 58px;
            font-weight: 600;
        }
        .opname-card .badge {
            letter-spacing: .02em;
            font-size: .72rem;
        }
    </style>
@endpush
