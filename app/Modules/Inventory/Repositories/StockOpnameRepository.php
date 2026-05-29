<?php

namespace App\Modules\Inventory\Repositories;

use App\Modules\Inventory\Models\StockOpname;
use Illuminate\Database\Eloquent\Collection;

class StockOpnameRepository
{
    public function getAll(): Collection
    {
        return StockOpname::with(['warehouse'])
            ->orderByDesc('id')
            ->get();
    }

    public function create(array $attributes): StockOpname
    {
        return StockOpname::query()->create($attributes);
    }

    public function update(StockOpname $opname, array $attributes): StockOpname
    {
        $opname->update($attributes);
        return $opname->refresh();
    }

    public function delete(StockOpname $opname): void
    {
        $opname->delete();
    }
}
