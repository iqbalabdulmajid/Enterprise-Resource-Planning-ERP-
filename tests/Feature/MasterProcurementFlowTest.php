<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Master\Models\Supplier;
use App\Modules\Master\Models\Product;
use App\Modules\Procurement\Models\PurchaseRequest;
use App\Modules\Procurement\Models\Rfq;
use App\Modules\Procurement\Models\PurchaseOrder;
use App\Modules\Procurement\Models\GoodsReceipt;
use App\Modules\Procurement\Models\VendorBill;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterProcurementFlowTest extends TestCase
{
    use RefreshDatabase;

    private Supplier $supplier;
    private Product $product;
    private User $procUser;
    private User $unauthorizedUser;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed master data
        $this->supplier = Supplier::query()->create([
            'code' => 'SUP-001',
            'name' => 'Supplier Test',
            'contact' => 'John Supplier',
            'email' => 'john@supplier.com',
            'phone' => '0812345678',
            'status' => 'active',
            'address' => 'Jl. Test Supplier 1',
        ]);

        $this->product = Product::query()->create([
            'code' => 'PROD-001',
            'name' => 'Product Test',
            'unit' => 'PCS',
            'price' => 200000.00,
            'status' => 'active',
        ]);

        // Users
        $this->procUser = User::factory()->create([
            'role' => 'procurement',
        ]);

        $this->unauthorizedUser = User::factory()->create([
            'role' => 'sales', // Unauthorized for procurement
        ]);
    }

    public function test_unauthorized_user_cannot_access_procurement_module(): void
    {
        $response = $this->actingAs($this->unauthorizedUser)
            ->get(route('procurement.requests.index'));
        $response->assertStatus(403);

        $response = $this->actingAs($this->unauthorizedUser)
            ->get(route('procurement.rfqs.index'));
        $response->assertStatus(403);

        $response = $this->actingAs($this->unauthorizedUser)
            ->get(route('procurement.orders.index'));
        $response->assertStatus(403);
    }

    public function test_procurement_user_can_perform_pr_crud_and_conversions(): void
    {
        // 1. Index
        $response = $this->actingAs($this->procUser)->get(route('procurement.requests.index'));
        $response->assertOk();
        $response->assertSee('Purchase Requests');

        // 2. Create / Store
        $payload = [
            'date' => '2026-05-29',
            'status' => 'draft',
            'description' => 'PR description test',
            'items' => [
                [
                    'product_id' => $this->product->id,
                    'qty' => 10,
                    'description' => 'Untuk cadangan',
                ]
            ]
        ];

        $response = $this->actingAs($this->procUser)->post(route('procurement.requests.store'), $payload);
        $response->assertRedirect(route('procurement.requests.index'));

        $this->assertDatabaseHas('procurement_requests', [
            'status' => 'draft',
            'description' => 'PR description test',
        ]);

        $pr = PurchaseRequest::query()->first();
        $this->assertNotNull($pr);

        // 3. Edit / Update
        $updatePayload = [
            'date' => '2026-05-29',
            'status' => 'pending',
            'description' => 'Updated PR description',
            'items' => [
                [
                    'product_id' => $this->product->id,
                    'qty' => 15,
                    'description' => 'Updated cadangan',
                ]
            ]
        ];

        $response = $this->actingAs($this->procUser)->put(route('procurement.requests.update', $pr), $updatePayload);
        $response->assertRedirect(route('procurement.requests.index'));

        $this->assertDatabaseHas('procurement_requests', [
            'id' => $pr->id,
            'status' => 'pending',
            'description' => 'Updated PR description',
        ]);

        // 4. Convert to RFQ
        $response = $this->actingAs($this->procUser)->post(route('procurement.requests.convert-rfq', $pr));
        
        $this->assertDatabaseHas('procurement_requests', [
            'id' => $pr->id,
            'status' => 'approved',
        ]);

        $rfq = Rfq::query()->first();
        $this->assertNotNull($rfq);
        $this->assertEquals($pr->id, $rfq->procurement_request_id);

        // 5. Delete (Soft Delete)
        $response = $this->actingAs($this->procUser)->delete(route('procurement.requests.destroy', $pr));
        $response->assertRedirect(route('procurement.requests.index'));
        $this->assertSoftDeleted('procurement_requests', ['id' => $pr->id]);
    }

    public function test_procurement_user_can_perform_rfq_crud_and_conversion(): void
    {
        // 1. Store
        $payload = [
            'date' => '2026-05-29',
            'status' => 'draft',
            'description' => 'RFQ desc',
            'items' => [
                [
                    'product_id' => $this->product->id,
                    'qty' => 8,
                ]
            ]
        ];

        $response = $this->actingAs($this->procUser)->post(route('procurement.rfqs.store'), $payload);
        $response->assertRedirect(route('procurement.rfqs.index'));

        $rfq = Rfq::query()->first();
        $this->assertNotNull($rfq);

        // 2. Convert to PO
        $response = $this->actingAs($this->procUser)->post(route('procurement.rfqs.convert-po', $rfq), [
            'supplier_id' => $this->supplier->id,
        ]);

        $this->assertDatabaseHas('procurement_rfqs', [
            'id' => $rfq->id,
            'status' => 'completed',
        ]);

        $po = PurchaseOrder::query()->first();
        $this->assertNotNull($po);
        $this->assertEquals($rfq->id, $po->procurement_rfq_id);
        // Subtotal = 8 * 200,000 = 1,600,000. Tax = 176,000. Total = 1,776,000.
        $this->assertEquals(1600000.00, $po->subtotal);
        $this->assertEquals(176000.00, $po->tax_amount);
    }

    public function test_procurement_user_can_perform_po_crud_and_conversions(): void
    {
        // 1. Store PO
        $payload = [
            'supplier_id' => $this->supplier->id,
            'date' => '2026-05-29',
            'status' => 'draft',
            'description' => 'PO desc',
            'items' => [
                [
                    'product_id' => $this->product->id,
                    'qty' => 5,
                    'price' => 180000.00,
                    'tax_rate' => 11,
                ]
            ]
        ];

        $response = $this->actingAs($this->procUser)->post(route('procurement.orders.store'), $payload);
        $response->assertRedirect(route('procurement.orders.index'));

        // Subtotal = 5 * 180,000 = 900,000. Tax = 99,000. Total = 999,000.
        $this->assertDatabaseHas('procurement_purchase_orders', [
            'status' => 'draft',
            'subtotal' => 900000.00,
            'tax_amount' => 99000.00,
            'total_amount' => 999000.00,
        ]);

        $po = PurchaseOrder::query()->first();
        $this->assertNotNull($po);

        // 2. Convert to Goods Receipt
        $response = $this->actingAs($this->procUser)->post(route('procurement.orders.convert-receipt', $po));
        
        $gr = GoodsReceipt::query()->first();
        $this->assertNotNull($gr);
        $this->assertEquals($po->id, $gr->purchase_order_id);

        // 3. Reset status and convert to Bill
        $po->update(['status' => 'approved']);
        $response = $this->actingAs($this->procUser)->post(route('procurement.orders.convert-bill', $po));
        
        $bill = VendorBill::query()->first();
        $this->assertNotNull($bill);
        $this->assertEquals($po->id, $bill->purchase_order_id);
        $this->assertEquals($po->total_amount, $bill->total_amount);
    }
}
