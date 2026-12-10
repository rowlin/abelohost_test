<?php

declare(strict_types=1);

namespace Tests\Unit;

use DateTimeImmutable;
use Interfaces\PostRepositoryInterface;
use Models\Post;
use PHPUnit\Framework\TestCase;
use Services\PostService;

final class PostServiceTest extends TestCase
{
    public function testPaginatesAndFallsBackToDateSort(): void
    {
        $post = $this->makePost();
        $perPage = PostService::PER_PAGE;

        $repository = $this->createMock(PostRepositoryInterface::class);
        $repository->method('countByCategory')->with(7)->willReturn(12);
        $repository->expects($this->once())
            ->method('paginateByCategory')
            ->with(7, 'date', $perPage, $perPage)
            ->willReturn([$post]);

        $result = (new PostService($repository))->getPaginatedForCategory(7, 'invalid', 2);

        $this->assertSame([$post], $result['posts']);
        $this->assertSame(12, $result['total']);
        $this->assertSame(2, $result['page']);
        $this->assertSame(2, $result['pages']);
        $this->assertSame($perPage, $result['perPage']);
        $this->assertSame('date', $result['sort']);
    }

    public function testSortsByViewsFromFirstPage(): void
    {
        $perPage = PostService::PER_PAGE;

        $repository = $this->createMock(PostRepositoryInterface::class);
        $repository->method('countByCategory')->willReturn(8);
        $repository->expects($this->once())
            ->method('paginateByCategory')
            ->with(7, 'views', $perPage, 0)
            ->willReturn([]);

        $result = (new PostService($repository))->getPaginatedForCategory(7, 'views', 1);

        $this->assertSame('views', $result['sort']);
        $this->assertSame(1, $result['page']);
        $this->assertSame(2, $result['pages']);
    }

    public function testClampsPageToLastPage(): void
    {
        $repository = $this->createMock(PostRepositoryInterface::class);
        $repository->method('countByCategory')->willReturn(3);
        $repository->expects($this->once())
            ->method('paginateByCategory')
            ->with(7, 'date', PostService::PER_PAGE, 0)
            ->willReturn([]);

        $result = (new PostService($repository))->getPaginatedForCategory(7, 'date', 99);

        $this->assertSame(1, $result['page']);
        $this->assertSame(1, $result['pages']);
    }

    public function testEmptyCategoryHasSinglePage(): void
    {
        $repository = $this->createMock(PostRepositoryInterface::class);
        $repository->method('countByCategory')->willReturn(0);
        $repository->expects($this->once())
            ->method('paginateByCategory')
            ->with(7, 'date', PostService::PER_PAGE, 0)
            ->willReturn([]);

        $result = (new PostService($repository))->getPaginatedForCategory(7, 'date', 1);

        $this->assertSame([], $result['posts']);
        $this->assertSame(0, $result['total']);
        $this->assertSame(1, $result['pages']);
    }

    private function makePost(): Post
    {
        return new Post(
            1,
            'Docker in practice',
            'Short description.',
            'Post text.',
            'https://example.com/image.jpg',
            10,
            new DateTimeImmutable('2026-12-01 10:00:00'),
        );
    }
}
