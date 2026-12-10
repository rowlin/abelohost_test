<?php

declare(strict_types=1);

namespace Tests\Unit;

use Controllers\PostController;
use Core\Exceptions\NotFoundException;
use Core\Interfaces\RenderInterface;
use DateTimeImmutable;
use Interfaces\PostServiceInterface;
use Interfaces\PostViewServiceInterface;
use Models\Category;
use Models\Post;
use PHPUnit\Framework\TestCase;

final class PostControllerTest extends TestCase
{
    private const IP = '203.0.113.7';

    protected function setUp(): void
    {
        $_SERVER['REMOTE_ADDR'] = self::IP;
    }

    protected function tearDown(): void
    {
        unset($_SERVER['REMOTE_ADDR']);
    }

    public function testRegistersViewAndRendersUpdatedPost(): void
    {
        $post = $this->makePost(1, 10);
        $updated = $this->makePost(1, 11);
        $similar = [$this->makePost(2), $this->makePost(3)];
        $categories = [
            new Category(1, 'Technology', 'Articles about development.'),
            new Category(2, 'Travel', 'Notes about trips.'),
        ];

        $postService = $this->createMock(PostServiceInterface::class);
        $postService->expects($this->exactly(2))
            ->method('getById')
            ->with(1)
            ->willReturnOnConsecutiveCalls($post, $updated);
        $postService->method('getCategories')->with(1)->willReturn($categories);
        $postService->method('getSimilar')->with(1)->willReturn($similar);

        $postViews = $this->createMock(PostViewServiceInterface::class);
        $postViews->expects($this->once())
            ->method('register')
            ->with(1, self::IP)
            ->willReturn(true);

        $renderer = $this->createMock(RenderInterface::class);
        $renderer->expects($this->once())->method('render')->with(
            'post.tpl',
            $this->callback(static function (array $data) use ($updated, $categories, $similar): bool {
                return $data['title'] === $updated->title
                    && $data['post'] === $updated
                    && $data['categories'] === $categories
                    && $data['similar'] === $similar;
            })
        );

        (new PostController($renderer, $postService, $postViews))->index('1');
    }

    public function testDoesNotRefetchPostWhenViewWasAlreadyCounted(): void
    {
        $post = $this->makePost(1, 10);

        $postService = $this->createMock(PostServiceInterface::class);
        $postService->expects($this->once())->method('getById')->with(1)->willReturn($post);
        $postService->method('getCategories')->willReturn([]);
        $postService->method('getSimilar')->willReturn([]);

        $postViews = $this->createMock(PostViewServiceInterface::class);
        $postViews->expects($this->once())->method('register')->with(1, self::IP)->willReturn(false);

        $renderer = $this->createMock(RenderInterface::class);
        $renderer->expects($this->once())->method('render')->with(
            'post.tpl',
            $this->callback(static fn (array $data): bool => $data['post'] === $post)
        );

        (new PostController($renderer, $postService, $postViews))->index('1');
    }

    public function testUnknownPostThrowsNotFoundWithoutRegisteringView(): void
    {
        $postService = $this->createMock(PostServiceInterface::class);
        $postService->method('getById')->willReturn(null);

        $postViews = $this->createMock(PostViewServiceInterface::class);
        $postViews->expects($this->never())->method('register');

        $this->expectException(NotFoundException::class);

        (new PostController(
            $this->createMock(RenderInterface::class),
            $postService,
            $postViews,
        ))->index('99');
    }

    public function testNonNumericIdThrowsNotFound(): void
    {
        $this->expectException(NotFoundException::class);

        (new PostController(
            $this->createMock(RenderInterface::class),
            $this->createMock(PostServiceInterface::class),
            $this->createMock(PostViewServiceInterface::class),
        ))->index('invalid');
    }

    public function testMissingIdThrowsNotFound(): void
    {
        $this->expectException(NotFoundException::class);

        (new PostController(
            $this->createMock(RenderInterface::class),
            $this->createMock(PostServiceInterface::class),
            $this->createMock(PostViewServiceInterface::class),
        ))->index();
    }

    private function makePost(int $id, int $views = 10): Post
    {
        return new Post(
            $id,
            'Post ' . $id,
            'Short description.',
            'Post text.',
            'https://example.com/image.jpg',
            $views,
            new DateTimeImmutable('2026-12-01 10:00:00'),
        );
    }
}
