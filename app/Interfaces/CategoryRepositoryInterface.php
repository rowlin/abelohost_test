<?php

declare(strict_types=1);

namespace Interfaces;

use Models\Category;

interface CategoryRepositoryInterface
{
    /**
     * @return Category[]
     */
    public function allWithPosts(): array;

    public function findById(int $id): ?Category;
}
