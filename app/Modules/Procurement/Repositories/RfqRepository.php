<?php

namespace App\Modules\Procurement\Repositories;

use App\Modules\Procurement\Models\Rfq;
use Illuminate\Database\Eloquent\Collection;

class RfqRepository
{
    public function getAll(): Collection
    {
        return Rfq::query()
            ->with('purchaseRequest')
            ->orderByDesc('id')
            ->get();
    }

    public function create(array $attributes): Rfq
    {
        return Rfq::query()->create($attributes);
    }

    public function update(Rfq $rfq, array $attributes): Rfq
    {
        $rfq->update($attributes);

        return $rfq->refresh();
    }

    public function delete(Rfq $rfq): void
    {
        $rfq->delete();
    }
}
