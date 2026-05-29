<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Master\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterWarehouseCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_master_user_can_view_warehouses_index(): void
    {
        $user = User::factory()->create([
            'role' => 'master',
        ]);

        $response = $this->actingAs($user)->get(route('master.warehouses.index'));

        $response->assertOk();
        $response->assertSee('Master Warehouses');
    }

    public function test_master_user_can_create_warehouse(): void
    {
        $user = User::factory()->create([
            'role' => 'master',
        ]);

        $payload = [
            'code' => 'gdg-02',
            'name' => 'Gudang Pembantu',
            'address' => 'Jl. Pembantu No. 22',
            'status' => 'active',
            'description' => 'Gudang pembantu operasional',
        ];

        $response = $this->actingAs($user)->post(route('master.warehouses.store'), $payload);

        $response->assertRedirect(route('master.warehouses.index'));

        $this->assertDatabaseHas('master_warehouses', [
            'code' => 'GDG-02',
            'name' => 'Gudang Pembantu',
            'address' => 'Jl. Pembantu No. 22',
        ]);
    }

    public function test_master_user_can_update_warehouse(): void
    {
        $user = User::factory()->create([
            'role' => 'master',
        ]);

        $warehouse = Warehouse::query()->create([
            'code' => 'GDG-OLD',
            'name' => 'Gudang Lama',
            'address' => 'Alamat Lama',
            'status' => 'active',
            'description' => 'Lama',
        ]);

        $response = $this->actingAs($user)->put(route('master.warehouses.update', $warehouse), [
            'code' => 'gdg-new',
            'name' => 'Gudang Baru',
            'address' => 'Alamat Baru',
            'status' => 'inactive',
            'description' => 'Baru',
        ]);

        $response->assertRedirect(route('master.warehouses.index'));

        $this->assertDatabaseHas('master_warehouses', [
            'code' => 'GDG-NEW',
            'name' => 'Gudang Baru',
            'address' => 'Alamat Baru',
            'status' => 'inactive',
        ]);
    }

    public function test_master_user_can_delete_warehouse(): void
    {
        $user = User::factory()->create([
            'role' => 'master',
        ]);

        $warehouse = Warehouse::query()->create([
            'code' => 'GDG-DEL',
            'name' => 'Gudang Hapus',
            'status' => 'active',
        ]);

        $response = $this->actingAs($user)->delete(route('master.warehouses.destroy', $warehouse));

        $response->assertRedirect(route('master.warehouses.index'));
        $this->assertSoftDeleted('master_warehouses', [
            'id' => $warehouse->id,
        ]);
    }
}
