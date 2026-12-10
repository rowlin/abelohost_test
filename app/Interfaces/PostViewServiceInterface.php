<?php

declare(strict_types=1);

namespace Interfaces;

interface PostViewServiceInterface
{
    /**
     * Counts a view unless this IP has already viewed the post.
     */
    public function register(int $postId, string $ip): bool;
}
