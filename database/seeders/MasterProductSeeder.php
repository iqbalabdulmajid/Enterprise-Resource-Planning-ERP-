<?php

namespace Database\Seeders;

use App\Modules\Master\Models\Product;
use Illuminate\Database\Seeder;

class MasterProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'code' => 'PRD-001',
                'name' => 'Contoh Produk A',
                'unit' => 'PCS',
                'price' => 15000,
                'status' => 'active',
                'description' => 'Produk contoh untuk master data.',
            ],
            [
                'code' => 'PRD-002',
                'name' => 'Contoh Produk B',
                'unit' => 'BOX',
                'price' => 50000,
                'status' => 'active',
                'description' => 'Produk contoh kedua untuk testing UI.',
            ],
            [
                'code' => 'PRD-003',
                'name' => 'Produk Non Aktif',
                'unit' => 'PACK',
                'price' => 25000,
                'status' => 'inactive',
                'description' => 'Contoh data non aktif.',
            ],
        ];

        foreach ($products as $product) {
            Product::query()->updateOrCreate(
                ['code' => $product['code']],
                $product,
            );
        }
    }
}
