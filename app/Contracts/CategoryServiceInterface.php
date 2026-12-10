<?php

declare(strict_types=1);

namespace Contracts;

use Models\Category;

interface CategoryServiceInterface
{
    /**
     * Categories that contain at least one post.
     *
     * @return Category[]
     */
    public function getAllWithPosts(): array;
}
