<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Master\Models\Unit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterUnitCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_master_user_can_view_units_index(): void
    {
        $user = User::factory()->create([
            'role' => 'master',
        ]);

        $response = $this->actingAs($user)->get(route('master.units.index'));

        $response->assertOk();
        $response->assertSee('Master Units');
    }

    public function test_master_user_can_create_unit(): void
    {
        $user = User::factory()->create([
            'role' => 'master',
        ]);

        $payload = [
            'code' => 'box-2',
            'name' => 'Box Kecil',
            'status' => 'active',
            'description' => 'Box ukuran kecil',
        ];

        $response = $this->actingAs($user)->post(route('master.units.store'), $payload);

        $response->assertRedirect(route('master.units.index'));

        $this->assertDatabaseHas('master_units', [
            'code' => 'BOX-2',
            'name' => 'Box Kecil',
        ]);
    }

    public function test_master_user_can_update_unit(): void
    {
        $user = User::factory()->create([
            'role' => 'master',
        ]);

        $unit = Unit::query()->create([
            'code' => 'UNT-OLD',
            'name' => 'Satuan Lama',
            'status' => 'active',
            'description' => 'Lama',
        ]);

        $response = $this->actingAs($user)->put(route('master.units.update', $unit), [
            'code' => 'unt-new',
            'name' => 'Satuan Baru',
            'status' => 'inactive',
            'description' => 'Baru',
        ]);

        $response->assertRedirect(route('master.units.index'));

        $this->assertDatabaseHas('master_units', [
            'code' => 'UNT-NEW',
            'name' => 'Satuan Baru',
            'status' => 'inactive',
        ]);
    }

    public function test_master_user_can_delete_unit(): void
    {
        $user = User::factory()->create([
            'role' => 'master',
        ]);

        $unit = Unit::query()->create([
            'code' => 'UNT-DEL',
            'name' => 'Satuan Hapus',
            'status' => 'active',
        ]);

        $response = $this->actingAs($user)->delete(route('master.units.destroy', $unit));

        $response->assertRedirect(route('master.units.index'));
        $this->assertSoftDeleted('master_units', [
            'id' => $unit->id,
        ]);
    }
}
