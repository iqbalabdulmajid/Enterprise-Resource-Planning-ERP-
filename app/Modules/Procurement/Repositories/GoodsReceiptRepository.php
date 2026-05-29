<?php

namespace App\Modules\Procurement\Repositories;

use App\Modules\Procurement\Models\GoodsReceipt;
use Illuminate\Database\Eloquent\Collection;

class GoodsReceiptRepository
{
    public function getAll(): Collection
    {
        return GoodsReceipt::query()
            ->with('purchaseOrder')
            ->orderByDesc('id')
            ->get();
    }

    public function create(array $attributes): GoodsReceipt
    {
        return GoodsReceipt::query()->create($attributes);
    }

    public function update(GoodsReceipt $receipt, array $attributes): GoodsReceipt
    {
        $receipt->update($attributes);

        return $receipt->refresh();
    }

    public function delete(GoodsReceipt $receipt): void
    {
        $receipt->delete();
    }
}
