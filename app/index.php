<?php

declare(strict_types=1);

use Core\Exceptions\NotFoundException;
use Core\Interfaces\RenderInterface;
use Core\Router;

$container = require __DIR__ . '/bootstrap.php';

try {
    (new Router($container))->dispatch($_SERVER['REQUEST_URI'] ?? '/');
} catch (NotFoundException) {
    http_response_code(404);
    $container->get(RenderInterface::class)->render('404.tpl', ['title' => 'Страница не найдена']);
} catch (Throwable $e) {
    error_log((string) $e);
    http_response_code(500);
    echo 'Internal Server Error';
}
