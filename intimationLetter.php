32...<div id="wrapper" class="active">
    <!-- Sidebar -->
    <!-- Sidebar -->

    <?php
    $pageIdentifier = "Due letter";
    include 'header.php';
    include 'dbConnect.php';

    $notice = "SELECT ci.id, customer_name, unique_id, svc.service_id, service_type, svcdt.due_date, svcdt.sent_date, action, action_id FROM customer_info ci left join service svc on ci.id = svc.customer_id left join ca_service_dates svcdt on svc.service_id = svcdt.service_id where svc.service_id = (select max(tmp.service_id) from service tmp where tmp.customer_id = ci.id) and (action = 'Suspension Reminder') and due_date <= now() and status != 'sent' and svcdt.is_deleted = 'N'";
    $statement = $db->prepare($notice);
    $statement->execute();
    $noticeDue = $statement->fetchAll();

    $reminder = "SELECT ci.id, customer_name, unique_id, svc.service_id, service_type, svcdt.due_date, svcdt.sent_date, action, action_id FROM customer_info ci left join service svc on ci.id = svc.customer_id left join ca_service_dates svcdt on svc.service_id = svcdt.service_id where svc.service_id = (select max(tmp.service_id) from service tmp where tmp.customer_id = ci.id) and (action = 'Suspend Letter') and due_date <= now() and status != 'sent' and svcdt.is_deleted = 'N'";
    $statement = $db->prepare($reminder);
    $statement->execute();
    $reminderDue = $statement->fetchAll();

	$suspension = "SELECT ci.id, customer_name, unique_id, svc.service_id, service_type, svcdt.due_date, svcdt.sent_date, action, action_id FROM customer_info ci left join service svc on ci.id = svc.customer_id left join ca_service_dates svcdt on svc.service_id = svcdt.service_id where svc.service_id = (select max(tmp.service_id) from service tmp where tmp.customer_id = ci.id) and (action = 'Withdrawal Reminder' or action = 'Withdrawal Reminder') and due_date <= now() and status != 'sent' and svcdt.is_deleted = 'N'";
    $statement = $db->prepare($suspension);
    $statement->execute();
    $suspensionDue = $statement->fetchAll();
    
    $withdrawn = "SELECT ci.id, customer_name, unique_id, svc.service_id, service_type, svcdt.due_date, svcdt.sent_date, action, action_id FROM customer_info ci left join service svc on ci.id = svc.customer_id left join ca_service_dates svcdt on svc.service_id = svcdt.service_id where svc.service_id = (select max(tmp.service_id) from service tmp where tmp.customer_id = ci.id) and (action = 'Withdrawal Letter' or action = 'Withdraw Letter') and due_date <= now() and status != 'sent' and svcdt.is_deleted = 'N'";
    $statement = $db->prepare($withdrawn);
    $statement->execute();
    $withdrawnDue = $statement->fetchAll();

	$expireReminder1 = "SELECT ci.id, customer_name, unique_id, svc.service_id, service_type, svcdt.due_date, svcdt.sent_date, action, action_id FROM customer_info ci left join service svc on ci.id = svc.customer_id left join ca_service_dates svcdt on svc.service_id = svcdt.service_id where svc.service_id = (select max(tmp.service_id) from service tmp where tmp.customer_id = ci.id) and (action = '1st Reminder') and due_date <= now() and status != 'sent' and svcdt.is_deleted = 'N'";
    $statement = $db->prepare($expireReminder1);
    $statement->execute();
    $expireReminderDue1 = $statement->fetchAll();
	
	$expireReminder2 = "SELECT ci.id, customer_name, unique_id, svc.service_id, service_type, svcdt.due_date, svcdt.sent_date, action, action_id FROM customer_info ci left join service svc on ci.id = svc.customer_id left join ca_service_dates svcdt on svc.service_id = svcdt.service_id where svc.service_id = (select max(tmp.service_id) from service tmp where tmp.customer_id = ci.id) and (action = '2nd Reminder') and due_date <= now() and status != 'sent' and svcdt.is_deleted = 'N'";
    $statement = $db->prepare($expireReminder2);
    $statement->execute();
    $expireReminderDue2 = $statement->fetchAll();
	
    $expired = "SELECT ci.id, customer_name, unique_id, svc.service_id, service_type, svcdt.due_date, svcdt.sent_date, action, action_id FROM customer_info ci left join service svc on ci.id = svc.customer_id left join ca_service_dates svcdt on svc.service_id = svcdt.service_id where svc.service_id = (select max(tmp.service_id) from service tmp where tmp.customer_id = ci.id) and action = 'Expire Letter' and due_date <= now() and status != 'sent' and svcdt.is_deleted = 'N'";
    $statement = $db->prepare($expired);
    $statement->execute();
    $expireDue = $statement->fetchAll();
    ?>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        
        /* Modern Intimation Letter Page Styles */
        .intimation-container {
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
        
        .stat-icon.suspension {
            background: linear-gradient(135deg, #f093fb, #f5576c);
            color: white;
        }
        
        .stat-icon.withdrawal {
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            color: white;
        }
        
        .stat-icon.expired {
            background: linear-gradient(135deg, #fa709a, #fee140);
            color: white;
        }
        
        .stat-icon.total {
            background: linear-gradient(135deg, #667eea, #764ba2);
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
        
        .intimation-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .intimation-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .intimation-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }
        
        .card-header {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 15px 20px;
            border-radius: 15px 15px 0 0;
            margin: -25px -25px 20px -25px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .card-header h4 {
            margin: 0;
            font-size: 18px;
            font-weight: 600;
        }
        
        .card-header i {
            font-size: 20px;
        }
        
        .letter-item {
            background: rgba(102, 126, 234, 0.05);
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 15px;
            border: 1px solid rgba(102, 126, 234, 0.1);
            transition: all 0.3s ease;
        }
        
        .letter-item:hover {
            background: rgba(102, 126, 234, 0.08);
            transform: translateX(5px);
        }
        
        .letter-item:last-child {
            margin-bottom: 0;
        }
        
        .client-name {
            font-weight: 600;
            color: #2d3748;
            font-size: 16px;
            margin-bottom: 8px;
            cursor: pointer;
            transition: color 0.3s ease;
        }
        
        .client-name:hover {
            color: #667eea;
        }
        
        .letter-date {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #718096;
            font-size: 14px;
            margin-bottom: 12px;
        }
        
        .letter-date i {
            color: #667eea;
            font-size: 14px;
        }
        
        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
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
        
        .action-btn.send {
            background: linear-gradient(135deg, #48bb78, #38a169);
        }
        
        .action-btn.send:hover {
            box-shadow: 0 6px 15px rgba(72, 187, 120, 0.3);
        }
        
        .action-btn.delete {
            background: linear-gradient(135deg, #fc8181, #f56565);
        }
        
        .action-btn.delete:hover {
            box-shadow: 0 6px 15px rgba(245, 101, 101, 0.3);
        }
        
        .section-title {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .section-title h4 {
            margin: 0;
            font-size: 20px;
            font-weight: 600;
            color: #2d3748;
        }
        
        .no-data {
            text-align: center;
            padding: 40px 20px;
            color: #718096;
        }
        
        .no-data i {
            font-size: 48px;
            color: #cbd5e0;
            margin-bottom: 15px;
        }
        
        .no-data p {
            margin: 0;
            font-size: 16px;
            font-weight: 500;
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
        
        /* Modal Styling */
        .modal-content {
            border-radius: 15px;
            border: none;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }
        
        .modal-header {
            border-radius: 15px 15px 0 0;
            border: none;
        }
        
        .modal-footer {
            border-radius: 0 0 15px 15px;
            border: none;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .intimation-container {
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
            
            .intimation-grid {
                grid-template-columns: 1fr;
            }
            
            .action-buttons {
                flex-direction: column;
            }
        }
    </style>

    <div class="intimation-container">
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-envelope-open-text"></i>
                Intimation Letters
            </h1>
        </div>
        
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon suspension">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="stat-value"><?php echo count($noticeDue) + count($reminderDue); ?></div>
                <div class="stat-label">Suspension Letters</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon withdrawal">
                    <i class="fas fa-hand-paper"></i>
                </div>
                <div class="stat-value"><?php echo count($suspensionDue) + count($withdrawnDue); ?></div>
                <div class="stat-label">Withdrawal Letters</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon expired">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-value"><?php echo count($expireReminderDue1) + count($expireReminderDue2) + count($expireDue); ?></div>
                <div class="stat-label">Expiry Letters</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon total">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="stat-value"><?php echo count($noticeDue) + count($reminderDue) + count($suspensionDue) + count($withdrawnDue) + count($expireReminderDue1) + count($expireReminderDue2) + count($expireDue); ?></div>
                <div class="stat-label">Total Letters</div>
            </div>
        </div>

        <div class="section-title">
            <h4>Intimation Due</h4>
        </div>
        <div class="intimation-grid">
            <div class="intimation-card">
                <div class="card-header">
                    <i class="fas fa-exclamation-triangle"></i>
                    <h4>Suspension Reminder</h4>
                </div>
                <?php if (empty($noticeDue)) { ?>
                    <div class="no-data">
                        <i class="fas fa-check-circle"></i>
                        <p>No suspension reminders pending</p>
                    </div>
                <?php } else { ?>
                    <?php foreach ($noticeDue as $notiInfo) { ?>
                        <div class="letter-item">
                            <div class="client-name customerName" data-id="<?php echo $notiInfo['id'] ?>">
                                <?php echo htmlspecialchars($notiInfo['customer_name']) ?>
                            </div>
                            <div class="letter-date">
                                <i class="fas fa-calendar-alt"></i>
                                <?php echo simpleDateConversion($notiInfo['due_date']) ?>
                            </div>
                            <div class="action-buttons">
                                <a class="action-btn pdf PreviewPDF" title="Generate PDF" 
                                   data-letterType='<?php echo $notiInfo['action'] ?>' 
                                   data-customer='<?php echo $notiInfo['id'] ?>' 
                                   data-service='<?php echo $notiInfo['service_id'] ?>' 
                                   data-action="<?php echo $notiInfo['action_id'] ?>" 
                                   data-servicetype="<?php echo $notiInfo["service_type"] ?>">
                                    <i class="fas fa-file-pdf"></i> PDF
                                </a>
                                <a class="action-btn send SendMailToCust" title="Send Email" 
                                   data-letterType='<?php echo $notiInfo['action'] ?>' 
                                   data-customer='<?php echo $notiInfo['id'] ?>' 
                                   data-service='<?php echo $notiInfo['service_id'] ?>' 
                                   data-action="<?php echo $notiInfo['action_id'] ?>" 
                                   data-servicetype="<?php echo $notiInfo["service_type"] ?>">
                                    <i class="fas fa-envelope"></i> Send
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
                        </div>
                    <?php } ?>
                <?php } ?>
            </div>
            
            <div class="intimation-card">
                <div class="card-header">
                    <i class="fas fa-ban"></i>
                    <h4>Suspend Letter</h4>
                </div>
                <?php if (empty($reminderDue)) { ?>
                    <div class="no-data">
                        <i class="fas fa-check-circle"></i>
                        <p>No suspension letters pending</p>
                    </div>
                <?php } else { ?>
                    <?php foreach ($reminderDue as $reminderInfo) { ?>
                        <div class="letter-item">
                            <div class="client-name customerName" data-id="<?php echo $reminderInfo['id'] ?>">
                                <?php echo htmlspecialchars($reminderInfo['customer_name']) ?>
                            </div>
                            <div class="letter-date">
                                <i class="fas fa-calendar-alt"></i>
                                <?php echo simpleDateConversion($reminderInfo['due_date']) ?>
                            </div>
                            <div class="action-buttons">
                                <a class="action-btn pdf PreviewPDF" title="Generate PDF" 
                                   data-letterType='<?php echo $reminderInfo['action'] ?>' 
                                   data-customer='<?php echo $reminderInfo['id'] ?>' 
                                   data-service='<?php echo $reminderInfo['service_id'] ?>' 
                                   data-action="<?php echo $reminderInfo['action_id'] ?>" 
                                   data-servicetype="<?php echo $reminderInfo["service_type"] ?>">
                                    <i class="fas fa-file-pdf"></i> PDF
                                </a>
                                <a class="action-btn send SendMailToCust" title="Send Email" 
                                   data-letterType='<?php echo $reminderInfo['action'] ?>' 
                                   data-customer='<?php echo $reminderInfo['id'] ?>' 
                                   data-service='<?php echo $reminderInfo['service_id'] ?>' 
                                   data-action="<?php echo $reminderInfo['action_id'] ?>" 
                                   data-servicetype="<?php echo $reminderInfo["service_type"] ?>">
                                    <i class="fas fa-envelope"></i> Send
                                </a>
                                <?php if (Utitlity::checkForUserMainAdmin() || Utitlity::checkForOfficeStaff() || Utitlity::checkForStaff()) { ?>
                                    <a class="action-btn delete deleteLetter" title="Delete" 
                                       data-customer='<?php echo $reminderInfo['id'] ?>' 
                                       data-service='<?php echo $reminderInfo['service_id'] ?>' 
                                       data-action="<?php echo $reminderInfo['action_id'] ?>">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                <?php } ?>
                            </div>
                        </div>
                    <?php } ?>
                <?php } ?>
            </div>
        </div>

                <div class="row">
                    <div class="col-md-6 ">
                        <div class="panel panel-primary" style="min-height: 140px" >
                            <div class="panel-heading text-center" style="background: #053c6d">
                                <h4 style="color: white">Withdrawal Reminder</h4>
                            </div>
                            <?php foreach ($suspensionDue as $suspensionInfo) { ?>
                                <div class="panel-rightbody homePagePanel" id="actionItemDisplayPanel">
                                    <div class="row event-row" id="dummyActionItemRow">
                                        <div class="col-xs-12 col-sm-12">
                                            <ul class="event-list">
                                                <li>
                                                    <div class="info showActionItem">
                                                        <a class="PreviewPDF btn btn-default btn-xs btn-info" title="Generate"     data-letterType='<?php echo $suspensionInfo['action'] ?>' data-action ="<?php echo $suspensionInfo['action_id'] ?>" data-customer='<?php echo $suspensionInfo['id'] ?>' data-service='<?php echo $suspensionInfo['service_id'] ?>' data-servicetype="<?php echo $suspensionInfo["service_type"] ?>" data-servicetype="<?php echo $suspensionInfo["service_type"] ?>" style="float: right">PDF <i class="fa fa-file-pdf-o"></i></a>                                                        
                                                        <a class="SendMailToCust btn btn-default btn-xs btn-info" title="Generate" data-letterType='<?php echo $suspensionInfo['action'] ?>' data-customer='<?php echo $suspensionInfo['id'] ?>' data-service='<?php echo $suspensionInfo['service_id'] ?>' data-action ="<?php echo $suspensionInfo['action_id'] ?>" data-servicetype="<?php echo $suspensionInfo["service_type"] ?>" style="float: right; margin-right: 10px">Generate <i class="fa fa-envelope-o"></i></a>
                                                        <?php if (Utitlity::checkForUserMainAdmin() || Utitlity::checkForOfficeStaff() || Utitlity::checkForStaff()) { ?>
                                                            <a class="deleteLetter btn btn-default btn-xs btn-info" title="Generate" data-customer='<?php echo $suspensionInfo['id'] ?>' data-service='<?php echo $suspensionInfo['service_id'] ?>' data-action ="<?php echo $suspensionInfo['action_id'] ?>" style="float: right; margin-right: 10px">Delete <i class="fa fa-trash"></i></a>
                                                        <?php } ?>
                                                        <p class="desc text-primary customerName" data-id="<?php echo $suspensionInfo['id'] ?>" title="Action item description" > <?php echo $suspensionInfo['customer_name'] ?></p>
                                                        <p class="other-info">
                                                            <small title="Notice due date" class="text-muted"><i style="padding: 3px" class="fa fa-calendar"></i><?php echo simpleDateConversion($suspensionInfo['due_date']) ?></small>
                                                        </p>
                                                    </div>                                                
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>                        
                    </div>
                    <div class="col-md-6 ">
                        <div class="panel panel-primary" style="min-height: 140px" >
                            <div class="panel-heading text-center" style="background: #053c6d">
                                <h4 style="color: white">Withdrawn Letter</h4>
                            </div>
                            <?php foreach ($withdrawnDue as $withdrawnInfo) { ?>
                                <div class="panel-rightbody homePagePanel" id="actionItemDisplayPanel">
                                    <div class="row event-row" id="dummyActionItemRow">
                                        <div class="col-xs-12 col-sm-12">
                                            <ul class="event-list">
                                                <li>
                                                    <div class="info showActionItem">
                                                        <a class="PreviewPDF btn btn-default btn-xs btn-info" title="Generate" data-letterType='<?php echo $withdrawnInfo['action'] ?>' data-action ="<?php echo $withdrawnInfo['action_id'] ?>" data-customer='<?php echo $withdrawnInfo['id'] ?>' data-service='<?php echo $withdrawnInfo['service_id'] ?>' data-servicetype="<?php echo $withdrawnInfo["service_type"] ?>" style="float: right">PDF <i class="fa fa-file-pdf-o"></i></a>                                                        
                                                        <a class="SendMailToCust btn btn-default btn-xs btn-info" title="Generate" data-letterType='<?php echo $withdrawnInfo['action'] ?>' data-customer='<?php echo $withdrawnInfo['id'] ?>' data-service='<?php echo $withdrawnInfo['service_id'] ?>' data-action ="<?php echo $withdrawnInfo['action_id'] ?>" data-servicetype="<?php echo $withdrawnInfo["service_type"] ?>" style="float: right; margin-right: 10px">Generate <i class="fa fa-envelope-o"></i></a>
                                                        <?php if (Utitlity::checkForUserMainAdmin() || Utitlity::checkForOfficeStaff() || Utitlity::checkForStaff()) { ?>
                                                            <a class="deleteLetter btn btn-default btn-xs btn-info" title="Delete" data-customer='<?php echo $withdrawnInfo['id'] ?>' data-service='<?php echo $withdrawnInfo['service_id'] ?>' data-action ="<?php echo $withdrawnInfo['action_id'] ?>" style="float: right; margin-right: 10px">Delete <i class="fa fa-trash"></i></a>
                                                        <?php } ?>
                                                        <p class="desc text-primary customerName" data-id="<?php echo $withdrawnInfo['id'] ?>" title="Action item description" > <?php echo $withdrawnInfo['customer_name'] ?></p>
                                                        <p class="other-info">
                                                            <small title="Notice due date" class="text-muted"><i style="padding: 3px" class="fa fa-calendar"></i><?php echo simpleDateConversion($withdrawnInfo['due_date']) ?></small>
                                                        </p>
                                                    </div>                                                
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>                        
                    </div>
                </div>
			<div class="row">
				<div class="col-md-12">
					<div class="panel panel-primary" >
						<h4 style="color: #053c6d; text-align: center">For RC</h4>
					</div>
				</div>
			</div>
            <div class="row">
				<div class="col-md-6 ">
					<div class="panel panel-primary" style="min-height: 140px" >
						<div class="panel-heading text-center" style="background: #053c6d">
							<h4 style="color: white">1st Reminder</h4>
						</div>
						<?php foreach ($expireReminderDue1 as $expireReminderInfo1) { ?>
							<div class="panel-rightbody homePagePanel" id="actionItemDisplayPanel">
								<div class="row event-row" id="dummyActionItemRow">
									<div class="col-xs-12 col-sm-12">
										<ul class="event-list">
											<li>
												<div class="info showActionItem">
													<a class="PreviewPDF btn btn-default btn-xs btn-info" title="Generate" data-letterType='<?php echo $expireReminderInfo1['action'] ?>' data-action ="<?php echo $expireReminderInfo1['action_id'] ?>" data-customer='<?php echo $expireReminderInfo1['id'] ?>' data-service='<?php echo $expireReminderInfo1['service_id'] ?>' data-servicetype="<?php echo $expireReminderInfo1["service_type"] ?>" data-servicetype="<?php echo $expireReminderInfo1["service_type"] ?>" style="float: right">PDF <i class="fa fa-file-pdf-o"></i></a>                                                        
													<a class="SendMailToCust btn btn-default btn-xs btn-info" title="Generate" data-letterType='<?php echo $expireReminderInfo1['action'] ?>' data-customer='<?php echo $expireReminderInfo1['id'] ?>' data-service='<?php echo $expireReminderInfo1['service_id'] ?>' data-action ="<?php echo $expireReminderInfo1['action_id'] ?>" data-servicetype="<?php echo $expireReminderInfo1["service_type"] ?>" style="float: right; margin-right: 10px">Generate <i class="fa fa-envelope-o"></i></a>
													<?php if (Utitlity::checkForUserMainAdmin() || Utitlity::checkForOfficeStaff() || Utitlity::checkForStaff()) { ?>
														<a class="deleteLetter btn btn-default btn-xs btn-info" title="Generate" data-customer='<?php echo $expireReminderInfo1['id'] ?>' data-service='<?php echo $expireReminderInfo1['service_id'] ?>' data-action ="<?php echo $expireReminderInfo1['action_id'] ?>" style="float: right; margin-right: 10px">Delete <i class="fa fa-trash"></i></a>
													<?php } ?>
													<p class="desc text-primary customerName" data-id="<?php echo $expireReminderInfo1['id'] ?>" title="Action item description" > <?php echo $expireReminderInfo1['customer_name'] ?></p>
													<p class="other-info">
														<small title="Notice due date" class="text-muted"><i style="padding: 3px" class="fa fa-calendar"></i><?php echo simpleDateConversion($expireReminderInfo1['due_date']) ?></small>
													</p>
												</div>                                                
											</li>
										</ul>
									</div>
								</div>
							</div>
						<?php } ?>
					</div>
					<div class="panel panel-primary" style="min-height: 140px" >
						<div class="panel-heading text-center" style="background: #053c6d">
							<h4 style="color: white">2nd Reminder</h4>
						</div>
						<?php foreach ($expireReminderDue2 as $expireReminderInfo2) { ?>
							<div class="panel-rightbody homePagePanel" id="actionItemDisplayPanel">
								<div class="row event-row" id="dummyActionItemRow">
									<div class="col-xs-12 col-sm-12">
										<ul class="event-list">
											<li>
												<div class="info showActionItem">
													<a class="PreviewPDF btn btn-default btn-xs btn-info" title="Generate" data-letterType='<?php echo $expireReminderInfo2['action'] ?>' data-action ="<?php echo $expireReminderInfo2['action_id'] ?>" data-customer='<?php echo $expireReminderInfo2['id'] ?>' data-service='<?php echo $expireReminderInfo2['service_id'] ?>' data-servicetype="<?php echo $expireReminderInfo2["service_type"] ?>" data-servicetype="<?php echo $expireReminderInfo2["service_type"] ?>" style="float: right">PDF <i class="fa fa-file-pdf-o"></i></a>                                                        
													<a class="SendMailToCust btn btn-default btn-xs btn-info" title="Generate" data-letterType='<?php echo $expireReminderInfo2['action'] ?>' data-customer='<?php echo $expireReminderInfo2['id'] ?>' data-service='<?php echo $expireReminderInfo2['service_id'] ?>' data-action ="<?php echo $expireReminderInfo2['action_id'] ?>" data-servicetype="<?php echo $expireReminderInfo2["service_type"] ?>" style="float: right; margin-right: 10px">Generate <i class="fa fa-envelope-o"></i></a>
													<?php if (Utitlity::checkForUserMainAdmin() || Utitlity::checkForOfficeStaff() || Utitlity::checkForStaff()) { ?>
														<a class="deleteLetter btn btn-default btn-xs btn-info" title="Generate" data-customer='<?php echo $expireReminderInfo2['id'] ?>' data-service='<?php echo $expireReminderInfo2['service_id'] ?>' data-action ="<?php echo $expireReminderInfo2['action_id'] ?>" style="float: right; margin-right: 10px">Delete <i class="fa fa-trash"></i></a>
													<?php } ?>
													<p class="desc text-primary customerName" data-id="<?php echo $expireReminderInfo2['id'] ?>" title="Action item description" > <?php echo $expireReminderInfo2['customer_name'] ?></p>
													<p class="other-info">
														<small title="Notice due date" class="text-muted"><i style="padding: 3px" class="fa fa-calendar"></i><?php echo simpleDateConversion($expireReminderInfo2['due_date']) ?></small>
													</p>
												</div>                                                
											</li>
										</ul>
									</div>
								</div>
							</div>
						<?php } ?>
					</div>
				</div>
				<div class="col-md-6 ">
					<div class="panel panel-primary" style="min-height: 140px" >
						<div class="panel-heading text-center" style="background: #053c6d">
							<h4 style="color: white">Expire </h4>
						</div>
						<?php foreach ($expireDue as $expireInfo) { ?>
							<div class="panel-rightbody homePagePanel" id="actionItemDisplayPanel">
								<div class="row event-row" id="dummyActionItemRow">
									<div class="col-xs-12 col-sm-12">
										<ul class="event-list">
											<li>
												<div class="info showActionItem">
													<a class="PreviewPDF btn btn-default btn-xs btn-info" title="Generate" data-letterType='<?php echo $expireInfo['action'] ?>' data-action ="<?php echo $expireInfo['action_id'] ?>" data-customer='<?php echo $expireInfo['id'] ?>' data-service='<?php echo $expireInfo['service_id'] ?>' data-servicetype="<?php echo $expireInfo["service_type"] ?>" data-servicetype="<?php echo $expireInfo["service_type"] ?>" style="float: right">PDF <i class="fa fa-file-pdf-o"></i></a>                                                        
													<a class="SendMailToCust btn btn-default btn-xs btn-info" title="Generate" data-letterType='<?php echo $expireInfo['action'] ?>' data-customer='<?php echo $expireInfo['id'] ?>' data-service='<?php echo $expireInfo['service_id'] ?>' data-action ="<?php echo $expireInfo['action_id'] ?>" data-servicetype="<?php echo $expireInfo["service_type"] ?>" style="float: right; margin-right: 10px">Generate <i class="fa fa-envelope-o"></i></a>
													<?php if (Utitlity::checkForUserMainAdmin() || Utitlity::checkForOfficeStaff() || Utitlity::checkForStaff()) { ?>
														<a class="deleteLetter btn btn-default btn-xs btn-info" title="Generate" data-customer='<?php echo $expireInfo['id'] ?>' data-service='<?php echo $expireInfo['service_id'] ?>' data-action ="<?php echo $expireInfo['action_id'] ?>" style="float: right; margin-right: 10px">Delete <i class="fa fa-trash"></i></a>
													<?php } ?>
													<p class="desc text-primary customerName" data-id="<?php echo $expireInfo['id'] ?>" title="Action item description" > <?php echo $expireInfo['customer_name'] ?></p>
													<p class="other-info">
														<small title="Notice due date" class="text-muted"><i style="padding: 3px" class="fa fa-calendar"></i><?php echo simpleDateConversion($expireInfo['due_date']) ?></small>
													</p>
												</div>                                                
											</li>
										</ul>
									</div>
								</div>
							</div>
						<?php } ?>
					</div>
				</div>
            </div>
            </div>
        </div> 
    </div>
</div>

<script type="text/javascript" >
    function ShowProgressAnimation() {
        $("#loading-div-background").fadeIn(150);
    }
    function HideProgressAnimation() {
        $("#loading-div-background").fadeOut(150);
    }

    function showToast(message, isSuccess) {
        var $toast = $('#sendStatusToast');
        $toast.removeClass('alert-success alert-danger');
        $toast.addClass(isSuccess ? 'alert-success' : 'alert-danger');
        $toast.html(message);
        $toast.fadeIn(200);
        setTimeout(function(){
            $toast.fadeOut(200);
        }, 3500);
    }

	function GenerateOrPreviewPDF(customer, service, action, servicetype, letterType, pageAction){
		var url = 'IntimationDueLetters.php';
		var form = $('<form action="' + url + '" method="post" target="_blank">' +
				'<input type="hidden" name="customer" value="' + customer + '" />' +
				'<input type="hidden" name="service" value="' + service + '" />' +
				'<input type="hidden" name="action" value="' + action + '" />' +
				'<input type="hidden" name="servicetype" value="' + servicetype + '" />' +
				'<input type="hidden" name="lettertype" value="' + letterType + '" />' +
				'<input type="hidden" name="SourcePage" value="intimationLetter.php" />' +
				'<input type="hidden" name="pageAction" value="' + pageAction + '" />' +
				'</form>');
		$('body').append(form);
		form.submit();
	}
	
	$('.PreviewPDF').click(function () {
		var customer = $(this).attr('data-customer');
		var service = $(this).attr('data-service');
		var action = $(this).attr('data-action');
		var servicetype = $(this).attr("data-servicetype");
		var lettertype = $(this).attr("data-letterType");
		
		GenerateOrPreviewPDF(customer,service,action,servicetype,lettertype, "PreviewPDF");
	});
	
	$('.SendMailToCust').click(function () {
		pendingSendPayload = {
			customer: $(this).attr('data-customer'),
			service: $(this).attr('data-service'),
			action: $(this).attr('data-action'),
			servicetype: $(this).attr('data-servicetype'),
			lettertype: $(this).attr('data-letterType')
		};
		$('#sendConfirmModal').modal('show');
	});

	$('#confirmSendBtn').click(function(){
		if(!pendingSendPayload){ return; }
		$('#sendConfirmModal').modal('hide');
		ShowProgressAnimation();
		var payload = $.extend({}, pendingSendPayload, {
			SourcePage: 'intimationLetter.php',
			pageAction: 'SendMail'
		});
		$.ajax({
			url: 'IntimationDueLetters.php',
			type: 'POST',
			data: payload,
			dataType: 'json'
		}).done(function(res){
			HideProgressAnimation();
			if(res && res.success){
				showToast('Letter sent successfully.', true);
				setTimeout(function(){ location.reload(); }, 800);
			} else {
				var msg = (res && res.message) ? res.message : 'Unable to send mail. Please try again.';
				showToast(msg, false);
			}
		}).fail(function(xhr){
			HideProgressAnimation();
			var msg = 'Unable to send mail. Please try again.';
			if(xhr && xhr.responseText){
				msg = xhr.responseText;
			}
			showToast(msg, false);
		});
	});
	
	$('.SendSuspensionReminderPDF').click(function () {
		ShowProgressAnimation();
		var customer = $(this).attr('data-customer');
		var service = $(this).attr('data-service');
		var acction = $(this).attr('data-action');
		var servicetype = $(this).attr("data-servicetype");
		var url = 'TestMailSend.php';
		var form = $('<form action="' + url + '" method="post" >' +
				'<input type="hidden" name="customer" value="' + customer + '" />' +
				'<input type="hidden" name="service" value="' + service + '" />' +
				'<input type="hidden" name="acction" value="' + acction + '" />' +
				'<input type="hidden" name="servicetype" value="' + servicetype + '" />' +
				'</form>');
		$('body').append(form);
		form.submit();
	});
	
	$('.notificationSuspensionSend').click(function () {
		ShowProgressAnimation();
		var customer = $(this).attr('data-customer');
		var service = $(this).attr('data-service');
		var acction = $(this).attr('data-action');
		var servicetype = $(this).attr("data-servicetype");
		var url = 'suspentionMail.php';
		var form = $('<form action="' + url + '" method="post" >' +
				'<input type="hidden" name="customer" value="' + customer + '" />' +
				'<input type="hidden" name="service" value="' + service + '" />' +
				'<input type="hidden" name="acction" value="' + acction + '" />' +
				'<input type="hidden" name="servicetype" value="' + servicetype + '" />' +
				'</form>');
		$('body').append(form);
		form.submit();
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
        $('.intimation-container').css('opacity', '0').animate({
            opacity: 1
        }, 600);

        // Enhanced card hover effects
        $('.intimation-card').hover(
            function() {
                $(this).find('.letter-item').css('transform', 'translateX(5px)');
            },
            function() {
                $(this).find('.letter-item').css('transform', 'translateX(0)');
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
        $(".deleteLetter").click(function () {
            var rowid = $(this).attr("data-action");
            var url = 'addComments.php'
            var form = $('<form action="' + url + '" method="post">' +
                    '<input type="hidden" name="rowid" value="' + rowid + '" />' +
                    '</form>');
            $('body').append(form);
            form.submit();
        });

        $("#menu-toggle").click(function (e) {
            e.preventDefault();
            $("#wrapper").toggleClass("active");
            $(".container").toggleClass("active");
        });

        $('.customerName').click(function () {
            var customerID = $(this).attr('data-id');
            localStorage['visited'] = customerID;
            var url = 'customerAccount.php'
            var form = $('<form action="' + url + '" method="get">' +
                    '<input type="hidden" name="customerid" value="' + customerID + '" />' +
                    '</form>');
            $('body').append(form);
            form.submit();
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
        
        .letter-item {
            transition: transform 0.3s ease;
        }
        
        .action-btn {
            transition: all 0.3s ease;
        }
    `).appendTo('head');
        
        $('.notificationReminderSend').click(function () {
            ShowProgressAnimation();
            var customer = $(this).attr('data-customer');
            var service = $(this).attr('data-service');
            var acction = $(this).attr('data-action');
            var servicetype = $(this).attr("data-servicetype");
            if (servicetype == "SA-II") {
                var url = 'sendReminderDueNotification.php';
                var form = $('<form action="' + url + '" method="post" >' +
                        '<input type="hidden" name="customer" value="' + customer + '" />' +
                        '<input type="hidden" name="service" value="' + service + '" />' +
                        '<input type="hidden" name="action" value="' + acction + '" />' +
                        '<input type="hidden" name="servicetype" value="' + servicetype + '" />' +
                        '</form>');
                $('body').append(form);
                form.submit();
            } else {
                var url = 'suspensionDueNotificationSend.php';
                var form = $('<form action="' + url + '" method="post" >' +
                        '<input type="hidden" name="customer" value="' + customer + '" />' +
                        '<input type="hidden" name="service" value="' + service + '" />' +
                        '<input type="hidden" name="acction" value="' + acction + '" />' +
                        '<input type="hidden" name="servicetype" value="' + servicetype + '" />' +
                        '</form>');
                $('body').append(form);
                form.submit();
            }
        });

        $('.notificationWithdrawnSend').click(function () {
            ShowProgressAnimation();
            var customer = $(this).attr('data-customer');
            var service = $(this).attr('data-service');
            var acction = $(this).attr('data-action');
            var servicetype = $(this).attr("data-servicetype");
            if (servicetype == "SA-II") {
                var url = 'sendWithdrawnDueSaiiNotification.php';
                var form = $('<form action="' + url + '" method="post" >' +
                        '<input type="hidden" name="customer" value="' + customer + '" />' +
                        '<input type="hidden" name="service" value="' + service + '" />' +
                        '<input type="hidden" name="acction" value="' + acction + '" />' +
                        '</form>');
                $('body').append(form);
                form.submit();
            } else {
                var url = 'sendWithdrawnDueNotification.php';
                var form = $('<form action="' + url + '" method="post" >' +
                        '<input type="hidden" name="customer" value="' + customer + '" />' +
                        '<input type="hidden" name="service" value="' + service + '" />' +
                        '<input type="hidden" name="acction" value="' + acction + '" />' +
                        '</form>');
                $('body').append(form);
                form.submit();
            }
        });
        
        $('.expireGenerateSend').click(function () {
            ShowProgressAnimation();
            var customer = $(this).attr('data-customer');
            var service = $(this).attr('data-service');
            var acction = $(this).attr('data-action');
            var servicetype = $(this).attr("data-servicetype");
                var url = 'sendWithdrawnDueSaiiNotification.php';
                var form = $('<form action="' + url + '" method="post" >' +
                        '<input type="hidden" name="customer" value="' + customer + '" />' +
                        '<input type="hidden" name="service" value="' + service + '" />' +
                        '<input type="hidden" name="acction" value="' + acction + '" />' +
                        '<input type="hidden" name="servicetype" value="' + servicetype + '" />' +
                        '</form>');
                $('body').append(form);
                form.submit();
            
        });

    });
</script>