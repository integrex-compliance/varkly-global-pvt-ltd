<?php

//============================================================+
// File name   : example_003.php
// Begin       : 2008-03-04
// Last Update : 2013-05-14
//
// Description : Example 003 for TCPDF class
//               Custom Header and Footer
//
// Author: Nicola Asuni
//
// (c) Copyright:
//               Nicola Asuni
//               Tecnick.com LTD
//               www.tecnick.com
//               info@tecnick.com
//============================================================+

/**
 * Creates an example PDF TEST document using TCPDF
 * @package com.tecnick.tcpdf
 * @abstract TCPDF - Example: Custom Header and Footer
 * @author Nicola Asuni
 * @since 2008-03-04
 */
// Include the main TCPDF library (search for installation path).
require_once('tcpdf_include.php');
include_once './dbConnect.php';
date_default_timezone_set('Asia/Kolkata');
$issuerCfg = @include __DIR__ . '/invoiceIssuerConfig.php';
$issuerCfg = is_array($issuerCfg) ? $issuerCfg : [];
// Ensure no stray output breaks PDF headers
while (ob_get_level() > 0) {
    ob_end_clean();
}
ob_start();

$invoiceid = "";
$total_amt = "";
$innvoice = "";
$invoiceSvc = "";
$invDate = "";
$netPrice = "";
$svcTax = "";
$swachBharat = "";
$krushiKalyan = "";
$gsts = "";
$firmSign = "";
$signaturePath = '';

$customer = "SELECT * FROM customer_info WHERE id = :id";
$statement = $db->prepare($customer);
$statement->bindParam(':id', $_POST['invoiceCustomerId']);
$statement->execute();
$customerInfo = $statement->fetch();

$consultingFirm = "SELECT * FROM consulting_firm ";
$statement = $db->prepare($consultingFirm);
$statement->execute();
$firmInfo = $statement->fetch();
$firmSign = $firmInfo["signature"];
$issuerGstin = $issuerCfg['gstin_no'] ?? '27AAJCA6651K1ZB';
$issuerPan = $issuerCfg['pan_no'] ?? ($firmInfo['pan_no'] ?? '');
$issuerBank = $issuerCfg['bank_name'] ?? ($firmInfo['firm_bank'] ?? '');
$issuerBankAddress = $issuerCfg['bank_address'] ?? ($firmInfo['bank_address'] ?? '');
$issuerAcNo = $issuerCfg['bank_ac_no'] ?? ($firmInfo['bank_ac_no'] ?? '');
$issuerIfsc = $issuerCfg['bank_ifsc_code'] ?? ($firmInfo['bank_ifsc_code'] ?? '');
$issuerMicr = $issuerCfg['bank_micr_no'] ?? ($firmInfo['bank_micr_no'] ?? '');

$defaultSignatureFile = __DIR__ . '/aitfImages/ksign.png';
if (@file_exists($defaultSignatureFile)) {
    $signaturePath = str_replace('\\', '/', $defaultSignatureFile);
} elseif (!empty($firmSign)) {
    $candidate = $firmSign;
    if (!file_exists($candidate)) {
        $candidate = __DIR__ . '/' . ltrim($firmSign, '/\\');
    }
    if (file_exists($candidate)) {
        $signaturePath = str_replace('\\', '/', $candidate);
    }
}



