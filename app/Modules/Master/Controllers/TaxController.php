<?php

namespace App\Modules\Master\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Master\Models\Tax;
use App\Modules\Master\Requests\StoreTaxRequest;
use App\Modules\Master\Requests\UpdateTaxRequest;
use App\Modules\Master\Services\TaxService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TaxController extends Controller
{
    public function __construct(
        private readonly TaxService $taxService,
    ) {
    }

    public function index(): View
    {
        return view('master.taxes.index', [
            'taxes' => $this->taxService->list(),
        ]);
    }

    public function create(): View
    {
        return view('master.taxes.create');
    }

    public function store(StoreTaxRequest $request): RedirectResponse
    {
        $this->taxService->create($request->validated());

        return redirect()
            ->route('master.taxes.index')
            ->with('success', 'Pajak berhasil ditambahkan.');
    }

    public function show(Tax $tax): View
    {
        return view('master.taxes.show', [
            'tax' => $tax,
        ]);
    }

    public function edit(Tax $tax): View
    {
        return view('master.taxes.edit', [
            'tax' => $tax,
        ]);
    }

    public function update(UpdateTaxRequest $request, Tax $tax): RedirectResponse
    {
        $this->taxService->update($tax, $request->validated());

        return redirect()
            ->route('master.taxes.index')
            ->with('success', 'Pajak berhasil diperbarui.');
    }

    public function destroy(Tax $tax): RedirectResponse
    {
        $this->taxService->delete($tax);

        return redirect()
            ->route('master.taxes.index')
            ->with('success', 'Pajak berhasil dihapus.');
    }
}
