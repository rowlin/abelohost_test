<?php

declare(strict_types=1);

namespace Services;

use Interfaces\PostRepositoryInterface;
use Interfaces\PostServiceInterface;

final class PostService implements PostServiceInterface
{
    public const SORT_DATE = 'date';

    public const SORT_VIEWS = 'views';

    public const PER_PAGE = 5;

    private const DEFAULT_LIMIT = 3;

    public function __construct(private readonly PostRepositoryInterface $posts)
    {
    }

    public function getLatestForCategory(int $categoryId, int $limit = self::DEFAULT_LIMIT): array
    {
        return $this->posts->latestByCategory($categoryId, max(1, $limit));
    }

    public function getPaginatedForCategory(int $categoryId, string $sort, int $page): array
    {
        $sort = in_array($sort, [self::SORT_DATE, self::SORT_VIEWS], true) ? $sort : self::SORT_DATE;
        $perPage = self::PER_PAGE;

        $total = $this->posts->countByCategory($categoryId);
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min(max(1, $page), $pages);

        return [
            'posts' => $this->posts->paginateByCategory($categoryId, $sort, $perPage, ($page - 1) * $perPage),
            'total' => $total,
            'page' => $page,
            'pages' => $pages,
            'perPage' => $perPage,
            'sort' => $sort,
        ];
    }
}
