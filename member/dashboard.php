<?php include('header.php'); ?>
<?php include('session.php'); ?>
<?php include('navbar.php'); ?>

<?php
// Role-based access control - Only members can access this page
if (!isset($_SESSION['user_role']) || ($_SESSION['user_role'] != 'Student' && $_SESSION['user_role'] != 'Teacher')) {
    header("location: index.php");
    exit();
}

// Log user access for audit trail
include('../dbcon.php');
$user_id = $_SESSION['user_id'];
$access_time = date('Y-m-d H:i:s');
$page = 'dashboard.php';
// Note: In production, create an audit_log table to store this
// $log_query = "INSERT INTO audit_log (user_id, page, access_time) VALUES (?, ?, ?)";
// $log_stmt = $con->prepare($log_query);
// $log_stmt->bind_param("iss", $user_id, $page, $access_time);
// $log_stmt->execute();
// $log_stmt->close();
?>

    <div class="container">
		<div class="margin-top">
			<div class="row">	
			<div class="span12">		
                       
				<?php include('slider.php'); ?>
				
				
			</div>		
			</div>
		</div>
    </div>
<?php include('footer.php') ?>