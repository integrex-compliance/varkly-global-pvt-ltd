<div id="wrapper" class="active">
    <?php
//    session_start();
    $pageIdentifier = "Client Analysis";
    include 'header.php';
    include 'dbConnect.php';
    date_default_timezone_set('Asia/Kolkata');

    $ststus = "YES";
//    $customerList = "SELECT * FROM customer_info where is_deleted <> 'YES' ORDER BY unique_id";
    $customerList = "SELECT ci.* , ac.certification_date FROM customer_info ci left join allotment_count ac on ci.id = ac.client_id where is_deleted <> 'YES' ORDER BY ac.certification_date desc";
    $statement = $db->prepare($customerList);
    $statement->execute();
    $listOfCustomer = $statement->fetchAll();

    $services = "SELECT * FROM service_types";
    $statement = $db->prepare($services);
    $statement->execute();
    $servicesTypes = $statement->fetchAll();

    $users = "SELECT * FROM `handler`";
    $statement = $db->prepare($users);
    $statement->execute();
    $allUsers = $statement->fetchAll();

    // Handler lookup
    $handlerMap = array();
    foreach ($allUsers as $handlerRow) {
        $handlerMap[$handlerRow['id']] = $handlerRow['handler_name'];
    }

    // Collect customer ids for batch queries
    $customerIds = array();
    foreach ($listOfCustomer as $c) {
        $customerIds[] = $c['id'];
    }

    $serviceMap = array();
    $serviceNonSpMap = array();
    $dueMap = array();
    $paymentMap = array();

    if (!empty($customerIds)) {
        $inPlaceholders = implode(',', array_fill(0, count($customerIds), '?'));

        // Latest service per customer
        $sqlLatestService = "SELECT s.* FROM service s INNER JOIN (SELECT customer_id, MAX(service_id) AS max_sid FROM service WHERE customer_id IN ($inPlaceholders) GROUP BY customer_id) t ON s.customer_id = t.customer_id AND s.service_id = t.max_sid";
        $stmt = $db->prepare($sqlLatestService);
        $stmt->execute($customerIds);
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $serviceMap[$row['customer_id']] = $row;
        }

        // Latest non-SP service id per customer (for due dates)
        $sqlNonSpService = "SELECT s.customer_id, s.service_id FROM service s INNER JOIN (SELECT customer_id, MAX(service_id) AS max_sid FROM service WHERE service_type <> 'SP' AND customer_id IN ($inPlaceholders) GROUP BY customer_id) t ON s.customer_id = t.customer_id AND s.service_id = t.max_sid";
        $stmt = $db->prepare($sqlNonSpService);
        $stmt->execute($customerIds);
        $serviceIdsForDates = array();
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $serviceNonSpMap[$row['customer_id']] = $row['service_id'];
            $serviceIdsForDates[] = $row['service_id'];
        }

        // Due dates for latest non-SP service
        if (!empty($serviceIdsForDates)) {
            $ph = implode(',', array_fill(0, count($serviceIdsForDates), '?'));
            $sqlDates = "SELECT service_id, action, due_date FROM ca_service_dates WHERE service_id IN ($ph) AND action IN ('Suspension Letter','Withdrawal Letter','Expire Letter')";
            $stmt = $db->prepare($sqlDates);
            $stmt->execute($serviceIdsForDates);
            foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
                $dueMap[$row['service_id']][$row['action']] = $row['due_date'];
            }
        }

        // Payments per customer
        $sqlPayments = "SELECT customer_id, SUM(balance) as balancesum FROM payment_system WHERE customer_id IN ($inPlaceholders) GROUP BY customer_id";
        $stmt = $db->prepare($sqlPayments);
        $stmt->execute($customerIds);
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $paymentMap[$row['customer_id']] = $row['balancesum'];
        }
    }

