<?php

namespace App\Modules\Finance\Repositories;

use App\Modules\Finance\Models\Journal;
use Illuminate\Database\Eloquent\Collection;

class JournalRepository
{
    public function getAll(): Collection
    {
        return Journal::query()->with('items.coa')->orderBy('date', 'desc')->orderBy('number', 'desc')->get();
    }

    public function getById(int $id): ?Journal
    {
        return Journal::query()->with('items.coa')->find($id);
    }

    public function create(array $data): Journal
    {
        return Journal::query()->create($data);
    }

    public function update(Journal $journal, array $data): Journal
    {
        $journal->update($data);
        return $journal;
    }

    public function delete(Journal $journal): void
    {
        $journal->delete();
    }
}
