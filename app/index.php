<?php

declare(strict_types=1);

use Contracts\CategoryRepositoryInterface;
use Contracts\CategoryServiceInterface;
use Contracts\PostRepositoryInterface;
use Contracts\PostServiceInterface;
use Core\Container;
use Core\Db;
use Core\Exceptions\NotFoundException;
use Core\Interfaces\DbInterface;
use Core\Interfaces\RenderInterface;
use Core\Router;
use Core\View;
use Repositories\CategoryRepository;
use Repositories\PostRepository;
use Services\CategoryService;
use Services\PostService;

require __DIR__ . '/vendor/autoload.php';

$config = require __DIR__ . '/config.php';

$container = new Container();
$container->set(DbInterface::class, static fn(): Db => new Db($config['db']));
$container->set(RenderInterface::class, static fn(): View => new View($config['smarty']));
$container->set(
    CategoryRepositoryInterface::class,
    static fn(Container $c): CategoryRepositoryInterface => new CategoryRepository($c->get(DbInterface::class))
);
$container->set(
    PostRepositoryInterface::class,
    static fn(Container $c): PostRepositoryInterface => new PostRepository($c->get(DbInterface::class))
);
$container->set(
    CategoryServiceInterface::class,
    static fn(Container $c): CategoryServiceInterface => new CategoryService($c->get(CategoryRepositoryInterface::class))
);
$container->set(
    PostServiceInterface::class,
    static fn(Container $c): PostServiceInterface => new PostService($c->get(PostRepositoryInterface::class))
);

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
