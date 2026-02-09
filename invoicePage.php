<div id="wrapper" class="active">
    <!-- Sidebar -->
    <!-- Sidebar -->
    <?php
   
    $pageIdentifier = "Invoices";
    include 'header.php';
    include 'dbConnect.php';

    $proformaInvoice = "SELECT id.invoice_id, customer_id, profarma_prefix, invoice_no, invoice_date, state, state_code, net_price, igst, cgst, sgst, tax_type, final_amount, invoice_type, pro_inv_sent_count, ci.customer_name, id, gstin_no FROM invoice_details id left join customer_info ci on id.customer_id = ci.id where id.invoice_type = 'proforma' AND id.is_deleted = 'No' order by invoice_date desc, invoice_no DESC";
//    $proformaInvoice = "SELECT * FROM invoice_details WHERE invoice_type = 'proforma'";
    $statement = $db->prepare($proformaInvoice);
    $statement->execute();
    $proformaDetails = $statement->fetchAll();

    $finalInvoice = "SELECT id.invoice_id, customer_id, final_prefix, final_invoice_no, invoice_date, state, state_code, net_price, igst, cgst, sgst, tax_type, final_amount, invoice_type, final_inv_sent_count, ci.customer_name, id, gstin_no FROM invoice_details id left join customer_info ci on id.customer_id = ci.id where id.invoice_type = 'final' AND id.is_deleted = 'No' order by invoice_date desc, final_invoice_no DESC";
