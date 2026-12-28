<?php

namespace App\Repositories\Eloquent;

use App\Models\Stock;
use App\Repositories\Contracts\StockRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class StockRepository implements StockRepositoryInterface
{
    /**
     * Retrieve a paginated list of stock items with search, category, and stock-level filters.
     */
    public function paginateWithFilters(
        ?string $search = null,
        ?int $categoryId = null,
        ?string $status = null,
        int $perPage = 10
    ): LengthAwarePaginator {
        return Stock::query()
            ->with('category')
            // Group OR conditions so they do not override category or status filters.
            ->when(filled($search), function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                             ->orWhere('sku', 'like', "%{$search}%")
                             ->orWhereHas('category', fn ($cq) => $cq->where('name', 'like', "%{$search}%"));
                });
            })
            ->when(! empty($categoryId), fn ($q) => $q->where('category_id', $categoryId))
            ->when($status === 'in_stock', fn ($query) => $query->whereColumn('quantity', '>', 'reorder_level'))
            ->when($status === 'low_stock', function ($query) {
                $query->where('quantity', '>', 0)
                      ->whereColumn('quantity', '<=', 'reorder_level');
            })
            ->when($status === 'out_of_stock', fn ($query) => $query->where('quantity', '<=', 0))
            ->orderByDesc('updated_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Calculate inventory summary counts across all stock records.
     *
     * @return array{total: int, in_stock: int, low_stock: int, out_of_stock: int}
     */
    public function getSummaryStats(): array
    {
        return [
            'total'        => Stock::count(),
            'in_stock'     => Stock::whereColumn('quantity', '>', 'reorder_level')->count(),
            'low_stock'    => Stock::where('quantity', '>', 0)->whereColumn('quantity', '<=', 'reorder_level')->count(),
            'out_of_stock' => Stock::where('quantity', '<=', 0)->count(),
        ];
    }

    /**
     * Find a stock item by its primary key.
     */
    public function findById(int $id): ?Stock
    {
        return Stock::with('category')->find($id);
    }

    /**
     * Create a new stock record in the database.
     */
    public function create(array $data): Stock
    {
        return Stock::create($data);
    }

    /**
     * Update an existing stock record.
     */
    public function update(Stock $stock, array $data): bool
    {
        return $stock->update($data);
    }

    /**
     * Remove a stock record from the database.
     */
    public function delete(Stock $stock): bool
    {
        return (bool) $stock->delete();
    }
}