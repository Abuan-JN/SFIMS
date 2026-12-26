<?php
/**
 * Profile — current user can update their display name and password.
 */

require_once '../config/database.php';
require_once '../config/app.php';

require_role();

$db = Database::getInstance();
$error = '';
$success = '';

$user_id = $_SESSION['user_id'];
$stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf_token($_POST['csrf_token'] ?? '');

    if (isset($_POST['update_profile'])) {
        $full_name = trim($_POST['full_name'] ?? '');
        if ($full_name) {
            $stmt = $db->prepare("UPDATE users SET full_name = ? WHERE id = ?");
            if ($stmt->execute([$full_name, $user_id])) {
                $_SESSION['full_name'] = $full_name;
                $success = "Profile updated successfully.";
            }
        }
    } elseif (isset($_POST['change_password'])) {
        $old_pass = $_POST['old_password'] ?? '';
        $new_pass = $_POST['new_password'] ?? '';
        $confirm_pass = $_POST['confirm_password'] ?? '';

        if (password_verify($old_pass, $user['password_hash'])) {
            if ($new_pass === $confirm_pass) {
                if (strlen($new_pass) >= 8) {
                    $hash = password_hash($new_pass, PASSWORD_DEFAULT);
                    $stmt = $db->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
                    $stmt->execute([$hash, $user_id]);
                    $success = "Password changed successfully.";
                } else {
                    $error = "New password must be at least 8 characters.";
                }
            } else {
                $error = "Passwords do not match.";
            }
        } else {
            $error = "Incorrect current password.";
        }
    }
}

// Re-fetch so the form shows the updated values after a save.
$stmt->execute([$user_id]);
$user = $stmt->fetch();

$page_title = 'Account Settings';
require_once '../partials/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Account Settings</h1>
        <p class="page-subtitle">Manage your profile information and security credentials.</p>
    </div>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger"><i class="bi bi-exclamation-circle me-1"></i><?php echo h($error); ?></div>
<?php elseif ($success): ?>
    <div class="alert alert-success"><i class="bi bi-check-circle me-1"></i><?php echo h($success); ?></div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card text-center h-100">
            <div class="card-body p-4">
                <div class="avatar-initials mx-auto mb-3" style="width: 72px; height: 72px; font-size: 1.75rem;">
                    <?php echo strtoupper(substr($user['full_name'], 0, 1)); ?>
                </div>
                <h5 class="fw-bold mb-1"><?php echo h($user['full_name']); ?></h5>
                <p class="text-muted small mb-2">@<?php echo h($user['username']); ?></p>
                <span class="badge bg-success"><?php echo h($user['role']); ?></span>
                <div class="mt-3 small text-muted">
                    Member since <?php echo date('F Y', strtotime($user['created_at'])); ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">Profile</div>
            <div class="card-body">
                <form method="POST">
                    <?php csrf_field(); ?>
                    <div class="mb-3">
                        <label class="form-label" for="full_name">Full Name</label>
                        <input type="text" id="full_name" name="full_name" class="form-control" value="<?php echo h($user['full_name']); ?>" required>
                    </div>
                    <button type="submit" name="update_profile" class="btn btn-primary">Save Changes</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Security &mdash; Change Password</div>
            <div class="card-body">
                <form method="POST">
                    <?php csrf_field(); ?>
                    <div class="mb-3">
                        <label class="form-label" for="old_password_field">Current Password</label>
                        <div class="input-group">
                            <input type="password" name="old_password" class="form-control" id="old_password_field" required autocomplete="current-password">
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePw('old_password_field', this)" aria-label="Show password"><i class="bi bi-eye"></i></button>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="new_password_field">New Password</label>
                            <div class="input-group">
                                <input type="password" name="new_password" class="form-control" id="new_password_field" required autocomplete="new-password">
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePw('new_password_field', this)" aria-label="Show password"><i class="bi bi-eye"></i></button>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="confirm_password_field">Confirm New Password</label>
                            <div class="input-group">
                                <input type="password" name="confirm_password" class="form-control" id="confirm_password_field" required autocomplete="new-password">
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePw('confirm_password_field', this)" aria-label="Show password"><i class="bi bi-eye"></i></button>
                            </div>
                        </div>
                    </div>
                    <button type="submit" name="change_password" class="btn btn-primary">Update Password</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function togglePw(id, btn) {
    var input = document.getElementById(id);
    var icon = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('bi-eye-slash', 'bi-eye');
    }
}
</script>

<?php require_once '../partials/footer.php'; ?>
