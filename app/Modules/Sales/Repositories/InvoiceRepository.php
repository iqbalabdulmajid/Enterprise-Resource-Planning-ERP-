<?php

namespace App\Modules\Sales\Repositories;

use App\Modules\Sales\Models\Invoice;
use Illuminate\Database\Eloquent\Collection;

class InvoiceRepository
{
    public function getAll(): Collection
    {
        return Invoice::query()
            ->with('customer')
            ->orderByDesc('id')
            ->get();
    }

    public function create(array $attributes): Invoice
    {
        return Invoice::query()->create($attributes);
    }

    public function update(Invoice $invoice, array $attributes): Invoice
    {
        $invoice->update($attributes);

        return $invoice->refresh();
    }

    public function delete(Invoice $invoice): void
    {
        $invoice->delete();
    }
}
