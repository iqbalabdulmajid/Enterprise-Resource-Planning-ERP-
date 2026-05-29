<?php

namespace App\Modules\Master\Services;

use App\Modules\Master\Models\Warehouse;
use App\Modules\Master\Repositories\WarehouseRepository;
use Illuminate\Database\Eloquent\Collection;

class WarehouseService
{
    public function __construct(
        private readonly WarehouseRepository $warehouseRepository,
    ) {
    }

    public function list(): Collection
    {
        return $this->warehouseRepository->getAll();
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function create(array $payload): Warehouse
    {
        $payload['code'] = strtoupper((string) $payload['code']);

        return $this->warehouseRepository->create($payload);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function update(Warehouse $warehouse, array $payload): Warehouse
    {
        $payload['code'] = strtoupper((string) $payload['code']);

        return $this->warehouseRepository->update($warehouse, $payload);
    }

    public function delete(Warehouse $warehouse): void
    {
        $this->warehouseRepository->delete($warehouse);
    }
}
