<?php

declare(strict_types=1);

namespace Models;

final class Category
{
    public function __construct(
        public readonly int $id,
        public readonly string $title,
        public readonly string $description,
    ) {
    }
}
