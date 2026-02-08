
<?php
require_once './dbConnect.php';

$success_message = '';
$error_message = '';
$applications = [];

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
                        $uploadDir = __DIR__ . '/uploads/signatures';
                        if (!is_dir($uploadDir)) {
                            @mkdir($uploadDir, 0755, true);
                        }
                        if (is_dir($uploadDir) && is_writable($uploadDir)) {
                            $basename = 'sign_' . time() . '_' . mt_rand(1000, 9999) . '.' . $ext;
                            $targetPath = $uploadDir . '/' . $basename;
                            if (@move_uploaded_file($tmpName, $targetPath)) {
                                $sign_image_path = 'uploads/signatures/' . $basename;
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
    <?php include './headSource.php'; ?>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2563eb;
            --primary-dark: #1d4ed8;
            --secondary-color: #64748b;
            --accent-color: #3b82f6;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --error-color: #ef4444;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-400: #9ca3af;
            --gray-500: #6b7280;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --gray-900: #111827;
            --border-radius: 12px;
            --border-radius-lg: 16px;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            color: var(--gray-800);
            line-height: 1.6;
            min-height: 100vh;
        }
        
        /* Header Styling */
        .heading_main h2 {
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-transform: none;
            letter-spacing: -0.025em;
            position: relative;
            display: inline-block;
            padding-bottom: 16px;
        }
        
        .heading_main h2:after {
            content: '';
            position: absolute;
            width: 80px;
            height: 3px;
            background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 2px;
        }
        
        .form-card {
            background: #ffffff;
            border: 1px solid var(--gray-200);
            border-radius: var(--border-radius-lg);
            padding: 40px;
            margin: 24px 0;
            max-width: 100%;
            width: 100%;
            box-shadow: var(--shadow-lg);
            position: relative;
            overflow: hidden;
        }
        
        .form-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
        }
        
        /* 3D Button with Hover Effect */
        .download-btn,
        .submit-btn {
            transition: none;
            box-shadow: none;
        }
        
        .download-btn:hover,
        .download-btn:active,
        .submit-btn:hover,
        .submit-btn:active {
            transform: none;
            box-shadow: none;
            letter-spacing: 1px;
        }
        
        .download-btn::before,
        .download-btn:hover::before {
            opacity: 0;
        }
        
        .download-btn i {
            margin-right: 10px;
            transition: none;
        }
        
        /* Force full-width layout for this form */
        .section > .container {
            max-width: 100% !important;
            width: 100% !important;
            padding-left: 16px !important;
            padding-right: 16px !important;
        }
        
        .container .col-lg-10,
        .container .col-md-10,
        .container .col-sm-12 {
            flex: 0 0 100%;
            max-width: 100%;
        }
        
        /* Form Section Headers */
        .form-section-header {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 24px;
            padding-bottom: 12px;
            border-bottom: 2px solid var(--gray-200);
            position: relative;
        }
        
        .form-section-header::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 60px;
            height: 2px;
            background: var(--primary-color);
        }
        
        /* Form Styling */
        .form-group {
            margin-bottom: 24px;
            position: relative;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--gray-700);
            font-weight: 500;
            font-size: 0.95rem;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid var(--gray-200);
            border-radius: var(--border-radius);
            font-size: 0.95rem;
            transition: all 0.2s ease;
            background: #ffffff;
            color: var(--gray-800);
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
            outline: none;
            transform: translateY(-1px);
        }
        
        .form-control:hover {
            border-color: var(--gray-300);
        }
        
        textarea.form-control {
            resize: vertical;
            min-height: 100px;
        }
        
        select.form-control {
            cursor: pointer;
        }
        
        /* Radio and Checkbox Styling */
        .form-group input[type="radio"],
        .form-group input[type="checkbox"] {
            width: 18px;
            height: 18px;
            margin-right: 8px;
            accent-color: var(--primary-color);
        }
        
        .form-group input[type="radio"]:checked,
        .form-group input[type="checkbox"]:checked {
            accent-color: var(--primary-color);
        }
        
        /* Required field indicator */
        .required-label {
            color: var(--error-color);
            font-weight: 600;
            margin-left: 4px;
        }
        
        /* Remove spinner buttons on number inputs */
        input[type="number"]::-webkit-outer-spin-button,
        input[type="number"]::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        input[type="number"] {
            -moz-appearance: textfield;
        }
        
        /* Signature upload block */
        .signature-upload {
            display: flex;
            flex-direction: column;
            gap: 16px;
            background: var(--gray-50);
            border: 2px dashed var(--gray-300);
            border-radius: var(--border-radius);
            padding: 24px;
            transition: all 0.2s ease;
        }
        
        .signature-upload:hover {
            border-color: var(--primary-color);
            background: rgba(37, 99, 235, 0.02);
        }
        
        .signature-upload-input {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        
        .signature-upload-input input[type="file"] {
            width: 100%;
            border: 2px dashed var(--gray-300);
            padding: 16px;
            border-radius: var(--border-radius);
            background: #ffffff;
            transition: all 0.2s ease;
            cursor: pointer;
        }
        
        .signature-upload-input input[type="file"]:hover {
            border-color: var(--primary-color);
            background: rgba(37, 99, 235, 0.02);
        }
        
        .signature-upload-input small {
            color: var(--gray-500);
            font-size: 0.875rem;
        }
        
        .signature-preview {
            min-height: 140px;
            max-width: 320px;
            border: 2px dashed var(--gray-300);
            border-radius: var(--border-radius);
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            color: var(--gray-400);
            font-size: 0.9rem;
            margin-top: 8px;
            transition: all 0.2s ease;
        }
        
        .signature-preview:hover {
            border-color: var(--gray-400);
        }
        
        #sign-image-preview img {
            max-height: 160px;
            max-width: 260px;
            width: auto;
            height: auto;
            object-fit: contain;
            border-radius: 6px;
        }
        
        /* Submit Button */
        .submit-btn {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: #ffffff;
            border: none;
            padding: 16px 48px;
            border-radius: var(--border-radius);
            font-weight: 600;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: var(--shadow-lg);
            width: 100%;
            max-width: 300px;
            display: block;
            margin: 32px auto 0;
            position: relative;
            overflow: hidden;
        }
        
        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s ease;
        }
        
        .submit-btn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: var(--shadow-xl);
            background: linear-gradient(135deg, var(--primary-dark), var(--primary-color));
        }
        
        .submit-btn:hover:not(:disabled)::before {
            left: 100%;
        }
        
        .submit-btn:active:not(:disabled) {
            transform: translateY(0);
            box-shadow: var(--shadow);
        }
        
        .submit-btn:disabled,
        .submit-btn.disabled {
            opacity: 0.6;
            cursor: not-allowed;
            box-shadow: var(--shadow-sm);
            transform: none;
        }
        
        /* Alert Messages */
        .alert {
            padding: 16px 20px;
            border-radius: var(--border-radius);
            margin-bottom: 24px;
            border: none;
            font-weight: 500;
            box-shadow: var(--shadow-sm);
        }
        
        .alert-success {
            background: linear-gradient(135deg, #d1fae5, #a7f3d0);
            color: #065f46;
            border-left: 4px solid var(--success-color);
        }
        
        .alert-danger {
            background: linear-gradient(135deg, #fee2e2, #fecaca);
            color: #991b1b;
            border-left: 4px solid var(--error-color);
        }
        
        .required-warning {
            text-align: center;
            color: var(--error-color);
            font-weight: 600;
            font-size: 0.95rem;
            margin-top: 12px;
            display: none;
            padding: 12px;
            background: rgba(239, 68, 68, 0.1);
            border-radius: var(--border-radius);
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        /* Submit overlay */
        .submit-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(8px);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 20px;
            color: #ffffff;
            font-weight: 600;
            letter-spacing: 0.025em;
            z-index: 2000;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
        }

        .submit-overlay.show {
            opacity: 1;
            pointer-events: all;
        }

        .loader-ring {
            width: 64px;
            height: 64px;
            border: 4px solid rgba(255,255,255,0.2);
            border-top-color: var(--primary-color);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            box-shadow: 0 0 0 2px rgba(255,255,255,0.1);
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .required-label {
            color: #c53030;
            font-weight: 700;
            margin-left: 4px;
        }
        
        /* Table Styling */
        .table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            background: #ffffff;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
        }
        
        .table th {
            background: var(--gray-50);
            color: var(--gray-700);
            font-weight: 600;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 12px 16px;
            border-bottom: 2px solid var(--gray-200);
        }
        
        .table td {
            padding: 12px 16px;
            border-bottom: 1px solid var(--gray-100);
            vertical-align: middle;
        }
        
        .table tbody tr:hover {
            background: var(--gray-50);
        }
        
        .table-bordered {
            border: 1px solid var(--gray-200);
        }
        
        .table-bordered th,
        .table-bordered td {
            border: 1px solid var(--gray-200);
        }
        
        /* Button Styling */
        .btn {
            padding: 8px 16px;
            border-radius: var(--border-radius);
            font-weight: 500;
            font-size: 0.875rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: all 0.2s ease;
            cursor: pointer;
            border: 1px solid transparent;
        }
        
        .btn-success {
            background: var(--success-color);
            color: #ffffff;
            border-color: var(--success-color);
        }
        
        .btn-success:hover {
            background: #059669;
            border-color: #059669;
            transform: translateY(-1px);
            box-shadow: var(--shadow);
        }
        
        .btn-default {
            background: var(--gray-100);
            color: var(--gray-700);
            border-color: var(--gray-300);
        }
        
        .btn-default:hover {
            background: var(--gray-200);
            border-color: var(--gray-400);
            transform: translateY(-1px);
            box-shadow: var(--shadow-sm);
        }
        
        .btn-sm {
            padding: 6px 12px;
            font-size: 0.8rem;
        }
        
        #add-standard-row {
            margin-left: 12px;
            padding: 8px 16px;
            background: var(--success-color);
            color: #ffffff;
            border: none;
            border-radius: var(--border-radius);
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        #add-standard-row:hover {
            background: #059669;
            transform: translateY(-1px);
            box-shadow: var(--shadow);
        }
        
        /* Note and Info Boxes */
        .note-box {
            background: linear-gradient(135deg, #fef3c7, #fde68a);
            border: 1px solid #f59e0b;
            border-radius: var(--border-radius);
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .note-box p {
            color: #92400e;
            margin-bottom: 8px;
        }
        
        .note-box ul {
            color: #78350f;
        }
        
        .note-box li {
            margin-bottom: 6px;
        }
        
        .signature-info-box {
            background: var(--gray-50);
            border: 1px solid var(--gray-200);
            border-radius: var(--border-radius);
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .declaration-box {
            background: linear-gradient(135deg, #f0f9ff, #e0f2fe);
            border: 1px solid var(--primary-color);
            border-radius: var(--border-radius);
            padding: 24px;
            margin-top: 20px;
        }
        
        .declaration-box label {
            color: var(--gray-700);
        }
        
        /* Employee Structure Table */
        .employee-structure-wrapper {
            background: var(--gray-50);
            border-radius: var(--border-radius);
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .employee-structure-table {
            font-size: 0.875rem;
        }
        
        .employee-structure-table th {
            background: var(--gray-100);
            font-size: 0.8rem;
            padding: 8px 12px;
        }
        
        .employee-structure-table td {
            padding: 8px 12px;
        }
        
        .employee-structure-table input {
            padding: 6px 8px;
            font-size: 0.875rem;
        }
        
        /* Other Certificates */
        .other-certificates-wrapper {
            background: var(--gray-50);
            border-radius: var(--border-radius);
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .other-cert-table {
            font-size: 0.875rem;
        }
        
        .other-cert-table th {
            background: var(--gray-100);
            font-size: 0.8rem;
            padding: 8px 12px;
        }
        
        .other-cert-table td {
            padding: 8px 12px;
        }
        
        .other-cert-table input {
            padding: 6px 8px;
            font-size: 0.875rem;
        }
        
        .add-row-btn {
            margin-top: 12px;
        }
        
        /* PDF Viewer Styling */
        .pdf-container {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin: 30px 0;
            overflow: hidden;
        }
        
        .pdf-container embed {
            width: 100%;
            height: 700px;
            border: none;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        /* Animated Section Headers */
        .section-header {
            text-align: center;
            margin: 50px 0;
            position: relative;
            z-index: 1;
        }
        
        .section-header h2 {
            font-size: 3.5rem;
            font-weight: 800;
            background: linear-gradient(45deg, #fff, #e0e0e0);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 20px;
            position: relative;
            display: inline-block;
            text-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .section-header h2::after {
            content: '';
            position: absolute;
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 2px;
            box-shadow: 0 0 15px var(--primary);
        }
        
        .section-header p {
            color: rgba(255,255,255,0.8);
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto;
            line-height: 1.8;
        }
        
        .section-header h3:after {
            content: '';
            position: absolute;
            width: 50px;
            height: 3px;
            background: linear-gradient(90deg, #2196F3, #00BCD4);
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 2px;
        }
        
        .section-header p {
            color: #666;
            font-size: 1.1rem;
            margin-top: 15px;
        }
        
        .animate-up,
        .animate-float,
        .animate-pulse {
            opacity: 1;
            animation: none;
        }
        
        /* Decorative Elements */
        .decorative-shape,
        .shape-1,
        .shape-2 {
            display: none;
        }
        
        /* Standard rows spacing */
        .standard-row {
            margin-bottom: 16px;
        }
        
        /* Other certificates details */
        #other-certificates-details {
            margin-top: 12px;
        }
        
        /* Card hover effects */
        .text-center.p-4:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
            border-color: var(--primary-color);
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .heading_main h2 {
                font-size: 2rem;
            }
            
            .form-card {
                padding: 24px 20px;
                margin: 16px 0;
            }
            
            .form-section-header {
                font-size: 1.125rem;
                margin-bottom: 20px;
            }
            
            .form-group {
                margin-bottom: 20px;
            }
            
            .submit-btn {
                padding: 14px 32px;
                font-size: 0.95rem;
                max-width: 250px;
            }
            
            .table th,
            .table td {
                padding: 8px 12px;
                font-size: 0.8rem;
            }
            
            .employee-structure-table th,
            .employee-structure-table td {
                padding: 6px 8px;
                font-size: 0.75rem;
            }
            
            .signature-upload {
                padding: 16px;
            }
            
            .signature-preview {
                min-height: 120px;
                max-width: 280px;
            }
        }
        
        @media (max-width: 576px) {
            .heading_main h2 {
                font-size: 1.75rem;
            }
            
            .form-card {
                padding: 20px 16px;
            }
            
            .form-section-header {
                font-size: 1rem;
                margin-bottom: 16px;
            }
            
            .submit-btn {
                padding: 12px 24px;
                font-size: 0.9rem;
                max-width: 200px;
            }
            
            .table {
                font-size: 0.75rem;
            }
            
            .table th,
            .table td {
                padding: 6px 8px;
            }
        }
    </style>
</head>

    <body id="home" data-spy="scroll" data-target="#navbar-wd" data-offset="98">
    <head>
        <?php include './headerSource.php'; ?>
    </head>
    
    <!-- Online Form Header -->
    <div class="section" style="padding: 120px 0 80px; background: linear-gradient(135deg, #1e293b 0%, #334155 50%, #475569 100%); position: relative; overflow: hidden;">
        <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: radial-gradient(circle at 20% 50%, rgba(37, 99, 235, 0.1) 0%, transparent 50%), radial-gradient(circle at 80% 50%, rgba(59, 130, 246, 0.1) 0%, transparent 50%);"></div>
        <div class="container" style="position: relative; z-index: 1;">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div style="text-align: center;">
                        <p style="color: rgba(255,255,255,0.9); font-size: 1.1rem; margin-bottom: 24px; line-height: 1.6; font-weight: 400;">
                            Please fill out the form below to submit your application for certification.
                        </p>
                        <h1 style="color: #fff; font-size: 3rem; font-weight: 700; margin-bottom: 20px; text-transform: none; letter-spacing: -0.025em; position: relative; display: inline-block;">
                            APPLICATION FORM
                            <span style="display: block; width: 80px; height: 3px; background: linear-gradient(90deg, var(--primary-color), var(--accent-color)); margin: 16px auto 0; border-radius: 2px;"></span>
                        </h1>
                        <p style="color: rgba(255,255,255,0.8); font-size: 1.1rem; max-width: 700px; margin: 24px auto 0; line-height: 1.7;">
                            Begin your journey to ISO Certification with our streamlined application process.<br>
                            Fill the form below and take the first step towards excellence.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="section" id="online-application-form" style="padding: 60px 0 80px;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="form-card">
                        <?php if (!empty($success_message)) { ?>
                            <div class="alert alert-success">
                                <?php echo htmlspecialchars($success_message, ENT_QUOTES, 'UTF-8'); ?>
                            </div>
                        <?php } elseif (!empty($error_message)) { ?>
                            <div class="alert alert-danger">
                                <?php echo htmlspecialchars($error_message, ENT_QUOTES, 'UTF-8'); ?>
                            </div>
                        <?php } ?>
                        <form method="post" action="" enctype="multipart/form-data" id="online-application-form-main">
                            <input type="hidden" name="public_audit_application" value="1">
                            <div class="row">
                                <div class="col-md-12">
                                    <h4 class="form-section-header">1. Data of Organisation Applying for Certification</h4>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Organization name <span class="required-label">*</span></label>
                                        <input type="text" name="org_name" class="form-control" required value="<?php echo isset($_POST['org_name']) ? htmlspecialchars($_POST['org_name'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Contact person with designation <span class="required-label">*</span></label>
                                        <input type="text" name="contact_person" class="form-control" required value="<?php echo isset($_POST['contact_person']) ? htmlspecialchars($_POST['contact_person'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Designation</label>
                                        <input type="text" name="contact_designation" class="form-control" value="<?php echo isset($_POST['contact_designation']) ? htmlspecialchars($_POST['contact_designation'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Address of site to be audited <span class="required-label">*</span></label>
                                        <textarea name="site_address" class="form-control" rows="2" required><?php echo isset($_POST['site_address']) ? htmlspecialchars($_POST['site_address'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Office address <span class="required-label">*</span></label>
                                        <textarea name="office_address" class="form-control" rows="2" required><?php echo isset($_POST['office_address']) ? htmlspecialchars($_POST['office_address'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Telephone / Mobile <span class="required-label">*</span></label>
                                        <input type="text" name="phone" class="form-control" required value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>E-Mail Id <span class="required-label">*</span></label>
                                        <input type="email" name="email" class="form-control" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Web-site <span class="required-label">*</span></label>
                                        <input type="text" name="website" class="form-control" required value="<?php echo isset($_POST['website']) ? htmlspecialchars($_POST['website'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>GSTIN Number <span class="required-label">*</span></label>
                                        <input type="text" name="gstin" class="form-control" required value="<?php echo isset($_POST['gstin']) ? htmlspecialchars($_POST['gstin'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <h4 class="form-section-header">2. Company Structure</h4>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Legal status</label>
                                        <select name="legal_status" class="form-control">
                                            <option value="">Select</option>
                                            <option value="Proprietary" <?php echo (isset($_POST['legal_status']) && $_POST['legal_status'] === 'Proprietary') ? 'selected' : ''; ?>>Proprietary</option>
                                            <option value="Partnership" <?php echo (isset($_POST['legal_status']) && $_POST['legal_status'] === 'Partnership') ? 'selected' : ''; ?>>Partnership</option>
                                            <option value="Pvt. Ltd." <?php echo (isset($_POST['legal_status']) && $_POST['legal_status'] === 'Pvt. Ltd.') ? 'selected' : ''; ?>>Pvt. Ltd.</option>
                                            <option value="Limited" <?php echo (isset($_POST['legal_status']) && $_POST['legal_status'] === 'Limited') ? 'selected' : ''; ?>>Limited</option>
                                            <option value="Trust" <?php echo (isset($_POST['legal_status']) && $_POST['legal_status'] === 'Trust') ? 'selected' : ''; ?>>Trust</option>
                                            <option value="Other" <?php echo (isset($_POST['legal_status']) && $_POST['legal_status'] === 'Other') ? 'selected' : ''; ?>>Other</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Branch offices / group companies</label>
                                        <div>
                                            <label style="margin-right:15px;"><input type="radio" name="branch_offices" value="Yes" <?php echo (isset($_POST['branch_offices']) && $_POST['branch_offices'] === 'Yes') ? 'checked' : ''; ?>> Yes</label>
                                            <label><input type="radio" name="branch_offices" value="No" <?php echo (isset($_POST['branch_offices']) && $_POST['branch_offices'] === 'No') ? 'checked' : ''; ?>> No</label>
                                        </div>
                                        <textarea name="branch_details" class="form-control" rows="2" placeholder="If yes, please specify sites / branches."><?php echo isset($_POST['branch_details']) ? htmlspecialchars($_POST['branch_details'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Any legal (statutory and regulatory) obligations applicable to your product / service?</label>
                                        <div>
                                            <label style="margin-right:15px;"><input type="radio" name="legal_obligations_applicable" value="Yes" <?php echo (isset($_POST['legal_obligations_applicable']) && $_POST['legal_obligations_applicable'] === 'Yes') ? 'checked' : ''; ?>> Yes</label>
                                            <label><input type="radio" name="legal_obligations_applicable" value="No" <?php echo (isset($_POST['legal_obligations_applicable']) && $_POST['legal_obligations_applicable'] === 'No') ? 'checked' : ''; ?>> No</label>
                                        </div>
                                        <textarea name="legal_obligations" class="form-control" rows="2" placeholder="If yes, please specify."><?php echo isset($_POST['legal_obligations']) ? htmlspecialchars($_POST['legal_obligations'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <h4 class="form-section-header">3. Certification Requirement</h4>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Type of certification requested</label>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label><input type="checkbox" name="certification_type[]" value="First Certification" <?php echo (isset($_POST['certification_type']) && is_array($_POST['certification_type']) && in_array('First Certification', $_POST['certification_type'])) ? 'checked' : ''; ?>> First Certification</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label><input type="checkbox" name="certification_type[]" value="Recertification" <?php echo (isset($_POST['certification_type']) && is_array($_POST['certification_type']) && in_array('Recertification', $_POST['certification_type'])) ? 'checked' : ''; ?>> Recertification</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label><input type="checkbox" name="certification_type[]" value="Extension - Scope" <?php echo (isset($_POST['certification_type']) && is_array($_POST['certification_type']) && in_array('Extension - Scope', $_POST['certification_type'])) ? 'checked' : ''; ?>> Extension (Scope)</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label><input type="checkbox" name="certification_type[]" value="Extension - Site" <?php echo (isset($_POST['certification_type']) && is_array($_POST['certification_type']) && in_array('Extension - Site', $_POST['certification_type'])) ? 'checked' : ''; ?>> Extension (Site)</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label><input type="checkbox" name="certification_type[]" value="Transfer of Certificate (Change of CB)" <?php echo (isset($_POST['certification_type']) && is_array($_POST['certification_type']) && in_array('Transfer of Certificate (Change of CB)', $_POST['certification_type'])) ? 'checked' : ''; ?>> Transfer of Certificate (Change of CB)</label>
                                            </div>
                                            <div class="col-md-6">
                                                <input type="text" name="certification_type_other" class="form-control" placeholder="Other (please specify)" value="<?php echo isset($_POST['certification_type_other']) ? htmlspecialchars($_POST['certification_type_other'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                                            </div>
                                        </div>
                                    </div>
                                </div>
<?php
    $isoOptions = ['ISO 9001', 'ISO 14001', 'ISO 45001', 'ISO 27001'];
    $accrOptions = ['NABCB', 'SELF'];
    $stdInput = isset($_POST['standard_applied']) && is_array($_POST['standard_applied']) ? $_POST['standard_applied'] : [''];
    $accInput = isset($_POST['accreditation_requirement']) && is_array($_POST['accreditation_requirement']) ? $_POST['accreditation_requirement'] : [''];
    $rowCount = max(count($stdInput), count($accInput), 1);
?>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label style="display:flex; align-items:center; gap:8px;">
                                            <span>Standards & Accreditation</span>
                                            <button type="button" class="btn btn-sm btn-success" id="add-standard-row"><i class="fa fa-plus"></i> Add</button>
                                        </label>
                                        <div id="standard-rows">
                                            <?php for ($i = 0; $i < $rowCount; $i++): 
                                                $stdVal = isset($stdInput[$i]) ? $stdInput[$i] : '';
                                                $accVal = isset($accInput[$i]) ? $accInput[$i] : '';
                                            ?>
                                            <div class="row align-items-end standard-row">
                                                <div class="col-md-6">
                                                    <label>Standard applied for</label>
                                                    <select name="standard_applied[]" class="form-control">
                                                        <option value="">Select</option>
                                                        <?php foreach ($isoOptions as $opt): 
                                                            $sel = ($stdVal === $opt) ? 'selected' : '';
                                                        ?>
                                                            <option value="<?php echo htmlspecialchars($opt, ENT_QUOTES, 'UTF-8'); ?>" <?php echo $sel; ?>><?php echo htmlspecialchars($opt, ENT_QUOTES, 'UTF-8'); ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label>Accreditation requirement</label>
                                                    <select name="accreditation_requirement[]" class="form-control">
                                                        <option value="">Select</option>
                                                        <?php foreach ($accrOptions as $opt): 
                                                            $sel = ($accVal === $opt) ? 'selected' : '';
                                                        ?>
                                                            <option value="<?php echo htmlspecialchars($opt, ENT_QUOTES, 'UTF-8'); ?>" <?php echo $sel; ?>><?php echo htmlspecialchars($opt, ENT_QUOTES, 'UTF-8'); ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <?php endfor; ?>
                                        </div>
                                        <small style="color:#6b7280;">Use Add to include multiple ISO Standards.</small>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Please mention your requirement regarding Scope / Activity to be certified</label>
                                        <textarea name="scope_requirement" class="form-control" rows="3"><?php echo isset($_POST['scope_requirement']) ? htmlspecialchars($_POST['scope_requirement'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <h4 class="form-section-header">4. Multisite Information</h4>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Is your organisation having multisite?</label>
                                        <div>
                                            <label style="margin-right:15px;"><input type="radio" name="multisite" value="Yes" <?php echo (isset($_POST['multisite']) && $_POST['multisite'] === 'Yes') ? 'checked' : ''; ?>> Yes</label>
                                            <label><input type="radio" name="multisite" value="No" <?php echo (isset($_POST['multisite']) && $_POST['multisite'] === 'No') ? 'checked' : ''; ?>> No</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>If yes, what functions are performed centrally?</label>
                                        <textarea name="multisite_functions" class="form-control" rows="2" placeholder="e.g. Marketing, Purchasing, HR, Top Management, etc."><?php echo isset($_POST['multisite_functions']) ? htmlspecialchars($_POST['multisite_functions'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>List all sites to be covered (with address and key processes)</label>
                                        <textarea name="multisite_sites" class="form-control" rows="3" placeholder="Site 1: Address, Processes / Operations&#10;Site 2: Address, Processes / Operations&#10;..."><?php echo isset($_POST['multisite_sites']) ? htmlspecialchars($_POST['multisite_sites'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <h4 class="form-section-header">5. Employee Structure</h4>
                                </div>
                                <div class="col-md-12">
                                    <div class="employee-structure-wrapper">
                                        <p style="font-size: 0.9rem; color: #4b5563; margin-bottom: 8px;">
                                            Please provide approximate number of employees by department and shift, similar to the official form.
                                        </p>
                                        <div class="table-responsive">
                                            <table class="table table-bordered employee-structure-table" id="employee-structure-table">
                                                <thead>
                                                    <tr>
                                                        <th rowspan="2" style="vertical-align: middle; min-width: 180px;">Department</th>
                                                        <th colspan="2" style="text-align: center;">General shift</th>
                                                        <th colspan="2" style="text-align: center;">Shift I</th>
                                                        <th colspan="2" style="text-align: center;">Shift II</th>
                                                        <th colspan="2" style="text-align: center;">Shift III</th>
                                                    </tr>
                                                    <tr>
                                                        <th style="text-align: center;">Permanent</th>
                                                        <th style="text-align: center;">Contract</th>
                                                        <th style="text-align: center;">Per.</th>
                                                        <th style="text-align: center;">Contract</th>
                                                        <th style="text-align: center;">Per.</th>
                                                        <th style="text-align: center;">Contract</th>
                                                        <th style="text-align: center;">Per.</th>
                                                        <th style="text-align: center;">Contract</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr data-dept-label="Top management / Administrative staff">
                                                        <td>Top management, Administrative staff (Marketing, HR, Purchase, Design, etc.)</td>
                                                        <td><input type="number" min="0" class="form-control emp-input" data-label="General shift - Permanent"></td>
                                                        <td><input type="number" min="0" class="form-control emp-input" data-label="General shift - Contract"></td>
                                                        <td><input type="number" min="0" class="form-control emp-input" data-label="Shift I - Permanent"></td>
                                                        <td><input type="number" min="0" class="form-control emp-input" data-label="Shift I - Contract"></td>
                                                        <td><input type="number" min="0" class="form-control emp-input" data-label="Shift II - Permanent"></td>
                                                        <td><input type="number" min="0" class="form-control emp-input" data-label="Shift II - Contract"></td>
                                                        <td><input type="number" min="0" class="form-control emp-input" data-label="Shift III - Permanent"></td>
                                                        <td><input type="number" min="0" class="form-control emp-input" data-label="Shift III - Contract"></td>
                                                    </tr>
                                                    <tr data-dept-label="Management / Supervisory staff">
                                                        <td>Management and Supervisory staff</td>
                                                        <td><input type="number" min="0" class="form-control emp-input" data-label="General shift - Permanent"></td>
                                                        <td><input type="number" min="0" class="form-control emp-input" data-label="General shift - Contract"></td>
                                                        <td><input type="number" min="0" class="form-control emp-input" data-label="Shift I - Permanent"></td>
                                                        <td><input type="number" min="0" class="form-control emp-input" data-label="Shift I - Contract"></td>
                                                        <td><input type="number" min="0" class="form-control emp-input" data-label="Shift II - Permanent"></td>
                                                        <td><input type="number" min="0" class="form-control emp-input" data-label="Shift II - Contract"></td>
                                                        <td><input type="number" min="0" class="form-control emp-input" data-label="Shift III - Permanent"></td>
                                                        <td><input type="number" min="0" class="form-control emp-input" data-label="Shift III - Contract"></td>
                                                    </tr>
                                                    <tr data-dept-label="Operators">
                                                        <td>Operators</td>
                                                        <td><input type="number" min="0" class="form-control emp-input" data-label="General shift - Permanent"></td>
                                                        <td><input type="number" min="0" class="form-control emp-input" data-label="General shift - Contract"></td>
                                                        <td><input type="number" min="0" class="form-control emp-input" data-label="Shift I - Permanent"></td>
                                                        <td><input type="number" min="0" class="form-control emp-input" data-label="Shift I - Contract"></td>
                                                        <td><input type="number" min="0" class="form-control emp-input" data-label="Shift II - Permanent"></td>
                                                        <td><input type="number" min="0" class="form-control emp-input" data-label="Shift II - Contract"></td>
                                                        <td><input type="number" min="0" class="form-control emp-input" data-label="Shift III - Permanent"></td>
                                                        <td><input type="number" min="0" class="form-control emp-input" data-label="Shift III - Contract"></td>
                                                    </tr>
                                                    <tr data-dept-label="Helpers">
                                                        <td>Helpers</td>
                                                        <td><input type="number" min="0" class="form-control emp-input" data-label="General shift - Permanent"></td>
                                                        <td><input type="number" min="0" class="form-control emp-input" data-label="General shift - Contract"></td>
                                                        <td><input type="number" min="0" class="form-control emp-input" data-label="Shift I - Permanent"></td>
                                                        <td><input type="number" min="0" class="form-control emp-input" data-label="Shift I - Contract"></td>
                                                        <td><input type="number" min="0" class="form-control emp-input" data-label="Shift II - Permanent"></td>
                                                        <td><input type="number" min="0" class="form-control emp-input" data-label="Shift II - Contract"></td>
                                                        <td><input type="number" min="0" class="form-control emp-input" data-label="Shift III - Permanent"></td>
                                                        <td><input type="number" min="0" class="form-control emp-input" data-label="Shift III - Contract"></td>
                                                    </tr>
                                                    <tr data-dept-label="Others (if any)">
                                                        <td>Others (if any)</td>
                                                        <td><input type="number" min="0" class="form-control emp-input" data-label="General shift - Permanent"></td>
                                                        <td><input type="number" min="0" class="form-control emp-input" data-label="General shift - Contract"></td>
                                                        <td><input type="number" min="0" class="form-control emp-input" data-label="Shift I - Permanent"></td>
                                                        <td><input type="number" min="0" class="form-control emp-input" data-label="Shift I - Contract"></td>
                                                        <td><input type="number" min="0" class="form-control emp-input" data-label="Shift II - Permanent"></td>
                                                        <td><input type="number" min="0" class="form-control emp-input" data-label="Shift II - Contract"></td>
                                                        <td><input type="number" min="0" class="form-control emp-input" data-label="Shift III - Permanent"></td>
                                                        <td><input type="number" min="0" class="form-control emp-input" data-label="Shift III - Contract"></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <small style="font-size: 0.8rem; color: #6b7280;">You may provide approximate values. Detailed annexures can be attached separately if required.</small>
                                        <textarea name="employee_structure" id="employee_structure_field" style="display:none;"><?php echo isset($_POST['employee_structure']) ? htmlspecialchars($_POST['employee_structure'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Onsite installation work / operational yards / temporary sites?</label>
                                        <div>
                                            <label style="margin-right:15px;"><input type="radio" name="onsite_installation" value="Yes" <?php echo (isset($_POST['onsite_installation']) && $_POST['onsite_installation'] === 'Yes') ? 'checked' : ''; ?>> Yes</label>
                                            <label><input type="radio" name="onsite_installation" value="No" <?php echo (isset($_POST['onsite_installation']) && $_POST['onsite_installation'] === 'No') ? 'checked' : ''; ?>> No</label>
                                        </div>
                                        <textarea name="onsite_details" class="form-control" rows="2" placeholder="If yes, please explain."><?php echo isset($_POST['onsite_details']) ? htmlspecialchars($_POST['onsite_details'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Any part time personnel?</label>
                                        <div>
                                            <label style="margin-right:15px;"><input type="radio" name="part_time_personnel" value="Yes" <?php echo (isset($_POST['part_time_personnel']) && $_POST['part_time_personnel'] === 'Yes') ? 'checked' : ''; ?>> Yes</label>
                                            <label><input type="radio" name="part_time_personnel" value="No" <?php echo (isset($_POST['part_time_personnel']) && $_POST['part_time_personnel'] === 'No') ? 'checked' : ''; ?>> No</label>
                                        </div>
                                        <input type="text" name="part_time_count" class="form-control" placeholder="If yes, number of personnel" value="<?php echo isset($_POST['part_time_count']) ? htmlspecialchars($_POST['part_time_count'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Are there any employees excluded from audit scope?</label>
                                        <div>
                                            <label style="margin-right:15px;"><input type="radio" name="employees_excluded" value="Yes" <?php echo (isset($_POST['employees_excluded']) && $_POST['employees_excluded'] === 'Yes') ? 'checked' : ''; ?>> Yes</label>
                                            <label><input type="radio" name="employees_excluded" value="No" <?php echo (isset($_POST['employees_excluded']) && $_POST['employees_excluded'] === 'No') ? 'checked' : ''; ?>> No</label>
                                        </div>
                                        <textarea name="employees_excluded_details" class="form-control" rows="2" placeholder="If yes, please explain."><?php echo isset($_POST['employees_excluded_details']) ? htmlspecialchars($_POST['employees_excluded_details'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <h4 class="form-section-header">6. Describe your organisation</h4>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Organisation type</label>
                                        <div>
                                            <label style="margin-right:15px;"><input type="radio" name="org_type" value="Manufacturer" <?php echo (isset($_POST['org_type']) && $_POST['org_type'] === 'Manufacturer') ? 'checked' : ''; ?>> Manufacturer</label>
                                            <label><input type="radio" name="org_type" value="Service provider" <?php echo (isset($_POST['org_type']) && $_POST['org_type'] === 'Service provider') ? 'checked' : ''; ?>> Service provider</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Major customers</label>
                                        <textarea name="major_customers" class="form-control" rows="2"><?php echo isset($_POST['major_customers']) ? htmlspecialchars($_POST['major_customers'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Main products</label>
                                        <textarea name="main_products" class="form-control" rows="2"><?php echo isset($_POST['main_products']) ? htmlspecialchars($_POST['main_products'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Main raw materials used or processed</label>
                                        <textarea name="raw_materials" class="form-control" rows="2"><?php echo isset($_POST['raw_materials']) ? htmlspecialchars($_POST['raw_materials'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Operations involved in the service / manufacturing of your product</label>
                                        <textarea name="operations" class="form-control" rows="3"><?php echo isset($_POST['operations']) ? htmlspecialchars($_POST['operations'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Processes provided by external sources related to the product / service</label>
                                        <textarea name="external_processes" class="form-control" rows="3"><?php echo isset($_POST['external_processes']) ? htmlspecialchars($_POST['external_processes'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Who designs the products / services that you provide to your customers?</label>
                                        <select name="design_responsibility" class="form-control">
                                            <option value="">Select</option>
                                            <option value="We manufacture as per customer designs" <?php echo (isset($_POST['design_responsibility']) && $_POST['design_responsibility'] === 'We manufacture as per customer designs') ? 'selected' : ''; ?>>We manufacture the product as per customers provided designs and specification.</option>
                                            <option value="We design our own products" <?php echo (isset($_POST['design_responsibility']) && $_POST['design_responsibility'] === 'We design our own products') ? 'selected' : ''; ?>>We design our own products.</option>
                                            <option value="Design at another site" <?php echo (isset($_POST['design_responsibility']) && $_POST['design_responsibility'] === 'Design at another site') ? 'selected' : ''; ?>>We design products at another site and produce at the site to be certified.</option>
                                            <option value="Outsourced design" <?php echo (isset($_POST['design_responsibility']) && $_POST['design_responsibility'] === 'Outsourced design') ? 'selected' : ''; ?>>We outsource design activities to external providers / subcontractors.</option>
                                            <option value="Distributor of other company products" <?php echo (isset($_POST['design_responsibility']) && $_POST['design_responsibility'] === 'Distributor of other company products') ? 'selected' : ''; ?>>We are a distributor of products that are designed and manufactured by another company.</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <h4 class="form-section-header">7. Other information</h4>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Date of system implementation</label>
                                        <input type="text" name="system_implementation_date" class="form-control" placeholder="dd-mm-yyyy" value="<?php echo isset($_POST['system_implementation_date']) ? htmlspecialchars($_POST['system_implementation_date'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Proposed month-year to conduct the audit</label>
                                        <input type="text" name="proposed_audit_month" class="form-control" placeholder="MM-YYYY" value="<?php echo isset($_POST['proposed_audit_month']) ? htmlspecialchars($_POST['proposed_audit_month'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Have any management system consultancy services been taken?</label>
                                        <div>
                                            <label style="margin-right:15px;"><input type="radio" name="consultancy_services_taken" value="Yes" <?php echo (isset($_POST['consultancy_services_taken']) && $_POST['consultancy_services_taken'] === 'Yes') ? 'checked' : ''; ?>> Yes</label>
                                            <label><input type="radio" name="consultancy_services_taken" value="No" <?php echo (isset($_POST['consultancy_services_taken']) && $_POST['consultancy_services_taken'] === 'No') ? 'checked' : ''; ?>> No</label>
                                        </div>
                                        <textarea name="consultancy_details" class="form-control" rows="2" placeholder="If yes, by whom and period of services."><?php echo isset($_POST['consultancy_details']) ? htmlspecialchars($_POST['consultancy_details'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="other-certificates-wrapper">
                                        <div class="form-group">
                                            <label style="display:block; margin-bottom:6px;">Does the company have any other valid certificate(s)?</label>
                                            <label style="margin-right:15px; font-weight: 500;"><input type="radio" name="other_certificates_flag" value="Yes"> Yes</label>
                                            <label style="font-weight: 500;"><input type="radio" name="other_certificates_flag" value="No" checked> No</label>
                                        </div>
                                        <div id="other-certificates-details" style="display:none; margin-top: 8px;">
                                            <p style="font-size: 0.9rem; color: #4b5563; margin-bottom: 6px;">If yes, please list below:</p>
                                            <div class="table-responsive">
                                                <table class="table table-bordered other-cert-table" id="other-certificates-table">
                                                    <thead>
                                                        <tr>
                                                            <th style="width: 40px;">Sr.</th>
                                                            <th>Certification body</th>
                                                            <th>Accreditation</th>
                                                            <th>Validity until</th>
                                                            <th>Certificate(s) number</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td class="text-center">1.</td>
                                                            <td><input type="text" class="form-control cert-body"></td>
                                                            <td><input type="text" class="form-control cert-accred"></td>
                                                            <td><input type="text" class="form-control cert-valid"></td>
                                                            <td><input type="text" class="form-control cert-number"></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="text-center">2.</td>
                                                            <td><input type="text" class="form-control cert-body"></td>
                                                            <td><input type="text" class="form-control cert-accred"></td>
                                                            <td><input type="text" class="form-control cert-valid"></td>
                                                            <td><input type="text" class="form-control cert-number"></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <button type="button" class="btn btn-default btn-sm add-row-btn" id="add-certificate-row"><i class="fa fa-plus"></i> Add another certificate</button>
                                        </div>
                                        <textarea name="other_certificates" id="other_certificates_field" style="display:none;"><?php echo isset($_POST['other_certificates']) ? htmlspecialchars($_POST['other_certificates'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                                    </div>
                                </div>
                                <div class="col-md-12" style="margin-top: 20px;">
                                    <div class="row">
                                        <div class="col-md-7">
                                            <div class="note-box">
                                                <p style="font-weight: 600; margin-bottom: 6px;">Note –</p>
                                                <ul style="padding-left: 18px; margin: 0; font-size: 0.9rem; color: #4b5563;">
                                                    <li style="margin-bottom: 4px;">Initial audit will be conducted in two stages. Stage 2 audit date(s) will be finalised on assessment of Stage 1 audit.</li>
                                                    <li>If available, please attach process flow diagram, organisation brochure and any customer specific requirements.</li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="col-md-5">
                                            <div class="signature-info-box">
                                                <div class="form-group">
                                                    <label>Name</label>
                                                    <input type="text" name="sign_name" class="form-control" required value="<?php echo isset($_POST['sign_name']) ? htmlspecialchars($_POST['sign_name'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                                                </div>
                                                <div class="form-group">
                                                    <label>Designation <span class="required-label">*</span></label>
                                                    <input type="text" name="sign_designation" class="form-control" required value="<?php echo isset($_POST['sign_designation']) ? htmlspecialchars($_POST['sign_designation'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                                                </div>
                                                <div class="form-group">
                                                    <label>Date <span class="required-label">*</span></label>
                                                    <input type="text" name="sign_date" class="form-control" placeholder="dd-mm-yyyy" required value="<?php echo isset($_POST['sign_date']) ? htmlspecialchars($_POST['sign_date'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="declaration-box">
                                        <div class="form-group">
                                            <label style="display:flex; align-items:flex-start; gap:8px; font-weight: 500;">
                                                <input type="checkbox" name="declaration_confirmed" value="1" required style="margin-top: 4px;" <?php echo isset($_POST['declaration_confirmed']) ? 'checked' : ''; ?>>
                                                <span style="font-size: 0.9rem; color: #111827;">I hereby declare that the information provided above is true, correct and complete and that we agree to abide by the applicable certification requirements of A.I.T.F. Management Certification Limited. <span class="required-label">*</span></span>
                                            </label>
                                        </div>
                                        <div class="signature-upload">
                                            <div class="signature-upload-input">
                                                <label style="font-weight: 600; font-size: 0.9rem;">Sign with duly stamped (upload image) <span class="required-label">*</span></label>
                                                <input type="file" name="sign_image" accept="image/*" class="form-control" id="sign-image-input" required>
                                                <small style="font-size: 0.8rem; color: #6b7280;">Accepted formats: JPG, PNG. Max size approx. 2 MB.</small>
                                            </div>
                                            <div class="signature-preview" id="sign-image-preview">
                                                <span style="font-size: 0.8rem; color: #9ca3af;">Signature preview will appear here.</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12" id="submit-area">
                                    <div id="required-warning" class="required-warning">Important fields are missing.</div>
                                    <button type="submit" class="submit-btn">Submit Application</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <style>
        /* Ensure body and html take full width */
        html, body {
            width: 100%;
            overflow-x: hidden;
        }
        
        /* Make sure all sections are full width */
        .section {
            width: 100%;
            float: left;
        }
        
        /* Force footer to be full width and override any parent styles */
        .footer-box {
            width: 100vw !important;
            max-width: 100vw !important;
            margin: 0 !important;
            padding: 60px 0 0 !important;
            position: relative;
            left: 50%;
            right: 50%;
            margin-left: -50vw !important;
            margin-right: -50vw !important;
        }
        
        /* Ensure full width sections */
        .section {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        
        .section > .container {
            max-width: 100% !important;
            width: 100% !important;
            padding: 0 15px !important;
            margin: 0 auto !important;
        }
        
        /* Ensure footer container takes full width */
        .footer-box .container {
            max-width: 1200px !important;
            margin: 0 auto !important;
            padding: 0 15px !important;
            width: 100% !important;
        }
        
        @keyframes rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
    </style>

    <!-- Main Content Section - Full Width -->
    <div class="section margin-top_50" style="padding: 80px 0; width: 100%;">
        <div class="container" style="max-width: 100%; width: 100%; padding: 0 15px;">
            <div class="row justify-content-center" style="margin: 0 auto; max-width: 1200px; width: 100%;">
                <div class="col-12">
                    <div class="form-card" style="background: #ffffff; border: 1px solid var(--gray-200); border-radius: var(--border-radius-lg); padding: 48px; width: 100%; box-shadow: var(--shadow-lg);">
                        <h3 class="text-center mb-4" style="color: var(--gray-800); font-size: 2rem; font-weight: 600; margin-bottom: 16px;">ISO Certification Application</h3>
                        <p class="text-center" style="color: var(--gray-600); font-size: 1.05rem; line-height: 1.7; max-width: 800px; margin: 0 auto 40px;">
                           Our dedicated team is available to support you at every stage of the ISO certification process.
If you are completing the application offline, please download our Audit Application Form. After filling it out, submit the form through our portal or email it to our support team for further assistance.
                        </p>
                        
                        
                        <div class="row mt-5">
                            <div class="col-md-4 mb-4">
                                <a href="contactUS.php" style="text-decoration: none; display: block; height: 100%;">
                                    <div class="text-center p-4" style="background: #ffffff; border-radius: var(--border-radius); height: 100%; transition: all 0.3s ease; border: 1px solid var(--gray-200); box-shadow: var(--shadow-sm); position: relative; overflow: hidden;">
                                        <div style="position: absolute; top: 0; left: 0; right: 0; height: 3px; background: linear-gradient(90deg, var(--primary-color), var(--accent-color));"></div>
                                        <div style="width: 64px; height: 64px; background: linear-gradient(135deg, var(--primary-color), var(--accent-color)); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; transition: all 0.3s ease; box-shadow: var(--shadow);">
                                            <i class="fa fa-phone" style="font-size: 1.5rem; color: white;"></i>
                                        </div>
                                        <h5 style="color: var(--gray-800); font-weight: 600; margin-bottom: 12px;">Need Help?</h5>
                                        <p style="color: var(--gray-600); font-size: 0.95rem; margin-bottom: 0;">Contact our support team for any questions about the application process.</p>
                                    </div>
                                </a>
                            </div>
                            
                            <div class="col-md-4 mb-4">
                                <a href="contactUS.php" style="text-decoration: none; display: block; height: 100%;">
                                   <div class="text-center p-4" style="background: #ffffff; border-radius: var(--border-radius); height: 100%; border: 1px solid var(--gray-200); box-shadow: var(--shadow-sm); position: relative; overflow: hidden; transition: all 0.3s ease;">
                                        <div style="position: absolute; top: 0; left: 0; right: 0; height: 3px; background: linear-gradient(90deg, var(--primary-color), var(--accent-color));"></div>
                                        <div style="width: 64px; height: 64px; background: linear-gradient(135deg, var(--primary-color), var(--accent-color)); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; transition: all 0.3s ease; box-shadow: var(--shadow);">
                                            <i class="fa fa-clock-o" style="font-size: 1.5rem; color: white;"></i>
                                        </div>
                                        <h5 style="color: var(--gray-800); font-weight: 600; margin-bottom: 12px;">Processing Time</h5>
                                        <p style="color: var(--gray-600); font-size: 0.95rem; margin-bottom: 0;">Applications are typically processed within 2-3 business days of submission.</p>
                                    </div>
                                </a>
                            </div>
                            
                            <div class="col-md-4 mb-4">
                                <a href="contactUS.php" style="text-decoration: none; display: block; height: 100%;">
                                   <div class="text-center p-4" style="background: #ffffff; border-radius: var(--border-radius); height: 100%; border: 1px solid var(--gray-200); box-shadow: var(--shadow-sm); position: relative; overflow: hidden; transition: all 0.3s ease;">
                                        <div style="position: absolute; top: 0; left: 0; right: 0; height: 3px; background: linear-gradient(90deg, var(--primary-color), var(--accent-color));"></div>
                                        <div style="width: 64px; height: 64px; background: linear-gradient(135deg, var(--primary-color), var(--accent-color)); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; transition: all 0.3s ease; box-shadow: var(--shadow);">
                                            <i class="fa fa-envelope" style="font-size: 1.5rem; color: white;"></i>
                                        </div>
                                        <h5 style="color: var(--gray-800); font-weight: 600; margin-bottom: 12px;">Email Support</h5>
                                        <p style="color: var(--gray-600); font-size: 0.95rem; margin-bottom: 0;">Send your completed forms to: <a href="mailto:aitfindia@gmail.com" style="color: var(--primary-color); text-decoration: none; font-weight: 500;">varklyglobal@gmail.com</a></p>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Full Width Footer Wrapper -->
    <div style="width: 100vw; margin-left: calc(50% - 50vw); overflow-x: hidden;">
        <?php include './footer.php'; ?>
    </div>
    <div class="submit-overlay" id="submitOverlay" aria-live="polite" aria-busy="true">
        <div class="loader-ring" aria-hidden="true"></div>
        <div>Submitting your application to AITF...</div>
    </div>

    <script>
        (function () {
            var form = document.getElementById('online-application-form-main');
            if (!form) return;

            var declarationCheckbox = form.querySelector('input[name="declaration_confirmed"]');
            var submitBtn = form.querySelector('.submit-btn');
            var requiredWarning = document.getElementById('required-warning');
            var requiredFields = form.querySelectorAll('[required]');
            var submitArea = document.getElementById('submit-area');
            var standardRows = document.getElementById('standard-rows');
            var addStandardRowBtn = document.getElementById('add-standard-row');

            function buildEmployeeStructureText() {
                var table = document.getElementById('employee-structure-table');
                if (!table) return '';
                var lines = [];
                var rows = table.querySelectorAll('tbody tr');
                for (var i = 0; i < rows.length; i++) {
                    var row = rows[i];
                    var dept = row.getAttribute('data-dept-label') || '';
                    var inputs = row.querySelectorAll('input.emp-input');
                    var parts = [];
                    for (var j = 0; j < inputs.length; j++) {
                        var input = inputs[j];
                        var val = (input.value || '').trim();
                        if (!val) continue;
                        var label = input.getAttribute('data-label') || '';
                        parts.push(label + ': ' + val);
                    }
                    if (dept && parts.length) {
                        lines.push(dept + ' - ' + parts.join('; '));
                    }
                }
                return lines.join('\n');
            }

            function buildOtherCertificatesText() {
                var flagYes = form.querySelector('input[name="other_certificates_flag"][value="Yes"]');
                var flagNo = form.querySelector('input[name="other_certificates_flag"][value="No"]');
                var hasCertificates = flagYes && flagYes.checked;
                var lines = [];
                if (hasCertificates) {
                    lines.push('Has other valid certificates: Yes');
                    var table = document.getElementById('other-certificates-table');
                    if (table) {
                        var rows = table.querySelectorAll('tbody tr');
                        var index = 1;
                        for (var i = 0; i < rows.length; i++) {
                            var row = rows[i];
                            var bodyInput = row.querySelector('.cert-body');
                            var accredInput = row.querySelector('.cert-accred');
                            var validInput = row.querySelector('.cert-valid');
                            var numberInput = row.querySelector('.cert-number');
                            var body = bodyInput && bodyInput.value ? bodyInput.value.trim() : '';
                            var accred = accredInput && accredInput.value ? accredInput.value.trim() : '';
                            var valid = validInput && validInput.value ? validInput.value.trim() : '';
                            var number = numberInput && numberInput.value ? numberInput.value.trim() : '';
                            if (!body && !accred && !valid && !number) {
                                continue;
                            }
                            var line = index + '. Certification body: ' + body + '; Accreditation: ' + accred + '; Validity until: ' + valid + '; Certificate number: ' + number;
                            lines.push(line);
                            index++;
                        }
                    }
                } else if (flagNo && flagNo.checked) {
                    lines.push('Has other valid certificates: No');
                }
                return lines.join('\n');
            }

            function populateEmployeeStructureFromText() {
                var empField = document.getElementById('employee_structure_field');
                var table = document.getElementById('employee-structure-table');
                if (!empField || !table) return;
                var raw = (empField.value || '').trim();
                if (!raw) return;
                var lines = raw.split(/\r?\n/);
                for (var i = 0; i < lines.length; i++) {
                    var line = lines[i].trim();
                    if (!line) continue;
                    var parts = line.split(' - ');
                    if (parts.length < 2) continue;
                    var dept = parts[0].trim();
                    var rest = parts[1].trim();
                    var row = table.querySelector('tbody tr[data-dept-label="' + dept.replace(/"/g, '\\"') + '"]');
                    if (!row) continue;
                    var items = rest.split(';');
                    for (var j = 0; j < items.length; j++) {
                        var item = items[j].trim();
                        if (!item) continue;
                        var pair = item.split(':');
                        if (pair.length < 2) continue;
                        var label = pair[0].trim();
                        var value = pair.slice(1).join(':').trim();
                        if (!value) continue;
                        var selector = 'input.emp-input[data-label="' + label.replace(/"/g, '\\"') + '"]';
                        var input = row.querySelector(selector);
                        if (input) {
                            input.value = value;
                        }
                    }
                }
            }

            function populateOtherCertificatesFromText() {
                var otherField = document.getElementById('other_certificates_field');
                var table = document.getElementById('other-certificates-table');
                var addRowBtn = document.getElementById('add-certificate-row');
                if (!otherField || !table) return;
                var raw = (otherField.value || '').trim();
                if (!raw) return;
                var lines = raw.split(/\r?\n/);
                var hasFlag = null;
                var certs = [];
                for (var i = 0; i < lines.length; i++) {
                    var line = lines[i].trim();
                    if (!line) continue;
                    if (line.indexOf('Has other valid certificates:') === 0) {
                        hasFlag = line.substring('Has other valid certificates:'.length).trim();
                        continue;
                    }
                    var withoutIndex = line.replace(/^\d+\.\s*/, '');
                    var parts = withoutIndex.split(';');
                    var rowObj = { body: '', accred: '', valid: '', number: '' };
                    for (var j = 0; j < parts.length; j++) {
                        var part = parts[j].trim();
                        if (!part) continue;
                        var pair = part.split(':');
                        if (pair.length < 2) continue;
                        var label = pair[0].trim();
                        var value = pair.slice(1).join(':').trim();
                        switch (label) {
                            case 'Certification body':
                                rowObj.body = value;
                                break;
                            case 'Accreditation':
                                rowObj.accred = value;
                                break;
                            case 'Validity until':
                                rowObj.valid = value;
                                break;
                            case 'Certificate number':
                            case 'Certificate(s) number':
                                rowObj.number = value;
                                break;
                            default:
                                break;
                        }
                    }
                    if (rowObj.body || rowObj.accred || rowObj.valid || rowObj.number) {
                        certs.push(rowObj);
                    }
                }

                if (hasFlag) {
                    var yesRadio = form.querySelector('input[name="other_certificates_flag"][value="Yes"]');
                    var noRadio = form.querySelector('input[name="other_certificates_flag"][value="No"]');
                    if (/^yes$/i.test(hasFlag) && yesRadio) {
                        yesRadio.checked = true;
                    } else if (noRadio) {
                        noRadio.checked = true;
                    }
                }

                toggleOtherCertificatesDetails();

                if (!certs.length) return;
                var tbody = table.querySelector('tbody');
                if (!tbody) return;
                var rows = tbody.querySelectorAll('tr');
                while (rows.length < certs.length && addRowBtn) {
                    addRowBtn.click();
                    rows = tbody.querySelectorAll('tr');
                }
                rows = tbody.querySelectorAll('tr');
                for (var k = 0; k < certs.length && k < rows.length; k++) {
                    var rRow = rows[k];
                    var c = certs[k];
                    var bodyInput = rRow.querySelector('.cert-body');
                    var accredInput = rRow.querySelector('.cert-accred');
                    var validInput = rRow.querySelector('.cert-valid');
                    var numberInput = rRow.querySelector('.cert-number');
                    if (bodyInput) bodyInput.value = c.body || '';
                    if (accredInput) accredInput.value = c.accred || '';
                    if (validInput) validInput.value = c.valid || '';
                    if (numberInput) numberInput.value = c.number || '';
                }
            }

            function toggleOtherCertificatesDetails() {
                var details = document.getElementById('other-certificates-details');
                if (!details) return;
                var yesRadio = form.querySelector('input[name="other_certificates_flag"][value="Yes"]');
                details.style.display = (yesRadio && yesRadio.checked) ? 'block' : 'none';
            }

            var flagRadios = form.querySelectorAll('input[name="other_certificates_flag"]');
            for (var r = 0; r < flagRadios.length; r++) {
                flagRadios[r].addEventListener('change', toggleOtherCertificatesDetails);
            }
            toggleOtherCertificatesDetails();

            // Populate tables from existing hidden text when form reloads (e.g. after validation error)
            populateEmployeeStructureFromText();
            populateOtherCertificatesFromText();

            var addRowBtn = document.getElementById('add-certificate-row');
            if (addRowBtn) {
                addRowBtn.addEventListener('click', function () {
                    var table = document.getElementById('other-certificates-table');
                    if (!table) return;
                    var tbody = table.querySelector('tbody');
                    if (!tbody) return;
                    var rows = tbody.querySelectorAll('tr');
                    var lastRow = rows[rows.length - 1];
                    var newRow = lastRow.cloneNode(true);
                    var inputs = newRow.querySelectorAll('input');
                    for (var i = 0; i < inputs.length; i++) {
                        inputs[i].value = '';
                    }
                    var srCell = newRow.querySelector('td');
                    if (srCell) {
                        srCell.textContent = (rows.length + 1) + '.';
                    }
                    tbody.appendChild(newRow);
                });
            }

            var signInput = document.getElementById('sign-image-input');
            var signPreview = document.getElementById('sign-image-preview');
            if (signInput && signPreview && window.FileReader) {
                signInput.addEventListener('change', function () {
                    var file = this.files && this.files[0];
                    if (!file) {
                        signPreview.innerHTML = '<span style="font-size: 0.8rem; color: #9ca3af;">Signature preview will appear here.</span>';
                        return;
                    }
                    if (!/^image\//.test(file.type)) {
                        alert('Please upload a valid image file for the signature.');
                        this.value = '';
                        signPreview.innerHTML = '<span style="font-size: 0.8rem; color: #9ca3af;">Signature preview will appear here.</span>';
                        return;
                    }
                    var reader = new FileReader();
                    reader.onload = function (e) {
                        signPreview.innerHTML = '<img src="' + e.target.result + '" alt="Signature preview" style="max-width: 100%; max-height: 100%; display:block;">';
                    };
                    reader.readAsDataURL(file);
                });
            }

            // Standards + Accreditation dynamic rows
            var isoOptions = ['ISO 9001', 'ISO 14001', 'ISO 45001', 'ISO 27001'];
            var accrOptions = ['NABCB', 'SELF'];

            function createStandardRow(stdVal, accVal) {
                var row = document.createElement('div');
                row.className = 'row align-items-end standard-row';
                row.style.marginBottom = '10px';
                var stdOptionsHtml = '<option value=\"\">Select</option>' + isoOptions.map(function(opt){
                    var sel = (opt === stdVal) ? ' selected' : '';
                    return '<option value=\"'+opt+'\"'+sel+'>'+opt+'</option>';
                }).join('');
                var accOptionsHtml = '<option value=\"\">Select</option>' + accrOptions.map(function(opt){
                    var sel = (opt === accVal) ? ' selected' : '';
                    return '<option value=\"'+opt+'\"'+sel+'>'+opt+'</option>';
                }).join('');
                row.innerHTML = '' +
                    '<div class=\"col-md-6\">' +
                        '<label>Standard applied for</label>' +
                        '<select name=\"standard_applied[]\" class=\"form-control\">'+ stdOptionsHtml +'</select>' +
                    '</div>' +
                    '<div class=\"col-md-4\">' +
                        '<label>Accreditation requirement</label>' +
                        '<select name=\"accreditation_requirement[]\" class=\"form-control\">'+ accOptionsHtml +'</select>' +
                    '</div>' +
                    '<div class=\"col-md-2\">' +
                        '<button type=\"button\" class=\"btn btn-default remove-standard-row\" style=\"margin-top:22px; width:100%;\"><i class=\"fa fa-trash\"></i> Remove</button>' +
                    '</div>';
                return row;
            }

            if (addStandardRowBtn && standardRows) {
                addStandardRowBtn.addEventListener('click', function(){
                    standardRows.appendChild(createStandardRow('', ''));
                });

                standardRows.addEventListener('click', function(e){
                    if (e.target && (e.target.classList.contains('remove-standard-row') || e.target.closest('.remove-standard-row'))) {
                        var btn = e.target.classList.contains('remove-standard-row') ? e.target : e.target.closest('.remove-standard-row');
                        var row = btn.closest('.standard-row');
                        if (!row) return;
                        var totalRows = standardRows.querySelectorAll('.standard-row').length;
                        if (totalRows > 1) {
                            row.remove();
                        }
                    }
                });
            }

            function validateRequiredFields() {
                var missing = false;
                for (var i = 0; i < requiredFields.length; i++) {
                    var f = requiredFields[i];
                    if (f.type === 'radio' || f.type === 'checkbox') {
                        var group = form.querySelectorAll('input[name="' + f.name + '"][required]');
                        var anyChecked = false;
                        for (var j = 0; j < group.length; j++) {
                            if (group[j].checked) {
                                anyChecked = true;
                                break;
                            }
                        }
                        if (!anyChecked) {
                            missing = true;
                            break;
                        }
                    } else {
                        var val = (f.value || '').trim();
                        if (!val) {
                            missing = true;
                            break;
                        }
                    }
                }
                if (submitBtn) {
                    submitBtn.disabled = missing;
                    submitBtn.dataset.missing = missing ? '1' : '0';
                }
                if (requiredWarning) {
                    requiredWarning.style.display = 'none';
                }
            }

            if (requiredFields && requiredFields.length) {
                for (var k = 0; k < requiredFields.length; k++) {
                    requiredFields[k].addEventListener('input', validateRequiredFields);
                    requiredFields[k].addEventListener('change', validateRequiredFields);
                }
                validateRequiredFields();
            }

            function toggleWarning(show) {
                if (!requiredWarning || !submitBtn) return;
                var missing = submitBtn.dataset.missing === '1';
                if (missing && show) {
                    requiredWarning.style.display = 'block';
                } else {
                    requiredWarning.style.display = 'none';
                }
            }

            if (submitBtn) {
                submitBtn.addEventListener('mouseenter', function () { toggleWarning(true); });
                submitBtn.addEventListener('mouseleave', function () { toggleWarning(false); });
            }

            form.addEventListener('submit', function (e) {
                if (declarationCheckbox && !declarationCheckbox.checked) {
                    alert('Please confirm the declaration before submitting the application.');
                    e.preventDefault();
                    return false;
                }

                validateRequiredFields();
                if (submitBtn && submitBtn.disabled) {
                    e.preventDefault();
                    alert('Please fill all required fields before submitting.');
                    return false;
                }

                var empField = document.getElementById('employee_structure_field');
                if (empField) {
                    empField.value = buildEmployeeStructureText();
                }

                var otherField = document.getElementById('other_certificates_field');
                if (otherField) {
                    otherField.value = buildOtherCertificatesText();
                }

                var overlay = document.getElementById('submitOverlay');
                if (overlay && submitBtn) {
                    overlay.classList.add('show');
                    submitBtn.dataset.originalText = submitBtn.textContent;
                    submitBtn.textContent = 'Submitting...';
                    submitBtn.disabled = true;
                }
            });

            window.addEventListener('pageshow', function(){
                var overlay = document.getElementById('submitOverlay');
                if (overlay) overlay.classList.remove('show');
                if (submitBtn) {
                    submitBtn.disabled = false;
                    if (submitBtn.dataset.originalText) {
                        submitBtn.textContent = submitBtn.dataset.originalText;
                    }
                }
            });
        })();
    </script>
</body>
</html>
