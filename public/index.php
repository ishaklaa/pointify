<?php

require __DIR__ . '/../vendor/autoload.php';

use pointify\config\Database;

header('Content-Type: application/json');

try {
    Database::connection()->query('SELECT 1');
    echo json_encode(['database' => 'connected']);
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed']);
}