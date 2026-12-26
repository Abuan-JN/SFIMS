<?php
/**
 * Login — authentication with brute-force lockout.
 * Active users proceed to the dashboard; pending/inactive accounts are refused.
 */

require_once '../config/database.php';
require_once '../config/app.php';

if (is_logged_in()) {
    redirect('dashboard.php');
}

$error = '';
$max_attempts = 5;
$lockout_time = 300; // seconds

if (isset($_SESSION['login_locked_until']) && time() < $_SESSION['login_locked_until']) {
    $remaining = ceil(($_SESSION['login_locked_until'] - time()) / 60);
    $error = "Too many failed attempts. Please try again in $remaining minute(s).";
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username && $password) {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            unset($_SESSION['login_attempts']);
            unset($_SESSION['login_locked_until']);

            if ($user['status'] === 'active') {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['status'] = $user['status'];
                $_SESSION['last_activity'] = time();

                $logStmt = $db->prepare(
                    "INSERT INTO audit_logs (user_id, action_type, entity_name, entity_id, description, ip_address)
                     VALUES (?, 'LOGIN', 'User', ?, ?, ?)"
                );
                $logStmt->execute([
                    $user['id'],
                    $user['id'],
                    "User logged in: " . $user['username'],
                    $_SERVER['REMOTE_ADDR'] ?? ''
                ]);

                redirect('dashboard.php');
            } elseif ($user['status'] === 'pending') {
                $error = "Your account is awaiting approval by an administrator.";
            } else {
                $error = "Your account has been deactivated.";
            }
        } else {
            $_SESSION['login_attempts'] = ($_SESSION['login_attempts'] ?? 0) + 1;
            if ($_SESSION['login_attempts'] >= $max_attempts) {
                $_SESSION['login_locked_until'] = time() + $lockout_time;
                $error = "Too many failed attempts. Please try again in 5 minutes.";
            } else {
                // Generic message to prevent username enumeration.
                $error = "Invalid username or password. " . ($max_attempts - $_SESSION['login_attempts']) . " attempts remaining.";
            }
        }
    } else {
        $error = "Please fill in all fields.";
    }
}

$page_title = 'Sign In';
require_once '../partials/header.php';
?>

<style>
    body.auth-page {
        display: flex;
        flex-direction: column;
    }

    .auth-shell {
        flex: 1;
        display: grid;
        grid-template-columns: 1fr;
        min-height: 100vh;
    }

    .auth-brand-pane {
        background:
            linear-gradient(160deg, rgba(15, 46, 29, 0.92), rgba(27, 67, 50, 0.85)),
            url('../assets/img/plmunbuilding.png') center / cover no-repeat;
        color: #ffffff;
        padding: 48px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .auth-brand-pane .brand-row {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .auth-brand-pane .brand-row img {
        height: 54px;
        width: auto;
        max-width: 200px;
        object-fit: contain;
    }

    .auth-brand-pane h1 {
        color: #ffffff;
        font-size: 2rem;
        font-weight: 800;
        letter-spacing: -0.02em;
    }

    .auth-brand-pane .brand-tagline {
        color: rgba(255, 255, 255, 0.75);
        max-width: 420px;
        font-size: 0.95rem;
    }

    .auth-form-pane {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 48px 24px;
        background: var(--sfims-bg);
    }

    .auth-card {
        width: 100%;
        max-width: 400px;
    }

    .auth-card .card { border-radius: var(--radius-lg); }

    .auth-footer-note {
        text-align: center;
        font-size: 0.8rem;
        color: var(--sfims-muted);
        margin-top: 24px;
    }

    .auth-footer-note a { color: var(--sfims-accent); text-decoration: none; font-weight: 600; }

    @media (min-width: 992px) {
        .auth-shell { grid-template-columns: 1.1fr 1fr; }
    }
</style>

<div class="auth-shell">
    <div class="auth-brand-pane">
        <div class="brand-row">
            <img src="../assets/img/logoplmun.png" alt="PLMun Seal">
            <div>
                <div class="fw-bold" style="letter-spacing: 0.02em;">Pamantasan ng Lungsod ng Muntinlupa</div>
                <div class="small" style="color: rgba(255,255,255,0.65);">Supply &amp; Property Management Office</div>
            </div>
        </div>

        <div>
            <h1>SFIMS</h1>
            <p class="brand-tagline mb-0">
                Supply and Facilities Inventory Management System &mdash; tracking university
                consumables and fixed assets from receiving to disposal.
            </p>
        </div>

        <div class="small" style="color: rgba(255,255,255,0.55);">
            Authorized personnel only. Activity on this system is logged and audited.
        </div>
    </div>

    <div class="auth-form-pane">
        <div class="auth-card">
            <div class="card shadow">
                <div class="card-body p-4 p-md-5">
                    <h4 class="fw-bold mb-1">Sign in</h4>
                    <p class="text-muted small mb-4">Use your SFIMS account credentials.</p>

                    <?php if ($error): ?>
                        <div class="alert alert-danger py-2 small mb-4">
                            <i class="bi bi-exclamation-circle me-1"></i><?php echo $error; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" novalidate>
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" name="username" id="username" class="form-control" placeholder="Enter username" required autofocus autocomplete="username">
                        </div>
                        <div class="mb-4">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" name="password" id="password" class="form-control" placeholder="Enter password" required autocomplete="current-password">
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-2">Sign In</button>
                    </form>

                    <hr class="my-4">
                    <p class="small text-muted text-center mb-2">
                        Don't have an account? <a href="register.php" class="fw-semibold text-decoration-none">Register</a>
                    </p>
                </div>
            </div>

            <div class="auth-footer-note">
                <a href="../credits.php">About the SFIMS team</a>
            </div>
        </div>
    </div>
</div>

<?php require_once '../partials/footer.php'; ?>
