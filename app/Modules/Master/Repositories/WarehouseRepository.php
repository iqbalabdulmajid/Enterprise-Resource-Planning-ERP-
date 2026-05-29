<?php

namespace App\Modules\Master\Repositories;

use App\Modules\Master\Models\Warehouse;
use Illuminate\Database\Eloquent\Collection;

class WarehouseRepository
{
    public function getAll(): Collection
    {
        return Warehouse::query()
            ->orderByDesc('id')
            ->get();
    }

    public function create(array $attributes): Warehouse
    {
        return Warehouse::query()->create($attributes);
    }

    public function update(Warehouse $warehouse, array $attributes): Warehouse
    {
        $warehouse->update($attributes);

        return $warehouse->refresh();
    }

    public function delete(Warehouse $warehouse): void
    {
        $warehouse->delete();
    }
}
