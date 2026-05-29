<?php

namespace App\Modules\Inventory\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Master\Models\Warehouse;
use App\Modules\Master\Models\Product;
use App\Modules\Inventory\Models\ReorderRule;
use App\Modules\Inventory\Requests\StoreReorderRuleRequest;
use App\Modules\Inventory\Requests\UpdateReorderRuleRequest;
use App\Modules\Inventory\Services\ReorderRuleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ReorderRuleController extends Controller
{
    public function __construct(
        private readonly ReorderRuleService $reorderRuleService,
    ) {
    }

    public function index(): View
    {
        $rules = $this->reorderRuleService->list();
        foreach ($rules as $rule) {
            $rule->status_info = $this->reorderRuleService->getStockStatus($rule);
        }

        return view('inventory.reorder-rules.index', [
            'rules' => $rules,
        ]);
    }

    public function create(): View
    {
        return view('inventory.reorder-rules.create', [
            'warehouses' => Warehouse::query()->where('status', 'active')->get(),
            'products' => Product::query()->where('status', 'active')->get(),
        ]);
    }

    public function store(StoreReorderRuleRequest $request): RedirectResponse
    {
        $this->reorderRuleService->create($request->validated());

        return redirect()
            ->route('inventory.reorder-rules.index')
            ->with('success', 'Aturan pemesanan ulang berhasil ditambahkan.');
    }

    public function show(ReorderRule $reorderRule): View
    {
        $reorderRule->load(['warehouse', 'product']);
        $reorderRule->status_info = $this->reorderRuleService->getStockStatus($reorderRule);

        return view('inventory.reorder-rules.show', [
            'rule' => $reorderRule,
        ]);
    }

    public function edit(ReorderRule $reorderRule): View
    {
        $reorderRule->load(['warehouse', 'product']);

        return view('inventory.reorder-rules.edit', [
            'rule' => $reorderRule,
            'warehouses' => Warehouse::query()->where('status', 'active')->get(),
            'products' => Product::query()->where('status', 'active')->get(),
        ]);
    }

    public function update(UpdateReorderRuleRequest $request, ReorderRule $reorderRule): RedirectResponse
    {
        $this->reorderRuleService->update($reorderRule, $request->validated());

        return redirect()
            ->route('inventory.reorder-rules.index')
            ->with('success', 'Aturan pemesanan ulang berhasil diperbarui.');
    }

    public function destroy(ReorderRule $reorderRule): RedirectResponse
    {
        $this->reorderRuleService->delete($reorderRule);

        return redirect()
            ->route('inventory.reorder-rules.index')
            ->with('success', 'Aturan pemesanan ulang berhasil dihapus.');
    }
}
