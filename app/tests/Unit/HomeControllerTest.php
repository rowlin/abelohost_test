<?php

declare(strict_types=1);

namespace Tests\Unit;

use Controllers\HomeController;
use Core\Interfaces\RenderInterface;
use DateTimeImmutable;
use Interfaces\CategoryServiceInterface;
use Interfaces\PostServiceInterface;
use Models\Category;
use Models\Post;
use PHPUnit\Framework\TestCase;

final class HomeControllerTest extends TestCase
{
    public function testRendersThreeLatestPostsForEveryCategory(): void
    {
        $categories = [
            new Category(1, 'Технологии', 'Статьи о разработке.'),
            new Category(2, 'Кулинария', 'Рецепты и истории.'),
        ];
        $post = new Post(
            1,
            'Docker на практике',
            'Короткое описание.',
            'Текст статьи.',
            'https://example.com/image.jpg',
            10,
            new DateTimeImmutable('2026-12-01 10:00:00'),
        );

        $categoryService = $this->createMock(CategoryServiceInterface::class);
        $categoryService->method('getAllWithPosts')->willReturn($categories);

        $requestedCategoryIds = [];
        $postService = $this->createMock(PostServiceInterface::class);
        $postService->method('getLatestForCategory')->willReturnCallback(
            static function (int $categoryId) use (&$requestedCategoryIds, $post): array {
                $requestedCategoryIds[] = $categoryId;

                return [$post];
            }
        );

        $renderer = $this->createMock(RenderInterface::class);
        $renderer->expects($this->once())->method('render')->with(
            'home.tpl',
            $this->callback(static function (array $data) use ($categories, $post): bool {
                return $data['title'] === 'Главная'
                    && count($data['sections']) === 2
                    && $data['sections'][0]['title'] === $categories[0]->title
                    && $data['sections'][0]['description'] === $categories[0]->description
                    && $data['sections'][0]['posts'] === [$post]
                    && $data['sections'][1]['title'] === $categories[1]->title;
            })
        );

        (new HomeController($renderer, $categoryService, $postService))->index();

        $this->assertSame([1, 2], $requestedCategoryIds);
    }
}
