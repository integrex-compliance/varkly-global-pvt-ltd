<?php
// Task Media Streaming Endpoint (Voice Notes & Attachments)
require_once __DIR__ . '/../helpers/cors.php';
if (empty($_SERVER['HTTP_AUTHORIZATION']) && !empty($_GET['token']) && is_string($_GET['token']) && preg_match('/^[a-f0-9]{64}$/', $_GET['token'])) {
    $_SERVER['HTTP_AUTHORIZATION'] = 'Bearer ' . $_GET['token'];
}
require_once __DIR__ . '/../helpers/auth_middleware.php';

$mediaHelper = dirname(__DIR__, 3) . '/include/task_media_helper.php';
if (!file_exists($mediaHelper)) {
    jsonResponse(false, 'Media helper unavailable.', [], 500);
}
require_once $mediaHelper;

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    jsonResponse(false, 'Method not allowed.', [], 405);
}

$user = requireAuth($db);
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    jsonResponse(false, 'Media not found.', [], 404);
}

$mediaDb = $db;
$file = aitf_resolve_task_media_file($db, (int)$id);
if (!$file && isset($GLOBALS['aitf_identity_db']) && $GLOBALS['aitf_identity_db'] instanceof PDO && $GLOBALS['aitf_identity_db'] !== $db) {
    $file = aitf_resolve_task_media_file($GLOBALS['aitf_identity_db'], (int)$id);
    if ($file) {
        $mediaDb = $GLOBALS['aitf_identity_db'];
    }
}
if (!$file) {
    jsonResponse(false, 'Media not found.', [], 404);
}

// Verify parent task is not deleted
$taskId = (int)($file['task_id'] ?? 0);
if ($taskId > 0) {
    $tStmt = $mediaDb->prepare("SELECT id, system_code, is_deleted FROM `aitf_tasks` WHERE `id` = :id LIMIT 1");
    $tStmt->execute([':id' => $taskId]);
    $tRow = $tStmt->fetch(PDO::FETCH_ASSOC);
    if ($tRow && (int)$tRow['is_deleted'] === 1) {
        jsonResponse(false, 'Task has been deleted.', [], 404);
    }
}

$forceDownload = !empty($_GET['download']);
if (!$forceDownload && in_array((string)($file['attachment_type'] ?? ''), ['voice_note', 'voice'], true) && function_exists('aitf_record_voice_play')) {
    aitf_record_voice_play(
        $mediaDb,
        (int)$id,
        (int)($user['user_id'] ?? 0),
        (string)($user['user_name'] ?? ''),
        (string)($user['role'] ?? ''),
        'app',
        $taskId > 0 ? $taskId : null,
        !empty($file['legacy_task_id']) ? (int)$file['legacy_task_id'] : null
    );
}
aitf_stream_media_file($file['abs_path'], $file['mime_type'], $file['original_name'], $forceDownload);
