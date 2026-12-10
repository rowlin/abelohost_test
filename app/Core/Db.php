<?php

declare(strict_types=1);

namespace Core;

use Core\Interfaces\DbInterface;
use PDO;
use PDOStatement;

final class Db implements DbInterface
{
    private PDO $pdo;

    public function __construct(array $config)
    {
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=%s',
            $config['host'],
            $config['name'],
            $config['charset'] ?? 'utf8mb4'
        );

        $this->pdo = new PDO($dsn, $config['user'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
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

    private function run(string $query, array $params): PDOStatement
    {
        $statement = $this->pdo->prepare($query);
        $statement->execute($params);

        return $statement;
    }
}
