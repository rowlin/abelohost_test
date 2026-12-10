<?php

declare(strict_types=1);

namespace Tests\Fakes;

use Core\Interfaces\DbInterface;

final class InMemoryDb implements DbInterface
{
    /** @var list<array{query: string, params: array}> */
    public array $inserts = [];

    /** @var list<array{query: string, params: array}> */
    public array $executes = [];

    private int $nextId = 0;

    public function select(string $query, array $params = []): array
    {
        return [];
    }

    public function selectOne(string $query, array $params = []): ?array
    {
        return null;
    }

    public function execute(string $query, array $params = []): int
    {
        $this->executes[] = ['query' => $query, 'params' => $params];

        return 1;
    }

    public function insert(string $query, array $params = []): int
    {
        $this->inserts[] = ['query' => $query, 'params' => $params];

        return ++$this->nextId;
    }

    public function transaction(callable $callback): mixed
    {
        return $callback();
    }
}
