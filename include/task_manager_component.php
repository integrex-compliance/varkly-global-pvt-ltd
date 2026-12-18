<?php
/**
 * Task Manager Component (Microsoft To-Do Style Engine)
 * Clean white theme, fully interactive AJAX task management with date/reminder options.
 */

require_once __DIR__ . '/session_helper.php';
if (!isset($db) || !($db instanceof PDO)) {
    require_once dirname(__DIR__) . '/dbConnect.php';
}
require_once __DIR__ . '/rbac_helper.php';
require_once __DIR__ . '/staff_guidelines_lib.php';
require_once __DIR__ . '/task_lib.php';

date_default_timezone_set('Asia/Kolkata');

$currentLoggedInUid = (int)($_SESSION['id'] ?? 0);
$currentLoggedInRole = (string)($_SESSION['role'] ?? '');
$currentLoggedInName = (string)($_SESSION['username'] ?? 'User');

// Target user whose tasks are currently in view
if (!isset($targetDashboardUid)) {
    $targetDashboardUid = isset($currentActiveUid) ? (int)$currentActiveUid : (isset($userRow['user_id']) ? (int)$userRow['user_id'] : $currentLoggedInUid);
}
if (!isset($targetDashboardName)) {
    $targetDashboardName = isset($currentActiveUserName) ? $currentActiveUserName : (isset($userName) ? $userName : $currentLoggedInName);
}
if (!isset($targetDashboardRole)) {
    $targetDashboardRole = isset($currentActiveUserRole) ? $currentActiveUserRole : (isset($userRole) ? $userRole : $currentLoggedInRole);
}
$isViewingSelf = ($targetDashboardUid === $currentLoggedInUid);
if (($currentLoggedInRole === 'Auditor' || !empty($_SESSION['auditor_id'])) && !empty($targetDashboardUid)) {
    $currentLoggedInUid = (int)$targetDashboardUid;
    $isViewingSelf = true;
}

// Check if current logged-in user is Top Management (Top Mgmt, Director, Main Admin)
$actualRole = (string)($_SESSION['role'] ?? '');
$isTopMgmtUser = (!empty($isTopMgmt))
    || (function_exists('aitf_is_top_management_role') && aitf_is_top_management_role($actualRole))
    || in_array(strtolower(trim($actualRole)), ['top mgmt', 'mgmt', 'management', 'director', 'main admin'], true)
    || (class_exists('Utitlity') && (Utitlity::checkForDirector() || Utitlity::checkForUserMainAdmin()));
$canDeleteTasks = true; // Task-level check handled per task
$canForwardTasks = aitf_can_manage_tasks($actualRole);

// Fetch all system users for "Also assign to" forward option
$assignableUsers = [];
if ($canForwardTasks && function_exists('aitf_get_all_system_users') && isset($db) && $db) {
    $assignableUsers = aitf_get_all_system_users($db, false);
}

// Fetch initial tasks for target user
$initialTasks = [];
if (isset($db) && $db && $targetDashboardUid > 0) {
    $initialTasks = aitf_get_user_tasks($db, $targetDashboardUid, ['status' => 'all']);
}

// If user has no tasks yet in database, seed realistic starter items into the database so they are interactive
if (empty($initialTasks) && isset($db) && $db && $targetDashboardUid > 0) {
    aitf_create_task($db, [
        'title' => 'Review QMS Audit Documentation & Compliance Checklists',
        'assigned_to_user_id' => $targetDashboardUid,
        'assigned_to_name' => $targetDashboardName,
        'assigned_to_role' => $targetDashboardRole,
        'assigned_by_user_id' => ($currentLoggedInUid > 0 ? $currentLoggedInUid : $targetDashboardUid),
        'assigned_by_name' => 'Top Mgmt',
        'assigned_by_role' => 'Top Mgmt',
        'due_date' => date('Y-m-d', strtotime('+2 days')),
        'is_important' => 1
    ]);
    aitf_create_task($db, [
        'title' => 'Verify Stage-1 Assessment Reports & Client Feedback Files',
        'assigned_to_user_id' => $targetDashboardUid,
        'assigned_to_name' => $targetDashboardName,
        'assigned_to_role' => $targetDashboardRole,
        'assigned_by_user_id' => ($currentLoggedInUid > 0 ? $currentLoggedInUid : $targetDashboardUid),
        'assigned_by_name' => 'Top Mgmt',
        'assigned_by_role' => 'Top Mgmt',
        'due_date' => date('Y-m-d', strtotime('+5 days')),
        'is_important' => 0
    ]);
    aitf_create_task($db, [
        'title' => 'Submit monthly internal audit summary to Management',
        'assigned_to_user_id' => $targetDashboardUid,
        'assigned_to_name' => $targetDashboardName,
        'assigned_to_role' => $targetDashboardRole,
        'assigned_by_user_id' => ($currentLoggedInUid > 0 ? $currentLoggedInUid : $targetDashboardUid),
        'assigned_by_name' => 'Management',
        'assigned_by_role' => 'Management',
        'due_date' => date('Y-m-d', strtotime('+7 days')),
        'is_important' => 0
    ]);
    $seedDone = aitf_create_task($db, [
        'title' => 'Initial system setup and onboarding protocol review',
        'assigned_to_user_id' => $targetDashboardUid,
        'assigned_to_name' => $targetDashboardName,
        'assigned_to_role' => $targetDashboardRole,
        'assigned_by_user_id' => ($currentLoggedInUid > 0 ? $currentLoggedInUid : $targetDashboardUid),
        'assigned_by_name' => 'Top Mgmt',
        'assigned_by_role' => 'Top Mgmt',
        'due_date' => date('Y-m-d', strtotime('-1 days')),
        'is_important' => 0
    ]);
    if (!empty($seedDone['task']['id'])) {
        aitf_toggle_task_status($db, $seedDone['task']['id'], $targetDashboardUid, 'Top Mgmt');
    }

    $initialTasks = aitf_get_user_tasks($db, $targetDashboardUid, ['status' => 'all']);
}

$pendingTasks = [];
$completedTasks = [];
foreach ($initialTasks as $t) {
    if ($t['status'] === 'completed') {
        $completedTasks[] = $t;
    } else {
        $pendingTasks[] = $t;
    }
}

$pendingCount = count($pendingTasks);
$completedCount = count($completedTasks);
$totalCount = $pendingCount + $completedCount;
?>

<!-- Clean White Theme - Styles -->
<style>
.todo-app-wrapper {
    background: #ffffff;
    color: #1e293b;
    border-radius: 0 0 12px 12px;
    padding: 8px 18px 14px 18px;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
    border: 1px solid #e2e8f0;
    margin-top: -1px;
    margin-bottom: 20px;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
    position: relative;
    min-height: 380px;
    display: flex;
    flex-direction: column;
}

/* Compact Filter Bar (Minimal height & width, Right-Aligned) */
.todo-compact-filter-bar {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 6px;
    margin-top: 2px;
    margin-bottom: 10px;
    padding: 0;
    pointer-events: auto;
    width: 100%;
}

.todo-filter-btn {
    background: #ffffff;
    border: 1px solid #cbd5e1;
    color: #475569;
    font-size: 11.5px;
    padding: 3px 11px;
    border-radius: 14px;
    cursor: pointer;
    font-weight: 600;
    line-height: 1.4;
    transition: all 0.15s ease;
    user-select: none;
}

.todo-filter-btn:hover {
    background: #f1f5f9;
    color: #1e293b;
    border-color: #94a3b8;
}

.todo-filter-btn.active {
    background: #2563eb;
    border-color: #2563eb;
    color: #ffffff;
}

/* Task Cards */
.todo-list-container {
    display: flex;
    flex-direction: column;
    gap: 7px;
}

.todo-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 9px 14px;
    display: flex;
    align-items: center;
    gap: 12px;
    box-shadow: 0 1px 2px rgba(0,0,0,0.02);
    cursor: default;
    transition: background 0.15s ease, border-color 0.15s ease, box-shadow 0.15s ease;
}

.todo-card:hover {
    background: #f8fafc;
    border-color: #cbd5e1;
}

.todo-card.is-expanded {
    background: #fbfcfe;
    border-color: #cbd5e1;
    align-items: flex-start;
    box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
}

/* Self Assigned Task Card Styling (Subtle soft grey with slate accent) */
.todo-card.is-self-task {
    background: #f8fafc;
    border-color: #cbd5e1;
    border-left: 3.5px solid #94a3b8;
}

.todo-card.is-self-task:hover {
    background: #f1f5f9;
    border-color: #94a3b8;
}

.todo-card.is-self-task.is-expanded {
    background: #f1f5f9;
    border-color: #94a3b8;
    box-shadow: 0 2px 6px rgba(15, 23, 42, 0.05);
}

.todo-card.is-completed.is-self-task {
    background: #f8fafc;
    border-color: #e2e8f0;
    border-left: 3.5px solid #cbd5e1;
}

.todo-self-tag {
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.3px;
    color: #475569;
    background: #e2e8f0;
    border: 1px solid #cbd5e1;
    border-radius: 4px;
    padding: 1px 6px;
    margin-left: 6px;
    display: inline-block;
    vertical-align: middle;
    line-height: 1.25;
}

/* Self Assigned Pill */
.todo-meta-pill.pill-assigned-by.pill-self-assigned {
    background: #f1f5f9;
    border-color: #cbd5e1;
    color: #475569;
}
.todo-meta-pill.pill-assigned-by.pill-self-assigned i {
    color: #64748b;
}
.todo-meta-pill.pill-assigned-by.pill-self-assigned strong {
    color: #1e293b;
}

.todo-card.is-expanded .todo-check-circle {
    margin-top: 1px;
}

.todo-check-circle {
    width: 20px;
    height: 20px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    cursor: pointer;
    background: #ffffff;
    border: 2px solid #cbd5e1;
    transition: all 0.15s ease;
    padding: 0;
}

.todo-check-circle:hover {
    border-color: #2563eb;
    background: #eff6ff;
}

.todo-card.is-completed .todo-check-circle {
    background: #10b981;
    border-color: #10b981;
    color: #ffffff;
}

.todo-card.is-completed .todo-check-circle:hover {
    background: #059669;
    border-color: #059669;
}

.todo-content {
    flex: 1;
    min-width: 0;
}

.todo-task-title-wrap {
    cursor: text;
    user-select: text;
    -webkit-user-select: text;
}

.todo-task-title {
    font-size: 13.5px;
    font-weight: 600;
    color: #0f172a;
    line-height: 1.4;
    word-break: break-word;
    white-space: pre-wrap;
    margin: 0;
    cursor: text;
    user-select: text;
    -webkit-user-select: text;
    transition: color 0.15s ease, text-decoration 0.15s ease;
}

.todo-task-title.is-clamped {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.todo-task-title-wrap.is-text-expanded .todo-task-title.is-clamped {
    display: block;
    -webkit-line-clamp: unset;
    overflow: visible;
}

.todo-task-desc {
    margin: 4px 0 0 0;
    font-size: 12px;
    color: #475569;
    line-height: 1.45;
    white-space: pre-wrap;
    word-break: break-word;
    cursor: text;
    user-select: text;
    -webkit-user-select: text;
}
html.theme-dark .todo-task-desc {
    color: #94a3b8 !important;
}

.todo-edited-info {
    display: inline-flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 4px;
    margin-top: 5px;
    padding: 2px 7px;
    border-radius: 5px;
    font-size: 11px;
    line-height: 1.3;
    color: #92400e;
    background: #fffbeb;
    border: 1px solid #fde68a;
    user-select: text;
}
.todo-edited-info i {
    font-size: 10px;
    color: #d97706;
}
html.theme-dark .todo-edited-info {
    background: rgba(245, 158, 11, 0.14) !important;
    border-color: rgba(245, 158, 11, 0.35) !important;
    color: #fcd34d !important;
}

.todo-read-more-btn {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    margin-top: 3px;
    padding: 0;
    border: none;
    background: transparent;
    color: #2563eb;
    font-size: 11.5px;
    font-weight: 600;
    cursor: pointer;
    line-height: 1.3;
}
.todo-read-more-btn:hover {
    text-decoration: underline;
    color: #1d4ed8;
}
html.theme-dark .todo-read-more-btn {
    color: #60a5fa !important;
}

/* Task Media: Voice Note Player & Attachment Chips inside Cards */
.todo-task-media-row {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 7px;
    margin-top: 7px;
}
.todo-task-media-row.is-first {
    margin-top: 0;
}

.todo-voice-player {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    border-radius: 20px;
    padding: 4px 10px 4px 6px;
    max-width: 100%;
}
.todo-voice-play-btn {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    border: none;
    background: #2563eb;
    color: #ffffff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 10px;
    cursor: pointer;
    flex-shrink: 0;
    padding: 0;
    transition: background 0.15s ease;
}
.todo-voice-play-btn:hover {
    background: #1d4ed8;
}
.todo-voice-progress-wrap {
    width: 90px;
    height: 4px;
    background: #cbd5e1;
    border-radius: 4px;
    overflow: hidden;
    cursor: pointer;
    position: relative;
}
.todo-voice-progress-bar {
    width: 0%;
    height: 100%;
    background: #2563eb;
    border-radius: 4px;
    transition: width 0.1s linear;
}
.todo-voice-time {
    font-size: 11px;
    font-weight: 600;
    color: #1e40af;
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
}
.todo-voice-dl {
    color: #64748b;
    font-size: 11px;
    text-decoration: none;
    padding: 2px;
}
.todo-voice-dl:hover {
    color: #1d4ed8;
}
html.theme-dark .todo-voice-player {
    background: #172554 !important;
    border-color: #1e40af !important;
}
html.theme-dark .todo-voice-time {
    color: #bfdbfe !important;
}

.todo-att-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #f8fafc;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    padding: 3px 9px;
    font-size: 11.5px;
    font-weight: 500;
    color: #1e293b;
    text-decoration: none;
    max-width: 240px;
    transition: background 0.15s ease, border-color 0.15s ease;
}
.todo-att-chip:hover {
    background: #eff6ff;
    border-color: #93c5fd;
    color: #1d4ed8;
    text-decoration: none;
}
.todo-att-chip .todo-att-name {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.todo-att-chip .todo-att-size {
    font-size: 10px;
    color: #64748b;
    flex-shrink: 0;
}
html.theme-dark .todo-att-chip {
    background: #1e293b !important;
    border-color: #334155 !important;
    color: #e2e8f0 !important;
}
html.theme-dark .todo-att-chip:hover {
    background: #334155 !important;
    border-color: #60a5fa !important;
}

.todo-card.is-completed .todo-task-title {
    color: #94a3b8;
    text-decoration: line-through;
}

.todo-meta-row {
    display: none; /* Collapsed by default */
    align-items: center;
    flex-wrap: nowrap;
    overflow-x: auto;
    gap: 7px;
    margin-top: 8px;
    padding-top: 8px;
    border-top: 1px solid #f1f5f9;
    white-space: nowrap;
    scrollbar-width: none;
}
.todo-meta-row::-webkit-scrollbar {
    display: none;
    height: 0;
}

.todo-meta-pill {
    height: 26px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 0 9px;
    border-radius: 5px;
    font-size: 11px;
    line-height: 1;
    font-weight: 500;
    box-sizing: border-box;
    white-space: nowrap;
    flex-shrink: 0;
    vertical-align: middle;
}

.todo-meta-pill i {
    font-size: 11px;
    line-height: 1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 13px;
    text-align: center;
}

.todo-meta-pill strong {
    font-size: 11px;
    font-weight: 700;
    line-height: 1;
}

/* Assigned Date Badge */
.todo-meta-pill.pill-assigned-date {
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    color: #1d4ed8;
}
.todo-meta-pill.pill-assigned-date i {
    color: #2563eb;
}
.todo-meta-pill.pill-assigned-date strong {
    color: #1e3a8a;
}

/* Assigned By Badge */
.todo-meta-pill.pill-assigned-by {
    background: #f1f5f9;
    border: 1px solid #cbd5e1;
    color: #334155;
}
.todo-meta-pill.pill-assigned-by i {
    color: #0284c7;
}
.todo-meta-pill.pill-assigned-by strong {
    color: #0f172a;
}

/* Due Date Badge: Deadline by - */
.todo-meta-pill.pill-due-date {
    background: #f0fdf4;
    border: 1px solid #bbf7d0;
    color: #166534;
}
.todo-meta-pill.pill-due-date i {
    color: #16a34a;
}
.todo-meta-pill.pill-due-date strong {
    color: #14532d;
}
.todo-meta-pill.pill-due-date.is-overdue {
    background: #fef2f2;
    border: 1px solid #fecaca;
    color: #991b1b;
}
.todo-meta-pill.pill-due-date.is-overdue i {
    color: #dc2626;
}
.todo-meta-pill.pill-due-date.is-overdue strong {
    color: #7f1d1d;
}
.todo-meta-overdue-tag {
    background: #ef4444;
    color: #ffffff;
    font-size: 9px;
    font-weight: 700;
    padding: 1px 4px;
    border-radius: 3px;
    margin-left: 3px;
    text-transform: uppercase;
    line-height: 1;
}

/* Assigned To Badge */
.todo-meta-pill.pill-assigned-to {
    background: #faf5ff;
    border: 1px solid #e9d5ff;
    color: #6b21a8;
}
.todo-meta-pill.pill-assigned-to i {
    color: #9333ea;
}
.todo-meta-pill.pill-assigned-to strong {
    color: #581c87;
}

/* Priority Badge */
.todo-meta-pill.pill-priority {
    background: #fffbeb;
    border: 1px solid #fde68a;
    color: #b45309;
}
.todo-meta-pill.pill-priority i {
    color: #d97706;
}
.todo-meta-pill.pill-priority strong {
    color: #92400e;
}

/* Reminder Badge in Card */
.todo-meta-pill.pill-reminder {
    background: #f5f3ff;
    border: 1px solid #ddd6fe;
    color: #6d28d9;
}
.todo-meta-pill.pill-reminder i {
    color: #7c3aed;
}
.todo-meta-pill.pill-reminder strong {
    color: #5b21b6;
}

/* Completed Date Badge */
.todo-meta-pill.pill-completed-date {
    background: #ecfdf5;
    border: 1px solid #a7f3d0;
    color: #065f46;
}
.todo-meta-pill.pill-completed-date i {
    color: #059669;
}
.todo-meta-pill.pill-completed-date strong {
    color: #064e3b;
}

.todo-actions-right {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-left: 8px;
    flex-shrink: 0;
    user-select: none;
}

.todo-card.is-expanded .todo-actions-right {
    margin-top: 1px;
}

.todo-copy-btn,
.todo-edit-btn {
    font-size: 13px;
    color: #94a3b8;
    cursor: pointer;
    transition: color 0.15s ease, transform 0.15s ease, background 0.15s ease;
    padding: 3px 5px;
    border-radius: 4px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}
.todo-copy-btn:hover,
.todo-edit-btn:hover {
    color: #2563eb;
    background: #eff6ff;
    transform: scale(1.1);
}
html.theme-dark .todo-copy-btn,
html.theme-dark .todo-edit-btn {
    color: #64748b !important;
}
html.theme-dark .todo-copy-btn:hover,
html.theme-dark .todo-edit-btn:hover {
    color: #60a5fa !important;
    background: rgba(59, 130, 246, 0.2) !important;
}

.todo-expand-chevron {
    cursor: pointer;
}

.todo-star-icon {
    font-size: 14px;
    color: #cbd5e1;
    cursor: pointer;
    transition: color 0.15s, transform 0.15s;
    padding: 2px;
}
.todo-star-icon:hover {
    color: #f59e0b;
    transform: scale(1.15);
}
.todo-star-icon.active {
    color: #f59e0b;
}

/* Delete Task Button (Top Mgmt, Admin, Finance only) */
.todo-delete-btn {
    font-size: 13.5px;
    color: #cbd5e1;
    cursor: pointer;
    transition: color 0.15s ease, transform 0.15s ease, background 0.15s ease;
    padding: 3px 5px;
    border-radius: 4px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}
.todo-delete-btn:hover {
    color: #ef4444;
    background: #fee2e2;
    transform: scale(1.15);
}
html.theme-dark .todo-delete-btn {
    color: #64748b !important;
}
html.theme-dark .todo-delete-btn:hover {
    color: #f87171 !important;
    background: rgba(239, 68, 68, 0.2) !important;
}

.todo-expand-chevron {
    font-size: 10px;
    color: #94a3b8;
    transition: transform 0.2s ease, color 0.15s ease;
    margin-left: 2px;
}

.todo-card:hover .todo-expand-chevron {
    color: #2563eb;
}

.todo-card.is-expanded .todo-expand-chevron {
    transform: rotate(180deg);
    color: #2563eb;
}

/* Completed Section */
.todo-completed-section {
    margin-top: 18px;
    border-top: 1px solid #e2e8f0;
    padding-top: 14px;
}

.todo-completed-header {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 6px 8px;
    border-radius: 6px;
    font-size: 13.5px;
    font-weight: 700;
    color: #475569;
    margin-bottom: 8px;
    cursor: pointer;
    user-select: none;
    transition: background 0.15s;
    width: fit-content;
}

.todo-completed-header:hover {
    background: #f1f5f9;
    color: #0f172a;
}

.todo-completed-count {
    background: #e2e8f0;
    color: #334155;
    font-size: 11.5px;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 12px;
}

/* Empty State */
.todo-empty-state {
    text-align: center;
    padding: 24px 16px;
    color: #64748b;
    background: #fafbfd;
    border: 1px dashed #cbd5e1;
    border-radius: 8px;
    margin-bottom: 6px;
}

/* ============================================================== */
/* Microsoft To-Do Style Bottom "Add a task" Bar (White Theme)    */
/* Matches Microsoft To-Do UI: hollow circle left, clean icons right */
/* ============================================================== */
.todo-bottom-add-container {
    position: sticky;
    bottom: 0px;
    z-index: 50;
    margin-top: auto;
    padding-top: 14px;
    padding-bottom: 4px;
    background: #ffffff;
    box-shadow: 0 -6px 14px rgba(255, 255, 255, 0.98);
}

.todo-ms-add-box {
    background: #ffffff;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    padding: 7px 14px;
    display: flex;
    flex-direction: column;
    align-items: stretch;
    gap: 6px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    transition: border-color 0.18s ease, box-shadow 0.18s ease;
    min-height: 48px;
    box-sizing: border-box;
    position: relative;
}

.todo-ms-add-main-row {
    display: flex;
    align-items: center;
    gap: 10px;
    width: 100%;
}

.todo-ms-draft-media-bar {
    display: none;
    flex-wrap: wrap;
    align-items: center;
    gap: 7px;
    padding-top: 6px;
    border-top: 1px dashed #e2e8f0;
}
.todo-ms-draft-media-bar.show {
    display: flex;
}

.todo-ms-voice-rec-bar {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #fef2f2;
    border: 1px solid #fecaca;
    color: #991b1b;
    border-radius: 16px;
    padding: 3px 10px;
    font-size: 11.5px;
    font-weight: 600;
}
.todo-rec-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #dc2626;
    animation: todoRecPulse 1s infinite;
}
@keyframes todoRecPulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.35; transform: scale(0.8); }
}
.todo-rec-action-btn {
    border: none;
    border-radius: 12px;
    padding: 2px 9px;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
}
.todo-rec-stop-btn {
    background: #10b981;
    color: #ffffff;
}
.todo-rec-cancel-btn {
    background: #e2e8f0;
    color: #475569;
}

