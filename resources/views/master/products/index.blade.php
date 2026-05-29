@extends('layouts.app')

@section('content')
    <div class="card product-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Master Products</h2>
                <p class="text-muted mb-0">Kelola data produk untuk seluruh modul ERP.</p>
            </div>
            <a class="btn btn-primary btn-add-product" href="{{ route('master.products.create') }}">
                <i class="ti ti-plus me-1"></i>Tambah Produk
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-hover align-middle mb-0" data-datatable>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>Satuan</th>
                    <th class="text-end">Harga</th>
                    <th>Status</th>
                    <th style="width: 180px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                    <tr>
                        <td>{{ $product->code }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->unit }}</td>
                        <td class="text-end">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</td>
                        <td>
                            <span
                                class="badge rounded-pill px-3 py-2 fw-semibold {{ $product->status === 'active' ? 'bg-light-success text-success' : 'bg-light-secondary text-secondary' }}">
                                {{ strtoupper($product->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a class="btn btn-sm btn-action btn-outline-info"
                                    href="{{ route('master.products.show', $product) }}">Show</a>
                                <a class="btn btn-sm btn-action btn-outline-primary"
                                    href="{{ route('master.products.edit', $product) }}">Edit</a>
                                <form action="{{ route('master.products.destroy', $product) }}" method="POST"
                                    data-confirm-delete="true" data-confirm-title="Hapus produk ini?"
                                    data-confirm-text="Produk {{ $product->name }} akan dihapus secara permanen."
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
        .product-card .btn-add-product {
            border-radius: .65rem;
            font-weight: 600;
            padding: .58rem .95rem;
            box-shadow: 0 8px 18px rgba(37, 99, 235, .22);
        }

        .product-card .btn-action {
            border-radius: .55rem;
            min-width: 64px;
            font-weight: 600;
        }

        .product-card .badge {
            letter-spacing: .02em;
            font-size: .72rem;
        }

        @media (max-width: 768px) {
            .product-card .btn-add-product {
                width: 100%;
                justify-content: center;
                display: inline-flex;
                align-items: center;
            }

            .product-card .btn-action {
                min-width: 56px;
                padding-left: .5rem;
                padding-right: .5rem;
            }
        }
    </style>
@endpush
