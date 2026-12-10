<?php

declare(strict_types=1);

namespace Services;

use Interfaces\CategoryRepositoryInterface;
use Interfaces\CategoryServiceInterface;

final class CategoryService implements CategoryServiceInterface
{
    public function __construct(private readonly CategoryRepositoryInterface $categories)
    {
    }

    public function getAllWithPosts(): array
    {
        return $this->categories->allWithPosts();
    }
}
