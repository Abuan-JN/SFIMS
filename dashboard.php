<?php
/**
 * Dashboard — SFIMS entry page after login.
 * Shows role-appropriate summary statistics and quick actions.
 */

require_once 'config/database.php';
require_once 'config/app.php';

require_role();

$db = Database::getInstance();
$stats = [
    'total_items'   => $db->query("SELECT COUNT(*) FROM items")->fetchColumn(),
    'low_stock'     => $db->query("SELECT COUNT(*) FROM items WHERE current_quantity <= threshold_quantity AND threshold_quantity > 0")->fetchColumn(),
    'dept_count'    => $db->query("SELECT COUNT(*) FROM departments")->fetchColumn(),
    'cat_count'     => $db->query("SELECT COUNT(*) FROM categories")->fetchColumn(),
    'sub_cat_count' => $db->query("SELECT COUNT(*) FROM sub_categories")->fetchColumn(),
    'user_count'    => $db->query("SELECT COUNT(*) FROM users")->fetchColumn(),
    'pending_users' => $db->query("SELECT COUNT(*) FROM users WHERE status = 'pending'")->fetchColumn(),
    'building_count'=> $db->query("SELECT COUNT(*) FROM buildings")->fetchColumn()
];

// Top low-stock items for the staff alert panel.
$low_stock_details = [];
if ($_SESSION['role'] === 'Staff' && $stats['low_stock'] > 0) {
    $low_stock_details = $db->query(
        "SELECT name, current_quantity, threshold_quantity, uom
         FROM items
         WHERE current_quantity <= threshold_quantity AND threshold_quantity > 0
         ORDER BY current_quantity ASC
         LIMIT 5"
    )->fetchAll();
}

$page_title = 'Dashboard';
require_once 'partials/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Dashboard</h1>
        <p class="page-subtitle">
            <?php echo h($_SESSION['full_name']); ?> &middot; <?php echo h($_SESSION['role']); ?> access
        </p>
    </div>
</div>

<?php if ($_SESSION['role'] === 'Admin'): ?>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card stat-card">
            <div class="stat-top">
                <p class="stat-label">Registered Users</p>
                <span class="stat-icon"><i class="bi bi-people"></i></span>
            </div>
            <div class="stat-value"><?php echo number_format($stats['user_count']); ?></div>
            <div class="stat-meta"><?php echo $stats['pending_users']; ?> awaiting approval</div>
            <a href="admin/users.php" class="stat-link">Manage users <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card">
            <div class="stat-top">
                <p class="stat-label">Facilities</p>
                <span class="stat-icon"><i class="bi bi-building"></i></span>
            </div>
            <div class="stat-value"><?php echo number_format($stats['building_count']); ?></div>
            <div class="stat-meta">Buildings on record</div>
            <a href="admin/buildings.php" class="stat-link">Manage facilities <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card">
            <div class="stat-top">
                <p class="stat-label">Departments</p>
                <span class="stat-icon"><i class="bi bi-briefcase"></i></span>
            </div>
            <div class="stat-value"><?php echo number_format($stats['dept_count']); ?></div>
            <div class="stat-meta">Active units</div>
            <a href="admin/departments.php" class="stat-link">Manage departments <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card">
            <div class="stat-top">
                <p class="stat-label">Sub-Categories</p>
                <span class="stat-icon"><i class="bi bi-tags"></i></span>
            </div>
            <div class="stat-value"><?php echo number_format($stats['sub_cat_count']); ?></div>
            <div class="stat-meta">Across <?php echo $stats['cat_count']; ?> categories</div>
            <a href="inventory/sub_categories.php" class="stat-link">Manage categories <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-6 col-md-3">
        <a href="<?php echo BASE_URL; ?>admin/users.php" class="action-tile">
            <span class="tile-icon"><i class="bi bi-person-gear"></i></span>
            <span class="tile-label">Users</span>
            <span class="tile-hint">Approvals &amp; roles</span>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="<?php echo BASE_URL; ?>admin/categories.php" class="action-tile">
            <span class="tile-icon"><i class="bi bi-tags"></i></span>
            <span class="tile-label">Categories</span>
            <span class="tile-hint">Item classification</span>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="<?php echo BASE_URL; ?>admin/buildings.php" class="action-tile">
            <span class="tile-icon"><i class="bi bi-building-add"></i></span>
            <span class="tile-label">Facilities</span>
            <span class="tile-hint">Buildings &amp; rooms</span>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="<?php echo BASE_URL; ?>admin/departments.php" class="action-tile">
            <span class="tile-icon"><i class="bi bi-briefcase"></i></span>
            <span class="tile-label">Departments</span>
            <span class="tile-hint">Offices &amp; colleges</span>
        </a>
    </div>
