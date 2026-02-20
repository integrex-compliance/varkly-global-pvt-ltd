<?php

/**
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
// Buffer any stray output to avoid breaking TCPDF output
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
$state = "";
$stateCode = "";
$sgst = "";
$igst = "";
$gsts = "";
$firmSign = "";
$signaturePath = '';

$customerId = '';
if (!empty($_POST['invoiceconsultingFirmName'])) {
    $customerId = $_POST['invoiceconsultingFirmName'];
} elseif (!empty($_POST['invoiceCustomerId'])) {
    $customerId = $_POST['invoiceCustomerId'];
}



$customer = "SELECT * FROM customer_info WHERE id = :id";
$statement = $db->prepare($customer);
$statement->bindParam(':id', $customerId);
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
if (isset($_POST['invoiceId']) && !empty($_POST['invoiceId'])) {
    $invoiceid = $_POST['invoiceId'];
    $netPriceCalc = isset($_POST['netPrice']) ? (float) $_POST['netPrice'] : 0.0;
    if (isset($_POST['invoiceServiceAmt']) && is_array($_POST['invoiceServiceAmt'])) {
        $svcSum = 0.0;
        foreach ($_POST['invoiceServiceAmt'] as $amt) {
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
    if ($_POST["taxtype"] == "IGST") {
        $sgst = "NA";
        $cgst = "NA";
        $igstAmt = round($netPriceCalc * 0.18, 2);
        $igst = number_format($igstAmt, 2, '.', '');
        $total_amt = round($netPriceCalc + $igstAmt, 2);
        $gsts = '<tr><td colspan="2" style="text-align:right">IGST@18%</td><td> ' . formatIndianMoney($igstAmt) . ' </td></tr>';
    } else if ($_POST["taxtype"] == "CGST & SGST") {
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
    $statement->bindParam(':customer', $customerId);
    $statement->bindParam(':date', date("Y-m-d", strtotime($_POST['invoiceDt'])));
    $statement->bindParam(':state', $_POST['invoiceState']);
    $statement->bindParam(':statecode', $_POST['invoiceStateCode']);
    $statement->bindParam(':netprice', $netPriceCalcStr);
    $statement->bindParam(':igst', $igst);
    $statement->bindParam(':cgst', $cgst);
    $statement->bindParam(':sgst', $sgst);
    $statement->bindParam(':taxtype', $_POST["taxtype"]);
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

    if (isset($_POST['invoiceService']) && isset($_POST['invoiceServiceAmt'])) {
        $serviceArray = $_POST['invoiceService'];
        $serviceAmtArray = $_POST['invoiceServiceAmt'];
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
} else if (isset($_POST['invoiceid']) && !empty($_POST['invoiceid'])) {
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

    $proformaprefix = $innvoice['profarma_prefix'];
    $invno = $innvoice['invoice_no'];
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
} else if (isset($_POST['netPrice']) && !empty($_POST['netPrice'])) {
    $netPriceCalc = (float) $_POST['netPrice'];
    if (isset($_POST['invoiceServiceAmt']) && is_array($_POST['invoiceServiceAmt'])) {
        $svcSum = 0.0;
        foreach ($_POST['invoiceServiceAmt'] as $amt) {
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
    if ($_POST["taxtype"] == "IGST") {
        $sgst = "NA";
        $cgst = "NA";
        $igstAmt = round($netPriceCalc * 0.18, 2);
        $igst = number_format($igstAmt, 2, '.', '');
        $total_amt = round($netPriceCalc + $igstAmt, 2);
        $gsts = '<tr><td colspan="2" style="text-align:right">IGST@18%</td><td> ' . formatIndianMoney($igstAmt) . ' </td></tr>';
    } else if ($_POST["taxtype"] == "CGST & SGST") {
        $igst = 'NA';
        $cgstAmt = round($netPriceCalc * 0.09, 2);
        $sgstAmt = round($netPriceCalc * 0.09, 2);
        $cgst = number_format($cgstAmt, 2, '.', '');
        $sgst = number_format($sgstAmt, 2, '.', '');
        $total_amt = round($netPriceCalc + $cgstAmt + $sgstAmt, 2);
        $gsts = '<tr><td colspan="2" style="text-align:right">CGST@9%</td><td> ' . formatIndianMoney($cgstAmt) . ' </td></tr>
                <tr><td colspan="2" style="text-align:right">SGST@9%</td><td> ' . formatIndianMoney($sgstAmt) . ' </td></tr>';
    }

    $cmonth_invoice = "SELECT count(invoice_id) as id FROM `invoice_details` WHERE (invoice_date BETWEEN '" . date('Y-m-01') . "' AND '" . date('Y-m-t') . "') AND invoice_type = 'proforma'";
    $statement = $db->prepare($cmonth_invoice);
    $statement->execute();
    $monthinvc = $statement->fetch();
//echo $cmonth_invoice.' -> '.date('Y-m-01').' -> '.' -> '.date('Y-m-t').' -> '.$monthinvc["id"]; die;
    if ($monthinvc["id"] == '0') {
        $proformaPrefix = strtoupper(date("Y/M"));
        $proformaPrefix = 'CD/' . $proformaPrefix;
        $proformainv = '1';
        $updateInvoice = "UPDATE consulting_firm SET profarma_prefix = :prefix,firm_invoice_no = :no WHERE firm_id = '1' ";
        $statement = $db->prepare($updateInvoice);
        $statement->bindParam(':prefix', $proformaPrefix);
        $statement->bindParam(':no', $proformainv);
        $statement->execute();
    }

    $consultingFirm = "SELECT * FROM consulting_firm ";
    $statement = $db->prepare($consultingFirm);
    $statement->execute();
    $firmInfo = $statement->fetch();
    $invoiceDate = date("Y-m-d", strtotime($_POST['invoiceDt']));
    //$total_amt = $_POST['netPrice'] + $_POST['serviceTax'] + $_POST['swachBharat'];
    $invoice = "INSERT INTO invoice_details (customer_id, profarma_prefix, invoice_no, invoice_date, state, state_code, net_price,igst,"
            . " cgst,  sgst, tax_type, final_amount) VALUES (:customer, :profarma_prefix, :invoiceNo, :date, :state, :statecode,"
            . ":netprice, :igst, :cgst, :sgst, :taxtype, :totalAmt);";
    $statement = $db->prepare($invoice);
    $statement->bindParam(':customer', $customerId);
    $statement->bindParam(':profarma_prefix', $firmInfo['profarma_prefix']);
    $statement->bindParam(':invoiceNo', $firmInfo['firm_invoice_no']);
    $statement->bindParam(':date', $invoiceDate);
    $statement->bindParam(':state', $_POST['invoiceState']);
    $statement->bindParam(':statecode', $_POST['invoiceStateCode']);
    $statement->bindParam(':netprice', $netPriceCalcStr);
    $statement->bindParam(':igst', $igst);
    $statement->bindParam(':cgst', $cgst); 
    $statement->bindParam(':sgst', $sgst);
    $statement->bindParam(':taxtype', $_POST["taxtype"]);
    $statement->bindParam(':totalAmt', $total_amt);
    $statement->execute();

    $invno = $firmInfo['firm_invoice_no'];
    $proformaprefix = $firmInfo['profarma_prefix'];

    $sql = "SELECT max(LAST_INSERT_ID(invoice_id)) as id From invoice_details";
    $statement = $db->prepare($sql);
    $statement->execute();
    $row = $statement->fetch();
    $invoiceid = $row['id'];

    $serviceArray = $_POST['invoiceService'];
    $serviceAmtArray = $_POST['invoiceServiceAmt'];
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

    $invoice = $firmInfo['firm_invoice_no'];
    $newInvoice = $invoice + 1;
    $updateInvoice = "UPDATE consulting_firm SET firm_invoice_no = :no WHERE firm_id = '1' ";
    $statement = $db->prepare($updateInvoice);
    $statement->bindParam(':no', $newInvoice);
    $statement->execute();

    $invDate = $_POST['invoiceDt'];
    $netPrice = $netPriceCalcStr;
    $state = $_POST["invoiceState"];
    $stateCode = $_POST["invoiceStateCode"];
}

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
//        $this->Cell(0, 30, '(NABCB ACCREDITED CERTIFICATION REGISTER FOR QMS)', 0, false, 'C', 0, '', 0, false, 'M', 'M');

        $this->SetFont('times', 'B', 12);
        $this->SetXY(0, 21);
        $this->SetTextColor(16, 14, 63);
        $this->Cell(0, 8, '(PROFORMA)', 0, false, 'C', 0, '', 0, false, 'M', 'M');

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
$pdf->SetTitle('Proforma Invoice');
$pdf->SetSubject('Varkly Global Private Limited');
$pdf->SetKeywords('Varkly Global Private Limited, PDF, proforma invoice');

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

$subtable = '<table border="2" cellspacing="6" cellpadding="4"><tr><td>a</td><td>b</td></tr><tr><td>c</td><td>d</td></tr></table>';

$taxTypeVal = '';
if (isset($_POST['taxtype'])) {
    $taxTypeVal = $_POST['taxtype'];
} elseif (isset($innvoice['tax_type'])) {
    $taxTypeVal = $innvoice['tax_type'];
} else {
    $taxTypeVal = 'CGST & SGST';
}
$taxIsCgstSgst = ($taxTypeVal === 'CGST & SGST');

$showQtyRate = !empty($_POST['showQtyRate']);
$serviceRow = '';
if (isset($_POST['invoiceService']) && isset($_POST['invoiceServiceAmt'])) {
    $serviceArray = $_POST['invoiceService'];
    $serviceAmtArray = $_POST['invoiceServiceAmt'];
    $qtyArray = $_POST['invoiceServiceQty'] ?? [];
    $rateArray = $_POST['invoiceServiceRate'] ?? [];
    $count = 0;
    foreach ($serviceArray as $service) {
        $desc = $serviceArray[$count] ?? '';
        $amt = $serviceAmtArray[$count] ?? '';
        $qty = $qtyArray[$count] ?? '';
        $rate = $rateArray[$count] ?? '';
        $descLine = $desc;
        $rowHeight = '260px';
        if ($showQtyRate) {
            $serviceRow .= '<tr>'
                . '<td width="5%" style="border-right:1px solid #000; border-bottom:0; height:' . $rowHeight . ';" valign="top">' . ($count + 1) . '</td>'
                . '<td width="' . ($taxIsCgstSgst ? '12' : '14') . '%" style="border-right:1px solid #000; border-bottom:0; height:' . $rowHeight . ';" valign="top">' . $descLine . '</td>'
                . '<td width="12%" style="border-right:1px solid #000; border-bottom:0; height:' . $rowHeight . ';" valign="top" align="center">998311</td>'
                . '<td width="7%" style="border-right:1px solid #000; border-bottom:0; height:' . $rowHeight . ';" valign="top" align="right"><nobr>' . ($qty !== '' ? formatIndianMoney($qty, 2) : '') . '</nobr></td>'
                . '<td width="8%" style="border-right:1px solid #000; border-bottom:0; height:' . $rowHeight . ';" valign="top" align="right"><nobr>' . ($rate !== '' ? formatIndianMoney($rate, 2) : '') . '</nobr></td>'
                . '<td width="11%" style="border-right:1px solid #000; border-bottom:0; height:' . $rowHeight . ';" valign="top" align="right"><nobr>' . formatIndianMoney($amt) . '</nobr></td>'
                . '<td width="' . ($taxIsCgstSgst ? '12' : '13') . '%" style="border-right:1px solid #000; border-bottom:0; height:' . $rowHeight . ';" valign="top" align="right"></td>'
                . '<td width="' . ($taxIsCgstSgst ? '10' : '12') . '%" style="border-right:1px solid #000; border-bottom:0; height:' . $rowHeight . ';" valign="top" align="right"></td>'
                . ($taxIsCgstSgst
                    ? '<td width="10%" style="border-right:1px solid #000; border-bottom:0; height:' . $rowHeight . ';" valign="top" align="right"></td>'
                    : '')
                . '<td width="' . ($taxIsCgstSgst ? '13' : '18') . '%" style="border-bottom:0; height:' . $rowHeight . ';" valign="top" align="right"></td>'
                . '</tr>';
        } else {
            $serviceRow .= '<tr>'
                . '<td width="5%" style="border-right:1px solid #000; border-bottom:0; height:' . $rowHeight . ';" valign="top">' . ($count + 1) . '</td>'
                . '<td width="' . ($taxIsCgstSgst ? '15' : '18') . '%" style="border-right:1px solid #000; border-bottom:0; height:' . $rowHeight . ';" valign="top">' . $descLine . '</td>'
                . '<td width="12%" style="border-right:1px solid #000; border-bottom:0; height:' . $rowHeight . ';" valign="top" align="center">998311</td>'
                . '<td width="' . ($taxIsCgstSgst ? '15' : '16') . '%" style="border-right:1px solid #000; border-bottom:0; height:' . $rowHeight . ';" valign="top" align="right"><nobr>' . formatIndianMoney($amt) . '</nobr></td>'
                . '<td width="' . ($taxIsCgstSgst ? '15' : '16') . '%" style="border-right:1px solid #000; border-bottom:0; height:' . $rowHeight . ';" valign="top" align="right"></td>'
                . '<td width="' . ($taxIsCgstSgst ? '12' : '14') . '%" style="border-right:1px solid #000; border-bottom:0; height:' . $rowHeight . ';" valign="top" align="right"></td>'
                . ($taxIsCgstSgst
                    ? '<td width="12%" style="border-right:1px solid #000; border-bottom:0; height:' . $rowHeight . ';" valign="top" align="right"></td>'
                    : '')
                . '<td width="' . ($taxIsCgstSgst ? '14' : '19') . '%" style="border-bottom:0; height:' . $rowHeight . ';" valign="top" align="right"></td>'
                . '</tr>';
        }
        $count++;
    }
} else {
    $showQtyRate = false;
    $count = 0;
    foreach ($invoiceSvc as $svc) {
        $rowHeight = '260px';
        $serviceRow .= '<tr>'
            . '<td width="5%" style="border-right:1px solid #000; border-bottom:0; height:' . $rowHeight . ';" valign="top">' . ($count + 1) . '</td>'
            . '<td width="' . ($taxIsCgstSgst ? '15' : '18') . '%" style="border-right:1px solid #000; border-bottom:0; height:' . $rowHeight . ';" valign="top">' . $svc['service_desc'] . '</td>'
            . '<td width="12%" style="border-right:1px solid #000; border-bottom:0; height:' . $rowHeight . ';" valign="top" align="center">998311</td>'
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
if ($showQtyRate) {
    $totalsRows = '<tr>'
        . '<td width="5%" style="' . $summaryTop . ' border-right:1px solid #000;" valign="middle" align="center"></td>'
        . '<td width="' . ($taxIsCgstSgst ? '12' : '14') . '%" style="' . $summaryTop . ' border-right:1px solid #000;" valign="middle" align="left"><b>Summary</b></td>'
        . '<td width="12%" style="' . $summaryTop . ' border-right:1px solid #000;" valign="middle" align="center"></td>'
        . '<td width="7%" style="' . $summaryTop . ' border-right:1px solid #000;" valign="middle" align="right"></td>'
        . '<td width="8%" style="' . $summaryTop . ' border-right:1px solid #000;" valign="middle" align="right"></td>'
        . '<td width="11%" style="' . $summaryTop . ' border-right:1px solid #000;" valign="middle" align="right"></td>'
        . '<td width="' . ($taxIsCgstSgst ? '12' : '13') . '%" style="' . $summaryTop . ' border-right:1px solid #000;" valign="middle" align="right"><nobr>' . formatIndianMoney($netPrice) . '</nobr></td>'
        . '<td width="' . ($taxIsCgstSgst ? '10' : '12') . '%" style="' . $summaryTop . ' border-right:1px solid #000;" valign="middle" align="right"><nobr>' . formatIndianMoney($taxIsCgstSgst ? $cgstNum : $igstNum) . '</nobr></td>'
        . ($taxIsCgstSgst
            ? '<td width="10%" style="' . $summaryTop . ' border-right:1px solid #000;" valign="middle" align="right"><nobr>' . formatIndianMoney($sgstNum) . '</nobr></td>'
            : '')
        . '<td width="' . ($taxIsCgstSgst ? '13' : '18') . '%" style="' . $summaryTop . '" valign="middle" align="right"><b><nobr>' . formatIndianMoney($total_amt) . '</nobr></b></td>'
        . '</tr>';
} else {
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
}

//echo $serviceRow;

$html = '
<table border="1" cellspacing="1" cellpadding="4">	
    <tr >
    <td height="100" style="font-family:times; font-size:11px; line-height:14px;"><b>TO:</b><br><b>NAME - ' . $customerInfo['customer_name'] . '</b><br>ADDRESS - ' . $customerInfo['address'] . '<br>
        
        <br><b>GSTIN No.: </b>' . $customerInfo['gstin_no'] . '
        
        <br><b>STATE: </b>' . $state . '&nbsp; &nbsp; &nbsp; <b>STATE CODE: </b>' . $stateCode . '
         </td>		
    <td style="font-family:times; font-size:11px; line-height:14px;"> <br/><b>DATE:</b> ' . date("d.m.Y", strtotime($invDate)) . ' <br/><br/><b>Note:</b> This is Proforma, don’t take any tax credit on basis of this, we send final invoice only after payment realization.</td>
    </tr>
    <tr><td colspan="2"><b>SAC code : </b> 998311</td></tr>
    </table>
    <br/>
    <table cellspacing="0" cellpadding="6" width="100%" style="border:1px solid #000; table-layout:fixed;">
        <tr>
            ' . ($showQtyRate
                ? '<th width="5%" style="border-right:1px solid #000; border-bottom:1px solid #000;">S.N.</th>'
                    . '<th width="' . ($taxIsCgstSgst ? '12' : '14') . '%" style="border-right:1px solid #000; border-bottom:1px solid #000;">Service</th>'
                    . '<th width="12%" style="border-right:1px solid #000; border-bottom:1px solid #000;"><nobr>HSN/SAC</nobr></th>'
                    . '<th width="7%" style="border-right:1px solid #000; border-bottom:1px solid #000;" align="right">Qty</th>'
                    . '<th width="8%" style="border-right:1px solid #000; border-bottom:1px solid #000;" align="right">Rate</th>'
                    . '<th width="11%" style="border-right:1px solid #000; border-bottom:1px solid #000;" align="right">Amount</th>'
                    . '<th width="' . ($taxIsCgstSgst ? '12' : '13') . '%" style="border-right:1px solid #000; border-bottom:1px solid #000;" align="right">Taxable</th>'
                    . '<th width="' . ($taxIsCgstSgst ? '10' : '12') . '%" style="border-right:1px solid #000; border-bottom:1px solid #000;" align="right">' . ($taxIsCgstSgst ? 'CGST' : 'IGST') . '</th>'
                    . ($taxIsCgstSgst ? '<th width="10%" style="border-right:1px solid #000; border-bottom:1px solid #000;" align="right">SGST</th>' : '')
                    . '<th width="' . ($taxIsCgstSgst ? '13' : '18') . '%" style="border-bottom:1px solid #000;" align="right">Total</th>'
                : '<th width="5%" style="border-right:1px solid #000; border-bottom:1px solid #000;">S.N.</th>'
                    . '<th width="' . ($taxIsCgstSgst ? '15' : '18') . '%" style="border-right:1px solid #000; border-bottom:1px solid #000;">Service</th>'
                    . '<th width="12%" style="border-right:1px solid #000; border-bottom:1px solid #000;"><nobr>HSN/SAC</nobr></th>'
                    . '<th width="' . ($taxIsCgstSgst ? '15' : '16') . '%" style="border-right:1px solid #000; border-bottom:1px solid #000;" align="right"><nobr>Amount(INR)</nobr></th>'
                    . '<th width="' . ($taxIsCgstSgst ? '15' : '16') . '%" style="border-right:1px solid #000; border-bottom:1px solid #000;" align="right">Taxable</th>'
                    . '<th width="' . ($taxIsCgstSgst ? '12' : '14') . '%" style="border-right:1px solid #000; border-bottom:1px solid #000;" align="right">' . ($taxIsCgstSgst ? 'CGST' : 'IGST') . '</th>'
                    . ($taxIsCgstSgst ? '<th width="12%" style="border-right:1px solid #000; border-bottom:1px solid #000;" align="right">SGST</th>' : '')
                    . '<th width="' . ($taxIsCgstSgst ? '14' : '19') . '%" style="border-bottom:1px solid #000;" align="right">Total</th>') . '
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
                    <li>Signature not required if is computer generated and send by registered A/c mail ID i.e. varklyglobal@gmail.com .</li>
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
$pdf->Output('Proforma Invoice.pdf', 'I');



// here new code added by Gaurav Oli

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