if (isset($_POST['invoiceId']) && !empty($_POST['invoiceId'])) {
    $invoiceid = $_POST['invoiceId'];
    $netPriceCalc = isset($_POST['finalNetPrice']) ? (float) $_POST['finalNetPrice'] : 0.0;
    $serviceAmts = null;
    if (isset($_POST['finalInvoiceServiceAmt']) && is_array($_POST['finalInvoiceServiceAmt'])) {
        $serviceAmts = $_POST['finalInvoiceServiceAmt'];
    } elseif (isset($_POST['invoiceServiceAmt']) && is_array($_POST['invoiceServiceAmt'])) {
        $serviceAmts = $_POST['invoiceServiceAmt'];
    }
    if (is_array($serviceAmts)) {
        $svcSum = 0.0;
        foreach ($serviceAmts as $amt) {
            if ($amt === '' || $amt === null) {
                continue;
            }
            if (is_numeric($amt)) {
                $svcSum += (float) $amt;
            }
        }
        if ($svcSum > 0) {
            $netPriceCalc = $svcSum;
        }
    }
    $netPriceCalcStr = number_format($netPriceCalc, 2, '.', '');
    if ($_POST["finalTaxtype"] == "IGST") {
        $sgst = "NA";
        $cgst = "NA";
        $igstAmt = round($netPriceCalc * 0.18, 2);
        $igst = number_format($igstAmt, 2, '.', '');
        $total_amt = round($netPriceCalc + $igstAmt, 2);
        $gsts = '<tr><td colspan="2" style="text-align:right">IGST@18%</td><td> ' . formatIndianMoney($igstAmt) . ' </td></tr>';
    } else if ($_POST["finalTaxtype"] == "CGST & SGST") {
        $igst = 'NA';
        $cgstAmt = round($netPriceCalc * 0.09, 2);
        $sgstAmt = round($netPriceCalc * 0.09, 2);
        $cgst = number_format($cgstAmt, 2, '.', '');
        $sgst = number_format($sgstAmt, 2, '.', '');
        $total_amt = round($netPriceCalc + $cgstAmt + $sgstAmt, 2);
        $gsts = '<tr><td colspan="2" style="text-align:right">CGST@9%</td><td> ' . formatIndianMoney($cgstAmt) . ' </td></tr>
                <tr><td colspan="2" style="text-align:right">SGST@9%</td><td> ' . formatIndianMoney($sgstAmt) . ' </td></tr>';
    }

    $invoiceUpdate = "UPDATE `invoice_details` SET `customer_id`= :customer,`invoice_date`= :date,`state`= :state,`state_code`= :statecode,`net_price`= :netprice,"
            . "`igst`= :igst,`cgst`= :cgst,`sgst`= :sgst,`tax_type`= :taxtype,`final_amount`= :totalAmt WHERE `invoice_id` = :id";
    $statement = $db->prepare($invoiceUpdate);
    $statement->bindParam(':id', $invoiceid);
    $statement->bindParam(':customer', $_POST["invoiceconsultingFirmName"]);
    $statement->bindParam(':date', date("Y-m-d", strtotime($_POST['invoiceDt'])));
    $statement->bindParam(':state', $_POST['invoiceState']);
    $statement->bindParam(':statecode', $_POST['invoiceStateCode']);
    $statement->bindParam(':netprice', $netPriceCalcStr);
    $statement->bindParam(':igst', $igst);
    $statement->bindParam(':cgst', $cgst);
    $statement->bindParam(':sgst', $sgst);
    $statement->bindParam(':taxtype', $_POST["finalTaxtype"]);
    $statement->bindParam(':totalAmt', $total_amt);
    $statement->execute();

    $invoiceInfo = "SELECT * FROM invoice_details WHERE invoice_id = :id";
    $statement = $db->prepare($invoiceInfo);
    $statement->bindParam(':id', $invoiceid);
    $statement->execute();
    $innvoice = $statement->fetch();
    $invno = $innvoice['invoice_no'];
    $proformaprefix = $innvoice['profarma_prefix'];

    $dltService = "DELETE FROM invoice_services WHERE invoice_ids = :id";
    $statement = $db->prepare($dltService);
    $statement->bindParam(':id', $invoiceid);
    $statement->execute();

    if (isset($_POST['finalInvoiceService']) && isset($_POST['finalInvoiceServiceAmt'])) {
        $serviceArray = $_POST['finalInvoiceService'];
        $serviceAmtArray = $_POST['finalInvoiceServiceAmt'];
        $count = 0;
        foreach ($serviceArray as $service) {
            if ($serviceArray[$count] != "") {
                $invoiceServices = "INSERT INTO invoice_services (invoice_ids, service_desc, service_amount) VALUES (:id,:service,:amount)";
                $statement = $db->prepare($invoiceServices);
                $statement->bindParam(':id', $invoiceid);
                $statement->bindParam(':service', $serviceArray[$count]);
                $statement->bindParam(':amount', $serviceAmtArray[$count]);
                $statement->execute();
                $count++;
            }
        }
    }

    $invDate = $_POST['invoiceDt'];
    $netPrice = $netPriceCalcStr;
    $state = $_POST["invoiceState"];
    $stateCode = $_POST["invoiceStateCode"];

    $invoiceInfo = "SELECT * FROM invoice_details WHERE invoice_id = :id";
    $statement = $db->prepare($invoiceInfo);
    $statement->bindParam(':id', $_POST['invoiceId']);
    $statement->execute();
    $innvoice = $statement->fetch();

    $invoiceDetail = "SELECT * FROM invoice_services WHERE invoice_ids = :id";
    $statement = $db->prepare($invoiceDetail);
    $statement->bindParam(':id', $_POST['invoiceId']);
    $statement->execute();
    $invoiceSvc = $statement->fetchAll();

    $invno = $innvoice['final_invoice_no'];
    $invDate = $innvoice['invoice_date'];
    $netPriceCalc = is_numeric($innvoice['net_price']) ? (float) $innvoice['net_price'] : 0.0;
    $svcSum = 0.0;
    foreach ($invoiceSvc as $svc) {
        if (isset($svc['service_amount']) && is_numeric($svc['service_amount'])) {
            $svcSum += (float) $svc['service_amount'];
        }
    }
    if ($svcSum > 0) {
        $netPriceCalc = $svcSum;
    }
    $netPrice = number_format($netPriceCalc, 2, '.', '');
    $sgst = $innvoice['sgst'];
    $cgst = $innvoice["cgst"];
    $igst = $innvoice['igst'];
    $total_amt = $innvoice['final_amount'];
    $state = $innvoice['state'];
    $stateCode = $innvoice['state_code'];
    $finalprefix = $innvoice['final_prefix'];
    $finalprefix = preg_replace('/^CD/i', 'VGPL', (string) $finalprefix);
    

    if ($innvoice["tax_type"] == "CGST & SGST") {
        $igst = 'NA';
        $cgstAmt = round($netPriceCalc * 0.09, 2);
        $sgstAmt = round($netPriceCalc * 0.09, 2);
        $cgst = number_format($cgstAmt, 2, '.', '');
        $sgst = number_format($sgstAmt, 2, '.', '');
        $total_amt = round($netPriceCalc + $cgstAmt + $sgstAmt, 2);
        $gsts = '<tr><td colspan="2" style="text-align:right">CGST@9%</td><td> ' . formatIndianMoney($cgstAmt) . ' </td></tr>
                <tr><td colspan="2" style="text-align:right">SGST@9%</td><td> ' . formatIndianMoney($sgstAmt) . ' </td></tr>';
    } else if ($innvoice["tax_type"] == "IGST") {
        $cgst = "NA";
        $sgst = "NA";
        $igstAmt = round($netPriceCalc * 0.18, 2);
        $igst = number_format($igstAmt, 2, '.', '');
        $total_amt = round($netPriceCalc + $igstAmt, 2);
        $gsts = '<tr><td colspan="2" style="text-align:right">IGST@18%</td><td> ' . formatIndianMoney($igstAmt) . ' </td></tr>';
    }
}

