<?php
/**
 * Category management: top-level classifications for inventory items.
 */

require_once '../config/database.php';
require_once '../config/app.php';

require_role('Admin');

$db = Database::getInstance();
$error = '';
$success = '';

// add category
if (isset($_POST['add_category'])) {
    verify_csrf_token($_POST['csrf_token'] ?? '');

    $name = trim($_POST['name']);
    if ($name) {
        try {
            $stmt = $db->prepare("INSERT INTO categories (name) VALUES (?)");
            $stmt->execute([$name]);
            set_flash_message('success', 'Category added successfully.');
            redirect('admin/categories.php');
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) { // duplicate name
                $error = "A category with that name already exists.";
            } else {
                error_log("Category Creation Error: " . $e->getMessage());
                $error = "An unexpected error occurred while adding the category.";
            }
        }
    }
}

// delete category
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    verify_csrf_token($_POST['csrf_token'] ?? '');

    $category_id = (int)$_POST['delete'];
    try {
        // do not delete categories that still have items
        $stmt = $db->prepare("SELECT COUNT(*) FROM items WHERE category_id = ?");
        $stmt->execute([$category_id]);
        $count = $stmt->fetchColumn();

        if ($count > 0) {
            $error = "Cannot delete this category. $count item(s) still use it. Reassign items first.";
        } else {
            $stmt = $db->prepare("DELETE FROM categories WHERE id = ?");
            $stmt->execute([$category_id]);
            set_flash_message('success', 'Category deleted successfully.');
            redirect('admin/categories.php');
        }
    } catch (PDOException $e) {
        error_log("Category Deletion Error: " . $e->getMessage());
        $error = "An unexpected error occurred while deleting the category.";
    }
}

$categories = $db->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();
$page_title = 'Categories';
require_once '../partials/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Categories</h1>
        <p class="page-subtitle">Top-level classifications for inventory items.</p>
    </div>
    <div class="page-actions">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
            <i class="bi bi-plus-lg me-1"></i> Add category
        </button>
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
                    <th>Category Name</th>
                    <th>Created At</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($categories): ?>
                    <?php foreach ($categories as $c): ?>
                        <tr>
                            <td class="ps-4 text-muted mono"><?php echo $c['id']; ?></td>
                            <td class="fw-semibold"><?php echo h($c['name']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($c['created_at'])); ?></td>
                            <td class="text-end pe-4">
                                <form method="POST" action="" class="d-inline">
                                    <?php csrf_field(); ?>
                                    <input type="hidden" name="delete" value="<?php echo $c['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this category? Items assigned to it must be reassigned first.')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4"><div class="empty-state">
                            <i class="bi bi-inbox"></i>
                            <p class="empty-title">No categories found</p>
                            <p class="small mb-0">Categories added to the system will appear here.</p>
                        </div></td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add category modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <?php csrf_field(); ?>
            <div class="modal-header">
                <h5 class="modal-title">Add category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Category Name</label>
                    <input type="text" name="name" class="form-control" required placeholder="e.g., Office Supplies, Vehicles">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" name="add_category" class="btn btn-primary">Save category</button>
            </div>
        </form>
    </div>
</div>

<?php require_once '../partials/footer.php'; ?>
