@extends('layouts.app')

@section('content')
    <!-- Header Banner -->
    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="card border-0 overflow-hidden position-relative" style="background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); box-shadow: 0 10px 30px rgba(30, 41, 59, 0.15);">
                <div class="card-body p-4 p-md-5 position-relative z-index-1 text-white">
                    <span class="badge bg-white/20 text-white rounded-pill px-3 py-1 mb-3 text-uppercase fw-bold letter-spacing-1" style="backdrop-filter: blur(10px); background: rgba(255,255,255,0.15);">Akses Kontrol</span>
                    <h2 class="fw-bold text-white mb-2 fs-1">Peran Pengguna (Roles)</h2>
                    <p class="mb-0 text-white-50 fs-5 max-w-2xl">Definisi peran jabatan staf di dalam sistem ERP beserta tugas operasional masing-masing departemen.</p>
                </div>
                <div class="position-absolute end-0 bottom-0 opacity-10 translate-middle-y me-5 d-none d-lg-block">
                    <i class="ti ti-shield-lock text-white" style="font-size: 180px;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Roles list grid -->
    <div class="row g-4">
        @php
            $roleDetails = [
                'admin' => [
                    'title' => 'System Administrator',
                    'desc' => 'Memiliki hak akses penuh mutlak untuk seluruh modul bisnis, manajemen data master, kontrol user, log audit sistem, serta konfigurasi server & email.',
                    'color' => 'danger',
                    'icon' => 'ti ti-shield-lock'
                ],
                'master' => [
                    'title' => 'Master Data Controller',
                    'desc' => 'Bertanggung jawab memelihara keakuratan data master perusahaan (Katalog Produk, Kategori, Satuan Unit, Database Customer & Supplier, Pajak, dan Gudang).',
                    'color' => 'secondary',
                    'icon' => 'ti ti-database'
                ],
                'sales' => [
                    'title' => 'Sales Officer',
                    'desc' => 'Mengelola proses penjualan hulu ke hilir: Penawaran Harga (Quotation), Sales Order (SO), Surat Jalan (Delivery), Invoice Penjualan, Retur Masuk, dan History Pembayaran.',
                    'color' => 'primary',
                    'icon' => 'ti ti-shopping-cart'
                ],
                'procurement' => [
                    'title' => 'Procurement Officer',
                    'desc' => 'Mengurus pengadaan barang dagang ke vendor: Pengajuan PR internal, rilis RFQ penawaran vendor, Purchase Order (PO) resmi, Goods Receipt gudang, dan Faktur Tagihan Vendor.',
                    'color' => 'warning',
                    'icon' => 'ti ti-shopping-cart-plus'
                ],
                'inventory' => [
                    'title' => 'Inventory / Warehouse Keeper',
                    'desc' => 'Mengatur pergerakan fisik stok barang: Transfer saldo stok antar gudang, penyesuaian (adjustment), audit stok fisik berkala (stock opname), serta batas minimum reorder rules.',
                    'color' => 'info',
                    'icon' => 'ti ti-package'
                ],
                'finance' => [
                    'title' => 'Finance & Accounting Specialist',
                    'desc' => 'Mengelola jurnal akuntansi perusahaan: Entri Jurnal Umum, posting buku besar, penagihan piutang, pelunasan hutang supplier, rekonsiliasi bank, dan laporan keuangan P&L/Neraca.',
                    'color' => 'success',
                    'icon' => 'ti ti-report-money'
                ]
            ];
        @endphp

        @foreach ($roles as $role)
            @php
                $details = $roleDetails[$role->value] ?? [
                    'title' => $role->label(),
                    'desc' => 'Peran pengguna sistem ERP.',
                    'color' => 'primary',
                    'icon' => 'ti ti-user'
                ];
                $userCount = \App\Models\User::where('role', $role->value)->count();
            @endphp
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm transition-all role-card">
                    <div class="card-body p-4 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div class="icon-box bg-light-{{ $details['color'] }} text-{{ $details['color'] }} rounded-3 d-flex align-items-center justify-content-center" style="width: 46px; height: 46px;">
                                    <i class="{{ $details['icon'] }} fs-3"></i>
                                </div>
                                <span class="badge bg-light-{{ $details['color'] }} text-{{ $details['color'] }} rounded-pill px-3 py-1.5 fw-bold" style="font-size: 11px;">
                                    {{ $userCount }} USER AKTIF
                                </span>
                            </div>
                            <h5 class="fw-bold text-dark mb-2">{{ $details['title'] }}</h5>
                            <span class="badge bg-secondary-subtle text-secondary font-monospace mb-3" style="font-size: 10px;">ROLE CODE: {{ strtoupper($role->value) }}</span>
                            <p class="text-muted small mb-0 lh-base">{{ $details['desc'] }}</p>
                        </div>
                        <div class="mt-4 pt-3 border-top d-flex align-items-center justify-content-between">
                            <span class="text-muted small">Status: <strong class="text-success">Aktif di Sistem</strong></span>
                            <a href="{{ route('admin.ui', ['feature' => 'permissions']) }}" class="btn-link text-{{ $details['color'] }} fw-semibold text-decoration-none small">
                                Hak Akses <i class="ti ti-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection

@push('styles')
    <style>
        .card {
            border: 1px solid #e5eaf2 !important;
            border-radius: 12px !important;
        }
        .role-card {
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            background: #ffffff;
        }
        .role-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(15, 23, 42, 0.08) !important;
        }
        .icon-box {
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .bg-light-primary {
            background-color: rgba(37, 99, 235, 0.08) !important;
        }
        .bg-light-info {
            background-color: rgba(6, 182, 212, 0.08) !important;
        }
        .bg-light-warning {
            background-color: rgba(245, 158, 11, 0.08) !important;
        }
        .bg-light-success {
            background-color: rgba(16, 185, 129, 0.08) !important;
        }
        .bg-light-danger {
            background-color: rgba(239, 68, 68, 0.08) !important;
        }
        .bg-light-secondary {
            background-color: rgba(100, 116, 139, 0.08) !important;
        }
        .text-primary {
            color: #2563eb !important;
        }
        .text-info {
            color: #0891b2 !important;
        }
        .text-warning {
            color: #d97706 !important;
        }
        .text-success {
            color: #059669 !important;
        }
        .text-danger {
            color: #dc2626 !important;
        }
        .text-secondary {
            color: #475569 !important;
        }
    </style>
@endpush
