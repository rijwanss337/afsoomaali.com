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
								
								<!-- ═══ SEARCH FORM ════════════════════════════════════════════════════════ -->
								<div class="card" style="margin-bottom:20px">
									<div class="card-header">
										<div class="card-header-icon"><i class="fas fa-search-plus"></i></div>
										<h2>Search Keyword 
										
								<?php if ($searchPerformed): 
									if ($simpleQuery): ?><span>(Simple): <strong>"<?= htmlspecialchars($simpleQuery) ?>"</strong></span><?php endif; ?>
										<?php if ($phrase): ?><span>(Phrase): <strong>"<?= htmlspecialchars($phrase) ?>"</strong></span><?php endif; ?>
										<?php if ($wordForm): ?><span>(Word Form): <strong>"<?= htmlspecialchars($wordForm) ?>"</strong></span><?php endif; ?>
										<?php if ($character): ?><span>(Wildcard): <strong>"<?= htmlspecialchars($character) ?>"</strong></span><?php endif; ?>
										<span><strong><?= number_format($totalHits) ?></strong> <?= $searchType === 'token' ? 'matches' : 'documents' ?></span>
										<?php if ($matchCase): ?><span class="badge badge-amber">Case-Sensitive</span><?php endif; ?>
									 </h2>
							 
										
										
										<?php if ($searchPerformed): ?>
										<a href="search.php" class="btn btn-sm btn-secondary" style="margin-left:auto">
											<i class="fas fa-undo"></i> Clear
										</a>
										<?php endif; ?>
									</div>
									<div class="card-body">
										<form action='linguistic_search.php' method="GET">
											
											<!-- Search Fields Grid -->
											<div class="ling-search-grid">
												<?php if ($simpleQuery) { ?>
												<!-- Simple Query -->
												<div class="">
													<div class="search-section-title">
														<i class="fas fa-font"></i> Simple Query
													</div>
													<input type="text" name="simple" class="form-control" value="<?= htmlspecialchars($simpleQuery) ?>" placeholder="e.g., hooyo">
													<!----div class="search-help">
														<strong>Exact word match.</strong> Searches for the word as-is (respects case if Match Case is checked).
													</div--->
												</div>
												<?php } elseif ($phrase) {?>
												<!-- Phrase Search -->
												<div class="">
													<div class="search-section-title">
														<i class="fas fa-quote-right"></i> Phrase
													</div>
													<input type="text" name="phrase" class="form-control" value="<?= htmlspecialchars($phrase) ?>" placeholder='e.g., "hooyo wanaagsan"'>
													<!----div class="search-help">
														<strong>Multi-word sequence.</strong> Words must appear together in this exact order.
													</div-->
												</div>
												<?php } elseif ($wordForm){?>
												<!-- Word Form -->
												<div class="">
													<div class="search-section-title">
														<i class="fas fa-stream"></i> Word Form
													</div>
													<input type="text" name="word_form" class="form-control" value="<?= htmlspecialchars($wordForm) ?>" placeholder="e.g., keen (finds keenaa, keenay, keeni)">
													<!----div class="search-help">
														<strong>Stem/lemma matching.</strong> Finds all inflected forms of a word (simplified Somali morphology).
													</div-->
												</div>
												<?php } elseif ($character) {?>
												<!-- Character/Wildcard -->
												<div class="">
													<div class="search-section-title">
														<i class="fas fa-asterisk"></i> Character (Wildcard)
													</div>
													<input type="text" name="character" class="form-control" value="<?= htmlspecialchars($character) ?>" placeholder="e.g., hoo* or wa?an">
													<!----div class="search-help">
														<strong>Wildcard patterns.</strong> Use <strong>*</strong> (any chars) or <strong>?</strong> (single char). Example: <code>hoo*</code> matches hooyo, hoos, hoobaan.
													</div-->
												</div>
											</div>
										<?php } ?>
											<!-- Options Row -->
											<div style="display:flex;gap:16px;flex-wrap:wrap;align-items:center;margin-top:16px;padding-top:16px;">
												
												<label class="checkbox-label">
													<input type="checkbox" name="match_case" <?= $matchCase ? 'checked' : '' ?>>
													<span><i class="fas fa-font" style="margin-right:4px;color:var(--primary)"></i> <strong>Match Case</strong> (Hooyo ≠ hooyo)</span>
												</label>
												
												<button type="submit" class="btn btn-primary" style="margin-left:auto">
													<i class="fas fa-search"></i> Search
												</button>
											</div>
											
										</form>
									</div>
								</div>
								
								<div class="card">
									<div class="card-header">
										<div class="card-header-icon"><i class="fas fa-list"></i></div>
										<h2>Search List</h2>
										<span style="margin-left:auto;font-size:.72rem;color:var(--muted)">
											Page <?= $page ?> / <?= $totalPages ?>
										</span>
									</div>
									
									<?php if (empty($pageResults)): ?>
									<div class="empty-state">
										<i class="fas fa-search-minus"></i>
										<h3>No matches found</h3>
										<p>Try adjusting your search terms or disable case sensitivity</p>
									</div>
									<?php else: ?>
									
									<?php if ($searchType === 'token'): ?>
									<!-- TOKEN-LEVEL (KWIC) RESULTS -->
									<div style="overflow-x:auto">
										<table class="slc-table">
											<thead>
												<tr>
													<th style="width:40px">#</th>
													<th>Source</th>
													<th style="text-align:right">Left Context</th>
													<th style="text-align:center">Match</th>
													<th style="text-align:left">Right Context</th>
												</tr>
											</thead>
											<tbody>
												<?php $rowNum = ($page-1)*$perPage+1; foreach ($pageResults as $r): ?>
												<tr>
													<td class="mono" style="color:var(--muted);font-size:.7rem"><?= $rowNum++ ?></td>
													<td class="kwic-doc-info"><a href="<?= $r['link']; ?>"><b><?= $r['url']; ?></b></a></td>
													<td class="kwic-left"><?= htmlspecialchars($r['left']) ?></td>
													<td class="kwic-node"><mark><?= htmlspecialchars($r['node']) ?></mark></td>
													<td class="kwic-right"><?= htmlspecialchars($r['right']) ?></td>
													
												</tr>
												<?php endforeach; ?>
											</tbody>
										</table>
									</div>
									
									<?php else: ?>
									<!-- DOCUMENT-LEVEL RESULTS -->
									<div style="overflow-x:auto">
										<table class="slc-table">
											<thead>
												<tr>
													<th style="width:40px">#</th>
													<th>Document Name</th>
													<th>Language</th>
													<th>Year</th>
													<th style="width:80px">Matches</th>
													<th>Preview</th>
												</tr>
											</thead>
											<tbody>
												<?php $rowNum = ($page-1)*$perPage+1; foreach ($pageResults as $r): ?>
												<tr>
													<td class="mono" style="color:var(--muted);font-size:.7rem"><?= $rowNum++ ?></td>
													<td><strong><?= htmlspecialchars($r['doc_name']) ?></strong></td>
													<td><span class="badge badge-blue"><?= htmlspecialchars($r['language']) ?></span></td>
													<td><span class="badge badge-gray"><?= htmlspecialchars($r['year']) ?></span></td>
													<td><span class="match-count"><?= $r['matches'] ?></span></td>
													<td>
														<div class="result-snippet"><?= htmlspecialchars($r['text']) ?></div>
													</td>
												</tr>
												<?php endforeach; ?>
											</tbody>
										</table>
									</div>
									<?php endif; ?>
									
									<!-- Pagination -->
									<div class="card-footer">
										<nav class="pagination">
											<?php $pb=$_GET;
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
								<!-- No search yet -->
								<div class="card">
									<div class="card-body">
										<div class="empty-state" style="padding:48px 20px">
											<i class="fas fa-search-plus" style="color:var(--primary);opacity:.25"></i>
											<h3>Enter Search Criteria</h3>
											<p>Use the fields above to perform advanced linguistic searches with phrase matching, word forms, and wildcards.</p>
											<div style="margin-top:16px;display:flex;gap:10px;justify-content:center">
												<a href="index.php" class="btn btn-secondary btn-sm"><i class="fas fa-search"></i> Basic Search</a>
												<a href="adv_kwic.php" class="btn btn-primary btn-sm"><i class="fas fa-sliders-h"></i> Advanced kwic Search</a>
											</div>
										</div>
									</div>
								</div>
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