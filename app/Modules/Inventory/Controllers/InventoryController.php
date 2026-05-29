<?php

namespace App\Modules\Inventory\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Inventory\Models\Stock;
use App\Modules\Inventory\Models\StockTransfer;
use App\Modules\Inventory\Models\StockAdjustment;
use App\Modules\Inventory\Models\StockOpname;
use App\Modules\Inventory\Models\ReorderRule;
use App\Modules\Inventory\Services\ReorderRuleService;
use Illuminate\View\View;

use Illuminate\Support\Facades\Route;

class InventoryController extends Controller
{
    public function __construct(
        private readonly ReorderRuleService $reorderRuleService,
    ) {
    }

    public function index(): View
    {
        $rules = $this->reorderRuleService->list();
        $understockedCount = 0;
        $understockedRules = [];

        foreach ($rules as $rule) {
            $status = $this->reorderRuleService->getStockStatus($rule);
            if ($status['is_understocked']) {
                $rule->status_info = $status;
                $understockedRules[] = $rule;
                $understockedCount++;
            }
        }

        // Get latest transactions
        $latestTransfers = StockTransfer::query()->with(['sourceWarehouse', 'destinationWarehouse'])->latest()->limit(3)->get();
        $latestAdjustments = StockAdjustment::query()->with('warehouse')->latest()->limit(3)->get();
        $latestOpnames = StockOpname::query()->with('warehouse')->latest()->limit(3)->get();

        return view('inventory.index', [
            'stockCount' => Stock::count(),
            'transferCount' => StockTransfer::count(),
            'adjustmentCount' => StockAdjustment::count(),
            'opnameCount' => StockOpname::count(),
            'reorderRulesCount' => ReorderRule::count(),
            'understockedCount' => $understockedCount,
            'understockedRules' => array_slice($understockedRules, 0, 5),
            'latestTransfers' => $latestTransfers,
            'latestAdjustments' => $latestAdjustments,
            'latestOpnames' => $latestOpnames,
        ]);
    }

    public function page(string $feature, string $page = 'index'): mixed
    {
        $realResources = ['stocks', 'transfers', 'adjustments', 'opnames', 'reorder-rules'];

        if (in_array($feature, $realResources, true)) {
            $routeName = "inventory.{$feature}.{$page}";
            if (Route::has($routeName)) {
                return redirect()->route($routeName);
            }
            return redirect()->route("inventory.{$feature}.index");
        }

        $view = "inventory.{$feature}.{$page}";

        abort_unless(view()->exists($view), 404);

        return view($view);
    }
}