if (isset($_POST['invoiceid']) && !empty($_POST['invoiceid'])) {

    $invoiceInfo = "SELECT * FROM invoice_details WHERE invoice_id = :id";
    $statement = $db->prepare($invoiceInfo);
    $statement->bindParam(':id', $_POST['invoiceid']);
    $statement->execute();
    $innvoice = $statement->fetch();

    $invoiceDetail = "SELECT * FROM invoice_services WHERE invoice_ids = :id";
    $statement = $db->prepare($invoiceDetail);
    $statement->bindParam(':id', $_POST['invoiceid']);
    $statement->execute();
    $invoiceSvc = $statement->fetchAll();

    $invno = $innvoice['final_invoice_no'];
    $invDate = $innvoice['invoice_date'];
    $netPriceCalc = is_numeric($innvoice['net_price']) ? (float) $innvoice['net_price'] : 0.0;
    $svcSum = 0.0;
    foreach ($invoiceSvc as $svc) {
        if (isset($svc['service_amount']) && is_numeric($svc['service_amount'])) {
            $svcSum += (float) $svc['service_amount'];
        }
    }
    if ($svcSum > 0) {
        $netPriceCalc = $svcSum;
    }
    $netPrice = number_format($netPriceCalc, 2, '.', '');
    $sgst = $innvoice['sgst'];
    $cgst = $innvoice["cgst"];
    $igst = $innvoice['igst'];
    $total_amt = $innvoice['final_amount'];
    $state = $innvoice['state'];
    $stateCode = $innvoice['state_code'];
    $finalprefix = $innvoice['final_prefix'];
    $finalprefix = preg_replace('/^CD/i', 'VGPL', (string) $finalprefix);

    if ($innvoice["tax_type"] == "CGST & SGST") {
        $igst = 'NA';
        $cgstAmt = round($netPriceCalc * 0.09, 2);
        $sgstAmt = round($netPriceCalc * 0.09, 2);
        $cgst = number_format($cgstAmt, 2, '.', '');
        $sgst = number_format($sgstAmt, 2, '.', '');
        $total_amt = round($netPriceCalc + $cgstAmt + $sgstAmt, 2);
        $gsts = '<tr><td colspan="2" style="text-align:right">CGST@9%</td><td> ' . formatIndianMoney($cgstAmt) . ' </td></tr>
                <tr><td colspan="2" style="text-align:right">SGST@9%</td><td> ' . formatIndianMoney($sgstAmt) . ' </td></tr>';
    } else if ($innvoice["tax_type"] == "IGST") {
        $cgst = "NA";
        $sgst = "NA";
        $igstAmt = round($netPriceCalc * 0.18, 2);
        $igst = number_format($igstAmt, 2, '.', '');
        $total_amt = round($netPriceCalc + $igstAmt, 2);
        $gsts = '<tr><td colspan="2" style="text-align:right">IGST@18%</td><td> ' . formatIndianMoney($igstAmt) . ' </td></tr>';
    }
}

// Extend the TCPDF class to create custom Header and Footer
class MYPDF extends TCPDF {

