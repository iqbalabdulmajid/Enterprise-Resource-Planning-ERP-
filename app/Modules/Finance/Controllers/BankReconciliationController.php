<?php

namespace App\Modules\Finance\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Finance\Models\Coa;
use App\Modules\Finance\Models\BankReconciliation;
use App\Modules\Finance\Models\BankReconciliationItem;
use App\Modules\Finance\Models\JournalItem;
use App\Modules\Finance\Services\JournalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BankReconciliationController extends Controller
{
    public function __construct(
        private readonly JournalService $journalService,
    ) {
    }

    public function index(): View
    {
        $reconciliations = BankReconciliation::with('coa')
            ->orderByDesc('statement_date')
            ->orderByDesc('id')
            ->get();

        $completedCount = $reconciliations->where('status', 'completed')->count();
        $draftCount = $reconciliations->where('status', 'draft')->count();

        return view('finance.bank-reconciliations.index', compact('reconciliations', 'completedCount', 'draftCount'));
    }

    public function create(): View
    {
        // Get all active asset accounts (Cash & Bank)
        // Usually accounts under current assets that represent bank and cash (starting with 110 by convention, e.g. 1101, 1102)
        $coas = Coa::where('type', 'asset')
            ->where('status', 'active')
            ->whereNotNull('parent_id')
            ->orderBy('code')
            ->get();

        return view('finance.bank-reconciliations.create', compact('coas'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'coa_id' => 'required|exists:finance_coas,id',
            'statement_date' => 'required|date',
            'statement_balance' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $coa = Coa::findOrFail($validated['coa_id']);
        $statementDate = $validated['statement_date'];

        // Get ledger balance as of the statement date
        $ledgerData = $this->journalService->getLedgerForCoa($coa, null, $statementDate);
        $ledgerBalance = $ledgerData['ending_balance'];

        // Create the reconciliation header
        $reconciliation = BankReconciliation::create([
            'coa_id' => $validated['coa_id'],
            'statement_date' => $statementDate,
            'statement_balance' => $validated['statement_balance'],
            'ledger_balance' => $ledgerBalance,
            'difference' => $validated['statement_balance'] - $ledgerBalance,
            'status' => 'draft',
            'notes' => $validated['notes'],
        ]);

        // Get all journal items for this COA that are not yet cleared by a completed reconciliation session
        $unclearedItems = JournalItem::query()
            ->join('finance_journals', 'finance_journal_items.journal_id', '=', 'finance_journals.id')
            ->where('finance_journal_items.coa_id', $coa->id)
            ->where('finance_journals.date', '<=', $statementDate)
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('finance_bank_reconciliation_items')
                    ->join('finance_bank_reconciliations', 'finance_bank_reconciliation_items.bank_reconciliation_id', '=', 'finance_bank_reconciliations.id')
                    ->whereColumn('finance_bank_reconciliation_items.journal_item_id', 'finance_journal_items.id')
                    ->where('finance_bank_reconciliations.status', 'completed')
                    ->where('finance_bank_reconciliation_items.is_cleared', true);
            })
            ->select('finance_journal_items.*')
            ->orderBy('finance_journals.date')
            ->orderBy('finance_journals.number')
            ->get();

        // Attach items to the reconciliation session
        foreach ($unclearedItems as $item) {
            BankReconciliationItem::create([
                'bank_reconciliation_id' => $reconciliation->id,
                'journal_item_id' => $item->id,
                'is_cleared' => true, // default to cleared
            ]);
        }

        // Recalculate difference based on opening balance + cleared items
        $this->recalculateBalances($reconciliation);

        return redirect()->route('finance.bank-reconciliations.show', $reconciliation)
            ->with('success', 'Draf rekonsiliasi bank berhasil diinisialisasi.');
    }

    public function show(BankReconciliation $reconciliation): View
    {
        $reconciliation->load(['coa', 'items.journalItem.journal']);

        // Find last completed statement balance (Opening Balance / Saldo Awal)
        $lastCompleted = BankReconciliation::query()
            ->where('coa_id', $reconciliation->coa_id)
            ->where('status', 'completed')
            ->where('statement_date', '<', $reconciliation->statement_date)
            ->orderByDesc('statement_date')
            ->orderByDesc('id')
            ->first();

        $openingBalance = $lastCompleted ? (float) $lastCompleted->statement_balance : 0.00;

        return view('finance.bank-reconciliations.show', compact('reconciliation', 'openingBalance'));
    }

    public function edit(BankReconciliation $reconciliation): RedirectResponse
    {
        return redirect()->route('finance.bank-reconciliations.show', $reconciliation);
    }

    public function update(Request $request, BankReconciliation $reconciliation): RedirectResponse
    {
        $request->validate([
            'notes' => 'nullable|string',
            'cleared_items' => 'nullable|array',
            'cleared_items.*' => 'integer|exists:finance_bank_reconciliation_items,id',
        ]);

        $reconciliation->update([
            'notes' => $request->input('notes'),
        ]);

        $clearedItems = $request->input('cleared_items', []);

        foreach ($reconciliation->items as $item) {
            $item->update([
                'is_cleared' => in_array($item->id, $clearedItems)
            ]);
        }

        // Recalculate difference
        $this->recalculateBalances($reconciliation);

        return redirect()->route('finance.bank-reconciliations.show', $reconciliation)
            ->with('success', 'Draf rekonsiliasi berhasil disimpan.');
    }

    public function complete(BankReconciliation $reconciliation): RedirectResponse
    {
        $this->recalculateBalances($reconciliation);

        if (abs((float)$reconciliation->difference) > 0.01) {
            return redirect()->route('finance.bank-reconciliations.show', $reconciliation)
                ->with('error', 'Rekonsiliasi tidak dapat diselesaikan karena masih terdapat selisih (Difference wajib Rp 0).');
        }

        $reconciliation->update([
            'status' => 'completed',
        ]);

        return redirect()->route('finance.bank-reconciliations.index')
            ->with('success', 'Rekonsiliasi Bank berhasil diselesaikan secara penuh.');
    }

    public function destroy(BankReconciliation $reconciliation): RedirectResponse
    {
        if ($reconciliation->status === 'completed') {
            return redirect()->route('finance.bank-reconciliations.index')
                ->with('error', 'Rekonsiliasi yang sudah selesai tidak dapat dihapus.');
        }

        $reconciliation->delete();

        return redirect()->route('finance.bank-reconciliations.index')
            ->with('success', 'Draf rekonsiliasi bank berhasil dihapus.');
    }

    private function recalculateBalances(BankReconciliation $reconciliation): void
    {
        // Find last completed statement balance (Opening Balance / Saldo Awal)
        $lastCompleted = BankReconciliation::query()
            ->where('coa_id', $reconciliation->coa_id)
            ->where('status', 'completed')
            ->where('statement_date', '<', $reconciliation->statement_date)
            ->orderByDesc('statement_date')
            ->orderByDesc('id')
            ->first();

        $openingBalance = $lastCompleted ? (float) $lastCompleted->statement_balance : 0.00;

        $clearedDebits = 0.00;
        $clearedCredits = 0.00;

        $reconciliation->load('items.journalItem');

        foreach ($reconciliation->items as $item) {
            if ($item->is_cleared) {
                $clearedDebits += (float) $item->journalItem->debit;
                $clearedCredits += (float) $item->journalItem->credit;
            }
        }

        $clearedBalance = $openingBalance + $clearedDebits - $clearedCredits;
        $difference = (float) $reconciliation->statement_balance - $clearedBalance;

        $reconciliation->update([
            'difference' => $difference,
        ]);
    }
}
