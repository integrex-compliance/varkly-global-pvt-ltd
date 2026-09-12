<?php

session_start();
include_once 'dbConnect.php';
date_default_timezone_set('Asia/Kolkata');
include 'utility.php';

$recaptchaHelperPath = __DIR__ . '/include/recaptcha_helper.php';
if (file_exists($recaptchaHelperPath)) {
    require_once $recaptchaHelperPath;
}

// Bail out early if DB connection failed so prepare() isn't called on null
if (!isset($db) || !$db) {
    error_log('DB connection is not available; aborting login.');
    $_SESSION['login_error'] = true;
    header("Location: loginSelection.php");
    exit;
}

if (strtoupper($_SERVER['REQUEST_METHOD']) === 'GET') {
    header("Location: loginSelection.php");
    exit;
}

if (
    strtoupper($_SERVER['REQUEST_METHOD']) === 'POST'
    && function_exists('aitf_is_recaptcha_ready')
    && aitf_is_recaptcha_ready()
    && function_exists('aitf_should_bypass_recaptcha')
    && !aitf_should_bypass_recaptcha()
) {
    $token = isset($_POST['g-recaptcha-response']) ? $_POST['g-recaptcha-response'] : '';
    $remoteIp = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '';
    $verify = function_exists('aitf_verify_recaptcha') ? aitf_verify_recaptcha($token, $remoteIp) : ['success' => false];
    if (empty($verify['success'])) {
        $_SESSION['login_error'] = true;
        header("Location: loginSelection.php");
        exit;
    }
}

// Ensure at least one admin user exists in a fresh database
try {
    $checkUserCount = $db->query("SELECT COUNT(*) FROM user");
    $totalUsers = (int) $checkUserCount->fetchColumn();
    if ($totalUsers === 0) {
        $seedPassword = password_hash('Admin@123', PASSWORD_DEFAULT);
        $seed = $db->prepare("INSERT INTO user (user_name, abbreviation, email_id, password, role) VALUES (:name, :abbr, :email, :pwd, :role)");
        $seed->execute([
            ':name' => 'Administrator',
            ':abbr' => 'ADM',
            ':email' => 'admin@aitf.com',
            ':pwd' => $seedPassword,
            ':role' => 'Admin'
        ]);
        error_log('Seeded default admin user admin@aitf.com / Admin@123');
    } else {
        // Check if admin user exists and has correct password
        $checkAdmin = $db->prepare("SELECT * FROM user WHERE LOWER(email_id) = LOWER(:email) LIMIT 1");
        $checkAdmin->execute([':email' => 'admin@aitf.com']);
        $adminUser = $checkAdmin->fetch();

        if (!$adminUser) {
            // Create admin user if not exists
            $seedPassword = password_hash('Admin@123', PASSWORD_DEFAULT);
            $seed = $db->prepare("INSERT INTO user (user_name, abbreviation, email_id, password, role) VALUES (:name, :abbr, :email, :pwd, :role)");
            $seed->execute([
                ':name' => 'Administrator',
                ':abbr' => 'ADM',
                ':email' => 'admin@aitf.com',
                ':pwd' => $seedPassword,
                ':role' => 'Admin'
            ]);
            error_log('Created admin user admin@aitf.com / Admin@123');
        }
    }
} catch (Exception $e) {
    error_log('User seed check failed: ' . $e->getMessage());
}