    protected $processId = 0;
    protected $header = '';
    protected $footer = '';
    static $errorMsg = '';

    //Page header
    public function Header() {
        $watermarkFile = __DIR__ . '/imageused/varkley-logo.png';
        if (@file_exists($watermarkFile)) {
            $pageW = $this->getPageWidth();
            $pageH = $this->getPageHeight();
            $margins = $this->getMargins();
            $usableW = $pageW - ($margins['left'] + $margins['right']);
            $usableH = $pageH - ($margins['top'] + $margins['bottom']);

            $imgW = $usableW * 0.72;
            $imgRatio = 1.0;
            $imgInfo = @getimagesize($watermarkFile);
            if (is_array($imgInfo) && !empty($imgInfo[0]) && !empty($imgInfo[1])) {
                $imgRatio = $imgInfo[1] / $imgInfo[0];
            }
            $imgH = $imgW * $imgRatio;
            if ($imgH > ($usableH * 0.72)) {
                $imgH = $usableH * 0.72;
                $imgW = $imgH / $imgRatio;
            }
            $x = ($pageW - $imgW) / 2;
            $y = ($pageH - $imgH) / 2;

            $this->SetAlpha(0.10);
            $this->Image($watermarkFile, $x, $y, $imgW, $imgH, 'PNG', '', '', false, 300, '', false, false, 0, false, false, false);
            $this->SetAlpha(1);
        }
        $logoFile = __DIR__ . '/imageused/varkley-logo.png';
        if (@file_exists($logoFile)) {
            $this->Image($logoFile, 12, 3, 0, 22, 'PNG', '', 'T', false, 300, '', false, false, 0, false, false, false);
        }
        $this->SetTextColor(16, 14, 63);
        $this->SetFont('times', 'B', 22);
        $this->SetXY(20, 5);
        $this->Cell($this->getPageWidth() - 40, 10, 'Varkly Global Private Limited', 0, false, 'C', 0, '', 0, false, 'M', 'M');

        $this->SetFont('times', 'B', 14);
        $this->SetTextColor(33, 184, 184);
        $this->SetXY(20, 14);
        $this->Cell($this->getPageWidth() - 40, 8, 'ISO Certification Registered', 0, false, 'C', 0, '', 0, false, 'M', 'M');

//        $this->SetFont('times', 'B', 12);
//        $this->Ln(7);
//        $this->SetXY(60, 15);
//        $this->SetTextColor(128, 184, 224);
//        $this->Cell(0, 15, '(NABCB ACCREDITED CERTIFICATION REGISTRAR FOR QMS)', 0, false, 'C', 0, '', 0, false, 'M', 'M');

        $this->SetFont('times', 'B', 12);
        $this->SetXY(0, 21);
        $this->SetTextColor(16, 14, 63);
        $this->Cell(0, 8, '(TAX INVOICE)', 0, false, 'C', 0, '', 0, false, 'M', 'M');
//
//        $this->Line(5, 5, $this->getPageWidth() - 5, 5);
//
//        $this->Line($this->getPageWidth() - 5, 5, $this->getPageWidth() - 5, $this->getPageHeight() - 5);
//        $this->Line(5, $this->getPageHeight() - 5, $this->getPageWidth() - 5, $this->getPageHeight() - 5);
//        $this->Line(5, 5, 5, $this->getPageHeight() - 5);
    }

    // Page footer
    public function Footer() {
        // Position at 15 mm from bottom
        // Set font
        $this->SetFont('times', 'I', 12);
        $this->SetXY(0, -8);
        // Page number
        // $this->Cell(0, 10, 'Page ' . $this->getAliasNumPage() . '/' . $this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
        $this->writeHTMLCell(0, 0, '', '', '', 0, 0, false, "L", true);
//        $this->SetFont('helvetica', 'B', 12);
//        $this->Ln(7);
//        $this->Cell(0, 15, 'CERTIFICATION SERVICE AGREEMENT (FEES STRUCTURE)', 0, false, 'C', 0, '', 0, false, 'M', 'M');
    }

}

// create new PDF document
$pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// set document information
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Varkly Global Private Limited');
$pdf->SetTitle('Final Invoice');
$pdf->SetSubject('Varkly Global Private Limited');
$pdf->SetKeywords('Varkly Global Private Limited, PDF, tax invoice');

// set default header data
$pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE, PDF_HEADER_STRING);

// set header and footer fonts
$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

// set default monospaced font
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

// set margins
$pdf->SetMargins(PDF_MARGIN_LEFT, 25, 5);
$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

// set auto page breaks
$pdf->SetAutoPageBreak(TRUE, 9);

// set image scale factor
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

