<?php

namespace App\Modules\Procurement\Repositories;

use App\Modules\Procurement\Models\PurchaseRequest;
use Illuminate\Database\Eloquent\Collection;

class PurchaseRequestRepository
{
    public function getAll(): Collection
    {
        return PurchaseRequest::query()
            ->orderByDesc('id')
            ->get();
    }

    public function create(array $attributes): PurchaseRequest
    {
        return PurchaseRequest::query()->create($attributes);
    }

    public function update(PurchaseRequest $request, array $attributes): PurchaseRequest
    {
        $request->update($attributes);

        return $request->refresh();
    }

    public function delete(PurchaseRequest $request): void
    {
        $request->delete();
    }
}
