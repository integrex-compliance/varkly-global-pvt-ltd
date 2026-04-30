<?php
error_reporting(E_WARNING | E_PARSE);
ob_start();
session_start();

include 'head.php';
include 'modalForms.php';
include 'masterModel.php';
include 'auditApplicationModal.php';
include 'contractReviewModal.php';
include 'auditNotificationModal.php';
include 'reviewReportModal.php';
include 'annexIIModel.php';
include 'scheduleStageModal.php';
include 'cdcModal.php';
include 'auditScheduleIIModal.php';
include 'controlFormatModal1.php';
include 'customerSurveyModal.php';
include 'controlFormatModal2.php';
include 'csaModal.php';
include 'assessmentPlanningModal.php';
include 'auditNotificationIIModal.php';
include 'certificationPrintModal.php';
include 'schedule1servelance.php';
include 'schedule2servelance.php';
include 'utility.php';
?>
<head>
    <title>Varkly Global</title>
</head>
<style>
    /*@media print{@page {size: landscape}}*/

    /* Slightly compact styling for Application Received menu item */
    .sidebar-nav a.app-rec-nav {
        padding-top: 8px !important;
        padding-bottom: 8px !important;
    }

    /* Topbar styling */
    .topbar-shell {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        gap: 10px;
        background: linear-gradient(90deg, #0f1f3a, #10284f);
        border-radius: 12px;
        padding: 8px 12px;
        box-shadow: 0 8px 18px rgba(0,0,0,0.35);
        position: relative;
        z-index: 1001;
    }
    
    /* Ensure navbar stays above sidebar */
    .navbar-fixed-top {
        z-index: 1002 !important;
    }

    .topbar-left, .topbar-center, .topbar-right {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .topbar-center { flex: 1; justify-content: center; }
    .topbar-left { flex-shrink: 0; }
    .topbar-right { flex-shrink: 0; gap: 8px; margin-left: auto; }

    .topbar-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        height: 40px;
        padding: 0 12px;
        border-radius: 10px;
        font-weight: 600;
        color: #e2e8f0;
        text-decoration: none;
        transition: all 0.2s ease;
        border: 1px solid rgba(255,255,255,0.08);
        box-shadow: inset 0 1px 0 rgba(255,255,255,0.04);
        box-sizing: border-box;
    }

    .topbar-btn i { font-size: 12px; line-height: 1; }
    .topbar-btn .glyphicon { font-size: 12px; line-height: 1; }

    .add-client-icon-btn {
        width: 40px;
        min-width: 40px;
        padding: 0;
        justify-content: center;
        gap: 0;
    }
    .add-client-icon-btn span { display: none; }
    .add-client-icon-btn i { font-size: 20px; }

    .dash-btn { background: linear-gradient(135deg, #0f2a4f, #164a8a); }
    .dash-btn:hover { transform: translateY(-1px); box-shadow: 0 6px 14px rgba(22,74,138,0.35); }

    .client-btn { background: linear-gradient(135deg, #12345a, #1d6ad8); }
    .client-btn:hover { transform: translateY(-1px); box-shadow: 0 6px 14px rgba(29,106,216,0.35); }

    .add-btn { background: linear-gradient(135deg, #0f3a2f, #17835d); }
    .add-btn:hover { transform: translateY(-1px); box-shadow: 0 6px 14px rgba(23,131,93,0.35); }

    .due-btn { background: linear-gradient(135deg, #5a2a0f, #d86a1d); }
    .due-btn:hover { transform: translateY(-1px); box-shadow: 0 6px 14px rgba(216,106,29,0.35); }

    .logout-btn { background: linear-gradient(135deg, #3a0f24, #b83280); }
    .logout-btn:hover { transform: translateY(-1px); box-shadow: 0 6px 14px rgba(184,50,128,0.35); }

    .sent-mini-btn {
        padding: 0 10px;
        border-radius: 10px;
        font-size: 12px;
        gap: 6px;
    }

    .sent-mini-btn i { font-size: 12px; }

    .clients-nav-btn { background: linear-gradient(135deg, #12345a, #1d6ad8); }
    .clients-nav-btn:hover { transform: translateY(-1px); box-shadow: 0 6px 14px rgba(29,106,216,0.35); }

    .search-wrapper {
        width: 400px;
        max-width: 100%;
        position: relative;
        display: flex;
        align-items: center;
    }
    .search-wrapper input.searchcustomer {
        width: 100%;
        height: 40px;
        padding: 0 16px;
        background: rgba(255,255,255,0.06);
        border: 1px solid rgba(255,255,255,0.12);
        border-radius: 28px;
        color: #e2e8f0;
        font-size: 13px;
        font-weight: 600;
        transition: all 0.2s ease;
        box-sizing: border-box;
    }
    .search-wrapper input.searchcustomer::placeholder { color: #9fb3c8; }
    .search-wrapper input.searchcustomer:focus {
        outline: none;
        border-color: #60a5fa;
        box-shadow: 0 0 0 3px rgba(96,165,250,0.2);
    }

    .search-wrapper .dropdown-menu.clientlistappend {
        width: 100%;
        margin-top: 8px;
        max-height: 320px;
        overflow-y: auto;
        background: #0f1f3a;
        border: 1px solid rgba(255,255,255,0.08);
        border-radius: 12px;
        box-shadow: 0 10px 28px rgba(0,0,0,0.45);
    }
    .client-list { padding: 12px 16px; color: #e2e8f0; }
    .client-list:hover { background: rgba(96,165,250,0.12); }

    @media (max-width: 992px) {
        .topbar-shell { flex-wrap: wrap; }
        .topbar-center { order: 3; width: 100%; }
        .search-wrapper { width: 100%; }
    }
</style>

<!--<div id="wrapper" class="active">-->
<?php
if (!Utitlity::checkIfLoggedIn()) {
    header("Location: login");
    exit;
} else if (isset($pageIdentifier) && $pageIdentifier == "Home Page") {
    $addClass = "active";
    if (!(Utitlity::checkForUserAdmin() || Utitlity::checkForOfficeStaff() || Utitlity::checkForMainAdmin())) {
        header("Location: login");
        exit;
    }
} else if (isset($pageIdentifier) && $pageIdentifier == "Add User") {
    $addUserClass = "active";
    if (!(Utitlity::checkForUserAdmin() || Utitlity::checkForMainAdmin())) {
        header("Location: login");
        exit;
    }
} else if (isset($pageIdentifier) && $pageIdentifier == "Master Data") {
    $addMasterClass = "active";
    if (!(Utitlity::checkForUserAdmin() || Utitlity::checkForMainAdmin())) {
        header("Location: login");
        exit;
    }
} else if (isset($pageIdentifier) && $pageIdentifier == "Mktg") {
    $addMarketingClass = "active";
    if (!(Utitlity::checkForUserMarketing() || Utitlity::checkForUserAdmin() || Utitlity::checkForOfficeStaff() || Utitlity::checkForMainAdmin())) {
        header("Location: login");
        exit;
    }
} else if (isset($pageIdentifier) && $pageIdentifier == "Audit Planning") {
    $addWorkingClass = "active";
    if (!(Utitlity::checkForUserAdmin() || Utitlity::checkForUserConsultant() || Utitlity::checkForOfficeStaff() || Utitlity::checkForMainAdmin())) {
        header("Location: login");
        exit;
    }
} else if (isset($pageIdentifier) && $pageIdentifier == "Finance Page") {
    $addFinanceClass = "active";
    if (!(Utitlity::checkForUserAdmin() || Utitlity::checkForUserFinance() || Utitlity::checkForOfficeStaff() || Utitlity::checkForMainAdmin())) {
        header("Location: login");
        exit;
    }
} else if (isset($pageIdentifier) && $pageIdentifier == "TDS list") {
    $addtds = "active";
    if (!(Utitlity::checkForMainAdmin() || Utitlity::checkForUserAdmin())) {
        header("Location: login");
        exit;
    }
} else if (isset($pageIdentifier) && $pageIdentifier == "Due letter") {
    $adddueClass = "active";
    if (!(Utitlity::checkForUserAdmin() || Utitlity::checkForMainAdmin() || Utitlity::checkForOfficeStaff())) {
        header("Location: login");
        exit;
    }
} else if (isset($pageIdentifier) && $pageIdentifier == "sent letter") {
    $addsentClass = "active";
    if (!(Utitlity::checkForUserAdmin() || Utitlity::checkForMainAdmin() || Utitlity::checkForOfficeStaff())) {
        header("Location: login");
        exit;
    }
} else if (isset($pageIdentifier) && $pageIdentifier == "Invoices") {
    $addInvoiceClass = "active";
    if (!(Utitlity::checkForUserAdmin() || Utitlity::checkForOfficeStaff() || Utitlity::checkForMainAdmin())) {
        header("Location: login");
        exit;
    }
} else if (isset($pageIdentifier) && $pageIdentifier == "Quot") {
    $addquotClass = "active";
    if (!(Utitlity::checkForUserAdmin() || Utitlity::checkForOfficeStaff() || Utitlity::checkForMainAdmin())) {
        header("Location: login");
        exit;
    }
} else if (isset($pageIdentifier) && $pageIdentifier == "agreement") {
    $addagreementClass = "active";
    if (!(Utitlity::checkForUserAdmin() || Utitlity::checkForOfficeStaff() || Utitlity::checkForMainAdmin())) {
        header("Location: login");
        exit;
    }
} else if (isset($pageIdentifier) && $pageIdentifier == "Recycle") {
    $addRecycleClass = "active";
    if (!(Utitlity::checkForUserAdmin() || Utitlity::checkForOfficeStaff() || Utitlity::checkForMainAdmin())) {
        header("Location: login");
        exit;
    }
} else if (isset($pageIdentifier) && $pageIdentifier == "Audit Records") {
    $addAuditClass = "active";
    if (!(Utitlity::checkForUserAdmin() || Utitlity::checkForOfficeStaff() || Utitlity::checkForMainAdmin())) {
        header("Location: login");
        exit;
    }
} else if (isset($pageIdentifier) && $pageIdentifier == "cert issue list") {
    $addcertissueClass = "active";
    if (!(Utitlity::checkForUserAdmin() || Utitlity::checkForOfficeStaff() || Utitlity::checkForMainAdmin())) {
        header("Location: login");
        exit;
    }
} else if (isset($pageIdentifier) && $pageIdentifier == "audit perf") {
    $addauditperClass = "active";
    if (Utitlity::checkExternalUser()) {
        header("Location: login");
        exit;
    }
} else if (isset($pageIdentifier) && $pageIdentifier == "Client Analysis") {
    $clientanalysis = "active";
    if (Utitlity::checkExternalUser()) {
        header("Location: login");
        exit;
    }
} else if (isset($pageIdentifier) && $pageIdentifier == "cdc objrctive") {
    $cdcobj = "active";
    if (Utitlity::checkExternalUser()) {
        header("Location: login");
        exit;
    }
} else if (isset($pageIdentifier) && $pageIdentifier == "app review objrctive") {
    $apprevobj = "active";
    if (Utitlity::checkExternalUser()) {
        header("Location: login");
        exit;
    }
} else if (isset($pageIdentifier) && $pageIdentifier == "Application Received") {
    $addAppReceivedClass = "active";
    if (!(Utitlity::checkForUserMainAdmin() || Utitlity::checkForUserAdmin() || Utitlity::checkForOfficeStaff())) {
        header("Location: login");
        exit;
    }
} else if (isset($pageIdentifier) && $pageIdentifier == "Document Upload") {
    $docobj = "active";
    if (Utitlity::checkExternalUser()) {
        header("Location: login");
        exit;
    }
}

function simpleDateConversion($inputStr) {
    if ($inputStr === "") { 
        return "";
    }
    $strSplit = explode("-", $inputStr);
    if (sizeOf($strSplit) > 1)
        return $strSplit[2] . "." . $strSplit[1] . "." . $strSplit[0];
    else
        return $inputStr;
}

function startsWith($haystack, $needle) {
    // search backwards starting from haystack length characters from the end   
    return $needle === "" || strrpos($haystack, $needle, -strlen($haystack)) !== false;
}

function getFlatDate($inputStr) {
    if ($inputStr === "") {
        return "";
    }
    $strSplit = explode("-", $inputStr);
    if (sizeOf($strSplit) > 1)
        return $strSplit[0] . "" . $strSplit[1] . "" . $strSplit[2];
    else
        return $inputStr;
}
?>

<div id="sidebar-wrapper" class="hidden-xs">
    <ul id="sidebar_menu" class="sidebar-nav">
        <!-- Dashboard moved to top navbar -->
    </ul>
    <ul class="sidebar-nav" id="sidebar">
        <!-- Add New Client Section -->
        <?php if (!(Utitlity::checkClient() || Utitlity::checkExternalUser())) { ?>
            <li><a href="#" class="animate addAccountCss"><i class="menu-icon fa fa-plus"></i><span>ADD CLIENT</span></a></li>
        <?php } ?>
        
        <?php 
        // Debug: Check current user role and permissions
        $showAppReceived = false;
        $userRole = isset($_SESSION['role']) ? $_SESSION['role'] : 'Not Set';
        
        // Check if any of the required conditions are true
        if (Utitlity::checkForUserMainAdmin() || Utitlity::checkForUserAdmin() || 
            Utitlity::checkForOfficeStaff() || Utitlity::checkForStaff()) {
            $showAppReceived = true;
        }
        
        if ($showAppReceived) { 
            $unreadBadge = isset($GLOBALS['unread_app_count']) ? (int)$GLOBALS['unread_app_count'] : 0; 
        ?>
            <li>
                <a href="applicationReceived.php" class="animate app-rec-nav <?php echo $addAppReceivedClass ?>" style="background: rgba(255,255,255,0.05);">
                    <i class="menu-icon fa fa-inbox"></i><span>APPLICATION RECEIVED</span>
                    <?php if ($unreadBadge > 0) { ?>
                        <span class="notification-badge"><?php echo $unreadBadge ?></span>
                    <?php } ?>
                </a>
            </li>
        <?php } else { 
            // Debug output (remove in production)
            // echo "<!-- User role: $userRole, Show App Received: " . ($showAppReceived ? 'Yes' : 'No') . " -->";
        } ?>
        <?php if (Utitlity::checkForUserMainAdmin() || Utitlity::checkForUserAdmin() || Utitlity::checkForOfficeStaff() || Utitlity::checkForStaff()) { ?>
            <li><a href="homePage.php" class="animate <?php echo $addClass ?>"><i class="menu-icon fa fa-building"></i><span>CLIENTS</span></a></li>       
        <?php } ?>
        <?php if (Utitlity::checkForUserMainAdmin() || Utitlity::checkForUserAdmin() || Utitlity::checkForUserMarketing() || Utitlity::checkForOfficeStaff() || Utitlity::checkForStaff()) { ?>
            <li><a href="marketingPage.php" class="animate <?php echo $addMarketingClass ?>"><i class="menu-icon fa fa-briefcase"></i><span>MARKETING</span></a></li>        
        <?php } ?>
        <?php if (Utitlity::checkForUserMainAdmin() || Utitlity::checkForOfficeStaff() || Utitlity::checkForUserFinance() || Utitlity::checkForUserAdmin()) { ?>
            <li><a href="paymentPage.php" class="animate <?php echo $addFinanceClass ?>"><i class="menu-icon fa fa-credit-card"></i><span>PAYMENT</span></a></li>       
        <?php } ?>
        <?php if (Utitlity::checkForUserMainAdmin() || Utitlity::checkForUserAdmin() || Utitlity::checkForOfficeStaff() || Utitlity::checkForStaff() || Utitlity::checkForUserConsultant()) { ?>
            <li><a href="auditPlanning.php" class="animate <?php echo $addWorkingClass ?>"><i class="menu-icon fa fa-clipboard-list"></i><span>AUDIT PLANNING</span></a></li>        
            <!--<li><a href="idealPage.php" class="animate ">IDEAL<i class="sub_icon fa fa-briefcase fa-2x" style="vertical-align:middle"></i></a></li>-->            
        <?php } ?>
        <?php if (Utitlity::checkForUserMainAdmin() || Utitlity::checkForUserAdmin()) { ?>
            <li><a href="masterCreator.php" class="animate <?php echo $addMasterClass ?>"><i class="menu-icon fa fa-cogs"></i><span>MASTER CREATOR</span></a></li>
        <?php } ?>
        <?php if (Utitlity::checkForUserMainAdmin() || Utitlity::checkForUserAdmin() || Utitlity::checkForOfficeStaff() || Utitlity::checkForStaff()) { ?>            
            <li><a href="listOfTds.php" class="animate <?php echo $addtds ?>"><i class="menu-icon fa fa-file-text-o"></i><span>TDS DEDUCTED</span></a></li>
        <?php } ?>
        <!-- Intimation Due and Intimation Sent moved to top navigation bar -->
        <?php if (Utitlity::checkForUserMainAdmin() || Utitlity::checkForUserAdmin() || Utitlity::checkForOfficeStaff() || Utitlity::checkForStaff()) { ?>
            <!--<li><a href="clientList.php" class="animate">CLIENT LIST<i class="sub_icon fa fa-list  fa-2x" style="vertical-align:middle"></i></a></li>-->
            <!-- Invoice moved to topbar -->
        <?php } ?>
        <?php if (Utitlity::checkForUserMainAdmin() || Utitlity::checkForUserAdmin() || Utitlity::checkForOfficeStaff() || Utitlity::checkForStaff()) { ?>
            <li><a href="quotationPage.php" class="animate <?php echo $addquotClass ?>"><i class="menu-icon fa fa-quote-left"></i><span>QUOTATION</span></a></li>
        <?php } ?>
        <?php if (Utitlity::checkForUserMainAdmin() || Utitlity::checkForUserAdmin() || Utitlity::checkForOfficeStaff()) { ?>
            <li><a href="agreementPage.php" class="animate <?php echo $addagreementClass ?>"><i class="menu-icon fa fa-handshake-o"></i><span>AGREEMENT</span></a></li>
        <?php } ?>
        <?php if (Utitlity::checkForUserMainAdmin() || Utitlity::checkForUserAdmin() || Utitlity::checkForOfficeStaff()) { ?>
            <li><a href="auditPage.php" class="animate <?php echo $addAuditClass ?>"><i class="menu-icon fa fa-list-alt"></i><span>AUDIT LIST</span></a></li>
        <?php } ?>
        <?php if (Utitlity::checkForUserMainAdmin() || Utitlity::checkForUserAdmin()) { ?>
            <li><a href="addUsers.php" class="animate <?php echo $addUserClass ?>"><i class="menu-icon fa fa-user-plus"></i><span>ADD USER</span></a></li>
        <?php } ?>
        <?php if (Utitlity::checkForUserMainAdmin() || Utitlity::checkForUserAdmin() || Utitlity::checkForOfficeStaff() || Utitlity::checkForStaff()) { ?>
            <li><a href="clientRecycle.php" class="animate <?php echo $addRecycleClass ?>"><i class="menu-icon fa fa-trash-o"></i><span>RECYCLE BIN</span></a></li>
        <?php } ?>
        <?php if (!(Utitlity::checkClient() || Utitlity::checkExternalUser())) { ?>
            <li><a href="auditanalysis.php" class="animate <?php echo $addcertissueClass ?>"><i class="menu-icon fa fa-certificate"></i><span>CERT. ISSUED LIST</span></a></li>
            <li><a href="qualityanalysis.php" class="animate <?php echo $addauditperClass ?>"><i class="menu-icon fa fa-line-chart"></i><span>AUDIT PERFORMANCE</span></a></li>
            <li><a href="clientanalysis.php" class="animate <?php echo $clientanalysis ?>"><i class="menu-icon fa fa-eye"></i><span>CLIENT ANALYSIS</span></a></li>
            <!--<li><a href="cdcobjective.php" class="animate <?php echo $cdcobj ?>">CDC OBJECTIVE<i class="sub_icon fa fa-eye fa-2x" style="vertical-align:middle"></i></a></li>-->
            <li><a href="apprevobjective.php" class="animate <?php echo $apprevobj ?>"><i class="menu-icon fa fa-search"></i><span>APP REV<br>OBJECTIVE</span></a></li>
        <?php } ?>
            <li><a href="uploadingStatus.php" class="animate <?php echo $docobj ?>"><i class="menu-icon fa fa-upload"></i><span>DOC.<br>UPLOAD STATUS</span></a></li>
        
        <!-- Administrator Section -->
        <?php if (isset($_SESSION['username'])) { ?>
            <li><a class="dropdown-toggle animate" data-toggle="dropdown" href="#" style="border-top: 1px solid #444444; margin-top: 10px; padding-top: 15px; color: #fb923c !important;"><?php echo $_SESSION['username']; ?>&nbsp;<i class="menu-icon fa fa-user"></i></a>
                <ul class="dropdown-menu" role="menu" style="background: #2a2a2a; border: 1px solid #444444;">
                    <li><a class="passwordChange" href="#" data-id="<?php echo $_SESSION['id']; ?>" style="color: #cccccc;">Change Password</a></li>
                </ul>
            </li>
        <?php } ?>
        
        <!-- Logout Section -->
        <?php if (isset($_SESSION['username'])) { ?>
            <li><a href="#" class="animate" data-toggle="modal" data-target="#logoutConfirmModal" style="border-top: 2px solid #444444; margin-top: 20px; padding-top: 15px; color: #fb923c !important;"><i class="menu-icon fa fa-sign-out"></i><span>LOGOUT</span></a></li>
        <?php } ?>
    </ul>
</div>

<!-- Modern Sidebar Styles -->
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@500;600&display=swap');

    /* Clean dark matte background */
    #sidebar-wrapper {
        background: #0f172a;
        border-right: 1px solid #1f2937;
        width: 250px;
        min-width: 250px;
        position: fixed;
        left: 0;
        top: 0;
        bottom: 0;
        z-index: 1000;
        transition: all 0.3s ease;
        transform: translateX(0);
    }
    
    /* Collapsed state */
    #sidebar-wrapper.collapsed {
        transform: translateX(-100%);
        width: 0;
        min-width: 0;
        overflow: hidden;
    }
    
    /* Sidebar brand section */
    .sidebar-brand {
        padding: 16px 16px 8px 16px;
        border-bottom: 1px solid #333333;
        margin-bottom: 8px;
    }
    
    .sidebar-brand a {
        color: #ffffff;
        font-size: 18px;
        font-weight: 600;
        font-family: 'Inter', sans-serif;
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 12px;
        border-radius: 8px;
        transition: background-color 0.15s ease;
        text-decoration: none;
    }
    
    .sidebar-brand a:hover {
        background-color: #2a2a2a;
    }
    
    /* Menu items */
    .sidebar-nav li {
        list-style: none;
        margin: 0;
    }
    
    .sidebar-nav li a {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 16px;
        color: #e2e8f0;
        text-decoration: none;
        font-family: 'Poppins', 'Inter', sans-serif;
        font-weight: 500;
        font-size: 14px;
        letter-spacing: 0.2px;
        transition: all 0.2s ease;
        position: relative;
        white-space: normal; /* Changed from nowrap to normal */
        overflow: visible; /* Changed from hidden to visible */
        text-overflow: clip; /* Changed from ellipsis to clip */
        min-height: 50px;
        height: auto;
        line-height: 1.4;
        border-radius: 6px;
        margin: 4px 8px;
        background: linear-gradient(180deg, rgba(255,255,255,0.02) 0%, rgba(255,255,255,0) 100%);
        border-bottom: 1px solid rgba(255,255,255,0.06);
        word-break: break-word;
        white-space: normal;
    }
    

















































































    
    /* Handle line breaks in menu text */
    .sidebar-nav li a span {
        flex: 1;
        white-space: normal;
        overflow: visible;
        text-overflow: clip;
        display: inline;
        line-height: 1.4;
        vertical-align: middle;
        min-height: 24px;
        height: auto;
        border-radius: 0;
        margin: 0;
        background: transparent;
        word-break: break-word;
    }
    
    /* Active state indicator */
    .sidebar-nav li a::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #fb923c;
        transform: scaleY(0);
        transition: transform 0.15s ease;
    }
    
    /* Hover state */
    .sidebar-nav li a:hover {
        background-color: #111827;
        color: #f8fafc;
    }
    
    /* Active state */
    .sidebar-nav li a.active {
        background: linear-gradient(90deg, #1e293b 0%, #0b1220 100%);
        color: #f8fafc;
        font-weight: 700;
    }
    
    .sidebar-nav li a.active::before {
        transform: scaleY(1);
    }
    
    /* Menu icons */
    .menu-icon {
        font-size: 18px;
        min-width: 24px;
        text-align: center;
        transition: all 0.2s ease;
        flex-shrink: 0;
        padding: 6px 10px;
        margin: -12px -10px -6px auto;
        border-radius: 50%;
        width: 36px;
        height: 36px;
    }
    
    .sidebar-nav li a:hover .menu-icon {
        color: #fbbf24;
    }
    
    .sidebar-nav li a.active .menu-icon {
        color: #f97316;
    }
    
    /* Notification badge */
    .notification-badge {
        margin-left: auto;
        padding: 2px 6px;
        border-radius: 10px;
        background: #ef4444;
        color: #ffffff;
        font-size: 10px;
        font-weight: 600;
        font-family: 'Inter', sans-serif;
    }
    
    /* Dropdown menu */
    .dropdown-menu {
        background: #2a2a2a;
        border: 1px solid #444444;
        border-radius: 6px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        margin-top: 4px;
        padding: 4px 0;
    }
    
    .dropdown-menu li a {
        padding: 8px 16px;
        color: #cccccc;
        border-radius: 0;
        margin: 0;
        font-size: 14px;
    }
    
    .dropdown-menu li a:hover {
        background-color: #3a3a3a;
        color: #ffffff;
        transform: none;
        box-shadow: none;
    }
    
    /* Administrator and logout sections */
    .sidebar-nav li a[style*="border-top"] {
        border-top: 1px solid #444444 !important;
        margin-top: 8px;
        padding-top: 16px !important;
    }
    
    /* Force orange colors with higher specificity */
    .sidebar-nav li a[style*="color: var(--accent)"] {
        color: #fb923c !important;
    }
    
    .sidebar-nav li a[style*="color: var(--accent)"]:hover {
        color: #fdba74 !important;
    }
    
    /* Additional force rules */
    .sidebar-nav li a.animate[style*="color: var(--accent)"] {
        color: #fb923c !important;
    }
    
    .sidebar-nav li a.animate[style*="color: var(--accent)"]:hover {
        color: #fdba74 !important;
    }
    
    /* Force logout and admin sections */
    li a[href*="logoutConfirmModal"] {
        color: #fb923c !important;
    }
    
    li a[href*="logoutConfirmModal"]:hover {
        color: #fdba74 !important;
    }
    
    .dropdown-toggle.animate[style*="color: var(--accent)"] {
        color: #fb923c !important;
    }
    
    /* Responsive adjustments */
    @media (max-width: 992px) {
        #sidebar-wrapper {
            width: 220px;
            min-width: 220px;
            transform: translateX(-100%);
        }
        
        #sidebar-wrapper.collapsed {
            transform: translateX(-100%);
        }
        
        #wrapper.active #sidebar-wrapper {
            transform: translateX(0);
        }
        
        .sidebar-nav li a {
            padding: 12px 14px;
            font-size: 13px;
            min-height: 44px;
            height: auto;
            margin: 2px 4px;
        }
        
        .sidebar-nav li a span {
            font-size: 11px;
            line-height: 1.1;
        }
        
        .menu-icon {
            width: 16px;
            height: 16px;
            font-size: 14px;
        }
        
        #sidebar-wrapper {
            width: 180px;
        }
        
        #wrapper {
            padding-left: 180px;
        }
        
        #sidebar-wrapper.collapsed {
            margin-left: -180px;
        }
    }
    
    /* Sidebar toggle functionality */
    #sidebar-wrapper {
        transition: margin-left 0.3s ease;
        z-index: 1000;
        position: fixed;
        left: 0;
        top: 0;
        height: 100vh;
        width: 200px;
    }
    
    #sidebar-wrapper.collapsed {
        margin-left: -200px;
    }
    
    /* Ensure no space between sidebar and content */
    #wrapper {
        transition: margin-left 0.3s ease;
        margin-left: 0;
        min-height: 100vh;
        width: 100%;
        padding-left: 200px;
        box-sizing: border-box;
    }
    
    #wrapper.collapsed {
        padding-left: 0;
    }
    
    /* Only affect page content, not entire wrapper */
    .page-content.inset {
        transition: all 0.3s ease;
        margin-left: 0;
        min-height: 100vh;
        width: 100%;
        background: var(--bg);
        padding: 0;
    }
    
    /* Ensure containers don't add extra space */
    .container {
        padding-left: 0;
        padding-right: 0;
        width: 100%;
        max-width: none;
    }
    
    .row {
        margin-left: 0;
        margin-right: 0;
    }
    
    /* Toggle button styles */
    .sidebar-toggle-btn {
        position: fixed;
        top: 20px;
        left: 210px;
        z-index: 1001;
        background: #374151;
        border: none;
        border-radius: 8px;
        padding: 10px;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
    }
    
    .sidebar-toggle-btn:hover {
        background: #4b5563;
        transform: scale(1.05);
    }
    
    .sidebar-toggle-btn i {
        color: #f3f4f6;
        font-size: 16px;
    }
    
    /* When sidebar is collapsed, move toggle button */
    .page-content.inset.collapsed .sidebar-toggle-btn {
        left: 20px;
    }
</style>

<nav class="navbar navbar-fixed-top navbar-bootsnipp animate " role="navigation">
    <div class="container">
        <div class="topbar-shell">
            <div class="topbar-left">
                <a href="#" id="menu-toggle" class="topbar-btn dash-btn">
                    <i class="fa fa-dashboard"></i>
                    <span id="main_icon" class="glyphicon glyphicon-align-justify"></span>
                </a>
            </div>

            <?php if (!(Utitlity::checkClient() || Utitlity::checkExternalUser())) { ?>
            <div class="topbar-center">
                <?php if (Utitlity::checkForUserMainAdmin() || Utitlity::checkForUserAdmin() || Utitlity::checkForOfficeStaff() || Utitlity::checkForStaff()) { ?>
                <a href="homePage.php" class="topbar-btn clients-nav-btn">
                    <i class="fa fa-building"></i>
                    <span>Clients</span>
                </a>
                <?php } ?>
                
                <div class="search-wrapper">
                    <input class="dropdown-toggle animate searchcustomer" data-toggle="dropdown" placeholder="🔍 Search Client..." />
                    <ul class="dropdown-menu clientlistappend" role="menu">
                        <!--<li class="client-list" data-id="" style="text-align: left">aabbcc</li>-->
                    </ul>
                </div>

                <?php if (Utitlity::checkForUserMainAdmin() || Utitlity::checkForUserAdmin() || Utitlity::checkForOfficeStaff() || Utitlity::checkForStaff()) { ?>
                <a href="#" class="topbar-btn client-btn add-client-icon-btn" data-toggle="modal" data-target="#customerAdd">
                    <i class="fa fa-plus"></i>
                    <span>Add Client</span>
                </a>
                <?php } ?>
                
                <?php if (Utitlity::checkForUserMainAdmin() || Utitlity::checkForUserAdmin() || Utitlity::checkForOfficeStaff() || Utitlity::checkForStaff()) { ?>
                <a href="intimationLetter.php" class="topbar-btn due-btn">
                    <i class="fa fa-clock-o"></i>
                    <span>Intimation Due</span>
                </a>
                <?php } ?>
            </div>
            <?php } ?>

            <div class="topbar-right">
                <?php if (Utitlity::checkForUserMainAdmin() || Utitlity::checkForUserAdmin() || Utitlity::checkForOfficeStaff() || Utitlity::checkForStaff()) { ?>
                <a href="sentintimation.php" class="topbar-btn sent-mini-btn" title="Intimation Sent">
                    <i class="fa fa-envelope"></i>
                    <span>Intimation Sent</span>
                </a>
                <a href="invoicePage.php" class="topbar-btn invoice-btn">
                    <i class="fa fa-file-invoice"></i>
                    <span>Invoice</span>
                </a>
                <?php } ?>
                <!-- Intimation Due moved to topbar-center -->
                <?php if (isset($_SESSION['username'])) { ?>
                <a href="#" data-toggle="modal" data-target="#logoutConfirmModal" class="topbar-btn logout-btn">
                    <i class="fa fa-sign-out"></i>
                    <span>Logout</span>
                </a>
                <?php } ?>
            </div>
        </div>
    </div>
</nav>

<script type="text/javascript">
    $(document).ready(function () {
        var selectedIndex = -1;
        // Start with sidebar collapsed by default
        var sidebar = $('#sidebar-wrapper');
        var wrapper = $('#wrapper');
        sidebar.addClass('collapsed');
        wrapper.addClass('collapsed').removeClass('active');
        $('#main_icon').removeClass('glyphicon-align-justify').addClass('glyphicon-chevron-right');
        
        $(".searchcustomer").keydown(function (e) {
            var items = $(".clientlistappend .client-list");
            
            // Arrow Down - Navigate down
            if (e.keyCode === 40) {
                e.preventDefault();
                if (selectedIndex < items.length - 1) {
                    selectedIndex++;
                    updateSelection(items);
                }
            }
            // Arrow Up - Navigate up  
            else if (e.keyCode === 38) {
                e.preventDefault();
                if (selectedIndex > 0) {
                    selectedIndex--;
                    updateSelection(items);
                }
            }
            // Enter - Select highlighted item
            else if (e.keyCode === 13) {
                e.preventDefault();
                if (selectedIndex >= 0 && selectedIndex < items.length) {
                    $(items[selectedIndex]).click();
                }
            }
            // Escape - Close dropdown
            else if (e.keyCode === 27) {
                $(".clientlistappend").empty();
                selectedIndex = -1;
            }
        });
        
        // Sidebar toggle functionality
        $('#menu-toggle').on('click', function(e) {
            e.preventDefault();
            var toggleIcon = $('#main_icon');
            
            if (sidebar.hasClass('collapsed')) {
                // Expand sidebar
                sidebar.removeClass('collapsed');
                wrapper.removeClass('collapsed');
                toggleIcon.removeClass('glyphicon-chevron-right').addClass('glyphicon-align-justify');
            } else {
                // Collapse sidebar
                sidebar.addClass('collapsed');
                wrapper.addClass('collapsed');
                toggleIcon.removeClass('glyphicon-align-justify').addClass('glyphicon-chevron-right');
            }
        });
        
        function updateSelection(items) {
            items.removeClass('active-item');
            if (selectedIndex >= 0 && selectedIndex < items.length) {
                $(items[selectedIndex]).addClass('active-item');
                // Scroll to the selected item
                var dropdown = $(".clientlistappend");
                var item = $(items[selectedIndex]);
                var itemTop = item.position().top;
                var itemHeight = item.outerHeight();
                var dropdownHeight = dropdown.height();
                var scrollTop = dropdown.scrollTop();
                
                if (itemTop + itemHeight > dropdownHeight) {
                    dropdown.scrollTop(scrollTop + itemTop + itemHeight - dropdownHeight);
                } else if (itemTop < 0) {
                    dropdown.scrollTop(scrollTop + itemTop);
                }
            }
        }
        
        $(".searchcustomer").keyup(function (e) {
            // Skip if arrow keys or enter
            if (e.keyCode === 38 || e.keyCode === 40 || e.keyCode === 13 || e.keyCode === 27) {
                return;
            }
            
            selectedIndex = -1; // Reset selection on new search
            
            $.ajax({
                url: 'autoSearch.php',
                type: 'GET',
                dataType: "json",
                data: {
                    customersearch: $(this).val(),
                },
                success: function (data) {
                    $(".clientlistappend").empty();
//                    console.log(data);
                    for (var key in data) {
                        $(".clientlistappend").append('<li class="client-list" style="text-align: left; padding: 8px 12px; cursor: pointer;" data-id="' + data[key]['id'] + '">' + data[key]['customer_name'] + '</li>');
                    }
                    
                    // Show dropdown if there are results
                    if (data.length > 0) {
                        $(".clientlistappend").show();
                    }
                }
            });
        });

        $('body').on("click", ".client-list", function () {
            var customerID = $(this).attr('data-id');
//            alert(customerID);
            // open popup
//            localStorage['visited'] = customerID;
            var url = 'customerAccount.php'
            var form = $('<form action="' + url + '" method="get">' +
                    '<input type="hidden" name="customerid" value="' + customerID + '" />' +
                    '</form>');
            $('body').append(form);
            form.submit();
//        alert("Atleast one action item required");
//            $(this).parent("div.deleteNewAuditParentEdit").parent('div.newAuditRowParentEdit').remove();
        });
//        alert(window.parent.document.body.style.zoom = 0.9);
        $('.addAccountCss').click(function () {
            $("#customerAdd").modal("show");
        });

        $('.passwordChange').click(function () {
            $('#changeUserPassword').modal("show");
        });



    });
</script>

<!-- Enhanced Logout Confirmation Modal -->
<div class="modal fade" id="logoutConfirmModal" tabindex="-1" role="dialog" aria-labelledby="logoutConfirmLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-square" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-header-content">
                    <div class="modal-icon-wrapper">
                        <i class="fas fa-power-off" style="font-family: 'Font Awesome 5 Free'; font-weight: 900;"></i>
                    </div>
                    <h5 class="modal-title">Confirm Logout</h5>
                </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="modal-message">
                    <div class="message-icon">
                        <i class="fas fa-sign-out-alt" style="font-family: 'Font Awesome 5 Free'; font-weight: 900;"></i>
                    </div>
                    <h4>Ready to Leave?</h4>
                    <p>Are you sure you want to sign out? You'll need to log in again to access your account.</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-cancel" data-dismiss="modal">
                    <i class="fas fa-times-circle" style="font-family: 'Font Awesome 5 Free'; font-weight: 900;"></i>
                    <span>No, Stay</span>
                </button>
                <a href="logout.php" class="btn btn-logout">
                    <i class="fas fa-check-circle" style="font-family: 'Font Awesome 5 Free'; font-weight: 900;"></i>
                    <span>Yes, Logout</span>
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    /* Modal Backdrop with Blur */
    .modal-backdrop.show {
        opacity: 1 !important;
        background: rgba(0, 0, 0, 0.85) !important;
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        animation: fadeIn 0.3s ease-out;
    }
    
    /* Remove default Bootstrap backdrop */
    .modal-backdrop.fade {
        opacity: 0;
        transition: opacity 0.2s ease-out;
    }
    
    /* Modal Animation */
    @keyframes modalSlideIn {
        from { 
            transform: translateY(30px) scale(0.98); 
            opacity: 0; 
        }
        to { 
            transform: translateY(0) scale(1); 
            opacity: 1; 
        }
    }
    
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    
    @keyframes bounceIn {
        0% { 
            opacity: 0;
            transform: scale(0.8);
        }
        50% { 
            opacity: 1;
            transform: scale(1.05);
        }
        100% { 
            transform: scale(1);
        }
    }
    
    @keyframes iconPulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }

    /* Modal Dialog */
    #logoutConfirmModal .modal-dialog.modal-square {
        max-width: 400px;
        width: 90%;
        margin: 10vh auto;
        animation: modalSlideIn 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        transform-origin: center center;
        font-family: 'Segoe UI', 'Roboto', -apple-system, BlinkMacSystemFont, 'Helvetica Neue', Arial, sans-serif;
        padding: 0;
    }
    
    #logoutConfirmModal .modal-content {
        border-radius: 0;
        border: none;
        box-shadow: 0 10px 50px rgba(0, 0, 0, 0.3);
        overflow: hidden;
        transform: translateZ(0);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        background: #ffffff;
        position: relative;
        z-index: 1;
        border: 1px solid rgba(255, 255, 255, 0.1);
        min-height: 400px;
        display: flex;
        flex-direction: column;
    }
    
    /* Modal Header */
    #logoutConfirmModal .modal-header {
        border: none;
        padding: 30px 30px 20px;
        background: #ffffff;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        border-bottom: 1px solid #f0f0f0;
        flex-direction: column;
    }
    
    #logoutConfirmModal .modal-header-content {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    #logoutConfirmModal .modal-icon-wrapper {
        width: 60px;
        height: 60px;
        background: #f8f9fa;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #333;
        font-size: 24px;
        margin-bottom: 15px;
        border: 2px solid #333;
    }
    
    /* Ensure Font Awesome is loaded */
    @font-face {
        font-family: 'Font Awesome 5 Free';
        font-style: normal;
        font-weight: 900;
        font-display: block;
        src: url("https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/webfonts/fa-solid-900.woff2") format("woff2"),
             url("https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/webfonts/fa-solid-900.woff") format("woff"),
             url("https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/webfonts/fa-solid-900.ttf") format("truetype");
    }
    
    #logoutConfirmModal .modal-header .close {
        position: absolute;
        top: 15px;
        right: 15px;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #f3f4f6;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0.7;
        padding: 0;
        margin: 0;
        transition: all 0.2s ease;
    }
    
    #logoutConfirmModal .modal-header .close:hover {
        background: #e5e7eb;
        opacity: 1;
        transform: rotate(90deg);
    }
    
    #logoutConfirmModal .modal-header .close span {
        font-size: 20px;
        line-height: 1;
        margin-top: -1px;
    }

    /* Modal Title */
    #logoutConfirmModal .modal-title {
        font-size: 20px;
        font-weight: 600;
        color: #333;
        margin: 0;
        line-height: 1.4;
        font-family: 'Poppins', 'Segoe UI', -apple-system, sans-serif;
        letter-spacing: -0.2px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    /* Modal Body */
    #logoutConfirmModal .modal-body {
        padding: 30px 40px;
        text-align: center;
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    
    #logoutConfirmModal .modal-message {
        max-width: 320px;
        margin: 0 auto;
    }
    
    #logoutConfirmModal .message-icon {
        font-size: 60px;
        color: #333;
        margin-bottom: 25px;
        animation: iconPulse 3s infinite;
        opacity: 0.9;
        font-family: 'Font Awesome 5 Free';
        font-weight: 900;
    }
    
    #logoutConfirmModal .modal-body h4 {
        font-size: 22px;
        font-weight: 600;
        color: #222;
        margin: 0 0 15px;
        font-family: 'Poppins', 'Segoe UI', -apple-system, sans-serif;
        line-height: 1.4;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    #logoutConfirmModal .modal-body p {
        color: #666;
        font-size: 15px;
        line-height: 1.7;
        margin: 0;
        font-weight: 400;
        max-width: 320px;
        margin: 0 auto;
        opacity: 0.9;
    }

    /* Modal Footer */
    #logoutConfirmModal .modal-footer {
        border-top: 1px solid #f0f0f0;
        padding: 25px 30px;
        display: flex;
        justify-content: center;
        gap: 15px;
        background: #f8f9fa;
    }
    
    #logoutConfirmModal .btn {
        min-width: 140px;
        height: 46px;
        border-radius: 0;
        font-size: 14px;
        font-weight: 500;
        padding: 0 25px;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        border: 1px solid #ddd;
        cursor: pointer;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        font-weight: 600;
        letter-spacing: 1px;
    }
    
    #logoutConfirmModal .btn i {
        font-size: 14px;
        font-family: 'Font Awesome 5 Free';
        font-weight: 900;
    }
    
    /* Cancel Button */
    #logoutConfirmModal .btn-cancel {
        background: #fff;
        color: #333;
        border-color: #ddd;
    }
    
    #logoutConfirmModal .btn-cancel:hover {
        background: #f8f9fa;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        border-color: #ccc;
    }
    
    #logoutConfirmModal .btn-cancel:active {
        transform: translateY(0);
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        background: #f1f3f5;
    }
    
    /* Logout Button */
    #logoutConfirmModal .btn-logout {
        background: #333;
        color: white;
        position: relative;
        overflow: hidden;
        z-index: 1;
        border: 1px solid #333;
    }
    
    #logoutConfirmModal .btn-logout::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: #000;
        opacity: 0;
        transition: all 0.2s ease;
        z-index: -1;
    }
    
    #logoutConfirmModal .btn-logout:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }
    
    #logoutConfirmModal .btn-logout:hover::before {
        opacity: 1;
    }
    
    #logoutConfirmModal .btn-logout:active {
        transform: translateY(0);
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        background: #000;
    }
    
    /* Responsive Adjustments */
    @media (max-width: 480px) {
        #logoutConfirmModal .modal-dialog {
            margin: 5vh 15px;
            width: 100%;
            max-width: 90%;
        }
        
        #logoutConfirmModal .btn {
            min-width: 120px;
            height: 44px;
            padding: 0 20px;
            font-size: 13px;
        }
        
        #logoutConfirmModal .modal-body {
            padding: 20px 20px 25px;
        }
        
        #logoutConfirmModal .modal-footer {
            padding: 15px 20px 20px;
            flex-direction: row;
            gap: 10px;
        }
        
        #logoutConfirmModal .modal-header {
            padding: 20px 20px 15px;
        }
        
        #logoutConfirmModal .modal-title {
            font-size: 16px;
        }
        
        #logoutConfirmModal .modal-body h4 {
            font-size: 18px;
        }
        
        #logoutConfirmModal .modal-body p {
            font-size: 14px;
        }
    }

    /* Button Styles */
    #logoutConfirmModal .btn {
        min-width: 120px;
        border-radius: 10px;
        font-size: 14.5px;
        font-weight: 500;
        padding: 11px 24px;
        letter-spacing: 0.3px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        transform: translateZ(0);
        border: none;
        font-weight: 600;
    }

    #logoutConfirmModal .btn:active {
        transform: translateY(1px) !important;
    }

    /* Cancel Button - Red */
    #logoutConfirmModal .logout-btn-cancel {
        background: linear-gradient(135deg, #fef2f2, #fee2e2);
        color: #b91c1c;
        border: 1px solid #fecaca;
        box-shadow: 0 2px 6px rgba(239, 68, 68, 0.15);
        transition: all 0.3s ease;
    }

    #logoutConfirmModal .logout-btn-cancel:hover {
        background: linear-gradient(135deg, #fee2e2, #fecaca);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.25);
        color: #991b1b;
        border-color: #fca5a5;
    }

    /* Confirm Button - Purple */
    #logoutConfirmModal .logout-btn-confirm {
        background: linear-gradient(135deg, #4f46e5, #7c3aed);
        color: white;
        box-shadow: 0 4px 14px rgba(79, 70, 229, 0.3);
        position: relative;
        z-index: 1;
        transition: all 0.3s ease;
    }

    #logoutConfirmModal .logout-btn-confirm::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, #4338ca, #6d28d9);
        z-index: -1;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    #logoutConfirmModal .logout-btn-confirm:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(79, 70, 229, 0.4);
    }

    #logoutConfirmModal .logout-btn-confirm:hover::before {
        opacity: 1;
    }

    /* Close Button */
    #logoutConfirmModal .close {
        font-size: 22px;
        font-weight: 300;
        opacity: 0.6;
        transition: all 0.2s ease;
        padding: 6px 10px;
        margin: -12px -10px -6px auto;
        border-radius: 50%;
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(0, 0, 0, 0.03);
    }

    #logoutConfirmModal .close:hover {
        opacity: 1;
        background: rgba(0, 0, 0, 0.06);
        transform: rotate(90deg);
    }

    #logoutConfirmModal .close:hover {
        opacity: 1;
        background: rgba(255, 255, 255, 0.15);
    }
    
    /* Modal Content Styling */
    #logoutConfirmModal .modal-body:before {
        content: '⚠️';
        display: block;
        font-size: 36px;
        text-align: center;
        margin-bottom: 15px;
        opacity: 0.9;
    }
</style>