// set some language-dependent strings (optional)
if (@file_exists(dirname(__FILE__) . '/lang/eng.php')) {
    require_once(dirname(__FILE__) . '/lang/eng.php');
    $pdf->setLanguageArray($l);
}
// ---------------------------------------------------------
// set font
$pdf->SetFont('times', '', 12);

/// add a page
$pdf->AddPage();

// writeHTML($html, $ln=true, $fill=false, $reseth=false, $cell=false, $align='')
// writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)
//echo $firmName;
// create some HTML content
//$html = '<table><tr><td width="10%" style="text-align:right"><img src="" alt="logo" height="50" width="50"></td><td width="90%" style="text-align:center; color:blue; font-size:1.6em; vertical-align: middle;"><br><span style="font-size:0.6em"></span> </td></tr>
//        <tr><td></td></tr></table>
//        <h2  style="text-align:center"><i>Varkly Global</i></h2>
//        <h2  style="text-align:center">(NABCB Accredited Certification Registrar for QMS)</h2>
//        <h2  style="text-align:center">PROFORMA INVOICE</h2>';
// output the HTML content
//$pdf->writeHTML($html, true, false, true, false, '');
// create some HTML content
$subtable = '<table border="2" cellspacing="6" cellpadding="4"><tr><td>a</td><td>b</td></tr><tr><td>c</td><td>d</td></tr></table>';

$taxTypeVal = '';
if (isset($_POST['finalTaxtype'])) {
    $taxTypeVal = $_POST['finalTaxtype'];
} elseif (isset($innvoice['tax_type'])) {
    $taxTypeVal = $innvoice['tax_type'];
} else {
    $taxTypeVal = 'CGST & SGST';
}
$taxIsCgstSgst = ($taxTypeVal === 'CGST & SGST');

$serviceRow = '';
if (isset($_POST['finalInvoiceService']) && isset($_POST['finalInvoiceServiceAmt'])) {
    $serviceArray = $_POST['finalInvoiceService'];
    $serviceAmtArray = $_POST['finalInvoiceServiceAmt'];
    $count = 0;
    foreach ($serviceArray as $service) {
        $rowHeight = '260px';
        $serviceRow .= '<tr>'
            . '<td width="5%" style="border-right:1px solid #000; border-bottom:0; height:' . $rowHeight . ';" valign="top">' . ($count + 1) . '</td>'
            . '<td width="' . ($taxIsCgstSgst ? '15' : '18') . '%" style="border-right:1px solid #000; border-bottom:0; height:' . $rowHeight . ';" valign="top">' . ($serviceArray[$count] ?? '') . '</td>'
            . '<td width="12%" style="border-right:1px solid #000; border-bottom:0; height:' . $rowHeight . ';" valign="top" align="center"><nobr>998311</nobr></td>'
            . '<td width="' . ($taxIsCgstSgst ? '15' : '16') . '%" style="border-right:1px solid #000; border-bottom:0; height:' . $rowHeight . ';" valign="top" align="right"><nobr>' . formatIndianMoney($serviceAmtArray[$count] ?? 0) . '</nobr></td>'
            . '<td width="' . ($taxIsCgstSgst ? '15' : '16') . '%" style="border-right:1px solid #000; border-bottom:0; height:' . $rowHeight . ';" valign="top" align="right"></td>'
            . '<td width="' . ($taxIsCgstSgst ? '12' : '14') . '%" style="border-right:1px solid #000; border-bottom:0; height:' . $rowHeight . ';" valign="top" align="right"></td>'
            . ($taxIsCgstSgst
                ? '<td width="12%" style="border-right:1px solid #000; border-bottom:0; height:' . $rowHeight . ';" valign="top" align="right"></td>'
                : '')
            . '<td width="' . ($taxIsCgstSgst ? '14' : '19') . '%" style="border-bottom:0; height:' . $rowHeight . ';" valign="top" align="right"></td>'
            . '</tr>';
        $count++;
    }
} else {
    $count = 0;
    foreach ($invoiceSvc as $svc) {
        $rowHeight = '260px';
        $serviceRow .= '<tr>'
            . '<td width="5%" style="border-right:1px solid #000; border-bottom:0; height:' . $rowHeight . ';" valign="top">' . ($count + 1) . '</td>'
            . '<td width="' . ($taxIsCgstSgst ? '15' : '18') . '%" style="border-right:1px solid #000; border-bottom:0; height:' . $rowHeight . ';" valign="top">' . $svc['service_desc'] . '</td>'
            . '<td width="12%" style="border-right:1px solid #000; border-bottom:0; height:' . $rowHeight . ';" valign="top" align="center"><nobr>998311</nobr></td>'
            . '<td width="' . ($taxIsCgstSgst ? '15' : '16') . '%" style="border-right:1px solid #000; border-bottom:0; height:' . $rowHeight . ';" valign="top" align="right"><nobr>' . formatIndianMoney($svc['service_amount']) . '</nobr></td>'
            . '<td width="' . ($taxIsCgstSgst ? '15' : '16') . '%" style="border-right:1px solid #000; border-bottom:0; height:' . $rowHeight . ';" valign="top" align="right"></td>'
            . '<td width="' . ($taxIsCgstSgst ? '12' : '14') . '%" style="border-right:1px solid #000; border-bottom:0; height:' . $rowHeight . ';" valign="top" align="right"></td>'
            . ($taxIsCgstSgst
                ? '<td width="12%" style="border-right:1px solid #000; border-bottom:0; height:' . $rowHeight . ';" valign="top" align="right"></td>'
                : '')
            . '<td width="' . ($taxIsCgstSgst ? '14' : '19') . '%" style="border-bottom:0; height:' . $rowHeight . ';" valign="top" align="right"></td>'
            . '</tr>';
        $count++;
    }
}
$cgstNum = is_numeric($cgst) ? (float) $cgst : 0.0;
$sgstNum = is_numeric($sgst) ? (float) $sgst : 0.0;
$igstNum = is_numeric($igst) ? (float) $igst : 0.0;

