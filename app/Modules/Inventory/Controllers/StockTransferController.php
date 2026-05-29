<?php

namespace App\Modules\Inventory\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Master\Models\Warehouse;
use App\Modules\Master\Models\Product;
use App\Modules\Inventory\Models\StockTransfer;
use App\Modules\Inventory\Requests\StoreStockTransferRequest;
use App\Modules\Inventory\Requests\UpdateStockTransferRequest;
use App\Modules\Inventory\Services\StockTransferService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StockTransferController extends Controller
{
    public function __construct(
        private readonly StockTransferService $stockTransferService,
    ) {
    }

    public function index(): View
    {
        return view('inventory.transfers.index', [
            'transfers' => $this->stockTransferService->list(),
        ]);
    }

    public function create(): View
    {
        return view('inventory.transfers.create', [
            'warehouses' => Warehouse::query()->where('status', 'active')->get(),
            'products' => Product::query()->where('status', 'active')->get(),
        ]);
    }

    public function store(StoreStockTransferRequest $request): RedirectResponse
    {
        $this->stockTransferService->create($request->validated());

        return redirect()
            ->route('inventory.transfers.index')
            ->with('success', 'Transfer stok berhasil ditambahkan.');
    }

    public function show(StockTransfer $transfer): View
    {
        $transfer->load(['sourceWarehouse', 'destinationWarehouse', 'items.product']);
        return view('inventory.transfers.show', [
            'transfer' => $transfer,
        ]);
    }

    public function edit(StockTransfer $transfer): View
    {
        if ($transfer->status === 'completed') {
            return redirect()
                ->route('inventory.transfers.index')
                ->with('error', 'Transfer stok yang sudah selesai tidak dapat diubah.');
        }

        $transfer->load('items.product');
        return view('inventory.transfers.edit', [
            'transfer' => $transfer,
            'warehouses' => Warehouse::query()->where('status', 'active')->get(),
            'products' => Product::query()->where('status', 'active')->get(),
        ]);
    }

    public function update(UpdateStockTransferRequest $request, StockTransfer $transfer): RedirectResponse
    {
        if ($transfer->status === 'completed') {
            return redirect()
                ->route('inventory.transfers.index')
                ->with('error', 'Transfer stok yang sudah selesai tidak dapat diubah.');
        }

        $this->stockTransferService->update($transfer, $request->validated());

        return redirect()
            ->route('inventory.transfers.index')
            ->with('success', 'Transfer stok berhasil diperbarui.');
    }

    public function destroy(StockTransfer $transfer): RedirectResponse
    {
        if ($transfer->status === 'completed') {
            return redirect()
                ->route('inventory.transfers.index')
                ->with('error', 'Transfer stok yang sudah selesai tidak dapat dihapus.');
        }

        $this->stockTransferService->delete($transfer);

        return redirect()
            ->route('inventory.transfers.index')
            ->with('success', 'Transfer stok berhasil dihapus.');
    }

    public function complete(StockTransfer $transfer): RedirectResponse
    {
        if ($transfer->status === 'completed') {
            return redirect()
                ->back()
                ->with('error', 'Transfer stok ini sudah selesai.');
        }

        $this->stockTransferService->complete($transfer);

        return redirect()
            ->route('inventory.transfers.show', $transfer)
            ->with('success', 'Transfer stok berhasil diselesaikan dan stok telah diperbarui.');
    }
}
