<?php

declare(strict_types=1);

namespace Contracts;

use Models\Post;

interface PostRepositoryInterface
{
    /**
     * @return Post[]
     */
    public function latestByCategory(int $categoryId, int $limit): array;
}
