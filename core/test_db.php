<?php
/**
 * Database connectivity self-check (development use only).
 * Verifies the Database singleton and that the seeded admin account can authenticate.
 * Never leaves this file reachable on a production server: delete after setup.
 */

require_once 'config/database.php';

header('Content-Type: text/plain; charset=utf-8');

try {
    Database::getInstance();
    echo "database: OK\n";
} catch (Exception $e) {
    echo "database: FAILED - " . $e->getMessage() . "\n";
    exit(1);
}

$stmt = Database::getInstance()->query("SELECT password_hash FROM users WHERE username = 'admin'");
$user = $stmt->fetch();

if (!$user) {
    echo "admin user: MISSING - import docs/database.sql\n";
    exit(1);
}

echo password_verify('password', $user['password_hash'])
    ? "admin user: OK (default password still set - change it)\n"
    : "admin user: OK (password has been changed)\n";
