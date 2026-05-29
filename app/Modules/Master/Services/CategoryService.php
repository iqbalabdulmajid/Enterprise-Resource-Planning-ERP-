<?php

namespace App\Modules\Master\Services;

use App\Modules\Master\Models\Category;
use App\Modules\Master\Repositories\CategoryRepository;
use Illuminate\Database\Eloquent\Collection;

class CategoryService
{
    public function __construct(
        private readonly CategoryRepository $categoryRepository,
    ) {
    }

    public function list(): Collection
    {
        return $this->categoryRepository->getAll();
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function create(array $payload): Category
    {
        $payload['code'] = strtoupper((string) $payload['code']);

        return $this->categoryRepository->create($payload);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function update(Category $category, array $payload): Category
    {
        $payload['code'] = strtoupper((string) $payload['code']);

        return $this->categoryRepository->update($category, $payload);
    }

    public function delete(Category $category): void
    {
        $this->categoryRepository->delete($category);
    }
}
