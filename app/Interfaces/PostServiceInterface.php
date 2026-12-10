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
}
