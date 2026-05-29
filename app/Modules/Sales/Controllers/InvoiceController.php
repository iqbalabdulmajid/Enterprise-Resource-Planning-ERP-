<?php

namespace App\Modules\Sales\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Master\Models\Customer;
use App\Modules\Master\Models\Product;
use App\Modules\Sales\Models\Invoice;
use App\Modules\Sales\Requests\StoreInvoiceRequest;
use App\Modules\Sales\Requests\UpdateInvoiceRequest;
use App\Modules\Sales\Services\InvoiceService;
use App\Shared\Helpers\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    public function __construct(
        private readonly InvoiceService $invoiceService,
    ) {
    }

    public function index(): View
    {
        return view('sales.invoices.index', [
            'invoices' => $this->invoiceService->list(),
        ]);
    }

    public function create(): View
    {
        return view('sales.invoices.create', [
            'customers' => Customer::query()->where('status', 'active')->get(),
            'products' => Product::query()->where('status', 'active')->get(),
        ]);
    }

    public function store(StoreInvoiceRequest $request): RedirectResponse
    {
        $invoice = $this->invoiceService->create($request->validated());
        ActivityLogger::log('CREATE_INVOICE', "Membuat Invoice baru {$invoice->number}");

        return redirect()
            ->route('sales.invoices.index')
            ->with('success', 'Invoice berhasil ditambahkan.');
    }

    public function show(Invoice $invoice): View
    {
        $invoice->load(['customer', 'items.product']);
        return view('sales.invoices.show', [
            'invoice' => $invoice,
        ]);
    }

    public function edit(Invoice $invoice): View
    {
        $invoice->load(['customer', 'items.product']);
        return view('sales.invoices.edit', [
            'invoice' => $invoice,
            'customers' => Customer::query()->where('status', 'active')->get(),
            'products' => Product::query()->where('status', 'active')->get(),
        ]);
    }

    public function update(UpdateInvoiceRequest $request, Invoice $invoice): RedirectResponse
    {
        $this->invoiceService->update($invoice, $request->validated());
        ActivityLogger::log('UPDATE_INVOICE', "Memperbarui Invoice {$invoice->number}");

        return redirect()
            ->route('sales.invoices.index')
            ->with('success', 'Invoice berhasil diperbarui.');
    }

    public function destroy(Invoice $invoice): RedirectResponse
    {
        ActivityLogger::log('DELETE_INVOICE', "Menghapus Invoice {$invoice->number}");
        $this->invoiceService->delete($invoice);

        return redirect()
            ->route('sales.invoices.index')
            ->with('success', 'Invoice berhasil dihapus.');
    }

    public function print(Invoice $invoice): View
    {
        $invoice->load(['customer', 'items.product']);
        return view('sales.invoices.print', [
            'invoice' => $invoice,
        ]);
    }
}
