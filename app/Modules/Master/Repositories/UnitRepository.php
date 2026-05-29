<?php

namespace App\Modules\Master\Repositories;

use App\Modules\Master\Models\Unit;
use Illuminate\Database\Eloquent\Collection;

class UnitRepository
{
    public function getAll(): Collection
    {
        return Unit::query()
            ->orderByDesc('id')
            ->get();
    }

    public function create(array $attributes): Unit
    {
        return Unit::query()->create($attributes);
    }

    public function update(Unit $unit, array $attributes): Unit
    {
        $unit->update($attributes);

        return $unit->refresh();
    }

    public function delete(Unit $unit): void
    {
        $unit->delete();
    }
}
