<!DOCTYPE html>
<html lang="en">
	
	<head>
		<?php 
			include_once ("includes/meta_desc_title.php");
		include_once("includes/css.php");?> 
		<link rel="stylesheet" href="assets/css/my_css.css"> 
	</head>
	
	<body class="body">
		<?php 
			include("includes/header.php");
		include("includes/linguistic_search.php");?>
		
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
								
								<?php if (isset($dbError)): ?>
								<div class="alert alert-warning"><i class="fas fa-exclamation-triangle"></i> <?= htmlspecialchars($dbError) ?></div>
								<?php endif; ?>
								
								<!-- ═══ KWIC PARAMETERS ════════════════════════════════════════════════════ -->
								<div class="card" style="margin-bottom:-9px ">
									<div class="card-header">
										<div class="card-header-icon"><i class="fas fa-search"></i></div>
										<h2>Search Keyword  <strong>"<?= htmlspecialchars($q) ?>"</strong></span>
										<span class="mode-badge mode-<?= $searchMode ?>">
											<?= match($searchMode) {
												'simple' => 'Exact Match',
												'word' => 'Word Form',
												'phrase' => 'Phrase',
												'character' => 'Wildcard',
												default => 'Simple'
											} ?>
										</span>
										<span><strong><?= number_format($totalHits) ?></strong> concordance lines</span>
										<?php if ($matchCase): ?><span class="badge badge-amber">Case-Sensitive</span><?php endif; ?></h2>
										
									</div>
									<div class="card-body">
										<form action="linguistic_search.php" method="GET">
											
											<!-- Row 1: Query + Search Mode -->
											<div class="form-row" style="margin-bottom:14px">
												<div class="form-group">
													<label><i class="fas fa-key"></i> Search Query</label>
													<input type="text" name="q" class="form-control" value="<?= htmlspecialchars($q) ?>" placeholder="Enter word, phrase, or pattern..." autofocus>
												</div>
												
												<div class="form-group">
													<label><i class="fas fa-search"></i> Search Mode</label>
													<select name="mode" class="form-control" style="min-width:160px">
														<option value="simple" <?= $searchMode==='simple'?'selected':'' ?>>Simple (Exact)</option>
														<option value="word" <?= $searchMode==='word'?'selected':'' ?>>Word Form (Stem)</option>
														<option value="phrase" <?= $searchMode==='phrase'?'selected':'' ?>>Phrase</option>
														<option value="character" <?= $searchMode==='character'?'selected':'' ?>>Character (Wildcard)</option>
													</select>
												</div>
												<div class="form-group" style="margin:0">
													<label>Per Page</label>
													<select name="per_page" class="form-control">
														<?php foreach ([10,25,50,100] as $pp): ?>
														<option value="<?=$pp?>" <?=$perPage===$pp?'selected':''?>><?=$pp?></option>
														<?php endforeach; ?>
													</select>
												</div>
												<label class="checkbox-mini">
													<input type="checkbox" name="match_case" <?= $matchCase?'checked':'' ?>>
													<span><i class="fas fa-font"></i> Match Case</span>
												</label>
												<div class="form-group">
													<label><i class="fas fa-arrow-left"></i> Left Context</label>
													<div class="ctx-slider-wrap">
														<input type="range" name="ctx_l" min="1" max="20" value="<?= $ctx_l ?>"
														oninput="document.getElementById('cl').textContent=this.value">
														<span class="ctx-val" id="cl"><?= $ctx_l ?></span>
													</div>
												</div>
												
												<div class="form-group">
													<label><i class="fas fa-arrow-right"></i> Right Context</label>
													<div class="ctx-slider-wrap">
														<input type="range" name="ctx_r" min="1" max="20" value="<?= $ctx_r ?>"
														oninput="document.getElementById('cr').textContent=this.value">
														<span class="ctx-val" id="cr"><?= $ctx_r ?></span>
													</div>
												</div>
											</div>
											
											<!-- Row 2: Options -->
												
												<button type="submit" class="btn btn-primary" style="margin-left:auto">
													<i class="fas fa-search"></i> Search
												</button>
												<a href="adv_kwic.php" class="btn btn-secondary"><i class="fas fa-undo"></i> Reset</a>
											</div>
											
										</form>
									</div>
								</div>
								
								<?php if ($q !== ''): ?>
								
								<!-- Concordance Table -->
								<div class="card" style="width: 102%;position: relative;left: -1%;">
									<div class="card-header">
										<div class="card-header-icon"><i class="fas fa-search"></i></div>
										<h2>Search List</h2>
										<span style="margin-left:auto;font-size:.72rem;color:var(--muted)">Page <?=$page?> / <?=$totalPages?></span>
									</div>
									
									<?php if (empty($pageResults)): ?>
									<div class="empty-state">
										<i class="fas fa-search"></i>
										<h3>No concordance lines found</h3>
										<p>Try a different search mode or check your query</p>
									</div>
									<?php else: ?>
									<div style="overflow-x:auto">
										<table class="kwic-table">
											<thead style="background:#f7fafc;border-bottom:2px solid var(--border)">
												<tr>
													<th style="width:40px;padding:8px 10px;font-size:.65rem;text-transform:uppercase;letter-spacing:.08em;color:var(--muted)">#</th>
													<th style="padding:8px 10px;font-size:.65rem;text-transform:uppercase;letter-spacing:.08em;color:var(--muted)">Source</th>
													<th style="text-align:right;padding:8px 10px;font-size:.65rem;text-transform:uppercase;letter-spacing:.08em;color:var(--muted)">
														Left Context
													</th>
													<th style="text-align:center;padding:8px 10px;font-size:.65rem;text-transform:uppercase;letter-spacing:.08em;color:var(--muted)">
														Keyword
													</th>
													<th style="text-align:left;padding:8px 10px;font-size:.65rem;text-transform:uppercase;letter-spacing:.08em;color:var(--muted)">
														Right Context
													</th>
												</tr>
											</thead>
											<tbody>
												<?php $rowNum = ($page-1)*$perPage+1; foreach ($pageResults as $hit): ?>
												<tr>
													<td style="color:var(--muted);font-size:.7rem;font-family:'Courier New',monospace"><?= $rowNum++ ?></td>
													<td class="kwic-doc-info"><a href="<?= $hit['link']; ?>"><b><?= $hit['url']; ?></b></a></td>
													<td class="kwic-left"><?= htmlspecialchars($hit['left']) ?></td>
													<td class="kwic-node"><mark><?= htmlspecialchars($hit['node']) ?></mark></td>
													<td class="kwic-right"><?= htmlspecialchars($hit['right']) ?></td>
												</tr>
												<?php endforeach; ?>
											</tbody>
										</table>
									</div>
									
									<!-- Pagination -->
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
										<h3>Enter a search query above</h3>
										<p>Choose a search mode and adjust context windows to see concordance lines.</p>
									</div>
								</div></div>
								<?php endif; ?>
								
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