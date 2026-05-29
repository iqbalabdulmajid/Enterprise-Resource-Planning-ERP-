@extends('layouts.app')

@section('content')
    <div class="card invoice-edit-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Edit Invoice</h2>
                <p class="text-muted mb-0">Ubah dokumen faktur penagihan {{ $invoice->number }}.</p>
            </div>
            <a href="{{ route('sales.invoices.index') }}" class="btn btn-light btn-back">Kembali</a>
        </div>

        <form method="POST" action="{{ route('sales.invoices.update', $invoice) }}">
            @csrf
            @method('PUT')

            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <label class="form-label">Customer</label>
                    <select name="customer_id" class="form-select @error('customer_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Customer --</option>
                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}" @selected(old('customer_id', $invoice->customer_id) == $customer->id)>
                                {{ $customer->code }} - {{ $customer->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('customer_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label">Tanggal Invoice</label>
                    <input type="date" name="date" value="{{ old('date', $invoice->date->format('Y-m-d')) }}"
                        class="form-control @error('date') is-invalid @enderror" required>
                    @error('date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label">Tanggal Jatuh Tempo</label>
                    <input type="date" name="due_date" value="{{ old('due_date', $invoice->due_date ? $invoice->due_date->format('Y-m-d') : '') }}"
                        class="form-control @error('due_date') is-invalid @enderror" required>
                    @error('due_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                        <option value="draft" @selected(old('status', $invoice->status) === 'draft')>DRAFT</option>
                        <option value="unpaid" @selected(old('status', $invoice->status) === 'unpaid')>UNPAID</option>
                        <option value="partial" @selected(old('status', $invoice->status) === 'partial')>PARTIAL</option>
                        <option value="paid" @selected(old('status', $invoice->status) === 'paid')>PAID</option>
                        <option value="void" @selected(old('status', $invoice->status) === 'void')>VOID</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label">Deskripsi / Keterangan</label>
                    <input type="text" name="description" value="{{ old('description', $invoice->description) }}"
                        class="form-control @error('description') is-invalid @enderror" placeholder="Keterangan tagihan">
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="border-top pt-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="mb-0 fw-semibold">Item Invoice</h4>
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
                                <th style="width: 120px;">Qty</th>
                                <th style="width: 200px;">Harga (Rp)</th>
                                <th style="width: 120px;">Pajak (%)</th>
                                <th style="width: 160px;">Pajak (Rp)</th>
                                <th style="width: 200px;">Subtotal (Rp)</th>
                                <th style="width: 80px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="items-container">
                            <!-- Rows added via JS -->
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="5" class="text-end fw-bold">Subtotal:</td>
                                <td class="text-end fw-bold" id="txt-subtotal">Rp 0</td>
                                <td></td>
                            </tr>
                            <tr>
                                <td colspan="5" class="text-end fw-bold">Pajak:</td>
                                <td class="text-end fw-bold" id="txt-tax">Rp 0</td>
                                <td></td>
                            </tr>
                            <tr>
                                <td colspan="5" class="text-end fw-bold text-primary">Grand Total:</td>
                                <td class="text-end fw-bold text-primary" id="txt-total">Rp 0</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div class="col-12 d-flex gap-2 flex-wrap pt-2">
                <button type="submit" class="btn btn-primary btn-save">
                    <i class="ti ti-device-floppy me-1"></i>Simpan Perubahan
                </button>
                <a href="{{ route('sales.invoices.index') }}" class="btn btn-light btn-cancel">Batal</a>
            </div>
        </form>
    </div>
@endsection

@push('styles')
    <style>
        .invoice-edit-card .form-label {
            font-size: .78rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: #64748b;
            font-weight: 700;
            margin-bottom: .4rem;
        }

        .invoice-edit-card .form-control,
        .invoice-edit-card .form-select {
            border: 1px solid #dbe3ef;
            border-radius: .65rem;
            min-height: 42px;
        }

        .invoice-edit-card .form-control:focus,
        .invoice-edit-card .form-select:focus {
            border-color: #bfd3ff;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
        }

        .invoice-edit-card .btn-back,
        .invoice-edit-card .btn-save,
        .invoice-edit-card .btn-cancel {
            border-radius: .65rem;
            font-weight: 600;
            padding: .55rem .95rem;
        }

        .invoice-edit-card .btn-save {
            box-shadow: 0 8px 18px rgba(37, 99, 235, .22);
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const products = @json($products);
            const existingItems = @json($invoice->items);
            const container = document.getElementById('items-container');
            const btnAdd = document.getElementById('btn-add-item');

            let rowIndex = 0;

            function addRow(productId = '', qty = 1, price = 0, taxRate = 11) {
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
                    <td>
                        <input type="number" name="items[${rowIndex}][price]" value="${price}" step="0.01" min="0" class="form-control val-price" required>
                    </td>
                    <td>
                        <input type="number" name="items[${rowIndex}][tax_rate]" value="${taxRate}" step="0.01" min="0" max="100" class="form-control val-tax-rate" required>
                    </td>
                    <td class="text-end txt-tax-amount fw-semibold">Rp 0</td>
                    <td class="text-end txt-subtotal fw-semibold">Rp 0</td>
                    <td class="text-center">
                        <button type="button" class="btn btn-outline-danger btn-sm btn-remove-row"><i class="ti ti-trash"></i></button>
                    </td>
                `;

                container.appendChild(tr);

                const select = tr.querySelector('.select-product');
                const qtyInput = tr.querySelector('.val-qty');
                const priceInput = tr.querySelector('.val-price');
                const taxInput = tr.querySelector('.val-tax-rate');

                // Auto fill price on product select
                select.addEventListener('change', function() {
                    const prodId = this.value;
                    const prod = products.find(p => p.id == prodId);
                    if (prod) {
                        priceInput.value = parseFloat(prod.price);
                    }
                    calculateTotals();
                });

                [qtyInput, priceInput, taxInput].forEach(input => {
                    input.addEventListener('input', calculateTotals);
                });

                tr.querySelector('.btn-remove-row').addEventListener('click', function() {
                    tr.remove();
                    calculateTotals();
                });

                rowIndex++;
                calculateTotals();
            }

            function calculateTotals() {
                let subtotal = 0;
                let taxAmount = 0;

                container.querySelectorAll('tr').forEach(tr => {
                    const qty = parseFloat(tr.querySelector('.val-qty').value) || 0;
                    const price = parseFloat(tr.querySelector('.val-price').value) || 0;
                    const taxRate = parseFloat(tr.querySelector('.val-tax-rate').value) || 0;

                    const rowSubtotal = qty * price;
                    const rowTax = rowSubtotal * (taxRate / 100);

                    subtotal += rowSubtotal;
                    taxAmount += rowTax;

                    tr.querySelector('.txt-tax-amount').textContent = 'Rp ' + rowTax.toLocaleString('id-ID', {minimumFractionDigits: 0, maximumFractionDigits: 0});
                    tr.querySelector('.txt-subtotal').textContent = 'Rp ' + rowSubtotal.toLocaleString('id-ID', {minimumFractionDigits: 0, maximumFractionDigits: 0});
                });

                document.getElementById('txt-subtotal').textContent = 'Rp ' + subtotal.toLocaleString('id-ID', {minimumFractionDigits: 0, maximumFractionDigits: 0});
                document.getElementById('txt-tax').textContent = 'Rp ' + taxAmount.toLocaleString('id-ID', {minimumFractionDigits: 0, maximumFractionDigits: 0});
                document.getElementById('txt-total').textContent = 'Rp ' + (subtotal + taxAmount).toLocaleString('id-ID', {minimumFractionDigits: 0, maximumFractionDigits: 0});
            }

            btnAdd.addEventListener('click', function() {
                addRow();
            });

            // Populate existing items
            if (existingItems.length > 0) {
                existingItems.forEach(item => {
                    addRow(item.product_id, parseFloat(item.qty), parseFloat(item.price), parseFloat(item.tax_rate));
                });
            } else {
                addRow();
            }
        });
    </script>
@endpush
