<?php

declare(strict_types=1);

namespace Tests\Unit;

use Controllers\PostController;
use Core\Exceptions\NotFoundException;
use Core\Interfaces\RenderInterface;
use DateTimeImmutable;
use Interfaces\PostServiceInterface;
use Models\Category;
use Models\Post;
use PHPUnit\Framework\TestCase;

final class PostControllerTest extends TestCase
{
    public function testRendersPostWithCategoriesAndSimilarPosts(): void
    {
        $post = $this->makePost(1);
        $similar = [$this->makePost(2), $this->makePost(3)];
        $categories = [
            new Category(1, 'Technology', 'Articles about development.'),
            new Category(2, 'Travel', 'Notes about trips.'),
        ];

        $postService = $this->createMock(PostServiceInterface::class);
        $postService->expects($this->once())->method('getById')->with(1)->willReturn($post);
        $postService->expects($this->once())->method('getCategories')->with(1)->willReturn($categories);
        $postService->expects($this->once())->method('getSimilar')->with(1)->willReturn($similar);

        $renderer = $this->createMock(RenderInterface::class);
        $renderer->expects($this->once())->method('render')->with(
            'post.tpl',
            $this->callback(static function (array $data) use ($post, $categories, $similar): bool {
                return $data['title'] === $post->title
                    && $data['post'] === $post
                    && $data['categories'] === $categories
                    && $data['similar'] === $similar;
            })
        );

        (new PostController($renderer, $postService))->index('1');
    }

    public function testUnknownPostThrowsNotFound(): void
    {
        $postService = $this->createMock(PostServiceInterface::class);
        $postService->method('getById')->willReturn(null);

        $this->expectException(NotFoundException::class);

        (new PostController($this->createMock(RenderInterface::class), $postService))->index('99');
    }

    public function testNonNumericIdThrowsNotFound(): void
    {
        $this->expectException(NotFoundException::class);

        (new PostController(
            $this->createMock(RenderInterface::class),
            $this->createMock(PostServiceInterface::class),
        ))->index('invalid');
    }

    public function testMissingIdThrowsNotFound(): void
    {
        $this->expectException(NotFoundException::class);

        (new PostController(
            $this->createMock(RenderInterface::class),
            $this->createMock(PostServiceInterface::class),
        ))->index();
    }

    private function makePost(int $id): Post
    {
        return new Post(
            $id,
            'Post ' . $id,
            'Short description.',
            'Post text.',
            'https://example.com/image.jpg',
            10,
            new DateTimeImmutable('2026-12-01 10:00:00'),
        );
    }
}
