<?php

namespace App\Repositories\Contracts;

use App\Models\Stock;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface StockRepositoryInterface
{
    /**
     * Retrieve a paginated list of stock items matching optional filters.
     */
    public function paginateWithFilters(
        ?string $search = null,
        ?string $category = null,
        ?string $status = null,
        int $perPage = 10
    ): LengthAwarePaginator;

    /**
     * Return aggregate inventory counts for summary dashboard cards.
     *
     * @return array{total: int, in_stock: int, low_stock: int, out_of_stock: int}
     */
    public function getSummaryStats(): array;

    /**
     * Find a stock item by its primary key.
     */
    public function findById(int $id): ?Stock;

    /**
     * Persist a new stock record.
     */
    public function create(array $data): Stock;

    /**
     * Update an existing stock record.
     */
    public function update(Stock $stock, array $data): bool;

    /**
     * Delete a stock record from storage.
     */
    public function delete(Stock $stock): bool;
}