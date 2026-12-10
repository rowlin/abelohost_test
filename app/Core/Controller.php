<?php

declare(strict_types=1);

namespace Core;

use Core\Interfaces\RenderInterface;

abstract class Controller
{
    public function __construct(protected readonly RenderInterface $renderer)
    {
    }

    protected function render(string $template, array $data = []): void
    {
        $this->renderer->render($template, $data);
    }
}
