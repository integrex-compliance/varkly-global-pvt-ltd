<div id="wrapper" class="active">
    <!-- Sidebar -->

    <?php
    /*
     * To change this license header, choose License Headers in Project Properties.
     * To change this template file, choose Tools | Templates
     * and open the template in the editor.
     */
    $pageIdentifier = "Audit Records";
    include 'header.php';
    include 'dbConnect.php';

//    $marketingInfo = "SELECT distinct ci.id, customer_name, unique_id, audit_status, address, contact, email_id, scope, aif_nace, comment, certification_stage_date, add_to, cas.ca_id, service_ca_status, cas.customer_id, saia.sai_id, saia.customer_id,saia.service_sai_status, saiis.saii_id, saiis.customer_id, saiis.service_saii_ststus, rcs.rc_id, rcs.rc_customer, rcs.service_rc_status, sps.sp_id, sps.sp_customer, sps.service_sp_status FROM customer_info ci left join service_type_ca cas on ci.id = cas.customer_id left join service_type_sai saia on ci.id = saia.customer_id left join service_type_saii saiis on ci.id = saiis.customer_id left join service_type_rc rcs on ci.id = rcs.rc_customer left join service_type_sp sps on ci.id = sps.sp_customer WHERE ((cas.service_ca_status = 'Marketing' and cas.ca_id = (select max(tmp.ca_id) from service_type_ca tmp where tmp.customer_id = ci.id)) or (saia.service_sai_status = 'Marketing' and saia.sai_id = (select max(tmp1.sai_id) from service_type_sai tmp1 where tmp1.customer_id = ci.id) ) or (saiis.service_saii_ststus = 'Marketing' and saiis.saii_id = (select max(tmp2.saii_id) from service_type_saii tmp2 where tmp2.customer_id = ci.id)) or (rcs.service_rc_status = 'Marketing' and rcs.rc_id = (select max(tmp3.rc_id) from service_type_rc tmp3 where tmp3.rc_customer = ci.id) ) or (sps.service_sp_status = 'Marketing' and sps.sp_id = (select max(tmp4.sp_id) from service_type_sp tmp4 where tmp4.sp_customer = ci.id)) )";
    $marketingInfo = "SELECT ci.id, customer_name, unique_id, audit_status, address, contact, email_id, scope, aif_nace, next_service, svc.service_id, service_type, service_status, audit_date FROM customer_info ci left join service svc on ci.id = svc.customer_id where svc.audit_date is not null ORDER BY audit_date DESC";
    $statement = $db->prepare($marketingInfo);
    $statement->execute();
    $allMarketingInfo = $statement->fetchAll();

    $services = "SELECT * FROM service_types";
    $statement = $db->prepare($services);
    $statement->execute();
    $servicesTypes = $statement->fetchAll();

    $auditors = "SELECT * FROM `auditors`";
    $statement = $db->prepare($auditors);
    $statement->execute();
    $auditorsList = $statement->fetchAll();

    // Batch preload service subtype data to avoid per-row queries
    $serviceIdsByType = [
        'CA' => [], 'SA-I' => [], 'SA-II' => [], 'RC' => [], 'SP' => []
    ];
    foreach ($allMarketingInfo as $row) {
        if (isset($serviceIdsByType[$row['service_type']])) {
            $serviceIdsByType[$row['service_type']][] = $row['service_id'];
        }
    }

    $caMap = $saiMap = $saiiMap = $rcMap = $spMap = [];

    $loadMap = function($table, $serviceCol, $filterIds) use (&$db) {
        if (empty($filterIds)) return [];
        $ph = implode(',', array_fill(0, count($filterIds), '?'));
        $sql = "SELECT * FROM {$table} WHERE {$serviceCol} IN ($ph)";
        $stmt = $db->prepare($sql);
        $stmt->execute($filterIds);
        $out = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $r) {
            $out[$r[$serviceCol]] = $r;
        }
        return $out;
    };

    $caMap = $loadMap('service_type_ca', 'service', $serviceIdsByType['CA']);
    $saiMap = $loadMap('service_type_sai', 'service', $serviceIdsByType['SA-I']);
    $saiiMap = $loadMap('service_type_saii', 'service', $serviceIdsByType['SA-II']);
    $rcMap = $loadMap('service_type_rc', 'service', $serviceIdsByType['RC']);
    $spMap = $loadMap('service_type_sp', 'service', $serviceIdsByType['SP']);
    ?>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        
        /* Modern Audit Page Styles */
        .audit-container {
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
        
        .stat-icon.st1 {
            background: linear-gradient(135deg, #48bb78, #38a169);
            color: white;
        }
        
        .stat-icon.st2 {
            background: linear-gradient(135deg, #4299e1, #3182ce);
            color: white;
        }
        
        .stat-icon.sai {
            background: linear-gradient(135deg, #f093fb, #f5576c);
            color: white;
        }
        
        .stat-icon.other {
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
        
        .audit-section {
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
        
        .service-type-badge.st1 {
            background: linear-gradient(135deg, #48bb78, #38a169);
        }
        
        .service-type-badge.st2 {
            background: linear-gradient(135deg, #4299e1, #3182ce);
        }
        
        .service-type-badge.sai {
            background: linear-gradient(135deg, #f093fb, #f5576c);
        }
        
        .service-type-badge.other {
            background: linear-gradient(135deg, #fc8181, #f56565);
        }
        
        .service-status {
            font-weight: 500;
            color: #4a5568;
            background: rgba(74, 85, 104, 0.1);
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 13px;
        }
        
        .auditor-name {
            font-weight: 500;
            color: #2d3748;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .auditor-name i {
            color: #667eea;
            font-size: 14px;
        }
        
        .audit-date {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #4a5568;
            font-weight: 500;
        }
        
        .audit-date i {
            color: #667eea;
            font-size: 14px;
        }
        
        .present-status {
            font-weight: 600;
            color: #2d3748;
            background: rgba(102, 126, 234, 0.1);
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 13px;
        }
        
        .custom-float-label-control {
            margin-bottom: 0em;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .audit-container {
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

    <div class="audit-container">
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-clipboard-check"></i>
                Audit Records Management
            </h1>
        </div>
        
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon total">
                    <i class="fas fa-list-alt"></i>
                </div>
                <div class="stat-value"><?php 
                    $caCount = 0;
                    $sa2Count = 0;
                    $sa1Count = 0;
                    $rcCount = 0;
                    $taCount = 0;
                    
                    foreach ($allMarketingInfo as $audit) {
                        if ($audit['service_type'] == 'CA') {
                            $caCount++;
                            // Check for SA-2 (stage2_audit exists)
                            $auditDetails = isset($caMap[$audit['service_id']]) ? $caMap[$audit['service_id']] : null;
                            if ($auditDetails && !empty($auditDetails["stage2_audit"])) {
                                $sa2Count++;
                            }
                        } elseif (in_array($audit['service_type'], ['SA-I', 'SA-II'])) {
                            $sa1Count++;
                        } elseif ($audit['service_type'] == 'RC') {
                            $rcCount++;
                        } elseif ($audit['service_type'] == 'TA') {
                            $taCount++;
                        }
                    }
                    
                    echo $caCount + $sa2Count + $sa1Count + $rcCount + $taCount;
                ?></div>
                <div class="stat-label">Total Audits</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon st1">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-value"><?php echo $caCount; ?></div>
                <div class="stat-label">CA Audits</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon st2">
                    <i class="fas fa-check-double"></i>
                </div>
                <div class="stat-value"><?php echo $sa2Count; ?></div>
                <div class="stat-label">SA-2 Audits</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon sai">
                    <i class="fas fa-sync-alt"></i>
                </div>
                <div class="stat-value"><?php echo $sa1Count; ?></div>
                <div class="stat-label">SA-1 Audits</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon other">
                    <i class="fas fa-certificate"></i>
                </div>
                <div class="stat-value"><?php echo $rcCount; ?></div>
                <div class="stat-label">RC Audits</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon other" style="background: linear-gradient(135deg, #fbbf24, #f59e0b);">
                    <i class="fas fa-exchange-alt"></i>
                </div>
                <div class="stat-value"><?php echo $taCount; ?></div>
                <div class="stat-label">TA Audits</div>
            </div>
        </div>

        <div class="audit-section">
            <div class="section-header">
                <i class="fas fa-filter"></i>
                <h3>Filter Audits</h3>
            </div>
            
            <div class="filter-container">
                <div class="filter-row">
                    <div class="float-label-control custom-float-label-control">
                        <select name="service-type" class="form-control service-type" id="service-type">
                            <option value="">Select Service Type</option>
                            <option value="ST-1">ST-1</option>
                            <option value="ST-2">ST-2</option>
                            <?php foreach ($servicesTypes as $service) { ?>
                                <option value="<?php echo $service['service_type'] ?>">
                                    <?php echo $service['service_type'] ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="float-label-control custom-float-label-control">
                        <input type="text" class="filterFromDate" id="filterFromDate" name="filterFromDate" placeholder="Audit Date From" value="">
                    </div>
                    <div class="float-label-control custom-float-label-control">
                        <input type="text" class="filterToDate" id="filterToDate" name="filterToDate" placeholder="Audit Date To" value="">
                    </div>
                </div>
            </div>
            
            <div class="table-container">
                <table class="modern-table" id="tab_customer_list" width="100%">
                    <thead>
                        <tr>
                            <th><i class="fas fa-hashtag"></i> Unique ID</th>
                            <th><i class="fas fa-building"></i> Client Name</th>
                            <th><i class="fas fa-tags"></i> Service Type</th>
                            <th><i class="fas fa-info-circle"></i> Service Status</th>
                            <th><i class="fas fa-user-tie"></i> Auditor(s)</th>
                            <th><i class="fas fa-calendar"></i> Audit Date(s)</th>
                            <th><i class="fas fa-flag"></i> Present Status</th>
                        </tr>
                    </thead>
                            <tbody>
                                <?php
                                foreach ($allMarketingInfo as $marketingDetail) {
                                    $auditrDetails = "";
                                    $auditDateDetails = "";
                                    if ($marketingDetail["service_type"] == "CA") {
                                        $auditDetails = isset($caMap[$marketingDetail['service_id']]) ? $caMap[$marketingDetail['service_id']] : null;
                                        if (!$auditDetails) { continue; }
                                        $auditdates1 = explode(',', $auditDetails["audit_date"]);
                                        ?>
                                        <tr class="audit-row">
                                            <td>
                                                <span class="unique-id customerAccount" data-id="<?php echo $marketingDetail['id'] ?>"><?php echo $marketingDetail['unique_id'] ?></span>
                                            </td>
                                            <td>
                                                <div class="client-name customerAccount" data-id="<?php echo $marketingDetail['id'] ?>">
                                                    <i class="fas fa-building"></i>
                                                    <?php echo $marketingDetail['customer_name'] ?>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="service-type-badge st1">ST-1</span>
                                            </td>
                                            <td>
                                                <span class="service-status"><?php echo $marketingDetail['service_status'] ?></span>
                                            </td>
                                            <td>
                                                <div class="auditor-name">
                                                    <i class="fas fa-user-tie"></i>
                                                    <?php echo $auditDetails["stage1_auditor"]; ?>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="audit-date">
                                                    <i class="fas fa-calendar-alt"></i>
                                                    <?php echo $auditdates1[0] ?>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="present-status"><?php echo $marketingDetail['audit_status'] ?> (<?php echo $marketingDetail["next_service"] ?>)</span>
                                            </td>
                                        </tr>
                                        <?php if ($auditDetails["stage2_audit"] != "") { 
                                            $auditdatest2 = explode(',', $auditDetails["stage2_audit"]);
                                            ?>
                                            <tr class="audit-row">
                                                <td>
                                                    <span class="unique-id customerAccount" data-id="<?php echo $marketingDetail['id'] ?>"><?php echo $marketingDetail['unique_id'] ?></span>
                                                </td>
                                                <td>
                                                    <div class="client-name customerAccount" data-id="<?php echo $marketingDetail['id'] ?>">
                                                        <i class="fas fa-building"></i>
                                                        <?php echo $marketingDetail['customer_name'] ?>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="service-type-badge st2">ST-2</span>
                                                </td>
                                                <td>
                                                    <span class="service-status"><?php echo $marketingDetail['service_status'] ?></span>
                                                </td>
                                                <td>
                                                    <div class="auditor-name">
                                                        <i class="fas fa-user-tie"></i>
                                                        <?php echo $auditDetails["stage2_auditor"]; ?>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="audit-date">
                                                        <i class="fas fa-calendar-alt"></i>
                                                        <?php echo $auditdatest2[0] ?>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="present-status"><?php echo $marketingDetail['audit_status'] ?> (<?php echo $marketingDetail["next_service"] ?>)</span>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    } else if ($marketingDetail["service_type"] == "SA-I") {
                                        $auditDetails = isset($saiMap[$marketingDetail['service_id']]) ? $saiMap[$marketingDetail['service_id']] : null;
                                        if (!$auditDetails) { continue; }
                                        ?>
                                        <tr class="audit-row">
                                            <td>
                                                <span class="unique-id customerAccount" data-id="<?php echo $marketingDetail['id'] ?>"><?php echo $marketingDetail['unique_id'] ?></span>
                                            </td>
                                            <td>
                                                <div class="client-name customerAccount" data-id="<?php echo $marketingDetail['id'] ?>">
                                                    <i class="fas fa-building"></i>
                                                    <?php echo $marketingDetail['customer_name'] ?>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="service-type-badge sai"><?php echo $marketingDetail['service_type'] ?></span>
                                            </td>
                                            <td>
                                                <span class="service-status"><?php echo $marketingDetail['service_status'] ?></span>
                                            </td>
                                            <td>
                                                <div class="auditor-name">
                                                    <i class="fas fa-user-tie"></i>
                                                    <?php echo $auditDetails["auditors"]; ?>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="audit-date">
                                                    <i class="fas fa-calendar-alt"></i>
                                                    <?php echo simpleDateConversion($marketingDetail["audit_date"]) ?>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="present-status"><?php echo $marketingDetail['audit_status'] ?> (<?php echo $marketingDetail["next_service"] ?>)</span>
                                            </td>
                                        </tr>
                                        <?php
                                    }  else if ($marketingDetail["service_type"] == "SA-II") {
                                        $auditDetails = isset($saiiMap[$marketingDetail['service_id']]) ? $saiiMap[$marketingDetail['service_id']] : null;
                                        if (!$auditDetails) { continue; }
                                        ?>
                                        <tr class="audit-row">
                                            <td>
                                                <span class="unique-id customerAccount" data-id="<?php echo $marketingDetail['id'] ?>"><?php echo $marketingDetail['unique_id'] ?></span>
                                            </td>
                                            <td>
                                                <div class="client-name customerAccount" data-id="<?php echo $marketingDetail['id'] ?>">
                                                    <i class="fas fa-building"></i>
                                                    <?php echo $marketingDetail['customer_name'] ?>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="service-type-badge sai"><?php echo $marketingDetail['service_type'] ?></span>
                                            </td>
                                            <td>
                                                <span class="service-status"><?php echo $marketingDetail['service_status'] ?></span>
                                            </td>
                                            <td>
                                                <div class="auditor-name">
                                                    <i class="fas fa-user-tie"></i>
                                                    <?php echo $auditDetails["auditors"]; ?>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="audit-date">
                                                    <i class="fas fa-calendar-alt"></i>
                                                    <?php echo simpleDateConversion($marketingDetail["audit_date"]) ?>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="present-status"><?php echo $marketingDetail['audit_status'] ?> (<?php echo $marketingDetail["next_service"] ?>)</span>
                                            </td>
                                        </tr>
                                        <?php
                                    } else if ($marketingDetail["service_type"] == "RC") {
                                        $auditDetails = isset($rcMap[$marketingDetail['service_id']]) ? $rcMap[$marketingDetail['service_id']] : null;
                                        if (!$auditDetails) { continue; }
                                        ?>
                                        <tr class="audit-row">
                                            <td>
                                                <span class="unique-id customerAccount" data-id="<?php echo $marketingDetail['id'] ?>"><?php echo $marketingDetail['unique_id'] ?></span>
                                            </td>
                                            <td>
                                                <div class="client-name customerAccount" data-id="<?php echo $marketingDetail['id'] ?>">
                                                    <i class="fas fa-building"></i>
                                                    <?php echo $marketingDetail['customer_name'] ?>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="service-type-badge sai"><?php echo $marketingDetail['service_type'] ?></span>
                                            </td>
                                            <td>
                                                <span class="service-status"><?php echo $marketingDetail['service_status'] ?></span>
                                            </td>
                                            <td>
                                                <div class="auditor-name">
                                                    <i class="fas fa-user-tie"></i>
                                                    <?php echo $auditDetails["auditors"]; ?>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="audit-date">
                                                    <i class="fas fa-calendar-alt"></i>
                                                    <?php echo simpleDateConversion($marketingDetail["audit_date"]) ?>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="present-status"><?php echo $marketingDetail['audit_status'] ?> (<?php echo $marketingDetail["next_service"] ?>)</span>
                                            </td>
                                        </tr>
                                        <?php
                                    } else if ($marketingDetail["service_type"] == "SP") {
                                        $auditDetails = isset($spMap[$marketingDetail['service_id']]) ? $spMap[$marketingDetail['service_id']] : null;
                                        if (!$auditDetails) { continue; }
                                        ?>
                                        <tr class="audit-row">
                                            <td>
                                                <span class="unique-id customerAccount" data-id="<?php echo $marketingDetail['id'] ?>"><?php echo $marketingDetail['unique_id'] ?></span>
                                            </td>
                                            <td>
                                                <div class="client-name customerAccount" data-id="<?php echo $marketingDetail['id'] ?>">
                                                    <i class="fas fa-building"></i>
                                                    <?php echo $marketingDetail['customer_name'] ?>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="service-type-badge sai"><?php echo $marketingDetail['service_type'] ?></span>
                                            </td>
                                            <td>
                                                <span class="service-status"><?php echo $marketingDetail['service_status'] ?></span>
                                            </td>
                                            <td>
                                                <div class="auditor-name">
                                                    <i class="fas fa-user-tie"></i>
                                                    <?php echo $auditDetails["auditors"]; ?>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="audit-date">
                                                    <i class="fas fa-calendar-alt"></i>
                                                    <?php echo simpleDateConversion($marketingDetail["audit_date"]) ?>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="present-status"><?php echo $marketingDetail['audit_status'] ?> (<?php echo $marketingDetail["next_service"] ?>)</span>
                                            </td>
                                        </tr>
                                        <?php
                                    } else if ($marketingDetail["service_type"] == "TA") {
                                        $taSVC = "SELECT audit_date, auditors FROM `service_type_ta` WHERE service_id = :svcid";
                                        $statement = $db->prepare($taSVC);
                                        $statement->bindParam(":svcid", $marketingDetail['service_id']);
                                        $statement->execute();
                                        $auditDetails = $statement->fetch();

                                        $auditrDetails = $auditDetails["auditors"];
                                        $auditDateDetails = $auditDetails["audit_date"];
                                        ?>
                                        <tr class="audit-row">
                                            <td>
                                                <span class="unique-id customerAccount" data-id="<?php echo $marketingDetail['id'] ?>"><?php echo $marketingDetail['unique_id'] ?></span>
                                            </td>
                                            <td>
                                                <div class="client-name customerAccount" data-id="<?php echo $marketingDetail['id'] ?>">
                                                    <i class="fas fa-building"></i>
                                                    <?php echo $marketingDetail['customer_name'] ?>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="service-type-badge other"><?php echo $marketingDetail['service_type'] ?></span>
                                            </td>
                                            <td>
                                                <span class="service-status"><?php echo $marketingDetail['service_status'] ?></span>
                                            </td>
                                            <td>
                                                <div class="auditor-name">
                                                    <i class="fas fa-user-tie"></i>
                                                    <?php echo $auditrDetails; ?>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="audit-date">
                                                    <i class="fas fa-calendar-alt"></i>
                                                    <?php echo simpleDateConversion($marketingDetail["audit_date"]) ?>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="present-status"><?php echo $marketingDetail['audit_status'] ?> (<?php echo $marketingDetail["next_service"] ?>)</span>
                                            </td>
                                        </tr>
                                    <?php }
                                }
                                ?>
                            </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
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

    //for filtering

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
        $('.audit-container').css('opacity', '0').animate({
            opacity: 1
        }, 600);

        // Enhanced row hover effects
        $('.audit-row').hover(
            function() {
                $(this).find('.unique-id').addClass('pulse');
                $(this).find('.service-type-badge').css('transform', 'scale(1.05)');
            },
            function() {
                $(this).find('.unique-id').removeClass('pulse');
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

        $('.customerAccount').click(function () {
            var customerID = $(this).attr('data-id');
//            alert(customerID);
            // open popup
            localStorage['visited'] = customerID;
            var url = 'customerAccount.php'
            var form = $('<form action="' + url + '" method="get">' +
                    '<input type="hidden" name="customerid" value="' + customerID + '" />' +
                    '</form>');
            $('body').append(form);
            form.submit();
        });

        $('.sendAuditPlaning').click(function () {
            var service = $(this).attr('data-id');
            var customer = $(this).attr('data-customer');
            var url = 'addToAudit.php'
            var form = $('<form action="' + url + '" method="post">' +
                    '<input type="hidden" name="service" value="' + service + '" />' +
                    '<input type="hidden" name="customer" value="' + customer + '" />' +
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
    });

    var table = $('#tab_customer_list').DataTable({
//            "scrollY": "450px",
        "sScrollX": "100%",
        "scrollY": '70vh',
        "scrollCollapse": true,
        "paging": false,
        "ordering": false,
        "lengthChange": false,
//            "pageLength": 10,
        "paging": false,
        "columnDefs": [
            {
                "width": "15%",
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
                "width": "15%",
                "targets": 4
            },
            {
                "width": "15%",
                "targets": 5
            },
        ]
                //        "paging":         false
    });
    table.columns.adjust().draw();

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
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        .pulse {
            animation: pulse 2s infinite;
        }
        
        .stat-icon {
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