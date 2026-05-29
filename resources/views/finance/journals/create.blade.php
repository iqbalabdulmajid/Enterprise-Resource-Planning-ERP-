@extends('layouts.app')

@section('content')
    <div class="card journal-create-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h2 class="mb-1 fw-semibold">Entri Jurnal Transaksi</h2>
                <p class="text-muted mb-0">Buat entri jurnal umum baru dengan pencatatan pembukuan ganda.</p>
            </div>
            <a href="{{ route('finance.journals.index') }}" class="btn btn-light btn-back">
                <i class="ti ti-arrow-left me-1"></i>Kembali
            </a>
        </div>

        <form method="POST" action="{{ route('finance.journals.store') }}" id="journal-form">
            @csrf

            <!-- Journal Metadata -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label">Tanggal Transaksi</label>
                    <input type="date" name="date" value="{{ old('date', now()->toDateString()) }}"
                        class="form-control @error('date') is-invalid @enderror" required>
                    @error('date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-8">
                    <label class="form-label">Deskripsi / Keterangan</label>
                    <input type="text" name="description" value="{{ old('description') }}"
                        class="form-control @error('description') is-invalid @enderror"
                        placeholder="Contoh: Penyesuaian kas, Pembayaran biaya internet" required>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Journal Items -->
            <div class="border-top pt-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="mb-0 fw-semibold">Detail Jurnal (Double-Entry)</h4>
                    <button type="button" class="btn btn-outline-primary btn-sm" id="btn-add-row">
                        <i class="ti ti-plus me-1"></i>Tambah Baris
                    </button>
                </div>

                @if ($errors->has('items'))
                    <div class="alert alert-danger mb-3">{{ $errors->first('items') }}</div>
                @endif

                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th>Akun (COA)</th>
                                <th style="width: 220px;">Debit (Rp)</th>
                                <th style="width: 220px;">Kredit (Rp)</th>
                                <th style="width: 80px;" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="journal-items-container">
                            <!-- Dynamic rows loaded here -->
                        </tbody>
                        <tfoot>
                            <tr class="table-light fw-bold">
                                <td class="text-end">Total:</td>
                                <td class="text-end" id="txt-total-debit">Rp 0</td>
                                <td class="text-end" id="txt-total-credit">Rp 0</td>
                                <td></td>
                            </tr>
                            <tr class="table-group-divider">
                                <td colspan="4" class="p-3">
                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                        <div class="fw-semibold">Status Keseimbangan:</div>
                                        <div id="balance-status" class="badge p-2.5 rounded-pill fs-7">
                                            Memuat status...
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div class="col-12 d-flex gap-2 flex-wrap pt-2">
                <button type="submit" class="btn btn-primary btn-save">
                    <i class="ti ti-device-floppy me-1"></i>Simpan Jurnal
                </button>
                <a href="{{ route('finance.journals.index') }}" class="btn btn-light btn-cancel">Batal</a>
            </div>
        </form>
    </div>
@endsection

@push('styles')
    <style>
        .journal-create-card .form-label {
            font-size: .78rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: #64748b;
            font-weight: 700;
            margin-bottom: .4rem;
        }

        .journal-create-card .form-control,
        .journal-create-card .form-select {
            border: 1px solid #dbe3ef;
            border-radius: .65rem;
            min-height: 42px;
        }

        .journal-create-card .form-control:focus,
        .journal-create-card .form-select:focus {
            border-color: #bfd3ff;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
        }

        .journal-create-card .btn-back,
        .journal-create-card .btn-save,
        .journal-create-card .btn-cancel {
            border-radius: .65rem;
            font-weight: 600;
            padding: .55rem .95rem;
        }

        .journal-create-card .btn-save {
            box-shadow: 0 8px 18px rgba(37, 99, 235, .22);
        }

        .journal-create-card th {
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            color: #64748b;
            font-weight: 700;
            padding: 10px;
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const coas = @json($coas);
            const oldItems = @json(old('items', []));
            const container = document.getElementById('journal-items-container');
            const btnAddRow = document.getElementById('btn-add-row');
            const form = document.getElementById('journal-form');

            let rowIndex = 0;

            function addRow(coaId = '', debit = 0, credit = 0) {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>
                        <select name="items[${rowIndex}][coa_id]" class="form-select select-coa" required>
                            <option value="">-- Pilih Akun --</option>
                            ${coas.map(c => `<option value="${c.id}" ${c.id == coaId ? 'selected' : ''}>${c.code} - ${c.name} (${c.type.toUpperCase()})</option>`).join('')}
                        </select>
                    </td>
                    <td>
                        <input type="number" name="items[${rowIndex}][debit]" value="${debit}" step="0.01" min="0" class="form-control text-end val-debit" required>
                    </td>
                    <td>
                        <input type="number" name="items[${rowIndex}][credit]" value="${credit}" step="0.01" min="0" class="form-control text-end val-credit" required>
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-outline-danger btn-sm btn-remove-row"><i class="ti ti-trash"></i></button>
                    </td>
                `;

                container.appendChild(tr);

                const debitInput = tr.querySelector('.val-debit');
                const creditInput = tr.querySelector('.val-credit');

                // Exclusive input logic (typing in debit clears credit and vice versa)
                debitInput.addEventListener('input', function() {
                    if (parseFloat(this.value) > 0) {
                        creditInput.value = 0;
                    }
                    calculateTotals();
                });

                creditInput.addEventListener('input', function() {
                    if (parseFloat(this.value) > 0) {
                        debitInput.value = 0;
                    }
                    calculateTotals();
                });

                tr.querySelector('.btn-remove-row').addEventListener('click', function() {
                    // Prevent removing if only 2 rows are left
                    if (container.querySelectorAll('tr').length <= 2) {
                        alert('Jurnal transaksi minimal harus memiliki 2 baris (Debit & Kredit).');
                        return;
                    }
                    tr.remove();
                    calculateTotals();
                });

                rowIndex++;
                calculateTotals();
            }

            function calculateTotals() {
                let totalDebit = 0;
                let totalCredit = 0;

                container.querySelectorAll('tr').forEach(tr => {
                    const debit = parseFloat(tr.querySelector('.val-debit').value) || 0;
                    const credit = parseFloat(tr.querySelector('.val-credit').value) || 0;
                    totalDebit += debit;
                    totalCredit += credit;
                });

                document.getElementById('txt-total-debit').textContent = 'Rp ' + totalDebit.toLocaleString('id-ID', {minimumFractionDigits: 0, maximumFractionDigits: 0});
                document.getElementById('txt-total-credit').textContent = 'Rp ' + totalCredit.toLocaleString('id-ID', {minimumFractionDigits: 0, maximumFractionDigits: 0});

                const balanceStatus = document.getElementById('balance-status');
                const diff = Math.abs(totalDebit - totalCredit);

                if (diff < 0.01 && totalDebit > 0) {
                    balanceStatus.textContent = 'SEIMBANG';
                    balanceStatus.className = 'badge p-2.5 rounded-pill fs-7 bg-light-success text-success';
                } else if (totalDebit === 0 && totalCredit === 0) {
                    balanceStatus.textContent = 'BELUM DIISI';
                    balanceStatus.className = 'badge p-2.5 rounded-pill fs-7 bg-light-secondary text-secondary';
                } else {
                    balanceStatus.textContent = 'TIDAK SEIMBANG (Selisih: Rp ' + diff.toLocaleString('id-ID', {minimumFractionDigits: 0, maximumFractionDigits: 0}) + ')';
                    balanceStatus.className = 'badge p-2.5 rounded-pill fs-7 bg-light-danger text-danger';
                }
            }

            btnAddRow.addEventListener('click', function() {
                addRow();
            });

            // Populate rows
            if (oldItems.length > 0) {
                oldItems.forEach(item => {
                    addRow(item.coa_id, item.debit || 0, item.credit || 0);
                });
            } else {
                // Default with 2 empty rows
                addRow();
                addRow();
            }

            // Client side validation on submit
            form.addEventListener('submit', function(e) {
                let totalDebit = 0;
                let totalCredit = 0;

                container.querySelectorAll('tr').forEach(tr => {
                    const debit = parseFloat(tr.querySelector('.val-debit').value) || 0;
                    const credit = parseFloat(tr.querySelector('.val-credit').value) || 0;
                    totalDebit += debit;
                    totalCredit += credit;
                });

                const diff = Math.abs(totalDebit - totalCredit);

                if (diff >= 0.01) {
                    e.preventDefault();
                    alert('Jurnal transaksi tidak seimbang. Total Debit harus sama dengan total Kredit.');
                    return false;
                }

                if (totalDebit <= 0) {
                    e.preventDefault();
                    alert('Nilai transaksi jurnal harus lebih besar dari Rp 0.');
                    return false;
                }
            });
        });
    </script>
@endpush
