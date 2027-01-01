<?php

namespace App\Http\Controllers;

use App\Http\Requests\Stock\StoreStockRequest;
use App\Http\Requests\Stock\UpdateStockRequest;
use App\Models\Stock;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockController extends Controller
{
    /**
     * Inject StockService to keep the controller thin and focused on HTTP concerns.
     */
    public function __construct(
        private StockService $stockService
    ) {}

    /**
     * Display a paginated and filterable list of stock items.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $categoryInput = $request->string('category')->toString();
        $category = in_array($categoryInput, Stock::CATEGORIES, true) ? $categoryInput : null;

        $statusInput = $request->string('status')->toString();
        $allowedStatuses = ['in_stock', 'low_stock', 'out_of_stock'];
        $status = in_array($statusInput, $allowedStatuses, true) ? $statusInput : null;

        $stocks = $this->stockService->listStocks($search ?: null, $category, $status);
        $stats = $this->stockService->getSummaryStats();

        return view('stocks.index', compact('stocks', 'stats', 'search', 'category', 'status'));
    }

    /**
     * Show the form for creating a new stock item.
     */
    public function create(): View
    {
        return view('stocks.create');
    }

    /**
     * Store a newly created stock item.
     */
    public function store(StoreStockRequest $request): RedirectResponse
    {
        $stock = $this->stockService->createStock($request->validated());

        return redirect()
            ->route('stocks.index')
            ->with('status', "Stock item '{$stock->name}' added successfully.");
    }

    /**
     * Show the form for editing the specified stock item.
     */
    public function edit(Stock $stock): View
    {
        return view('stocks.edit', compact('stock'));
    }

    /**
     * Update the specified stock item.
     */
    public function update(UpdateStockRequest $request, Stock $stock): RedirectResponse
    {
        $this->stockService->updateStock($stock, $request->validated());

        return redirect()
            ->route('stocks.index')
            ->with('status', "Stock item '{$stock->name}' updated successfully.");
    }

    /**
     * Remove the specified stock item from storage.
     * Note: Apply the 'admin' middleware to this route if deletion should be Admin-only.
     */
    public function destroy(Stock $stock): RedirectResponse
    {
        $name = $stock->name;
        $this->stockService->deleteStock($stock);

        return redirect()
            ->route('stocks.index')
            ->with('status', "Stock item '{$name}' deleted successfully.");
    }
}