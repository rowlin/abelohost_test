<?php

declare(strict_types=1);

namespace Tests\Integration;

use Core\Db;
use PHPUnit\Framework\TestCase;
use RuntimeException;

final class DbTest extends TestCase
{
    private Db $db;

    private string $table;

    protected function setUp(): void
    {
        $config = require dirname(__DIR__, 2) . '/config.php';
        $this->db = new Db($config['db']);
        $this->table = 'phpunit_' . bin2hex(random_bytes(4));

        $this->db->execute(
            "CREATE TEMPORARY TABLE {$this->table} (
                id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(50) NOT NULL
            )"
        );
    }

    public function testInsertSelectAndSelectOne(): void
    {
        $firstId = $this->db->insert(
            "INSERT INTO {$this->table} (name) VALUES (:name)",
            ['name' => 'first']
        );
        $this->db->insert(
            "INSERT INTO {$this->table} (name) VALUES (:name)",
            ['name' => 'second']
        );

        $this->assertSame(
            [['name' => 'first'], ['name' => 'second']],
            $this->db->select("SELECT name FROM {$this->table} ORDER BY id")
        );
        $this->assertSame(
            ['name' => 'first'],
            $this->db->selectOne("SELECT name FROM {$this->table} WHERE id = :id", ['id' => $firstId])
        );
        $this->assertNull(
            $this->db->selectOne("SELECT name FROM {$this->table} WHERE id = :id", ['id' => 999])
        );
    }

    public function testTransactionRollsBackOnException(): void
    {
        try {
            $this->db->transaction(function (): void {
                $this->db->insert(
                    "INSERT INTO {$this->table} (name) VALUES (:name)",
                    ['name' => 'rolled back']
                );

                throw new RuntimeException('boom');
            });

            $this->fail('RuntimeException was expected');
        } catch (RuntimeException $e) {
            $this->assertSame('boom', $e->getMessage());
        }

        $this->assertSame([], $this->db->select("SELECT * FROM {$this->table}"));
    }
}
