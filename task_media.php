<?php
require_once __DIR__ . '/include/session_helper.php';
aitf_start_session();

if (empty($_SESSION['id']) && empty($_SESSION['username'])) {
    http_response_code(401);
    exit('Authentication required.');
}

require_once __DIR__ . '/dbConnect.php';
require_once __DIR__ . '/include/task_media_helper.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(404);
    exit('Media not found.');
}

$file = aitf_resolve_task_media_file($db, (int)$id);
if (!$file) {
    http_response_code(404);
    exit('Media not found.');
}

$forceDownload = !empty($_GET['download']);
if (!$forceDownload && in_array((string)($file['attachment_type'] ?? ''), ['voice_note', 'voice'], true) && function_exists('aitf_record_voice_play') && function_exists('aitf_resolve_web_actor')) {
    $actor = aitf_resolve_web_actor($db);
    if ((int)$actor['user_id'] > 0) {
        aitf_record_voice_play(
            $db,
            (int)$id,
            (int)$actor['user_id'],
            (string)$actor['user_name'],
            (string)$actor['user_role'],
            'web',
            !empty($file['task_id']) ? (int)$file['task_id'] : null,
            !empty($file['legacy_task_id']) ? (int)$file['legacy_task_id'] : null
        );
    }
}
aitf_stream_media_file($file['abs_path'], $file['mime_type'], $file['original_name'], $forceDownload);
