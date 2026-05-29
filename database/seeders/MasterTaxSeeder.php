<?php

namespace Database\Seeders;

use App\Modules\Master\Models\Tax;
use Illuminate\Database\Seeder;

class MasterTaxSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $taxes = [
            [
                'code' => 'PPN-11',
                'name' => 'PPN 11%',
                'rate' => 11.00,
                'description' => 'Pajak Pertambahan Nilai 11 persen.',
                'status' => 'active',
            ],
            [
                'code' => 'PPH-23',
                'name' => 'PPh 23 Jasa',
                'rate' => 2.00,
                'description' => 'Pajak Penghasilan Pasal 23 atas jasa sebesar 2 persen.',
                'status' => 'active',
            ],
            [
                'code' => 'TAX-EXEMPT',
                'name' => 'Bebas Pajak',
                'rate' => 0.00,
                'description' => 'Kategori transaksi tanpa pemotongan pajak.',
                'status' => 'inactive',
            ],
        ];

        foreach ($taxes as $tax) {
            Tax::query()->updateOrCreate(
                ['code' => $tax['code']],
                $tax,
            );
        }
    }
}
