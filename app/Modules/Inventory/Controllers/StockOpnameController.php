<?php

namespace App\Modules\Inventory\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Master\Models\Warehouse;
use App\Modules\Master\Models\Product;
use App\Modules\Inventory\Models\StockOpname;
use App\Modules\Inventory\Requests\StoreStockOpnameRequest;
use App\Modules\Inventory\Requests\UpdateStockOpnameRequest;
use App\Modules\Inventory\Services\StockOpnameService;
use App\Shared\Helpers\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StockOpnameController extends Controller
{
    public function __construct(
        private readonly StockOpnameService $stockOpnameService,
    ) {
    }

    public function index(): View
    {
        return view('inventory.opnames.index', [
            'opnames' => $this->stockOpnameService->list(),
        ]);
    }

    public function create(): View
    {
        return view('inventory.opnames.create', [
            'warehouses' => Warehouse::query()->where('status', 'active')->get(),
            'products' => Product::query()->where('status', 'active')->get(),
        ]);
    }

    public function store(StoreStockOpnameRequest $request): RedirectResponse
    {
        $opname = $this->stockOpnameService->create($request->validated());
        ActivityLogger::log('CREATE_STOCK_OPNAME', "Membuat stock opname baru {$opname->number}");

        return redirect()
            ->route('inventory.opnames.index')
            ->with('success', 'Stock opname berhasil ditambahkan.');
    }

    public function show(StockOpname $opname): View
    {
        $opname->load(['warehouse', 'items.product']);
        return view('inventory.opnames.show', [
            'opname' => $opname,
        ]);
    }

    public function edit(StockOpname $opname): View
    {
        if ($opname->status === 'completed') {
            return redirect()
                ->route('inventory.opnames.index')
                ->with('error', 'Stock opname yang sudah selesai tidak dapat diubah.');
        }

        $opname->load('items.product');
        return view('inventory.opnames.edit', [
            'opname' => $opname,
            'warehouses' => Warehouse::query()->where('status', 'active')->get(),
            'products' => Product::query()->where('status', 'active')->get(),
        ]);
    }

    public function update(UpdateStockOpnameRequest $request, StockOpname $opname): RedirectResponse
    {
        if ($opname->status === 'completed') {
            return redirect()
                ->route('inventory.opnames.index')
                ->with('error', 'Stock opname yang sudah selesai tidak dapat diubah.');
        }

        $this->stockOpnameService->update($opname, $request->validated());
        ActivityLogger::log('UPDATE_STOCK_OPNAME', "Memperbarui stock opname {$opname->number}");

        return redirect()
            ->route('inventory.opnames.index')
            ->with('success', 'Stock opname berhasil diperbarui.');
    }

    public function destroy(StockOpname $opname): RedirectResponse
    {
        if ($opname->status === 'completed') {
            return redirect()
                ->route('inventory.opnames.index')
                ->with('error', 'Stock opname yang sudah selesai tidak dapat dihapus.');
        }

        ActivityLogger::log('DELETE_STOCK_OPNAME', "Menghapus stock opname {$opname->number}");
        $this->stockOpnameService->delete($opname);

        return redirect()
            ->route('inventory.opnames.index')
            ->with('success', 'Stock opname berhasil dihapus.');
    }

    public function complete(StockOpname $opname): RedirectResponse
    {
        if ($opname->status === 'completed') {
            return redirect()
                ->back()
                ->with('error', 'Stock opname ini sudah selesai.');
        }

        $this->stockOpnameService->complete($opname);
        ActivityLogger::log('COMPLETE_STOCK_OPNAME', "Menyelesaikan stock opname {$opname->number}");

        return redirect()
            ->route('inventory.opnames.show', $opname)
            ->with('success', 'Stock opname berhasil diselesaikan dan stok telah diperbarui.');
    }
}
