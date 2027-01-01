<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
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
        $category = $this->route('category');

        return [
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'name')->ignore($category),
            ],
            'slug' => [
                'required',
                'string',
                'max:120',
                Rule::unique('categories', 'slug')->ignore($category),
            ],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active'   => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'slug.required' => 'Category name must contain letters or numbers.',
            'slug.unique'   => 'Another category with a similar name already exists.',
        ];
    }
}