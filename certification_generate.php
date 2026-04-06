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

function normalizeAllotmentNoPrefix($allotmentNo) {
    if (!is_string($allotmentNo)) {
        return $allotmentNo;
    }
    return preg_replace('/^(AITF)\//i', 'VGPL/', $allotmentNo);
}

    function extractAllotmentBaseCount($allotmentNo) {
    if (!is_string($allotmentNo)) {
        return null;
    }
    if (preg_match('~\/(\d+)\s*(?:Rc-\d+)?$~i', trim($allotmentNo), $m)) {
        return (int)$m[1];
    }
    return null;
}

function getNextAvailableVgplBaseCount(PDO $db, $year, $month) {
    $sql = "SELECT aggrement_no FROM certification_aggrement
            WHERE aggrement_no LIKE 'VGPL/%'
              AND aggrement_no NOT LIKE '% Rc-%'
              AND YEAR(aggrement_date) = :year
              AND MONTH(aggrement_date) = :month";
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':year', $year);
    $stmt->bindParam(':month', $month);
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $used = array();
    foreach ($rows as $r) {
        $n = extractAllotmentBaseCount($r['aggrement_no'] ?? '');
        if ($n !== null && $n > 0) {
            $used[$n] = true;
        }
    }

    for ($i = 1; $i <= 30; $i++) {
        if (!isset($used[$i])) {
            return $i;
        }
    }
    return null;
}

if (isset($_POST["certificateid"]) && !empty($_POST["certificateid"])) {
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

        $allotmentNoToStore = normalizeAllotmentNoPrefix($_POST['allotmentNo']);
        $parsedCount = extractAllotmentBaseCount($allotmentNoToStore);
        if ($parsedCount !== null && ($parsedCount < 1 || $parsedCount > 30)) {
            header("Location: customerAccount.php?customerid=" . $_POST['csId']);
            exit;
        }
        
        $sql = "UPDATE `certification_aggrement` SET `aggrement_date`= :date ,`aggrement_no`= :no  WHERE `id` = :id ";
        $statement = $db->prepare($sql);
        $statement->bindParam(":id", $_POST["certificateid"]);
        $statement->bindParam(":date", date("Y-m-d", strtotime($_POST["newRegistrationDate"])));
        $statement->bindParam(":no", $allotmentNoToStore);
        $statement->execute();

        // Update unique_id in customer_info table
        $updateUniqueId = "UPDATE customer_info SET unique_id = :allotment_agreement WHERE id = :id";
        $statement = $db->prepare($updateUniqueId);
        $statement->bindParam(':allotment_agreement', $allotmentNoToStore);
        $statement->bindParam(':id', $_POST['csId']);
        $statement->execute();

        $updateCount = "UPDATE allotment_count SET year = :year, month = :month, certification_date = :date, client_count = :count WHERE client_id = :customer";
        $statement = $db->prepare($updateCount);
        $statement->bindParam(":year", $year);
        $statement->bindParam(":month", $month);
        $countToStore = ($parsedCount !== null) ? $parsedCount : $_POST["newCount"];
        $statement->bindParam(":count", $countToStore);
        $statement->bindParam(":customer", $_POST['csId']);
        $statement->bindParam(":date", date("Y-m-d", strtotime($_POST["newRegistrationDate"])));
        $statement->execute();

        header("Location: customerAccount.php?customerid=" . $_POST['csId']);
    } catch (Exception $ex) {
        
    }
} else {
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
        
        // Check if this service is an RC or CR service
        $serviceTypeCheck = "SELECT service_type FROM service WHERE service_id = :sid";
        $stmtCheck = $db->prepare($serviceTypeCheck);
        $stmtCheck->bindParam(':sid', $_POST["service"]);
        $stmtCheck->execute();
        $serviceTypeResult = $stmtCheck->fetch();
        $isRCService = ($serviceTypeResult && $serviceTypeResult['service_type'] == 'RC');
        $isCRService = ($serviceTypeResult && $serviceTypeResult['service_type'] == 'CR');
        
        // Check if customer has previous CA/SA services (for CR)
        $hasPreviousServices = false;
        if ($isCRService) {
            $previousServiceSql = "SELECT COUNT(*) as service_count FROM service WHERE customer_id = :cid AND service_type IN ('CA', 'SA-I', 'SA-II') AND service_id < :current_sid";
            $prevStmt = $db->prepare($previousServiceSql);
            $prevStmt->bindParam(':cid', $_POST["csId"]);
            $prevStmt->bindParam(':current_sid', $_POST["service"]);
            $prevStmt->execute();
            $prevResult = $prevStmt->fetch();
            $hasPreviousServices = ($prevResult && $prevResult['service_count'] > 0);
        }

        $client = "SELECT count(id) as id FROM allotment_count where client_id = :id";
        $statement = $db->prepare($client);
        $statement->bindParam(":id", $_POST["csId"]);
        $statement->execute();
        $row = $statement->fetch();

        $shouldAllocateBaseAllotment = (!$isRCService && !($isCRService && $hasPreviousServices));
        
        // Always store the allotment as provided (including Rc-X suffix when generated for RC/CR)
        $allotmentToStore = normalizeAllotmentNoPrefix($_POST["allotmentNo"]);
        $allocatedCount = null;

        if (!$row["id"] && $shouldAllocateBaseAllotment) {
            $monthInt = (int)$month;
            $allocatedCount = getNextAvailableVgplBaseCount($db, $year, $monthInt);
            if ($allocatedCount === null) {
                header("Location: customerAccount.php?customerid=" . $_POST['csId']);
                exit;
            }

            $monthName = date('F', mktime(0, 0, 0, (int)$month, 1));
            $yy = substr($year, -2);
            $allotmentToStore = 'VGPL/' . $monthName . '-' . $yy . '/' . $allocatedCount;
        }

        $sqlcertagrment = "INSERT INTO `certification_aggrement`(`service`, `customer_id`, `aggrement_date`, `aggrement_no`) VALUES (:svc, :customer, :date, :altno)";
        $statement = $db->prepare($sqlcertagrment);
        $statement->bindParam(":svc", $_POST["service"]);
        $statement->bindParam(":customer", $_POST["csId"]);
        $statement->bindParam(":date", date("Y-m-d", strtotime($_POST["newRegistrationDate"])));
        $statement->bindParam(":altno", $allotmentToStore);
        $statement->execute();
        
        // Only update customer_info.unique_id for first-time services (not RC or CR after CA/SA)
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
        }
        header("Location: customerAccount.php?customerid=" . $_POST['csId']);
    } catch (Exception $ex) {
        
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