.todo-ms-draft-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #f1f5f9;
    border: 1px solid #cbd5e1;
    color: #1e293b;
    border-radius: 14px;
    padding: 2px 9px;
    font-size: 11.5px;
    font-weight: 600;
    max-width: 260px;
}
.todo-ms-draft-chip.is-voice {
    background: #eff6ff;
    border-color: #bfdbfe;
    color: #1d4ed8;
}
.todo-ms-draft-chip-name {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.todo-ms-draft-chip-remove {
    cursor: pointer;
    color: #64748b;
    font-size: 11px;
}
.todo-ms-draft-chip-remove:hover {
    color: #dc2626;
}
.todo-ms-icon-btn.voice-btn.recording {
    color: #dc2626 !important;
    background: #fef2f2 !important;
}
.todo-ms-icon-btn.voice-btn.active {
    color: #2563eb !important;
    background: #eff6ff !important;
}
.todo-ms-icon-btn.attach-btn.active {
    color: #059669 !important;
    background: #ecfdf5 !important;
}
html.theme-dark .todo-ms-draft-media-bar {
    border-top-color: #334155 !important;
}
html.theme-dark .todo-ms-draft-chip {
    background: #1e293b !important;
    border-color: #334155 !important;
    color: #e2e8f0 !important;
}

.todo-ms-add-box:focus-within {
    border-color: #10b981;
    box-shadow: 0 3px 12px rgba(16, 185, 129, 0.18);
}

/* Highly visible Green "Add Task" button on the left of input box */
.todo-ms-circle,
.todo-ms-plus-btn {
    height: 34px;
    padding: 0 13px;
    border-radius: 6px;
    background: #10b981;
    color: #ffffff !important;
    border: none !important;
    outline: none !important;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    flex-shrink: 0;
    cursor: pointer;
    font-size: 13px;
    font-weight: 700;
    line-height: 1;
    letter-spacing: 0.3px;
    box-shadow: 0 2px 6px rgba(16, 185, 129, 0.4);
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    box-sizing: border-box;
    margin-right: 2px;
    white-space: nowrap;
    user-select: none;
}

.todo-ms-circle i,
.todo-ms-plus-btn i {
    color: #ffffff !important;
    font-size: 13px;
    font-weight: 900;
    line-height: 1;
}

.todo-ms-circle span,
.todo-ms-plus-btn span {
    color: #ffffff !important;
    font-size: 13px;
    font-weight: 700;
    line-height: 1;
}

.todo-ms-circle:hover,
.todo-ms-plus-btn:hover {
    background: #059669;
    color: #ffffff !important;
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(16, 185, 129, 0.45);
}

.todo-ms-circle:active,
.todo-ms-plus-btn:active {
    transform: translateY(0) scale(0.97);
}

.todo-ms-add-box:focus-within .todo-ms-circle,
.todo-ms-add-box:focus-within .todo-ms-plus-btn {
    background: #10b981;
    box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.3);
}

/* Secondary Add Button on right toolbar */
.todo-ms-right-add-btn {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    height: 30px;
    padding: 0 12px;
    border-radius: 5px;
    background: #10b981;
    color: #ffffff !important;
    border: none !important;
    outline: none !important;
    cursor: pointer;
    font-size: 12.5px;
    font-weight: 700;
    margin-left: 6px;
    box-shadow: 0 1px 3px rgba(16, 185, 129, 0.35);
    transition: all 0.15s ease;
    white-space: nowrap;
}
.todo-ms-right-add-btn i {
    color: #ffffff !important;
    font-size: 11px;
}
.todo-ms-right-add-btn:hover {
    background: #059669;
    box-shadow: 0 2px 6px rgba(16, 185, 129, 0.45);
    transform: translateY(-1px);
}
.todo-ms-right-add-btn:active {
    transform: translateY(0) scale(0.97);
}

@media (max-width: 576px) {
    .todo-ms-plus-btn {
        width: 32px;
        height: 32px;
        padding: 0;
        border-radius: 50%;
    }
    .todo-ms-plus-btn span {
        display: none;
    }
}

/* Input field - completely borderless and seamless (Overriding all global styles) */
.todo-ms-add-box input.todo-ms-add-input,
.todo-ms-add-box textarea.todo-ms-add-input,
.todo-ms-add-box input[type="text"].todo-ms-add-input,
.todo-ms-add-box input[type="text"],
input.todo-ms-add-input,
textarea.todo-ms-add-input,
#todoNewTaskTitle {
    flex: 1 !important;
    border: none !important;
    border-top: none !important;
    border-bottom: none !important;
    border-left: none !important;
    border-right: none !important;
    outline: none !important;
    box-shadow: none !important;
    -webkit-box-shadow: none !important;
    background: transparent !important;
    background-color: transparent !important;
    font-size: 13.5px !important;
    color: #0f172a !important;
    font-weight: 500 !important;
    padding: 4px 4px !important;
    margin: 0 !important;
    margin-bottom: 0 !important;
    height: auto !important;
    min-height: 24px !important;
    max-height: 130px !important;
    min-width: 0 !important;
    width: 100% !important;
    font-family: inherit !important;
    line-height: 1.4 !important;
    border-radius: 0 !important;
    -webkit-appearance: none !important;
    box-sizing: border-box !important;
    resize: none !important;
    overflow-y: auto !important;
}

.todo-ms-add-box input.todo-ms-add-input:focus,
.todo-ms-add-box textarea.todo-ms-add-input:focus,
.todo-ms-add-box input[type="text"].todo-ms-add-input:focus,
.todo-ms-add-box input[type="text"]:focus,
input.todo-ms-add-input:focus,
textarea.todo-ms-add-input:focus,
#todoNewTaskTitle:focus {
    border: none !important;
    border-top: none !important;
    border-bottom: none !important;
    border-left: none !important;
    border-right: none !important;
    outline: none !important;
    box-shadow: none !important;
    -webkit-box-shadow: none !important;
    background: transparent !important;
    background-color: transparent !important;
}

.todo-ms-add-input::placeholder {
    color: #64748b;
    font-weight: 400;
    opacity: 0.95;
}

.todo-ms-add-box:focus-within .todo-ms-add-input::placeholder {
    color: #94a3b8;
}

/* Minimal Action Icons on the right (Calendar, Reminder, Star) */
.todo-ms-toolbar {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
}

.todo-ms-icon-btn {
    background: transparent;
    border: none;
    outline: none;
    cursor: pointer;
    color: #64748b;
    font-size: 15px;
    width: 26px;
    height: 26px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 4px;
    padding: 0;
    transition: color 0.15s ease, background 0.15s ease, transform 0.15s ease;
}

.todo-ms-icon-btn:hover {
    color: #2563eb;
    background: #f1f5f9;
}

.todo-ms-icon-btn.active {
    color: #2563eb;
    background: #eff6ff;
}

.todo-ms-icon-btn.star-btn:hover,
.todo-ms-icon-btn.star-btn.active {
    color: #f59e0b;
    background: #fffbeb;
}

/* Hidden date input for native picker */
.todo-ms-hidden-date {
    position: absolute !important;
    width: 1px !important;
    height: 1px !important;
    opacity: 0 !important;
    pointer-events: none !important;
    border: none !important;
    padding: 0 !important;
    margin: 0 !important;
    clip: rect(0,0,0,0) !important;
}

/* Date Indicator Badge */
.todo-ms-date-badge {
    display: none;
    align-items: center;
    gap: 5px;
    background: #eff6ff;
    color: #1d4ed8;
    border: 1px solid #bfdbfe;
    border-radius: 12px;
    padding: 2px 8px;
    font-size: 11px;
    font-weight: 600;
}
.todo-ms-date-badge.show {
    display: inline-flex;
}
.todo-ms-date-clear {
    cursor: pointer;
    color: #94a3b8;
    font-size: 10px;
    margin-left: 2px;
    transition: color 0.15s;
}
.todo-ms-date-clear:hover {
    color: #ef4444;
}

/* Reminder Indicator Badge */
.todo-ms-remind-badge {
    display: none;
    align-items: center;
    gap: 5px;
    background: #f5f3ff;
    color: #6d28d9;
    border: 1px solid #ddd6fe;
    border-radius: 12px;
    padding: 2px 8px;
    font-size: 11px;
    font-weight: 600;
}
.todo-ms-remind-badge.show {
    display: inline-flex;
}
.todo-ms-remind-clear {
    cursor: pointer;
    color: #a78bfa;
    font-size: 10px;
    margin-left: 2px;
    transition: color 0.15s;
}
.todo-ms-remind-clear:hover {
    color: #ef4444;
}

/* Also Assign Indicator Badge */
.todo-ms-forward-badge {
    display: none;
    align-items: center;
    gap: 5px;
    background: #eef2ff;
    color: #4f46e5;
    border: 1px solid #c7d2fe;
    border-radius: 12px;
    padding: 2px 8px;
    font-size: 11px;
    font-weight: 600;
}
.todo-ms-forward-badge.show {
    display: inline-flex;
}
.todo-ms-forward-clear {
    cursor: pointer;
    color: #818cf8;
    font-size: 10px;
    margin-left: 2px;
    transition: color 0.15s;
}
.todo-ms-forward-clear:hover {
    color: #ef4444;
}
.todo-ms-icon-btn.forward-btn.active {
    color: #4f46e5;
    background: #eef2ff;
    border-color: #c7d2fe;
}

/* Also Assign To Popover */
.todo-forward-popover {
    display: none;
    position: absolute;
    bottom: calc(100% + 10px);
    right: 0;
    background: #ffffff;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    box-shadow: 0 10px 25px rgba(15, 23, 42, 0.15);
    width: 290px;
    z-index: 1000;
    padding: 8px 0 4px 0;
    user-select: none;
}
.todo-forward-popover.show {
    display: block;
    animation: todoPopFade 0.15s ease-out;
}
.todo-forward-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 4px 14px 8px 14px;
    border-bottom: 1px solid #f1f5f9;
}
.todo-forward-header-title {
    font-size: 12.5px;
    font-weight: 700;
    color: #1e293b;
    display: flex;
    align-items: center;
    gap: 6px;
}
.todo-forward-header-title i {
    color: #6366f1;
    font-size: 13px;
}
.todo-forward-count {
    font-size: 11px;
    font-weight: 600;
    color: #4f46e5;
    background: #e0e7ff;
    padding: 2px 7px;
    border-radius: 10px;
}
.todo-forward-search-wrap {
    padding: 8px 12px 6px 12px;
    position: relative;
}
.todo-forward-search-wrap i {
    position: absolute;
    left: 20px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 11px;
    color: #94a3b8;
}
.todo-forward-search-input {
    width: 100% !important;
    padding: 5px 8px 5px 26px !important;
    font-size: 12px !important;
    border: 1px solid #e2e8f0 !important;
    border-radius: 5px !important;
    background: #f8fafc !important;
    color: #1e293b !important;
    box-sizing: border-box !important;
    height: 28px !important;
    outline: none !important;
}
.todo-forward-search-input:focus {
    border-color: #6366f1 !important;
    background: #ffffff !important;
}
.todo-forward-user-list {
    max-height: 190px;
    overflow-y: auto;
    padding: 4px 8px;
}
.todo-forward-user-list::-webkit-scrollbar {
    width: 5px;
}
.todo-forward-user-list::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 3px;
}
.todo-forward-user-item {
    display: flex;
    align-items: center;
    gap: 9px;
    padding: 6px 8px;
    border-radius: 6px;
    cursor: pointer;
    transition: background 0.12s ease;
    margin-bottom: 2px;
    font-weight: normal;
}
.todo-forward-user-item:hover {
    background: #f1f5f9;
}
.todo-forward-user-item.is-primary {
    background: #f8fafc;
    opacity: 0.85;
    cursor: default;
}
.todo-forward-checkbox {
    width: 15px;
    height: 15px;
    cursor: pointer;
    accent-color: #6366f1;
    margin: 0 !important;
}
.todo-forward-user-avatar {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: #e0e7ff;
    color: #4338ca;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 10.5px;
    font-weight: 700;
    flex-shrink: 0;
}
.todo-forward-user-details {
    display: flex;
    flex-direction: column;
    min-width: 0;
    flex: 1;
}
.todo-forward-user-name {
    font-size: 12px;
    font-weight: 600;
    color: #1e293b;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.todo-forward-user-role {
    font-size: 10.5px;
    color: #64748b;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.badge-primary-assignee {
    display: inline-block;
    font-size: 9.5px;
    font-weight: 600;
    padding: 1px 5px;
    background: #dcfce7;
    color: #15803d;
    border-radius: 4px;
    margin-left: 4px;
}
.todo-forward-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 6px 12px 4px 12px;
    border-top: 1px solid #f1f5f9;
    background: #fafafa;
    border-bottom-left-radius: 8px;
    border-bottom-right-radius: 8px;
}
.todo-forward-btn-clear {
    background: transparent;
    border: none;
    font-size: 11.5px;
    color: #94a3b8;
    cursor: pointer;
    padding: 3px 6px;
    border-radius: 4px;
}
.todo-forward-btn-clear:hover {
    color: #ef4444;
}
.todo-forward-btn-done {
    background: #4f46e5;
    color: #ffffff;
    border: none;
    font-size: 11.5px;
    font-weight: 600;
    cursor: pointer;
    padding: 4px 14px;
    border-radius: 4px;
    transition: background 0.15s ease;
}
.todo-forward-btn-done:hover {
    background: #4338ca;
}

html.theme-dark .todo-forward-popover {
    background: #1e293b;
    border-color: #334155;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.4);
}
html.theme-dark .todo-forward-header {
    border-bottom-color: #334155;
}
html.theme-dark .todo-forward-header-title {
    color: #f1f5f9;
}
html.theme-dark .todo-forward-search-input {
    background: #0f172a !important;
    border-color: #334155 !important;
    color: #f1f5f9 !important;
}
html.theme-dark .todo-forward-user-item:hover {
    background: #334155;
}
html.theme-dark .todo-forward-user-name {
    color: #f1f5f9;
}
html.theme-dark .todo-forward-footer {
    border-top-color: #334155;
    background: #1e293b;
}

/* Remind Me Popover (Microsoft To-Do Style) */
.todo-remind-popover {
    display: none;
    position: absolute;
    bottom: calc(100% + 10px);
    right: 28px;
    background: #ffffff;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    box-shadow: 0 10px 25px rgba(15, 23, 42, 0.12);
    width: 250px;
    z-index: 999;
    padding: 6px 0;
    user-select: none;
}
.todo-remind-popover.show {
    display: block;
    animation: todoPopFade 0.15s ease-out;
}
@keyframes todoPopFade {
    from { opacity: 0; transform: translateY(4px); }
    to { opacity: 1; transform: translateY(0); }
}

.todo-remind-header {
    padding: 6px 14px 4px 14px;
    font-size: 11px;
    font-weight: 700;
    color: #94a3b8;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-bottom: 1px solid #f1f5f9;
    margin-bottom: 4px;
}

