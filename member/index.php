<?php include('header.php'); ?>
    <div class="container">
		<div class="margin-top">
			<div class="row">	
			<div class="span12">
					<div class="sti">
						<img src="../LMS/main.png" class="img-rounded">
					</div>
				<div class="login">
				<div class="log_txt">
				<p><strong>Please Put Your Username & Password</strong></p>
				</div>
						<form class="form-horizontal" method="POST">
								<div class="control-group">
									<label class="control-label" for="inputEmail"><strong>Username</strong></label>
									<div class="controls">
									<input type="text" name="username" id="username" placeholder="Username" required>
									</div>
								</div>
								<div class="control-group">
									<label class="control-label" for="inputPassword"><strong>Password</strong></label>
									<div class="controls">
									<input type="password" name="password" id="password" placeholder="Password" required>
								</div>
								</div>
								<div class="control-group">
									<div class="controls">
									<button id="login" name="submit" type="submit" class="btn"><i class="icon-signin icon-large"></i>&nbsp;Submit</button>
								</div>
								</div>
								
								<?php
								if (isset($_POST['submit'])){
								session_start();
								$username = $_POST['username'];
								$password = $_POST['password'];
								
								// Use parameterized query to prevent SQL injection
								$query = "SELECT * FROM member WHERE username=?";
								$stmt = $con->prepare($query);
								$stmt->bind_param("s", $username);
								$stmt->execute() or die($stmt->error);
								$result = $stmt->get_result();
								$num_row = $result->num_rows;
								
								if( $num_row > 0 ) {
									$row=$result->fetch_array();
									
									// Verify the entered password against the stored hash
									if(password_verify($password, $row['password'])) {
										header('location:dashboard.php');
										$_SESSION['id']=$row['member_id'];
									}
									else { ?>
										<div class="alert alert-danger">Please Check Your Username and Password</div>		
									<?php
									}
								}
								else { ?>
									<div class="alert alert-danger">Please Check Your Username and Password</div>		
								<?php
								}
								$stmt->close();
								}
								?>
						</form>
				
				</div>
			</div>		
			</div>
		</div>
    </div>
<?php include('footer.php') ?>