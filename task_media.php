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
aitf_stream_media_file($file['abs_path'], $file['mime_type'], $file['original_name'], $forceDownload);
