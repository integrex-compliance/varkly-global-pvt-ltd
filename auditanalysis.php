 <div id="wrapper" class="active">
    <?php
//    session_start();
    $pageIdentifier = "cert issue list";
    include 'header.php';
    include 'dbConnect.php';
    date_default_timezone_set('Asia/Kolkata');

//    $sql = "SELECT ci.id, customer_name, address, contact, email_id, scope, aif_nace, svc.service_id, service_type  FROM customer_info ci join service svc on ci.id = svc.customer_id WHERE is_deleted <> 'Y'";
//    $sql = "SELECT distinct ca.aggrement_no, svc.service_id, ci.id, customer_name, address, contact_person, contact, email_id, scope, aif_nace, service_type, aggrement_date  FROM customer_info ci join service svc on ci.id = svc.customer_id right join certification_aggrement ca on ci.id = ca.customer_id WHERE ci.is_deleted <> 'Y' ORDER BY ca.aggrement_date DESC";
//    $sql = "SELECT ci.id, customer_name, address, contact_person, contact, email_id, scope, aif_nace, svc.service_id, service_type  FROM customer_info ci join  service svc on ci.id = svc.customer_id WHERE ci.is_deleted <> 'Y'";
    $sql = "SELECT ci.id, customer_name, address, contact_person, contact, email_id, scope, aif_nace, svc.service_id, service_type, ci.audit_status  FROM customer_info ci join  service svc on ci.id = svc.customer_id WHERE ci.is_deleted <> 'Y' AND (service_type <> 'CR' AND service_type <> 'SP')";
    $statement = $db->prepare($sql);
    $statement->execute();
    $listOfCustomer = $statement->fetchAll();
    
    // Debug: Count all service types
    $serviceTypeCounts = [];
    foreach ($listOfCustomer as $customer) {
        $serviceType = $customer['service_type'];
        if (!isset($serviceTypeCounts[$serviceType])) {
            $serviceTypeCounts[$serviceType] = 0;
        }
        $serviceTypeCounts[$serviceType]++;
    }
