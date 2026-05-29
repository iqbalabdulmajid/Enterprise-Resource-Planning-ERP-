# My ERP

My ERP adalah aplikasi ERP berbasis Laravel untuk mengelola proses operasional perusahaan dari master data, penjualan, pembelian, stok, sampai keuangan. Project ini menggunakan struktur modular di dalam `app/Modules` supaya setiap domain bisnis memiliki controller, model, service, repository, request, route, dan view sendiri.

## Daftar Isi

- [Teknologi](#teknologi)
- [Instalasi](#instalasi)
- [Akun Demo](#akun-demo)
- [Role dan Hak Akses](#role-dan-hak-akses)
- [Fitur Per Modul](#fitur-per-modul)
- [Alur Utama Sistem](#alur-utama-sistem)
- [Screenshot yang Disarankan](#screenshot-yang-disarankan)
- [Struktur Project](#struktur-project)
- [Testing](#testing)

## Teknologi

- PHP `^8.2`
- Laravel `^12.0`
- SQLite/MySQL sesuai konfigurasi `.env`
- Vite `^6.0.11`
- Tailwind CSS `^4.0.0`
- PHPUnit `^11.5.3`
- Simple DataTables untuk tabel interaktif

## Instalasi

1. Clone atau salin project ke web server lokal.

   ```bash
   cd C:\laragon\www\my_erp
   ```

2. Install dependency PHP.

   ```bash
   composer install
   ```

3. Install dependency frontend.

   ```bash
   npm install
   ```

4. Salin file environment.

   ```bash
   copy .env.example .env
   ```

5. Generate application key.

   ```bash
   php artisan key:generate
   ```

6. Atur koneksi database di `.env`.

   Untuk SQLite:

   ```env
   DB_CONNECTION=sqlite
   DB_DATABASE=C:\laragon\www\my_erp\database\database.sqlite
   ```

   Untuk MySQL, sesuaikan `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`.

7. Jalankan migrasi dan seeder.

   ```bash
   php artisan migrate --seed
   ```

8. Jalankan aplikasi.

   ```bash
   php artisan serve
   npm run dev
   ```

9. Buka aplikasi di browser.

   ```text
   http://127.0.0.1:8000
   ```

## Akun Demo

Seeder membuat beberapa akun awal dengan password yang sama.

| Role | Email | Password |
| --- | --- | --- |
| Admin | `admin@myerp.test` | `password` |
| Master Data | `master@myerp.test` | `password` |
| Inventory | `inventory@myerp.test` | `password` |
| Procurement | `procurement@myerp.test` | `password` |
| Sales | `sales@myerp.test` | `password` |
| Finance | `finance@myerp.test` | `password` |

## Role dan Hak Akses

| Role | Akses Utama |
| --- | --- |
| Admin | Dashboard admin, pengaturan sistem, user, role, permission, audit log, dan akses lintas modul bisnis. |
| Master Data | Dashboard master data dan CRUD data dasar perusahaan. |
| Inventory | Dashboard inventory, saldo stok, kartu stok, transfer, adjustment, opname, dan reorder rule. |
| Procurement | Dashboard procurement, purchase request, RFQ, purchase order, goods receipt, vendor bill, dan retur pembelian. |
| Sales | Dashboard sales, quotation, sales order, delivery, invoice, payment, retur penjualan, dan pembayaran piutang. |
| Finance | Dashboard finance, COA, jurnal, ledger, piutang, hutang, rekonsiliasi bank, dan laporan keuangan. |

## Fitur Per Modul

### 1. Authentication dan Bahasa

- Login dan logout.
- Redirect otomatis ke dashboard sesuai role.
- Middleware role untuk membatasi akses modul.
- Switch bahasa `id` dan `en` melalui menu topbar.

### 2. Admin

Fitur admin berfokus pada konfigurasi sistem dan akses pengguna.

- Dashboard admin.
- Manajemen user: tambah, ubah, dan hapus user.
- Pengaturan company profile.
- Pengaturan cabang.
- Pengaturan departemen.
- Pengaturan workflow:
  - Approval matrix.
  - Document numbering.
  - Notification rules.
- Pengaturan sistem:
  - General settings.
  - Email SMTP.
  - Security settings.
- Halaman role dan permission.
- Audit log untuk melihat jejak aktivitas sistem.

Route utama:

- `/admin`
- `/admin/ui/users`
- `/admin/ui/settings`
- `/admin/ui/roles`
- `/admin/ui/permissions`
- `/admin/ui/audit-logs`

### 3. Master Data

Modul ini menyimpan data dasar yang dipakai oleh modul sales, procurement, inventory, dan finance.

- Dashboard master data.
- Produk.
- Customer.
- Supplier.
- Kategori produk.
- Unit/satuan.
- Warehouse/gudang.
- Pajak.
- CRUD lengkap untuk setiap master data.

Route utama:

- `/master/dashboard`
- `/master/products`
- `/master/customers`
- `/master/suppliers`
- `/master/categories`
- `/master/units`
- `/master/warehouses`
- `/master/taxes`

### 4. Sales

Modul sales mengelola proses penjualan dari penawaran sampai pembayaran dan retur.

- Dashboard sales.
- Quotation:
  - CRUD quotation.
  - Print quotation.
  - Convert quotation menjadi sales order.
- Sales order:
  - CRUD sales order.
  - Print sales order.
  - Convert sales order menjadi invoice.
- Delivery:
  - Buat delivery.
  - Print delivery.
  - Complete delivery.
- Invoice:
  - CRUD invoice.
  - Print invoice.
- Payment:
  - Daftar pembayaran/piutang dari invoice.
- Sales return:
  - Buat retur penjualan.
  - Complete retur.
  - Update stok saat retur selesai.

Route utama:

- `/sales/dashboard`
- `/sales/quotations`
- `/sales/orders`
- `/sales/deliveries`
- `/sales/invoices`
- `/sales/payments`
- `/sales/returns`

### 5. Procurement

Modul procurement mengelola proses pembelian dari permintaan sampai tagihan vendor dan retur pembelian.

- Dashboard procurement.
- Purchase request:
  - CRUD purchase request.
  - Print purchase request.
  - Convert ke RFQ.
  - Convert langsung ke purchase order.
- RFQ:
  - CRUD RFQ.
  - Print RFQ.
  - Convert RFQ ke purchase order.
- Purchase order:
  - CRUD purchase order.
  - Print purchase order.
  - Convert ke goods receipt.
  - Convert ke vendor bill.
- Goods receipt:
  - CRUD penerimaan barang.
  - Print goods receipt.
  - Update stok saat barang diterima.
- Vendor bill:
  - CRUD tagihan vendor.
  - Print vendor bill.
- Procurement return:
  - Buat retur pembelian.
  - Complete retur.
  - Update stok saat retur selesai.

Route utama:

- `/procurement`
- `/procurement/requests`
- `/procurement/rfqs`
- `/procurement/orders`
- `/procurement/receipts`
- `/procurement/vendor-bills`
- `/procurement/returns`

### 6. Inventory

Modul inventory mengelola saldo stok, pergerakan stok, dan kontrol minimum stok.

- Dashboard inventory.
- Stock balance per produk dan warehouse.
- Stock ledger/kartu stok per produk dan warehouse.
- Stock transfer:
  - CRUD transfer antar gudang.
  - Complete transfer untuk memindahkan stok.
- Stock adjustment:
  - CRUD adjustment stok.
  - Complete adjustment untuk menambah/mengurangi stok.
- Stock opname:
  - CRUD opname.
  - Complete opname untuk menyesuaikan stok fisik.
- Reorder rule:
  - CRUD aturan minimum stok.
  - Digunakan sebagai dasar pemantauan reorder.

Route utama:

- `/inventory`
- `/inventory/stocks`
- `/inventory/stocks/{warehouse}/{product}/ledger`
- `/inventory/transfers`
- `/inventory/adjustments`
- `/inventory/opnames`
- `/inventory/reorder-rules`

### 7. Finance

Modul finance mengelola pencatatan akuntansi, pembayaran, rekonsiliasi, dan laporan.

- Dashboard finance.
- Chart of Accounts (COA):
  - CRUD akun.
  - Detail ledger per akun.
  - Export ledger ke CSV.
- Journal:
  - Buat jurnal manual.
  - Lihat detail jurnal.
  - Hapus jurnal.
- Receivables/piutang:
  - Daftar invoice yang belum lunas.
  - Input pembayaran piutang.
  - Dapat diakses role `admin`, `finance`, dan `sales`.
- Payables/hutang:
  - Daftar vendor bill yang belum lunas.
  - Input pembayaran hutang.
- Bank reconciliation:
  - CRUD rekonsiliasi bank.
  - Complete rekonsiliasi.
- Reports:
  - Laporan laba rugi.
  - Laporan neraca.
  - Export laba rugi ke CSV.
  - Export neraca ke CSV.

Route utama:

- `/finance`
- `/finance/coas`
- `/finance/journals`
- `/finance/receivables`
- `/finance/payables`
- `/finance/bank-reconciliations`
- `/finance/reports`

## Alur Utama Sistem

### Alur Sales

```text
Quotation -> Sales Order -> Delivery -> Invoice -> Receivable Payment
                                         |
                                         -> Sales Return
```

### Alur Procurement

```text
Purchase Request -> RFQ -> Purchase Order -> Goods Receipt -> Vendor Bill -> Payable Payment
                                    |
                                    -> Procurement Return
```

### Alur Inventory

```text
Goods Receipt / Delivery / Return / Adjustment / Transfer / Opname
                         -> Stock Balance
                         -> Stock Ledger
```

### Alur Finance

```text
Sales Invoice -> Receivable
Vendor Bill   -> Payable
Payment       -> Journal
COA           -> Ledger
Journal       -> Financial Reports
```

## Screenshot yang Disarankan

Belum ada folder screenshot dokumentasi khusus di project ini. Asset gambar yang ada saat ini berada di `public/assets/images` dan lebih banyak berisi asset template/theme, bukan screenshot fitur ERP.

Untuk dokumentasi final, siapkan screenshot berikut:

| Nama File Disarankan | Isi Screenshot |
| --- | --- |
| `docs/screenshots/01-login.png` | Halaman login. |
| `docs/screenshots/02-admin-dashboard.png` | Dashboard admin. |
| `docs/screenshots/03-admin-settings.png` | Pengaturan company profile/cabang/departemen. |
| `docs/screenshots/04-master-products.png` | List produk master data. |
| `docs/screenshots/05-master-product-form.png` | Form tambah/ubah produk. |
| `docs/screenshots/06-sales-dashboard.png` | Dashboard sales. |
| `docs/screenshots/07-sales-quotation.png` | Detail quotation atau print quotation. |
| `docs/screenshots/08-sales-order.png` | Detail sales order dan tombol convert. |
| `docs/screenshots/09-sales-invoice-print.png` | Print invoice. |
| `docs/screenshots/10-procurement-dashboard.png` | Dashboard procurement. |
| `docs/screenshots/11-purchase-request.png` | Detail purchase request dan tombol convert. |
| `docs/screenshots/12-purchase-order-print.png` | Print purchase order. |
| `docs/screenshots/13-goods-receipt.png` | Penerimaan barang. |
| `docs/screenshots/14-inventory-stock.png` | Stock balance. |
| `docs/screenshots/15-inventory-ledger.png` | Stock ledger/kartu stok. |
| `docs/screenshots/16-inventory-transfer.png` | Transfer stok. |
| `docs/screenshots/17-finance-dashboard.png` | Dashboard finance. |
| `docs/screenshots/18-finance-coa.png` | Chart of Accounts. |
| `docs/screenshots/19-finance-journal.png` | Detail jurnal. |
| `docs/screenshots/20-finance-reports.png` | Laporan laba rugi/neraca. |
| `docs/screenshots/21-bank-reconciliation.png` | Detail rekonsiliasi bank. |

Jika screenshot sudah dibuat, tambahkan ke README dengan format berikut:

```md
![Login](docs/screenshots/01-login.png)
```

## Struktur Project

```text
app/
  Modules/
    Admin/
    Finance/
    Inventory/
    Master/
    Procurement/
    Sales/
  Shared/
    Enums/
    Helpers/
database/
  migrations/
  seeders/
resources/
  views/
    admin/
    finance/
    inventory/
    master/
    procurement/
    sales/
routes/
  web.php
tests/
  Feature/
  Unit/
```

Catatan struktur:

- Semua route modul dimuat otomatis dari `routes/web.php` melalui file `app/Modules/*/routes.php`.
- View menggunakan layout utama `resources/views/layouts/app.blade.php`.
- Print document menggunakan layout `resources/views/layouts/print.blade.php`.
- Komponen tabel reusable berada di `resources/views/shared/components/datatable-card.blade.php`.
- Helper audit aktivitas berada di `app/Shared/Helpers/ActivityLogger.php`.

## Testing

Project memiliki feature test untuk modul utama.

Jalankan seluruh test:

```bash
php artisan test
```

Test yang tersedia mencakup:

- CRUD master data.
- Flow sales.
- Flow procurement.
- Flow inventory.
- Flow finance.
- Payment piutang dan hutang.
- Bank reconciliation.
- Print dan export.

## Catatan Pengembangan

- Tambahkan fitur baru dengan mengikuti pola modul yang sudah ada: `Controllers`, `Models`, `Requests`, `Repositories`, `Services`, `routes.php`, dan view terkait.
- Gunakan middleware role untuk membatasi akses modul.
- Pastikan perubahan pada transaksi stok tetap memperbarui stock balance dan stock ledger.
- Pastikan transaksi finance yang memengaruhi pembayaran atau jurnal tetap konsisten dengan COA.
