<?php
/**
 * AJAX Controller for Task Management
 */

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/include/session_helper.php';
aitf_start_session();

require_once __DIR__ . '/dbConnect.php';
require_once __DIR__ . '/include/rbac_helper.php';
require_once __DIR__ . '/include/staff_guidelines_lib.php';
if (file_exists(__DIR__ . '/include/task_media_helper.php')) {
    require_once __DIR__ . '/include/task_media_helper.php';
}
require_once __DIR__ . '/include/task_lib.php';

date_default_timezone_set('Asia/Kolkata');

$loggedInUserId = (int)($_SESSION['id'] ?? 0);
$loggedInRole = (string)($_SESSION['role'] ?? '');
$loggedInUsername = (string)($_SESSION['username'] ?? '');

// If auditor session, map to user_id from user table so task permissions match target user_id
if (($loggedInRole === 'Auditor' || !empty($_SESSION['auditor_id'])) && $loggedInUserId > 0) {
    $audId = !empty($_SESSION['auditor_id']) ? (int)$_SESSION['auditor_id'] : $loggedInUserId;
    try {
        $aStmt = $db->prepare("SELECT login_email, auditor_email, auditor_number, auditor_name FROM auditors WHERE auditors_id = ? LIMIT 1");
        $aStmt->execute([$audId]);
        if ($aRow = $aStmt->fetch(PDO::FETCH_ASSOC)) {
            $uStmt = $db->prepare("SELECT user_id, role FROM user WHERE role = 'Auditor' AND ((LOWER(email_id) = LOWER(?) AND email_id != '') OR (e_id = ? AND e_id != '') OR LOWER(user_name) = LOWER(?)) LIMIT 1");
            $uStmt->execute([$aRow['login_email'] ?: $aRow['auditor_email'], $aRow['auditor_number'], $aRow['auditor_name']]);
            if ($uRow = $uStmt->fetch(PDO::FETCH_ASSOC)) {
                $loggedInUserId = (int)$uRow['user_id'];
            }
        }
    } catch (Exception $e) {}
}

if ($loggedInUserId <= 0 && empty($loggedInUsername)) {
    echo json_encode(['success' => false, 'error' => 'Your session has expired. Please log in again.']);
    exit;
}

$canManage = aitf_can_manage_tasks($loggedInRole);
$action = trim((string)($_REQUEST['action'] ?? ($_GET['action'] ?? ($_POST['action'] ?? ''))));

