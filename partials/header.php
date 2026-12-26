<!DOCTYPE html>
<html lang="en" data-theme="dark" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? h($page_title) . ' · SFIMS' : 'SFIMS'; ?></title>

    <script>
        // Apply the saved theme before first paint to avoid a flash.
        (function () {
            var theme = localStorage.getItem('sfims-theme') || 'dark';
            document.documentElement.setAttribute('data-theme', theme);
            document.documentElement.setAttribute('data-bs-theme', theme);
        })();
    </script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="shortcut icon" href="<?php echo BASE_URL; ?>assets/img/plmunicon.jpg" type="image/jpg">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css?v=3">
</head>
<body>
<?php if (is_logged_in()): ?>
<?php
    $unreadCount = isset($db) ? (int)$db->query("SELECT COUNT(*) FROM audit_logs WHERE is_read = 0")->fetchColumn() : 0;
?>
<div class="app-container">

    <?php
    $current_page = $_SERVER['PHP_SELF'];
    // Shared active-state check for sidebar links.
    function is_active($path) {
        global $current_page;
        return strpos($current_page, $path) !== false ? 'active' : '';
    }
    ?>

    <aside class="sidebar">
        <a href="<?php echo BASE_URL; ?>dashboard.php" class="sidebar-brand text-decoration-none">
            <img src="<?php echo BASE_URL; ?>assets/img/logoplmun.png" alt="PLMun" class="brand-logo">
            <span class="brand-text">
                <span class="brand-name d-block">SFIMS</span>
                <span class="brand-sub d-block">PLMun &middot; SPMO</span>
            </span>
        </a>

        <div class="sidebar-body">
            <div class="sidebar-section"><span>Main</span></div>
            <nav class="sidebar-nav">
                <a href="<?php echo BASE_URL; ?>dashboard.php" class="sidebar-link <?php echo is_active('dashboard.php'); ?>" title="Dashboard">
                    <i class="bi bi-grid-1x2"></i> <span class="link-text">Dashboard</span>
                </a>
            </nav>

            <div class="sidebar-section"><span>Inventory</span></div>
            <nav class="sidebar-nav">
                <?php if ($_SESSION['role'] === 'Staff'): ?>
                <a href="<?php echo BASE_URL; ?>inventory/items.php" class="sidebar-link <?php echo is_active('inventory/items.php'); ?>" title="Items Masterlist">
                    <i class="bi bi-box-seam"></i> <span class="link-text">Items Masterlist</span>
                </a>
                <a href="<?php echo BASE_URL; ?>staff/items_add.php" class="sidebar-link <?php echo is_active('items_add.php'); ?>" title="Add New Item">
                    <i class="bi bi-plus-circle"></i> <span class="link-text">Add New Item</span>
                </a>
                <?php endif; ?>
                <?php if ($_SESSION['role'] === 'Admin'): ?>
                <a href="<?php echo BASE_URL; ?>admin/categories.php" class="sidebar-link <?php echo is_active('categories.php'); ?>" title="Categories">
                    <i class="bi bi-tags"></i> <span class="link-text">Categories</span>
                </a>
                <?php endif; ?>
                <a href="<?php echo BASE_URL; ?>inventory/sub_categories.php" class="sidebar-link <?php echo is_active('sub_categories.php'); ?>" title="Sub-Categories">
                    <i class="bi bi-tag"></i> <span class="link-text">Sub-Categories</span>
                </a>
            </nav>

            <?php if ($_SESSION['role'] === 'Staff'): ?>
            <div class="sidebar-section"><span>Operations</span></div>
            <nav class="sidebar-nav">
                <a href="<?php echo BASE_URL; ?>staff/receive.php" class="sidebar-link <?php echo is_active('receive.php'); ?>" title="Receive Stock">
                    <i class="bi bi-box-arrow-in-down"></i> <span class="link-text">Receive Stock</span>
                </a>
                <a href="<?php echo BASE_URL; ?>staff/disburse.php" class="sidebar-link <?php echo is_active('disburse.php'); ?>" title="Disburse Stock">
                    <i class="bi bi-box-arrow-up"></i> <span class="link-text">Disburse Stock</span>
                </a>
                <a href="<?php echo BASE_URL; ?>inventory/transactions.php" class="sidebar-link <?php echo is_active('transactions.php'); ?>" title="Transaction History">
                    <i class="bi bi-clock-history"></i> <span class="link-text">Transactions</span>
                </a>
            </nav>

            <div class="sidebar-section"><span>Asset Tracking</span></div>
            <nav class="sidebar-nav">
                <a href="<?php echo BASE_URL; ?>staff/dept_assets.php" class="sidebar-link <?php echo is_active('dept_assets.php'); ?>" title="Assets by Department">
                    <i class="bi bi-diagram-3"></i> <span class="link-text">By Department</span>
                </a>
                <a href="<?php echo BASE_URL; ?>staff/room_assets.php" class="sidebar-link <?php echo is_active('room_assets.php'); ?>" title="Assets by Room">
                    <i class="bi bi-door-open"></i> <span class="link-text">By Room</span>
                </a>
                <a href="<?php echo BASE_URL; ?>staff/condemned_assets.php" class="sidebar-link <?php echo is_active('condemned_assets.php'); ?>" title="Condemned Assets">
                    <i class="bi bi-archive"></i> <span class="link-text">Condemned Assets</span>
                </a>
                <a href="<?php echo BASE_URL; ?>inventory/barcode_lookup.php" class="sidebar-link <?php echo is_active('barcode_lookup.php'); ?>" title="Barcode Scanner">
                    <i class="bi bi-upc-scan"></i> <span class="link-text">Barcode Scanner</span>
                </a>
            </nav>

            <div class="sidebar-section"><span>Reports</span></div>
            <nav class="sidebar-nav">
                <a href="<?php echo BASE_URL; ?>reports/reports.php" class="sidebar-link <?php echo is_active('reports.php'); ?>" title="Generate Reports">
                    <i class="bi bi-file-earmark-bar-graph"></i> <span class="link-text">Generate Reports</span>
                </a>
            </nav>
            <?php endif; ?>

            <?php if ($_SESSION['role'] === 'Admin'): ?>
            <div class="sidebar-section"><span>Administration</span></div>
            <nav class="sidebar-nav">
                <a href="<?php echo BASE_URL; ?>admin/users.php" class="sidebar-link <?php echo is_active('users.php'); ?>" title="Users">
                    <i class="bi bi-people"></i> <span class="link-text">Users</span>
                </a>
                <a href="<?php echo BASE_URL; ?>admin/buildings.php" class="sidebar-link <?php echo is_active('buildings.php'); ?>" title="Buildings &amp; Rooms">
                    <i class="bi bi-building"></i> <span class="link-text">Buildings &amp; Rooms</span>
                </a>
                <a href="<?php echo BASE_URL; ?>admin/departments.php" class="sidebar-link <?php echo is_active('departments.php'); ?>" title="Departments">
                    <i class="bi bi-briefcase"></i> <span class="link-text">Departments</span>
                </a>
                <a href="<?php echo BASE_URL; ?>admin/audit_logs.php" class="sidebar-link <?php echo is_active('audit_logs.php'); ?>" title="Audit Logs">
                    <i class="bi bi-journal-text"></i> <span class="link-text">Audit Logs</span>
                </a>
            </nav>
            <?php endif; ?>
        </div>

        <div class="sidebar-footer">
            <a href="#" class="sidebar-link" data-bs-toggle="modal" data-bs-target="#helpModal" title="Help">
                <i class="bi bi-question-circle"></i> <span class="link-text">Help &amp; Glossary</span>
            </a>
        </div>
    </aside>

    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <div class="main-wrapper">
        <header class="topbar">
            <button class="icon-btn d-lg-none" id="sidebarMobileToggle" aria-label="Toggle navigation">
                <i class="bi bi-list"></i>
            </button>
            <button class="icon-btn d-none d-lg-inline-flex" id="sidebarToggleBtn" aria-label="Collapse sidebar">
                <i class="bi bi-layout-sidebar"></i>
            </button>

            <div class="d-flex align-items-center flex-grow-1">
                <div class="d-none d-md-block min-w-0">
                    <div class="topbar-title text-truncate"><?php echo isset($page_title) ? h($page_title) : 'Dashboard'; ?></div>
                    <div class="topbar-sub">Supply &amp; Facilities Inventory Management System</div>
                </div>
            </div>

            <div class="header-clock d-none d-md-block">
                <div class="clock-time" id="header-time"></div>
                <div class="clock-date" id="header-date"></div>
            </div>

            <a href="<?php echo BASE_URL; ?>inventory/barcode_lookup.php" class="btn btn-sm btn-outline-success d-none d-xl-inline-flex align-items-center ms-2">
                <i class="bi bi-upc-scan me-1"></i> Scan
            </a>

            <div class="dropdown ms-1">
                <button class="icon-btn" data-bs-toggle="dropdown" aria-label="Notifications" onclick="markAsRead()">
                    <i class="bi bi-bell"></i>
                    <span id="notif-red-dot" class="badge-dot <?php echo $unreadCount > 0 ? '' : 'd-none'; ?>"></span>
                </button>
                <div class="dropdown-menu dropdown-menu-end" style="width: 340px;">
                    <h6 class="dropdown-header px-2 py-2">Recent Activity</h6>
                    <div class="overflow-auto" style="max-height: 320px;">
                        <?php
                        if ($_SESSION['role'] === 'Staff' && isset($db)) {
                            $lowStockAlerts = $db->query("SELECT name, current_quantity, uom FROM items WHERE current_quantity <= threshold_quantity AND threshold_quantity > 0 ORDER BY current_quantity ASC LIMIT 3")->fetchAll();
                            foreach ($lowStockAlerts as $alert): ?>
                            <div class="notif-item px-3 py-2">
                                <div class="notif-text fw-semibold text-danger">
                                    <i class="bi bi-exclamation-triangle-fill me-1"></i>Low stock: <?php echo h($alert['name']); ?>
                                </div>
                                <div class="notif-time"><?php echo (int)$alert['current_quantity']; ?> <?php echo h($alert['uom']); ?> remaining &middot; replenishment needed</div>
                            </div>
                            <?php endforeach;
                        }
                        $recentLogs = isset($db) ? $db->query("SELECT description, timestamp FROM audit_logs ORDER BY timestamp DESC LIMIT 8")->fetchAll() : [];
                        foreach ($recentLogs as $log): ?>
                        <div class="notif-item px-3 py-2">
                            <div class="notif-text"><?php echo h($log['description']); ?></div>
                            <div class="notif-time"><?php echo date('M d, h:i A', strtotime($log['timestamp'])); ?></div>
                        </div>
                        <?php endforeach; ?>
                        <?php if (empty($recentLogs)): ?>
                        <div class="px-3 py-3 text-center notif-time">No recent activity.</div>
                        <?php endif; ?>
                    </div>
                    <?php if ($_SESSION['role'] === 'Admin'): ?>
                    <div class="border-top pt-2 mt-1 text-center">
                        <a href="<?php echo BASE_URL; ?>admin/audit_logs.php" class="small fw-semibold text-decoration-none">View all logs</a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="dropdown border-start ps-2 ms-1">
                <button class="btn btn-link nav-link dropdown-toggle d-flex align-items-center text-decoration-none p-0 ps-1" data-bs-toggle="dropdown">
                    <span class="avatar-initials me-2"><?php echo strtoupper(substr($_SESSION['full_name'], 0, 1)); ?></span>
                    <span class="d-none d-sm-inline fw-semibold small"><?php echo h($_SESSION['full_name']); ?></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li class="px-2 pb-1">
                        <div class="d-flex justify-content-between align-items-center px-2 py-2">
                            <span class="small fw-semibold"><i class="bi bi-circle-half me-2"></i>Dark mode</span>
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" id="darkModeToggle" role="switch" aria-label="Toggle dark mode">
                            </div>
                        </div>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>auth/profile.php"><i class="bi bi-person-gear"></i> Account Settings</a></li>
                    <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>credits.php"><i class="bi bi-info-circle"></i> About SFIMS</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="<?php echo BASE_URL; ?>auth/logout.php"><i class="bi bi-box-arrow-right"></i> Sign Out</a></li>
                </ul>
            </div>
        </header>

        <main class="main-content">
            <?php if (strpos($current_page, 'dashboard.php') === false):
                $page_title_display = isset($page_title) ? $page_title : 'Page';
                $section = 'Main';
                if (strpos($current_page, 'inventory/') !== false || strpos($current_page, 'items_add.php') !== false || strpos($current_page, 'items_edit.php') !== false) {
                    $section = (strpos($current_page, 'transactions.php') !== false) ? 'Operations' : 'Inventory';
                } elseif (strpos($current_page, 'staff/receive.php') !== false || strpos($current_page, 'staff/disburse.php') !== false || strpos($current_page, 'import_') !== false) {
                    $section = 'Operations';
                } elseif (strpos($current_page, '_assets.php') !== false) {
                    $section = 'Asset Tracking';
                } elseif (strpos($current_page, 'reports.php') !== false) {
                    $section = 'Reports';
                } elseif (strpos($current_page, 'profile.php') !== false) {
                    $section = 'Account';
                } elseif (strpos($current_page, 'admin/') !== false) {
                    $section = 'Administration';
                } elseif (strpos($current_page, 'credits.php') !== false) {
                    $section = 'About';
                }
            ?>
            <nav aria-label="Breadcrumb" class="breadcrumb-chip">
                <a href="<?php echo BASE_URL; ?>dashboard.php"><i class="bi bi-house-door"></i> Home</a>
                <i class="bi bi-chevron-right" style="font-size: 0.6rem;"></i>
                <span><?php echo h($section); ?></span>
                <i class="bi bi-chevron-right" style="font-size: 0.6rem;"></i>
                <span class="current"><?php echo h($page_title_display); ?></span>
            </nav>
            <?php endif; ?>

            <?php display_flash_message(); ?>
<?php endif; ?>
