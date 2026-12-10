<?php

declare(strict_types=1);

namespace Database\Seeders;

use Core\Interfaces\DbInterface;
use Database\Factories\CategoryFactory;
use Database\Factories\PostFactory;

final class DatabaseSeeder
{
    private const SECOND_CATEGORY_CHANCE = 5;

    public function __construct(
        private readonly DbInterface $db,
        private readonly CategoryFactory $categoryFactory,
        private readonly PostFactory $postFactory,
    ) {
    }

    /**
     * @return array{categories: int, posts: int}
     */
    public function run(int $categoryCount, int $postCount, bool $fresh = false): array
    {
        $this->db->transaction(function () use ($categoryCount, $postCount, $fresh): void {
            if ($fresh) {
                $this->db->execute('DELETE FROM post_category');
                $this->db->execute('DELETE FROM posts');
                $this->db->execute('DELETE FROM categories');
            }

            $categoryIds = [];
            for ($i = 1; $i <= $categoryCount; $i++) {
                $categoryIds[] = $this->db->insert(
                    'INSERT INTO categories (title, description) VALUES (:title, :description)',
                    $this->categoryFactory->make($i)
                );
            }

            for ($i = 1; $i <= $postCount; $i++) {
                $postId = $this->db->insert(
                    'INSERT INTO posts (title, description, content, image, views, created_at)
                     VALUES (:title, :description, :content, :image, :views, :created_at)',
                    $this->postFactory->make($i)
                );

                $primaryCategoryId = $categoryIds[($i - 1) % $categoryCount];
                $this->attach($postId, $primaryCategoryId);

                if (random_int(1, self::SECOND_CATEGORY_CHANCE) === 1) {
                    $secondCategoryId = $categoryIds[array_rand($categoryIds)];
                    if ($secondCategoryId !== $primaryCategoryId) {
                        $this->attach($postId, $secondCategoryId);
                    }
                }
            }
        });

        return ['categories' => $categoryCount, 'posts' => $postCount];
    }

    private function attach(int $postId, int $categoryId): void
    {
        $this->db->execute(
            'INSERT INTO post_category (post_id, category_id) VALUES (:post_id, :category_id)',
            ['post_id' => $postId, 'category_id' => $categoryId]
        );
    }
}
