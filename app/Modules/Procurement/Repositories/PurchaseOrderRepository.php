<?php

namespace App\Modules\Procurement\Repositories;

use App\Modules\Procurement\Models\PurchaseOrder;
use Illuminate\Database\Eloquent\Collection;

class PurchaseOrderRepository
{
    public function getAll(): Collection
    {
        return PurchaseOrder::query()
            ->with(['supplier', 'purchaseRequest', 'rfq'])
            ->orderByDesc('id')
            ->get();
    }

    public function create(array $attributes): PurchaseOrder
    {
        return PurchaseOrder::query()->create($attributes);
    }

    public function update(PurchaseOrder $order, array $attributes): PurchaseOrder
    {
        $order->update($attributes);

        return $order->refresh();
    }

    public function delete(PurchaseOrder $order): void
    {
        $order->delete();
    }
}
