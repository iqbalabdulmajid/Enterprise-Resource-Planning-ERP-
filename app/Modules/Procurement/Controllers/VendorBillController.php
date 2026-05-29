<?php

namespace App\Modules\Procurement\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Master\Models\Product;
use App\Modules\Master\Models\Supplier;
use App\Modules\Procurement\Models\VendorBill;
use App\Modules\Procurement\Requests\StoreVendorBillRequest;
use App\Modules\Procurement\Requests\UpdateVendorBillRequest;
use App\Modules\Procurement\Services\VendorBillService;
use App\Shared\Helpers\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class VendorBillController extends Controller
{
    public function __construct(
        private readonly VendorBillService $vendorBillService,
    ) {
    }

    public function index(): View
    {
        return view('procurement.vendor-bills.index', [
            'bills' => $this->vendorBillService->list(),
        ]);
    }

    public function create(): View
    {
        return view('procurement.vendor-bills.create', [
            'suppliers' => Supplier::query()->where('status', 'active')->get(),
            'products' => Product::query()->where('status', 'active')->get(),
        ]);
    }

    public function store(StoreVendorBillRequest $request): RedirectResponse
    {
        $bill = $this->vendorBillService->create($request->validated());
        ActivityLogger::log('CREATE_VENDOR_BILL', "Membuat Vendor Bill baru {$bill->number}");

        return redirect()
            ->route('procurement.vendor-bills.index')
            ->with('success', 'Vendor Bill berhasil ditambahkan.');
    }

    public function show(VendorBill $bill): View
    {
        $bill->load(['items.product', 'purchaseOrder', 'supplier']);
        return view('procurement.vendor-bills.show', [
            'bill' => $bill,
        ]);
    }

    public function edit(VendorBill $bill): View
    {
        $bill->load(['items.product']);
        return view('procurement.vendor-bills.edit', [
            'bill' => $bill,
            'suppliers' => Supplier::query()->where('status', 'active')->get(),
            'products' => Product::query()->where('status', 'active')->get(),
        ]);
    }

    public function update(UpdateVendorBillRequest $request, VendorBill $bill): RedirectResponse
    {
        $this->vendorBillService->update($bill, $request->validated());
        ActivityLogger::log('UPDATE_VENDOR_BILL', "Memperbarui Vendor Bill {$bill->number}");

        return redirect()
            ->route('procurement.vendor-bills.index')
            ->with('success', 'Vendor Bill berhasil diperbarui.');
    }

    public function destroy(VendorBill $bill): RedirectResponse
    {
        ActivityLogger::log('DELETE_VENDOR_BILL', "Menghapus Vendor Bill {$bill->number}");
        $this->vendorBillService->delete($bill);

        return redirect()
            ->route('procurement.vendor-bills.index')
            ->with('success', 'Vendor Bill berhasil dihapus.');
    }

    public function print(VendorBill $bill): View
    {
        $bill->load(['items.product', 'purchaseOrder', 'supplier']);
        return view('procurement.vendor-bills.print', [
            'bill' => $bill,
        ]);
    }
}
