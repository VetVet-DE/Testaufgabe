<?php

declare(strict_types=1);

namespace App;

use PDO;

final class FarmerRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function allWithGroups(): array
    {
        $stmt = $this->pdo->query(
            'SELECT f.id AS farmer_id, f.name AS farmer_name, g.id AS group_id, g.name AS group_name, g.cattle_count, g.cattle_json
             FROM farmers f
             LEFT JOIN cattle_groups g ON g.farmer_id = f.id
             ORDER BY f.id ASC, g.id ASC'
        );

        /** @var array<int, array<string, mixed>> $rows */
        $rows = $stmt->fetchAll();

        $farmersById = [];
        foreach ($rows as $row) {
            $farmerId = (int) $row['farmer_id'];
            if (!isset($farmersById[$farmerId])) {
                $farmersById[$farmerId] = [
                    'id' => $farmerId,
                    'name' => (string) $row['farmer_name'],
                    'groups' => [],
                ];
            }

            if ($row['group_id'] !== null) {
                /** @var array<int, array<string, string>> $cattle */
                $cattle = json_decode((string) $row['cattle_json'], true) ?: [];
                $farmersById[$farmerId]['groups'][] = [
                    'id' => (int) $row['group_id'],
                    'name' => (string) $row['group_name'],
                    'cattleCount' => count($cattle),
                    'cattle' => $cattle,
                ];
            }
        }

        return array_values($farmersById);
    }
}

