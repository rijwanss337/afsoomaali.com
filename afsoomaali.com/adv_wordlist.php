<!DOCTYPE html>
<html lang="en">
	
	<head>
		<meta charset="UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<title>Afsoonmali.com</title>
		<?php include("includes/css.php");?> 
		<link rel="stylesheet" href="assets/css/my_css.css"> 
	</head>
	
	<body class="body">
		<?php include("includes/header.php");?>
		<?php include("includes/worldlist.php");?>
		<div class="user-area bg-2 py-100">
			<div class="container">
				<div class="row">
					<div class="col-lg-2">
						<?php include("includes/left-menu.php");?>
					</div>
					<div class="col-lg-10">
						<div class="user-wrapper">
							<div class="row">
								
								<!----World List------>
								<!-- Filters -->
								<div class="card" style="margin-bottom:16px">
								<div class="card-header">
										<div class="card-header-icon"><i class="fas fa-list-ul"></i></div>
										<h2>Word List</h2>
									</div>
									<div class="card-body">
										<form method="GET">
											<div class="form-row">
												<div class="form-group">
													<label>Language</label>
													<select name="lang" class="form-control">
														<option value="">All Languages</option>
														<?php foreach ($languages as $l): ?>
														<option value="<?=htmlspecialchars($l)?>" <?=$lang===$l?'selected':''?>><?=htmlspecialchars($l)?></option>
														<?php endforeach; ?>
													</select>
												</div>
												<div class="form-group">
													<label>Year</label>
													<select name="year" class="form-control">
														<option value="">All Years</option>
														<?php foreach ($years_list as $y): ?>
														<option value="<?=htmlspecialchars($y)?>" <?=$year===$y?'selected':''?>><?=htmlspecialchars($y)?></option>
														<?php endforeach; ?>
													</select>
												</div>
												<div class="form-group">
													<label>Per Page</label>
													<select name="per_page" class="form-control">
														<?php foreach ([10,25,50,100] as $pp): ?>
														<option value="<?=$pp?>" <?=$perPage===$pp?'selected':''?>><?=$pp?></option>
														<?php endforeach; ?>
													</select>
												</div>
												<input type="hidden" name="sort" value="<?=htmlspecialchars($sortBy)?>">
												<input type="hidden" name="dir"  value="<?=htmlspecialchars($sortDir)?>">
												<input type="hidden" name="page" value="1">
												<div style="display:flex;align-items:flex-end;gap:8px">
													<button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Filter</button>
													<a href="adv_wordlist.php" class="btn btn-secondary btn-sm"><i class="fas fa-undo"></i> Reset</a>
												</div>
											</div>
										</form>
									</div>
								</div>
								
								<div class="card" style="margin-top:0px;">
									<div class="card-header">
										<div class="card-header-icon"><i class="fas fa-list-ul"></i></div>
										<h2>Corpus Entries</h2>
										<span style="margin-left:auto;font-size:.72rem;color:var(--muted)">
											<?= number_format($total) ?> entries · Page <?=$page?> / <?=$totalPages?>
										</span>
									</div>
									
									<?php if (isset($dbError)): ?>
									<div class="alert alert-warning" style="margin:16px"><i class="fas fa-exclamation-triangle"></i> <?=htmlspecialchars($dbError)?></div>
									<?php elseif (empty($rows)): ?>
									<div class="empty-state"><i class="fas fa-database"></i><h3>No entries</h3><p>No corpus entries match the filter</p></div>
									<?php else: ?>
									<div style="overflow-x:auto">
										<table class="slc-table">
											<thead>
												<tr>
													<th><a href="<?=wlSortUrl('id')?>" style="text-decoration:none;color:inherit">ID<?=wlSortIcon('id')?></a></th>
													<th><a href="<?=wlSortUrl('url')?>" style="text-decoration:none;color:inherit">URL<?=wlSortIcon('url')?></a></th>
													<th><a href="<?=wlSortUrl('language')?>" style="text-decoration:none;color:inherit">Language<?=wlSortIcon('language')?></a></th>
													<th><a href="<?=wlSortUrl('year')?>" style="text-decoration:none;color:inherit">Year<?=wlSortIcon('year')?></a></th>
													<th>Description</th>
													<th><a href="<?=wlSortUrl('created_at')?>" style="text-decoration:none;color:inherit">Added<?=wlSortIcon('created_at')?></a></th>
													<th style="width:90px">Actions</th>
												</tr>
											</thead>
											<tbody>
												<?php foreach ($rows as $row): ?>
												<tr>
													<td class="mono" style="color:var(--muted);font-size:.72rem"><?=$row['id']?></td>
													<td>
														<strong style="color:var(--text)"><a href="<?= $row['link'];?>"> <?=htmlspecialchars($row['url'])?></a></strong>
													</td>
													<td><span class="badge badge-blue"><?=htmlspecialchars($row['language'])?></span></td>
													<td><span class="badge badge-gray"><?=htmlspecialchars($row['year'])?></span></td>
													<td style="max-width:300px;font-size:.76rem;color:var(--muted)">
														<?php $d=$row['description']??''; echo htmlspecialchars(mb_substr($d,0,120).(mb_strlen($d)>120?'…':'')); ?>
													</td>
													<td style="font-size:.7rem;color:var(--muted);white-space:nowrap">
														<?=$row['created_at']?date('d M Y',strtotime($row['created_at'])):'—'?>
													</td>
													<td>
														<div style="display:flex;gap:4px">
															<a href="search.php?q=<?=urlencode($row['name'])?>" class="btn btn-xs btn-secondary" title="Search"><i class="fas fa-search"></i></a>
															<a href="adv_kwic.php?q=<?=urlencode($row['name'])?>" class="btn btn-xs btn-secondary" title="KWIC"><i class="fas fa-align-center"></i></a>
														</div>
													</td>
												</tr>
												<?php endforeach; ?>
											</tbody>
										</table>
									</div>
									
									<div class="card-footer">
										<nav class="pagination">
											<?php $pb=array_merge($_GET,['sort'=>$sortBy,'dir'=>$sortDir]);
											if ($page>1): $pb['page']=1; ?><a href="?<?=http_build_query($pb)?>" class="page-link"><i class="fas fa-angle-double-left"></i></a>
											<?php $pb['page']=$page-1; ?><a href="?<?=http_build_query($pb)?>" class="page-link"><i class="fas fa-angle-left"></i></a>
											<?php endif; ?>
											<?php for ($i=max(1,$page-2);$i<=min($totalPages,$page+2);$i++): $pb['page']=$i; ?>
											<a href="?<?=http_build_query($pb)?>" class="page-link <?=$i===$page?'active':''?>"><?=$i?></a>
											<?php endfor; ?>
											<?php if ($page<$totalPages): $pb['page']=$page+1; ?><a href="?<?=http_build_query($pb)?>" class="page-link"><i class="fas fa-angle-right"></i></a>
											<?php $pb['page']=$totalPages; ?><a href="?<?=http_build_query($pb)?>" class="page-link"><i class="fas fa-angle-double-right"></i></a>
											<?php endif; ?>
											<span class="page-info"><?=(($page-1)*$perPage)+1?>–<?=min($page*$perPage,$total)?> of <?=number_format($total)?></span>
										</nav>
									</div>
									<?php endif; ?>
								</div>
								<!----World List End------>
								
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<?php include("includes/footer.php");?>
		<?php include("includes/js.php");?>
	</body>
	
</html>