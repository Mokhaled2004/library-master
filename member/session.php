<?php
// Secure session configuration
ini_set('session.use_only_cookies', 1);
ini_set('session.use_strict_mode', 1);
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 1);
ini_set('session.cookie_samesite', 'Strict');
ini_set('session.gc_maxlifetime', 1800); // 30 minutes timeout

// Start session
session_start();

// Session timeout check (30 minutes of inactivity)
$timeout_duration = 1800; // 30 minutes
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $timeout_duration) {
    session_unset();
    session_destroy();
    header("location: index.php?timeout=1");
    exit();
}
$_SESSION['last_activity'] = time();

// Check whether the session variable SESS_MEMBER_ID is present or not
if (!isset($_SESSION['id']) || (trim($_SESSION['id']) == '')) {
    header("location: index.php");
    exit();
}

// Verify user exists in database and get their role
include('../dbcon.php');
$user_id = $_SESSION['id'];
$query = "SELECT member_id, type FROM member WHERE member_id = ?";
$stmt = $con->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute() or die($stmt->error);
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    // User no longer exists in database
    session_unset();
    session_destroy();
    header("location: index.php");
    exit();
}

$user_data = $result->fetch_array();
$_SESSION['user_role'] = $user_data['type'];
$_SESSION['user_id'] = $user_data['member_id'];
$stmt->close();

// Generate CSRF token if not exists
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$session_id = $_SESSION['id'];
?>