//    print_r($listOfCustomer);    

    $services = "SELECT * FROM service_types";
    $statement = $db->prepare($services);
    $statement->execute();
    $servicesTypes = $statement->fetchAll();

    // Batch preload mappings to avoid per-row queries
    $serviceIdsByType = [
        'CA' => [], 'SA-I' => [], 'SA-II' => [], 'RC' => [], 'SP' => []
    ];

    foreach ($listOfCustomer as $c) {
        if (isset($serviceIdsByType[$c['service_type']])) {
            $serviceIdsByType[$c['service_type']][] = $c['service_id'];
        }
    }

    $caServiceIdMap = [];
    $caServiceIds = [];
    // Helper to load subtype tables
    $loadSubtype = function($table, $col, $serviceIds) use (&$db) {
        if (empty($serviceIds)) return [];
        $placeholders = implode(',', array_fill(0, count($serviceIds), '?'));
        $sql = "SELECT {$col} AS subtype_id, service FROM {$table} WHERE service IN ($placeholders)";
        $stmt = $db->prepare($sql);
        $stmt->execute($serviceIds);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    };

    foreach ([
        ['type' => 'CA', 'table' => 'service_type_ca', 'col' => 'ca_id'],
        ['type' => 'SA-I', 'table' => 'service_type_sai', 'col' => 'sai_id'],
        ['type' => 'SA-II', 'table' => 'service_type_saii', 'col' => 'saii_id'],
        ['type' => 'RC', 'table' => 'service_type_rc', 'col' => 'rc_id'],
        ['type' => 'SP', 'table' => 'service_type_sp', 'col' => 'sp_id'],
    ] as $cfg) {
        $rows = $loadSubtype($cfg['table'], $cfg['col'], $serviceIdsByType[$cfg['type']]);
        foreach ($rows as $row) {
            $caServiceIdMap[$row['service']] = $row['subtype_id'];
            $caServiceIds[] = $row['subtype_id'];
        }
    }

    // Load CDC reviews for all subtype ids at once
    $cdcMap = [];
    if (!empty($caServiceIds)) {
        $placeholders = implode(',', array_fill(0, count($caServiceIds), '?'));
        $sqlCdc = "SELECT * FROM cdc_report_review WHERE ca_service_id IN ($placeholders)";
        $stmt = $db->prepare($sqlCdc);
        $stmt->execute($caServiceIds);
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $cdcMap[$row['ca_service_id']] = $row;
        }
    }

    // Office certificate numbers for fallback
    $officeCertMap = [];
    if (!empty($cdcMap)) {
        $crrIds = array_column($cdcMap, 'crr_id');
        $crrIds = array_filter($crrIds, function($v){ return $v !== null && $v !== ''; });
        if (!empty($crrIds)) {
            $placeholders = implode(',', array_fill(0, count($crrIds), '?'));
            $sqlOffice = "SELECT crr_id, certificate_no FROM cdc_report_review_office_use WHERE crr_id IN ($placeholders) AND certificate_no IS NOT NULL AND certificate_no != '' ORDER BY iso_index ASC";
            $stmt = $db->prepare($sqlOffice);
            $stmt->execute($crrIds);
            foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
                if (!isset($officeCertMap[$row['crr_id']])) {
                    $officeCertMap[$row['crr_id']] = $row['certificate_no'];
                }
            }
        }
    }
    ?>

    <!-- Sidebar -->
    <!-- Sidebar -->

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        
        /* Modern Audit Analysis Page Styles */
        .audit-analysis-container {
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
        
        .stat-icon.ca {
            background: linear-gradient(135deg, #48bb78, #38a169);
            color: white;
        }
        
        .stat-icon.sai {
            background: linear-gradient(135deg, #f093fb, #f5576c);
            color: white;
        }
        
        .stat-icon.saii {
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            color: white;
        }
        
        .stat-icon.rc {
            background: linear-gradient(135deg, #fa709a, #fee140);
            color: white;
        }
        
        .stat-icon.ptr {
            background: linear-gradient(135deg, #ff6b6b, #ee5a24);
            color: white;
        }
        
        .stat-icon.transition {
            background: linear-gradient(135deg, #a29bfe, #6c5ce7);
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
        
        .audit-section {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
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
            grid-template-columns: auto 1fr 1fr 1fr;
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
        
        .modern-table tbody tr.canceled-row {
            background: rgba(245, 101, 101, 0.1);
            opacity: 0.7;
        }
        
        .modern-table tbody tr.canceled-row:hover {
            background: rgba(245, 101, 101, 0.2);
        }
        
        .modern-table tbody td {
            padding: 20px;
            font-size: 15px;
            color: #2d3748;
            font-weight: 500;
            vertical-align: middle;
            border: none;
        }
        
        .cert-number {
            font-family: 'Courier New', monospace;
            font-weight: 600;
            color: #2d3748;
            background: rgba(102, 126, 234, 0.1);
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 14px;
        }
        
        .rev-number {
            font-family: 'Courier New', monospace;
            font-weight: 600;
            color: #4a5568;
            background: rgba(74, 85, 104, 0.1);
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 14px;
        }
        
        .service-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            color: white;
        }
        
        .service-badge.ca {
            background: linear-gradient(135deg, #48bb78, #38a169);
        }
        
        .service-badge.sai {
            background: linear-gradient(135deg, #f093fb, #f5576c);
        }
        
        .service-badge.saii {
            background: linear-gradient(135deg, #4facfe, #00f2fe);
        }
        
        .service-badge.rc {
            background: linear-gradient(135deg, #fa709a, #fee140);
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
        
        .client-info {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        
        .client-name {
            font-weight: 600;
            color: #2d3748;
            cursor: pointer;
            transition: color 0.3s ease;
        }
        
        .client-name:hover {
            color: #667eea;
        }
        
        .client-address {
            font-size: 13px;
            color: #4a5568;
            max-width: 200px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        
        .accreditation {
            font-size: 14px;
            color: #4a5568;
            font-weight: 500;
        }
        
        .nace-code {
            font-family: 'Courier New', monospace;
            font-weight: 600;
            color: #2d3748;
            background: rgba(102, 126, 234, 0.1);
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 13px;
        }
        
        .scope {
            font-size: 14px;
            color: #4a5568;
            max-width: 150px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        
        .contact-info {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        
        .contact-person {
            font-weight: 600;
            color: #2d3748;
            font-size: 14px;
        }
        
        .contact-email {
            font-size: 13px;
            color: #4a5568;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .audit-analysis-container {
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
                min-width: 800px;
            }
            
            .modern-table thead th,
            .modern-table tbody td {
                padding: 12px;
                font-size: 13px;
            }
        }
    </style>

    <div class="audit-analysis-container">
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-clipboard-check"></i>
                Audit Analysis
            </h1>
        </div>
        
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon total">
                    <i class="fas fa-certificate"></i>
                </div>
                <div class="stat-value"><?php echo count($listOfCustomer); ?></div>
                <div class="stat-label">Total Certificates</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon ca">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <div class="stat-value"><?php 
                    $caCount = 0;
                    foreach ($listOfCustomer as $customer) {
                        if ($customer['service_type'] == 'CA') $caCount++;
                    }
                    echo $caCount;
                ?></div>
                <div class="stat-label">CA Certificates</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon sai">
                    <i class="fas fa-tasks"></i>
                </div>
                <div class="stat-value"><?php 
                    $saiCount = 0;
                    foreach ($listOfCustomer as $customer) {
                        if ($customer['service_type'] == 'SA-I') $saiCount++;
                    }
                    echo $saiCount;
                ?></div>
                <div class="stat-label">SA-I Certificates</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon saii">
                    <i class="fas fa-clipboard-list"></i>
                </div>
                <div class="stat-value"><?php 
                    $saiiCount = 0;
                    foreach ($listOfCustomer as $customer) {
                        if ($customer['service_type'] == 'SA-II') $saiiCount++;
                    }
                    echo $saiiCount;
                ?></div>
                <div class="stat-label">SA-II Certificates</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon rc">
                    <i class="fas fa-sync-alt"></i>
                </div>
                <div class="stat-value"><?php 
                    $rcCount = 0;
                    foreach ($listOfCustomer as $customer) {
                        if ($customer['service_type'] == 'RC') $rcCount++;
                    }
                    echo $rcCount;
                ?></div>
                <div class="stat-label">RC Certificates</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon transition">
                    <i class="fas fa-exchange-alt"></i>
                </div>
                <div class="stat-value"><?php 
                    $transitionCount = isset($serviceTypeCounts['TA']) ? $serviceTypeCounts['TA'] : 0;
                    echo $transitionCount;
                ?></div>
                <div class="stat-label">Transition Audit</div>
            </div>
        </div>

        <div class="audit-section">
            <div class="section-header">
                <i class="fas fa-clipboard-check"></i>
                <h3>Certificate Analysis</h3>
            </div>
            
            <div class="filter-container">
                <div class="filter-row">
                    <button class="filter-btn">
                        <i class="fas fa-filter"></i>
                        Filter
                    </button>
                    <select name="service-type" class="form-control service-type" id="service-type">
                        <option value="">Select Service Type</option>
                        <?php foreach ($servicesTypes as $service) { ?>
                            <option value="<?php echo $service['service_type'] ?>">
                                <?php echo $service['service_type'] ?>
                            </option>
                        <?php } ?>
                    </select>
                    <input type="text" class="form-control filterFromDate" id="filterFromDate" name="filterFromDate" placeholder="CDC Issued From" value="">
                    <input type="text" class="form-control filterToDate" id="filterToDate" name="filterToDate" placeholder="CDC Issued To" value="">
                </div>
            </div>
            
            <div class="table-container">
                <table class="modern-table" id="tab_certificate_issue_list" width="100%">
                    <thead>
                        <tr>
                            <th><i class="fas fa-certificate"></i> Cert No.</th>
                            <th><i class="fas fa-redo"></i> Rev No.</th>
                            <th><i class="fas fa-cogs"></i> Service Type</th>
                            <th><i class="fas fa-calendar"></i> CDC Date</th>
                            <th><i class="fas fa-calendar-check"></i> Issue Date</th>
                            <th><i class="fas fa-building"></i> Client & Address</th>
                            <th><i class="fas fa-award"></i> Accreditation</th>
                            <th><i class="fas fa-tags"></i> IAF/NACE</th>
                            <th><i class="fas fa-list"></i> Scope</th>
                            <th><i class="fas fa-user"></i> Contact Person & Email</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $count = 0;
                        foreach ($listOfCustomer as $customer) {
                            $count = $count + 1;
                            $subtypeId = isset($caServiceIdMap[$customer['service_id']]) ? $caServiceIdMap[$customer['service_id']] : null;
                            if (!$subtypeId || !isset($cdcMap[$subtypeId])) {
                                continue;
                            }

                            $ca_cdc = $cdcMap[$subtypeId];
                            $rawIssueDate = $ca_cdc['revDatecdc'];
                            if ($rawIssueDate == "" || $rawIssueDate == "0000-00-00") {
                                $rawIssueDate = $ca_cdc['Date'];
                            }
                            $issueDateConverted = simpleDateConversion($rawIssueDate);
                            $issueDateVisible = ($rawIssueDate == "" || $rawIssueDate == "0000-00-00") ? "" : $issueDateConverted;
                            $certificateNo = $ca_cdc['certificateNo'];
                            if ($certificateNo == "" || $certificateNo === null) {
                                if (isset($officeCertMap[$ca_cdc['crr_id']])) {
                                    $certificateNo = $officeCertMap[$ca_cdc['crr_id']];
                                }
                            }
                            ?>
                            <tr class="audit-row <?php echo ($customer['audit_status'] === 'Application canceled') ? 'canceled-row' : ''; ?>" data-id="<?php echo $customer['id'] ?>">
                                <td>
                                    <span class="cert-number"><?php echo htmlspecialchars($certificateNo) ?></span>
                                </td>
                                <td>
                                    <span class="rev-number"><?php echo htmlspecialchars($ca_cdc['revCdc']) ?></span>
                                </td>
                                <td>
                                    <?php 
                                    $serviceClass = strtolower(str_replace('-', '', $customer['service_type']));
                                    ?>
                                    <span class="service-badge <?php echo $serviceClass; ?>">
                                        <?php echo htmlspecialchars($customer['service_type']) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="date-display">
                                        <i class="fas fa-calendar-alt"></i>
                                        <?php echo simpleDateConversion($ca_cdc['Date']) ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="date-display">
                                        <i class="fas fa-calendar-check"></i>
                                        <?php echo $issueDateVisible ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="client-info">
                                        <div class="client-name customerAccount" data-id="<?php echo $customer['id'] ?>">
                                            <?php echo htmlspecialchars($customer['customer_name']) ?>
                                        </div>
                                        <div class="client-address" title="<?php echo htmlspecialchars($customer['address']) ?>">
                                            <?php echo htmlspecialchars($customer['address']) ?>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="accreditation">
                                        <?php echo htmlspecialchars($ca_cdc['accreditation']) ?>
                                    </div>
                                </td>
                                <td>
                                    <span class="nace-code">
                                        <?php echo htmlspecialchars($customer['aif_nace']) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="scope" title="<?php echo htmlspecialchars($ca_cdc['product_service']) ?>">
                                        <?php echo htmlspecialchars($ca_cdc['product_service']) ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="contact-info">
                                        <div class="contact-person">
                                            <?php echo htmlspecialchars($customer['contact_person']) ?>
                                        </div>
                                        <div class="contact-email">
                                            <?php echo htmlspecialchars($customer['email_id']) ?>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script type="text/javascript">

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
                        var servieTypeStr = data[2] || ""; // use data for the age column
//                    alert(servieTypeStr);
                        if (servieTypeStr.toUpperCase().trim() == serviceType.toUpperCase().trim()) {
                            //                alert("test");
                            isServiceType = true;
                        }
                    } else {
                        isServiceType = true;
                    }
                    var dateValue = data[4] || "";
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

        $('.service-type,.filterFromDate, .filterToDate').change(function () {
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

        var table = $('#tab_certificate_issue_list').DataTable({
//            "scrollY": "450px",
            "sScrollX": "100%",
            "scrollY": '70vh',
            "scrollCollapse": true,
            "paging": false,
            "ordering": true,
            "lengthChange": false,
//            "pageLength": 10,
            "paging": false,
            "dom": 'Bfrtip',
            "buttons": [
                'excel'
            ],
//            "aaSorting": [[0, 'desc']],
            "order": [[0, "desc"]],
            "columnDefs": [
                {
                    "width": "1%",
                    "targets": 0
                },
                {
                    "width": "1%",
                    "targets": 1
                },
                {
                    "width": "1%",
                    "targets": 2
                },
                {
                    "width": "1%",
                    "targets": 3
                },
                {
                    "width": "5%",
                    "targets": 4
                },
                {
                    "width": "5%",
                    "targets": 5
                },
                {
                    "width": "3%",
                    "targets": 6
                },
                {
                    "width": "1%",
                    "targets": 7
                },
                {
                    "width": "5%",
                    "targets": 8
                },
                {
                    "width": "5%",
                    "targets": 9
                },
            ]
                    //        "paging":false
        });
        table.columns.adjust().draw();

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
        $('.audit-analysis-container').css('opacity', '0').animate({
            opacity: 1
        }, 600);

        // Enhanced row hover effects
        $('.audit-row').hover(
            function() {
                $(this).find('.cert-number').css('transform', 'scale(1.05)');
                $(this).find('.service-badge').css('transform', 'scale(1.05)');
            },
            function() {
                $(this).find('.cert-number').css('transform', 'scale(1)');
                $(this).find('.service-badge').css('transform', 'scale(1)');
            }
        );

        // Add click feedback for filter button
        $('.filter-btn').click(function() {
            $(this).addClass('clicked');
            setTimeout(() => {
                $(this).removeClass('clicked');
            }, 200);
        });

        // Original functionality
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

        $('.customerAccount').click(function () {
            var customerID = $(this).attr('data-id');
            var url = 'customerAccount.php'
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
        });

        // Enhanced DataTable with modern styling
        var table = $('#tab_certificate_issue_list').DataTable({
            "sScrollX": "100%",
            "scrollY": '70vh',
            "scrollCollapse": true,
            "paging": false,
            "ordering": true,
            "lengthChange": false,
            "dom": 'Bfrtip',
            "buttons": [
                {
                    extend: 'excel',
                    text: '<i class="fas fa-file-excel"></i> Export Excel',
                    className: 'btn btn-primary',
                    title: 'Export to Excel'
                }
            ],
            "order": [[0, "desc"]],
            "columnDefs": [
                {
                    "width": "8%",
                    "targets": 0
                },
                {
                    "width": "8%",
                    "targets": 1
                },
                {
                    "width": "10%",
                    "targets": 2
                },
                {
                    "width": "10%",
                    "targets": 3
                },
                {
                    "width": "10%",
                    "targets": 4
                },
                {
                    "width": "12%",
                    "targets": 5
                },
                {
                    "width": "8%",
                    "targets": 6
                },
                {
                    "width": "10%",
                    "targets": 7
                },
                {
                    "width": "12%",
                    "targets": 8
                },
                {
                    "width": "12%",
                    "targets": 9
                }
            ]
        });
        table.columns.adjust().draw();

        $('.service-type,.filterFromDate, .filterToDate').change(function () {
            var fromDate = $(".filterFromDate").val();
            var toDate = $(".filterToDate").val();
            if (fromDate != "" && toDate != "") {
                if (!compareMinDates(fromDate, toDate)) {
                    alert("To Date can't be after From Date");
                    $(".filterToDate").val("");
                }
            }
            table.draw();
        });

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
        
        .cert-number,
        .service-badge {
            transition: transform 0.3s ease;
        }
        
        .filter-btn {
            transition: all 0.3s ease;
        }
        
        .dt-buttons {
            margin-bottom: 20px;
        }
        
        .dt-buttons .btn {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .dt-buttons .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(102, 126, 234, 0.3);
        }
    `).appendTo('head');
    </script>
