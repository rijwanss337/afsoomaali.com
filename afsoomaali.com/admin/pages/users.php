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
															<h4> List Of Users</h4>
															<div class="add-product">
																<a class="btn btn-primary" href="#" data-toggle="modal" data-target="#adduser"> <i class="fa fa-plus" aria-hidden="true"></i> Add User</a>
															</div>
															<div class="asset-inner ">
																<table  >
																	<tr>
																		<th>No</th>
																		<th>Name </th>
																		<th>Username</th>
																		<th>Date Create</th>
																		<th>Status</th>
																		<th>Actoin</th>
																	</tr>
																	<?php 
																		$stmt = $pdo->query("SELECT * FROM users ORDER BY id DESC");
																		$records = $stmt->fetchAll(PDO::FETCH_ASSOC);
																		foreach ($records as $key=>$row):
																	?>
																	<tr id="row-<?= $row['id']; ?>">
																		<td><?= $k = $key + 1?></td>
																		<td><?= $row['name']; ?></td>
																		<td><?= $row['username']; ?></td>
																		<td><?= $row['created_at']; ?></td>
																		<td>
																			<a href="javascript:void(0);" data-ids="<?= $row['id']; ?>" class="<?=  ($row['status']=='active')?'pd-setting':'ds-setting'; ?> active_deactive">
																				<?= ucfirst($row['status']);?>
																			</a>
																		</td>
																		
																		<td>
																			<a href="javascript:void(0);" data-id="<?= $row['id']; ?>" data-toggle="modal" data-target="#updateuser" class="get_info_for_update_user"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>
																			<?php if($row['status']=='deactive') { ?>
																				<a href="javascript:void(0);" data-id="<?= $row['id']; ?>" data-toggle="tooltip" title="Trash" class="pd-setting-ed delete_usr"><i class="fa fa-trash-o" aria-hidden="true"></i></a>
																			<?php } ?>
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
				
				
				<!-- Add New User -->
				<div id="adduser" class="modal modal-edu-general default-popup-PrimaryModal fade" role="dialog">
					<div class="modal-dialog">
						<div class="modal-content">
							<div class="modal-close-area modal-close-df">
								<a class="close" data-dismiss="modal" href="#"><i class="fa fa-close"></i></a>
							</div>
							<div class="modal-header">
								<h4 class="modal-title">Add User Information</h4>
							</div>
							<form id="add_user">
								<input type="hidden" name="action" value="add_user">
								<div class="modal-body">
									<div class="row">
										<div class="col-lg-12 col-md-6 col-sm-6 col-xs-12">
											<div class="form-group">
												<input name="name" id="name" type="text" class="form-control" placeholder="Name" required>
											</div>
											<div class="form-group">
												<input name="username" id="username" type="text" class="form-control" placeholder="Username" required>
											</div>
											<div class="form-group">
												<input name="password" id="password" type="password" class="form-control" placeholder="Password" required>
											</div> 
											<div class="form-group">
												<input name="cpassword" id="cpassword" type="password" class="form-control" placeholder="Confirm Password" required>
											</div>
										</div>	
									</div>
									
								</div>
								<div class="modal-footer">
									<button type="submit" class="btn btn-primary">Add</button>
								</div>
							</form>
						</div>
					</div>
				</div>
				<!-- Add New User END/- -->
				
				<!-- Update User -->
				<div id="updateuser" class="modal modal-edu-general default-popup-PrimaryModal fade" role="dialog">
					<div class="modal-dialog">
						<div class="modal-content">
							<div class="modal-close-area modal-close-df">
								<a class="close" data-dismiss="modal" href="#"><i class="fa fa-close"></i></a>
							</div>
							<div class="modal-header">
								<h4 class="modal-title">Update User Information</h4>
							</div>
							<form id="update_user">
								<input type="hidden" name="action" value="update_user">
								<input type="hidden" name="updateid" id="updateid">
								<div class="modal-body">
									<div class="row">
										<div class="col-lg-12 col-md-6 col-sm-6 col-xs-12">
											<div class="form-group">
												<input name="uname" id="uname" type="text" class="form-control" placeholder="Name" required>
											</div>
											<div class="form-group">
												<input name="usrname" id="usrname" type="text" class="form-control" placeholder="Username" required>
											</div>
										</div>	
									</div>
									
								</div>
								<div class="modal-footer">
									<button type="submit" class="btn btn-primary">Update</button>
								</div>
							</form>
						</div>
					</div>
				</div>
				<!-- Update User END/- -->
				
				<br>
				<?php Include_Once (ROOT_PATH."/components/account_footer.php");?>
			</div>
			<?php Include_Once (ROOT_PATH."/components/footer_link.php");?>
		</body>
		
	</html>						