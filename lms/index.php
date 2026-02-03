<?php
// Redirect to login or dashboard based on session
include 'includes/session.php';

if (isLoggedIn()) {
    header("Location: dashboard.php");
} else {
    header("Location: login.php");
}
exit();
?>
