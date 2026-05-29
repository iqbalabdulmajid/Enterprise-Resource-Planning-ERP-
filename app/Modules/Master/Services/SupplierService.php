<?php

namespace App\Modules\Master\Services;

use App\Modules\Master\Models\Supplier;
use App\Modules\Master\Repositories\SupplierRepository;
use Illuminate\Database\Eloquent\Collection;

class SupplierService
{
    public function __construct(
        private readonly SupplierRepository $supplierRepository,
    ) {
    }

    public function list(): Collection
    {
        return $this->supplierRepository->getAll();
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function create(array $payload): Supplier
    {
        $payload['code'] = strtoupper((string) $payload['code']);

        return $this->supplierRepository->create($payload);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function update(Supplier $supplier, array $payload): Supplier
    {
        $payload['code'] = strtoupper((string) $payload['code']);

        return $this->supplierRepository->update($supplier, $payload);
    }

    public function delete(Supplier $supplier): void
    {
        $this->supplierRepository->delete($supplier);
    }
}
