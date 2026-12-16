<?php
require_once __DIR__ . '/include/session_helper.php';
aitf_start_session();
date_default_timezone_set('Asia/Kolkata');

require_once __DIR__ . '/dbConnect.php';
require_once __DIR__ . '/utility.php';
require_once __DIR__ . '/include/hrms.php';
require_once __DIR__ . '/include/attendance_deviation_lib.php';
require_once __DIR__ . '/api/v1/helpers/incomplete_attendance.php';

header('Content-Type: application/json; charset=utf-8');

if (empty($_SESSION['id']) || empty($_SESSION['username'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

$actorId = (int)$_SESSION['id'];
$actorRole = (string)($_SESSION['role'] ?? '');
$actorName = trim((string)($_SESSION['username'] ?? 'Management'));
$systemCode = 'VARKLY';
$GLOBALS['aitf_identity_db'] = $db;

$action = trim((string)($_REQUEST['action'] ?? ''));

$isFinanceRole = strtolower(trim($actorRole)) === 'finance';
$isTopMgmtOrMainAdmin = hrms_is_main_admin($actorRole)
    || (class_exists('Utitlity') && (Utitlity::checkForMainAdmin() || Utitlity::checkForDirector()));
$isManagementUser = $isTopMgmtOrMainAdmin
    || $isFinanceRole
    || in_array(strtolower(trim($actorRole)), ['admin', 'bdm'], true);

if ($action === 'resolve_incomplete') {
    $targetUid = (int)($_POST['target_user_id'] ?? $_POST['user_id'] ?? 0);
    $dateStr = trim((string)($_POST['attendance_date'] ?? ''));
    $newStatus = trim((string)($_POST['status'] ?? $_POST['override_status'] ?? ''));

    try {
        $record = resolveIncompleteAttendanceDay(
            $db,
            $targetUid,
            $dateStr,
            $newStatus,
            [
                'user_id' => $actorId,
                'user_name' => $actorName,
                'role' => $actorRole,
            ],
            $systemCode
        );
        echo json_encode(['success' => true, 'record' => $record]);
    } catch (IncompleteResolutionException $e) {
        http_response_code($e->getStatusCode());
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    } catch (Throwable $e) {
        error_log('resolve_incomplete failed: ' . $e->getMessage());
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => 'Unable to update attendance day.']);
    }
    exit;
}

if ($action === 'fetch_month') {
    $targetUid = (int)($_GET['user_id'] ?? $actorId);
    if ($targetUid <= 0) {
        $targetUid = $actorId;
    }

    $canView = ($targetUid === $actorId) || $isTopMgmtOrMainAdmin || hrms_can_view_dashboard($db, $actorId, $actorRole, $targetUid);
    if (!$canView && $isManagementUser) {
        $tStmt = $db->prepare('SELECT role FROM `user` WHERE user_id = ? LIMIT 1');
        $tStmt->execute([$targetUid]);
        $targetRole = (string)($tStmt->fetchColumn() ?: '');
        $canView = !hrms_is_main_admin($targetRole);
    }
    if (!$canView) {
        http_response_code(403);
        echo json_encode(['success' => false, 'error' => 'Forbidden']);
        exit;
    }

    $year = (int)($_GET['year'] ?? date('Y'));
    $month = (int)($_GET['month'] ?? date('n'));
    if ($year < 2000 || $year > 2100 || $month < 1 || $month > 12) {
        http_response_code(422);
        echo json_encode(['success' => false, 'error' => 'Invalid year or month.']);
        exit;
    }

    $todayDate = date('Y-m-d');
    $weekoffDay = hrms_weekoff_day($db);
    $monthHolidays = hrms_month_holidays($db, $year, $month);
    $allHolidays = hrms_list_holidays($db);

    $tStmt = $db->prepare('SELECT user_name FROM `user` WHERE user_id = ? LIMIT 1');
    $tStmt->execute([$targetUid]);
    $targetUserName = trim((string)($tStmt->fetchColumn() ?: ''));

    $startDate = sprintf('%04d-%02d-01', $year, $month);
    $endDate = sprintf('%04d-%02d-%02d', $year, $month, (int)date('t', strtotime($startDate)));

    $attStmt = $db->prepare("
        SELECT * FROM aitf_attendance
        WHERE user_id = ? AND attendance_date BETWEEN ? AND ?
        ORDER BY attendance_date ASC, id ASC
    ");
    $attStmt->execute([$targetUid, $startDate, $endDate]);
    $rows = $attStmt->fetchAll(PDO::FETCH_ASSOC);

    $records = [];
    foreach ($rows as $row) {
        $d = (string)$row['attendance_date'];
        $records[$d] = formatAttendanceCalendarRecord($row, $todayDate, $targetUserName);
    }

    foreach ($monthHolidays as $hDate => $hName) {
        if (!isset($records[$hDate])) {
            $records[$hDate] = [
                'status' => 'holiday',
                'label' => 'Holiday',
                'inTime' => '--:--',
                'outTime' => '--:--',
                'workingHours' => 0,
                'note' => 'Paid Holiday: ' . $hName,
                'holidayName' => $hName,
                'inAddress' => '',
                'outAddress' => '',
                'inLat' => null,
                'inLng' => null,
                'outLat' => null,
                'outLng' => null,
                'selfieUrl' => '',
                'punchInSelfieUrl' => '',
                'punchOutSelfieUrl' => '',
                'isIncomplete' => false,
                'incompleteNote' => '',
                'withManagementApproval' => false,
                'resolutionMessage' => '',
                'resolvedByName' => '',
                'resolvedAt' => '',
            ];
        } else {
            $records[$hDate]['holidayName'] = $hName;
        }
    }

    $deviations = aitf_get_user_deviations_map($db, $targetUid);

    echo json_encode([
        'success' => true,
        'year' => $year,
        'month' => $month,
        'weekoff_day' => $weekoffDay,
        'month_holidays' => $monthHolidays,
        'holidays' => $allHolidays,
        'can_resolve_incomplete' => canResolveIncompleteAttendance($actorRole),
        'records' => $records,
        'deviations' => $deviations,
    ]);
    exit;
}

http_response_code(400);
echo json_encode(['success' => false, 'error' => 'Invalid action.']);
