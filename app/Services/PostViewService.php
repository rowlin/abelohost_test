<?php

declare(strict_types=1);

namespace Services;

use Interfaces\PostRepositoryInterface;
use Interfaces\PostViewServiceInterface;

final class PostViewService implements PostViewServiceInterface
{
    public function __construct(private readonly PostRepositoryInterface $posts)
    {
    }

    public function register(int $postId, string $ip): bool
    {
        if (filter_var($ip, FILTER_VALIDATE_IP) === false) {
            return false;
        }

        return $this->posts->tryRegisterView($postId, $ip);
    }
}
