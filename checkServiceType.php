<?php
/*
 * Helper API to check service type and Contract Review RC suffix count
 */

session_start();
include_once './dbConnect.php';

// Set proper JSON headers
header('Content-Type: application/json; charset=utf-8');

// Start output buffering to catch any errors/warnings
ob_start();

// Helper function to output clean JSON
function outputJSON($data) {
    ob_clean();
    echo json_encode($data);
    exit;
}

if (isset($_GET['serviceid']) && !empty($_GET['serviceid'])) {
    try {
        $serviceId = $_GET['serviceid'];
        $customerId = isset($_GET['customerid']) ? $_GET['customerid'] : null;

        $svcRecord = aitf_resolve_service_record($db, $serviceId, $customerId);
        if ($svcRecord) {
            $rcInfo = aitf_get_rc_info_for_service($db, $svcRecord['customer_id'], $serviceId);
            outputJSON(array(
                'success' => true,
                'service_id' => $serviceId,
                'universal_service_id' => $svcRecord['service_id'],
                'customer_id' => $svcRecord['customer_id'],
                'service_type' => $svcRecord['service_type'],
                'cr_count' => $rcInfo['cr_count'],
                'rc_count' => $rcInfo['rc_count'],
                'is_rc_cycle' => $rcInfo['is_rc_cycle'],
                'base_allotment' => $rcInfo['base_allotment'],
                'agreement_no' => $rcInfo['agreement_no']
            ));
        } else {
            outputJSON(array(
                'success' => false,
                'message' => 'Service not found',
                'service_id' => $serviceId
            ));
        }
    } catch (Exception $ex) {
        error_log("checkServiceType.php - Error: " . $ex->getMessage());
        http_response_code(500);
        outputJSON(array(
            'success' => false,
            'error' => true,
            'message' => $ex->getMessage()
        ));
    }
} else {
    http_response_code(400);
    outputJSON(array(
        'success' => false,
        'error' => true,
        'message' => 'Missing serviceid parameter'
    ));
}
?>
