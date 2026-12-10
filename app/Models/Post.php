<?php

declare(strict_types=1);

namespace Models;

use DateTimeImmutable;

final class Post
{
    public function __construct(
        public readonly int $id,
        public readonly string $title,
        public readonly string $description,
        public readonly string $content,
        public readonly string $image,
        public readonly int $views,
        public readonly DateTimeImmutable $createdAt,
    ) {
    }
}
