<!doctype html>
<html class="no-js" lang="en">
	<head>
		<?php Include_Once(ROOT_PATH."/components/head_link.php");?>
		<style>
			.adjust_wrap{
			/* overflow-y: scroll; 
			overflow-x: hidden;  */
			max-width: 230px;
			word-wrap: break-word;
			white-space: normal !important;
			}
			.product-status-wrap.drp-lst table td {
			padding: 10px;
			/* border-top: 1px solid #e9ecef; */
			}
		</style>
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
															<h4> List Of Blog</h4>
															<div class="add-product">
																<a class="btn btn-primary" href="index.php?url=blog"> <i class="fa fa-plus" aria-hidden="true"></i> Add Blog</a>
															</div>
															<div class="asset-inner ">
																<table  >
																	<tr>
																		<th>No</th>
																		<th>Title </th>
																		<th>Description</th>
																		<th>Action</th>
																	</tr>
																	<?php 
																		$stmt = $pdo->query("SELECT * FROM blogs ORDER BY id DESC");
																		$records = $stmt->fetchAll(PDO::FETCH_ASSOC);
																		foreach ($records as $key=>$row):
																	?>
																	<tr id="row-<?= $row['id']; ?>">
																		<td><?= $k = $key + 1?></td>
																		<td><?= mb_strimwidth($row['title'], 0, 50, "..."); ?></td>
																		<td class="adjust_wrap">
																			<?= mb_strimwidth(strip_tags(html_entity_decode($row['description'])), 0, 100, "..."); ?> 
																		</td>
																		
																		<td>
																			<a href="index.php?url=blog&id=<?= $row['id']; ?>" data-toggle="tooltip" title="" class="pd-setting-ed" data-original-title="Edit"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>
																			
																			<a href="javascript:void(0);" data-id="<?= $row['id']; ?>" data-toggle="tooltip" title="" class="pd-setting-ed delete_blog" data-original-title="Trash"><i class="fa fa-trash-o" aria-hidden="true"></i></a>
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
				
				<br>
				<?php Include_Once (ROOT_PATH."/components/account_footer.php");?>
			</div>
			<?php Include_Once (ROOT_PATH."/components/footer_link.php");?>
		</body>
		
	</html>														