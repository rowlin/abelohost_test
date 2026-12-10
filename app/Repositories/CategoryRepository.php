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

        return array_map(
            static fn (array $row): Category => new Category(
                (int) $row['id'],
                $row['title'],
                $row['description'],
            ),
            $rows
        );
    }
}
