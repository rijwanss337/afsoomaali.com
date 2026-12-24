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
						<?php
							$home = $pdo->query("SELECT * FROM setting_preference WHERE page_name ='home'");
							$home_data = $home->fetch();	
							$checkbox_selected=($home_data['checkbox_toggle'] == 'show') ? 'checked' : '';
							$sel = $home_data['field_toggle'];
						?>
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
											<label class="col-md-2">Query Type:</label>
											<div class="col-md-9">
												<label class="radio-inline">
													<input type="radio" name="optradio" value="simple" id="simple" <?= ($sel == 'simple')? 'checked':'';?>> simple
												</label>
												<label class="radio-inline">
													<input type="radio" name="optradio" value="phrase" id="phrase" name="phrase" <?= ($sel == 'phrase')? 'checked':'';?> > phrase
												</label>
												<label class="radio-inline">
													<input type="radio" name="optradio" value="word" id="word" name="word" <?= ($sel == 'word')? 'checked':'';?> > word
												</label>
												<label class="radio-inline">
													<input type="radio" name="optradio" value="character" id="character" name="character" <?= ($sel == 'character')? 'checked':''; ?> > character
												</label>
												<!--label class="radio-inline">
													<input type="radio" name="optradio" id="cql"> CQL
													</label>
												</div-->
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
												<?php if($checkbox_selected=='checked'){?>
													<div class="col-md-3 col-4 pl-0 pr-0">
														<small><label class="radio-inline f-12">
															<input type="checkbox" name="match_case" id="match_case" value="match_case"> Match case
														</label></small>
													</div>
												<?php } ?>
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
					function updateInputs(){
						$('#simple_query, .search_pdc').prop('disabled', true); 
						var selectedId = $('input[name="optradio"]:checked').attr('id');
						if(selectedId === 'simple'){
							$('#simple_query').prop('disabled', false);
						} 
						else if(selectedId === 'phrase'){
							$('#in_phrase').prop('disabled', false);
						} 
						else if(selectedId === 'word'){
							$('#in_word').prop('disabled', false);
						} 
						else if(selectedId === 'character'){
							$('#in_char').prop('disabled', false);
						}
					}
					updateInputs();
					$('input[name="optradio"]').on('change', function(){
						updateInputs();
					});
				});
				
			</script>
		</body>
		
	</html>		