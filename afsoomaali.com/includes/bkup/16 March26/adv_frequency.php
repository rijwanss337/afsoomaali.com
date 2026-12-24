<!DOCTYPE html>
<html lang="en">
	
	<head>
		<?php 
			include_once ("includes/meta_desc_title.php");
			include("includes/css.php");?> 
		<link rel="stylesheet" href="assets/css/my_css.css"> 
	</head>
	
	<body class="body">
		<?php include("includes/header.php");?>
		<?php include("includes/frequency.php");?>
		
		<div class="user-area bg-2 py-100">
			<div class="container">
				<div class="row">
					
					<div class="col-lg-2">
						<?php include("includes/left-menu.php");?>
					</div>
					<div class="col-lg-10">
						<div class="user-wrapper">
							<div class="row">      
								
								<!--------middel part-------->
								<!-- Filter Panel -->
								<div class="card">
									<div class="card-header">
										<div class="card-header-icon"><i class="fas fa-chart-bar"></i></div>
										<h2>Frequency Analysis</h2>
									</div>
									<div class="card-body">
										<form method="GET">
											<div class="form-row">
												<div class="form-group">
													<label>Filter Word</label>
													<input type="text" name="q" class="form-control" value="<?= htmlspecialchars($q) ?>" placeholder="Filter by word...">
												</div>
												<div class="form-group">
													<label>Language</label>
													<select name="lang" class="form-control">
														<option value="">All Languages</option>
														<?php foreach ($languages as $l): ?>
														<option value="<?= htmlspecialchars($l) ?>" <?= $lang===$l?'selected':'' ?>><?= htmlspecialchars($l) ?></option>
														<?php endforeach; ?>
													</select>
												</div>
												<div class="form-group">
													<label>Min Frequency</label>
													<input type="number" name="min_freq" class="form-control" value="<?= $minFreq ?>" min="1" style="width:80px">
												</div>
												<div class="form-group">
													<label>Stopwords</label>
													<select name="stopwords" class="form-control">
														<option value="yes" <?= $showStop?'selected':'' ?>>Include</option>
														<option value="no"  <?= !$showStop?'selected':'' ?>>Exclude</option>
													</select>
												</div>
												<div class="form-group">
													<label>Sort By</label>
													<select name="sort" class="form-control">
														<option value="freq_desc"  <?= $sortBy==='freq_desc' ?'selected':'' ?>>Frequency ↓</option>
														<option value="freq_asc"   <?= $sortBy==='freq_asc'  ?'selected':'' ?>>Frequency ↑</option>
														<option value="alpha_asc"  <?= $sortBy==='alpha_asc' ?'selected':'' ?>>A → Z</option>
														<option value="alpha_desc" <?= $sortBy==='alpha_desc'?'selected':'' ?>>Z → A</option>
													</select>
												</div>
												<div class="form-group">
													<label>Group Stats By</label>
													<select name="group" class="form-control">
														<option value="language" <?= $groupBy==='language'?'selected':'' ?>>Language</option>
														<option value="year"     <?= $groupBy==='year'    ?'selected':'' ?>>Year</option>
													</select>
												</div>
												<input type="hidden" name="page" value="1">
												<div style="display:flex;align-items:flex-end;gap:8px">
													<button type="submit" class="btn btn-primary"><i class="fas fa-chart-bar"></i> Analyze</button>
													<a href="adv_frequency.php" class="btn btn-secondary"><i class="fas fa-undo"></i> Reset</a>
												</div>
											</div>
										</form>
									</div>
								</div>
								
								<!-- Summary stats -->
								<div class="myfix" style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;">
									<?php
										$ttr = $totalTokens > 0 ? $totalTypes / $totalTokens : 0;
										$cards = [
										['Total Tokens',  number_format($totalTokens), 'var(--primary)',  'fas fa-font'],
										['Unique Types',  number_format($totalTypes),  'var(--accent)',   'fas fa-list'],
										['Type-Token Ratio', number_format($ttr*100,2).'%', '#8b5cf6',   'fas fa-percentage'],
										['Corpus Entries',number_format(count($rows ?? [])), '#f59e0b',   'fas fa-database'],
										];
										foreach ($cards as [$lbl,$val,$col,$ico]):
									?>
									<div style="background:#fff;border:1px solid var(--border);border-radius:var(--radius);padding:14px 16px;border-top:3px solid <?=$col?>">
										<div style="font-size:1.3rem;font-weight:800;color:<?=$col?>;font-family:'Nunito',sans-serif;line-height:1"><?=$val?></div>
										<div style="font-size:.65rem;text-transform:uppercase;letter-spacing:.1em;color:var(--muted);margin-top:4px">
											<i class="<?=$ico?>"></i> <?=$lbl?>
										</div>
									</div>
									<?php endforeach; ?>
								</div>
								
								<div  class="myfix adjust">
									
									<!-- Word Frequency Table -->
									<div class="card">
										<div class="card-header">
											<div class="card-header-icon"><i class="fas fa-table"></i></div>
											<h2>Word Frequency List</h2>
											<span style="margin-left:auto;font-size:.72rem;color:var(--muted)"><?= number_format($totalTypes) ?> words</span>
										</div>
										
										<?php if (empty($pageData)): ?>
										<div class="empty-state"><i class="fas fa-chart-bar"></i><h3>No data</h3><p>Adjust filters or load corpus</p></div>
										<?php else: ?>
										<div style="overflow-x:auto">
											<table class="slc-table">
												<thead>
													<tr>
														<th style="width:50px">Rank</th>
														<th><a href="<?=freqUrl(['sort'=>$sortBy==='alpha_asc'?'alpha_desc':'alpha_asc','page'=>1])?>" style="text-decoration:none;color:inherit">Word</a></th>
														<th><a href="<?=freqUrl(['sort'=>$sortBy==='freq_desc'?'freq_asc':'freq_desc','page'=>1])?>" style="text-decoration:none;color:inherit">Freq</a></th>
														<th>Distribution</th>
														<th>% Tokens</th>
														<th>Per 1M</th>
														<th style="width:60px">KWIC</th>
													</tr>
												</thead>
												<tbody>
													<?php
														// Build rank map
														$rankMap = [];
														$allSorted = $wordFreq;
														arsort($allSorted);
														$rk=1; foreach($allSorted as $w=>$f) { $rankMap[$w]=$rk++; }
														$rowNum = ($page-1)*$perPage+1;
														foreach ($pageData as $word => $freq):
														$pct = $totalTokens>0 ? $freq/$totalTokens*100 : 0;
														$pmw = $totalTokens>0 ? $freq/$totalTokens*1000000 : 0;
														$bw  = max(2, round($freq/$maxFreq*180));
													?>
													<tr>
														<td class="mono" style="color:var(--muted);font-size:.72rem"><?= $rankMap[$word] ?? $rowNum ?></td>
														<td><strong class="mono" style="color:var(--primary)"><?= htmlspecialchars($word) ?></strong></td>
														<td><strong class="mono"><?= number_format($freq) ?></strong></td>
														<td>
															<div class="freq-bar-wrap">
																<div class="freq-bar" style="width:<?=$bw?>px"></div>
																<span style="font-size:.7rem;color:var(--muted)"><?= number_format($pct,2) ?>%</span>
															</div>
														</td>
														<td class="mono" style="font-size:.75rem;color:var(--muted)"><?= number_format($pct,4) ?>%</td>
														<td class="mono" style="font-size:.75rem"><?= number_format($pmw,1) ?></td>
														<td>
															<a href="adv_kwic.php?q=<?=urlencode($word)?>&lang=<?=urlencode($lang)?>" class="btn btn-xs btn-secondary" title="KWIC">
																<i class="fas fa-align-center"></i>
															</a>
														</td>
													</tr>
													<?php $rowNum++; endforeach; ?>
												</tbody>
											</table>
										</div>
										<div class="card-footer">
											<nav class="pagination">
												<?php $pb=$_GET;
												if ($page>1): $pb['page']=1; ?><a href="?<?=http_build_query($pb)?>" class="page-link"><i class="fas fa-angle-double-left"></i></a>
												<?php $pb['page']=$page-1; ?><a href="?<?=http_build_query($pb)?>" class="page-link"><i class="fas fa-angle-left"></i></a>
												<?php endif; ?>
												<?php for ($i=max(1,$page-2);$i<=min($totalPages,$page+2);$i++): $pb['page']=$i; ?>
												<a href="?<?=http_build_query($pb)?>" class="page-link <?=$i===$page?'active':''?>"><?=$i?></a>
												<?php endfor; ?>
												<?php if ($page<$totalPages): $pb['page']=$page+1; ?><a href="?<?=http_build_query($pb)?>" class="page-link"><i class="fas fa-angle-right"></i></a>
												<?php $pb['page']=$totalPages; ?><a href="?<?=http_build_query($pb)?>" class="page-link"><i class="fas fa-angle-double-right"></i></a>
												<?php endif; ?>
												<span class="page-info"><?=(($page-1)*$perPage)+1?>–<?=min($page*$perPage,$totalTypes)?> / <?=number_format($totalTypes)?></span>
											</nav>
										</div>
										<?php endif; ?>
									</div>
								
									<div>
										<!--div class="card">
											<div class="card-header">
												<div class="card-header-icon"><i class="fas fa-chart-pie"></i></div>
												<h2>By <?= ucfirst($groupBy) ?></h2>
											</div>
											<div class="card-body" style="padding:0">
												<?php if (empty($groupStats)): ?>
												<div class="empty-state" style="padding:24px"><i class="fas fa-chart-pie"></i><h3>No data</h3></div>
												<?php else:
													$maxGrp = max($groupStats);
												?>
												<table class="slc-table">
													<thead><tr><th><?= ucfirst($groupBy) ?></th><th>Entries</th><th>%</th></tr></thead>
													<tbody>
														<?php foreach ($groupStats as $grp => $cnt):
															$gpct = count($rows) > 0 ? $cnt/count($rows)*100 : 0;
														?>
														<tr>
															<td><span class="badge badge-<?= $groupBy==='year'?'gray':'teal' ?>"><?= htmlspecialchars($grp) ?></span></td>
															<td><strong class="mono"><?= number_format($cnt) ?></strong></td>
															<td>
																<div class="freq-bar-wrap">
																	<div class="freq-bar" style="width:<?= round($cnt/$maxGrp*80) ?>px;background:var(--accent)"></div>
																	<span style="font-size:.7rem;color:var(--muted)"><?= number_format($gpct,1) ?>%</span>
																</div>
															</td>
														</tr>
														<?php endforeach; ?>
													</tbody>
												</table>
												<?php endif; ?>
											</div>
										</div-->
										
										<?php if (!empty($wordFreq)): ?>
										<?php arsort($wordFreq); $top10=array_slice($wordFreq,0,10,true); $mx=max($top10); ?>
										<div class="card">
											<div class="card-header">
												<div class="card-header-icon"><i class="fas fa-trophy"></i></div>
												<h2>Top 10 Words</h2>
											</div>
											<div class="card-body" style="padding:12px 16px">
												<?php foreach ($top10 as $w => $f): ?>
												<div style="display:flex;align-items:center;gap:8px;margin-bottom:7px">
													<span class="mono" style="font-size:.78rem;font-weight:700;color: #3498db;min-width:120px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
														<?= htmlspecialchars($w) ?>
													</span>
													<div style="flex:1;height:6px;background:#e2e8f0;border-radius:3px;overflow:hidden">
														<div style="height:100%;width:<?= round($f/$mx*100) ?>%;background:var(--primary);border-radius:3px"></div>
													</div>
													<span class="mono" style="font-size:.72rem;color:var(--muted);min-width:30px;text-align:right"><?= $f ?></span>
												</div>
												<?php endforeach; ?>
											</div>
										</div>
										<?php endif; ?>
									</div>
									
								</div>
								<!--------middel part end-------->
								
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