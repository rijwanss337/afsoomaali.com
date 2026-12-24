<?php
	$optradio=@$_POST['optradio'];
	$matchcase=@$_POST['match_case'];
	
	switch($optradio) {
		case 'simple':
		include("simple_search.php"); // This is for Simple Search
		break;
		case 'word':
		include("linguistic_search.php"); // This is for Word Search
		break;
		case 'phrase':
		include("linguistic_search.php"); // This is for Phrase Search
		break;
		case 'character':
		include("linguistic_search.php"); // This is for Charchter Search
		break;
	}
	
?>
