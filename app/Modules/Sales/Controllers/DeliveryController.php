<?php

namespace App\Modules\Sales\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Inventory\Services\StockService;
use App\Modules\Master\Models\Customer;
use App\Modules\Master\Models\Product;
use App\Modules\Master\Models\Warehouse;
use App\Modules\Sales\Models\Delivery;
use App\Modules\Sales\Models\SalesOrder;
use App\Shared\Helpers\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DeliveryController extends Controller
{
    public function __construct(
        private readonly StockService $stockService,
    ) {
    }

    public function index(): View
    {
        $deliveries = Delivery::query()
            ->with(['customer', 'warehouse'])
            ->orderBy('date', 'desc')
            ->get();

        return view('sales.deliveries.index', compact('deliveries'));
    }

    public function create(Request $request): View
    {
        $orders = SalesOrder::query()
            ->with('customer')
            ->whereIn('status', ['confirmed', 'in_progress'])
            ->orderBy('date', 'desc')
            ->get();

        $customers = Customer::where('status', 'active')->orderBy('name')->get();
        $products  = Product::where('status', 'active')->orderBy('name')->get();
        $warehouses = Warehouse::where('status', 'active')->orderBy('name')->get();

        return view('sales.deliveries.create', compact('orders', 'customers', 'products', 'warehouses'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'customer_id'  => ['required', 'integer', 'exists:master_customers,id'],
            'warehouse_id' => ['required', 'integer', 'exists:master_warehouses,id'],
            'date'         => ['required', 'date'],
            'notes'        => ['nullable', 'string'],
            'items'        => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:master_products,id'],
            'items.*.qty'        => ['required', 'numeric', 'min:0.01'],
        ]);

        $delivery = DB::transaction(function () use ($request) {
            $today = now()->format('Ymd');
            $count = Delivery::query()->whereDate('created_at', now()->toDateString())->count();
            $number = 'DO-' . $today . '-' . str_pad($count + 1, 4, '0', STR_PAD_LEFT);

            $delivery = Delivery::create([
                'number'         => $number,
                'sales_order_id' => $request->input('sales_order_id'),
                'customer_id'    => $request->input('customer_id'),
                'warehouse_id'   => $request->input('warehouse_id'),
                'date'           => $request->input('date'),
                'status'         => 'draft',
                'notes'          => $request->input('notes'),
            ]);

            foreach ($request->input('items') as $item) {
                $delivery->items()->create([
                    'product_id' => $item['product_id'],
                    'qty'        => $item['qty'],
                ]);
            }

            return $delivery;
        });

        ActivityLogger::log('CREATE_DELIVERY', "Membuat Surat Jalan baru {$delivery->number}");

        return redirect()->route('sales.deliveries.index')
            ->with('success', 'Surat Jalan berhasil dibuat.');
    }

    public function show(Delivery $delivery): View
    {
        $delivery->load(['customer', 'warehouse', 'salesOrder', 'items.product']);

        return view('sales.deliveries.show', compact('delivery'));
    }

    public function destroy(Delivery $delivery): RedirectResponse
    {
        if ($delivery->status === 'completed') {
            return redirect()->route('sales.deliveries.index')
                ->with('error', 'Surat Jalan yang sudah selesai tidak dapat dihapus.');
        }

        ActivityLogger::log('DELETE_DELIVERY', "Menghapus Surat Jalan {$delivery->number}");
        $delivery->delete();

        return redirect()->route('sales.deliveries.index')
            ->with('success', 'Surat Jalan berhasil dihapus.');
    }

    /**
     * Mark delivery as completed — deduct stock from warehouse.
     */
    public function complete(Delivery $delivery): RedirectResponse
    {
        if ($delivery->status !== 'draft' && $delivery->status !== 'shipped') {
            return redirect()->route('sales.deliveries.show', $delivery)
                ->with('error', 'Surat Jalan ini sudah diselesaikan atau dibatalkan.');
        }

        DB::transaction(function () use ($delivery) {
            $delivery->load('items');

            foreach ($delivery->items as $item) {
                $this->stockService->adjustStock(
                    $delivery->warehouse_id,
                    $item->product_id,
                    -((float) $item->qty),
                    'Sales Delivery',
                    $delivery->id,
                    "Barang keluar via Surat Jalan {$delivery->number}"
                );
            }

            $delivery->update(['status' => 'completed']);
        });

        ActivityLogger::log('COMPLETE_DELIVERY', "Menyelesaikan pengiriman Surat Jalan {$delivery->number}");

        return redirect()->route('sales.deliveries.show', $delivery)
            ->with('success', 'Surat Jalan telah diselesaikan dan stok telah dikurangi.');
    }

    public function print(Delivery $delivery): View
    {
        $delivery->load(['customer', 'warehouse', 'salesOrder', 'items.product']);
        return view('sales.deliveries.print', compact('delivery'));
    }
}
