<?php

namespace App\Modules\Inventory\Services;

use App\Modules\Inventory\Models\StockOpname;
use App\Modules\Inventory\Repositories\StockOpnameRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class StockOpnameService
{
    public function __construct(
        private readonly StockOpnameRepository $stockOpnameRepository,
        private readonly StockService $stockService,
    ) {
    }

    public function list(): Collection
    {
        return $this->stockOpnameRepository->getAll();
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function create(array $payload): StockOpname
    {
        return DB::transaction(function () use ($payload) {
            $today = now()->format('Ymd');
            $count = StockOpname::query()->whereDate('created_at', now()->toDateString())->count();
            $number = 'OPN-' . $today . '-' . str_pad($count + 1, 4, '0', STR_PAD_LEFT);

            $opname = $this->stockOpnameRepository->create([
                'number' => $number,
                'warehouse_id' => $payload['warehouse_id'],
                'date' => $payload['date'],
                'status' => $payload['status'] ?? 'draft',
                'description' => $payload['description'] ?? null,
            ]);

            foreach ($payload['items'] as $item) {
                $productId = $item['product_id'];
                $actualQty = (float) $item['actual_qty'];
                $systemQty = $this->stockService->getStockQty($opname->warehouse_id, $productId);
                $variance = $actualQty - $systemQty;

                $opname->items()->create([
                    'product_id' => $productId,
                    'system_qty' => $systemQty,
                    'actual_qty' => $actualQty,
                    'variance' => $variance,
                ]);
            }

            if ($opname->status === 'completed') {
                $this->processStock($opname);
            }

            return $opname;
        });
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function update(StockOpname $opname, array $payload): StockOpname
    {
        return DB::transaction(function () use ($opname, $payload) {
            $oldStatus = $opname->status;

            $updatedOpname = $this->stockOpnameRepository->update($opname, [
                'warehouse_id' => $payload['warehouse_id'],
                'date' => $payload['date'],
                'status' => $payload['status'] ?? $opname->status,
                'description' => $payload['description'] ?? null,
            ]);

            $updatedOpname->items()->delete();
            foreach ($payload['items'] as $item) {
                $productId = $item['product_id'];
                $actualQty = (float) $item['actual_qty'];
                $systemQty = $this->stockService->getStockQty($updatedOpname->warehouse_id, $productId);
                $variance = $actualQty - $systemQty;

                $updatedOpname->items()->create([
                    'product_id' => $productId,
                    'system_qty' => $systemQty,
                    'actual_qty' => $actualQty,
                    'variance' => $variance,
                ]);
            }

            if ($oldStatus !== 'completed' && $updatedOpname->status === 'completed') {
                $this->processStock($updatedOpname);
            }

            return $updatedOpname;
        });
    }

    public function delete(StockOpname $opname): void
    {
        $this->stockOpnameRepository->delete($opname);
    }

    public function complete(StockOpname $opname): void
    {
        DB::transaction(function () use ($opname) {
            if ($opname->status === 'completed') {
                return;
            }

            $opname->update(['status' => 'completed']);
            $this->processStock($opname);
        });
    }

    private function processStock(StockOpname $opname): void
    {
        $opname->load(['items']);

        foreach ($opname->items as $item) {
            if ($item->variance != 0) {
                $this->stockService->adjustStock(
                    $opname->warehouse_id,
                    $item->product_id,
                    (float) $item->variance,
                    'Stock Opname',
                    $opname->id,
                    "Stock Opname adjustment ({$opname->number})"
                );
            }
        }
    }
}
