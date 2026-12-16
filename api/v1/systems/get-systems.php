<?php
// C:\xampp\htdocs\public_html\api\v1\systems\get-systems.php
require_once __DIR__ . '/../helpers/cors.php';
require_once (getenv('AITF_DB_BOOTSTRAP') ?: dirname(__DIR__, 3) . '/dbConnect.php');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(false, "Method not allowed", [], 405);
}

if (!$db instanceof PDO) {
    jsonResponse(false, "Database connection failed", [], 500);
}
$syncPath = dirname(__DIR__, 3) . '/include/schema_auto_sync.php';
if (is_file($syncPath)) {
    require_once $syncPath;
    if (function_exists('aitf_auto_sync_schema')) { aitf_auto_sync_schema($db); }
}

try {
    $stmt = $db->query("
        SELECT id, system_code, system_name, address, contact_email, contact_phone, api_base_url, is_active, created_at
        FROM aitf_systems
        WHERE is_active = 1
        ORDER BY id ASC
    ");
    $systems = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Normalize firm codes so the mobile app always receives clean canonical codes
    foreach ($systems as &$sys) {
        $name = strtolower($sys['system_name'] ?? '');
        $code = strtoupper(trim($sys['system_code'] ?? ''));
        if ($code === '01' || strpos($name, 'qms') !== false) {
            $sys['system_code'] = 'QMS_CARE';
            $sys['system_name'] = 'QMS Care';
        } elseif ($code === 'VARKLY' || strpos($name, 'varkly') !== false) {
            $sys['system_code'] = 'VARKLY';
            $sys['system_name'] = $sys['system_name'] ?: 'Varkly Global Private Limited';
        }
    }
    unset($sys);

    jsonResponse(true, "Active firms retrieved successfully", $systems, 200);
} catch (Throwable $e) {
    jsonResponse(false, 'Firms are temporarily unavailable.', [], 503);
}
