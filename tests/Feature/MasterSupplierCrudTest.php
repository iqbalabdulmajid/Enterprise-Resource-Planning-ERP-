<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Master\Models\Supplier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterSupplierCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_master_user_can_view_suppliers_index(): void
    {
        $user = User::factory()->create([
            'role' => 'master',
        ]);

        $response = $this->actingAs($user)->get(route('master.suppliers.index'));

        $response->assertOk();
        $response->assertSee('Master Suppliers');
    }

    public function test_master_user_can_create_supplier(): void
    {
        $user = User::factory()->create([
            'role' => 'master',
        ]);

        $payload = [
            'code' => 'sup-004',
            'name' => 'Supplier Test Baru',
            'contact' => 'Jane Doe',
            'email' => 'jane@test.com',
            'phone' => '08987654321',
            'status' => 'active',
            'address' => 'Jl. Supply No. 44',
            'description' => 'Supplier baru untuk testing',
        ];

        $response = $this->actingAs($user)->post(route('master.suppliers.store'), $payload);

        $response->assertRedirect(route('master.suppliers.index'));

        $this->assertDatabaseHas('master_suppliers', [
            'code' => 'SUP-004', // code should be converted to UPPERCASE
            'name' => 'Supplier Test Baru',
            'contact' => 'Jane Doe',
        ]);
    }

    public function test_master_user_can_update_supplier(): void
    {
        $user = User::factory()->create([
            'role' => 'master',
        ]);

        $supplier = Supplier::query()->create([
            'code' => 'SUP-100',
            'name' => 'Supplier Lama',
            'contact' => 'Old Contact',
            'email' => 'old@mail.com',
            'phone' => '1111',
            'status' => 'active',
            'address' => 'Old Address',
            'description' => null,
        ]);

        $response = $this->actingAs($user)->put(route('master.suppliers.update', $supplier), [
            'code' => 'sup-100',
            'name' => 'Supplier Baru',
            'contact' => 'New Contact',
            'email' => 'new@mail.com',
            'phone' => '2222',
            'status' => 'inactive',
            'address' => 'New Address',
            'description' => 'Updated',
        ]);

        $response->assertRedirect(route('master.suppliers.index'));

        $this->assertDatabaseHas('master_suppliers', [
            'code' => 'SUP-100',
            'name' => 'Supplier Baru',
            'contact' => 'New Contact',
            'status' => 'inactive',
        ]);
    }

    public function test_master_user_can_delete_supplier(): void
    {
        $user = User::factory()->create([
            'role' => 'master',
        ]);

        $supplier = Supplier::query()->create([
            'code' => 'SUP-300',
            'name' => 'Supplier Hapus',
            'status' => 'active',
        ]);

        $response = $this->actingAs($user)->delete(route('master.suppliers.destroy', $supplier));

        $response->assertRedirect(route('master.suppliers.index'));
        $this->assertSoftDeleted('master_suppliers', [
            'id' => $supplier->id,
        ]);
    }
}
