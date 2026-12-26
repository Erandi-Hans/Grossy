<?php

namespace App\Repositories\Eloquent;

use App\Models\Customer;
use App\Repositories\Contracts\CustomerRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CustomerRepository implements CustomerRepositoryInterface
{
    /**
     * Retrieve a paginated list of customers with search and active-status filters.
     */
    public function paginateWithFilters(
        ?string $search = null,
        ?string $status = null,
        int $perPage = 10
    ): LengthAwarePaginator {
        return Customer::query()
            // Group OR conditions so they do not override the status filter.
            ->when(filled($search), function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                             ->orWhere('phone', 'like', "%{$search}%")
                             ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($status === 'active', fn ($query) => $query->where('is_active', true))
            ->when($status === 'inactive', fn ($query) => $query->where('is_active', false))
            ->orderByDesc('created_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Calculate customer summary metrics for overview cards.
     *
     * @return array{total: int, active: int, inactive: int, total_points: int}
     */
    public function getSummaryStats(): array
    {
        return [
            'total'        => Customer::count(),
            'active'       => Customer::where('is_active', true)->count(),
            'inactive'     => Customer::where('is_active', false)->count(),
            'total_points' => (int) Customer::sum('loyalty_points'),
        ];
    }

    /**
     * Find a customer by its primary key.
     */
    public function findById(int $id): ?Customer
    {
        return Customer::find($id);
    }

    /**
     * Create a new customer record in the database.
     */
    public function create(array $data): Customer
    {
        return Customer::create($data);
    }

    /**
     * Update an existing customer record.
     */
    public function update(Customer $customer, array $data): bool
    {
        return $customer->update($data);
    }

    /**
     * Remove a customer record from the database.
     */
    public function delete(Customer $customer): bool
    {
        return (bool) $customer->delete();
    }
}