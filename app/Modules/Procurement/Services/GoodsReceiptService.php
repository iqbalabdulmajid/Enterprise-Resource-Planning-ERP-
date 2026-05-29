<?php

namespace App\Modules\Procurement\Services;

use App\Modules\Procurement\Models\GoodsReceipt;
use App\Modules\Procurement\Repositories\GoodsReceiptRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class GoodsReceiptService
{
    public function __construct(
        private readonly GoodsReceiptRepository $goodsReceiptRepository,
    ) {
    }

    public function list(): Collection
    {
        return $this->goodsReceiptRepository->getAll();
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function create(array $payload): GoodsReceipt
    {
        return DB::transaction(function () use ($payload) {
            $today = now()->format('Ymd');
            $count = GoodsReceipt::query()->whereDate('created_at', now()->toDateString())->count();
            $number = 'GR-' . $today . '-' . str_pad($count + 1, 4, '0', STR_PAD_LEFT);

            $receipt = $this->goodsReceiptRepository->create([
                'number' => $number,
                'purchase_order_id' => $payload['purchase_order_id'] ?? null,
                'date' => $payload['date'],
                'status' => $payload['status'] ?? 'draft',
                'description' => $payload['description'] ?? null,
            ]);

            foreach ($payload['items'] as $item) {
                $receipt->items()->create([
                    'product_id' => $item['product_id'],
                    'qty' => (float) $item['qty'],
                ]);
            }

            if ($receipt->status === 'completed') {
                $this->processStock($receipt);
            }

            return $receipt;
        });
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function update(GoodsReceipt $receipt, array $payload): GoodsReceipt
    {
        return DB::transaction(function () use ($receipt, $payload) {
            $oldStatus = $receipt->status;

            $updatedReceipt = $this->goodsReceiptRepository->update($receipt, [
                'purchase_order_id' => $payload['purchase_order_id'] ?? $receipt->purchase_order_id,
                'date' => $payload['date'],
                'status' => $payload['status'] ?? $receipt->status,
                'description' => $payload['description'] ?? null,
            ]);

            $updatedReceipt->items()->delete();
            foreach ($payload['items'] as $item) {
                $updatedReceipt->items()->create([
                    'product_id' => $item['product_id'],
                    'qty' => (float) $item['qty'],
                ]);
            }

            if ($oldStatus !== 'completed' && $updatedReceipt->status === 'completed') {
                $this->processStock($updatedReceipt);
            }

            return $updatedReceipt;
        });
    }

    public function delete(GoodsReceipt $receipt): void
    {
        $this->goodsReceiptRepository->delete($receipt);
    }

    private function processStock(GoodsReceipt $receipt): void
    {
        $warehouse = \App\Modules\Master\Models\Warehouse::query()->where('status', 'active')->first();
        if (!$warehouse) {
            return;
        }

        $receipt->load(['items']);

        foreach ($receipt->items as $item) {
            app(\App\Modules\Inventory\Services\StockService::class)->adjustStock(
                $warehouse->id,
                $item->product_id,
                (float) $item->qty,
                'Goods Receipt',
                $receipt->id,
                "Goods received under GR {$receipt->number}"
            );
        }
    }
}
