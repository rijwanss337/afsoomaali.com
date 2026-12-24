<!doctype html>
<html class="no-js" lang="en">
<head>
<?php Include_Once(ROOT_PATH."/components/head_link.php");?>
</head>
<body>
<?php Include_Once(ROOT_PATH."/components/left_sidebar.php");
	
	$id = isset($_GET['id']) ? $_GET['id'] : '';
	$button ='Add SEO'; 
	$action ='add_seo'; 
	if(!empty($id)){
		$button ='Update';
		$action ='update_seo'; 
		$stmt = $pdo->query("SELECT * FROM pages where id=".$id);
		$records = $stmt->fetch();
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
									<h1> SEO (Search Engine Optimization)</h1>
									<h6 style="color:red;"> NOTE: The page link must be correct. Examples are already provided in the input box, and if the page link is incorrect, the page will not display on the front end.<br>
										Example: This link <b>https://afsoomaali.com/contact_us.php</b> with <b>contact_us.php</b> File Name.</h6>
								</div>
							</div>
							<div class="product-tab-list tab-pane fade active in">
								<div class="row">
									<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
										<div class="review-content-section">
											<form id="add_seo" action="#" class="add_seo">
												<div class="row">
													<div class="col-lg-12 col-md-6 col-sm-6 col-xs-12">
														<input type="hidden" name="action" value="<?= $action; ?>">
														<input type="hidden" name="update_id" value="<?= $id; ?>">
														<div class="form-group">
															<input name="page_name" value="<?= !empty($records['page_name'])? $records['page_name']: '' ?>" type="text" class="form-control" placeholder="Page Name. e.g. Somali Linguistic Corpus (SLC) | AfSoomaali" >
														</div>
														<div class="form-group">
															<input name="page_link" value="<?= !empty($records['page_link'])? $records['page_link']: '' ?>" type="url" class="form-control" placeholder="Page Link. e.g. https://afsoomaali.com/index.php (Please add page name with .php after URL)" >
														</div>
														<div class="form-group">
															<input name="slug" value="<?= !empty($records['slug'])? $records['slug']: '' ?>" type="text" class="form-control" placeholder="URL Slug e.g. web-design-services" >
														</div>
														<div class="form-group">
															<input name="meta_title" value="<?= !empty($records['meta_title'])? $records['meta_title']: '' ?>" type="text" class="form-control" placeholder="Meta Title e.g. Best Web Design Services"  >
														</div>
														<div class="form-group">
															<h3>Meta Description</h3><h6>Exp. Get professional and affordable web design services in Somali. We create fast, responsive and SEO-friendly websites for your business.</h6>
															<textarea name="meta_description" id="summernote1" type="text" class="form-control" placeholder="Meta Description"><?= !empty($records['meta_description'])? $records['meta_description']: '' ?></textarea>
														</div>
														
														<div class="form-group">
															<input name="meta_keywords" value="<?= !empty($records['meta_keywords'])? $records['meta_keywords']: '' ?>" type="text" class="form-control" placeholder="Meta Keywords e.g. web design, website development, SEO services"  >
														</div>
														
														<div class="form-group">
															<h3>Content</h3>
															<textarea name="content" id="summernote2" class="form-control" placeholder="content"><?= !empty($records['content'])? $records['content']: '' ?></textarea>
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-lg-12">
														<div class="payment-adress">
															<button type="submit" class="btn btn-primary waves-effect waves-light"><?= $button; ?></button>
															<a href="index.php?url=corpora" class="btn btn-warning">Back</a>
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
		<br><br>
		
		<?php Include_Once (ROOT_PATH."/components/account_footer.php");?>
	</div>
	<?php Include_Once (ROOT_PATH."/components/footer_link.php");?>
</body>

</html>				