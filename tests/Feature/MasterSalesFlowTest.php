<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Master\Models\Customer;
use App\Modules\Master\Models\Product;
use App\Modules\Sales\Models\Quotation;
use App\Modules\Sales\Models\SalesOrder;
use App\Modules\Sales\Models\Invoice;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterSalesFlowTest extends TestCase
{
    use RefreshDatabase;

    private Customer $customer;
    private Product $product;
    private User $salesUser;
    private User $unauthorizedUser;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed necessary master data
        $this->customer = Customer::query()->create([
            'code' => 'CUST-001',
            'name' => 'Customer Test',
            'contact' => 'Jane Doe',
            'email' => 'jane@mail.com',
            'phone' => '08122334455',
            'status' => 'active',
            'address' => 'Jl. Test Customer 1',
        ]);

        $this->product = Product::query()->create([
            'code' => 'PROD-001',
            'name' => 'Product Test',
            'unit' => 'PCS',
            'price' => 100000.00,
            'status' => 'active',
        ]);

        // Users
        $this->salesUser = User::factory()->create([
            'role' => 'sales',
        ]);

        $this->unauthorizedUser = User::factory()->create([
            'role' => 'finance', // Not authorized for sales
        ]);
    }

    public function test_unauthorized_user_cannot_access_sales_module(): void
    {
        $response = $this->actingAs($this->unauthorizedUser)
            ->get(route('sales.quotations.index'));
        $response->assertStatus(403);

        $response = $this->actingAs($this->unauthorizedUser)
            ->get(route('sales.orders.index'));
        $response->assertStatus(403);

        $response = $this->actingAs($this->unauthorizedUser)
            ->get(route('sales.invoices.index'));
        $response->assertStatus(403);
    }

    public function test_sales_user_can_perform_quotation_crud_and_conversion(): void
    {
        // 1. Index
        $response = $this->actingAs($this->salesUser)->get(route('sales.quotations.index'));
        $response->assertOk();
        $response->assertSee('Quotations');

        // 2. Create / Store
        $payload = [
            'customer_id' => $this->customer->id,
            'date' => '2026-05-29',
            'expiry_date' => '2026-06-29',
            'status' => 'draft',
            'description' => 'Quotation description test',
            'items' => [
                [
                    'product_id' => $this->product->id,
                    'qty' => 5,
                    'price' => 100000.00,
                    'tax_rate' => 11,
                ]
            ]
        ];

        $response = $this->actingAs($this->salesUser)->post(route('sales.quotations.store'), $payload);
        $response->assertRedirect(route('sales.quotations.index'));

        // Check DB. Note: total calculation should be: 5 * 100,000 = 500,000 subtotal. Tax = 11% * 500,000 = 55,000. Total = 555,000.
        $this->assertDatabaseHas('sales_quotations', [
            'customer_id' => $this->customer->id,
            'status' => 'draft',
            'subtotal' => 500000.00,
            'tax_amount' => 55000.00,
            'total_amount' => 555000.00,
        ]);

        $quotation = Quotation::query()->first();
        $this->assertNotNull($quotation);

        // 3. Edit / Update
        $updatePayload = [
            'customer_id' => $this->customer->id,
            'date' => '2026-05-29',
            'expiry_date' => '2026-06-30',
            'status' => 'sent',
            'description' => 'Updated Quotation description',
            'items' => [
                [
                    'product_id' => $this->product->id,
                    'qty' => 10,
                    'price' => 90000.00,
                    'tax_rate' => 11,
                ]
            ]
        ];

        $response = $this->actingAs($this->salesUser)->put(route('sales.quotations.update', $quotation), $updatePayload);
        $response->assertRedirect(route('sales.quotations.index'));

        // Recalculated total: 10 * 90,000 = 900,000. Tax = 99,000. Total = 999,000.
        $this->assertDatabaseHas('sales_quotations', [
            'id' => $quotation->id,
            'status' => 'sent',
            'subtotal' => 900000.00,
            'tax_amount' => 99000.00,
            'total_amount' => 999000.00,
        ]);

        // 4. Convert to Sales Order
        $response = $this->actingAs($this->salesUser)->post(route('sales.quotations.convert', $quotation));
        
        // After conversion, the Quotation status is updated to 'accepted', and a new Sales Order is created
        $this->assertDatabaseHas('sales_quotations', [
            'id' => $quotation->id,
            'status' => 'accepted',
        ]);

        $salesOrder = SalesOrder::query()->first();
        $this->assertNotNull($salesOrder);
        $this->assertEquals($quotation->id, $salesOrder->sales_quotation_id);
        $this->assertEquals(900000.00, $salesOrder->subtotal);

        // 5. Delete (Soft Delete)
        $response = $this->actingAs($this->salesUser)->delete(route('sales.quotations.destroy', $quotation));
        $response->assertRedirect(route('sales.quotations.index'));
        $this->assertSoftDeleted('sales_quotations', ['id' => $quotation->id]);
    }

    public function test_sales_user_can_perform_sales_order_crud_and_conversion(): void
    {
        // 1. Index
        $response = $this->actingAs($this->salesUser)->get(route('sales.orders.index'));
        $response->assertOk();
        $response->assertSee('Sales Orders');

        // 2. Create / Store
        $payload = [
            'customer_id' => $this->customer->id,
            'date' => '2026-05-29',
            'status' => 'draft',
            'description' => 'SO description test',
            'items' => [
                [
                    'product_id' => $this->product->id,
                    'qty' => 2,
                    'price' => 150000.00,
                    'tax_rate' => 11,
                ]
            ]
        ];

        $response = $this->actingAs($this->salesUser)->post(route('sales.orders.store'), $payload);
        $response->assertRedirect(route('sales.orders.index'));

        // Recalculated total: 2 * 150,000 = 300,000. Tax = 33,000. Total = 333,000.
        $this->assertDatabaseHas('sales_orders', [
            'customer_id' => $this->customer->id,
            'status' => 'draft',
            'subtotal' => 300000.00,
            'tax_amount' => 33000.00,
            'total_amount' => 333000.00,
        ]);

        $order = SalesOrder::query()->first();
        $this->assertNotNull($order);

        // 3. Edit / Update
        $updatePayload = [
            'customer_id' => $this->customer->id,
            'date' => '2026-05-29',
            'status' => 'approved',
            'description' => 'Updated SO description',
            'items' => [
                [
                    'product_id' => $this->product->id,
                    'qty' => 4,
                    'price' => 150000.00,
                    'tax_rate' => 11,
                ]
            ]
        ];

        $response = $this->actingAs($this->salesUser)->put(route('sales.orders.update', $order), $updatePayload);
        $response->assertRedirect(route('sales.orders.index'));

        $this->assertDatabaseHas('sales_orders', [
            'id' => $order->id,
            'status' => 'approved',
            'subtotal' => 600000.00,
            'tax_amount' => 66000.00,
            'total_amount' => 666000.00,
        ]);

        // 4. Convert to Invoice
        $response = $this->actingAs($this->salesUser)->post(route('sales.orders.convert', $order));

        // After conversion, Sales Order status becomes 'completed', and an Invoice is created
        $this->assertDatabaseHas('sales_orders', [
            'id' => $order->id,
            'status' => 'completed',
        ]);

        $invoice = Invoice::query()->first();
        $this->assertNotNull($invoice);
        $this->assertEquals($order->id, $invoice->sales_order_id);
        $this->assertEquals(600000.00, $invoice->subtotal);

        // 5. Delete (Soft Delete)
        $response = $this->actingAs($this->salesUser)->delete(route('sales.orders.destroy', $order));
        $response->assertRedirect(route('sales.orders.index'));
        $this->assertSoftDeleted('sales_orders', ['id' => $order->id]);
    }

    public function test_sales_user_can_perform_invoice_crud(): void
    {
        // 1. Index
        $response = $this->actingAs($this->salesUser)->get(route('sales.invoices.index'));
        $response->assertOk();
        $response->assertSee('Invoices');

        // 2. Create / Store
        $payload = [
            'customer_id' => $this->customer->id,
            'date' => '2026-05-29',
            'due_date' => '2026-06-29',
            'status' => 'unpaid',
            'description' => 'Invoice description test',
            'items' => [
                [
                    'product_id' => $this->product->id,
                    'qty' => 3,
                    'price' => 200000.00,
                    'tax_rate' => 11,
                ]
            ]
        ];

        $response = $this->actingAs($this->salesUser)->post(route('sales.invoices.store'), $payload);
        $response->assertRedirect(route('sales.invoices.index'));

        // Recalculated total: 3 * 200,000 = 600,000. Tax = 66,000. Total = 666,000.
        $this->assertDatabaseHas('sales_invoices', [
            'customer_id' => $this->customer->id,
            'status' => 'unpaid',
            'subtotal' => 600000.00,
            'tax_amount' => 66000.00,
            'total_amount' => 666000.00,
        ]);

        $invoice = Invoice::query()->first();
        $this->assertNotNull($invoice);

        // 3. Edit / Update
        $updatePayload = [
            'customer_id' => $this->customer->id,
            'date' => '2026-05-29',
            'due_date' => '2026-06-30',
            'status' => 'paid',
            'description' => 'Paid invoice description',
            'items' => [
                [
                    'product_id' => $this->product->id,
                    'qty' => 5,
                    'price' => 200000.00,
                    'tax_rate' => 11,
                ]
            ]
        ];

        $response = $this->actingAs($this->salesUser)->put(route('sales.invoices.update', $invoice), $updatePayload);
        $response->assertRedirect(route('sales.invoices.index'));

        $this->assertDatabaseHas('sales_invoices', [
            'id' => $invoice->id,
            'status' => 'paid',
            'subtotal' => 1000000.00,
            'tax_amount' => 110000.00,
            'total_amount' => 1110000.00,
        ]);

        // 4. Delete (Soft Delete)
        $response = $this->actingAs($this->salesUser)->delete(route('sales.invoices.destroy', $invoice));
        $response->assertRedirect(route('sales.invoices.index'));
        $this->assertSoftDeleted('sales_invoices', ['id' => $invoice->id]);
    }
}