</div>

<?php else: ?>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card stat-card">
            <div class="stat-top">
                <p class="stat-label">Total Items</p>
                <span class="stat-icon"><i class="bi bi-box-seam"></i></span>
            </div>
            <div class="stat-value"><?php echo number_format($stats['total_items']); ?></div>
            <div class="stat-meta">Catalogued items</div>
            <a href="inventory/items.php" class="stat-link">View inventory <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card is-alert">
            <div class="stat-top">
                <p class="stat-label">Low Stock</p>
                <span class="stat-icon"><i class="bi bi-exclamation-triangle"></i></span>
            </div>
            <div class="stat-value"><?php echo number_format($stats['low_stock']); ?></div>
            <div class="stat-meta">At or below threshold</div>
            <a href="reports/reports.php?low_stock=1" class="stat-link">View stock alerts <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card">
            <div class="stat-top">
                <p class="stat-label">Sub-Categories</p>
                <span class="stat-icon"><i class="bi bi-tags"></i></span>
            </div>
            <div class="stat-value"><?php echo number_format($stats['sub_cat_count']); ?></div>
            <div class="stat-meta">Across <?php echo $stats['cat_count']; ?> categories</div>
            <a href="inventory/sub_categories.php" class="stat-link">Manage categories <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card">
            <div class="stat-top">
                <p class="stat-label">Departments</p>
                <span class="stat-icon"><i class="bi bi-briefcase"></i></span>
            </div>
            <div class="stat-value"><?php echo number_format($stats['dept_count']); ?></div>
            <div class="stat-meta">Active units</div>
            <a href="admin/departments.php" class="stat-link">Manage departments <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
</div>

<?php if (!empty($low_stock_details)): ?>
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-exclamation-triangle-fill text-danger me-2"></i>Low Stock Alerts</span>
        <a href="reports/reports.php?low_stock=1" class="btn btn-sm btn-outline-danger">View full report</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th class="ps-4">Item</th>
                    <th>Status</th>
                    <th>Current Level</th>
                    <th>Threshold</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($low_stock_details as $ls): ?>
                <tr>
                    <td class="ps-4 fw-semibold"><?php echo h($ls['name']); ?></td>
                    <td>
                        <?php if ($ls['current_quantity'] == 0): ?>
                            <span class="badge bg-danger">Out of Stock</span>
                        <?php else: ?>
                            <span class="badge bg-warning text-dark">Low Stock</span>
                        <?php endif; ?>
                    </td>
                    <td class="fw-bold text-danger"><?php echo number_format($ls['current_quantity']); ?> <small class="fw-normal text-muted"><?php echo h($ls['uom']); ?></small></td>
                    <td class="text-muted"><?php echo number_format($ls['threshold_quantity']); ?> <?php echo h($ls['uom']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<div class="row g-3">
    <div class="col-6 col-md-3">
        <a href="<?php echo BASE_URL; ?>staff/receive.php" class="action-tile">
            <span class="tile-icon"><i class="bi bi-box-arrow-in-down"></i></span>
            <span class="tile-label">Receive Stock</span>
            <span class="tile-hint">Log incoming items</span>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="<?php echo BASE_URL; ?>staff/disburse.php" class="action-tile">
            <span class="tile-icon"><i class="bi bi-box-arrow-up"></i></span>
            <span class="tile-label">Disburse Stock</span>
            <span class="tile-hint">Issue items out</span>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="<?php echo BASE_URL; ?>staff/items_add.php" class="action-tile">
            <span class="tile-icon"><i class="bi bi-plus-circle"></i></span>
            <span class="tile-label">Add New Item</span>
            <span class="tile-hint">Register to catalog</span>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="<?php echo BASE_URL; ?>inventory/items.php" class="action-tile">
            <span class="tile-icon"><i class="bi bi-search"></i></span>
            <span class="tile-label">View Inventory</span>
            <span class="tile-hint">Browse all items</span>
        </a>
    </div>
</div>

<?php endif; ?>

<?php require_once 'partials/footer.php'; ?>
