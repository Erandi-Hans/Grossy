<?php

namespace App\Repositories\Contracts;

use App\Models\Customer;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface CustomerRepositoryInterface
{
    /**
     * Retrieve a paginated list of customers matching optional filters.
     */
    public function paginateWithFilters(
        ?string $search = null,
        ?string $status = null,
        int $perPage = 10
    ): LengthAwarePaginator;

    /**
     * Return aggregate customer counts and total loyalty points for summary cards.
     *
     * @return array{total: int, active: int, inactive: int, total_points: int}
     */
    public function getSummaryStats(): array;

    /**
     * Find a customer by its primary key.
     */
    public function findById(int $id): ?Customer;

    /**
     * Persist a new customer record.
     */
    public function create(array $data): Customer;

    /**
     * Update an existing customer record.
     */
    public function update(Customer $customer, array $data): bool;

    /**
     * Delete a customer record from storage.
     */
    public function delete(Customer $customer): bool;
}