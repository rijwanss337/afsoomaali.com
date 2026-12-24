<!DOCTYPE html>
<html lang="en">
	
	<head>
		<?php 
			include_once ("includes/meta_desc_title.php");
			include("includes/css.php");
			$stmt = $pdo->query("SELECT * FROM blogs ORDER BY id DESC");
			$blog_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
		?> 
		<style>
			/* Main Container */
			.blog-container {
			/* max-width: 900px; */
			margin: 22px auto;
			padding: 30px;
			background: #ffffff;
			border-radius: 10px;
			box-shadow: 0 4px 20px rgba(0,0,0,0.05);
			}
			
			/* Blog Title */
			.blog-title {
			font-size: 32px;
			font-weight: 700;
			margin-bottom: 25px;
			color: #222;
			border-bottom: 2px solid #f1f1f1;
			padding-bottom: 10px;
			}
			
			/* CKEditor Content Styling */
			.blog-content {
			font-size: 16px;
			line-height: 1.8;
			color: #444;
			}
			
			/* Paragraph spacing */
			.blog-content p {
			margin-bottom: 18px;
			}
			
			/* Images responsive */
			.blog-content img {
			max-width: 100%;
			height: auto;
			border-radius: 8px;
			margin: 20px 0;
			display: block;
			}
			
			/* Video / iframe responsive */
			.blog-content iframe {
			width: 350px;
			height: 450px;
			border-radius: 8px;
			margin: 20px 0;
			}
			
			/* Headings inside editor */
			.blog-content h1,
			.blog-content h2,
			.blog-content h3,
			.blog-content h4 {
			margin-top: 25px;
			margin-bottom: 15px;
			font-weight: 600;
			color: #111;
			}
			
			/* Lists */
			.blog-content ul,
			.blog-content ol {
			margin-left: 20px;
			margin-bottom: 20px;
			}
			
			/* Links */
			.blog-content a {
			color: #007bff;
			text-decoration: none;
			}
			
			.blog-content a:hover {
			text-decoration: underline;
			}
			
			/* Responsive for mobile */
			@media (max-width: 768px) {
			.blog-container {
			padding: 20px;
			}
			
			.blog-title {
			font-size: 24px;
			}
			
			.blog-content iframe {
			height: 250px;
			}
			}
			.blog-content iframe {
			aspect-ratio: 16 / 9;
			height: auto;
			}
		</style>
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
						<div class="user-wrapper blog-container">
							<div class="row ">
								
								<!----vlog----->
								<h2>Our Blog</h2>
								<hr>
								<?php foreach($blog_list as $blog): ?>
								<h3 class="blog-title"><?= $blog['title'];?>	</h3>
								<div class="blog-content">
								<?php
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
								 </div>
								<?php // html_entity_decode($blog['description']);?>
								<div style="clear: both;"></div>								
								<hr>
								<?php endforeach; ?>
								<!----vlog End----->
								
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