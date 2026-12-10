<?php

declare(strict_types=1);

namespace Core\Interfaces;

interface RenderInterface
{
    public function render(string $template, array $data = []): void;
}
