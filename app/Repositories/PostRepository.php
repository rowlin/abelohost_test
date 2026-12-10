<?php

declare(strict_types=1);

namespace Repositories;

use Interfaces\PostRepositoryInterface;
use Core\Interfaces\DbInterface;
use DateTimeImmutable;
use Models\Category;
use Models\Post;

final class PostRepository implements PostRepositoryInterface
{
    public function __construct(private readonly DbInterface $db)
    {
    }

    public function latestByCategory(int $categoryId, int $limit): array
    {
        return $this->selectByCategory($categoryId, 'date', max(1, $limit), 0);
    }

    public function paginateByCategory(int $categoryId, string $sort, int $limit, int $offset): array
    {
        return $this->selectByCategory($categoryId, $sort, max(1, $limit), max(0, $offset));
    }

    public function countByCategory(int $categoryId): int
    {
        $row = $this->db->selectOne(
            'SELECT COUNT(*) AS total FROM post_category WHERE category_id = :category_id',
            ['category_id' => $categoryId]
        );

        return (int) ($row['total'] ?? 0);
    }

    public function findById(int $id): ?Post
    {
        $row = $this->db->selectOne(
            'SELECT id, title, description, content, image, views, created_at FROM posts WHERE id = :id',
            ['id' => $id]
        );

        return $row === null ? null : $this->mapPost($row);
    }

    public function tryRegisterView(int $postId, string $ip): bool
    {
        return $this->db->transaction(function () use ($postId, $ip): bool {
            $inserted = $this->db->execute(
                'INSERT IGNORE INTO post_views (post_id, ip, viewed_at) VALUES (:post_id, :ip, NOW())',
                ['post_id' => $postId, 'ip' => $ip]
            );

            if ($inserted === 0) {
                return false;
            }

            $this->db->execute(
                'UPDATE posts SET views = views + 1 WHERE id = :id',
                ['id' => $postId]
            );

            return true;
        });
    }

    public function categoriesByPost(int $postId): array
    {
        $rows = $this->db->select(
            'SELECT c.id, c.title, c.description
             FROM categories c
             INNER JOIN post_category pc ON pc.category_id = c.id
             WHERE pc.post_id = :post_id
             ORDER BY c.title',
            ['post_id' => $postId]
        );

        return array_map([$this, 'mapCategory'], $rows);
    }

    public function similarById(int $postId, int $limit): array
    {
        $categoryIds = array_map(
            static fn (array $row): int => (int) $row['category_id'],
            $this->db->select(
                'SELECT category_id FROM post_category WHERE post_id = :post_id',
                ['post_id' => $postId]
            )
        );

        if ($categoryIds === []) {
            return [];
        }

        // DISTINCT keeps a post that shares two categories with the current one from appearing twice.
        $placeholders = implode(',', array_fill(0, count($categoryIds), '?'));
        $query = 'SELECT DISTINCT p.id, p.title, p.description, p.content, p.image, p.views, p.created_at
                  FROM posts p
                  INNER JOIN post_category pc ON pc.post_id = p.id
                  WHERE pc.category_id IN (' . $placeholders . ')
                  AND p.id <> ?
                  ORDER BY p.created_at DESC, p.id DESC
                  LIMIT ' . max(1, $limit);

        return array_map([$this, 'mapPost'], $this->db->select($query, [...$categoryIds, $postId]));
    }

    private function selectByCategory(int $categoryId, string $sort, int $limit, int $offset): array
    {
        $orderBy = $sort === 'views'
            ? 'p.views DESC, p.id DESC'
            : 'p.created_at DESC, p.id DESC';

        // LIMIT/OFFSET cannot be string-bound parameters with native prepares, so cast them in SQL.
        $query = 'SELECT p.id, p.title, p.description, p.content, p.image, p.views, p.created_at
                  FROM posts p
                  INNER JOIN post_category pc ON pc.post_id = p.id
                  WHERE pc.category_id = :category_id
                  ORDER BY ' . $orderBy . '
                  LIMIT ' . $limit . ' OFFSET ' . $offset;

        return array_map([$this, 'mapPost'], $this->db->select($query, ['category_id' => $categoryId]));
    }

    private function mapPost(array $row): Post
    {
        return new Post(
            (int) $row['id'],
            $row['title'],
            $row['description'],
            $row['content'],
            $row['image'],
            (int) $row['views'],
            new DateTimeImmutable($row['created_at']),
        );
    }

    private function mapCategory(array $row): Category
    {
        return new Category(
            (int) $row['id'],
            $row['title'],
            $row['description'],
        );
    }
}
