
<div id="wrapper" class="active">
    <?php
//    session_start();
    $pageIdentifier = "Home Page";
    include 'header.php';
    include 'dbConnect.php';
    date_default_timezone_set('Asia/Kolkata');

    $ststus = "YES";
//    $customerList = "SELECT * FROM customer_info where is_deleted <> 'YES' ORDER BY unique_id";
    $customerList = "SELECT ci.*,
                        ac.certification_date,
                        ca.aggrement_no,
                        ca.aggrement_date
                    FROM customer_info ci
                    LEFT JOIN (
                        SELECT ac1.client_id, ac1.certification_date
                        FROM allotment_count ac1
                        INNER JOIN (
                            SELECT client_id, MAX(client_count) AS max_client_count
                            FROM allotment_count
                            GROUP BY client_id
                        ) ac2 ON ac1.client_id = ac2.client_id AND ac1.client_count = ac2.max_client_count
                    ) ac ON ci.id = ac.client_id
                    LEFT JOIN (
                        SELECT ca1.customer_id, ca1.aggrement_no, ca1.aggrement_date
                        FROM certification_aggrement ca1
                        INNER JOIN (
                            SELECT customer_id, MAX(id) AS max_id
                            FROM certification_aggrement
                            WHERE aggrement_no IS NOT NULL AND aggrement_no != ''
                            GROUP BY customer_id
                        ) ca2 ON ca1.customer_id = ca2.customer_id AND ca1.id = ca2.max_id
                    ) ca ON ci.id = ca.customer_id
                    WHERE ci.is_deleted <> 'YES'
                    ORDER BY ca.aggrement_date DESC, ac.certification_date DESC";
    $statement = $db->prepare($customerList);
    $statement->execute();
    $listOfCustomer = $statement->fetchAll();

    $services = "SELECT * FROM service_types";
    $statement = $db->prepare($services);
    $statement->execute();
    $servicesTypes = $statement->fetchAll();

    $users = "SELECT * FROM `handler`";
    $statement = $db->prepare($users);
    $statement->execute();
    $allUsers = $statement->fetchAll();

    // Build handler lookup to avoid per-row queries
    $handlerMap = array();
    foreach ($allUsers as $handlerRow) {
        $handlerMap[$handlerRow['id']] = $handlerRow['handler_name'];
    }

    // Collect customer ids for batch queries
    $customerIds = array();
    foreach ($listOfCustomer as $c) {
        $customerIds[] = $c['id'];
    }

    $serviceMap = array();
    $serviceNonSpMap = array();
    $dueMap = array();
    $paymentMap = array();

    if (!empty($customerIds)) {
        $inPlaceholders = implode(',', array_fill(0, count($customerIds), '?'));

        // Latest service per customer (any type)
        $sqlLatestService = "SELECT s.* FROM service s INNER JOIN (SELECT customer_id, MAX(service_id) AS max_sid FROM service WHERE customer_id IN ($inPlaceholders) GROUP BY customer_id) t ON s.customer_id = t.customer_id AND s.service_id = t.max_sid";
        $stmt = $db->prepare($sqlLatestService);
        $stmt->execute($customerIds);
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $serviceMap[$row['customer_id']] = $row;
        }

        // Latest non-SP service_id per customer for due dates
        $sqlNonSpService = "SELECT s.customer_id, s.service_id FROM service s INNER JOIN (SELECT customer_id, MAX(service_id) AS max_sid FROM service WHERE service_type <> 'SP' AND customer_id IN ($inPlaceholders) GROUP BY customer_id) t ON s.customer_id = t.customer_id AND s.service_id = t.max_sid";
        $stmt = $db->prepare($sqlNonSpService);
        $stmt->execute($customerIds);
        $serviceIdsForDates = array();
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $serviceNonSpMap[$row['customer_id']] = $row['service_id'];
            $serviceIdsForDates[] = $row['service_id'];
        }

        // Due dates for the latest non-SP service
        if (!empty($serviceIdsForDates)) {
            $inServiceIds = implode(',', array_fill(0, count($serviceIdsForDates), '?'));
            $sqlDates = "SELECT service_id, action, due_date FROM ca_service_dates WHERE service_id IN ($inServiceIds) AND action IN ('Suspension Letter','Expire Letter','Withdrawal Letter')";
            $stmt = $db->prepare($sqlDates);
            $stmt->execute($serviceIdsForDates);
            foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
                $dueMap[$row['service_id']][$row['action']] = $row['due_date'];
            }
        }

        // Payments per customer
        $sqlPayments = "SELECT customer_id, SUM(balance) as payment_due FROM payment_system WHERE customer_id IN ($inPlaceholders) GROUP BY customer_id";
        $stmt = $db->prepare($sqlPayments);
        $stmt->execute($customerIds);
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $paymentMap[$row['customer_id']] = $row['payment_due'];
        }
    }


    ?>

  

    <style>
        .custom-float-label-control {
            margin-bottom: 0em;
        }
    </style>

    <!-- Dark blue/teal dashboard theme with modern fonts -->
    <style>
        :root {
            --bg: #0a192f;
            --surface: #112240;
            --surface-2: #1d3557;
            --line: #233554;
            --text: #e6f1ff;
            --muted: #8892b0;
            --accent: #64ffda;
            --accent-hover: #4cd9b8;
        }
        /* Modern fonts */
        body, #wrapper, .page-content.inset, .container {
            font-family: 'Inter', 'Segoe UI', 'Roboto', -apple-system, BlinkMacSystemFont, sans-serif;
        }
        .sidebar-nav li, .sidebar-nav li a {
            font-family: 'Inter', 'Segoe UI', 'Roboto', sans-serif;
            font-weight: 500;
            letter-spacing: 0.3px;
        }
        .navbar-bootsnipp .navbar-nav > li > a,
        .navbar-bootsnipp .navbar-brand {
            font-family: 'Inter', 'Segoe UI', 'Roboto', sans-serif;
            font-weight: 600;
            letter-spacing: 0.4px;
        }
        .table thead th {
            font-family: 'Inter', 'Segoe UI', 'Roboto', sans-serif;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.78em;
        }
        .table thead th small {
            font-size: 0.85em;
            font-weight: 600;
            letter-spacing: 0.4px;
        }
        .form-control, select, input, textarea {
            font-family: 'Inter', 'Segoe UI', 'Roboto', sans-serif;
            font-size: 14px;
        }

        body,
        #wrapper,
        .page-content.inset,
        .container {
            background: var(--bg);
            color: var(--text);
        }

        /* Navbar */
        .navbar-bootsnipp {
            background: var(--surface) !important;
            border-bottom: 1px solid var(--line);
        }
        .navbar-bootsnipp .navbar-nav > li > a,
        .navbar-bootsnipp .navbar-brand {
            color: var(--text) !important;
        }
        .navbar-bootsnipp .navbar-nav > li > a:hover,
        .navbar-bootsnipp .navbar-nav > li.active > a {
            background: var(--surface-2) !important;
            color: var(--accent) !important;
        }
        .navbar-bootsnipp .navbar-toggle .icon-bar {
            background-color: var(--accent);
        }

        /* Sidebar */
        #sidebar-wrapper {
            background: var(--surface);
        }
        #sidebar_menu li a,
        .sidebar-nav li a {
            background: var(--surface) !important;
            border-top: 1px solid var(--line) !important;
            border-bottom: 1px solid var(--line) !important;
            color: var(--text) !important;
        }
        .sidebar-nav li a:hover,
        .sidebar-nav li a.active {
            background: var(--surface-2) !important;
            color: var(--accent) !important;
        }
        .sidebar-nav > .sidebar-brand a:hover {
            color: var(--accent) !important;
        }

        /* Main card & table */
        .main_content {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 12px;
        }
        .table {
            color: var(--text);
        }
        #tab_customer_list {
            table-layout: fixed;
            width: 100% !important;
        }
        #tab_customer_list th,
        #tab_customer_list td {
            word-wrap: break-word;
            white-space: normal;
        }
        #tab_customer_list td {
            padding: 10px 8px;
            vertical-align: middle;
            font-size: 0.92em;
            font-weight: 400;
        }
        #tab_customer_list td small {
            font-size: 0.92em;
            font-weight: 400;
            line-height: 1.4;
        }
        #tab_customer_list th {
            padding: 12px 8px;
            font-weight: 600;
            border-bottom: 2px solid var(--accent);
        }
        /* lock down widths per column to prevent misalignment */
        #tab_customer_list th:nth-child(1),
        #tab_customer_list td:nth-child(1) { min-width: 40px;  width: 4%; }
        #tab_customer_list th:nth-child(2),
        #tab_customer_list td:nth-child(2) { min-width: 90px;  width: 9%; }
        #tab_customer_list th:nth-child(3),
        #tab_customer_list td:nth-child(3) { min-width: 110px; width: 10%; }
        #tab_customer_list th:nth-child(4),
        #tab_customer_list td:nth-child(4) { min-width: 160px; width: 14%; }
        #tab_customer_list th:nth-child(5),
        #tab_customer_list td:nth-child(5) { min-width: 140px; width: 12%; }
        #tab_customer_list th:nth-child(6),
        #tab_customer_list td:nth-child(6) { min-width: 140px; width: 11%; }
        #tab_customer_list th:nth-child(7),
        #tab_customer_list td:nth-child(7) { min-width: 120px; width: 10%; }
        #tab_customer_list th:nth-child(8),
        #tab_customer_list td:nth-child(8) { min-width: 100px; width: 8%; }
        #tab_customer_list th:nth-child(9),
        #tab_customer_list td:nth-child(9) { min-width: 90px;  width: 6%; }
        #tab_customer_list th:nth-child(10),
        #tab_customer_list td:nth-child(10) { min-width: 220px; width: 16%; }
        .table td,
        .table td small,
        .table td small a {
            color: var(--text);
        }
        .table a {
            color: var(--text);
        }
        .table a:hover {
            color: var(--accent);
            text-decoration: none;
        }
        .table > tbody > tr > td {
            background: var(--surface) !important;
            color: var(--text) !important;
        }
        .table thead tr {
            background: var(--surface-2);
            color: var(--text);
        }
        #tab_customer_list {
            border: 1px solid var(--line);
            border-radius: 8px;
            overflow: hidden;
        }
        #tab_customer_list > thead > tr {
            background: linear-gradient(135deg, var(--surface-2), rgba(29, 53, 87, 0.4));
        }
        #tab_customer_list > tbody > tr {
            transition: background-color 0.2s ease;
        }
        #tab_customer_list > tbody > tr:hover {
            background: rgba(100, 255, 218, 0.08) !important;
        }
        .table-hover > tbody > tr:hover {
            background: rgba(100, 255, 218, 0.08);
        }
        .table > thead > tr > th,
        .table > tbody > tr > td {
            border-color: var(--line);
        }
        .table-striped > tbody > tr:nth-child(odd) {
            background: rgba(17, 34, 64, 0.5) !important;
        }
        .table-striped > tbody > tr:nth-child(even) {
            background: rgba(29, 53, 87, 0.3) !important;
        }
        .table-hover > tbody > tr:hover {
            background: rgba(100, 255, 218, 0.08);
        }

        /* Form controls */
        .form-control,
        select,
        input,
        textarea,
        .table-edit-control textarea {
            background: var(--surface-2);
            border: 1px solid var(--line);
            color: var(--text);
        }
        .form-control:focus,
        textarea:focus,
        select:focus,
        input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 2px rgba(100, 255, 218, 0.2);
        }
        ::placeholder {
            color: var(--muted);
        }

        /* Filter & action buttons */
        .filterBtn.btn-info,
        .btn-info {
            background: var(--accent) !important;
            color: var(--bg) !important;
            border: none !important;
            font-weight: 600;
        }
        .filterBtn.btn-info:hover,
        .btn-info:hover {
            background: var(--accent-hover) !important;
            color: var(--bg) !important;
        }
        .float-button-wrapper .addAccountCss {
            background: var(--accent);
            color: var(--bg);
        }

        /* Dropdowns */
        .dropdown-menu {
            background: var(--surface-2);
            color: var(--text);
            border: 1px solid var(--line);
        }
        .dropdown-menu > li > a {
            color: var(--text);
        }
        .dropdown-menu > li > a:hover {
            background: var(--surface);
            color: var(--accent);
        }
        .clientlistappend .client-list:hover,
        .clientlistappend .client-list.active-item {
            background: var(--surface) !important;
            color: var(--accent) !important;
        }

        /* Scrollbars */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: var(--bg);
        }
        ::-webkit-scrollbar-thumb {
            background: var(--line);
        }
        ::-webkit-scrollbar-thumb:hover {
            background: var(--accent);
        }
    </style>

    <div id="page-content-wrapper">
        <div class="page-content inset">
            <div class="container" >
                
                <div class="row">
                    <div class="col-sm-12 main_content" style="">
                        <div class="row" style="padding-top:10px;">
                            <div class="col-sm-1"><a class="btn btn-info filterBtn"><i class="fa fa-filter "></i></a></div>                            
                            <div class="col-sm-3 float-label-control custom-float-label-control">
                                <select name="service-type" class="form-control service-type" id="service-type">
                                    <option value="">Select Service Type</option>
                                    <?php foreach ($servicesTypes as $service) { ?>
                                        <option value="<?php echo $service['service_type'] ?>">
                                            <?php echo $service['service_type'] ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-sm-3 float-label-control custom-float-label-control">
                                <input type="text" class="filterFromDate" id="filterFromDate" name="filterFromDate" placeholder="Service Due From" value="">
                            </div>
                            <div class="col-sm-3 form-group float-label-control custom-float-label-control">
                                <input type="text" class="filterToDate" id="filterToDate" name="filterToDate" placeholder="Service Due To" value="">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row clearfix" >
                    <div class="col-sm-12 main_content table-responsive">
                        <table class="table table-hover table-sortable table-striped" id="tab_customer_list" width="100%">
                            <thead>
                                <tr>
                                    <th class="" >
                                        <small>Sr.</small>
                                    </th>
                                    <th class="" >
                                        <small><a>Unique Id</a></small>
                                    </th>
                                    <th class="" >
                                        <small><a>Agreement Date</a></small>
                                    </th>
                                    <th class="">
                                        <small><a>Name of Client</a></small>
                                    </th>
                                    <th class="">
                                        <small><a>Contact person </a></small>
                                    </th>
                                    <th class="">
                                        <small><a>Current Status</a></small>
                                    </th>
                                    <th class="">
                                        <small><a>Next Ser due on date</a></small>
                                    </th>
                                    <th class="">
                                        <small><a>Next Ser Type</a></small>
                                    </th>
                                    <th class="">
                                        <small><a>Hand</a></small>
                                    </th>
                                    <th class="">
                                        <small><a>Comments</a></small>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $count = 0;
                                foreach ($listOfCustomer as $customer) {
                                    $count = $count + 1;
                                    // Latest service for this customer
                                    $serviceInfo = isset($serviceMap[$customer['id']]) ? $serviceMap[$customer['id']] : array();

                                    // Due dates from pre-fetched map
                                    $dueInfo = $dueInfoex = $sentInfo = array();
                                    $sid = isset($serviceNonSpMap[$customer['id']]) ? $serviceNonSpMap[$customer['id']] : null;
                                    if ($sid && isset($dueMap[$sid])) {
                                        $dueInfo['due_date'] = isset($dueMap[$sid]['Suspension Letter']) ? $dueMap[$sid]['Suspension Letter'] : null;
                                        $dueInfoex['due_date'] = isset($dueMap[$sid]['Expire Letter']) ? $dueMap[$sid]['Expire Letter'] : null;
                                        $sentInfo['due_date'] = isset($dueMap[$sid]['Withdrawal Letter']) ? $dueMap[$sid]['Withdrawal Letter'] : null;
                                    }

                                    // Payment due from map
                                    $payInfo = array('payment_due' => isset($paymentMap[$customer['id']]) ? $paymentMap[$customer['id']] : null);
                                    ?>
                                    <tr id='addr<?php echo $customer['id'] ?>' class="<?php echo ($customer['audit_status'] === 'Application canceled') ? 'canceled-row' : ''; ?>">
                                        <td data-name="name" style="border-top: 1px solid #ffffff; border-right: 1px solid #ffffff; border-left: 1px solid #ffffff">
                                            <small><?php echo $count ?></small>
                                        </td>
                                        <td class="customerAccount" data-id="<?php echo $customer['id'] ?>" data-name="sel" style="border-top: 1px solid #ffffff; border-right: 1px solid #ffffff;">
                                            <small>
                                                <?php
                                                $displayUniqueId = '';
                                                if (isset($customer['aggrement_no']) && $customer['aggrement_no'] !== '') {
                                                    $displayUniqueId = $customer['aggrement_no'];
                                                } else if (isset($customer['unique_id'])) {
                                                    $displayUniqueId = $customer['unique_id'];
                                                }
                                                echo $displayUniqueId;
                                                ?>
                                            </small>
                                        </td>
                                        <td class="customerAccount" data-id="<?php echo $customer['id'] ?>" data-name="mail" style="border-top: 1px solid #ffffff; border-right: 1px solid #ffffff;">
                                            <small><a>
                                                <?php
                                                $agreementDate = '';
                                                if (isset($customer['aggrement_date']) && $customer['aggrement_date'] !== '' && $customer['aggrement_date'] !== '0000-00-00') {
                                                    $agreementDate = simpleDateConversion($customer['aggrement_date']);
                                                }
                                                echo $agreementDate;
                                                ?>
                                            </a></small>
                                        </td>
                                        <td class="customerAccount<?php echo ($customer['audit_status'] === 'Application canceled') ? ' canceled-status-cell' : ''; ?>" data-id="<?php echo $customer['id'] ?>" data-name="mail" style="border-top: 1px solid #ffffff; border-right: 1px solid #ffffff;">
                                            <small><a ><?php echo $customer['customer_name'] ?></a></small>
                                        </td>
                                        <td class="customerAccount" data-id="<?php echo $customer['id'] ?>" data-name="desc" style="border-top: 1px solid #ffffff; border-right: 1px solid #ffffff;">
                                            <small><?php echo $customer['contact_person'] ?></small>
                                        </td>
                                        <td class="customerAccount<?php echo ($customer['audit_status'] === 'Application canceled') ? ' canceled-status-cell' : ''; ?>" data-id="<?php echo $customer['id'] ?>" data-name="desc" style="border-top: 1px solid #ffffff; border-right: 1px solid #ffffff;">
                                            <small><?php echo $customer['audit_status']; ?> <?php if($customer['audit_status'] == "in-process" ) echo '('. $serviceInfo["service_type"].')'; ?></small>
                                        </td>
                                        <td class="customerAccount" data-id="<?php echo $customer['id'] ?>" data-name="sel" style="border-top: 1px solid #ffffff; border-right: 1px solid #ffffff;">
                                            <small><span><?php if (isset($dueInfo["due_date"]) && !empty($dueInfo["due_date"])) { echo simpleDateConversion($dueInfo["due_date"]); } else {echo simpleDateConversion($dueInfoex["due_date"]);} ?>~</span><?php if (isset($dueInfo["due_date"]) && !empty($dueInfo["due_date"])) { echo simpleDateConversion($dueInfo["due_date"]); } else {echo simpleDateConversion($dueInfoex["due_date"]);} ?></small>
                                        </td>
                                        <td class="customerAccount" data-id="<?php echo $customer['id'] ?>" data-name="sel" style="border-top: 1px solid #ffffff; border-right: 1px solid #ffffff;">
                                            <small><?php echo $customer['next_service']; ?></small>
                                        </td>
                                        <td data-name="sel" style="border-top: 1px solid #ffffff; border-right: 1px solid #ffffff;"> 
                                            <div class="float-label-control">                                                
                                                <select class="form-control setHandler" data-id="<?php echo $customer['id'] ?>" name="setHandler">
                                                    <?php
                                                    if (isset($customer["handler"]) && !empty($customer["handler"]) && isset($handlerMap[$customer["handler"]])) {
                                                        ?> <option value="<?php echo $customer["handler"]; ?>"><?php echo $handlerMap[$customer["handler"]]; ?></option> <?php } else {
                                                        ?> <option value="">Hand</option> <?php }
                                                    ?>                                                     
                                                    <?php foreach ($allUsers as $users) { ?>
                                                        <option value="<?php echo $users["id"] ?>"><?php echo $users["handler_name"] ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </td>
                                        <td data-name="sel" style="border-top: 1px solid #ffffff; border-right: 1px solid #ffffff;"> 
                                            <div class="table-edit-control">  
                                            <!--<small><?php echo $customer['comment'] ?></small>-->
                                                <textarea rows="3" class="saveChanges" data-row="<?php echo $customer['id'] ?>" data-column="comment" name="payComments" value="" placeholder="" ><?php if (isset($customer['comment'])) echo $customer['comment'] ?></textarea>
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
    </div>
</div>

<script type="text/javascript">

    function _(el) {
        return document.getElementById(el);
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
                    var servieTypeStr = data[7] || ""; // use data for the age column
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

        $(".setHandler").change(function () {
            $handler = $(this).val();
            $customer = $(this).attr("data-id");
            $.ajax({
                url: "updateCustomer.php",
                type: "GET",
                data: {
                    handler: $handler,
                    customer: $customer,
                }, error: function (xhr, status, error) {
                    alert("There seems to be issue saving data!");
                },
                success: function (data) {
//                    alert(data);
                }
            });
        });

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
//            alert(customerID);
            // open popup
//            localStorage['visited'] = customerID;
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
            table.draw(false);
            adjustTableLayout();
            setTimeout(adjustTableLayout, 120);
        });

        $('.saveChanges').keyup(function (e) {
            saveData($(this));
        });

        function saveData($selector) {

            var checkedValue = $selector.val();
            //            alert(checkedValue);
            $.ajax({
                url: "updateCustomer.php",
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

    });

    var table = $('#tab_customer_list').DataTable({
        "sScrollX": "100%",
        "scrollY": '70vh',
        "scrollCollapse": true,
        "paging": true,
        "pageLength": 50,
        "deferRender": true,
        "ordering": false,
        "lengthChange": false,
        "autoWidth": false,
        "columnDefs": [
            { "width": "4%",  "targets": 0 },  // Sr
            { "width": "9%",  "targets": 1 },  // Unique Id
            { "width": "10%", "targets": 2 },  // Agreement Date
            { "width": "14%", "targets": 3 },  // Name of Client
            { "width": "12%", "targets": 4 },  // Contact person
            { "width": "11%", "targets": 5 },  // Current Status
            { "width": "10%", "targets": 6 },  // Next Ser due on date
            { "width": "8%",  "targets": 7 },  // Next Ser Type
            { "width": "6%",  "targets": 8 },  // Hand
            { "width": "16%", "targets": 9 }   // Comments
        ]
    });
    function adjustTableLayout() {
        if (table) {
            table.columns.adjust().draw(false);
        }
    }

    table.columns.adjust().draw();
    setTimeout(adjustTableLayout, 120);

    // Recalculate column widths on window resize and shortly after load
    $(window).on('resize', function () {
        adjustTableLayout();
    });
    setTimeout(adjustTableLayout, 200);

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
</script>
