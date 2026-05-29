<?php

namespace Database\Seeders;

use App\Modules\Master\Models\Unit;
use Illuminate\Database\Seeder;

class MasterUnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $units = [
            [
                'code' => 'PCS',
                'name' => 'Pieces',
                'description' => 'Satuan hitung per unit barang.',
                'status' => 'active',
            ],
            [
                'code' => 'BOX',
                'name' => 'Box / Dus',
                'description' => 'Satuan kemasan kotak.',
                'status' => 'active',
            ],
            [
                'code' => 'KG',
                'name' => 'Kilogram',
                'description' => 'Satuan berat kilogram.',
                'status' => 'active',
            ],
            [
                'code' => 'LTR',
                'name' => 'Liter',
                'description' => 'Satuan volume liter.',
                'status' => 'inactive',
            ],
        ];

        foreach ($units as $unit) {
            Unit::query()->updateOrCreate(
                ['code' => $unit['code']],
                $unit,
            );
        }
    }
}
