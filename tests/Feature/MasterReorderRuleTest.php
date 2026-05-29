<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Master\Models\Warehouse;
use App\Modules\Master\Models\Product;
use App\Modules\Inventory\Models\ReorderRule;
use App\Modules\Inventory\Models\Stock;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterReorderRuleTest extends TestCase
{
    use RefreshDatabase;

    private Warehouse $warehouse;
    private Product $product;
    private User $adminUser;
    private User $inventoryUser;
    private User $unauthorizedUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->warehouse = Warehouse::query()->create([
            'code' => 'GDG-UTM',
            'name' => 'Gudang Utama',
            'status' => 'active',
        ]);

        $this->product = Product::query()->create([
            'code' => 'PRD-001',
            'name' => 'Produk A',
            'unit' => 'PCS',
            'price' => 15000.00,
            'status' => 'active',
        ]);

        $this->adminUser = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->inventoryUser = User::factory()->create([
            'role' => 'inventory',
        ]);

        $this->unauthorizedUser = User::factory()->create([
            'role' => 'sales',
        ]);
    }

    public function test_unauthorized_user_cannot_access_reorder_rules(): void
    {
        $response = $this->actingAs($this->unauthorizedUser)
            ->get(route('inventory.reorder-rules.index'));
        $response->assertStatus(403);
    }

    public function test_authorized_user_can_view_reorder_rules_index(): void
    {
        $response = $this->actingAs($this->inventoryUser)
            ->get(route('inventory.reorder-rules.index'));
        $response->assertOk();
        $response->assertSee('Aturan Pemesanan Ulang');
    }

    public function test_authorized_user_can_create_reorder_rule(): void
    {
        $payload = [
            'warehouse_id' => $this->warehouse->id,
            'product_id' => $this->product->id,
            'min_qty' => 10,
            'max_qty' => 50,
            'description' => 'Test rule',
        ];

        $response = $this->actingAs($this->inventoryUser)
            ->post(route('inventory.reorder-rules.store'), $payload);

        $response->assertRedirect(route('inventory.reorder-rules.index'));
        $this->assertDatabaseHas('inventory_reorder_rules', [
            'warehouse_id' => $this->warehouse->id,
            'product_id' => $this->product->id,
            'min_qty' => 10.00,
            'max_qty' => 50.00,
        ]);
    }

    public function test_validation_fails_when_max_qty_is_less_than_min_qty(): void
    {
        $payload = [
            'warehouse_id' => $this->warehouse->id,
            'product_id' => $this->product->id,
            'min_qty' => 50,
            'max_qty' => 10,
            'description' => 'Invalid rule',
        ];

        $response = $this->actingAs($this->inventoryUser)
            ->from(route('inventory.reorder-rules.create'))
            ->post(route('inventory.reorder-rules.store'), $payload);

        $response->assertRedirect(route('inventory.reorder-rules.create'));
        $response->assertSessionHasErrors(['max_qty']);
    }

    public function test_validation_fails_for_duplicate_warehouse_product_combination(): void
    {
        ReorderRule::query()->create([
            'warehouse_id' => $this->warehouse->id,
            'product_id' => $this->product->id,
            'min_qty' => 10,
            'max_qty' => 50,
        ]);

        $payload = [
            'warehouse_id' => $this->warehouse->id,
            'product_id' => $this->product->id,
            'min_qty' => 20,
            'max_qty' => 60,
        ];

        $response = $this->actingAs($this->inventoryUser)
            ->from(route('inventory.reorder-rules.create'))
            ->post(route('inventory.reorder-rules.store'), $payload);

        $response->assertRedirect(route('inventory.reorder-rules.create'));
        $response->assertSessionHasErrors(['product_id']);
    }

    public function test_authorized_user_can_update_reorder_rule(): void
    {
        $rule = ReorderRule::query()->create([
            'warehouse_id' => $this->warehouse->id,
            'product_id' => $this->product->id,
            'min_qty' => 10,
            'max_qty' => 50,
        ]);

        $payload = [
            'warehouse_id' => $this->warehouse->id,
            'product_id' => $this->product->id,
            'min_qty' => 15,
            'max_qty' => 60,
            'description' => 'Updated desc',
        ];

        $response = $this->actingAs($this->inventoryUser)
            ->put(route('inventory.reorder-rules.update', $rule), $payload);

        $response->assertRedirect(route('inventory.reorder-rules.index'));
        $this->assertDatabaseHas('inventory_reorder_rules', [
            'id' => $rule->id,
            'min_qty' => 15.00,
            'max_qty' => 60.00,
            'description' => 'Updated desc',
        ]);
    }

    public function test_authorized_user_can_delete_reorder_rule(): void
    {
        $rule = ReorderRule::query()->create([
            'warehouse_id' => $this->warehouse->id,
            'product_id' => $this->product->id,
            'min_qty' => 10,
            'max_qty' => 50,
        ]);

        $response = $this->actingAs($this->inventoryUser)
            ->delete(route('inventory.reorder-rules.destroy', $rule));

        $response->assertRedirect(route('inventory.reorder-rules.index'));
        $this->assertDatabaseMissing('inventory_reorder_rules', [
            'id' => $rule->id,
        ]);
    }

    public function test_stock_status_adequacy_calculation(): void
    {
        // 1. Understocked scenario
        $rule = ReorderRule::query()->create([
            'warehouse_id' => $this->warehouse->id,
            'product_id' => $this->product->id,
            'min_qty' => 20,
            'max_qty' => 100,
        ]);

        // Stock is 5 (less than min_qty of 20)
        Stock::query()->create([
            'warehouse_id' => $this->warehouse->id,
            'product_id' => $this->product->id,
            'qty' => 5,
        ]);

        $response = $this->actingAs($this->inventoryUser)
            ->get(route('inventory.reorder-rules.index'));

        $response->assertOk();
        $response->assertSee('BUTUH REORDER');
        // suggested reorder qty should be max_qty - stock_qty = 100 - 5 = 95
        $response->assertSee('95,00');

        // 2. Safe stock scenario
        // Update stock to 25 (greater than min_qty of 20)
        Stock::where('warehouse_id', $this->warehouse->id)
            ->where('product_id', $this->product->id)
            ->update(['qty' => 25]);

        $response = $this->actingAs($this->inventoryUser)
            ->get(route('inventory.reorder-rules.index'));

        $response->assertOk();
        $response->assertSee('STOK AMAN');
    }

    public function test_ui_route_redirects_to_real_resource_route(): void
    {
        $response = $this->actingAs($this->inventoryUser)
            ->get('/inventory/ui/reorder-rules');

        $response->assertRedirect(route('inventory.reorder-rules.index'));
    }
}
