<?php

namespace Database\Seeders;

use App\Modules\Master\Models\Warehouse;
use Illuminate\Database\Seeder;

class MasterWarehouseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $warehouses = [
            [
                'code' => 'GDG-UTM',
                'name' => 'Gudang Utama',
                'address' => 'Kawasan Pergudangan Blok A No. 1, Jakarta',
                'description' => 'Pusat penyimpanan utama seluruh produk.',
                'status' => 'active',
            ],
            [
                'code' => 'GDG-BDG',
                'name' => 'Gudang Cabang Bandung',
                'address' => 'Jl. Kopo No. 120, Bandung',
                'description' => 'Gudang distribusi regional Jawa Barat.',
                'status' => 'active',
            ],
            [
                'code' => 'GDG-CAD',
                'name' => 'Gudang Cadangan',
                'address' => 'Jl. Raya Cilincing No. 15, Jakarta',
                'description' => 'Gudang non-aktif untuk penyimpanan overflow.',
                'status' => 'inactive',
            ],
        ];

        foreach ($warehouses as $warehouse) {
            Warehouse::query()->updateOrCreate(
                ['code' => $warehouse['code']],
                $warehouse,
            );
        }
    }
}
