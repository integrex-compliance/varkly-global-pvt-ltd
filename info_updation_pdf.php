<?php
session_start();
require_once 'tcpdf_include.php';
require_once 'dbConnect.php';
date_default_timezone_set('Asia/Kolkata');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$submission = null;

if ($id > 0 && isset($db)) {
    try {
        $stmt = $db->prepare("SELECT * FROM information_updation_forms WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $submission = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        die("Error fetching submission");
    }
}

if (!$submission) {
    die("Submission not found");
}

// Create PDF
$pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);

// Set document information
$pdf->SetCreator('AITF Management Certification Limited');
$pdf->SetAuthor('AITF');
$pdf->SetTitle('Information Updation Form');
$pdf->SetSubject('Information Updation Form');

// Remove default header/footer
$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);

// Set margins
$pdf->SetMargins(15, 15, 15);
$pdf->SetAutoPageBreak(TRUE, 15);

// Add a page
$pdf->AddPage();

// Set font
$pdf->SetFont('helvetica', '', 10);

// Build HTML content
$html = '
<style>
table.meta {
    width: 100%;
    border-collapse: collapse;
}
table.meta td {
    border: 1px solid #000;
    padding: 4px 8px;
    font-size: 9pt;
}
.header-box {
    border: 2px solid #000;
    padding: 12px 10px;
    margin-bottom: 12px;
}
.header-title {
    font-size: 16pt;
    font-weight: bold;
    color: #1e3a8a;
    margin-bottom: 3px;
}
.header-subtitle {
    font-size: 13pt;
    font-weight: bold;
    text-decoration: underline;
}
.field {
    margin-bottom: 10px;
    font-size: 10.5pt;
    line-height: 1.4;
}
.intro {
    margin: 15px 0;
    font-size: 10pt;
    line-height: 1.5;
}
.method {
    margin: 12px 0;
    font-size: 9.5pt;
    font-style: italic;
    line-height: 1.5;
}
h3 {
    font-size: 11pt;
    text-decoration: underline;
    margin: 15px 0 10px 0;
}
.change-row {
    padding: 10px 5px;
    border-bottom: 1px solid #ddd;
    font-size: 10pt;
}
.change-label {
    font-weight: bold;
    margin-bottom: 5px;
}
.details {
    margin-top: 8px;
    padding: 8px;
    background-color: #f5f5f5;
    border-left: 3px solid #666;
    font-size: 9.5pt;
}
.note {
    margin-top: 15px;
    font-size: 9.5pt;
}
.note ul {
    margin: 5px 0 0 20px;
}
.note li {
    margin-bottom: 3px;
}
.footer-box {
    margin-top: 12px;
    border: 2px solid #000;
    padding: 10px;
}
table.sig-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}
table.sig-table td {
    border: 1px solid #000;
    padding: 10px;
    vertical-align: top;
    font-size: 10pt;
}
.review-box {
    height: 70px;
    border: 1px solid #999;
    margin-top: 8px;
    background-color: #fafafa;
}
</style>

<div class="header-box">
    <table style="width: 100%; border: none;" cellpadding="0" cellspacing="0">
        <tr>
            <td style="width: 140px; text-align: left; border: none; vertical-align: middle; padding-right: 10px;">
                <img src="aitfImages/newlogo.png" style="width: 130px; height: auto;">
            </td>
            <td style="text-align: center; border: none; vertical-align: middle;">
                <div style="font-size: 18pt; font-weight: bold; color: #1e3a8a; margin-bottom: 5px;">AITF MANAGEMENT CERTIFICATION LIMITED</div>
                <div style="font-size: 14pt; font-weight: bold; text-decoration: underline;">INFORMATION UPDATION FORM</div>
            </td>
        </tr>
    </table>
</div>

<div class="field">
    <strong>Name of certified organisation:</strong> ' . htmlspecialchars($submission['org_name'], ENT_QUOTES, 'UTF-8') . '
</div>

<div class="field">
    <strong>Certificate number:</strong> ' . htmlspecialchars($submission['certificate_number'], ENT_QUOTES, 'UTF-8') . '
</div>

<p class="intro">
    <strong>This form need to be filled before next periodical/surveillance audit for changes made in your organisation since from last certified by AITF.</strong>
</p>

<p class="method">
    <strong>Method of Filling:</strong> all the fields in sections 1, 2, 3, 4, 5 and 6 are to be completed, use tick Mark (√/☑) whereas appropriate, where not applicable put N.A. or " – "
</p>

<h3>Review of change in data of organisation -</h3>
';

$changes = [
    ['label' => 'Company name', 'change' => 'company_name_change', 'details' => 'company_name_details'],
    ['label' => 'Change of organisation ownership', 'change' => 'ownership_change', 'details' => 'ownership_details'],
    ['label' => 'Change of Legal Status (Ltd / Pvt Ltd etc.)', 'change' => 'legal_status_change', 'details' => 'legal_status_details'],
    ['label' => 'Change of Address/location/s has been certified', 'change' => 'address_change', 'details' => 'address_details'],
    ['label' => 'Addition of site/s to be covered under the audit scope', 'change' => 'site_addition_change', 'details' => 'site_addition_details'],
    ['label' => 'Change in office / Communication address', 'change' => 'office_address_change', 'details' => 'office_address_details'],
    ['label' => 'Telephone, Mobile', 'change' => 'phone_change', 'details' => 'phone_change_details'],
    ['label' => 'E-Mail , Web-site', 'change' => 'email_change', 'details' => 'email_change_details'],
    ['label' => 'Contact person', 'change' => 'contact_person_change', 'details' => 'contact_person_change_details'],
    ['label' => 'Change of certified activity (addition/Reduction) i.e. Scope of the audit', 'change' => 'activity_change', 'details' => 'activity_details'],
    ['label' => 'Change of number of employees (addition/Reduction)', 'change' => 'employee_change', 'details' => 'employee_details']
];

