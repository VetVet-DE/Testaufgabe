<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/Database.php';
require_once __DIR__ . '/../src/FarmerRepository.php';
require_once __DIR__ . '/../src/ItemRepository.php';

use App\Database;
use App\FarmerRepository;
use App\ItemRepository;

header('Content-Type: application/json; charset=utf-8');

$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method !== 'GET') {
    http_response_code(405);
    echo json_encode(['error' => 'Method Not Allowed']);
    exit;
}

if ($uri === '/health' || $uri === '/api/health') {
    echo json_encode([
        'status' => 'ok',
        'timestamp' => gmdate('c'),
    ]);
    exit;
}

if ($uri === '/items' || $uri === '/api/items') {
    try {
        $repository = new ItemRepository(Database::connectFromEnv());
        echo json_encode($repository->all());
        exit;
    } catch (Throwable $exception) {
        http_response_code(500);
        echo json_encode([
            'error' => 'Database error',
            'message' => $exception->getMessage(),
        ]);
        exit;
    }
}

if ($uri === '/farmers' || $uri === '/api/farmers') {
    try {
        $repository = new FarmerRepository(Database::connectFromEnv());
        $farmers = $repository->allWithGroups();
        $defaultFromFarmer = $farmers[0]['name'] ?? null;

        echo json_encode([
            'farmers' => $farmers,
            'defaultFromFarmer' => $defaultFromFarmer,
        ]);
        exit;
    } catch (Throwable $exception) {
        http_response_code(500);
        echo json_encode([
            'error' => 'Database error',
            'message' => $exception->getMessage(),
        ]);
        exit;
    }
}

http_response_code(404);
echo json_encode(['error' => 'Not Found']);

