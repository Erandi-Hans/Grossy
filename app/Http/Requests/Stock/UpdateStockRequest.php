<?php

namespace App\Http\Requests\Stock;

use App\Models\Stock;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStockRequest extends FormRequest
{
    /**
     * Authorize any authenticated POS user to update stock items.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Normalize fields prior to validation (uppercase SKU and boolean checkbox).
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'sku'       => strtoupper(trim((string) $this->input('sku'))),
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    /**
     * Get the validation rules that apply to updating an existing stock item.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $routeStock = $this->route('stock');
        $stockId = $routeStock instanceof Stock ? $routeStock->id : $routeStock;

        return [
            'sku'           => ['required', 'string', 'max:50', Rule::unique('stocks', 'sku')->ignore($stockId)],
            'name'          => ['required', 'string', 'max:255'],
            'category'      => ['required', 'string', Rule::in(Stock::CATEGORIES)],
            'unit'          => ['required', 'string', Rule::in(Stock::UNITS)],
            'cost_price'    => ['required', 'numeric', 'min:0', 'max:9999999.99'],
            'unit_price'    => ['required', 'numeric', 'min:0', 'max:9999999.99'],
            'quantity'      => ['required', 'integer', 'min:0'],
            'reorder_level' => ['required', 'integer', 'min:0'],
            'expiry_date'   => ['nullable', 'date'],
            'is_active'     => ['required', 'boolean'],
        ];
    }

    /**
     * Custom validation feedback messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'sku.unique'  => 'This SKU code is already assigned to another stock item.',
            'category.in' => 'Please select a valid product category.',
            'unit.in'     => 'Please select a valid unit of measurement.',
        ];
    }
}