# ERP Laravel Setup Roadmap (Proper for Business)

Dokumen ini adalah panduan implementasi ERP berbasis Laravel dari tahap awal sampai production-ready, dengan fokus pada:

- struktur kode yang mudah di-maintain,
- role dan approval yang proper untuk bisnis,
- proses delivery yang aman,
- kesiapan audit dan scaling.

## 1. Tujuan dan Prinsip Arsitektur

### Tujuan

- Membangun ERP yang stabil untuk operasional harian.
- Memudahkan maintenance jangka panjang.
- Menjaga keamanan data dan kontrol akses.
- Memungkinkan bertahap dari MVP ke enterprise.

### Prinsip

- Modular monolith: satu aplikasi, dipisah per domain bisnis.
- Thin Controller, Fat Service: controller tipis, logika di service.
- Validasi terpusat di Form Request.
- Otorisasi ketat pakai Policy/Gate + role/permission.
- Setiap transaksi kritikal wajib audit trail.

## 2. Struktur Folder yang Disarankan

```text
app/
  Modules/
    Admin/
      Controllers/
      Requests/
      Services/
      Repositories/
      Models/
      Policies/
      routes.php
    Master/
      Controllers/
      Requests/
      Services/
      Repositories/
      Models/
      Policies/
      routes.php
    Sales/
      Controllers/
      Requests/
      Services/
      Repositories/
      Models/
      Policies/
      routes.php
    Procurement/
      Controllers/
      Requests/
      Services/
      Repositories/
      Models/
      Policies/
      routes.php
    Inventory/
      Controllers/
      Requests/
      Services/
      Repositories/
      Models/
      Policies/
      routes.php
    Finance/
      Controllers/
      Requests/
      Services/
      Repositories/
      Models/
      Policies/
      routes.php
  Shared/
    Enums/
    DTOs/
    Traits/
    Helpers/
    Exceptions/

database/
  migrations/
    admin/
    master/
    sales/
    procurement/
    inventory/
    finance/
  seeders/
    admin/
    master/
    sales/
    procurement/
    inventory/
    finance/
```

Catatan:

- Tetap gunakan `App\Http\Controllers` untuk bootstrap awal jika perlu, lalu migrasi bertahap ke `app/Modules`.
- View bisa dipisah per modul di `resources/views/{module}`.

## 3. Setup Fundamental (Week 0)

### Environment dan tools

- Pastikan `.env` untuk local, staging, production terpisah.
- Set `APP_ENV`, `APP_DEBUG`, `APP_URL` sesuai environment.
- Aktifkan queue driver (database/redis) dari awal.
- Gunakan cache dan session driver yang jelas per environment.

### Quality gate

- Aktifkan formatter/linter (Laravel Pint).
- Tambahkan static analysis (PHPStan/Psalm) minimal level awal.
- Terapkan branch strategy (`main`, `develop`, `feature/*`, `hotfix/*`).
- Terapkan pull request template dan code review checklist.

### Security baseline

- Pakai HTTPS di staging/prod.
- Atur `SESSION_SECURE_COOKIE=true` di prod.
- Rotasi key dan secrets dengan prosedur.
- Batasi endpoint sensitif dengan rate limit.

## 4. Modul dan Prioritas Fitur

### Phase 1 (MVP)

1. Admin
   - User management
   - Role dan permission
   - Audit log
2. Master
   - Customer, supplier, product, category, unit, warehouse, tax
3. Sales basic
   - Quotation, sales order, invoice, payment
4. Procurement basic
   - PR, PO, goods receipt
5. Inventory basic
   - Stock in/out, transfer, adjustment

### Phase 2

1. Finance
   - COA, journal posting otomatis, ledger
   - Laporan keuangan inti
2. Approval matrix
   - Rule approval berdasar nominal dan jabatan
3. Dashboard KPI

### Phase 3

1. HR/Payroll (opsional)
2. Integrasi eksternal (payment, e-faktur, marketplace, WA)
3. Optimasi performa lanjutan

## 5. Role dan Permission yang Proper

### Role minimum

- Super Admin (system only)
- Owner/Director (cross-branch read + high approval)
- Admin Cabang
- Sales Staff
- Purchasing Staff
- Warehouse Staff
- Finance Staff
- Auditor (read-only + audit)

### Rule akses penting

- Least privilege: user hanya dapat akses minimum.
- Separation of duties: maker, approver, poster dipisah.
- Data scope: company/branch/warehouse level restriction.
- Semua aksi kritikal (`approve`, `post`, `cancel`, `void`) wajib tercatat.

