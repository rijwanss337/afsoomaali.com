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
		<?php include("includes/kwic.php");?>
		<div class="user-area bg-2 py-100">
			<div class="container">
				<div class="row">
					<div class="col-lg-2">
						<?php include("includes/left-menu.php");?>
					</div>
					<div class="col-lg-10">
						<div class="user-wrapper">
							<div class="row">
								
								<!-------KWIC----------->
								
								<!-- Form -->
								<div class="card" style="margin-bottom:20px">
									<div class="card-header">
										<div class="card-header-icon"><i class="fas fa-align-center"></i></div>
										<h2>KWIC Parameters</h2>
									</div>
									<div class="card-body">
										<form method="GET">
											<div class="form-row" style="margin-bottom:14px">
												<div class="form-group" style="flex:1;min-width:200px">
													<label><i class="fas fa-key"></i> Keyword</label>
													<input type="text" name="q" class="form-control" value="<?= htmlspecialchars($q) ?>" placeholder="Enter keyword..." autofocus>
												</div>
												<div class="form-group">
													<label><i class="fas fa-globe"></i> Language</label>
													<select name="lang" class="form-control">
														<option value="">All Languages</option>
														<?php foreach ($languages as $l): ?>
														<option value="<?= htmlspecialchars($l) ?>" <?= $lang===$l?'selected':'' ?>><?= htmlspecialchars($l) ?></option>
														<?php endforeach; ?>
													</select>
												</div>
												<div class="form-group">
													<label><i class="fas fa-arrow-left"></i> Left Context</label>
													<div class="ctx-slider-wrap">
														<input type="range" name="ctx_l" min="1" max="15" value="<?= $ctx_l ?>"
														oninput="document.getElementById('cl').textContent=this.value">
														<span class="ctx-val" id="cl"><?= $ctx_l ?></span>
													</div>
												</div>
												<div class="form-group">
													<label><i class="fas fa-arrow-right"></i> Right Context</label>
													<div class="ctx-slider-wrap">
														<input type="range" name="ctx_r" min="1" max="15" value="<?= $ctx_r ?>"
														oninput="document.getElementById('cr').textContent=this.value">
														<span class="ctx-val" id="cr"><?= $ctx_r ?></span>
													</div>
												</div>
												<div style="display:flex;align-items:flex-end;gap:8px">
													<button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Show KWIC</button>
													<a href="adv_kwic.php" class="btn btn-secondary"><i class="fas fa-undo"></i></a>
												</div>
											</div>
										</form>
									</div>
								</div>
								
								<?php if ($q !== ''): ?>
								
								<div class="result-bar">
									<div class="result-bar-info">
										<span>Keyword: <strong>"<?= htmlspecialchars($q) ?>"</strong></span>
										<span><strong><?= number_format($totalHits) ?></strong> concordance lines</span>
										<span class="result-pmw"><i class="fas fa-window-maximize"></i> Window: L<?= $ctx_l ?>/R<?= $ctx_r ?></span>
									</div>
									<div style="display:flex;align-items:center;gap:6px">
										<span style="font-size:.68rem;color:var(--muted);font-weight:700;text-transform:uppercase;letter-spacing:.06em">Sort:</span>
										<a href="<?= kwicUrl(['sort'=>'node','page'=>1]) ?>" class="sort-btn <?= $sortBy==='node'?'active':'' ?>">Node</a>
										<a href="<?= kwicUrl(['sort'=>'left1','page'=>1]) ?>" class="sort-btn <?= $sortBy==='left1'?'active':'' ?>">1L</a>
										<a href="<?= kwicUrl(['sort'=>'right1','page'=>1]) ?>" class="sort-btn <?= $sortBy==='right1'?'active':'' ?>">1R</a>
										<a href="<?= kwicUrl(['sort'=>'doc','page'=>1]) ?>" class="sort-btn <?= $sortBy==='doc'?'active':'' ?>">Doc</a>
										<a href="<?= kwicUrl(['sort'=>'lang','page'=>1]) ?>" class="sort-btn <?= $sortBy==='lang'?'active':'' ?>">Lang</a>
										<a href="<?= kwicUrl(['sort'=>'year','page'=>1]) ?>" class="sort-btn <?= $sortBy==='year'?'active':'' ?>">Year</a>
									</div>
								</div>
								
								<div class="card">
									<div class="card-header">
										<div class="card-header-icon"><i class="fas fa-align-center"></i></div>
										<h2>Concordance Lines</h2>
										<span style="margin-left:auto;font-size:.72rem;color:var(--muted)">Page <?=$page?> / <?=$totalPages?></span>
									</div>
									
									<?php if (empty($pageResults)): ?>
									<div class="empty-state"><i class="fas fa-search"></i><h3>No concordance lines</h3><p>Keyword not found in corpus</p></div>
									<?php else: ?>
									<div style="overflow-x:auto">
										<table class="kwic-table">
											<thead style="background:#f7fafc;border-bottom:2px solid var(--border)">
												<tr>
													<th style="width:40px;padding:8px 10px;font-size:.65rem;text-transform:uppercase;letter-spacing:.08em;color:var(--muted)">#</th>
													<th style="text-align:right;padding:8px 10px;font-size:.65rem;text-transform:uppercase;letter-spacing:.08em;color:var(--muted)">
														Left Context
													</th>
													<th style="text-align:center;padding:8px 10px;font-size:.65rem;text-transform:uppercase;letter-spacing:.08em;color:var(--muted)">
														KEYWORD
													</th>
													<th style="text-align:left;padding:8px 10px;font-size:.65rem;text-transform:uppercase;letter-spacing:.08em;color:var(--muted)">
														Right Context
													</th>
													<th style="padding:8px 10px;font-size:.65rem;text-transform:uppercase;letter-spacing:.08em;color:var(--muted)">Source</th>
												</tr>
											</thead>
											<tbody>
												<?php $rowNum = ($page-1)*$perPage+1; foreach ($pageResults as $hit): ?>
												<tr>
													<td style="color:var(--muted);font-size:.7rem;font-family:'Courier New',monospace"><?= $rowNum++ ?></td>
													<td class="kwic-left"><?= htmlspecialchars($hit['left']) ?></td>
													<td class="kwic-node"><mark><?= htmlspecialchars($hit['node']) ?></mark></td>
													<td class="kwic-right"><?= htmlspecialchars($hit['right']) ?></td>
													<td class="kwic-doc-info">
														<span class="doc-name"><?= htmlspecialchars(mb_substr($hit['doc'],0,30).(mb_strlen($hit['doc'])>30?'…':'')) ?></span>
														<span class="doc-meta">
															<?php if ($hit['lang']): ?><span class="badge badge-blue" style="font-size:.55rem"><?= htmlspecialchars($hit['lang']) ?></span><?php endif; ?>
															<?php if ($hit['year']): ?><span class="badge badge-gray" style="font-size:.55rem"><?= htmlspecialchars($hit['year']) ?></span><?php endif; ?>
														</span>
													</td>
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
										<i class="fas fa-align-center" style="color:var(--primary);opacity:.25"></i>
										<h3>Enter a keyword above</h3>
										<p>The KWIC view shows your keyword in its surrounding context from the corpus.</p>
									</div>
								</div></div>
								<?php endif; ?>
								<!-------KWIC -END -------->
								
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