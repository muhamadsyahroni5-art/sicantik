<?php
require_once __DIR__ . '/session_bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') !== 'XMLHttpRequest') {
    http_response_code(405);
    exit;
}

header('Cache-Control: no-store');
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user']) || !is_array($_SESSION['user'])) {
    http_response_code(401);
    echo json_encode(['ok' => false]);
    exit;
}

$idleTimeoutSeconds = 15 * 60;
$lastActivity = (int)($_SESSION['last_activity'] ?? time());
if (time() - $lastActivity >= $idleTimeoutSeconds) {
    session_unset();
    session_destroy();
    http_response_code(401);
    echo json_encode(['ok' => false, 'timeout' => true]);
    exit;
}

$_SESSION['last_activity'] = time();
http_response_code(204);
