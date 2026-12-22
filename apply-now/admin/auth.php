<?php
// apply-now/admin/auth.php - Admin Session & Password Configuration
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Change this password before deploying or as needed
define('APPLY_ADMIN_USER', 'admin');
define('APPLY_ADMIN_PASS', 'Admin@iwebs2026');

function isAdminLoggedIn(): bool
{
    return !empty($_SESSION['apply_admin_auth']) && $_SESSION['apply_admin_auth'] === true;
}
