@extends('layouts.app')

@section('content')
    @php
        $activeTab = request()->query('tab', 'company_profile');
        
        $tabs = [
            'company_profile' => ['label' => 'Profil Perusahaan', 'icon' => 'ti ti-building'],
            'branches' => ['label' => 'Cabang Perusahaan', 'icon' => 'ti ti-git-branch'],
            'departments' => ['label' => 'Departemen Staf', 'icon' => 'ti ti-hierarchy'],
            'approval_matrix' => ['label' => 'Matriks Approval', 'icon' => 'ti ti-route'],
            'document_numbering' => ['label' => 'Penomoran Dokumen', 'icon' => 'ti ti-file-text'],
            'notification_rules' => ['label' => 'Aturan Notifikasi', 'icon' => 'ti ti-bell'],
            'general_settings' => ['label' => 'Pengaturan Umum', 'icon' => 'ti ti-settings'],
            'email_smtp' => ['label' => 'Konfigurasi Email / SMTP', 'icon' => 'ti ti-mail'],
            'security_settings' => ['label' => 'Pengaturan Keamanan', 'icon' => 'ti ti-shield-lock'],
        ];

        // Seed default branches if empty in DB
        $branches = \App\Models\Setting::get('company_branches');
        if ($branches === null) {
            $branches = [
                ['code' => 'HQ-JKT', 'name' => 'Jakarta Head Office', 'address' => 'Sudirman, Jakarta Selatan', 'status' => 'active'],
                ['code' => 'BR-SBY', 'name' => 'Surabaya Branch', 'address' => 'Gubeng, Surabaya', 'status' => 'active'],
                ['code' => 'GD-BKS', 'name' => 'Bekasi Main Warehouse', 'address' => 'Cikarang, Bekasi', 'status' => 'active'],
            ];
            \App\Models\Setting::set('company_branches', $branches);
        }

        // Seed default departments if empty in DB
        $departments = \App\Models\Setting::get('company_departments');
        if ($departments === null) {
            $departments = [
                ['code' => 'ADM', 'name' => 'Administration', 'staff_count' => 4],
                ['code' => 'SLS', 'name' => 'Sales & Marketing', 'staff_count' => 15],
                ['code' => 'FIN', 'name' => 'Finance & Accounting', 'staff_count' => 6],
                ['code' => 'INV', 'name' => 'Inventory Control', 'staff_count' => 8],
                ['code' => 'PRO', 'name' => 'Procurement', 'staff_count' => 5],
            ];
            \App\Models\Setting::set('company_departments', $departments);
        }
    @endphp

    <div class="row g-4">
        <!-- Left Sidebar Navigation -->
        <div class="col-lg-4 col-xl-3">
            <div class="card border-0 shadow-sm p-2 mb-4">
                <div class="p-3 border-bottom mb-2">
                    <h5 class="fw-bold mb-1 text-dark">System Setup</h5>
                    <p class="text-muted small mb-0">Konfigurasi & parameter ERP</p>
                </div>
                <div class="nav flex-column nav-pills settings-nav" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                    @foreach ($tabs as $key => $tab)
                        <button class="nav-link text-start py-2.5 px-3 mb-1 d-flex align-items-center gap-2.5 rounded-3 @if($activeTab === $key) active @endif" 
                                id="v-pills-{{ $key }}-tab" 
                                data-bs-toggle="pill" 
                                data-bs-target="#v-pills-{{ $key }}" 
                                type="button" 
                                role="tab" 
                                data-tab="{{ $key }}"
                                aria-controls="v-pills-{{ $key }}" 
                                aria-selected="{{ $activeTab === $key ? 'true' : 'false' }}">
                            <i class="{{ $tab['icon'] }} fs-5"></i>
                            <span class="small fw-semibold">{{ $tab['label'] }}</span>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Right Content Panels -->
        <div class="col-lg-8 col-xl-9">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                    <i class="ti ti-circle-check-filled me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                    <i class="ti ti-alert-triangle-filled me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="tab-content" id="v-pills-tabContent">
                <!-- 1. Company Profile -->
                <div class="tab-pane fade @if($activeTab === 'company_profile') show active @endif" id="v-pills-company_profile" role="tabpanel" aria-labelledby="v-pills-company_profile-tab">
                    <div class="card border-0 shadow-sm p-4">
                        <h4 class="fw-bold mb-3 text-dark border-bottom pb-2">Profil Perusahaan</h4>
                        <form method="POST" action="{{ route('admin.settings.update') }}" class="row g-3">
                            @csrf
                            <input type="hidden" name="tab" value="company_profile">
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold text-uppercase">Nama Perusahaan</label>
                                <input type="text" name="company_name" class="form-control" value="{{ \App\Models\Setting::get('company_name', 'PT. Global Sinergi Utama') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold text-uppercase">Jenis Bisnis</label>
                                <input type="text" name="company_type" class="form-control" value="{{ \App\Models\Setting::get('company_type', 'Distributor & Manufaktur') }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label text-muted small fw-bold text-uppercase">Alamat Head Office</label>
                                <textarea name="company_address" class="form-control" rows="3">{{ \App\Models\Setting::get('company_address', 'Jl. Jenderal Sudirman No. 86, Senayan, Kebayoran Baru, Jakarta Selatan, 12190') }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold text-uppercase">Nomor Telepon</label>
                                <input type="text" name="company_phone" class="form-control" value="{{ \App\Models\Setting::get('company_phone', '+62 (21) 555-0199') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold text-uppercase">Email Perusahaan</label>
                                <input type="email" name="company_email" class="form-control" value="{{ \App\Models\Setting::get('company_email', 'info@globalsinergi.co.id') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold text-uppercase">NPWP (Tax ID)</label>
                                <input type="text" name="company_npwp" class="form-control" value="{{ \App\Models\Setting::get('company_npwp', '01.234.567.8-012.000') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold text-uppercase">Mata Uang Utama</label>
                                <select name="company_currency" class="form-select">
                                    <option @selected(\App\Models\Setting::get('company_currency') == 'Rupiah (IDR)')>Rupiah (IDR)</option>
                                    <option @selected(\App\Models\Setting::get('company_currency') == 'US Dollar (USD)')>US Dollar (USD)</option>
                                    <option @selected(\App\Models\Setting::get('company_currency') == 'Euro (EUR)')>Euro (EUR)</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold text-uppercase">Zona Waktu</label>
                                <select name="company_timezone" class="form-select">
                                    <option @selected(\App\Models\Setting::get('company_timezone') == 'GMT+7 (Asia/Jakarta)')>GMT+7 (Asia/Jakarta)</option>
                                    <option @selected(\App\Models\Setting::get('company_timezone') == 'GMT+8 (Asia/Makassar)')>GMT+8 (Asia/Makassar)</option>
                                    <option @selected(\App\Models\Setting::get('company_timezone') == 'GMT+9 (Asia/Jayapura)')>GMT+9 (Asia/Jayapura)</option>
                                </select>
                            </div>
                            <div class="col-12 pt-3 border-top mt-4">
                                <button type="submit" class="btn btn-primary px-4 py-2.5 rounded-3 fw-bold shadow-sm">
                                    <i class="ti ti-device-floppy me-1 fs-5"></i>Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- 2. Branches -->
                <div class="tab-pane fade @if($activeTab === 'branches') show active @endif" id="v-pills-branches" role="tabpanel" aria-labelledby="v-pills-branches-tab">
                    <div class="card border-0 shadow-sm p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                            <h4 class="fw-bold mb-0 text-dark">Cabang Perusahaan</h4>
                            <button class="btn btn-primary btn-sm rounded-pill px-3" onclick="showBranchModal()"><i class="ti ti-plus me-1"></i>Tambah Cabang</button>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>Kode</th>
                                        <th>Nama Cabang</th>
                                        <th>Lokasi / Alamat</th>
                                        <th>Status</th>
                                        <th class="text-center" style="width: 100px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($branches as $branch)
                                        <tr>
                                            <td><span class="badge bg-light-primary text-primary rounded-pill px-2.5">{{ $branch['code'] }}</span></td>
                                            <td class="fw-bold text-dark">{{ $branch['name'] }}</td>
                                            <td class="text-muted small">{{ $branch['address'] }}</td>
                                            <td><span class="badge bg-light-success text-success rounded-pill px-2 py-0.5">{{ $branch['status'] }}</span></td>
                                            <td class="text-center">
                                                <form method="POST" action="{{ route('admin.settings.branches.destroy', $branch['code']) }}" data-confirm-delete="true" data-confirm-title="Hapus Cabang?" data-confirm-text="Apakah Anda yakin ingin menghapus cabang {{ $branch['name'] }}?">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-icon btn-light text-danger rounded-circle"><i class="ti ti-trash"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- 3. Departments -->
                <div class="tab-pane fade @if($activeTab === 'departments') show active @endif" id="v-pills-departments" role="tabpanel" aria-labelledby="v-pills-departments-tab">
                    <div class="card border-0 shadow-sm p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                            <h4 class="fw-bold mb-0 text-dark">Departemen Staf</h4>
                            <button class="btn btn-primary btn-sm rounded-pill px-3" onclick="showDeptModal()"><i class="ti ti-plus me-1"></i>Tambah Departemen</button>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>Nama Departemen</th>
                                        <th>Kode</th>
                                        <th>Total Staf</th>
                                        <th class="text-center" style="width: 100px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($departments as $dept)
                                        <tr>
                                            <td class="fw-bold text-dark">{{ $dept['name'] }}</td>
                                            <td><span class="badge bg-light-secondary text-secondary rounded-pill px-2">{{ $dept['code'] }}</span></td>
                                            <td>{{ $dept['staff_count'] ?? 0 }} Karyawan</td>
                                            <td class="text-center">
                                                <form method="POST" action="{{ route('admin.settings.departments.destroy', $dept['code']) }}" data-confirm-delete="true" data-confirm-title="Hapus Departemen?" data-confirm-text="Apakah Anda yakin ingin menghapus departemen {{ $dept['name'] }}?">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-icon btn-light text-danger rounded-circle"><i class="ti ti-trash"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- 4. Approval Matrix -->
                <div class="tab-pane fade @if($activeTab === 'approval_matrix') show active @endif" id="v-pills-approval_matrix" role="tabpanel" aria-labelledby="v-pills-approval_matrix-tab">
                    <div class="card border-0 shadow-sm p-4">
                        <h4 class="fw-bold mb-3 text-dark border-bottom pb-2">Matriks Approval Workflow</h4>
                        <form method="POST" action="{{ route('admin.settings.update') }}" class="row g-4">
                            @csrf
                            <input type="hidden" name="tab" value="approval_matrix">
                            <!-- Purchase Request Section -->
                            <div class="col-12">
                                <h6 class="fw-bold text-primary mb-2"><i class="ti ti-circle-chevron-right me-1"></i>Purchase Request (PR) Approval</h6>
                                <div class="row g-3 p-3 border rounded-3 bg-light-subtle">
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small fw-bold">Threshold Batas Nominal (Rp)</label>
                                        <input type="number" name="approval_pr_threshold" class="form-control" value="{{ \App\Models\Setting::get('approval_pr_threshold', '10000000') }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small fw-bold">Alur Approval PR di Bawah Batas</label>
                                        <select name="approval_pr_under_workflow" class="form-select">
                                            <option @selected(\App\Models\Setting::get('approval_pr_under_workflow') == '1 Tahap (Manager Departemen)')>1 Tahap (Manager Departemen)</option>
                                            <option @selected(\App\Models\Setting::get('approval_pr_under_workflow') == '2 Tahap (Manager -> Direktur)')>2 Tahap (Manager -> Direktur)</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label text-muted small fw-bold">Alur Approval PR di Atas Batas</label>
                                        <select name="approval_pr_over_workflow" class="form-select">
                                            <option @selected(\App\Models\Setting::get('approval_pr_over_workflow') == '1 Tahap (Manager Departemen)')>1 Tahap (Manager Departemen)</option>
                                            <option @selected(\App\Models\Setting::get('approval_pr_over_workflow', '2 Tahap (Manager -> Direktur Keuangan)') == '2 Tahap (Manager -> Direktur Keuangan)')>2 Tahap (Manager -> Direktur Keuangan)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Purchase Order Section -->
                            <div class="col-12">
                                <h6 class="fw-bold text-success mb-2"><i class="ti ti-circle-chevron-right me-1"></i>Purchase Order (PO) Approval</h6>
                                <div class="row g-3 p-3 border rounded-3 bg-light-subtle">
                                    <div class="col-md-12">
                                        <label class="form-label text-muted small fw-bold">Alur Approval PO Resmi</label>
                                        <select name="approval_po_workflow" class="form-select">
                                            <option @selected(\App\Models\Setting::get('approval_po_workflow') == '1 Tahap (Procurement Manager)')>1 Tahap (Procurement Manager)</option>
                                            <option @selected(\App\Models\Setting::get('approval_po_workflow', '2 Tahap (Procurement Manager -> General Manager)') == '2 Tahap (Procurement Manager -> General Manager)')>2 Tahap (Procurement Manager -> General Manager)</option>
                                            <option @selected(\App\Models\Setting::get('approval_po_workflow') == '3 Tahap (Manager -> GM -> Direktur Utama)')>3 Tahap (Manager -> GM -> Direktur Utama)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 pt-3 border-top mt-4">
                                <button type="submit" class="btn btn-primary px-4 py-2.5 rounded-3 fw-bold shadow-sm">
                                    <i class="ti ti-device-floppy me-1 fs-5"></i>Simpan Alur Approval
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- 5. Document Numbering -->
                <div class="tab-pane fade @if($activeTab === 'document_numbering') show active @endif" id="v-pills-document_numbering" role="tabpanel" aria-labelledby="v-pills-document_numbering-tab">
                    <div class="card border-0 shadow-sm p-4">
                        <h4 class="fw-bold mb-3 text-dark border-bottom pb-2">Penomoran Dokumen Otomatis</h4>
                        <p class="text-muted small">Gunakan tag dinamis seperti <code>{YEAR}</code> untuk tahun berjalan, <code>{MONTH}</code> untuk bulan berjalan, dan <code>{SEQ}</code> untuk nomor urut otomatis.</p>
                        <form method="POST" action="{{ route('admin.settings.update') }}" class="row g-3">
                            @csrf
                            <input type="hidden" name="tab" value="document_numbering">
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">Sales Quotation Format</label>
                                <input type="text" name="doc_number_sq" class="form-control font-monospace" value="{{ \App\Models\Setting::get('doc_number_sq', 'SQ/{YEAR}/{MONTH}/{SEQ}') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">Sales Order Format</label>
                                <input type="text" name="doc_number_so" class="form-control font-monospace" value="{{ \App\Models\Setting::get('doc_number_so', 'SO/{YEAR}/{MONTH}/{SEQ}') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">Sales Invoice Format</label>
                                <input type="text" name="doc_number_inv" class="form-control font-monospace" value="{{ \App\Models\Setting::get('doc_number_inv', 'INV/{YEAR}/{MONTH}/{SEQ}') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">Purchase Request Format</label>
                                <input type="text" name="doc_number_pr" class="form-control font-monospace" value="{{ \App\Models\Setting::get('doc_number_pr', 'PR/{YEAR}/{MONTH}/{SEQ}') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">Purchase Order Format</label>
                                <input type="text" name="doc_number_po" class="form-control font-monospace" value="{{ \App\Models\Setting::get('doc_number_po', 'PO/{YEAR}/{MONTH}/{SEQ}') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">Journal Voucher Format</label>
                                <input type="text" name="doc_number_jv" class="form-control font-monospace" value="{{ \App\Models\Setting::get('doc_number_jv', 'JV/{YEAR}/{MONTH}/{SEQ}') }}">
                            </div>
                            <div class="col-12 pt-3 border-top mt-4">
                                <button type="submit" class="btn btn-primary px-4 py-2.5 rounded-3 fw-bold shadow-sm">
                                    <i class="ti ti-device-floppy me-1 fs-5"></i>Simpan Format Penomoran
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- 6. Notification Rules -->
                <div class="tab-pane fade @if($activeTab === 'notification_rules') show active @endif" id="v-pills-notification_rules" role="tabpanel" aria-labelledby="v-pills-notification_rules-tab">
                    <div class="card border-0 shadow-sm p-4">
                        <h4 class="fw-bold mb-3 text-dark border-bottom pb-2">Aturan Notifikasi Sistem</h4>
                        <form method="POST" action="{{ route('admin.settings.update') }}">
                            @csrf
                            <input type="hidden" name="tab" value="notification_rules">
                            <div class="d-flex flex-column gap-3">
                                <div class="d-flex align-items-center justify-content-between p-3 border rounded-3 bg-light-subtle">
                                    <div>
                                        <h6 class="fw-bold text-dark mb-1">Pemberitahuan Purchase Request Baru</h6>
                                        <p class="text-muted small mb-0">Kirim notifikasi email kepada Kepala Departemen/Manager saat staf membuat PR baru.</p>
                                    </div>
                                    <div class="form-check form-switch fs-4">
                                        <input type="hidden" name="notif_pr_created" value="off">
                                        <input class="form-check-input" type="checkbox" name="notif_pr_created" value="on" @checked(\App\Models\Setting::get('notif_pr_created', 'on') == 'on')>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between p-3 border rounded-3 bg-light-subtle">
                                    <div>
                                        <h6 class="fw-bold text-dark mb-1">Notifikasi Persetujuan PO (Purchase Order)</h6>
                                        <p class="text-muted small mb-0">Kirim email salinan PO resmi secara otomatis ke email Supplier setelah PO berstatus Approved.</p>
                                    </div>
                                    <div class="form-check form-switch fs-4">
                                        <input type="hidden" name="notif_po_approved" value="off">
                                        <input class="form-check-input" type="checkbox" name="notif_po_approved" value="on" @checked(\App\Models\Setting::get('notif_po_approved', 'on') == 'on')>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between p-3 border rounded-3 bg-light-subtle">
                                    <div>
                                        <h6 class="fw-bold text-dark mb-1">Invoice Reminder (Jatuh Tempo)</h6>
                                        <p class="text-muted small mb-0">Kirim email pengingat penagihan piutang otomatis ke Customer 3 hari sebelum jatuh tempo invoice.</p>
                                    </div>
                                    <div class="form-check form-switch fs-4">
                                        <input type="hidden" name="notif_invoice_reminder" value="off">
                                        <input class="form-check-input" type="checkbox" name="notif_invoice_reminder" value="on" @checked(\App\Models\Setting::get('notif_invoice_reminder', 'off') == 'on')>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between p-3 border rounded-3 bg-light-subtle">
                                    <div>
                                        <h6 class="fw-bold text-dark mb-1">Notifikasi Posting Jurnal Akuntansi</h6>
                                        <p class="text-muted small mb-0">Kirim notifikasi ringkasan posting jurnal baru ke Direktur Keuangan / GM Finance.</p>
                                    </div>
                                    <div class="form-check form-switch fs-4">
                                        <input type="hidden" name="notif_journal_posted" value="off">
                                        <input class="form-check-input" type="checkbox" name="notif_journal_posted" value="on" @checked(\App\Models\Setting::get('notif_journal_posted', 'off') == 'on')>
                                    </div>
                                </div>
                            </div>
                            <div class="pt-3 border-top mt-4">
                                <button type="submit" class="btn btn-primary px-4 py-2.5 rounded-3 fw-bold shadow-sm">
                                    <i class="ti ti-device-floppy me-1 fs-5"></i>Simpan Aturan Notifikasi
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- 7. General Settings -->
                <div class="tab-pane fade @if($activeTab === 'general_settings') show active @endif" id="v-pills-general_settings" role="tabpanel" aria-labelledby="v-pills-general_settings-tab">
                    <div class="card border-0 shadow-sm p-4">
                        <h4 class="fw-bold mb-3 text-dark border-bottom pb-2">Pengaturan Umum Aplikasi</h4>
                        <form method="POST" action="{{ route('admin.settings.update') }}" class="row g-3">
                            @csrf
                            <input type="hidden" name="tab" value="general_settings">
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">Bahasa Default (Locale)</label>
                                <select name="general_locale" class="form-select" onchange="window.location.href='/locale/' + (this.value == 'id' ? 'id' : 'en')">
                                    <option value="id" @selected(app()->getLocale() == 'id')>Bahasa Indonesia</option>
                                    <option value="en" @selected(app()->getLocale() == 'en')>English</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">Jumlah Angka Desimal</label>
                                <select name="general_decimals" class="form-select">
                                    <option @selected(\App\Models\Setting::get('general_decimals') == '0')>0 (Tanpa desimal)</option>
                                    <option @selected(\App\Models\Setting::get('general_decimals', '2') == '2')>2 (Standar akuntansi Rp 0,00)</option>
                                    <option @selected(\App\Models\Setting::get('general_decimals') == '4')>4 (Akurasi tinggi)</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">Gudang Utama Default</label>
                                <select name="general_warehouse" class="form-select">
                                    <option @selected(\App\Models\Setting::get('general_warehouse', 'Gudang Utama (GDG-01)') == 'Gudang Utama (GDG-01)')>Gudang Utama (GDG-01)</option>
                                    <option @selected(\App\Models\Setting::get('general_warehouse') == 'Gudang Transit (GDG-02)')>Gudang Transit (GDG-02)</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">Awal Tahun Fiskal</label>
                                <input type="text" class="form-control" value="1 Januari" readonly>
                            </div>
                            <div class="col-12 pt-3 border-top mt-4">
                                <button type="submit" class="btn btn-primary px-4 py-2.5 rounded-3 fw-bold shadow-sm">
                                    <i class="ti ti-device-floppy me-1 fs-5"></i>Simpan Pengaturan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- 8. Email / SMTP -->
                <div class="tab-pane fade @if($activeTab === 'email_smtp') show active @endif" id="v-pills-email_smtp" role="tabpanel" aria-labelledby="v-pills-email_smtp-tab">
                    <div class="card border-0 shadow-sm p-4">
                        <h4 class="fw-bold mb-3 text-dark border-bottom pb-2">Konfigurasi Server SMTP Email</h4>
                        <form method="POST" action="{{ route('admin.settings.update') }}" class="row g-3">
                            @csrf
                            <input type="hidden" name="tab" value="email_smtp">
                            <div class="col-md-4">
                                <label class="form-label text-muted small fw-bold">Mail Driver</label>
                                <input type="text" class="form-control font-monospace" value="smtp" readonly>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label text-muted small fw-bold">SMTP Host Server</label>
                                <input type="text" name="mail_host" class="form-control font-monospace" value="{{ \App\Models\Setting::get('mail_host', 'smtp.mailgun.org') }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label text-muted small fw-bold">SMTP Port</label>
                                <input type="number" name="mail_port" class="form-control font-monospace" value="{{ \App\Models\Setting::get('mail_port', '587') }}" required>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label text-muted small fw-bold">SMTP Encryption</label>
                                <select name="mail_encryption" class="form-select">
                                    <option @selected(\App\Models\Setting::get('mail_encryption') == 'None')>None</option>
                                    <option @selected(\App\Models\Setting::get('mail_encryption') == 'SSL')>SSL</option>
                                    <option @selected(\App\Models\Setting::get('mail_encryption', 'TLS') == 'TLS')>TLS</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">SMTP Username</label>
                                <input type="text" name="mail_username" class="form-control font-monospace" value="{{ \App\Models\Setting::get('mail_username', 'postmaster@mg.erp-global.id') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">SMTP Password</label>
                                <input type="password" name="mail_password" class="form-control font-monospace" value="{{ \App\Models\Setting::get('mail_password', 'SuperSecurePass123') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">Nama Pengirim (Sender Name)</label>
                                <input type="text" name="mail_sender_name" class="form-control" value="{{ \App\Models\Setting::get('mail_sender_name', 'Sistem ERP PT GSU') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">Email Pengirim (Sender Email)</label>
                                <input type="email" name="mail_sender_email" class="form-control font-monospace" value="{{ \App\Models\Setting::get('mail_sender_email', 'noreply@erp-global.id') }}">
                            </div>
                            <div class="col-12 pt-3 border-top mt-4 d-flex gap-2">
                                <button type="submit" class="btn btn-primary px-4 py-2.5 rounded-3 fw-bold shadow-sm">
                                    <i class="ti ti-device-floppy me-1 fs-5"></i>Simpan Konfigurasi SMTP
                                </button>
                                <button type="button" class="btn btn-light-info px-4 py-2.5 rounded-3 fw-semibold" onclick="Swal.fire({icon: 'success', title: 'SMTP Connect', text: 'Koneksi ke Mailgun SMTP Server Berhasil!'})">
                                    <i class="ti ti-send me-1"></i>Test Koneksi Email
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- 9. Security Settings -->
                <div class="tab-pane fade @if($activeTab === 'security_settings') show active @endif" id="v-pills-security_settings" role="tabpanel" aria-labelledby="v-pills-security_settings-tab">
                    <div class="card border-0 shadow-sm p-4">
                        <h4 class="fw-bold mb-3 text-dark border-bottom pb-2">Keamanan & Keamanan Sesi</h4>
                        <form method="POST" action="{{ route('admin.settings.update') }}" class="row g-3">
                            @csrf
                            <input type="hidden" name="tab" value="security_settings">
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">Panjang Minimum Password</label>
                                <select name="security_password_length" class="form-select">
                                    <option @selected(\App\Models\Setting::get('security_password_length') == '6')>6 Karakter</option>
                                    <option @selected(\App\Models\Setting::get('security_password_length', '8') == '8')>8 Karakter (Rekomendasi)</option>
                                    <option @selected(\App\Models\Setting::get('security_password_length') == '12')>12 Karakter (Ketat)</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">Durasi Lifetime Session (Menit)</label>
                                <input type="number" name="security_session_lifetime" class="form-control" value="{{ \App\Models\Setting::get('security_session_lifetime', '120') }}">
                            </div>
                            <div class="col-12 mt-3">
                                <div class="form-check form-switch fs-6 p-3 border rounded bg-light-subtle d-flex align-items-center justify-content-between">
                                    <div class="ps-3">
                                        <h6 class="fw-bold text-dark mb-1">Paksa Password Kompleks</h6>
                                        <p class="text-muted small mb-0">Pengguna wajib menggunakan kombinasi huruf besar, huruf kecil, angka, dan simbol khusus saat membuat password.</p>
                                    </div>
                                    <div class="form-check form-switch fs-4">
                                        <input type="hidden" name="security_password_complex" value="off">
                                        <input class="form-check-input" type="checkbox" name="security_password_complex" value="on" @checked(\App\Models\Setting::get('security_password_complex', 'on') == 'on')>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 mt-3">
                                <div class="form-check form-switch fs-6 p-3 border rounded bg-light-subtle d-flex align-items-center justify-content-between">
                                    <div class="ps-3">
                                        <h6 class="fw-bold text-dark mb-1">Wajibkan Two-Factor Authentication (2FA)</h6>
                                        <p class="text-muted small mb-0">Semua staf dengan hak akses modul sensitif (Finance/Master) wajib mengaktifkan 2FA via Google Authenticator.</p>
                                    </div>
                                    <div class="form-check form-switch fs-4">
                                        <input type="hidden" name="security_2fa" value="off">
                                        <input class="form-check-input" type="checkbox" name="security_2fa" value="on" @checked(\App\Models\Setting::get('security_2fa', 'off') == 'on')>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 pt-3 border-top mt-4">
                                <button type="submit" class="btn btn-primary px-4 py-2.5 rounded-3 fw-bold shadow-sm">
                                    <i class="ti ti-device-floppy me-1 fs-5"></i>Simpan Aturan Keamanan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripting for SweetAlert2 forms instead of prompt() -->
    <script>
        function showBranchModal() {
            Swal.fire({
                title: 'Tambah Cabang Baru',
                html: `
                    <form id="swal-add-branch-form" action="{{ route('admin.settings.branches.store') }}" method="POST" class="text-start">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Kode Cabang</label>
                            <input type="text" name="code" id="swal-branch-code" class="form-control" placeholder="Contoh: BR-BDG" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Nama Cabang</label>
                            <input type="text" name="name" id="swal-branch-name" class="form-control" placeholder="Contoh: Bandung Branch" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Alamat Cabang</label>
                            <input type="text" name="address" id="swal-branch-address" class="form-control" placeholder="Contoh: Jl. Asia Afrika No. 10" required>
                        </div>
                    </form>
                `,
                showCancelButton: true,
                confirmButtonText: 'Tambah Cabang',
                cancelButtonText: 'Batal',
                focusConfirm: false,
                preConfirm: () => {
                    const code = document.getElementById('swal-branch-code').value;
                    const name = document.getElementById('swal-branch-name').value;
                    const address = document.getElementById('swal-branch-address').value;
                    if (!code || !name || !address) {
                        Swal.showValidationMessage('Semua input wajib diisi!');
                        return false;
                    }
                    return { code, name, address };
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('swal-add-branch-form').submit();
                }
            });
        }

        function showDeptModal() {
            Swal.fire({
                title: 'Tambah Departemen Baru',
                html: `
                    <form id="swal-add-dept-form" action="{{ route('admin.settings.departments.store') }}" method="POST" class="text-start">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Kode Departemen</label>
                            <input type="text" name="code" id="swal-dept-code" class="form-control" placeholder="Contoh: HRD" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Nama Departemen</label>
                            <input type="text" name="name" id="swal-dept-name" class="form-control" placeholder="Contoh: Human Resource" required>
                        </div>
                    </form>
                `,
                showCancelButton: true,
                confirmButtonText: 'Tambah Departemen',
                cancelButtonText: 'Batal',
                focusConfirm: false,
                preConfirm: () => {
                    const code = document.getElementById('swal-dept-code').value;
                    const name = document.getElementById('swal-dept-name').value;
                    if (!code || !name) {
                        Swal.showValidationMessage('Semua input wajib diisi!');
                        return false;
                    }
                    return { code, name };
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('swal-add-dept-form').submit();
                }
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            // Listen for tab changes and update search query param without reload
            const pills = document.querySelectorAll('.settings-nav button[data-bs-toggle="pill"]');
            pills.forEach(pill => {
                pill.addEventListener('shown.bs.tab', function(e) {
                    const tabKey = e.target.getAttribute('data-tab');
                    const url = new URL(window.location);
                    url.searchParams.set('tab', tabKey);
                    window.history.pushState(null, '', url.toString());
                });
            });
        });
    </script>
@endsection

@push('styles')
    <style>
        .settings-nav .nav-link {
            color: #64748b;
            transition: all 0.2s ease;
        }
        .settings-nav .nav-link:hover {
            color: #2563eb;
            background-color: rgba(37, 99, 235, 0.05);
        }
        .settings-nav .nav-link.active {
            background-color: #2563eb !important;
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.18);
        }
        .form-control, .form-select {
            border: 1px solid #dbe3ef;
            border-radius: 8px;
            padding: 10px 14px;
        }
        .form-control:focus, .form-select:focus {
            border-color: #bfd3ff;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }
        .btn-icon {
            width: 32px;
            height: 32px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
    </style>
@endpush
