<?php
// config/auth.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_logged_in(): bool {
    return !empty($_SESSION['user_id']) && !empty($_SESSION['role']);
}

function redirect_by_role(string $role): void {
    switch ($role) {
        case 'admin':
            header('Location: elham/html/index.php');
            exit;
        case 'fieldworker':
            header('Location: fieldworker_dashboard.php');
            exit;
        case 'customer':
        default:
            header('Location: customer_portal.php');
            exit;
    }
}

function require_login(): void {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function require_role(array $allowed_roles): void {
    require_login();
    if (!in_array($_SESSION['role'], $allowed_roles, true)) {
        redirect_by_role($_SESSION['role']);
    }
}
