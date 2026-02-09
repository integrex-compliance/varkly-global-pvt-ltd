<div id="wrapper" class="active">
    <!-- Sidebar -->
    <!-- Sidebar -->
    <?php
 
    $pageIdentifier = "Quot";
    include 'header.php';
    include 'dbConnect.php';

//    $quotationList = "SELECT qd.quotation_id, qd.customer_id, quotationno, quotation_date, free_covers, stage_i_audit, stage_ii_audit, total_cost, maintenance, ci.id, customer_name, ci.address, svc.service_id, service_type FROM quotation_detail qd left join customer_info ci on qd.customer_id = ci.id left join service svc on qd.customer_id = svc.customer_id where svc.service_id = (select max(tmp.service_id) from service tmp where tmp.customer_id = ci.id)";
//    $quotationList = "SELECT s.service_id, service_type, s.customer_id, ci.customer_name, qd.quotation_id, quotationno, quotation_date, total_cost, 'Quotation' as quotid FROM customer_info ci join service s on ci.id = s.customer_id join quotation_detail qd on ci.id = qd.customer_id where s.service_id = (select max(tmp.service_id) from service tmp where tmp.customer_id = ci.id) union SELECT s.service_id, service_type, s.customer_id, ci.customer_name, aa.audit_id as quotation_id, uni_svc_id as quotationno, application_date as quotation_date, '' as total_cost, 'Aggrement' as quotid  FROM customer_info ci join service s on ci.id = s.customer_id join audit_application aa on s.service_id = aa.uni_svc_id where s.service_id = (select max(tmp.service_id) from service tmp where tmp.customer_id = ci.id) order by customer_name";
    $quotationList = "SELECT s.service_id, service_type, s.customer_id, ci.customer_name, ci.audit_status, qd.quotation_id, quotationno, quotation_date, total_cost, 'Quotation' as quotid FROM customer_info ci join service s on ci.id = s.customer_id join quotation_detail qd on ci.id = qd.customer_id where s.service_id = (select max(tmp.service_id) from service tmp where tmp.customer_id = ci.id)";
    $statement = $db->prepare($quotationList);
    $statement->execute();
    $quotationInfo = $statement->fetchAll();

    $firmDetails = "SELECT * FROM consulting_firm";
    $statement = $db->prepare($firmDetails);
    $statement->execute();
    $firmInfo = $statement->fetch();
    ?>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        
        /* Modern Quotation Page Styles */
        .quotation-container {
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
        
        .stat-icon.amount {
            background: linear-gradient(135deg, #48bb78, #38a169);
            color: white;
        }
        
        .stat-icon.pending {
            background: linear-gradient(135deg, #f093fb, #f5576c);
            color: white;
        }
        
        .stat-icon.sent {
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
        
        .quotation-section {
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
        
        .quotation-number {
            font-family: 'Courier New', monospace;
            font-weight: 600;
            color: #2d3748;
            background: rgba(102, 126, 234, 0.1);
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 14px;
        }
        
        .quotation-amount {
            font-weight: 700;
            font-size: 16px;
            color: #38a169;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .quotation-amount i {
            color: #38a169;
            font-size: 16px;
        }
        
        .quotation-date {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #4a5568;
            font-weight: 500;
        }
        
        .quotation-date i {
            color: #667eea;
            font-size: 14px;
        }
        
        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .status-badge.pending {
            background: linear-gradient(135deg, #f093fb, #f5576c);
            color: white;
        }
        
        .status-badge.sent {
            background: linear-gradient(135deg, #48bb78, #38a169);
            color: white;
        }
        
        .status-badge.approved {
            background: linear-gradient(135deg, #4299e1, #3182ce);
            color: white;
        }
        
        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            justify-content: flex-end;
        }
        
        .action-btn {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 12px;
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
            background: linear-gradient(135deg, #4299e1, #3182ce);
        }
        
        .action-btn.edit:hover {
            box-shadow: 0 6px 15px rgba(66, 153, 225, 0.3);
        }
        
        .action-btn.pdf {
            background: linear-gradient(135deg, #e53e3e, #c53030);
        }
        
        .action-btn.pdf:hover {
            box-shadow: 0 6px 15px rgba(229, 62, 62, 0.3);
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .quotation-container {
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

    <div class="quotation-container">
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-file-invoice"></i>
                Quotation Management
            </h1>
        </div>
        
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon total">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="stat-value"><?php echo count($quotationInfo); ?></div>
                <div class="stat-label">Total Quotations</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon amount">
                    <i class="fas fa-rupee-sign"></i>
                </div>
                <div class="stat-value"><?php 
                    $totalAmount = 0;
                    foreach ($quotationInfo as $quotation) {
                        $totalAmount += is_numeric($quotation['total_cost']) ? $quotation['total_cost'] : 0;
                    }
                    echo number_format($totalAmount, 0);
                ?></div>
                <div class="stat-label">Total Amount</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon pending">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-value"><?php 
                    $pendingCount = 0;
                    foreach ($quotationInfo as $quotation) {
                        if ($quotation['audit_status'] == 'Pending') {
                            $pendingCount++;
                        }
                    }
                    echo $pendingCount;
                ?></div>
                <div class="stat-label">Pending</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon sent">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-value"><?php 
                    $sentCount = 0;
                    foreach ($quotationInfo as $quotation) {
                        if ($quotation['audit_status'] == 'Sent') {
                            $sentCount++;
                        }
                    }
                    echo $sentCount;
                ?></div>
                <div class="stat-label">Sent</div>
            </div>
        </div>

        <div class="quotation-section">
            <div class="section-header">
                <i class="fas fa-file-invoice"></i>
                <h3>Quotation List</h3>
            </div>
            
            <div class="table-container">
                <table class="modern-table" id="table_quotation">
                    <thead>
                        <tr>
                            <th><i class="fas fa-building"></i> Client Name</th>
                            <th><i class="fas fa-cogs"></i> Service Type</th>
                            <th><i class="fas fa-file-invoice"></i> Quotation No.</th>
                            <th><i class="fas fa-rupee-sign"></i> Amount</th>
                            <th><i class="fas fa-calendar"></i> Date</th>
                            <th><i class="fas fa-info-circle"></i> Status</th>
                            <th><i class="fas fa-cog"></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $count = 0;
                        foreach ($quotationInfo as $quotation) {
                            $count = $count + 1;
                            ?>
                            <tr class="quotation-row">
                                <td>
                                    <div class="client-name customerAccount" data-id="<?php echo $quotation['customer_id'] ?>">
                                        <i class="fas fa-building"></i>
                                        <?php echo htmlspecialchars($quotation['customer_name']) ?>
                                    </div>
                                </td>
                                <td>
                                    <span class="service-badge">
                                        <?php echo htmlspecialchars($quotation['service_type']) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="quotation-number">
                                        <?php echo htmlspecialchars($quotation['quotid']) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="quotation-amount">
                                        <i class="fas fa-rupee-sign"></i>
                                        <?php echo number_format(is_numeric($quotation['total_cost']) ? $quotation['total_cost'] : 0, 2) ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="quotation-date">
                                        <i class="fas fa-calendar-alt"></i>
                                        <?php echo simpleDateConversion($quotation['quotation_date']); ?>
                                    </div>
                                </td>
                                <td>
                                    <?php 
                                    $status = $quotation['audit_status'];
                                    $badgeClass = 'pending';
                                    if ($status == 'Sent') {
                                        $badgeClass = 'sent';
                                    } elseif ($status == 'Approved') {
                                        $badgeClass = 'approved';
                                    }
                                    ?>
                                    <span class="status-badge <?php echo $badgeClass; ?>">
                                        <?php echo htmlspecialchars($status) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <?php if (isset($quotation['quotid']) && $quotation['quotid'] == "Quotation") { ?>
                                            <a class="action-btn edit editQuotation" data-firm="<?php echo $quotation['firm_id'] ?>" data-customer="<?php echo $quotation['customer_id'] ?>" data-id="<?php echo $quotation['quotation_id'] ?>" title="Edit Quotation">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <a class="action-btn pdf viewQuotation" data-firm="<?php echo $quotation['firm_id'] ?>" data-customer="<?php echo $quotation['customer_id'] ?>" data-id="<?php echo $quotation['quotation_id'] ?>" title="Quotation PDF">
                                                <i class="fas fa-file-pdf"></i> PDF
                                            </a>
                                        <?php
                                        } else {
                                            $serviceid = "SELECT * FROM service_type_ca WHERE service = :id";
                                            $statement = $db->prepare($serviceid);
                                            $statement->bindParam(':id', $quotation['service_id']);
                                            $statement->execute();
                                            $svcid = $statement->fetch();
                                            ?>
                                            <a class="action-btn edit editAuditApp" data-audit="<?php echo $quotation['quotation_id'] ?>" data-firm="<?php echo $quotation['firm_id'] ?>" data-customer="<?php echo $quotation['customer_id'] ?>" data-id="<?php echo $quotation['quotation_id'] ?>" title="Edit Quotation">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <a class="action-btn pdf viewQuotation" data-service="<?php echo $svcid['ca_id'] ?>" data-customer="<?php echo $quotation['customer_id'] ?>" data-id="<?php echo $quotation['quotation_id'] ?>" title="Quotation PDF">
                                                <i class="fas fa-file-pdf"></i> PDF
                                            </a>
                                        <?php } ?>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
<script type="text/javascript">

    var table = $('#table_quotation').DataTable({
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
                "width": "10%",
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
                "width": "12%",
                "targets": 3
            },
            {
                "width": "10%",
                "targets": 4
            },
        ]
                //        "paging":         false
    });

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
        $('.quotation-container').css('opacity', '0').animate({
            opacity: 1
        }, 600);

        // Enhanced row hover effects
        $('.quotation-row').hover(
            function() {
                $(this).find('.quotation-amount').addClass('pulse');
                $(this).find('.quotation-number').css('transform', 'scale(1.05)');
            },
            function() {
                $(this).find('.quotation-amount').removeClass('pulse');
                $(this).find('.quotation-number').css('transform', 'scale(1)');
            }
        );

        // Add click feedback for action buttons
        $('.action-btn').click(function() {
            $(this).addClass('clicked');
            setTimeout(() => {
                $(this).removeClass('clicked');
            }, 200);
        });

        // Original functionality
        $('.certificationBtn').click(function () {
            var ServiceId = $(this).attr('data-service');
            var csId = $(this).attr('data-customer');
            var url = 'Csa.php';
            var form = $('<form action="' + url + '" method="post" target="_blank" >' +
                    '<input type="hidden" name="ServiceId" value="' + ServiceId + '" />' +
                    '<input type="hidden" name="csId" value="' + csId + '" />' +
                    '</form>');
            $('body').append(form);
            form.submit();
        });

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

        $("#menu-toggle").click(function (e) {
            e.preventDefault();
            $("#wrapper").toggleClass("active");
            $(".container").toggleClass("active");
        });

        $('.viewQuotation').click(function () {
            var customerID = $(this).attr('data-customer');
            var firmId = $(this).attr('data-firm');
            var quotation_id = $(this).attr('data-id');
            var url = 'quotationPdf.php'
            var form = $('<form action="' + url + '" method="post" target="_blank">' +
                    '<input type="hidden" name="quoteCustomerId" value="' + customerID + '" />' +
                    '<input type="hidden" name="consultingFirmId" value="' + firmId + '" />' +
                    '<input type="hidden" name="quotation_id" value="' + quotation_id + '" />' +
                    '</form>');
            $('body').append(form);
            form.submit();
        });

        $('.editQuotation').click(function () {
            $.ajax({
                url: "getInvoiceInfo.php",
                type: "GET",
                dataType: "json",
                data: {
                    quotation: $(this).attr('data-id'),
                },
                success: function (data)
                {
                    $('.conditionDescTd').empty();
                    $('.quotationId').val(data[0]['quotation_id']);
                    $('.quoteCustomerId').val(data[0]['customer_id']);
                    $('.consultingFirmId').val(data[0]['firm_id']);
                    $('.quoteconsultingFirmName').val(data[1]['firm_name']);
                    $('.quotationDt').val(data[0]['quotation_date']);
                    $('.feeCovers').val(data[0]['free_covers']);
                    $('.stage1Audit').val(data[0]['stage_i_audit']);
                    $('.stage2Audit').val(data[0]['stage_ii_audit']);
                    $('.maintenanceAmt').val(data[0]['maintenance']);
                    for (var key in data[2]) {
                        $('.conditionDescTd').append('<div class="row">\n\
                                                    <div class="col-sm-12 form-group float-label-control" style="padding-top:10px;">\n\
                                                    <label for="">Condition Details</label>\n\
                                                    <textarea name="conditionDescription" rows="2" class="form-control form-group conditionDescription" id="conditionDescription" placeholder="Condition Description">' + data[2][key]['condition_desc'] + '</textarea>\n\
                                                    </div>\n\
                                                    </div>');
                    }
                    $('input[type="text"]').trigger('change');
                    $('input[type="number"]').trigger('change');
                    $('#quotation').modal('show');
                },
                error: function (data, status, err)
                {
                    alert(status);
                }
            });
        });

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
        
        .quotation-number {
            transition: transform 0.3s ease;
        }
        
        .action-btn {
            transition: all 0.3s ease;
        }
    `).appendTo('head');
</script>


