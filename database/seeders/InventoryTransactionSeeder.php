<?php

namespace Database\Seeders;

use App\Modules\Master\Models\Warehouse;
use App\Modules\Master\Models\Product;
use App\Modules\Inventory\Models\StockTransfer;
use App\Modules\Inventory\Models\StockAdjustment;
use App\Modules\Inventory\Models\StockOpname;
use App\Modules\Inventory\Services\StockService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InventoryTransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $warehouseUtm = Warehouse::query()->where('code', 'GDG-UTM')->first();
        $warehouseBdg = Warehouse::query()->where('code', 'GDG-BDG')->first();
        $productA = Product::query()->where('code', 'PRD-001')->first();
        $productB = Product::query()->where('code', 'PRD-002')->first();

        if (!$warehouseUtm || !$warehouseBdg || !$productA || !$productB) {
            return;
        }

        $stockService = app(StockService::class);

        // 1. Seed Initial Stock Balances
        $stockService->adjustStock(
            $warehouseUtm->id,
            $productA->id,
            100.00,
            'Initial Stock',
            1,
            'Saldo awal stok Gudang Utama'
        );

        $stockService->adjustStock(
            $warehouseUtm->id,
            $productB->id,
            250.00,
            'Initial Stock',
            2,
            'Saldo awal stok Gudang Utama'
        );

        $stockService->adjustStock(
            $warehouseBdg->id,
            $productA->id,
            50.00,
            'Initial Stock',
            3,
            'Saldo awal stok Gudang Bandung'
        );

        // 2. Seed a completed Stock Transfer
        $transfer = StockTransfer::query()->updateOrCreate(
            ['number' => 'TRF-20260401-0001'],
            [
                'source_warehouse_id' => $warehouseUtm->id,
                'destination_warehouse_id' => $warehouseBdg->id,
                'date' => '2026-04-01',
                'status' => 'completed',
                'description' => 'Transfer stok rutin bulanan.',
            ]
        );

        $itemT1 = $transfer->items()->updateOrCreate(
            ['product_id' => $productA->id],
            ['qty' => 10.00]
        );

        // Process stock for this completed transfer
        $stockService->adjustStock(
            $warehouseUtm->id,
            $productA->id,
            -10.00,
            'Stock Transfer',
            $transfer->id,
            "Transfer out to " . $warehouseBdg->name . " ({$transfer->number})"
        );

        $stockService->adjustStock(
            $warehouseBdg->id,
            $productA->id,
            10.00,
            'Stock Transfer',
            $transfer->id,
            "Transfer in from " . $warehouseUtm->name . " ({$transfer->number})"
        );

        // 3. Seed a completed Stock Adjustment
        $adjustment = StockAdjustment::query()->updateOrCreate(
            ['number' => 'ADJ-20260402-0001'],
            [
                'warehouse_id' => $warehouseUtm->id,
                'date' => '2026-04-02',
                'status' => 'completed',
                'description' => 'Penyesuaian barang rusak di gudang.',
            ]
        );

        $adjustment->items()->updateOrCreate(
            ['product_id' => $productB->id],
            [
                'qty' => 5.00,
                'type' => 'out',
            ]
        );

        // Process stock for this completed adjustment
        $stockService->adjustStock(
            $warehouseUtm->id,
            $productB->id,
            -5.00,
            'Stock Adjustment',
            $adjustment->id,
            "Adjustment Out ({$adjustment->number})"
        );

        // 4. Seed a completed Stock Opname
        $opname = StockOpname::query()->updateOrCreate(
            ['number' => 'OPN-20260403-0001'],
            [
                'warehouse_id' => $warehouseUtm->id,
                'date' => '2026-04-03',
                'status' => 'completed',
                'description' => 'Audit fisik stok tengah tahun.',
            ]
        );

        // productA: system_qty was 90, actual physical is 92. variance is +2.
        // productB: system_qty was 245, actual physical is 245. variance is 0.
        $opname->items()->updateOrCreate(
            ['product_id' => $productA->id],
            [
                'system_qty' => 90.00,
                'actual_qty' => 92.00,
                'variance' => 2.00,
            ]
        );

        $opname->items()->updateOrCreate(
            ['product_id' => $productB->id],
            [
                'system_qty' => 245.00,
                'actual_qty' => 245.00,
                'variance' => 0.00,
            ]
        );

        // Process stock for this completed opname
        $stockService->adjustStock(
            $warehouseUtm->id,
            $productA->id,
            2.00,
            'Stock Opname',
            $opname->id,
            "Stock Opname adjustment ({$opname->number})"
        );

        // 5. Seed Reorder Rules
        \App\Modules\Inventory\Models\ReorderRule::query()->updateOrCreate(
            [
                'warehouse_id' => $warehouseUtm->id,
                'product_id' => $productA->id,
            ],
            [
                'min_qty' => 20.00,
                'max_qty' => 100.00,
                'description' => 'Batas stok aman Product A di Gudang Utama.',
            ]
        );

        \App\Modules\Inventory\Models\ReorderRule::query()->updateOrCreate(
            [
                'warehouse_id' => $warehouseUtm->id,
                'product_id' => $productB->id,
            ],
            [
                'min_qty' => 50.00,
                'max_qty' => 200.00,
                'description' => 'Batas stok aman Product B di Gudang Utama.',
            ]
        );
    }
}
