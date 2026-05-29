<?php

namespace App\Modules\Sales\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Finance\Models\Coa;
use App\Modules\Sales\Models\Invoice;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SalesPaymentController extends Controller
{
    public function index(): View
    {
        // Fetch all payment journal entries linked to sales invoices
        $payments = DB::table('finance_journals')
            ->join('sales_invoices', 'finance_journals.reference_id', '=', 'sales_invoices.id')
            ->join('master_customers', 'sales_invoices.customer_id', '=', 'master_customers.id')
            ->leftJoin('finance_journal_items as ji_cash', function ($join) {
                $join->on('ji_cash.journal_id', '=', 'finance_journals.id')
                     ->where('ji_cash.debit', '>', 0);
            })
            ->leftJoin('finance_coas', 'ji_cash.coa_id', '=', 'finance_coas.id')
            ->where('finance_journals.reference_type', 'sales_invoice_payment')
            ->whereNull('sales_invoices.deleted_at')
            ->selectRaw('
                finance_journals.id as journal_id,
                finance_journals.date,
                finance_journals.description,
                sales_invoices.id as invoice_id,
                sales_invoices.number as invoice_number,
                master_customers.name as customer_name,
                ji_cash.debit as amount,
                finance_coas.name as payment_account
            ')
            ->orderByDesc('finance_journals.date')
            ->orderByDesc('finance_journals.id')
            ->get();

        // Total received
        $totalReceived = $payments->sum('amount');

        return view('sales.payments.index', compact('payments', 'totalReceived'));
    }
}
