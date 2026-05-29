<?php

namespace App\Modules\Procurement\Services;

use App\Modules\Master\Models\Product;
use App\Modules\Procurement\Models\Rfq;
use App\Modules\Procurement\Models\PurchaseOrder;
use App\Modules\Procurement\Repositories\RfqRepository;
use App\Modules\Procurement\Repositories\PurchaseOrderRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class RfqService
{
    public function __construct(
        private readonly RfqRepository $rfqRepository,
        private readonly PurchaseOrderRepository $purchaseOrderRepository,
    ) {
    }

    public function list(): Collection
    {
        return $this->rfqRepository->getAll();
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function create(array $payload): Rfq
    {
        return DB::transaction(function () use ($payload) {
            $today = now()->format('Ymd');
            $count = Rfq::query()->whereDate('created_at', now()->toDateString())->count();
            $number = 'RFQ-' . $today . '-' . str_pad($count + 1, 4, '0', STR_PAD_LEFT);

            $rfq = $this->rfqRepository->create([
                'number' => $number,
                'procurement_request_id' => $payload['procurement_request_id'] ?? null,
                'date' => $payload['date'],
                'status' => $payload['status'] ?? 'draft',
                'description' => $payload['description'] ?? null,
            ]);

            foreach ($payload['items'] as $item) {
                $rfq->items()->create([
                    'product_id' => $item['product_id'],
                    'qty' => (float) $item['qty'],
                ]);
            }

            return $rfq;
        });
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function update(Rfq $rfq, array $payload): Rfq
    {
        return DB::transaction(function () use ($rfq, $payload) {
            $updatedRfq = $this->rfqRepository->update($rfq, [
                'procurement_request_id' => $payload['procurement_request_id'] ?? $rfq->procurement_request_id,
                'date' => $payload['date'],
                'status' => $payload['status'] ?? $rfq->status,
                'description' => $payload['description'] ?? null,
            ]);

            $updatedRfq->items()->delete();
            foreach ($payload['items'] as $item) {
                $updatedRfq->items()->create([
                    'product_id' => $item['product_id'],
                    'qty' => (float) $item['qty'],
                ]);
            }

            return $updatedRfq;
        });
    }

    public function delete(Rfq $rfq): void
    {
        $this->rfqRepository->delete($rfq);
    }

    public function convertToPO(Rfq $rfq, int $supplierId): PurchaseOrder
    {
        return DB::transaction(function () use ($rfq, $supplierId) {
            $today = now()->format('Ymd');
            $count = PurchaseOrder::query()->whereDate('created_at', now()->toDateString())->count();
            $number = 'PO-' . $today . '-' . str_pad($count + 1, 4, '0', STR_PAD_LEFT);

            $subtotal = 0;
            $taxAmount = 0;
            $itemsData = [];

            foreach ($rfq->items as $item) {
                $product = Product::find($item->product_id);
                $qty = (float) $item->qty;
                $price = $product ? (float) $product->price : 0.00;
                $taxRate = 11.00;

                $itemSubtotal = $qty * $price;
                $itemTax = $itemSubtotal * ($taxRate / 100);

                $subtotal += $itemSubtotal;
                $taxAmount += $itemTax;

                $itemsData[] = [
                    'product_id' => $item->product_id,
                    'qty' => $qty,
                    'price' => $price,
                    'tax_rate' => $taxRate,
                    'tax_amount' => $itemTax,
                    'subtotal' => $itemSubtotal,
                ];
            }

            $po = $this->purchaseOrderRepository->create([
                'number' => $number,
                'procurement_request_id' => $rfq->procurement_request_id,
                'procurement_rfq_id' => $rfq->id,
                'supplier_id' => $supplierId,
                'date' => now()->toDateString(),
                'status' => 'draft',
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'total_amount' => $subtotal + $taxAmount,
                'description' => "PO hasil konversi dari RFQ {$rfq->number}.",
            ]);

            foreach ($itemsData as $itemData) {
                $po->items()->create($itemData);
            }

            $this->rfqRepository->update($rfq, ['status' => 'completed']);

            return $po;
        });
    }
}
