@extends('layouts.app')

@section('content')
    <!-- Header Banner -->
    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="card border-0 overflow-hidden position-relative" style="background: linear-gradient(135deg, #0f766e 0%, #115e59 100%); box-shadow: 0 10px 30px rgba(17, 94, 89, 0.15);">
                <div class="card-body p-4 p-md-5 position-relative z-index-1 text-white">
                    <span class="badge bg-white/20 text-white rounded-pill px-3 py-1 mb-3 text-uppercase fw-bold letter-spacing-1" style="backdrop-filter: blur(10px); background: rgba(255,255,255,0.15);">Akses Kontrol</span>
                    <h2 class="fw-bold text-white mb-2 fs-1">Matriks Hak Akses (Permissions)</h2>
                    <p class="mb-0 text-white-50 fs-5 max-w-2xl">Visualisasi matriks izin baca (Read), tulis/ubah (Write), dan hapus (Delete) untuk setiap modul bisnis sistem ERP.</p>
                </div>
                <div class="position-absolute end-0 bottom-0 opacity-10 translate-middle-y me-5 d-none d-lg-block">
                    <i class="ti ti-key text-white" style="font-size: 180px;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Permissions Matrix Card -->
    <div class="card border-0 shadow-sm p-4">
        <h5 class="fw-bold mb-4 text-dark border-bottom pb-2">Matriks Hak Akses Modul</h5>
        <div class="table-responsive">
            <table class="table table-bordered align-middle text-center mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="text-start" style="width: 260px;">Modul Bisnis</th>
                        <th style="width: 140px;">Admin</th>
                        <th style="width: 140px;">Master Data</th>
                        <th style="width: 140px;">Sales</th>
                        <th style="width: 140px;">Procurement</th>
                        <th style="width: 140px;">Inventory</th>
                        <th style="width: 140px;">Finance</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- 1. Master Data -->
                    <tr>
                        <td class="text-start fw-bold text-dark">
                            <i class="ti ti-database me-2 text-secondary"></i>Master Data
                            <div class="text-muted small fw-normal mt-0.5">Produk, Customer, Supplier, Gudang, Satuan, Pajak</div>
                        </td>
                        <td><span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1">READ / WRITE / DELETE</span></td>
                        <td><span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1">READ / WRITE / DELETE</span></td>
                        <td><span class="badge bg-light-primary text-primary rounded-pill px-2.5 py-1">READ ONLY</span></td>
                        <td><span class="badge bg-light-primary text-primary rounded-pill px-2.5 py-1">READ ONLY</span></td>
                        <td><span class="badge bg-light-primary text-primary rounded-pill px-2.5 py-1">READ ONLY</span></td>
                        <td><span class="badge bg-light-primary text-primary rounded-pill px-2.5 py-1">READ ONLY</span></td>
                    </tr>
                    <!-- 2. Sales & Invoices -->
                    <tr>
                        <td class="text-start fw-bold text-dark">
                            <i class="ti ti-shopping-cart me-2 text-primary"></i>Sales & Orders
                            <div class="text-muted small fw-normal mt-0.5">Quotation, Sales Order, Invoice Penjualan, Retur</div>
                        </td>
                        <td><span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1">READ / WRITE / DELETE</span></td>
                        <td><span class="badge bg-light-secondary text-secondary rounded-pill px-2.5 py-1">NO ACCESS</span></td>
                        <td><span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1">READ / WRITE / DELETE</span></td>
                        <td><span class="badge bg-light-secondary text-secondary rounded-pill px-2.5 py-1">NO ACCESS</span></td>
                        <td><span class="badge bg-light-primary text-primary rounded-pill px-2.5 py-1">READ ONLY</span></td>
                        <td><span class="badge bg-info-subtle text-info border border-info-subtle rounded-pill px-2.5 py-1">READ / WRITE (PAY)</span></td>
                    </tr>
                    <!-- 3. Procurement -->
                    <tr>
                        <td class="text-start fw-bold text-dark">
                            <i class="ti ti-shopping-cart-plus me-2 text-warning"></i>Procurement
                            <div class="text-muted small fw-normal mt-0.5">PR, RFQ, Purchase Order, Bill Vendor</div>
                        </td>
                        <td><span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1">READ / WRITE / DELETE</span></td>
                        <td><span class="badge bg-light-secondary text-secondary rounded-pill px-2.5 py-1">NO ACCESS</span></td>
                        <td><span class="badge bg-light-secondary text-secondary rounded-pill px-2.5 py-1">NO ACCESS</span></td>
                        <td><span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1">READ / WRITE / DELETE</span></td>
                        <td><span class="badge bg-light-primary text-primary rounded-pill px-2.5 py-1">READ ONLY</span></td>
                        <td><span class="badge bg-info-subtle text-info border border-info-subtle rounded-pill px-2.5 py-1">READ / WRITE (BILL)</span></td>
                    </tr>
                    <!-- 4. Inventory -->
                    <tr>
                        <td class="text-start fw-bold text-dark">
                            <i class="ti ti-package me-2 text-info"></i>Inventory & Stocks
                            <div class="text-muted small fw-normal mt-0.5">Stok Balance, Transfer Gudang, Adjustment, Opname</div>
                        </td>
                        <td><span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1">READ / WRITE / DELETE</span></td>
                        <td><span class="badge bg-light-secondary text-secondary rounded-pill px-2.5 py-1">NO ACCESS</span></td>
                        <td><span class="badge bg-light-primary text-primary rounded-pill px-2.5 py-1">READ ONLY</span></td>
                        <td><span class="badge bg-light-primary text-primary rounded-pill px-2.5 py-1">READ ONLY</span></td>
                        <td><span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1">READ / WRITE / DELETE</span></td>
                        <td><span class="badge bg-light-secondary text-secondary rounded-pill px-2.5 py-1">NO ACCESS</span></td>
                    </tr>
                    <!-- 5. Finance -->
                    <tr>
                        <td class="text-start fw-bold text-dark">
                            <i class="ti ti-report-money me-2 text-success"></i>Finance & Accounting
                            <div class="text-muted small fw-normal mt-0.5">COA, Entri Jurnal, Buku Besar, AR/AP, Laporan Keuangan</div>
                        </td>
                        <td><span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1">READ / WRITE / DELETE</span></td>
                        <td><span class="badge bg-light-secondary text-secondary rounded-pill px-2.5 py-1">NO ACCESS</span></td>
                        <td><span class="badge bg-info-subtle text-info border border-info-subtle rounded-pill px-2.5 py-1">READ ONLY (AR INDEX)</span></td>
                        <td><span class="badge bg-light-secondary text-secondary rounded-pill px-2.5 py-1">NO ACCESS</span></td>
                        <td><span class="badge bg-light-secondary text-secondary rounded-pill px-2.5 py-1">NO ACCESS</span></td>
                        <td><span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1">READ / WRITE / DELETE</span></td>
                    </tr>
                    <!-- 6. System Settings -->
                    <tr>
                        <td class="text-start fw-bold text-dark">
                            <i class="ti ti-settings me-2 text-danger"></i>System Settings
                            <div class="text-muted small fw-normal mt-0.5">Profil HO, Alur Approval, Notifikasi, SMTP, Keamanan</div>
                        </td>
                        <td><span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1">READ / WRITE / DELETE</span></td>
                        <td><span class="badge bg-light-secondary text-secondary rounded-pill px-2.5 py-1">NO ACCESS</span></td>
                        <td><span class="badge bg-light-secondary text-secondary rounded-pill px-2.5 py-1">NO ACCESS</span></td>
                        <td><span class="badge bg-light-secondary text-secondary rounded-pill px-2.5 py-1">NO ACCESS</span></td>
                        <td><span class="badge bg-light-secondary text-secondary rounded-pill px-2.5 py-1">NO ACCESS</span></td>
                        <td><span class="badge bg-light-secondary text-secondary rounded-pill px-2.5 py-1">NO ACCESS</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .card {
            border: 1px solid #e5eaf2 !important;
            border-radius: 12px !important;
        }
        .table th {
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            color: #475569;
            font-weight: 700;
        }
    </style>
@endpush
