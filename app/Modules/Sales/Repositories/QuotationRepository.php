<?php

namespace App\Modules\Sales\Repositories;

use App\Modules\Sales\Models\Quotation;
use Illuminate\Database\Eloquent\Collection;

class QuotationRepository
{
    public function getAll(): Collection
    {
        return Quotation::query()
            ->with('customer')
            ->orderByDesc('id')
            ->get();
    }

    public function create(array $attributes): Quotation
    {
        return Quotation::query()->create($attributes);
    }

    public function update(Quotation $quotation, array $attributes): Quotation
    {
        $quotation->update($attributes);

        return $quotation->refresh();
    }

    public function delete(Quotation $quotation): void
    {
        $quotation->delete();
    }
}
