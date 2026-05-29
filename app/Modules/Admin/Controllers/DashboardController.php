<?php

namespace App\Modules\Admin\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // 1. KPIs
        $totalUsers = \App\Models\User::count();
        $activeProducts = \App\Modules\Master\Models\Product::where('status', 'active')->count();
        $pendingPOs = \App\Modules\Procurement\Models\PurchaseOrder::where('status', 'pending')->count();
        
        $thisMonth = now()->startOfMonth()->toDateString();
        $revenueThisMonth = \App\Modules\Sales\Models\Invoice::whereDate('date', '>=', $thisMonth)
            ->whereIn('status', ['paid', 'partial'])
            ->sum('total_amount');

        // 2. Priorities
        $pendingPRsCount = \App\Modules\Procurement\Models\PurchaseRequest::where('status', 'pending')->count();
        $unpaidInvoicesCount = \App\Modules\Sales\Models\Invoice::whereIn('status', ['unpaid', 'partial'])->count();
        $readyDeliveriesCount = \App\Modules\Sales\Models\SalesOrder::where('status', 'approved')->count();

        // Calculate low stock items count using ReorderRuleService
        $reorderRuleService = app(\App\Modules\Inventory\Services\ReorderRuleService::class);
        $rules = $reorderRuleService->list();
        $lowStockCount = 0;
        foreach ($rules as $rule) {
            $status = $reorderRuleService->getStockStatus($rule);
            if ($status['is_understocked']) {
                $lowStockCount++;
            }
        }

        // 3. Monthly Activity Trends (Last 6 Months)
        $months = collect();
        $salesData = collect();
        $inventoryData = collect();
        $procurementData = collect();
        $financeData = collect();

        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $label = $month->format('M Y');
            $start = $month->copy()->startOfMonth()->toDateString();
            $end = $month->copy()->endOfMonth()->toDateString();

            // Sales (Sales Orders count)
            $salesCount = \App\Modules\Sales\Models\SalesOrder::whereBetween('date', [$start, $end])->count();

            // Inventory (Transfers + Adjustments + Opnames counts)
            $transfers = \App\Modules\Inventory\Models\StockTransfer::whereBetween('date', [$start, $end])->count();
            $adjustments = \App\Modules\Inventory\Models\StockAdjustment::whereBetween('date', [$start, $end])->count();
            $opnames = \App\Modules\Inventory\Models\StockOpname::whereBetween('date', [$start, $end])->count();
            $inventoryCount = $transfers + $adjustments + $opnames;

            // Procurement (PO count)
            $poCount = \App\Modules\Procurement\Models\PurchaseOrder::whereBetween('date', [$start, $end])->count();

            // Finance (Journals count)
            $journalsCount = \App\Modules\Finance\Models\Journal::whereBetween('date', [$start, $end])->count();

            $months->push($label);
            $salesData->push($salesCount);
            $inventoryData->push($inventoryCount);
            $procurementData->push($poCount);
            $financeData->push($journalsCount);
        }

        return view('admin.dashboard', compact(
            'totalUsers',
            'activeProducts',
            'pendingPOs',
            'revenueThisMonth',
            'pendingPRsCount',
            'lowStockCount',
            'unpaidInvoicesCount',
            'readyDeliveriesCount',
            'months',
            'salesData',
            'inventoryData',
            'procurementData',
            'financeData'
        ));
    }

    public function page(string $feature, string $page = 'index'): View
    {
        $view = "admin.{$feature}.{$page}";

        abort_unless(view()->exists($view), 404);

        $data = [];
        if ($feature === 'users') {
            $data['users'] = \App\Models\User::all();
            $data['roles'] = \App\Shared\Enums\UserRole::cases();
        } elseif ($feature === 'roles') {
            $data['roles'] = \App\Shared\Enums\UserRole::cases();
        } elseif ($feature === 'audit-logs') {
            $data['logs'] = \App\Models\AuditLog::with('user')->latest()->get();
        }

        return view($view, $data);
    }
}
