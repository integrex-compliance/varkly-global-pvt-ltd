<div id="wrapper" class="active">
    <!-- Sidebar -->
    <!-- Sidebar -->

    <?php
    $pageIdentifier = "sent letter";
    include 'header.php';
    include 'dbConnect.php';

//    $notice = "SELECT ci.id, customer_name, email_id, unique_id, svc.service_id, service_type, svcdt.due_date, svcdt.sent_date, action, action_id FROM customer_info ci left join service svc on ci.id = svc.customer_id left join ca_service_dates svcdt on svc.service_id = svcdt.service_id where action = '1st Reminder' and due_date <= now() and status = 'sent' and svcdt.is_deleted = 'N'";
    $notice = "SELECT ci.id, customer_name, email_id, unique_id, svc.service_id, service_type, svcdt.due_date, svcdt.sent_date, action, action_id FROM customer_info ci left join service svc on ci.id = svc.customer_id left join ca_service_dates svcdt on svc.service_id = svcdt.service_id where due_date <= now() and status = 'sent' and svcdt.is_deleted = 'N' order by sent_date desc";
    $statement = $db->prepare($notice);
    $statement->execute();
    $noticeDue = $statement->fetchAll();


    ?>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        
        /* Modern Sent Intimation Page Styles */
        .sent-intimation-container {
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
        
        .stat-icon.reminders {
            background: linear-gradient(135deg, #f093fb, #f5576c);
            color: white;
        }
        
        .stat-icon.suspension {
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            color: white;
        }
        
        .stat-icon.expired {
            background: linear-gradient(135deg, #fa709a, #fee140);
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
        
        .filter-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .filter-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .filter-header h4 {
            margin: 0;
            font-size: 18px;
            font-weight: 600;
            color: #2d3748;
        }
        
        .filter-header i {
            color: #667eea;
            font-size: 20px;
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
        
        .letter-type-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            background: linear-gradient(135deg, #f093fb, #f5576c);
            color: white;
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
        
        .email-display {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #4a5568;
            font-size: 14px;
        }
        
        .email-display i {
            color: #667eea;
            font-size: 14px;
        }
        
        .action-buttons {
            display: flex;
            gap: 8px;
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
        
        .action-btn.pdf {
            background: linear-gradient(135deg, #e53e3e, #c53030);
        }
        
        .action-btn.pdf:hover {
            box-shadow: 0 6px 15px rgba(229, 62, 62, 0.3);
        }
        
        .action-btn.delete {
            background: linear-gradient(135deg, #fc8181, #f56565);
        }
        
        .action-btn.delete:hover {
            box-shadow: 0 6px 15px rgba(245, 101, 101, 0.3);
        }
        
        /* Loading Animation */
        #loading-div-background{
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            background: rgba(255, 255, 255, 0.8);
            width: 100%;
            height: 100%;
            z-index: 9999;
            backdrop-filter: blur(5px);
        }

        #loading-div{
            width: 300px;
            height: 150px;
            background: rgba(255, 255, 255, 0.95);
            color: #667eea;
            border: 3px solid #667eea;
            text-align: center;
            color: #202020;
            position: absolute;
            left: 50%;
            top: 50%;
            margin-left: -150px;
            margin-top: -100px;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .sent-intimation-container {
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

    <div class="sent-intimation-container">
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-paper-plane"></i>
                Sent Intimations
            </h1>
        </div>
        
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon total">
                    <i class="fas fa-envelope"></i>
                </div>
                <div class="stat-value"><?php echo count($noticeDue); ?></div>
                <div class="stat-label">Total Sent</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon reminders">
                    <i class="fas fa-bell"></i>
                </div>
                <div class="stat-value"><?php 
                    $reminderCount = 0;
                    foreach ($noticeDue as $item) {
                        if (strpos($item['action'], 'Reminder') !== false) $reminderCount++;
                    }
                    echo $reminderCount;
                ?></div>
                <div class="stat-label">Reminders Sent</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon suspension">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="stat-value"><?php 
                    $suspensionCount = 0;
                    foreach ($noticeDue as $item) {
                        if (strpos($item['action'], 'Suspension') !== false) $suspensionCount++;
                    }
                    echo $suspensionCount;
                ?></div>
                <div class="stat-label">Suspension Letters</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon expired">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-value"><?php 
                    $expiredCount = 0;
                    foreach ($noticeDue as $item) {
                        if (strpos($item['action'], 'Expire') !== false || strpos($item['action'], 'Withdraw') !== false) $expiredCount++;
                    }
                    echo $expiredCount;
                ?></div>
                <div class="stat-label">Expired/Withdrawn</div>
            </div>
        </div>

        <div class="filter-container">
            <div class="filter-header">
                <i class="fas fa-filter"></i>
                <h4>Filter Sent Intimations</h4>
            </div>
            <div class="filter-row">
                <button class="filter-btn">
                    <i class="fas fa-filter"></i>
                    Filter
                </button>
                <select name="service-type" class="form-control service-type" id="service-type">
                    <option value="">Select Letter Type</option>
                    <option value="1st Reminder">1st Reminder</option>
                    <option value="2nd Reminder">2nd Reminder</option>
                    <option value="Suspension Reminder">Suspension Reminder</option>
                    <option value="Suspend Letter">Suspend Letter</option>
                    <option value="Suspension Letter">Suspension Letter</option>
                    <option value="Withdrawal Letter">Withdrawal Reminder</option>
                    <option value="Withdrawal Letter">Withdraw Letter</option>
                    <option value="Withdrawal Letter">Withdrawal Letter</option>
                    <option value="Expire Letter">Expire Letter</option>
                </select>
                <input type="text" class="form-control filterFromDate" id="filterFromDate" name="filterFromDate" placeholder="Sent Date From" value="">
                <input type="text" class="form-control filterToDate" id="filterToDate" name="filterToDate" placeholder="Sent Date To" value="">
            </div>
        </div>

        <div class="table-container">
            <table class="modern-table" id="tab_customer_list" width="100%">
                <thead>
                    <tr>
                        <th><i class="fas fa-building"></i> Client Name</th>
                        <th><i class="fas fa-cogs"></i> Service Type</th>
                        <th><i class="fas fa-envelope"></i> Letter Type</th>
                        <?php if (Utitlity::checkForUserMainAdmin() || Utitlity::checkForOfficeStaff()) { ?>
                            <th><i class="fas fa-calendar-alt"></i> Due Date</th>
                        <?php } ?>
                        <th><i class="fas fa-clock"></i> Sent Date</th>
                        <th><i class="fas fa-at"></i> Email</th>
                        <th><i class="fas fa-cog"></i> Actions</th>
                    </tr>
                </thead>
                <tbody> 
                    <?php
                    foreach ($noticeDue as $notiInfo) {
                        if ($notiInfo['action'] == "1st Reminder" && $notiInfo["service_type"] == "SA-II") {
                            $url = "firstReminder.php";
                        } else if ($notiInfo['action'] == "1st Reminder"){
                            $url = "firstDue.php";
                        } else if ($notiInfo['action'] == "2nd Reminder" && $notiInfo["service_type"] == "SA-II") {
                            $url = "secondReminder.php";
                        } else if ($notiInfo['action'] == "2nd Reminder") {
                            $url = "reminder.php";
                        } else if ($notiInfo['action'] == "Suspension Letter") {
                            $url = "suspension.php";
                        } else if ($notiInfo['action'] == "Withdrawal Letter") {
                            $url = "withdrawn.php";
                        } else if ($notiInfo['action'] == "Expire Letter") {
                            $url = "saiiWithdrawn.php";
                        }
                        
                        if($notiInfo['service_type'] == "CA" || $notiInfo['service_type'] == "RC"){
                            $nextSVC = "SA-I";
                        } else if($notiInfo['service_type'] == "SA-I"){
                            $nextSVC = "SA-II";
                        } else if($notiInfo['service_type'] == "SA-II"){
                            $nextSVC = "RC";
                        }
                        ?>
                        <tr class="sent-row">
                            <td>
                                <div class="client-name customerAccount" data-id="<?php echo $notiInfo['id'] ?>">
                                    <i class="fas fa-building"></i>
                                    <?php echo htmlspecialchars($notiInfo['customer_name']) ?>
                                </div>
                            </td>
                            <td>
                                <span class="service-badge">
                                    <?php echo htmlspecialchars($nextSVC) ?>
                                </span>
                            </td>
                            <td>
                                <span class="letter-type-badge">
                                    <?php echo htmlspecialchars($notiInfo['action']) ?>
                                </span>
                            </td>
                            <?php if (Utitlity::checkForUserMainAdmin() || Utitlity::checkForOfficeStaff()) { ?>
                                <td>
                                    <div class="date-display">
                                        <i class="fas fa-calendar-alt"></i>
                                        <?php echo simpleDateConversion($notiInfo['due_date']) ?>
                                    </div>
                                </td>
                            <?php } ?>
                            <td>
                                <div class="date-display">
                                    <i class="fas fa-clock"></i>
                                    <?php echo simpleDateConversion($notiInfo['sent_date']) ?>
                                </div>
                            </td>
                            <td>
                                <div class="email-display">
                                    <i class="fas fa-envelope"></i>
                                    <?php echo htmlspecialchars($notiInfo['email_id']) ?>
                                </div>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a class="action-btn pdf notificationGenerate" title="Generate PDF" 
                                       data-customer='<?php echo $notiInfo['id'] ?>' 
                                       data-service='<?php echo $notiInfo['service_id'] ?>' 
                                       data-action="<?php echo $notiInfo['action_id'] ?>" 
                                       data-servicetype="<?php echo $notiInfo["service_type"] ?>" 
                                       data-url="<?php echo $url; ?>">
                                        <i class="fas fa-file-pdf"></i> PDF
                                    </a>
                                    <?php if (Utitlity::checkForUserMainAdmin() || Utitlity::checkForOfficeStaff() || Utitlity::checkForStaff()) { ?>
                                        <a class="action-btn delete deleteLetter" title="Delete" 
                                           data-customer='<?php echo $notiInfo['id'] ?>' 
                                           data-service='<?php echo $notiInfo['service_id'] ?>' 
                                           data-action="<?php echo $notiInfo['action_id'] ?>">
                                            <i class="fas fa-trash"></i> Delete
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

<script type="text/javascript" >
    function ShowProgressAnimation() {
//        alert("called");
        $("#loading-div-background").show();
//        $("#loading-div-background-resend").show();
    }
    function HideProgressAnimation() {
//        alert("called");
        $("#loading-div-background").hide();
//        $("#loading-div-background-resend").show();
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
        $('.sent-intimation-container').css('opacity', '0').animate({
            opacity: 1
        }, 600);

        // Enhanced row hover effects
        $('.sent-row').hover(
            function() {
                $(this).find('.service-badge').css('transform', 'scale(1.05)');
                $(this).find('.letter-type-badge').css('transform', 'scale(1.05)');
            },
            function() {
                $(this).find('.service-badge').css('transform', 'scale(1)');
                $(this).find('.letter-type-badge').css('transform', 'scale(1)');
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

        $(".deleteLetter").click(function () {
            var rowid = $(this).attr("data-action");
            var sent = "sentpage";
            var url = 'addComments.php'
            var form = $('<form action="' + url + '" method="post">' +
                    '<input type="hidden" name="rowid" value="' + rowid + '" />' +
                    '<input type="hidden" name="page" value="' + sent + '" />' +
                    '</form>');
            $('body').append(form);
            form.submit();
        });

        $("#menu-toggle").click(function (e) {
            e.preventDefault();
            $("#wrapper").toggleClass("active");
            $(".container").toggleClass("active");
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

        $('.notificationGenerate').click(function () {
            var customer = $(this).attr('data-customer');
            var service = $(this).attr('data-service');
            var action = $(this).attr('data-action');
            var servicetype = $(this).attr("data-servicetype");
            var url = $(this).attr("data-url");
            var form = $('<form action="' + url + '" method="post" target="_blank">' +
                    '<input type="hidden" name="customer" value="' + customer + '" />' +
                    '<input type="hidden" name="service" value="' + service + '" />' +
                    '<input type="hidden" name="action" value="' + action + '" />' +
                    '<input type="hidden" name="servicetype" value="' + servicetype + '" />' +
                    '</form>');
            $('body').append(form);
            form.submit();
        });

        var table = $('#tab_customer_list').DataTable({
            "sScrollX": "100%",
            "scrollY": '70vh',
            "scrollCollapse": true,
            "paging": false,
            "ordering": false,
            "lengthChange": false,
            "columnDefs": []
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
        
        .service-badge,
        .letter-type-badge {
            transition: transform 0.3s ease;
        }
        
        .action-btn {
            transition: all 0.3s ease;
        }
    `).appendTo('head');
</script>


