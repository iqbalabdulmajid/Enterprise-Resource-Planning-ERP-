@extends('layouts.app')

@section('content')
    <!-- Header Banner -->
    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="card border-0 overflow-hidden position-relative" style="background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%); box-shadow: 0 10px 30px rgba(79, 70, 229, 0.15);">
                <div class="card-body p-4 p-md-5 position-relative z-index-1 text-white">
                    <span class="badge bg-white/20 text-white rounded-pill px-3 py-1 mb-3 text-uppercase fw-bold letter-spacing-1" style="backdrop-filter: blur(10px); background: rgba(255,255,255,0.15);">Akses Kontrol</span>
                    <h2 class="fw-bold text-white mb-2 fs-1">Manajemen Pengguna</h2>
                    <p class="mb-0 text-white-50 fs-5 max-w-2xl">Kelola hak akses pengguna sistem, buat akun staf baru, edit profil dan peran (role), serta nonaktifkan akun.</p>
                </div>
                <div class="position-absolute end-0 bottom-0 opacity-10 translate-middle-y me-5 d-none d-lg-block">
                    <i class="ti ti-users text-white" style="font-size: 180px;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats summary cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-muted small mb-1 fw-bold text-uppercase">Total Staf</h6>
                        <h3 class="fw-bold text-dark mb-0">{{ $users->count() }}</h3>
                    </div>
                    <div class="icon-box bg-light-primary text-primary rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                        <i class="ti ti-users fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-muted small mb-1 fw-bold text-uppercase">Admin</h6>
                        <h3 class="fw-bold text-dark mb-0">{{ $users->where('role.value', 'admin')->count() }}</h3>
                    </div>
                    <div class="icon-box bg-light-danger text-danger rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                        <i class="ti ti-shield-lock fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-muted small mb-1 fw-bold text-uppercase">Sales & Finance</h6>
                        <h3 class="fw-bold text-dark mb-0">{{ $users->whereIn('role.value', ['sales', 'finance'])->count() }}</h3>
                    </div>
                    <div class="icon-box bg-light-success text-success rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                        <i class="ti ti-report-money fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-muted small mb-1 fw-bold text-uppercase">Logistik & Ops</h6>
                        <h3 class="fw-bold text-dark mb-0">{{ $users->whereIn('role.value', ['inventory', 'procurement'])->count() }}</h3>
                    </div>
                    <div class="icon-box bg-light-info text-info rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                        <i class="ti ti-package fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Card table -->
    <div class="card border-0 shadow-sm p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0 text-dark">Daftar Pengguna</h5>
            <button class="btn btn-primary rounded-pill px-4" onclick="showAddUserModal()">
                <i class="ti ti-plus me-1"></i>Tambah User Baru
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" data-datatable>
                <thead>
                    <tr>
                        <th>Nama Pengguna</th>
                        <th>Alamat Email</th>
                        <th>Hak Akses / Peran</th>
                        <th>Dibuat Pada</th>
                        <th class="text-center" style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $u)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="avatar bg-light-primary text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 38px; height: 38px;">
                                        {{ strtoupper(substr($u->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark">{{ $u->name }}</div>
                                        <small class="text-muted">ID: #{{ $u->id }}</small>
                                    </div>
                                </div>
                            </td>
                            <td><span class="font-monospace text-dark">{{ $u->email }}</span></td>
                            <td>
                                @if ($u->roleValue() === 'admin')
                                    <span class="badge bg-light-danger text-danger rounded-pill px-2.5 py-1 fw-bold fs-7">ADMIN</span>
                                @elseif ($u->roleValue() === 'finance')
                                    <span class="badge bg-light-success text-success rounded-pill px-2.5 py-1 fw-bold fs-7">FINANCE</span>
                                @elseif ($u->roleValue() === 'sales')
                                    <span class="badge bg-light-primary text-primary rounded-pill px-2.5 py-1 fw-bold fs-7">SALES</span>
                                @elseif ($u->roleValue() === 'inventory')
                                    <span class="badge bg-light-info text-info rounded-pill px-2.5 py-1 fw-bold fs-7">INVENTORY</span>
                                @elseif ($u->roleValue() === 'procurement')
                                    <span class="badge bg-light-warning text-warning rounded-pill px-2.5 py-1 fw-bold fs-7">PROCUREMENT</span>
                                @else
                                    <span class="badge bg-light-secondary text-secondary rounded-pill px-2.5 py-1 fw-bold fs-7">{{ strtoupper($u->roleValue()) }}</span>
                                @endif
                            </td>
                            <td class="text-muted small">{{ $u->created_at->format('d M Y H:i') }}</td>
                            <td class="text-center">
                                <div class="d-flex gap-2 justify-content-center">
                                    <button class="btn btn-sm btn-icon btn-light text-primary rounded-circle" 
                                            onclick="showEditUserModal({{ $u->id }}, '{{ addslashes($u->name) }}', '{{ addslashes($u->email) }}', '{{ $u->roleValue() }}')">
                                        <i class="ti ti-pencil"></i>
                                    </button>
                                    @if ($u->id !== auth()->id())
                                        <form method="POST" action="{{ route('admin.users.destroy', $u) }}" data-confirm-delete="true" data-confirm-title="Hapus User?" data-confirm-text="Apakah Anda yakin ingin menghapus akun {{ $u->name }}?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-icon btn-light text-danger rounded-circle">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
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
        .btn-icon {
            width: 32px;
            height: 32px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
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
        .form-control, .form-select {
            border: 1px solid #dbe3ef;
            border-radius: 8px;
            padding: 10px 14px;
        }
        .form-control:focus, .form-select:focus {
            border-color: #bfd3ff;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }
    </style>
@endpush

@push('scripts')
    <script>
        function showAddUserModal() {
            Swal.fire({
                title: 'Tambah Pengguna Baru',
                html: `
                    <form id="swal-add-user-form" action="{{ route('admin.users.store') }}" method="POST" class="text-start">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Nama Staf</label>
                            <input type="text" name="name" id="swal-user-name" class="form-control" placeholder="Nama lengkap staf" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Alamat Email</label>
                            <input type="email" name="email" id="swal-user-email" class="form-control font-monospace" placeholder="staf@myerp.test" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Hak Akses / Peran (Role)</label>
                            <select name="role" id="swal-user-role" class="form-select" required>
                                <option value="" disabled selected>Pilih Peran...</option>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->value }}">{{ $role->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label text-muted small fw-bold">Password Akun</label>
                            <input type="password" name="password" id="swal-user-password" class="form-control font-monospace" placeholder="Minimal 8 karakter" required>
                        </div>
                    </form>
                `,
                showCancelButton: true,
                confirmButtonText: 'Tambah Akun',
                cancelButtonText: 'Batal',
                focusConfirm: false,
                preConfirm: () => {
                    const name = document.getElementById('swal-user-name').value;
                    const email = document.getElementById('swal-user-email').value;
                    const role = document.getElementById('swal-user-role').value;
                    const password = document.getElementById('swal-user-password').value;
                    if (!name || !email || !role || !password) {
                        Swal.showValidationMessage('Semua input wajib diisi!');
                        return false;
                    }
                    return { name, email, role, password };
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('swal-add-user-form').submit();
                }
            });
        }

        function showEditUserModal(id, name, email, roleValue) {
            Swal.fire({
                title: 'Edit Pengguna',
                html: `
                    <form id="swal-edit-user-form-${id}" action="/admin/users/${id}" method="POST" class="text-start">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Nama Staf</label>
                            <input type="text" name="name" id="swal-user-name-${id}" class="form-control" value="${name}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Alamat Email</label>
                            <input type="email" name="email" id="swal-user-email-${id}" class="form-control font-monospace" value="${email}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Hak Akses / Peran (Role)</label>
                            <select name="role" id="swal-user-role-${id}" class="form-select" required>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->value }}" ${roleValue === '{{ $role->value }}' ? 'selected' : ''}>
                                        {{ $role->label() }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label text-muted small fw-bold">Password Baru <span class="text-muted fw-normal">(Opsional)</span></label>
                            <input type="password" name="password" id="swal-user-password-${id}" class="form-control font-monospace" placeholder="Kosongkan jika tidak diganti">
                        </div>
                    </form>
                `,
                showCancelButton: true,
                confirmButtonText: 'Simpan Perubahan',
                cancelButtonText: 'Batal',
                focusConfirm: false,
                preConfirm: () => {
                    const nameVal = document.getElementById(`swal-user-name-${id}`).value;
                    const emailVal = document.getElementById(`swal-user-email-${id}`).value;
                    const roleVal = document.getElementById(`swal-user-role-${id}`).value;
                    if (!nameVal || !emailVal || !roleVal) {
                        Swal.showValidationMessage('Nama, Email, dan Role wajib diisi!');
                        return false;
                    }
                    return { name: nameVal, email: emailVal, role: roleVal };
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(`swal-edit-user-form-${id}`).submit();
                }
            });
        }
    </script>
@endpush
