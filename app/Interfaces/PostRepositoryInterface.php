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
    public function paginateByCategory(int $categoryId, string $sort, int $limit, int $offset): array;

    public function countByCategory(int $categoryId): int;
}
