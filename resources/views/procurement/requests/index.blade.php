@extends('layouts.app')

@section('content')
    <div class="card pr-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Purchase Requests</h2>
                <p class="text-muted mb-0">Kelola dokumen permintaan pembelian internal.</p>
            </div>
            <a class="btn btn-primary btn-add-pr" href="{{ route('procurement.requests.create') }}">
                <i class="ti ti-plus me-1"></i>Tambah Purchase Request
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
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th style="width: 220px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($requests as $request)
                    <tr>
                        <td class="fw-semibold">{{ $request->number }}</td>
                        <td>{{ $request->date->format('d/m/Y') }}</td>
                        <td>
                            @php
                                $statusClass = match($request->status) {
                                    'draft' => 'bg-light-secondary text-secondary',
                                    'pending' => 'bg-light-warning text-warning',
                                    'approved' => 'bg-light-success text-success',
                                    'rejected' => 'bg-light-danger text-danger',
                                    default => 'bg-light-secondary text-secondary'
                                };
                            @endphp
                            <span class="badge rounded-pill px-3 py-2 fw-semibold {{ $statusClass }}">
                                {{ strtoupper($request->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a class="btn btn-sm btn-action btn-outline-info"
                                    href="{{ route('procurement.requests.show', $request) }}">Show</a>
                                @if ($request->status === 'draft' || $request->status === 'pending')
                                    <a class="btn btn-sm btn-action btn-outline-primary"
                                        href="{{ route('procurement.requests.edit', $request) }}">Edit</a>
                                @endif
                                <form action="{{ route('procurement.requests.destroy', $request) }}" method="POST"
                                    data-confirm-delete="true" data-confirm-title="Hapus PR?"
                                    data-confirm-text="Permintaan {{ $request->number }} akan dihapus secara permanen."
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
        .pr-card .btn-add-pr {
            border-radius: .65rem;
            font-weight: 600;
            padding: .58rem .95rem;
            box-shadow: 0 8px 18px rgba(37, 99, 235, .22);
        }

        .pr-card .btn-action {
            border-radius: .55rem;
            min-width: 60px;
            font-weight: 600;
        }

        .pr-card .badge {
            letter-spacing: .02em;
            font-size: .72rem;
        }

        @media (max-width: 768px) {
            .pr-card .btn-add-pr {
                width: 100%;
                justify-content: center;
                display: inline-flex;
                align-items: center;
            }
        }
    </style>
@endpush
