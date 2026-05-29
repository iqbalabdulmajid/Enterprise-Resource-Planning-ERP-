<?php

namespace App\Modules\Inventory\Services;

use App\Modules\Inventory\Models\ReorderRule;
use App\Modules\Inventory\Repositories\ReorderRuleRepository;
use Illuminate\Database\Eloquent\Collection;

class ReorderRuleService
{
    public function __construct(
        private readonly ReorderRuleRepository $reorderRuleRepository,
        private readonly StockService $stockService,
    ) {
    }

    public function list(): Collection
    {
        return $this->reorderRuleRepository->getAll();
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function create(array $payload): ReorderRule
    {
        return $this->reorderRuleRepository->create($payload);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function update(ReorderRule $rule, array $payload): ReorderRule
    {
        return $this->reorderRuleRepository->update($rule, $payload);
    }

    public function delete(ReorderRule $rule): void
    {
        $this->reorderRuleRepository->delete($rule);
    }

    /**
     * Get stock status, actual quantity, and suggestion for a rule.
     */
    public function getStockStatus(ReorderRule $rule): array
    {
        $actualQty = $this->stockService->getStockQty($rule->warehouse_id, $rule->product_id);
        $minQty = (float) $rule->min_qty;
        $maxQty = (float) $rule->max_qty;

        $isUnderstocked = $actualQty < $minQty;
        $suggestedReorderQty = $isUnderstocked ? ($maxQty - $actualQty) : 0.00;
        $statusLabel = $isUnderstocked ? 'Butuh Reorder' : 'Stok Aman';

        return [
            'stock_qty' => $actualQty,
            'is_understocked' => $isUnderstocked,
            'suggested_qty' => $suggestedReorderQty,
            'status_label' => $statusLabel,
        ];
    }
}
