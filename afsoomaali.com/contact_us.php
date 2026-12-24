<!DOCTYPE html>
<html lang="en">
	
	<head>
		<?php 
			include_once ("includes/meta_desc_title.php");
			include("includes/css.php");
		?> 
		<?php
			if ($_SERVER["REQUEST_METHOD"] == "POST") {
				$name=$_POST['name'];
				$email = $_POST['email'];
				$phone = $_POST['phone'];
				$msg = $_POST['message'];
				$sql = "INSERT INTO email (name,from_email,to_email, phone, description, generated_at) VALUES (:name,:from_email,:to_email,:phone, :description, NOW())";
				$stmt = $pdo->prepare($sql);			
				$stmt->execute([
				':name' => $name,
				':from_email' => $email,
				':to_email' => 'afsoomaali@gmail.com',
				':phone' => $phone,
				':description' => $msg
				]);
				header("Location: ".$_SERVER['PHP_SELF']."?resp=send");
				exit();
			}
		?>
		<style>
			
			.sa-alert {
			padding: 15px 20px;
			border-radius: 6px;
			margin: 15px 0;
			font-family: Arial, sans-serif;
			font-size: 14px;
			position: relative;
			border: 1px solid transparent;
			}
			
			/* Close button */
			.sa-alert-close {
			position: absolute;
			top: 8px;
			right: 12px;
			cursor: pointer;
			font-weight: bold;
			font-size: 16px;
			}
			
			/* Success */
			.sa-alert-success {
			background-color: #d1e7dd;
			border-color: #badbcc;
			color: #0f5132;
			}
			
			/* Danger */
			.sa-alert-danger {
			background-color: #f8d7da;
			border-color: #f5c2c7;
			color: #842029;
			}
			
		</style>
	</head>
	
	<body class="body">
		<?php include("includes/header.php");
			$stmt = $pdo->query("SELECT * FROM contact where id=1");
			$records = $stmt->fetch();
		?>
		<div class="user-area bg-2 py-100">
			<div class="container">
				<div class="row">
					<div class="col-lg-2">
						<?php include("includes/left-menu.php");?>
					</div>
					<div class="col-lg-10">
						<div class="user-wrapper">
							<div class="row">
								<?php 
									$resp=trim($_GET['resp'] ?? '');
									if($resp=='send'){
									?>
									<div class="sa-alert sa-alert-success">
										<span class="sa-alert-close" onclick="this.parentElement.style.display='none'">&times;</span>
										<strong>Thank you for the enquiry!</strong> We will get back to you.
									</div>
									<?php } else if($resp=='err'){ ?>
									<div class="sa-alert sa-alert-danger">
										<span class="sa-alert-close" onclick="this.parentElement.style.display='none'">&times;</span>
										<strong>Error!</strong> Email sent error went wrong.
									</div>
									
								<?php }  ?>
								
								<!-----Contact Info ------>
								<div class="col-lg-6 form-group boxs">
                                    <div class="afsombg">
                                        <div class="row mb-1">
                                            <h2 class="col-md-12">Support Contact</h2>
										</div>
                                        <div class="row mb-3">
                                            <label class="col-md-4 col-4"><i class="fa fa-phone"></i><strong> Phone  </strong></label>
                                            <div class="col-md-5 col-8"><a href="tel:+<?= $records['phone'];?>">+<?= $records['phone'];?></a></div>
										</div>
										<div class="row mb-3">
                                            <label class="col-md-4 col-4"><i class="fa fa-phone"></i><strong> Alt. Phone </strong></label>
                                            <div class="col-md-5 col-8"><a href="tel:+<?= $records['alter_phone'];?>">+<?= $records['alter_phone'];?></a></div>
										</div> 
										<div class="row mb-3">
                                            <label class="col-md-4 col-4"><i class="fa fa-envelope"></i><strong> Email </strong></label>
                                            <div class="col-md-5 col-8"><a href="mailto:<?= $records['email'];?>"><?= $records['email'];?></a></div>
										</div>
										<div class="row mb-3">
                                            <label class="col-md-4 col-4"><i class="fa fa-link"></i><strong> Website </strong></label>
                                            <div class="col-md-5 col-8"><a href="mailto:<?= $records['website'];?>"><?= $records['website'];?></a></div>
										</div>
										<div class="row mb-3">
                                            <label class="col-md-4 col-4"><i class="fa fa-map-marker"></i><strong> Address </strong></label>
                                            <div class="col-md-5 col-8"><?= $records['address'];?></div>
										</div>
									</div>
								</div>
								<div class="col-lg-6 form-group boxs">
									<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
										<div class="afsombg">
											<div class="row mb-1">
												<h2 class="col-md-12">Get in Touch</h2>
											</div>
											<div class="row mb-1">
												<div class="col-md-12 col-6">
													<input type="text" class="form-control" name="name" placeholder="Name"  required>
												</div>
											</div>
											<div class="row mb-1">
												<div class="col-md-12 col-6">
													<input type="number" class="form-control" name="phone" placeholder="Phone"  oninput="limitDigits(this)"  required>
												</div>
											</div>
											<div class="row mb-1">
												<div class="col-md-12 col-6">
													<input type="email" class="form-control" name="email" placeholder="Email"  required>
												</div>
											</div>
											<div class="row mb-1">
												<div class="col-md-12 col-6">
													<textarea class="form-control" cols="10" rows="10" name="message" placeholder="Message"></textarea>
												</div>
											</div>
											
											<div class="row mb-1">
												<div class="col-md-2 col-5"> <button type="submit" class="btn btn-success btn-sm">Submit</button></div>
											</div>
										</div>	
									</form>
								</div>
								<?= $records['address_link'];?> <!--Address show in Google MAP-->
								<!-----Contact Info End------>
								
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<script>
			function limitDigits(input) {
				if (input.value.length > 15) {
					input.value = input.value.slice(0, 15);
				}
			}
		</script>
		<?php include("includes/footer.php");?>
		<?php include("includes/js.php");?>
	</body>
	
</html>