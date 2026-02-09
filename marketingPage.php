<div id="wrapper" class="active">
 
    <?php
    $pageIdentifier = "Mktg";
    include 'header.php';
    include 'dbConnect.php';
    
//    $marketingInfo = "SELECT distinct ci.id, customer_name, unique_id, audit_status, address, contact, email_id, scope, aif_nace, comment, certification_stage_date, add_to, cas.ca_id, service_ca_status, cas.customer_id, saia.sai_id, saia.customer_id,saia.service_sai_status, saiis.saii_id, saiis.customer_id, saiis.service_saii_ststus, rcs.rc_id, rcs.rc_customer, rcs.service_rc_status, sps.sp_id, sps.sp_customer, sps.service_sp_status FROM customer_info ci left join service_type_ca cas on ci.id = cas.customer_id left join service_type_sai saia on ci.id = saia.customer_id left join service_type_saii saiis on ci.id = saiis.customer_id left join service_type_rc rcs on ci.id = rcs.rc_customer left join service_type_sp sps on ci.id = sps.sp_customer WHERE ((cas.service_ca_status = 'Marketing' and cas.ca_id = (select max(tmp.ca_id) from service_type_ca tmp where tmp.customer_id = ci.id)) or (saia.service_sai_status = 'Marketing' and saia.sai_id = (select max(tmp1.sai_id) from service_type_sai tmp1 where tmp1.customer_id = ci.id) ) or (saiis.service_saii_ststus = 'Marketing' and saiis.saii_id = (select max(tmp2.saii_id) from service_type_saii tmp2 where tmp2.customer_id = ci.id)) or (rcs.service_rc_status = 'Marketing' and rcs.rc_id = (select max(tmp3.rc_id) from service_type_rc tmp3 where tmp3.rc_customer = ci.id) ) or (sps.service_sp_status = 'Marketing' and sps.sp_id = (select max(tmp4.sp_id) from service_type_sp tmp4 where tmp4.sp_customer = ci.id)) )";
//    $marketingInfo = "SELECT ci.id, customer_name, unique_id, audit_status, address, contact, email_id, scope, aif_nace, svc.service_id, service_type, service_status, svcdt.action, due_date, sent_date, svcdt.comment FROM customer_info ci left join service svc on ci.id = svc.customer_id left join ca_service_dates svcdt on svc.service_id = svcdt.service_id WHERE svc.service_id = (select max(tmp.service_id) from service tmp where tmp.customer_id = ci.id) and svc.service_status = 'Marketing' and svcdt.action = '1st Remainder'";
    $marketingInfo = "SELECT ci.id, customer_name, unique_id, audit_status, address, contact, email_id, scope, aif_nace, svc.service_id, service_type, service_status FROM customer_info ci left join service svc on ci.id = svc.customer_id WHERE svc.service_id = (select max(tmp.service_id) from service tmp where tmp.customer_id = ci.id) and svc.service_status = 'Marketing'";
    $statement = $db->prepare($marketingInfo);
    $statement->execute();
    $allMarketingInfo = $statement->fetchAll();
 
    ?>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        
        .custom-float-label-control {
            margin-bottom: 0em;
        }
        
        /* Modern Marketing Page Styles */
        .marketing-container {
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
        
        .stat-icon.clients {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }
        
        .stat-icon.services {
            background: linear-gradient(135deg, #f093fb, #f5576c);
            color: white;
        }
        
        .stat-icon.pending {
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
        
        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            color: white;
        }
        
        .date-text {
            color: #718096;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .date-text i {
            color: #667eea;
            font-size: 14px;
        }
        
        .action-btn {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 25px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }
        
        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
            color: white;
            text-decoration: none;
        }
        
        .comment-text {
            color: #718096;
            font-size: 14px;
            font-style: italic;
            max-width: 200px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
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
            .marketing-container {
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
        }
    </style>

    <div class="marketing-container">
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-bullhorn"></i>
                Marketing Dashboard
            </h1>
        </div>
        
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon clients">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-value"><?php echo count($allMarketingInfo); ?></div>
                <div class="stat-label">Total Clients</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon services">
                    <i class="fas fa-cogs"></i>
                </div>
                <div class="stat-value"><?php echo count(array_unique(array_column($allMarketingInfo, 'service_type'))); ?></div>
                <div class="stat-label">Service Types</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon pending">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-value">Active</div>
                <div class="stat-label">Status</div>
            </div>
        </div>

        <div class="table-container">
            <?php if (empty($allMarketingInfo)) { ?>
                <div class="no-data-container">
                    <div class="no-data-icon">
                        <i class="fas fa-inbox"></i>
                    </div>
                    <div class="no-data-text">No marketing data available</div>
                    <div class="no-data-subtext">Start adding clients to see them here</div>
                </div>
            <?php } else { ?>
                <div class="table-responsive">
                    <table class="modern-table" id="tab_customer_list">
                        <thead>
                            <tr>
                                <th><i class="fas fa-user"></i> Client Name</th>
                                <th><i class="fas fa-cogs"></i> Service Type</th>
                                <th><i class="fas fa-info-circle"></i> Status</th>
                                <th><i class="fas fa-calendar"></i> Next Due Date</th>
                                <th><i class="fas fa-paper-plane"></i> Action</th>
                                <th><i class="fas fa-comment"></i> Comments</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($allMarketingInfo as $marketingDetail) { 
                                    $duedate = "SELECT * FROM `ca_service_dates` WHERE service_id = :id AND action = '1st Reminder'";
                                    $statement = $db->prepare($duedate);
                                    $statement->bindParam(':id', $marketingDetail['service_id']);
                                    $statement->execute();
                                    $dueDateInfo = $statement->fetch();
                                ?>                                      
                                <tr class="customer-row" data-customer-id="<?php echo $marketingDetail['id'] ?>">
                                    <td>
                                        <div class="client-name customerAccount" data-id="<?php echo $marketingDetail['id'] ?>" data-name="name">
                                            <i class="fas fa-building"></i>
                                            <?php echo htmlspecialchars($marketingDetail['customer_name']) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="service-badge">
                                            <?php echo htmlspecialchars($marketingDetail['service_type']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="status-badge">
                                            <?php echo htmlspecialchars($marketingDetail['service_status']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="date-text">
                                            <i class="fas fa-calendar-alt"></i>
                                            <?php echo simpleDateConversion($dueDateInfo['due_date']) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <a class="action-btn sendAuditPlaning" data-customer="<?php echo $marketingDetail['id'] ?>" data-id="<?php echo $marketingDetail['service_id'] ?>" title="Send to audit planning">
                                            <i class="fas fa-arrow-right"></i>
                                            Send to Audit
                                        </a>
                                    </td>
                                    <td>
                                        <div class="comment-text" title="<?php echo htmlspecialchars($marketingDetail['comment'] ?? '') ?>">
                                            <?php echo htmlspecialchars($marketingDetail['comment'] ?? 'No comments') ?>
                                        </div>
                                    </td>                                        
                                </tr>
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
                    "width": "20%",
                    "targets": 0
                },
                {
                    "width": "15%",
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
                    "width": "20%",
                    "targets": 4
                },
                {
                    "width": "15%",
                    "targets": 5
                }
            ],
            "dom": 'rt<"bottom">',
            "language": {
                "emptyTable": "No marketing data available",
                "zeroRecords": "No matching records found"
            }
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

        // Send to audit planning click handler
        $('.sendAuditPlaning').click(function (e) {
            e.preventDefault();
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
                $(this).find('.stat-icon').css('transform', 'scale(1.1)');
            },
            function() {
                $(this).find('.stat-icon').css('transform', 'scale(1)');
            }
        );

        // Add smooth scroll animation
        $('.marketing-container').css('opacity', '0').animate({
            opacity: 1
        }, 600);

        // Enhanced row click animation
        $('.customer-row').hover(
            function() {
                $(this).find('.action-btn').addClass('pulse');
            },
            function() {
                $(this).find('.action-btn').removeClass('pulse');
            }
        );
    });

    // Add pulse animation for action buttons
    $('<style>').prop('type', 'text/css').html(`
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        .pulse {
            animation: pulse 2s infinite;
        }
    `).appendTo('head');
</script>


