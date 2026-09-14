<?php
header('Content-Type: application/json; charset=UTF-8');
header('X-Content-Type-Options: nosniff');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'message' => 'Method not allowed.']);
    exit;
}

$honeypot = trim((string)($_POST['website'] ?? ''));
if ($honeypot !== '') {
    echo json_encode(['ok' => true, 'message' => 'Thank you! We will get back to you shortly.']);
    exit;
}

$serviceOptions = [
    'ISO 9001',
    'ISO 45001',
    'ISO 14001'
];

$formData = [
    'name' => trim((string)($_POST['name'] ?? '')),
    'email' => trim((string)($_POST['email'] ?? '')),
    'mobile' => trim((string)($_POST['mobile'] ?? '')),
    'company' => '',
    'about' => trim((string)($_POST['about'] ?? '')),
    'services' => []
];

$companyPost = $_POST['company'] ?? '';
$formData['company'] = is_string($companyPost) ? trim($companyPost) : '';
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
    http_response_code(400);
    echo json_encode(['ok' => false, 'message' => 'Please fill all required fields.']);
    exit;
}

if (!filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'message' => 'Please enter a valid email address.']);
    exit;
}

if (!preg_match('/^[0-9]{10,15}$/', preg_replace('/\D/', '', $formData['mobile']))) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'message' => 'Please enter a valid mobile number (10-15 digits).']);
    exit;
}

require __DIR__ . '/PHPMailer/PHPMailerAutoload.php';

$mailConfig = [
    'username' => getenv('VARKLY_SMTP_USERNAME') ?: '',
    'password' => getenv('VARKLY_SMTP_PASSWORD') ?: '',
    'from_email' => getenv('VARKLY_FROM_EMAIL') ?: 'varklyglobal@gmail.com',
    'from_name' => 'Varkly Global Private Limited'
];

$fromEmail = $mailConfig['from_email'] ?: 'no-reply@localhost';

$attempts = [
    ['host' => 'localhost', 'port' => 25, 'secure' => '', 'autotls' => false, 'auth' => false],
    ['host' => 'relay-hosting.secureserver.net', 'port' => 25, 'secure' => '', 'autotls' => false, 'auth' => false],
];

$applySmtpConfig = function (PHPMailer $mailer, array $cfg) use ($mailConfig) {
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
$successfulAttempt = null;
$errs = [];
foreach ($attempts as $attempt) {
    $applySmtpConfig($mail, $attempt);
    $primaryOk = $mail->send();
    if ($primaryOk) {
        $successfulAttempt = $attempt;
        break;
    }
    $errLine = '[' . $attempt['host'] . ':' . $attempt['port'] . ' secure=' . ($attempt['secure'] ?: 'none') . ' auth=' . ($attempt['auth'] ? 'yes' : 'no') . '] ' . $mail->ErrorInfo;
    $errs[] = $errLine;
    error_log('CONTACT POPUP MAIL SEND FAIL: ' . $errLine);
    $mail->smtpClose();
}

if (!$primaryOk) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'Sorry, your enquiry could not be sent right now. Please try again later.']);
    exit;
}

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
$confirm->send();

echo json_encode(['ok' => true, 'message' => 'Thank you! We will get back to you shortly.']);
