<?php

namespace App\Modules\Sales\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Sales\Models\Invoice;
use App\Modules\Sales\Models\SalesOrder;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SalesDashboardController extends Controller
{
    public function index(): View
    {
        $today     = now()->toDateString();
        $thisMonth = now()->startOfMonth()->toDateString();

        // KPI: Total Orders this month
        $ordersThisMonth = SalesOrder::whereDate('date', '>=', $thisMonth)->count();

        // KPI: Revenue this month (paid invoices)
        $revenueThisMonth = Invoice::whereDate('date', '>=', $thisMonth)
            ->whereIn('status', ['paid', 'partial'])
            ->sum('total_amount');

        // KPI: Outstanding receivables (unpaid + partial)
        $outstanding = Invoice::whereIn('status', ['unpaid', 'partial'])->sum('total_amount');

        // KPI: Overdue invoices count
        $overdueCount = Invoice::whereIn('status', ['unpaid', 'partial'])
            ->whereDate('due_date', '<', $today)
            ->count();

        // Recent orders (last 8)
        $recentOrders = SalesOrder::query()
            ->with('customer')
            ->orderBy('date', 'desc')
            ->limit(8)
            ->get();

        // Recent unpaid invoices (last 6)
        $unpaidInvoices = Invoice::query()
            ->with('customer')
            ->whereIn('status', ['unpaid', 'partial'])
            ->orderBy('due_date', 'asc')
            ->limit(6)
            ->get();

        // Monthly revenue (last 6 months) for chart
        $monthlyRevenue = collect();
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $label = $month->format('M Y');
            $amount = Invoice::whereYear('date', $month->year)
                ->whereMonth('date', $month->month)
                ->whereIn('status', ['paid', 'partial'])
                ->sum('total_amount');
            $monthlyRevenue->push(['label' => $label, 'amount' => (float) $amount]);
        }

        // Top 5 customers by revenue
        $topCustomers = DB::table('sales_invoices')
            ->join('master_customers', 'sales_invoices.customer_id', '=', 'master_customers.id')
            ->whereIn('sales_invoices.status', ['paid', 'partial'])
            ->whereNull('sales_invoices.deleted_at')
            ->selectRaw('master_customers.name, SUM(sales_invoices.total_amount) as total')
            ->groupBy('master_customers.id', 'master_customers.name')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        return view('sales.dashboard', compact(
            'ordersThisMonth',
            'revenueThisMonth',
            'outstanding',
            'overdueCount',
            'recentOrders',
            'unpaidInvoices',
            'monthlyRevenue',
            'topCustomers',
        ));
    }
}
