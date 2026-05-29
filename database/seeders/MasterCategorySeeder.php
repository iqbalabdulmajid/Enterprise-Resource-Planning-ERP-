<?php

namespace Database\Seeders;

use App\Modules\Master\Models\Category;
use Illuminate\Database\Seeder;

class MasterCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'code' => 'CAT-001',
                'name' => 'Bahan Baku',
                'description' => 'Kategori untuk bahan baku produksi dasar.',
                'status' => 'active',
            ],
            [
                'code' => 'CAT-002',
                'name' => 'Barang Jadi',
                'description' => 'Kategori produk siap jual ke pelanggan.',
                'status' => 'active',
            ],
            [
                'code' => 'CAT-003',
                'name' => 'Sparepart & Aset',
                'description' => 'Kategori untuk suku cadang mesin dan aset operasional.',
                'status' => 'inactive',
            ],
        ];

        foreach ($categories as $category) {
            Category::query()->updateOrCreate(
                ['code' => $category['code']],
                $category,
            );
        }
    }
}