### Paket yang direkomendasikan

- `spatie/laravel-permission` untuk RBAC.
- (Opsional) activity log package untuk jejak audit.

## 6. Database Design dan Data Governance

### Desain data

- Gunakan UUID atau big integer konsisten dari awal.
- Terapkan foreign key dan index untuk kolom pencarian/filter.
- Simpan status dokumen dengan enum atau tabel referensi yang konsisten.
- Hindari hard delete untuk dokumen transaksi; gunakan status `cancelled/void`.

### Governance

- Lock period akuntansi bulanan.
- Nomor dokumen unik per modul + cabang + periode.
- Definisikan kebijakan retensi data dan backup.

## 7. Alur Kode yang Maintainable

### Controller

- Hanya: menerima request, authorize, panggil service, return response.

### Service

- Menangani business rule lintas model.
- Menjalankan transaction boundary (`DB::transaction`) untuk proses kritikal.

### Repository

- Menangani query kompleks/listing/filter/report.

### Request

- Semua validasi input dipusatkan di Form Request.

### Policy

- Otorisasi per action (`view`, `create`, `approve`, `post`).

## 8. Standar API/Web dan Konvensi

- Naming route per modul: `sales.orders.index`, `inventory.adjustments.store`.
- Gunakan resource response untuk API konsisten.
- Error format seragam (kode, pesan, detail validasi).
- Gunakan pagination default untuk listing.
- Gunakan filter dan sort yang jelas (`?branch_id=&status=&from=&to=`).

## 9. Testing Strategy (Wajib untuk Proper Business)

### Prioritas test

1. Feature test alur transaksi inti (SO -> Delivery -> Invoice -> Payment).
2. Feature test procurement (PR -> PO -> GRN -> Vendor Bill).
3. Policy test untuk hak akses.
4. Unit test service dengan business rule nominal approval.

### Target awal

- Semua use case kritikal punya test minimal happy path + 1-2 gagal path.
- PR tidak boleh merge jika test inti gagal.

## 10. Observability dan Operasional

### Logging

- Pisahkan log aplikasi, audit, dan integration error.
- Tambahkan correlation ID per request penting.

### Monitoring

- Pantau failed jobs, queue latency, dan error rate.
- Buat alert untuk error berulang di modul kritikal.

### Backup dan recovery

- Backup DB harian + verifikasi restore berkala.
- Siapkan SOP incident response.

## 11. DevOps dan Deployment

### Environment

- Local, Staging, Production dengan konfigurasi terpisah.
- Staging wajib mirror konfigurasi penting production.

### CI/CD minimum

1. Install dependencies.
2. Run Pint/static analysis.
3. Run test.
4. Deploy jika semua lolos.

### Release management

- Gunakan migration backward-compatible jika memungkinkan.
- Terapkan changelog dan release notes.

## 12. Roadmap Eksekusi 12 Minggu

### Minggu 1-2

- Finalisasi requirement proses bisnis.
- Setup role-permission, audit, dan skeleton modul.
- Setup quality gate dan pipeline basic.

### Minggu 3-4

- Master data lengkap + seeder awal.
- Sales basic: quotation dan sales order.

### Minggu 5-6

- Sales invoice + payment.
- Procurement: PR dan PO.

### Minggu 7-8

- Goods receipt + inventory movement + adjustment.
- Report operasional dasar.

### Minggu 9-10

- Finance posting otomatis.
- Ledger + laporan keuangan dasar.

### Minggu 11-12

- Hardening security dan performa.
- UAT, perbaikan bug, go-live checklist.

## 13. Checklist Go-Live

- Semua role dan permission tervalidasi.
- Approval matrix berjalan sesuai nominal.
- Audit trail aktif untuk aksi sensitif.
- Backup dan restore sudah dites.
- UAT sign-off dari user bisnis.
- SOP support pasca go-live tersedia.

## 14. Deliverable yang Harus Ada

- Dokumen requirement dan flow proses.
- ERD final + data dictionary.
- Matrix role-permission.
- Dokumen approval matrix.
- SOP deployment, backup, incident.
- Test report sebelum release.

## 15. Next Step Praktis (langsung dikerjakan)

1. Install dan konfigurasi role-permission package.
2. Buat skeleton `app/Modules` untuk 6 modul inti.
3. Buat migration tabel master data + index.
4. Implement 1 end-to-end flow dulu: Sales Order sampai Invoice.
5. Tambahkan feature test untuk flow tersebut.

Jika kelima langkah ini selesai, fondasi ERP kamu sudah kuat dan siap dikembangkan ke level enterprise.