switch ($action) {

    // -------------------------------------------------------------
    // 1. Fetch tasks for a specific user
    // -------------------------------------------------------------
    case 'get_tasks':
        $targetUserId = !empty($_GET['user_id']) ? (int)$_GET['user_id'] : $loggedInUserId;
        $status = trim((string)($_GET['status'] ?? 'all'));
        $search = trim((string)($_GET['search'] ?? ''));

        // Check permission: self, top management, or explicitly permitted
        if (!aitf_can_user_view_task_dashboard($db, $loggedInUserId, $targetUserId, $loggedInRole)) {
            foreach ($tasks as &$t) {
            $t['can_edit'] = function_exists('aitf_can_user_edit_task')
                ? aitf_can_user_edit_task($t, $loggedInUserId, $loggedInRole, (int)($_SESSION['id'] ?? 0), (int)($_SESSION['auditor_id'] ?? 0))
                : false;
        }
        unset($t);

        echo json_encode(['success' => false, 'error' => 'Permission denied to view this user\'s tasks.']);
            exit;
        }

        $tasks = aitf_get_user_tasks($db, $targetUserId, ['status' => $status, 'search' => $search]);
        
        $pendingCount = 0;
        $completedCount = 0;
        foreach ($tasks as $t) {
            if ($t['status'] === 'completed') {
                $completedCount++;
            } else {
                $pendingCount++;
            }
        }

        foreach ($tasks as &$t) {
            $t['can_edit'] = function_exists('aitf_can_user_edit_task')
                ? aitf_can_user_edit_task($t, $loggedInUserId, $loggedInRole, (int)($_SESSION['id'] ?? 0), (int)($_SESSION['auditor_id'] ?? 0))
                : false;
        }
        unset($t);

        echo json_encode([
            'success' => true,
            'tasks' => $tasks,
            'counts' => [
                'total' => count($tasks),
                'pending' => $pendingCount,
                'completed' => $completedCount
            ],
            'current_user_id' => $loggedInUserId,
            'target_user_id' => $targetUserId,
            'can_add' => $canManage,
            'can_delete' => aitf_can_delete_tasks($loggedInRole),
            'is_self' => ($targetUserId === $loggedInUserId)
        ]);
        exit;

    // -------------------------------------------------------------
    // -------------------------------------------------------------
    // 2. Create and assign a task (Management, Admin, Finance, or Self)
    // -------------------------------------------------------------
    case 'create_task':
        $assignedToId = (int)($_POST['assigned_to_user_id'] ?? 0);
        $assignedToKey = trim((string)($_POST['assigned_to_user_key'] ?? ''));

        // Resolve user ID from key if needed (e.g. "user_72")
        if ($assignedToId <= 0 && !empty($assignedToKey)) {
            $assignedToId = (int)preg_replace('/[^0-9]/', '', $assignedToKey);
        }

        if ($assignedToId <= 0) {
            $assignedToId = $loggedInUserId;
        }

        // Permission: Management can assign to anyone; staff/auditors can create tasks for themselves
        $isSelfAssign = ($assignedToId === $loggedInUserId) 
            || ($loggedInRole === 'Auditor' && (
                $assignedToId === (int)($_SESSION['auditor_id'] ?? 0) 
                || $assignedToId === (int)($_SESSION['id'] ?? 0)
                || empty($_POST['also_assign_to_uids'])
            ));

        if (!$canManage && !$isSelfAssign) {
            foreach ($tasks as &$t) {
            $t['can_edit'] = function_exists('aitf_can_user_edit_task')
                ? aitf_can_user_edit_task($t, $loggedInUserId, $loggedInRole, (int)($_SESSION['id'] ?? 0), (int)($_SESSION['auditor_id'] ?? 0))
                : false;
        }
        unset($t);

        echo json_encode([
                'success' => false,
                'error' => 'You do not have permission to assign tasks to other users.'
            ]);
            exit;
        }

        // Ensure task is assigned to current mapped user ID if self-assigning
        if (!$canManage && $isSelfAssign) {
            $assignedToId = $loggedInUserId;
        }

        $title = trim((string)($_POST['title'] ?? ''));
        $voiceDuration = isset($_POST['voice_note_duration']) && $_POST['voice_note_duration'] !== ''
            ? (int)$_POST['voice_note_duration']
            : null;
        $voiceMeta = null;
        $attachmentMetas = [];

        if (function_exists('aitf_ensure_task_media_schema')) {
            aitf_ensure_task_media_schema($db);
        }
        if (!empty($_FILES['voice_note']) && ($_FILES['voice_note']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $vRes = aitf_save_task_uploaded_file($_FILES['voice_note'], 'voice_note', $voiceDuration);
            if (!$vRes['success']) {
                foreach ($tasks as &$t) {
            $t['can_edit'] = function_exists('aitf_can_user_edit_task')
                ? aitf_can_user_edit_task($t, $loggedInUserId, $loggedInRole, (int)($_SESSION['id'] ?? 0), (int)($_SESSION['auditor_id'] ?? 0))
                : false;
        }
        unset($t);

        echo json_encode(['success' => false, 'error' => $vRes['error']]);
                exit;
            }
            $voiceMeta = $vRes;
        }
        $uploadedFiles = [];
        if (function_exists('aitf_normalize_files_array')) {
            $uploadedFiles = array_merge(
                aitf_normalize_files_array('attachments'),
                aitf_normalize_files_array('attachment')
            );
        }
        foreach ($uploadedFiles as $uFile) {
            $aRes = aitf_save_task_uploaded_file($uFile, 'file');
            if (!$aRes['success']) {
                foreach ($tasks as &$t) {
            $t['can_edit'] = function_exists('aitf_can_user_edit_task')
                ? aitf_can_user_edit_task($t, $loggedInUserId, $loggedInRole, (int)($_SESSION['id'] ?? 0), (int)($_SESSION['auditor_id'] ?? 0))
                : false;
        }
        unset($t);

        echo json_encode(['success' => false, 'error' => $aRes['error']]);
                exit;
            }
            $attachmentMetas[] = $aRes;
        }

        if ($title === '' && $voiceMeta === null && empty($attachmentMetas)) {
            foreach ($tasks as &$t) {
            $t['can_edit'] = function_exists('aitf_can_user_edit_task')
                ? aitf_can_user_edit_task($t, $loggedInUserId, $loggedInRole, (int)($_SESSION['id'] ?? 0), (int)($_SESSION['auditor_id'] ?? 0))
                : false;
        }
        unset($t);

        echo json_encode(['success' => false, 'error' => 'Task title, voice note, or attachment is required.']);
            exit;
        }

        // Fetch user name and role
        $assignedToName = trim((string)($_POST['assigned_to_name'] ?? ''));
        $assignedToRole = trim((string)($_POST['assigned_to_role'] ?? ''));
        if ($assignedToName === '') {
            $uStmt = $db->prepare("SELECT user_name, role FROM `user` WHERE `user_id` = :id LIMIT 1");
            $uStmt->execute([':id' => $assignedToId]);
            if ($u = $uStmt->fetch(PDO::FETCH_ASSOC)) {
                $assignedToName = $u['user_name'];
                $assignedToRole = $u['role'] ?: 'Staff';
            } else {
                // Check auditors table if applicable
                $audStmt = $db->prepare("SELECT auditor_name FROM `auditors` WHERE `auditors_id` = :id LIMIT 1");
                $audStmt->execute([':id' => $assignedToId]);
                if ($aud = $audStmt->fetch(PDO::FETCH_ASSOC)) {
                    $assignedToName = $aud['auditor_name'];
                    $assignedToRole = 'Auditor';
                } else {
                    $assignedToName = $loggedInUsername ?: 'Staff';
                    $assignedToRole = $loggedInRole ?: 'Staff';
                }
            }
        }

        $dueDate = trim((string)($_POST['due_date'] ?? ''));
        if (empty($dueDate) || $dueDate === '0000-00-00') {
            $dueDate = null;
        }

        $res = aitf_create_task($db, [
            'title' => $title,
            'description' => trim((string)($_POST['description'] ?? '')),
            'assigned_to_user_id' => $assignedToId,
            'assigned_to_user_type' => 'user',
            'assigned_to_user_key' => 'user_' . $assignedToId,
            'assigned_to_name' => $assignedToName,
            'assigned_to_role' => $assignedToRole,
            'assigned_by_user_id' => $loggedInUserId,
            'assigned_by_name' => $loggedInUsername,
            'assigned_by_role' => $loggedInRole,
            'due_date' => $dueDate,
            'is_important' => !empty($_POST['is_important']) ? 1 : 0,
            'reminder_time' => trim((string)($_POST['reminder_time'] ?? '')),
            'voice_note_meta' => $voiceMeta,
            'attachments_meta' => $attachmentMetas,
        ]);

        // Process "Also assign to" additional users if requested (Top Mgmt, Admin, Finance, Managers)
        $alsoAssignedCount = 0;
        $alsoAssignUids = $_POST['also_assign_to_uids'] ?? [];
        if (!is_array($alsoAssignUids)) {
            $alsoAssignUids = array_filter(array_map('intval', explode(',', (string)$alsoAssignUids)));
        }

        if (!empty($alsoAssignUids) && $canManage) {
            foreach ($alsoAssignUids as $extraUid) {
                $extraUid = (int)$extraUid;
                if ($extraUid <= 0 || $extraUid === $assignedToId) {
                    continue;
                }

                $extraName = '';
                $extraRole = 'Staff';
                try {
                    $uStmt = $db->prepare("SELECT user_name, role FROM `user` WHERE `user_id` = :id LIMIT 1");
                    $uStmt->execute([':id' => $extraUid]);
                    if ($u = $uStmt->fetch(PDO::FETCH_ASSOC)) {
                        $extraName = $u['user_name'];
                        $extraRole = $u['role'] ?: 'Staff';
                    }
                } catch (Throwable $e) {}

                if ($extraName !== '') {
                    aitf_create_task($db, [
                        'title' => $title,
                        'description' => trim((string)($_POST['description'] ?? '')),
                        'assigned_to_user_id' => $extraUid,
                        'assigned_to_user_type' => 'user',
                        'assigned_to_user_key' => 'user_' . $extraUid,
                        'assigned_to_name' => $extraName,
                        'assigned_to_role' => $extraRole,
                        'assigned_by_user_id' => $loggedInUserId,
                        'assigned_by_name' => $loggedInUsername,
                        'assigned_by_role' => $loggedInRole,
                        'due_date' => $dueDate,
                        'is_important' => !empty($_POST['is_important']) ? 1 : 0,
                        'reminder_time' => trim((string)($_POST['reminder_time'] ?? '')),
                        'voice_note_meta' => $voiceMeta,
                        'attachments_meta' => $attachmentMetas,
                    ]);
                    $alsoAssignedCount++;
                }
            }
        }

        if (is_array($res)) {
            $res['also_assigned_count'] = $alsoAssignedCount;
        }

        echo json_encode($res);
        exit;

    // -------------------------------------------------------------
    // 3. Mark task completed / uncompleted (Assigned User or Management)
    // -------------------------------------------------------------
    case 'toggle_status':
        $taskId = (int)($_POST['task_id'] ?? 0);
        if ($taskId <= 0) {
            foreach ($tasks as &$t) {
            $t['can_edit'] = function_exists('aitf_can_user_edit_task')
                ? aitf_can_user_edit_task($t, $loggedInUserId, $loggedInRole, (int)($_SESSION['id'] ?? 0), (int)($_SESSION['auditor_id'] ?? 0))
                : false;
        }
        unset($t);

        echo json_encode(['success' => false, 'error' => 'Invalid task ID.']);
            exit;
        }

        // Assigned user or Management can toggle status
        $res = aitf_toggle_task_status($db, $taskId, $loggedInUserId, $loggedInRole);
        echo json_encode($res);
        exit;

    // -------------------------------------------------------------
    // 4. Toggle Star / Important
    // -------------------------------------------------------------
    case 'toggle_star':
        $taskId = (int)($_POST['task_id'] ?? 0);
        if ($taskId <= 0) {
            foreach ($tasks as &$t) {
            $t['can_edit'] = function_exists('aitf_can_user_edit_task')
                ? aitf_can_user_edit_task($t, $loggedInUserId, $loggedInRole, (int)($_SESSION['id'] ?? 0), (int)($_SESSION['auditor_id'] ?? 0))
                : false;
        }
        unset($t);

        echo json_encode(['success' => false, 'error' => 'Invalid task ID.']);
            exit;
        }

        $res = aitf_toggle_task_importance($db, $taskId, $loggedInUserId);
        echo json_encode($res);
        exit;

    // -------------------------------------------------------------
    // 5. Edit task message (Creator / Assigner or Top Management)
    // -------------------------------------------------------------
    case 'edit_task':
        $taskId = (int)($_POST['task_id'] ?? 0);
        if ($taskId <= 0) {
            echo json_encode(['success' => false, 'error' => 'Invalid task ID.']);
            exit;
        }

        $newTitle = (string)($_POST['title'] ?? '');
        $newDescription = array_key_exists('description', $_POST) ? (string)$_POST['description'] : null;
        $res = aitf_edit_task($db, $taskId, $newTitle, $newDescription, $loggedInUserId, $loggedInRole, $loggedInUsername);
        if (!empty($res['success']) && is_array($res['task'])) {
            $res['task']['can_edit'] = true;
        }
        echo json_encode($res);
        exit;

    // -------------------------------------------------------------
    // 6. Delete task (Top Mgmt, Admin, and Finance only)
    // -------------------------------------------------------------
    case 'delete_task':
        $taskId = (int)($_POST['task_id'] ?? 0);
        if ($taskId <= 0) {
            foreach ($tasks as &$t) {
            $t['can_edit'] = function_exists('aitf_can_user_edit_task')
                ? aitf_can_user_edit_task($t, $loggedInUserId, $loggedInRole, (int)($_SESSION['id'] ?? 0), (int)($_SESSION['auditor_id'] ?? 0))
                : false;
        }
        unset($t);

        echo json_encode(['success' => false, 'error' => 'Invalid task ID.']);
            exit;
        }

        $res = aitf_delete_task($db, $taskId, $loggedInUserId, $loggedInRole);
        echo json_encode($res);
        exit;

    // -------------------------------------------------------------
    // 6. Fetch all system users for Assignee dropdown
    // -------------------------------------------------------------
    case 'get_assignable_users':
        if (!$canManage) {
            foreach ($tasks as &$t) {
            $t['can_edit'] = function_exists('aitf_can_user_edit_task')
                ? aitf_can_user_edit_task($t, $loggedInUserId, $loggedInRole, (int)($_SESSION['id'] ?? 0), (int)($_SESSION['auditor_id'] ?? 0))
                : false;
        }
        unset($t);

        echo json_encode(['success' => false, 'error' => 'Permission denied.']);
            exit;
        }

        $users = [];
        if (function_exists('aitf_get_all_system_users')) {
            $users = array_values(aitf_get_all_system_users($db, false));
        }

        foreach ($tasks as &$t) {
            $t['can_edit'] = function_exists('aitf_can_user_edit_task')
                ? aitf_can_user_edit_task($t, $loggedInUserId, $loggedInRole, (int)($_SESSION['id'] ?? 0), (int)($_SESSION['auditor_id'] ?? 0))
                : false;
        }
        unset($t);

        echo json_encode(['success' => true, 'users' => $users]);
        exit;

    // -------------------------------------------------------------
    // 7. Save Dashboard Permissions (Top Management only)
    // -------------------------------------------------------------
    case 'save_dashboard_permissions':
        if (!aitf_is_top_mgmt_task_user($loggedInRole)) {
            foreach ($tasks as &$t) {
            $t['can_edit'] = function_exists('aitf_can_user_edit_task')
                ? aitf_can_user_edit_task($t, $loggedInUserId, $loggedInRole, (int)($_SESSION['id'] ?? 0), (int)($_SESSION['auditor_id'] ?? 0))
                : false;
        }
        unset($t);

        echo json_encode(['success' => false, 'error' => 'Permission denied. Only Top Management can configure dashboard permissions.']);
            exit;
        }

        $viewerUserId = (int)($_POST['viewer_user_id'] ?? 0);
        $targetUserIds = isset($_POST['target_user_ids']) && is_array($_POST['target_user_ids']) ? $_POST['target_user_ids'] : [];

        if ($viewerUserId <= 0) {
            foreach ($tasks as &$t) {
            $t['can_edit'] = function_exists('aitf_can_user_edit_task')
                ? aitf_can_user_edit_task($t, $loggedInUserId, $loggedInRole, (int)($_SESSION['id'] ?? 0), (int)($_SESSION['auditor_id'] ?? 0))
                : false;
        }
        unset($t);

        echo json_encode(['success' => false, 'error' => 'Please select a valid user.']);
            exit;
        }

        $res = aitf_save_user_dashboard_permissions($db, $viewerUserId, $targetUserIds, $loggedInUserId);
        echo json_encode($res);
        exit;

    // -------------------------------------------------------------
    // 8. Get User Dashboard Permissions (Top Management only)
    // -------------------------------------------------------------
    case 'get_user_dashboard_permissions':
        if (!aitf_is_top_mgmt_task_user($loggedInRole)) {
            foreach ($tasks as &$t) {
            $t['can_edit'] = function_exists('aitf_can_user_edit_task')
                ? aitf_can_user_edit_task($t, $loggedInUserId, $loggedInRole, (int)($_SESSION['id'] ?? 0), (int)($_SESSION['auditor_id'] ?? 0))
                : false;
        }
        unset($t);

        echo json_encode(['success' => false, 'error' => 'Permission denied.']);
            exit;
        }

        $viewerUserId = (int)($_GET['viewer_user_id'] ?? 0);
        if ($viewerUserId <= 0) {
            foreach ($tasks as &$t) {
            $t['can_edit'] = function_exists('aitf_can_user_edit_task')
                ? aitf_can_user_edit_task($t, $loggedInUserId, $loggedInRole, (int)($_SESSION['id'] ?? 0), (int)($_SESSION['auditor_id'] ?? 0))
                : false;
        }
        unset($t);

        echo json_encode(['success' => false, 'error' => 'Invalid user ID.']);
            exit;
        }

        aitf_ensure_task_permissions_schema($db);
        $targetIds = [];
        try {
            $stmt = $db->prepare("SELECT target_user_id FROM `aitf_task_dashboard_permissions` WHERE `viewer_user_id` = :vid");
            $stmt->execute([':vid' => $viewerUserId]);
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $targetIds[] = (int)$row['target_user_id'];
            }
        } catch (Throwable $e) {}

        foreach ($tasks as &$t) {
            $t['can_edit'] = function_exists('aitf_can_user_edit_task')
                ? aitf_can_user_edit_task($t, $loggedInUserId, $loggedInRole, (int)($_SESSION['id'] ?? 0), (int)($_SESSION['auditor_id'] ?? 0))
                : false;
        }
        unset($t);

        echo json_encode(['success' => true, 'target_user_ids' => $targetIds]);
        exit;

    // -------------------------------------------------------------
    // 9. Revoke User Dashboard Permissions (Top Management only)
    // -------------------------------------------------------------
    case 'revoke_user_dashboard_permissions':
        if (!aitf_is_top_mgmt_task_user($loggedInRole)) {
            foreach ($tasks as &$t) {
            $t['can_edit'] = function_exists('aitf_can_user_edit_task')
                ? aitf_can_user_edit_task($t, $loggedInUserId, $loggedInRole, (int)($_SESSION['id'] ?? 0), (int)($_SESSION['auditor_id'] ?? 0))
                : false;
        }
        unset($t);

        echo json_encode(['success' => false, 'error' => 'Permission denied.']);
            exit;
        }

        $viewerUserId = (int)($_POST['viewer_user_id'] ?? 0);
        if ($viewerUserId <= 0) {
            foreach ($tasks as &$t) {
            $t['can_edit'] = function_exists('aitf_can_user_edit_task')
                ? aitf_can_user_edit_task($t, $loggedInUserId, $loggedInRole, (int)($_SESSION['id'] ?? 0), (int)($_SESSION['auditor_id'] ?? 0))
                : false;
        }
        unset($t);

        echo json_encode(['success' => false, 'error' => 'Invalid user ID.']);
            exit;
        }

        aitf_ensure_task_permissions_schema($db);
        try {
            $del = $db->prepare("DELETE FROM `aitf_task_dashboard_permissions` WHERE `viewer_user_id` = :vid");
            $del->execute([':vid' => $viewerUserId]);
            foreach ($tasks as &$t) {
            $t['can_edit'] = function_exists('aitf_can_user_edit_task')
                ? aitf_can_user_edit_task($t, $loggedInUserId, $loggedInRole, (int)($_SESSION['id'] ?? 0), (int)($_SESSION['auditor_id'] ?? 0))
                : false;
        }
        unset($t);

        echo json_encode(['success' => true]);
        } catch (Throwable $e) {
            foreach ($tasks as &$t) {
            $t['can_edit'] = function_exists('aitf_can_user_edit_task')
                ? aitf_can_user_edit_task($t, $loggedInUserId, $loggedInRole, (int)($_SESSION['id'] ?? 0), (int)($_SESSION['auditor_id'] ?? 0))
                : false;
        }
        unset($t);

        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
        exit;

    case 'mark_tasks_seen':
        $rawIds = $_POST['task_ids'] ?? ($_REQUEST['task_ids'] ?? []);
        if (is_string($rawIds)) {
            $rawIds = explode(',', $rawIds);
        }
        $ids = is_array($rawIds) ? array_values(array_unique(array_filter(array_map('intval', $rawIds), static fn($v) => $v > 0))) : [];
        if (empty($ids)) {
            echo json_encode(['success' => true, 'seen_map' => []]);
            exit;
        }
        $actor = function_exists('aitf_resolve_web_actor')
            ? aitf_resolve_web_actor($db)
            : ['user_id' => $loggedInUserId, 'user_name' => $loggedInUsername, 'user_role' => $loggedInRole];
        $seenMap = function_exists('aitf_record_tasks_seen')
            ? aitf_record_tasks_seen($db, $ids, false, (int)$actor['user_id'], (string)$actor['user_name'], (string)$actor['user_role'], 'web')
            : [];
        echo json_encode(['success' => true, 'seen_map' => $seenMap]);
        exit;

    case 'record_voice_play':
        $mediaId = (int)($_POST['media_id'] ?? ($_REQUEST['media_id'] ?? 0));
        $taskId = (int)($_POST['task_id'] ?? ($_REQUEST['task_id'] ?? 0));
        if ($mediaId <= 0) {
            echo json_encode(['success' => false, 'error' => 'Invalid media ID.']);
            exit;
        }
        $actor = function_exists('aitf_resolve_web_actor')
            ? aitf_resolve_web_actor($db)
            : ['user_id' => $loggedInUserId, 'user_name' => $loggedInUsername, 'user_role' => $loggedInRole];
        if (function_exists('aitf_record_voice_play')) {
            aitf_record_voice_play($db, $mediaId, (int)$actor['user_id'], (string)$actor['user_name'], (string)$actor['user_role'], 'web', $taskId > 0 ? $taskId : null, null);
        }
        $plays = function_exists('aitf_get_voice_plays_for_media')
            ? (aitf_get_voice_plays_for_media($db, [$mediaId])[$mediaId] ?? [])
            : [];
        echo json_encode(['success' => true, 'media_id' => $mediaId, 'voice_plays' => $plays]);
        exit;

    case 'get_task_activity':
        $taskId = (int)($_REQUEST['task_id'] ?? 0);
        if ($taskId <= 0) {
            echo json_encode(['success' => false, 'error' => 'Invalid task ID.']);
            exit;
        }
        try {
            $chk = $db->prepare("SELECT id FROM `aitf_tasks` WHERE `id` = :id AND `is_deleted` = 0 LIMIT 1");
            $chk->execute([':id' => $taskId]);
            if (!$chk->fetchColumn()) {
                echo json_encode(['success' => false, 'error' => 'Task not found.']);
                exit;
            }
            $activity = function_exists('aitf_get_task_activity_detail')
                ? aitf_get_task_activity_detail($db, $taskId, false, 'task_media.php')
                : ['task_id' => $taskId, 'assigned_to_user_id' => 0, 'assigned_to_name' => '', 'seen_by' => [], 'has_voice_note' => false, 'voice_plays' => []];
            echo json_encode(['success' => true, 'activity' => $activity]);
        } catch (Throwable $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
        exit;

    default:
        foreach ($tasks as &$t) {
            $t['can_edit'] = function_exists('aitf_can_user_edit_task')
                ? aitf_can_user_edit_task($t, $loggedInUserId, $loggedInRole, (int)($_SESSION['id'] ?? 0), (int)($_SESSION['auditor_id'] ?? 0))
                : false;
        }
        unset($t);

        echo json_encode(['success' => false, 'error' => 'Unknown action requested.']);
        exit;
}
