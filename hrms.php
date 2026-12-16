<?php
require_once __DIR__ . '/include/session_helper.php';
aitf_start_session();
date_default_timezone_set('Asia/Kolkata');

if (empty($_SESSION['id']) || empty($_SESSION['username'])) {
    header('Location: index.php?errorCode=101');
    exit;
}

require_once __DIR__ . '/dbConnect.php';
require_once __DIR__ . '/include/hrms.php';
require_once __DIR__ . '/include/payroll.php';

$pageIdentifier = 'HRMS';
$actorRole = (string)($_SESSION['role'] ?? '');
$canManageHrms = hrms_is_main_admin($actorRole);
$canViewSalaryTab = payroll_is_authorized_role($actorRole);
$isFinanceRole = strtolower(trim($actorRole)) === 'finance';

$days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
$hrmsError = '';
$hrmsUsers = [];
$grants = [];
$weekoffDay = 0;
$hrmsHolidays = [];
$initialSalarySheet = null;

$initYear = (int)date('Y');
$initMonth = (int)date('n');

try {
    $weekoffDay = hrms_weekoff_day($db);
    $hrmsHolidays = hrms_list_holidays($db);
    $activeUsers = hrms_active_users($db);
    if ($canManageHrms) {
        $hrmsUsers = $activeUsers;
        foreach ($db->query('SELECT viewer_user_id, target_user_id FROM hrms_dashboard_access')->fetchAll(PDO::FETCH_ASSOC) as $grant) {
            $grants[(int)$grant['viewer_user_id']][] = (int)$grant['target_user_id'];
        }
    } else {
        $allowedIds = hrms_dashboard_targets($db, $_SESSION['id']);
        foreach ($activeUsers as $member) {
            $uid = (int)$member['user_id'];
            $isAllowedByRole = $isFinanceRole && !hrms_is_main_admin($member['role'] ?? '');
            if ($uid === (int)$_SESSION['id'] || $isAllowedByRole || in_array($uid, $allowedIds, true)) {
                $hrmsUsers[] = $member;
            }
        }
    }
    if ($canViewSalaryTab) {
        $initialSalarySheet = payroll_calculate_all_employees($db, $initYear, $initMonth);
    }
} catch (Exception $e) {
    error_log('HRMS page failed: ' . $e->getMessage());
    $hrmsError = 'HRMS settings are temporarily unavailable. Please reload to try again.';
}

if (empty($_SESSION['hrms_csrf'])) $_SESSION['hrms_csrf'] = bin2hex(random_bytes(32));
function hrms_escape($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }

