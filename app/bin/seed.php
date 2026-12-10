<?php

declare(strict_types=1);

use Core\Interfaces\DbInterface;
use Database\Seeders\DatabaseSeeder;

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$options = getopt('', ['categories:', 'posts:', 'fresh', 'wait:', 'help']);

if (isset($options['help'])) {
    printUsage();
    exit(0);
}

$categoryCount = positiveInt($options['categories'] ?? '3', 1000, 'categories');
$postCount = positiveInt($options['posts'] ?? '15', 100000, 'posts');
$wait = nonNegativeInt($options['wait'] ?? '0', 300, 'wait');
$fresh = isset($options['fresh']);

$container = require __DIR__ . '/../bootstrap.php';

$minPosts = $categoryCount * DatabaseSeeder::MIN_POSTS_PER_CATEGORY;
$maxPosts = $categoryCount * DatabaseSeeder::MAX_POSTS_PER_CATEGORY;
if ($postCount < $minPosts || $postCount > $maxPosts) {
    fwrite(
        STDERR,
        "Error: with {$categoryCount} categories, --posts must be between {$minPosts} and {$maxPosts} (4-8 per category).\n"
    );
    exit(1);
}

$db = $container->get(DbInterface::class);

$deadline = time() + $wait;
while (true) {
    try {
        $db->select('SELECT 1');
        break;
    } catch (PDOException $e) {
        if (time() >= $deadline) {
            fwrite(STDERR, "Database is not available: {$e->getMessage()}\n");
            exit(1);
        }

        sleep(1);
    }
}

try {
    $result = $container->get(DatabaseSeeder::class)->run($categoryCount, $postCount, $fresh);
} catch (Throwable $e) {
    fwrite(STDERR, "Seeding failed: {$e->getMessage()}\n");
    exit(1);
}

fwrite(STDOUT, "Seeded {$result['categories']} categories and {$result['posts']} posts.\n");

function positiveInt(mixed $value, int $max, string $name): int
{
    $int = filter_var($value, FILTER_VALIDATE_INT);

    if ($int === false || $int < 1 || $int > $max) {
        fwrite(STDERR, "Error: --{$name} must be an integer between 1 and {$max}.\n");
        exit(1);
    }

    return $int;
}

function nonNegativeInt(mixed $value, int $max, string $name): int
{
    $int = filter_var($value, FILTER_VALIDATE_INT);

    if ($int === false || $int < 0 || $int > $max) {
        fwrite(STDERR, "Error: --{$name} must be an integer between 0 and {$max}.\n");
        exit(1);
    }

    return $int;
}

function printUsage(): void
{
    fwrite(STDOUT, <<<'USAGE'
Usage: php bin/seed.php [options]

Options:
  --categories=N  Number of categories (default 3, max 1000)
  --posts=M       Number of posts (default 15, max 100000)
  --fresh         Delete existing categories and posts before seeding
  --wait=SECONDS  Wait for the database (default 0, max 300)
  --help          Show this help

Posts per category must be between 4 and 8: M from 4N to 8N.

USAGE);
}
