<?php

namespace App\Http\Controllers;

use App\Http\Requests\Customer\StoreCustomerRequest;
use App\Http\Requests\Customer\UpdateCustomerRequest;
use App\Models\Customer;
use App\Services\CustomerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    /**
     * Inject CustomerService to keep the controller thin and focused on HTTP concerns.
     */
    public function __construct(
        private CustomerService $customerService
    ) {}

    /**
     * Display a paginated and filterable list of customers.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $statusInput = $request->string('status')->toString();
        $status = in_array($statusInput, ['active', 'inactive'], true) ? $statusInput : null;

        $customers = $this->customerService->listCustomers($search ?: null, $status);
        $stats = $this->customerService->getSummaryStats();

        return view('customers.index', compact('customers', 'stats', 'search', 'status'));
    }

    /**
     * Show the form for creating a new customer.
     */
    public function create(): View
    {
        return view('customers.create');
    }

    /**
     * Store a newly registered customer.
     */
    public function store(StoreCustomerRequest $request): RedirectResponse
    {
        $customer = $this->customerService->createCustomer($request->validated());

        return redirect()
            ->route('customers.index')
            ->with('status', "Customer '{$customer->name}' registered successfully.");
    }

    /**
     * Show the form for editing the specified customer.
     */
    public function edit(Customer $customer): View
    {
        return view('customers.edit', compact('customer'));
    }

    /**
     * Update the specified customer record.
     */
    public function update(UpdateCustomerRequest $request, Customer $customer): RedirectResponse
    {
        $this->customerService->updateCustomer($customer, $request->validated());

        return redirect()
            ->route('customers.index')
            ->with('status', "Customer '{$customer->name}' updated successfully.");
    }

    /**
     * Remove the specified customer record from storage.
     * Note: Apply the 'admin' middleware to this route if deletion should be Admin-only.
     */
    public function destroy(Customer $customer): RedirectResponse
    {
        $name = $customer->name;
        $this->customerService->deleteCustomer($customer);

        return redirect()
            ->route('customers.index')
            ->with('status', "Customer '{$name}' deleted successfully.");
    }
}