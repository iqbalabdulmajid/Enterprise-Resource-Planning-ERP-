@extends('layouts.app')

@section('content')
    <div class="card ledger-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Kartu Stok (Stock Ledger)</h2>
                <p class="text-muted mb-0">Riwayat audit mutasi fisik produk di gudang tertentu.</p>
            </div>
            <a href="{{ route('inventory.stocks.index') }}" class="btn btn-light btn-back">Kembali</a>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="info-item p-3 border rounded-3 bg-light-primary">
                    <span class="info-label text-uppercase text-muted fw-bold">Gudang</span>
                    <div class="info-value fw-semibold text-dark fs-5">{{ $warehouse->code }} - {{ $warehouse->name }}</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="info-item p-3 border rounded-3 bg-light-primary">
                    <span class="info-label text-uppercase text-muted fw-bold">Produk</span>
                    <div class="info-value fw-semibold text-dark fs-5">{{ $product->code }} - {{ $product->name }} ({{ $product->unit }})</div>
                </div>
            </div>
        </div>

        <table class="table table-hover align-middle mb-0" data-datatable>
            <thead>
                <tr>
                    <th>Tanggal & Waktu</th>
                    <th class="text-end">Stok Awal</th>
                    <th class="text-end">Perubahan (Qty)</th>
                    <th class="text-end">Stok Akhir</th>
                    <th>Tipe Referensi</th>
                    <th>Deskripsi / Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($ledgers as $ledger)
                    <tr>
                        <td>{{ $ledger->created_at->format('d/m/Y H:i') }}</td>
                        <td class="text-end text-muted">{{ number_format((float) $ledger->qty_before, 2, ',', '.') }}</td>
                        <td class="text-end fw-bold">
                            @if ($ledger->qty_change > 0)
                                <span class="text-success">+{{ number_format((float) $ledger->qty_change, 2, ',', '.') }}</span>
                            @elseif ($ledger->qty_change < 0)
                                <span class="text-danger">{{ number_format((float) $ledger->qty_change, 2, ',', '.') }}</span>
                            @else
                                <span class="text-dark">{{ number_format((float) $ledger->qty_change, 2, ',', '.') }}</span>
                            @endif
                        </td>
                        <td class="text-end fw-semibold text-dark">{{ number_format((float) $ledger->qty_after, 2, ',', '.') }}</td>
                        <td>
                            <span class="badge bg-light text-primary border">{{ $ledger->reference_type }}</span>
                        </td>
                        <td>{{ $ledger->description ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection

@push('styles')
    <style>
        .ledger-card .info-item {
            border-left: 4px solid #2563eb !important;
        }
        .ledger-card .info-label {
            font-size: .68rem;
            display: block;
            margin-bottom: .2rem;
        }
        .ledger-card .btn-back {
            border-radius: .65rem;
            font-weight: 600;
            padding: .55rem .95rem;
        }
        .bg-light-primary {
            background-color: rgba(37, 99, 235, .04);
        }
    </style>
@endpush
