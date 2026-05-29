<?php

namespace App\Modules\Sales\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Inventory\Services\StockService;
use App\Modules\Master\Models\Customer;
use App\Modules\Master\Models\Product;
use App\Modules\Master\Models\Warehouse;
use App\Modules\Sales\Models\Invoice;
use App\Modules\Sales\Models\SalesReturn;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SalesReturnController extends Controller
{
    public function __construct(
        private readonly StockService $stockService,
    ) {
    }

    public function index(): View
    {
        $returns = SalesReturn::query()
            ->with(['customer', 'warehouse'])
            ->orderBy('date', 'desc')
            ->get();

        return view('sales.returns.index', compact('returns'));
    }

    public function create(): View
    {
        $invoices   = Invoice::query()->with('customer')->whereIn('status', ['paid', 'partial'])->orderBy('date', 'desc')->get();
        $customers  = Customer::where('status', 'active')->orderBy('name')->get();
        $products   = Product::where('status', 'active')->orderBy('name')->get();
        $warehouses = Warehouse::where('status', 'active')->orderBy('name')->get();

        return view('sales.returns.create', compact('invoices', 'customers', 'products', 'warehouses'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'customer_id'  => ['required', 'integer', 'exists:master_customers,id'],
            'warehouse_id' => ['required', 'integer', 'exists:master_warehouses,id'],
            'date'         => ['required', 'date'],
            'reason'       => ['nullable', 'string'],
            'items'        => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:master_products,id'],
            'items.*.qty'        => ['required', 'numeric', 'min:0.01'],
        ]);

        DB::transaction(function () use ($request) {
            $today = now()->format('Ymd');
            $count = SalesReturn::whereDate('created_at', now()->toDateString())->count();
            $number = 'RTN-SALES-' . $today . '-' . str_pad($count + 1, 4, '0', STR_PAD_LEFT);

            $return = SalesReturn::create([
                'number'          => $number,
                'sales_invoice_id' => $request->input('sales_invoice_id'),
                'customer_id'     => $request->input('customer_id'),
                'warehouse_id'    => $request->input('warehouse_id'),
                'date'            => $request->input('date'),
                'status'          => 'draft',
                'reason'          => $request->input('reason'),
            ]);

            foreach ($request->input('items') as $item) {
                $return->items()->create([
                    'product_id' => $item['product_id'],
                    'qty'        => $item['qty'],
                ]);
            }
        });

        return redirect()->route('sales.returns.index')
            ->with('success', 'Retur Penjualan berhasil dibuat.');
    }

    public function show(SalesReturn $return): View
    {
        $return->load(['customer', 'warehouse', 'invoice', 'items.product']);

        return view('sales.returns.show', compact('return'));
    }

    public function destroy(SalesReturn $return): RedirectResponse
    {
        if ($return->status === 'completed') {
            return redirect()->route('sales.returns.index')
                ->with('error', 'Retur yang sudah selesai tidak dapat dihapus.');
        }

        $return->delete();

        return redirect()->route('sales.returns.index')
            ->with('success', 'Retur Penjualan berhasil dihapus.');
    }

    /**
     * Confirm return — add stock back to warehouse.
     */
    public function complete(SalesReturn $return): RedirectResponse
    {
        if ($return->status === 'completed') {
            return redirect()->route('sales.returns.show', $return)
                ->with('error', 'Retur ini sudah diselesaikan.');
        }

        DB::transaction(function () use ($return) {
            $return->load('items');

            foreach ($return->items as $item) {
                // Goods returned IN → add stock back
                $this->stockService->adjustStock(
                    $return->warehouse_id,
                    $item->product_id,
                    (float) $item->qty,
                    'Sales Return',
                    $return->id,
                    "Barang masuk via Retur Penjualan {$return->number}"
                );
            }

            $return->update(['status' => 'completed']);
        });

        return redirect()->route('sales.returns.show', $return)
            ->with('success', 'Retur Penjualan telah diselesaikan dan stok telah dikembalikan.');
    }
}
