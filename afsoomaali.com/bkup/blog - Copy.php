<!DOCTYPE html>
<html lang="en">
	
	<head>
		<?php 
			include_once ("includes/meta_desc_title.php");
			include("includes/css.php");
			$stmt = $pdo->query("SELECT * FROM blogs ORDER BY id DESC");
			$blog_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
		?>  
        <style>.blog-content{border: 1px solid #ccc;border-radius: 5px;padding: 5px}..blog-content img{width:100%!important;height:250px}</style>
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
                        <h2>Our Blog</h2>
						<div class="user-wrapper blog-container">
							<div class="row ">
								 
								<?php foreach($blog_list as $blog): 
									$content = html_entity_decode($blog['description']);
									preg_match('/<img[^>]+>/i', $content, $img);
									$image = $img[0] ?? '';
									preg_match('/<iframe[^>]*>.*?<\/iframe>/is', $content, $frame);
									$video = $frame[0] ?? '';
									
									?>
								 <div class="col-md-6">
                                    <div class="blog-content">
								      <!--iframe frameborder="0" src="//www.youtube.com/embed/cIlG4xmWH4Q" width="100%" height="280" class=""></iframe-->         <h3 class="blog-title"><?= $blog['title'];?>	</h3>
                                        <p><?= mb_strimwidth(strip_tags($content), 0, 120, "...");  ?>
                                  </p>
								
								 </div>
								 </div>
                                
                                <!--<div class="col-md-6">
                                    <div class="blog-content">
								<//?php
									$content = html_entity_decode($blog['description']);
									
									preg_match('/<img[^>]+>/i', $content, $img);
									$image = $img[0] ?? '';
									
									preg_match('/<iframe[^>]*>.*?<\/iframe>/is', $content, $frame);
									$video = $frame[0] ?? '';
								echo mb_strimwidth(strip_tags($content), 0, 120, "..."); 
								if (!empty($image)) {
									echo $image;
									} elseif (!empty($video)) {
									echo $video;
								}
								?>
                                        <h3 class="blog-title"><//?= $blog['title'];?>	</h3>
								
								 </div>
								 </div> -->
								 
								<?php endforeach; ?> 
								
                               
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