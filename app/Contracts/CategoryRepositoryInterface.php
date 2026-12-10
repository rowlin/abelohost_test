<?php

declare(strict_types=1);

namespace Contracts;

use Models\Category;

interface CategoryRepositoryInterface
{
    /**
     * @return Category[]
     */
    public function allWithPosts(): array;
}
