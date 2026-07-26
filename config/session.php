<?php
/**
 * Session Management
 * CV Multi-User Application
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

// Check if user is admin
function isAdmin() {
    return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1;
}

// Require login
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: /project_cv/login.php');
        exit();
    }
}

// Require admin
function requireAdmin() {
    if (!isAdmin()) {
        header('Location: /project_cv/login.php');
        exit();
    }
}

// Get current user ID
function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}

// Get current username
function getCurrentUsername() {
    return $_SESSION['username'] ?? null;
}

// Logout user
function logout() {
    session_unset();
    session_destroy();
    header('Location: /project_cv/login.php');
    exit();
}
?>
