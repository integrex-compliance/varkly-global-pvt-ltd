<?php
require_once __DIR__ . '/../helpers/cors.php';
require_once (getenv('AITF_DB_BOOTSTRAP') ?: dirname(__DIR__, 3) . '/dbConnect.php');

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if (!in_array($method, ['POST', 'DELETE'], true)) {
    jsonResponse(false, 'Method not allowed.', [], 405);
}

if (!$db instanceof PDO) {
    jsonResponse(false, 'Database unavailable.', [], 503);
}

$headers = function_exists('getallheaders') ? getallheaders() : [];
$auth = $headers['Authorization']
    ?? $headers['authorization']
    ?? $_SERVER['HTTP_AUTHORIZATION']
    ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION']
    ?? '';

if (is_string($auth) && preg_match('/^Bearer ([a-f0-9]{64})$/D', $auth, $matches)) {
    $stmt = $db->prepare('DELETE FROM aitf_mobile_tokens WHERE token = ?');
    $stmt->execute([$matches[1]]);
}

jsonResponse(true, 'Logged out successfully.', [], 200);
