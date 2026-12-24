<!DOCTYPE html>
<html lang="en">
	
	<head>
		<meta charset="UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<title>Afsoonmali.com</title>
		<?php include("includes/css.php");?> 
	</head>
	<style>
        label {
		line-height: 12px;
		padding-top: 10px;
        }
		
        .table thead tr th {
		background-color: #1c70a2;
		color: #fff;
        }
		
        @media (min-width:320px) and (max-width:640px) {
		label {
		line-height: 22px;
		margin-bottom: 3px;
		}
		
        }
	</style>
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
								
								<!--------User Guide---------->
								<div class="col-lg-12 mt-4">
									<h5><i class="fas fa-users" style="margin-right:8px"></i><b>User Guide</b> </h5>
								</div>
								<div class="row mb-2">
									<div class="col-md-12 mt-2">
	<?php
		$sections = [
		['fas fa-home','Getting Started','The SLC platform allows you to explore and analyze the Somali linguistic corpus database. Use the sidebar to navigate between different analysis tools.'],
		
		['fas fa-search','Basic Search','Go to <strong>Home</strong> in the sidebar. This interface provides a Simple Query search tool for text analysis. Users can select the query type (simple, phrase, word, or character) and refine results using specific input fields and the match case option. The <strong>Make Concordance</strong> button executes the search and generates the corresponding results.'],
		
		['fas fa-sliders-h','Advanced Search','Click <strong>Adv. Search → Frequency</strong>. Choose a language filter and minimum frequency. Toggle stopwords on/off. View word rank, raw frequency, percentage of total tokens, and per-million count. Click the KWIC button on any word to see it in context.'],
		
		['fas fa-list-ul','Word List','Browse all corpus entries with sorting and filtering. Sort by ID, Name, Language, Year, or Date Added. Filter by Language or Year. Use the search and KWIC buttons on each row for quick access.'],
		
		['fas fa-align-center','KWIC View','KWIC (Keyword In Context) shows your keyword surrounded by its context words. Adjust the left/right window size (1–15 words) using the sliders. Sort concordance lines by: Node word, 1L (first word left), 1R (first word right), Document, Language, or Year.'],
		
		// ['fas fa-chart-bar','Frequency Analysis','Navigate to <strong>Adv. Search → Frequency</strong>. Choose a language filter and minimum frequency. Toggle stopwords on/off. View word rank, raw frequency, percentage of total tokens, and per-million count. Click the KWIC button on any word to see it in context.'],
		
		// ['fas fa-link','Collocations','Enter a node word and set the left/right window. Choose association measure: Raw Frequency, Mutual Information (MI), or t-score. MI values above 3 indicate strong association; t-score above 2.0 is statistically significant.'],
		
		];
		foreach ($sections as $i => [$icon, $title, $body]):
	?>
										<table class="table table-striped table-bordered">
											<thead> <tr><th colspan="2"> <i class="<?=$icon?>"></i> <?=$i+1?>. <?=$title?> </th> </tr></thead>
											<tbody><tr><td><?=$body?></td></tr></tbody>
										</table>
										<?php endforeach; ?>
										
									</div>
								</div>
								<!--------User Guide End---------->
								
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