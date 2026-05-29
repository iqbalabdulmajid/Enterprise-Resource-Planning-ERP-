<?php

namespace App\Modules\Inventory\Services;

use App\Modules\Inventory\Models\StockTransfer;
use App\Modules\Inventory\Repositories\StockTransferRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class StockTransferService
{
    public function __construct(
        private readonly StockTransferRepository $stockTransferRepository,
        private readonly StockService $stockService,
    ) {
    }

    public function list(): Collection
    {
        return $this->stockTransferRepository->getAll();
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function create(array $payload): StockTransfer
    {
        return DB::transaction(function () use ($payload) {
            $today = now()->format('Ymd');
            $count = StockTransfer::query()->whereDate('created_at', now()->toDateString())->count();
            $number = 'TRF-' . $today . '-' . str_pad($count + 1, 4, '0', STR_PAD_LEFT);

            $transfer = $this->stockTransferRepository->create([
                'number' => $number,
                'source_warehouse_id' => $payload['source_warehouse_id'],
                'destination_warehouse_id' => $payload['destination_warehouse_id'],
                'date' => $payload['date'],
                'status' => $payload['status'] ?? 'draft',
                'description' => $payload['description'] ?? null,
            ]);

            foreach ($payload['items'] as $item) {
                $transfer->items()->create([
                    'product_id' => $item['product_id'],
                    'qty' => (float) $item['qty'],
                ]);
            }

            if ($transfer->status === 'completed') {
                $this->processStock($transfer);
            }

            return $transfer;
        });
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function update(StockTransfer $transfer, array $payload): StockTransfer
    {
        return DB::transaction(function () use ($transfer, $payload) {
            $oldStatus = $transfer->status;

            $updatedTransfer = $this->stockTransferRepository->update($transfer, [
                'source_warehouse_id' => $payload['source_warehouse_id'],
                'destination_warehouse_id' => $payload['destination_warehouse_id'],
                'date' => $payload['date'],
                'status' => $payload['status'] ?? $transfer->status,
                'description' => $payload['description'] ?? null,
            ]);

            $updatedTransfer->items()->delete();
            foreach ($payload['items'] as $item) {
                $updatedTransfer->items()->create([
                    'product_id' => $item['product_id'],
                    'qty' => (float) $item['qty'],
                ]);
            }

            if ($oldStatus !== 'completed' && $updatedTransfer->status === 'completed') {
                $this->processStock($updatedTransfer);
            }

            return $updatedTransfer;
        });
    }

    public function delete(StockTransfer $transfer): void
    {
        $this->stockTransferRepository->delete($transfer);
    }

    public function complete(StockTransfer $transfer): void
    {
        DB::transaction(function () use ($transfer) {
            if ($transfer->status === 'completed') {
                return;
            }

            $transfer->update(['status' => 'completed']);
            $this->processStock($transfer);
        });
    }

    private function processStock(StockTransfer $transfer): void
    {
        $transfer->load(['sourceWarehouse', 'destinationWarehouse', 'items']);

        foreach ($transfer->items as $item) {
            // Deduct stock from source warehouse
            $this->stockService->adjustStock(
                $transfer->source_warehouse_id,
                $item->product_id,
                -((float) $item->qty),
                'Stock Transfer',
                $transfer->id,
                "Transfer out to " . $transfer->destinationWarehouse->name . " ({$transfer->number})"
            );

            // Add stock to destination warehouse
            $this->stockService->adjustStock(
                $transfer->destination_warehouse_id,
                $item->product_id,
                (float) $item->qty,
                'Stock Transfer',
                $transfer->id,
                "Transfer in from " . $transfer->sourceWarehouse->name . " ({$transfer->number})"
            );
        }
    }
}
