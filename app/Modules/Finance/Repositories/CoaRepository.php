<?php

namespace App\Modules\Finance\Repositories;

use App\Modules\Finance\Models\Coa;
use Illuminate\Database\Eloquent\Collection;

class CoaRepository
{
    public function getAll(): Collection
    {
        return Coa::query()->with('parent')->orderBy('code')->get();
    }

    public function create(array $data): Coa
    {
        return Coa::query()->create($data);
    }

    public function update(Coa $coa, array $data): Coa
    {
        $coa->update($data);
        return $coa;
    }

    public function delete(Coa $coa): void
    {
        $coa->delete();
    }
}
