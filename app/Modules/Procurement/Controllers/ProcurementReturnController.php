<?php

namespace App\Modules\Procurement\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Inventory\Services\StockService;
use App\Modules\Master\Models\Product;
use App\Modules\Master\Models\Supplier;
use App\Modules\Master\Models\Warehouse;
use App\Modules\Procurement\Models\ProcurementReturn;
use App\Modules\Procurement\Models\PurchaseOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProcurementReturnController extends Controller
{
    public function __construct(
        private readonly StockService $stockService,
    ) {
    }

    public function index(): View
    {
        $returns = ProcurementReturn::query()
            ->with(['supplier', 'warehouse'])
            ->orderBy('date', 'desc')
            ->get();

        return view('procurement.returns.index', compact('returns'));
    }

    public function create(): View
    {
        $orders     = PurchaseOrder::query()->with('supplier')->whereIn('status', ['confirmed', 'completed'])->orderBy('date', 'desc')->get();
        $suppliers  = Supplier::where('status', 'active')->orderBy('name')->get();
        $products   = Product::where('status', 'active')->orderBy('name')->get();
        $warehouses = Warehouse::where('status', 'active')->orderBy('name')->get();

        return view('procurement.returns.create', compact('orders', 'suppliers', 'products', 'warehouses'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'supplier_id'  => ['required', 'integer', 'exists:master_suppliers,id'],
            'warehouse_id' => ['required', 'integer', 'exists:master_warehouses,id'],
            'date'         => ['required', 'date'],
            'reason'       => ['nullable', 'string'],
            'items'        => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:master_products,id'],
            'items.*.qty'        => ['required', 'numeric', 'min:0.01'],
        ]);

        DB::transaction(function () use ($request) {
            $today = now()->format('Ymd');
            $count = ProcurementReturn::whereDate('created_at', now()->toDateString())->count();
            $number = 'RTN-PRC-' . $today . '-' . str_pad($count + 1, 4, '0', STR_PAD_LEFT);

            $return = ProcurementReturn::create([
                'number'           => $number,
                'purchase_order_id' => $request->input('purchase_order_id'),
                'supplier_id'      => $request->input('supplier_id'),
                'warehouse_id'     => $request->input('warehouse_id'),
                'date'             => $request->input('date'),
                'status'           => 'draft',
                'reason'           => $request->input('reason'),
            ]);

            foreach ($request->input('items') as $item) {
                $return->items()->create([
                    'product_id' => $item['product_id'],
                    'qty'        => $item['qty'],
                ]);
            }
        });

        return redirect()->route('procurement.returns.index')
            ->with('success', 'Retur Pembelian berhasil dibuat.');
    }

    public function show(ProcurementReturn $return): View
    {
        $return->load(['supplier', 'warehouse', 'purchaseOrder', 'items.product']);

        return view('procurement.returns.show', compact('return'));
    }

    public function destroy(ProcurementReturn $return): RedirectResponse
    {
        if ($return->status === 'completed') {
            return redirect()->route('procurement.returns.index')
                ->with('error', 'Retur yang sudah selesai tidak dapat dihapus.');
        }

        $return->delete();

        return redirect()->route('procurement.returns.index')
            ->with('success', 'Retur Pembelian berhasil dihapus.');
    }

    /**
     * Complete return — deduct stock from warehouse (goods leaving to vendor).
     */
    public function complete(ProcurementReturn $return): RedirectResponse
    {
        if ($return->status === 'completed') {
            return redirect()->route('procurement.returns.show', $return)
                ->with('error', 'Retur ini sudah diselesaikan.');
        }

        DB::transaction(function () use ($return) {
            $return->load('items');

            foreach ($return->items as $item) {
                // Goods sent BACK to vendor → reduce stock
                $this->stockService->adjustStock(
                    $return->warehouse_id,
                    $item->product_id,
                    -((float) $item->qty),
                    'Procurement Return',
                    $return->id,
                    "Barang keluar via Retur Pembelian {$return->number}"
                );
            }

            $return->update(['status' => 'completed']);
        });

        return redirect()->route('procurement.returns.show', $return)
            ->with('success', 'Retur Pembelian telah diselesaikan dan stok telah dikurangi.');
    }
}
