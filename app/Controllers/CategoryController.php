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

        $sort = $_GET['sort'] ?? 'date';
        $sort = is_string($sort) ? $sort : 'date';

        $page = $_GET['page'] ?? '1';
        $page = is_string($page) && ctype_digit($page) ? (int) $page : 1;

        $pageData = $this->postService->getPaginatedForCategory($category->id, $sort, $page);

        $this->render('category.tpl', [
            'title' => $category->title,
            'category' => $category,
            'posts' => $pageData['posts'],
            'sort' => $pageData['sort'],
            'page' => $pageData['page'],
            'pages' => $pageData['pages'],
            'total' => $pageData['total'],
        ]);
    }
}
