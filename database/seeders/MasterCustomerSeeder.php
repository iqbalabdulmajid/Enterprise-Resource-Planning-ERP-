<?php

namespace Database\Seeders;

use App\Modules\Master\Models\Customer;
use Illuminate\Database\Seeder;

class MasterCustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = [
            [
                'code' => 'CUST-001',
                'name' => 'PT Maju Bersama',
                'contact' => 'Budi Santoso',
                'email' => 'budi@majubersama.id',
                'phone' => '0812-8899-0001',
                'address' => 'Jl. Industri Raya No. 21, Jakarta',
                'status' => 'active',
                'description' => 'Pelanggan utama kategori manufaktur.',
            ],
            [
                'code' => 'CUST-002',
                'name' => 'CV Sinar Terang',
                'contact' => 'Nina Putri',
                'email' => 'nina@sinarterang.id',
                'phone' => '0813-9988-7766',
                'address' => 'Jl. Pahlawan Blok F4, Bandung',
                'status' => 'active',
                'description' => 'Pelanggan ritel distributor regional.',
            ],
            [
                'code' => 'CUST-003',
                'name' => 'UD Berkah Jaya',
                'contact' => 'Arif Hidayat',
                'email' => 'arif@berkahjaya.id',
                'phone' => '0857-1122-3344',
                'address' => 'Jl. Pasar Baru No. 12, Surabaya',
                'status' => 'inactive',
                'description' => 'Pelanggan nonaktif sementara.',
            ],
        ];

        foreach ($customers as $customer) {
            Customer::query()->updateOrCreate(
                ['code' => $customer['code']],
                $customer,
            );
        }
    }
}
