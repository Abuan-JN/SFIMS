<?php
/**
 * Department management: units that receive and own assets.
 */

require_once '../config/database.php';
require_once '../config/app.php';

require_role();

$db = Database::getInstance();
$error = '';
$success = '';

// add department
if ($_SESSION['role'] === 'Admin' && isset($_POST['add_department'])) {
    verify_csrf_token($_POST['csrf_token'] ?? '');

    $name = trim($_POST['name']);
    if ($name) {
        try {
            $stmt = $db->prepare("INSERT INTO departments (name) VALUES (?)");
            $stmt->execute([$name]);
            set_flash_message('success', 'Department added successfully.');
            redirect('admin/departments.php');
        } catch (PDOException $e) {
            $error = "Error: " . $e->getMessage();
        }
    }
}

// delete department
if ($_SESSION['role'] === 'Admin' && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    verify_csrf_token($_POST['csrf_token'] ?? '');

    $id = (int)$_POST['delete'];
    try {
        // deletion fails while issued items still reference the department
        $stmt = $db->prepare("DELETE FROM departments WHERE id = ?");
        $stmt->execute([$id]);
        set_flash_message('success', 'Department deleted successfully.');
        redirect('admin/departments.php');
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}

$departments = $db->query("SELECT * FROM departments ORDER BY name ASC")->fetchAll();
$page_title = 'Departments';
require_once '../partials/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Departments</h1>
        <p class="page-subtitle">Organizational units that receive and own assets.</p>
    </div>
    <div class="page-actions">
        <?php if ($_SESSION['role'] === 'Admin'): ?>
            <a href="import_master.php?type=departments" class="btn btn-outline-primary">
                <i class="bi bi-file-earmark-spreadsheet me-1"></i> Bulk import
            </a>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addDeptModal">
                <i class="bi bi-plus-lg me-1"></i> Add department
            </button>
        <?php endif; ?>
    </div>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger"><?php echo h($error); ?></div>
<?php endif; ?>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4">ID</th>
                    <th>Department Name</th>
                    <th>Created At</th>
                    <?php if ($_SESSION['role'] === 'Admin'): ?>
                        <th class="text-end pe-4">Actions</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if ($departments): ?>
                    <?php foreach ($departments as $d): ?>
                        <tr>
                            <td class="ps-4 text-muted mono"><?php echo $d['id']; ?></td>
                            <td class="fw-semibold"><?php echo h($d['name']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($d['created_at'])); ?></td>
                            <?php if ($_SESSION['role'] === 'Admin'): ?>
                                <td class="text-end pe-4">
                                    <form method="POST" action="" class="d-inline">
                                        <?php csrf_field(); ?>
                                        <input type="hidden" name="delete" value="<?php echo $d['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this department? Items issued to it must be reassigned first.')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4"><div class="empty-state">
                            <i class="bi bi-briefcase"></i>
                            <p class="empty-title">No departments found</p>
                            <p class="small mb-0">Departments added to the system will appear here.</p>
                        </div></td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if ($_SESSION['role'] === 'Admin'): ?>
<!-- Add department modal -->
<div class="modal fade" id="addDeptModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <?php csrf_field(); ?>
            <div class="modal-header">
                <h5 class="modal-title">Add department</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Department Name</label>
                    <input type="text" name="name" class="form-control" required placeholder="e.g., College of Computer Studies, Registrar">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" name="add_department" class="btn btn-primary">Save department</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?php require_once '../partials/footer.php'; ?>
