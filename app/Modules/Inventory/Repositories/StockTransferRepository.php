<?php

namespace App\Modules\Inventory\Repositories;

use App\Modules\Inventory\Models\StockTransfer;
use Illuminate\Database\Eloquent\Collection;

class StockTransferRepository
{
    public function getAll(): Collection
    {
        return StockTransfer::with(['sourceWarehouse', 'destinationWarehouse'])
            ->orderByDesc('id')
            ->get();
    }

    public function create(array $attributes): StockTransfer
    {
        return StockTransfer::query()->create($attributes);
    }

    public function update(StockTransfer $transfer, array $attributes): StockTransfer
    {
        $transfer->update($attributes);
        return $transfer->refresh();
    }

    public function delete(StockTransfer $transfer): void
    {
        $transfer->delete();
    }
}