//    $finalInvoice = "SELECT * FROM invoice_details WHERE invoice_type = 'final'";
    $statement = $db->prepare($finalInvoice);
    $statement->execute();
    $finalDetails = $statement->fetchAll();

    $firmDetails = "SELECT * FROM consulting_firm";
    $statement = $db->prepare($firmDetails);
    $statement->execute();
    $firmInfo = $statement->fetch();

    // Batch-load invoice services to avoid per-row queries
    $proformaSvcMap = array();
    if (!empty($proformaDetails)) {
        $proformaIds = array_column($proformaDetails, 'invoice_id');
        $placeholders = implode(',', array_fill(0, count($proformaIds), '?'));
        $svcSql = "SELECT invoice_ids, service_desc FROM invoice_services WHERE invoice_ids IN ($placeholders)";
        $stmtSvc = $db->prepare($svcSql);
        $stmtSvc->execute($proformaIds);
        foreach ($stmtSvc->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $proformaSvcMap[$row['invoice_ids']][] = $row['service_desc'];
        }
    }

    $finalSvcMap = array();
    if (!empty($finalDetails)) {
        $finalIds = array_column($finalDetails, 'invoice_id');
        $placeholders = implode(',', array_fill(0, count($finalIds), '?'));
        $svcSql = "SELECT invoice_ids, service_desc FROM invoice_services WHERE invoice_ids IN ($placeholders)";
        $stmtSvc = $db->prepare($svcSql);
        $stmtSvc->execute($finalIds);
        foreach ($stmtSvc->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $finalSvcMap[$row['invoice_ids']][] = $row['service_desc'];
        }
    }

    //query
    ?>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        
        /* Modern Invoice Page Styles */
        .invoice-container {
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
        
        .stat-icon.proforma {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }
        
        .stat-icon.final {
            background: linear-gradient(135deg, #48bb78, #38a169);
            color: white;
        }
        
        .stat-icon.total {
            background: linear-gradient(135deg, #f093fb, #f5576c);
            color: white;
        }
        
        .stat-icon.amount {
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
        
        .invoice-section {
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
            grid-template-columns: auto 1fr 1fr;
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
        
        .sr-number {
            font-family: 'Courier New', monospace;
            font-weight: 600;
            color: #667eea;
            background: rgba(102, 126, 234, 0.1);
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 13px;
            display: inline-block;
            min-width: 30px;
            text-align: center;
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
        
        .gstin-number {
            font-family: 'Courier New', monospace;
            font-weight: 600;
            color: #4a5568;
            background: rgba(74, 85, 104, 0.1);
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 13px;
        }
        
        .invoice-number {
            font-weight: 600;
            color: #2d3748;
            background: rgba(102, 126, 234, 0.1);
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 14px;
        }
        
        .invoice-date {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #4a5568;
            font-weight: 500;
        }
        
        .invoice-date i {
            color: #667eea;
            font-size: 14px;
        }
        
        .invoice-amount {
            font-weight: 700;
            font-size: 16px;
            color: #38a169;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .invoice-amount i {
            color: #38a169;
            font-size: 16px;
        }
        
        .particulars {
            font-size: 14px;
            color: #4a5568;
            max-width: 200px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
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
        
        .action-btn.pdf {
            background: linear-gradient(135deg, #e53e3e, #c53030);
        }
        
        .action-btn.pdf:hover {
            box-shadow: 0 6px 15px rgba(229, 62, 62, 0.3);
        }
        
        .action-btn.edit {
            background: linear-gradient(135deg, #4299e1, #3182ce);
        }
        
        .action-btn.edit:hover {
            box-shadow: 0 6px 15px rgba(66, 153, 225, 0.3);
        }
        
        .action-btn.mail {
            background: linear-gradient(135deg, #48bb78, #38a169);
        }
        
        .action-btn.mail:hover {
            box-shadow: 0 6px 15px rgba(72, 187, 120, 0.3);
        }
        
        .action-btn.delete {
            background: linear-gradient(135deg, #fc8181, #f56565);
        }
        
        .action-btn.delete:hover {
            box-shadow: 0 6px 15px rgba(245, 101, 101, 0.3);
        }
        
        .action-btn.add {
            background: linear-gradient(135deg, #48bb78, #38a169);
        }
        
        .action-btn.add:hover {
            box-shadow: 0 6px 15px rgba(72, 187, 120, 0.3);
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
            .invoice-container {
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

    <div class="invoice-container">
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-file-invoice-dollar"></i>
                Invoice Management
            </h1>
        </div>
        
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon proforma">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="stat-value"><?php echo count($proformaDetails); ?></div>
                <div class="stat-label">Proforma Invoices</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon final">
                    <i class="fas fa-file-invoice"></i>
                </div>
                <div class="stat-value"><?php echo count($finalDetails); ?></div>
                <div class="stat-label">Final Invoices</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon total">
                    <i class="fas fa-calculator"></i>
                </div>
                <div class="stat-value"><?php echo count($proformaDetails) + count($finalDetails); ?></div>
                <div class="stat-label">Total Invoices</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon amount">
                    <i class="fas fa-rupee-sign"></i>
                </div>
                <div class="stat-value"><?php 
                    $totalAmount = 0;
                    foreach ($proformaDetails as $proforma) {
                        $totalAmount += is_numeric($proforma['final_amount']) ? $proforma['final_amount'] : 0;
                    }
                    foreach ($finalDetails as $final) {
                        $totalAmount += is_numeric($final['final_amount']) ? $final['final_amount'] : 0;
                    }
                    echo number_format($totalAmount, 0);
                ?></div>
                <div class="stat-label">Total Amount</div>
            </div>
        </div>

        <div class="modal fade" id="invoice-msg-sent" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-sm">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">x</span><span class="sr-only">Close</span></button>
                        <h4 class="modal-title" id="myModalLabel">Message</h4>
                    </div>
                    <form class="customeraddform" id="customeraddform" action="invoicemailsend.php" method="post">
                        <div class="modal-body">
                            <div class="row" style="">
                                <div class="col-sm-12 form-group float-label-control">
                                    <!--                            <div class="row">
                                                                    <div class="col-sm-12 form-group float-label-control">-->
                                    <label for="">Message</label>
                                    <textarea name="msgforClient" rows="5" class="form-control form-group" id="msgforClient" placeholder="Message">Your invoice has been sent, please find an attachment.</textarea>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" class="invoiceFirmId" name="invoiceFirmId" value="">
                        <input type="hidden" class="invoiceCustomerId" name="invoiceCustomerId" value="">
                        <input type="hidden" class="invoiceid" name="invoiceid" value="">
                        <div class="modal-footer">
                            <button type="button" class="btn btn-xs btn-danger cancelInvSent">Cancel</button>
                            <button type="submit" class="btn btn-xs btn-info">Send</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="final-invoice-msg-sent" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-sm">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">x</span><span class="sr-only">Close</span></button>
                        <h4 class="modal-title" id="myModalLabel">Message</h4>
                    </div>
                    <form class="customeraddform" id="customeraddform" action="mailAttach.php" method="post">
                        <div class="modal-body">
                            <div class="row" style="">
                                <div class="col-sm-12 form-group float-label-control">
                                    <!--                            <div class="row">
                                                                    <div class="col-sm-12 form-group float-label-control">-->
                                    <label for="">Message</label>
                                    <textarea name="msgforClientFinalInvoice" rows="5" class="form-control form-group" id="msgforClientFinalInvoice" placeholder="Message">Your invoice has been sent, please find an attachment.</textarea>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" class="finalInvoiceFirmId" name="invoiceFirmId" value="">
                        <input type="hidden" class="finalInvoiceCustomerId" name="invoiceCustomerId" value="">
                        <input type="hidden" class="finalInvoiceid" name="invoiceid" value="">
                        <div class="modal-footer">
                            <button type="button" class="btn btn-xs btn-danger cancelFinalInvSent">Cancel</button>
                            <button type="submit" class="btn btn-xs btn-info">Send</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="invoice-section">
            <div class="section-header">
                <i class="fas fa-file-alt"></i>
                <h3>Proforma Invoice</h3>
            </div>
            
            <div class="table-container">
                <table class="modern-table" id="table_proforma_invoice">
                    <thead>
                        <tr>
                            <th><i class="fas fa-hashtag"></i> Sr.</th>
                            <th><i class="fas fa-building"></i> Client Name</th>
                            <th><i class="fas fa-id-card"></i> GSTIN No</th>
                            <th><i class="fas fa-file-invoice"></i> Invoice No.</th>
                            <th><i class="fas fa-calendar"></i> Date</th>
                            <th><i class="fas fa-rupee-sign"></i> Amount</th>
                            <th><i class="fas fa-list"></i> Particulars</th>
                            <th><i class="fas fa-cog"></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $count = 0;
                        foreach ($proformaDetails as $proforma) {
                            $perticuler1 = "";
                            if (isset($proformaSvcMap[$proforma['invoice_id']])) {
                                $perticuler1 = implode(', ', $proformaSvcMap[$proforma['invoice_id']]);
                            }
                            $count = $count + 1;
                            ?>
                            <tr class="invoice-row">
                                <td>
                                    <span class="sr-number"><?php echo $count ?></span>
                                </td>
                                <td>
                                    <div class="client-name customerAccount" data-id="<?php echo $proforma['customer_id'] ?>">
                                        <i class="fas fa-building"></i>
                                        <?php echo htmlspecialchars($proforma['customer_name']) ?>
                                    </div>
                                </td>
                                <td>
                                    <span class="gstin-number"><?php echo htmlspecialchars($proforma['gstin_no']) ?></span>
                                </td>
                                <td>
                                    <span class="invoice-number"><?php echo htmlspecialchars($proforma['profarma_prefix'] . '-' . $proforma['invoice_no']) ?></span>
                                </td>
                                <td>
                                    <div class="invoice-date">
                                        <i class="fas fa-calendar-alt"></i>
                                        <?php echo simpleDateConversion($proforma['invoice_date']) ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="invoice-amount">
                                        <i class="fas fa-rupee-sign"></i>
                                        <?php echo number_format(is_numeric($proforma['final_amount']) ? $proforma['final_amount'] : 0, 2) ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="particulars" title="<?php echo htmlspecialchars($perticuler1) ?>">
                                        <?php echo htmlspecialchars($perticuler1) ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <?php
                                        if ($proforma['pro_inv_sent_count'] == '0') {
                                            $evnsent = "fa-envelope-o";
                                            $msg = "Send Proforma Invoice";
                                        } else {
                                            $evnsent = "fa-envelope";
                                            $msg = "Re-send Proforma Invoice";
                                        }
                                        ?>
                                        <a class="action-btn add finalInvoice" data-customer="<?php echo $proforma['customer_id'] ?>" data-id="<?php echo $proforma['invoice_id'] ?>" data-invoice="<?php echo $proforma['invoice_no'] ?>" title="Make Final Invoice">
                                            <i class="fas fa-plus"></i> Final
                                        </a>
                                        <a class="action-btn edit editInvoice" data-customer="<?php echo $proforma['customer_id'] ?>" data-id="<?php echo $proforma['invoice_id'] ?>" title="Edit Proforma Invoice">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a class="action-btn pdf viewInvoice" data-firm="<?php echo $proforma['firm_id'] ?>" data-customer="<?php echo $proforma['customer_id'] ?>" data-id="<?php echo $proforma['invoice_id'] ?>" title="Proforma Invoice PDF">
                                            <i class="fas fa-file-pdf"></i> PDF
                                        </a>
                                        <a class="action-btn mail mailProformaInvoice" data-firm="<?php echo $proforma['firm_id'] ?>" data-customer="<?php echo $proforma['customer_id'] ?>" data-id="<?php echo $proforma['invoice_id'] ?>" title="<?php echo $msg; ?>">
                                            <i class="fas <?php echo $evnsent; ?>"></i> Mail
                                        </a>
                                        <a class="action-btn delete deleteInvoice" data-customer="<?php echo $proforma['customer_id'] ?>" data-id="<?php echo $proforma['invoice_id'] ?>" title="Delete Invoice">
                                            <i class="fas fa-trash"></i> Delete
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="invoice-section">
            <div class="section-header">
                <i class="fas fa-file-invoice"></i>
                <h3>Final Invoice</h3>
            </div>
            
            <div class="filter-container">
                <div class="filter-row">
                    <button class="filter-btn">
                        <i class="fas fa-filter"></i>
                        Filter
                    </button>
                    <input type="text" class="form-control filterFromDate" id="filterFromDate" name="filterFromDate" placeholder="From Date" value="">
                    <input type="text" class="form-control filterToDate" id="filterToDate" name="filterToDate" placeholder="To Date" value="">
                </div>
            </div>
            
            <div class="table-container">
                <table class="modern-table" id="table_final_invoice">
                    <thead>
                        <tr>
                            <th><i class="fas fa-hashtag"></i> Sr.</th>
                            <th><i class="fas fa-building"></i> Client Name</th>
                            <th><i class="fas fa-id-card"></i> GSTIN No</th>
                            <th><i class="fas fa-file-invoice"></i> Invoice No.</th>
                            <th><i class="fas fa-calendar"></i> Date</th>
                            <th><i class="fas fa-rupee-sign"></i> Amount</th>
                            <th><i class="fas fa-list"></i> Particulars</th>
                            <th><i class="fas fa-cog"></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $count = 0;
                        foreach ($finalDetails as $final) {
                            $perticuler2 = "";
                            if (isset($finalSvcMap[$final['invoice_id']])) {
                                $perticuler2 = implode(', ', $finalSvcMap[$final['invoice_id']]);
                            }
                            $count = $count + 1;
                            ?>
                            <tr class="invoice-row">
                                <td>
                                    <span class="sr-number"><?php echo $count ?></span>
                                </td>
                                <td>
                                    <div class="client-name customerAccount" data-id="<?php echo $final['customer_id'] ?>">
                                        <i class="fas fa-building"></i>
                                        <?php echo htmlspecialchars($final["customer_name"]) ?>
                                    </div>
                                </td>
                                <td>
                                    <span class="gstin-number"><?php echo htmlspecialchars($final["gstin_no"]) ?></span>
                                </td>
                                <td>
                                    <span class="invoice-number"><?php echo htmlspecialchars($final['final_prefix'] . '-' . $final['final_invoice_no']) ?></span>
                                </td>
                                <td>
                                    <div class="invoice-date">
                                        <i class="fas fa-calendar-alt"></i>
                                        <?php echo simpleDateConversion($final['invoice_date']) ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="invoice-amount">
                                        <i class="fas fa-rupee-sign"></i>
                                        <?php echo number_format(is_numeric($final["final_amount"]) ? $final["final_amount"] : 0, 2) ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="particulars" title="<?php echo htmlspecialchars($perticuler2) ?>">
                                        <?php echo htmlspecialchars($perticuler2) ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <?php
                                        if ($final['final_inv_sent_count'] == '0') {
                                            $finalevnsent = "fa-envelope-o";
                                            $finalmsg = "Send Final Invoice";
                                        } else {
                                            $finalevnsent = "fa-envelope";
                                            $finalmsg = "Re-send Final Invoice";
                                        }
                                        ?>
                                        <a class="action-btn edit editFinalInvoice" data-customer="<?php echo $final['customer_id'] ?>" data-id="<?php echo $final['invoice_id'] ?>" title="Edit Final Invoice">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a class="action-btn pdf viewFinalInvoice" data-firm="<?php echo $final['firm_id'] ?>" data-customer="<?php echo $final['customer_id'] ?>" data-id="<?php echo $final['invoice_id'] ?>" title="Final Invoice PDF">
                                            <i class="fas fa-file-pdf"></i> PDF
                                        </a>
                                        <?php if(Utitlity::checkForMainAdmin()){ ?>
                                            <a class="action-btn delete deleteInvoice" data-customer="<?php echo $final['customer_id'] ?>" data-id="<?php echo $final['invoice_id'] ?>" title="Delete Final Invoice">
                                                <i class="fas fa-trash"></i> Delete
                                            </a>
                                        <?php } ?>
                                        <a class="action-btn mail mailInvoice" data-firm="<?php echo $final['firm_id'] ?>" data-customer="<?php echo $final['customer_id'] ?>" data-id="<?php echo $final['invoice_id'] ?>" title="<?php echo $finalmsg; ?>">
                                            <i class="fas <?php echo $finalevnsent; ?>"></i> Mail
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

        <div id="delete-details1" style="display: none">
            <div id="loading-div" class="ui-corner-all">
                <span style="font-size:30pt;"><i style="padding:5px;" class="fa fa-warning text-warning"></i></span>
                <div> 
                    <span style="font-size:11pt;padding:10px" class="text-primary meeting-cancel-confirm-message" >Are you sure that you want to delete details?</span>
                </div>
                <div style="padding:3px;">
                    <button title="Click here to delete"  class="btn btn-primary btn-round btn-round-sm btn-sm delete-confirm-ok">Ok</button>
                    <button title="Click here to cancel" class="btn btn-danger  btn-round btn-round-sm btn-sm delete-cancel">Cancel</button>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
    .btn-circle {
        width: 30px;
        height: 30px;
        text-align: center;
        padding: 6px 0;
        font-size: 12px;
        line-height: 1.428571429;
        border-radius: 15px;
    }
    #loading-div-background{
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        background: rgba(255, 255, 255, 0.5);
        width: 100%;
        height: 100%;
    }

    #loading-div{
        width: 300px;
        height: 150px;
        background-color: #fff;
        color:#1468b3;
        border: 5px solid #1468b3;
        text-align: center;
        color: #202020;
        position: absolute;
        left: 50%;
        top: 50%;
        margin-left: -150px;
        margin-top: -100px;
        -webkit-border-radius: 5px;
        -moz-border-radius: 5px;
        border-radius: 5px;
        opacity: 1.0;
        behavior: url("/css/pie/PIE.htc"); /* HANDLES IE */
    }

    #loading-div-user-info{
        width: 350px;
        background-color: #fff;
        color:#1468b3;
        border: 1px solid gray;
        color: #202020;
        position: absolute;
        left: 50%;
        top: 50%;
        margin-left: -150px;
        margin-top: -100px;
        -webkit-border-radius: 5px;
        -moz-border-radius: 5px;
        border-radius: 5px;
        opacity: 1.0;
        behavior: url("/css/pie/PIE.htc"); /* HANDLES IE */
    }

    #loading-div-background-resend{
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        background: rgba(255, 255, 255, 0.5);
        width: 100%;
        height: 100%;
    }

    #loading-div-background-meetedit{
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        background: rgba(255, 255, 255, 0.5);
        width: 100%;
        height: 100%;
    }
</style>

<script type="text/javascript">
    var table = $('#table_proforma_invoice').DataTable({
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
                "width": "5%",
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
                "width": "10%",
                "targets": 3
            },
            {
                "width": "10%",
                "targets": 4
            },
            {
                "width": "10%",
                "targets": 5
            },
            {
                "width": "25%",
                "targets": 6
            },
        ]
                //        "paging":         false
    });

    var table = $('#table_final_invoice').DataTable({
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
                "width": "5%",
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
                "width": "10%",
                "targets": 3
            },
            {
                "width": "10%",
                "targets": 4
            },
            {
                "width": "10%",
                "targets": 5
            },
            {
                "width": "25%",
                "targets": 6
            },
        ]
    });

    $('.filterFromDate, .filterToDate').change(function () {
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
//                var serviceType = $(".service-type").val();
                var fromDate = $(".filterFromDate").val();
                var toDate = $(".filterToDate").val();
//                var isServiceType = false;
                var isfromDate = false;
                var isToDate = false;
                //            alert(serviceType);
                if (fromDate == "" && toDate == "") {
                    return true;
                }
//                if (serviceType != "") {
//                    var servieTypeStr = data[6] || ""; // use data for the age column
////                    alert(servieTypeStr);
//                    if (servieTypeStr.toUpperCase().trim() == serviceType.toUpperCase().trim()) {
//                        //                alert("test");
//                        isServiceType = true;
//                    }
//                } else {
//                    isServiceType = true;
//                }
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
                finalResult = (isfromDate && isToDate);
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
        $('.invoice-container').css('opacity', '0').animate({
            opacity: 1
        }, 600);

        // Enhanced row hover effects
        $('.invoice-row').hover(
            function() {
                $(this).find('.invoice-amount').addClass('pulse');
                $(this).find('.invoice-number').css('transform', 'scale(1.05)');
            },
            function() {
                $(this).find('.invoice-amount').removeClass('pulse');
                $(this).find('.invoice-number').css('transform', 'scale(1)');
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

        $('.viewInvoice').click(function () {
            var customerID = $(this).attr('data-customer');
            var firmId = $(this).attr('data-firm');
            var invoiceid = $(this).attr('data-id');
            // open popup
            var url = 'invoicePdf.php'
            var form = $('<form action="' + url + '" method="post" target="_blank">' +
                    '<input type="hidden" name="invoiceconsultingFirmName" value="' + customerID + '" />' +
                    '<input type="hidden" name="invoiceFirmId" value="' + firmId + '" />' +
                    '<input type="hidden" name="invoiceid" value="' + invoiceid + '" />' +
                    '</form>');
            $('body').append(form);
            form.submit();
        });

        $('.viewFinalInvoice').click(function () {
            var customerID = $(this).attr('data-customer');
            var firmId = $(this).attr('data-firm');
            var invoiceid = $(this).attr('data-id');
            // open popup
            var url = 'finalInvoicePDF.php'
            var form = $('<form action="' + url + '" method="post" target="_blank">' +
                    '<input type="hidden" name="invoiceCustomerId" value="' + customerID + '" />' +
                    '<input type="hidden" name="invoiceFirmId" value="' + firmId + '" />' +
                    '<input type="hidden" name="invoiceid" value="' + invoiceid + '" />' +
                    '</form>');
            $('body').append(form);
            form.submit();
        });

        $(".mailProformaInvoice").click(function () {
            $(".invoiceFirmId").val($(this).attr('data-firm'));
            $(".invoiceCustomerId").val($(this).attr('data-customer'));
            $(".invoiceid").val($(this).attr('data-id'));
            $("#invoice-msg-sent").modal("show");
        });

        $(".cancelInvSent").click(function () {
            $(".invoiceFirmId").val("");
            $(".invoiceCustomerId").val("");
            $(".invoiceid").val("");
            $("#invoice-msg-sent").modal("hide");
        });

        $(".mailInvoice").click(function () {
            $(".finalInvoiceFirmId").val($(this).attr('data-firm'));
            $(".finalInvoiceCustomerId").val($(this).attr('data-customer'));
            $(".finalInvoiceid").val($(this).attr('data-id'));
            $("#final-invoice-msg-sent").modal("show");
        });

        $(".cancelFinalInvSent").click(function () {
            $(".finalInvoiceFirmId").val("");
            $(".finalInvoiceCustomerId").val("");
            $(".finalInvoiceid").val("");
            $("#final-invoice-msg-sent").modal("hide");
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

        // Enable DataTables with modern styling
        if ($.fn.DataTable) {
            if (!$.fn.DataTable.isDataTable('#table_proforma_invoice')) {
                $("#table_proforma_invoice").DataTable({
                    pageLength: 50,
                    deferRender: true,
                    lengthChange: false,
                    "dom": 'rt<"bottom">',
                    "language": {
                        "emptyTable": "No proforma invoices available",
                        "zeroRecords": "No matching proforma invoices found"
                    }
                });
            }
            if (!$.fn.DataTable.isDataTable('#table_final_invoice')) {
                $("#table_final_invoice").DataTable({
                    pageLength: 50,
                    deferRender: true,
                    lengthChange: false,
                    "dom": 'rt<"bottom">',
                    "language": {
                        "emptyTable": "No final invoices available",
                        "zeroRecords": "No matching final invoices found"
                    }
                });
            }
        }

        $('.finalInvoice').click(function () {
            var invoice = $(this).attr('data-id');
            var customer = $(this).attr('data-customer');
            var invoiceNo = $(this).attr('data-invoice');
            var url = 'finalInvoice.php'
            var form = $('<form action="' + url + '" method="post">' +
                    '<input type="hidden" name="invoice" value="' + invoice + '" />' +
                    '<input type="hidden" name="customer" value="' + customer + '" />' +
                    '<input type="hidden" name="invoiceNo" value="' + invoiceNo + '" />' +
                    '</form>');
            $('body').append(form);
            form.submit();
        });

        $('.filterFromDate, .filterToDate').change(function () {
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
        
        .invoice-number {
            transition: transform 0.3s ease;
        }
        
        .action-btn {
            transition: all 0.3s ease;
        }
    `).appendTo('head');
</script>


