<?php

declare(strict_types=1);

namespace Tests\Unit;

use Interfaces\CategoryRepositoryInterface;
use Models\Category;
use PHPUnit\Framework\TestCase;
use Services\CategoryService;

final class CategoryServiceTest extends TestCase
{
    public function testReturnsCategoryFromRepository(): void
    {
        $category = new Category(3, 'Technology', 'Description.');
        $repository = $this->createMock(CategoryRepositoryInterface::class);
        $repository->expects($this->once())->method('findById')->with(3)->willReturn($category);

        $this->assertSame($category, (new CategoryService($repository))->getById(3));
    }

    public function testReturnsNullForUnknownCategory(): void
    {
        $repository = $this->createMock(CategoryRepositoryInterface::class);
        $repository->method('findById')->willReturn(null);

        $this->assertNull((new CategoryService($repository))->getById(999));
    }
}
