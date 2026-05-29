@php
    $moduleKey = strtolower($module ?? 'customers');
    $pageKey = strtolower($page ?? 'index');

    $configs = [
        'customers' => [
            'title' => 'Customers',
            'description' => 'Kelola data pelanggan untuk kebutuhan penjualan dan penagihan.',
            'headers' => ['Kode', 'Nama', 'Kontak', 'Email', 'Status', 'Aksi'],
            'rows' => [
                ['CUST-001', 'PT Maju Bersama', 'Budi Santoso', 'budi@majubersama.id', 'active'],
                ['CUST-002', 'CV Sinar Terang', 'Nina Putri', 'nina@sinarterang.id', 'active'],
                ['CUST-003', 'UD Berkah Jaya', 'Arif Hidayat', 'arif@berkahjaya.id', 'inactive'],
            ],
            'fields' => [
                ['name' => 'code', 'label' => 'Kode Customer', 'value' => 'CUST-004'],
                ['name' => 'name', 'label' => 'Nama Customer', 'value' => 'PT Contoh Pelanggan'],
                ['name' => 'contact', 'label' => 'PIC', 'value' => 'Rina Kartika'],
                ['name' => 'email', 'label' => 'Email', 'value' => 'rina@contoh.co.id'],
                ['name' => 'phone', 'label' => 'Telepon', 'value' => '0812-0000-1111'],
            ],
            'detail' => [
                'Kode Customer' => 'CUST-001',
                'Nama Customer' => 'PT Maju Bersama',
                'PIC' => 'Budi Santoso',
                'Email' => 'budi@majubersama.id',
                'Telepon' => '0812-8899-0001',
                'Alamat' => 'Jl. Industri Raya No. 21, Jakarta',
                'Status' => 'ACTIVE',
            ],
        ],
        'suppliers' => [
            'title' => 'Suppliers',
            'description' => 'Kelola vendor pemasok untuk proses procurement dan stok.',
            'headers' => ['Kode', 'Nama', 'Kontak', 'Email', 'Status', 'Aksi'],
            'rows' => [
                ['SUP-001', 'PT Sumber Makmur', 'Dewi Laras', 'dewi@sumbermakmur.id', 'active'],
                ['SUP-002', 'CV Global Niaga', 'Rafi Maulana', 'rafi@globalniaga.id', 'active'],
                ['SUP-003', 'PT Mitra Logistik', 'Sinta Ayu', 'sinta@mitralogistik.id', 'inactive'],
            ],
            'fields' => [
                ['name' => 'code', 'label' => 'Kode Supplier', 'value' => 'SUP-004'],
                ['name' => 'name', 'label' => 'Nama Supplier', 'value' => 'PT Vendor Utama'],
                ['name' => 'contact', 'label' => 'PIC', 'value' => 'Andi Rahman'],
                ['name' => 'email', 'label' => 'Email', 'value' => 'andi@vendorutama.co.id'],
                ['name' => 'phone', 'label' => 'Telepon', 'value' => '0813-1234-5678'],
            ],
            'detail' => [
                'Kode Supplier' => 'SUP-001',
                'Nama Supplier' => 'PT Sumber Makmur',
                'PIC' => 'Dewi Laras',
                'Email' => 'dewi@sumbermakmur.id',
                'Telepon' => '0813-6655-2233',
                'Alamat' => 'Jl. Pergudangan Blok C2, Surabaya',
                'Status' => 'ACTIVE',
            ],
        ],
    ];

    $config = $configs[$moduleKey] ?? $configs['customers'];
@endphp

