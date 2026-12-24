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
				
				
				<div class="data-table-area mg-b-15">
					<div class="container-fluid">
						<div class="row">
							<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
								<div class="sparkline13-list">
									<div class="sparkline13-hd">
										<div class="main-sparkline13-hd">
											<h1>Corpuses <span class="table-project-n">Data</span> Table</h1>
										</div>
									</div>
									<div class="sparkline13-graph">
										<div class="datatable-dashv1-list custom-datatable-overright">
											<div class="modal-area-button">
												<a href="index.php?url=add_corpus" class="btn btn-primary waves-effect waves-light">Add Corpus</a>
												<a class="btn btn-success pull-left" href="#" data-toggle="modal" data-target="#importfile">Import File</a>
											</div>
											<table id="table" data-toggle="table" data-pagination="true" data-search="true" >
												<thead>
													<tr>
														<th>ID</th>
														<th data-field="name" data-searchable="false">Link</th>
														<th data-field="description" data-searchable="true">Description</th>
														<th data-field="language" data-searchable="false">Language</th>
														<th data-field="year" data-searchable="false">Year</th>
														<th>Action</th>
													</tr>
												</thead>
												<tbody>
													<?php 
														$stmt = $pdo->query("SELECT * FROM corpuses order by id desc");
														$records = $stmt->fetchAll(PDO::FETCH_ASSOC);
														foreach ($records as $key=>$row):
													?>
													<tr id="row-<?= $row['id']; ?>">
														
														<td><?= $k = $key + 1?></td>
														<td><a href="<?= $row['link']; ?>" target="_blank"><?= $row['url']; ?></a></td>
														<td><?= mb_strimwidth(strip_tags($row['description']), 0, 50, "..."); ?>
															<span style="display:none;">
																<?= strip_tags($row['description']); ?>
															</span>
														</td>
														<td><?= htmlspecialchars($row['language']); ?></td>
														<td><?= htmlspecialchars($row['year']); ?></td>
														<td class="datatable-ct"> 
															
															<a href="index.php?url=add_corpus&id=<?= $row['id']; ?>" data-toggle="tooltip" title="" class="pd-setting-ed" data-original-title="Edit"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>
															
															<a href="javascript:void(0);" data-id="<?= $row['id']; ?>" data-toggle="tooltip" title="" class="pd-setting-ed delete_corpus" data-original-title="Trash"><i class="fa fa-trash-o" aria-hidden="true"></i></a>
															
														</i>
													</td>
												</tr>
												<?php endforeach; ?>
											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- Static Table End -->
			
			<div id="importfile" class="modal modal-edu-general default-popup-PrimaryModal fade" role="dialog">
				<div class="modal-dialog">
					<div class="modal-content">
						<div class="modal-close-area modal-close-df">
							<a class="close" data-dismiss="modal" href="#"><i class="fa fa-close"></i></a>
						</div>
						<div class="modal-header">
							<h4 class="modal-title">File Upload</h4>
						</div>
						<form id="uploadForm" enctype="multipart/form-data">
							<input type="hidden" name="action" value="import_file">
							<div class="modal-body">
								<input type="file" name="file" class="form-control" required>
							</div>
							<div class="modal-footer">
								<button type="submit" class="btn btn-primary">Upload</button>
							</div>
						</form>
					</div>
				</div>
			</div>
			
			<br>
			
			<?php Include_Once (ROOT_PATH."/components/account_footer.php");?>
		</div>
		<?php Include_Once (ROOT_PATH."/components/footer_link.php");?>
	</body>
	
</html>			