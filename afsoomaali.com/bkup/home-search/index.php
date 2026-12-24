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
					</div>
					<div class="col-lg-10">
						<div class="user-wrapper">
							<div class="row">
								<div class="col-lg-8 form-group boxs">
								<p style="text-align:justify">The Somali Linguistic Corpus (SLC) is an academic platform for searching and analyzing authentic Somali language data. Use the tools below to explore word frequency, concordance (KWIC), and collocations in real Somali text.</p>
									<form action="search.php" method="POST">
										<div class="row mb-0">
											<label class="col-md-2 mt-1">Simple Query:</label>
											<div class="col-md-6 mt-1">
												<input type="text" class="form-control" name="simple_query" id="simple_query">
											</div>
											<div class="col-md-3 mt-1">
												<button type="text" class="btn btn-success btn-sm" name="submit_make_connco" value="submit_make_connco">
													Search </button>
											</div>
										</div>
										
										
									 
										<div class="row mb-1">
											<label class="col-md-2">Phase :</label>
											<div class="col-md-6">
												<input type="text" class="form-control search_pdc" name="in_phrase"id="in_phrase" disabled> 
											</div>
										</div>
										<div class="row mb-1">
											<label class="col-md-2">Word Form :</label>
											<div class="col-md-6 col-8">
												<input type="text" class="form-control search_pdc" name="in_word" id="in_word" disabled>
											</div>
											<div class="col-md-3 col-4 pl-0 pr-0">
												<small><label class="radio-inline f-12">
                                                    <input type="checkbox" name="match_case" id="match_case" value="match_case" disabled> Match case
												</label></small>
											</div>
										</div>
										<div class="row mb-1">
											<label class="col-md-2">Character :</label>
											<div class="col-md-6">
												<input type="text" class="form-control search_pdc" name="in_char" id="in_char" disabled>
											</div>
										</div>
										 
									</form>
								</div>
							</div>
									<?php include_once "our_partners.php"; ?>	
						</div>
					</div>
				</div>
			</div>
		</div>
		<?php include("includes/footer.php");?>
		<?php include("includes/js.php");?>
		<script>
			$("#context,#text_type").hide();
			$("#show_context").click(function() {
				$("#context").toggle(500);
				$("#text_type").hide();
			});
			$("#show_text_type").click(function() {
				$("#text_type").toggle(500);
				$("#context").hide();
			});
			
			$(document).ready(function(){
				$('input[name="optradio"]').on('change', function(){
					$('#simple_query, .search_pdc,#match_case').prop('disabled', true);
					var selectedId = $(this).attr('id');
					
					if(selectedId === 'simple'){
						$('#simple_query').prop('disabled', false);
					} 
					else if(selectedId === 'phrase'){
						$('#in_phrase').prop('disabled', false);
					} 
					else if(selectedId === 'word'){
						$("#match_case").prop('disabled', false);
						$('#in_word').prop('disabled', false);
					} 
					else if(selectedId === 'character'){
						$('#in_char').prop('disabled', false);
					}
					
				});	
			});
			
			
		</script>
	</body>
	
</html>