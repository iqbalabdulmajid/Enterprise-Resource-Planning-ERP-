<?php

namespace App\Modules\Finance\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Finance\Models\Coa;
use App\Modules\Finance\Requests\StorePayablePaymentRequest;
use App\Modules\Finance\Services\JournalService;
use App\Modules\Procurement\Models\VendorBill;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PayableController extends Controller
{
    public function __construct(
        private readonly JournalService $journalService,
    ) {
    }

    public function index(): View
    {
        // Fetch unpaid or partial vendor bills
        $bills = VendorBill::query()
            ->with('supplier')
            ->whereIn('status', ['unpaid', 'partial'])
            ->orderBy('date', 'desc')
            ->get();

        // Calculate remaining balances for each
        $hutangCoa = Coa::where('code', '2101')->first();
        $hutangCoaId = $hutangCoa ? $hutangCoa->id : 0;

        foreach ($bills as $bill) {
            $totalPaid = DB::table('finance_journal_items')
                ->join('finance_journals', 'finance_journal_items.journal_id', '=', 'finance_journals.id')
                ->where('finance_journals.reference_type', 'vendor_bill_payment')
                ->where('finance_journals.reference_id', $bill->id)
                ->where('finance_journal_items.coa_id', $hutangCoaId)
                ->sum('finance_journal_items.debit'); // Debits to Liability reduce it

            $bill->remaining_amount = max(0.00, (float) $bill->total_amount - (float) $totalPaid);
        }

        return view('finance.payables.index', compact('bills'));
    }

    public function create(VendorBill $bill): View
    {
        $bill->load('supplier');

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
        $hutangCoa = Coa::where('code', '2101')->first();
        $hutangCoaId = $hutangCoa ? $hutangCoa->id : 0;

        $totalPaid = DB::table('finance_journal_items')
            ->join('finance_journals', 'finance_journal_items.journal_id', '=', 'finance_journals.id')
            ->where('finance_journals.reference_type', 'vendor_bill_payment')
            ->where('finance_journals.reference_id', $bill->id)
            ->where('finance_journal_items.coa_id', $hutangCoaId)
            ->sum('finance_journal_items.debit');

        $bill->remaining_amount = max(0.00, (float) $bill->total_amount - (float) $totalPaid);

        return view('finance.payables.create', compact('bill', 'cashAccounts'));
    }

    public function store(StorePayablePaymentRequest $request, VendorBill $bill): RedirectResponse
    {
        $validated = $request->validated();
        $amount = (float) $validated['amount'];

        // Get Hutang Usaha Account (code 2101)
        $hutangCoa = Coa::where('code', '2101')->first();
        if (!$hutangCoa) {
            $hutangCoa = Coa::where('type', 'liability')->where('name', 'like', '%hutang%')->first()
                ?? Coa::where('type', 'liability')->firstOrFail();
        }

        // Calculate remaining amount before payment
        $totalPaidBefore = DB::table('finance_journal_items')
            ->join('finance_journals', 'finance_journal_items.journal_id', '=', 'finance_journals.id')
            ->where('finance_journals.reference_type', 'vendor_bill_payment')
            ->where('finance_journals.reference_id', $bill->id)
            ->where('finance_journal_items.coa_id', $hutangCoa->id)
            ->sum('finance_journal_items.debit');

        $remaining = (float) $bill->total_amount - (float) $totalPaidBefore;

        if ($amount > $remaining + 0.01) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['amount' => 'Jumlah pembayaran melebihi sisa tagihan (Rp ' . number_format($remaining, 0, ',', '.') . ').']);
        }

        DB::transaction(function () use ($bill, $validated, $amount, $hutangCoa) {
            // Create Payment Journal
            $this->journalService->create([
                'date' => $validated['date'],
                'description' => $validated['description'] ?? "Pengeluaran Kas Pembayaran Bill " . $bill->number,
                'reference_type' => 'vendor_bill_payment',
                'reference_id' => $bill->id,
                'items' => [
                    [
                        'coa_id' => $hutangCoa->id, // Hutang Usaha (Debit)
                        'debit' => $amount,
                        'credit' => 0.00,
                    ],
                    [
                        'coa_id' => $validated['coa_id'], // Cash/Bank Account (Credit)
                        'debit' => 0.00,
                        'credit' => $amount,
                    ],
                ],
            ]);

            // Re-calculate total paid including current payment
            $totalPaid = DB::table('finance_journal_items')
                ->join('finance_journals', 'finance_journal_items.journal_id', '=', 'finance_journals.id')
                ->where('finance_journals.reference_type', 'vendor_bill_payment')
                ->where('finance_journals.reference_id', $bill->id)
                ->where('finance_journal_items.coa_id', $hutangCoa->id)
                ->sum('finance_journal_items.debit');

            if ($totalPaid >= $bill->total_amount - 0.01) {
                $bill->status = 'paid';
            } else {
                $bill->status = 'partial';
            }
            $bill->save();
        });

        return redirect()
            ->route('finance.payables.index')
            ->with('success', 'Pembayaran bill berhasil dicatat.');
    }
}
