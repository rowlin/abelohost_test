<?php

declare(strict_types=1);

namespace Services;

use Interfaces\CategoryRepositoryInterface;
use Interfaces\CategoryServiceInterface;
use Models\Category;

final class CategoryService implements CategoryServiceInterface
{
    public function __construct(private readonly CategoryRepositoryInterface $categories)
    {
    }

    public function getAllWithPosts(): array
    {
        return $this->categories->allWithPosts();
    }

    public function getById(int $id): ?Category
    {
        return $this->categories->findById($id);
    }
}
