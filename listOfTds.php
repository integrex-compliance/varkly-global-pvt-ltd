<div id="wrapper" class="active">

    <?php
    
    $pageIdentifier = "TDS list";
    include_once './header.php';
    include_once './dbConnect.php';
    date_default_timezone_set('Asia/Kolkata');

    //$allTds = "SELECT ci.customer_name,ci.unique_id,ps.customer_id,ps.service_type,ps.amount_decided,ps.payment_received,ps.payment_date FROM customer_info ci left join payment_system ps ON ci.id=ps.customer_id WHERE  ps.service_type LIKE '%tds%'";
    $allTds = "SELECT ci.id, customer_name,ci.unique_id,ps.customer_id,ps.service_type as tds, ps.amount_decided,ps.payment_received,ps.payment_date,ps.comment,ps.payment_id, svc.service_id, svc.service_type FROM customer_info ci left join payment_system ps ON ci.id=ps.customer_id left join service svc on ps.customer_id = svc.customer_id WHERE  svc.service_id = (select max(tmp.service_id) from service tmp where tmp.customer_id = ci.id) and ps.service_type LIKE '%tds%'";
    $statement = $db->prepare($allTds);
    $statement->execute();
    $listOfTds = $statement->fetchAll();
    ?>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        
        /* Modern TDS List Page Styles */
        .tds-container {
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
        
        .stat-icon.deducted {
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
        
        .tds-amount {
            font-weight: 700;
            font-size: 16px;
            color: #e53e3e;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .tds-amount i {
            color: #e53e3e;
            font-size: 16px;
        }
        
        .payment-amount {
            font-weight: 600;
            font-size: 16px;
            color: #38a169;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .payment-amount i {
            color: #38a169;
            font-size: 16px;
        }
        
        .payment-date {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #4a5568;
            font-weight: 500;
        }
        
        .payment-date i {
            color: #667eea;
            font-size: 14px;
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
            .tds-container {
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
    <div class="tds-container">
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-file-invoice-dollar"></i>
                TDS Management
            </h1>
        </div>
        
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon total">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-value"><?php echo count($listOfTds); ?></div>
                <div class="stat-label">Total TDS Records</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon deducted">
                    <i class="fas fa-percentage"></i>
                </div>
                <div class="stat-value"><?php echo array_sum(array_column($listOfTds, 'amount_decided')); ?></div>
                <div class="stat-label">Total TDS Deducted</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon received">
                    <i class="fas fa-hand-holding-usd"></i>
                </div>
                <div class="stat-value"><?php echo array_sum(array_column($listOfTds, 'payment_received')); ?></div>
                <div class="stat-label">Total Received</div>
            </div>
        </div>

        <div class="table-container">
            <?php if (empty($listOfTds)) { ?>
                <div class="no-data-container">
                    <div class="no-data-icon">
                        <i class="fas fa-file-invoice-dollar"></i>
                    </div>
                    <div class="no-data-text">No TDS records available</div>
                    <div class="no-data-subtext">TDS deductions will appear here when recorded</div>
                </div>
            <?php } else { ?>
                <div class="table-responsive">
                    <table class="modern-table" id="table_finance_details">
                        <thead>
                            <tr>
                                <th><i class="fas fa-hashtag"></i> Unique ID</th>
                                <th><i class="fas fa-building"></i> Client Name</th>
                                <th><i class="fas fa-cogs"></i> Service Type</th>
                                <th><i class="fas fa-percentage"></i> TDS Deducted</th>
                                <th><i class="fas fa-hand-holding-usd"></i> Payment Received</th>
                                <th><i class="fas fa-calendar"></i> Date</th>
                                <th><i class="fas fa-comment"></i> Certificate Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($listOfTds as $tds) { ?>
                                <tr class="tds-row" data-customer-id="<?php echo $tds['customer_id'] ?>">
                                    <td>
                                        <span class="client-id customerAccount" data-id="<?php echo $tds['customer_id'] ?>">
                                            <?php echo htmlspecialchars($tds['unique_id']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="client-name customerAccount" data-id="<?php echo $tds['customer_id'] ?>">
                                            <i class="fas fa-building"></i>
                                            <?php echo htmlspecialchars($tds['customer_name']) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="service-badge">
                                            <?php echo htmlspecialchars($tds['tds']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="tds-amount">
                                            <i class="fas fa-rupee-sign"></i>
                                            <?php echo number_format($tds['amount_decided'], 2) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="payment-amount">
                                            <i class="fas fa-rupee-sign"></i>
                                            <?php echo number_format($tds['payment_received'], 2) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="payment-date">
                                            <i class="fas fa-calendar-alt"></i>
                                            <?php if (isset($tds['payment_date']) && !empty($tds['payment_date'])) {
                                                echo date("d.m.Y", strtotime($tds['payment_date']));
                                            } else {
                                                echo 'N/A';
                                            } ?>
                                        </div>
                                    </td>
                                    <td>
                                        <textarea class="comment-textarea saveChanges" 
                                                  data-row="<?php echo $tds['payment_id'] ?>" 
                                                  data-column="comment" 
                                                  name="payComments" 
                                                  placeholder="Add TDS certificate details..."><?php echo htmlspecialchars($tds['comment'] ?? '') ?></textarea>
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
    var table = $('#table_finance_details').DataTable({
//            "sScrollX": "100%",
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
            url: "deleteFinalInvoice.php",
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

    $(document).ready(function () {

        $('.customerAccount').click(function () {
            var customerID = $(this).attr('data-id');
            var url = 'customerAccount.php'
            var form = $('<form action="' + url + '" method="get">' +
                    '<input type="hidden" name="customerid" value="' + customerID + '" />' +
                    '</form>');
            $('body').append(form);
            form.submit();
        });

      

        $('.newCustomer').click(function () {
            //            alert('hi');
            $(".addNewCustomer").show();
            $('.newCustomer').hide();
        });

        $('.cancelAdding').click(function () {
            $('.newCustomer').show();
            $(".addNewCustomer").hide();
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

        table.columns.adjust().draw();

    });
</script>



