<?php

namespace App\Modules\Inventory\Repositories;

use App\Modules\Inventory\Models\StockAdjustment;
use Illuminate\Database\Eloquent\Collection;

class StockAdjustmentRepository
{
    public function getAll(): Collection
    {
        return StockAdjustment::with(['warehouse'])
            ->orderByDesc('id')
            ->get();
    }

    public function create(array $attributes): StockAdjustment
    {
        return StockAdjustment::query()->create($attributes);
    }

    public function update(StockAdjustment $adjustment, array $attributes): StockAdjustment
    {
        $adjustment->update($attributes);
        return $adjustment->refresh();
    }

    public function delete(StockAdjustment $adjustment): void
    {
        $adjustment->delete();
    }
}
