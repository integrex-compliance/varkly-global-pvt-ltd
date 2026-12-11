<?php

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

function getNextAllotmentSequence($db, $customerId, $year, $month) {
    $month = str_pad((int)$month, 2, '0', STR_PAD_LEFT);
    $year = (string)(int)$year;
    $monthName = date('M', mktime(0, 0, 0, (int)$month, 1));
    $yy = substr($year, -2);
    $monthPrefix = 'AITF/' . $monthName . '-' . $yy . '/%';

    // 1. Get max client_count from allotment_count as a number.
    $maxCountFromAllotment = 0;
    $sql1 = "SELECT MAX(CAST(client_count AS UNSIGNED)) as max_count FROM allotment_count WHERE year = :year AND CAST(month AS UNSIGNED) = :month";
    $stmt1 = $db->prepare($sql1);
    $stmt1->bindParam(':year', $year);
    $monthIntForCount = (int)$month;
    $stmt1->bindParam(':month', $monthIntForCount, PDO::PARAM_INT);
    $stmt1->execute();
    $row1 = $stmt1->fetch(PDO::FETCH_ASSOC);
    if ($row1 && $row1['max_count'] !== null) {
        $maxCountFromAllotment = (int)$row1['max_count'];
    }

    // 2. Get max sequence from certification_aggrement for the same Agreement month/year.
    // Explicitly exclude RC agreements so RC recertifications never bump new client sequence
    $maxCountFromAgreement = 0;
    $sql2 = "SELECT aggrement_no FROM certification_aggrement WHERE YEAR(aggrement_date) = :year AND MONTH(aggrement_date) = :month AND aggrement_no LIKE :prefix AND aggrement_no NOT LIKE '%Rc-%' AND aggrement_no NOT LIKE '%-RC-%'";
    $stmt2 = $db->prepare($sql2);
    $monthInt = (int)$month;
    $stmt2->bindParam(':year', $year);
    $stmt2->bindParam(':month', $monthInt, PDO::PARAM_INT);
    $stmt2->bindParam(':prefix', $monthPrefix);
    $stmt2->execute();
    $rows2 = $stmt2->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows2 as $row2) {
        $agNo = $row2['aggrement_no'];
        if ($agNo && preg_match('/^AITF\/' . preg_quote($monthName, '/') . '-' . preg_quote($yy, '/') . '\/(\d+)$/i', $agNo, $matches)) {
            $seq = (int)$matches[1];
            if ($seq > $maxCountFromAgreement) {
                $maxCountFromAgreement = $seq;
            }
        }
    }

    $candidate = max($maxCountFromAllotment, $maxCountFromAgreement) + 1;

    // Loop to ensure candidate number doesn't match any existing allotment number
    while (true) {
        $candidateNo = 'AITF/' . $monthName . '-' . $yy . '/' . $candidate;
        
        $sqlCheck = "SELECT COUNT(*) as count FROM certification_aggrement WHERE aggrement_no = :no";
        $stmtCheck = $db->prepare($sqlCheck);
        $stmtCheck->bindParam(':no', $candidateNo);
        $stmtCheck->execute();
        $resCheck = $stmtCheck->fetch();
        
        if (!$resCheck || (int)$resCheck['count'] === 0) {
            break; // Unique!
        }
        $candidate++;
    }

    return $candidate;
}

function formatAllotmentNo($year, $month, $sequence) {
    $monthName = date('M', mktime(0, 0, 0, (int)$month, 1));
    return 'AITF/' . $monthName . '-' . substr((string)$year, -2) . '/' . (int)$sequence;
}

function acquireAllotmentLock($db, $year, $month) {
    $lockName = 'aitf_allotment_' . (int)$year . '_' . str_pad((int)$month, 2, '0', STR_PAD_LEFT);
    $stmt = $db->prepare("SELECT GET_LOCK(:lock_name, 10) AS locked");
    $stmt->bindParam(':lock_name', $lockName);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$row || (int)$row['locked'] !== 1) {
        throw new Exception('Unable to reserve allotment number. Please try again.');
    }

    return $lockName;
}

function releaseAllotmentLock($db, $lockName) {
    if (!$lockName) {
        return;
    }

    $stmt = $db->prepare("SELECT RELEASE_LOCK(:lock_name)");
    $stmt->bindParam(':lock_name', $lockName);
    $stmt->execute();
}