$requestedTab = strtolower(trim((string)($_GET['tab'] ?? '')));
$validTabs = $canViewSalaryTab ? ['salary', 'holiday', 'permission'] : ['holiday', 'permission'];
$activeTab = in_array($requestedTab, $validTabs, true) ? $requestedTab : $validTabs[0];
?>
<div id="wrapper" class="active">
    <?php include_once __DIR__ . '/header.php'; ?>
    <link rel="stylesheet" href="css/hrms.css?v=<?php echo filemtime(__DIR__ . '/css/hrms.css'); ?>">
    <main id="page-content-wrapper" class="hrms-page">
        <div class="hrms-content">
            <div class="hrms-heading">
                <div>
                    <span class="hrms-eyebrow">HUMAN RESOURCES &amp; PAYROLL LEDGER</span>
                    <h1>HRMS &amp; Salary</h1>
                    <p>Manage monthly payroll, paid holidays, weekly offs, and dashboard permissions in one workspace.</p>
                </div>
                <span class="hrms-role"><i class="fa fa-shield" aria-hidden="true"></i> <?php echo $canManageHrms ? 'Main Admin controls' : ($canViewSalaryTab ? 'Finance Payroll access' : 'Your workspace settings'); ?></span>
            </div>

            <?php if ($hrmsError): ?>
                <div class="alert alert-danger" role="alert"><?php echo hrms_escape($hrmsError); ?></div>
            <?php else: ?>
                <div class="hrms-tabs-bar" role="tablist" aria-label="HRMS Sections">
                    <?php if ($canViewSalaryTab): ?>
                    <button type="button" class="hrms-tab-btn <?php echo $activeTab === 'salary' ? 'is-active' : ''; ?>" data-tab="salary" role="tab" aria-selected="<?php echo $activeTab === 'salary' ? 'true' : 'false'; ?>">
                        <i class="fa fa-inr" aria-hidden="true"></i>
                        <span>Salary</span>
                        <span class="hrms-tab-badge"><?php echo (int)($initialSalarySheet['totals']['employee_count'] ?? 0); ?></span>
                    </button>
                    <?php endif; ?>
                    <button type="button" class="hrms-tab-btn <?php echo $activeTab === 'holiday' ? 'is-active' : ''; ?>" data-tab="holiday" role="tab" aria-selected="<?php echo $activeTab === 'holiday' ? 'true' : 'false'; ?>">
                        <i class="fa fa-calendar" aria-hidden="true"></i>
                        <span>Holiday</span>
                        <span class="hrms-tab-badge" id="hrmsHolidayTabCount"><?php echo count($hrmsHolidays); ?></span>
                    </button>
                    <button type="button" class="hrms-tab-btn <?php echo $activeTab === 'permission' ? 'is-active' : ''; ?>" data-tab="permission" role="tab" aria-selected="<?php echo $activeTab === 'permission' ? 'true' : 'false'; ?>">
                        <i class="fa fa-lock" aria-hidden="true"></i>
                        <span>Dashboard Permission</span>
                    </button>
                </div>

                <?php if ($canViewSalaryTab): ?>
                <div id="hrmsPaneSalary" class="hrms-tab-pane <?php echo $activeTab === 'salary' ? 'is-active' : ''; ?>" role="tabpanel">
                    <section class="hrms-card" aria-labelledby="hrms-salary-title">
                        <div class="hrms-section-heading" style="margin-bottom: 18px;">
                            <span class="hrms-icon" style="background: #ecfdf5; color: #047857;"><i class="fa fa-book" aria-hidden="true"></i></span>
                            <div>
                                <h2 id="hrms-salary-title">Monthly Payroll Register &mdash; <span id="hrmsSalaryMonthHeading"><?php echo hrms_escape($initialSalarySheet['month_label'] ?? date('F Y')); ?></span></h2>
                                <p>Calculated on a 26-day basis using Basic Salary, Paid Working Days, Paid Holidays, Weekoff, Late Mark Grace (3 Grace Free, Day 4+ = 0.25 Day Basic), and Monthly Incentives/Allowances.</p>
                            </div>
                            <span class="hrms-tag">26-Day Ledger</span>
                        </div>

                        <div class="hrms-ledger-toolbar">
                            <div class="hrms-month-picker">
                                <button type="button" class="btn btn-xs btn-default" id="btnHrmsPrevMonth" title="Previous Month"><i class="fa fa-chevron-left"></i></button>
                                <strong id="hrmsSalaryMonthLabel" style="font-size: 13px; min-width: 115px; text-align: center; color: #0f172a;"><?php echo hrms_escape($initialSalarySheet['month_label'] ?? date('F Y')); ?></strong>
                                <button type="button" class="btn btn-xs btn-default" id="btnHrmsNextMonth" title="Next Month"><i class="fa fa-chevron-right"></i></button>
                            </div>
                            <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                                <div class="hrms-search" style="min-width: 220px;">
                                    <i class="fa fa-search"></i>
                                    <input type="search" id="hrmsSalarySearch" placeholder="Search employee name, code or role...">
                                </div>
                                <button type="button" class="btn btn-sm btn-success" id="btnHrmsExportCsv" style="font-weight: 600; border-radius: 8px; padding: 8px 14px;">
                                    <i class="fa fa-file-excel-o"></i> Export CSV
                                </button>
                            </div>
                        </div>

                        <div class="hrms-kpi-strip" id="hrmsSalaryKpiStrip"></div>

                        <div class="hrms-table-wrap">
                            <table class="hrms-ledger-table" id="hrmsAllSalaryTable">
                                <thead>
                                    <tr>
                                        <th class="hrms-ctr" style="width: 44px;">#</th>
                                        <th>Employee</th>
                                        <th class="hrms-num">Monthly Basic</th>
                                        <th class="hrms-ctr" id="hrmsColWorkingDay">Total Working Day</th>
                                        <th class="hrms-ctr">Leaves / Absent</th>
                                        <th class="hrms-ctr">Half Days</th>
                                        <th class="hrms-ctr">Late Marks</th>
                                        <th class="hrms-num">Incentives</th>
                                        <th class="hrms-num">Allowances</th>
                                        <th class="hrms-num">Net Salary</th>
                                        <th class="hrms-ctr" style="width: 100px;">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="hrmsAllSalaryBody"></tbody>
                                <tfoot id="hrmsAllSalaryFoot"></tfoot>
                            </table>
                        </div>
                        <p id="hrmsSalaryCountHint" style="margin-top: 10px; font-size: 12px; color: #64748b;"></p>
                    </section>
                </div>
                <?php endif; ?>

                <div id="hrmsPaneHoliday" class="hrms-tab-pane <?php echo $activeTab === 'holiday' ? 'is-active' : ''; ?>" role="tabpanel">
                    <section class="hrms-card" aria-labelledby="hrms-weekoff-title">
                        <div class="hrms-section-heading">
                            <span class="hrms-icon"><i class="fa fa-calendar-check-o" aria-hidden="true"></i></span>
                            <div>
                                <h2 id="hrms-weekoff-title">Organization Weekoff</h2>
                                <p>The selected weekday applies to every team attendance calendar and paid payroll days.</p>
                            </div>
                            <span class="hrms-tag">Current: <span id="hrmsWeekoffLabel"><?php echo hrms_escape($days[$weekoffDay]); ?></span></span>
                        </div>
                        <form id="hrmsWeekoffForm">
                            <fieldset class="hrms-days" <?php echo $canManageHrms ? '' : 'disabled'; ?>>
                                <legend class="sr-only">Organization Weekoff Day</legend>
                                <?php foreach ($days as $index => $day): ?>
                                    <label class="hrms-day">
                                        <input type="radio" name="weekoff_day" value="<?php echo $index; ?>" <?php echo $weekoffDay === $index ? 'checked' : ''; ?>>
                                        <span><i class="fa fa-coffee" aria-hidden="true"></i><?php echo hrms_escape(substr($day, 0, 3)); ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </fieldset>
                            <div class="hrms-form-footer">
                                <p><i class="fa fa-info-circle" aria-hidden="true"></i>Only the selected day is marked as Weekoff across calendars and paid salary calculations.</p>
                                <?php if ($canManageHrms): ?>
                                    <button type="submit" class="hrms-button" id="hrmsSaveWeekoff" disabled>Save Weekoff</button>
                                <?php endif; ?>
                            </div>
                        </form>
                        <div class="hrms-feedback" id="weekoffFeedback" role="status" aria-live="polite" hidden></div>
                    </section>

                    <section class="hrms-card" aria-labelledby="hrms-holiday-title">
                        <div class="hrms-section-heading">
                            <span class="hrms-icon" style="background: #fef3c7; color: #b45309;"><i class="fa fa-star" aria-hidden="true"></i></span>
                            <div>
                                <h2 id="hrms-holiday-title">Official Paid Holidays</h2>
                                <p>Add company/festival holidays here. They automatically display on employee Attendance Calendars and count as Paid Working Days in Salary Calculation.</p>
                            </div>
                            <span class="hrms-tag">Payroll Integrated</span>
                        </div>

                        <?php if ($canManageHrms): ?>
                        <form id="hrmsHolidayForm" class="hrms-holiday-form">
                            <div>
                                <label for="hrmsHolidayDate">Holiday Date</label>
                                <input type="date" id="hrmsHolidayDate" class="form-control" required>
                            </div>
                            <div>
                                <label for="hrmsHolidayName">Holiday Name / Occasion</label>
                                <input type="text" id="hrmsHolidayName" class="form-control" placeholder="e.g., Republic Day, Diwali, Independence Day" maxlength="150" required>
                            </div>
                            <button type="submit" class="hrms-button" id="btnAddHoliday"><i class="fa fa-plus"></i> Add Paid Holiday</button>
                        </form>
                        <?php endif; ?>

                        <div class="hrms-table-wrap">
                            <table class="hrms-ledger-table">
                                <thead>
                                    <tr>
                                        <th class="hrms-ctr" style="width: 50px;">#</th>
                                        <th style="width: 150px;">Date</th>
                                        <th style="width: 130px;">Weekday</th>
                                        <th>Holiday Name</th>
                                        <th class="hrms-ctr" style="width: 140px;">Payroll Status</th>
                                        <?php if ($canManageHrms): ?>
                                        <th class="hrms-ctr" style="width: 90px;">Action</th>
                                        <?php endif; ?>
                                    </tr>
                                </thead>
                                <tbody id="hrmsHolidaysBody"></tbody>
                            </table>
                        </div>
                        <div class="hrms-feedback" id="holidayFeedback" role="status" aria-live="polite" hidden></div>
                    </section>
                </div>

                <div id="hrmsPanePermission" class="hrms-tab-pane <?php echo $activeTab === 'permission' ? 'is-active' : ''; ?>" role="tabpanel">
                    <section class="hrms-card" aria-labelledby="hrms-access-title">
                        <div class="hrms-section-heading">
                            <span class="hrms-icon"><i class="fa fa-users" aria-hidden="true"></i></span>
                            <div>
                                <h2 id="hrms-access-title">Dashboard Access</h2>
                                <p>Control whose My Dashboard and Attendance each team member can open.</p>
                            </div>
                            <span class="hrms-tag">Access policy</span>
                        </div>
                        <div class="hrms-policy">
                            <i class="fa fa-lock" aria-hidden="true"></i>
                            <div>
                                <strong>Main Admin access applies by default</strong>
                                <p>Every other team member only sees their own dashboard plus accounts selected below.</p>
                            </div>
                            <span class="hrms-tag">Default: Own Dashboard</span>
                        </div>
                        <?php if ($canManageHrms): ?>
                            <form id="hrmsAccessForm">
                                <div class="hrms-access-layout">
                                    <div class="hrms-viewer-panel">
                                        <h3>Choose Team Member</h3>
                                        <p>Pick a person, then select which dashboards appear in their switcher.</p>
                                        <label for="hrmsViewer">Team member</label>
                                        <select id="hrmsViewer" class="form-control">
                                            <?php foreach ($hrmsUsers as $member): ?>
                                                <option value="<?php echo (int)$member['user_id']; ?>" data-admin="<?php echo hrms_is_main_admin($member['role']) ? '1' : '0'; ?>">
                                                    <?php echo hrms_escape($member['user_name'] . ' (' . $member['role'] . ')'); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <p class="hrms-viewer-note" id="hrmsViewerNote"></p>
                                    </div>
                                    <div class="hrms-targets-panel">
                                        <div class="hrms-list-heading">
                                            <h3>Allowed dashboards</h3>
                                            <span class="hrms-tag" id="hrmsSelectedCount">0 selected</span>
                                        </div>
                                        <div class="hrms-search">
                                            <i class="fa fa-search" aria-hidden="true"></i>
                                            <input type="search" id="hrmsUserSearch" placeholder="Search team members..." aria-label="Search team members">
                                        </div>
                                        <div class="hrms-list-actions">
                                            <button type="button" id="hrmsSelectAll">Select all</button><span>&bull;</span><button type="button" id="hrmsClearAll">Clear all</button>
                                            <span id="hrmsVisibleCount"></span>
                                        </div>
                                        <div class="hrms-user-list" id="hrmsUserList">
                                            <?php foreach ($hrmsUsers as $member): ?>
                                                <label class="hrms-user-row" data-user-id="<?php echo (int)$member['user_id']; ?>" data-search="<?php echo hrms_escape(strtolower($member['user_name'] . ' ' . $member['role'])); ?>">
                                                    <input type="checkbox" name="target_ids[]" value="<?php echo (int)$member['user_id']; ?>">
                                                    <span class="hrms-avatar"><i class="fa fa-user" aria-hidden="true"></i></span>
                                                    <span class="hrms-user-text">
                                                        <strong><?php echo hrms_escape($member['user_name']); ?></strong>
                                                        <small><?php echo hrms_escape($member['role']); ?></small>
                                                    </span>
                                                    <span class="hrms-user-state" hidden></span>
                                                </label>
                                            <?php endforeach; ?>
                                            <div class="hrms-empty" id="hrmsNoResults" hidden>No matching team members.</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="hrms-form-footer">
                                    <p><i class="fa fa-check-circle" aria-hidden="true"></i>Changes take effect the next time the selected team member loads My Dashboard or the mobile app.</p>
                                    <button type="submit" class="hrms-button" id="hrmsSaveAccess">Save Dashboard Access</button>
                                </div>
                            </form>
                            <div class="hrms-feedback" id="accessFeedback" role="status" aria-live="polite" hidden></div>
                        <?php else: ?>
                            <div class="hrms-own-access"><h3>Your allowed dashboards</h3><p>Contact Main Admin to update dashboard permissions.</p>
                                <div class="hrms-chips">
                                    <?php foreach ($hrmsUsers as $member): ?>
                                        <span class="hrms-chip"><?php echo hrms_escape($member['user_name'] . ' (' . $member['role'] . ')'); ?><?php echo (int)$member['user_id'] === (int)$_SESSION['id'] ? ' &bull; Self' : ''; ?></span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </section>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>

