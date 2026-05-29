<?php

namespace App\Modules\Master\Services;

use App\Modules\Master\Models\Tax;
use App\Modules\Master\Repositories\TaxRepository;
use Illuminate\Database\Eloquent\Collection;

class TaxService
{
    public function __construct(
        private readonly TaxRepository $taxRepository,
    ) {
    }

    public function list(): Collection
    {
        return $this->taxRepository->getAll();
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function create(array $payload): Tax
    {
        $payload['code'] = strtoupper((string) $payload['code']);

        return $this->taxRepository->create($payload);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function update(Tax $tax, array $payload): Tax
    {
        $payload['code'] = strtoupper((string) $payload['code']);

        return $this->taxRepository->update($tax, $payload);
    }

    public function delete(Tax $tax): void
    {
        $this->taxRepository->delete($tax);
    }
}
