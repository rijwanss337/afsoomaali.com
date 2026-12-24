<!doctype html>
<html class="no-js" lang="en">
	<head>
		<?php Include_Once(ROOT_PATH."/components/head_link.php");?>
	</head>
	<body>
		<?php Include_Once(ROOT_PATH."/components/left_sidebar.php");
			$id = isset($_GET['id']) ? $_GET['id'] : '';
			$button ='submit'; 
			$action ='add_blog'; 
			if(!empty($id)){
				$button ='Update';
				$action ='update_blog'; 
				$stmt = $pdo->query("SELECT * FROM blogs where id=".$id);
				$records = $stmt->fetchAll(PDO::FETCH_ASSOC);
			}
			
			$pic_path = "assets/img/blogs/";
			$full_pic_path = $pic_path.$id.".png";
			$img=file_exists($full_pic_path)? $full_pic_path:$pic_path."blank.jpg";
			
			$img_exists = file_exists($full_pic_path);
			$vlink_exists = !empty($records[0]['vlink']);
			
			if ($img_exists) {
				$img_input_disabled = '';  
				$url_input_disabled = 'disabled';
				} elseif ($vlink_exists) {
				$img_input_disabled = 'disabled';
				$url_input_disabled = ''; 
				} else {
				$img_input_disabled = '';
				$url_input_disabled = '';
			}
		?>
		
		<!-- Start Welcome area -->
		<div class="all-content-wrapper">
			<?php Include_Once(ROOT_PATH."/components/mobile_area.php"); ?>
			<div class="header-advance-area">
				<?php Include_Once(ROOT_PATH."/components/profile_logout.php");?>
				
				
				<div class="data-table-area mg-b-15">
					<div class="container-fluid">
						<div class="row">
							<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
								<div class="sparkline13-list">
									<div class="sparkline13-hd">
										<div class="main-sparkline13-hd">
											<h1>Blog</h1>
										</div>
									</div>
									<div class="product-tab-list tab-pane fade active in">
										<div class="row">
											<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
												<div class="review-content-section">
													<form id="add_blog" action="#" class="add-department">
														<div class="row">
															<div class="col-lg-12 col-md-6 col-sm-6 col-xs-12">
																<input type="hidden" name="action" value="<?= $action; ?>">
																<input type="hidden" name="update_id" value="<?= $id; ?>">
																<div class="form-group">
																	<input name="title" value="<?= !empty($records[0]['title'])? $records[0]['title']: '' ?>" type="text" class="form-control" placeholder="Blog Title" required>
																</div>
																
																<!-- Image Input -->
																<div class="form-group">
																	<label for="inputImage" class="btn btn-primary">Change Pic
																		<input type="file" accept="image/*" name="pic" id="inputImage" style="display:none" <?= $img_input_disabled;?>>
																	</label>
																	<br>
																	<small id="imageError" style="color:red;"></small>
																</div>
																
																<!-- Preview -->
																<div class="mt-3">
																	<img id="previewImage" src="<?= $img;?>" alt="Preview"
																	style="display:block; height:100px; width:100px; border:1px solid #ddd;">
																</div>
																
																<div class="form-group mt-3">
																	<input type="url" name="vlink" id="videoUrl" class="form-control" value="<?= !empty($records[0]['vlink'])? $records[0]['vlink']: '' ?>" placeholder="Video Link Here" <?= $url_input_disabled;?> >
																	<small id="urlError" style="color:red;"></small>
																</div>
																
																<div class="form-group">
																	<textarea name="description" id="summernote2" class="form-control" placeholder="description" required><?= !empty($records[0]['description'])? $records[0]['description']: '' ?></textarea>
																</div>
															</div>
														</div>
														<div class="row">
															<div class="col-lg-12">
																<div class="payment-adress">
																	<button type="submit" class="btn btn-primary waves-effect waves-light"><?= $button; ?></button>
																	<a href="index.php?url=blog_list" class="btn btn-warning">Back</a>
																</div>
															</div>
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
				<!-- Static Table End -->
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
					$(document).ready(function() {
						
						function validateFields() {
							var imageSelected = $('#inputImage').get(0).files.length > 0;
							var urlValue = $('#videoUrl').val().trim();
							var urlPattern = /^(https?:\/\/)[^\s$.?#].[^\s]*$/;
							
							$('#imageError').text('');
							$('#urlError').text('');
							
							if(imageSelected && urlValue !== '') {
								$('#imageError').text('You can upload either Image or Video URL, not both.');
								$('#urlError').text('You can upload either Image or Video URL, not both.');
								return false;
							}
							
							if(!imageSelected && urlValue === '') {
								$('#imageError').text('Please upload an Image or provide a Video URL.');
								return false;
							}
							
							if(urlValue !== '' && !urlPattern.test(urlValue)) {
								$('#urlError').text('Please enter a valid URL (must start with http:// or https://)');
								return false;
							}
							
							return true;
						}
						
						$('#inputImage').on('change', function() {
							var file = this.files[0];
							
							if(file) {
								var reader = new FileReader();
								reader.onload = function(e) {
									$('#previewImage').attr('src', e.target.result);
								}
								reader.readAsDataURL(file);
								} else {
								$('#previewImage').attr('src', 'assets/img/blogs/blank.jpg');
							}
							
							if(file) {
								$('#videoUrl').val('').prop('disabled', true);
								} else {
								$('#videoUrl').prop('disabled', false);
							}
							
							validateFields();
						});
						
						$('#videoUrl').on('input', function() {
							var urlValue = $(this).val().trim();
							if(urlValue !== '') {
								$('#inputImage').val('').prop('disabled', true);
								$('#previewImage').attr('src', 'assets/img/blogs/blank.jpg');
								} else {
								$('#inputImage').prop('disabled', false);
							}	
							validateFields();
						});
						
						$('#mediaForm').on('submit', function(e) {
							if(!validateFields()) {
								e.preventDefault();
							}
						});
						
					});
				</script>
				<?php Include_Once (ROOT_PATH."/components/account_footer.php");?>
			</div>
			<?php Include_Once (ROOT_PATH."/components/footer_link.php");?>
		</body>
		
	</html>														