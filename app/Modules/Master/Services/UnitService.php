<?php

namespace App\Modules\Master\Services;

use App\Modules\Master\Models\Unit;
use App\Modules\Master\Repositories\UnitRepository;
use Illuminate\Database\Eloquent\Collection;

class UnitService
{
    public function __construct(
        private readonly UnitRepository $unitRepository,
    ) {
    }

    public function list(): Collection
    {
        return $this->unitRepository->getAll();
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function create(array $payload): Unit
    {
        $payload['code'] = strtoupper((string) $payload['code']);

        return $this->unitRepository->create($payload);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function update(Unit $unit, array $payload): Unit
    {
        $payload['code'] = strtoupper((string) $payload['code']);

        return $this->unitRepository->update($unit, $payload);
    }

    public function delete(Unit $unit): void
    {
        $this->unitRepository->delete($unit);
    }
}
