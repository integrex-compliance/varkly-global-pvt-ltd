<?php
/**
 * Shared Task Media (Voice Notes & File Attachments) Helper
 * Handles idempotent schema upgrades, secure file storage, metadata lookup,
 * and HTTP Range streaming for both Web and Mobile APIs.
 */

if (!function_exists('aitf_task_media_root')) {
    function aitf_task_media_root(): string {
        return dirname(__DIR__);
    }
}

if (!function_exists('aitf_ensure_task_media_schema')) {
    /**
     * Idempotently ensures aitf_tasks, task_manager (if present), and aitf_task_attachments
     * support unlimited task titles, voice notes, and file attachments.
     */
    function aitf_ensure_task_media_schema(PDO $db): void {
        static $ensuredDbs = [];
        $dbKey = function_exists('spl_object_id') ? (string)spl_object_id($db) : 'default';
        if (isset($ensuredDbs[$dbKey])) {
            return;
        }
        $ensuredDbs[$dbKey] = true;

        try {
            // 1. Ensure aitf_tasks exists and upgrade columns
            $hasAitfTasks = $db->query("SHOW TABLES LIKE 'aitf_tasks'")->fetch(PDO::FETCH_NUM);
            if ($hasAitfTasks) {
                $cols = [];
                foreach ($db->query("SHOW COLUMNS FROM `aitf_tasks`") as $c) {
                    $cols[strtolower($c['Field'])] = strtolower($c['Type']);
                }

                // Remove 500-char limit on task title -> LONGTEXT
                if (isset($cols['title']) && strpos($cols['title'], 'longtext') === false) {
                    try {
                        $db->exec("ALTER TABLE `aitf_tasks` MODIFY COLUMN `title` LONGTEXT NOT NULL");
                    } catch (Throwable $e) {
                        error_log("aitf_tasks title alter error: " . $e->getMessage());
                    }
                }
                if (isset($cols['description']) && strpos($cols['description'], 'longtext') === false) {
                    try {
                        $db->exec("ALTER TABLE `aitf_tasks` MODIFY COLUMN `description` LONGTEXT NULL");
                    } catch (Throwable $e) {}
                }

                $addCols = [
                    'system_code' => "ALTER TABLE `aitf_tasks` ADD COLUMN `system_code` VARCHAR(50) NULL",
                    'legacy_task_id' => "ALTER TABLE `aitf_tasks` ADD COLUMN `legacy_task_id` INT NULL, ADD INDEX `idx_legacy_task_id` (`legacy_task_id`)",
                    'voice_note_path' => "ALTER TABLE `aitf_tasks` ADD COLUMN `voice_note_path` VARCHAR(500) NULL",
                    'voice_note_duration' => "ALTER TABLE `aitf_tasks` ADD COLUMN `voice_note_duration` INT NULL",
                    'attachment_path' => "ALTER TABLE `aitf_tasks` ADD COLUMN `attachment_path` VARCHAR(500) NULL",
                    'attachment_name' => "ALTER TABLE `aitf_tasks` ADD COLUMN `attachment_name` VARCHAR(255) NULL",
                    'attachment_mime' => "ALTER TABLE `aitf_tasks` ADD COLUMN `attachment_mime` VARCHAR(120) NULL",
                    'attachment_size' => "ALTER TABLE `aitf_tasks` ADD COLUMN `attachment_size` BIGINT UNSIGNED NULL",
                    'is_edited' => "ALTER TABLE `aitf_tasks` ADD COLUMN `is_edited` TINYINT(1) NOT NULL DEFAULT 0",
                    'edited_by_user_id' => "ALTER TABLE `aitf_tasks` ADD COLUMN `edited_by_user_id` INT NULL",
                    'edited_by_name' => "ALTER TABLE `aitf_tasks` ADD COLUMN `edited_by_name` VARCHAR(150) NULL",
                    'edited_at' => "ALTER TABLE `aitf_tasks` ADD COLUMN `edited_at` DATETIME NULL",
                ];
                foreach ($addCols as $col => $sql) {
                    if (!isset($cols[$col])) {
                        try {
                            $db->exec($sql);
                        } catch (Throwable $e) {}
                    }
                }
            }

            // 2. If legacy task_manager table exists (QMS Care), ensure columns match
            $hasTaskManager = $db->query("SHOW TABLES LIKE 'task_manager'")->fetch(PDO::FETCH_NUM);
            if ($hasTaskManager) {
                $tmCols = [];
                foreach ($db->query("SHOW COLUMNS FROM `task_manager`") as $c) {
                    $tmCols[strtolower($c['Field'])] = strtolower($c['Type']);
                }
                if (isset($tmCols['task']) && strpos($tmCols['task'], 'longtext') === false) {
                    try {
                        $db->exec("ALTER TABLE `task_manager` MODIFY COLUMN `task` LONGTEXT NOT NULL");
                    } catch (Throwable $e) {}
                }
                if (isset($tmCols['comment']) && strpos($tmCols['comment'], 'tinytext') !== false) {
                    try {
                        $db->exec("ALTER TABLE `task_manager` MODIFY COLUMN `comment` LONGTEXT NULL");
                    } catch (Throwable $e) {}
                }
                $tmAddCols = [
                    'voice_note_path' => "ALTER TABLE `task_manager` ADD COLUMN `voice_note_path` VARCHAR(500) NULL",
                    'voice_note_duration' => "ALTER TABLE `task_manager` ADD COLUMN `voice_note_duration` INT NULL",
                    'attachment_path' => "ALTER TABLE `task_manager` ADD COLUMN `attachment_path` VARCHAR(500) NULL",
                    'attachment_name' => "ALTER TABLE `task_manager` ADD COLUMN `attachment_name` VARCHAR(255) NULL",
                    'attachment_mime' => "ALTER TABLE `task_manager` ADD COLUMN `attachment_mime` VARCHAR(120) NULL",
                    'attachment_size' => "ALTER TABLE `task_manager` ADD COLUMN `attachment_size` BIGINT UNSIGNED NULL",
                    'is_edited' => "ALTER TABLE `task_manager` ADD COLUMN `is_edited` TINYINT(1) NOT NULL DEFAULT 0",
                    'edited_by_user_id' => "ALTER TABLE `task_manager` ADD COLUMN `edited_by_user_id` INT NULL",
                    'edited_by_name' => "ALTER TABLE `task_manager` ADD COLUMN `edited_by_name` VARCHAR(150) NULL",
                    'edited_at' => "ALTER TABLE `task_manager` ADD COLUMN `edited_at` DATETIME NULL",
                ];
                foreach ($tmAddCols as $col => $sql) {
                    if (!isset($tmCols[$col])) {
                        try {
                            $db->exec($sql);
                        } catch (Throwable $e) {}
                    }
                }
            }

            // 3. Create normalized aitf_task_attachments table
            $db->exec("
                CREATE TABLE IF NOT EXISTS `aitf_task_attachments` (
                    `id` INT AUTO_INCREMENT PRIMARY KEY,
                    `task_id` INT NULL,
                    `legacy_task_id` INT NULL,
                    `attachment_type` VARCHAR(20) NOT NULL DEFAULT 'file',
                    `original_name` VARCHAR(255) NOT NULL,
                    `stored_path` VARCHAR(500) NOT NULL,
                    `mime_type` VARCHAR(120) NOT NULL,
                    `file_size` BIGINT UNSIGNED NOT NULL DEFAULT 0,
                    `duration_seconds` INT NULL,
                    `uploaded_by_user_id` INT NOT NULL DEFAULT 0,
                    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
                    INDEX `idx_task_att_task_id` (`task_id`),
                    INDEX `idx_task_att_legacy_id` (`legacy_task_id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ");

            // 4. Voice note play tracking & task seen logs (Web + Mobile App)
            $db->exec("
                CREATE TABLE IF NOT EXISTS `aitf_task_voice_plays` (
                    `id` INT AUTO_INCREMENT PRIMARY KEY,
                    `attachment_id` INT NOT NULL,
                    `task_id` INT NULL,
                    `legacy_task_id` INT NULL,
                    `user_id` INT NOT NULL,
                    `user_name` VARCHAR(150) NOT NULL,
                    `user_role` VARCHAR(100) NULL,
                    `source` VARCHAR(20) NOT NULL DEFAULT 'web',
                    `play_count` INT NOT NULL DEFAULT 1,
                    `first_played_at` DATETIME NOT NULL,
                    `last_played_at` DATETIME NOT NULL,
                    UNIQUE KEY `uk_att_user` (`attachment_id`, `user_id`),
                    INDEX `idx_tvp_task` (`task_id`),
                    INDEX `idx_tvp_legacy` (`legacy_task_id`),
                    INDEX `idx_tvp_user` (`user_id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ");
            $db->exec("
                CREATE TABLE IF NOT EXISTS `aitf_task_seen_logs` (
                    `id` INT AUTO_INCREMENT PRIMARY KEY,
                    `task_id` INT NULL,
                    `legacy_task_id` INT NULL,
                    `task_key` VARCHAR(64) NOT NULL,
                    `user_id` INT NOT NULL,
                    `user_name` VARCHAR(150) NOT NULL,
                    `user_role` VARCHAR(100) NULL,
                    `source` VARCHAR(20) NOT NULL DEFAULT 'web',
                    `seen_count` INT NOT NULL DEFAULT 1,
                    `first_seen_at` DATETIME NOT NULL,
                    `last_seen_at` DATETIME NOT NULL,
                    UNIQUE KEY `uk_task_user` (`task_key`, `user_id`),
                    INDEX `idx_tsl_task` (`task_id`),
                    INDEX `idx_tsl_legacy` (`legacy_task_id`),
                    INDEX `idx_tsl_user` (`user_id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ");
        } catch (Throwable $e) {
            error_log("aitf_ensure_task_media_schema error: " . $e->getMessage());
        }
    }
}

if (!function_exists('aitf_task_media_guard_dir')) {
    function aitf_task_media_guard_dir(string $dir): void {
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        $htaccess = $dir . DIRECTORY_SEPARATOR . '.htaccess';
        if (!file_exists($htaccess)) {
            @file_put_contents($htaccess, "Options -Indexes\n<FilesMatch \"\\.(php|phtml|php3|php4|php5|phps|phar)$\">\n    Require all denied\n</FilesMatch>\n");
        }
    }
}

if (!function_exists('aitf_task_mime_from_ext')) {
    function aitf_task_mime_from_ext(string $ext): string {
        $map = [
            'm4a'  => 'audio/mp4',
            'mp4'  => 'audio/mp4',
            'aac'  => 'audio/aac',
            'mp3'  => 'audio/mpeg',
            'wav'  => 'audio/wav',
            'ogg'  => 'audio/ogg',
            'opus' => 'audio/ogg',
            'webm' => 'audio/webm',
            '3gp'  => 'audio/3gpp',
            'amr'  => 'audio/amr',
            'pdf'  => 'application/pdf',
            'doc'  => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'xls'  => 'application/vnd.ms-excel',
            'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'csv'  => 'text/csv',
            'txt'  => 'text/plain',
            'ppt'  => 'application/vnd.ms-powerpoint',
            'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'jpg'  => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png'  => 'image/png',
            'gif'  => 'image/gif',
            'webp' => 'image/webp',
            'bmp'  => 'image/bmp',
            'zip'  => 'application/zip',
            'rar'  => 'application/vnd.rar',
            '7z'   => 'application/x-7z-compressed',
        ];
        return $map[strtolower($ext)] ?? 'application/octet-stream';
    }
}

if (!function_exists('aitf_save_task_uploaded_file')) {
    /**
     * Validates and stores an uploaded voice note or task attachment file.
     *
     * @param array $fileInfo Single entry from $_FILES
     * @param string $type 'voice_note' or 'file'
     * @param int|null $durationSeconds
     * @return array ['success' => bool, ...]
     */
    function aitf_save_task_uploaded_file(array $fileInfo, string $type = 'file', ?int $durationSeconds = null): array {
        $err = $fileInfo['error'] ?? UPLOAD_ERR_NO_FILE;
        if ($err !== UPLOAD_ERR_OK) {
            return ['success' => false, 'error' => 'File upload failed (error code ' . (int)$err . ').'];
        }

        $tmpPath = $fileInfo['tmp_name'] ?? '';
        if (empty($tmpPath) || !file_exists($tmpPath)) {
            return ['success' => false, 'error' => 'Uploaded temporary file is missing.'];
        }

        $fileSize = (int)($fileInfo['size'] ?? filesize($tmpPath));
        $maxBytes = ($type === 'voice_note') ? (20 * 1024 * 1024) : (25 * 1024 * 1024);
        if ($fileSize <= 0) {
            return ['success' => false, 'error' => 'Uploaded file is empty.'];
        }
        if ($fileSize > $maxBytes) {
            $maxMb = (int)($maxBytes / (1024 * 1024));
            return ['success' => false, 'error' => "File exceeds maximum allowed size of {$maxMb} MB."];
        }

        $rawName = (string)($fileInfo['name'] ?? ($type === 'voice_note' ? 'voice_note.m4a' : 'attachment'));
        $baseName = basename(str_replace('\\', '/', $rawName));
        $baseName = preg_replace('/[\x00-\x1F\x7F]/', '', $baseName);
        if ($baseName === '' || $baseName === '.' || $baseName === '..') {
            $baseName = $type === 'voice_note' ? 'voice_note.m4a' : 'attachment.bin';
        }
        if (strlen($baseName) > 200) {
            $extPart = pathinfo($baseName, PATHINFO_EXTENSION);
            $namePart = substr(pathinfo($baseName, PATHINFO_FILENAME), 0, 180);
            $baseName = $extPart ? "{$namePart}.{$extPart}" : $namePart;
        }

        $ext = strtolower((string)pathinfo($baseName, PATHINFO_EXTENSION));
        $allowedVoiceExts = ['m4a', 'mp3', 'wav', 'ogg', 'webm', 'aac', 'mp4', '3gp', 'amr', 'opus'];
        $allowedFileExts = [
            'pdf', 'doc', 'docx', 'xls', 'xlsx', 'csv', 'txt', 'rtf', 'odt', 'ods',
            'ppt', 'pptx', 'jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'zip', 'rar', '7z',
            'm4a', 'mp3', 'wav', 'ogg', 'webm', 'aac'
        ];
        $allowedExts = ($type === 'voice_note') ? $allowedVoiceExts : $allowedFileExts;

        // Infer extension from client mime if browser omitted extension on blob
        $clientMime = strtolower(trim(explode(';', (string)($fileInfo['type'] ?? ''))[0]));
        if ($ext === '' && $type === 'voice_note') {
            if (strpos($clientMime, 'webm') !== false) $ext = 'webm';
            elseif (strpos($clientMime, 'ogg') !== false || strpos($clientMime, 'opus') !== false) $ext = 'ogg';
            elseif (strpos($clientMime, 'mp4') !== false || strpos($clientMime, 'm4a') !== false) $ext = 'm4a';
            elseif (strpos($clientMime, 'wav') !== false) $ext = 'wav';
            elseif (strpos($clientMime, 'mpeg') !== false || strpos($clientMime, 'mp3') !== false) $ext = 'mp3';
            else $ext = 'webm';
            $baseName .= '.' . $ext;
        }

        if (!in_array($ext, $allowedExts, true)) {
            return ['success' => false, 'error' => "File type '.{$ext}' is not permitted."];
        }

        // Detect MIME safely
        $detectedMime = '';
        if (function_exists('finfo_open')) {
            $fi = @finfo_open(FILEINFO_MIME_TYPE);
            if ($fi) {
                $detectedMime = strtolower((string)@finfo_file($fi, $tmpPath));
                @finfo_close($fi);
            }
        }
        $mimeType = aitf_task_mime_from_ext($ext);
        if (!empty($detectedMime) && $detectedMime !== 'application/octet-stream') {
            // Normalize browser container quirks (e.g. webm audio detected as video/webm, m4a as video/mp4)
            if ($type === 'voice_note' && $detectedMime === 'video/webm') {
                $mimeType = 'audio/webm';
            } elseif ($type === 'voice_note' && $detectedMime === 'video/mp4') {
                $mimeType = 'audio/mp4';
            } elseif (in_array($ext, ['docx', 'xlsx', 'pptx'], true) && $detectedMime === 'application/zip') {
                $mimeType = aitf_task_mime_from_ext($ext);
            } else {
                $mimeType = $detectedMime;
            }
        } elseif (!empty($clientMime) && $clientMime !== 'application/octet-stream') {
            $mimeType = $clientMime;
        }

        $root = aitf_task_media_root();
        $baseFolder = ($type === 'voice_note') ? 'task_voice_notes' : 'task_attachments';
        $subDir = date('Y') . '/' . date('m');
        $baseAbsDir = $root . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . $baseFolder;
        aitf_task_media_guard_dir($baseAbsDir);

        $targetAbsDir = $baseAbsDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $subDir);
        if (!is_dir($targetAbsDir)) {
            @mkdir($targetAbsDir, 0755, true);
        }

        $token = bin2hex(random_bytes(16));
        $storedName = $token . '.' . $ext;
        $storedRelPath = 'uploads/' . $baseFolder . '/' . $subDir . '/' . $storedName;
        $targetAbsPath = $targetAbsDir . DIRECTORY_SEPARATOR . $storedName;

        $moved = is_uploaded_file($tmpPath)
            ? @move_uploaded_file($tmpPath, $targetAbsPath)
            : @rename($tmpPath, $targetAbsPath);
        if (!$moved) {
            if (!@copy($tmpPath, $targetAbsPath)) {
                return ['success' => false, 'error' => 'Failed to save uploaded file on server.'];
            }
        }

        return [
            'success' => true,
            'attachment_type' => $type,
            'original_name' => $baseName,
            'stored_path' => $storedRelPath,
            'mime_type' => $mimeType,
            'file_size' => $fileSize,
            'duration_seconds' => $durationSeconds !== null ? max(0, (int)$durationSeconds) : null,
        ];
    }
}

if (!function_exists('aitf_normalize_files_array')) {
    /**
     * Normalizes single or multiple file inputs from $_FILES into a flat list of file entries.
     */
    function aitf_normalize_files_array(string $fieldName): array {
        if (empty($_FILES[$fieldName])) {
            return [];
        }
        $f = $_FILES[$fieldName];
        if (!is_array($f['name'])) {
            return (($f['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) ? [] : [$f];
        }
        $list = [];
        $count = count($f['name']);
        for ($i = 0; $i < $count; $i++) {
            if (($f['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            $list[] = [
                'name' => $f['name'][$i],
                'type' => $f['type'][$i] ?? '',
                'tmp_name' => $f['tmp_name'][$i] ?? '',
                'error' => $f['error'][$i] ?? UPLOAD_ERR_NO_FILE,
                'size' => $f['size'][$i] ?? 0,
            ];
        }
        return $list;
    }
}

if (!function_exists('aitf_record_task_media')) {
    /**
     * Inserts a stored media record into aitf_task_attachments and updates task summary columns.
     */
    function aitf_record_task_media(PDO $db, ?int $aitfTaskId, ?int $legacyTaskId, array $mediaMeta, int $uploadedByUserId = 0): ?int {
        aitf_ensure_task_media_schema($db);

        try {
            $ins = $db->prepare("
                INSERT INTO `aitf_task_attachments` (
                    `task_id`, `legacy_task_id`, `attachment_type`, `original_name`,
                    `stored_path`, `mime_type`, `file_size`, `duration_seconds`,
                    `uploaded_by_user_id`, `created_at`
                ) VALUES (
                    :tid, :lid, :atype, :oname,
                    :spath, :mime, :fsize, :dur,
                    :uid, NOW()
                )
            ");
            $ins->execute([
                ':tid' => ($aitfTaskId && $aitfTaskId > 0) ? $aitfTaskId : null,
                ':lid' => ($legacyTaskId && $legacyTaskId > 0) ? $legacyTaskId : null,
                ':atype' => $mediaMeta['attachment_type'] ?? 'file',
                ':oname' => $mediaMeta['original_name'] ?? 'attachment',
                ':spath' => $mediaMeta['stored_path'] ?? '',
                ':mime' => $mediaMeta['mime_type'] ?? 'application/octet-stream',
                ':fsize' => (int)($mediaMeta['file_size'] ?? 0),
                ':dur' => $mediaMeta['duration_seconds'] ?? null,
                ':uid' => $uploadedByUserId,
            ]);
            $attId = (int)$db->lastInsertId();

            $isVoice = (($mediaMeta['attachment_type'] ?? '') === 'voice_note');
            if ($aitfTaskId && $aitfTaskId > 0) {
                if ($isVoice) {
                    $db->prepare("UPDATE `aitf_tasks` SET `voice_note_path` = :p, `voice_note_duration` = :d WHERE `id` = :id")
                       ->execute([':p' => $mediaMeta['stored_path'], ':d' => $mediaMeta['duration_seconds'] ?? null, ':id' => $aitfTaskId]);
                } else {
                    $db->prepare("UPDATE `aitf_tasks` SET `attachment_path` = COALESCE(`attachment_path`, :p), `attachment_name` = COALESCE(`attachment_name`, :n), `attachment_mime` = COALESCE(`attachment_mime`, :m), `attachment_size` = COALESCE(`attachment_size`, :s) WHERE `id` = :id")
                       ->execute([
                           ':p' => $mediaMeta['stored_path'],
                           ':n' => $mediaMeta['original_name'],
                           ':m' => $mediaMeta['mime_type'],
                           ':s' => (int)($mediaMeta['file_size'] ?? 0),
                           ':id' => $aitfTaskId
                       ]);
                }
            }

            if ($legacyTaskId && $legacyTaskId > 0) {
                $hasTm = $db->query("SHOW TABLES LIKE 'task_manager'")->fetch(PDO::FETCH_NUM);
                if ($hasTm) {
                    if ($isVoice) {
                        $db->prepare("UPDATE `task_manager` SET `voice_note_path` = :p, `voice_note_duration` = :d WHERE `id` = :id")
                           ->execute([':p' => $mediaMeta['stored_path'], ':d' => $mediaMeta['duration_seconds'] ?? null, ':id' => $legacyTaskId]);
                    } else {
                        $db->prepare("UPDATE `task_manager` SET `attachment_path` = COALESCE(`attachment_path`, :p), `attachment_name` = COALESCE(`attachment_name`, :n), `attachment_mime` = COALESCE(`attachment_mime`, :m), `attachment_size` = COALESCE(`attachment_size`, :s) WHERE `id` = :id")
                           ->execute([
                               ':p' => $mediaMeta['stored_path'],
                               ':n' => $mediaMeta['original_name'],
                               ':m' => $mediaMeta['mime_type'],
                               ':s' => (int)($mediaMeta['file_size'] ?? 0),
                               ':id' => $legacyTaskId
                           ]);
                    }
                }
            }

            return $attId;
        } catch (Throwable $e) {
            error_log("aitf_record_task_media error: " . $e->getMessage());
            return null;
        }
    }
}

if (!function_exists('aitf_link_media_ids')) {
    /**
     * Links existing aitf_task_attachments rows when legacy_task_id <-> task_id are synced.
     */
    function aitf_link_media_ids(PDO $db, int $aitfTaskId, int $legacyTaskId): void {
        if ($aitfTaskId <= 0 || $legacyTaskId <= 0) {
            return;
        }
        try {
            $db->prepare("UPDATE `aitf_task_attachments` SET `legacy_task_id` = :lid WHERE `task_id` = :tid AND (`legacy_task_id` IS NULL OR `legacy_task_id` = 0)")
               ->execute([':lid' => $legacyTaskId, ':tid' => $aitfTaskId]);
            $db->prepare("UPDATE `aitf_task_attachments` SET `task_id` = :tid WHERE `legacy_task_id` = :lid AND (`task_id` IS NULL OR `task_id` = 0)")
               ->execute([':tid' => $aitfTaskId, ':lid' => $legacyTaskId]);
            $db->prepare("UPDATE `aitf_task_voice_plays` SET `legacy_task_id` = :lid WHERE `task_id` = :tid AND (`legacy_task_id` IS NULL OR `legacy_task_id` = 0)")
               ->execute([':lid' => $legacyTaskId, ':tid' => $aitfTaskId]);
            $db->prepare("UPDATE `aitf_task_voice_plays` SET `task_id` = :tid WHERE `legacy_task_id` = :lid AND (`task_id` IS NULL OR `task_id` = 0)")
               ->execute([':tid' => $aitfTaskId, ':lid' => $legacyTaskId]);

            $lKey = 'L:' . $legacyTaskId;
            $tKey = 'T:' . $aitfTaskId;
            $lStmt = $db->prepare("SELECT * FROM `aitf_task_seen_logs` WHERE `task_key` = :lkey");
            $lStmt->execute([':lkey' => $lKey]);
            while ($lRow = $lStmt->fetch(PDO::FETCH_ASSOC)) {
                $uid = (int)$lRow['user_id'];
                $chk = $db->prepare("SELECT id FROM `aitf_task_seen_logs` WHERE `task_key` = :tkey AND `user_id` = :uid LIMIT 1");
                $chk->execute([':tkey' => $tKey, ':uid' => $uid]);
                if ($ex = $chk->fetch(PDO::FETCH_ASSOC)) {
                    $db->prepare("UPDATE `aitf_task_seen_logs` SET `legacy_task_id` = :lid, `first_seen_at` = LEAST(`first_seen_at`, :fs), `last_seen_at` = GREATEST(`last_seen_at`, :ls), `seen_count` = `seen_count` + :sc WHERE `id` = :id")
                       ->execute([
                           ':lid' => $legacyTaskId,
                           ':fs' => $lRow['first_seen_at'],
                           ':ls' => $lRow['last_seen_at'],
                           ':sc' => max(1, (int)$lRow['seen_count']),
                           ':id' => (int)$ex['id']
                       ]);
                    $db->prepare("DELETE FROM `aitf_task_seen_logs` WHERE `id` = :id")->execute([':id' => (int)$lRow['id']]);
                } else {
                    $db->prepare("UPDATE `aitf_task_seen_logs` SET `task_id` = :tid, `legacy_task_id` = :lid, `task_key` = :tkey WHERE `id` = :id")
                       ->execute([':tid' => $aitfTaskId, ':lid' => $legacyTaskId, ':tkey' => $tKey, ':id' => (int)$lRow['id']]);
                }
            }
            $db->prepare("UPDATE `aitf_task_seen_logs` SET `legacy_task_id` = :lid WHERE `task_key` = :tkey AND (`legacy_task_id` IS NULL OR `legacy_task_id` = 0)")
               ->execute([':lid' => $legacyTaskId, ':tkey' => $tKey]);
        } catch (Throwable $e) {}
    }
}

if (!function_exists('aitf_get_media_for_tasks')) {
    /**
     * Batch-fetches voice notes and file attachments for a list of task IDs.
     *
     * @return array Map of [id => ['voice_note' => array|null, 'attachments' => array]]
     */
    function aitf_get_media_for_tasks(PDO $db, array $taskIds, bool $isLegacyIds = false, string $urlPrefix = 'tasks/media.php'): array {
        aitf_ensure_task_media_schema($db);

        $ids = array_values(array_unique(array_filter(array_map('intval', $taskIds), function ($v) { return $v > 0; })));
        if (empty($ids)) {
            return [];
        }

        $result = [];
        foreach ($ids as $id) {
            $result[$id] = ['voice_note' => null, 'attachments' => []];
        }

        try {
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $col = $isLegacyIds ? 'legacy_task_id' : 'task_id';
            $stmt = $db->prepare("
                SELECT id, task_id, legacy_task_id, attachment_type, original_name, stored_path, mime_type, file_size, duration_seconds, created_at
                FROM `aitf_task_attachments`
                WHERE `{$col}` IN ({$placeholders})
                ORDER BY id ASC
            ");
            $stmt->execute($ids);

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $keyId = (int)$row[$col];
                if (!isset($result[$keyId])) {
                    continue;
                }
                $attId = (int)$row['id'];
                $item = [
                    'id' => $attId,
                    'attachment_type' => $row['attachment_type'],
                    'original_name' => $row['original_name'],
                    'mime_type' => $row['mime_type'],
                    'file_size' => (int)$row['file_size'],
                    'duration_seconds' => $row['duration_seconds'] !== null ? (int)$row['duration_seconds'] : null,
                    'url' => $urlPrefix . '?id=' . $attId,
                    'created_at' => $row['created_at'],
                ];
                if (in_array((string)$row['attachment_type'], ['voice_note', 'voice'], true)) {
                    $result[$keyId]['voice_note'] = $item;
                } else {
                    $result[$keyId]['attachments'][] = $item;
                }
            }
        } catch (Throwable $e) {
            error_log("aitf_get_media_for_tasks error: " . $e->getMessage());
        }

        if (function_exists('aitf_get_voice_plays_for_media')) {
            $vnIds = [];
            foreach ($result as $entry) {
                if (!empty($entry['voice_note']['id'])) {
                    $vnIds[] = (int)$entry['voice_note']['id'];
                }
            }
            if (!empty($vnIds)) {
                $playsMap = aitf_get_voice_plays_for_media($db, $vnIds);
                foreach ($result as $kId => $entry) {
                    if (!empty($entry['voice_note']['id'])) {
                        $vnId = (int)$entry['voice_note']['id'];
                        $result[$kId]['voice_note']['voice_plays'] = $playsMap[$vnId] ?? [];
                    }
                }
            }
        }

        return $result;
    }
}

if (!function_exists('aitf_resolve_task_media_file')) {
    function aitf_resolve_task_media_file(PDO $db, int $attachmentId): ?array {
        if ($attachmentId <= 0) {
            return null;
        }
        aitf_ensure_task_media_schema($db);

        $stmt = $db->prepare("SELECT * FROM `aitf_task_attachments` WHERE `id` = :id LIMIT 1");
        $stmt->execute([':id' => $attachmentId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row || empty($row['stored_path'])) {
            return null;
        }

        $root = realpath(aitf_task_media_root() . DIRECTORY_SEPARATOR . 'uploads');
        if (!$root) {
            return null;
        }
        $rel = ltrim(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $row['stored_path']), DIRECTORY_SEPARATOR);
        $absPath = realpath(aitf_task_media_root() . DIRECTORY_SEPARATOR . $rel);
        if (!$absPath || strpos($absPath, $root) !== 0 || !is_file($absPath)) {
            return null;
        }

        $row['abs_path'] = $absPath;
        return $row;
    }
}

if (!function_exists('aitf_stream_media_file')) {
    /**
     * Streams a local media/attachment file with HTTP Range (206) support.
     */
    function aitf_stream_media_file(string $absPath, string $mimeType, string $originalName, bool $forceDownload = false): void {
        if (!is_file($absPath) || !is_readable($absPath)) {
            http_response_code(404);
            exit('File not found.');
        }

        // Disable output buffering so streaming & range headers work reliably
        while (ob_get_level() > 0) {
            @ob_end_clean();
        }

        $fileSize = filesize($absPath);
        $safeName = str_replace(['"', "\r", "\n"], '', $originalName ?: basename($absPath));
        $disposition = $forceDownload ? 'attachment' : 'inline';

        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: private, max-age=3600');
        header('Accept-Ranges: bytes');
        header('Content-Type: ' . ($mimeType ?: 'application/octet-stream'));
        header('Content-Disposition: ' . $disposition . '; filename="' . $safeName . '"');

        $start = 0;
        $end = $fileSize - 1;
        $hasRange = false;

        if (!empty($_SERVER['HTTP_RANGE']) && preg_match('/bytes=(\d*)-(\d*)/i', $_SERVER['HTTP_RANGE'], $m)) {
            $hasRange = true;
            if ($m[1] !== '') {
                $start = (int)$m[1];
            }
            if ($m[2] !== '') {
                $end = (int)$m[2];
            }
            if ($m[1] === '' && $m[2] !== '') {
                $suffixLen = (int)$m[2];
                $start = max(0, $fileSize - $suffixLen);
                $end = $fileSize - 1;
            }
            if ($start > $end || $start >= $fileSize) {
                http_response_code(416);
                header("Content-Range: bytes */{$fileSize}");
                exit();
            }
            $end = min($end, $fileSize - 1);
            http_response_code(206);
            header("Content-Range: bytes {$start}-{$end}/{$fileSize}");
        } else {
            http_response_code(200);
        }

        $length = $end - $start + 1;
        header('Content-Length: ' . $length);

        $fp = fopen($absPath, 'rb');
        if (!$fp) {
            http_response_code(500);
            exit();
        }
        if ($start > 0) {
            fseek($fp, $start);
        }

        $chunkSize = 65536;
        $remaining = $length;
        while ($remaining > 0 && !feof($fp)) {
            $readLen = min($chunkSize, $remaining);
            $buf = fread($fp, $readLen);
            if ($buf === false) {
                break;
            }
            echo $buf;
            $remaining -= strlen($buf);
            if (connection_aborted()) {
                break;
            }
        }
        fclose($fp);
        exit();
    }
}

if (!function_exists('aitf_is_task_top_management')) {
    /**
     * Checks whether the role belongs to Top Management / Main Admin / Director
     * who can edit any task message across the system.
     */
    function aitf_is_task_top_management(?string $role = null): bool {
        if ($role === null) {
            $role = (string)($_SESSION['role'] ?? '');
        }
        $norm = strtolower(str_replace([' ', '_', '-'], '', trim($role)));
        if (in_array($norm, ['topmgmt', 'topmanagement', 'mgmt', 'management', 'director', 'mainadmin'], true)) {
            return true;
        }
        if (function_exists('aitf_is_top_management_role') && aitf_is_top_management_role($role)) {
            return true;
        }
        if (class_exists('Utitlity')) {
            if ((method_exists('Utitlity', 'checkForDirector') && Utitlity::checkForDirector())
                || (method_exists('Utitlity', 'checkForUserMainAdmin') && Utitlity::checkForUserMainAdmin())
                || (method_exists('Utitlity', 'checkForMainAdmin') && Utitlity::checkForMainAdmin())) {
                return true;
            }
        }
        return false;
    }
}

if (!function_exists('aitf_can_user_edit_task')) {
    /**
     * Main Admin / Top Management can edit any task; the user who assigned
     * the task can edit tasks they assigned.
     */
    function aitf_can_user_edit_task(array $task, int $currentUserId, ?string $currentUserRole = '', int $sessionId = 0, int $auditorId = 0): bool {
        if (aitf_is_task_top_management($currentUserRole)) {
            return true;
        }
        $assignedBy = (int)($task['assigned_by_user_id'] ?? ($task['assigned_by'] ?? 0));
        if ($assignedBy <= 0) {
            return false;
        }
        $candidateIds = array_values(array_filter([$currentUserId, $sessionId, $auditorId], static fn($v) => $v > 0));
        return in_array($assignedBy, $candidateIds, true);
    }
}

if (!function_exists('aitf_format_edited_at')) {
    function aitf_format_edited_at(?string $editedAt): ?string {
        if (empty($editedAt) || $editedAt === '0000-00-00 00:00:00') {
            return null;
        }
        $ts = strtotime($editedAt);
        return $ts ? date('D, j M Y, h:i A', $ts) : null;
    }
}

if (!function_exists('aitf_format_activity_at')) {
    function aitf_format_activity_at(?string $dt): ?string {
        if (empty($dt) || $dt === '0000-00-00 00:00:00') {
            return null;
        }
        $ts = strtotime($dt);
        return $ts ? date('D, j M Y, h:i A', $ts) : null;
    }
}

if (!function_exists('aitf_resolve_web_actor')) {
    function aitf_resolve_web_actor(PDO $db): array {
        $uid = (int)($_SESSION['id'] ?? 0);
        $role = trim((string)($_SESSION['role'] ?? ''));
        $name = trim((string)($_SESSION['username'] ?? ($_SESSION['user_name'] ?? '')));

        if (($role === 'Auditor' || !empty($_SESSION['auditor_id'])) && $uid > 0) {
            $audId = !empty($_SESSION['auditor_id']) ? (int)$_SESSION['auditor_id'] : $uid;
            try {
                $aStmt = $db->prepare("SELECT login_email, auditor_email, auditor_number, auditor_name FROM `auditors` WHERE `auditors_id` = ? LIMIT 1");
                $aStmt->execute([$audId]);
                if ($aRow = $aStmt->fetch(PDO::FETCH_ASSOC)) {
                    $uStmt = $db->prepare("SELECT user_id, user_name, role FROM `user` WHERE role = 'Auditor' AND ((LOWER(email_id) = LOWER(?) AND email_id != '') OR (e_id = ? AND e_id != '') OR LOWER(user_name) = LOWER(?)) LIMIT 1");
                    $uStmt->execute([$aRow['login_email'] ?: $aRow['auditor_email'], $aRow['auditor_number'], $aRow['auditor_name']]);
                    if ($uRow = $uStmt->fetch(PDO::FETCH_ASSOC)) {
                        $uid = (int)$uRow['user_id'];
                        if ($name === '') $name = trim((string)$uRow['user_name']);
                        if ($role === '') $role = trim((string)$uRow['role']);
                    }
                    if ($name === '' && !empty($aRow['auditor_name'])) {
                        $name = trim((string)$aRow['auditor_name']);
                    }
                }
            } catch (Throwable $e) {}
        }

        if ($uid > 0 && ($name === '' || $role === '')) {
            try {
                $uStmt = $db->prepare("SELECT user_name, role FROM `user` WHERE `user_id` = ? LIMIT 1");
                $uStmt->execute([$uid]);
                if ($uRow = $uStmt->fetch(PDO::FETCH_ASSOC)) {
                    if ($name === '') $name = trim((string)($uRow['user_name'] ?? ''));
                    if ($role === '') $role = trim((string)($uRow['role'] ?? ''));
                }
            } catch (Throwable $e) {}
        }

        if ($name === '' && $uid > 0) {
            $name = 'User #' . $uid;
        }
        return ['user_id' => $uid, 'user_name' => $name, 'user_role' => $role];
    }
}

if (!function_exists('aitf_record_voice_play')) {
    function aitf_record_voice_play(PDO $db, int $attachmentId, int $userId, string $userName, string $userRole = '', string $source = 'web', ?int $taskId = null, ?int $legacyTaskId = null): bool {
        if ($attachmentId <= 0 || $userId <= 0) {
            return false;
        }
        aitf_ensure_task_media_schema($db);

        try {
            $aStmt = $db->prepare("SELECT id, task_id, legacy_task_id, attachment_type FROM `aitf_task_attachments` WHERE `id` = :id LIMIT 1");
            $aStmt->execute([':id' => $attachmentId]);
            $att = $aStmt->fetch(PDO::FETCH_ASSOC);
            if (!$att || !in_array((string)($att['attachment_type'] ?? ''), ['voice_note', 'voice'], true)) {
                return false;
            }

            $resolvedTaskId = !empty($att['task_id']) ? (int)$att['task_id'] : ((int)$taskId ?: 0);
            $resolvedLegacyId = !empty($att['legacy_task_id']) ? (int)$att['legacy_task_id'] : ((int)$legacyTaskId ?: 0);

            if ($resolvedTaskId <= 0 && $resolvedLegacyId > 0) {
                try {
                    $q = $db->prepare("SELECT id FROM `aitf_tasks` WHERE `legacy_task_id` = :lid LIMIT 1");
                    $q->execute([':lid' => $resolvedLegacyId]);
                    $resolvedTaskId = (int)$q->fetchColumn();
                } catch (Throwable $e) {}
            } elseif ($resolvedLegacyId <= 0 && $resolvedTaskId > 0) {
                try {
                    $q = $db->prepare("SELECT legacy_task_id FROM `aitf_tasks` WHERE `id` = :tid LIMIT 1");
                    $q->execute([':tid' => $resolvedTaskId]);
                    $resolvedLegacyId = (int)$q->fetchColumn();
                } catch (Throwable $e) {}
            }

            $safeName = trim($userName) !== '' ? trim($userName) : ('User #' . $userId);
            $safeRole = trim($userRole);
            $safeSource = ($source === 'app') ? 'app' : 'web';
            $nowStr = date('Y-m-d H:i:s');

            $ins = $db->prepare("
                INSERT INTO `aitf_task_voice_plays` (
                    `attachment_id`, `task_id`, `legacy_task_id`, `user_id`, `user_name`, `user_role`,
                    `source`, `play_count`, `first_played_at`, `last_played_at`
                ) VALUES (
                    :aid, :tid, :lid, :uid, :uname, :urole,
                    :src, 1, :now1, :now2
                )
                ON DUPLICATE KEY UPDATE
                    `task_id` = COALESCE(`task_id`, VALUES(`task_id`)),
                    `legacy_task_id` = COALESCE(`legacy_task_id`, VALUES(`legacy_task_id`)),
                    `user_name` = VALUES(`user_name`),
                    `user_role` = COALESCE(NULLIF(VALUES(`user_role`), ''), `user_role`),
                    `source` = IF(TIMESTAMPDIFF(SECOND, `last_played_at`, VALUES(`last_played_at`)) >= 15, VALUES(`source`), `source`),
                    `play_count` = IF(TIMESTAMPDIFF(SECOND, `last_played_at`, VALUES(`last_played_at`)) >= 15, `play_count` + 1, `play_count`),
                    `last_played_at` = IF(TIMESTAMPDIFF(SECOND, `last_played_at`, VALUES(`last_played_at`)) >= 15, VALUES(`last_played_at`), `last_played_at`)
            ");
            $ins->execute([
                ':aid' => $attachmentId,
                ':tid' => $resolvedTaskId > 0 ? $resolvedTaskId : null,
                ':lid' => $resolvedLegacyId > 0 ? $resolvedLegacyId : null,
                ':uid' => $userId,
                ':uname' => $safeName,
                ':urole' => $safeRole !== '' ? $safeRole : null,
                ':src' => $safeSource,
                ':now1' => $nowStr,
                ':now2' => $nowStr,
            ]);
            return true;
        } catch (Throwable $e) {
            error_log("aitf_record_voice_play error: " . $e->getMessage());
            return false;
        }
    }
}

if (!function_exists('aitf_get_voice_plays_for_media')) {
    function aitf_get_voice_plays_for_media(PDO $db, array $attachmentIds): array {
        aitf_ensure_task_media_schema($db);
        $ids = array_values(array_unique(array_filter(array_map('intval', $attachmentIds), static fn($v) => $v > 0)));
        if (empty($ids)) {
            return [];
        }
        $result = [];
        foreach ($ids as $id) {
            $result[$id] = [];
        }
        try {
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $stmt = $db->prepare("
                SELECT attachment_id, user_id, user_name, user_role, source, play_count, first_played_at, last_played_at
                FROM `aitf_task_voice_plays`
                WHERE `attachment_id` IN ({$placeholders})
                ORDER BY last_played_at DESC, id DESC
            ");
            $stmt->execute($ids);
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $aid = (int)$row['attachment_id'];
                $lastFmt = aitf_format_activity_at($row['last_played_at'] ?? null);
                $firstFmt = aitf_format_activity_at($row['first_played_at'] ?? null);
                $result[$aid][] = [
                    'user_id' => (int)$row['user_id'],
                    'user_name' => (string)$row['user_name'],
                    'user_role' => (string)($row['user_role'] ?? ''),
                    'source' => (string)($row['source'] ?? 'web'),
                    'play_count' => (int)($row['play_count'] ?? 1),
                    'first_played_at' => $row['first_played_at'],
                    'last_played_at' => $row['last_played_at'],
                    'first_played_at_formatted' => $firstFmt,
                    'last_played_at_formatted' => $lastFmt,
                    'played_at_formatted' => $lastFmt,
                ];
            }
        } catch (Throwable $e) {
            error_log("aitf_get_voice_plays_for_media error: " . $e->getMessage());
        }
        return $result;
    }
}

if (!function_exists('aitf_record_tasks_seen')) {
    function aitf_record_tasks_seen(PDO $db, array $taskIds, bool $isLegacyIds, int $userId, string $userName, string $userRole = '', string $source = 'web'): array {
        aitf_ensure_task_media_schema($db);
        $ids = array_values(array_unique(array_filter(array_map('intval', $taskIds), static fn($v) => $v > 0)));
        if (empty($ids) || $userId <= 0) {
            return [];
        }

        $safeName = trim($userName) !== '' ? trim($userName) : ('User #' . $userId);
        $safeRole = trim($userRole);
        $safeSource = ($source === 'app') ? 'app' : 'web';
        $nowStr = date('Y-m-d H:i:s');

        $pairs = [];
        try {
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            if ($isLegacyIds) {
                $pStmt = $db->prepare("SELECT id, legacy_task_id FROM `aitf_tasks` WHERE `legacy_task_id` IN ({$placeholders})");
            } else {
                $pStmt = $db->prepare("SELECT id, legacy_task_id FROM `aitf_tasks` WHERE `id` IN ({$placeholders})");
            }
            $pStmt->execute($ids);
            while ($r = $pStmt->fetch(PDO::FETCH_ASSOC)) {
                $tid = (int)($r['id'] ?? 0);
                $lid = (int)($r['legacy_task_id'] ?? 0);
                if ($tid > 0 && $lid > 0) {
                    aitf_link_media_ids($db, $tid, $lid);
                }
                $keyId = $isLegacyIds ? $lid : $tid;
                if ($keyId > 0) {
                    $pairs[$keyId] = ['tid' => $tid, 'lid' => $lid];
                }
            }
        } catch (Throwable $e) {}

        try {
            $ins = $db->prepare("
                INSERT INTO `aitf_task_seen_logs` (
                    `task_id`, `legacy_task_id`, `task_key`, `user_id`, `user_name`, `user_role`,
                    `source`, `seen_count`, `first_seen_at`, `last_seen_at`
                ) VALUES (
                    :tid, :lid, :tkey, :uid, :uname, :urole,
                    :src, 1, :now1, :now2
                )
                ON DUPLICATE KEY UPDATE
                    `task_id` = COALESCE(`task_id`, VALUES(`task_id`)),
                    `legacy_task_id` = COALESCE(`legacy_task_id`, VALUES(`legacy_task_id`)),
                    `user_name` = VALUES(`user_name`),
                    `user_role` = COALESCE(NULLIF(VALUES(`user_role`), ''), `user_role`),
                    `source` = IF(TIMESTAMPDIFF(SECOND, `last_seen_at`, VALUES(`last_seen_at`)) >= 30, VALUES(`source`), `source`),
                    `seen_count` = IF(TIMESTAMPDIFF(SECOND, `last_seen_at`, VALUES(`last_seen_at`)) >= 30, `seen_count` + 1, `seen_count`),
                    `last_seen_at` = IF(TIMESTAMPDIFF(SECOND, `last_seen_at`, VALUES(`last_seen_at`)) >= 30, VALUES(`last_seen_at`), `last_seen_at`)
            ");

            foreach ($ids as $id) {
                $tid = $pairs[$id]['tid'] ?? ($isLegacyIds ? 0 : $id);
                $lid = $pairs[$id]['lid'] ?? ($isLegacyIds ? $id : 0);
                $tKey = $tid > 0 ? ('T:' . $tid) : ('L:' . $lid);
                $ins->execute([
                    ':tid' => $tid > 0 ? $tid : null,
                    ':lid' => $lid > 0 ? $lid : null,
                    ':tkey' => $tKey,
                    ':uid' => $userId,
                    ':uname' => $safeName,
                    ':urole' => $safeRole !== '' ? $safeRole : null,
                    ':src' => $safeSource,
                    ':now1' => $nowStr,
                    ':now2' => $nowStr,
                ]);
            }
        } catch (Throwable $e) {
            error_log("aitf_record_tasks_seen error: " . $e->getMessage());
        }

        return aitf_get_seen_for_tasks($db, $ids, $isLegacyIds);
    }
}

if (!function_exists('aitf_get_seen_for_tasks')) {
    function aitf_get_seen_for_tasks(PDO $db, array $taskIds, bool $isLegacyIds = false): array {
        aitf_ensure_task_media_schema($db);
        $ids = array_values(array_unique(array_filter(array_map('intval', $taskIds), static fn($v) => $v > 0)));
        if (empty($ids)) {
            return [];
        }
        $result = [];
        foreach ($ids as $id) {
            $result[$id] = [];
        }
        try {
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $col = $isLegacyIds ? 'legacy_task_id' : 'task_id';
            $stmt = $db->prepare("
                SELECT task_id, legacy_task_id, user_id, user_name, user_role, source, seen_count, first_seen_at, last_seen_at
                FROM `aitf_task_seen_logs`
                WHERE `{$col}` IN ({$placeholders})
                ORDER BY last_seen_at DESC, id DESC
            ");
            $stmt->execute($ids);
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $keyId = (int)$row[$col];
                if (!isset($result[$keyId])) {
                    continue;
                }
                $lastFmt = aitf_format_activity_at($row['last_seen_at'] ?? null);
                $firstFmt = aitf_format_activity_at($row['first_seen_at'] ?? null);
                $result[$keyId][] = [
                    'user_id' => (int)$row['user_id'],
                    'user_name' => (string)$row['user_name'],
                    'user_role' => (string)($row['user_role'] ?? ''),
                    'source' => (string)($row['source'] ?? 'web'),
                    'seen_count' => (int)($row['seen_count'] ?? 1),
                    'first_seen_at' => $row['first_seen_at'],
                    'last_seen_at' => $row['last_seen_at'],
                    'first_seen_at_formatted' => $firstFmt,
                    'last_seen_at_formatted' => $lastFmt,
                    'seen_at_formatted' => $lastFmt,
                ];
            }
        } catch (Throwable $e) {
            error_log("aitf_get_seen_for_tasks error: " . $e->getMessage());
        }
        return $result;
    }
}

if (!function_exists('aitf_get_task_activity_detail')) {
    function aitf_get_task_activity_detail(PDO $db, int $taskId, bool $isLegacyId = false, string $urlPrefix = 'task_media.php'): array {
        $assignedToUid = 0;
        $assignedToName = '';
        if ($isLegacyId) {
            $stmt = $db->prepare("SELECT tm.id, tm.userid, u.user_name FROM `task_manager` tm LEFT JOIN `user` u ON tm.userid = u.user_id WHERE tm.id = :id LIMIT 1");
            $stmt->execute([':id' => $taskId]);
            if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $assignedToUid = (int)($row['userid'] ?? 0);
                $assignedToName = trim((string)($row['user_name'] ?? ''));
            }
        } else {
            $stmt = $db->prepare("SELECT id, assigned_to_user_id, assigned_to_name FROM `aitf_tasks` WHERE id = :id LIMIT 1");
            $stmt->execute([':id' => $taskId]);
            if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $assignedToUid = (int)($row['assigned_to_user_id'] ?? 0);
                $assignedToName = trim((string)($row['assigned_to_name'] ?? ''));
            }
        }

        $seenMap = aitf_get_seen_for_tasks($db, [$taskId], $isLegacyId);
        $mediaMap = aitf_get_media_for_tasks($db, [$taskId], $isLegacyId, $urlPrefix);
        $voiceNote = $mediaMap[$taskId]['voice_note'] ?? null;

        return [
            'task_id' => $taskId,
            'assigned_to_user_id' => $assignedToUid,
            'assigned_to_name' => $assignedToName,
            'seen_by' => $seenMap[$taskId] ?? [],
            'has_voice_note' => !empty($voiceNote),
            'voice_note' => $voiceNote,
            'voice_plays' => $voiceNote['voice_plays'] ?? [],
        ];
    }
}
