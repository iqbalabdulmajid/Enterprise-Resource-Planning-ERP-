@extends('layouts.app')

@section('content')
    <div class="card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-1">
                        <li class="breadcrumb-item"><a href="{{ route('sales.deliveries.index') }}">Surat Jalan</a></li>
                        <li class="breadcrumb-item active">Buat Surat Jalan</li>
                    </ol>
                </nav>
                <h2 class="mb-0 fw-semibold">Buat Surat Jalan Baru</h2>
            </div>
        </div>

        <form action="{{ route('sales.deliveries.store') }}" method="POST" id="delivery-form">
            @csrf
            <div class="row g-4">

                {{-- Info Utama --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Customer <span class="text-danger">*</span></label>
                    <select name="customer_id" class="form-select @error('customer_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Customer --</option>
                        @foreach ($customers as $c)
                            <option value="{{ $c->id }}" {{ old('customer_id') == $c->id ? 'selected' : '' }}>
                                {{ $c->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('customer_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Referensi Sales Order</label>
                    <select name="sales_order_id" class="form-select">
                        <option value="">-- Tanpa Referensi SO --</option>
                        @foreach ($orders as $so)
                            <option value="{{ $so->id }}" {{ old('sales_order_id') == $so->id ? 'selected' : '' }}>
                                {{ $so->number }} — {{ $so->customer->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Gudang <span class="text-danger">*</span></label>
                    <select name="warehouse_id" class="form-select @error('warehouse_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Gudang --</option>
                        @foreach ($warehouses as $w)
                            <option value="{{ $w->id }}" {{ old('warehouse_id') == $w->id ? 'selected' : '' }}>
                                {{ $w->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('warehouse_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Tanggal Pengiriman <span class="text-danger">*</span></label>
                    <input type="date" name="date" class="form-control @error('date') is-invalid @enderror"
                        value="{{ old('date', date('Y-m-d')) }}" required>
                    @error('date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Catatan</label>
                    <textarea name="notes" class="form-control" rows="2" placeholder="Catatan pengiriman (opsional)">{{ old('notes') }}</textarea>
                </div>

                {{-- Item Lines --}}
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-semibold mb-0">Daftar Barang Dikirim</h5>
                        <button type="button" id="add-item-btn" class="btn btn-sm btn-light-primary">
                            <i class="ti ti-plus me-1"></i>Tambah Barang
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-middle" id="items-table">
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
                                                    <option value="{{ $p->id }}" {{ $item['product_id'] == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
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
                    <a href="{{ route('sales.deliveries.index') }}" class="btn btn-light fw-semibold">Batal</a>
                    <button type="submit" class="btn btn-primary fw-semibold">
                        <i class="ti ti-truck-delivery me-1"></i>Simpan Surat Jalan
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

    function addItemRow(productId = '', qty = 1) {
        const tbody = document.getElementById('items-body');
        const tr = document.createElement('tr');
        tr.className = 'item-row';
        tr.innerHTML = `
            <td>
                <select name="items[${rowIndex}][product_id]" class="form-select form-select-sm" required>
                    <option value="">-- Pilih Produk --</option>
                    ${buildProductOptions(productId)}
                </select>
            </td>
            <td><input type="number" name="items[${rowIndex}][qty]" class="form-control form-control-sm" value="${qty}" min="0.01" step="0.01" required></td>
            <td><button type="button" class="btn btn-sm btn-icon btn-light-danger remove-item-btn"><i class="ti ti-x"></i></button></td>
        `;
        tbody.appendChild(tr);
        rowIndex++;
        rebindRemoveButtons();
    }

    function rebindRemoveButtons() {
        document.querySelectorAll('.remove-item-btn').forEach(btn => {
            btn.onclick = () => {
                if (document.querySelectorAll('.item-row').length > 1) {
                    btn.closest('.item-row').remove();
                }
            };
        });
    }

    document.getElementById('add-item-btn').addEventListener('click', () => addItemRow());
    rebindRemoveButtons();
</script>
@endpush
