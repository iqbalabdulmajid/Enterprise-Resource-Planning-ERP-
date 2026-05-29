<?php

namespace App\Modules\Master\Services;

use App\Modules\Master\Models\Customer;
use App\Modules\Master\Repositories\CustomerRepository;
use Illuminate\Database\Eloquent\Collection;

class CustomerService
{
    public function __construct(
        private readonly CustomerRepository $customerRepository,
    ) {
    }

    public function list(): Collection
    {
        return $this->customerRepository->getAll();
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function create(array $payload): Customer
    {
        $payload['code'] = strtoupper((string) $payload['code']);

        return $this->customerRepository->create($payload);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function update(Customer $customer, array $payload): Customer
    {
        $payload['code'] = strtoupper((string) $payload['code']);

        return $this->customerRepository->update($customer, $payload);
    }

    public function delete(Customer $customer): void
    {
        $this->customerRepository->delete($customer);
    }
}
