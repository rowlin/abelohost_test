<?php

declare(strict_types=1);

namespace Services;

use Contracts\PostRepositoryInterface;
use Contracts\PostServiceInterface;

final class PostService implements PostServiceInterface
{
    private const DEFAULT_LIMIT = 3;

    public function __construct(private readonly PostRepositoryInterface $posts)
    {
    }

    public function getLatestForCategory(int $categoryId, int $limit = self::DEFAULT_LIMIT): array
    {
        return $this->posts->latestByCategory($categoryId, max(1, $limit));
    }
}