//    $allCustomers = "SELECT ci.id, customer_name, unique_id, audit_status, address, contact, email_id, scope, aif_nace, svc.service_id, service_type, service_status, svcdt.action, due_date, sent_date, svcdt.comment FROM customer_info ci left join service svc on ci.id = svc.customer_id left join ca_service_dates svcdt on svc.service_id = svcdt.service_id where is_deleted <> :status ";
//    $statement = $db->prepare($allCustomers);
//    $statement->bindParam(":status", $ststus);
//    $statement->execute();
//    $listOfCustomers = $statement->fetchAll();
    ?>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        
        /* Modern Client Analysis Page Styles */
        .client-analysis-container {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
            font-family: 'Inter', sans-serif;
        }
        
        .page-header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .page-title {
            font-size: 32px;
            font-weight: 700;
            color: #2d3748;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .page-title i {
            color: #667eea;
            font-size: 36px;
        }
        
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }
        
        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 15px;
        }
        
        .stat-icon.total {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }
        
        .stat-icon.active {
            background: linear-gradient(135deg, #48bb78, #38a169);
            color: white;
        }
        
        .stat-icon.pending {
            background: linear-gradient(135deg, #f6ad55, #ed8936);
            color: white;
        }
        
        .stat-icon.overdue {
            background: linear-gradient(135deg, #fc8181, #f56565);
            color: white;
        }
        
        .stat-value {
            font-size: 28px;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 14px;
            color: #718096;
            font-weight: 500;
        }
        
        .client-section {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .section-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid rgba(102, 126, 234, 0.1);
        }
        
        .section-header h3 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
            color: #2d3748;
        }
        
        .section-header i {
            color: #667eea;
            font-size: 28px;
        }
        
        .filter-container {
            background: rgba(102, 126, 234, 0.05);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            border: 1px solid rgba(102, 126, 234, 0.1);
        }
        
        .filter-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            align-items: end;
        }
        
        .filter-btn {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .filter-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(102, 126, 234, 0.3);
        }
        
        .form-control {
            background: rgba(255, 255, 255, 0.8);
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 15px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            background: white;
        }
        
        .table-container {
            background: rgba(255, 255, 255, 0.8);
            border-radius: 15px;
            overflow: hidden;
            border: 1px solid rgba(102, 126, 234, 0.1);
        }
        
        .modern-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }
        
        .modern-table thead th {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 18px 20px;
            text-align: left;
            border: none;
        }
        
        .modern-table thead th:first-child {
            border-radius: 12px 0 0 0;
        }
        
        .modern-table thead th:last-child {
            border-radius: 0 12px 0 0;
        }
        
        .modern-table tbody tr {
            transition: all 0.3s ease;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .modern-table tbody tr:hover {
            background: rgba(102, 126, 234, 0.05);
            transform: scale(1.01);
        }
        
        .modern-table tbody td {
            padding: 20px;
            font-size: 15px;
            color: #2d3748;
            font-weight: 500;
            vertical-align: middle;
            border: none;
        }
        
        .unique-id {
            font-family: 'Courier New', monospace;
            font-weight: 600;
            color: #667eea;
            background: rgba(102, 126, 234, 0.1);
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 13px;
            display: inline-block;
            min-width: 80px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .unique-id:hover {
            background: rgba(102, 126, 234, 0.2);
            transform: scale(1.05);
        }
        
        .client-name {
            font-weight: 600;
            color: #2d3748;
            cursor: pointer;
            transition: color 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .client-name:hover {
            color: #667eea;
        }
        
        .client-name i {
            color: #667eea;
            font-size: 16px;
        }
        
        .contact-info {
            font-weight: 500;
            color: #4a5568;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .contact-info i {
            color: #667eea;
            font-size: 14px;
        }
        
        .gstin-number {
            font-family: 'Courier New', monospace;
            font-weight: 600;
            color: #4a5568;
            background: rgba(74, 85, 104, 0.1);
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 13px;
        }
        
        .status-badge {
            font-weight: 600;
            color: white;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 12px;
            display: inline-block;
            min-width: 60px;
            text-align: center;
        }
        
        .status-badge.active {
            background: linear-gradient(135deg, #48bb78, #38a169);
        }
        
        .status-badge.valid {
            background: linear-gradient(135deg, #48bb78, #38a169);
        }
        
        .status-badge.process {
            background: linear-gradient(135deg, #fbbf24, #f59e0b);
        }
        
        .status-badge.pending {
            background: linear-gradient(135deg, #f6ad55, #ed8936);
        }
        
        .status-badge.suspend {
            background: linear-gradient(135deg, #fc8181, #f56565);
        }
        
        .status-badge.expire {
            background: linear-gradient(135deg, #fc8181, #f56565);
        }
        
        .status-badge.inactive {
            background: linear-gradient(135deg, #fc8181, #f56565);
        }
        
        .date-display {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #4a5568;
            font-weight: 500;
        }
        
        .date-display i {
            color: #667eea;
            font-size: 14px;
        }
        
        .payment-amount {
            font-weight: 600;
            color: #2d3748;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .payment-amount i {
            color: #48bb78;
            font-size: 14px;
        }
        
        .payment-amount.overdue {
            color: #fc8181;
        }
        
        .payment-amount.overdue i {
            color: #fc8181;
        }
        
        .service-type-badge {
            font-weight: 600;
            color: white;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 12px;
            display: inline-block;
            min-width: 60px;
            text-align: center;
        }
        
        .service-type-badge.ca {
            background: linear-gradient(135deg, #48bb78, #38a169);
        }
        
        .service-type-badge.sai {
            background: linear-gradient(135deg, #f093fb, #f5576c);
        }
        
        .service-type-badge.saii {
            background: linear-gradient(135deg, #4facfe, #00f2fe);
        }
        
        .service-type-badge.rc {
            background: linear-gradient(135deg, #fa709a, #fee140);
        }
        
        .handler-info {
            font-weight: 500;
            color: #2d3748;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .handler-info i {
            color: #667eea;
            font-size: 14px;
        }
        
        .custom-float-label-control {
            margin-bottom: 0em;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .client-analysis-container {
                padding: 10px;
            }
            
            .page-header {
                padding: 20px;
            }
            
            .page-title {
                font-size: 24px;
            }
            
            .stats-container {
                grid-template-columns: 1fr;
            }
            
            .filter-row {
                grid-template-columns: 1fr;
                gap: 10px;
            }
            
            .table-container {
                overflow-x: auto;
            }
            
            .modern-table {
                min-width: 1200px;
            }
            
            .modern-table thead th,
            .modern-table tbody td {
                padding: 12px;
                font-size: 13px;
            }
        }
    </style>

    <div class="client-analysis-container">
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-users-cog"></i>
                Client Analysis
            </h1>
        </div>
        
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon total">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-value"><?php 
                    $totalClients = 0;
                    $validClients = 0;
                    $processClients = 0;
                    $pendingClients = 0;
                    $suspendClients = 0;
                    $expireClients = 0;
                    
                    foreach ($listOfCustomer as $customer) {
                        $totalClients++;
                        $statusText = strtolower(trim($customer['audit_status']));
                        
                        if ($statusText == 'valid' || $statusText == 'active') {
                            $validClients++;
                        } elseif ($statusText == 'process' || $statusText == 'in process' || $statusText == 'in-process') {
                            $processClients++;
                        } elseif ($statusText == 'pending') {
                            $pendingClients++;
                        } elseif ($statusText == 'suspend' || $statusText == 'suspended') {
                            $suspendClients++;
                        } elseif ($statusText == 'expire' || $statusText == 'expired') {
                            $expireClients++;
                        }
                    }
                    echo $totalClients;
                ?></div>
                <div class="stat-label">Total Clients</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon active">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-value"><?php echo $validClients; ?></div>
                <div class="stat-label">Valid Clients</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon pending">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-value"><?php echo $processClients; ?></div>
                <div class="stat-label">In Process</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon overdue">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="stat-value"><?php echo $suspendClients + $expireClients; ?></div>
                <div class="stat-label">Suspend/Expire</div>
            </div>
        </div>

        <div class="client-section">
            <div class="section-header">
                <i class="fas fa-list"></i>
                <h3>Client Records</h3>
            </div>
            
            <div class="table-container">
                <table class="modern-table" id="client-analysis-list" width="100%">
                    <thead>
                        <tr>
                            <th><i class="fas fa-hashtag"></i> Unique ID</th>
                            <th><i class="fas fa-building"></i> Client Name</th>
                            <th><i class="fas fa-user"></i> Contact Person</th>
                            <th><i class="fas fa-phone"></i> Contact No.</th>
                            <th><i class="fas fa-id-card"></i> GSTIN No.</th>
                            <th><i class="fas fa-flag"></i> Status</th>
                            <th><i class="fas fa-calendar"></i> Next Service Due</th>
                            <th><i class="fas fa-file-contract"></i> Agreement Date</th>
                            <th><i class="fas fa-rupee-sign"></i> Payment Due</th>
                            <th><i class="fas fa-certificate"></i> IAF/NACE</th>
                            <th><i class="fas fa-cogs"></i> Next Service Type</th>
                            <th><i class="fas fa-user-tie"></i> Handler</th>
                        </tr>
                    </thead>
                            <tbody>
                                <?php
                                $count = 0;
                                foreach ($listOfCustomer as $customer) {
                                    $count = $count + 1;
                                    $serviceInfo = isset($serviceMap[$customer['id']]) ? $serviceMap[$customer['id']] : array();
                                    $sid = isset($serviceNonSpMap[$customer['id']]) ? $serviceNonSpMap[$customer['id']] : null;
                                    $dueInfo = $sentInfo = $dueInfoex = array();
                                    if ($sid && isset($dueMap[$sid])) {
                                        $dueInfo['due_date'] = isset($dueMap[$sid]['Suspension Letter']) ? $dueMap[$sid]['Suspension Letter'] : null;
                                        $dueInfoex['due_date'] = isset($dueMap[$sid]['Expire Letter']) ? $dueMap[$sid]['Expire Letter'] : null;
                                        $sentInfo['due_date'] = isset($dueMap[$sid]['Withdrawal Letter']) ? $dueMap[$sid]['Withdrawal Letter'] : null;
                                    }
                                    $payInfo = array('balancesum' => isset($paymentMap[$customer['id']]) ? $paymentMap[$customer['id']] : null);
                                    ?>  
                                    <tr class="client-row customerAccount" data-id="<?php echo $customer['id']; ?>">
                                        <td>
                                            <span class="unique-id"><?php if (isset($customer['unique_id'])) echo $customer['unique_id'] ?></span>
                                        </td>
                                        <td>
                                            <div class="client-name">
                                                <i class="fas fa-building"></i>
                                                <?php echo $customer['customer_name'] ?>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="contact-info">
                                                <i class="fas fa-user"></i>
                                                <?php echo $customer['contact_person'] ?>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="contact-info">
                                                <i class="fas fa-phone"></i>
                                                <?php echo $customer['contact'] ?>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="gstin-number"><?php echo $customer['gstin_no'] ?></span>
                                        </td>
                                        <td>
                                            <?php 
                                            $statusClass = 'active';
                                            $statusText = strtolower(trim($customer['audit_status']));
                                            
                                            if ($statusText == 'valid' || $statusText == 'active') {
                                                $statusClass = 'valid';
                                            } elseif ($statusText == 'process' || $statusText == 'in process' || $statusText == 'in-process') {
                                                $statusClass = 'process';
                                            } elseif ($statusText == 'pending') {
                                                $statusClass = 'pending';
                                            } elseif ($statusText == 'suspend' || $statusText == 'suspended') {
                                                $statusClass = 'suspend';
                                            } elseif ($statusText == 'expire' || $statusText == 'expired') {
                                                $statusClass = 'expire';
                                            } elseif ($statusText == '') {
                                                $statusClass = 'inactive';
                                                $customer['audit_status'] = 'Not Set';
                                            } else {
                                                $statusClass = 'inactive';
                                            }
                                            ?>
                                            <span class="status-badge <?php echo $statusClass; ?>"><?php echo htmlspecialchars($customer['audit_status']); ?></span>
                                        </td>
                                        <td>
                                            <div class="date-display">
                                                <i class="fas fa-calendar-alt"></i>
                                                <?php if (isset($dueInfo["due_date"])) echo simpleDateConversion($dueInfo["due_date"]); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="date-display">
                                                <i class="fas fa-calendar-alt"></i>
                                                <?php if (isset($customer['certification_date'])) echo simpleDateConversion($customer['certification_date']); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <?php 
                                            $paymentAmount = $payInfo['balancesum'];
                                            $isOverdue = !empty($paymentAmount) && $paymentAmount > 0;
                                            ?>
                                            <div class="payment-amount <?php echo $isOverdue ? 'overdue' : ''; ?>">
                                                <i class="fas fa-rupee-sign"></i>
                                                <?php echo $paymentAmount ? number_format($paymentAmount, 2) : '0.00'; ?>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="service-type-badge ca"><?php echo $customer['aif_nace']; ?></span>
                                        </td>
                                        <td>
                                            <?php 
                                            $nextService = $customer['next_service'];
                                            $serviceClass = 'ca';
                                            if ($nextService == 'SA-I') $serviceClass = 'sai';
                                            elseif ($nextService == 'SA-II') $serviceClass = 'saii';
                                            elseif ($nextService == 'RC') $serviceClass = 'rc';
                                            ?>
                                            <span class="service-type-badge <?php echo $serviceClass; ?>"><?php echo $nextService; ?></span>
                                        </td>
                                        <td> 
                                            <?php
                                            if (isset($customer["handler"]) && !empty($customer["handler"]) && isset($handlerMap[$customer['handler']])) {
                                                ?>
                                                <div class="handler-info">
                                                    <i class="fas fa-user-tie"></i>
                                                    <?php echo $handlerMap[$customer['handler']]; ?>
                                                </div>
                                            <?php } else { ?>
                                                <div class="handler-info">
                                                    <i class="fas fa-user-slash"></i>
                                                    Not Assigned
                                                </div>
                                            <?php } ?>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                </table>
            </div>
        </div>
    </div>
<script type="text/javascript">

    function _(el) {
        return document.getElementById(el);
    }

    function compareMinDates(filterDate, rowDate) {
        var filterDateSplit = filterDate.split(".");
        var rowDateSplit = rowDate.split(".");
        if (filterDateSplit[2] < rowDateSplit[2]) {
            return true;
        } else if (filterDateSplit[2] == rowDateSplit[2]) {
            if (filterDateSplit[1] < rowDateSplit[1]) {
                return true;
            } else if (filterDateSplit[1] == rowDateSplit[1]) {
                if (filterDateSplit[0] < rowDateSplit[0]) {
                    return true;
                } else if (filterDateSplit[0] == rowDateSplit[0]) {
                    return true;
                } else {
                    return false;
                }
            }
        }
        return false;
    }

    function compareMaxDates(filterDate, rowDate) {
        var filterDateSplit = filterDate.split(".");
        var rowDateSplit = rowDate.split(".");
        //year comparison
        if (filterDateSplit[2] > rowDateSplit[2]) {
            return true;
        } else if (filterDateSplit[2] == rowDateSplit[2]) {
            if (filterDateSplit[1] > rowDateSplit[1]) {
                return true;
            } else if (filterDateSplit[1] == rowDateSplit[1]) {
                if (filterDateSplit[0] > rowDateSplit[0]) {
                    return true;
                } else if (filterDateSplit[0] == rowDateSplit[0]) {
                    return true;
                } else {
                    return false;
                }
            }
        }
        return false;
    }

    $.fn.DataTable.ext.search.push(
            function (settings, data, dataIndex) {
                var serviceType = $(".service-type").val();
                var fromDate = $(".filterFromDate").val();
                var toDate = $(".filterToDate").val();
                var isServiceType = false;
                var isfromDate = false;
                var isToDate = false;
                //            alert(serviceType);
                if (serviceType == "" && fromDate == "" && toDate == "") {
                    return true;
                }
                if (serviceType != "") {
                    var servieTypeStr = data[6] || ""; // use data for the age column
//                    alert(servieTypeStr);
                    if (servieTypeStr.toUpperCase().trim() == serviceType.toUpperCase().trim()) {
                        //                alert("test");
                        isServiceType = true;
                    }
                } else {
                    isServiceType = true;
                }
                var dateValue = data[5] || "";
                var dateSplit = dateValue.split("~");
                //            alert(dateSplit[1]);
                //            alert(fromDate);
                if (fromDate != "") {
//                      alert(dateValue);
                    isfromDate = compareMinDates(fromDate, dateSplit[1]);
                } else {
                    isfromDate = true;
                }
                if (toDate != "") {
                    isToDate = compareMaxDates(toDate, dateSplit[1]);
                } else {
                    isToDate = true;
                }
                finalResult = (isServiceType && isfromDate && isToDate);
                return finalResult;
            }
    );

    $(document).ready(function () {
        // Add hover effects for stat cards
        $('.stat-card').hover(
            function() {
                $(this).find('.stat-icon').css('transform', 'scale(1.1) rotate(5deg)');
            },
            function() {
                $(this).find('.stat-icon').css('transform', 'scale(1) rotate(0deg)');
            }
        );

        // Add smooth scroll animation
        $('.client-analysis-container').css('opacity', '0').animate({
            opacity: 1
        }, 600);

        // Enhanced row hover effects
        $('.client-row').hover(
            function() {
                $(this).find('.status-badge').css('transform', 'scale(1.05)');
                $(this).find('.service-type-badge').css('transform', 'scale(1.05)');
            },
            function() {
                $(this).find('.status-badge').css('transform', 'scale(1)');
                $(this).find('.service-type-badge').css('transform', 'scale(1)');
            }
        );

        // Add click feedback for interactive elements
        $('.unique-id, .client-name').click(function() {
            $(this).addClass('clicked');
            setTimeout(() => {
                $(this).removeClass('clicked');
            }, 200);
        });

        // Original functionality

        $(".setHandler").change(function () {
            $handler = $(this).val();
            $customer = $(this).attr("data-id");
            $.ajax({
                url: "updateCustomer.php",
                type: "GET",
                data: {
                    handler: $handler,
                    customer: $customer,
                }, error: function (xhr, status, error) {
                    alert("There seems to be issue saving data!");
                },
                success: function (data) {
//                    alert(data);
                }
            });
        });

        $('#filterFromDate').datepicker({
            minDate: '-100Y',
            maxDate: '+100Y',
            changeYear: true,
            changeMonth: true,
            yearRange: "-20:+100",
            dateFormat: 'dd.mm.yy'
        });

        $("#filterFromDate").keydown(function (e) {
            //            e.preventDefault();
        });

        $('#filterToDate').datepicker({
            minDate: '-100Y',
            maxDate: '+100Y',
            changeYear: true,
            changeMonth: true,
            yearRange: "-20:+100",
            dateFormat: 'dd.mm.yy'
        });

        $("#filterToDate").keydown(function (e) {
            //            e.preventDefault();
        });

        // Client click event - moved after DataTable initialization
        $(document).on('click', '.customerAccount', function () {
            var customerID = $(this).attr('data-id');
            console.log('Customer clicked:', customerID); // Debug log
            var url = 'customerAccount.php';
            var form = $('<form action="' + url + '" method="get">' +
                    '<input type="hidden" name="customerid" value="' + customerID + '" />' +
                    '</form>');
            $('body').append(form);
            form.submit();
        });

        $("#menu-toggle").click(function (e) {
            e.preventDefault();
            $("#wrapper").toggleClass("active");
            $(".container").toggleClass("active");
            table.draw();
        });

        $('.saveChanges').change(function (e) {
            saveData($(this));
        });

        function saveData($selector) {

            var checkedValue = $selector.val();
            //            alert(checkedValue);
            $.ajax({
                url: "updateCustomer.php",
                type: "GET",
                //                dataType: 'JSON',
                data: {
                    id: $selector.attr('data-row'),
                    columnName: $selector.attr('data-column'),
                    columnValue: checkedValue,
                }, error: function (xhr, status, error) {
                    //                    alert("There seems to be issue saving data!");
                },
                success: function (data) {
//                    alert(data);
                }
            });

            $selector.removeClass("glowing-border");
            //           $(this).removeClass("form-group ");
            $selector.addClass("lookslike-label");
        }

    });

    var table = $('#client-analysis-list').DataTable({
        "sScrollX": "100%",
        "scrollY": '70vh',
        "scrollCollapse": true,
        "paging": true,
        "pageLength": 50,
        "deferRender": true,
        "ordering": false,
        "lengthChange": false,
        "columnDefs": [
            {
                "width": "1%",
                "targets": 0
            },
            {
                "width": "15%",
                "targets": 1
            },
            {
                "width": "10%",
                "targets": 2
            },
            {
                "width": "12%",
                "targets": 3
            },
            {
                "width": "10%",
                "targets": 4
            },
            {
                "width": "10%",
                "targets": 5
            },
            {
                "width": "10%",
                "targets": 6
            },
        ]
    });
    table.columns.adjust().draw();
    });

    $('.service-type, .filterFromDate, .filterToDate').change(function () {
        var fromDate = $(".filterFromDate").val();
        var toDate = $(".filterToDate").val();
        if (fromDate != "" && toDate != "") {
            if (!compareMinDates(fromDate, toDate)) {
                alert("To Date can't be after From Date");
                $(".filterToDate").val("");
            }
        }
        //            alert("t");
        table.draw();
    });

    // Add custom animations
    $('<style>').prop('type', 'text/css').html(`
        .clicked {
            transform: scale(0.95) !important;
            opacity: 0.8 !important;
        }
        
        .stat-icon {
            transition: transform 0.3s ease;
        }
        
        .status-badge {
            transition: transform 0.3s ease;
        }
        
        .service-type-badge {
            transition: transform 0.3s ease;
        }
        
        .unique-id {
            transition: all 0.3s ease;
        }
        
        .client-name {
            transition: all 0.3s ease;
        }
    `).appendTo('head');

</script>