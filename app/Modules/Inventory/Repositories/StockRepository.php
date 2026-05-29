<?php

namespace App\Modules\Inventory\Repositories;

use App\Modules\Inventory\Models\Stock;
use Illuminate\Database\Eloquent\Collection;

class StockRepository
{
    public function getAll(): Collection
    {
        return Stock::with(['warehouse', 'product'])->get();
    }

    public function findByWarehouseAndProduct(int $warehouseId, int $productId): ?Stock
    {
        return Stock::query()
            ->where('warehouse_id', $warehouseId)
            ->where('product_id', $productId)
            ->first();
    }

    public function create(array $attributes): Stock
    {
        return Stock::query()->create($attributes);
    }
}
