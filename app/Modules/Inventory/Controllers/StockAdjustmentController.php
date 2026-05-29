<?php

namespace App\Modules\Inventory\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Master\Models\Warehouse;
use App\Modules\Master\Models\Product;
use App\Modules\Inventory\Models\StockAdjustment;
use App\Modules\Inventory\Requests\StoreStockAdjustmentRequest;
use App\Modules\Inventory\Requests\UpdateStockAdjustmentRequest;
use App\Modules\Inventory\Services\StockAdjustmentService;
use App\Shared\Helpers\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StockAdjustmentController extends Controller
{
    public function __construct(
        private readonly StockAdjustmentService $stockAdjustmentService,
    ) {
    }

    public function index(): View
    {
        return view('inventory.adjustments.index', [
            'adjustments' => $this->stockAdjustmentService->list(),
        ]);
    }

    public function create(): View
    {
        return view('inventory.adjustments.create', [
            'warehouses' => Warehouse::query()->where('status', 'active')->get(),
            'products' => Product::query()->where('status', 'active')->get(),
        ]);
    }

    public function store(StoreStockAdjustmentRequest $request): RedirectResponse
    {
        $adjustment = $this->stockAdjustmentService->create($request->validated());
        ActivityLogger::log('CREATE_STOCK_ADJUSTMENT', "Membuat penyesuaian stok baru {$adjustment->number}");

        return redirect()
            ->route('inventory.adjustments.index')
            ->with('success', 'Penyesuaian stok berhasil ditambahkan.');
    }

    public function show(StockAdjustment $adjustment): View
    {
        $adjustment->load(['warehouse', 'items.product']);
        return view('inventory.adjustments.show', [
            'adjustment' => $adjustment,
        ]);
    }

    public function edit(StockAdjustment $adjustment): View
    {
        if ($adjustment->status === 'completed') {
            return redirect()
                ->route('inventory.adjustments.index')
                ->with('error', 'Penyesuaian stok yang sudah selesai tidak dapat diubah.');
        }

        $adjustment->load('items.product');
        return view('inventory.adjustments.edit', [
            'adjustment' => $adjustment,
            'warehouses' => Warehouse::query()->where('status', 'active')->get(),
            'products' => Product::query()->where('status', 'active')->get(),
        ]);
    }

    public function update(UpdateStockAdjustmentRequest $request, StockAdjustment $adjustment): RedirectResponse
    {
        if ($adjustment->status === 'completed') {
            return redirect()
                ->route('inventory.adjustments.index')
                ->with('error', 'Penyesuaian stok yang sudah selesai tidak dapat diubah.');
        }

        $this->stockAdjustmentService->update($adjustment, $request->validated());
        ActivityLogger::log('UPDATE_STOCK_ADJUSTMENT', "Memperbarui penyesuaian stok {$adjustment->number}");

        return redirect()
            ->route('inventory.adjustments.index')
            ->with('success', 'Penyesuaian stok berhasil diperbarui.');
    }

    public function destroy(StockAdjustment $adjustment): RedirectResponse
    {
        if ($adjustment->status === 'completed') {
            return redirect()
                ->route('inventory.adjustments.index')
                ->with('error', 'Penyesuaian stok yang sudah selesai tidak dapat dihapus.');
        }

        ActivityLogger::log('DELETE_STOCK_ADJUSTMENT', "Menghapus penyesuaian stok {$adjustment->number}");
        $this->stockAdjustmentService->delete($adjustment);

        return redirect()
            ->route('inventory.adjustments.index')
            ->with('success', 'Penyesuaian stok berhasil dihapus.');
    }

    public function complete(StockAdjustment $adjustment): RedirectResponse
    {
        if ($adjustment->status === 'completed') {
            return redirect()
                ->back()
                ->with('error', 'Penyesuaian stok ini sudah selesai.');
        }

        $this->stockAdjustmentService->complete($adjustment);
        ActivityLogger::log('COMPLETE_STOCK_ADJUSTMENT', "Menyelesaikan penyesuaian stok {$adjustment->number}");

        return redirect()
            ->route('inventory.adjustments.show', $adjustment)
            ->with('success', 'Penyesuaian stok berhasil diselesaikan dan stok telah diperbarui.');
    }
}
