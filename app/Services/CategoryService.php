<?php

namespace App\Services;

use App\Models\Category;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use DomainException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CategoryService
{
    public function __construct(
        private readonly CategoryRepositoryInterface $categoryRepository
    ) {}

    public function getPaginatedCategories(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        return $this->categoryRepository->paginate($filters, $perPage);
    }

    public function getActiveCategories(): Collection
    {
        return $this->categoryRepository->allActive();
    }

    public function getFilterCategories(): Collection
    {
        return $this->categoryRepository->allForFilter();
    }

    public function getSummaryStats(): array
    {
        return $this->categoryRepository->getSummaryStats();
    }

    public function createCategory(array $data): Category
    {
        $payload = $this->preparePayload($data);
        $payload['created_by'] = Auth::id();

        return $this->categoryRepository->create($payload);
    }

    public function updateCategory(Category $category, array $data): Category
    {
        $payload = $this->preparePayload($data);

        return $this->categoryRepository->update($category, $payload);
    }

    /**
     * Prevent deleting categories that are still referenced by stock items.
     */
    public function deleteCategory(Category $category): void
    {
        $linkedCount = $category->stocks()->count();

        if ($linkedCount > 0) {
            throw new DomainException(
                "Cannot delete \"{$category->name}\" because {$linkedCount} stock item(s) belong to it. Deactivate it or reassign those items first."
            );
        }

        $this->categoryRepository->delete($category);
    }

    private function preparePayload(array $data): array
    {
        $name = trim((string) $data['name']);
        $description = isset($data['description']) ? trim((string) $data['description']) : null;

        return [
            'name'        => $name,
            'slug'        => Str::slug($name),
            'description' => $description !== '' ? $description : null,
            'is_active'   => (bool) ($data['is_active'] ?? true),
        ];
    }
}