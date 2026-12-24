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
															<h4> Get in Touch</h4>
															<div class="asset-inner ">
																<table  >
																	<tr>
																		<th>No</th>
																		<th>Name </th>
																		<th>From</th>
																		<th>To</th>
																		<th>Phone</th>
																		<th>Description</th>
																		<th>Actoin</th>
																	</tr>
																	<?php 
																		$stmt = $pdo->query("SELECT * FROM email ORDER BY id DESC");
																		$records = $stmt->fetchAll(PDO::FETCH_ASSOC);
																		foreach ($records as $key=>$row):
																	?>
																	<tr id="row-<?= $row['id']; ?>">
																		<td><?= $k = $key + 1?></td>
																		<td><?= $row['name']; ?></td>
																		<td><?= $row['from_email']; ?></td>
																		<td><?= $row['to_email']; ?></td>
																		<td><?= $row['phone']; ?></td>
																		<td><?= mb_strimwidth(strip_tags($row['description']), 0, 50, "..."); ?></td>
																		<td>
																			<a href="javascript:void(0);" data-id="<?= $row['id']; ?>" data-toggle="modal" data-target="#viewemail" class="get_info_email"><i class="fa fa-eye" aria-hidden="true"></i></a>
																			
																			<a href="javascript:void(0);" data-id="<?= $row['id']; ?>" data-toggle="tooltip" title="Trash" class="pd-setting-ed delete_email"><i class="fa fa-trash-o" aria-hidden="true"></i></a>
																			
																		</td>
																	</tr>
																	<?php endforeach; ?>
																</table>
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
				
				<!-- Update User -->
				<div id="viewemail" class="modal modal-edu-general default-popup-PrimaryModal fade" role="dialog">
					<div class="modal-dialog">
						<div class="modal-close-area modal-close-df">
							<a class="close" data-dismiss="modal" href="#"><i class="fa fa-close"></i></a>
						</div>
						<table align="center" width="600" cellpadding="0" cellspacing="0" style="background:#ffffff; margin:30px auto; border-radius:8px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.08);">
							<tr>
								<td style="background:#2c3e50; padding:20px; text-align:center;">
									<h2 style="color:#ffffff; margin:0;">Get in Touch From <span class="email_username"></span></h2>
								</td>
							</tr>
							<tr>
								<td style="padding:30px; color:#333333; font-size:14px; line-height:1.6;">
									<p>You have received a message from your website contact form on <strong><span id="email_date"></span></strong></p>
									<table width="100%" cellpadding="8" cellspacing="0" style="border-collapse:collapse; margin-top:15px;">
										<tr>
											<td style="background:#f2f2f2; font-weight:bold; width:120px;">Name</td>
											<td><span class="email_username"></span></td>
										</tr>
										<tr>
											<td style="background:#f2f2f2; font-weight:bold;">Email</td>
											<td><span id="user_email"></span></td>
										</tr>
										<tr>
											<td style="background:#f2f2f2; font-weight:bold;">Phone</td>
											<td><span id="email_number"></span></td>
										</tr>
										<tr>
											<td style="background:#f2f2f2; font-weight:bold; vertical-align:top;">Message</td>
											<td><span id="email_body"></span></td>
										</tr>
									</table>
									
								</td>
							</tr>
							
							<!-- Footer -->
							<tr>
								<td style="background:#ecf0f1; padding:15px; text-align:center; font-size:12px; color:#777;">
									© <?= date('Y');?> https://afsoomaali.com/. All rights reserved.
								</td>
							</tr>
							
						</table>
					</div>
				</div>
				<!-- Update User END/- -->
				
				<br>
				<?php Include_Once (ROOT_PATH."/components/account_footer.php");?>
			</div>
			<?php Include_Once (ROOT_PATH."/components/footer_link.php");?>
		</body>
		
	</html>								