<?php
// Secure session configuration
ini_set('session.use_only_cookies', 1);
ini_set('session.use_strict_mode', 1);
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 1);
ini_set('session.cookie_samesite', 'Strict');

session_start();

// Verify user is actually logged in before logout
if (!isset($_SESSION['id']) || empty($_SESSION['id'])) {
    header("location: index.php");
    exit();
}

// Verify CSRF token to prevent forced logout attacks
if (!isset($_GET['csrf_token']) || $_GET['csrf_token'] !== $_SESSION['csrf_token']) {
    // CSRF token missing or invalid - prevent logout
    header("location: dashboard.php?error=invalid_request");
    exit();
}

// Log the logout event for audit trail
include('../dbcon.php');
$user_id = $_SESSION['user_id'];
$logout_time = date('Y-m-d H:i:s');
// Note: In production, create an audit_log table to store this
// $log_query = "INSERT INTO audit_log (user_id, action, timestamp) VALUES (?, 'logout', ?)";
// $log_stmt = $con->prepare($log_query);
// $log_stmt->bind_param("is", $user_id, $logout_time);
// $log_stmt->execute();
// $log_stmt->close();

// Clear all session data
$_SESSION = array();

// Destroy the session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destroy the session
session_destroy();

// Redirect to login page
header('location:../index.php?logout=1');
?>