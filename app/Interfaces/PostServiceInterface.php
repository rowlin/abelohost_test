<?php

declare(strict_types=1);

namespace Interfaces;

use Models\Post;

interface PostServiceInterface
{
    /**
     * @return Post[]
     */
    public function getLatestForCategory(int $categoryId, int $limit = 3): array;

    /**
     * @return array{posts: Post[], total: int, page: int, pages: int, perPage: int, sort: string}
     */
    public function getPaginatedForCategory(int $categoryId, string $sort, int $page): array;
}
