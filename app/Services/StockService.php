<?php

namespace App\Services;

use App\Models\Stock;
use App\Repositories\Contracts\StockRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;

class StockService
{
    /**
     * Inject the repository contract to enforce the Dependency Inversion Principle (DIP).
     */
    public function __construct(
        private StockRepositoryInterface $stockRepository
    ) {}

    /**
     * Fetch a filtered and paginated list of stock items.
     */
    public function listStocks(
        ?string $search = null,
        ?string $category = null,
        ?string $status = null
    ): LengthAwarePaginator {
        return $this->stockRepository->paginateWithFilters($search, $category, $status, 10);
    }

    /**
     * Retrieve summary counts for the stock overview cards.
     *
     * @return array{total: int, in_stock: int, low_stock: int, out_of_stock: int}
     */
    public function getSummaryStats(): array
    {
        return $this->stockRepository->getSummaryStats();
    }

    /**
     * Create a new stock item with normalized input data.
     */
  public function createStock(array $data): Stock
{
    $payload = $this->preparePayload($data);
    $payload['created_by'] = Auth::id();

    return $this->stockRepository->create($payload);
}

    /**
     * Update an existing stock item with normalized input data.
     */
    public function updateStock(Stock $stock, array $data): bool
    {
        return $this->stockRepository->update($stock, $this->preparePayload($data));
    }

    /**
     * Delete the given stock item.
     */
    public function deleteStock(Stock $stock): bool
    {
        return $this->stockRepository->delete($stock);
    }

    /**
     * Normalize validated request data before persistence (DRY).
     */
    private function preparePayload(array $data): array
    {
        return [
            'sku'           => strtoupper(trim($data['sku'])),
            'name'          => trim($data['name']),
            'category'      => $data['category'],
            'unit'          => $data['unit'],
            'cost_price'    => (float) $data['cost_price'],
            'unit_price'    => (float) $data['unit_price'],
            'quantity'      => (int) $data['quantity'],
            'reorder_level' => (int) $data['reorder_level'],
            'expiry_date'   => $data['expiry_date'] ?? null,
            'is_active'     => (bool) $data['is_active'],
        ];
    }
}