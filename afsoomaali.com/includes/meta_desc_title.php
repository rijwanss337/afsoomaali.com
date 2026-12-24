<?php 
	include_once 'admin/config.php';
	$curr_filename = basename($_SERVER['PHP_SELF']);
	$seo = $pdo->query("SELECT * FROM pages WHERE file_name = '".$curr_filename."'");
	$seo_records = $seo->fetch();
	
	// if(!$seo_records){
	// echo "Page Not Found";
	// exit;
	// }
?>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="<?= strip_tags(htmlspecialchars_decode($seo_records['meta_description'])) ?>">
<meta name="keywords" content="<?= html_entity_decode($seo_records['meta_keywords']) ?>">
<title><?= htmlspecialchars($seo_records['page_name']) ?></title>