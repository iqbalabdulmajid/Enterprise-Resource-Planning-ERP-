<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Master\Models\Customer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterCustomerCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_master_user_can_view_customers_index(): void
    {
        $user = User::factory()->create([
            'role' => 'master',
        ]);

        $response = $this->actingAs($user)->get(route('master.customers.index'));

        $response->assertOk();
        $response->assertSee('Master Customers');
    }

    public function test_master_user_can_create_customer(): void
    {
        $user = User::factory()->create([
            'role' => 'master',
        ]);

        $payload = [
            'code' => 'cust-004',
            'name' => 'Customer Test Baru',
            'contact' => 'John Doe',
            'email' => 'john@test.com',
            'phone' => '0812345678',
            'status' => 'active',
            'address' => 'Jl. Test No. 12',
            'description' => 'Customer baru untuk testing',
        ];

        $response = $this->actingAs($user)->post(route('master.customers.store'), $payload);

        $response->assertRedirect(route('master.customers.index'));

        $this->assertDatabaseHas('master_customers', [
            'code' => 'CUST-004', // code should be converted to UPPERCASE
            'name' => 'Customer Test Baru',
            'contact' => 'John Doe',
        ]);
    }

    public function test_master_user_can_update_customer(): void
    {
        $user = User::factory()->create([
            'role' => 'master',
        ]);

        $customer = Customer::query()->create([
            'code' => 'CUST-100',
            'name' => 'Customer Lama',
            'contact' => 'Old Contact',
            'email' => 'old@mail.com',
            'phone' => '1111',
            'status' => 'active',
            'address' => 'Old Address',
            'description' => null,
        ]);

        $response = $this->actingAs($user)->put(route('master.customers.update', $customer), [
            'code' => 'cust-100',
            'name' => 'Customer Baru',
            'contact' => 'New Contact',
            'email' => 'new@mail.com',
            'phone' => '2222',
            'status' => 'inactive',
            'address' => 'New Address',
            'description' => 'Updated',
        ]);

        $response->assertRedirect(route('master.customers.index'));

        $this->assertDatabaseHas('master_customers', [
            'code' => 'CUST-100',
            'name' => 'Customer Baru',
            'contact' => 'New Contact',
            'status' => 'inactive',
        ]);
    }

    public function test_master_user_can_delete_customer(): void
    {
        $user = User::factory()->create([
            'role' => 'master',
        ]);

        $customer = Customer::query()->create([
            'code' => 'CUST-300',
            'name' => 'Customer Hapus',
            'status' => 'active',
        ]);

        $response = $this->actingAs($user)->delete(route('master.customers.destroy', $customer));

        $response->assertRedirect(route('master.customers.index'));
        $this->assertSoftDeleted('master_customers', [
            'id' => $customer->id,
        ]);
    }
}
