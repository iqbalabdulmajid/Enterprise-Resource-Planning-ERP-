@extends('layouts.app')

@section('content')
    <div class="card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-1">
                        <li class="breadcrumb-item"><a href="{{ route('procurement.returns.index') }}">Retur Pembelian</a></li>
                        <li class="breadcrumb-item active">Buat Retur</li>
                    </ol>
                </nav>
                <h2 class="mb-0 fw-semibold">Buat Retur Pembelian</h2>
            </div>
        </div>

        <form action="{{ route('procurement.returns.store') }}" method="POST">
            @csrf
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Supplier <span class="text-danger">*</span></label>
                    <select name="supplier_id" class="form-select @error('supplier_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Supplier --</option>
                        @foreach ($suppliers as $s)
                            <option value="{{ $s->id }}" {{ old('supplier_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                        @endforeach
                    </select>
                    @error('supplier_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Referensi Purchase Order</label>
                    <select name="purchase_order_id" class="form-select">
                        <option value="">-- Tanpa Referensi PO --</option>
                        @foreach ($orders as $po)
                            <option value="{{ $po->id }}" {{ old('purchase_order_id') == $po->id ? 'selected' : '' }}>
                                {{ $po->number }} — {{ $po->supplier->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Gudang (Barang Keluar) <span class="text-danger">*</span></label>
                    <select name="warehouse_id" class="form-select @error('warehouse_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Gudang --</option>
                        @foreach ($warehouses as $w)
                            <option value="{{ $w->id }}" {{ old('warehouse_id') == $w->id ? 'selected' : '' }}>{{ $w->name }}</option>
                        @endforeach
                    </select>
                    @error('warehouse_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Tanggal Retur <span class="text-danger">*</span></label>
                    <input type="date" name="date" class="form-control @error('date') is-invalid @enderror"
                        value="{{ old('date', date('Y-m-d')) }}" required>
                    @error('date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Alasan Retur</label>
                    <textarea name="reason" class="form-control" rows="2" placeholder="Tulis alasan retur (opsional)">{{ old('reason') }}</textarea>
                </div>

                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-semibold mb-0">Daftar Barang Diretur</h5>
                        <button type="button" id="add-item-btn" class="btn btn-sm btn-light-primary">
                            <i class="ti ti-plus me-1"></i>Tambah Barang
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th style="width: 160px;">Qty</th>
                                    <th style="width: 60px;"></th>
                                </tr>
                            </thead>
                            <tbody id="items-body">
                                @php $oldItems = old('items', [['product_id'=>'','qty'=>1]]); @endphp
                                @foreach ($oldItems as $i => $item)
                                    <tr class="item-row">
                                        <td>
                                            <select name="items[{{ $i }}][product_id]" class="form-select form-select-sm" required>
                                                <option value="">-- Pilih Produk --</option>
                                                @foreach ($products as $p)
                                                    <option value="{{ $p->id }}" {{ ($item['product_id'] ?? '') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <input type="number" name="items[{{ $i }}][qty]" class="form-control form-control-sm"
                                                value="{{ $item['qty'] ?? 1 }}" min="0.01" step="0.01" required>
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-icon btn-light-danger remove-item-btn"><i class="ti ti-x"></i></button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @error('items')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>

                <div class="col-12 d-flex gap-2 justify-content-end border-top pt-3">
                    <a href="{{ route('procurement.returns.index') }}" class="btn btn-light fw-semibold">Batal</a>
                    <button type="submit" class="btn btn-primary fw-semibold">
                        <i class="ti ti-arrow-forward-up me-1"></i>Simpan Retur
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    const products = @json($products->map(fn($p) => ['id' => $p->id, 'name' => $p->name]));
    let rowIndex = {{ count(old('items', [['product_id'=>'','qty'=>1]])) }};

    function buildProductOptions(selectedId = '') {
        return products.map(p =>
            `<option value="${p.id}" ${p.id == selectedId ? 'selected' : ''}>${p.name}</option>`
        ).join('');
    }

    function addItemRow() {
        const tbody = document.getElementById('items-body');
        const tr = document.createElement('tr');
        tr.className = 'item-row';
        tr.innerHTML = `
            <td>
                <select name="items[${rowIndex}][product_id]" class="form-select form-select-sm" required>
                    <option value="">-- Pilih Produk --</option>
                    ${buildProductOptions()}
                </select>
            </td>
            <td><input type="number" name="items[${rowIndex}][qty]" class="form-control form-control-sm" value="1" min="0.01" step="0.01" required></td>
            <td><button type="button" class="btn btn-sm btn-icon btn-light-danger remove-item-btn"><i class="ti ti-x"></i></button></td>
        `;
        tbody.appendChild(tr);
        rowIndex++;
        rebindRemoveButtons();
    }

    function rebindRemoveButtons() {
        document.querySelectorAll('.remove-item-btn').forEach(btn => {
            btn.onclick = () => {
                if (document.querySelectorAll('.item-row').length > 1) btn.closest('.item-row').remove();
            };
        });
    }

    document.getElementById('add-item-btn').addEventListener('click', () => addItemRow());
    rebindRemoveButtons();
</script>
@endpush