$taxSummaryTable = '';
if ($taxTypeVal === 'CGST & SGST') {
    $taxSummaryTable = '<table border="1" cellspacing="0" cellpadding="4" width="100%" style="font-family:helvetica; font-size:9.5px; line-height:13px; table-layout:fixed;">
        <tr>
            <th width="18%">HSN/SAC</th>
            <th width="18%" align="right">Taxable Value</th>
            <th width="10%" align="right">CGST %</th>
            <th width="14%" align="right">CGST Amt</th>
            <th width="10%" align="right">SGST %</th>
            <th width="14%" align="right">SGST Amt</th>
            <th width="16%" align="right">Total Tax</th>
        </tr>
        <tr>
            <td width="18%">998311</td>
            <td width="18%" align="right">' . formatIndianMoney($netPrice) . '</td>
            <td width="10%" align="right">9%</td>
            <td width="14%" align="right">' . formatIndianMoney($cgstNum) . '</td>
            <td width="10%" align="right">9%</td>
            <td width="14%" align="right">' . formatIndianMoney($sgstNum) . '</td>
            <td width="16%" align="right">' . formatIndianMoney($cgstNum + $sgstNum) . '</td>
        </tr>
    </table>';
} else {
    $taxSummaryTable = '<table border="1" cellspacing="0" cellpadding="4" width="100%" style="font-family:helvetica; font-size:9.5px; line-height:13px; table-layout:fixed;">
        <tr>
            <th width="25%">HSN/SAC</th>
            <th width="25%" align="right">Taxable Value</th>
            <th width="15%" align="right">IGST %</th>
            <th width="20%" align="right">IGST Amt</th>
            <th width="15%" align="right">Total Tax</th>
        </tr>
        <tr>
            <td width="25%">998311</td>
            <td width="25%" align="right">' . formatIndianMoney($netPrice) . '</td>
            <td width="15%" align="right">18%</td>
            <td width="20%" align="right">' . formatIndianMoney($igstNum) . '</td>
            <td width="15%" align="right">' . formatIndianMoney($igstNum) . '</td>
        </tr>
    </table>';
}

$summaryTop = 'border-top:1px solid #000;';
$totalsRows = '<tr>'
    . '<td width="5%" style="' . $summaryTop . ' border-right:1px solid #000;" valign="middle" align="center"></td>'
    . '<td width="' . ($taxIsCgstSgst ? '15' : '18') . '%" style="' . $summaryTop . ' border-right:1px solid #000;" valign="middle" align="left"><b>Summary</b></td>'
    . '<td width="12%" style="' . $summaryTop . ' border-right:1px solid #000;" valign="middle" align="center"></td>'
    . '<td width="' . ($taxIsCgstSgst ? '15' : '16') . '%" style="' . $summaryTop . ' border-right:1px solid #000;" valign="middle" align="right"></td>'
    . '<td width="' . ($taxIsCgstSgst ? '15' : '16') . '%" style="' . $summaryTop . ' border-right:1px solid #000;" valign="middle" align="right"><nobr>' . formatIndianMoney($netPrice) . '</nobr></td>'
    . '<td width="' . ($taxIsCgstSgst ? '12' : '14') . '%" style="' . $summaryTop . ' border-right:1px solid #000;" valign="middle" align="right"><nobr>' . formatIndianMoney($taxIsCgstSgst ? $cgstNum : $igstNum) . '</nobr></td>'
    . ($taxIsCgstSgst
        ? '<td width="12%" style="' . $summaryTop . ' border-right:1px solid #000;" valign="middle" align="right"><nobr>' . formatIndianMoney($sgstNum) . '</nobr></td>'
        : '')
    . '<td width="' . ($taxIsCgstSgst ? '14' : '19') . '%" style="' . $summaryTop . '" valign="middle" align="right"><b><nobr>' . formatIndianMoney($total_amt) . '</nobr></b></td>'
    . '</tr>';

