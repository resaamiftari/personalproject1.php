<?php
// Session management

session_start();

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Check if user is admin
function isAdmin() {
    return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1;
}

// Redirect to login if not logged in
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit();
    }
}

// Redirect to login if not admin
function requireAdmin() {
    if (!isLoggedIn() || !isAdmin()) {
        header("Location: dashboard.php");
        exit();
    }
}

// Logout function
function logout() {
    session_destroy();
    header("Location: login.php");
    exit();
}

?>
