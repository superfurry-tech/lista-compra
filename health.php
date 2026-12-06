<?php
ini_set('display_errors', '0');

header('Content-Type: application/json; charset=UTF-8');
header('Access-Control-Allow-Origin: https://superfurry-tech.github.io');
header('Cache-Control: no-store');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    http_response_code(405);
    echo '{"status":"method_not_allowed"}';
    exit;
}

try {
    $pdo = require __DIR__ . '/db_connection.php';

    if ((int) $pdo->query('SELECT 1')->fetchColumn() !== 1) {
        throw new RuntimeException('Unexpected health check result');
    }

    http_response_code(200);
    echo '{"status":"ok"}';
} catch (Throwable $error) {
    error_log('ListApp health check failed: ' . get_class($error) . ' (' . $error->getCode() . ')');
    http_response_code(503);
    echo '{"status":"unavailable"}';
}
