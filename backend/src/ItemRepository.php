<?php

declare(strict_types=1);

namespace App;

use PDO;

final class ItemRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function all(): array
    {
        $stmt = $this->pdo->query('SELECT id, title, description FROM items ORDER BY id ASC');

        return $stmt->fetchAll();
    }
}


