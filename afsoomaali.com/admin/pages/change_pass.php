<!doctype html>
<html class="no-js" lang="en">
	<head>
		<?php Include_Once(ROOT_PATH."/components/head_link.php");?>
	</head>
	<body>
		<?php Include_Once(ROOT_PATH."/components/left_sidebar.php");?>
		
		<!-- Start Welcome area -->
		<div class="all-content-wrapper">
			<?php Include_Once(ROOT_PATH."/components/mobile_area.php"); ?>
			<div class="header-advance-area">
				<?php Include_Once(ROOT_PATH."/components/profile_logout.php");?>
				<br>
				<div class="data-table-area mg-b-15">
					<div class="container-fluid">
						<div class="row">
							<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
								<div class="sparkline13-list">
									
									<div class="sparkline13-graph">
										<div class="product-status mg-b-15">
											<div class="container-fluid">
												<div class="row">
													<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
														<div class="product-status-wrap drp-lst">
															<h4> Change Password</h4>
															<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
																<form id="change_pwd_pic" action="#">
																	<input type="hidden" name="action" value="change_pwd_pic">
																	<input type="hidden" name="update_id" value="<?= $_SESSION['user_id']; ?>">
																	<div class="devit-card-custom">
																		<div class="form-group">
																			<input type="password" name="npwd" id="npwd" class="form-control" placeholder="New Password" required>
																		</div>
																		<div class="form-group">
																			<input type="password" name="cnpwd" id="cnpwd" class="form-control" placeholder="Confirm New Password" required>
																		</div>
																		<!---profile pic--->
																		<div class="form-group">
																			<label title="Upload image file" for="inputImage" class="btn btn-primary img-cropper-cp">
																				<input type="file" accept="image/*" name="pic" id="inputImage" class="hide" required> 
																				Change Pic
																			</label>
																			Pic Size : Height(200) X Width(200)
																		</div>
																		<?php 
																			$pic_path = "assets/img/profile/";
																			$full_pic_path = $pic_path.$_SESSION['user_id'].".jpg";
																			$img=file_exists($full_pic_path)? $full_pic_path:$pic_path."blank.jpg";
																		?>
																		<span id="fileName" class="mt-2 text-success"></span> 
																		<div class="mt-3">
																			<img id="previewImage" src="<?= $img;?>" alt="Image Preview" 
																			style="display:block; height:100px; width:100px; border:1px solid #ddd;">
																		</div>
																		<!---profile pic End--->
																		
																	</div>
																	<br>
																	<button type="submit" class="btn btn-primary waves-effect waves-light">Updates</button>
																</div>
															</form>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- Table End -->
			<br>
			<script>
				document.getElementById("inputImage").addEventListener("change", function(event) {
					const file = event.target.files[0];
					if (file) {
						document.getElementById("fileName").textContent = file.name;
						const reader = new FileReader();
						reader.onload = function(e) {
							const preview = document.getElementById("previewImage");
							preview.src = e.target.result;
							preview.style.display = "block";
						}
						reader.readAsDataURL(file);
					}
				});
			</script>
			<?php Include_Once (ROOT_PATH."/components/account_footer.php");?>
		</div>
		<?php Include_Once (ROOT_PATH."/components/footer_link.php");?>
	</body>
	
</html>							