.todo-remind-option {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 8px 14px;
    font-size: 12.5px;
    color: #334155;
    cursor: pointer;
    transition: background 0.15s;
}
.todo-remind-option:hover {
    background: #f8fafc;
    color: #2563eb;
}
.todo-remind-option-left {
    display: flex;
    align-items: center;
    gap: 9px;
    font-weight: 500;
}
.todo-remind-option-left i {
    width: 15px;
    text-align: center;
    color: #64748b;
    font-size: 12.5px;
}
.todo-remind-option:hover .todo-remind-option-left i {
    color: #2563eb;
}
.todo-remind-time-hint {
    font-size: 11px;
    color: #94a3b8;
}

.todo-remind-divider {
    height: 1px;
    background: #f1f5f9;
    margin: 4px 0;
}

/* Custom Date/Time subpanel */
.todo-remind-custom-panel {
    display: none;
    padding: 10px 14px 8px 14px;
    border-top: 1px solid #f1f5f9;
    background: #fafbfd;
}
.todo-remind-custom-panel.show {
    display: block;
}
.todo-remind-input-row {
    margin-bottom: 7px;
}
.todo-remind-input-label {
    display: block;
    font-size: 10.5px;
    font-weight: 600;
    color: #64748b;
    margin-bottom: 2px;
}
.todo-remind-input-control {
    width: 100% !important;
    border: 1px solid #cbd5e1 !important;
    border-radius: 4px !important;
    padding: 4px 6px !important;
    font-size: 12px !important;
    color: #334155 !important;
    background: #ffffff !important;
    outline: none !important;
    height: 28px !important;
    box-sizing: border-box !important;
}
.todo-remind-input-control:focus {
    border-color: #2563eb !important;
}
.todo-remind-custom-actions {
    display: flex;
    justify-content: flex-end;
    gap: 6px;
    margin-top: 8px;
}
.todo-remind-btn-save {
    background: #2563eb;
    color: #ffffff;
    border: none;
    border-radius: 4px;
    padding: 4px 12px;
    font-size: 11.5px;
    font-weight: 600;
    cursor: pointer;
}
.todo-remind-btn-save:hover {
    background: #1d4ed8;
}
.todo-remind-btn-cancel {
    background: transparent;
    color: #64748b;
    border: 1px solid #cbd5e1;
    border-radius: 4px;
    padding: 4px 10px;
    font-size: 11.5px;
    cursor: pointer;
}
.todo-remind-btn-cancel:hover {
    background: #f1f5f9;
}

/* Toast Notifications */
.todo-toast-alert {
    position: fixed;
    bottom: 24px;
    right: 24px;
    padding: 10px 18px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    color: #ffffff;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    z-index: 999999;
    opacity: 0;
    transform: translateY(12px);
    transition: opacity 0.2s ease, transform 0.2s ease;
    pointer-events: none;
    display: flex;
    align-items: center;
    gap: 8px;
}
.todo-toast-alert.show {
    opacity: 1;
    transform: translateY(0);
}
.todo-toast-alert.toast-success {
    background: #059669;
}
.todo-toast-alert.toast-error {
    background: #dc2626;
}

/* Edit Task Modal */
.todo-edit-modal-backdrop {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.48);
    z-index: 99998;
    align-items: center;
    justify-content: center;
    padding: 16px;
}
.todo-edit-modal-backdrop.open {
    display: flex;
}
.todo-edit-modal {
    width: 100%;
    max-width: 540px;
    background: #ffffff;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 18px 45px rgba(15, 23, 42, 0.22);
    overflow: hidden;
}
.todo-edit-modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 13px 16px;
    border-bottom: 1px solid #e2e8f0;
    font-size: 14px;
    font-weight: 700;
    color: #0f172a;
}
.todo-edit-modal-close {
    border: none;
    background: transparent;
    color: #64748b;
    font-size: 18px;
    line-height: 1;
    cursor: pointer;
    padding: 2px 6px;
}
.todo-edit-modal-body {
    padding: 14px 16px;
    display: flex;
    flex-direction: column;
    gap: 10px;
}
.todo-edit-field-label {
    font-size: 12px;
    font-weight: 600;
    color: #334155;
    margin-bottom: 4px;
    display: block;
}
.todo-edit-textarea {
    width: 100%;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    padding: 9px 11px;
    font-size: 13.5px;
    color: #0f172a;
    background: #ffffff;
    resize: vertical;
    box-sizing: border-box;
    font-family: inherit;
    line-height: 1.45;
}
.todo-edit-textarea:focus {
    outline: none;
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
}
.todo-edit-modal-footer {
    display: flex;
    justify-content: flex-end;
    gap: 8px;
    padding: 11px 16px;
    border-top: 1px solid #e2e8f0;
    background: #f8fafc;
}
.todo-edit-btn-cancel {
    border: 1px solid #cbd5e1;
    background: #ffffff;
    color: #334155;
    border-radius: 7px;
    padding: 7px 14px;
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
}
.todo-edit-btn-save {
    border: none;
    background: #2563eb;
    color: #ffffff;
    border-radius: 7px;
    padding: 7px 16px;
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
}
.todo-edit-btn-save:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}
html.theme-dark .todo-edit-modal {
    background: #0f172a !important;
    border-color: #334155 !important;
}
html.theme-dark .todo-edit-modal-header,
html.theme-dark .todo-edit-modal-footer {
    border-color: #334155 !important;
    color: #f1f5f9 !important;
    background: #1e293b !important;
}
html.theme-dark .todo-edit-field-label {
    color: #cbd5e1 !important;
}
html.theme-dark .todo-edit-textarea {
    background: #1e293b !important;
    border-color: #475569 !important;
    color: #f1f5f9 !important;
}
.todo-voice-wrap {
    display: inline-flex;
    flex-direction: column;
    gap: 4px;
    max-width: 100%;
}
.todo-voice-play-info {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 4px;
}
.todo-vp-pill {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 2px 8px;
    border-radius: 999px;
    background: #f1f5f9;
    border: 1px solid #cbd5e1;
    color: #334155;
    font-size: 10.5px;
    line-height: 1.35;
}
.todo-vp-pill.is-assignee {
    background: #ecfdf5;
    border-color: #86efac;
    color: #166534;
}
.todo-vp-pill.is-unplayed {
    background: #f8fafc;
    border-color: #e2e8f0;
    color: #94a3b8;
}
.todo-vp-more-btn {
    border: 1px solid #cbd5e1;
    background: #ffffff;
    color: #2563eb;
    border-radius: 999px;
    padding: 1px 8px;
    font-size: 10.5px;
    font-weight: 600;
    cursor: pointer;
}
.todo-vp-more-btn:hover {
    background: #eff6ff;
    border-color: #93c5fd;
}
.todo-seen-btn {
    display: inline-flex;
    align-items: center;
    gap: 3px;
    height: 22px;
    padding: 0 6px;
    border-radius: 6px;
    color: #94a3b8;
    font-size: 12px;
    cursor: pointer;
    transition: all 0.15s ease;
}
.todo-seen-btn:hover {
    color: #2563eb;
    background: #eff6ff;
}
.todo-seen-btn.has-seen {
    color: #2563eb;
    background: #eff6ff;
}
.todo-seen-btn.is-assignee-seen {
    color: #15803d;
    background: #dcfce7;
}
.todo-seen-count {
    font-size: 10px;
    font-weight: 700;
    line-height: 1;
}
.todo-activity-modal {
    width: 100%;
    max-width: 500px;
}
.todo-activity-section {
    display: flex;
    flex-direction: column;
    gap: 7px;
}
.todo-activity-sec-title {
    font-size: 12px;
    font-weight: 700;
    color: #334155;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    padding-bottom: 4px;
    border-bottom: 1px solid #e2e8f0;
}
.todo-activity-list {
    display: flex;
    flex-direction: column;
    gap: 6px;
    max-height: 210px;
    overflow-y: auto;
}
.todo-activity-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 7px 10px;
    border-radius: 8px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    font-size: 12px;
}
.todo-activity-row.is-assignee {
    background: #ecfdf5;
    border-color: #a7f3d0;
}
.todo-activity-user {
    display: flex;
    flex-direction: column;
    gap: 2px;
    min-width: 0;
}
.todo-activity-user-top {
    display: flex;
    align-items: center;
    gap: 5px;
    flex-wrap: wrap;
    font-weight: 600;
    color: #0f172a;
}
.todo-activity-badge {
    font-size: 9.5px;
    font-weight: 700;
    padding: 1px 6px;
    border-radius: 999px;
    background: #e2e8f0;
    color: #475569;
    text-transform: uppercase;
}
.todo-activity-badge.is-assignee {
    background: #16a34a;
    color: #ffffff;
}
.todo-activity-badge.is-app {
    background: #dbeafe;
    color: #1d4ed8;
}
.todo-activity-time {
    font-size: 11px;
    color: #475569;
    text-align: right;
    white-space: nowrap;
}
.todo-activity-empty {
    font-size: 12px;
    color: #64748b;
    padding: 8px 10px;
    border-radius: 8px;
    background: #f8fafc;
    border: 1px dashed #cbd5e1;
}
html.theme-dark .todo-vp-pill {
    background: #1e293b !important;
    border-color: #475569 !important;
    color: #cbd5e1 !important;
}
html.theme-dark .todo-vp-pill.is-assignee {
    background: #064e3b !important;
    border-color: #059669 !important;
    color: #d1fae5 !important;
}
html.theme-dark .todo-activity-sec-title {
    color: #e2e8f0 !important;
    border-color: #334155 !important;
}
html.theme-dark .todo-activity-row,
html.theme-dark .todo-activity-empty {
    background: #1e293b !important;
    border-color: #334155 !important;
    color: #e2e8f0 !important;
}
html.theme-dark .todo-activity-user-top {
    color: #f8fafc !important;
}
html.theme-dark .todo-activity-time {
    color: #94a3b8 !important;
}
</style>

