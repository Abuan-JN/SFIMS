<?php
/**
 * User account management.
 */

require_once '../config/database.php';
require_once '../config/app.php';

require_role('Admin');

$db = Database::getInstance();
$error = '';
$success = '';

// process user actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && isset($_POST['id'])) {
    verify_csrf_token($_POST['csrf_token'] ?? '');

    $id = (int) $_POST['id'];
    $action = $_POST['action'];
    $newStatus = '';

    if ($action === 'activate')
        $newStatus = 'active';
    if ($action === 'deactivate')
        $newStatus = 'deactivated';

    if ($action === 'delete') {
        $stmt = $db->prepare("DELETE FROM users WHERE id = ? AND id != ?");
        if ($stmt->execute([$id, $_SESSION['user_id']])) {
            $success = "User deleted successfully.";
            $logStmt = $db->prepare("INSERT INTO audit_logs (user_id, action_type, entity_name, entity_id, description) VALUES (?, 'USER_DELETE', 'User', ?, ?)");
            $logStmt->execute([$_SESSION['user_id'], $id, "Deleted user account ID $id"]);
        } else {
            $error = "Failed to delete user.";
        }
    }

    if ($newStatus) {
        $stmt = $db->prepare("UPDATE users SET status = ? WHERE id = ? AND id != ?");
        if ($stmt->execute([$newStatus, $id, $_SESSION['user_id']])) {
            $success = "User status updated successfully.";
            $logStmt = $db->prepare("INSERT INTO audit_logs (user_id, action_type, entity_name, entity_id, description) VALUES (?, 'USER_UPDATE', 'User', ?, ?)");
            $logStmt->execute([$_SESSION['user_id'], $id, "Updated user status to $newStatus for ID $id"]);
        } else {
            $error = "Failed to update user status.";
        }
    }
    if ($action === 'change_role' && isset($_POST['role'])) {
        $newRole = $_POST['role'];
        if (in_array($newRole, ['Admin', 'Staff'])) {
            $stmt = $db->prepare("UPDATE users SET role = ? WHERE id = ? AND id != ?");
            if ($stmt->execute([$newRole, $id, $_SESSION['user_id']])) {
                $success = "User role updated to $newRole successfully.";
                $logStmt = $db->prepare("INSERT INTO audit_logs (user_id, action_type, entity_name, entity_id, description) VALUES (?, 'USER_UPDATE', 'User', ?, ?)");
                $logStmt->execute([$_SESSION['user_id'], $id, "Changed role to $newRole for user account ID $id"]);
            } else {
                $error = "Failed to update user role.";
            }
        }
    }
}

$statusFilter = $_GET['status'] ?? '';
$sql = "SELECT * FROM users WHERE id != ?";
$params = [$_SESSION['user_id']];

if ($statusFilter) {
    $sql .= " AND status = ?";
    $params[] = $statusFilter;
}

$sql .= " ORDER BY created_at DESC";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$users = $stmt->fetchAll();

$page_title = 'User Management';
require_once '../partials/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">User Management</h1>
        <p class="page-subtitle">Manage system access and account statuses.</p>
    </div>
    <div class="page-actions">
        <div class="btn-group">
            <a href="users.php" class="btn btn-outline-secondary <?php echo !$statusFilter ? 'active' : ''; ?>">All</a>
            <a href="users.php?status=pending"
                class="btn btn-outline-secondary <?php echo $statusFilter === 'pending' ? 'active' : ''; ?>">Pending</a>
            <a href="users.php?status=active"
                class="btn btn-outline-secondary <?php echo $statusFilter === 'active' ? 'active' : ''; ?>">Active</a>
            <a href="users.php?status=deactivated"
                class="btn btn-outline-secondary <?php echo $statusFilter === 'deactivated' ? 'active' : ''; ?>">Deactivated</a>
        </div>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Full Name</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Registered</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($users): ?>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td class="ps-4 fw-semibold">
                                <?php echo h($user['full_name']); ?>
                            </td>
                            <td>
                                <?php echo h($user['username']); ?>
                            </td>
                            <td><span class="badge bg-success-subtle text-success">
                                    <?php echo h($user['role']); ?>
                                </span></td>
                            <td>
                                <?php if ($user['status'] === 'active'): ?>
                                    <span class="badge bg-success">Active</span>
                                <?php elseif ($user['status'] === 'pending'): ?>
                                    <span class="badge bg-warning text-dark">Pending</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Deactivated</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php echo date('M d, Y', strtotime($user['created_at'])); ?>
                            </td>
                            <td class="text-end pe-4">
                                <form method="POST" action="users.php?status=<?php echo h($statusFilter); ?>" class="d-inline">
                                    <?php csrf_field(); ?>
                                    <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                                    <div class="btn-group">
                                        <?php if ($user['status'] !== 'active'): ?>
                                            <button type="submit" name="action" value="activate" class="btn btn-sm btn-outline-success" title="Activate Account">
                                                <i class="bi bi-check-circle"></i> <span class="d-none d-lg-inline">Activate</span>
                                            </button>
                                        <?php else: ?>
                                            <button type="submit" name="action" value="deactivate" class="btn btn-sm btn-outline-secondary" title="Deactivate Account">
                                                <i class="bi bi-slash-circle"></i> <span class="d-none d-lg-inline">Deactivate</span>
                                            </button>
                                        <?php endif; ?>

                                        <?php if ($user['role'] === 'Staff'): ?>
                                            <button type="submit" name="action" value="change_role" class="btn btn-sm btn-outline-primary" onclick="return confirm('Promote this user to Admin?')" title="Make Admin">
                                                <i class="bi bi-shield-check"></i> <span class="d-none d-lg-inline">Role</span>
                                            </button>
                                            <input type="hidden" name="role" value="Admin">
                                        <?php else: ?>
                                            <button type="submit" name="action" value="change_role" class="btn btn-sm btn-outline-primary" onclick="return confirm('Demote this admin to Staff?')" title="Make Staff">
                                                <i class="bi bi-person"></i> <span class="d-none d-lg-inline">Role</span>
                                            </button>
                                            <input type="hidden" name="role" value="Staff">
                                        <?php endif; ?>

                                        <button type="submit" name="action" value="delete" class="btn btn-sm btn-outline-danger" onclick="return confirm('Permanently delete this user? This cannot be undone.')" title="Delete Account">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6"><div class="empty-state">
                            <i class="bi bi-people"></i>
                            <p class="empty-title">No users found</p>
                            <p class="small mb-0"><?php echo $statusFilter ? "No '$statusFilter' users found." : 'No users have been registered yet.'; ?></p>
                        </div></td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../partials/footer.php'; ?>
