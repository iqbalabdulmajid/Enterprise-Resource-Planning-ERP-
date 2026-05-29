<?php

namespace App\Modules\Inventory\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Master\Models\Warehouse;
use App\Modules\Master\Models\Product;
use App\Modules\Inventory\Models\Stock;
use App\Modules\Inventory\Models\StockLedger;
use Illuminate\View\View;

class StockController extends Controller
{
    public function index(): View
    {
        return view('inventory.stocks.index', [
            'stocks' => Stock::with(['warehouse', 'product'])->get(),
        ]);
    }

    public function ledger(Warehouse $warehouse, Product $product): View
    {
        $ledgers = StockLedger::query()
            ->where('warehouse_id', $warehouse->id)
            ->where('product_id', $product->id)
            ->orderByDesc('id')
            ->get();

        return view('inventory.stocks.ledger', [
            'warehouse' => $warehouse,
            'product' => $product,
            'ledgers' => $ledgers,
        ]);
    }
}
