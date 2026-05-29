<?php

namespace App\Modules\Finance\Services;

use App\Modules\Finance\Models\Journal;
use App\Modules\Finance\Models\JournalItem;
use App\Modules\Finance\Models\Coa;
use App\Modules\Finance\Repositories\JournalRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Collection;

class JournalService
{
    public function __construct(
        private readonly JournalRepository $journalRepository,
    ) {
    }

    public function list(): Collection
    {
        return $this->journalRepository->getAll();
    }

    public function create(array $payload): Journal
    {
        return DB::transaction(function () use ($payload) {
            $payload['number'] = $this->generateJournalNumber($payload['date']);

            $journal = $this->journalRepository->create([
                'number' => $payload['number'],
                'date' => $payload['date'],
                'description' => $payload['description'] ?? null,
                'reference_type' => $payload['reference_type'] ?? null,
                'reference_id' => $payload['reference_id'] ?? null,
                'status' => $payload['status'] ?? 'posted', // posted by default
            ]);

            foreach ($payload['items'] as $item) {
                $journal->items()->create([
                    'coa_id' => $item['coa_id'],
                    'debit' => $item['debit'] ?? 0.00,
                    'credit' => $item['credit'] ?? 0.00,
                ]);
            }

            return $journal;
        });
    }

    public function delete(Journal $journal): void
    {
        DB::transaction(function () use ($journal) {
            $journal->items()->delete();
            $this->journalRepository->delete($journal);
        });
    }

    public function generateJournalNumber(string $date): string
    {
        $dayString = date('Ymd', strtotime($date));
        $prefix = 'JV-' . $dayString . '-';

        $count = Journal::query()
            ->whereDate('date', $date)
            ->count();

        $sequence = str_pad($count + 1, 4, '0', STR_PAD_LEFT);
        return $prefix . $sequence;
    }

    /**
     * Get ledger details for a specific COA.
     */
    public function getLedgerForCoa(Coa $coa, ?string $startDate = null, ?string $endDate = null): array
    {
        $query = JournalItem::query()
            ->join('finance_journals', 'finance_journal_items.journal_id', '=', 'finance_journals.id')
            ->where('finance_journal_items.coa_id', $coa->id)
            ->orderBy('finance_journals.date', 'asc')
            ->orderBy('finance_journals.number', 'asc');

        if ($startDate) {
            $query->where('finance_journals.date', '>=', $startDate);
        }
        if ($endDate) {
            $query->where('finance_journals.date', '<=', $endDate);
        }

        $items = $query->select('finance_journal_items.*')->with('journal')->get();

        $runningBalance = 0.00;
        $ledgerEntries = [];

        $isDebitIncrease = in_array($coa->type, ['asset', 'expense'], true);

        foreach ($items as $item) {
            $debit = (float) $item->debit;
            $credit = (float) $item->credit;

            if ($isDebitIncrease) {
                $runningBalance += ($debit - $credit);
            } else {
                $runningBalance += ($credit - $debit);
            }

            $ledgerEntries[] = [
                'date' => $item->journal->date,
                'number' => $item->journal->number,
                'description' => $item->journal->description,
                'debit' => $debit,
                'credit' => $credit,
                'balance' => $runningBalance,
            ];
        }

        return [
            'entries' => $ledgerEntries,
            'ending_balance' => $runningBalance,
            'is_debit_balance' => $isDebitIncrease,
        ];
    }
}
