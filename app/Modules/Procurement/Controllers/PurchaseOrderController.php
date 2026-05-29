<?php

namespace App\Modules\Procurement\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Master\Models\Product;
use App\Modules\Master\Models\Supplier;
use App\Modules\Procurement\Models\PurchaseOrder;
use App\Modules\Procurement\Requests\StorePurchaseOrderRequest;
use App\Modules\Procurement\Requests\UpdatePurchaseOrderRequest;
use App\Modules\Procurement\Services\PurchaseOrderService;
use App\Shared\Helpers\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PurchaseOrderController extends Controller
{
    public function __construct(
        private readonly PurchaseOrderService $purchaseOrderService,
    ) {
    }

    public function index(): View
    {
        return view('procurement.orders.index', [
            'orders' => $this->purchaseOrderService->list(),
        ]);
    }

    public function create(): View
    {
        return view('procurement.orders.create', [
            'suppliers' => Supplier::query()->where('status', 'active')->get(),
            'products' => Product::query()->where('status', 'active')->get(),
        ]);
    }

    public function store(StorePurchaseOrderRequest $request): RedirectResponse
    {
        $order = $this->purchaseOrderService->create($request->validated());
        ActivityLogger::log('CREATE_PURCHASE_ORDER', "Membuat Purchase Order baru {$order->number}");

        return redirect()
            ->route('procurement.orders.index')
            ->with('success', 'Purchase Order berhasil ditambahkan.');
    }

    public function show(PurchaseOrder $order): View
    {
        $order->load(['supplier', 'items.product', 'purchaseRequest', 'rfq']);
        return view('procurement.orders.show', [
            'order' => $order,
        ]);
    }

    public function edit(PurchaseOrder $order): View
    {
        $order->load(['items.product']);
        return view('procurement.orders.edit', [
            'order' => $order,
            'suppliers' => Supplier::query()->where('status', 'active')->get(),
            'products' => Product::query()->where('status', 'active')->get(),
        ]);
    }

    public function update(UpdatePurchaseOrderRequest $request, PurchaseOrder $order): RedirectResponse
    {
        $this->purchaseOrderService->update($order, $request->validated());
        ActivityLogger::log('UPDATE_PURCHASE_ORDER', "Memperbarui Purchase Order {$order->number}");

        return redirect()
            ->route('procurement.orders.index')
            ->with('success', 'Purchase Order berhasil diperbarui.');
    }

    public function destroy(PurchaseOrder $order): RedirectResponse
    {
        ActivityLogger::log('DELETE_PURCHASE_ORDER', "Menghapus Purchase Order {$order->number}");
        $this->purchaseOrderService->delete($order);

        return redirect()
            ->route('procurement.orders.index')
            ->with('success', 'Purchase Order berhasil dihapus.');
    }

    public function convertToReceipt(PurchaseOrder $order): RedirectResponse
    {
        if ($order->status === 'completed') {
            return redirect()
                ->back()
                ->with('error', 'Purchase Order ini sudah selesai diproses.');
        }

        $receipt = $this->purchaseOrderService->convertToReceipt($order);
        ActivityLogger::log('CONVERT_PO_TO_RECEIPT', "Mengonversi PO {$order->number} menjadi Goods Receipt {$receipt->number}");

        return redirect()
            ->route('procurement.receipts.show', $receipt)
            ->with('success', "PO {$order->number} berhasil dikonversi menjadi Goods Receipt {$receipt->number}.");
    }

    public function convertToBill(PurchaseOrder $order): RedirectResponse
    {
        if ($order->status === 'completed') {
            return redirect()
                ->back()
                ->with('error', 'Purchase Order ini sudah selesai diproses.');
        }

        $bill = $this->purchaseOrderService->convertToVendorBill($order);
        ActivityLogger::log('CONVERT_PO_TO_BILL', "Mengonversi PO {$order->number} menjadi Vendor Bill {$bill->number}");

        return redirect()
            ->route('procurement.vendor-bills.show', $bill)
            ->with('success', "PO {$order->number} berhasil dikonversi menjadi Vendor Bill {$bill->number}.");
    }

    public function print(PurchaseOrder $order): View
    {
        $order->load(['supplier', 'items.product', 'purchaseRequest', 'rfq']);
        return view('procurement.orders.print', [
            'order' => $order,
        ]);
    }
}
