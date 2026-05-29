<?php

namespace App\Modules\Procurement\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class ProcurementController extends Controller
{
    public function index(): View
    {
        $prCount = \App\Modules\Procurement\Models\PurchaseRequest::count();
        $rfqCount = \App\Modules\Procurement\Models\Rfq::count();
        $poCount = \App\Modules\Procurement\Models\PurchaseOrder::count();
        $grCount = \App\Modules\Procurement\Models\GoodsReceipt::count();
        $billCount = \App\Modules\Procurement\Models\VendorBill::count();

        // Recent POs
        $recentPOs = \App\Modules\Procurement\Models\PurchaseOrder::query()
            ->with('supplier')
            ->orderBy('date', 'desc')
            ->limit(5)
            ->get();

        // Recent Goods Receipts
        $recentReceipts = \App\Modules\Procurement\Models\GoodsReceipt::query()
            ->with('purchaseOrder.supplier')
            ->orderBy('date', 'desc')
            ->limit(5)
            ->get();

        // Monthly Purchase Orders Trend (Last 6 Months)
        $monthlyPO = collect();
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $label = $month->format('M Y');
            $amount = \App\Modules\Procurement\Models\PurchaseOrder::whereYear('date', $month->year)
                ->whereMonth('date', $month->month)
                ->sum('total_amount');
            $monthlyPO->push(['label' => $label, 'amount' => (float) $amount]);
        }

        return view('procurement.index', compact(
            'prCount',
            'rfqCount',
            'poCount',
            'grCount',
            'billCount',
            'recentPOs',
            'recentReceipts',
            'monthlyPO'
        ));
    }

    public function page(string $feature, string $page = 'index'): View
    {
        $view = "procurement.{$feature}.{$page}";

        abort_unless(view()->exists($view), 404);

        return view($view);
    }
}
