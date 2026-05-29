<?php

namespace App\Modules\Finance\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Finance\Models\Coa;
use App\Modules\Finance\Requests\StoreReceivablePaymentRequest;
use App\Modules\Finance\Services\JournalService;
use App\Modules\Sales\Models\Invoice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReceivableController extends Controller
{
    public function __construct(
        private readonly JournalService $journalService,
    ) {
    }

    public function index(): View
    {
        // Fetch unpaid or partial invoices
        $invoices = Invoice::query()
            ->with('customer')
            ->whereIn('status', ['unpaid', 'partial'])
            ->orderBy('date', 'desc')
            ->get();

        // Calculate remaining balances for each
        $piutangCoa = Coa::where('code', '1201')->first();
        $piutangCoaId = $piutangCoa ? $piutangCoa->id : 0;

        foreach ($invoices as $invoice) {
            $totalPaid = DB::table('finance_journal_items')
                ->join('finance_journals', 'finance_journal_items.journal_id', '=', 'finance_journals.id')
                ->where('finance_journals.reference_type', 'sales_invoice_payment')
                ->where('finance_journals.reference_id', $invoice->id)
                ->where('finance_journal_items.coa_id', $piutangCoaId)
                ->sum('finance_journal_items.credit');

            $invoice->remaining_amount = max(0.00, (float) $invoice->total_amount - (float) $totalPaid);
        }

        return view('finance.receivables.index', compact('invoices'));
    }

    public function create(Invoice $invoice): View
    {
        $invoice->load('customer');

        // Select Cash/Bank COAs (asset type, active)
        $cashAccounts = Coa::query()
            ->where('type', 'asset')
            ->where('status', 'active')
            ->where(function ($q) {
                $q->where('name', 'like', '%Kas%')
                  ->orWhere('name', 'like', '%Bank%')
                  ->orWhereIn('code', ['1101', '1102']);
            })
            ->orderBy('code')
            ->get();

        // Calculate remaining amount
        $piutangCoa = Coa::where('code', '1201')->first();
        $piutangCoaId = $piutangCoa ? $piutangCoa->id : 0;

        $totalPaid = DB::table('finance_journal_items')
            ->join('finance_journals', 'finance_journal_items.journal_id', '=', 'finance_journals.id')
            ->where('finance_journals.reference_type', 'sales_invoice_payment')
            ->where('finance_journals.reference_id', $invoice->id)
            ->where('finance_journal_items.coa_id', $piutangCoaId)
            ->sum('finance_journal_items.credit');

        $invoice->remaining_amount = max(0.00, (float) $invoice->total_amount - (float) $totalPaid);

        return view('finance.receivables.create', compact('invoice', 'cashAccounts'));
    }

    public function store(StoreReceivablePaymentRequest $request, Invoice $invoice): RedirectResponse
    {
        $validated = $request->validated();
        $amount = (float) $validated['amount'];

        // Get Piutang Dagang Account (code 1201)
        $piutangCoa = Coa::where('code', '1201')->first();
        if (!$piutangCoa) {
            $piutangCoa = Coa::where('type', 'asset')->where('name', 'like', '%piutang%')->first()
                ?? Coa::where('type', 'asset')->firstOrFail();
        }

        // Calculate remaining amount before payment
        $totalPaidBefore = DB::table('finance_journal_items')
            ->join('finance_journals', 'finance_journal_items.journal_id', '=', 'finance_journals.id')
            ->where('finance_journals.reference_type', 'sales_invoice_payment')
            ->where('finance_journals.reference_id', $invoice->id)
            ->where('finance_journal_items.coa_id', $piutangCoa->id)
            ->sum('finance_journal_items.credit');

        $remaining = (float) $invoice->total_amount - (float) $totalPaidBefore;

        if ($amount > $remaining + 0.01) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['amount' => 'Jumlah pembayaran melebihi sisa tagihan (Rp ' . number_format($remaining, 0, ',', '.') . ').']);
        }

        DB::transaction(function () use ($invoice, $validated, $amount, $piutangCoa) {
            // Create Payment Journal
            $this->journalService->create([
                'date' => $validated['date'],
                'description' => $validated['description'] ?? "Penerimaan Pembayaran Invoice " . $invoice->number,
                'reference_type' => 'sales_invoice_payment',
                'reference_id' => $invoice->id,
                'items' => [
                    [
                        'coa_id' => $validated['coa_id'], // Cash/Bank Account (Debit)
                        'debit' => $amount,
                        'credit' => 0.00,
                    ],
                    [
                        'coa_id' => $piutangCoa->id, // Piutang Dagang (Credit)
                        'debit' => 0.00,
                        'credit' => $amount,
                    ],
                ],
            ]);

            // Re-calculate total paid including current payment
            $totalPaid = DB::table('finance_journal_items')
                ->join('finance_journals', 'finance_journal_items.journal_id', '=', 'finance_journals.id')
                ->where('finance_journals.reference_type', 'sales_invoice_payment')
                ->where('finance_journals.reference_id', $invoice->id)
                ->where('finance_journal_items.coa_id', $piutangCoa->id)
                ->sum('finance_journal_items.credit');

            if ($totalPaid >= $invoice->total_amount - 0.01) {
                $invoice->status = 'paid';
            } else {
                $invoice->status = 'partial';
            }
            $invoice->save();
        });

        return redirect()
            ->route('finance.receivables.index')
            ->with('success', 'Pembayaran invoice berhasil dicatat.');
    }
}
