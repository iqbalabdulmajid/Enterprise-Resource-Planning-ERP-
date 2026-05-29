<?php

namespace App\Modules\Inventory\Repositories;

use App\Modules\Inventory\Models\ReorderRule;
use Illuminate\Database\Eloquent\Collection;

class ReorderRuleRepository
{
    public function getAll(): Collection
    {
        return ReorderRule::with(['warehouse', 'product'])
            ->orderByDesc('id')
            ->get();
    }

    public function create(array $attributes): ReorderRule
    {
        return ReorderRule::query()->create($attributes);
    }

    public function update(ReorderRule $rule, array $attributes): ReorderRule
    {
        $rule->update($attributes);
        return $rule->refresh();
    }

    public function delete(ReorderRule $rule): void
    {
        $rule->delete();
    }
}
