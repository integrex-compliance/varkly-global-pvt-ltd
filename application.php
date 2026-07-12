<?php
require_once './dbConnect.php';

$success_message = '';
$error_message = '';
$applications = [];

$recaptchaHelperPath = __DIR__ . '/include/recaptcha_helper.php';
if (file_exists($recaptchaHelperPath)) {
    require_once $recaptchaHelperPath;
}
$recaptchaConfig = function_exists('aitf_get_recaptcha_config') ? aitf_get_recaptcha_config() : [
    'enabled' => false,
    'version' => 'v2_checkbox',
    'site_key' => '',
    'action' => 'submit',
    'theme' => 'light'
];
$recaptchaReady = function_exists('aitf_is_recaptcha_ready') ? aitf_is_recaptcha_ready() : false;
$recaptchaBypass = function_exists('aitf_should_bypass_recaptcha') ? aitf_should_bypass_recaptcha() : false;
$recaptchaFrontendEnabled = $recaptchaReady && !$recaptchaBypass;
$recaptchaVersion = (string)($recaptchaConfig['version'] ?? 'v2_checkbox');
$recaptchaSiteKey = (string)($recaptchaConfig['site_key'] ?? '');
$recaptchaTheme = (string)($recaptchaConfig['theme'] ?? 'light');
$recaptchaAction = (string)($recaptchaConfig['action'] ?? 'submit');

$mailConfig = [
    'host' => 'smtpout.secureserver.net',
    'port' => 587,
    'secure' => 'tls',
    'smtp_auth' => true,
    'username' => 'certification@aitf.co.in',
    'password' => 'foroffice@aitf1122',
    'from_email' => 'certification@aitf.co.in',
    'from_name' => 'AITF Website'
];

