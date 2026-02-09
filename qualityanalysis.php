<div id="wrapper" class="active">
    <?php
//    session_start();
    $pageIdentifier = "audit perf";
    include 'header.php';
    include 'dbConnect.php';
    date_default_timezone_set('Asia/Kolkata');

    $sql = "SELECT ci.id, customer_name, address, contact, email_id, scope, aif_nace, svc.service_id, service_type, svc.audit_date FROM customer_info ci join service svc on ci.id = svc.customer_id WHERE is_deleted <> 'Y' ORDER BY svc.audit_date DESC";
    $statement = $db->prepare($sql);
    $statement->execute();
    $listOfCustomer = $statement->fetchAll();
    //    print_r($listOfCustomer);

    $services = "SELECT * FROM service_types";
    $statement = $db->prepare($services);
    $statement->execute();
    $servicesTypes = $statement->fetchAll();

    // Batch preload subtype, survey, and CDC data to avoid per-row queries
    $serviceIdsByType = [
        'CA' => [], 'SA-I' => [], 'SA-II' => [], 'RC' => [], 'SP' => [] // Temporarily removed TA
    ];
    foreach ($listOfCustomer as $c) {
        if (isset($serviceIdsByType[$c['service_type']])) {
            $serviceIdsByType[$c['service_type']][] = $c['service_id'];
        }
    }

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
    // $taMap = $loadMap('service_type_ta', 'service', $serviceIdsByType['TA']); // Temporarily commented

    // Collect all subtype ids for survey/cdc lookups
    $subtypeIds = [];
    foreach ([$caMap, $saiMap, $saiiMap, $rcMap, $spMap] as $m) { // Removed taMap temporarily
        foreach ($m as $row) {
            // each map keyed by service, contains its own primary id
            $subtypeIds[] = reset(array_diff_key($row, ['service' => null])); // unused, will override below
        }
    }
    // Better: pull explicit ids
    $subtypeIds = array_merge(
        array_column($caMap, 'ca_id'),
        array_column($saiMap, 'sai_id'),
        array_column($saiiMap, 'saii_id'),
        array_column($rcMap, 'rc_id'),
        array_column($spMap, 'sp_id')
    );
    $subtypeIds = array_filter($subtypeIds, function($v){ return $v !== null && $v !== ''; });

    // customer_survey_id map: ca_serviceid => survey_id
    $surveyIdMap = [];
    if (!empty($subtypeIds)) {
        $ph = implode(',', array_fill(0, count($subtypeIds), '?'));
        $sqlSurveyIds = "SELECT ca_serviceid, survey_id FROM customer_survey_id WHERE ca_serviceid IN ($ph)";
        $stmt = $db->prepare($sqlSurveyIds);
        $stmt->execute($subtypeIds);
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $r) {
            $surveyIdMap[$r['ca_serviceid']] = $r['survey_id'];
        }
    }

    // customer_survey aggregated: survayid => ['auditors'=>string, 'marks'=>string]
    $surveyAgg = [];
    $surveyIds = array_values(array_filter($surveyIdMap));
    if (!empty($surveyIds)) {
        $ph = implode(',', array_fill(0, count($surveyIds), '?'));
        $sqlSurvey = "SELECT survayid, lead_auditor, marks FROM customer_survey WHERE survayid IN ($ph)";
        $stmt = $db->prepare($sqlSurvey);
        $stmt->execute($surveyIds);
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $r) {
            $sid = $r['survayid'];
            if (!isset($surveyAgg[$sid])) {
                $surveyAgg[$sid] = ['auditors' => [], 'marks' => []];
            }
            $surveyAgg[$sid]['auditors'][] = $r['lead_auditor'];
            $surveyAgg[$sid]['marks'][] = $r['marks'];
        }
        // implode to strings
        foreach ($surveyAgg as $sid => $vals) {
            $surveyAgg[$sid]['auditors'] = implode(', ', array_filter($vals['auditors']));
            $surveyAgg[$sid]['marks'] = implode(', ', array_filter($vals['marks']));
        }
    }

    // cdc_report_review map: ca_service_id => row
    $cdcMap = [];
    if (!empty($subtypeIds)) {
        $ph = implode(',', array_fill(0, count($subtypeIds), '?'));
        $sqlCdc = "SELECT * FROM cdc_report_review WHERE ca_service_id IN ($ph)";
        $stmt = $db->prepare($sqlCdc);
        $stmt->execute($subtypeIds);
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $r) {
            $cdcMap[$r['ca_service_id']] = $r;
        }
    }
    ?>

    <!-- Sidebar -->
    <!-- Sidebar -->

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        
        /* Modern Quality Analysis Page Styles */
        .quality-analysis-container {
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
        
        .stat-icon.ta {
            background: linear-gradient(135deg, #fbbf24, #f59e0b);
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
        
        .quality-section {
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
        
        .modern-table tbody td {
            padding: 20px;
            font-size: 15px;
            color: #2d3748;
            font-weight: 500;
            vertical-align: middle;
            border: none;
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
        
        .service-badge.ta {
            background: linear-gradient(135deg, #fbbf24, #f59e0b);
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
        
        .rating-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            background: linear-gradient(135deg, #48bb78, #38a169);
            color: white;
        }
        
        .rating-badge.average {
            background: linear-gradient(135deg, #f6ad55, #ed8936);
        }
        
        .rating-badge.poor {
            background: linear-gradient(135deg, #fc8181, #f56565);
        }
        
        .auditor-info {
            font-size: 14px;
            color: #4a5568;
            font-weight: 500;
        }
        
        .marks-display {
            font-family: 'Courier New', monospace;
            font-size: 13px;
            color: #2d3748;
            background: rgba(102, 126, 234, 0.1);
            padding: 4px 8px;
            border-radius: 6px;
        }
        
        .nc-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            background: linear-gradient(135deg, #fc8181, #f56565);
            color: white;
        }
        
        .ofi-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            background: linear-gradient(135deg, #f6ad55, #ed8936);
            color: white;
        }
        
        .oplus-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            background: linear-gradient(135deg, #48bb78, #38a169);
            color: white;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .quality-analysis-container {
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
    <div class="quality-analysis-container">
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-chart-line"></i>
                Quality Analysis
            </h1>
        </div>
        
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon total">
                    <i class="fas fa-clipboard-check"></i>
                </div>
                <div class="stat-value"><?php 
                    $caCount = 0;
                    $saiCount = 0;
                    $saiiCount = 0;
                    $rcCount = 0;
                    $taCount = 0;
                    
                    foreach ($listOfCustomer as $customer) {
                        if ($customer['service_type'] == 'CA') $caCount++;
                        elseif ($customer['service_type'] == 'SA-I') $saiCount++;
                        elseif ($customer['service_type'] == 'SA-II') $saiiCount++;
                        elseif ($customer['service_type'] == 'RC') $rcCount++;
                        elseif ($customer['service_type'] == 'TA') $taCount++;
                    }
                    
                    $totalCount = $caCount + $saiCount + $saiiCount + $rcCount + $taCount;
                    echo $totalCount;
                ?></div>
                <div class="stat-label">Total Audits</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon ca">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <div class="stat-value"><?php echo $caCount; ?></div>
                <div class="stat-label">CA Audits</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon sai">
                    <i class="fas fa-tasks"></i>
                </div>
                <div class="stat-value"><?php echo $saiCount; ?></div>
                <div class="stat-label">SA-I Audits</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon saii">
                    <i class="fas fa-clipboard-list"></i>
                </div>
                <div class="stat-value"><?php echo $saiiCount; ?></div>
                <div class="stat-label">SA-II Audits</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon rc">
                    <i class="fas fa-certificate"></i>
                </div>
                <div class="stat-value"><?php echo $rcCount; ?></div>
                <div class="stat-label">RC Audits</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon ta">
                    <i class="fas fa-exchange-alt"></i>
                </div>
                <div class="stat-value"><?php echo $taCount; ?></div>
                <div class="stat-label">TA Audits</div>
            </div>
        </div>

        <div class="quality-section">
            <div class="section-header">
                <i class="fas fa-chart-line"></i>
                <h3>Quality Analysis Reports</h3>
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
                    <input type="text" class="form-control filterFromDate" id="filterFromDate" name="filterFromDate" placeholder="Audit Date From" value="">
                    <input type="text" class="form-control filterToDate" id="filterToDate" name="filterToDate" placeholder="Audit Date To" value="">
                </div>
            </div>
            
            <div class="table-container">
                <table class="modern-table" id="tab_customer_list" width="100%">
                    <thead>
                        <tr>
                            <th><i class="fas fa-building"></i> Client</th>
                            <th><i class="fas fa-cogs"></i> Service Type</th>
                            <th><i class="fas fa-calendar"></i> Audit Date</th>
                            <th><i class="fas fa-star"></i> Rating (A) (50 Marks)</th>
                            <th><i class="fas fa-certificate"></i> aitf global Activities (B) (35 Marks)</th>
                            <th><i class="fas fa-user"></i> Auditor</th>
                            <th><i class="fas fa-trophy"></i> Individual Marks</th>
                            <th><i class="fas fa-chart-bar"></i> Assessment Process (A+B)</th>
                            <th><i class="fas fa-exclamation-triangle"></i> NC</th>
                            <th><i class="fas fa-lightbulb"></i> OFI</th>
                            <th><i class="fas fa-plus-circle"></i> O+</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($listOfCustomer as $customer) {
                            $svcId = $customer['service_id'];
                            $svcType = $customer['service_type'];

                            // pick subtype row based on service_type
                            if ($svcType == 'CA') {
                                $sub = isset($caMap[$svcId]) ? $caMap[$svcId] : null;
                            } elseif ($svcType == 'SA-I') {
                                $sub = isset($saiMap[$svcId]) ? $saiMap[$svcId] : null;
                            } elseif ($svcType == 'SA-II') {
                                $sub = isset($saiiMap[$svcId]) ? $saiiMap[$svcId] : null;
                            } elseif ($svcType == 'RC') {
                                $sub = isset($rcMap[$svcId]) ? $rcMap[$svcId] : null;
                            } elseif ($svcType == 'SP') {
                                $sub = isset($spMap[$svcId]) ? $spMap[$svcId] : null;
                            } else {
                                $sub = null;
                            }

                            if (!$sub) { continue; }

                            // subtype ids
                            $subId = null;
                            if ($svcType == 'CA') $subId = $sub['ca_id'];
                            else if ($svcType == 'SA-I') $subId = $sub['sai_id'];
                            else if ($svcType == 'SA-II') $subId = $sub['saii_id'];
                            else if ($svcType == 'RC') $subId = $sub['rc_id'];
                            else if ($svcType == 'SP') $subId = $sub['sp_id'];

                            if (!$subId) { continue; }

                            $surveyId = isset($surveyIdMap[$subId]) ? $surveyIdMap[$subId] : null;
                            $agg = isset($surveyAgg[$surveyId]) ? $surveyAgg[$surveyId] : ['auditors' => '', 'marks' => ''];
                            $cdc = isset($cdcMap[$subId]) ? $cdcMap[$subId] : null;
                            if (!$cdc) { continue; }

                            ?>
                            <tr class="quality-row customerAccount" data-id="<?php echo $customer['id'] ?>">
                                <td>
                                    <div class="client-name">
                                        <i class="fas fa-building"></i>
                                        <?php echo htmlspecialchars($customer['customer_name']) ?>
                                    </div>
                                </td>
                                <td>
                                    <?php 
                                    $serviceClass = strtolower(str_replace('-', '', $svcType));
                                    ?>
                                    <span class="service-badge <?php echo $serviceClass; ?>">
                                        <?php echo htmlspecialchars($svcType) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="date-display">
                                        <i class="fas fa-calendar-alt"></i>
                                        <?php echo simpleDateConversion($customer["audit_date"]) ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="rating-badge">
                                        <?php echo htmlspecialchars($cdc['auditing_quality']) ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="rating-badge">
                                        <?php echo htmlspecialchars($cdc['mgmt_satisfaction']) ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="auditor-info">
                                        <?php echo htmlspecialchars($agg['auditors']) ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="marks-display">
                                        <?php echo htmlspecialchars($agg['marks']) ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="rating-badge">
                                        <?php echo htmlspecialchars($cdc['aggregate']) ?>
                                    </div>
                                </td>
                                <td>
                                    <span class="nc-badge">
                                        <?php echo htmlspecialchars($cdc['ncval']) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="ofi-badge">
                                        <?php echo htmlspecialchars($cdc['ofival']) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="oplus-badge">
                                        <?php echo htmlspecialchars($cdc['oplusval']) ?>
                                    </span>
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
                        var servieTypeStr = data[1] || ""; // use data for the age column
//                    alert(servieTypeStr);
                        if (servieTypeStr.toUpperCase().trim() == serviceType.toUpperCase().trim()) {
                            //                alert("test");
                            isServiceType = true;
                        }
                    } else {
                        isServiceType = true;
                    }
                    var dateValue = data[2] || "";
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
        $('.quality-analysis-container').css('opacity', '0').animate({
            opacity: 1
        }, 600);

        // Enhanced row hover effects
        $('.quality-row').hover(
            function() {
                $(this).find('.rating-badge').css('transform', 'scale(1.05)');
                $(this).find('.service-badge').css('transform', 'scale(1.05)');
            },
            function() {
                $(this).find('.rating-badge').css('transform', 'scale(1)');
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
        var table = $('#tab_customer_list').DataTable({
            "scrollY": '70vh',
            "scrollCollapse": true,
            "paging": true,
            "pageLength": 50,
            "ordering": false,
            "lengthChange": false,
            "deferRender": true,
            "columnDefs": [
                {
                    orderable: false,
                    targets: "no-sort"
                },
                {
                    "width": "15%",
                    "targets": 0
                },
                {
                    "width": "10%",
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
                    "width": "12%",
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
                {
                    "width": "8%",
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
                {
                    "width": "5%",
                    "targets": 10
                }
            ]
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
        
        .rating-badge,
        .service-badge {
            transition: transform 0.3s ease;
        }
        
        .filter-btn {
            transition: all 0.3s ease;
        }
    `).appendTo('head');
    </script>


