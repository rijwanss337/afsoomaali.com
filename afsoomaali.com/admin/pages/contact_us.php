<!doctype html>
<html class="no-js" lang="en">
	<head>
		<?php Include_Once(ROOT_PATH."/components/head_link.php");?>
	</head>
	<body>
		<?php Include_Once(ROOT_PATH."/components/left_sidebar.php");
			
			$stmt = $pdo->query("SELECT * FROM contact where id=1");
			$desc =  $stmt->fetch();
			$id=$desc['id'];
			$button ='submit'; 
			if(!empty($id)){
				$button ='Update';
				$stmt = $pdo->query("SELECT * FROM contact where id=".$id);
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
											<h1>Contact Us</h1>
										</div>
									</div>
									<div class="product-tab-list tab-pane fade active in">
										<div class="row">
											<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
												<div class="review-content-section">
													 <form id="contact_us" action="#" class="contact_us">
                                                    <div class="row">
                                                        <div class="col-lg-12 col-md-6 col-sm-6 col-xs-12">
														<input type="hidden" name="action" value="contact_us">
														<input type="hidden" name="update_id" value="<?= $id; ?>">
                                                            <div class="form-group">
                                                                <input name="phone" value="<?= !empty($records['phone'])? $records['phone']: '' ?>" type="number" class="form-control" placeholder="Phone Number" required>
                                                            </div>
															<div class="form-group">
                                                                <input name="alter_phone" value="<?= !empty($records['alter_phone'])? $records['alter_phone']: '' ?>" type="number" class="form-control" placeholder="Alternate Phone" required>
                                                            </div>
                                                            <div class="form-group">
                                                                <input name="email" value="<?= !empty($records['email'])? $records['email']: '' ?>" type="text" class="form-control" placeholder="Email"  required>
                                                            </div>
															 <div class="form-group">
                                                                <input name="website" value="<?= !empty($records['website'])? $records['website']: '' ?>" type="text" class="form-control" placeholder="website"  required>
                                                            </div>
															<div class="form-group">
                                                                <textarea name="address_link"  type="text" class="form-control" placeholder="Address Link"><?= !empty($records['address_link'])? $records['address_link']: '' ?></textarea>
                                                            </div>
                                                             
															<div class="form-group">
															<h3>Address</h3>
                                                                <textarea name="address" id="summernote2" class="form-control" placeholder="address"><?= !empty($records['address'])? $records['address']: '' ?></textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-lg-12">
                                                            <div class="payment-adress">
                                                                <button type="submit" class="btn btn-primary waves-effect waves-light"><?= $button; ?></button>
																<a href="index.php" class="btn btn-warning">Home</a>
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