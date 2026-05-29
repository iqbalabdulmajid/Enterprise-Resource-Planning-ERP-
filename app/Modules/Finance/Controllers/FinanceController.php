<?php

namespace App\Modules\Finance\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

use Illuminate\Support\Facades\Route;

class FinanceController extends Controller
{
    public function index(): View
    {
        // 1. Cash & Bank Balance
        $cashCoaIds = \App\Modules\Finance\Models\Coa::where('type', 'asset')
            ->where('status', 'active')
            ->where(function ($q) {
                $q->where('name', 'like', '%Kas%')
                  ->orWhere('name', 'like', '%Bank%')
                  ->orWhereIn('code', ['1101', '1102']);
            })
            ->pluck('id');

        $cashBalance = \App\Modules\Finance\Models\JournalItem::whereIn('coa_id', $cashCoaIds)
            ->selectRaw('SUM(debit) - SUM(credit) as balance')
            ->value('balance') ?? 0.00;

        // 2. Outstanding Receivables (Piutang)
        $invoices = \App\Modules\Sales\Models\Invoice::whereIn('status', ['unpaid', 'partial'])->get();
        $piutangCoa = \App\Modules\Finance\Models\Coa::where('code', '1201')->first();
        $piutangCoaId = $piutangCoa ? $piutangCoa->id : 0;
        
        $totalReceivables = 0.00;
        foreach ($invoices as $invoice) {
            $totalPaid = \Illuminate\Support\Facades\DB::table('finance_journal_items')
                ->join('finance_journals', 'finance_journal_items.journal_id', '=', 'finance_journals.id')
                ->where('finance_journals.reference_type', 'sales_invoice_payment')
                ->where('finance_journals.reference_id', $invoice->id)
                ->where('finance_journal_items.coa_id', $piutangCoaId)
                ->sum('finance_journal_items.credit');
            $remaining = max(0.00, (float) $invoice->total_amount - (float) $totalPaid);
            $totalReceivables += $remaining;
        }

        // 3. Outstanding Payables (Hutang)
        $bills = \App\Modules\Procurement\Models\VendorBill::whereIn('status', ['unpaid', 'partial'])->get();
        $hutangCoa = \App\Modules\Finance\Models\Coa::where('code', '2101')->first();
        $hutangCoaId = $hutangCoa ? $hutangCoa->id : 0;
        
        $totalPayables = 0.00;
        foreach ($bills as $bill) {
            $totalPaid = \Illuminate\Support\Facades\DB::table('finance_journal_items')
                ->join('finance_journals', 'finance_journal_items.journal_id', '=', 'finance_journals.id')
                ->where('finance_journals.reference_type', 'vendor_bill_payment')
                ->where('finance_journals.reference_id', $bill->id)
                ->where('finance_journal_items.coa_id', $hutangCoaId)
                ->sum('finance_journal_items.debit');
            $remaining = max(0.00, (float) $bill->total_amount - (float) $totalPaid);
            $totalPayables += $remaining;
        }

        // 4. Profit & Loss (This Month)
        $thisMonthStart = now()->startOfMonth()->toDateString();
        $thisMonthEnd = now()->endOfMonth()->toDateString();
        
        $revenueCoas = \App\Modules\Finance\Models\Coa::where('type', 'pendapatan')->pluck('id');
        $revenueThisMonth = \App\Modules\Finance\Models\JournalItem::join('finance_journals', 'finance_journal_items.journal_id', '=', 'finance_journals.id')
            ->whereIn('coa_id', $revenueCoas)
            ->whereBetween('finance_journals.date', [$thisMonthStart, $thisMonthEnd])
            ->selectRaw('SUM(credit) - SUM(debit) as balance')
            ->value('balance') ?? 0.00;
            
        $expenseCoas = \App\Modules\Finance\Models\Coa::where('type', 'beban')->pluck('id');
        $expenseThisMonth = \App\Modules\Finance\Models\JournalItem::join('finance_journals', 'finance_journal_items.journal_id', '=', 'finance_journals.id')
            ->whereIn('coa_id', $expenseCoas)
            ->whereBetween('finance_journals.date', [$thisMonthStart, $thisMonthEnd])
            ->selectRaw('SUM(debit) - SUM(credit) as balance')
            ->value('balance') ?? 0.00;
            
        $netIncomeThisMonth = $revenueThisMonth - $expenseThisMonth;

        // 5. Recent Journal Entries
        $recentJournals = \App\Modules\Finance\Models\Journal::with(['items.coa'])
            ->orderBy('date', 'desc')
            ->orderBy('id', 'desc')
            ->limit(6)
            ->get();

        // 6. Monthly Revenue vs Expense Trend (Last 6 Months)
        $monthlyRevenue = collect();
        $monthlyExpense = collect();
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $label = $month->format('M Y');
            $start = $month->copy()->startOfMonth()->toDateString();
            $end = $month->copy()->endOfMonth()->toDateString();
            
            $rev = \App\Modules\Finance\Models\JournalItem::join('finance_journals', 'finance_journal_items.journal_id', '=', 'finance_journals.id')
                ->whereIn('coa_id', $revenueCoas)
                ->whereBetween('finance_journals.date', [$start, $end])
                ->selectRaw('SUM(credit) - SUM(debit) as balance')
                ->value('balance') ?? 0.00;
                
            $exp = \App\Modules\Finance\Models\JournalItem::join('finance_journals', 'finance_journal_items.journal_id', '=', 'finance_journals.id')
                ->whereIn('coa_id', $expenseCoas)
                ->whereBetween('finance_journals.date', [$start, $end])
                ->selectRaw('SUM(debit) - SUM(credit) as balance')
                ->value('balance') ?? 0.00;
                
            $monthlyRevenue->push(['label' => $label, 'amount' => (float) $rev]);
            $monthlyExpense->push(['label' => $label, 'amount' => (float) $exp]);
        }

        return view('finance.index', compact(
            'cashBalance',
            'totalReceivables',
            'totalPayables',
            'revenueThisMonth',
            'expenseThisMonth',
            'netIncomeThisMonth',
            'recentJournals',
            'monthlyRevenue',
            'monthlyExpense'
        ));
    }

    public function page(string $feature, string $page = 'index'): mixed
    {
        $realResources = ['coas', 'journals', 'receivables', 'payables', 'reports', 'bank-reconciliations'];

        if (in_array($feature, $realResources, true)) {
            $routeName = "finance.{$feature}.{$page}";
            if (Route::has($routeName)) {
                return redirect()->route($routeName);
            }
            return redirect()->route("finance.{$feature}.index");
        }

        $view = "finance.{$feature}.{$page}";

        abort_unless(view()->exists($view), 404);

        return view($view);
    }
}
