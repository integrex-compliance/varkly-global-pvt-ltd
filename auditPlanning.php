<div id="wrapper" class="active">
    <!-- Sidebar -->
    <!-- Sidebar -->

    <?php
    $pageIdentifier = "Audit Planning";
    include 'header.php';
    include 'dbConnect.php';

//    $auditPlanninginfo = "SELECT distinct ci.id, customer_name, unique_id, audit_status, address, contact, email_id, scope, aif_nace, comment, certification_stage_date, add_to, cas.ca_id, service_ca_status, cas.customer_id, saia.sai_id, saia.customer_id,saia.service_sai_status, saiis.saii_id, saiis.customer_id, saiis.service_saii_ststus, rcs.rc_id, rcs.rc_customer, rcs.service_rc_status, sps.sp_id, sps.sp_customer, sps.service_sp_status FROM customer_info ci left join service_type_ca cas on ci.id = cas.customer_id left join service_type_sai saia on ci.id = saia.customer_id left join service_type_saii saiis on ci.id = saiis.customer_id left join service_type_rc rcs on ci.id = rcs.rc_customer left join service_type_sp sps on ci.id = sps.sp_customer WHERE ((cas.service_ca_status = 'Audit planning' and cas.ca_id = (select max(tmp.ca_id) from service_type_ca tmp where tmp.customer_id = ci.id)) or (saia.service_sai_status = 'Audit planning' and saia.sai_id = (select max(tmp1.sai_id) from service_type_sai tmp1 where tmp1.customer_id = ci.id) ) or (saiis.service_saii_ststus = 'Audit planning' and saiis.saii_id = (select max(tmp2.saii_id) from service_type_saii tmp2 where tmp2.customer_id = ci.id)) or (rcs.service_rc_status = 'Audit planning' and rcs.rc_id = (select max(tmp3.rc_id) from service_type_rc tmp3 where tmp3.rc_customer = ci.id) ) or (sps.service_sp_status = 'Audit planning' and sps.sp_id = (select max(tmp4.sp_id) from service_type_sp tmp4 where tmp4.sp_customer = ci.id)) )";
//    $auditPlanninginfo = "SELECT ci.id, customer_name, unique_id, audit_status, address, contact, email_id, scope, aif_nace, svc.service_id, service_type, service_status, svcdt.action, due_date, sent_date, svcdt.comment FROM customer_info ci left join service svc on ci.id = svc.customer_id left join ca_service_dates svcdt on svc.service_id = svcdt.service_id WHERE svc.service_id = (select max(tmp.service_id) from service tmp where tmp.customer_id = ci.id) and svc.service_status = 'Audit planning' and svcdt.action = '1st Remainder' ";
//    $auditPlanninginfo = "SELECT ci.id, customer_name, unique_id, audit_status, address, contact, email_id, scope, aif_nace, svc.service_id, service_type, service_status FROM customer_info ci left join service svc on ci.id = svc.customer_id WHERE svc.service_id = (select max(tmp.service_id) from service tmp where tmp.customer_id = ci.id) and svc.service_status = 'Audit planning'";
    $auditPlanninginfo = "SELECT ci.id, customer_name, unique_id, audit_status, address, contact, email_id, scope, aif_nace, svc.service_id, svc.service_type, service_status, 'sa1' as stage1 FROM customer_info ci left join service svc on ci.id = svc.customer_id  WHERE svc.service_id = (select max(tmp.service_id) from service tmp where tmp.customer_id = ci.id) and svc.service_status = 'Audit planning' union SELECT ci.id, customer_name, unique_id, audit_status, address, contact, email_id, scope, aif_nace, svc.service_id, svc.service_type, service_status, 'sa2' as stage1 FROM customer_info ci left join service svc on ci.id = svc.customer_id WHERE svc.service_id = (select max(tmp.service_id) from service tmp where tmp.customer_id = ci.id) and svc.service_status = 'Audit planning'";
    $statement = $db->prepare($auditPlanninginfo);
    $statement->execute();
    $auditPlanningInfo = $statement->fetchAll();
    /*
     * To change this license header, choose License Headers in Project Properties.
     * To change this template file, choose Tools | Templates
     * and open the template in the editor.
     */
    ?>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        
        .custom-float-label-control {
            margin-bottom: 0em;
        }
        
        /* Modern Audit Planning Page Styles */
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
        
        .stat-icon.scheduled {
            background: linear-gradient(135deg, #f093fb, #f5576c);
            color: white;
        }
        
        .stat-icon.auditors {
            background: linear-gradient(135deg, #4facfe, #00f2fe);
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
        
        .table-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            overflow: hidden;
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
        
        .client-id {
            font-family: 'Courier New', monospace;
            font-weight: 600;
            color: #667eea;
            background: rgba(102, 126, 234, 0.1);
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 13px;
        }
        
        .client-name {
            font-weight: 600;
            color: #2d3748;
            display: flex;
            align-items: center;
            gap: 10px;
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
            background: linear-gradient(135deg, #f093fb, #f5576c);
            color: white;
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
        
        .auditor-info {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #4a5568;
        }
        
        .auditor-info i {
            color: #667eea;
            font-size: 14px;
        }
        
        .action-buttons {
            display: flex;
            gap: 8px;
            align-items: center;
        }
        
        .action-btn {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
        }
        
        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(102, 126, 234, 0.3);
            color: white;
            text-decoration: none;
        }
        
        .action-btn.edit {
            background: linear-gradient(135deg, #48bb78, #38a169);
        }
        
        .action-btn.edit:hover {
            box-shadow: 0 6px 15px rgba(72, 187, 120, 0.3);
        }
        
        .no-data-container {
            text-align: center;
            padding: 60px 20px;
            color: #718096;
        }
        
        .no-data-icon {
            font-size: 64px;
            color: #cbd5e0;
            margin-bottom: 20px;
        }
        
        .no-data-text {
            font-size: 18px;
            font-weight: 500;
            margin-bottom: 10px;
        }
        
        .no-data-subtext {
            font-size: 14px;
            color: #a0aec0;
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
            
            .table-container {
                padding: 15px;
                overflow-x: auto;
            }
            
            .modern-table {
                min-width: 600px;
            }
            
            .modern-table thead th,
            .modern-table tbody td {
                padding: 12px;
                font-size: 13px;
            }
            
            .action-buttons {
                flex-direction: column;
                gap: 4px;
            }
        }
    </style>

    <div class="audit-container">
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-clipboard-list"></i>
                Audit Planning
            </h1>
        </div>
        
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon total">
                    <i class="fas fa-tasks"></i>
                </div>
                <div class="stat-value"><?php echo count($auditPlanningInfo); ?></div>
                <div class="stat-label">Total Audits</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon scheduled">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="stat-value"><?php echo count(array_filter($auditPlanningInfo, function($item) { return !empty($item['audit_dates']); })); ?></div>
                <div class="stat-label">Scheduled</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon auditors">
                    <i class="fas fa-user-tie"></i>
                </div>
                <div class="stat-value">Active</div>
                <div class="stat-label">Auditors</div>
            </div>
        </div>

        <div class="table-container">
            <?php if (empty($auditPlanningInfo)) { ?>
                <div class="no-data-container">
                    <div class="no-data-icon">
                        <i class="fas fa-clipboard"></i>
                    </div>
                    <div class="no-data-text">No audit plans available</div>
                    <div class="no-data-subtext">Start planning audits to see them here</div>
                </div>
            <?php } else { ?>
                <div class="table-responsive">
                    <table class="modern-table" id="tab_customer_list">
                        <thead>
                            <tr>
                                <th><i class="fas fa-hashtag"></i> Client ID</th>
                                <th><i class="fas fa-building"></i> Client Name</th>
                                <th><i class="fas fa-cogs"></i> Service Type</th>
                                <th><i class="fas fa-calendar"></i> Audit Date</th>
                                <th><i class="fas fa-user-tie"></i> Auditor</th>
                                <th><i class="fas fa-tools"></i> Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($auditPlanningInfo as $auditPlanningDetail) { ?> 
                                <?php
                                $serviceid = "";
                                $saidetails = "";
                                $auditid = "";
                                if ($auditPlanningDetail["service_type"] == "CA") {
                                    $sql = "SELECT ca_id FROM `service_type_ca` where service = :service";
                                    $statement = $db->prepare($sql);
                                    $statement->bindParam(":service", $auditPlanningDetail["service_id"]);
                                    $statement->execute();
                                    $svc = $statement->fetch();
                                    $serviceid = $svc["ca_id"];
                                } else if ($auditPlanningDetail["service_type"] == "SA-I") {
                                    $sql = "SELECT sai_id FROM `service_type_sai` where service = :service";
                                    $statement = $db->prepare($sql);
                                    $statement->bindParam(":service", $auditPlanningDetail["service_id"]);
                                    $statement->execute();
                                    $svc = $statement->fetch();
                                    $serviceid = $svc["sai_id"];
                                } else if ($auditPlanningDetail["service_type"] == "SA-II") {
                                    $sql = "SELECT saii_id FROM `service_type_saii` where service = :service";
                                    $statement = $db->prepare($sql);
                                    $statement->bindParam(":service", $auditPlanningDetail["service_id"]);
                                    $statement->execute();
                                    $svc = $statement->fetch();
                                    $serviceid = $svc["saii_id"];
                                } else if ($auditPlanningDetail["service_type"] == "RC") {
                                    $sql = "SELECT rc_id FROM `service_type_rc` where service = :service";
                                    $statement = $db->prepare($sql);
                                    $statement->bindParam(":service", $auditPlanningDetail["service_id"]);
                                    $statement->execute();
                                    $svc = $statement->fetch();
                                    $serviceid = $svc["rc_id"];
                                } else if ($auditPlanningDetail["service_type"] == "SP") {
                                    $sql = "SELECT sp_id FROM `service_type_sp` where service = :service";
                                    $statement = $db->prepare($sql);
                                    $statement->bindParam(":service", $auditPlanningDetail["service_id"]);
                                    $statement->execute();
                                    $svc = $statement->fetch();
                                    $serviceid = $svc["sp_id"];
                                }

                                if ($auditPlanningDetail['stage1'] == "sa1") {
                                    $sai = "SELECT `audit_stage_id`, `audit_dates`, `auditor_list` FROM `stage_oneaudit_id` WHERE `ca_service_id` = :id ";
                                    $statement = $db->prepare($sai);
                                    $statement->bindParam(":id", $serviceid);
                                    $statement->execute();
                                    $saidetails = $statement->fetch();
                                    $auditid = $saidetails["audit_stage_id"];
                                } else if ($auditPlanningDetail['stage1'] == "sa2") {
                                    $saii = "SELECT `audit_stageii_id`,`audit_dates`, `auditor_list` FROM `stage_twoaudit_id` WHERE `service_id` = :id ";
                                    $statement = $db->prepare($saii);
                                    $statement->bindParam(":id", $serviceid);
                                    $statement->execute();
                                    $saidetails = $statement->fetch();
                                    $auditid = $saidetails["audit_stageii_id"];
                                }
                                ?>
                                <?php if ($saidetails['audit_dates']) { ?>
                                    <tr class="audit-row" data-customer-id="<?php echo $auditPlanningDetail['id'] ?>">
                                        <td>
                                            <span class="client-id customerAccount" data-id="<?php echo $auditPlanningDetail['id'] ?>" data-name="name">
                                                <?php echo htmlspecialchars($auditPlanningDetail['unique_id']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="client-name customerAccount" data-id="<?php echo $auditPlanningDetail['id'] ?>" data-name="name">
                                                <i class="fas fa-building"></i>
                                                <?php echo htmlspecialchars($auditPlanningDetail['customer_name']) ?>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="service-badge">
                                                <?php echo htmlspecialchars($auditPlanningDetail['service_type']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="audit-date">
                                                <i class="fas fa-calendar-alt"></i>
                                                <?php echo htmlspecialchars($saidetails['audit_dates']) ?>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="auditor-info">
                                                <i class="fas fa-user-tie"></i>
                                                <?php echo htmlspecialchars($saidetails['auditor_list']) ?>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <?php if ($auditPlanningDetail['stage1'] == "sa1") { ?>
                                                    <a class="action-btn downloadAuditNotification" data-customer="<?php echo $auditPlanningDetail['id'] ?>" data-caservice-id="<?php echo $serviceid ?>" data-audit="<?php echo $auditid ?>" title="Download Audit Notification">
                                                        <i class="fas fa-download"></i>
                                                        Download
                                                    </a>
                                                    <?php if ($auditPlanningDetail["service_type"] == "CA" || $auditPlanningDetail["service_type"] == "SA-I" || $auditPlanningDetail["service_type"] == "RC" || $auditPlanningDetail["service_type"] == "SP") { ?>
                                                        <a class="action-btn edit editAuditNotification" data-customer="<?php echo $auditPlanningDetail['id'] ?>" data-service="<?php echo $serviceid ?>" data-type="service-type-sai" data-notification="<?php echo $auditid ?>" title="Edit Audit Notification">
                                                            <i class="fas fa-edit"></i>
                                                            Edit
                                                        </a>
                                                    <?php } ?>
                                                    <?php if ($auditPlanningDetail["service_type"] == "SA-II") { ?>
                                                        <a class="action-btn edit editAuditNotification" data-customer="<?php echo $auditPlanningDetail['id'] ?>" data-service="<?php echo $serviceid ?>" data-notification="<?php echo $auditid ?>" title="Update Audit Notification">
                                                            <i class="fas fa-edit"></i>
                                                            Update
                                                        </a>
                                                    <?php } ?>
                                                <?php } else if ($auditPlanningDetail['stage1'] == "sa2") { ?>
                                                    <a class="action-btn downloadAuditNotificationii" data-customer="<?php echo $auditPlanningDetail['id'] ?>" data-caservice-id="<?php echo $serviceid ?>" data-audit="<?php echo $auditid ?>" title="Download Audit Notification">
                                                        <i class="fas fa-download"></i>
                                                        Download
                                                    </a>
                                                    <?php if ($auditPlanningDetail["service_type"] == "CA" || $auditPlanningDetail["service_type"] == "RC") { ?>
                                                        <a class="action-btn edit editAuditNotification" data-customer="<?php echo $auditPlanningDetail['id'] ?>" data-service="<?php echo $serviceid ?>" data-notification="<?php echo $auditid ?>" title="Edit Audit Notification">
                                                            <i class="fas fa-edit"></i>
                                                            Edit
                                                        </a>
                                                    <?php } ?>
                                                <?php } ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php } ?>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            <?php } ?>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function () {
        // Initialize DataTable with modern styling
        var table = $('#tab_customer_list').DataTable({
            "sScrollX": "100%",
            "scrollY": '70vh',
            "scrollCollapse": true,
            "paging": false,
            "ordering": false,
            "lengthChange": false,
            "columnDefs": [
                {
                    "width": "15%",
                    "targets": 0
                },
                {
                    "width": "20%",
                    "targets": 1
                },
                {
                    "width": "15%",
                    "targets": 2
                },
                {
                    "width": "15%",
                    "targets": 3
                },
                {
                    "width": "15%",
                    "targets": 4
                },
                {
                    "width": "20%",
                    "targets": 5
                }
            ],
            "dom": 'rt<"bottom">',
            "language": {
                "emptyTable": "No audit plans available",
                "zeroRecords": "No matching audit plans found"
            }
        });

        // Download audit notification (Stage II)
        $('.downloadAuditNotificationii').click(function () {
            var notificationid = $(this).attr('data-audit');
            var url = 'AuditNotificationStage2.php';
            var form = $('<form action="' + url + '" method="post" target="_blank" >' +
                    '<input type="hidden" name="notificationid" value="' + notificationid + '" />' +
                    '</form>');
            $('body').append(form);
            form.submit();
        });

        // Download audit notification (Stage I)
        $('.downloadAuditNotification').click(function () {
            var auditid = $(this).attr('data-audit');
            var service = $(this).attr('data-caservice-id');
            var customer = $(this).attr('data-customer');
            var url = 'AuditNotificationandAssignment.php';
            var form = $('<form action="' + url + '" method="post" target="_blank" >' +
                    '<input type="hidden" name="auditid" value="' + auditid + '" />' +
                    '<input type="hidden" name="serviceid" value="' + service + '" />' +
                    '<input type="hidden" name="customerid" value="' + customer + '" />' +
                    '</form>');
            $('body').append(form);
            form.submit();
        });

        // Customer account click handler
        $('.customerAccount').click(function () {
            var customerID = $(this).attr('data-id');
            localStorage['visited'] = customerID;
            var url = 'customerAccount.php'
            var form = $('<form action="' + url + '" method="get">' +
                    '<input type="hidden" name="customerid" value="' + customerID + '" />' +
                    '</form>');
            $('body').append(form);
            form.submit();
        });

        // Menu toggle functionality
        $("#menu-toggle").click(function (e) {
            e.preventDefault();
            $("#wrapper").toggleClass("active");
            $(".container").toggleClass("active");
            if (table) {
                table.draw();
            }
        });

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
                $(this).find('.action-btn').addClass('pulse');
                $(this).find('.service-badge').css('transform', 'scale(1.05)');
            },
            function() {
                $(this).find('.action-btn').removeClass('pulse');
                $(this).find('.service-badge').css('transform', 'scale(1)');
            }
        );

        // Add click feedback for action buttons
        $('.action-btn').click(function() {
            $(this).addClass('clicked');
            setTimeout(() => {
                $(this).removeClass('clicked');
            }, 200);
        });
    });

    // Add custom animations
    $('<style>').prop('type', 'text/css').html(`
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        .pulse {
            animation: pulse 2s infinite;
        }
        
        .clicked {
            transform: scale(0.95) !important;
            opacity: 0.8 !important;
        }
        
        .stat-icon {
            transition: transform 0.3s ease;
        }
        
        .service-badge {
            transition: transform 0.3s ease;
        }
        
        .action-btn {
            transition: all 0.3s ease;
        }
    `).appendTo('head');
</script>