foreach ($changes as $change) {
    $hasChange = $submission[$change['change']] === 'Yes';
    $html .= '<div class="change-row">';
    $html .= '<div class="change-label">' . $change['label'] . ': ';
    $html .= 'No change [' . (!$hasChange ? '✓' : '&nbsp;&nbsp;') . '], ';
    $html .= 'IF change? [' . ($hasChange ? '✓' : '&nbsp;&nbsp;') . ']';
    $html .= '</div>';
    
    if ($hasChange && !empty($submission[$change['details']])) {
        $html .= '<div class="details">' . nl2br(htmlspecialchars($submission[$change['details']], ENT_QUOTES, 'UTF-8')) . '</div>';
    }
    $html .= '</div>';
}

$html .= '
<div style="margin-top: 15px;">
    <div class="change-label">
        Have consultancy services or in-house training been performed after certified by AITF on the subject of ISO 9001:
        [' . ($submission['consultancy_services'] === 'Yes' ? '✓' : '&nbsp;&nbsp;') . '] Yes
        [' . ($submission['consultancy_services'] === 'No' ? '✓' : '&nbsp;&nbsp;') . '] no
    </div>';

if ($submission['consultancy_services'] === 'Yes' && !empty($submission['consultancy_details'])) {
    $html .= '<div style="margin-top: 8px;"><strong>If yes, by whom?:</strong>';
    $html .= '<div class="details">' . nl2br(htmlspecialchars($submission['consultancy_details'], ENT_QUOTES, 'UTF-8')) . '</div></div>';
}

$html .= '</div>

<div class="note">
    <strong>Note –</strong>
    <ul>
        <li>Surveillance manday will be decided with considering present information of the organisation status.</li>
        <li>Any change in organisation production/Service realisation Process flow, organisation brochure, and customer specific requirements, please enclose with this form.</li>
    </ul>
</div>

<div class="footer-box">
    <p style="font-weight: bold; margin: 0 0 10px 0; font-size: 10pt;">We herewith confirm the completeness and accuracy of the change of information given above.</p>
    
    <table class="sig-table" cellpadding="0" cellspacing="0">
        <tr>
            <td style="width: 50%;">
                <strong>Name:</strong><br>' . htmlspecialchars($submission['sign_name'], ENT_QUOTES, 'UTF-8') . '
            </td>
            <td rowspan="3" style="width: 50%; text-align: center;">
                <strong>Sign with duly stamped</strong><br>';

if (!empty($submission['signature_image'])) {
    $sig_path = $submission['signature_image'];
    $ext = strtolower(pathinfo($sig_path, PATHINFO_EXTENSION));
    if ($ext !== 'pdf' && file_exists($sig_path)) {
        $html .= '<br><img src="' . $sig_path . '" style="max-width: 160px; max-height: 70px;">';
    } else {
        $html .= '<br><em>[Signature]</em>';
    }
}

$html .= '
            </td>
        </tr>
        <tr>
            <td><strong>Designation:</strong><br>' . htmlspecialchars($submission['sign_designation'], ENT_QUOTES, 'UTF-8') . '</td>
        </tr>
        <tr>
            <td><strong>Date:</strong><br>' . htmlspecialchars($submission['sign_date'], ENT_QUOTES, 'UTF-8') . '</td>
        </tr>
    </table>
</div>

<div class="footer-box">
    <strong style="font-size: 10pt;">FOR COMMUNICATION TO AITF- REGISTERED OFFICE ADDRESS:</strong>
    <p style="margin: 5px 0 0 0; font-size: 9.5pt; line-height: 1.4;">
        <strong>AITF MANAGEMENT CERTIFICATION LIMITED</strong><br>
        Devi Indrayani Wing B 26, Gat No. 382+3+4/1, Talawade, Pune – 411 062. Maharashtra, India.<br>
        <strong>OFFICE PHONE</strong> ☎ 020 65116677, <strong>WEB SITE</strong> – www.aitf.co.in<br>
        <strong>Communication MAIL ID</strong> – aitfmcl@gmail.com (CERTIFICATION MANAGER)
    </p>
</div>

<div class="footer-box">
    <strong style="font-size: 10pt;">FOR AITF REVIEW :</strong>
    <div class="review-box">
        <p style="text-align: right; margin: 50px 10px 0 0; font-size: 9pt; font-style: italic;">Sign of reviewer (AITF)</p>
    </div>
</div>

<table class="meta" style="margin-top: 15px;" cellpadding="0" cellspacing="0">
    <tr>
        <td><strong>Form No. F 7.31</strong></td>
        <td><strong>Rev.:</strong>00, <strong>Date:</strong> 01.10.2013</td>
        <td><strong>Issue.:</strong> 01, <strong>Date:</strong> 01.10.2013</td>
        <td><strong>Page:</strong> 1 of 1</td>
    </tr>
</table>
';

// Write HTML
$pdf->writeHTML($html, true, false, true, false, '');

// Output PDF
$filename = 'Information_Updation_Form_' . $submission['org_name'] . '_' . date('Y-m-d') . '.pdf';
$pdf->Output($filename, 'D'); // 'D' = force download
?>
