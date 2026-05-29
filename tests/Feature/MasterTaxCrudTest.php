<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Master\Models\Tax;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterTaxCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_master_user_can_view_taxes_index(): void
    {
        $user = User::factory()->create([
            'role' => 'master',
        ]);

        $response = $this->actingAs($user)->get(route('master.taxes.index'));

        $response->assertOk();
        $response->assertSee('Master Taxes');
    }

    public function test_master_user_can_create_tax(): void
    {
        $user = User::factory()->create([
            'role' => 'master',
        ]);

        $payload = [
            'code' => 'ppn-12',
            'name' => 'PPN 12%',
            'rate' => 12.00,
            'status' => 'active',
            'description' => 'PPN baru 12 persen',
        ];

        $response = $this->actingAs($user)->post(route('master.taxes.store'), $payload);

        $response->assertRedirect(route('master.taxes.index'));

        $this->assertDatabaseHas('master_taxes', [
            'code' => 'PPN-12',
            'name' => 'PPN 12%',
            'rate' => 12.00,
        ]);
    }

    public function test_master_user_can_update_tax(): void
    {
        $user = User::factory()->create([
            'role' => 'master',
        ]);

        $tax = Tax::query()->create([
            'code' => 'TAX-OLD',
            'name' => 'Pajak Lama',
            'rate' => 5.00,
            'status' => 'active',
            'description' => 'Lama',
        ]);

        $response = $this->actingAs($user)->put(route('master.taxes.update', $tax), [
            'code' => 'tax-new',
            'name' => 'Pajak Baru',
            'rate' => 7.50,
            'status' => 'inactive',
            'description' => 'Baru',
        ]);

        $response->assertRedirect(route('master.taxes.index'));

        $this->assertDatabaseHas('master_taxes', [
            'code' => 'TAX-NEW',
            'name' => 'Pajak Baru',
            'rate' => 7.50,
            'status' => 'inactive',
        ]);
    }

    public function test_master_user_can_delete_tax(): void
    {
        $user = User::factory()->create([
            'role' => 'master',
        ]);

        $tax = Tax::query()->create([
            'code' => 'TAX-DEL',
            'name' => 'Pajak Hapus',
            'rate' => 10.00,
            'status' => 'active',
        ]);

        $response = $this->actingAs($user)->delete(route('master.taxes.destroy', $tax));

        $response->assertRedirect(route('master.taxes.index'));
        $this->assertSoftDeleted('master_taxes', [
            'id' => $tax->id,
        ]);
    }
}
