<?php
// Start session jika belum
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header('Location: ' . (strpos($_SERVER['PHP_SELF'], 'admin') ? '../' : '') . 'admin/login.php');
    exit;
}

// Load dependencies
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/functions.php';

// Optional: Check user role
function check_role($required_role) {
    if ($_SESSION['user_role'] !== $required_role && $_SESSION['user_role'] !== 'admin') {
        header('Location: index.php?error=unauthorized');
        exit;
    }
}
?>