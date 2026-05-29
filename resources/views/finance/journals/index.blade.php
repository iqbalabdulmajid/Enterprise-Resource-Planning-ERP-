@extends('layouts.app')

@section('content')
    <div class="card journal-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Jurnal Umum (General Journal)</h2>
                <p class="text-muted mb-0">Catat dan tinjau seluruh entri jurnal transaksi keuangan perusahaan.</p>
            </div>
            <a class="btn btn-primary btn-add-journal" href="{{ route('finance.journals.create') }}">
                <i class="ti ti-plus me-1"></i>Entri Jurnal Baru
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
                    <th style="width: 120px;">Tanggal</th>
                    <th style="width: 180px;">Nomor Jurnal</th>
                    <th>Keterangan</th>
                    <th class="text-end" style="width: 180px;">Total Nilai</th>
                    <th class="text-center" style="width: 120px;">Status</th>
                    <th class="text-center" style="width: 180px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($journals as $journal)
                    @php
                        $totalAmount = $journal->items->sum('debit');
                    @endphp
                    <tr>
                        <td class="text-dark">{{ $journal->date->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('finance.journals.show', $journal) }}" class="fw-bold text-primary text-decoration-none">
                                {{ $journal->number }}
                            </a>
                        </td>
                        <td>
                            <span class="text-muted small d-block mb-1 text-uppercase">{{ $journal->reference_type ? $journal->reference_type . ' #' . $journal->reference_id : 'Manual Entry' }}</span>
                            <span class="fw-semibold text-dark">{{ $journal->description ?? '-' }}</span>
                        </td>
                        <td class="text-end fw-bold font-monospace text-dark">
                            Rp {{ number_format($totalAmount, 0, ',', '.') }}
                        </td>
                        <td class="text-center">
                            @if ($journal->status === 'posted')
                                <span class="badge bg-light-success text-success rounded-pill px-2.5 py-1 fw-bold fs-7">POSTED</span>
                            @else
                                <span class="badge bg-light-secondary text-secondary rounded-pill px-2.5 py-1 fw-bold fs-7">DRAFT</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-flex gap-1 justify-content-center">
                                <a href="{{ route('finance.journals.show', $journal) }}" class="btn btn-sm btn-action btn-outline-info">Detail</a>
                                <form action="{{ route('finance.journals.destroy', $journal) }}" method="POST"
                                    data-confirm-delete="true" data-confirm-title="Hapus jurnal?"
                                    data-confirm-text="Jurnal {{ $journal->number }} akan dihapus beserta seluruh item barisnya secara permanen."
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
        .journal-card .btn-add-journal {
            border-radius: .65rem;
            font-weight: 600;
            padding: .58rem .95rem;
            box-shadow: 0 8px 18px rgba(37, 99, 235, .22);
        }
        .journal-card .btn-action {
            border-radius: .55rem;
            min-width: 58px;
            font-weight: 600;
        }
        .journal-card .badge {
            letter-spacing: .02em;
        }
    </style>
@endpush
