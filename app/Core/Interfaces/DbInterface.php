<?php

declare(strict_types=1);

namespace Core\Interfaces;

interface DbInterface
{
    public function select(string $query, array $params = []): array;

    public function selectOne(string $query, array $params = []): ?array;

    public function execute(string $query, array $params = []): int;

    public function insert(string $query, array $params = []): int;

    public function transaction(callable $callback): mixed;
}
