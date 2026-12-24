<!DOCTYPE html>
<html lang="en">
	
	<head>
		<?php 
			include_once ("includes/meta_desc_title.php");
			include("includes/css.php");
		?> 
	</head>
	
	<body class="body">
		
		<?php include("includes/header.php");?>
		<div class="user-area bg-2 py-100">
			<div class="container">
				<div class="row">
					<div class="col-lg-2">
						<?php include("includes/left-menu.php");?>
						<?php include "search_include.php";?>
					</div>
					<div class="col-lg-10">
						<div class="user-wrapper">
							<div class="row mt-3">
								<div class="col-lg-11">
									<p class="mb-0">Query <span class="afsrch"><b><?= $searchTerm;?></b></span> <b><?= number_format($tokenCount);?></b> </p>
								</div>
								<div class="col-lg-1">
									<p> </p>
								</div>
							</div>
							
							<div class="col-lg-11 mt-1">
								<form action="#">
									<?php 
										foreach($results as $key=>$row):
										$text = strip_tags($row['description']);
										$searchTerm = trim($searchTerm);
										
										$words = preg_split('/\s+/', $text);
										$fullText = implode(' ', $words);
										
										$positions = [];
										$offset = 0;
										
										while (($pos = stripos($fullText, $searchTerm, $offset)) !== false) {
											$positions[] = $pos;
											$offset = $pos + strlen($searchTerm);
										}
										
										$contexts = array_map(function($pos) use ($fullText, $searchTerm) {
											
											$start = max(0, $pos - 40); // 40 characters before
											$length = strlen($searchTerm) + 80; // after text
											
											$slice = substr($fullText, $start, $length);
											
											return preg_replace(
											"/" . preg_quote($searchTerm, '/') . "/i",
											"<mark>$0</mark>",
											$slice
											);
											
										}, $positions);
										
										$output = implode(' ... ', $contexts);
										$boldedText = str_ireplace($searchTerm, "<span class='afsrch'>$searchTerm</span>", $output);
										if($boldedText!='.'){
										?>
										<div class="afsboxx">
											<div class="row">
												<div class="col-md-3"><a href="<?= $row['link']; ?>"><b><?= $row['url']; ?></b></a></div>
												<div class="col-md-9 link-item " data-bs-toggle="modal" data-bs-target="#linkModal" data-title="<?= $row['name']; ?>" data-description="<?= strip_tags($boldedText); ?>"><?= mb_strimwidth($boldedText, 0, 150, "..."); ?> 
												</div>
											</div>
										</div> 
									<?php } endforeach; ?> 
								</form>
							</div>
							<?php  renderPagination($total ?? 0,$page ?? 1,$perPage ?? 10,['search' => $searchTerm,'sort'   => $sortBy ?? 'id','dir' => $sortDir ?? 'asc']); ?>
						</div>
					</div>
					
					
					<!-- Modal -->
					<div class="modal fade" id="linkModal" tabindex="-1" aria-labelledby="modalTitle" aria-hidden="true">
						<div class="modal-dialog">
							<div class="modal-content">
								<div class="modal-header">
									<h5 class="modal-title" id="modalTitle"></h5>
									<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
								</div>
								<div class="modal-body" id="modalDescription">
									Description Here
								</div>
								<div class="modal-footer">
									<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
								</div>
							</div>
						</div>
					</div>
					
					<script>
						const linkModal = document.getElementById('linkModal');
						
						linkModal.addEventListener('show.bs.modal', event => {
							const button = event.relatedTarget; 
							const title = button.getAttribute('data-title');
							const description = button.getAttribute('data-description');
							
							const modalTitle = linkModal.querySelector('.modal-title');
							const modalBody = linkModal.querySelector('.modal-body');
							
							modalTitle.textContent = title;
							modalBody.textContent = description;
						});
					</script>
					
					
				</div>
			</div>
		</div>
	</div>
	<br><br>
    <?php include("includes/footer.php");?>
    <?php include("includes/js.php");?>
</body>

</html>