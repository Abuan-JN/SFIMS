<?php
/**
 * View Attachments Module
 * 
 * Displays all files uploaded for a specific transaction.
 */

require_once '../config/database.php';
require_once '../config/app.php';

require_role();

$db = Database::getInstance();
$tx_id = (int) ($_GET['tx_id'] ?? 0);

if (!$tx_id) {
    redirect('inventory/transactions.php');
}

// Fetch transaction details
$stmt = $db->prepare("SELECT t.*, i.name as item_name FROM transactions t JOIN items i ON t.item_id = i.id WHERE t.id = ?");
$stmt->execute([$tx_id]);
$tx = $stmt->fetch();

if (!$tx) {
    set_flash_message('danger', 'Transaction not found.');
    redirect('inventory/transactions.php');
}

// Fetch attachments
$stmt = $db->prepare("SELECT * FROM attachments WHERE transaction_id = ?");
$stmt->execute([$tx_id]);
$attachments = $stmt->fetchAll();

$page_title = 'Transaction Attachments';
require_once '../partials/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Attachments</h1>
        <p class="page-subtitle">
            Transaction for <strong><?php echo h($tx['item_name']); ?></strong> on <?php echo date('M d, Y', strtotime($tx['date'])); ?>
        </p>
    </div>
    <div class="page-actions">
        <a href="../inventory/transactions.php" class="btn btn-outline-secondary">Back to Transactions</a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <?php if ($attachments): ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Filename</th>
                            <th>Type</th>
                            <th>Size</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($attachments as $att): ?>
                            <tr>
                                <td>
                                    <i class="bi bi-file-earmark-text me-2"></i>
                                    <?php echo h($att['original_filename']); ?>
                                </td>
                                <td><span class="badge bg-light text-dark border"><?php echo strtoupper($att['file_type']); ?></span></td>
                                <td><?php echo number_format($att['file_size'] / 1024, 2); ?> KB</td>
                                <td class="text-end">
                                    <a href="../uploads/<?php echo h($att['stored_filename']); ?>" 
                                       target="_blank" 
                                       class="btn btn-sm btn-primary">
                                       <i class="bi bi-download me-1"></i> Open File
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="bi bi-inbox"></i>
                <p class="empty-title">No attachments found</p>
                <p class="small mb-0">Files uploaded with this transaction will appear here.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../partials/footer.php'; ?>