<div class="todo-app-wrapper">

    <!-- Compact Filter Bar (Minimal height & width, Right-Aligned) -->
    <div class="todo-compact-filter-bar">
        <span class="todo-filter-btn active" data-filter="all">All</span>
        <span class="todo-filter-btn" data-filter="active">Active (<span class="todo-cnt-pending"><?php echo $pendingCount; ?></span>)</span>
        <span class="todo-filter-btn" data-filter="completed">Completed (<span class="todo-cnt-completed"><?php echo $completedCount; ?></span>)</span>
        <span class="todo-filter-btn" data-filter="starred"><i class="fa fa-star" style="color:#f59e0b;"></i> Starred</span>
    </div>

    <!-- 3. Active (Pending) Tasks List -->
    <div class="todo-list-container" id="todoPendingList">
        <div id="todoPendingEmptyState" class="todo-empty-state" style="<?php echo empty($pendingTasks) ? '' : 'display:none;'; ?>">
            <i class="fa fa-check-circle-o" style="font-size: 26px; color: #10b981; margin-bottom: 6px;"></i>
            <div style="font-size: 13.5px; font-weight: 600; color: #475569;">All tasks completed!</div>
            <div style="font-size: 12px; color: #94a3b8;">Add a new task below to stay organized.</div>
        </div>
        <?php
        if (!function_exists('aitf_render_task_card_media_html')) {
            function aitf_render_task_card_media_html(array $task, bool $isFirst = false, bool $showSelfTagInline = false): string {
                $vn = $task['voice_note'] ?? null;
                $atts = $task['attachments'] ?? [];
                if (empty($vn) && empty($atts)) {
                    return '';
                }
                $html = '<div class="todo-task-media-row' . ($isFirst ? ' is-first' : '') . '">';
                if (!empty($vn)) {
                    $dur = isset($vn['duration_seconds']) && $vn['duration_seconds'] !== null ? (int)$vn['duration_seconds'] : 0;
                    $durText = $dur > 0 ? gmdate('i:s', $dur) : '00:00';
                    $vnUrl = htmlspecialchars($vn['url']);
                    $vnId = (int)$vn['id'];
                    $html .= '<div class="todo-voice-wrap">';
                    $html .= '<div class="todo-voice-player" data-audio-url="' . $vnUrl . '" data-duration="' . $dur . '" data-media-id="' . $vnId . '">';
                    $html .= '<button type="button" class="todo-voice-play-btn" title="Play voice note"><i class="fa fa-play"></i></button>';
                    $html .= '<div class="todo-voice-progress-wrap" title="Seek"><div class="todo-voice-progress-bar"></div></div>';
                    $html .= '<span class="todo-voice-time">' . $durText . '</span>';
                    $html .= '<a class="todo-voice-dl" href="' . $vnUrl . '&download=1" target="_blank" title="Download voice note"><i class="fa fa-download"></i></a>';
                    $html .= '</div>';
                    $html .= aitf_render_voice_plays_html($task);
                    $html .= '</div>';
                }
                foreach ($atts as $att) {
                    $aUrl = htmlspecialchars($att['url']);
                    $aName = htmlspecialchars($att['original_name'] ?? 'Attachment');
                    $sz = (int)($att['file_size'] ?? 0);
                    $szLabel = $sz >= 1048576 ? round($sz / 1048576, 1) . ' MB' : ($sz >= 1024 ? round($sz / 1024) . ' KB' : $sz . ' B');
                    $ext = strtolower((string)pathinfo($att['original_name'] ?? '', PATHINFO_EXTENSION));
                    $iconCls = 'fa-paperclip';
                    if ($ext === 'pdf') $iconCls = 'fa-file-pdf-o';
                    elseif (in_array($ext, ['jpg','jpeg','png','gif','webp','bmp'], true)) $iconCls = 'fa-file-image-o';
                    elseif (in_array($ext, ['xls','xlsx','csv'], true)) $iconCls = 'fa-file-excel-o';
                    elseif (in_array($ext, ['doc','docx','txt','rtf'], true)) $iconCls = 'fa-file-word-o';
                    elseif (in_array($ext, ['zip','rar','7z'], true)) $iconCls = 'fa-file-archive-o';
                    $html .= '<a class="todo-att-chip" href="' . $aUrl . '" target="_blank" title="' . $aName . '">';
                    $html .= '<i class="fa ' . $iconCls . '"></i>';
                    $html .= '<span class="todo-att-name">' . $aName . '</span>';
                    $html .= '<span class="todo-att-size">' . $szLabel . '</span>';
                    $html .= '</a>';
                }
                if ($showSelfTagInline) {
                    $html .= '<span class="todo-self-tag" title="Self Assigned Task">Self</span>';
                }
                $html .= '</div>';
                return $html;
            }
        }
        if (!function_exists('aitf_render_voice_plays_html')) {
            function aitf_render_voice_plays_html(array $task): string {
                $vn = $task['voice_note'] ?? null;
                if (empty($vn)) {
                    return '';
                }
                $plays = isset($vn['voice_plays']) && is_array($vn['voice_plays']) ? $vn['voice_plays'] : [];
                $assigneeUid = (int)($task['assigned_to_user_id'] ?? 0);
                $taskId = (int)($task['id'] ?? 0);

                $ordered = [];
                $others = [];
                foreach ($plays as $p) {
                    if ($assigneeUid > 0 && (int)($p['user_id'] ?? 0) === $assigneeUid) {
                        $ordered[] = $p;
                    } else {
                        $others[] = $p;
                    }
                }
                $ordered = array_merge($ordered, $others);

                $html = '<div class="todo-voice-play-info">';
                if (empty($ordered)) {
                    $html .= '<span class="todo-vp-pill is-unplayed"><i class="fa fa-volume-off"></i> Not played yet</span>';
                } else {
                    $shown = array_slice($ordered, 0, 2);
                    foreach ($shown as $p) {
                        $isAss = ($assigneeUid > 0 && (int)($p['user_id'] ?? 0) === $assigneeUid);
                        $pName = htmlspecialchars((string)($p['user_name'] ?? 'User'));
                        $pTime = htmlspecialchars((string)($p['played_at_formatted'] ?? ($p['last_played_at_formatted'] ?? '')));
                        $html .= '<span class="todo-vp-pill' . ($isAss ? ' is-assignee' : '') . '" title="' . ($isAss ? 'Assigned user played' : 'Played') . '">';
                        $html .= '<i class="fa ' . ($isAss ? 'fa-headphones' : 'fa-play-circle') . '"></i> ';
                        $html .= 'Played by <strong>' . $pName . '</strong>' . ($pTime !== '' ? ' &bull; ' . $pTime : '');
                        $html .= '</span>';
                    }
                    if (count($ordered) > 2) {
                        $more = count($ordered) - 2;
                        $html .= '<button type="button" class="todo-vp-more-btn" data-task-id="' . $taskId . '" title="View all voice note plays">+' . $more . ' more</button>';
                    }
                }
                $html .= '</div>';
                return $html;
            }
        }
        if (!function_exists('aitf_render_seen_btn_html')) {
            function aitf_render_seen_btn_html(array $task): string {
                $seenList = isset($task['seen_by']) && is_array($task['seen_by']) ? $task['seen_by'] : [];
                $assigneeUid = (int)($task['assigned_to_user_id'] ?? 0);
                $seenCount = count($seenList);
                $assigneeSeen = false;
                $titles = [];
                foreach ($seenList as $s) {
                    if ($assigneeUid > 0 && (int)($s['user_id'] ?? 0) === $assigneeUid) {
                        $assigneeSeen = true;
                    }
                    $titles[] = ($s['user_name'] ?? 'User') . (!empty($s['seen_at_formatted']) ? ' (' . $s['seen_at_formatted'] . ')' : '');
                }
                $cls = $assigneeSeen ? 'is-assignee-seen' : ($seenCount > 0 ? 'has-seen' : '');
                $titleAttr = htmlspecialchars($seenCount > 0 ? ('Seen by: ' . implode(', ', array_slice($titles, 0, 3)) . ($seenCount > 3 ? ' ...' : '') . ' (Click for details)') : 'Not seen yet (Click for details)', ENT_QUOTES, 'UTF-8');
                $countHtml = $seenCount > 0 ? '<span class="todo-seen-count">' . $seenCount . '</span>' : '';
                return '<span class="todo-seen-btn ' . $cls . '" data-task-id="' . (int)($task['id'] ?? 0) . '" title="' . $titleAttr . '"><i class="fa fa-eye"></i>' . $countHtml . '</span>';
            }
        }
        if (!function_exists('aitf_effective_task_title')) {
            function aitf_effective_task_title(array $task): string {
                $t = trim((string)($task['title'] ?? ''));
                if (!empty($task['voice_note']) && preg_match('/^Voice Note(\s*\(\d{1,2}:\d{2}\))?$/i', $t)) {
                    return '';
                }
                return $t;
            }
        }
        if (!function_exists('aitf_render_task_edited_html')) {
            function aitf_render_task_edited_html(array $task): string {
                if (empty($task['is_edited'])) {
                    return '';
                }
                $byName = trim((string)($task['edited_by_name'] ?? ''));
                if ($byName === '') {
                    $byName = trim((string)($task['assigned_by_name'] ?? 'Management'));
                }
                $dt = function_exists('aitf_format_edited_at')
                    ? aitf_format_edited_at($task['edited_at'] ?? null)
                    : (!empty($task['edited_at']) ? date('D, j M Y, h:i A', strtotime($task['edited_at'])) : '');
                $html = '<div class="todo-edited-info">';
                $html .= '<i class="fa fa-pencil"></i> ';
                $html .= '<strong>Edited</strong> &bull; Edited by <strong>' . htmlspecialchars($byName) . '</strong>';
                if (!empty($dt)) {
                    $html .= ' &bull; ' . htmlspecialchars($dt);
                }
                $html .= '</div>';
                return $html;
            }
        }
        ?>
        <?php foreach ($pendingTasks as $task): 
            $isOverdue = (!empty($task['due_date']) && $task['due_date'] !== '0000-00-00' && strtotime($task['due_date']) < strtotime(date('Y-m-d')));
            $assignedDateStr = !empty($task['created_at']) && $task['created_at'] !== '0000-00-00 00:00:00' 
                ? date('D, j M Y, h:i A', strtotime($task['created_at'])) 
                : date('D, j M Y, h:i A', strtotime('-2 days'));
            $dueDateStr = !empty($task['due_date']) && $task['due_date'] !== '0000-00-00' 
                ? date('D, j M Y', strtotime($task['due_date'])) 
                : '';
            $isSelfTask = (
                (!empty($task['assigned_by_user_id']) && !empty($task['assigned_to_user_id']) && (int)$task['assigned_by_user_id'] === (int)$task['assigned_to_user_id'])
                || (!empty($task['assigned_by_name']) && !empty($task['assigned_to_name']) && strcasecmp(trim($task['assigned_by_name']), trim($task['assigned_to_name'])) === 0)
            );
            $rawDesc = trim((string)($task['description'] ?? ''));
            $showDesc = ($rawDesc !== '' && stripos($rawDesc, 'Reminder:') !== 0);
            $effectiveTitle = aitf_effective_task_title($task);
            $hasTitleBlock = ($effectiveTitle !== '' || $showDesc);
            $hasMediaItems = !empty($task['voice_note']) || !empty($task['attachments']);
            $canEditThis = function_exists('aitf_can_user_edit_task')
                ? aitf_can_user_edit_task($task, $currentLoggedInUid, $actualRole, (int)($_SESSION['id'] ?? 0), (int)($_SESSION['auditor_id'] ?? 0))
                : false;
        ?>
        <div class="todo-card <?php echo $isSelfTask ? 'is-self-task' : ''; ?>" data-task-id="<?php echo (int)$task['id']; ?>" data-status="pending" data-important="<?php echo !empty($task['is_important']) ? '1' : '0'; ?>" data-self="<?php echo $isSelfTask ? '1' : '0'; ?>" data-assigned-to-uid="<?php echo (int)($task['assigned_to_user_id'] ?? 0); ?>" data-assigned-to-name="<?php echo htmlspecialchars((string)($task['assigned_to_name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" data-raw-title="<?php echo htmlspecialchars($effectiveTitle, ENT_QUOTES, 'UTF-8'); ?>" data-raw-desc="<?php echo htmlspecialchars($showDesc ? $rawDesc : '', ENT_QUOTES, 'UTF-8'); ?>" data-has-media="<?php echo $hasMediaItems ? '1' : '0'; ?>" data-media="<?php echo htmlspecialchars(json_encode(['voice_note' => $task['voice_note'] ?? null, 'attachments' => $task['attachments'] ?? []], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), ENT_QUOTES, 'UTF-8'); ?>" data-seen="<?php echo htmlspecialchars(json_encode($task['seen_by'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), ENT_QUOTES, 'UTF-8'); ?>" data-can-edit="<?php echo $canEditThis ? '1' : '0'; ?>">
            <span class="todo-check-circle" data-task-id="<?php echo (int)$task['id']; ?>" title="Mark as completed"></span>
            <div class="todo-content">
                <?php if ($hasTitleBlock): ?>
                <div class="todo-task-title-wrap">
                    <p class="todo-task-title is-clamped"><?php echo htmlspecialchars($effectiveTitle); ?><?php if ($isSelfTask): ?><span class="todo-self-tag" title="Self Assigned Task">Self</span><?php endif; ?></p>
                    <?php if ($showDesc): ?><p class="todo-task-desc"><?php echo htmlspecialchars($rawDesc); ?></p><?php endif; ?>
                    <button type="button" class="todo-read-more-btn" style="display:none;">Read more</button>
                </div>
                <?php endif; ?>
                <?php echo aitf_render_task_card_media_html($task, !$hasTitleBlock, !$hasTitleBlock && $isSelfTask); ?>
                <?php echo aitf_render_task_edited_html($task); ?>
                <div class="todo-meta-row">
                    <span class="todo-meta-pill pill-assigned-date" title="Task Assigned Date">
                        <i class="fa fa-calendar-check-o"></i> Assigned Date: <strong><?php echo htmlspecialchars($assignedDateStr); ?></strong>
                    </span>

                    <span class="todo-meta-pill pill-assigned-by <?php echo $isSelfTask ? 'pill-self-assigned' : ''; ?>" title="<?php echo $isSelfTask ? 'Self Assigned Task' : 'Assigned by'; ?>">
                        <i class="fa <?php echo $isSelfTask ? 'fa-user-circle-o' : 'fa-user'; ?>"></i> Assigned by: <strong><?php echo htmlspecialchars($task['assigned_by_name'] ?? 'Top Mgmt'); ?><?php echo $isSelfTask ? ' (Self)' : ''; ?></strong>
                    </span>

                    <?php if (!empty($dueDateStr)): ?>
                    <span class="todo-meta-pill pill-due-date <?php echo $isOverdue ? 'is-overdue' : ''; ?>" title="Deadline by">
                        <i class="fa fa-clock-o"></i> Deadline by - <strong><?php echo htmlspecialchars($dueDateStr); ?></strong>
                        <?php if ($isOverdue): ?><span class="todo-meta-overdue-tag">Overdue</span><?php endif; ?>
                    </span>
                    <?php endif; ?>

                    <?php if (!empty($task['reminder_time'])): ?>
                    <span class="todo-meta-pill pill-reminder" title="Reminder">
                        <i class="fa fa-clock-o"></i> Remind: <strong><?php echo htmlspecialchars($task['reminder_time']); ?></strong>
                    </span>
                    <?php endif; ?>

                    <?php if (!$isViewingSelf && !empty($task['assigned_to_name'])): ?>
                    <span class="todo-meta-pill pill-assigned-to" title="Assigned to">
                        <i class="fa fa-arrow-right"></i> Assigned to: <strong><?php echo htmlspecialchars($task['assigned_to_name']); ?></strong>
                    </span>
                    <?php endif; ?>

                    <span class="todo-meta-pill pill-priority" title="High Priority" style="<?php echo !empty($task['is_important']) ? '' : 'display:none;'; ?>">
                        <i class="fa fa-star"></i> <strong>High Priority</strong>
                    </span>
                </div>
            </div>
            <div class="todo-actions-right">
                <?php echo aitf_render_seen_btn_html($task); ?>
                <span class="todo-copy-btn" data-task-id="<?php echo (int)$task['id']; ?>" title="Copy task message" style="<?php echo $hasTitleBlock ? '' : 'display:none;'; ?>">
                    <i class="fa fa-copy"></i>
                </span>
                <?php if ($canEditThis): ?>
                <span class="todo-edit-btn" data-task-id="<?php echo (int)$task['id']; ?>" title="Edit task message">
                    <i class="fa fa-pencil"></i>
                </span>
                <?php endif; ?>
                <span class="todo-star-icon <?php echo !empty($task['is_important']) ? 'active' : ''; ?>" data-task-id="<?php echo (int)$task['id']; ?>" title="Star task">
                    <i class="fa fa-star"></i>
                </span>
                <?php 
                $canDeleteThis = $isTopMgmtUser 
                    || ((int)$task['assigned_by_user_id'] === (int)$currentLoggedInUid)
                    || (!empty($_SESSION['id']) && (int)$task['assigned_by_user_id'] === (int)$_SESSION['id'])
                    || (!empty($_SESSION['auditor_id']) && (int)$task['assigned_by_user_id'] === (int)$_SESSION['auditor_id'])
                    || ((int)$task['assigned_to_user_id'] === (int)$currentLoggedInUid && (int)$task['assigned_by_user_id'] === (int)$task['assigned_to_user_id']);
                ?>
                <?php if ($canDeleteThis): ?>
                <span class="todo-delete-btn" data-task-id="<?php echo (int)$task['id']; ?>" title="Delete task">
                    <i class="fa fa-trash-o"></i>
                </span>
                <?php endif; ?>
                <i class="fa fa-chevron-down todo-expand-chevron" title="Click to view details"></i>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- 4. Completed Section -->
    <div class="todo-completed-section" id="todoCompletedSection" style="<?php echo empty($completedTasks) ? 'display:none;' : ''; ?>">
        <div class="todo-completed-header" id="todoCompletedToggleHeader" title="Click to expand/collapse">
            <i class="fa fa-chevron-down todo-completed-toggle-icon" style="font-size: 11px;"></i>
            <span>Completed</span>
            <span class="todo-completed-count" id="todoCompletedCountBadge"><?php echo $completedCount; ?></span>
        </div>

        <div class="todo-list-container" id="todoCompletedList">
            <?php foreach ($completedTasks as $task): 
                $assignedDateStr = !empty($task['created_at']) && $task['created_at'] !== '0000-00-00 00:00:00' 
                    ? date('D, j M Y, h:i A', strtotime($task['created_at'])) 
                    : date('D, j M Y, h:i A', strtotime('-5 days'));
                $isSelfTask = (
                    (!empty($task['assigned_by_user_id']) && !empty($task['assigned_to_user_id']) && (int)$task['assigned_by_user_id'] === (int)$task['assigned_to_user_id'])
                    || (!empty($task['assigned_by_name']) && !empty($task['assigned_to_name']) && strcasecmp(trim($task['assigned_by_name']), trim($task['assigned_to_name'])) === 0)
                );
                $rawDesc = trim((string)($task['description'] ?? ''));
                $showDesc = ($rawDesc !== '' && stripos($rawDesc, 'Reminder:') !== 0);
                $effectiveTitle = aitf_effective_task_title($task);
                $hasTitleBlock = ($effectiveTitle !== '' || $showDesc);
                $hasMediaItems = !empty($task['voice_note']) || !empty($task['attachments']);
                $canEditThis = function_exists('aitf_can_user_edit_task')
                    ? aitf_can_user_edit_task($task, $currentLoggedInUid, $actualRole, (int)($_SESSION['id'] ?? 0), (int)($_SESSION['auditor_id'] ?? 0))
                    : false;
            ?>
            <div class="todo-card is-completed <?php echo $isSelfTask ? 'is-self-task' : ''; ?>" data-task-id="<?php echo (int)$task['id']; ?>" data-status="completed" data-important="<?php echo !empty($task['is_important']) ? '1' : '0'; ?>" data-self="<?php echo $isSelfTask ? '1' : '0'; ?>" data-assigned-to-uid="<?php echo (int)($task['assigned_to_user_id'] ?? 0); ?>" data-assigned-to-name="<?php echo htmlspecialchars((string)($task['assigned_to_name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" data-raw-title="<?php echo htmlspecialchars($effectiveTitle, ENT_QUOTES, 'UTF-8'); ?>" data-raw-desc="<?php echo htmlspecialchars($showDesc ? $rawDesc : '', ENT_QUOTES, 'UTF-8'); ?>" data-has-media="<?php echo $hasMediaItems ? '1' : '0'; ?>" data-media="<?php echo htmlspecialchars(json_encode(['voice_note' => $task['voice_note'] ?? null, 'attachments' => $task['attachments'] ?? []], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), ENT_QUOTES, 'UTF-8'); ?>" data-seen="<?php echo htmlspecialchars(json_encode($task['seen_by'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), ENT_QUOTES, 'UTF-8'); ?>" data-can-edit="<?php echo $canEditThis ? '1' : '0'; ?>">
                <span class="todo-check-circle" data-task-id="<?php echo (int)$task['id']; ?>" title="Mark as incomplete">
                    <i class="fa fa-check" style="font-size: 10px;"></i>
                </span>
                <div class="todo-content">
                    <?php if ($hasTitleBlock): ?>
                    <div class="todo-task-title-wrap">
                        <p class="todo-task-title is-clamped"><?php echo htmlspecialchars($effectiveTitle); ?><?php if ($isSelfTask): ?><span class="todo-self-tag" title="Self Assigned Task">Self</span><?php endif; ?></p>
                        <?php if ($showDesc): ?><p class="todo-task-desc"><?php echo htmlspecialchars($rawDesc); ?></p><?php endif; ?>
                        <button type="button" class="todo-read-more-btn" style="display:none;">Read more</button>
                    </div>
                    <?php endif; ?>
                    <?php echo aitf_render_task_card_media_html($task, !$hasTitleBlock, !$hasTitleBlock && $isSelfTask); ?>
                    <?php echo aitf_render_task_edited_html($task); ?>
                    <div class="todo-meta-row">
                        <span class="todo-meta-pill pill-assigned-date" title="Task Assigned Date">
                            <i class="fa fa-calendar-check-o"></i> Assigned Date: <strong><?php echo htmlspecialchars($assignedDateStr); ?></strong>
                        </span>

                        <span class="todo-meta-pill pill-assigned-by <?php echo $isSelfTask ? 'pill-self-assigned' : ''; ?>" title="<?php echo $isSelfTask ? 'Self Assigned Task' : 'Assigned by'; ?>">
                            <i class="fa <?php echo $isSelfTask ? 'fa-user-circle-o' : 'fa-user'; ?>"></i> Assigned by: <strong><?php echo htmlspecialchars($task['assigned_by_name'] ?? 'Top Mgmt'); ?><?php echo $isSelfTask ? ' (Self)' : ''; ?></strong>
                        </span>

                        <?php if (!empty($task['completed_at'])): ?>
                        <span class="todo-meta-pill pill-completed-date" title="Completed Date">
                            <i class="fa fa-check-circle"></i> Completed: <strong><?php echo date('D, j M Y, h:i A', strtotime($task['completed_at'])); ?></strong>
                        </span>
                        <?php endif; ?>

                        <?php if (!empty($task['reminder_time'])): ?>
                        <span class="todo-meta-pill pill-reminder" title="Reminder">
                            <i class="fa fa-clock-o"></i> Remind: <strong><?php echo htmlspecialchars($task['reminder_time']); ?></strong>
                        </span>
                        <?php endif; ?>

                        <span class="todo-meta-pill pill-priority" title="High Priority" style="<?php echo !empty($task['is_important']) ? '' : 'display:none;'; ?>">
                            <i class="fa fa-star"></i> <strong>High Priority</strong>
                        </span>
                    </div>
                </div>
                <div class="todo-actions-right">
                    <?php echo aitf_render_seen_btn_html($task); ?>
                    <span class="todo-copy-btn" data-task-id="<?php echo (int)$task['id']; ?>" title="Copy task message" style="<?php echo $hasTitleBlock ? '' : 'display:none;'; ?>">
                        <i class="fa fa-copy"></i>
                    </span>
                    <?php if ($canEditThis): ?>
                    <span class="todo-edit-btn" data-task-id="<?php echo (int)$task['id']; ?>" title="Edit task message">
                        <i class="fa fa-pencil"></i>
                    </span>
                    <?php endif; ?>
                    <span class="todo-star-icon <?php echo !empty($task['is_important']) ? 'active' : ''; ?>" data-task-id="<?php echo (int)$task['id']; ?>" title="Star task">
                        <i class="fa fa-star"></i>
                    </span>
                    <?php 
                    $canDeleteThis = $isTopMgmtUser 
                        || ((int)$task['assigned_by_user_id'] === (int)$currentLoggedInUid)
                        || (!empty($_SESSION['id']) && (int)$task['assigned_by_user_id'] === (int)$_SESSION['id'])
                        || (!empty($_SESSION['auditor_id']) && (int)$task['assigned_by_user_id'] === (int)$_SESSION['auditor_id'])
                        || ((int)$task['assigned_to_user_id'] === (int)$currentLoggedInUid && (int)$task['assigned_by_user_id'] === (int)$task['assigned_to_user_id']);
                    ?>
                    <?php if ($canDeleteThis): ?>
                    <span class="todo-delete-btn" data-task-id="<?php echo (int)$task['id']; ?>" title="Delete task">
                        <i class="fa fa-trash-o"></i>
                    </span>
                    <?php endif; ?>
                    <i class="fa fa-chevron-down todo-expand-chevron" title="Click to view details"></i>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Microsoft To-Do Style Bottom "Add a task" Bar (Clean White, Borderless Input) -->
    <div class="todo-bottom-add-container">
        <div class="todo-ms-add-box" id="todoAddBox">
            <div class="todo-ms-add-main-row">
                <!-- Left Highly Visible Green "Add Task" Button -->
                <button type="button" class="todo-ms-plus-btn" id="todoMsCircleAdd" title="Click or press Enter to add task">
                    <i class="fa fa-plus"></i>
                    <span>Add Task</span>
                </button>

                <!-- Main Input Field (Unlimited length, auto-expanding multiline textarea) -->
                <textarea id="todoNewTaskTitle" class="todo-ms-add-input" rows="1" placeholder="Type a task here... (Shift+Enter for new line, Enter to add)" autocomplete="off" style="border:none !important; outline:none !important; box-shadow:none !important; background:transparent !important; margin:0 !important; padding:4px 8px !important; height:auto !important; min-height:26px !important; width:100% !important; flex:1 !important; font-size:13.5px;"></textarea>

                <!-- Right Toolbar Icons (Voice Note, Attachment, Calendar, Reminder, Star, Add Button) -->
                <div class="todo-ms-toolbar" id="todoMsToolbar">
                    <!-- Date badge (visible when date picked) -->
                    <span class="todo-ms-date-badge" id="todoMsDateBadge" title="Selected deadline">
                        <i class="fa fa-calendar-check-o"></i>
                        <span id="todoMsDateText"></span>
                        <i class="fa fa-times todo-ms-date-clear" id="todoMsDateClear" title="Clear deadline"></i>
                    </span>

                    <!-- Reminder badge (visible when reminder picked) -->
                    <span class="todo-ms-remind-badge" id="todoMsRemindBadge" title="Selected reminder">
                        <i class="fa fa-clock-o"></i>
                        <span id="todoMsRemindText"></span>
                        <i class="fa fa-times todo-ms-remind-clear" id="todoMsRemindClear" title="Clear reminder"></i>
                    </span>

                    <!-- Also assign badge (visible when other users selected) -->
                    <span class="todo-ms-forward-badge" id="todoMsForwardBadge" title="Selected additional assignees">
                        <i class="fa fa-share"></i>
                        <span id="todoMsForwardText"></span>
                        <i class="fa fa-times todo-ms-forward-clear" id="todoMsForwardClear" title="Clear additional assignees"></i>
                    </span>

                    <!-- Voice Note Mic Button -->
                    <button type="button" class="todo-ms-icon-btn voice-btn" id="todoNewTaskVoiceBtn" title="Record voice note">
                        <i class="fa fa-microphone"></i>
                    </button>

                    <!-- Attachment Paperclip Button -->
                    <button type="button" class="todo-ms-icon-btn attach-btn" id="todoNewTaskAttachBtn" title="Attach file(s)">
                        <i class="fa fa-paperclip"></i>
                    </button>
                    <input type="file" id="todoNewTaskFileInput" multiple style="display:none;" accept=".pdf,.doc,.docx,.xls,.xlsx,.csv,.txt,.ppt,.pptx,.jpg,.jpeg,.png,.gif,.webp,.zip,.rar,.m4a,.mp3,.wav,.ogg,.webm" />

                    <!-- 1. Due Date Calendar Icon -->
                <button type="button" class="todo-ms-icon-btn" id="todoNewTaskCalBtn" title="Add due date">
                    <i class="fa fa-calendar-o"></i>
                </button>
                <input type="date" id="todoNewTaskDueDate" class="todo-ms-hidden-date" min="<?php echo date('Y-m-d'); ?>" />

                <!-- 2. Alarm Reminder Icon & Popover -->
                <div style="position: relative; display: inline-flex;">
                    <button type="button" class="todo-ms-icon-btn" id="todoNewTaskRemindBtn" title="Remind me">
                        <i class="fa fa-clock-o"></i>
                    </button>

                    <!-- Remind Me Popover (Microsoft To-Do Style) -->
                    <div class="todo-remind-popover" id="todoRemindPopover">
                        <div class="todo-remind-header">Remind Me</div>
                        
                        <div class="todo-remind-option" data-type="today">
                            <span class="todo-remind-option-left">
                                <i class="fa fa-clock-o"></i>
                                <span>Later Today</span>
                            </span>
                            <span class="todo-remind-time-hint">5:00 PM</span>
                        </div>

                        <div class="todo-remind-option" data-type="tomorrow">
                            <span class="todo-remind-option-left">
                                <i class="fa fa-sun-o"></i>
                                <span>Tomorrow</span>
                            </span>
                            <span class="todo-remind-time-hint" id="todoHintTomorrow">Tomorrow, 9:00 AM</span>
                        </div>

                        <div class="todo-remind-option" data-type="next_week">
                            <span class="todo-remind-option-left">
                                <i class="fa fa-calendar"></i>
                                <span>Next Week</span>
                            </span>
                            <span class="todo-remind-time-hint" id="todoHintNextWeek">Mon, 9:00 AM</span>
                        </div>

                        <div class="todo-remind-divider"></div>

                        <div class="todo-remind-option" data-type="custom" id="todoRemindCustomBtn">
                            <span class="todo-remind-option-left">
                                <i class="fa fa-calendar-plus-o"></i>
                                <span>Pick a date & time</span>
                            </span>
                            <i class="fa fa-chevron-right" style="font-size: 10px; color: #94a3b8;"></i>
                        </div>

                        <!-- Custom Date & Time Picker Panel -->
                        <div class="todo-remind-custom-panel" id="todoRemindCustomPanel">
                            <div class="todo-remind-input-row">
                                <label class="todo-remind-input-label">Date:</label>
                                <input type="date" id="todoCustomRemindDate" class="todo-remind-input-control" min="<?php echo date('Y-m-d'); ?>" value="<?php echo date('Y-m-d'); ?>" />
                            </div>
                            <div class="todo-remind-input-row">
                                <label class="todo-remind-input-label">Time:</label>
                                <input type="time" id="todoCustomRemindTime" class="todo-remind-input-control" value="09:00" />
                            </div>
                            <div class="todo-remind-custom-actions">
                                <button type="button" class="todo-remind-btn-cancel" id="todoCustomRemindCancel">Back</button>
                                <button type="button" class="todo-remind-btn-save" id="todoCustomRemindSave">Set</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3. Forward (Also Assign To) Icon & Popover -->
                <?php if ($canForwardTasks): ?>
                <div style="position: relative; display: inline-flex;">
                    <button type="button" class="todo-ms-icon-btn forward-btn" id="todoNewTaskForwardBtn" title="Also assign to other users">
                        <i class="fa fa-share"></i>
                    </button>

                    <!-- Also Assign To Popover -->
                    <div class="todo-forward-popover" id="todoForwardPopover">
                        <div class="todo-forward-header">
                            <div class="todo-forward-header-title">
                                <i class="fa fa-share"></i>
                                <span>Also assign to -</span>
                            </div>
                            <span class="todo-forward-count" id="todoForwardSelectedCount">0 selected</span>
                        </div>
                        <div class="todo-forward-search-wrap">
                            <i class="fa fa-search"></i>
                            <input type="text" id="todoForwardSearch" class="todo-forward-search-input" placeholder="Search user by name / role..." autocomplete="off" />
                        </div>
                        <div class="todo-forward-user-list" id="todoForwardUserList">
                            <?php foreach ($assignableUsers as $u): 
                                $uId = (int)$u['user_id'];
                                $uName = htmlspecialchars($u['name']);
                                $uRole = htmlspecialchars($u['role'] ?? 'Staff');
                                $isPrimary = ($uId === (int)$targetDashboardUid);
                            ?>
                            <label class="todo-forward-user-item <?php echo $isPrimary ? 'is-primary' : ''; ?>" data-uid="<?php echo $uId; ?>" data-name="<?php echo strtolower($u['name']); ?>" data-role="<?php echo strtolower($uRole); ?>" title="<?php echo $isPrimary ? 'Currently assigned primary user' : 'Click to select'; ?>">
                                <input type="checkbox" class="todo-forward-checkbox" value="<?php echo $uId; ?>" data-name="<?php echo $uName; ?>" data-role="<?php echo $uRole; ?>" <?php echo $isPrimary ? 'disabled checked' : ''; ?> />
                                <span class="todo-forward-user-avatar"><i class="fa fa-user"></i></span>
                                <span class="todo-forward-user-details">
                                    <span class="todo-forward-user-name">
                                        <?php echo $uName; ?>
                                        <?php if ($isPrimary): ?><span class="badge-primary-assignee">Primary</span><?php endif; ?>
                                    </span>
                                    <span class="todo-forward-user-role"><?php echo $uRole; ?></span>
                                </span>
                            </label>
                            <?php endforeach; ?>
                        </div>
                        <div class="todo-forward-footer">
                            <button type="button" class="todo-forward-btn-clear" id="todoForwardClearBtn">Clear</button>
                            <button type="button" class="todo-forward-btn-done" id="todoForwardDoneBtn">Done</button>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- 3. Star (High Priority) Icon -->
                <button type="button" class="todo-ms-icon-btn star-btn" id="todoNewTaskStarBtn" title="Mark as high priority">
                    <i class="fa fa-star-o" id="todoNewTaskStarIcon"></i>
                </button>

                <!-- 4. Direct Green Add Button on right -->
                <button type="button" class="todo-ms-right-add-btn" id="todoSubmitNewTaskBtn" title="Click to add task">
                    <i class="fa fa-plus"></i> <span>Add</span>
                </button>
                </div>
            </div>

            <!-- Draft Voice Note & Attachments Preview Bar -->
            <div class="todo-ms-draft-media-bar" id="todoDraftMediaBar"></div>
        </div>
    </div>

    <!-- Task Seen & Voice Play Activity Modal -->
    <div class="todo-edit-modal-backdrop" id="todoActivityModalBackdrop" role="dialog" aria-modal="true" aria-labelledby="todoActivityModalTitle">
        <div class="todo-edit-modal todo-activity-modal">
            <div class="todo-edit-modal-header">
                <span id="todoActivityModalTitle"><i class="fa fa-eye"></i> Task Seen &amp; Voice Activity</span>
                <button type="button" class="todo-edit-modal-close" id="todoActivityModalCloseBtn" title="Close">&times;</button>
            </div>
            <div class="todo-edit-modal-body" id="todoActivityModalBody">
                <div class="todo-activity-empty">Loading activity...</div>
            </div>
            <div class="todo-edit-modal-footer">
                <button type="button" class="todo-edit-btn-cancel" id="todoActivityCloseFooterBtn">Close</button>
            </div>
        </div>
    </div>

    <!-- Edit Task Message Modal -->
    <div class="todo-edit-modal-backdrop" id="todoEditTaskModalBackdrop" role="dialog" aria-modal="true" aria-labelledby="todoEditModalTitle">
        <div class="todo-edit-modal">
            <div class="todo-edit-modal-header">
                <span id="todoEditModalTitle"><i class="fa fa-pencil"></i> Edit Task Message</span>
                <button type="button" class="todo-edit-modal-close" id="todoEditModalCloseBtn" title="Close">&times;</button>
            </div>
            <form id="todoEditTaskForm">
                <input type="hidden" id="todoEditTaskId" value="" />
                <div class="todo-edit-modal-body">
                    <div>
                        <label class="todo-edit-field-label" for="todoEditTitleInput">Task Message</label>
                        <textarea id="todoEditTitleInput" class="todo-edit-textarea" rows="4" placeholder="Enter task message..."></textarea>
                    </div>
                    <div id="todoEditDescGroup">
                        <label class="todo-edit-field-label" for="todoEditDescInput">Description / Notes (Optional)</label>
                        <textarea id="todoEditDescInput" class="todo-edit-textarea" rows="2" placeholder="Optional description..."></textarea>
                    </div>
                </div>
                <div class="todo-edit-modal-footer">
                    <button type="button" class="todo-edit-btn-cancel" id="todoEditCancelBtn">Cancel</button>
                    <button type="submit" class="todo-edit-btn-save" id="todoEditSaveBtn">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
