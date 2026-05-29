<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@myerp.test'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        User::firstOrCreate(
            ['email' => 'master@myerp.test'],
            [
                'name' => 'Master Data User',
                'password' => Hash::make('password'),
                'role' => 'master',
            ]
        );

        User::firstOrCreate(
            ['email' => 'inventory@myerp.test'],
            [
                'name' => 'Inventory User',
                'password' => Hash::make('password'),
                'role' => 'inventory',
            ]
        );

        User::firstOrCreate(
            ['email' => 'procurement@myerp.test'],
            [
                'name' => 'Procurement User',
                'password' => Hash::make('password'),
                'role' => 'procurement',
            ]
        );

        User::firstOrCreate(
            ['email' => 'sales@myerp.test'],
            [
                'name' => 'Sales User',
                'password' => Hash::make('password'),
                'role' => 'sales',
            ]
        );

        User::firstOrCreate(
            ['email' => 'finance@myerp.test'],
            [
                'name' => 'Finance User',
                'password' => Hash::make('password'),
                'role' => 'finance',
            ]
        );

        $this->call([
            MasterProductSeeder::class,
            MasterCustomerSeeder::class,
            MasterSupplierSeeder::class,
            MasterCategorySeeder::class,
            MasterUnitSeeder::class,
            MasterWarehouseSeeder::class,
            MasterTaxSeeder::class,
            SalesTransactionSeeder::class,
            ProcurementTransactionSeeder::class,
            InventoryTransactionSeeder::class,
            FinanceSeeder::class,
        ]);
    }
}
