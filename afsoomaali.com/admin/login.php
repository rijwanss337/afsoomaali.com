<?php require_once __DIR__ . '/config.php'; 
	if(isset($_SESSION['user_id'])){
		header("Location: index.php");
		exit();
	}
?>
<!doctype html>
<html class="no-js" lang="en">
	<head>
		<?php Include_Once(ROOT_PATH."/components/head_link.php");?>
	</head>
	
	<body>
		<div class="error-pagewrap">
			<div class="error-page-int">
				<div class="text-center m-b-md custom-login">
					<img class="main-logo" src="assets/img/logo/afsoomaali_logo-removebg-tr.png" alt="">
				</div>
				<div class="content-error">
					<div class="hpanel">
						<div class="panel-body">
							<form action="#" id="loginForm">
								<input type="hidden" name="action" value="login">
								<div class="form-group">
									<label class="control-label" for="username">Username</label>
									<input type="text" placeholder="username" title="Please enter you username" required="" value="" name="username" id="username" class="form-control">
								</div>
								<div class="form-group">
									<label class="control-label" for="password">Password</label>
									<input type="password" title="Please enter your password" placeholder="Password" required="" value="" name="password" id="password" class="form-control">
								</div>							
								<button type="submit" class="btn btn-success btn-block loginbtn">Login</button>
							</form>
						</div>
					</div>
				</div>
				<?php Include_Once (ROOT_PATH."/components/footer.php");?>
			</div>   
		</div>
		<?php Include_Once (ROOT_PATH."/components/footer_link.php");?>
	</body>
</html>