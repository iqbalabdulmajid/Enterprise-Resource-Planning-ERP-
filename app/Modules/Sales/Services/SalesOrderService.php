<?php

namespace App\Modules\Sales\Services;

use App\Modules\Sales\Models\Quotation;
use App\Modules\Sales\Models\SalesOrder;
use App\Modules\Sales\Repositories\SalesOrderRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class SalesOrderService
{
    public function __construct(
        private readonly SalesOrderRepository $salesOrderRepository,
    ) {
    }

    public function list(): Collection
    {
        return $this->salesOrderRepository->getAll();
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function create(array $payload): SalesOrder
    {
        return DB::transaction(function () use ($payload) {
            $today = now()->format('Ymd');
            $count = SalesOrder::query()->whereDate('created_at', now()->toDateString())->count();
            $number = 'SO-' . $today . '-' . str_pad($count + 1, 4, '0', STR_PAD_LEFT);

            // Calculate totals
            $subtotal = 0;
            $taxAmount = 0;
            $itemsData = [];

            foreach ($payload['items'] as $item) {
                $qty = (float) $item['qty'];
                $price = (float) $item['price'];
                $taxRate = (float) $item['tax_rate'];

                $itemSubtotal = $qty * $price;
                $itemTax = $itemSubtotal * ($taxRate / 100);

                $subtotal += $itemSubtotal;
                $taxAmount += $itemTax;

                $itemsData[] = [
                    'product_id' => $item['product_id'],
                    'qty' => $qty,
                    'price' => $price,
                    'tax_rate' => $taxRate,
                    'tax_amount' => $itemTax,
                    'subtotal' => $itemSubtotal,
                ];
            }

            $salesOrder = $this->salesOrderRepository->create([
                'number' => $number,
                'sales_quotation_id' => $payload['sales_quotation_id'] ?? null,
                'customer_id' => $payload['customer_id'],
                'date' => $payload['date'],
                'status' => $payload['status'] ?? 'draft',
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'total_amount' => $subtotal + $taxAmount,
                'description' => $payload['description'] ?? null,
            ]);

            foreach ($itemsData as $itemData) {
                $salesOrder->items()->create($itemData);
            }

            return $salesOrder;
        });
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function update(SalesOrder $salesOrder, array $payload): SalesOrder
    {
        return DB::transaction(function () use ($salesOrder, $payload) {
            // Recalculate totals
            $subtotal = 0;
            $taxAmount = 0;
            $itemsData = [];

            foreach ($payload['items'] as $item) {
                $qty = (float) $item['qty'];
                $price = (float) $item['price'];
                $taxRate = (float) $item['tax_rate'];

                $itemSubtotal = $qty * $price;
                $itemTax = $itemSubtotal * ($taxRate / 100);

                $subtotal += $itemSubtotal;
                $taxAmount += $itemTax;

                $itemsData[] = [
                    'product_id' => $item['product_id'],
                    'qty' => $qty,
                    'price' => $price,
                    'tax_rate' => $taxRate,
                    'tax_amount' => $itemTax,
                    'subtotal' => $itemSubtotal,
                ];
            }

            $updatedSalesOrder = $this->salesOrderRepository->update($salesOrder, [
                'customer_id' => $payload['customer_id'],
                'date' => $payload['date'],
                'status' => $payload['status'] ?? $salesOrder->status,
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'total_amount' => $subtotal + $taxAmount,
                'description' => $payload['description'] ?? null,
            ]);

            // Sync items
            $updatedSalesOrder->items()->delete();
            foreach ($itemsData as $itemData) {
                $updatedSalesOrder->items()->create($itemData);
            }

            return $updatedSalesOrder;
        });
    }

    public function delete(SalesOrder $salesOrder): void
    {
        $this->salesOrderRepository->delete($salesOrder);
    }

    public function convertQuotation(Quotation $quotation): SalesOrder
    {
        return DB::transaction(function () use ($quotation) {
            $today = now()->format('Ymd');
            $count = SalesOrder::query()->whereDate('created_at', now()->toDateString())->count();
            $number = 'SO-' . $today . '-' . str_pad($count + 1, 4, '0', STR_PAD_LEFT);

            $salesOrder = $this->salesOrderRepository->create([
                'number' => $number,
                'sales_quotation_id' => $quotation->id,
                'customer_id' => $quotation->customer_id,
                'date' => now()->toDateString(),
                'status' => 'approved',
                'subtotal' => $quotation->subtotal,
                'tax_amount' => $quotation->tax_amount,
                'total_amount' => $quotation->total_amount,
                'description' => "Pesanan dikonversi otomatis dari penawaran {$quotation->number}.",
            ]);

            foreach ($quotation->items as $item) {
                $salesOrder->items()->create([
                    'product_id' => $item->product_id,
                    'qty' => $item->qty,
                    'price' => $item->price,
                    'tax_rate' => $item->tax_rate,
                    'tax_amount' => $item->tax_amount,
                    'subtotal' => $item->subtotal,
                ]);
            }

            $quotation->update(['status' => 'accepted']);

            return $salesOrder;
        });
    }
}
