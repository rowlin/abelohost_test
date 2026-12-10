<?php

declare(strict_types=1);

namespace Tests\Integration;

use Core\Db;
use PHPUnit\Framework\TestCase;
use Repositories\PostRepository;

final class PostRepositoryTest extends TestCase
{
    private Db $db;

    private PostRepository $posts;

    protected function setUp(): void
    {
        $config = require dirname(__DIR__, 2) . '/config.php';
        $this->db = new Db($config['db']);
        $this->posts = new PostRepository($this->db);

        // Temporary tables shadow the real ones for this connection only.
        $this->db->execute(
            'CREATE TEMPORARY TABLE categories (
                id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                title VARCHAR(255) NOT NULL,
                description TEXT NOT NULL
            )'
        );
        $this->db->execute(
            'CREATE TEMPORARY TABLE posts (
                id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                title VARCHAR(255) NOT NULL,
                description TEXT NOT NULL,
                content MEDIUMTEXT NOT NULL,
                image VARCHAR(255) NOT NULL,
                views INT UNSIGNED NOT NULL DEFAULT 0,
                created_at DATETIME NOT NULL
            )'
        );
        $this->db->execute(
            'CREATE TEMPORARY TABLE post_category (
                post_id INT UNSIGNED NOT NULL,
                category_id INT UNSIGNED NOT NULL,
                PRIMARY KEY (post_id, category_id)
            )'
        );
        $this->db->execute(
            'CREATE TEMPORARY TABLE post_views (
                post_id INT UNSIGNED NOT NULL,
                ip VARCHAR(45) NOT NULL,
                viewed_at DATETIME NOT NULL,
                PRIMARY KEY (post_id, ip)
            )'
        );

        $this->db->execute(
            "INSERT INTO categories (id, title, description) VALUES
                (1, 'Technology', 'Tech'),
                (2, 'Travel', 'Trips'),
                (3, 'Cooking', 'Food')"
        );
        $this->db->execute(
            "INSERT INTO posts (id, title, description, content, image, views, created_at) VALUES
                (1, 'Current post', 'd', 'c', 'i', 10, '2026-12-10 10:00:00'),
                (2, 'Shared one', 'd', 'c', 'i', 20, '2026-12-09 10:00:00'),
                (3, 'Shared two', 'd', 'c', 'i', 30, '2026-12-08 10:00:00'),
                (4, 'Shared twice', 'd', 'c', 'i', 40, '2026-12-11 10:00:00'),
                (5, 'Other category', 'd', 'c', 'i', 50, '2026-12-12 10:00:00')"
        );
        $this->db->execute(
            'INSERT INTO post_category (post_id, category_id) VALUES
                (1, 1), (1, 2),
                (2, 1),
                (3, 2),
                (4, 1), (4, 2),
                (5, 3)'
        );
    }

    protected function tearDown(): void
    {
        $this->db->execute('DROP TEMPORARY TABLE IF EXISTS post_views');
        $this->db->execute('DROP TEMPORARY TABLE IF EXISTS post_category');
        $this->db->execute('DROP TEMPORARY TABLE IF EXISTS posts');
        $this->db->execute('DROP TEMPORARY TABLE IF EXISTS categories');
    }

    public function testFindsPostWithAllItsCategories(): void
    {
        $post = $this->posts->findById(1);

        $this->assertNotNull($post);
        $this->assertSame('Current post', $post->title);
        $this->assertNull($this->posts->findById(999));

        $this->assertSame(
            ['Technology', 'Travel'],
            array_map(static fn ($category): string => $category->title, $this->posts->categoriesByPost(1))
        );
    }

    public function testSimilarPostsShareCategoryOnceAndExcludeCurrentPost(): void
    {
        $similarIds = array_map(
            static fn ($post): int => $post->id,
            $this->posts->similarById(1, 3)
        );

        // Post 4 shares both categories but appears once; 5 is unrelated; 1 is the current post.
        $this->assertSame([4, 2, 3], $similarIds);

        $this->assertSame([4, 2], array_map(
            static fn ($post): int => $post->id,
            $this->posts->similarById(1, 2)
        ));
    }

    public function testRegistersViewOncePerIpAndPost(): void
    {
        $this->assertTrue($this->posts->tryRegisterView(1, '203.0.113.7'));
        $this->assertFalse($this->posts->tryRegisterView(1, '203.0.113.7'));
        $this->assertTrue($this->posts->tryRegisterView(1, '203.0.113.8'));

        // A different article counts the same IP again.
        $this->assertTrue($this->posts->tryRegisterView(2, '203.0.113.7'));

        $this->assertSame(12, $this->posts->findById(1)->views);
        $this->assertSame(21, $this->posts->findById(2)->views);
    }
}