<div class="card master-crud-card p-3 p-md-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="mb-1 fw-semibold">{{ $config['title'] }} - {{ ucfirst($pageKey) }}</h2>
            <p class="text-muted mb-0">{{ $config['description'] }} <span class="text-primary">(UI demo)</span></p>
        </div>

        @if ($pageKey === 'index')
            <a href="{{ route('master.ui', ['feature' => $moduleKey, 'page' => 'create']) }}"
                class="btn btn-primary ui-btn">
                <i class="ti ti-plus me-1"></i>Tambah
            </a>
        @else
            <a href="{{ route('master.ui', ['feature' => $moduleKey, 'page' => 'index']) }}" class="btn btn-light ui-btn">
                Kembali
            </a>
        @endif
    </div>

    @if ($pageKey === 'index')
        <table class="table table-hover align-middle mb-0" data-datatable>
            <thead>
                <tr>
                    @foreach ($config['headers'] as $header)
                        <th>{{ $header }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach ($config['rows'] as $row)
                    <tr>
                        <td>{{ $row[0] }}</td>
                        <td>{{ $row[1] }}</td>
                        <td>{{ $row[2] }}</td>
                        <td>{{ $row[3] }}</td>
                        <td>
                            <span
                                class="badge rounded-pill px-3 py-2 fw-semibold {{ $row[4] === 'active' ? 'bg-light-success text-success' : 'bg-light-secondary text-secondary' }}">
                                {{ strtoupper($row[4]) }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('master.ui', ['feature' => $moduleKey, 'page' => 'show']) }}"
                                    class="btn btn-sm btn-outline-info">Show</a>
                                <a href="{{ route('master.ui', ['feature' => $moduleKey, 'page' => 'edit']) }}"
                                    class="btn btn-sm btn-outline-primary">Edit</a>
                                <button type="button" class="btn btn-sm btn-outline-danger" disabled>Delete</button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @elseif (in_array($pageKey, ['create', 'edit'], true))
        <form class="row g-3" action="javascript:void(0)">
            @foreach ($config['fields'] as $field)
                <div class="col-md-6">
                    <label class="form-label">{{ $field['label'] }}</label>
                    <input type="text" class="form-control" value="{{ $field['value'] }}">
                </div>
            @endforeach

            <div class="col-12">
                <label class="form-label">Alamat</label>
                <textarea rows="3" class="form-control">Jl. Contoh Alamat No. 10</textarea>
            </div>

            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select class="form-select">
                    <option selected>Active</option>
                    <option>Inactive</option>
                </select>
            </div>

            <div class="col-12 d-flex gap-2 flex-wrap pt-2">
                <button type="button" class="btn btn-primary ui-btn">
                    <i class="ti ti-device-floppy me-1"></i>{{ $pageKey === 'create' ? 'Simpan' : 'Update' }}
                </button>
                <a href="{{ route('master.ui', ['feature' => $moduleKey, 'page' => 'index']) }}"
                    class="btn btn-light ui-btn">Batal</a>
            </div>
        </form>
    @else
        <div class="row g-3">
            @foreach ($config['detail'] as $label => $value)
                <div class="col-md-6">
                    <div class="detail-item">
                        <span class="detail-label">{{ $label }}</span>
                        <div class="detail-value">{{ $value }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

@once
    @push('styles')
        <style>
            .master-crud-card {
                border: 1px solid #e5eaf2;
                border-radius: 14px;
                box-shadow: 0 10px 28px rgba(15, 23, 42, .06);
                background: #fff;
            }

            .master-crud-card .ui-btn {
                border-radius: .65rem;
                font-weight: 600;
                padding: .55rem .95rem;
            }

            .master-crud-card .form-label {
                font-size: .78rem;
                text-transform: uppercase;
                letter-spacing: .04em;
                color: #64748b;
                font-weight: 700;
                margin-bottom: .4rem;
            }

            .master-crud-card .form-control,
            .master-crud-card .form-select {
                border: 1px solid #dbe3ef;
                border-radius: .65rem;
                min-height: 42px;
                padding-left: .8rem;
                padding-right: .8rem;
            }

            .master-crud-card .form-control:focus,
            .master-crud-card .form-select:focus {
                border-color: #bfd3ff;
                box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
            }

            .master-crud-card .detail-item {
                border: 1px solid #e5eaf2;
                background: #fbfdff;
                border-radius: .8rem;
                padding: .85rem .95rem;
                height: 100%;
            }

            .master-crud-card .detail-label {
                display: block;
                font-size: .72rem;
                text-transform: uppercase;
                letter-spacing: .04em;
                color: #64748b;
                font-weight: 700;
                margin-bottom: .3rem;
            }

            .master-crud-card .detail-value {
                color: #0f172a;
                font-size: .96rem;
                font-weight: 600;
            }

            @media (max-width: 768px) {
                .master-crud-card .ui-btn {
                    width: 100%;
                    justify-content: center;
                    display: inline-flex;
                    align-items: center;
                }
            }
        </style>
    @endpush
@endonce
