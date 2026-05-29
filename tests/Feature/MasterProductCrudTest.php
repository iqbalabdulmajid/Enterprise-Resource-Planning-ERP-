<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Master\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterProductCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_master_user_can_view_products_index(): void
    {
        $user = User::factory()->create([
            'role' => 'master',
        ]);

        $response = $this->actingAs($user)->get(route('master.products.index'));

        $response->assertOk();
        $response->assertSee('Master Products');
    }

    public function test_master_user_can_create_product(): void
    {
        $user = User::factory()->create([
            'role' => 'master',
        ]);

        $payload = [
            'code' => 'prx-001',
            'name' => 'Produk Test',
            'unit' => 'PCS',
            'price' => 12000,
            'status' => 'active',
            'description' => 'Testing create product',
        ];

        $response = $this->actingAs($user)->post(route('master.products.store'), $payload);

        $response->assertRedirect(route('master.products.index'));

        $this->assertDatabaseHas('master_products', [
            'code' => 'PRX-001',
            'name' => 'Produk Test',
        ]);
    }

    public function test_master_user_can_update_product(): void
    {
        $user = User::factory()->create([
            'role' => 'master',
        ]);

        $product = Product::query()->create([
            'code' => 'PRD-100',
            'name' => 'Produk Lama',
            'unit' => 'PCS',
            'price' => 1000,
            'status' => 'active',
            'description' => null,
        ]);

        $response = $this->actingAs($user)->put(route('master.products.update', $product), [
            'code' => 'prd-100',
            'name' => 'Produk Baru',
            'unit' => 'BOX',
            'price' => 2500,
            'status' => 'inactive',
            'description' => 'Updated',
        ]);

        $response->assertRedirect(route('master.products.index'));

        $this->assertDatabaseHas('master_products', [
            'code' => 'PRD-100',
            'name' => 'Produk Baru',
            'unit' => 'BOX',
            'status' => 'inactive',
        ]);
    }
}
