<?php

declare(strict_types=1);

namespace Interfaces;

use Models\Post;

interface PostRepositoryInterface
{
    /**
     * @return Post[]
     */
    public function latestByCategory(int $categoryId, int $limit): array;

    /**
     * @return Post[]
     */
    public function allByCategory(int $categoryId): array;
}
