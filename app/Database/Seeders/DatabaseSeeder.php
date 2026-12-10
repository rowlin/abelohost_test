<?php

declare(strict_types=1);

namespace Database\Seeders;

use Core\Interfaces\DbInterface;
use Database\Factories\CategoryFactory;
use Database\Factories\PostFactory;

final class DatabaseSeeder
{
    public const MIN_POSTS_PER_CATEGORY = 5;

    public const MAX_POSTS_PER_CATEGORY = 12;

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
        $minPosts = $categoryCount * self::MIN_POSTS_PER_CATEGORY;
        $maxPosts = $categoryCount * self::MAX_POSTS_PER_CATEGORY;
        if ($postCount < $minPosts || $postCount > $maxPosts) {
            throw new \InvalidArgumentException(
                "With {$categoryCount} categories, posts must be between {$minPosts} and {$maxPosts}."
            );
        }

        if ($fresh) {
            $this->db->execute('SET FOREIGN_KEY_CHECKS = 0');
            $this->db->execute('TRUNCATE TABLE post_views');
            $this->db->execute('TRUNCATE TABLE post_category');
            $this->db->execute('TRUNCATE TABLE posts');
            $this->db->execute('TRUNCATE TABLE categories');
            $this->db->execute('SET FOREIGN_KEY_CHECKS = 1');
        }

        $this->db->transaction(function () use ($categoryCount, $postCount): void {
            $categoryIds = [];
            for ($i = 1; $i <= $categoryCount; $i++) {
                $categoryIds[] = $this->db->insert(
                    'INSERT INTO categories (title, description) VALUES (:title, :description)',
                    $this->categoryFactory->make($i)
                );
            }

            /** @var array<int, int> $linksPerCategory */
            $linksPerCategory = array_fill_keys($categoryIds, 0);
            $postIds = [];
            $primaryCategoryIds = [];

            for ($i = 1; $i <= $postCount; $i++) {
                $postId = $this->db->insert(
                    'INSERT INTO posts (title, description, content, image, views, created_at)
                     VALUES (:title, :description, :content, :image, :views, :created_at)',
                    $this->postFactory->make($i)
                );

                $primaryCategoryId = $categoryIds[($i - 1) % $categoryCount];
                $this->attach($postId, $primaryCategoryId);

                $linksPerCategory[$primaryCategoryId]++;
                $postIds[] = $postId;
                $primaryCategoryIds[] = $primaryCategoryId;
            }

            foreach ($postIds as $index => $postId) {
                if (random_int(1, self::SECOND_CATEGORY_CHANCE) !== 1) {
                    continue;
                }

                $primaryCategoryId = $primaryCategoryIds[$index];
                $candidates = array_values(array_filter(
                    $categoryIds,
                    static fn (int $categoryId): bool => $categoryId !== $primaryCategoryId
                        && $linksPerCategory[$categoryId] < self::MAX_POSTS_PER_CATEGORY
                ));

                if ($candidates === []) {
                    continue;
                }

                $secondCategoryId = $candidates[array_rand($candidates)];
                $this->attach($postId, $secondCategoryId);
                $linksPerCategory[$secondCategoryId]++;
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
