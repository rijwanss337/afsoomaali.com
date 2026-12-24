<!DOCTYPE html>
<html lang="en">
	
	<head>
		<?php 
			include_once ("includes/meta_desc_title.php");
		include("includes/css.php");?> 
		<link rel="stylesheet" href="assets/css/my_css.css">
	</head>
	
	<body class="body">
		<?php 
			include("includes/header.php");
		include("includes/search.php");?>
		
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
								
								<!-- Form -->
								<div class="card" style="margin-bottom:-9px">
									<div class="card-header">
										<div class="card-header-icon"><i class="fas fa-search"></i></div>
										<h2>Search Keyword: <strong>"<?= !empty(htmlspecialchars($q))? htmlspecialchars($q):'----'; ?>"</strong> </h2>
										<h2><span><strong><?= number_format($totalHits) ?></strong> concordance lines</span></h2>
									</div>
									<div class="card-body">
										<form action="simple_search.php" method="GET">
											<div class="form-row" style="margin-bottom:14px">
												<div class="form-group" style="flex:1;min-width:200px">
													<label><i class="fas fa-key"></i> Keyword</label>
													<input type="text" name="q" class="form-control" value="<?= htmlspecialchars($q) ?>" placeholder="Enter keyword..." autofocus>
												</div>
												<div class="form-group">
													<label>Per Page</label>
													<select name="per_page" class="form-control">
														<?php foreach ([10,25,50,100] as $pp): ?>
														<option value="<?=$pp?>" <?=$perPage===$pp?'selected':''?>><?=$pp?></option>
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
													<button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Search</button>
													<a href="simple_search.php" class="btn btn-secondary"><i class="fas fa-undo"></i></a>
												</div>
											</div>
										</form>
									</div>
								</div>
								
								<?php if ($q !== ''): ?>
								
								<div class="card">
									<div class="card-header">
										<div class="card-header-icon"><i class="fas fa-search"></i></div>
										<h2>Search List</h2>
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
													<th style="padding:8px 10px;font-size:.65rem;text-transform:uppercase;letter-spacing:.08em;color:var(--muted)">Source</th>
													<th style="text-align:right;padding:8px 10px;font-size:.65rem;text-transform:uppercase;letter-spacing:.08em;color:var(--muted)">
														Left Context
													</th>
													<th style="text-align:center;padding:8px 10px;font-size:.65rem;text-transform:uppercase;letter-spacing:.08em;color:var(--muted)">
														KEYWORD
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
													<td class="kwic-node" data-bs-toggle="modal" data-bs-target="#staticBackdrop" data-title="<?= $hit['node']; ?>" data-description="<?= implode("<br>", preg_grep('/\b'.preg_quote($q,'/').'\b/i', preg_split('/(?<=[.?!])\s+/', htmlspecialchars(strip_tags($hit['text']))))) ?>">
													<mark><?= htmlspecialchars($hit['node']) ?></mark></td>
													<td class="kwic-right"><?= htmlspecialchars($hit['right']) ?></td>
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
										<i class="fas fa-search" style="color:var(--primary);opacity:.25"></i>
										<h3>Enter a keyword above</h3>
										<p>There is no any search keyword</p>
									</div>
								</div></div>
								<?php endif; ?>
								<!--------middel part end-------->
								<!-- Modal -->
								<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
									<div class="modal-dialog modal-xl">
										<div class="modal-content">
											<div class="modal-header">
												<h1 class="modal-title fs-5" id="staticBackdropLabel">Modal title</h1>
												<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
											</div>
											<div class="modal-body">
												<div id="modalDescription" style="max-height:400px; overflow-y:auto;"></div>
											</div>
											<div class="modal-footer">
												<!--button type="button" class="btn btn-secondary" id="prevBtn">Previous</button>
												<button type="button" class="btn btn-primary" id="nextBtn">Next</button-->
												<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>  
											</div>
										</div>
									</div>
								</div>
								
								<script>
									let fullText = "";
									let step = 5550; // characters on par click
									let currentLength = step;
									let nodeWord = ""; // For Highlight-Search Word
									
									document.querySelectorAll(".kwic-node").forEach(td => {
										td.addEventListener("click", function(e){
											e.preventDefault();
											
											const title = td.getAttribute("data-title");
											const description = td.getAttribute("data-description");
											
											nodeWord = title;   // For Highlight-Search Word
											fullText = description;
											currentLength = step;
											
											const modalEl = document.getElementById("staticBackdrop");
											const modalTitle = modalEl.querySelector(".modal-title");
											const modalDesc = modalEl.querySelector("#modalDescription");
											
											modalTitle.textContent = title;
											modalDesc.innerHTML = highlightText(fullText.substring(0, currentLength));  // For Highlight-Search Word
											
											// Show Bootstrap modal
											// const modal = new bootstrap.Modal(modalEl); // It was getting issue after close modal, I commented
											modal.show();
										});
									});
									
									document.getElementById("nextBtn").addEventListener("click", () => {
										const modalDesc = document.getElementById("modalDescription");
										if(currentLength < fullText.length){
											currentLength += step;
											if(currentLength > fullText.length) currentLength = fullText.length;
											modalDesc.innerHTML = highlightText(fullText.substring(0, currentLength));
										}
									});
									
									document.getElementById("prevBtn").addEventListener("click", () => {
										const modalDesc = document.getElementById("modalDescription");
										if(currentLength > step){
											currentLength -= step;
											modalDesc.innerHTML = highlightText(fullText.substring(0, currentLength));
										}
									});
									
									function highlightText(text){
										if(!nodeWord) return text;
										const regex = new RegExp(nodeWord, "gi");
										return text.replace(regex, "<span class='highlightMarked'>$&</span>");
									}
								</script>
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