<?php

namespace App\Services;

use App\Models\Customer;
use App\Repositories\Contracts\CustomerRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;

class CustomerService
{
    /**
     * Inject the repository contract to enforce the Dependency Inversion Principle (DIP).
     */
    public function __construct(
        private CustomerRepositoryInterface $customerRepository
    ) {}

    /**
     * Fetch a filtered and paginated list of customers.
     */
    public function listCustomers(?string $search = null, ?string $status = null): LengthAwarePaginator
    {
        return $this->customerRepository->paginateWithFilters($search, $status, 10);
    }

    /**
     * Retrieve summary counts and loyalty point totals.
     *
     * @return array{total: int, active: int, inactive: int, total_points: int}
     */
    public function getSummaryStats(): array
    {
        return $this->customerRepository->getSummaryStats();
    }

    /**
     * Create a new customer with normalized input data.
     */
    public function createCustomer(array $data): Customer
    {
       $payload = $this->preparePayload($data);
    $payload['created_by'] = Auth::id();

    return $this->customerRepository->create($payload);
    }

    /**
     * Update an existing customer with normalized input data.
     */
    public function updateCustomer(Customer $customer, array $data): bool
    {
        return $this->customerRepository->update($customer, $this->preparePayload($data));
    }

    /**
     * Delete the given customer record.
     */
    public function deleteCustomer(Customer $customer): bool
    {
        return $this->customerRepository->delete($customer);
    }

    /**
     * Normalize validated request data before persistence (DRY).
     */
    private function preparePayload(array $data): array
    {
        return [
            'name'           => trim($data['name']),
            'phone'          => trim($data['phone']),
            'email'          => filled($data['email'] ?? null) ? strtolower(trim($data['email'])) : null,
            'address'        => filled($data['address'] ?? null) ? trim($data['address']) : null,
            'loyalty_points' => (int) ($data['loyalty_points'] ?? 0),
            'is_active'      => (bool) $data['is_active'],
        ];
    }
}