<?php

declare(strict_types=1);

namespace Controllers;

use Interfaces\CategoryServiceInterface;
use Interfaces\PostServiceInterface;
use Core\Controller;
use Core\Interfaces\RenderInterface;

final class HomeController extends Controller
{
    public function __construct(
        RenderInterface $renderer,
        private readonly CategoryServiceInterface $categoryService,
        private readonly PostServiceInterface $postService,
    ) {
        parent::__construct($renderer);
    }

    public function index(): void
    {
        $sections = [];
        foreach ($this->categoryService->getAllWithPosts() as $category) {
            $sections[] = [
                'title' => $category->title,
                'description' => $category->description,
                'posts' => $this->postService->getLatestForCategory($category->id),
            ];
        }

        $this->render('home.tpl', [
            'title' => 'Главная',
            'sections' => $sections,
        ]);
    }
}
