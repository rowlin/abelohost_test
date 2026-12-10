<?php

declare(strict_types=1);

namespace Controllers;

use Core\Controller;
use Core\Exceptions\NotFoundException;
use Core\Interfaces\RenderInterface;
use Interfaces\CategoryServiceInterface;
use Interfaces\PostServiceInterface;

final class CategoryController extends Controller
{
    public function __construct(
        RenderInterface $renderer,
        private readonly CategoryServiceInterface $categoryService,
        private readonly PostServiceInterface $postService,
    ) {
        parent::__construct($renderer);
    }

    public function index(string $id = ''): void
    {
        if (!ctype_digit($id)) {
            throw new NotFoundException();
        }

        $category = $this->categoryService->getById((int) $id);
        if ($category === null) {
            throw new NotFoundException();
        }

        $this->render('category.tpl', [
            'title' => $category->title,
            'category' => $category,
            'posts' => $this->postService->getForCategory($category->id),
        ]);
    }
}
