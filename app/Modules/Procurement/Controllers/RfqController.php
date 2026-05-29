<?php

namespace App\Modules\Procurement\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Master\Models\Product;
use App\Modules\Master\Models\Supplier;
use App\Modules\Procurement\Models\Rfq;
use App\Modules\Procurement\Requests\StoreRfqRequest;
use App\Modules\Procurement\Requests\UpdateRfqRequest;
use App\Modules\Procurement\Services\RfqService;
use App\Shared\Helpers\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RfqController extends Controller
{
    public function __construct(
        private readonly RfqService $rfqService,
    ) {
    }

    public function index(): View
    {
        return view('procurement.rfqs.index', [
            'rfqs' => $this->rfqService->list(),
        ]);
    }

    public function create(): View
    {
        return view('procurement.rfqs.create', [
            'products' => Product::query()->where('status', 'active')->get(),
        ]);
    }

    public function store(StoreRfqRequest $request): RedirectResponse
    {
        $rfq = $this->rfqService->create($request->validated());
        ActivityLogger::log('CREATE_RFQ', "Membuat RFQ baru {$rfq->number}");

        return redirect()
            ->route('procurement.rfqs.index')
            ->with('success', 'RFQ berhasil ditambahkan.');
    }

    public function show(Rfq $rfq): View
    {
        $rfq->load(['items.product', 'purchaseRequest']);
        return view('procurement.rfqs.show', [
            'rfq' => $rfq,
            'suppliers' => Supplier::query()->where('status', 'active')->get(),
        ]);
    }

    public function edit(Rfq $rfq): View
    {
        $rfq->load(['items.product']);
        return view('procurement.rfqs.edit', [
            'rfq' => $rfq,
            'products' => Product::query()->where('status', 'active')->get(),
        ]);
    }

    public function update(UpdateRfqRequest $request, Rfq $rfq): RedirectResponse
    {
        $this->rfqService->update($rfq, $request->validated());
        ActivityLogger::log('UPDATE_RFQ', "Memperbarui RFQ {$rfq->number}");

        return redirect()
            ->route('procurement.rfqs.index')
            ->with('success', 'RFQ berhasil diperbarui.');
    }

    public function destroy(Rfq $rfq): RedirectResponse
    {
        ActivityLogger::log('DELETE_RFQ', "Menghapus RFQ {$rfq->number}");
        $this->rfqService->delete($rfq);

        return redirect()
            ->route('procurement.rfqs.index')
            ->with('success', 'RFQ berhasil dihapus.');
    }

    public function convertToPO(Request $request, Rfq $rfq): RedirectResponse
    {
        if ($rfq->status === 'completed') {
            return redirect()
                ->back()
                ->with('error', 'RFQ ini sudah selesai diproses.');
        }

        $validated = $request->validate([
            'supplier_id' => ['required', 'exists:master_suppliers,id'],
        ]);

        $po = $this->rfqService->convertToPO($rfq, $validated['supplier_id']);
        ActivityLogger::log('CONVERT_RFQ_TO_PO', "Mengonversi RFQ {$rfq->number} menjadi PO {$po->number}");

        return redirect()
            ->route('procurement.orders.show', $po)
            ->with('success', "RFQ {$rfq->number} berhasil dikonversi menjadi Purchase Order {$po->number}.");
    }

    public function print(Rfq $rfq): View
    {
        $rfq->load(['items.product']);
        return view('procurement.rfqs.print', [
            'rfq' => $rfq,
        ]);
    }
}
