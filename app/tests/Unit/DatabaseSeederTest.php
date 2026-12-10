<?php

declare(strict_types=1);

namespace Tests\Unit;

use Database\Factories\CategoryFactory;
use Database\Factories\PostFactory;
use Database\Seeders\DatabaseSeeder;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Tests\Fakes\InMemoryDb;

final class DatabaseSeederTest extends TestCase
{
    public function testSeedsRequestedCountsAndKeepsFiveToTwelvePostsPerCategory(): void
    {
        $db = new InMemoryDb();
        $seeder = new DatabaseSeeder($db, new CategoryFactory(), new PostFactory());

        $result = $seeder->run(5, 25);

        $this->assertSame(['categories' => 5, 'posts' => 25], $result);
        $this->assertCount(30, $db->inserts, '5 categories + 25 posts must be inserted');

        foreach ($this->linksPerCategory($db, 5) as $categoryId => $links) {
            $this->assertGreaterThanOrEqual(
                DatabaseSeeder::MIN_POSTS_PER_CATEGORY,
                $links,
                "Category {$categoryId} must have at least 5 posts"
            );
            $this->assertLessThanOrEqual(
                DatabaseSeeder::MAX_POSTS_PER_CATEGORY,
                $links,
                "Category {$categoryId} must have at most 12 posts"
            );
        }
    }

    public function testNeverExceedsTwelvePostsPerCategory(): void
    {
        $db = new InMemoryDb();
        $seeder = new DatabaseSeeder($db, new CategoryFactory(), new PostFactory());

        $seeder->run(3, 36);

        $linksPerCategory = $this->linksPerCategory($db, 3);

        $this->assertSame(36, array_sum($linksPerCategory));
        foreach ($linksPerCategory as $links) {
            $this->assertSame(DatabaseSeeder::MAX_POSTS_PER_CATEGORY, $links);
        }
    }

    public function testFreshSeedClearsTablesBeforeInserting(): void
    {
        $db = new InMemoryDb();
        $seeder = new DatabaseSeeder($db, new CategoryFactory(), new PostFactory());

        $seeder->run(1, 5, true);

        $queries = array_column($db->executes, 'query');

        $this->assertSame('SET FOREIGN_KEY_CHECKS = 0', $queries[0]);
        $this->assertSame('TRUNCATE TABLE post_views', $queries[1]);
        $this->assertSame('TRUNCATE TABLE post_category', $queries[2]);
        $this->assertSame('TRUNCATE TABLE posts', $queries[3]);
        $this->assertSame('TRUNCATE TABLE categories', $queries[4]);
        $this->assertSame('SET FOREIGN_KEY_CHECKS = 1', $queries[5]);
        $this->assertCount(6, $db->inserts, 'One category and five posts must be inserted');
    }

    #[DataProvider('invalidCounts')]
    public function testRejectsCountsOutsideFourToEightPostsPerCategory(int $categories, int $posts): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new DatabaseSeeder(new InMemoryDb(), new CategoryFactory(), new PostFactory()))
            ->run($categories, $posts);
    }

    /**
     * @return iterable<string, array{int, int}>
     */
    public static function invalidCounts(): iterable
    {
        yield 'too few posts' => [3, 14];
        yield 'too many posts' => [3, 37];
    }

    /**
     * @return array<int, int>
     */
    private function linksPerCategory(InMemoryDb $db, int $categoryCount): array
    {
        $links = array_fill(1, $categoryCount, 0);

        foreach ($db->executes as $execute) {
            if (str_contains($execute['query'], 'INSERT INTO post_category')) {
                $links[$execute['params']['category_id']]++;
            }
        }

        return $links;
    }
}
