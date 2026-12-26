<?php
/**
 * Registration — creates a pending Staff account pending administrator approval.
 */

require_once '../config/database.php';
require_once '../config/app.php';

if (is_logged_in()) {
    redirect('dashboard.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $role = 'Staff'; // New registrants always start as Staff.

    if ($full_name && $username && $password && $confirm_password) {
        if ($password !== $confirm_password) {
            $error = "Passwords do not match.";
        } elseif (strlen($password) < 8 || !preg_match("/[A-Z]/", $password) || !preg_match("/[a-z]/", $password) || !preg_match("/[0-9]/", $password)) {
            $error = "Password must be at least 8 characters long and include an uppercase letter, a lowercase letter, and a number.";
        } else {
            $db = Database::getInstance();

            $stmt = $db->prepare("SELECT id FROM users WHERE username = ?");
            $stmt->execute([$username]);

            if ($stmt->fetch()) {
                $error = "Username already exists.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $db->prepare("INSERT INTO users (full_name, username, password_hash, role, status) VALUES (?, ?, ?, ?, 'pending')");

                if ($stmt->execute([$full_name, $username, $hash, $role])) {
                    $success = "Registration successful. Your account is awaiting administrator approval.";
                } else {
                    $error = "Something went wrong. Please try again.";
                }
            }
        }
    } else {
        $error = "Please fill in all fields.";
    }
}

$page_title = 'Register';
require_once '../partials/header.php';
?>

<style>
    .auth-shell {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    .auth-brandbar {
        background: linear-gradient(160deg, var(--green-900), var(--green-800));
        color: #ffffff;
        padding: 16px 28px;
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .auth-brandbar img {
        height: 44px;
        width: auto;
        max-width: 160px;
        object-fit: contain;
    }

    .auth-brandbar .brand-title { font-weight: 700; font-size: 0.95rem; }
    .auth-brandbar .brand-sub { font-size: 0.72rem; color: rgba(255,255,255,0.65); }

    .auth-body {
        flex: 1;
        display: flex;
        align-items: flex-start;
        justify-content: center;
        padding: 40px 20px 60px;
        background: var(--sfims-bg);
    }

    .register-card {
        width: 100%;
        max-width: 560px;
        border-radius: var(--radius-lg);
    }
</style>

<div class="auth-shell">
    <div class="auth-brandbar">
        <img src="../assets/img/logoplmun.png" alt="PLMun Seal">
        <div>
            <div class="brand-title">SFIMS &middot; Account Registration</div>
            <div class="brand-sub">Pamantasan ng Lungsod ng Muntinlupa</div>
        </div>
    </div>

    <div class="auth-body">
        <div class="card register-card shadow">
            <div class="card-body p-4 p-md-5">
                <h4 class="fw-bold mb-1">Create account</h4>
                <p class="text-muted small mb-4">Accounts are reviewed by an administrator before activation.</p>

                <?php if ($error): ?>
                    <div class="alert alert-danger py-2 small mb-4">
                        <i class="bi bi-exclamation-circle me-1"></i><?php echo h($error); ?>
                    </div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success py-4 text-center mb-2">
                        <i class="bi bi-check-circle-fill d-block mb-2" style="font-size: 1.8rem;"></i>
                        <p class="mb-3"><?php echo h($success); ?></p>
                        <a href="login.php" class="btn btn-primary btn-sm px-4">Go to Sign In</a>
                    </div>
                <?php else: ?>
                    <form method="POST" novalidate>
                        <div class="mb-3">
                            <label for="full_name" class="form-label">Full Name</label>
                            <input type="text" id="full_name" name="full_name" class="form-control" placeholder="Juan Dela Cruz" value="<?php echo h($_POST['full_name'] ?? ''); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" id="username" name="username" class="form-control" placeholder="Choose a username" value="<?php echo h($_POST['username'] ?? ''); ?>" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" id="password" name="password" class="form-control" placeholder="At least 8 characters" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="confirm_password" class="form-label">Confirm Password</label>
                                <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="Repeat password" required>
                            </div>
                        </div>

                        <p class="small text-muted">
                            Use at least 8 characters with an uppercase letter, a lowercase letter, and a number.
                        </p>

                        <button type="submit" class="btn btn-primary w-100 py-2">Register</button>
                    </form>

                    <hr class="my-4">
                    <p class="small text-muted text-center mb-0">
                        Already have an account? <a href="login.php" class="fw-semibold text-decoration-none">Sign in</a>
                    </p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once '../partials/footer.php'; ?>
