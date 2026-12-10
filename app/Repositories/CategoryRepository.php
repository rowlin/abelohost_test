<?php

declare(strict_types=1);

namespace Repositories;

use Interfaces\CategoryRepositoryInterface;
use Core\Interfaces\DbInterface;
use Models\Category;

final class CategoryRepository implements CategoryRepositoryInterface
{
    public function __construct(private readonly DbInterface $db)
    {
    }

    public function allWithPosts(): array
    {
        $rows = $this->db->select(
            'SELECT DISTINCT c.id, c.title, c.description
             FROM categories c
             INNER JOIN post_category pc ON pc.category_id = c.id
             ORDER BY c.title'
        );

        return array_map([$this, 'mapCategory'], $rows);
    }

    public function findById(int $id): ?Category
    {
        $row = $this->db->selectOne(
            'SELECT id, title, description FROM categories WHERE id = :id',
            ['id' => $id]
        );

        return $row === null ? null : $this->mapCategory($row);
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