if (isset($_POST["certificateid"]) && !empty($_POST["certificateid"])) {
    $allotmentLockName = null;
    try {
        // Check if all required POST variables are set
        if (!isset($_POST["newRegistrationDate"]) || !isset($_POST["allotmentNo"]) || !isset($_POST["csId"]) || !isset($_POST["newCount"])) {
            header("Location: customerAccount.php?customerid=" . (isset($_POST['csId']) ? $_POST['csId'] : ''));
            exit;
        }
        
        $date = date("d-m-Y", strtotime($_POST["newRegistrationDate"]));
        $orderdate = explode('-', $date);
        $day = $orderdate[0];
        $month = $orderdate[1];
        $year = $orderdate[2];
        $allotmentLockName = acquireAllotmentLock($db, $year, $month);
        
        $rcInfo = (isset($_POST["service"]) && !empty($_POST["service"]))
            ? aitf_get_rc_info_for_service($db, $_POST["csId"], $_POST["service"])
            : null;
        $isRcAgreement = ($rcInfo && $rcInfo['is_rc_cycle']) || (bool)preg_match('/\bRc-\d+/i', $_POST['allotmentNo']);

        // Enforce exact CR-count based Rc-{count} on server side (preserving legacy /Rev X if editing one)
        if ($rcInfo && $rcInfo['is_rc_cycle'] && !empty($rcInfo['agreement_no']) && !preg_match('/\/Rev\s*\d+\s*$/i', trim((string)$_POST['allotmentNo']))) {
            $_POST['allotmentNo'] = $rcInfo['agreement_no'];
        }

        // Validation to prevent duplicate allotment numbers in Case A (Edit)
        if (!$isRcAgreement) {
            $checkSql = "SELECT COUNT(*) as count FROM certification_aggrement WHERE aggrement_no = :altno AND id != :id";
            $stmtCheck = $db->prepare($checkSql);
            $stmtCheck->bindParam(':altno', $_POST['allotmentNo']);
            $stmtCheck->bindParam(':id', $_POST["certificateid"]);
            $stmtCheck->execute();
            $resCheck = $stmtCheck->fetch();
            if ($resCheck && (int)$resCheck['count'] > 0) {
                // It is a duplicate! Recalculate a unique one
                $allocatedCount = getNextAllotmentSequence($db, $_POST["csId"], $year, $month);
                $_POST['allotmentNo'] = formatAllotmentNo($year, $month, $allocatedCount);
                $_POST['newCount'] = $allocatedCount;
            }
        }

        $sql = "UPDATE `certification_aggrement` SET `aggrement_date`= :date ,`aggrement_no`= :no  WHERE `id` = :id ";
        $statement = $db->prepare($sql);
        $statement->bindParam(":id", $_POST["certificateid"]);
        $statement->bindParam(":date", date("Y-m-d", strtotime($_POST["newRegistrationDate"])));
        $statement->bindParam(":no", $_POST['allotmentNo']);
        $statement->execute();

        // Sync customer_info.unique_id and allotment_count consistently
        if (function_exists('aitf_sync_customer_agreement_numbers')) {
            aitf_sync_customer_agreement_numbers($db, $_POST['csId']);
        } else {
            $updateUniqueId = "UPDATE customer_info SET unique_id = :allotment_agreement WHERE id = :id";
            $statement = $db->prepare($updateUniqueId);
            $statement->bindParam(':allotment_agreement', $_POST['allotmentNo']);
            $statement->bindParam(':id', $_POST['csId']);
            $statement->execute();
        }

        // ONLY update allotment_count for base client allotments (NEVER for RC agreements)
        if (!$isRcAgreement) {
            $cleanCount = null;
            if (preg_match('/\/(\d+)$/', $_POST['allotmentNo'], $seqMatch)) {
                $cleanCount = (int)$seqMatch[1];
            } else if (isset($_POST["newCount"]) && is_numeric($_POST["newCount"])) {
                $cleanCount = (int)$_POST["newCount"];
            }

            if ($cleanCount !== null) {
                $updateCount = "UPDATE allotment_count SET year = :year, month = :month, certification_date = :date, client_count = :count WHERE client_id = :customer";
                $statement = $db->prepare($updateCount);
                $statement->bindParam(":year", $year);
                $statement->bindParam(":month", $month);
                $statement->bindParam(":count", $cleanCount);
                $statement->bindParam(":customer", $_POST['csId']);
                $statement->bindParam(":date", date("Y-m-d", strtotime($_POST["newRegistrationDate"])));
                $statement->execute();
            }
        }

        releaseAllotmentLock($db, $allotmentLockName);
        $allotmentLockName = null;
        header("Location: customerAccount.php?customerid=" . $_POST['csId']);
    } catch (Exception $ex) {
        releaseAllotmentLock($db, $allotmentLockName);
        error_log('Allotment update failed: ' . $ex->getMessage());
        header("Location: customerAccount.php?customerid=" . (isset($_POST['csId']) ? $_POST['csId'] : ''));
    }
} else {
    $allotmentLockName = null;
    try {
        // Check if all required POST variables are set
        if (!isset($_POST["service"]) || !isset($_POST["csId"]) || !isset($_POST["newRegistrationDate"]) || !isset($_POST["allotmentNo"])) {
            header("Location: customerAccount.php?customerid=" . (isset($_POST['csId']) ? $_POST['csId'] : ''));
            exit;
        }

        $date = date("d-m-Y", strtotime($_POST["newRegistrationDate"]));
        $orderdate = explode('-', $date);
        $day = $orderdate[0];
        $month = $orderdate[1];
        $year = $orderdate[2];
        $allotmentLockName = acquireAllotmentLock($db, $year, $month);
        
        $rcInfo = aitf_get_rc_info_for_service($db, $_POST["csId"], $_POST["service"]);

        $client = "SELECT count(id) as id FROM allotment_count where client_id = :id";
        $statement = $db->prepare($client);
        $statement->bindParam(":id", $_POST["csId"]);
        $statement->execute();
        $row = $statement->fetch();

        $isRcAgreement = ($rcInfo['is_rc_cycle'] || (bool)preg_match('/\bRc-\d+/i', $_POST['allotmentNo']));
        $shouldAllocateBaseAllotment = (!$isRcAgreement);
        
        // Always store the allotment as provided (or exact CR-count Rc-X suffix when RC cycle)
        $allotmentToStore = $_POST["allotmentNo"];
        $allocatedCount = null;

        if (!$row["id"] && $shouldAllocateBaseAllotment) {
            $allocatedCount = getNextAllotmentSequence($db, $_POST["csId"], $year, $month);
            $allotmentToStore = formatAllotmentNo($year, $month, $allocatedCount);
        } else if ($shouldAllocateBaseAllotment) {
            // Validate to prevent duplicate allotment numbers for any other base allotments
            $checkSql = "SELECT COUNT(*) as count FROM certification_aggrement WHERE aggrement_no = :altno";
            $stmtCheck = $db->prepare($checkSql);
            $stmtCheck->bindParam(':altno', $allotmentToStore);
            $stmtCheck->execute();
            $resCheck = $stmtCheck->fetch();
            if ($resCheck && (int)$resCheck['count'] > 0) {
                $allocatedCount = getNextAllotmentSequence($db, $_POST["csId"], $year, $month);
                $allotmentToStore = formatAllotmentNo($year, $month, $allocatedCount);
            }
        } else {
            // RC or CR cycle 2+: Never overwrite with a monthly sequence and never arbitrarily bump Rc-X!
            // Always use the exact Contract Review count based Rc-{count}.
            if ($rcInfo['is_rc_cycle'] && !empty($rcInfo['agreement_no'])) {
                $allotmentToStore = $rcInfo['agreement_no'];
            }
        }

        $sqlcertagrment = "INSERT INTO `certification_aggrement`(`service`, `customer_id`, `aggrement_date`, `aggrement_no`) VALUES (:svc, :customer, :date, :altno)";
        $statement = $db->prepare($sqlcertagrment);
        $statement->bindParam(":svc", $_POST["service"]);
        $statement->bindParam(":customer", $_POST["csId"]);
        $statement->bindParam(":date", date("Y-m-d", strtotime($_POST["newRegistrationDate"])));
        $statement->bindParam(":altno", $allotmentToStore);
        $statement->execute();
        
        if (!$row["id"] && $shouldAllocateBaseAllotment) {
            $updateNextService = "UPDATE customer_info SET unique_id = :allotment_agreement WHERE id = :id";
            $statement = $db->prepare($updateNextService);
            $statement->bindParam(':allotment_agreement', $allotmentToStore);
            $statement->bindParam(':id', $_POST['csId']);
            $statement->execute();

            $insertCount = "INSERT INTO allotment_count (year, month, client_count, client_id, certification_date) VALUES (:year, :month, :count, :customer, :date)";
            $statement = $db->prepare($insertCount);
            $statement->bindParam(":year", $year);
            $statement->bindParam(":month", $month);
            $statement->bindParam(":count", $allocatedCount);
            $statement->bindParam(":customer", $_POST['csId']);
            $statement->bindParam(":date", date("Y-m-d", strtotime($_POST["newRegistrationDate"])));
            $statement->execute();
        } else if (function_exists('aitf_sync_customer_agreement_numbers')) {
            // Update customer_info.unique_id with the latest Rc-X agreement without touching allotment_count
            aitf_sync_customer_agreement_numbers($db, $_POST['csId']);
        }
        releaseAllotmentLock($db, $allotmentLockName);
        $allotmentLockName = null;
        header("Location: customerAccount.php?customerid=" . $_POST['csId']);
    } catch (Exception $ex) {
        releaseAllotmentLock($db, $allotmentLockName);
        error_log('Allotment insert failed: ' . $ex->getMessage());
        header("Location: customerAccount.php?customerid=" . (isset($_POST['csId']) ? $_POST['csId'] : ''));
    }
}
//if (isset($_POST['csId']) && !empty($_POST['csId']) && isset($_POST["generate"]) && !empty($_POST["generate"]) && $_POST["generate"] == "create")  {
//
//    $regDate = $_POST["newRegistrationDate"];
//    $alotno = $_POST['allotmentNo'];
//
//    $updateNextService = "UPDATE customer_info SET unique_id = :allotment_agreement WHERE id = :id";
//    $statement = $db->prepare($updateNextService);
//    $statement->bindParam(':allotment_agreement', $_POST['allotmentNo']);
//    $statement->bindParam(':id', $_POST['csId']);
//    $statement->execute();
//
//    $count = "SELECT count(id) as id FROM allotment_count where client_id = :id";
//    $statement = $db->prepare($count);
//    $statement->bindParam(":id", $_POST['csId']);
//    $statement->execute();
//    $counter = $statement->fetch();
//    if (!$counter["id"] > 0) {
//        $date = date("d-m-Y", strtotime($_POST["newRegistrationDate"]));
//        $orderdate = explode('-', $date);
//        $day = $orderdate[0];
//        $month = $orderdate[1];
//        $year = $orderdate[2];
//
//        $insertCount = "INSERT INTO allotment_count (year, month, client_count, client_id, certification_date) VALUES (:year, :month, :count, :customer, :date)";
//        $statement = $db->prepare($insertCount);
//        $statement->bindParam(":year", $year);
//        $statement->bindParam(":month", $month);
//        $statement->bindParam(":count", $_POST["newCount"]);
//        $statement->bindParam(":customer", $_POST['csId']);
//        $statement->bindParam(":date", date("Y-m-d", strtotime($_POST["newRegistrationDate"])));
//        $statement->execute();
//    } else {
//        $date = date("d-m-Y", strtotime($_POST["newRegistrationDate"]));
//        $orderdate = explode('-', $date);
//        $day = $orderdate[0];
//        $month = $orderdate[1];
//        $year = $orderdate[2];
//
//        $updateCount = "UPDATE allotment_count SET year = :year, month = :month, certification_date = :date, client_count = :count WHERE client_id = :customer";
//        $statement = $db->prepare($updateCount);
//        $statement->bindParam(":year", $year);
//        $statement->bindParam(":month", $month);
//        $statement->bindParam(":count", $_POST["newCount"]);
//        $statement->bindParam(":customer", $_POST['csId']);
//        $statement->bindParam(":date", date("Y-m-d", strtotime($_POST["newRegistrationDate"])));
//        $statement->execute();
//    }
//} 
