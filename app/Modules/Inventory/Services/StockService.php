<?php

namespace App\Modules\Inventory\Services;

use App\Modules\Inventory\Models\Stock;
use App\Modules\Inventory\Models\StockLedger;
use Illuminate\Support\Facades\DB;

class StockService
{
    /**
     * Adjust the stock of a product in a warehouse and log it in the ledger.
     */
    public function adjustStock(
        int $warehouseId,
        int $productId,
        float $changeQty,
        string $referenceType,
        int $referenceId,
        ?string $description = null
    ): void {
        DB::transaction(function () use ($warehouseId, $productId, $changeQty, $referenceType, $referenceId, $description) {
            $stock = Stock::query()->firstOrCreate(
                [
                    'warehouse_id' => $warehouseId,
                    'product_id' => $productId,
                ],
                [
                    'qty' => 0.00,
                ]
            );

            $qtyBefore = (float) $stock->qty;
            $qtyAfter = $qtyBefore + $changeQty;

            $stock->update([
                'qty' => $qtyAfter,
            ]);

            StockLedger::query()->create([
                'warehouse_id' => $warehouseId,
                'product_id' => $productId,
                'qty_before' => $qtyBefore,
                'qty_change' => $changeQty,
                'qty_after' => $qtyAfter,
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'description' => $description,
            ]);
        });
    }

    /**
     * Get stock quantity of a product in a warehouse.
     */
    public function getStockQty(int $warehouseId, int $productId): float
    {
        $stock = Stock::query()
            ->where('warehouse_id', $warehouseId)
            ->where('product_id', $productId)
            ->first();

        return $stock ? (float) $stock->qty : 0.00;
    }
}
