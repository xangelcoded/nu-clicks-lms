<?php
require_once __DIR__ . '/../../app/bootstrap.php';
header('Content-Type: application/json');
try {
    $pdo = Database::pdo();
    $db = $pdo->query('SELECT DATABASE()')->fetchColumn();
    echo json_encode(['status' => 'ok', 'app' => 'NUCLICKS', 'database' => $db, 'time' => date('c')]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed', 'detail' => env_value('APP_DEBUG','false') === 'true' ? $e->getMessage() : null]);
}
