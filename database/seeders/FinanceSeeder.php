<?php

namespace Database\Seeders;

use App\Modules\Finance\Models\Coa;
use Illuminate\Database\Seeder;

class FinanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Assets
        $aktivaLancar = Coa::create([
            'code' => '1100',
            'name' => 'Aset Lancar',
            'type' => 'asset',
            'status' => 'active',
        ]);

        Coa::create([
            'code' => '1101',
            'name' => 'Kas Utama',
            'type' => 'asset',
            'parent_id' => $aktivaLancar->id,
            'status' => 'active',
        ]);

        Coa::create([
            'code' => '1102',
            'name' => 'Bank Mandiri',
            'type' => 'asset',
            'parent_id' => $aktivaLancar->id,
            'status' => 'active',
        ]);

        Coa::create([
            'code' => '1201',
            'name' => 'Piutang Dagang',
            'type' => 'asset',
            'parent_id' => $aktivaLancar->id,
            'status' => 'active',
        ]);

        Coa::create([
            'code' => '1301',
            'name' => 'Persediaan Barang Dagang',
            'type' => 'asset',
            'parent_id' => $aktivaLancar->id,
            'status' => 'active',
        ]);

        // 2. Liabilities
        $kewajibanLancar = Coa::create([
            'code' => '2100',
            'name' => 'Kewajiban Lancar',
            'type' => 'liability',
            'status' => 'active',
        ]);

        Coa::create([
            'code' => '2101',
            'name' => 'Hutang Usaha',
            'type' => 'liability',
            'parent_id' => $kewajibanLancar->id,
            'status' => 'active',
        ]);

        // 3. Equity
        $ekuitas = Coa::create([
            'code' => '3000',
            'name' => 'Ekuitas',
            'type' => 'equity',
            'status' => 'active',
        ]);

        Coa::create([
            'code' => '3101',
            'name' => 'Modal Saham',
            'type' => 'equity',
            'parent_id' => $ekuitas->id,
            'status' => 'active',
        ]);

        Coa::create([
            'code' => '3201',
            'name' => 'Laba Ditahan',
            'type' => 'equity',
            'parent_id' => $ekuitas->id,
            'status' => 'active',
        ]);

        // 4. Revenue
        $pendapatan = Coa::create([
            'code' => '4000',
            'name' => 'Pendapatan',
            'type' => 'revenue',
            'status' => 'active',
        ]);

        Coa::create([
            'code' => '4101',
            'name' => 'Pendapatan Penjualan',
            'type' => 'revenue',
            'parent_id' => $pendapatan->id,
            'status' => 'active',
        ]);

        // 5. Expense
        $beban = Coa::create([
            'code' => '5000',
            'name' => 'Beban',
            'type' => 'expense',
            'status' => 'active',
        ]);

        Coa::create([
            'code' => '5101',
            'name' => 'Harga Pokok Penjualan (HPP)',
            'type' => 'expense',
            'parent_id' => $beban->id,
            'status' => 'active',
        ]);

        Coa::create([
            'code' => '5201',
            'name' => 'Beban Administrasi & Umum',
            'type' => 'expense',
            'parent_id' => $beban->id,
            'status' => 'active',
        ]);

        Coa::create([
            'code' => '5202',
            'name' => 'Beban Listrik, Air & Internet',
            'type' => 'expense',
            'parent_id' => $beban->id,
            'status' => 'active',
        ]);
    }
}
