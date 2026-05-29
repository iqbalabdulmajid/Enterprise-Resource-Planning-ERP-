<?php

namespace App\Modules\Procurement\Repositories;

use App\Modules\Procurement\Models\VendorBill;
use Illuminate\Database\Eloquent\Collection;

class VendorBillRepository
{
    public function getAll(): Collection
    {
        return VendorBill::query()
            ->with(['supplier', 'purchaseOrder'])
            ->orderByDesc('id')
            ->get();
    }

    public function create(array $attributes): VendorBill
    {
        return VendorBill::query()->create($attributes);
    }

    public function update(VendorBill $bill, array $attributes): VendorBill
    {
        $bill->update($attributes);

        return $bill->refresh();
    }

    public function delete(VendorBill $bill): void
    {
        $bill->delete();
    }
}
