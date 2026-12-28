<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Defense in depth alongside the 'admin' route middleware.
        return $this->user()?->role === 'admin';
    }

    protected function prepareForValidation(): void
    {
        $rawName = $this->input('name');
        $name = is_string($rawName)
            ? trim(preg_replace('/\s+/', ' ', $rawName) ?? $rawName)
            : $rawName;

        $description = $this->input('description');

        $this->merge([
            'name'        => $name,
            'slug'        => is_string($name) && $name !== '' ? Str::slug($name) : null,
            'description' => is_string($description) ? trim($description) : $description,
            'is_active'   => $this->boolean('is_active'),
        ]);
    }

    public function rules(): array
    {
        return [
            'name'        => ['required', 'string', 'max:100', 'unique:categories,name'],
            'slug'        => ['required', 'string', 'max:120', 'unique:categories,slug'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active'   => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'slug.required' => 'Category name must contain letters or numbers.',
            'slug.unique'   => 'A category with a similar name already exists.',
        ];
    }
}