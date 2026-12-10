<?php

declare(strict_types=1);

namespace Core;

use Core\Exceptions\NotFoundException;

final class Router
{
    public function __construct(private readonly Container $container)
    {
    }

    public function dispatch(string $uri): void
    {
        $path = trim(parse_url($uri, PHP_URL_PATH) ?: '', '/');
        $segments = $path === '' ? [] : explode('/', $path);
        $controllerClass = 'Controllers\\' . ucfirst(array_shift($segments) ?? 'home') . 'Controller';

        if (!class_exists($controllerClass)) {
            throw new NotFoundException();
        }

        $controller = $this->container->get($controllerClass);
        $method = 'index';
        if ($segments !== [] && is_callable([$controller, $segments[0]])) {
            $method = array_shift($segments);
        }

        if (!is_callable([$controller, $method])) {
            throw new NotFoundException();
        }

        $controller->{$method}(...$segments);
    }
}
