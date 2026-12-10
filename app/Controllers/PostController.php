<?php

declare(strict_types=1);

namespace Controllers;

use Core\Controller;
use Core\Exceptions\NotFoundException;
use Core\Interfaces\RenderInterface;
use Interfaces\PostServiceInterface;
use Interfaces\PostViewServiceInterface;

final class PostController extends Controller
{
    public function __construct(
        RenderInterface $renderer,
        private readonly PostServiceInterface $postService,
        private readonly PostViewServiceInterface $postViews,
    ) {
        parent::__construct($renderer);
    }

    public function index(string $id = ''): void
    {
        if (!ctype_digit($id)) {
            throw new NotFoundException();
        }

        $post = $this->postService->getById((int) $id);
        if ($post === null) {
            throw new NotFoundException();
        }

        if ($this->postViews->register($post->id, $_SERVER['REMOTE_ADDR'] ?? '')) {
            $post = $this->postService->getById($post->id) ?? $post;
        }

        $this->render('post.tpl', [
            'title' => $post->title,
            'post' => $post,
            'categories' => $this->postService->getCategories($post->id),
            'similar' => $this->postService->getSimilar($post->id),
        ]);
    }
}
