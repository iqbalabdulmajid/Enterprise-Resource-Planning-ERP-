<?php

namespace App\Modules\Master\Services;

use App\Modules\Master\Models\Product;
use App\Modules\Master\Repositories\ProductRepository;
use Illuminate\Database\Eloquent\Collection;

class ProductService
{
    public function __construct(
        private readonly ProductRepository $productRepository,
    ) {
    }

    public function list(): Collection
    {
        return $this->productRepository->getAll();
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function create(array $payload): Product
    {
        $payload['code'] = strtoupper((string) $payload['code']);

        return $this->productRepository->create($payload);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function update(Product $product, array $payload): Product
    {
        $payload['code'] = strtoupper((string) $payload['code']);

        return $this->productRepository->update($product, $payload);
    }

    public function delete(Product $product): void
    {
        $this->productRepository->delete($product);
    }
}
