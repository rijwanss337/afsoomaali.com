<!DOCTYPE html>
<html lang="en">
	
	<head>
		<?php 
			include_once ("includes/meta_desc_title.php");
			include("includes/css.php");
			?> 
		<link rel="stylesheet" href="assets/css/my_css.css">
	</head>
	
	<body class="body">
		<?php include("includes/header.php");?>
		<?php include("includes/collocations.php");?>
		<div class="user-area bg-2 py-100">
			<div class="container">
				<div class="row">
					<div class="col-lg-2">
						<?php include("includes/left-menu.php");?>
					</div>
					<div class="col-lg-10">
						<div class="user-wrapper">
							<div class="row">
								
								<!-------------Colocations-------------->
								
								<div class="card" style="margin-bottom:20px">
									<div class="card-header"><div class="card-header-icon"><i class="fas fa-link"></i></div><h2>Collocation Parameters</h2></div>
									<div class="card-body">
										<form method="GET">
											<div class="form-row">
												<div class="form-group">
													<label>Node Word</label>
													<input type="text" name="word" class="form-control" value="<?=htmlspecialchars($nodeWord)?>" placeholder="Enter node word..." autofocus>
												</div>
												<div class="form-group"><label>Language</label>
													<select name="lang" class="form-control">
														<option value="">All</option>
														<?php foreach($languages as $l): ?>
														<option value="<?=htmlspecialchars($l)?>" <?=$lang===$l?'selected':''?>><?=htmlspecialchars($l)?></option>
														<?php endforeach; ?>
													</select>
												</div>
												<div class="form-group"><label>Left Window</label>
													<input type="number" name="win_l" class="form-control" value="<?=$winL?>" min="1" max="5" style="width:70px">
												</div>
												<div class="form-group"><label>Right Window</label>
													<input type="number" name="win_r" class="form-control" value="<?=$winR?>" min="1" max="5" style="width:70px">
												</div>
												<div class="form-group"><label>Min Freq</label>
													<input type="number" name="min_freq" class="form-control" value="<?=$minFreq?>" min="1" style="width:70px">
												</div>
												<div class="form-group"><label>Measure</label>
													<select name="measure" class="form-control">
														<option value="freq"   <?=$measure==='freq'  ?'selected':''?>>Raw Frequency</option>
														<option value="mi"     <?=$measure==='mi'    ?'selected':''?>>Mutual Information</option>
														<option value="tscore" <?=$measure==='tscore'?'selected':''?>>t-score</option>
													</select>
												</div>
												<div style="display:flex;align-items:flex-end;gap:8px">
													<button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Analyze</button>
													<a href="adv_collocations.php" class="btn btn-secondary"><i class="fas fa-undo"></i></a>
												</div>
											</div>
										</form>
									</div>
								</div>
								
								<?php if ($nodeWord !== ''): ?>
								<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px; padding-left: calc(var(--bs-gutter-x) 1.5rem / 2);" class="myfix">
									<?php foreach ([['Node Freq',number_format($nodeFreq),'var(--primary)'],['Collocates',number_format(count($collocates)),'var(--accent)'],['Corpus Tokens',number_format($totalTokens),'#8b5cf6']] as [$lbl,$val,$clr]): ?>
									<div style="background:#fff;border:1px solid var(--border);border-radius:var(--radius);padding:14px;border-left:3px solid <?=$clr?>">
										<div style="font-size:1.2rem;font-weight:800;color:<?=$clr?>;font-family:'Nunito',sans-serif"><?=$val?></div>
										<div style="font-size:.65rem;text-transform:uppercase;letter-spacing:.1em;color:var(--muted);margin-top:3px"><?=$lbl?></div>
									</div>
									<?php endforeach; ?>
								</div>
								
								<div class="card">
									<div class="card-header">
										<div class="card-header-icon"><i class="fas fa-link"></i></div>
										<h2>Collocates of "<?=htmlspecialchars($nodeWord)?>"</h2>
										<span style="margin-left:auto;font-size:.72rem;color:var(--muted)"><?=number_format(count($collocates))?> collocates</span>
									</div>
									<?php if(empty($pageResults)): ?>
									<div class="empty-state"><i class="fas fa-link"></i><h3>No collocates found</h3><p>Lower min frequency or check word spelling</p></div>
									<?php else:
										$maxMI=max(array_column($collocates,'mi'))?:1;
										$maxTS=max(array_column($collocates,'ts'))?:1;
									?>
									<div style="overflow-x:auto">
										<table class="slc-table">
											<thead><tr>
												<th style="width:50px">Rank</th><th>Collocate</th>
												<th>Co-freq</th><th>Corpus Freq</th>
												<th>Mutual Info (MI)</th><th>t-score</th><th style="width:60px">KWIC</th>
											</tr></thead>
											<tbody>
												<?php $r=$rowNum = ($page-1)*$perPage+1; foreach($pageResults as $c): ?>
												<tr>
													<td class="mono" style="color:var(--muted);font-size:.72rem"><?=$r++?></td>
													<td><strong class="mono" style="color:var(--primary)"><?=htmlspecialchars($c['word'])?></strong></td>
													<td><strong class="mono"><?=number_format($c['fxy'])?></strong></td>
													<td class="mono" style="color:var(--muted)"><?=number_format($c['fy'])?></td>
													<td>
														<div class="freq-bar-wrap">
															<div class="freq-bar" style="width:<?=max(2,round(max(0,$c['mi'])/$maxMI*100))?>px;background:#3b82f6"></div>
															<span class="mono" style="font-size:.75rem"><?=number_format($c['mi'],3)?></span>
														</div>
													</td>
													<td>
														<div class="freq-bar-wrap">
															<div class="freq-bar" style="width:<?=max(2,round(max(0,$c['ts'])/$maxTS*100))?>px;background:var(--accent)"></div>
															<span class="mono" style="font-size:.75rem"><?=number_format($c['ts'],3)?></span>
														</div>
													</td>
													<td><a href="adv_kwic.php?q=<?=urlencode($c['word'])?>" class="btn btn-xs btn-secondary"><i class="fas fa-align-center"></i></a></td>
												</tr>
												<?php endforeach; ?>
											</tbody>
										</table>
									</div>
									
									<div class="card-footer">
										<nav class="pagination">
											<?php
											$pb = $_GET;
											if ($page>1): $pb['page']=1; ?>
											<a href="?<?= http_build_query($pb) ?>" class="page-link"><i class="fas fa-angle-double-left"></i></a>
											<?php $pb['page']=$page-1; ?>
											<a href="?<?= http_build_query($pb) ?>" class="page-link"><i class="fas fa-angle-left"></i></a>
											<?php endif; ?>
											<?php for ($i=max(1,$page-2);$i<=min($totalPages,$page+2);$i++): $pb['page']=$i; ?>
											<a href="?<?= http_build_query($pb) ?>" class="page-link <?= $i===$page?'active':'' ?>"><?= $i ?></a>
											<?php endfor; ?>
											<?php if ($page<$totalPages): $pb['page']=$page+1; ?>
											<a href="?<?= http_build_query($pb) ?>" class="page-link"><i class="fas fa-angle-right"></i></a>
											<?php $pb['page']=$totalPages; ?>
											<a href="?<?= http_build_query($pb) ?>" class="page-link"><i class="fas fa-angle-double-right"></i></a>
											<?php endif; ?>
											<span class="page-info"><?= (($page-1)*$perPage)+1 ?>–<?= min($page*$perPage,$totalHits) ?> of <?= number_format($totalHits) ?></span>
										</nav>
									</div>
									
									<?php endif; ?>
								</div>
								<?php else: ?>
								<div class="card"><div class="card-body">
									<div class="empty-state" style="padding:40px">
										<i class="fas fa-link" style="color:var(--primary);opacity:.25"></i>
										<h3>Enter a node word above</h3>
										<p>Collocations show which words appear together more than expected by chance.</p>
									</div>
								</div></div>
								<?php endif; ?>
								<!-------------Colocations End-------------->
								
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