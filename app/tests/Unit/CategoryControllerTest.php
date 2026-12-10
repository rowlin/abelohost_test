<?php

declare(strict_types=1);

namespace Tests\Unit;

use Controllers\CategoryController;
use Core\Exceptions\NotFoundException;
use Core\Interfaces\RenderInterface;
use DateTimeImmutable;
use Interfaces\CategoryServiceInterface;
use Interfaces\PostServiceInterface;
use Models\Category;
use Models\Post;
use PHPUnit\Framework\TestCase;

final class CategoryControllerTest extends TestCase
{
    protected function setUp(): void
    {
        $_GET = [];
    }

    protected function tearDown(): void
    {
        $_GET = [];
    }

    public function testRendersPaginatedAndSortedPosts(): void
    {
        $_GET = ['sort' => 'views', 'page' => '2'];

        $category = new Category(7, 'Technology', 'Category description.');
        $post = new Post(
            1,
            'Docker in practice',
            'Short description.',
            'Post text.',
            'https://example.com/image.jpg',
            5,
            new DateTimeImmutable('2026-12-01 10:00:00'),
        );

        $categoryService = $this->createMock(CategoryServiceInterface::class);
        $categoryService->expects($this->once())->method('getById')->with(7)->willReturn($category);

        $postService = $this->createMock(PostServiceInterface::class);
        $postService->expects($this->once())
            ->method('getPaginatedForCategory')
            ->with(7, 'views', 2)
            ->willReturn([
                'posts' => [$post],
                'total' => 6,
                'page' => 2,
                'pages' => 2,
                'perPage' => 5,
                'sort' => 'views',
            ]);

        $renderer = $this->createMock(RenderInterface::class);
        $renderer->expects($this->once())->method('render')->with(
            'category.tpl',
            $this->callback(static function (array $data) use ($category, $post): bool {
                return $data['title'] === $category->title
                    && $data['category'] === $category
                    && $data['posts'] === [$post]
                    && $data['sort'] === 'views'
                    && $data['page'] === 2
                    && $data['pages'] === 2
                    && $data['total'] === 6;
            })
        );

        (new CategoryController($renderer, $categoryService, $postService))->index('7');
    }

    public function testDefaultsToDateAndFirstPage(): void
    {
        $category = new Category(7, 'Technology', 'Category description.');

        $categoryService = $this->createMock(CategoryServiceInterface::class);
        $categoryService->method('getById')->willReturn($category);

        $postService = $this->createMock(PostServiceInterface::class);
        $postService->expects($this->once())
            ->method('getPaginatedForCategory')
            ->with(7, 'date', 1)
            ->willReturn([
                'posts' => [],
                'total' => 0,
                'page' => 1,
                'pages' => 1,
                'perPage' => 5,
                'sort' => 'date',
            ]);

        $renderer = $this->createMock(RenderInterface::class);
        $renderer->expects($this->once())->method('render');

        (new CategoryController($renderer, $categoryService, $postService))->index('7');
    }

    public function testUnknownCategoryThrowsNotFound(): void
    {
        $categoryService = $this->createMock(CategoryServiceInterface::class);
        $categoryService->method('getById')->willReturn(null);

        $this->expectException(NotFoundException::class);

        (new CategoryController(
            $this->createMock(RenderInterface::class),
            $categoryService,
            $this->createMock(PostServiceInterface::class),
        ))->index('99');
    }

    public function testNonNumericIdThrowsNotFound(): void
    {
        $this->expectException(NotFoundException::class);

        (new CategoryController(
            $this->createMock(RenderInterface::class),
            $this->createMock(CategoryServiceInterface::class),
            $this->createMock(PostServiceInterface::class),
        ))->index('invalid');
    }

    public function testMissingIdThrowsNotFound(): void
    {
        $this->expectException(NotFoundException::class);

        (new CategoryController(
            $this->createMock(RenderInterface::class),
            $this->createMock(CategoryServiceInterface::class),
            $this->createMock(PostServiceInterface::class),
        ))->index();
    }
}
