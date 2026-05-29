<?php

namespace App\Modules\Finance\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Finance\Models\Journal;
use App\Modules\Finance\Models\Coa;
use App\Modules\Finance\Requests\StoreJournalRequest;
use App\Modules\Finance\Services\JournalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class JournalController extends Controller
{
    public function __construct(
        private readonly JournalService $journalService,
    ) {
    }

    public function index(): View
    {
        return view('finance.journals.index', [
            'journals' => $this->journalService->list(),
        ]);
    }

    public function create(): View
    {
        return view('finance.journals.create', [
            'coas' => Coa::query()->where('status', 'active')->orderBy('code')->get(),
        ]);
    }

    public function store(StoreJournalRequest $request): RedirectResponse
    {
        $this->journalService->create($request->validated());

        return redirect()
            ->route('finance.journals.index')
            ->with('success', 'Jurnal transaksi berhasil disimpan.');
    }

    public function show(Journal $journal): View
    {
        $journal->load('items.coa');

        return view('finance.journals.show', [
            'journal' => $journal,
        ]);
    }

    public function destroy(Journal $journal): RedirectResponse
    {
        $this->journalService->delete($journal);

        return redirect()
            ->route('finance.journals.index')
            ->with('success', 'Jurnal transaksi berhasil dihapus.');
    }
}