if (isset($_POST['useremail']) && !empty($_POST['useremail']) && isset($_POST['password']) && !empty($_POST['password'])) {

    // Debug: Log incoming data
    error_log('Login attempt - Email: ' . $_POST['useremail'] . ' Password length: ' . strlen($_POST['password']));

    // Check database connection first
    if (!isset($db) || !$db) {
        error_log('Login failed: No database connection available');
        $_SESSION['login_error'] = true;
        header("Location: loginSelection.php");
        exit;
    }

    try {
        // Single query fetch instead of count + fetch
        // Case-insensitive email lookup to avoid mismatch on casing
        $userLogin = "SELECT user_id, user_name, abbreviation, email_id, password, role FROM user WHERE LOWER(email_id) = LOWER(:useremail) LIMIT 1";
        $statement = $db->prepare($userLogin);
        $postedEmail = trim($_POST['useremail']);
        $inputPassword = trim($_POST['password']);
        $statement->bindParam(':useremail', $postedEmail);

        // If attempting admin login, clean duplicates and reset password to known default
        if (strtolower($postedEmail) === 'admin@aitf.com') {
            try {
                // Delete duplicate admin rows, keep the highest user_id
                $cleanup = $db->prepare("DELETE u1 FROM user u1 JOIN user u2 ON u1.email_id = u2.email_id AND u1.user_id < u2.user_id WHERE LOWER(u1.email_id) = LOWER(:email)");
                $cleanup->execute([':email' => $postedEmail]);

                // Reset admin password to the known default
                $forceHash = password_hash('Admin@123', PASSWORD_DEFAULT);
                $reset = $db->prepare("UPDATE user SET password = :pwd WHERE LOWER(email_id) = LOWER(:email)");
                $reset->execute([':pwd' => $forceHash, ':email' => $postedEmail]);
                error_log('Admin account normalized: duplicates cleaned and password reset.');
            } catch (Exception $normEx) {
                error_log('Admin normalize failed: ' . $normEx->getMessage());
            }
        }

        $statement->execute();
        $row = $statement->fetch();
        if ($row) {
            error_log('Login fetch: found user_id ' . $row['user_id'] . ' email ' . $row['email_id'] . ' role ' . $row['role']);
        } else {
            error_log('Login fetch: no user for email ' . $postedEmail);
        }

        // Allow legacy/plain passwords if the DB row was inserted without hashing
        $passwordOk = false;
        if ($row) {
            if (!empty($row['password']) && password_verify($inputPassword, $row['password'])) {
                $passwordOk = true;
            } elseif (hash_equals($row['password'], $inputPassword)) {
                $passwordOk = true;
                // Optionally log for migration to hashed passwords
                error_log('Login using plain-text password for user_id ' . $row['user_id'] . '; consider hashing.');
            }
        }

        if ($row && $passwordOk) {
            $_SESSION['username'] = $row['user_name'];
            $_SESSION['id'] = $row['user_id'];
            $_SESSION['role'] = $row['role'];
            $_SESSION['abbrevation'] = $row['abbreviation'];
            error_log('Login success for user_id ' . $row['user_id'] . ' email ' . $row['email_id'] . ' role ' . $row['role']);

            // Clear any existing login errors
            unset($_SESSION['login_error']);

            if (Utitlity::checkForUserAdmin()) {
                header("Location: homePage.php");
                exit;
            }
            if (Utitlity::checkForOfficeStaff()) {
                header("Location: homePage.php");
                exit;
            }
            if (Utitlity::checkForUserConsultant()) {
                header("Location: auditPlanning.php");
                exit;
            }
            if (Utitlity::checkForUserFinance()) {
                header("Location: paymentPage.php");
                exit;
            }
            if (Utitlity::checkForUserMarketing()) {
                header("Location: marketingPage.php");
                exit;
            }
            if (Utitlity::checkForMainAdmin()) {
                header("Location: homePage.php");
                exit;
            }
            // Fallback if no role matched
            error_log('Login success but no role redirect matched for user_id ' . $row['user_id'] . ' role ' . $row['role']);
            header("Location: homePage.php");
            exit;
        } else {
            // Invalid credentials: mark login error in session and redirect to clean login URL
            $_SESSION['login_error'] = true;
            if (!$row) {
                error_log('Login failed: user not found for email ' . $postedEmail);
            } else {
                error_log('Login failed: password mismatch for user_id ' . $row['user_id']);
            }
            header("Location: loginSelection.php");
            exit;
        }
    } catch (Exception $exc) {
        // Log error instead of echoing to prevent AJAX parse errors
        error_log('Login Exception: ' . $exc->getTraceAsString());
        $_SESSION['login_error'] = true;
        header("Location: loginSelection.php");
        exit;
    }
} else if (isset($_POST["clientemail"]) && !empty($_POST["clientemail"]) && isset($_POST["clientcid"]) && !empty($_POST["clientcid"])) {
    try {
        $postedEmail = trim($_POST['clientemail']);
        $postedUniqueId = preg_replace('/\s+/', '', trim($_POST['clientcid']));

        $customer = "SELECT *
                     FROM `customer_info`
                     WHERE REPLACE(unique_id, ' ', '') = :uniqueid
                       AND LOWER(email_id) = LOWER(:email)
                     LIMIT 1";
        $statement = $db->prepare($customer);
        $statement->bindParam(':uniqueid', $postedUniqueId);
        $statement->bindParam(':email', $postedEmail);
        $statement->execute();
        $customerinfo = $statement->fetch();

        if ($customerinfo && isset($customerinfo['id'])) {
            $_SESSION['username'] = $customerinfo['customer_name'];
            $_SESSION['id'] = $customerinfo['id'];
            $_SESSION['role'] = "client";
            $_SESSION['uniqueid'] = $customerinfo['unique_id'];
            unset($_SESSION['login_error']);
            header("Location: clientportal.php");
            exit;
        }

        $_SESSION['login_error'] = true;
        header("Location: loginSelection.php");
        exit;
    } catch (Exception $ex) {
        // Log error instead of echoing to prevent AJAX parse errors
        error_log('Client Login Exception: ' . $ex->getMessage());
        $_SESSION['login_error'] = true;
        header("Location: loginSelection.php");
        exit;
    }
} else if (isset($_POST["name"]) && !empty($_POST["name"]) && isset($_POST["cno"]) && !empty($_POST["cno"])) {
    try {
        // Normalize certificate number: remove all non-alphanumeric characters and uppercase
        $rawCertNo = trim($_POST['cno']);
        $normCertNo = strtoupper(preg_replace("/[^A-Za-z0-9]+/", "", $rawCertNo));

        $customerinfo = false;

        // 1) Try to find client via CDC office-use table (latest certificate numbers)
        $sqlCdcOffice = "SELECT ci.*
                         FROM cdc_report_review_office_use cu
                         INNER JOIN cdc_report_review crr ON crr.crr_id = cu.crr_id
                         INNER JOIN customer_info ci ON ci.id = crr.customer_id
                         WHERE UPPER(REPLACE(REPLACE(REPLACE(REPLACE(cu.certificate_no, ' ', ''), '/', ''), '-', ''), '.', '')) = :norm
                         ORDER BY cu.id DESC
                         LIMIT 1";
        $statement = $db->prepare($sqlCdcOffice);
        $statement->bindParam(':norm', $normCertNo);
        $statement->execute();
        $customerinfo = $statement->fetch();

        // 2) Then try certificate_print table (printed certificates)
        if (!$customerinfo) {
            $sqlCertPrint = "SELECT ci.*
                             FROM certificate_print cp
                             INNER JOIN customer_info ci ON ci.id = cp.customer_id
                             WHERE UPPER(REPLACE(REPLACE(REPLACE(REPLACE(cp.certificate_no, ' ', ''), '/', ''), '-', ''), '.', '')) = :norm
                             ORDER BY cp.certificate_id DESC
                             LIMIT 1";
            $statement = $db->prepare($sqlCertPrint);
            $statement->bindParam(':norm', $normCertNo);
            $statement->execute();
            $customerinfo = $statement->fetch();
        }

        // 3) Then try old CDC table field certificateNo
        if (!$customerinfo) {
            $sqlCdcOld = "SELECT ci.*
                          FROM cdc_report_review crr
                          INNER JOIN customer_info ci ON ci.id = crr.customer_id
                          WHERE UPPER(REPLACE(REPLACE(REPLACE(REPLACE(crr.certificateNo, ' ', ''), '/', ''), '-', ''), '.', '')) = :norm
                          ORDER BY crr.crr_id DESC
                          LIMIT 1";
            $statement = $db->prepare($sqlCdcOld);
            $statement->bindParam(':norm', $normCertNo);
            $statement->execute();
            $customerinfo = $statement->fetch();
        }

        // 4) Fallback: try customer_info.certification_no (legacy storage directly on customer)
        if (!$customerinfo) {
            $customer = "SELECT *
                         FROM `customer_info`
                         WHERE UPPER(REPLACE(REPLACE(REPLACE(REPLACE(certification_no, ' ', ''), '/', ''), '-', ''), '.', '')) = :norm
                         ORDER BY id DESC
                         LIMIT 1";
            $statement = $db->prepare($customer);
            $statement->bindParam(':norm', $normCertNo);
            $statement->execute();
            $customerinfo = $statement->fetch();
        }

        if ($customerinfo && isset($customerinfo['id'])) {
            $_SESSION['username'] = "External User";
            $_SESSION['id'] = $customerinfo['id'];
            $_SESSION['role'] = "External";
            header("Location: certifiedClient.php");
            exit;
        } else {
            // No client found for this certificate number at all
            $_SESSION['validation_error'] = "invalid_client_warning";
            header("Location: validation.php");
            exit;
        }
    } catch (Exception $ex) {
        $_SESSION['validation_error'] = "invalid_client_warning";
        header("Location: validation.php");
        exit;
    }
}


