<div id="wrapper" class="active">
    <!-- Sidebar -->
    <!-- Sidebar -->

    <?php
    $pageIdentifier = "Finance Page";
    include 'header.php';
    include 'dbConnect.php';

//    $paymentDetail = "SELECT distinct ci.id, customer_name, unique_id, audit_status, address, contact, email_id, scope, aif_nace, comment, certification_stage_date, add_to, cas.ca_id, service_ca_status, cas.customer_id, saia.sai_id, saia.customer_id,saia.service_sai_status, saiis.saii_id, saiis.customer_id, saiis.service_saii_ststus, rcs.rc_id, rcs.rc_customer, rcs.service_rc_status, sps.sp_id, sps.sp_customer, sps.service_sp_status FROM customer_info ci left join service_type_ca cas on ci.id = cas.customer_id left join service_type_sai saia on ci.id = saia.customer_id left join service_type_saii saiis on ci.id = saiis.customer_id left join service_type_rc rcs on ci.id = rcs.rc_customer left join service_type_sp sps on ci.id = sps.sp_customer WHERE ((cas.service_ca_status = 'Payment' and cas.ca_id = (select max(tmp.ca_id) from service_type_ca tmp where tmp.customer_id = ci.id)) or (saia.service_sai_status = 'Payment' and saia.sai_id = (select max(tmp1.sai_id) from service_type_sai tmp1 where tmp1.customer_id = ci.id) ) or (saiis.service_saii_ststus = 'Payment' and saiis.saii_id = (select max(tmp2.saii_id) from service_type_saii tmp2 where tmp2.customer_id = ci.id)) or (rcs.service_rc_status = 'Payment' and rcs.rc_id = (select max(tmp3.rc_id) from service_type_rc tmp3 where tmp3.rc_customer = ci.id) ) or (sps.service_sp_status = 'Payment' and sps.sp_id = (select max(tmp4.sp_id) from service_type_sp tmp4 where tmp4.sp_customer = ci.id)) )";
//    $paymentDetail = "SELECT ci.id, customer_name,contact, unique_id, audit_status, address, contact, email_id, scope, aif_nace, svc.service_id, service_type, service_status FROM customer_info ci left join service svc on ci.id = svc.customer_id WHERE svc.service_id = (select max(tmp.service_id) from service tmp where tmp.customer_id = ci.id) and svc.service_status = 'Payment'";
    $paymentDetail = "SELECT ci.id, customer_name, unique_id, certification_no, audit_status, contact_person, contact, ps.payment_id, ps.service_type, amount_decided, payment_received, payment_date, cheque_details, balance, ps.comment FROM customer_info ci join payment_system ps on ps.customer_id = ci.id where ps.balance > 0 and ps.service_type <> 'TDS' and ci.is_deleted = 'NO'";
    $statement = $db->prepare($paymentDetail);
    $statement->execute();
    $allPaymentInfo = $statement->fetchAll();

    ?>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        
        .custom-float-label-control {
            margin-bottom: 0em;
        }
        
        /* Modern Payment Page Styles - ISO Format */
        .payment-container {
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
        
        .stat-icon.pending {
            background: linear-gradient(135deg, #f093fb, #f5576c);
            color: white;
        }
        
        .stat-icon.received {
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
        
        .contact-info {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #4a5568;
        }
        
        .contact-info i {
            color: #667eea;
            font-size: 14px;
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
        
        .payment-amount {
            font-weight: 700;
            font-size: 16px;
            color: #e53e3e;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .payment-amount i {
            color: #e53e3e;
            font-size: 16px;
        }
        
        .comment-textarea {
            width: 100%;
            min-height: 60px;
            padding: 12px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            resize: vertical;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.8);
        }
        
        .comment-textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            background: white;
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
            .payment-container {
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

    <div class="payment-container">
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-credit-card"></i>
                Payment Management
            </h1>
        </div>
        
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon total">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-value"><?php echo count($allPaymentInfo); ?></div>
                <div class="stat-label">Total Clients</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon pending">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="stat-value"><?php echo array_sum(array_column($allPaymentInfo, 'balance')); ?></div>
                <div class="stat-label">Total Pending</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon received">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-value">Active</div>
                <div class="stat-label">Status</div>
            </div>
        </div>

        <div class="table-container">
            <?php if (empty($allPaymentInfo)) { ?>
                <div class="no-data-container">
                    <div class="no-data-icon">
                        <i class="fas fa-inbox"></i>
                    </div>
                    <div class="no-data-text">No payment data available</div>
                    <div class="no-data-subtext">All payments are up to date</div>
                </div>
            <?php } else { ?>
                <div class="table-responsive">
                    <table class="modern-table" id="tab_customer_list">
                        <thead>
                            <tr>
                                <th><i class="fas fa-user"></i> Client Name</th>
                                <th><i class="fas fa-user-tie"></i> Contact Person</th>
                                <th><i class="fas fa-phone"></i> Phone Number</th>
                                <th><i class="fas fa-cogs"></i> Service Type</th>
                                <th><i class="fas fa-rupee-sign"></i> Payment Pending</th>
                                <th><i class="fas fa-comment"></i> Comments</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($allPaymentInfo as $paymentInfo) { ?>                                      
                                <tr class="payment-row" data-customer-id="<?php echo $paymentInfo['id'] ?>">
                                    <td>
                                        <div class="client-name customerAccount" data-id="<?php echo $paymentInfo['id'] ?>" data-name="name">
                                            <i class="fas fa-building"></i>
                                            <?php echo htmlspecialchars($paymentInfo['customer_name']) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="contact-info">
                                            <i class="fas fa-user-tie"></i>
                                            <?php echo htmlspecialchars($paymentInfo['contact_person']) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="contact-info">
                                            <i class="fas fa-phone"></i>
                                            <?php echo htmlspecialchars($paymentInfo['contact']) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="service-badge">
                                            <?php echo htmlspecialchars($paymentInfo['service_type']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="payment-amount">
                                            <i class="fas fa-rupee-sign"></i>
                                            <?php echo number_format($paymentInfo['balance'], 2) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <textarea class="comment-textarea saveChanges" 
                                                  data-row="<?php echo $paymentInfo['payment_id'] ?>" 
                                                  data-column="comment" 
                                                  name="payComments" 
                                                  placeholder="Add comments..."><?php echo htmlspecialchars($paymentInfo['comment'] ?? '') ?></textarea>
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
                    "width": "18%",
                    "targets": 0
                },
                {
                    "width": "18%",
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
                    "width": "19%",
                    "targets": 5
                }
            ],
            "dom": 'rt<"bottom">',
            "language": {
                "emptyTable": "No payment data available",
                "zeroRecords": "No matching records found"
            }
        });

        // Save changes functionality
        $('.saveChanges').change(function (e) {
            saveData($(this));
        });
        
        function saveData($selector) {
            var checkedValue = $selector.val();
            $.ajax({
                url: "addComments.php",
                type: "GET",
                data: {
                    certificationComment: checkedValue,
                    cbId: $selector.attr('data-row')
                }, 
                error: function (xhr, status, error) {
                    console.error("Error saving data:", error);
                },
                success: function (data) {
                    // Show success feedback
                    $selector.addClass('save-success');
                    setTimeout(function() {
                        $selector.removeClass('save-success');
                    }, 2000);
                }
            });
        }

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
        $('.payment-container').css('opacity', '0').animate({
            opacity: 1
        }, 600);

        // Enhanced row hover effects
        $('.payment-row').hover(
            function() {
                $(this).find('.payment-amount').addClass('pulse');
            },
            function() {
                $(this).find('.payment-amount').removeClass('pulse');
            }
        );

        // Add focus effects for comment textarea
        $('.comment-textarea').focus(function() {
            $(this).parent('td').addClass('focused-row');
        }).blur(function() {
            $(this).parent('td').removeClass('focused-row');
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
        
        .save-success {
            border-color: #48bb78 !important;
            background-color: #f0fff4 !important;
            transition: all 0.3s ease;
        }
        
        .focused-row {
            background: rgba(102, 126, 234, 0.02) !important;
        }
        
        .stat-icon {
            transition: transform 0.3s ease;
        }
        
        .payment-amount {
            transition: all 0.3s ease;
        }
    `).appendTo('head');
</script>


