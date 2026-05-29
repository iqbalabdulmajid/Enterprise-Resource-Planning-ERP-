<?php

namespace App\Modules\Master\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Master\Models\Warehouse;
use App\Modules\Master\Requests\StoreWarehouseRequest;
use App\Modules\Master\Requests\UpdateWarehouseRequest;
use App\Modules\Master\Services\WarehouseService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WarehouseController extends Controller
{
    public function __construct(
        private readonly WarehouseService $warehouseService,
    ) {
    }

    public function index(): View
    {
        return view('master.warehouses.index', [
            'warehouses' => $this->warehouseService->list(),
        ]);
    }

    public function create(): View
    {
        return view('master.warehouses.create');
    }

    public function store(StoreWarehouseRequest $request): RedirectResponse
    {
        $this->warehouseService->create($request->validated());

        return redirect()
            ->route('master.warehouses.index')
            ->with('success', 'Gudang berhasil ditambahkan.');
    }

    public function show(Warehouse $warehouse): View
    {
        return view('master.warehouses.show', [
            'warehouse' => $warehouse,
        ]);
    }

    public function edit(Warehouse $warehouse): View
    {
        return view('master.warehouses.edit', [
            'warehouse' => $warehouse,
        ]);
    }

    public function update(UpdateWarehouseRequest $request, Warehouse $warehouse): RedirectResponse
    {
        $this->warehouseService->update($warehouse, $request->validated());

        return redirect()
            ->route('master.warehouses.index')
            ->with('success', 'Gudang berhasil diperbarui.');
    }

    public function destroy(Warehouse $warehouse): RedirectResponse
    {
        $this->warehouseService->delete($warehouse);

        return redirect()
            ->route('master.warehouses.index')
            ->with('success', 'Gudang berhasil dihapus.');
    }
}