$html = '
<table border="1" cellspacing="1" cellpadding="4">	
    <tr >
    <td height="100" style="font-family:times; font-size:11px; line-height:14px;"><b>Billed To - <br>NAME: ' . $customerInfo['customer_name']. '</b><br><b>ADDRESS: </b>' . $customerInfo['address'] . ' 
      <br> <br><b>GSTIN No.: </b>' . $customerInfo['gstin_no'] . '
        <br><b>STATE: </b>' . $state . '&nbsp; &nbsp; &nbsp; <b>STATE CODE: </b>' . $stateCode . '
    </td>
    <td style="font-family:times; font-size:11px; line-height:14px;">
        <div style="font-size:12.5px; font-weight:bold;">INVOICE NO: ' . $finalprefix . '-' . $invno . '</div>
        <br/><b>DATE:</b> ' . date("d.m.Y", strtotime($invDate)) . '
    </td>
    </tr>
    <tr><td colspan="2"><b>SAC code : </b> 998311</td></tr>
    </table>
    <br/>
    <table cellspacing="0" cellpadding="6" width="100%" style="border:1px solid #000; table-layout:fixed;">
        <tr>
            <th width="5%" style="border-right:1px solid #000; border-bottom:1px solid #000;">S.N.</th>
            <th width="' . ($taxIsCgstSgst ? '15' : '18') . '%" style="border-right:1px solid #000; border-bottom:1px solid #000;">Service</th>
            <th width="12%" style="border-right:1px solid #000; border-bottom:1px solid #000;"><nobr>HSN/SAC</nobr></th>
            <th width="' . ($taxIsCgstSgst ? '15' : '16') . '%" style="border-right:1px solid #000; border-bottom:1px solid #000;" align="right"><nobr>Amount(INR)</nobr></th>
            <th width="' . ($taxIsCgstSgst ? '15' : '16') . '%" style="border-right:1px solid #000; border-bottom:1px solid #000;" align="right">Taxable</th>
            <th width="' . ($taxIsCgstSgst ? '12' : '14') . '%" style="border-right:1px solid #000; border-bottom:1px solid #000;" align="right">' . ($taxIsCgstSgst ? 'CGST' : 'IGST') . '</th>'
            . ($taxIsCgstSgst ? '<th width="12%" style="border-right:1px solid #000; border-bottom:1px solid #000;" align="right">SGST</th>' : '')
            . '<th width="' . ($taxIsCgstSgst ? '14' : '19') . '%" style="border-bottom:1px solid #000;" align="right">Total</th>' . '
        </tr>
        ' . $serviceRow . '
        ' . $totalsRows . '
    </table>
    ' . $taxSummaryTable . '
    <table border="1" cellspacing="0" cellpadding="4">
        <tr>
            <td><b>Amount Chargeable (in words):</b> INR ' . convertToWord($total_amt) . '</td>
        </tr>
    </table>
    <table border="1" cellspacing="0" cellpadding="6">
        <tr>
            <td style="font-family:helvetica; font-size:9.5px; line-height:13px;">
                <b>NOTE-</b>
                <ul style="margin:0; padding-left:16px;">
                    <li>Please issue a payment in favor of Varkly Global. Cash Payment is not acceptable.</li>
                    <li><b>GSTIN No.: ' . $issuerGstin . ',</b></li>
                    <li>PAN Number : ' . $issuerPan . '</li>
                    <li>Bank details: ' . $issuerBank . ' Address - ' . $issuerBankAddress . '</li>
                    <li>Current Account No.- ' . $issuerAcNo . ',IFSC Code - ' . $issuerIfsc . ', MICR No.- ' . $issuerMicr . '</li>
                    <li>For late payment interest will be charged at a rate of 10 % per month.</li>
                    <li>Signature not required if invoice is computer generated and send by registered A/c mail ID i.e. "varklyglobal@gmail.com".</li>
                </ul>
            </td>
        </tr>
    </table>
    <table border="1" cellspacing="1" cellpadding="4"> 
    <tr><td style="text-align:left;border-top:0.1px solid white; font-family:helvetica; font-size:9.5px; line-height:13px;"><b>Registered office Address -</b><br/>
    Office No. F, Stilt Floor, Building C-3, Suryoday Complex, Kalbhornagar, Akurdi,<br/>
    Tahsil-Haveli, Dist-Pune-411019, Maharashtra, India<br/>
    (PH) 8624942427<br/>
    Mail : varklyglobal@gmail.com <br/> 
    Web – www.varklyglobal.com <br/> 
    </td>
    <td style="text-align:right;border-bottom:0.1px solid white; font-family:helvetica; font-size:9.5px; line-height:13px;"><b>Varkly Global</b><br/>
    ' . ($signaturePath !== '' ? '<img src="' . $signaturePath . '" alt="logo" height="50" width="90"><br/>' : '') . '
    Administrator
    </td>
    </tr>
    </table>
    <br/>
    <table border="0" cellspacing="0" cellpadding="6">
        <tr><td align="center"><b>This is a Computer Generated Invoice</b></td></tr>
    </table>';

