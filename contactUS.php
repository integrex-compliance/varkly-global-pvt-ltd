<?php
$recaptchaHelperPath = __DIR__ . '/include/recaptcha_helper.php';
if (file_exists($recaptchaHelperPath)) {
    require_once $recaptchaHelperPath;
}
$recaptchaConfig = function_exists('aitf_get_recaptcha_config') ? aitf_get_recaptcha_config() : [
    'site_key' => '6LesEtlsAAAAANCPXY9V5jFkOKv7Gd4YN6WLkYVt',
    'secret_key' => '6LesEtlsAAAAAAPU-8twZxcEkP__TLKHnJUcLZ6_X',
    'version' => 'v2_checkbox',
    'action' => 'submit',
    'minimum_score' => 0.5,
    'theme' => 'light',
    'enabled' => true
];
$recaptchaReady = function_exists('aitf_is_recaptcha_ready') ? aitf_is_recaptcha_ready() : false;
$recaptchaBypass = function_exists('aitf_should_bypass_recaptcha') ? aitf_should_bypass_recaptcha() : false;
$recaptchaFrontendEnabled = $recaptchaReady && !$recaptchaBypass;
$recaptchaVersion = (string)($recaptchaConfig['version'] ?? 'v2_checkbox');
$recaptchaSiteKey = (string)($recaptchaConfig['site_key'] ?? '');
$recaptchaTheme = (string)($recaptchaConfig['theme'] ?? 'light');
$recaptchaAction = (string)($recaptchaConfig['action'] ?? 'submit');
$successMsg = '';
$errorMsg = '';
$formData = [
    'name' => '',
    'email' => '',
    'mobile' => '',
    'company' => '',
    'about' => '',
    'services' => []
];
$serviceOptions = [
    'ISO 9001',
    'ISO 45001',
    'ISO 14001'
];
$mailConfig = [
    'host' => 'smtpout.secureserver.net', 
    'port' => 587,
    'secure' => 'tls',
    'smtp_auth' => true,
    'username' => getenv('VARKLY_SMTP_USERNAME') ?: '',
    'password' => getenv('VARKLY_SMTP_PASSWORD') ?: '',
    'from_email' => getenv('VARKLY_FROM_EMAIL') ?: 'varklyglobal@gmail.com',
    'from_name' => 'Varkly Global Private Limited'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formData['name'] = trim($_POST['name'] ?? '');
    $formData['email'] = trim($_POST['email'] ?? '');
    $formData['mobile'] = trim($_POST['mobile'] ?? '');
    $companyPost = isset($_POST['company']) ? $_POST['company'] : '';
    $formData['company'] = is_string($companyPost) ? trim($companyPost) : '';
    $formData['about'] = trim($_POST['about'] ?? '');
    $formData['services'] = isset($_POST['services']) && is_array($_POST['services'])
        ? array_values(array_intersect($serviceOptions, $_POST['services']))
        : [];

    if (
        $formData['name'] === '' ||
        $formData['email'] === '' ||
        $formData['mobile'] === '' ||
        $formData['company'] === '' ||
        $formData['about'] === '' ||
        empty($formData['services'])
    ) {
        $errorMsg = 'Please fill in all required fields (name, email, mobile, company, about, certification).';
    } elseif (!filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
        $errorMsg = 'Please enter a valid email address.';
    } elseif (!preg_match('/^[0-9]{10,15}$/', preg_replace('/\D/', '', $formData['mobile']))) {
        $errorMsg = 'Please enter a valid mobile number (10-15 digits).';
    } else {
        if ($recaptchaFrontendEnabled) {
            $token = isset($_POST['g-recaptcha-response']) ? $_POST['g-recaptcha-response'] : '';
            $remoteIp = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '';
            $verify = function_exists('aitf_verify_recaptcha') ? aitf_verify_recaptcha($token, $remoteIp) : ['success' => false];
            if (empty($verify['success'])) {
                $errorMsg = 'Captcha verification failed. Please try again.';
            }
        }

        if ($errorMsg === '') {
            require __DIR__ . '/PHPMailer/PHPMailerAutoload.php';

            $fromEmail = $mailConfig['from_email'] ?: 'no-reply@localhost';

            // GoDaddy shared hosting relay: localhost:25, no auth, no SSL
            $attempts = [
                ['host' => 'localhost', 'port' => 25, 'secure' => '', 'autotls' => false, 'auth' => false],
                ['host' => 'relay-hosting.secureserver.net', 'port' => 25, 'secure' => '', 'autotls' => false, 'auth' => false],
            ];

            $applySmtpConfig = function(PHPMailer $mailer, array $cfg) use ($mailConfig) {
                $mailer->isSMTP();
                $mailer->SMTPDebug = 0; // keep logs clean on production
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
                $mailer->Timeout = 8;
                $mailer->SMTPKeepAlive = false;
                $mailer->SMTPOptions = [
                    'ssl' => [
                        'verify_peer' => false,
                        'verify_peer_name' => false,
                        'allow_self_signed' => true
                    ]
                ];
            };

            $mail = new PHPMailer;
            $mail->setFrom($fromEmail, $mailConfig['from_name']);
            $mail->Sender = $fromEmail;
            $mail->addCustomHeader('Return-Path', $fromEmail);
            $mail->addReplyTo($formData['email'], $formData['name']);
            $mail->addAddress('varklyglobal@gmail.com', 'Varkly Global Private Limited');
            $mail->Subject = 'New Contact Enquiry from Website';
            $servicesText = implode(', ', $formData['services']);
            $mobileClean = preg_replace('/\D+/', '', $formData['mobile']);
            $body = "
                <h3>New enquiry received from website contact form</h3>
                <p><strong>Name:</strong> {$formData['name']}<br>
                <strong>Email:</strong> {$formData['email']}<br>
                <strong>Mobile:</strong> {$mobileClean}<br>
                <strong>Company:</strong> {$formData['company']}<br>
                <strong>Certification Interested:</strong> {$servicesText}</p>
                <p><strong>About the client / requirement:</strong><br>" . nl2br(htmlspecialchars($formData['about'], ENT_QUOTES, 'UTF-8')) . "</p>
            ";
            $mail->isHTML(true);
            $mail->Body = $body;
            $mail->AltBody = "Name: {$formData['name']}\nEmail: {$formData['email']}\nMobile: {$mobileClean}\nCompany: {$formData['company']}\nCertification Interested: {$servicesText}\nAbout:\n{$formData['about']}";

        $primaryOk = false;
        $primaryErrs = [];
        $successfulAttempt = null;
        foreach ($attempts as $attempt) {
            $applySmtpConfig($mail, $attempt);
            $primaryOk = $mail->send();
            if ($primaryOk) {
                $successfulAttempt = $attempt;
                break;
            }
            $errLine = '[' . $attempt['host'] . ':' . $attempt['port'] . ' secure=' . ($attempt['secure'] ?: 'none') . ' auth=' . ($attempt['auth'] ? 'yes' : 'no') . '] ' . $mail->ErrorInfo;
            $primaryErrs[] = $errLine;
            error_log('CONTACT MAIL SEND FAIL: ' . $errLine);
            $mail->smtpClose();
        }
        if (!$primaryOk) {
            $errorMsg = 'Mail error: ' . implode(' | ', array_filter($primaryErrs));
        }

        if ($primaryOk) {
            // Send thank-you to sender
            $confirm = new PHPMailer;
            $applySmtpConfig($confirm, $successfulAttempt ?: $attempts[0]);
            $confirm->setFrom($fromEmail, 'Varkly Global Private Limited');
            $confirm->Sender = $fromEmail;
            $confirm->addCustomHeader('Return-Path', $fromEmail);
            $confirm->addAddress($formData['email'], $formData['name']);
            $confirm->Subject = 'Thank you for contacting Varkly Global Private Limited';
            $confirmBody = "
                <p>Dear {$formData['name']},</p>
                <p>Thank you for contacting Varkly Global Private Limited.</p>
                <p>We acknowledge receipt of your enquiry and appreciate your interest in our assessment and certification services. Our team is currently reviewing the details shared by you and will contact you shortly with the relevant information or next steps.</p>
                <p>If you have any additional details to provide or require urgent assistance, please feel free to reply to this email.</p>
                <p>Thank you for considering Varkly Global Private Limited as your assessment and certification partner.</p>
                <p>Warm regards,<br>
                Varkly Global Private Limited Team<br>
                Client Support Desk<br>
                Varkly Global Private Limited<br>
                Email: <a href=\"mailto:varklyglobal@gmail.com\">varklyglobal@gmail.com</a><br>
                Website: <a href=\"https://www.varklyglobal.com\" target=\"_blank\" rel=\"noopener\">www.varklyglobal.com</a></p>
            ";
            $confirm->isHTML(true);
            $confirm->Body = $confirmBody;
            $confirm->AltBody = "Dear {$formData['name']},\n\nThank you for contacting Varkly Global Private Limited.\n\nWe acknowledge receipt of your enquiry and appreciate your interest in our assessment and certification services. Our team is currently reviewing the details shared by you and will contact you shortly with the relevant information or next steps.\n\nIf you have any additional details to provide or require urgent assistance, please feel free to reply to this email.\n\nWarm regards,\nVarkly Global Private Limited Team\nClient Support Desk\nEmail: varklyglobal@gmail.com\nWebsite: www.varklyglobal.com";
            $confirmOk = $confirm->send();

            $successMsg = $confirmOk
                ? 'Thank you! We will get back to you shortly.'
                : 'Thank you! We received your enquiry, but could not send confirmation to your email.';
            $formData = ['name' => '', 'email' => '', 'mobile' => '', 'company' => '', 'about' => '', 'services' => []];
        } else {
            $errorMsg = 'Mail error: ' . $mail->ErrorInfo;
        }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include './headsource.php'; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <?php if ($recaptchaFrontendEnabled && $recaptchaVersion === 'v2_checkbox'): ?>
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <?php elseif ($recaptchaFrontendEnabled && $recaptchaVersion === 'v3'): ?>
        <script src="https://www.google.com/recaptcha/api.js?render=<?php echo htmlspecialchars($recaptchaSiteKey, ENT_QUOTES, 'UTF-8'); ?>" async defer></script>
    <?php endif; ?>
    <title>Contact Us - Varkly Global Private Limited</title>
    <style>
        :root {
            --bg: #ffffff;
            --surface: #f6f7fb;
            --card: #ffffff;
            --border: #e5e7eb;
            --text: #0f172a;
            --muted: #475569;
            --accent: #0f172a;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: var(--bg);
            min-height: 100vh;
            color: var(--text);
            overflow-x: hidden;
            line-height: 1.6;
        }

        /* Hero Section */
        .hero-section {
            background: var(--bg);
            padding: 120px 20px 80px;
            text-align: center;
            position: relative;
            overflow: hidden;
            border-bottom: 1px solid var(--border);
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%230f172a" fill-opacity="0.05" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,138.7C960,139,1056,117,1152,106.7C1248,96,1344,96,1392,96L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>') no-repeat bottom;
            background-size: cover;
        }

        .hero-content {
            max-width: 800px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }

        .hero-content h1 {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-size: clamp(2.2rem, 4vw, 3.2rem);
            font-weight: 800;
            color: var(--text);
            margin-bottom: 20px;
            letter-spacing: -0.02em;
        }

        .hero-content p {
            font-size: 1.25rem;
            color: var(--muted);
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.6;
        }

        /* Contact Cards Grid */
        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 35px;
            max-width: 1300px;
            margin: -50px auto 0;
            padding: 0 25px;
            position: relative;
            z-index: 10;
        }

        .contact-card {
            background: var(--card);
            border-radius: 24px;
            padding: 45px 35px;
            text-align: center;
            box-shadow:
                0 25px 50px rgba(15, 23, 42, 0.10),
                0 0 0 1px rgba(15, 23, 42, 0.06);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid var(--border);
            position: relative;
            overflow: hidden;
        }

        .contact-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(59, 130, 246, 0.1), transparent);
            transition: left 0.6s ease;
        }

        .contact-card:hover::before {
            left: 100%;
        }

        .contact-card:hover {
            transform: translateY(-12px) scale(1.02);
            box-shadow:
                0 35px 70px rgba(15, 23, 42, 0.12),
                0 0 0 1px rgba(59, 130, 246, 0.18);
            border-color: rgba(59, 130, 246, 0.4);
        }

        .contact-icon {
            width: 90px;
            height: 90px;
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 50%, #1e40af 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            font-size: 32px;
            color: #ffffff;
            box-shadow:
                0 15px 35px rgba(59, 130, 246, 0.4),
                0 5px 15px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            position: relative;
            z-index: 2;
        }

        .contact-icon i {
            font-size: 34px !important;
            color: #ffffff !important;
            line-height: 1 !important;
            display: inline-block;
        }

        .contact-card:hover .contact-icon {
            transform: scale(1.1) rotate(5deg);
            box-shadow:
                0 20px 45px rgba(59, 130, 246, 0.6),
                0 8px 20px rgba(0,0,0,0.15);
        }

        .contact-card h3 {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 15px;
        }

        .contact-card p {
            color: var(--muted);
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .contact-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--accent);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        /* Main Content */
        .main-content {
            max-width: 1200px;
            margin: 60px auto;
            padding: 0 20px;
        }

        .content-section {
            background: var(--card);
            border-radius: 20px;
            padding: 60px;
            margin-bottom: 40px;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.10);
            border: 1px solid var(--border);
        }

        .section-header {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-header h2 {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 900;
            color: var(--text);
            margin-bottom: 15px;
        }

        .section-header p {
            font-size: 1.1rem;
            color: var(--muted);
            max-width: 600px;
            margin: 0 auto;
        }

        /* Contact Form */
        .contact-form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-label {
            font-weight: 600;
            color: var(--text);
            margin-bottom: 8px;
            font-size: 0.95rem;
        }

        .form-input,
        .form-textarea {
            padding: 15px 20px;
            border: 2px solid var(--border);
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: var(--surface);
            color: var(--text);
        }

        .form-input:focus,
        .form-textarea:focus {
            outline: none;
            border-color: var(--accent);
            background: var(--card);
            box-shadow: 0 0 0 4px rgba(15, 23, 42, 0.10);
        }

        .form-textarea {
            resize: vertical;
            min-height: 120px;
        }

        /* Service Checkboxes */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }

        .service-item {
            display: flex;
            align-items: center;
            padding: 15px;
            background: var(--surface);
            border: 2px solid var(--border);
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .service-item:hover {
            border-color: var(--accent);
            background: var(--card);
        }

        .service-item input[type="checkbox"] {
            width: 20px;
            height: 20px;
            margin-right: 12px;
            accent-color: var(--accent);
        }

        .service-item label {
            cursor: pointer;
            color: var(--text);
            font-weight: 500;
        }

        /* Submit Button */
        .submit-btn {
            background: var(--accent);
            color: #ffffff;
            border: none;
            padding: 18px 40px;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.18);
            margin-top: 20px;
        }

        .submit-btn:hover:not(:disabled) {
            transform: translateY(-1px);
            background: #111827;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.16);
        }

        .submit-btn:disabled {
            background: #cccccc;
            color: #666666;
            cursor: not-allowed;
            opacity: 0.6;
            transform: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .submit-btn i {
            margin-right: 8px;
            font-size: 0.95em;
        }

        /* Map Section */
        .map-container {
            border-radius: 20px;
            overflow: hidden;
            height: 500px;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.10);
            border: 1px solid var(--border);
        }

        .map-container iframe {
            width: 100%;
            height: 100%;
            border: none;
        }

        /* FAQ Section */
        .faq-section {
            margin-top: 60px;
        }

        .faq-item {
            background: var(--surface);
            border-radius: 15px;
            margin-bottom: 20px;
            overflow: hidden;
            border: 2px solid var(--border);
            transition: all 0.3s ease;
        }

        .faq-item:hover {
            border-color: var(--accent);
        }

        .faq-question {
            padding: 25px 30px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 600;
            color: var(--text);
            transition: all 0.3s ease;
        }

        .faq-question:hover {
            background: var(--card);
        }

        .faq-icon {
            font-size: 1.2rem;
            color: var(--accent);
            transition: transform 0.3s ease;
        }

        .faq-item.active .faq-icon {
            transform: rotate(45deg);
        }

        .faq-answer {
            padding: 0 30px;
            max-height: 0;
            overflow: hidden;
            transition: all 0.3s ease;
            color: var(--muted);
            line-height: 1.6;
        }

        .faq-item.active .faq-answer {
            padding: 0 30px 25px;
            max-height: 500px;
        }

        /* Alerts */
        .alert {
            padding: 20px 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            font-weight: 500;
            text-align: center;
        }

        .alert-success {
            background: rgba(40, 167, 69, 0.2);
            border: 1px solid rgba(40, 167, 69, 0.3);
            color: #28a745;
        }

        .alert-error {
            background: rgba(220, 53, 69, 0.2);
            border: 1px solid rgba(220, 53, 69, 0.3);
            color: #dc3545;
        }

        /* FAQ Search */
        .faq-search-container {
            max-width: 600px;
            margin: 0 auto 40px;
        }
        
        .search-box {
            position: relative;
            display: flex;
            align-items: center;
            background: var(--surface);
            border: 2px solid var(--border);
            border-radius: 50px;
            padding: 15px 20px;
            margin-bottom: 30px;
        }
        
        .search-icon {
            color: var(--muted);
            margin-right: 15px;
            font-size: 16px;
        }
        
        .search-input {
            flex: 1;
            background: transparent;
            border: none;
            outline: none;
            color: var(--text);
            font-size: 16px;
            padding: 5px 0;
        }
        
        .search-input::placeholder {
            color: var(--muted);
        }
        
        .clear-btn {
            background: var(--accent);
            color: var(--bg);
            border: none;
            padding: 8px 16px;
            border-radius: 20px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-left: 10px;
        }
        
        .clear-btn:hover {
            background: var(--text);
            color: var(--bg);
            transform: translateY(-2px);
        }
        
        .search-results {
            margin-top: 20px;
            padding: 15px;
            background: var(--surface);
            border-radius: 12px;
            border: 1px solid var(--border);
            display: none;
        }
        
        .search-results.active {
            display: block;
        }
        
        .no-results {
            text-align: center;
            color: var(--muted);
            padding: 20px;
            font-style: italic;
        }
        
        .highlight {
            background: rgba(255, 255, 255, 0.1);
            padding: 2px 4px;
            border-radius: 4px;
            font-weight: 700;
        }

        .contact-link:hover {
            color: var(--text);
            transform: translateX(5px);
        }

        .quick-item {
            display: flex;
            align-items: center;
            gap: 15px;
            text-decoration: none;
            color: var(--text);
            transition: all 0.3s ease;
        }

        .quick-item:hover {
            color: var(--accent);
        }

        .quick-item i {
            width: 45px;
            height: 45px;
            background: var(--accent);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: var(--bg);
        }

        .quick-item span {
            font-size: 0.85rem;
            color: var(--muted);
            display: block;
        }

        .quick-item strong {
            font-size: 1rem;
            font-weight: 600;
            color: var(--text);
        }

        /* Main Container */
        .main-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 60px 20px;
        }

        /* Contact Grid */
        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
        }

        @media (max-width: 900px) {
            .contact-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Cards */
        .card {
            background: var(--card);
            border-radius: 20px;
            padding: 40px;
            border: 1px solid var(--border);
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(0,0,0,0.45);
            backdrop-filter: blur(4px);
        }

        .card:hover {
            border-color: var(--accent);
            transform: translateY(-5px);
            box-shadow: 0 16px 36px rgba(255,255,255,0.15);
        }

        .alert {
            margin-bottom: 20px;
            padding: 15px 18px;
            border-radius: 10px;
            font-weight: 600;
        }

        .alert-success {
            background: rgba(40, 167, 69, 0.2);
            border: 1px solid rgba(40, 167, 69, 0.3);
            color: #28a745;
        }

        .alert-error {
            background: rgba(220, 53, 69, 0.2);
            border: 1px solid rgba(220, 53, 69, 0.3);
            color: #dc3545;
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--border);
        }

        .card-icon {
            width: 50px;
            height: 50px;
            background: var(--accent);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            color: var(--bg);
        }

        .card-header h2 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text);
        }

        /* Contact Items */
        .contact-item {
            display: flex;
            gap: 20px;
            padding: 20px 0;
            border-bottom: 1px solid var(--border);
            transition: all 0.3s ease;
        }

        .contact-item:last-child {
            border-bottom: none;
        }

        .contact-item:hover {
            padding-left: 10px;
        }

        .contact-item-icon {
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text);
            font-size: 20px;
            flex-shrink: 0;
            transition: all 0.3s ease;
        }

        .contact-item:hover .contact-item-icon {
            background: var(--accent);
            color: var(--bg);
        }

        .contact-item-content h4 {
            font-size: 0.9rem;
            color: var(--muted);
            font-weight: 500;
            margin-bottom: 5px;
        }

        .contact-item-content p,
        .contact-item-content a {
            font-size: 1rem;
            color: var(--text);
            text-decoration: none;
            line-height: 1.6;
        }

        .contact-item-content a:hover {
            color: var(--accent);
        }

        /* Business Hours */
        .hours-section {
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid var(--border);
        }

        .hours-section h3 {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.1rem;
            color: var(--text);
            margin-bottom: 20px;
        }

        .hours-section h3 i {
            color: var(--text);
        }

        .hours-list {
            list-style: none;
        }

        .hours-list li {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid var(--border);
            font-size: 0.95rem;
        }

        .hours-list li:last-child {
            border-bottom: none;
        }

        .hours-list li span:first-child {
            color: var(--muted);
        }

        .hours-list li span:last-child {
            color: var(--text);
            font-weight: 500;
        }

        /* Email Card */
        .email-card {
            text-align: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .email-icon-large {
            width: 100px;
            height: 100px;
            background: var(--accent);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            font-size: 40px;
            color: var(--bg);
            box-shadow: 0 20px 40px rgba(255, 255, 255, 0.3);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .email-card h3 {
            font-size: 1.8rem;
            color: var(--text);
            margin-bottom: 15px;
        }

        .email-card p {
            color: var(--muted);
            font-size: 1rem;
            max-width: 350px;
            margin: 0 auto 30px;
        }

.email-btn {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    background: var(--accent);
    border: none;
    border-radius: 50px;
    padding: 16px 32px;
    font-size: 1rem;
    font-weight: 600;
    text-decoration: none;
    box-shadow: 0 15px 40px rgba(255, 255, 255, 0.2);
    color: var(--bg);
    transition: all 0.3s ease;
    position: relative;
    z-index: 100;
}

        .email-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(255, 255, 255, 0.3);
            color: var(--bg);
        }

        .email-note {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 25px;
            color: var(--muted);
            font-size: 0.9rem;
        }

        .email-note i {
            color: var(--text);
        }

        /* Social Links */
        .social-links {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 35px;
            padding-top: 30px;
            border-top: 1px solid var(--border);
        }

        .social-link {
            width: 50px;
            height: 50px;
            background: rgba(255,255,255,0.05);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--muted);
            font-size: 20px;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .social-link:hover {
            background: var(--accent);
            color: var(--bg);
            transform: translateY(-3px);
        }

        /* Map Section */
        .map-section {
            margin-top: 60px;
        }

        .map-card {
            background: var(--card);
            border-radius: 20px;
            padding: 30px;
            border: 1px solid var(--border);
        }

        .map-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .map-header h3 {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 1.3rem;
            color: var(--text);
        }

        .map-header h3 i {
            color: var(--text);
        }

        .map-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.1);
            color: var(--text);
            padding: 10px 20px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .map-btn:hover {
            background: var(--accent);
            color: var(--bg);
        }

        .map-container {
            border-radius: 15px;
            overflow: hidden;
            height: 350px;
        }

        .map-container iframe {
            width: 100%;
            height: 100%;
            border: none;
        }

        /* Form */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 16px;
            width: 100%;
        }

        .form-grid.full {
            grid-template-columns: 1fr;
        }

        .form-control {
            width: 100%;
            background: var(--surface);
            border: 1px solid var(--border);
            color: var(--text);
            padding: 14px 16px;
            border-radius: 12px;
            font-size: 1rem;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
            box-shadow: inset 0 1px 3px rgba(0,0,0,0.35);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.15);
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            color: var(--text);
            font-weight: 600;
        }

        .services-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 10px;
            margin-top: 8px;
        }

        .service-chip {
            display: flex;
            align-items: center;
            gap: 10px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 10px 12px;
            color: var(--text);
            cursor: pointer;
            transition: border-color 0.25s ease, transform 0.2s ease, box-shadow 0.25s ease;
        }

        .service-chip:hover {
            border-color: var(--accent);
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(255,255,255,0.15);
        }

        .service-chip input {
            accent-color: var(--accent);
            width: 18px;
            height: 18px;
        }

        .submit-btn {
            background: var(--accent);
            color: var(--bg);
            padding: 16px;
            border: none;
            border-radius: 14px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            width: 100%;
            transition: transform 0.25s ease, box-shadow 0.25s ease, filter 0.25s ease;
            box-shadow: 0 12px 30px rgba(255, 255, 255, 0.2);
        }

        .submit-btn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 16px 36px rgba(255, 255, 255, 0.3);
            filter: brightness(1.05);
        }

        .submit-btn:disabled {
            background: #666666;
            color: #999999;
            cursor: not-allowed;
            opacity: 0.5;
            transform: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            filter: none;
        }

        .submit-btn i {
            margin-right: 8px;
            font-size: 0.95em;
        }
        }

        .form-note {
            color: var(--muted);
            font-size: 0.95rem;
            margin-top: 10px;
            text-align: center;
        }

        /* Submit overlay */
        .submit-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(4px);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 16px;
            color: var(--text);
            font-weight: 600;
            letter-spacing: 0.2px;
            z-index: 2000;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.2s ease;
        }

        .submit-overlay.show {
            opacity: 1;
            pointer-events: all;
        }

        .loader-ring {
            width: 54px;
            height: 54px;
            border: 4px solid rgba(255,255,255,0.16);
            border-top-color: var(--accent);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            box-shadow: 0 0 0 1px rgba(255,255,255,0.04);
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Floating Contact */
        .floating-contact {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 15px;
        }

        .floating-options {
            display: flex;
            flex-direction: column;
            gap: 12px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(20px);
            transition: all 0.3s ease;
        }

        .floating-contact.active .floating-options {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .floating-option {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: var(--text);
            text-decoration: none;
            box-shadow: 0 5px 20px rgba(0,0,0,0.3);
            transition: all 0.3s ease;
        }

        .floating-option:hover {
            transform: scale(1.1);
        }

        .floating-option.whatsapp { background: #25D366; }
        .floating-option.phone { background: #1d9bf0; }
        .floating-option.email { background: #EA4335; }

        .floating-btn {
            width: 60px;
            height: 60px;
            background: var(--accent);
            border-radius: 50%;
            border: none;
            color: var(--bg);
            font-size: 24px;
            cursor: pointer;
            box-shadow: 0 10px 30px rgba(255, 255, 255, 0.4);
            transition: all 0.3s ease;
        }

        .floating-btn:hover {
            transform: scale(1.1);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 2.5rem;
            }

            .hero-content p {
                font-size: 1.1rem;
            }

            .quick-strip-inner {
                gap: 30px;
            }

            .card {
                padding: 30px;
            }

            .email-card h3 {
                font-size: 1.5rem;
            }

            .contact-hero {
                padding: 100px 20px 60px;
            }
        }

        @media (max-width: 480px) {
            .hero-content h1 {
                font-size: 2rem;
            }

            .quick-strip-inner {
                flex-direction: column;
                gap: 20px;
                align-items: center;
            }

            .main-container {
                padding: 40px 15px;
            }

            .card {
                padding: 25px;
            }

            .services-list {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php include './headerSource.php'; ?>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-content">
            <h1>Contact Us</h1>
            <p>We're here to help and answer any questions you might have. Reach out and we'll respond as soon as possible.</p>
        </div>
    </section>

    <!-- Quick Contact Cards -->
    <div class="contact-grid">
        <div class="contact-card">
            <div class="contact-icon">
                <i class="fas fa-comments"></i>
            </div>
            <h3>Chat to our team </h3>
            <p>Speak to our friendly team about your certification needs and requirements.</p>
            <a href="tel:8624942427" class="contact-link phone-link" data-phone="8624942427" data-wa="https://wa.me/918624942427">
                <i class="fas fa-phone"></i>
                8624942427
            </a>
        </div>

        <div class="contact-card">
            <div class="contact-icon">
                <i class="fas fa-headset"></i>
            </div>
            <h3>Chat for certification enquiry</h3>
            <p>Get help from our team for any technical assistance or queries.</p>
            <a href="mailto:varklyglobal@gmail.com" class="contact-link">
                <i class="fas fa-envelope"></i>
                varklyglobal@gmail.com
            </a>
        </div>

        <div class="contact-card">
            <div class="contact-icon">
                <i class="fas fa-map-marker-alt"></i>
            </div>
            <h3>Visit Us</h3>
            <p>Visit our office for in-person inquiries and connect with our expert team.</p>
            <a href="https://maps.app.goo.gl/EwBQAkPbCeZXxzp79?g_st=aw" target="_blank" class="contact-link">
                <i class="fas fa-directions"></i>
                Get Directions
            </a>
        </div>

        <div class="contact-card">
            <div class="contact-icon">
                <i class="fas fa-phone-alt"></i>
            </div>
            <h3>Call Us</h3>
            <p>Mon-Fri from 9am to 6pm. We're available to help you with your queries.</p>
            <a href="tel:8624942427" class="contact-link phone-link" data-phone="8624942427" data-wa="https://wa.me/918624942427">
                <i class="fas fa-phone"></i>
                8624942427
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <?php if ($successMsg): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($successMsg, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php elseif ($errorMsg): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($errorMsg, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>

        <!-- Contact Form Section -->
        <div class="content-section">
            <div class="section-header">
                <h2>Send us a Message</h2>
                <p>Fill out the form below and we'll get back to you as soon as possible.</p>
            </div>

            <form method="post" class="contact-form">
                <div class="form-group">
                    <label class="form-label" for="name">Full Name *</label>
                    <input type="text" id="name" name="name" class="form-input" value="<?php echo htmlspecialchars($formData['name'], ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Email Address *</label>
                    <input type="email" id="email" name="email" class="form-input" value="<?php echo htmlspecialchars($formData['email'], ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="mobile">Phone Number *</label>
                    <input type="tel" id="mobile" name="mobile" class="form-input" value="<?php echo htmlspecialchars($formData['mobile'], ENT_QUOTES, 'UTF-8'); ?>" placeholder="8624942427" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="company">Company Name *</label>
                    <input type="text" id="company" name="company" class="form-input" value="<?php echo htmlspecialchars($formData['company'], ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>

                <div class="form-group full-width">
                    <label class="form-label"> Certification Interested *</label>
                    <div class="services-grid">
                        <?php foreach ($serviceOptions as $service): ?>
                            <div class="service-item">
                                <input type="checkbox" id="service_<?php echo md5($service); ?>" name="services[]" value="<?php echo htmlspecialchars($service, ENT_QUOTES, 'UTF-8'); ?>" <?php echo in_array($service, $formData['services']) ? 'checked' : ''; ?>>
                                <label for="service_<?php echo md5($service); ?>"><?php echo htmlspecialchars($service, ENT_QUOTES, 'UTF-8'); ?></label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="form-group full-width">
                    <label class="form-label" for="about">Tell us about yourself *</label>
                    <textarea id="about" name="about" class="form-textarea" required><?php echo htmlspecialchars($formData['about'], ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>

                <?php if ($recaptchaFrontendEnabled && $recaptchaVersion === 'v2_checkbox'): ?>
                    <div class="form-group full-width" style="display:flex; justify-content:center;">
                        <div class="g-recaptcha" data-sitekey="<?php echo htmlspecialchars($recaptchaSiteKey, ENT_QUOTES, 'UTF-8'); ?>" data-theme="<?php echo htmlspecialchars($recaptchaTheme, ENT_QUOTES, 'UTF-8'); ?>" data-callback="onRecaptchaSuccess" data-expired-callback="onRecaptchaExpired"></div>
                    </div>
                <?php elseif ($recaptchaFrontendEnabled && $recaptchaVersion === 'v3'): ?>
                    <input type="hidden" name="g-recaptcha-response" id="contact-recaptcha-token" value="">
                <?php endif; ?>

                <div class="form-group full-width">
                    <button type="submit" class="submit-btn" id="contactSubmitBtn" disabled>
                        <i class="fas fa-lock"></i> Please verify captcha
                    </button>
                </div>
            </form>
        </div>

        <!-- Map Section -->
        <div class="content-section">
            <div class="section-header">
                <h2>Find Our Office</h2>
                <p>Visit us at our office in Office No.C3, Building – F, Stilt Floor, Suryoday Complex, Kalbhornagar, Chinchwad, Pune – 411019, Maharashtra, India.</p>
            </div>
            <div class="map-container">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3782.9456789012!2d73.7567890!3d18.6456789!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMThDMzQ0LjU2NiE4M-C4JzM!5e0!3m2!1sen!2sin!4v1234567890" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>

        <!-- FAQ Section -->
        <div class="content-section faq-section">
            <div class="section-header">
                <h2>Frequently Asked Questions</h2>
                <p>Find answers to common questions about our services, or search for specific topics</p>
            </div>
            
            <!-- Search Box -->
            <div class="faq-search-container">
                <div class="search-box">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" id="faqSearch" placeholder="Search for questions..." class="search-input">
                    <button id="clearSearch" class="clear-btn">Clear</button>
                </div>
                <div id="searchResults" class="search-results"></div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>Which ISO standards does your team specialize in?</span>
                    <i class="fas fa-plus faq-icon"></i>
                </div>
                <div class="faq-answer">
                    We specialize in a wide range of ISO standards, including ISO 9001, ISO 14001, and ISO 45001. Our team of experts can help you determine which standard is best for your organization.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>What are the eligibility requirements for ISO certification?</span>
                    <i class="fas fa-plus faq-icon"></i>
                </div>
                <div class="faq-answer">
                    Any organization, regardless of size or industry, can apply for ISO certification. The basic requirements include: having established processes and procedures, maintaining proper documentation, commitment to continuous improvement, and willingness to comply with the specific ISO standard requirements. No specific educational qualifications are mandatory, but having a quality management team and documented processes is essential.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>What is the complete process for obtaining ISO certification?</span>
                    <i class="fas fa-plus faq-icon"></i>
                </div>
                <div class="faq-answer">
                    The ISO certification process involves: 1) Gap Analysis and consultation, 2) Documentation preparation and process implementation, 3) Internal audit and management review, 4) Application to certification body, 5) Stage 1 audit (documentation review), 6) Stage 2 audit (on-site assessment), 7) Corrective actions if needed, 8) Certificate issuance, 9) Annual surveillance audits. The entire process typically takes 3-6 months depending on organization size and complexity.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>What is the validity period of ISO certificates?</span>
                    <i class="fas fa-plus faq-icon"></i>
                </div>
                <div class="faq-answer">
                    ISO certificates are typically valid for 3 years from the date of issue. However, this depends on the specific ISO standard and your organization's compliance with surveillance audits. Some certificates may have different validity periods based on the certification body and standard requirements.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>What are the benefits of ISO certification for small and medium-sized enterprises (SMEs)?</span>
                    <i class="fas fa-plus faq-icon"></i>
                </div>
                <div class="faq-answer">
                    SMEs can benefit from ISO certification by improving their reputation, increasing customer confidence, and enhancing their competitiveness in the market. It also helps SMEs to streamline their processes, reduce costs, and improve overall efficiency.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>How long does the ISO certification process typically take?</span>
                    <i class="fas fa-plus faq-icon"></i>
                </div>
                <div class="faq-answer">
                    The certification process typically takes 3-6 months, depending on the size of your organization and the complexity of your operations. This includes documentation review, on-site audits, and corrective actions if needed.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>What factors determine the cost of ISO certification?</span>
                    <i class="fas fa-plus faq-icon"></i>
                </div>
                <div class="faq-answer">
                    Certification costs vary based on the standard, organization size, and complexity. Factors include audit fees, documentation costs, and ongoing surveillance audits. Contact us for a customized quote based on your specific requirements.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>Do you offer comprehensive training for ISO standards implementation?</span>
                    <i class="fas fa-plus faq-icon"></i>
                </div>
                <div class="faq-answer">
                    Yes, we provide comprehensive training programs for various ISO standards including internal auditor training, implementation training, and awareness programs for your team members.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>What are the next steps after achieving ISO certification?</span>
                    <i class="fas fa-plus faq-icon"></i>
                </div>
                <div class="faq-answer">
                    After certification, you'll receive your certificate and can use the ISO mark on your marketing materials. We conduct annual surveillance audits to ensure continued compliance and support you throughout the 3-year certification cycle.
                </div>
            </div>
        </div>
    </div>

    <?php include './footer.php'; ?>

    <script>
        const AITF_RECAPTCHA_ENABLED = <?php echo $recaptchaFrontendEnabled ? 'true' : 'false'; ?>;
        const AITF_RECAPTCHA_VERSION = <?php echo json_encode($recaptchaVersion); ?>;
        const AITF_RECAPTCHA_SITE_KEY = <?php echo json_encode($recaptchaSiteKey); ?>;
        const AITF_RECAPTCHA_ACTION = <?php echo json_encode($recaptchaAction); ?>;

        // reCAPTCHA v2 callback to enable submit button
        function onRecaptchaSuccess() {
            const submitBtn = document.getElementById('contactSubmitBtn');
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Send Message';
            }
        }

        // reCAPTCHA v2 expired callback to disable submit button
        function onRecaptchaExpired() {
            const submitBtn = document.getElementById('contactSubmitBtn');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-lock"></i> Please verify captcha';
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            // For v2 checkbox, button is disabled by default and enabled via callback
            if (AITF_RECAPTCHA_ENABLED && AITF_RECAPTCHA_VERSION === 'v2_checkbox') {
                const form = document.querySelector('form.contact-form');
                if (form) {
                    form.addEventListener('submit', function (e) {
                        const response = grecaptcha.getResponse();
                        if (!response) {
                            e.preventDefault();
                            alert('Please complete the reCAPTCHA verification.');
                            return false;
                        }
                    });
                }
            }

            // For v3, handle token generation
            if (AITF_RECAPTCHA_ENABLED && AITF_RECAPTCHA_VERSION === 'v3' && typeof grecaptcha !== 'undefined') {
                const form = document.querySelector('form.contact-form');
                const tokenInput = document.getElementById('contact-recaptcha-token');
                if (form && tokenInput) {
                    form.addEventListener('submit', function (e) {
                        if (tokenInput.value) return;
                        e.preventDefault();
                        grecaptcha.execute(AITF_RECAPTCHA_SITE_KEY, { action: AITF_RECAPTCHA_ACTION }).then((token) => {
                            tokenInput.value = token || '';
                            form.submit();
                        }).catch(() => {
                            form.submit();
                        });
                    });
                }
            }
        });

        const isMobileDevice = () => /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent || '');
        document.querySelectorAll('.phone-link').forEach(link => {
            link.addEventListener('click', (e) => {
                const phone = (link.getAttribute('data-phone') || '').trim();
                const wa = (link.getAttribute('data-wa') || '').trim();
                if (!phone && !wa) return;
                e.preventDefault();
                if (isMobileDevice() && phone) {
                    window.location.href = `tel:${phone}`;
                    return;
                }
                if (wa) {
                    window.open(wa, '_blank', 'noopener');
                    return;
                }
                window.location.href = `tel:${phone}`;
            });
        });

        // FAQ Accordion
        document.querySelectorAll('.faq-question').forEach(question => {
            question.addEventListener('click', () => {
                const faqItem = question.parentElement;
                const isActive = faqItem.classList.contains('active');
                
                // Close all FAQ items
                document.querySelectorAll('.faq-item').forEach(item => {
                    item.classList.remove('active');
                });
                
                // Open clicked item if it wasn't active
                if (!isActive) {
                    faqItem.classList.add('active');
                }
            });
        });

        // FAQ Search Functionality
        const faqSearch = document.getElementById('faqSearch');
        const clearSearchBtn = document.getElementById('clearSearch');
        const searchResults = document.getElementById('searchResults');
        const faqItems = document.querySelectorAll('.faq-item');
        
        function performSearch() {
            const searchTerm = faqSearch.value.toLowerCase().trim();
            
            if (searchTerm === '') {
                // Show all items
                faqItems.forEach(item => {
                    item.style.display = 'block';
                });
                searchResults.classList.remove('active');
                searchResults.innerHTML = '';
                return;
            }
            
            let foundCount = 0;
            const searchTerms = searchTerm.split(' ');
            
            faqItems.forEach(item => {
                const question = item.querySelector('.faq-question span').textContent.toLowerCase();
                const answer = item.querySelector('.faq-answer').textContent.toLowerCase();
                
                const isRelevant = searchTerms.some(term => 
                    question.includes(term) || answer.includes(term)
                );
                
                if (isRelevant) {
                    item.style.display = 'block';
                    // Highlight matching terms
                    const questionElement = item.querySelector('.faq-question span');
                    let highlightedQuestion = question;
                    
                    searchTerms.forEach(term => {
                        if (term.length > 2) {
                            const regex = new RegExp(`(${term})`, 'gi');
                            highlightedQuestion = highlightedQuestion.replace(regex, '<span class="highlight">$1</span>');
                        }
                    });
                    
                    questionElement.innerHTML = highlightedQuestion;
                    foundCount++;
                } else {
                    item.style.display = 'none';
                }
            });
            
            // Show search results message
            if (foundCount > 0) {
                searchResults.classList.add('active');
                searchResults.innerHTML = `Found <strong>${foundCount}</strong> relevant question${foundCount > 1 ? 's' : ''}`;
            } else {
                searchResults.classList.add('active');
                searchResults.innerHTML = '<div class="no-results">No relevant questions found. Try different keywords.</div>';
            }
        }
        
        function clearSearch() {
            faqSearch.value = '';
            faqItems.forEach(item => {
                item.style.display = 'block';
                const questionElement = item.querySelector('.faq-question span');
                questionElement.innerHTML = questionElement.textContent;
            });
            searchResults.classList.remove('active');
            searchResults.innerHTML = '';
        }
        
        // Event listeners
        if (faqSearch) {
            faqSearch.addEventListener('input', performSearch);
            faqSearch.addEventListener('keyup', (e) => {
                if (e.key === 'Escape') {
                    clearSearch();
                }
            });
        }
        
        if (clearSearchBtn) {
            clearSearchBtn.addEventListener('click', clearSearch);
        }

        // Form submission enhancement
        const form = document.querySelector('form');
        const submitBtn = document.querySelector('.submit-btn');
        
        if (form && submitBtn) {
            form.addEventListener('submit', () => {
                submitBtn.textContent = 'Sending...';
                submitBtn.disabled = true;
            });
        }
    </script>
</body>
</html>
