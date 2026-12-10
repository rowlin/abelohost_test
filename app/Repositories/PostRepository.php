<?php

declare(strict_types=1);

namespace Repositories;

use Interfaces\PostRepositoryInterface;
use Core\Interfaces\DbInterface;
use DateTimeImmutable;
use Models\Post;

final class PostRepository implements PostRepositoryInterface
{
    public function __construct(private readonly DbInterface $db)
    {
    }

    public function latestByCategory(int $categoryId, int $limit): array
    {
        return $this->selectByCategory($categoryId, max(1, $limit));
    }

    public function allByCategory(int $categoryId): array
    {
        return $this->selectByCategory($categoryId, null);
    }

    private function selectByCategory(int $categoryId, ?int $limit): array
    {
        $query = 'SELECT p.id, p.title, p.description, p.content, p.image, p.views, p.created_at
                  FROM posts p
                  INNER JOIN post_category pc ON pc.post_id = p.id
                  WHERE pc.category_id = :category_id
                  ORDER BY p.created_at DESC, p.id DESC';

        // LIMIT cannot be a string-bound parameter with native prepares, so cast it in SQL.
        if ($limit !== null) {
            $query .= ' LIMIT ' . $limit;
        }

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
}
