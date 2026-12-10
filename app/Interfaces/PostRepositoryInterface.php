<?php

declare(strict_types=1);

namespace Interfaces;

use Models\Category;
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

    public function findById(int $id): ?Post;

    public function tryRegisterView(int $postId, string $ip): bool;

    /**
     * @return Category[]
     */
    public function categoriesByPost(int $postId): array;

    /**
     * @return Post[]
     */
    public function similarById(int $postId, int $limit): array;
}
