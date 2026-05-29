<?php

namespace App\Modules\Procurement\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Master\Models\Product;
use App\Modules\Master\Models\Supplier;
use App\Modules\Procurement\Models\PurchaseRequest;
use App\Modules\Procurement\Requests\StorePurchaseRequestRequest;
use App\Modules\Procurement\Requests\UpdatePurchaseRequestRequest;
use App\Modules\Procurement\Services\PurchaseRequestService;
use App\Shared\Helpers\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PurchaseRequestController extends Controller
{
    public function __construct(
        private readonly PurchaseRequestService $purchaseRequestService,
    ) {
    }

    public function index(): View
    {
        return view('procurement.requests.index', [
            'requests' => $this->purchaseRequestService->list(),
        ]);
    }

    public function create(): View
    {
        return view('procurement.requests.create', [
            'products' => Product::query()->where('status', 'active')->get(),
        ]);
    }

    public function store(StorePurchaseRequestRequest $request): RedirectResponse
    {
        $purchaseRequest = $this->purchaseRequestService->create($request->validated());
        ActivityLogger::log('CREATE_PURCHASE_REQUEST', "Membuat Purchase Request baru {$purchaseRequest->number}");

        return redirect()
            ->route('procurement.requests.index')
            ->with('success', 'Purchase Request berhasil ditambahkan.');
    }

    public function show(PurchaseRequest $purchaseRequest): View
    {
        $purchaseRequest->load(['items.product']);
        return view('procurement.requests.show', [
            'request' => $purchaseRequest,
            'suppliers' => Supplier::query()->where('status', 'active')->get(),
        ]);
    }

    public function edit(PurchaseRequest $purchaseRequest): View
    {
        $purchaseRequest->load(['items.product']);
        return view('procurement.requests.edit', [
            'request' => $purchaseRequest,
            'products' => Product::query()->where('status', 'active')->get(),
        ]);
    }

    public function update(UpdatePurchaseRequestRequest $request, PurchaseRequest $purchaseRequest): RedirectResponse
    {
        $this->purchaseRequestService->update($purchaseRequest, $request->validated());
        ActivityLogger::log('UPDATE_PURCHASE_REQUEST', "Memperbarui Purchase Request {$purchaseRequest->number}");

        return redirect()
            ->route('procurement.requests.index')
            ->with('success', 'Purchase Request berhasil diperbarui.');
    }

    public function destroy(PurchaseRequest $purchaseRequest): RedirectResponse
    {
        ActivityLogger::log('DELETE_PURCHASE_REQUEST', "Menghapus Purchase Request {$purchaseRequest->number}");
        $this->purchaseRequestService->delete($purchaseRequest);

        return redirect()
            ->route('procurement.requests.index')
            ->with('success', 'Purchase Request berhasil dihapus.');
    }

    public function convertToRfq(PurchaseRequest $purchaseRequest): RedirectResponse
    {
        if ($purchaseRequest->status === 'approved') {
            return redirect()
                ->back()
                ->with('error', 'Purchase Request ini sudah disetujui/dikonversi.');
        }

        $rfq = $this->purchaseRequestService->convertToRfq($purchaseRequest);
        ActivityLogger::log('CONVERT_PR_TO_RFQ', "Mengonversi PR {$purchaseRequest->number} menjadi RFQ {$rfq->number}");

        return redirect()
            ->route('procurement.rfqs.show', $rfq)
            ->with('success', "PR {$purchaseRequest->number} berhasil dikonversi menjadi RFQ {$rfq->number}.");
    }

    public function convertToPO(Request $request, PurchaseRequest $purchaseRequest): RedirectResponse
    {
        if ($purchaseRequest->status === 'approved') {
            return redirect()
                ->back()
                ->with('error', 'Purchase Request ini sudah disetujui/dikonversi.');
        }

        $validated = $request->validate([
            'supplier_id' => ['required', 'exists:master_suppliers,id'],
        ]);

        $po = $this->purchaseRequestService->convertToPO($purchaseRequest, $validated['supplier_id']);
        ActivityLogger::log('CONVERT_PR_TO_PO', "Mengonversi PR {$purchaseRequest->number} menjadi PO {$po->number}");

        return redirect()
            ->route('procurement.orders.show', $po)
            ->with('success', "PR {$purchaseRequest->number} berhasil dikonversi menjadi Purchase Order {$po->number}.");
    }

    public function print(PurchaseRequest $purchaseRequest): View
    {
        $purchaseRequest->load(['items.product']);
        return view('procurement.requests.print', [
            'request' => $purchaseRequest,
        ]);
    }
}
