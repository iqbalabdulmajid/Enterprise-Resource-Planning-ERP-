<?php

namespace Database\Seeders;

use App\Modules\Master\Models\Supplier;
use Illuminate\Database\Seeder;

class MasterSupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $suppliers = [
            [
                'code' => 'SUP-001',
                'name' => 'PT Sumber Makmur',
                'contact' => 'Dewi Laras',
                'email' => 'dewi@sumbermakmur.id',
                'phone' => '0813-6655-2233',
                'address' => 'Jl. Pergudangan Blok C2, Surabaya',
                'status' => 'active',
                'description' => 'Pemasok bahan baku kertas utama.',
            ],
            [
                'code' => 'SUP-002',
                'name' => 'CV Global Niaga',
                'contact' => 'Rafi Maulana',
                'email' => 'rafi@globalniaga.id',
                'phone' => '0821-3344-5566',
                'address' => 'Jl. Raya Kamal No. 45, Jakarta',
                'status' => 'active',
                'description' => 'Pemasok peralatan kantor dan sparepart.',
            ],
            [
                'code' => 'SUP-003',
                'name' => 'PT Mitra Logistik',
                'contact' => 'Sinta Ayu',
                'email' => 'sinta@mitralogistik.id',
                'phone' => '0811-2233-4455',
                'address' => 'Kawasan Industri Candi, Semarang',
                'status' => 'inactive',
                'description' => 'Pemasok dinonaktifkan.',
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::query()->updateOrCreate(
                ['code' => $supplier['code']],
                $supplier,
            );
        }
    }
}
