<?php
// Edit task message API (v1 - AITF Public HTML)
require_once __DIR__ . '/../helpers/cors.php';
require_once __DIR__ . '/../helpers/auth_middleware.php';

date_default_timezone_set('Asia/Kolkata');

$user = requireAuth($db);
$currentUserId = (int)$user['user_id'];
$currentUserRole = (string)($user['role'] ?? '');
$currentUserName = trim((string)($user['user_name'] ?? '')) ?: 'Management';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, "Method not allowed", [], 405);
}

$mediaHelper = dirname(__DIR__, 3) . '/include/task_media_helper.php';
if (file_exists($mediaHelper)) {
    require_once $mediaHelper;
    if (function_exists('aitf_ensure_task_media_schema')) {
        aitf_ensure_task_media_schema($db);
    }
}

$input = getJsonInput();
if (empty($input) && !empty($_POST)) {
    $input = $_POST;
}

$taskId = (int)($input['task_id'] ?? 0);
if ($taskId <= 0) {
    jsonResponse(false, "Invalid task ID", [], 400);
}

$taskStmt = $db->prepare("
    SELECT * FROM aitf_tasks
    WHERE id = :id
      AND (system_code = :system_code OR (system_code IN ('QMS_CARE', '01') AND :system_code IN ('QMS_CARE', '01')) OR system_code IS NULL OR system_code = '')
      AND is_deleted = 0
    LIMIT 1
");
$taskStmt->execute([':id' => $taskId, ':system_code' => $user['system_code']]);
$task = $taskStmt->fetch(PDO::FETCH_ASSOC);

if (!$task) {
    jsonResponse(false, "Task not found", [], 404);
}

$canEdit = function_exists('aitf_can_user_edit_task')
    ? aitf_can_user_edit_task($task, $currentUserId, $currentUserRole)
    : false;
if (!$canEdit) {
    jsonResponse(false, "Permission denied. Only the task creator or Top Management can edit this task.", [], 403);
}

$newTitle = trim((string)($input['title'] ?? ''));
$hasDesc = array_key_exists('description', $input);
$newDesc = $hasDesc ? trim((string)$input['description']) : (string)($task['description'] ?? '');

$hasMedia = !empty($task['voice_note_path']) || !empty($task['attachment_path']);
if (!$hasMedia) {
    try {
        $mStmt = $db->prepare("SELECT 1 FROM aitf_task_attachments WHERE task_id = :tid LIMIT 1");
        $mStmt->execute([':tid' => $taskId]);
        $hasMedia = (bool)$mStmt->fetchColumn();
    } catch (Throwable $e) {}
}

if ($newTitle === '' && trim($newDesc) === '' && !$hasMedia) {
    jsonResponse(false, "Task message cannot be empty.", [], 422);
}

$editedAt = date('Y-m-d H:i:s');
$update = $db->prepare("
    UPDATE aitf_tasks SET
        title = :title,
        description = :desc,
        is_edited = 1,
        edited_by_user_id = :eby_id,
        edited_by_name = :eby_name,
        edited_at = :eat,
        updated_at = NOW()
    WHERE id = :id
");
$update->execute([
    ':title' => $newTitle,
    ':desc' => trim($newDesc) !== '' ? trim($newDesc) : null,
    ':eby_id' => $currentUserId,
    ':eby_name' => $currentUserName,
    ':eat' => $editedAt,
    ':id' => $taskId
]);

$syncHelper = dirname(__DIR__, 3) . '/include/task_sync_helper.php';
if (file_exists($syncHelper)) {
    require_once $syncHelper;
    if (function_exists('aitf_sync_app_task_to_web')) {
        aitf_sync_app_task_to_web($db, $taskId);
        if (isset($GLOBALS['aitf_identity_db']) && $GLOBALS['aitf_identity_db'] instanceof PDO && $GLOBALS['aitf_identity_db'] !== $db) {
            aitf_sync_app_task_to_web($GLOBALS['aitf_identity_db'], $taskId);
        }
    }
}

$editedAtFormatted = function_exists('aitf_format_edited_at')
    ? aitf_format_edited_at($editedAt)
    : date('D, j M Y, h:i A', strtotime($editedAt));

jsonResponse(true, "Task updated successfully", [
    'task_id' => $taskId,
    'title' => $newTitle,
    'description' => trim($newDesc),
    'is_edited' => true,
    'edited_by_user_id' => $currentUserId,
    'edited_by_name' => $currentUserName,
    'edited_at' => $editedAt,
    'edited_at_formatted' => $editedAtFormatted,
    'can_edit' => true,
], 200);
