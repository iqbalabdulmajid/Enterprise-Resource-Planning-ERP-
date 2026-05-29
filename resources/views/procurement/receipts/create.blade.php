@extends('layouts.app')

@section('content')
    <div class="card gr-create-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Tambah Goods Receipt</h2>
                <p class="text-muted mb-0">Buat dokumen penerimaan barang fisik baru.</p>
            </div>
            <a href="{{ route('procurement.receipts.index') }}" class="btn btn-light btn-back">Kembali</a>
        </div>

        <form method="POST" action="{{ route('procurement.receipts.store') }}">
            @csrf

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label">Tanggal Penerimaan</label>
                    <input type="date" name="date" value="{{ old('date', now()->toDateString()) }}"
                        class="form-control @error('date') is-invalid @enderror" required>
                    @error('date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                        <option value="draft" @selected(old('status') === 'draft')>DRAFT</option>
                        <option value="completed" @selected(old('status') === 'completed')>COMPLETED</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label">Deskripsi / Keterangan</label>
                    <input type="text" name="description" value="{{ old('description') }}"
                        class="form-control @error('description') is-invalid @enderror" placeholder="Keterangan penerimaan">
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="border-top pt-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="mb-0 fw-semibold">Item Barang Diterima</h4>
                    <button type="button" class="btn btn-outline-primary btn-sm" id="btn-add-item">
                        <i class="ti ti-plus me-1"></i>Tambah Baris
                    </button>
                </div>

                @if ($errors->has('items'))
                    <div class="alert alert-danger">{{ $errors->first('items') }}</div>
                @endif

                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th>Produk</th>
                                <th style="width: 150px;">Qty</th>
                                <th style="width: 80px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="items-container">
                            <!-- Rows added via JS -->
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="col-12 d-flex gap-2 flex-wrap pt-2">
                <button type="submit" class="btn btn-primary btn-save">
                    <i class="ti ti-device-floppy me-1"></i>Simpan
                </button>
                <a href="{{ route('procurement.receipts.index') }}" class="btn btn-light btn-cancel">Batal</a>
            </div>
        </form>
    </div>
@endsection

@push('styles')
    <style>
        .gr-create-card .form-label {
            font-size: .78rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: #64748b;
            font-weight: 700;
            margin-bottom: .4rem;
        }

        .gr-create-card .form-control,
        .gr-create-card .form-select {
            border: 1px solid #dbe3ef;
            border-radius: .65rem;
            min-height: 42px;
        }

        .gr-create-card .form-control:focus,
        .gr-create-card .form-select:focus {
            border-color: #bfd3ff;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
        }

        .gr-create-card .btn-back,
        .gr-create-card .btn-save,
        .gr-create-card .btn-cancel {
            border-radius: .65rem;
            font-weight: 600;
            padding: .55rem .95rem;
        }

        .gr-create-card .btn-save {
            box-shadow: 0 8px 18px rgba(37, 99, 235, .22);
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const products = @json($products);
            const container = document.getElementById('items-container');
            const btnAdd = document.getElementById('btn-add-item');

            let rowIndex = 0;

            function addRow(productId = '', qty = 1) {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>
                        <select name="items[${rowIndex}][product_id]" class="form-select select-product" required>
                            <option value="">-- Pilih Produk --</option>
                            ${products.map(p => `<option value="${p.id}" ${p.id == productId ? 'selected' : ''}>${p.code} - ${p.name}</option>`).join('')}
                        </select>
                    </td>
                    <td>
                        <input type="number" name="items[${rowIndex}][qty]" value="${qty}" step="0.01" min="0.01" class="form-control val-qty" required>
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-outline-danger btn-sm btn-remove-row"><i class="ti ti-trash"></i></button>
                    </td>
                `;

                container.appendChild(tr);

                tr.querySelector('.btn-remove-row').addEventListener('click', function() {
                    tr.remove();
                });

                rowIndex++;
            }

            btnAdd.addEventListener('click', function() {
                addRow();
            });

            // Add first row default
            addRow();
        });
    </script>
@endpush
