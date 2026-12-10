<?php

declare(strict_types=1);

namespace Core;

use Core\Interfaces\DbInterface;
use PDO;
use PDOStatement;

final class Db implements DbInterface
{
    private ?PDO $pdo = null;

    public function __construct(private readonly array $config)
    {
    }

    public function select(string $query, array $params = []): array
    {
        return $this->run($query, $params)->fetchAll();
    }

    public function selectOne(string $query, array $params = []): ?array
    {
        $row = $this->run($query, $params)->fetch();

        return $row === false ? null : $row;
    }

    public function execute(string $query, array $params = []): int
    {
        return $this->run($query, $params)->rowCount();
    }

    public function insert(string $query, array $params = []): int
    {
        $this->run($query, $params);

        return (int) $this->pdo()->lastInsertId();
    }

    public function transaction(callable $callback): mixed
    {
        $pdo = $this->pdo();
        $pdo->beginTransaction();

        try {
            $result = $callback();
            $pdo->commit();

            return $result;
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $e;
        }
    }

    private function run(string $query, array $params): PDOStatement
    {
        $statement = $this->pdo()->prepare($query);
        $statement->execute($params);

        return $statement;
    }

    private function pdo(): PDO
    {
        if ($this->pdo === null) {
            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=%s',
                $this->config['host'],
                $this->config['name'],
                $this->config['charset'] ?? 'utf8mb4'
            );

            $this->pdo = new PDO($dsn, $this->config['user'], $this->config['password'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        }

        return $this->pdo;
    }
}
