<?php

namespace App\Modules\Master\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Master\Models\Unit;
use App\Modules\Master\Requests\StoreUnitRequest;
use App\Modules\Master\Requests\UpdateUnitRequest;
use App\Modules\Master\Services\UnitService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UnitController extends Controller
{
    public function __construct(
        private readonly UnitService $unitService,
    ) {
    }

    public function index(): View
    {
        return view('master.units.index', [
            'units' => $this->unitService->list(),
        ]);
    }

    public function create(): View
    {
        return view('master.units.create');
    }

    public function store(StoreUnitRequest $request): RedirectResponse
    {
        $this->unitService->create($request->validated());

        return redirect()
            ->route('master.units.index')
            ->with('success', 'Satuan berhasil ditambahkan.');
    }

    public function show(Unit $unit): View
    {
        return view('master.units.show', [
            'unit' => $unit,
        ]);
    }

    public function edit(Unit $unit): View
    {
        return view('master.units.edit', [
            'unit' => $unit,
        ]);
    }

    public function update(UpdateUnitRequest $request, Unit $unit): RedirectResponse
    {
        $this->unitService->update($unit, $request->validated());

        return redirect()
            ->route('master.units.index')
            ->with('success', 'Satuan berhasil diperbarui.');
    }

    public function destroy(Unit $unit): RedirectResponse
    {
        $this->unitService->delete($unit);

        return redirect()
            ->route('master.units.index')
            ->with('success', 'Satuan berhasil dihapus.');
    }
}