if (isset($db)) {
    try {
        $createTableSql = "CREATE TABLE IF NOT EXISTS online_audit_applications (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            org_name VARCHAR(255) NOT NULL,
            site_address TEXT NULL,
            office_address TEXT NULL,
            contact_person VARCHAR(255) NOT NULL,
            contact_designation VARCHAR(255) NULL,
            phone VARCHAR(50) NOT NULL,
            email VARCHAR(255) NOT NULL,
            website VARCHAR(255) NULL,
            gstin VARCHAR(50) NULL,
            legal_status VARCHAR(100) NULL,
            branch_offices VARCHAR(10) NULL,
            branch_details TEXT NULL,
            legal_obligations_applicable VARCHAR(10) NULL,
            legal_obligations TEXT NULL,
            certification_type TEXT NULL,
            standard_applied VARCHAR(255) NULL,
            accreditation_requirement VARCHAR(255) NULL,
            scope_requirement TEXT NULL,
            multisite VARCHAR(10) NULL,
            multisite_functions TEXT NULL,
            multisite_sites TEXT NULL,
            employee_structure TEXT NULL,
            onsite_installation VARCHAR(10) NULL,
            onsite_details TEXT NULL,
            part_time_personnel VARCHAR(10) NULL,
            part_time_count VARCHAR(50) NULL,
            employees_excluded VARCHAR(10) NULL,
            employees_excluded_details TEXT NULL,
            consultancy_services_taken VARCHAR(10) NULL,
            consultancy_details TEXT NULL,
            org_type VARCHAR(100) NULL,
            major_customers TEXT NULL,
            main_products TEXT NULL,
            raw_materials TEXT NULL,
            operations TEXT NULL,
            external_processes TEXT NULL,
            design_responsibility VARCHAR(255) NULL,
            other_certificates TEXT NULL,
            system_implementation_date VARCHAR(50) NULL,
            proposed_audit_month VARCHAR(50) NULL,
            sign_name VARCHAR(255) NULL,
            sign_designation VARCHAR(255) NULL,
            sign_date VARCHAR(50) NULL,
            sign_image_path VARCHAR(255) NULL,
            declaration_confirmed TINYINT(1) DEFAULT 0,
            read_flag TINYINT(1) DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

        $db->exec($createTableSql);

        // Best-effort schema updates for new columns (ignore errors if already present)
        $alterColumns = [
            "ALTER TABLE online_audit_applications ADD COLUMN sign_name VARCHAR(255) NULL",
            "ALTER TABLE online_audit_applications ADD COLUMN sign_designation VARCHAR(255) NULL",
            "ALTER TABLE online_audit_applications ADD COLUMN sign_date VARCHAR(50) NULL",
            "ALTER TABLE online_audit_applications ADD COLUMN sign_image_path VARCHAR(255) NULL",
            "ALTER TABLE online_audit_applications ADD COLUMN declaration_confirmed TINYINT(1) DEFAULT 0",
            "ALTER TABLE online_audit_applications ADD COLUMN read_flag TINYINT(1) DEFAULT 0"
        ];
        foreach ($alterColumns as $sql) {
            try {
                $db->exec($sql);
            } catch (Exception $ignored) {
            }
        }
    } catch (Exception $e) {
    }

    if (strtoupper($_SERVER['REQUEST_METHOD']) === 'POST' && isset($_POST['public_audit_application'])) {
        if (!function_exists('getOnlineAuditPostValue')) {
            function getOnlineAuditPostValue($key)
            {
                return isset($_POST[$key]) ? trim($_POST[$key]) : '';
            }
        }

        $org_name = getOnlineAuditPostValue('org_name');
        $contact_person = getOnlineAuditPostValue('contact_person');
        $phone = getOnlineAuditPostValue('phone');
        $email = getOnlineAuditPostValue('email');

        if ($org_name === '' || $contact_person === '' || $phone === '' || $email === '') {
            $error_message = 'Please fill in all required fields marked with *.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error_message = 'Please enter a valid email address.';
        } else {
            if ($recaptchaFrontendEnabled) {
                $token = isset($_POST['g-recaptcha-response']) ? $_POST['g-recaptcha-response'] : '';
                $remoteIp = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '';
                $verify = function_exists('aitf_verify_recaptcha') ? aitf_verify_recaptcha($token, $remoteIp) : ['success' => false];
                if (empty($verify['success'])) {
                    $error_message = 'Captcha verification failed. Please try again.';
                }
            }

            if ($error_message === '') {
            $site_address = getOnlineAuditPostValue('site_address');
            $office_address = getOnlineAuditPostValue('office_address');
            $contact_designation = getOnlineAuditPostValue('contact_designation');
            $website = getOnlineAuditPostValue('website');
            $gstin = getOnlineAuditPostValue('gstin');
            $legal_status = getOnlineAuditPostValue('legal_status');
            $branch_offices = getOnlineAuditPostValue('branch_offices');
            $branch_details = getOnlineAuditPostValue('branch_details');
            $legal_obligations_applicable = getOnlineAuditPostValue('legal_obligations_applicable');
            $legal_obligations = getOnlineAuditPostValue('legal_obligations');

            $certTypes = [];
            if (isset($_POST['certification_type']) && is_array($_POST['certification_type'])) {
                foreach ($_POST['certification_type'] as $type) {
                    $clean = trim($type);
                    if ($clean !== '') {
                        $certTypes[] = $clean;
                    }
                }
            }
            $certification_type_other = getOnlineAuditPostValue('certification_type_other');
            if ($certification_type_other !== '') {
                $certTypes[] = 'Other: ' . $certification_type_other;
            }
            $certification_type = implode(', ', $certTypes);

            // Standards & Accreditation (multi rows)
            $standard_applied = [];
            $accreditation_requirement = [];
            $standard_input = isset($_POST['standard_applied']) && is_array($_POST['standard_applied']) ? $_POST['standard_applied'] : [];
            $accreditation_input = isset($_POST['accreditation_requirement']) && is_array($_POST['accreditation_requirement']) ? $_POST['accreditation_requirement'] : [];
            $maxPairs = max(count($standard_input), count($accreditation_input), 1);
            for ($i = 0; $i < $maxPairs; $i++) {
                $std = isset($standard_input[$i]) ? trim($standard_input[$i]) : '';
                $acc = isset($accreditation_input[$i]) ? trim($accreditation_input[$i]) : '';
                if ($std !== '') {
                    $standard_applied[] = $std . ($acc !== '' ? ' (' . $acc . ')' : '');
                }
                if ($acc !== '') {
                    $accreditation_requirement[] = $acc;
                }
            }
            $standard_applied_text = implode(', ', $standard_applied);
            $accreditation_requirement_text = implode(', ', $accreditation_requirement);
            // store string values for DB bind
            $standard_applied = $standard_applied_text;
            $accreditation_requirement = $accreditation_requirement_text;
            $scope_requirement = getOnlineAuditPostValue('scope_requirement');
            $multisite = getOnlineAuditPostValue('multisite');
            $multisite_functions = getOnlineAuditPostValue('multisite_functions');
            $multisite_sites = getOnlineAuditPostValue('multisite_sites');
            $employee_structure = getOnlineAuditPostValue('employee_structure');
            $onsite_installation = getOnlineAuditPostValue('onsite_installation');
            $onsite_details = getOnlineAuditPostValue('onsite_details');
            $part_time_personnel = getOnlineAuditPostValue('part_time_personnel');
            $part_time_count = getOnlineAuditPostValue('part_time_count');
            $employees_excluded = getOnlineAuditPostValue('employees_excluded');
            $employees_excluded_details = getOnlineAuditPostValue('employees_excluded_details');
            $consultancy_services_taken = getOnlineAuditPostValue('consultancy_services_taken');
            $consultancy_details = getOnlineAuditPostValue('consultancy_details');
            $org_type = getOnlineAuditPostValue('org_type');
            $major_customers = getOnlineAuditPostValue('major_customers');
            $main_products = getOnlineAuditPostValue('main_products');
            $raw_materials = getOnlineAuditPostValue('raw_materials');
            $operations = getOnlineAuditPostValue('operations');
            $external_processes = getOnlineAuditPostValue('external_processes');
            $design_responsibility = getOnlineAuditPostValue('design_responsibility');
            $other_certificates = getOnlineAuditPostValue('other_certificates');
            $system_implementation_date = getOnlineAuditPostValue('system_implementation_date');
            $proposed_audit_month = getOnlineAuditPostValue('proposed_audit_month');
            $sign_name = getOnlineAuditPostValue('sign_name');
            $sign_designation = getOnlineAuditPostValue('sign_designation');
            $sign_date = getOnlineAuditPostValue('sign_date');
            $declaration_confirmed = isset($_POST['declaration_confirmed']) ? 1 : 0;

            // Multisite (Section 4) validation
            if ($multisite === 'Yes' && ($multisite_functions === '' || $multisite_sites === '')) {
                $error_message = 'For "Multisite" = Yes, please specify the centrally performed functions and list all sites to be covered in Section 4.';
            }

            if ($error_message === '') {
                $sign_image_path = '';
                if (isset($_FILES['sign_image']) && isset($_FILES['sign_image']['tmp_name']) && is_uploaded_file($_FILES['sign_image']['tmp_name'])) {
                    $tmpName = $_FILES['sign_image']['tmp_name'];
                    $originalName = $_FILES['sign_image']['name'];
                    $ext = pathinfo($originalName, PATHINFO_EXTENSION);
                    $ext = $ext ? strtolower($ext) : 'png';
                    $allowedExt = ['jpg', 'jpeg', 'png', 'gif'];
                    if (in_array($ext, $allowedExt, true)) {
                        $uploadDir = __DIR__ . '/vgdocs/signatures';
                        if (!is_dir($uploadDir)) {
                            @mkdir($uploadDir, 0755, true);
                        }
                        if (is_dir($uploadDir) && is_writable($uploadDir)) {
                            $basename = 'sign_' . time() . '_' . mt_rand(1000, 9999) . '.' . $ext;
                            $targetPath = $uploadDir . '/' . $basename;
                            if (@move_uploaded_file($tmpName, $targetPath)) {
                                $sign_image_path = 'vgdocs/signatures/' . $basename;
                            }
                        }
                    }
                }
            }

            try {
                $insertSql = "INSERT INTO online_audit_applications (
                    org_name, site_address, office_address, contact_person, contact_designation,
                    phone, email, website, gstin, legal_status,
                    branch_offices, branch_details, legal_obligations_applicable, legal_obligations,
                    certification_type, standard_applied, accreditation_requirement, scope_requirement,
                    multisite, multisite_functions, multisite_sites,
                    employee_structure, onsite_installation, onsite_details,
                    part_time_personnel, part_time_count, employees_excluded, employees_excluded_details,
                    consultancy_services_taken, consultancy_details,
                    org_type, major_customers, main_products, raw_materials, operations,
                    external_processes, design_responsibility, other_certificates,
                    system_implementation_date, proposed_audit_month,
                    sign_name, sign_designation, sign_date, sign_image_path, declaration_confirmed
                ) VALUES (
                    :org_name, :site_address, :office_address, :contact_person, :contact_designation,
                    :phone, :email, :website, :gstin, :legal_status,
                    :branch_offices, :branch_details, :legal_obligations_applicable, :legal_obligations,
                    :certification_type, :standard_applied, :accreditation_requirement, :scope_requirement,
                    :multisite, :multisite_functions, :multisite_sites,
                    :employee_structure, :onsite_installation, :onsite_details,
                    :part_time_personnel, :part_time_count, :employees_excluded, :employees_excluded_details,
                    :consultancy_services_taken, :consultancy_details,
                    :org_type, :major_customers, :main_products, :raw_materials, :operations,
                    :external_processes, :design_responsibility, :other_certificates,
                    :system_implementation_date, :proposed_audit_month,
                    :sign_name, :sign_designation, :sign_date, :sign_image_path, :declaration_confirmed
                )";

                    $stmt = $db->prepare($insertSql);
                $stmt->bindParam(':org_name', $org_name);
                $stmt->bindParam(':site_address', $site_address);
                $stmt->bindParam(':office_address', $office_address);
                $stmt->bindParam(':contact_person', $contact_person);
                $stmt->bindParam(':contact_designation', $contact_designation);
                $stmt->bindParam(':phone', $phone);
                $stmt->bindParam(':email', $email);
                $stmt->bindParam(':website', $website);
                $stmt->bindParam(':gstin', $gstin);
                $stmt->bindParam(':legal_status', $legal_status);
                $stmt->bindParam(':branch_offices', $branch_offices);
                $stmt->bindParam(':branch_details', $branch_details);
                $stmt->bindParam(':legal_obligations_applicable', $legal_obligations_applicable);
                $stmt->bindParam(':legal_obligations', $legal_obligations);
                $stmt->bindParam(':certification_type', $certification_type);
                $stmt->bindParam(':standard_applied', $standard_applied);
                $stmt->bindParam(':accreditation_requirement', $accreditation_requirement);
                $stmt->bindParam(':scope_requirement', $scope_requirement);
                $stmt->bindParam(':multisite', $multisite);
                $stmt->bindParam(':multisite_functions', $multisite_functions);
                $stmt->bindParam(':multisite_sites', $multisite_sites);
                $stmt->bindParam(':employee_structure', $employee_structure);
                $stmt->bindParam(':onsite_installation', $onsite_installation);
                $stmt->bindParam(':onsite_details', $onsite_details);
                $stmt->bindParam(':part_time_personnel', $part_time_personnel);
                $stmt->bindParam(':part_time_count', $part_time_count);
                $stmt->bindParam(':employees_excluded', $employees_excluded);
                $stmt->bindParam(':employees_excluded_details', $employees_excluded_details);
                $stmt->bindParam(':consultancy_services_taken', $consultancy_services_taken);
                $stmt->bindParam(':consultancy_details', $consultancy_details);
                $stmt->bindParam(':org_type', $org_type);
                $stmt->bindParam(':major_customers', $major_customers);
                $stmt->bindParam(':main_products', $main_products);
                $stmt->bindParam(':raw_materials', $raw_materials);
                $stmt->bindParam(':operations', $operations);
                $stmt->bindParam(':external_processes', $external_processes);
                $stmt->bindParam(':design_responsibility', $design_responsibility);
                $stmt->bindParam(':other_certificates', $other_certificates);
                $stmt->bindParam(':system_implementation_date', $system_implementation_date);
                $stmt->bindParam(':proposed_audit_month', $proposed_audit_month);
                $stmt->bindParam(':sign_name', $sign_name);
                $stmt->bindParam(':sign_designation', $sign_designation);
                $stmt->bindParam(':sign_date', $sign_date);
                $stmt->bindParam(':sign_image_path', $sign_image_path);
                    $stmt->bindParam(':declaration_confirmed', $declaration_confirmed, PDO::PARAM_INT);
                    $stmt->execute();

                    $insertedId = (int)$db->lastInsertId();

                    // Send notification emails (admin + applicant)
                    try {
                        if (!class_exists('PHPMailer')) {
                            require __DIR__ . '/PHPMailer/PHPMailerAutoload.php';
                        }

                        // Generate PDF for attachment
                        $pdfContent = '';
                        $pdfFilename = 'Application_Form_' . ($insertedId ?: time()) . '.pdf';
                        if ($insertedId > 0) {
                            $oldGet = $_GET;
                            $_GET['id'] = $insertedId;
                            if (!defined('ATTACH_PDF')) {
                                define('ATTACH_PDF', true);
                            }
                            $pdfResult = include __DIR__ . '/downloadOnlineApplication.php';
                            if (is_string($pdfResult) && $pdfResult !== '') {
                                $pdfContent = $pdfResult;
                            }
                            $_GET = $oldGet;
                        }

                        $smtpOptions = [
                            'ssl' => [
                                'verify_peer' => false,
                                'verify_peer_name' => false,
                                'allow_self_signed' => true
                            ]
                        ];

                        $attempts = [
                            ['host' => 'localhost', 'port' => 25, 'secure' => '', 'autotls' => false, 'auth' => false],
                            ['host' => 'relay-hosting.secureserver.net', 'port' => 25, 'secure' => '', 'autotls' => false, 'auth' => false],
                        ];

                        $applySmtpConfig = function(PHPMailer $mailer, array $cfg) use ($mailConfig, $smtpOptions) {
                            $mailer->isSMTP();
                            $mailer->SMTPDebug = 0;
                            $mailer->Debugoutput = 'error_log';
                            $mailer->Host = $cfg['host'];
                            $mailer->Hostname = $cfg['host'];
                            $mailer->Port = $cfg['port'];
                            $mailer->SMTPAuth = $cfg['auth'];
                            $mailer->SMTPSecure = $cfg['secure'] ?: false;
                            $mailer->SMTPAutoTLS = $cfg['autotls'];
                            if ($cfg['auth']) {
                                $mailer->Username = $mailConfig['username'];
                                $mailer->Password = $mailConfig['password'];
                            }
                            $mailer->CharSet = 'UTF-8';
                            $mailer->SMTPOptions = $smtpOptions;
                            $mailer->Timeout = 8;
                        };

                        // Admin notification
                        $adminMail = new PHPMailer;
                        $adminMail->setFrom($mailConfig['from_email'] ?: 'no-reply@localhost', $mailConfig['from_name']);
                        $adminMail->Sender = $mailConfig['from_email'] ?: 'no-reply@localhost';
                        $adminMail->addCustomHeader('Return-Path', $mailConfig['from_email'] ?: 'no-reply@localhost');
                        $adminMail->addAddress('certification@aitf.co.in', 'AITF Certification');
                        $adminMail->addCC('gauravoli777@gmail.com', 'AITF Team');
                        $adminMail->addCC('aitfmcl@gmail.com', 'AITF Notifications');
                        $adminMail->Subject = 'New Audit Application Submitted - ' . $org_name;

                        $contactFull = $contact_person . ($contact_designation ? ' (' . $contact_designation . ')' : '');
                        $adminBody = "<h3>New Audit Application Received</h3>"
                            . '<p style="font-family:Arial,sans-serif; font-size:13px; margin:6px 0 10px 0;">'
                            . 'This online audit application was submitted via the AITF website. The completed form PDF is attached below for your verification.'
                            . '</p>'
                            . '<table border="1" cellpadding="6" cellspacing="0" style="border-collapse:collapse; font-family:Arial, sans-serif; font-size:13px;">'
                            . '<tr><th align="left">Organization name</th><td>' . htmlspecialchars($org_name, ENT_QUOTES, 'UTF-8') . '</td></tr>'
                            . '<tr><th align="left">Contact person with designation</th><td>' . htmlspecialchars($contactFull, ENT_QUOTES, 'UTF-8') . '</td></tr>'
                            . '<tr><th align="left">Telephone / Mobile</th><td>' . htmlspecialchars($phone, ENT_QUOTES, 'UTF-8') . '</td></tr>'
                            . '<tr><th align="left">E-Mail Id</th><td>' . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . '</td></tr>'
                            . '<tr><th align="left">Address of site to be audited</th><td>' . nl2br(htmlspecialchars($site_address, ENT_QUOTES, 'UTF-8')) . '</td></tr>'
                            . '<tr><th align="left">Office address</th><td>' . nl2br(htmlspecialchars($office_address, ENT_QUOTES, 'UTF-8')) . '</td></tr>'
                            . '<tr><th align="left">Web-site</th><td>' . htmlspecialchars($website, ENT_QUOTES, 'UTF-8') . '</td></tr>'
                            . '<tr><th align="left">Standards applied for</th><td>' . htmlspecialchars($standard_applied, ENT_QUOTES, 'UTF-8') . '</td></tr>'
                            . '<tr><th align="left">GSTIN Number</th><td>' . htmlspecialchars($gstin, ENT_QUOTES, 'UTF-8') . '</td></tr>'
                            . '</table>';

                        $adminMail->isHTML(true);
                        $adminMail->Body = $adminBody;
                        $adminMail->AltBody = "Online audit application submitted via AITF website. Audit application form is attached for verification.\nOrganization: $org_name\nContact: $contactFull\nPhone: $phone\nEmail: $email\nSite address: $site_address\nOffice address: $office_address\nWebsite: $website\nStandards applied for: $standard_applied\nGSTIN: $gstin";
                        if ($pdfContent !== '') {
                            $adminMail->addStringAttachment($pdfContent, $pdfFilename, 'base64', 'application/pdf');
                        }

                        $adminSent = false;
                        foreach ($attempts as $attempt) {
                            $applySmtpConfig($adminMail, $attempt);
                            $adminSent = $adminMail->send();
                            if ($adminSent) {
                                break;
                            }
                            error_log('Audit admin mail SMTP fail: [' . $attempt['host'] . ':' . $attempt['port'] . ' secure=' . ($attempt['secure'] ?: 'none') . ' auth=' . ($attempt['auth'] ? 'yes' : 'no') . '] ' . $adminMail->ErrorInfo);
                            $adminMail->smtpClose();
                        }

                        // Applicant thank-you email
                        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                            $clientMail = new PHPMailer;
                            $clientMail->setFrom($mailConfig['from_email'] ?: 'no-reply@localhost', 'AITF Team');
                            $clientMail->Sender = $mailConfig['from_email'] ?: 'no-reply@localhost';
                            $clientMail->addCustomHeader('Return-Path', $mailConfig['from_email'] ?: 'no-reply@localhost');
                            $clientMail->addAddress($email, $contact_person);
                            $clientMail->Subject = 'Thank you for your application - AITF';
                            $clientBody = "<p style=\"font-family:Arial,sans-serif; font-size:14px;\">Hi " . htmlspecialchars($contact_person, ENT_QUOTES, 'UTF-8') . ",</p>"
                                . "<p style=\"font-family:Arial,sans-serif; font-size:14px; margin:8px 0;\">Thank you for choosing AITF.</p>"
                                . "<p style=\"font-family:Arial,sans-serif; font-size:14px; margin:8px 0;\">We confirm that we have successfully received your <strong>Audit Application Form</strong>. Our assessment team is currently reviewing the details submitted by you.</p>"
                                . "<p style=\"font-family:Arial,sans-serif; font-size:14px; margin:8px 0;\">Once the verification process is completed, our team will contact you to guide you through the next steps of the audit process.</p>"
                                . "<p style=\"font-family:Arial,sans-serif; font-size:14px; margin:8px 0;\"><strong>Application Summary:</strong><br>Organization Name: " . htmlspecialchars($org_name, ENT_QUOTES, 'UTF-8') . "<br>Contact Number: " . htmlspecialchars($phone, ENT_QUOTES, 'UTF-8') . "<br>Email Address: " . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . "<br>Applied Assessment: " . htmlspecialchars($standard_applied, ENT_QUOTES, 'UTF-8') . "</p>"
                                . "<p style=\"font-family:Arial,sans-serif; font-size:14px; margin:8px 0;\">A copy of your submitted Audit Application Form is attached for your reference.</p>"
                                . "<p style=\"font-family:Arial,sans-serif; font-size:14px; margin:8px 0;\">If you have any questions in the meantime, feel free to reply to this email. Our team will be happy to assist you.</p>"
                                . "<p style=\"font-family:Arial,sans-serif; font-size:14px; margin:8px 0;\">Warm regards,<br><strong>AITF Team</strong><br>Assessment Department<br>AITF<br><br>📧 <a href=\"mailto:certification@aitf.co.in\">certification@aitf.co.in</a><br>📧 <a href=\"mailto:aitfmcl@gmail.com\">aitfmcl@gmail.com</a><br>🌐 <a href=\"http://www.aitf.in\" target=\"_blank\" rel=\"noopener\">www.aitf.in</a></p>";
                            $clientMail->isHTML(true);
                            $clientMail->Body = $clientBody;
                            $clientMail->AltBody = "Dear $contact_person,\n\nThank you for submitting your audit application to AITF.\nWe have received your application and will review it.\n\nRegards,\nAITF Team";

                            foreach ($attempts as $attempt) {
                                $applySmtpConfig($clientMail, $attempt);
                                $clientSent = $clientMail->send();
                                if ($clientSent) {
                                    break;
                                }
                                error_log('Audit client mail SMTP fail: [' . $attempt['host'] . ':' . $attempt['port'] . ' secure=' . ($attempt['secure'] ?: 'none') . ' auth=' . ($attempt['auth'] ? 'yes' : 'no') . '] ' . $clientMail->ErrorInfo);
                                $clientMail->smtpClose();
                            }
                        }
                    } catch (Exception $mailEx) {
                        // Mail failures should not block submission
                    }

                    header('Location: application.php?submitted=1');
                    exit;
                } catch (Exception $e) {
                    $error_message = 'There was a problem submitting your application. Please try again later.';
                }
            }
            }
        }

    try {
        $stmt = $db->query("SELECT id, org_name, contact_person, email, phone, DATE_FORMAT(created_at, '%d-%m-%Y %H:%i') AS created_at FROM online_audit_applications ORDER BY created_at DESC LIMIT 50");
        $applications = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        $applications = [];
    }
}

