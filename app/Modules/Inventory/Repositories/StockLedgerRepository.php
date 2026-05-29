<?php

namespace App\Modules\Inventory\Repositories;

use App\Modules\Inventory\Models\StockLedger;
use Illuminate\Database\Eloquent\Collection;

class StockLedgerRepository
{
    public function getAll(): Collection
    {
        return StockLedger::with(['warehouse', 'product'])
            ->orderByDesc('id')
            ->get();
    }

    public function getByWarehouseAndProduct(int $warehouseId, int $productId): Collection
    {
        return StockLedger::with(['warehouse', 'product'])
            ->where('warehouse_id', $warehouseId)
            ->where('product_id', $productId)
            ->orderByDesc('id')
            ->get();
    }

    public function create(array $attributes): StockLedger
    {
        return StockLedger::query()->create($attributes);
    }
}
