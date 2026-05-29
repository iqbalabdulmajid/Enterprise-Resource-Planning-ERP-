<?php

namespace App\Modules\Sales\Repositories;

use App\Modules\Sales\Models\SalesOrder;
use Illuminate\Database\Eloquent\Collection;

class SalesOrderRepository
{
    public function getAll(): Collection
    {
        return SalesOrder::query()
            ->with('customer')
            ->orderByDesc('id')
            ->get();
    }

    public function create(array $attributes): SalesOrder
    {
        return SalesOrder::query()->create($attributes);
    }

    public function update(SalesOrder $salesOrder, array $attributes): SalesOrder
    {
        $salesOrder->update($attributes);

        return $salesOrder->refresh();
    }

    public function delete(SalesOrder $salesOrder): void
    {
        $salesOrder->delete();
    }
}
