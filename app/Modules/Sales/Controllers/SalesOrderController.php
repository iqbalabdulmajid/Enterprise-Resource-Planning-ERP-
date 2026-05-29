<?php

namespace App\Modules\Sales\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Master\Models\Customer;
use App\Modules\Master\Models\Product;
use App\Modules\Sales\Models\SalesOrder;
use App\Modules\Sales\Requests\StoreSalesOrderRequest;
use App\Modules\Sales\Requests\UpdateSalesOrderRequest;
use App\Modules\Sales\Services\SalesOrderService;
use App\Modules\Sales\Services\InvoiceService;
use App\Shared\Helpers\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SalesOrderController extends Controller
{
    public function __construct(
        private readonly SalesOrderService $salesOrderService,
        private readonly InvoiceService $invoiceService,
    ) {
    }

    public function index(): View
    {
        return view('sales.orders.index', [
            'orders' => $this->salesOrderService->list(),
        ]);
    }

    public function create(): View
    {
        return view('sales.orders.create', [
            'customers' => Customer::query()->where('status', 'active')->get(),
            'products' => Product::query()->where('status', 'active')->get(),
        ]);
    }

    public function store(StoreSalesOrderRequest $request): RedirectResponse
    {
        $order = $this->salesOrderService->create($request->validated());
        ActivityLogger::log('CREATE_SALES_ORDER', "Membuat Sales Order baru {$order->number}");

        return redirect()
            ->route('sales.orders.index')
            ->with('success', 'Sales Order berhasil ditambahkan.');
    }

    public function show(SalesOrder $order): View
    {
        $order->load(['customer', 'items.product']);
        return view('sales.orders.show', [
            'order' => $order,
        ]);
    }

    public function edit(SalesOrder $order): View
    {
        $order->load(['customer', 'items.product']);
        return view('sales.orders.edit', [
            'order' => $order,
            'customers' => Customer::query()->where('status', 'active')->get(),
            'products' => Product::query()->where('status', 'active')->get(),
        ]);
    }

    public function update(UpdateSalesOrderRequest $request, SalesOrder $order): RedirectResponse
    {
        $this->salesOrderService->update($order, $request->validated());
        ActivityLogger::log('UPDATE_SALES_ORDER', "Memperbarui Sales Order {$order->number}");

        return redirect()
            ->route('sales.orders.index')
            ->with('success', 'Sales Order berhasil diperbarui.');
    }

    public function destroy(SalesOrder $order): RedirectResponse
    {
        ActivityLogger::log('DELETE_SALES_ORDER', "Menghapus Sales Order {$order->number}");
        $this->salesOrderService->delete($order);

        return redirect()
            ->route('sales.orders.index')
            ->with('success', 'Sales Order berhasil dihapus.');
    }

    public function convert(SalesOrder $order): RedirectResponse
    {
        if ($order->status === 'completed') {
            return redirect()
                ->back()
                ->with('error', 'Sales Order ini sudah selesai ditagih.');
        }

        $invoice = $this->invoiceService->convertSalesOrder($order);
        ActivityLogger::log('CONVERT_SALES_ORDER', "Mengonversi Sales Order {$order->number} menjadi Invoice {$invoice->number}");

        return redirect()
            ->route('sales.invoices.show', $invoice)
            ->with('success', "Sales Order {$order->number} berhasil dikonversi menjadi Invoice {$invoice->number}.");
    }

    public function print(SalesOrder $order): View
    {
        $order->load(['customer', 'items.product']);
        return view('sales.orders.print', [
            'order' => $order,
        ]);
    }

    public function page(string $feature, string $page = 'index'): View
    {
        $view = "sales.{$feature}.{$page}";

        abort_unless(view()->exists($view), 404);

        return view($view);
    }
}
