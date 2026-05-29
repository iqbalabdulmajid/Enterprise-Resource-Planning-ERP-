<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Database\Seeder;

class AuditLogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $sales = User::where('role', 'sales')->first();
        $finance = User::where('role', 'finance')->first();
        $inventory = User::where('role', 'inventory')->first();
        
        $logs = [
            [
                'user_id' => $admin?->id,
                'event' => 'LOGIN',
                'description' => 'Administrator berhasil masuk ke dalam sistem.',
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/124.0.0.0',
                'created_at' => now()->subMinutes(120),
            ],
            [
                'user_id' => $sales?->id,
                'event' => 'CREATE_SALES_ORDER',
                'description' => 'Sales User membuat Sales Order baru SO/2026/05/0004 untuk Customer PT. Maju Jaya.',
                'ip_address' => '192.168.1.10',
                'user_agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7)',
                'created_at' => now()->subMinutes(95),
            ],
            [
                'user_id' => $admin?->id,
                'event' => 'UPDATE_SETTINGS',
                'description' => 'Administrator memperbarui konfigurasi SMTP Server pada sistem setup.',
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/124.0.0.0',
                'created_at' => now()->subMinutes(70),
            ],
            [
                'user_id' => $inventory?->id,
                'event' => 'STOCK_TRANSFER',
                'description' => 'Inventory User menyelesaikan transfer stok 50 item dari Gudang Utama ke Gudang Transit.',
                'ip_address' => '192.168.1.15',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Edge/124.0.0.0',
                'created_at' => now()->subMinutes(45),
            ],
            [
                'user_id' => $finance?->id,
                'event' => 'POST_JOURNAL',
                'description' => 'Finance User memposting entri jurnal pembayaran invoice INV-2026-05-001 senilai Rp 10.000.000.',
                'ip_address' => '192.168.1.22',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/124.0.0.0',
                'created_at' => now()->subMinutes(20),
            ],
        ];

        foreach ($logs as $log) {
            AuditLog::create($log);
        }
    }
}
