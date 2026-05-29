<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Master\Models\Customer;
use App\Modules\Master\Models\Product;
use App\Modules\Master\Models\Supplier;
use App\Modules\Master\Models\Warehouse;
use App\Modules\Sales\Models\Quotation;
use App\Modules\Sales\Models\SalesOrder;
use App\Modules\Sales\Models\Invoice;
use App\Modules\Sales\Models\Delivery;
use App\Modules\Procurement\Models\PurchaseRequest;
use App\Modules\Procurement\Models\Rfq;
use App\Modules\Procurement\Models\PurchaseOrder;
use App\Modules\Procurement\Models\GoodsReceipt;
use App\Modules\Procurement\Models\VendorBill;
use App\Modules\Finance\Models\Coa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrintAndExportTest extends TestCase
{
    use RefreshDatabase;

    private User $adminUser;
    private Customer $customer;
    private Supplier $supplier;
    private Product $product;
    private Warehouse $warehouse;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminUser = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->customer = Customer::query()->create([
            'code' => 'CUST-001',
            'name' => 'Customer Test',
            'status' => 'active',
        ]);

        $this->supplier = Supplier::query()->create([
            'code' => 'SUPP-001',
            'name' => 'Supplier Test',
            'status' => 'active',
        ]);

        $this->product = Product::query()->create([
            'code' => 'PROD-001',
            'name' => 'Product Test',
            'unit' => 'PCS',
            'price' => 100000.00,
            'status' => 'active',
        ]);

        $this->warehouse = Warehouse::query()->create([
            'code' => 'WH-001',
            'name' => 'Warehouse Test',
            'status' => 'active',
        ]);
    }

    public function test_sales_documents_printing(): void
    {
        // 1. Quotation
        $quotation = Quotation::query()->create([
            'number' => 'SQ-TEST-001',
            'customer_id' => $this->customer->id,
            'date' => '2026-05-30',
            'status' => 'draft',
            'subtotal' => 100000,
            'tax_amount' => 11000,
            'total_amount' => 111000,
        ]);
        $quotation->items()->create([
            'product_id' => $this->product->id,
            'qty' => 1,
            'price' => 100000,
            'tax_rate' => 11,
            'tax_amount' => 11000,
            'subtotal' => 111000,
        ]);

        $response = $this->actingAs($this->adminUser)->get(route('sales.quotations.print', $quotation));
        $response->assertOk();
        $response->assertViewIs('sales.quotations.print');
        $response->assertSee('SQ-TEST-001');

        // 2. Sales Order
        $salesOrder = SalesOrder::query()->create([
            'number' => 'SO-TEST-001',
            'customer_id' => $this->customer->id,
            'date' => '2026-05-30',
            'status' => 'draft',
            'subtotal' => 100000,
            'tax_amount' => 11000,
            'total_amount' => 111000,
        ]);
        $salesOrder->items()->create([
            'product_id' => $this->product->id,
            'qty' => 1,
            'price' => 100000,
            'tax_rate' => 11,
            'tax_amount' => 11000,
            'subtotal' => 111000,
        ]);

        $response = $this->actingAs($this->adminUser)->get(route('sales.orders.print', $salesOrder));
        $response->assertOk();
        $response->assertViewIs('sales.orders.print');
        $response->assertSee('SO-TEST-001');

        // 3. Invoice
        $invoice = Invoice::query()->create([
            'number' => 'INV-TEST-001',
            'customer_id' => $this->customer->id,
            'date' => '2026-05-30',
            'due_date' => '2026-06-30',
            'status' => 'unpaid',
            'subtotal' => 100000,
            'tax_amount' => 11000,
            'total_amount' => 111000,
        ]);
        $invoice->items()->create([
            'product_id' => $this->product->id,
            'qty' => 1,
            'price' => 100000,
            'tax_rate' => 11,
            'tax_amount' => 11000,
            'subtotal' => 111000,
        ]);

        $response = $this->actingAs($this->adminUser)->get(route('sales.invoices.print', $invoice));
        $response->assertOk();
        $response->assertViewIs('sales.invoices.print');
        $response->assertSee('INV-TEST-001');

        // 4. Delivery Order
        $delivery = Delivery::query()->create([
            'number' => 'DO-TEST-001',
            'customer_id' => $this->customer->id,
            'warehouse_id' => $this->warehouse->id,
            'date' => '2026-05-30',
            'status' => 'draft',
        ]);
        $delivery->items()->create([
            'product_id' => $this->product->id,
            'qty' => 1,
        ]);

        $response = $this->actingAs($this->adminUser)->get(route('sales.deliveries.print', $delivery));
        $response->assertOk();
        $response->assertViewIs('sales.deliveries.print');
        $response->assertSee('DO-TEST-001');
    }

    public function test_procurement_documents_printing(): void
    {
        // 1. Purchase Request
        $pr = PurchaseRequest::query()->create([
            'number' => 'PR-TEST-001',
            'date' => '2026-05-30',
            'status' => 'draft',
        ]);
        $pr->items()->create([
            'product_id' => $this->product->id,
            'qty' => 10,
        ]);

        $response = $this->actingAs($this->adminUser)->get(route('procurement.requests.print', $pr));
        $response->assertOk();
        $response->assertViewIs('procurement.requests.print');
        $response->assertSee('PR-TEST-001');

        // 2. RFQ
        $rfq = Rfq::query()->create([
            'number' => 'RFQ-TEST-001',
            'date' => '2026-05-30',
            'status' => 'draft',
        ]);
        $rfq->items()->create([
            'product_id' => $this->product->id,
            'qty' => 10,
        ]);

        $response = $this->actingAs($this->adminUser)->get(route('procurement.rfqs.print', $rfq));
        $response->assertOk();
        $response->assertViewIs('procurement.rfqs.print');
        $response->assertSee('RFQ-TEST-001');

        // 3. Purchase Order
        $po = PurchaseOrder::query()->create([
            'number' => 'PO-TEST-001',
            'supplier_id' => $this->supplier->id,
            'date' => '2026-05-30',
            'status' => 'draft',
            'subtotal' => 100000,
            'tax_amount' => 11000,
            'total_amount' => 111000,
        ]);
        $po->items()->create([
            'product_id' => $this->product->id,
            'qty' => 1,
            'price' => 100000,
            'tax_rate' => 11,
            'tax_amount' => 11000,
            'subtotal' => 111000,
        ]);

        $response = $this->actingAs($this->adminUser)->get(route('procurement.orders.print', $po));
        $response->assertOk();
        $response->assertViewIs('procurement.orders.print');
        $response->assertSee('PO-TEST-001');

        // 4. Goods Receipt
        $gr = GoodsReceipt::query()->create([
            'number' => 'GR-TEST-001',
            'purchase_order_id' => $po->id,
            'date' => '2026-05-30',
            'status' => 'draft',
        ]);
        $gr->items()->create([
            'product_id' => $this->product->id,
            'qty' => 1,
        ]);

        $response = $this->actingAs($this->adminUser)->get(route('procurement.receipts.print', $gr));
        $response->assertOk();
        $response->assertViewIs('procurement.receipts.print');
        $response->assertSee('GR-TEST-001');

        // 5. Vendor Bill
        $vb = VendorBill::query()->create([
            'number' => 'BILL-TEST-001',
            'purchase_order_id' => $po->id,
            'supplier_id' => $this->supplier->id,
            'date' => '2026-05-30',
            'due_date' => '2026-06-30',
            'status' => 'draft',
            'subtotal' => 100000,
            'tax_amount' => 11000,
            'total_amount' => 111000,
        ]);
        $vb->items()->create([
            'product_id' => $this->product->id,
            'qty' => 1,
            'price' => 100000,
            'tax_rate' => 11,
            'tax_amount' => 11000,
            'subtotal' => 111000,
        ]);

        $response = $this->actingAs($this->adminUser)->get(route('procurement.vendor-bills.print', $vb));
        $response->assertOk();
        $response->assertViewIs('procurement.vendor-bills.print');
        $response->assertSee('BILL-TEST-001');
    }

    public function test_financial_reports_exports(): void
    {
        // 1. Export Laba Rugi CSV
        $response = $this->actingAs($this->adminUser)->get(route('finance.reports.export-laba-rugi'));
        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        $response->assertHeader('Content-Disposition', 'attachment; filename="Laporan_Laba_Rugi_' . now()->startOfYear()->toDateString() . '_to_' . now()->toDateString() . '.csv"');

        // 2. Export Laba Rugi Excel
        $response = $this->actingAs($this->adminUser)->get(route('finance.reports.export-laba-rugi', ['format' => 'excel']));
        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/vnd.ms-excel');
        $response->assertHeader('Content-Disposition', 'attachment; filename="Laporan_Laba_Rugi_' . now()->startOfYear()->toDateString() . '_to_' . now()->toDateString() . '.xls"');

        // 3. Export Neraca CSV
        $response = $this->actingAs($this->adminUser)->get(route('finance.reports.export-neraca'));
        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        $response->assertHeader('Content-Disposition', 'attachment; filename="Laporan_Neraca_' . now()->toDateString() . '.csv"');

        // 4. Export Neraca Excel
        $response = $this->actingAs($this->adminUser)->get(route('finance.reports.export-neraca', ['format' => 'excel']));
        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/vnd.ms-excel');
        $response->assertHeader('Content-Disposition', 'attachment; filename="Laporan_Neraca_' . now()->toDateString() . '.xls"');

        // 5. Export Ledger CSV
        $coa = Coa::query()->create([
            'code' => '1000',
            'name' => 'Kas',
            'type' => 'asset',
            'status' => 'active',
        ]);
        $response = $this->actingAs($this->adminUser)->get(route('finance.coas.export-ledger', $coa));
        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        $response->assertHeader('Content-Disposition', 'attachment; filename="Buku_Besar_1000_Kas.csv"');

        // 6. Export Ledger Excel
        $response = $this->actingAs($this->adminUser)->get(route('finance.coas.export-ledger', ['coa' => $coa, 'format' => 'excel']));
        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/vnd.ms-excel');
        $response->assertHeader('Content-Disposition', 'attachment; filename="Buku_Besar_1000_Kas.xls"');
    }
}
