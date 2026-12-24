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
			?>
			
			<!-- Static Table Start -->
			<br>
			<div class="product-status mg-b-15">
				<div class="container-fluid">
					<div class="row">
						<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
							<div class="product-status-wrap drp-lst">
								<h4>Our Partners 	
									<label>
									<?php
									$stmt = $pdo->query("SELECT * FROM partners ORDER BY id DESC");
									$status = $stmt->fetch();	
									$showhide=$status['show_hide'];
									?>
										<input type="checkbox" id="toggleSwitch"
										<?= ($showhide == 'show') ? 'checked' : '' ?>>
										<small><strong>
										<span id="statusText">
											<?= ($showhide == 'show') ? 'Show' : 'Hide' ?> 
										</span>
										On Website</strong></small>
									</label>
								</h4>	
								
								
								<div class="add-product">
									<a class="btn btn-primary pull-right" href="#" data-toggle="modal" data-target="#addpartner"> <i class="fa fa-plus" aria-hidden="true"></i> Add Partner</a>
								</div>
								
								<?php 
									$logo="assets/img/partners/";
									$fevicon="assets/img/favicon.png";
								?>
								<div class="asset-inner">
									<table>
										<tr>
											<th>No</th>
											<th>Image</th>
											<th>Action</th>
										</tr>
										<?php 
											$stmt = $pdo->query("SELECT * FROM partners ORDER BY id DESC");
											$records = $stmt->fetchAll(PDO::FETCH_ASSOC);
											foreach ($records as $key=>$row):
										?>
										<tr id="row-<?= $row['id']; ?>">
											<td><?= $k = $key + 1?></td>
											<td><img class="main-logo" src="<?= $logo.$row['id'].".png"; ?>" alt="" /></td>
											<!--td><?php // $row['title']; ?></td>
												<td>
												<?php //mb_strimwidth(strip_tags(html_entity_decode($row['short_description'])), 0, 50, "..."); ?>
											</td---->
											<td>
												<a href="javascript:void(0);" data-id="<?= $row['id']; ?>" data-toggle="modal" data-target="#updatepartner" class="get_info_for_update_partner"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>
												
												<a href="javascript:void(0);" data-id="<?= $row['id']; ?>" data-toggle="tooltip" title="Trash" class="pd-setting-ed delete_partner"><i class="fa fa-trash-o" aria-hidden="true"></i></a>
												
											</td>
										</tr>
										<?php endforeach; ?>
										
									</table>
								</div>
								
								<!-- Add Partner -->
								<div id="addpartner" class="modal  default-popup-PrimaryModal fade" role="dialog">
									<div class="modal-dialog">
										<div class="modal-content">
											<div class="modal-close-area modal-close-df">
												<a class="close" data-dismiss="modal" href="#"><i class="fa fa-close"></i></a>
											</div>
											<div class="modal-header">
												<h4 class="modal-title">Add Partner</h4>
											</div>
											<form id="add_partner">
												<input type="hidden" name="action" value="add_partner">
												<div class="modal-body">
													<div class="row">
														<div class="col-lg-12 col-md-6 col-sm-6 col-xs-12">
															<div class="btn-group images-cropper-pro">
																<label title="Upload image file" for="inputImage" class="btn btn-primary img-cropper-cp">
																	<input type="file" accept="image/*" name="logo" id="inputImage" class="hide" required> Upload partner logo
																</label>
															</div>
															<span id="fileName" class="mt-2 text-success"></span> <b>[Image Size : Width(96) X Height(53)]</b>
															<?php $pic_path = "assets/img/partners/";
																$img=$pic_path."blank.jpg";
															?>
															<div class="mt-3 pull-right">
																<img id="previewImage"  src="<?= $img;?>" alt="Image Preview" 
																style="display:block; height:100px; width:200px; border:1px solid #ddd;">
															</div>
														</div>	
													</div>
												</div>
												
												<div class="modal-footer">
													<button type="submit" class="btn btn-primary">Add Partner</button>
												</div>
											</form>
										</div>
									</div>
								</div>
								<!-- Add Partner END/- -->
								
								<!-- Update partner -->
								<div id="updatepartner" class="modal  default-popup-PrimaryModal fade" role="dialog">
									<div class="modal-dialog">
										<div class="modal-content">
											<div class="modal-close-area modal-close-df">
												<a class="close" data-dismiss="modal" href="#"><i class="fa fa-close"></i></a>
											</div>
											<div class="modal-header">
												<h4 class="modal-title">Update Partner</h4>
												<b>[Image Size :  Width(96) X Height(53)]</b>
											</div>
											<form id="update_partner">
												<input type="hidden" name="action" value="update_partner">
												<input type="hidden" name="updateid" id="updateid">
												<div class="modal-body">
													<div class="row">
														<div class="col-lg-12 col-md-6 col-sm-6 col-xs-12">
															<div class="btn-group images-cropper-pro">
																<label title="Upload image file" for="cinputImage" class="btn btn-primary img-cropper-cp">
																	<input type="file" accept="image/*" name="clogo" id="cinputImage" class="hide" required> Change partner logo
																</label>
															</div>
															<span id="cfileName" class="mt-2 text-success"></span> 
															<div class="mt-3 pull-right">
																<img id="cpreviewImage"  src="<?= $img;?>" alt="Image Preview" 
																style="display:block; height:100px; width:200px; border:1px solid #ddd;">
															</div>
														</div>	
													</div>
												</div>
												<div class="modal-footer">
													<button type="submit" class="btn btn-primary">Update Partner</button>
												</div>
											</form>
										</div>
									</div>
								</div>
								<!-- Update partner END/- -->
								
								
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
				document.getElementById("cinputImage").addEventListener("change", function() {
					var fileName = this.files[0].name;
					document.getElementById("cfileName").textContent = fileName;
				});
				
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
				
				
				document.getElementById("cinputImage").addEventListener("change", function(event) {
					const file = event.target.files[0];
					if (file) {
						document.getElementById("cfileName").textContent = file.name;
						const reader = new FileReader();
						reader.onload = function(e) {
							const preview = document.getElementById("cpreviewImage");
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