<?php if ($canViewSalaryTab): ?>
<div class="modal fade" id="hrmsPayrollDetailModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document" style="width: 92%; max-width: 960px;">
        <div class="modal-content" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header" style="background: linear-gradient(135deg, #0d4d8b 0%, #2563eb 100%); color: #fff;">
                <button type="button" class="close" data-dismiss="modal" style="color: #fff; opacity: .9;">&times;</button>
                <h4 class="modal-title" id="hrmsPayrollDetailTitle" style="font-weight: 700;">Employee Salary Breakdown</h4>
            </div>
            <div class="modal-body" id="hrmsPayrollDetailBody" style="max-height: 75vh; overflow-y: auto; padding: 18px;"></div>
            <div class="modal-footer" style="background: #f8fafc;">
                <a href="#" id="hrmsPayrollDetailProfileLink" class="btn btn-primary btn-sm" style="font-weight: 600;"><i class="fa fa-user"></i> Open Employee Profile &amp; Salary Settings</a>
                <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
window.QMS_HRMS = <?php echo json_encode([
    'csrf' => $_SESSION['hrms_csrf'] ?? '',
    'canManageHrms' => $canManageHrms,
    'canViewSalary' => $canViewSalaryTab,
    'weekoff' => $weekoffDay,
    'days' => $days,
    'grants' => $grants,
    'holidays' => $hrmsHolidays,
    'initialSalarySheet' => $initialSalarySheet,
    'allowedUserIds' => array_map(function ($u) { return (int)$u['user_id']; }, $hrmsUsers),
], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
</script>
<script src="js/hrms.js?v=<?php echo filemtime(__DIR__ . '/js/hrms.js'); ?>" defer></script>
</body>
</html>
