<?php

namespace App\Modules\Sales\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Master\Models\Customer;
use App\Modules\Master\Models\Product;
use App\Modules\Sales\Models\Quotation;
use App\Modules\Sales\Requests\StoreQuotationRequest;
use App\Modules\Sales\Requests\UpdateQuotationRequest;
use App\Modules\Sales\Services\QuotationService;
use App\Modules\Sales\Services\SalesOrderService;
use App\Shared\Helpers\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class QuotationController extends Controller
{
    public function __construct(
        private readonly QuotationService $quotationService,
        private readonly SalesOrderService $salesOrderService,
    ) {
    }

    public function index(): View
    {
        return view('sales.quotations.index', [
            'quotations' => $this->quotationService->list(),
        ]);
    }

    public function create(): View
    {
        return view('sales.quotations.create', [
            'customers' => Customer::query()->where('status', 'active')->get(),
            'products' => Product::query()->where('status', 'active')->get(),
        ]);
    }

    public function store(StoreQuotationRequest $request): RedirectResponse
    {
        $quotation = $this->quotationService->create($request->validated());
        ActivityLogger::log('CREATE_QUOTATION', "Membuat penawaran harga baru {$quotation->number}");

        return redirect()
            ->route('sales.quotations.index')
            ->with('success', 'Penawaran harga berhasil ditambahkan.');
    }

    public function show(Quotation $quotation): View
    {
        $quotation->load(['customer', 'items.product']);
        return view('sales.quotations.show', [
            'quotation' => $quotation,
        ]);
    }

    public function edit(Quotation $quotation): View
    {
        $quotation->load(['customer', 'items.product']);
        return view('sales.quotations.edit', [
            'quotation' => $quotation,
            'customers' => Customer::query()->where('status', 'active')->get(),
            'products' => Product::query()->where('status', 'active')->get(),
        ]);
    }

    public function update(UpdateQuotationRequest $request, Quotation $quotation): RedirectResponse
    {
        $this->quotationService->update($quotation, $request->validated());
        ActivityLogger::log('UPDATE_QUOTATION', "Memperbarui penawaran harga {$quotation->number}");

        return redirect()
            ->route('sales.quotations.index')
            ->with('success', 'Penawaran harga berhasil diperbarui.');
    }

    public function destroy(Quotation $quotation): RedirectResponse
    {
        ActivityLogger::log('DELETE_QUOTATION', "Menghapus penawaran harga {$quotation->number}");
        $this->quotationService->delete($quotation);

        return redirect()
            ->route('sales.quotations.index')
            ->with('success', 'Penawaran harga berhasil dihapus.');
    }

    public function convert(Quotation $quotation): RedirectResponse
    {
        if ($quotation->status === 'accepted') {
            return redirect()
                ->back()
                ->with('error', 'Penawaran ini sudah pernah dikonversi sebelumnya.');
        }

        $salesOrder = $this->salesOrderService->convertQuotation($quotation);
        ActivityLogger::log('CONVERT_QUOTATION', "Mengonversi penawaran {$quotation->number} menjadi Sales Order {$salesOrder->number}");

        return redirect()
            ->route('sales.orders.show', $salesOrder)
            ->with('success', "Penawaran {$quotation->number} berhasil dikonversi menjadi Sales Order {$salesOrder->number}.");
    }

    public function print(Quotation $quotation): View
    {
        $quotation->load(['customer', 'items.product']);
        return view('sales.quotations.print', [
            'quotation' => $quotation,
        ]);
    }
}
