<?php

declare(strict_types=1);

use Core\Container;
use Core\Db;
use Core\Interfaces\DbInterface;
use Core\Interfaces\RenderInterface;
use Core\View;
use Interfaces\CategoryRepositoryInterface;
use Interfaces\CategoryServiceInterface;
use Interfaces\PostRepositoryInterface;
use Interfaces\PostServiceInterface;
use Interfaces\PostViewServiceInterface;
use Repositories\CategoryRepository;
use Repositories\PostRepository;
use Services\CategoryService;
use Services\PostService;
use Services\PostViewService;

require __DIR__ . '/vendor/autoload.php';

$config = require __DIR__ . '/config.php';

$container = new Container();
$container->set(DbInterface::class, static fn(): Db => new Db($config['db']));
$container->set(RenderInterface::class, static fn(): View => new View($config['smarty']));
$container->bind([
    CategoryRepositoryInterface::class => CategoryRepository::class,
    PostRepositoryInterface::class => PostRepository::class,
    CategoryServiceInterface::class => CategoryService::class,
    PostServiceInterface::class => PostService::class,
    PostViewServiceInterface::class => PostViewService::class,
]);

return $container;
