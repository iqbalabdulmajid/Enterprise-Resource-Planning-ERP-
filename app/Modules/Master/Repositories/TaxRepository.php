<?php

namespace App\Modules\Master\Repositories;

use App\Modules\Master\Models\Tax;
use Illuminate\Database\Eloquent\Collection;

class TaxRepository
{
    public function getAll(): Collection
    {
        return Tax::query()
            ->orderByDesc('id')
            ->get();
    }

    public function create(array $attributes): Tax
    {
        return Tax::query()->create($attributes);
    }

    public function update(Tax $tax, array $attributes): Tax
    {
        $tax->update($attributes);

        return $tax->refresh();
    }

    public function delete(Tax $tax): void
    {
        $tax->delete();
    }
}
