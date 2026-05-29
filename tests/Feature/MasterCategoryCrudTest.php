<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Master\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterCategoryCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_master_user_can_view_categories_index(): void
    {
        $user = User::factory()->create([
            'role' => 'master',
        ]);

        $response = $this->actingAs($user)->get(route('master.categories.index'));

        $response->assertOk();
        $response->assertSee('Master Categories');
    }

    public function test_master_user_can_create_category(): void
    {
        $user = User::factory()->create([
            'role' => 'master',
        ]);

        $payload = [
            'code' => 'cat-123',
            'name' => 'Kategori Baru',
            'status' => 'active',
            'description' => 'Deskripsi baru',
        ];

        $response = $this->actingAs($user)->post(route('master.categories.store'), $payload);

        $response->assertRedirect(route('master.categories.index'));

        $this->assertDatabaseHas('master_categories', [
            'code' => 'CAT-123',
            'name' => 'Kategori Baru',
        ]);
    }

    public function test_master_user_can_update_category(): void
    {
        $user = User::factory()->create([
            'role' => 'master',
        ]);

        $category = Category::query()->create([
            'code' => 'CAT-OLD',
            'name' => 'Kategori Lama',
            'status' => 'active',
            'description' => 'Lama',
        ]);

        $response = $this->actingAs($user)->put(route('master.categories.update', $category), [
            'code' => 'cat-new',
            'name' => 'Kategori Baru',
            'status' => 'inactive',
            'description' => 'Baru',
        ]);

        $response->assertRedirect(route('master.categories.index'));

        $this->assertDatabaseHas('master_categories', [
            'code' => 'CAT-NEW',
            'name' => 'Kategori Baru',
            'status' => 'inactive',
        ]);
    }

    public function test_master_user_can_delete_category(): void
    {
        $user = User::factory()->create([
            'role' => 'master',
        ]);

        $category = Category::query()->create([
            'code' => 'CAT-DEL',
            'name' => 'Kategori Hapus',
            'status' => 'active',
        ]);

        $response = $this->actingAs($user)->delete(route('master.categories.destroy', $category));

        $response->assertRedirect(route('master.categories.index'));
        $this->assertSoftDeleted('master_categories', [
            'id' => $category->id,
        ]);
    }
}