if (isset($_GET['submitted']) && $_GET['submitted'] === '1') {
    $success_message = 'Thank you, your application has been received.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include './headsource.php'; ?>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Fraunces:opsz,wght@9..144,600;9..144,700;9..144,800&display=swap" rel="stylesheet">
    <?php if ($recaptchaFrontendEnabled && $recaptchaVersion === 'v2_checkbox'): ?>
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <?php elseif ($recaptchaFrontendEnabled && $recaptchaVersion === 'v3'): ?>
        <script src="https://www.google.com/recaptcha/api.js?render=<?php echo htmlspecialchars($recaptchaSiteKey, ENT_QUOTES, 'UTF-8'); ?>" async defer></script>
    <?php endif; ?>
    <style>
        :root {
            --app-bg: #f8fafc;
            --app-surface: #ffffff;
            --app-text: #1e293b;
            --app-muted: #64748b;
            --app-border: #e2e8f0;
            --app-accent: #3b82f6;
            --app-accent-soft: rgba(59, 130, 246, 0.1);
            --app-success: #10b981;
            --app-danger: #ef4444;
            --app-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --app-shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --radius-lg: 1rem;
            --radius-md: 0.75rem;
        }
        
        body {
            background-color: var(--app-bg);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--app-text);
            line-height: 1.6;
        }

        .app-hero {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            padding: 80px 0 120px;
            color: white;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .app-hero::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 60px;
            background: var(--app-bg);
            clip-path: ellipse(60% 100% at 50% 100%);
        }

        .app-hero-title {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
        }

        .app-hero-desc {
            font-size: 1.1rem;
            color: #94a3b8;
            max-width: 600px;
            margin: 0 auto;
        }

        /* Multi-step indicator */
        .step-indicator {
            display: flex;
            justify-content: space-between;
            margin: -60px auto 40px;
            max-width: 800px;
            position: relative;
            z-index: 10;
            background: white;
            padding: 20px;
            border-radius: var(--radius-lg);
            box-shadow: var(--app-shadow-lg);
        }

        .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            flex: 1;
            position: relative;
        }

        .step-icon {
            width: 40px;
            height: 40px;
            background: var(--app-bg);
            border: 2px solid var(--app-border);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: var(--app-muted);
            margin-bottom: 8px;
            transition: all 0.3s ease;
            z-index: 2;
        }

        .step.active .step-icon {
            background: var(--app-accent);
            border-color: var(--app-accent);
            color: white;
            box-shadow: 0 0 0 4px var(--app-accent-soft);
        }

        .step.completed .step-icon {
            background: var(--app-success);
            border-color: var(--app-success);
            color: white;
        }

        .step-label {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--app-muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .step.active .step-label {
            color: var(--app-accent);
        }

        .step:not(:last-child)::after {
            content: '';
            position: absolute;
            top: 20px;
            left: 50%;
            width: 100%;
            height: 2px;
            background: var(--app-border);
            z-index: 1;
        }

        .step.completed:not(:last-child)::after {
            background: var(--app-success);
        }

        /* Form Card */
        .form-card {
            background: var(--app-surface);
            border-radius: var(--radius-lg);
            padding: 50px;
            box-shadow: var(--app-shadow-lg);
            margin-bottom: 40px;
            border: 1px solid var(--app-border);
        }

        .form-step {
            display: none;
            animation: fadeIn 0.4s ease-out;
        }

        .form-step.active {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .form-section-title {
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--app-text);
            margin-bottom: 32px;
            display: flex;
            align-items: center;
            gap: 15px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--app-bg);
        }

        .form-section-title i {
            color: var(--app-accent);
            background: var(--app-accent-soft);
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
        }

        .form-group {
            margin-bottom: 30px;
        }

        .form-group label {
            font-weight: 700;
            color: var(--app-text);
            margin-bottom: 12px;
            font-size: 0.9rem;
            display: block;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        .form-control {
            border: 1.5px solid var(--app-border);
            border-radius: var(--radius-md);
            padding: 14px 18px;
            font-size: 1rem;
            transition: all 0.25s ease;
            background-color: #ffffff;
            color: var(--app-text);
            box-shadow: 0 2px 4px rgba(0,0,0,0.02) inset;
        }

        .form-control:focus {
            border-color: var(--app-accent);
            box-shadow: 0 0 0 4px var(--app-accent-soft);
            background-color: white;
            outline: none;
        }

        .form-control::placeholder {
            color: #cbd5e1;
        }

        .required-label {
            color: var(--app-danger);
        }

        /* Custom Radio/Checkbox */
        .custom-control-group {
            display: flex;
            gap: 20px;
            margin-top: 8px;
        }

        .custom-control {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            font-weight: 500;
            color: var(--app-text);
        }

        /* Buttons */
        .form-nav {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
            padding-top: 24px;
            border-top: 1px solid var(--app-border);
        }

        .btn-app {
            padding: 12px 32px;
            border-radius: var(--radius-md);
            font-weight: 700;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: none;
        }

        .btn-next {
            background: var(--app-accent);
            color: white;
        }

        .btn-next:hover {
            background: #2563eb;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        .btn-prev {
            background: white;
            color: var(--app-text);
            border: 1px solid var(--app-border);
        }

        .btn-prev:hover {
            background: var(--app-bg);
            border-color: var(--app-muted);
        }

        .submit-btn {
            background: var(--app-success);
            color: white;
        }

        .submit-btn:hover {
            background: #059669;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        /* Tables */
        .table-custom {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-bottom: 20px;
            border-radius: var(--radius-md);
            overflow: hidden;
            border: 1px solid var(--app-border);
        }

        .table-custom th {
            background: #f8fafc;
            padding: 12px;
            font-weight: 700;
            text-align: left;
            border-bottom: 1px solid var(--app-border);
        }

        .table-custom td {
            padding: 12px;
            border-bottom: 1px solid var(--app-border);
        }

        .employee-structure-table input {
            padding: 8px;
            text-align: center;
        }

        .note-box {
            background: #fffbeb;
            border-left: 4px solid #f59e0b;
            padding: 16px;
            border-radius: 8px;
            margin-bottom: 24px;
        }

        .signature-box {
            background: #f8fafc;
            border: 2px dashed var(--app-border);
            border-radius: var(--radius-md);
            padding: 24px;
            text-align: center;
            margin-top: 20px;
        }

        .signature-preview {
            max-width: 300px;
            margin: 16px auto;
            min-height: 100px;
            background: white;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--app-border);
        }

        @media (max-width: 768px) {
            .step-indicator {
                padding: 10px;
                margin-top: -30px;
            }
            .step-label {
                display: none;
            }
            .form-card {
                padding: 20px;
            }
        }
    </style>
</head>

<body id="home" data-spy="scroll" data-target="#navbar-wd" data-offset="98">
    <?php include './headerSource.php'; ?>

    <div class="app-shell">
        <section class="app-hero">
            <div class="container">
                <h1 class="app-hero-title">Certification Application</h1>
                <p class="app-hero-desc">Take the first step towards global quality standards. Fill out the application form below.</p>
            </div>
        </section>

        <div class="container">
            <div class="step-indicator">
                <div class="step active" data-step="1">
                    <div class="step-icon">1</div>
                    <div class="step-label">Organization</div>
                </div>
                <div class="step" data-step="2">
                    <div class="step-icon">2</div>
                    <div class="step-label">Details</div>
                </div>
                <div class="step" data-step="3">
                    <div class="step-icon">3</div>
                    <div class="step-label">Structure</div>
                </div>
                <div class="step" data-step="4">
                    <div class="step-icon">4</div>
                    <div class="step-label">Operations</div>
                </div>
                <div class="step" data-step="5">
                    <div class="step-icon">5</div>
                    <div class="step-label">Submit</div>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="form-card">
                        <?php if (!empty($success_message)) { ?>
                            <div class="alert alert-success">
                                <i class="fa fa-check-circle"></i> <?php echo htmlspecialchars($success_message, ENT_QUOTES, 'UTF-8'); ?>
                            </div>
                        <?php } elseif (!empty($error_message)) { ?>
                            <div class="alert alert-danger">
                                <i class="fa fa-exclamation-circle"></i> <?php echo htmlspecialchars($error_message, ENT_QUOTES, 'UTF-8'); ?>
                            </div>
                        <?php } ?>

                        <form method="post" action="" enctype="multipart/form-data" id="multi-step-form">
                            <input type="hidden" name="public_audit_application" value="1">

                            <!-- STEP 1: Organization -->
                            <div class="form-step active" id="step-1">
                                <h3 class="form-section-title"><i class="fa fa-building"></i> 1. Organization Information</h3>
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="form-group">
                                            <label>Organization Name <span class="required-label">*</span></label>
                                            <input type="text" name="org_name" class="form-control" required value="<?php echo isset($_POST['org_name']) ? htmlspecialchars($_POST['org_name'], ENT_QUOTES, 'UTF-8') : ''; ?>" placeholder="Enter company legal name">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>GSTIN Number <span class="required-label">*</span></label>
                                            <input type="text" name="gstin" class="form-control" required value="<?php echo isset($_POST['gstin']) ? htmlspecialchars($_POST['gstin'], ENT_QUOTES, 'UTF-8') : ''; ?>" placeholder="15-digit GSTIN">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Contact Person <span class="required-label">*</span></label>
                                            <input type="text" name="contact_person" class="form-control" required value="<?php echo isset($_POST['contact_person']) ? htmlspecialchars($_POST['contact_person'], ENT_QUOTES, 'UTF-8') : ''; ?>" placeholder="Full Name">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Designation</label>
                                            <input type="text" name="contact_designation" class="form-control" value="<?php echo isset($_POST['contact_designation']) ? htmlspecialchars($_POST['contact_designation'], ENT_QUOTES, 'UTF-8') : ''; ?>" placeholder="e.g. CEO, Manager">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Telephone / Mobile <span class="required-label">*</span></label>
                                            <input type="text" name="phone" class="form-control" required value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone'], ENT_QUOTES, 'UTF-8') : ''; ?>" placeholder="+91 ...">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Email ID <span class="required-label">*</span></label>
                                            <input type="email" name="email" class="form-control" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email'], ENT_QUOTES, 'UTF-8') : ''; ?>" placeholder="contact@company.com">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Website</label>
                                            <input type="text" name="website" class="form-control" value="<?php echo isset($_POST['website']) ? htmlspecialchars($_POST['website'], ENT_QUOTES, 'UTF-8') : ''; ?>" placeholder="www.company.com">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Legal Obligations?</label>
                                            <div class="custom-control-group mt-2">
                                                <label class="custom-control"><input type="radio" name="legal_obligations_applicable" value="Yes" <?php echo (isset($_POST['legal_obligations_applicable']) && $_POST['legal_obligations_applicable'] === 'Yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label class="custom-control"><input type="radio" name="legal_obligations_applicable" value="No" <?php echo (isset($_POST['legal_obligations_applicable']) && $_POST['legal_obligations_applicable'] === 'No') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Legal Obligations Details</label>
                                            <textarea name="legal_obligations" class="form-control" rows="2" placeholder="If yes, please specify legal / statutory / regulatory obligations..."><?php echo isset($_POST['legal_obligations']) ? htmlspecialchars($_POST['legal_obligations'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Address of Site to be Audited <span class="required-label">*</span></label>
                                            <textarea name="site_address" class="form-control" rows="3" required placeholder="Complete physical address of the site"><?php echo isset($_POST['site_address']) ? htmlspecialchars($_POST['site_address'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Office Address <span class="required-label">*</span></label>
                                            <textarea name="office_address" class="form-control" rows="3" required placeholder="Registered office address"><?php echo isset($_POST['office_address']) ? htmlspecialchars($_POST['office_address'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- STEP 2: Company & Certification -->
                            <div class="form-step" id="step-2">
                                <h3 class="form-section-title"><i class="fa fa-info-circle"></i> 2. Company & Certification</h3>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Legal Status</label>
                                            <select name="legal_status" class="form-control">
                                                <option value="">Select Status</option>
                                                <option value="Proprietary" <?php echo (isset($_POST['legal_status']) && $_POST['legal_status'] === 'Proprietary') ? 'selected' : ''; ?>>Proprietary</option>
                                                <option value="Partnership" <?php echo (isset($_POST['legal_status']) && $_POST['legal_status'] === 'Partnership') ? 'selected' : ''; ?>>Partnership</option>
                                                <option value="Pvt. Ltd." <?php echo (isset($_POST['legal_status']) && $_POST['legal_status'] === 'Pvt. Ltd.') ? 'selected' : ''; ?>>Pvt. Ltd.</option>
                                                <option value="Limited" <?php echo (isset($_POST['legal_status']) && $_POST['legal_status'] === 'Limited') ? 'selected' : ''; ?>>Limited</option>
                                                <option value="Trust" <?php echo (isset($_POST['legal_status']) && $_POST['legal_status'] === 'Trust') ? 'selected' : ''; ?>>Trust</option>
                                                <option value="Other" <?php echo (isset($_POST['legal_status']) && $_POST['legal_status'] === 'Other') ? 'selected' : ''; ?>>Other</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Branch Offices / Group Companies?</label>
                                            <div class="custom-control-group mt-2">
                                                <label class="custom-control"><input type="radio" name="branch_offices" value="Yes" <?php echo (isset($_POST['branch_offices']) && $_POST['branch_offices'] === 'Yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label class="custom-control"><input type="radio" name="branch_offices" value="No" <?php echo (isset($_POST['branch_offices']) && $_POST['branch_offices'] === 'No') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Branch / Group Details</label>
                                            <input type="text" name="branch_details" class="form-control" value="<?php echo isset($_POST['branch_details']) ? htmlspecialchars($_POST['branch_details'], ENT_QUOTES, 'UTF-8') : ''; ?>" placeholder="Specify sites / branches if any">
                                        </div>
                                    </div>

                                    <div class="col-md-12 mt-4">
                                        <label>Type of Certification Requested</label>
                                        <div class="row">
                                            <?php 
                                            $types = ['First Certification', 'Recertification', 'Extension - Scope', 'Extension - Site', 'Transfer of Certificate (Change of CB)'];
                                            foreach ($types as $type): ?>
                                                <div class="col-md-6">
                                                    <label class="custom-control">
                                                        <input type="checkbox" name="certification_type[]" value="<?php echo $type; ?>" <?php echo (isset($_POST['certification_type']) && is_array($_POST['certification_type']) && in_array($type, $_POST['certification_type'])) ? 'checked' : ''; ?>>
                                                        <?php echo $type; ?>
                                                    </label>
                                                </div>
                                            <?php endforeach; ?>
                                            <div class="col-md-6">
                                                <input type="text" name="certification_type_other" class="form-control mt-2" placeholder="Other (please specify)" value="<?php echo isset($_POST['certification_type_other']) ? htmlspecialchars($_POST['certification_type_other'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-12 mt-4">
                                        <div class="form-group">
                                            <label style="display:flex; justify-content:space-between; align-items:center;">
                                                Standards & Accreditation
                                                <button type="button" class="btn btn-sm btn-app btn-next" id="add-standard-row" style="padding: 4px 12px; font-size: 0.8rem;"><i class="fa fa-plus"></i> Add Row</button>
                                            </label>
                                            <div id="standard-rows">
                                                <?php
                                                $isoOptions = ['ISO 9001', 'ISO 14001', 'ISO 45001', 'ISO 27001'];
                                                $accrOptions = ['NABCB', 'SELF'];
                                                $stdInput = isset($_POST['standard_applied']) && is_array($_POST['standard_applied']) ? $_POST['standard_applied'] : [''];
                                                $accInput = isset($_POST['accreditation_requirement']) && is_array($_POST['accreditation_requirement']) ? $_POST['accreditation_requirement'] : [''];
                                                $rowCount = max(count($stdInput), count($accInput), 1);
                                                for ($i = 0; $i < $rowCount; $i++): 
                                                    $stdVal = isset($stdInput[$i]) ? $stdInput[$i] : '';
                                                    $accVal = isset($accInput[$i]) ? $accInput[$i] : '';
                                                ?>
                                                <div class="row standard-row mb-2">
                                                    <div class="col-md-6">
                                                        <select name="standard_applied[]" class="form-control">
                                                            <option value="">Select Standard</option>
                                                            <?php foreach ($isoOptions as $opt): ?>
                                                                <option value="<?php echo $opt; ?>" <?php echo ($stdVal === $opt) ? 'selected' : ''; ?>><?php echo $opt; ?></option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <select name="accreditation_requirement[]" class="form-control">
                                                            <option value="">Select Accreditation</option>
                                                            <?php foreach ($accrOptions as $opt): ?>
                                                                <option value="<?php echo $opt; ?>" <?php echo ($accVal === $opt) ? 'selected' : ''; ?>><?php echo $opt; ?></option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <?php endfor; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Scope / Activity to be Certified</label>
                                            <textarea name="scope_requirement" class="form-control" rows="3"><?php echo isset($_POST['scope_requirement']) ? htmlspecialchars($_POST['scope_requirement'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- STEP 3: Site & Employees -->
                            <div class="form-step" id="step-3">
                                <h3 class="form-section-title"><i class="fa fa-users"></i> 3. Site & Employee Structure</h3>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Is your organisation multisite?</label>
                                            <div class="custom-control-group mt-2">
                                                <label class="custom-control"><input type="radio" name="multisite" value="Yes" <?php echo (isset($_POST['multisite']) && $_POST['multisite'] === 'Yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label class="custom-control"><input type="radio" name="multisite" value="No" <?php echo (isset($_POST['multisite']) && $_POST['multisite'] === 'No') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Central Functions</label>
                                            <input type="text" name="multisite_functions" class="form-control" value="<?php echo isset($_POST['multisite_functions']) ? htmlspecialchars($_POST['multisite_functions'], ENT_QUOTES, 'UTF-8') : ''; ?>" placeholder="e.g. HR, Marketing, Admin">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Sites to be Covered</label>
                                            <input type="text" name="multisite_sites" class="form-control" value="<?php echo isset($_POST['multisite_sites']) ? htmlspecialchars($_POST['multisite_sites'], ENT_QUOTES, 'UTF-8') : ''; ?>" placeholder="Addresses / Key processes">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Onsite Installation?</label>
                                            <div class="custom-control-group mt-2">
                                                <label class="custom-control"><input type="radio" name="onsite_installation" value="Yes" <?php echo (isset($_POST['onsite_installation']) && $_POST['onsite_installation'] === 'Yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label class="custom-control"><input type="radio" name="onsite_installation" value="No" <?php echo (isset($_POST['onsite_installation']) && $_POST['onsite_installation'] === 'No') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                            <textarea name="onsite_details" class="form-control mt-2" rows="1" placeholder="Specify if yes..."><?php echo isset($_POST['onsite_details']) ? htmlspecialchars($_POST['onsite_details'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Part-Time Personnel?</label>
                                            <div class="custom-control-group mt-2">
                                                <label class="custom-control"><input type="radio" name="part_time_personnel" value="Yes" <?php echo (isset($_POST['part_time_personnel']) && $_POST['part_time_personnel'] === 'Yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label class="custom-control"><input type="radio" name="part_time_personnel" value="No" <?php echo (isset($_POST['part_time_personnel']) && $_POST['part_time_personnel'] === 'No') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                            <input type="text" name="part_time_count" class="form-control mt-2" placeholder="Count if any" value="<?php echo isset($_POST['part_time_count']) ? htmlspecialchars($_POST['part_time_count'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Audit Exclusions?</label>
                                            <div class="custom-control-group mt-2">
                                                <label class="custom-control"><input type="radio" name="employees_excluded" value="Yes" <?php echo (isset($_POST['employees_excluded']) && $_POST['employees_excluded'] === 'Yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label class="custom-control"><input type="radio" name="employees_excluded" value="No" <?php echo (isset($_POST['employees_excluded']) && $_POST['employees_excluded'] === 'No') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                            <textarea name="employees_excluded_details" class="form-control mt-2" rows="1" placeholder="Exclude details..."><?php echo isset($_POST['employees_excluded_details']) ? htmlspecialchars($_POST['employees_excluded_details'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                                        </div>
                                    </div>

                                    <div class="col-md-12 mt-4">
                                        <label>Employee Structure</label>
                                        <div class="table-responsive">
                                            <table class="table table-bordered employee-structure-table" id="employee-structure-table">
                                                <thead class="bg-light">
                                                    <tr>
                                                        <th rowspan="2" class="align-middle">Department</th>
                                                        <th colspan="2" class="text-center">General</th>
                                                        <th colspan="2" class="text-center">Shift I</th>
                                                        <th colspan="2" class="text-center">Shift II</th>
                                                    </tr>
                                                    <tr>
                                                        <th>Per.</th><th>Con.</th>
                                                        <th>Per.</th><th>Con.</th>
                                                        <th>Per.</th><th>Con.</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php 
                                                    $depts = [
                                                        "Top management / Admin",
                                                        "Supervisory staff",
                                                        "Operators",
                                                        "Helpers",
                                                        "Others"
                                                    ];
                                                    foreach($depts as $dept): ?>
                                                    <tr data-dept-label="<?php echo $dept; ?>">
                                                        <td><?php echo $dept; ?></td>
                                                        <td><input type="number" class="form-control emp-input" data-label="Gen-P"></td>
                                                        <td><input type="number" class="form-control emp-input" data-label="Gen-C"></td>
                                                        <td><input type="number" class="form-control emp-input" data-label="S1-P"></td>
                                                        <td><input type="number" class="form-control emp-input" data-label="S1-C"></td>
                                                        <td><input type="number" class="form-control emp-input" data-label="S2-P"></td>
                                                        <td><input type="number" class="form-control emp-input" data-label="S2-C"></td>
                                                    </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                        <textarea name="employee_structure" id="employee_structure_field" style="display:none;"><?php echo isset($_POST['employee_structure']) ? htmlspecialchars($_POST['employee_structure'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                                    </div>
                                </div>
                            </div>

                            <!-- STEP 4: Operations -->
                            <div class="form-step" id="step-4">
                                <h3 class="form-section-title"><i class="fa fa-cogs"></i> 4. Operations & Details</h3>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Organisation Type</label>
                                            <div class="custom-control-group mt-2">
                                                <label class="custom-control"><input type="radio" name="org_type" value="Manufacturer" <?php echo (isset($_POST['org_type']) && $_POST['org_type'] === 'Manufacturer') ? 'checked' : ''; ?>> Mfg.</label>
                                                <label class="custom-control"><input type="radio" name="org_type" value="Service provider" <?php echo (isset($_POST['org_type']) && $_POST['org_type'] === 'Service provider') ? 'checked' : ''; ?>> Service</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Design Responsibility</label>
                                            <select name="design_responsibility" class="form-control">
                                                <option value="">Select Responsibility</option>
                                                <option value="Customer designs" <?php echo (isset($_POST['design_responsibility']) && $_POST['design_responsibility'] === 'Customer designs') ? 'selected' : ''; ?>>Customer designs</option>
                                                <option value="Own designs" <?php echo (isset($_POST['design_responsibility']) && $_POST['design_responsibility'] === 'Own designs') ? 'selected' : ''; ?>>Own designs</option>
                                                <option value="Outsourced" <?php echo (isset($_POST['design_responsibility']) && $_POST['design_responsibility'] === 'Outsourced') ? 'selected' : ''; ?>>Outsourced</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Main Products</label>
                                            <input type="text" name="main_products" class="form-control" value="<?php echo isset($_POST['main_products']) ? htmlspecialchars($_POST['main_products'], ENT_QUOTES, 'UTF-8') : ''; ?>" placeholder="Primary products">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Major Customers</label>
                                            <input type="text" name="major_customers" class="form-control" value="<?php echo isset($_POST['major_customers']) ? htmlspecialchars($_POST['major_customers'], ENT_QUOTES, 'UTF-8') : ''; ?>" placeholder="Key clients">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Main Raw Materials</label>
                                            <input type="text" name="raw_materials" class="form-control" value="<?php echo isset($_POST['raw_materials']) ? htmlspecialchars($_POST['raw_materials'], ENT_QUOTES, 'UTF-8') : ''; ?>" placeholder="Used materials">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Operations Involved</label>
                                            <input type="text" name="operations" class="form-control" value="<?php echo isset($_POST['operations']) ? htmlspecialchars($_POST['operations'], ENT_QUOTES, 'UTF-8') : ''; ?>" placeholder="Process details">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Processes provided by external sources?</label>
                                            <textarea name="external_processes" class="form-control" rows="2" placeholder="Outsourced or external sources..."><?php echo isset($_POST['external_processes']) ? htmlspecialchars($_POST['external_processes'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Consultancy services taken?</label>
                                            <div class="custom-control-group mt-2">
                                                <label class="custom-control"><input type="radio" name="consultancy_services_taken" value="Yes" <?php echo (isset($_POST['consultancy_services_taken']) && $_POST['consultancy_services_taken'] === 'Yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label class="custom-control"><input type="radio" name="consultancy_services_taken" value="No" <?php echo (isset($_POST['consultancy_services_taken']) && $_POST['consultancy_services_taken'] === 'No') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                            <input type="text" name="consultancy_details" class="form-control mt-2" placeholder="By whom and period..." value="<?php echo isset($_POST['consultancy_details']) ? htmlspecialchars($_POST['consultancy_details'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-12 mt-4">
                                        <div class="form-group">
                                            <label>Does the company have other valid certificates?</label>
                                            <div class="custom-control-group">
                                                <label class="custom-control"><input type="radio" name="other_certificates_flag" value="Yes"> Yes</label>
                                                <label class="custom-control"><input type="radio" name="other_certificates_flag" value="No" checked> No</label>
                                            </div>
                                            <div id="other-certificates-details" style="display:none;" class="mt-3">
                                                <table class="table table-bordered table-custom" id="other-certificates-table">
                                                    <thead>
                                                        <tr>
                                                            <th>Body</th><th>Accreditation</th><th>Validity</th><th>Cert No.</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td><input type="text" class="form-control cert-body"></td>
                                                            <td><input type="text" class="form-control cert-accred"></td>
                                                            <td><input type="text" class="form-control cert-valid"></td>
                                                            <td><input type="text" class="form-control cert-number"></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <button type="button" class="btn btn-sm btn-app btn-prev" id="add-certificate-row"><i class="fa fa-plus"></i> Add Another</button>
                                            </div>
                                            <textarea name="other_certificates" id="other_certificates_field" style="display:none;"><?php echo isset($_POST['other_certificates']) ? htmlspecialchars($_POST['other_certificates'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- STEP 5: Submit -->
                            <div class="form-step" id="step-5">
                                <h3 class="form-section-title"><i class="fa fa-check-circle"></i> 5. Finalize & Submit</h3>
                                <div class="note-box">
                                    <p><strong>Important Note:</strong> Initial audit will be conducted in two stages. Stage 2 audit date(s) will be finalised on assessment of Stage 1 audit.</p>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Proposed Audit Month-Year</label>
                                            <input type="text" name="proposed_audit_month" class="form-control" placeholder="MM-YYYY" value="<?php echo isset($_POST['proposed_audit_month']) ? htmlspecialchars($_POST['proposed_audit_month'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>System Implementation Date</label>
                                            <input type="text" name="system_implementation_date" class="form-control" placeholder="DD-MM-YYYY" value="<?php echo isset($_POST['system_implementation_date']) ? htmlspecialchars($_POST['system_implementation_date'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                                        </div>
                                    </div>
                                </div>

                                <div class="signature-box">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group text-left">
                                                <label>Signatory Name <span class="required-label">*</span></label>
                                                <input type="text" name="sign_name" class="form-control" required value="<?php echo isset($_POST['sign_name']) ? htmlspecialchars($_POST['sign_name'], ENT_QUOTES, 'UTF-8') : ''; ?>" placeholder="Full Name">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group text-left">
                                                <label>Designation <span class="required-label">*</span></label>
                                                <input type="text" name="sign_designation" class="form-control" required value="<?php echo isset($_POST['sign_designation']) ? htmlspecialchars($_POST['sign_designation'], ENT_QUOTES, 'UTF-8') : ''; ?>" placeholder="Official Title">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group text-left">
                                                <label>Date <span class="required-label">*</span></label>
                                                <input type="text" name="sign_date" class="form-control" required placeholder="DD-MM-YYYY" value="<?php echo isset($_POST['sign_date']) ? htmlspecialchars($_POST['sign_date'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group mt-4">
                                        <label class="custom-control" style="justify-content:center;">
                                            <input type="checkbox" name="declaration_confirmed" value="1" required <?php echo isset($_POST['declaration_confirmed']) ? 'checked' : ''; ?>>
                                            <span>I declare that all information provided is true and complete. <span class="required-label">*</span></span>
                                        </label>
                                    </div>

                                    <div class="mt-4">
                                        <label>Upload Signature (Image with Stamp) <span class="required-label">*</span></label>
                                        <input type="file" name="sign_image" accept="image/*" class="form-control mt-2" id="sign-image-input" required>
                                        <div class="signature-preview" id="sign-image-preview">
                                            <span class="text-muted">Preview</span>
                                        </div>
                                    </div>
                                </div>

                                <?php if ($recaptchaFrontendEnabled): ?>
                                    <div class="mt-4 d-flex justify-content-center">
                                        <?php if ($recaptchaVersion === 'v2_checkbox'): ?>
                                            <div class="g-recaptcha" data-sitekey="<?php echo htmlspecialchars($recaptchaSiteKey); ?>"></div>
                                        <?php else: ?>
                                            <input type="hidden" name="g-recaptcha-response" id="application-recaptcha-token">
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Navigation Buttons -->
                            <div class="form-nav">
                                <button type="button" class="btn-app btn-prev" id="prev-btn" style="visibility:hidden;"><i class="fa fa-arrow-left"></i> Previous</button>
                                <button type="button" class="btn-app btn-next" id="next-btn">Next <i class="fa fa-arrow-right"></i></button>
                                <button type="submit" class="btn-app submit-btn" id="submit-form-btn" style="display:none;">Submit Application <i class="fa fa-paper-plane"></i></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function() {
            var currentStep = 1;
            var totalSteps = 5;
            var form = document.getElementById('multi-step-form');
            var steps = document.querySelectorAll('.form-step');
            var indicators = document.querySelectorAll('.step');
            var nextBtn = document.getElementById('next-btn');
            var prevBtn = document.getElementById('prev-btn');
            var submitBtn = document.getElementById('submit-form-btn');
            var overlay = document.getElementById('submitOverlay');

            function updateStep(step) {
                steps.forEach(s => s.classList.remove('active'));
                indicators.forEach(i => {
                    i.classList.remove('active');
                    i.classList.remove('completed');
                    var stepNum = parseInt(i.dataset.step);
                    if (stepNum === step) i.classList.add('active');
                    if (stepNum < step) i.classList.add('completed');
                });
                
                document.getElementById('step-' + step).classList.add('active');
                prevBtn.style.visibility = step === 1 ? 'hidden' : 'visible';
                
                if (step === totalSteps) {
                    nextBtn.style.display = 'none';
                    submitBtn.style.display = 'inline-flex';
                } else {
                    nextBtn.style.display = 'inline-flex';
                    submitBtn.style.display = 'none';
                }
                
                window.scrollTo({ top: 150, behavior: 'smooth' });
            }

            nextBtn.addEventListener('click', function() {
                var activeStep = document.getElementById('step-' + currentStep);
                var requireds = activeStep.querySelectorAll('[required]');
                var valid = true;
                
                requireds.forEach(input => {
                    if (input.type === 'checkbox' || input.type === 'radio') {
                        // For simplicity in multi-step, we just check if it's checked if it's the only one
                        // or if it's part of a named group
                    } else if (!input.value.trim()) {
                        input.style.borderColor = 'var(--app-danger)';
                        valid = false;
                    } else {
                        input.style.borderColor = 'var(--app-border)';
                    }
                });

                if (valid && currentStep < totalSteps) {
                    currentStep++;
                    updateStep(currentStep);
                } else if (!valid) {
                    alert('Please fill all required fields marked with *');
                }
            });

            prevBtn.addEventListener('click', function() {
                if (currentStep > 1) {
                    currentStep--;
                    updateStep(currentStep);
                }
            });

            // Handle other info toggle
            var otherFlag = form.querySelectorAll('input[name="other_certificates_flag"]');
            otherFlag.forEach(radio => {
                radio.addEventListener('change', function() {
                    document.getElementById('other-certificates-details').style.display = this.value === 'Yes' ? 'block' : 'none';
                });
            });

            // Dynamic Rows for Standards
            document.getElementById('add-standard-row').addEventListener('click', function() {
                var container = document.getElementById('standard-rows');
                var rows = container.querySelectorAll('.standard-row');
                var newRow = rows[0].cloneNode(true);
                
                // Add remove button if it doesn't exist in clone
                if (!newRow.querySelector('.remove-row')) {
                    var removeBtn = document.createElement('div');
                    removeBtn.className = 'col-12 text-right mt-1';
                    removeBtn.innerHTML = '<button type="button" class="btn btn-sm text-danger remove-row"><i class="fa fa-trash"></i> Remove</button>';
                    newRow.appendChild(removeBtn);
                }
                
                newRow.querySelectorAll('select').forEach(s => s.selectedIndex = 0);
                container.appendChild(newRow);
            });

            document.getElementById('standard-rows').addEventListener('click', function(e) {
                if (e.target.classList.contains('remove-row') || e.target.closest('.remove-row')) {
                    var row = e.target.closest('.standard-row');
                    if (document.querySelectorAll('.standard-row').length > 1) {
                        row.remove();
                    }
                }
            });

            // Other Certificates Add Row
            document.getElementById('add-certificate-row').addEventListener('click', function() {
                var tbody = document.querySelector('#other-certificates-table tbody');
                var row = tbody.querySelector('tr').cloneNode(true);
                row.querySelectorAll('input').forEach(i => i.value = '');
                tbody.appendChild(row);
            });

            // Signature Preview
            var signInput = document.getElementById('sign-image-input');
            if (signInput) {
                signInput.addEventListener('change', function() {
                    var file = this.files[0];
                    if (file) {
                        var reader = new FileReader();
                        reader.onload = function(e) {
                            document.getElementById('sign-image-preview').innerHTML = `<img src="${e.target.result}" style="max-width:100%; max-height:100%;">`;
                        };
                        reader.readAsDataURL(file);
                    }
                });
            }

            form.addEventListener('submit', function(e) {
                // Populate hidden fields
                document.getElementById('employee_structure_field').value = buildEmployeeStructureText();
                document.getElementById('other_certificates_field').value = buildOtherCertificatesText();
                
                if (overlay) {
                    overlay.classList.add('show');
                }
            });

            function buildEmployeeStructureText() {
                var table = document.getElementById('employee-structure-table');
                var lines = [];
                table.querySelectorAll('tbody tr').forEach(row => {
                    var dept = row.dataset.deptLabel;
                    var parts = [];
                    row.querySelectorAll('input.emp-input').forEach(input => {
                        if (input.value) parts.push(input.dataset.label + ': ' + input.value);
                    });
                    if (parts.length) lines.push(dept + ' - ' + parts.join('; '));
                });
                return lines.join('\n');
            }

            function buildOtherCertificatesText() {
                var checkedFlag = form.querySelector('input[name="other_certificates_flag"]:checked');
                var flag = checkedFlag ? checkedFlag.value : 'No';
                if (flag === 'No') return 'Has other valid certificates: No';
                var lines = ['Has other valid certificates: Yes'];
                document.querySelectorAll('#other-certificates-table tbody tr').forEach((row, i) => {
                    var body = row.querySelector('.cert-body').value;
                    if (body) {
                        lines.push(`${i+1}. Body: ${body}; Accred: ${row.querySelector('.cert-accred').value}; Valid: ${row.querySelector('.cert-valid').value}; No: ${row.querySelector('.cert-number').value}`);
                    }
                });
                return lines.join('\n');
            }
        })();
    </script>

</body>
</html>