(function() {
    var todoTargetUid = <?php echo (int)$targetDashboardUid; ?>;
    var todoTargetName = <?php echo json_encode($targetDashboardName); ?>;
    var todoTargetRole = <?php echo json_encode($targetDashboardRole); ?>;
    var todoCurrentUid = <?php echo (int)$currentLoggedInUid; ?>;
    var isViewingSelf = <?php echo $isViewingSelf ? 'true' : 'false'; ?>;
    var isTopMgmt = <?php echo $isTopMgmtUser ? 'true' : 'false'; ?>;
    var todoIsMainTopMgmt = <?php echo (function_exists('aitf_is_task_top_management') && aitf_is_task_top_management($actualRole)) ? 'true' : 'false'; ?>;
    var todoCanDelete = <?php echo $canDeleteTasks ? 'true' : 'false'; ?>;
    var currentReminderValue = '';
    var draftVoiceBlob = null;
    var draftVoiceMime = 'audio/webm';
    var draftVoiceDuration = 0;
    var draftAttachments = [];
    var mediaRecorder = null;
    var mediaStream = null;
    var recordChunks = [];
    var recordTimer = null;
    var recordStartedAt = 0;
    var isRecordingCanceled = false;
    var activeAudioEl = null;
    var activeAudioPlayerWrap = null;

    function formatDuration(sec) {
        sec = Math.max(0, parseInt(sec || 0, 10));
        var m = Math.floor(sec / 60);
        var s = sec % 60;
        return (m < 10 ? '0' : '') + m + ':' + (s < 10 ? '0' : '') + s;
    }

    function formatBytes(bytes) {
        bytes = parseInt(bytes || 0, 10);
        if (bytes >= 1048576) return (bytes / 1048576).toFixed(1) + ' MB';
        if (bytes >= 1024) return Math.round(bytes / 1024) + ' KB';
        return bytes + ' B';
    }

    function autoResizeTaskInput() {
        var el = document.getElementById('todoNewTaskTitle');
        if (!el) return;
        el.style.height = 'auto';
        el.style.height = Math.min(130, Math.max(26, el.scrollHeight)) + 'px';
    }

    function refreshReadMoreButtons($container) {
        var $targets = ($container || $(document)).find('.todo-task-title-wrap');
        $targets.each(function() {
            var $wrap = $(this);
            var $titleEl = $wrap.find('.todo-task-title');
            var $btn = $wrap.find('.todo-read-more-btn');
            if ($titleEl.length === 0 || $btn.length === 0) return;
            var wasExpanded = $wrap.hasClass('is-text-expanded');
            if (wasExpanded) {
                $btn.show().text('Show less');
                return;
            }
            var rawEl = $titleEl[0];
            if (rawEl.scrollHeight > rawEl.clientHeight + 2) {
                $btn.show().text('Read more');
            } else {
                $btn.hide();
            }
        });
    }

    function renderDraftMediaBar() {
        var $bar = $('#todoDraftMediaBar');
        $bar.empty();
        var hasContent = false;

        if (mediaRecorder && mediaRecorder.state === 'recording') {
            hasContent = true;
            var elapsed = Math.floor((Date.now() - recordStartedAt) / 1000);
            $bar.append(
                '<div class="todo-ms-voice-rec-bar">' +
                    '<span class="todo-rec-dot"></span>' +
                    '<span>Recording <strong id="todoRecElapsed">' + formatDuration(elapsed) + '</strong></span>' +
                    '<button type="button" class="todo-rec-action-btn todo-rec-stop-btn" id="todoRecStopBtn"><i class="fa fa-stop"></i> Done</button>' +
                    '<button type="button" class="todo-rec-action-btn todo-rec-cancel-btn" id="todoRecCancelBtn">Cancel</button>' +
                '</div>'
            );
        } else if (draftVoiceBlob) {
            hasContent = true;
            var previewUrl = URL.createObjectURL(draftVoiceBlob);
            $bar.append(
                '<div class="todo-ms-draft-chip is-voice">' +
                    '<i class="fa fa-microphone"></i>' +
                    '<span class="todo-ms-draft-chip-name">Voice Note (' + formatDuration(draftVoiceDuration) + ')</span>' +
                    '<audio controls src="' + previewUrl + '" style="height:24px; max-width:170px;"></audio>' +
                    '<i class="fa fa-times todo-ms-draft-chip-remove" id="todoRemoveVoiceDraft" title="Remove voice note"></i>' +
                '</div>'
            );
        }

        if (draftAttachments.length > 0) {
            hasContent = true;
            for (var i = 0; i < draftAttachments.length; i++) {
                var f = draftAttachments[i];
                var escName = $('<div>').text(f.name).html();
                $bar.append(
                    '<div class="todo-ms-draft-chip">' +
                        '<i class="fa fa-paperclip"></i>' +
                        '<span class="todo-ms-draft-chip-name" title="' + escName + '">' + escName + ' (' + formatBytes(f.size) + ')</span>' +
                        '<i class="fa fa-times todo-ms-draft-chip-remove todo-remove-att-draft" data-idx="' + i + '" title="Remove attachment"></i>' +
                    '</div>'
                );
            }
        }

        $bar.toggleClass('show', hasContent);
        $('#todoNewTaskVoiceBtn').toggleClass('active', !!draftVoiceBlob).toggleClass('recording', !!(mediaRecorder && mediaRecorder.state === 'recording'));
        $('#todoNewTaskAttachBtn').toggleClass('active', draftAttachments.length > 0);
    }

    // Toast alert helper
    function showTodoToast(msg, isError) {
        $('.todo-toast-alert').remove();
        var icon = isError ? 'fa-exclamation-circle' : 'fa-check-circle';
        var toastType = isError ? 'toast-error' : 'toast-success';
        var $toast = $('<div class="todo-toast-alert ' + toastType + '"><i class="fa ' + icon + '"></i><span>' + msg + '</span></div>');
        $('body').append($toast);
        setTimeout(function() { $toast.addClass('show'); }, 15);
        setTimeout(function() {
            $toast.removeClass('show');
            setTimeout(function() { $toast.remove(); }, 250);
        }, 2800);
    }

    var months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    var days = ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'];

    // Helper dates
    function getTomorrow() {
        var d = new Date();
        d.setDate(d.getDate() + 1);
        return d;
    }
    function getNextMonday() {
        var d = new Date();
        var day = d.getDay();
        var diff = (day === 0 ? 1 : (8 - day));
        d.setDate(d.getDate() + diff);
        return d;
    }

    // Populate hints dynamically
    var tmObj = getTomorrow();
    $('#todoHintTomorrow').text(days[tmObj.getDay()] + ', 9:00 AM');
    var nmObj = getNextMonday();
    $('#todoHintNextWeek').text(days[nmObj.getDay()] + ' ' + nmObj.getDate() + ' ' + months[nmObj.getMonth()] + ', 9:00 AM');

    function renderVoicePlaysHtml(vn, assignedToUid, taskId) {
        if (!vn) return '';
        var plays = (vn && Array.isArray(vn.voice_plays)) ? vn.voice_plays.slice() : [];
        var assUid = parseInt(assignedToUid || 0, 10);
        var ordered = [];
        var others = [];
        for (var i = 0; i < plays.length; i++) {
            if (assUid > 0 && parseInt(plays[i].user_id || 0, 10) === assUid) {
                ordered.push(plays[i]);
            } else {
                others.push(plays[i]);
            }
        }
        ordered = ordered.concat(others);

        var html = '<div class="todo-voice-play-info">';
        if (ordered.length === 0) {
            html += '<span class="todo-vp-pill is-unplayed"><i class="fa fa-volume-off"></i> Not played yet</span>';
        } else {
            var shown = ordered.slice(0, 2);
            for (var k = 0; k < shown.length; k++) {
                var p = shown[k];
                var isAss = (assUid > 0 && parseInt(p.user_id || 0, 10) === assUid);
                var pName = $('<div>').text(p.user_name || 'User').html();
                var pTime = $('<div>').text(p.played_at_formatted || p.last_played_at_formatted || '').html();
                html += '<span class="todo-vp-pill' + (isAss ? ' is-assignee' : '') + '">' +
                    '<i class="fa ' + (isAss ? 'fa-headphones' : 'fa-play-circle') + '"></i> ' +
                    'Played by <strong>' + pName + '</strong>' + (pTime ? ' &bull; ' + pTime : '') +
                '</span>';
            }
            if (ordered.length > 2) {
                html += '<button type="button" class="todo-vp-more-btn" data-task-id="' + parseInt(taskId || 0, 10) + '" title="View all voice note plays">+' + (ordered.length - 2) + ' more</button>';
            }
        }
        html += '</div>';
        return html;
    }

    function renderSeenBtnHtml(seenList, assignedToUid, taskId) {
        var list = Array.isArray(seenList) ? seenList : [];
        var assUid = parseInt(assignedToUid || 0, 10);
        var count = list.length;
        var assSeen = false;
        var titles = [];
        for (var i = 0; i < list.length; i++) {
            if (assUid > 0 && parseInt(list[i].user_id || 0, 10) === assUid) assSeen = true;
            titles.push((list[i].user_name || 'User') + (list[i].seen_at_formatted ? ' (' + list[i].seen_at_formatted + ')' : ''));
        }
        var cls = assSeen ? 'is-assignee-seen' : (count > 0 ? 'has-seen' : '');
        var titleStr = count > 0
            ? ('Seen by: ' + titles.slice(0, 3).join(', ') + (count > 3 ? ' ...' : '') + ' (Click for details)')
            : 'Not seen yet (Click for details)';
        var escTitle = $('<div>').text(titleStr).html().replace(/"/g, '&quot;');
        var countHtml = count > 0 ? '<span class="todo-seen-count">' + count + '</span>' : '';
        return '<span class="todo-seen-btn ' + cls + '" data-task-id="' + parseInt(taskId || 0, 10) + '" title="' + escTitle + '"><i class="fa fa-eye"></i>' + countHtml + '</span>';
    }

    // Build dynamic task card HTML matching server template
    function buildTaskCardHtml(t) {
        var isDone = (t.status === 'completed');
        var isStar = (parseInt(t.is_important) === 1);
        var taskId = parseInt(t.id);
        var title = $('<div>').text(t.title).html();
        var assignedBy = $('<div>').text(t.assigned_by_name || 'Top Mgmt').html();
        var assignedTo = $('<div>').text(t.assigned_to_name || '').html();

        var isSelfTask = (
            (t.assigned_by_user_id && t.assigned_to_user_id && parseInt(t.assigned_by_user_id) === parseInt(t.assigned_to_user_id))
            || (t.assigned_by_name && t.assigned_to_name && t.assigned_by_name.trim().toLowerCase() === t.assigned_to_name.trim().toLowerCase())
        );
        var selfTagHtml = isSelfTask ? '<span class="todo-self-tag" title="Self Assigned Task">Self</span>' : '';
        var assignedByPill = '<span class="todo-meta-pill pill-assigned-by ' + (isSelfTask ? 'pill-self-assigned' : '') + '" title="' + (isSelfTask ? 'Self Assigned Task' : 'Assigned by') + '">' +
            '<i class="fa ' + (isSelfTask ? 'fa-user-circle-o' : 'fa-user') + '"></i> Assigned by: <strong>' + assignedBy + (isSelfTask ? ' (Self)' : '') + '</strong>' +
            '</span>';

        function formatTime12h(dateObj) {
            var hours = dateObj.getHours();
            var minutes = dateObj.getMinutes();
            var ampm = hours >= 12 ? 'PM' : 'AM';
            hours = hours % 12;
            hours = hours ? hours : 12;
            var hStr = (hours < 10 ? '0' : '') + hours;
            var mStr = (minutes < 10 ? '0' : '') + minutes;
            return hStr + ':' + mStr + ' ' + ampm;
        }

        var createdDate = t.created_at ? new Date(t.created_at.replace(/-/g, '/')) : new Date();
        var assignedDateStr = days[createdDate.getDay()] + ', ' + createdDate.getDate() + ' ' + months[createdDate.getMonth()] + ' ' + createdDate.getFullYear() + ', ' + formatTime12h(createdDate);

        var dueDatePill = '';
        if (t.due_date && t.due_date !== '0000-00-00') {
            var dDate = new Date(t.due_date.replace(/-/g, '/'));
            var dStr = days[dDate.getDay()] + ', ' + dDate.getDate() + ' ' + months[dDate.getMonth()] + ' ' + dDate.getFullYear();
            var today = new Date();
            today.setHours(0,0,0,0);
            dDate.setHours(0,0,0,0);
            var isOverdue = (!isDone && dDate < today);
            dueDatePill = '<span class="todo-meta-pill pill-due-date ' + (isOverdue ? 'is-overdue' : '') + '" title="Deadline by">' +
                '<i class="fa fa-clock-o"></i> Deadline by - <strong>' + dStr + '</strong>' +
                (isOverdue ? '<span class="todo-meta-overdue-tag">Overdue</span>' : '') +
                '</span>';
        }

        var remindPill = '';
        if (t.reminder_time) {
            remindPill = '<span class="todo-meta-pill pill-reminder" title="Reminder">' +
                '<i class="fa fa-clock-o"></i> Remind: <strong>' + $('<div>').text(t.reminder_time).html() + '</strong>' +
                '</span>';
        }

        var assignedToPill = '';
        if (!isViewingSelf && assignedTo) {
            assignedToPill = '<span class="todo-meta-pill pill-assigned-to" title="Assigned to">' +
                '<i class="fa fa-arrow-right"></i> Assigned to: <strong>' + assignedTo + '</strong>' +
                '</span>';
        }

        var priorityPill = '<span class="todo-meta-pill pill-priority" title="High Priority" style="' + (isStar ? '' : 'display:none;') + '">' +
            '<i class="fa fa-star"></i> <strong>High Priority</strong>' +
            '</span>';

        var completedPill = '';
        if (isDone && t.completed_at) {
            var cDate = new Date(t.completed_at.replace(/-/g, '/'));
            var cStr = days[cDate.getDay()] + ', ' + cDate.getDate() + ' ' + months[cDate.getMonth()] + ' ' + cDate.getFullYear() + ', ' + formatTime12h(cDate);
            completedPill = '<span class="todo-meta-pill pill-completed-date" title="Completed Date">' +
                '<i class="fa fa-check-circle"></i> Completed: <strong>' + cStr + '</strong>' +
                '</span>';
        }

        var canDeleteCard = false;
        if (isTopMgmt) {
            canDeleteCard = true;
        } else {
            var assignedByUid = parseInt(t.assigned_by_user_id, 10) || 0;
            var assignedToUid = parseInt(t.assigned_to_user_id, 10) || 0;
            if (assignedByUid === todoCurrentUid || (assignedToUid === todoCurrentUid && assignedByUid === assignedToUid) || isSelfTask) {
                canDeleteCard = true;
            }
        }

        var deleteBtnHtml = '';
        if (canDeleteCard) {
            deleteBtnHtml = '<span class="todo-delete-btn" data-task-id="' + taskId + '" title="Delete task">' +
                '<i class="fa fa-trash-o"></i>' +
                '</span>';
        }

        var canEditCard = (typeof t.can_edit !== 'undefined')
            ? !!t.can_edit
            : (todoIsMainTopMgmt || (parseInt(t.assigned_by_user_id, 10) || 0) === todoCurrentUid);

        var rawTitle = $.trim(t.title || '');
        if (t.voice_note && /^Voice Note(\s*\(\d{1,2}:\d{2}\))?$/i.test(rawTitle)) {
            rawTitle = '';
        }
        var title = $('<div>').text(rawTitle).html();
        var rawDesc = $.trim(t.description || t.comment || '');
        var descText = (rawDesc && rawDesc.toLowerCase().indexOf('reminder:') !== 0) ? rawDesc : '';
        var descHtml = descText
            ? '<p class="todo-task-desc">' + $('<div>').text(descText).html() + '</p>'
            : '';
        var hasTitleBlock = !!(rawTitle || descHtml);
        var hasMediaItems = !!(t.voice_note || (t.attachments && t.attachments.length > 0));

        var copyBtnHtml = '<span class="todo-copy-btn" data-task-id="' + taskId + '" title="Copy task message" style="' + (hasTitleBlock ? '' : 'display:none;') + '">' +
            '<i class="fa fa-copy"></i>' +
            '</span>';
        var editBtnHtml = canEditCard
            ? '<span class="todo-edit-btn" data-task-id="' + taskId + '" title="Edit task message"><i class="fa fa-pencil"></i></span>'
            : '';

        var editedHtml = '';
        if (t.is_edited) {
            var eName = $('<div>').text(t.edited_by_name || t.assigned_by_name || 'Management').html();
            var eDt = t.edited_at_formatted ? $('<div>').text(t.edited_at_formatted).html() : '';
            editedHtml = '<div class="todo-edited-info"><i class="fa fa-pencil"></i> <strong>Edited</strong> &bull; Edited by <strong>' + eName + '</strong>' + (eDt ? ' &bull; ' + eDt : '') + '</div>';
        }

        var escAttr = function(s) {
            return String(s || '').replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
        };

        var assignedToUid = parseInt(t.assigned_to_user_id || 0, 10);
        var mediaPayload = {
            voice_note: t.voice_note || null,
            attachments: (t.attachments && t.attachments.length > 0) ? t.attachments : []
        };
        var seenList = Array.isArray(t.seen_by) ? t.seen_by : [];
        var seenBtnHtml = renderSeenBtnHtml(seenList, assignedToUid, taskId);

        var mediaHtml = '';
        if (t.voice_note || (t.attachments && t.attachments.length > 0)) {
            mediaHtml += '<div class="todo-task-media-row' + (!hasTitleBlock ? ' is-first' : '') + '">';
            if (t.voice_note) {
                var vn = t.voice_note;
                var vnDur = parseInt(vn.duration_seconds || 0, 10);
                var vnUrl = $('<div>').text(vn.url || ('task_media.php?id=' + vn.id)).html();
                mediaHtml += '<div class="todo-voice-wrap">' +
                    '<div class="todo-voice-player" data-audio-url="' + vnUrl + '" data-duration="' + vnDur + '" data-media-id="' + parseInt(vn.id, 10) + '">' +
                        '<button type="button" class="todo-voice-play-btn" title="Play voice note"><i class="fa fa-play"></i></button>' +
                        '<div class="todo-voice-progress-wrap" title="Seek"><div class="todo-voice-progress-bar"></div></div>' +
                        '<span class="todo-voice-time">' + formatDuration(vnDur) + '</span>' +
                        '<a class="todo-voice-dl" href="' + vnUrl + '&download=1" target="_blank" title="Download voice note"><i class="fa fa-download"></i></a>' +
                    '</div>' +
                    renderVoicePlaysHtml(vn, assignedToUid, taskId) +
                '</div>';
            }
            if (t.attachments && t.attachments.length > 0) {
                for (var ai = 0; ai < t.attachments.length; ai++) {
                    var att = t.attachments[ai];
                    var aUrl = $('<div>').text(att.url || ('task_media.php?id=' + att.id)).html();
                    var aName = $('<div>').text(att.original_name || 'Attachment').html();
                    var aExt = (att.original_name || '').split('.').pop().toLowerCase();
                    var iconCls = 'fa-paperclip';
                    if (aExt === 'pdf') iconCls = 'fa-file-pdf-o';
                    else if (['jpg','jpeg','png','gif','webp','bmp'].indexOf(aExt) !== -1) iconCls = 'fa-file-image-o';
                    else if (['xls','xlsx','csv'].indexOf(aExt) !== -1) iconCls = 'fa-file-excel-o';
                    else if (['doc','docx','txt','rtf'].indexOf(aExt) !== -1) iconCls = 'fa-file-word-o';
                    else if (['zip','rar','7z'].indexOf(aExt) !== -1) iconCls = 'fa-file-archive-o';
                    mediaHtml += '<a class="todo-att-chip" href="' + aUrl + '" target="_blank" title="' + aName + '">' +
                        '<i class="fa ' + iconCls + '"></i>' +
                        '<span class="todo-att-name">' + aName + '</span>' +
                        '<span class="todo-att-size">' + formatBytes(att.file_size) + '</span>' +
                    '</a>';
                }
            }
            if (!hasTitleBlock && selfTagHtml) {
                mediaHtml += selfTagHtml;
            }
            mediaHtml += '</div>';
        }

        var titleWrapHtml = hasTitleBlock
            ? '<div class="todo-task-title-wrap">' +
                '<p class="todo-task-title is-clamped">' + title + selfTagHtml + '</p>' +
                descHtml +
                '<button type="button" class="todo-read-more-btn" style="display:none;">Read more</button>' +
              '</div>'
            : '';

        return '<div class="todo-card ' + (isDone ? 'is-completed ' : '') + (isSelfTask ? 'is-self-task ' : '') + '" data-task-id="' + taskId + '" data-status="' + (isDone ? 'completed' : 'pending') + '" data-important="' + (isStar ? '1' : '0') + '" data-self="' + (isSelfTask ? '1' : '0') + '" data-assigned-to-uid="' + assignedToUid + '" data-assigned-to-name="' + escAttr(t.assigned_to_name || '') + '" data-raw-title="' + escAttr(rawTitle) + '" data-raw-desc="' + escAttr(descText) + '" data-has-media="' + (hasMediaItems ? '1' : '0') + '" data-media="' + escAttr(JSON.stringify(mediaPayload)) + '" data-seen="' + escAttr(JSON.stringify(seenList)) + '" data-can-edit="' + (canEditCard ? '1' : '0') + '">' +
            '<span class="todo-check-circle" data-task-id="' + taskId + '" title="' + (isDone ? 'Mark incomplete' : 'Mark completed') + '">' +
                (isDone ? '<i class="fa fa-check" style="font-size: 10px;"></i>' : '') +
            '</span>' +
            '<div class="todo-content">' +
                titleWrapHtml +
                mediaHtml +
                '<div class="todo-meta-row">' +
                    '<span class="todo-meta-pill pill-assigned-date" title="Task Assigned Date">' +
                        '<i class="fa fa-calendar-check-o"></i> Assigned Date: <strong>' + assignedDateStr + '</strong>' +
                    '</span>' +
                    assignedByPill +
                    dueDatePill +
                    remindPill +
                    assignedToPill +
                    completedPill +
                    priorityPill +
                '</div>' +
            '</div>' +
            '<div class="todo-actions-right">' +
                seenBtnHtml +
                copyBtnHtml +
                editBtnHtml +
                '<span class="todo-star-icon ' + (isStar ? 'active' : '') + '" data-task-id="' + taskId + '" title="Star task">' +
                    '<i class="fa fa-star"></i>' +
                '</span>' +
                deleteBtnHtml +
                '<i class="fa fa-chevron-down todo-expand-chevron" title="Click to view details"></i>' +
            '</div>' +
        '</div>';
    }

    // Update counts & empty states
    function updateTaskCounts() {
        var pendingCount = $('#todoPendingList .todo-card').length;
        var completedCount = $('#todoCompletedList .todo-card').length;

        $('.todo-cnt-pending').text(pendingCount);
        $('.todo-cnt-completed').text(completedCount);
        $('#todoCompletedCountBadge').text(completedCount);

        if (pendingCount === 0) {
            $('#todoPendingEmptyState').show();
        } else {
            $('#todoPendingEmptyState').hide();
        }

        if (completedCount === 0) {
            $('#todoCompletedSection').hide();
        } else {
            var currentFilter = $('.todo-filter-btn.active').data('filter');
            if (currentFilter !== 'active') {
                $('#todoCompletedSection').show();
            }
        }
    }

    // Submit new task (supports unlimited text, voice note, and attachments)
    function submitNewTask() {
        if (mediaRecorder && mediaRecorder.state === 'recording') {
            showTodoToast('Please stop the active voice recording first.', true);
            return;
        }
        var $titleInput = $('#todoNewTaskTitle');
        var title = $.trim($titleInput.val());
        if (!title && !draftVoiceBlob && draftAttachments.length === 0) {
            $titleInput.focus();
            showTodoToast('Please type a task, record a voice note, or attach a file.', true);
            return;
        }

        var dueDate = $('#todoNewTaskDueDate').val() || '';
        var isImportant = $('#todoNewTaskStarBtn').hasClass('active') ? 1 : 0;
        var reminderTime = currentReminderValue || '';
        var $addBtns = $('#todoMsCircleAdd, #todoSubmitNewTaskBtn');

        var fd = new FormData();
        fd.append('title', title);
        fd.append('assigned_to_user_id', todoTargetUid);
        fd.append('assigned_to_name', todoTargetName);
        fd.append('assigned_to_role', todoTargetRole);
        fd.append('due_date', dueDate);
        fd.append('is_important', isImportant);
        fd.append('reminder_time', reminderTime);

        $('.todo-forward-checkbox:checked').not(':disabled').each(function() {
            fd.append('also_assign_to_uids[]', $(this).val());
        });

        if (draftVoiceBlob) {
            var ext = (draftVoiceMime.indexOf('mp4') !== -1) ? 'm4a' : ((draftVoiceMime.indexOf('ogg') !== -1) ? 'ogg' : 'webm');
            fd.append('voice_note', draftVoiceBlob, 'voice_note_' + Date.now() + '.' + ext);
            fd.append('voice_note_duration', String(draftVoiceDuration || 0));
        }
        for (var i = 0; i < draftAttachments.length; i++) {
            fd.append('attachments[]', draftAttachments[i], draftAttachments[i].name);
        }

        $addBtns.css('opacity', '0.5').prop('disabled', true);

        $.ajax({
            url: 'task_actions.php?action=create_task',
            type: 'POST',
            dataType: 'json',
            data: fd,
            processData: false,
            contentType: false,
            success: function(resp) {
                $addBtns.css('opacity', '1').prop('disabled', false);
                if (resp && resp.success && resp.task) {
                    var newCardHtml = buildTaskCardHtml(resp.task);
                    var $newCard = $(newCardHtml).hide();
                    $('#todoPendingList').prepend($newCard);
                    $newCard.slideDown(180, function() {
                        refreshReadMoreButtons($newCard);
                        observeTodoCards($newCard);
                    });

                    // Reset form fields
                    $titleInput.val('').focus();
                    autoResizeTaskInput();
                    $('#todoNewTaskDueDate').val('');
                    $('#todoMsDateBadge').removeClass('show');
                    $('#todoNewTaskCalBtn').removeClass('active');
                    
                    // Reset reminder
                    currentReminderValue = '';
                    $('#todoMsRemindBadge').removeClass('show');
                    $('#todoNewTaskRemindBtn').removeClass('active');
                    $('#todoRemindPopover').removeClass('show');
                    $('#todoRemindCustomPanel').removeClass('show');

                    // Reset also assign
                    $('.todo-forward-checkbox').not(':disabled').prop('checked', false);
                    $('#todoMsForwardBadge').removeClass('show');
                    $('#todoNewTaskForwardBtn').removeClass('active');
                    $('#todoForwardSelectedCount').text('0 selected');
                    $('#todoForwardPopover').removeClass('show');
                    $('#todoForwardSearch').val('');
                    $('#todoForwardUserList .todo-forward-user-item').show();

                    // Reset star
                    $('#todoNewTaskStarBtn').removeClass('active');
                    $('#todoNewTaskStarIcon').removeClass('fa-star').addClass('fa-star-o');

                    // Reset voice note & attachments
                    draftVoiceBlob = null;
                    draftVoiceDuration = 0;
                    draftAttachments = [];
                    $('#todoNewTaskFileInput').val('');
                    renderDraftMediaBar();

                    updateTaskCounts();
                    if (resp.also_assigned_count && resp.also_assigned_count > 0) {
                        showTodoToast('Task created & also assigned to ' + resp.also_assigned_count + ' other user(s)!', false);
                    } else {
                        showTodoToast('Task added successfully!', false);
                    }

                    // Re-apply filter if on "completed"
                    var currentFilter = $('.todo-filter-btn.active').data('filter');
                    if (currentFilter === 'completed') {
                        $newCard.hide();
                    }
                } else {
                    $addBtns.css('opacity', '1').prop('disabled', false);
                    showTodoToast((resp && resp.error) ? resp.error : 'Failed to add task.', true);
                }
            },
            error: function() {
                $addBtns.css('opacity', '1').prop('disabled', false);
                showTodoToast('Error communicating with server.', true);
            }
        });
    }

    // Filter cards
    function applyFilter(filter) {
        if (filter === 'all') {
            $('#todoPendingList .todo-card').show();
            var compCount = $('#todoCompletedList .todo-card').length;
            if (compCount > 0) {
                $('#todoCompletedSection').show();
                $('#todoCompletedList .todo-card').show();
            } else {
                $('#todoCompletedSection').hide();
            }
        } else if (filter === 'active') {
            $('#todoPendingList .todo-card').show();
            $('#todoCompletedSection').hide();
        } else if (filter === 'completed') {
            $('#todoPendingList .todo-card').hide();
            $('#todoCompletedSection').show();
            $('#todoCompletedList .todo-card').show();
        } else if (filter === 'starred') {
            $('#todoPendingList .todo-card').each(function() {
                var isStar = $(this).attr('data-important') === '1';
                $(this).toggle(isStar);
            });
            var anyStarredCompleted = false;
            $('#todoCompletedList .todo-card').each(function() {
                var isStar = $(this).attr('data-important') === '1';
                $(this).toggle(isStar);
                if (isStar) anyStarredCompleted = true;
            });
            if (anyStarredCompleted) {
                $('#todoCompletedSection').show();
            } else {
                $('#todoCompletedSection').hide();
            }
        }
    }

    $(document).ready(function() {
        refreshReadMoreButtons();
        $(window).on('resize', function() { refreshReadMoreButtons(); });

        // 1. Auto-grow task textarea & Enter key to submit task (Shift+Enter adds newline)
        $('#todoNewTaskTitle').on('input', function() {
            autoResizeTaskInput();
        }).on('keydown', function(e) {
            if ((e.key === 'Enter' || e.keyCode === 13) && !e.shiftKey) {
                e.preventDefault();
                submitNewTask();
            }
        });

        // Read more / Show less toggle on long task cards
        $(document).on('click', '.todo-read-more-btn', function(e) {
            e.preventDefault();
            e.stopPropagation();
            var $btn = $(this);
            var $wrap = $btn.closest('.todo-task-title-wrap');
            var willExpand = !$wrap.hasClass('is-text-expanded');
            $wrap.toggleClass('is-text-expanded', willExpand);
            $btn.text(willExpand ? 'Show less' : 'Read more');
        });

        // Voice note recording controls
        $('#todoNewTaskVoiceBtn').on('click', function(e) {
            e.preventDefault();
            if (mediaRecorder && mediaRecorder.state === 'recording') {
                isRecordingCanceled = false;
                mediaRecorder.stop();
                return;
            }
            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia || typeof MediaRecorder === 'undefined') {
                showTodoToast('Voice recording is not supported in this browser.', true);
                return;
            }
            navigator.mediaDevices.getUserMedia({ audio: true }).then(function(stream) {
                mediaStream = stream;
                recordChunks = [];
                isRecordingCanceled = false;
                var candidates = ['audio/mp4', 'audio/webm;codecs=opus', 'audio/webm', 'audio/ogg;codecs=opus'];
                var chosen = '';
                for (var c = 0; c < candidates.length; c++) {
                    if (MediaRecorder.isTypeSupported(candidates[c])) { chosen = candidates[c]; break; }
                }
                draftVoiceMime = chosen || 'audio/webm';
                mediaRecorder = chosen ? new MediaRecorder(stream, { mimeType: chosen }) : new MediaRecorder(stream);
                mediaRecorder.ondataavailable = function(ev) {
                    if (ev.data && ev.data.size > 0) recordChunks.push(ev.data);
                };
                mediaRecorder.onstop = function() {
                    clearInterval(recordTimer);
                    if (mediaStream) {
                        mediaStream.getTracks().forEach(function(tr) { tr.stop(); });
                        mediaStream = null;
                    }
                    if (!isRecordingCanceled && recordChunks.length > 0) {
                        draftVoiceDuration = Math.max(1, Math.round((Date.now() - recordStartedAt) / 1000));
                        draftVoiceBlob = new Blob(recordChunks, { type: draftVoiceMime });
                    }
                    mediaRecorder = null;
                    renderDraftMediaBar();
                };
                recordStartedAt = Date.now();
                mediaRecorder.start(250);
                renderDraftMediaBar();
                clearInterval(recordTimer);
                recordTimer = setInterval(function() {
                    var secs = Math.floor((Date.now() - recordStartedAt) / 1000);
                    $('#todoRecElapsed').text(formatDuration(secs));
                }, 500);
            }).catch(function() {
                showTodoToast('Microphone permission denied or unavailable.', true);
            });
        });

        $(document).on('click', '#todoRecStopBtn', function(e) {
            e.preventDefault();
            if (mediaRecorder && mediaRecorder.state === 'recording') {
                isRecordingCanceled = false;
                mediaRecorder.stop();
            }
        });
        $(document).on('click', '#todoRecCancelBtn', function(e) {
            e.preventDefault();
            isRecordingCanceled = true;
            if (mediaRecorder && mediaRecorder.state === 'recording') {
                mediaRecorder.stop();
            } else {
                renderDraftMediaBar();
            }
        });
        $(document).on('click', '#todoRemoveVoiceDraft', function(e) {
            e.stopPropagation();
            draftVoiceBlob = null;
            draftVoiceDuration = 0;
            renderDraftMediaBar();
        });

        // Attachment picker controls
        $('#todoNewTaskAttachBtn').on('click', function(e) {
            e.preventDefault();
            $('#todoNewTaskFileInput').click();
        });
        $('#todoNewTaskFileInput').on('change', function() {
            var files = this.files;
            if (files && files.length > 0) {
                for (var i = 0; i < files.length; i++) {
                    draftAttachments.push(files[i]);
                }
                renderDraftMediaBar();
            }
            $(this).val('');
        });
        $(document).on('click', '.todo-remove-att-draft', function(e) {
            e.stopPropagation();
            var idx = parseInt($(this).data('idx'), 10);
            if (!isNaN(idx)) {
                draftAttachments.splice(idx, 1);
                renderDraftMediaBar();
            }
        });

        function updateCardVoicePlaysDom($card, plays) {
            if (!$card || !$card.length) return;
            var taskId = parseInt($card.attr('data-task-id') || 0, 10);
            var assUid = parseInt($card.attr('data-assigned-to-uid') || 0, 10);
            var mediaObj = { voice_note: null, attachments: [] };
            try { mediaObj = JSON.parse($card.attr('data-media') || '{}'); } catch (e) {}
            if (mediaObj && mediaObj.voice_note) {
                mediaObj.voice_note.voice_plays = Array.isArray(plays) ? plays : [];
                $card.attr('data-media', JSON.stringify(mediaObj));
                var $wrap = $card.find('.todo-voice-wrap');
                if ($wrap.length) {
                    $wrap.find('.todo-voice-play-info').remove();
                    $wrap.append(renderVoicePlaysHtml(mediaObj.voice_note, assUid, taskId));
                }
            }
        }

        function updateCardSeenBtnDom($card, seenList) {
            if (!$card || !$card.length) return;
            var taskId = parseInt($card.attr('data-task-id') || 0, 10);
            var assUid = parseInt($card.attr('data-assigned-to-uid') || 0, 10);
            var list = Array.isArray(seenList) ? seenList : [];
            $card.attr('data-seen', JSON.stringify(list));
            var $existing = $card.find('.todo-actions-right .todo-seen-btn');
            if ($existing.length) {
                $existing.replaceWith(renderSeenBtnHtml(list, assUid, taskId));
            }
        }

        function reportVoicePlay($playerWrap) {
            var mediaId = parseInt($playerWrap.data('media-id') || 0, 10);
            var $card = $playerWrap.closest('.todo-card');
            var taskId = parseInt($card.attr('data-task-id') || 0, 10);
            if (!mediaId) return;
            $.ajax({
                url: 'task_actions.php',
                type: 'POST',
                dataType: 'json',
                data: {
                    action: 'record_voice_play',
                    media_id: mediaId,
                    task_id: taskId
                },
                success: function(resp) {
                    if (resp && resp.success && Array.isArray(resp.voice_plays)) {
                        updateCardVoicePlaysDom($card, resp.voice_plays);
                    }
                }
            });
        }

        // Inline Voice Note Player inside Task Cards
        $(document).on('click', '.todo-voice-play-btn', function(e) {
            e.preventDefault();
            e.stopPropagation();
            var $wrap = $(this).closest('.todo-voice-player');
            var url = $wrap.data('audio-url');
            if (!url) return;

            if (activeAudioEl && activeAudioPlayerWrap && activeAudioPlayerWrap[0] === $wrap[0]) {
                if (activeAudioEl.paused) {
                    activeAudioEl.play();
                    $(this).html('<i class="fa fa-pause"></i>');
                    reportVoicePlay($wrap);
                } else {
                    activeAudioEl.pause();
                    $(this).html('<i class="fa fa-play"></i>');
                }
                return;
            }

            if (activeAudioEl) {
                activeAudioEl.pause();
                if (activeAudioPlayerWrap) {
                    activeAudioPlayerWrap.find('.todo-voice-play-btn').html('<i class="fa fa-play"></i>');
                }
            }

            var audio = new Audio(url);
            activeAudioEl = audio;
            activeAudioPlayerWrap = $wrap;
            $(this).html('<i class="fa fa-pause"></i>');
            reportVoicePlay($wrap);

            audio.addEventListener('timeupdate', function() {
                var dur = isFinite(audio.duration) && audio.duration > 0 ? audio.duration : (parseFloat($wrap.data('duration')) || 1);
                var pct = Math.min(100, (audio.currentTime / dur) * 100);
                $wrap.find('.todo-voice-progress-bar').css('width', pct + '%');
                $wrap.find('.todo-voice-time').text(formatDuration(Math.floor(audio.currentTime)) + ' / ' + formatDuration(Math.round(dur)));
            });
            audio.addEventListener('ended', function() {
                $wrap.find('.todo-voice-play-btn').html('<i class="fa fa-play"></i>');
                $wrap.find('.todo-voice-progress-bar').css('width', '0%');
                var dur = parseInt($wrap.data('duration') || 0, 10);
                $wrap.find('.todo-voice-time').text(formatDuration(dur));
            });
            audio.play().catch(function() {
                $wrap.find('.todo-voice-play-btn').html('<i class="fa fa-play"></i>');
                showTodoToast('Unable to play this voice note.', true);
            });
        });

        $(document).on('click', '.todo-voice-progress-wrap', function(e) {
            e.stopPropagation();
            var $wrap = $(this).closest('.todo-voice-player');
            if (!activeAudioEl || !activeAudioPlayerWrap || activeAudioPlayerWrap[0] !== $wrap[0]) return;
            var dur = isFinite(activeAudioEl.duration) && activeAudioEl.duration > 0 ? activeAudioEl.duration : 0;
            if (dur > 0) {
                var rect = this.getBoundingClientRect();
                var ratio = Math.max(0, Math.min(1, (e.clientX - rect.left) / rect.width));
                activeAudioEl.currentTime = ratio * dur;
            }
        });

        $(document).on('click', '.todo-voice-player, .todo-att-chip', function(e) {
            e.stopPropagation();
        });

        $('#todoMsCircleAdd, #todoSubmitNewTaskBtn').on('click', function(e) {
            e.preventDefault();
            submitNewTask();
        });

        // 2. Calendar button click -> triggers native date picker
        $('#todoNewTaskCalBtn').on('click', function(e) {
            e.preventDefault();
            var dateInput = document.getElementById('todoNewTaskDueDate');
            if (dateInput) {
                if (typeof dateInput.showPicker === 'function') {
                    dateInput.showPicker();
                } else {
                    dateInput.focus();
                    dateInput.click();
                }
            }
        });

        $('#todoNewTaskDueDate').on('change', function() {
            var val = $(this).val();
            if (val) {
                var d = new Date(val.replace(/-/g, '/'));
                var label = d.getDate() + ' ' + months[d.getMonth()];
                $('#todoMsDateText').text(label);
                $('#todoMsDateBadge').addClass('show');
                $('#todoNewTaskCalBtn').addClass('active');
            } else {
                $('#todoMsDateBadge').removeClass('show');
                $('#todoNewTaskCalBtn').removeClass('active');
            }
        });

        $('#todoMsDateClear').on('click', function(e) {
            e.stopPropagation();
            $('#todoNewTaskDueDate').val('');
            $('#todoMsDateBadge').removeClass('show');
            $('#todoNewTaskCalBtn').removeClass('active');
        });

        // 3. Remind Me Popover & Date/Time selector
        $('#todoNewTaskRemindBtn').on('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            $('#todoRemindPopover').toggleClass('show');
            $('#todoRemindCustomPanel').removeClass('show');
        });

        $(document).on('click', function(e) {
            if (!$(e.target).closest('#todoRemindPopover, #todoNewTaskRemindBtn').length) {
                $('#todoRemindPopover').removeClass('show');
            }
        });

        $('.todo-remind-option[data-type]').on('click', function(e) {
            var type = $(this).data('type');
            if (type === 'custom') {
                e.stopPropagation();
                $('#todoRemindCustomPanel').toggleClass('show');
                return;
            }

            var label = '';
            if (type === 'today') {
                label = 'Today, 5:00 PM';
            } else if (type === 'tomorrow') {
                var tm = getTomorrow();
                label = 'Tomorrow (' + days[tm.getDay()] + ' ' + tm.getDate() + ' ' + months[tm.getMonth()] + '), 9:00 AM';
            } else if (type === 'next_week') {
                var nw = getNextMonday();
                label = 'Next Week (' + days[nw.getDay()] + ' ' + nw.getDate() + ' ' + months[nw.getMonth()] + '), 9:00 AM';
            }

            applyReminder(label);
        });

        $('#todoCustomRemindSave').on('click', function(e) {
            e.stopPropagation();
            var dVal = $('#todoCustomRemindDate').val();
            var tVal = $('#todoCustomRemindTime').val() || '09:00';
            if (!dVal) return;

            var dObj = new Date(dVal.replace(/-/g, '/'));
            var parts = tVal.split(':');
            var h = parseInt(parts[0], 10);
            var m = parts[1] || '00';
            var ampm = h >= 12 ? 'PM' : 'AM';
            h = h % 12;
            if (h === 0) h = 12;
            var timeStr = h + ':' + m + ' ' + ampm;

            var label = days[dObj.getDay()] + ', ' + dObj.getDate() + ' ' + months[dObj.getMonth()] + ', ' + timeStr;
            applyReminder(label);
        });

        $('#todoCustomRemindCancel').on('click', function(e) {
            e.stopPropagation();
            $('#todoRemindCustomPanel').removeClass('show');
        });

        function applyReminder(label) {
            currentReminderValue = label;
            $('#todoMsRemindText').text(label);
            $('#todoMsRemindBadge').addClass('show');
            $('#todoNewTaskRemindBtn').addClass('active');
            $('#todoRemindPopover').removeClass('show');
            showTodoToast('Reminder set: ' + label, false);
        }

        $('#todoMsRemindClear').on('click', function(e) {
            e.stopPropagation();
            currentReminderValue = '';
            $('#todoMsRemindBadge').removeClass('show');
            $('#todoNewTaskRemindBtn').removeClass('active');
        });

        // 4. Star button toggle
        $('#todoNewTaskStarBtn').on('click', function(e) {
            e.preventDefault();
            $(this).toggleClass('active');
            var isStar = $(this).hasClass('active');
            $('#todoNewTaskStarIcon').toggleClass('fa-star', isStar).toggleClass('fa-star-o', !isStar);
        });

        // 4b. Forward (Also Assign To) Popover & User Selection
        function updateForwardBadge() {
            var selectedNames = [];
            $('.todo-forward-checkbox:checked').not(':disabled').each(function() {
                selectedNames.push($(this).data('name'));
            });
            var cnt = selectedNames.length;
            $('#todoForwardSelectedCount').text(cnt + (cnt === 1 ? ' user selected' : ' users selected'));
            if (cnt > 0) {
                var label = cnt === 1 ? ('Also: ' + selectedNames[0]) : ('Also: +' + cnt + ' users');
                $('#todoMsForwardText').text(label);
                $('#todoMsForwardBadge').addClass('show');
                $('#todoNewTaskForwardBtn').addClass('active');
            } else {
                $('#todoMsForwardBadge').removeClass('show');
                $('#todoNewTaskForwardBtn').removeClass('active');
            }
        }

        $(document).on('change', '.todo-forward-checkbox', function() {
            updateForwardBadge();
        });

        $('#todoNewTaskForwardBtn').on('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            $('#todoRemindPopover').removeClass('show');
            $('#todoForwardPopover').toggleClass('show');
            if ($('#todoForwardPopover').hasClass('show')) {
                setTimeout(function() { $('#todoForwardSearch').focus(); }, 50);
            }
        });

        $('#todoForwardSearch').on('input', function() {
            var q = $.trim($(this).val()).toLowerCase();
            $('#todoForwardUserList .todo-forward-user-item').each(function() {
                var name = ($(this).data('name') || '').toString().toLowerCase();
                var role = ($(this).data('role') || '').toString().toLowerCase();
                $(this).toggle(name.indexOf(q) !== -1 || role.indexOf(q) !== -1);
            });
        });

        $('#todoForwardClearBtn, #todoMsForwardClear').on('click', function(e) {
            e.stopPropagation();
            $('.todo-forward-checkbox').not(':disabled').prop('checked', false);
            updateForwardBadge();
        });

        $('#todoForwardDoneBtn').on('click', function(e) {
            e.preventDefault();
            $('#todoForwardPopover').removeClass('show');
        });

        $(document).on('click', function(e) {
            if (!$(e.target).closest('#todoForwardPopover, #todoNewTaskForwardBtn').length) {
                $('#todoForwardPopover').removeClass('show');
            }
        });

        // 5. Toggle Status (Check Circle click)
        $(document).on('click', '.todo-check-circle', function(e) {
            e.stopPropagation();
            var $circle = $(this);
            var $card = $circle.closest('.todo-card');
            var taskId = $card.data('task-id');

            $circle.css('opacity', '0.4');

            $.ajax({
                url: 'task_actions.php?action=toggle_status',
                type: 'POST',
                dataType: 'json',
                data: { task_id: taskId },
                success: function(resp) {
                    $circle.css('opacity', '1');
                    if (resp && resp.success) {
                        var newStatus = resp.new_status;
                        if (newStatus === 'completed') {
                            $card.addClass('is-completed').attr('data-status', 'completed');
                            $circle.html('<i class="fa fa-check" style="font-size: 10px;"></i>').attr('title', 'Mark incomplete');
                            
                            // Close accordion if open
                            $card.removeClass('is-expanded').find('.todo-meta-row').hide();

                            // Move to completed list
                            $card.slideUp(180, function() {
                                $('#todoCompletedList').prepend($card);
                                $('#todoCompletedSection').slideDown(150);
                                $card.slideDown(180);
                                updateTaskCounts();
                            });
                            showTodoToast('Task marked as completed!', false);
                        } else {
                            $card.removeClass('is-completed').attr('data-status', 'pending');
                            $circle.empty().attr('title', 'Mark completed');

                            // Move to pending list
                            $card.slideUp(180, function() {
                                $('#todoPendingList').prepend($card);
                                $card.slideDown(180);
                                updateTaskCounts();
                            });
                            showTodoToast('Task restored to active list.', false);
                        }
                    } else {
                        showTodoToast((resp && resp.error) ? resp.error : 'Failed to update task status.', true);
                    }
                },
                error: function() {
                    $circle.css('opacity', '1');
                    showTodoToast('Error communicating with server.', true);
                }
            });
        });

        // 6. Toggle Star (Priority click)
        $(document).on('click', '.todo-star-icon', function(e) {
            e.stopPropagation();
            var $star = $(this);
            var $card = $star.closest('.todo-card');
            var taskId = $card.data('task-id');

            $.ajax({
                url: 'task_actions.php?action=toggle_star',
                type: 'POST',
                dataType: 'json',
                data: { task_id: taskId },
                success: function(resp) {
                    if (resp && resp.success) {
                        var isImportant = (parseInt(resp.is_important) === 1);
                        $star.toggleClass('active', isImportant);
                        $card.attr('data-important', isImportant ? '1' : '0');
                        
                        var $priorityPill = $card.find('.pill-priority');
                        if (isImportant) {
                            $priorityPill.show();
                        } else {
                            $priorityPill.hide();
                        }

                        // Re-filter if on "starred" view
                        var currentFilter = $('.todo-filter-btn.active').data('filter');
                        if (currentFilter === 'starred') {
                            applyFilter('starred');
                        }
                    } else {
                        showTodoToast((resp && resp.error) ? resp.error : 'Failed to update priority.', true);
                    }
                },
                error: function() {
                    showTodoToast('Error communicating with server.', true);
                }
            });
        });

        // 6b. Copy Task Message
        $(document).on('click', '.todo-copy-btn', function(e) {
            e.stopPropagation();
            e.preventDefault();
            var $card = $(this).closest('.todo-card');
            var rawTitle = $.trim($card.attr('data-raw-title') || '');
            var rawDesc = $.trim($card.attr('data-raw-desc') || '');
            var copyText = rawTitle;
            if (rawDesc) {
                copyText = copyText ? (copyText + '\n' + rawDesc) : rawDesc;
            }
            if (!copyText) {
                showTodoToast('Nothing to copy.', true);
                return;
            }
            var finishCopy = function() { showTodoToast('Task message copied!', false); };
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(copyText).then(finishCopy).catch(function() {
                    var $tmp = $('<textarea>').val(copyText).css({position:'fixed', left:'-9999px'}).appendTo('body');
                    $tmp[0].select();
                    document.execCommand('copy');
                    $tmp.remove();
                    finishCopy();
                });
            } else {
                var $tmp = $('<textarea>').val(copyText).css({position:'fixed', left:'-9999px'}).appendTo('body');
                $tmp[0].select();
                document.execCommand('copy');
                $tmp.remove();
                finishCopy();
            }
        });

        // 6c. Edit Task Message
        var $editingCard = null;
        function closeEditModal() {
            $('#todoEditTaskModalBackdrop').removeClass('open');
            $editingCard = null;
        }
        $(document).on('click', '.todo-edit-btn', function(e) {
            e.stopPropagation();
            e.preventDefault();
            var $btn = $(this);
            $editingCard = $btn.closest('.todo-card');
            var taskId = $btn.data('task-id') || $editingCard.data('task-id');
            if (!taskId) return;
            var curTitle = $editingCard.attr('data-raw-title') || '';
            var curDesc = $editingCard.attr('data-raw-desc') || '';
            $('#todoEditTaskId').val(taskId);
            $('#todoEditTitleInput').val(curTitle);
            $('#todoEditDescInput').val(curDesc);
            $('#todoEditTaskModalBackdrop').addClass('open');
            setTimeout(function() { $('#todoEditTitleInput').focus(); }, 40);
        });
        $('#todoEditModalCloseBtn, #todoEditCancelBtn').on('click', closeEditModal);
        $('#todoEditTaskModalBackdrop').on('click', function(e) {
            if (e.target === this) closeEditModal();
        });
        $('#todoEditTaskForm').on('submit', function(e) {
            e.preventDefault();
            var taskId = $('#todoEditTaskId').val();
            var newTitle = $.trim($('#todoEditTitleInput').val());
            var newDesc = $.trim($('#todoEditDescInput').val());
            var hasMedia = $editingCard && $editingCard.attr('data-has-media') === '1';
            if (!newTitle && !newDesc && !hasMedia) {
                showTodoToast('Task message cannot be empty.', true);
                return;
            }
            var $saveBtn = $('#todoEditSaveBtn').prop('disabled', true).text('Saving...');
            $.ajax({
                url: 'task_actions.php?action=edit_task',
                type: 'POST',
                dataType: 'json',
                data: {
                    action: 'edit_task',
                    task_id: taskId,
                    title: newTitle,
                    description: newDesc
                },
                success: function(resp) {
                    $saveBtn.prop('disabled', false).text('Save Changes');
                    if (resp && resp.success && resp.task) {
                        var t = resp.task;
                        if ($editingCard && $editingCard.length) {
                            var updatedTitle = $.trim(t.title || '');
                            var updatedDesc = $.trim(t.description || '');
                            $editingCard.attr('data-raw-title', updatedTitle);
                            $editingCard.attr('data-raw-desc', updatedDesc);
                            var isSelf = ($editingCard.attr('data-self') === '1');
                            var selfTag = isSelf ? '<span class="todo-self-tag" title="Self Assigned Task">Self</span>' : '';
                            var $content = $editingCard.find('.todo-content');
                            var $mediaRow = $content.find('.todo-task-media-row');
                            var $wrap = $content.find('.todo-task-title-wrap');
                            if (updatedTitle || updatedDesc) {
                                if ($wrap.length === 0) {
                                    $wrap = $('<div class="todo-task-title-wrap"><p class="todo-task-title is-clamped"></p><button type="button" class="todo-read-more-btn" style="display:none;">Read more</button></div>');
                                    $content.prepend($wrap);
                                }
                                $wrap.find('.todo-task-title').html($('<div>').text(updatedTitle).html() + selfTag);
                                $wrap.find('.todo-task-desc').remove();
                                if (updatedDesc) {
                                    $wrap.find('.todo-task-title').after('<p class="todo-task-desc">' + $('<div>').text(updatedDesc).html() + '</p>');
                                }
                                $mediaRow.removeClass('is-first');
                                $mediaRow.find('.todo-self-tag').remove();
                                $editingCard.find('.todo-copy-btn').show();
                                refreshReadMoreButtons($editingCard);
                            } else {
                                $wrap.remove();
                                $mediaRow.addClass('is-first');
                                if (isSelf && $mediaRow.find('.todo-self-tag').length === 0) {
                                    $mediaRow.append(selfTag);
                                }
                                $editingCard.find('.todo-copy-btn').hide();
                            }
                            var eName = $('<div>').text(t.edited_by_name || 'Management').html();
                            var eDt = t.edited_at_formatted ? $('<div>').text(t.edited_at_formatted).html() : '';
                            var editedHtml = '<div class="todo-edited-info"><i class="fa fa-pencil"></i> <strong>Edited</strong> &bull; Edited by <strong>' + eName + '</strong>' + (eDt ? ' &bull; ' + eDt : '') + '</div>';
                            $content.find('.todo-edited-info').remove();
                            if ($mediaRow.length) {
                                $mediaRow.after(editedHtml);
                            } else {
                                $content.find('.todo-meta-row').before(editedHtml);
                            }
                        }
                        closeEditModal();
                        showTodoToast('Task updated successfully.', false);
                    } else {
                        showTodoToast((resp && resp.error) ? resp.error : 'Failed to update task.', true);
                    }
                },
                error: function() {
                    $saveBtn.prop('disabled', false).text('Save Changes');
                    showTodoToast('Error communicating with server.', true);
                }
            });
        });

        // 6d. Delete Task (Top Mgmt, Admin, Finance only)
        $(document).on('click', '.todo-delete-btn', function(e) {
            e.stopPropagation();
            e.preventDefault();

            var $btn = $(this);
            var $card = $btn.closest('.todo-card');
            var taskId = $card.data('task-id');
            var taskTitle = $.trim($card.find('.todo-task-title').text());
            var displayTitle = taskTitle.length > 50 ? (taskTitle.substring(0, 47) + '...') : taskTitle;

            if (!confirm('Are you sure you want to delete this task?\n"' + displayTitle + '"')) {
                return;
            }

            $btn.css('opacity', '0.4').css('pointer-events', 'none');

            $.ajax({
                url: 'task_actions.php?action=delete_task',
                type: 'POST',
                dataType: 'json',
                data: { task_id: taskId },
                success: function(resp) {
                    if (resp && resp.success) {
                        $card.slideUp(180, function() {
                            $card.remove();
                            updateTaskCounts();
                        });
                        showTodoToast('Task deleted successfully.', false);
                    } else {
                        $btn.css('opacity', '1').css('pointer-events', 'auto');
                        showTodoToast((resp && resp.error) ? resp.error : 'Failed to delete task.', true);
                    }
                },
                error: function() {
                    $btn.css('opacity', '1').css('pointer-events', 'auto');
                    showTodoToast('Error communicating with server.', true);
                }
            });
        });

        // 7. Single Accordion Behavior (Click on card)
        $(document).on('click', '.todo-card', function(e) {
            if (window.getSelection && $.trim(window.getSelection().toString()).length > 0) {
                return;
            }
            if ($(e.target).closest('.todo-check-circle, .todo-seen-btn, .todo-vp-more-btn, .todo-voice-play-info, .todo-star-icon, .todo-copy-btn, .todo-edit-btn, .todo-delete-btn, .todo-read-more-btn, .todo-voice-player, .todo-att-chip, a, button, input, label').length > 0) {
                return;
            }

            var $card = $(this);
            var isAlreadyOpen = $card.hasClass('is-expanded');

            // Automatically close all other open task cards (Single Accordion Behavior)
            $('.todo-card.is-expanded').not($card).each(function() {
                $(this).removeClass('is-expanded');
                $(this).find('.todo-meta-row').stop(true, true).slideUp(160);
            });

            // Toggle clicked card
            if (isAlreadyOpen) {
                $card.removeClass('is-expanded');
                $card.find('.todo-meta-row').stop(true, true).slideUp(160);
            } else {
                $card.addClass('is-expanded');
                $card.find('.todo-meta-row').stop(true, true).slideDown(160);
            }
        });

        // 8. Filter pills click
        $(document).on('click', '.todo-filter-btn', function(e) {
            e.preventDefault();
            $('.todo-filter-btn').removeClass('active');
            $(this).addClass('active');
            var filter = $(this).data('filter');
            applyFilter(filter);
            setTimeout(function() { scanVisibleTasksForSeen(); }, 60);
        });

        // 9. Completed section fold / unfold
        $(document).on('click', '#todoCompletedToggleHeader', function(e) {
            var $list = $('#todoCompletedList');
            var $icon = $(this).find('.todo-completed-toggle-icon');
            $list.slideToggle(180, function() {
                if ($list.is(':visible')) {
                    $icon.removeClass('fa-chevron-right').addClass('fa-chevron-down');
                    scanVisibleTasksForSeen();
                } else {
                    $icon.removeClass('fa-chevron-down').addClass('fa-chevron-right');
                }
            });
        });

        // 10. Task Seen & Voice Play Activity Modal (Eye Button)
        function renderActivityUserRows(items, emptyText, assUid, assName, timeField, countLabel) {
            var list = Array.isArray(items) ? items.slice() : [];
            var ordered = [];
            var others = [];
            var assMatched = false;
            for (var i = 0; i < list.length; i++) {
                if (assUid > 0 && parseInt(list[i].user_id || 0, 10) === assUid) {
                    ordered.push(list[i]);
                    assMatched = true;
                } else {
                    others.push(list[i]);
                }
            }
            ordered = ordered.concat(others);
            var html = '';
            if (assUid > 0 && !assMatched) {
                var safeAssName = $('<div>').text(assName || ('User #' + assUid)).html();
                html += '<div class="todo-activity-empty" style="border-style:solid; border-color:#fde68a; background:#fffbeb; color:#92400e;">' +
                    '<i class="fa fa-clock-o"></i> Not yet ' + countLabel + ' by assigned user <strong>' + safeAssName + '</strong>.' +
                '</div>';
            }
            if (ordered.length === 0) {
                html += '<div class="todo-activity-empty">' + emptyText + '</div>';
                return html;
            }
            html += '<div class="todo-activity-list">';
            for (var j = 0; j < ordered.length; j++) {
                var row = ordered[j];
                var isAss = (assUid > 0 && parseInt(row.user_id || 0, 10) === assUid);
                var uName = $('<div>').text(row.user_name || 'User').html();
                var uRole = $('<div>').text(row.user_role || '').html();
                var src = (row.source === 'app') ? 'App' : 'Web';
                var dtStr = $('<div>').text(row[timeField] || row.seen_at_formatted || row.played_at_formatted || '').html();
                var cnt = parseInt(row.seen_count || row.play_count || 1, 10);
                html += '<div class="todo-activity-row' + (isAss ? ' is-assignee' : '') + '">' +
                    '<div class="todo-activity-user">' +
                        '<div class="todo-activity-user-top">' +
                            '<span>' + uName + '</span>' +
                            (isAss ? '<span class="todo-activity-badge is-assignee">Assigned To</span>' : '') +
                            (uRole ? '<span class="todo-activity-badge">' + uRole + '</span>' : '') +
                            '<span class="todo-activity-badge' + (src === 'App' ? ' is-app' : '') + '">' + src + '</span>' +
                        '</div>' +
                    '</div>' +
                    '<div class="todo-activity-time">' +
                        '<div>' + dtStr + '</div>' +
                        (cnt > 1 ? '<div style="font-size:10px; opacity:0.75;">' + cnt + ' times</div>' : '') +
                    '</div>' +
                '</div>';
            }
            html += '</div>';
            return html;
        }

        function renderActivityModalContent(activity) {
            var assUid = parseInt(activity.assigned_to_user_id || 0, 10);
            var assName = activity.assigned_to_name || '';
            var seenList = Array.isArray(activity.seen_by) ? activity.seen_by : [];
            var voicePlays = Array.isArray(activity.voice_plays) ? activity.voice_plays : [];
            var html = '<div class="todo-activity-section">' +
                '<div class="todo-activity-sec-title">' +
                    '<span><i class="fa fa-eye"></i> Task Seen By</span>' +
                    '<span>' + seenList.length + ' user(s)</span>' +
                '</div>' +
                renderActivityUserRows(seenList, 'No users have seen this task yet.', assUid, assName, 'seen_at_formatted', 'seen') +
            '</div>';

            if (activity.has_voice_note) {
                html += '<div class="todo-activity-section">' +
                    '<div class="todo-activity-sec-title">' +
                        '<span><i class="fa fa-headphones"></i> Voice Note Played By</span>' +
                        '<span>' + voicePlays.length + ' user(s)</span>' +
                    '</div>' +
                    renderActivityUserRows(voicePlays, 'Voice note has not been played yet.', assUid, assName, 'played_at_formatted', 'played') +
                '</div>';
            }
            $('#todoActivityModalBody').html(html);
        }

        function openTaskActivityModal($card) {
            var taskId = parseInt($card.attr('data-task-id') || 0, 10);
            if (!taskId) return;
            var assUid = parseInt($card.attr('data-assigned-to-uid') || 0, 10);
            var assName = $card.attr('data-assigned-to-name') || '';
            var cachedSeen = [];
            var cachedMedia = {};
            try { cachedSeen = JSON.parse($card.attr('data-seen') || '[]'); } catch (e) {}
            try { cachedMedia = JSON.parse($card.attr('data-media') || '{}'); } catch (e) {}

            renderActivityModalContent({
                task_id: taskId,
                assigned_to_user_id: assUid,
                assigned_to_name: assName,
                seen_by: cachedSeen,
                has_voice_note: !!(cachedMedia && cachedMedia.voice_note),
                voice_plays: (cachedMedia && cachedMedia.voice_note && Array.isArray(cachedMedia.voice_note.voice_plays)) ? cachedMedia.voice_note.voice_plays : []
            });
            $('#todoActivityModalBackdrop').addClass('open');

            $.ajax({
                url: 'task_actions.php',
                type: 'GET',
                dataType: 'json',
                data: { action: 'get_task_activity', task_id: taskId },
                success: function(resp) {
                    if (resp && resp.success && resp.activity) {
                        var act = resp.activity;
                        updateCardSeenBtnDom($card, act.seen_by || []);
                        if (act.has_voice_note) {
                            updateCardVoicePlaysDom($card, act.voice_plays || []);
                        }
                        renderActivityModalContent(act);
                    }
                }
            });
        }

        $(document).on('click', '.todo-seen-btn, .todo-vp-more-btn', function(e) {
            e.preventDefault();
            e.stopPropagation();
            var $card = $(this).closest('.todo-card');
            openTaskActivityModal($card);
        });
        $('#todoActivityModalCloseBtn, #todoActivityCloseFooterBtn').on('click', function() {
            $('#todoActivityModalBackdrop').removeClass('open');
        });
        $('#todoActivityModalBackdrop').on('click', function(e) {
            if (e.target === this) $('#todoActivityModalBackdrop').removeClass('open');
        });

        // 11. Automatic Seen Reporting for Visible Tasks (IntersectionObserver)
        var reportedSeenIds = {};
        var pendingSeenQueue = [];
        var seenFlushTimer = null;

        function flushSeenQueue() {
            seenFlushTimer = null;
            if (pendingSeenQueue.length === 0) return;
            var batch = pendingSeenQueue.splice(0, pendingSeenQueue.length);
            $.ajax({
                url: 'task_actions.php',
                type: 'POST',
                dataType: 'json',
                data: { action: 'mark_tasks_seen', task_ids: batch },
                success: function(resp) {
                    if (resp && resp.success && resp.seen_map) {
                        $.each(resp.seen_map, function(tid, list) {
                            var $c = $('.todo-card[data-task-id="' + tid + '"]');
                            if ($c.length) updateCardSeenBtnDom($c, list);
                        });
                    }
                }
            });
        }

        function queueTaskSeen(taskId) {
            var id = parseInt(taskId || 0, 10);
            if (!id || reportedSeenIds[id]) return;
            reportedSeenIds[id] = true;
            pendingSeenQueue.push(id);
            if (!seenFlushTimer) {
                seenFlushTimer = setTimeout(flushSeenQueue, 250);
            }
        }

        function scanVisibleTasksForSeen() {
            $('.todo-card:visible').each(function() {
                var tid = parseInt($(this).attr('data-task-id') || 0, 10);
                if (tid) queueTaskSeen(tid);
            });
        }

        var todoSeenObserver = null;
        if (typeof IntersectionObserver !== 'undefined') {
            todoSeenObserver = new IntersectionObserver(function(entries) {
                for (var i = 0; i < entries.length; i++) {
                    if (entries[i].isIntersecting) {
                        var el = entries[i].target;
                        if ($(el).is(':visible')) {
                            queueTaskSeen($(el).attr('data-task-id'));
                            todoSeenObserver.unobserve(el);
                        }
                    }
                }
            }, { threshold: 0.1 });
        }

        function observeTodoCards($root) {
            var $cards = ($root && $root.length) ? ($root.hasClass('todo-card') ? $root : $root.find('.todo-card')) : $('.todo-card');
            if (todoSeenObserver) {
                $cards.each(function() { todoSeenObserver.observe(this); });
            } else {
                scanVisibleTasksForSeen();
            }
        }

        observeTodoCards();
        setTimeout(scanVisibleTasksForSeen, 300);
    });
})();
</script>
