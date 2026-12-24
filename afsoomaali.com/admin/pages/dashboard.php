<!doctype html>
<html class="no-js" lang="en">
	<head>
		<?php Include_Once(ROOT_PATH."/components/head_link.php");?>
	</head>
	<body>
		<?php Include_Once(ROOT_PATH."/components/left_sidebar.php");?>
		
		<!-- Start Welcome area -->
		<div class="all-content-wrapper">
			<?php 
				Include_Once(ROOT_PATH."/components/mobile_area.php"); 
				Include_Once(ROOT_PATH."/components/profile_logout.php"); 
				Include_Once(ROOT_PATH."/components/dashboard_visit_area.php");
			?>
			
			<!-- Static Table Start -->
			<br>
			<div class="product-status mg-b-15">
				<div class="container-fluid">
					<div class="row">
						<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
							<div class="product-status-wrap drp-lst">
								<h4>Change Site Logo / Fevicon </h4>
								<?php 
									$logo="assets/img/logo/afsoomaali_logo.png";
									$fevicon="assets/img/favicon.png";
								?>
								<div class="asset-inner">
									<table>
										<tr>
											<th>No</th>
											<th>Image</th>
											<th>Name</th>
											<th>Changed Date</th>
											<th>Action</th>
										</tr>
										
										<tr>
											<td>1</td>
											<td><img class="main-logo" src="<?= $logo; ?>" alt="" /></td>
											<td>Afsoomaali Website Logo</td>
											<td>
												<?php
													if (file_exists($logo)) {
														$last_modified = filemtime($logo);
														echo date("d-m-Y h:i:s A", $last_modified);
													} 
												?>
											</td>
											<td>
												<a class="btn btn-primary" href="#" data-toggle="modal" data-target="#changelogo"> <i class="fa fa-edit" aria-hidden="true"></i> Change new logo</a> 
											</td>
										</tr>
										
										<tr>
											<td>2</td>
											<td><img class="main-logo" src="<?= $fevicon; ?>" alt="" /></td>
											<td>Afsoomaali Website Favicon Logo</td>
											<td>
												<?php
													if (file_exists($fevicon)) {
														$last_modified = filemtime($fevicon);
														echo date("d-m-Y h:i:s A", $last_modified);
													} 
												?>
											</td>
											<td>
												<a class="btn btn-primary" href="#" data-toggle="modal" data-target="#changefavicon"> <i class="fa fa-edit" aria-hidden="true"></i> Change favicon logo</a> 
											</td>
										</tr>
										
									</table>
								</div>
								
								<!-- Change new Logo -->
								<div id="changelogo" class="modal  default-popup-PrimaryModal fade" role="dialog">
									<div class="modal-dialog">
										<div class="modal-content">
											<div class="modal-close-area modal-close-df">
												<a class="close" data-dismiss="modal" href="#"><i class="fa fa-close"></i></a>
											</div>
											<div class="modal-header">
												<h4 class="modal-title">Set New Website Logo</h4>
											</div>
											<form id="change_logo">
												<input type="hidden" name="action" value="change_logo">
												<div class="modal-body">
													<div class="row">
														<div class="col-lg-12 col-md-6 col-sm-6 col-xs-12">
															<div class="btn-group images-cropper-pro">
																<label title="Upload image file" for="inputImage" class="btn btn-primary img-cropper-cp">
																	<input type="file" accept="image/*" name="logo" id="inputImage" class="hide" required> Upload new logo
																</label>
															</div>
															<span id="fileName" class="mt-2 text-success"></span>
														</div>	
													</div>
													Image Size :  Width(96) X Height(53) 
												</div>
												<div class="modal-footer">
													<button type="submit" class="btn btn-primary">Change Logo</button>
												</div>
											</form>
										</div>
									</div>
								</div>
								<!-- Change new Logo END/- -->
								
								<!-- Change favicon Logo -->
								<div id="changefavicon" class="modal  default-popup-PrimaryModal fade" role="dialog">
									<div class="modal-dialog">
										<div class="modal-content">
											<div class="modal-close-area modal-close-df">
												<a class="close" data-dismiss="modal" href="#"><i class="fa fa-close"></i></a>
											</div>
											<div class="modal-header">
												<h4 class="modal-title">Set New favicon Logo</h4>
											</div>
											<form id="change_favicon">
												<input type="hidden" name="action" value="change_favicon">
												<div class="modal-body">
													<div class="row">
														<div class="col-lg-12 col-md-6 col-sm-6 col-xs-12">
															<div class="btn-group images-cropper-pro">
																<label title="Upload image file" for="inputImage2" class="btn btn-primary img-cropper-cp">
																	<input type="file" accept="image/*" name="favicon" id="inputImage2" class="hide" required> Upload favicon logo
																</label>
															</div>
															<span id="fileName2" class="mt-2 text-success"></span>
														</div>	
													</div>
													Favicon Size :  Width(48) X Height(27)
												</div>
												<div class="modal-footer">
													<button type="submit" class="btn btn-primary">Change favicon</button>
												</div>
											</form>
										</div>
									</div>
								</div>
								<!-- Change favicon Logo END/- -->
								
								
							</div>
						</div>
					</div>
				</div>
			</div>
			<br>
			<!-- Static Table End -->
			<script>
				document.getElementById("inputImage").addEventListener("change", function() {
					var fileName = this.files[0].name;
					document.getElementById("fileName").textContent = fileName;
				});
				
				document.getElementById("inputImage2").addEventListener("change", function() {
					var fileName = this.files[0].name;
					document.getElementById("fileName2").textContent = fileName;
				});
			</script>
			<?php Include_Once (ROOT_PATH."/components/account_footer.php");?>
		</div>
		<?php Include_Once (ROOT_PATH."/components/footer_link.php");?>
	</body>
	
</html>