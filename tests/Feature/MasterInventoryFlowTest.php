<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Master\Models\Warehouse;
use App\Modules\Master\Models\Product;
use App\Modules\Inventory\Models\Stock;
use App\Modules\Inventory\Models\StockLedger;
use App\Modules\Inventory\Models\StockTransfer;
use App\Modules\Inventory\Models\StockAdjustment;
use App\Modules\Inventory\Models\StockOpname;
use App\Modules\Procurement\Models\GoodsReceipt;
use App\Modules\Sales\Models\Invoice;
use App\Modules\Sales\Models\SalesOrder;
use App\Modules\Master\Models\Customer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterInventoryFlowTest extends TestCase
{
    use RefreshDatabase;

    private Warehouse $warehouseUtm;
    private Warehouse $warehouseBdg;
    private Product $product;
    private User $invUser;
    private User $unauthorizedUser;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed Warehouses
        $this->warehouseUtm = Warehouse::query()->create([
            'code' => 'GDG-UTM',
            'name' => 'Gudang Utama',
            'status' => 'active',
        ]);

        $this->warehouseBdg = Warehouse::query()->create([
            'code' => 'GDG-BDG',
            'name' => 'Gudang Bandung',
            'status' => 'active',
        ]);

        // Seed Product
        $this->product = Product::query()->create([
            'code' => 'PRD-001',
            'name' => 'Produk Test A',
            'unit' => 'PCS',
            'price' => 10000.00,
            'status' => 'active',
        ]);

        // Users
        $this->invUser = User::factory()->create([
            'role' => 'inventory',
        ]);

        $this->unauthorizedUser = User::factory()->create([
            'role' => 'sales', // Unauthorized for inventory operations
        ]);
    }

    public function test_unauthorized_user_cannot_access_inventory_module(): void
    {
        $response = $this->actingAs($this->unauthorizedUser)
            ->get(route('inventory.stocks.index'));
        $response->assertStatus(403);

        $response = $this->actingAs($this->unauthorizedUser)
            ->get(route('inventory.transfers.index'));
        $response->assertStatus(403);
    }

    public function test_inventory_user_can_access_stock_balance_and_ledger(): void
    {
        // Setup initial stock
        Stock::query()->create([
            'warehouse_id' => $this->warehouseUtm->id,
            'product_id' => $this->product->id,
            'qty' => 50.00,
        ]);

        $response = $this->actingAs($this->invUser)->get(route('inventory.stocks.index'));
        $response->assertOk();
        $response->assertSee('Gudang Utama');
        $response->assertSee('PRD-001');

        $response = $this->actingAs($this->invUser)->get(route('inventory.stocks.ledger', [
            'warehouse' => $this->warehouseUtm->id,
            'product' => $this->product->id,
        ]));
        $response->assertOk();
        $response->assertSee('Kartu Stok');
    }

    public function test_inventory_user_can_perform_stock_transfer_flow(): void
    {
        // Set initial stock in source
        Stock::query()->create([
            'warehouse_id' => $this->warehouseUtm->id,
            'product_id' => $this->product->id,
            'qty' => 30.00,
        ]);

        // 1. Create Transfer in Draft
        $payload = [
            'source_warehouse_id' => $this->warehouseUtm->id,
            'destination_warehouse_id' => $this->warehouseBdg->id,
            'date' => '2026-05-29',
            'status' => 'draft',
            'description' => 'Transfer test',
            'items' => [
                [
                    'product_id' => $this->product->id,
                    'qty' => 10.00,
                ]
            ]
        ];

        $response = $this->actingAs($this->invUser)->post(route('inventory.transfers.store'), $payload);
        $response->assertRedirect(route('inventory.transfers.index'));

        $transfer = StockTransfer::query()->first();
        $this->assertNotNull($transfer);
        $this->assertEquals('draft', $transfer->status);

        // Verify stock has not changed yet
        $this->assertEquals(30.00, Stock::where('warehouse_id', $this->warehouseUtm->id)->where('product_id', $this->product->id)->first()->qty);

        // 2. Complete Transfer
        $response = $this->actingAs($this->invUser)->post(route('inventory.transfers.complete', $transfer));
        $response->assertRedirect(route('inventory.transfers.show', $transfer));

        // Verify stock updated
        $this->assertEquals(20.00, Stock::where('warehouse_id', $this->warehouseUtm->id)->where('product_id', $this->product->id)->first()->qty);
        $this->assertEquals(10.00, Stock::where('warehouse_id', $this->warehouseBdg->id)->where('product_id', $this->product->id)->first()->qty);

        // Verify ledger entries exist
        $this->assertDatabaseHas('inventory_stock_ledgers', [
            'warehouse_id' => $this->warehouseUtm->id,
            'product_id' => $this->product->id,
            'qty_change' => -10.00,
        ]);
        $this->assertDatabaseHas('inventory_stock_ledgers', [
            'warehouse_id' => $this->warehouseBdg->id,
            'product_id' => $this->product->id,
            'qty_change' => 10.00,
        ]);
    }

    public function test_inventory_user_can_perform_stock_adjustment_flow(): void
    {
        // 1. Create Adjustment in Draft
        $payload = [
            'warehouse_id' => $this->warehouseUtm->id,
            'date' => '2026-05-29',
            'status' => 'draft',
            'description' => 'Adj test',
            'items' => [
                [
                    'product_id' => $this->product->id,
                    'qty' => 15.00,
                    'type' => 'in',
                ]
            ]
        ];

        $response = $this->actingAs($this->invUser)->post(route('inventory.adjustments.store'), $payload);
        $response->assertRedirect(route('inventory.adjustments.index'));

        $adjustment = StockAdjustment::query()->first();
        $this->assertNotNull($adjustment);

        // 2. Complete Adjustment
        $response = $this->actingAs($this->invUser)->post(route('inventory.adjustments.complete', $adjustment));
        $response->assertRedirect(route('inventory.adjustments.show', $adjustment));

        // Verify stock updated
        $this->assertEquals(15.00, Stock::where('warehouse_id', $this->warehouseUtm->id)->where('product_id', $this->product->id)->first()->qty);
    }

    public function test_inventory_user_can_perform_stock_opname_flow(): void
    {
        // Setup initial stock of 20
        Stock::query()->create([
            'warehouse_id' => $this->warehouseUtm->id,
            'product_id' => $this->product->id,
            'qty' => 20.00,
        ]);

        // 1. Create Opname in Draft
        $payload = [
            'warehouse_id' => $this->warehouseUtm->id,
            'date' => '2026-05-29',
            'status' => 'draft',
            'description' => 'Opname test',
            'items' => [
                [
                    'product_id' => $this->product->id,
                    'actual_qty' => 18.00, // variance should be -2
                ]
            ]
        ];

        $response = $this->actingAs($this->invUser)->post(route('inventory.opnames.store'), $payload);
        $response->assertRedirect(route('inventory.opnames.index'));

        $opname = StockOpname::query()->first();
        $this->assertNotNull($opname);

        // 2. Complete Opname
        $response = $this->actingAs($this->invUser)->post(route('inventory.opnames.complete', $opname));
        $response->assertRedirect(route('inventory.opnames.show', $opname));

        // Verify stock adjusted by variance (-2)
        $this->assertEquals(18.00, Stock::where('warehouse_id', $this->warehouseUtm->id)->where('product_id', $this->product->id)->first()->qty);
    }

    public function test_goods_receipt_completion_increases_inventory_stock(): void
    {
        $procUser = User::factory()->create(['role' => 'procurement']);

        $payload = [
            'date' => '2026-05-29',
            'status' => 'completed',
            'description' => 'GR stock test',
            'items' => [
                [
                    'product_id' => $this->product->id,
                    'qty' => 25.00,
                ]
            ]
        ];

        $response = $this->actingAs($procUser)->post(route('procurement.receipts.store'), $payload);
        $response->assertRedirect(route('procurement.receipts.index'));

        // Verify stock increased in the default active warehouse
        $stock = Stock::where('warehouse_id', $this->warehouseUtm->id)->where('product_id', $this->product->id)->first();
        $this->assertNotNull($stock);
        $this->assertEquals(25.00, $stock->qty);
    }

    public function test_sales_invoice_finalization_decreases_inventory_stock(): void
    {
        $salesUser = User::factory()->create(['role' => 'sales']);
        $customer = Customer::query()->create([
            'code' => 'CUST-TEST',
            'name' => 'Customer Test',
            'status' => 'active',
        ]);

        // Pre-seed some stock (e.g. 50)
        Stock::query()->create([
            'warehouse_id' => $this->warehouseUtm->id,
            'product_id' => $this->product->id,
            'qty' => 50.00,
        ]);

        $payload = [
            'customer_id' => $customer->id,
            'date' => '2026-05-29',
            'due_date' => '2026-06-29',
            'status' => 'unpaid', // unpaid triggers stock deduction
            'description' => 'Invoice stock test',
            'items' => [
                [
                    'product_id' => $this->product->id,
                    'qty' => 15.00,
                    'price' => 10000.00,
                    'tax_rate' => 11,
                ]
            ]
        ];

        $response = $this->actingAs($salesUser)->post(route('sales.invoices.store'), $payload);
        $response->assertRedirect(route('sales.invoices.index'));

        // Verify stock decreased
        $stock = Stock::where('warehouse_id', $this->warehouseUtm->id)->where('product_id', $this->product->id)->first();
        $this->assertEquals(35.00, $stock->qty);
    }
}