// output the HTML content
$pdf->writeHTML($html, true, false, true, false, '');

//Close and output PDF document
while (ob_get_level() > 0) {
    ob_end_clean();
}
$pdf->Output('Final Invoice.pdf', 'I');

//============================================================+
// END OF FILE
//============================================================+

function convertcash($num, $currency) {
    if (strlen($num) > 3) {
        $lastthree = substr($num, strlen($num) - 3, strlen($num));
        $restunits = substr($num, 0, strlen($num) - 3); // extracts the last three digits 
        $restunits = (strlen($restunits) % 2 == 1) ? "0" . $restunits : $restunits; // explodes the remaining digits in 2's formats, adds a zero in the beginning to maintain the 2's grouping. 
        $explrestunits = "";
        $expunit = str_split($restunits, 2);
        for ($i = 0; $i < sizeof($expunit); $i++) {
            $explrestunits .= (int) $expunit[$i] . ","; // creates each of the 2's group and adds a comma to the end 
        }

        $thecash = $explrestunits . $lastthree;
    } else {
        $thecash = $num;
    }
    return $currency . $thecash . ".00"; // writes the final format where $currency is the currency symbol. 
}

function formatIndianMoney($value, $decimals = 2) {
    if (!is_numeric($value)) {
        return (string) $value;
    }
    $negative = ((float) $value) < 0;
    $value = abs((float) $value);
    $formatted = number_format($value, $decimals, '.', '');
    $parts = explode('.', $formatted, 2);
    $intPart = $parts[0];
    $decPart = $parts[1] ?? '';
    if (strlen($intPart) > 3) {
        $last3 = substr($intPart, -3);
        $rest = substr($intPart, 0, -3);
        $rest = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest);
        $intPart = $rest . ',' . $last3;
    }
    $out = $intPart;
    if ($decimals > 0) {
        $out .= '.' . str_pad($decPart, $decimals, '0');
    }
    return $negative ? '-' . $out : $out;
}

function convertToWord($number) {
    $amountStr = number_format((float) $number, 2, '.', '');
    [$rupeesStr, $paiseStr] = array_pad(explode('.', $amountStr, 2), 2, '00');
    $no = (int) $rupeesStr;
    $paise = (int) $paiseStr;
    $hundred = null;
    $digits_1 = strlen((string) $no);
    $i = 0;
    $str = array();
    $words = array('0' => 'Zero', '1' => 'One', '2' => 'Two',
        '3' => 'Three', '4' => 'Four', '5' => 'Five', '6' => 'Six',
        '7' => 'Seven', '8' => 'Eight', '9' => 'Nine',
        '10' => 'Ten', '11' => 'Eleven', '12' => 'Twelve',
        '13' => 'Thirteen', '14' => 'Fourteen',
        '15' => 'Fifteen', '16' => 'Sixteen', '17' => 'Seventeen',
        '18' => 'Eighteen', '19' => 'Nineteen', '20' => 'Twenty',
        '30' => 'Thirty', '40' => 'Forty', '50' => 'Fifty',
        '60' => 'Sixty', '70' => 'Seventy',
        '80' => 'Eighty', '90' => 'Ninety');
    $digits = array('', 'Hundred', 'Thousand', 'Lakh', 'Crore');
    while ($i < $digits_1) {
        $divider = ($i == 2) ? 10 : 100;
        $number = floor($no % $divider);
        $no = floor($no / $divider);
        $i += ($divider == 10) ? 1 : 2;
        if ($number) {
            $counter = count($str);
            $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
            $str [] = ($number < 21) ? $words[$number] .
                    " " . $digits[$counter] . " " . $hundred :
                    $words[floor($number / 10) * 10]
                    . " " . $words[$number % 10] . " "
                    . $digits[$counter] . " " . $hundred;
        } else
            $str[] = null;
    }
    $str = array_reverse($str);
    $rupeesWords = trim(implode('', $str));
    if ($rupeesWords === '') {
        $rupeesWords = 'Zero';
    }

    $result = $rupeesWords . ' Rupees';
    if ($paise > 0) {
        $paiseWords = ($paise < 21)
            ? $words[(string) $paise]
            : trim($words[(string) (floor($paise / 10) * 10)] . ' ' . ($words[(string) ($paise % 10)] ?? ''));
        $result .= ' and ' . trim($paiseWords) . ' Paise';
    }
    return $result . ' Only';
}
