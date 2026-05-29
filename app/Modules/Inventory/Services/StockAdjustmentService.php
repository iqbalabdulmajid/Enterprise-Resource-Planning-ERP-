<?php

namespace App\Modules\Inventory\Services;

use App\Modules\Inventory\Models\StockAdjustment;
use App\Modules\Inventory\Repositories\StockAdjustmentRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class StockAdjustmentService
{
    public function __construct(
        private readonly StockAdjustmentRepository $stockAdjustmentRepository,
        private readonly StockService $stockService,
    ) {
    }

    public function list(): Collection
    {
        return $this->stockAdjustmentRepository->getAll();
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function create(array $payload): StockAdjustment
    {
        return DB::transaction(function () use ($payload) {
            $today = now()->format('Ymd');
            $count = StockAdjustment::query()->whereDate('created_at', now()->toDateString())->count();
            $number = 'ADJ-' . $today . '-' . str_pad($count + 1, 4, '0', STR_PAD_LEFT);

            $adjustment = $this->stockAdjustmentRepository->create([
                'number' => $number,
                'warehouse_id' => $payload['warehouse_id'],
                'date' => $payload['date'],
                'status' => $payload['status'] ?? 'draft',
                'description' => $payload['description'] ?? null,
            ]);

            foreach ($payload['items'] as $item) {
                $adjustment->items()->create([
                    'product_id' => $item['product_id'],
                    'qty' => (float) $item['qty'],
                    'type' => $item['type'],
                ]);
            }

            if ($adjustment->status === 'completed') {
                $this->processStock($adjustment);
            }

            return $adjustment;
        });
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function update(StockAdjustment $adjustment, array $payload): StockAdjustment
    {
        return DB::transaction(function () use ($adjustment, $payload) {
            $oldStatus = $adjustment->status;

            $updatedAdjustment = $this->stockAdjustmentRepository->update($adjustment, [
                'warehouse_id' => $payload['warehouse_id'],
                'date' => $payload['date'],
                'status' => $payload['status'] ?? $adjustment->status,
                'description' => $payload['description'] ?? null,
            ]);

            $updatedAdjustment->items()->delete();
            foreach ($payload['items'] as $item) {
                $updatedAdjustment->items()->create([
                    'product_id' => $item['product_id'],
                    'qty' => (float) $item['qty'],
                    'type' => $item['type'],
                ]);
            }

            if ($oldStatus !== 'completed' && $updatedAdjustment->status === 'completed') {
                $this->processStock($updatedAdjustment);
            }

            return $updatedAdjustment;
        });
    }

    public function delete(StockAdjustment $adjustment): void
    {
        $this->stockAdjustmentRepository->delete($adjustment);
    }

    public function complete(StockAdjustment $adjustment): void
    {
        DB::transaction(function () use ($adjustment) {
            if ($adjustment->status === 'completed') {
                return;
            }

            $adjustment->update(['status' => 'completed']);
            $this->processStock($adjustment);
        });
    }

    private function processStock(StockAdjustment $adjustment): void
    {
        $adjustment->load(['items']);

        foreach ($adjustment->items as $item) {
            $changeQty = $item->type === 'in' ? (float) $item->qty : -((float) $item->qty);
            $desc = $item->type === 'in' ? "Adjustment In ({$adjustment->number})" : "Adjustment Out ({$adjustment->number})";

            $this->stockService->adjustStock(
                $adjustment->warehouse_id,
                $item->product_id,
                $changeQty,
                'Stock Adjustment',
                $adjustment->id,
                $desc
            );
        }
    }
}
