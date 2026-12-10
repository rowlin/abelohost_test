<?php

declare(strict_types=1);

namespace Interfaces;

use Models\Category;

interface CategoryServiceInterface
{
    /**
     * Categories that contain at least one post.
     *
     * @return Category[]
     */
    public function getAllWithPosts(): array;

    public function getById(int $id): ?Category;
}
