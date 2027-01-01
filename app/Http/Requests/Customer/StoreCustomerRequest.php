<?php

namespace App\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;

class StoreCustomerRequest extends FormRequest
{
    /**
     * Authorize any authenticated POS user to register customers.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Normalize phone whitespace and checkbox boolean before validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'phone'     => trim((string) $this->input('phone')),
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    /**
     * Get the validation rules that apply to creating a customer.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name'           => ['required', 'string', 'max:255'],
            'phone'          => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s()]{7,20}$/', 'unique:customers,phone'],
            'email'          => ['nullable', 'string', 'lowercase', 'email', 'max:255', 'unique:customers,email'],
            'address'        => ['nullable', 'string', 'max:1000'],
            'loyalty_points' => ['nullable', 'integer', 'min:0'],
            'is_active'      => ['required', 'boolean'],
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
            'phone.regex'  => 'Please enter a valid contact phone number (7 to 20 digits/symbols).',
            'phone.unique' => 'A customer with this phone number is already registered.',
            'email.unique' => 'A customer with this email address is already registered.',
        ];
    }
}