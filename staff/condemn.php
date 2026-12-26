<?php
/**
 * Condemn a Fixed Asset instance (service or disposal).
 */

require_once '../config/database.php';
require_once '../config/app.php';

require_role('Staff');

$db = Database::getInstance();
$id = (int)($_GET['id'] ?? 0); // Instance ID

if (!$id) redirect('inventory/items.php');

// Load the instance.
$stmt = $db->prepare("SELECT ii.*, i.name as item_name, b.barcode_value, d.name as dept_name, r.name as room_name 
                      FROM item_instances ii 
                      JOIN items i ON ii.item_id = i.id 
                      JOIN barcodes b ON ii.barcode_id = b.id 
                      LEFT JOIN departments d ON ii.assigned_department_id = d.id 
                      LEFT JOIN rooms r ON ii.room_id = r.id 
                      WHERE ii.id = ?");
$stmt->execute([$id]);
$instance = $stmt->fetch();

if (!$instance) redirect('inventory/items.php');

// Process condemnation.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status']; // 'condemned-serviced' or 'condemned-trash'
    $remarks = trim($_POST['remarks'] ?? '');

    try {
        $db->beginTransaction();

        // Update status and clear assignments.
        $stmt = $db->prepare("UPDATE item_instances SET status = ?, assigned_department_id = NULL, room_id = NULL, assigned_person = NULL, contact_number = NULL WHERE id = ?");
        $stmt->execute([$status, $id]);

        // Include the previous location in remarks.
        $prev_location = 'Warehouse';
        if ($instance['dept_name']) {
            $prev_location = $instance['dept_name'];
            if ($instance['room_name']) $prev_location .= ' - ' . $instance['room_name'];
        }
        $full_remarks = "Status: $status. Prev Loc: $prev_location. $remarks";

        // Record the CONDEMN transaction.
        $stmt = $db->prepare("INSERT INTO transactions (item_id, instance_id, type, quantity, date, remarks, performed_by) VALUES (?, ?, 'CONDEMN', 1, ?, ?, ?)");
        $stmt->execute([$instance['item_id'], $id, date('Y-m-d'), $full_remarks, $_SESSION['user_id']]);

        // Decrement stock only for in-stock units; issued ones were already deducted.
        if ($instance['status'] === 'in-stock') {
            $stmt = $db->prepare("UPDATE items SET current_quantity = current_quantity - 1 WHERE id = ?");
            $stmt->execute([$instance['item_id']]);
        }

        // Audit log.
        $logStmt = $db->prepare("INSERT INTO audit_logs (user_id, action_type, entity_name, entity_id, description) VALUES (?, 'CONDEMN', 'Asset', ?, ?)");
        $logStmt->execute([$_SESSION['user_id'], $id, "Condemned asset (BC: " . $instance['barcode_value'] . ") with status: $status"]);

// Commit.
        $db->commit();
        set_flash_message('success', 'Asset condemned successfully.');
        redirect('inventory/item_details.php?id=' . $instance['item_id']);
    } catch (Exception $e) {
        // Roll back on failure.
        $db->rollBack();
        error_log("Condemnation Error: " . $e->getMessage());
        set_flash_message('danger', 'An error occurred while processing the condemnation. Please try again.');
        redirect('../inventory/item_details.php?id=' . $instance['item_id']);
    }
}

$page_title = 'Condemn Asset';
require_once '../partials/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Condemn Asset</h1>
        <p class="page-subtitle">Barcode: <span class="mono"><?php echo h($instance['barcode_value']); ?></span></p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body p-4">
                <div class="alert alert-warning small">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> Condemning removes this unit from active inventory and clears its assignments. This action cannot be undone.
                </div>

                <p>Asset: <strong><?php echo h($instance['item_name']); ?></strong></p>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Condemnation Category</label>
                        <select name="status" class="form-select" required>
                            <option value="condemned-serviced">For Servicing (Repairable)</option>
                            <option value="condemned-trash">Trash (Non-Repairable)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Reason / Remarks</label>
                        <textarea name="remarks" class="form-control" rows="3" placeholder="Describe why this asset is being condemned..."></textarea>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-danger">Confirm Condemnation</button>
                        <a href="../inventory/item_details.php?id=<?php echo $instance['item_id']; ?>" class="btn btn-light border">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../partials/footer.php'; ?>
