<?php
session_start();
include 'dbConnect.php';
date_default_timezone_set('Asia/Kolkata');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$submission = null;
$error = '';

// Handle delete action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_app') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    if ($id > 0) {
        try {
            $stmt = $db->prepare("DELETE FROM information_updation_forms WHERE id = :id");
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            header('Location: applicationReceived.php?deleted=1');
            exit;
        } catch (Exception $e) {
            $error = "Error deleting submission: " . $e->getMessage();
        }
    }
}

// Fetch submission details
if ($id > 0 && isset($db)) {
    try {
        $stmt = $db->prepare("SELECT * FROM information_updation_forms WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $submission = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Mark as read
        if ($submission && isset($submission['read_flag']) && (int)$submission['read_flag'] === 0) {
            $markRead = $db->prepare("UPDATE information_updation_forms SET read_flag = 1 WHERE id = :id");
            $markRead->bindParam(':id', $id, PDO::PARAM_INT);
            $markRead->execute();
        }
    } catch (Exception $e) {
        $error = "Error fetching submission: " . $e->getMessage();
    }
}

include 'header.php';
?>

<style>
.info-update-view-wrapper {
    max-width: 1000px;
    margin: 20px auto;
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
}

.info-update-view-card {
    background: #ffffff;
    border-radius: 14px;
    box-shadow: 0 14px 35px rgba(15, 23, 42, 0.10);
    padding: 25px 30px;
    border: 1px solid #e5e7eb;
    border-top: 4px solid #2563eb;
}

.info-update-view-header {
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    color: #ffffff;
    padding: 20px 25px;
    border-radius: 8px;
    margin-bottom: 25px;
}

.info-update-view-header h3 {
    margin: 0 0 10px 0;
    font-size: 24px;
    font-weight: 600;
}

.info-update-view-meta {
    display: flex;
    gap: 20px;
    font-size: 13px;
    opacity: 0.95;
}

.info-update-view-meta span {
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.info-update-view-section {
    border: 1px solid #dbeafe;
    padding: 20px;
    margin-bottom: 20px;
    border-radius: 8px;
    background: #eff6ff;
}

.info-update-view-section h4 {
    margin-top: 0;
    color: #1d4ed8;
    font-size: 18px;
    font-weight: 600;
    border-bottom: 2px solid #2563eb;
    padding-bottom: 10px;
    margin-bottom: 20px;
}

.info-update-view-field {
    margin-bottom: 15px;
    display: flex;
    gap: 10px;
}

.info-update-view-field label {
    font-weight: 600;
    color: #1e40af;
    min-width: 200px;
}

.info-update-view-field span {
    color: #1f2937;
}

.info-update-view-change {
    margin-bottom: 20px;
    padding: 15px;
    border-radius: 8px;
    background: #ffffff;
    border: 1px solid #e5e7eb;
}

.change-indicator {
    font-weight: 600;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.change-indicator.yes {
    color: #1e40af;
}

.change-indicator.yes .fa {
    color: #2563eb;
}

.change-indicator.no {
    color: #6b7280;
}

.change-indicator.no .fa {
    color: #9ca3af;
}

.change-details {
    padding: 12px;
    background: #f9fafb;
    border-left: 3px solid #2563eb;
    border-radius: 4px;
    color: #374151;
    line-height: 1.6;
}

.info-update-view-actions {
    display: flex;
    gap: 15px;
    justify-content: center;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 2px solid #e5e7eb;
}

.btn-back {
    background: #6b7280;
    color: #ffffff;
    border: none;
    padding: 10px 25px;
    font-size: 14px;
    font-weight: 600;
    border-radius: 8px;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
}

.btn-back:hover {
    background: #4b5563;
    color: #ffffff;
    text-decoration: none;
    transform: translateY(-2px);
}

.btn-download {
    background: #2563eb;
    color: #ffffff;
    border: none;
    padding: 10px 25px;
    font-size: 14px;
    font-weight: 600;
    border-radius: 8px;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
}

.btn-download:hover {
    background: #1d4ed8;
    color: #ffffff;
    text-decoration: none;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(37, 99, 235, 0.4);
}

.btn-delete {
    background: #dc2626;
    color: #ffffff;
    border: none;
    padding: 10px 25px;
    font-size: 14px;
    font-weight: 600;
    border-radius: 8px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
}

.btn-delete:hover {
    background: #b91c1c;
    transform: translateY(-2px);
}

@media (max-width: 768px) {
    .info-update-view-wrapper {
        margin: 10px;
    }
    
    .info-update-view-card {
        padding: 15px 20px;
    }
    
    .info-update-view-field {
        flex-direction: column;
        gap: 5px;
    }
    
    .info-update-view-field label {
        min-width: auto;
    }
}
</style>

<div id="wrapper" class="active">
    <div id="page-content-wrapper">
        <div class="page-content inset">
            <div class="info-update-view-wrapper">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger">
                        <strong>Error:</strong> <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($submission): ?>
                    <div class="info-update-view-card">
                        <div class="info-update-view-header">
                            <h3><i class="fa fa-refresh"></i> Information Updation Form Submission</h3>
                            <div class="info-update-view-meta">
                                <span>
                                    <i class="fa fa-calendar"></i>
                                    <?php 
                                    try {
                                        $dt = new DateTimeImmutable($submission['created_at'], new DateTimeZone('Asia/Kolkata'));
                                        echo $dt->format('d M Y, h:i A');
                                    } catch (Exception $e) {
                                        echo htmlspecialchars($submission['created_at'], ENT_QUOTES, 'UTF-8');
                                    }
                                    ?>
                                </span>
                                <span><i class="fa fa-hashtag"></i> ID: <?php echo (int)$submission['id']; ?></span>
                            </div>
                        </div>
                        
                        <!-- Organization Details Section -->
                        <div class="info-update-view-section">
                            <h4><i class="fa fa-building"></i> Organization Details</h4>
                            <div class="info-update-view-field">
                                <label>Organization Name:</label>
                                <span><?php echo htmlspecialchars($submission['org_name'], ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>
                            <div class="info-update-view-field">
                                <label>Certificate Number:</label>
                                <span><?php echo htmlspecialchars($submission['certificate_number'], ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>
                            <div class="info-update-view-field">
                                <label>Contact Person:</label>
                                <span><?php echo htmlspecialchars($submission['contact_person'], ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>
                            <div class="info-update-view-field">
                                <label>Designation:</label>
                                <span><?php echo htmlspecialchars($submission['contact_designation'], ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>
                            <div class="info-update-view-field">
                                <label>Phone:</label>
                                <span><?php echo htmlspecialchars($submission['phone'], ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>
                            <div class="info-update-view-field">
                                <label>Email:</label>
                                <span><?php echo htmlspecialchars($submission['email'], ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>
                        </div>
                        
                        <!-- Changes Section -->
                        <div class="info-update-view-section">
                            <h4><i class="fa fa-edit"></i> Reported Changes</h4>
                            <?php
                            $changes = [
                                ['label' => 'Company Name', 'change' => 'company_name_change', 'details' => 'company_name_details'],
                                ['label' => 'Organization Ownership', 'change' => 'ownership_change', 'details' => 'ownership_details'],
                                ['label' => 'Legal Status', 'change' => 'legal_status_change', 'details' => 'legal_status_details'],
                                ['label' => 'Address/Location', 'change' => 'address_change', 'details' => 'address_details'],
                                ['label' => 'Site Addition', 'change' => 'site_addition_change', 'details' => 'site_addition_details'],
                                ['label' => 'Office/Communication Address', 'change' => 'office_address_change', 'details' => 'office_address_details'],
                                ['label' => 'Telephone/Mobile', 'change' => 'phone_change', 'details' => 'phone_change_details'],
                                ['label' => 'Email/Website', 'change' => 'email_change', 'details' => 'email_change_details'],
                                ['label' => 'Contact Person', 'change' => 'contact_person_change', 'details' => 'contact_person_change_details'],
                                ['label' => 'Certified Activity/Scope', 'change' => 'activity_change', 'details' => 'activity_details'],
                                ['label' => 'Number of Employees', 'change' => 'employee_change', 'details' => 'employee_details']
                            ];
                            
                            foreach ($changes as $change) {
                                if ($submission[$change['change']] === 'Yes') {
                                    ?>
                                    <div class="info-update-view-change">
                                        <div class="change-indicator yes">
                                            <i class="fa fa-check-circle"></i> <?php echo $change['label']; ?> - Changed
                                        </div>
                                        <div class="change-details">
                                            <?php echo nl2br(htmlspecialchars($submission[$change['details']], ENT_QUOTES, 'UTF-8')); ?>
                                        </div>
                                    </div>
                                    <?php
                                } else {
                                    ?>
                                    <div class="info-update-view-change">
                                        <div class="change-indicator no">
                                            <i class="fa fa-times-circle"></i> <?php echo $change['label']; ?> - No Change
                                        </div>
                                    </div>
                                    <?php
                                }
                            }
                            ?>
                        </div>
                        
                        <!-- Consultancy Services Section -->
                        <div class="info-update-view-section">
                            <h4><i class="fa fa-question-circle"></i> Consultancy Services</h4>
                            <?php if ($submission['consultancy_services'] === 'Yes'): ?>
                                <div class="info-update-view-change">
                                    <div class="change-indicator yes">
                                        <i class="fa fa-check-circle"></i> Consultancy services or in-house training performed
                                    </div>
                                    <div class="change-details">
                                        <?php echo nl2br(htmlspecialchars($submission['consultancy_details'], ENT_QUOTES, 'UTF-8')); ?>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="info-update-view-change">
                                    <div class="change-indicator no">
                                        <i class="fa fa-times-circle"></i> No consultancy services or in-house training performed
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Signature Section -->
                        <div class="info-update-view-section">
                            <h4><i class="fa fa-pencil"></i> Signature & Declaration</h4>
                            <div class="info-update-view-field">
                                <label>Name:</label>
                                <span><?php echo htmlspecialchars($submission['sign_name'], ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>
                            <div class="info-update-view-field">
                                <label>Designation:</label>
                                <span><?php echo htmlspecialchars($submission['sign_designation'], ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>
                            <div class="info-update-view-field">
                                <label>Date:</label>
                                <span><?php echo htmlspecialchars($submission['sign_date'], ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>
                            <?php if (!empty($submission['signature_image'])): ?>
                                <div class="info-update-view-field" style="margin-top: 20px;">
                                    <label>Signature:</label>
                                    <div>
                                        <?php 
                                        $signature_path = htmlspecialchars($submission['signature_image'], ENT_QUOTES, 'UTF-8');
                                        $file_extension = strtolower(pathinfo($signature_path, PATHINFO_EXTENSION));
                                        
                                        if ($file_extension === 'pdf'): ?>
                                            <a href="<?php echo $signature_path; ?>" target="_blank" style="display: inline-flex; align-items: center; gap: 8px; padding: 10px 15px; background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 6px; color: #166534; text-decoration: none;">
                                                <i class="fa fa-file-pdf-o" style="font-size: 24px;"></i>
                                                <span>View Signature PDF</span>
                                            </a>
                                        <?php else: ?>
                                            <div style="border: 2px solid #bbf7d0; border-radius: 8px; padding: 10px; background: #ffffff; display: inline-block;">
                                                <img src="<?php echo $signature_path; ?>" alt="Signature" style="max-width: 300px; max-height: 150px; display: block;">
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Actions -->
                        <div class="info-update-view-actions">
                            <a href="applicationReceived.php" class="btn-back">
                                <i class="fa fa-arrow-left"></i> Back to List
                            </a>
                            <a href="info_updation_pdf.php?id=<?php echo (int)$submission['id']; ?>" target="_blank" class="btn-download">
                                <i class="fa fa-file-pdf-o"></i> Download PDF
                            </a>
                            <form method="post" style="display: inline; margin: 0;" onsubmit="return confirm('Are you sure you want to delete this submission? This action cannot be undone.');">
                                <input type="hidden" name="action" value="delete_app">
                                <input type="hidden" name="id" value="<?php echo (int)$submission['id']; ?>">
                                <button type="submit" class="btn-delete">
                                    <i class="fa fa-trash"></i> Delete Submission
                                </button>
                            </form>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning">
                        <strong>Not Found:</strong> The requested information updation form submission could not be found.
                        <br><br>
                        <a href="applicationReceived.php" class="btn btn-default">
                            <i class="fa fa-arrow-left"></i> Back to List
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
