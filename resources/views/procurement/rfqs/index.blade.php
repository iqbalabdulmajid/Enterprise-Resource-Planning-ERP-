@extends('layouts.app')

@section('content')
    <div class="card rfq-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Requests for Quotation</h2>
                <p class="text-muted mb-0">Kelola dokumen permintaan penawaran harga kepada supplier.</p>
            </div>
            <a class="btn btn-primary btn-add-rfq" href="{{ route('procurement.rfqs.create') }}">
                <i class="ti ti-plus me-1"></i>Tambah RFQ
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
                    <th>Ref. PR</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th style="width: 220px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rfqs as $rfq)
                    <tr>
                        <td class="fw-semibold">{{ $rfq->number }}</td>
                        <td>
                            @if ($rfq->procurement_request_id)
                                <a href="{{ route('procurement.requests.show', $rfq->procurement_request_id) }}" class="text-decoration-none fw-semibold">
                                    {{ $rfq->purchaseRequest->number ?? 'Lihat PR' }}
                                </a>
                            @else
                                -
                            @endif
                        </td>
                        <td>{{ $rfq->date->format('d/m/Y') }}</td>
                        <td>
                            @php
                                $statusClass = match($rfq->status) {
                                    'draft' => 'bg-light-secondary text-secondary',
                                    'sent' => 'bg-light-info text-info',
                                    'completed' => 'bg-light-success text-success',
                                    'cancelled' => 'bg-light-danger text-danger',
                                    default => 'bg-light-secondary text-secondary'
                                };
                            @endphp
                            <span class="badge rounded-pill px-3 py-2 fw-semibold {{ $statusClass }}">
                                {{ strtoupper($rfq->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a class="btn btn-sm btn-action btn-outline-info"
                                    href="{{ route('procurement.rfqs.show', $rfq) }}">Show</a>
                                @if ($rfq->status === 'draft' || $rfq->status === 'sent')
                                    <a class="btn btn-sm btn-action btn-outline-primary"
                                        href="{{ route('procurement.rfqs.edit', $rfq) }}">Edit</a>
                                @endif
                                <form action="{{ route('procurement.rfqs.destroy', $rfq) }}" method="POST"
                                    data-confirm-delete="true" data-confirm-title="Hapus RFQ?"
                                    data-confirm-text="RFQ {{ $rfq->number }} akan dihapus secara permanen."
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
        .rfq-card .btn-add-rfq {
            border-radius: .65rem;
            font-weight: 600;
            padding: .58rem .95rem;
            box-shadow: 0 8px 18px rgba(37, 99, 235, .22);
        }

        .rfq-card .btn-action {
            border-radius: .55rem;
            min-width: 60px;
            font-weight: 600;
        }

        .rfq-card .badge {
            letter-spacing: .02em;
            font-size: .72rem;
        }

        @media (max-width: 768px) {
            .rfq-card .btn-add-rfq {
                width: 100%;
                justify-content: center;
                display: inline-flex;
                align-items: center;
            }
        }
    </style>
@endpush
