<!DOCTYPE html>
<html lang="en">
	
	<head>
		<?php 
			include_once ("includes/meta_desc_title.php");
			include("includes/css.php");
			
			$limit = 4; 
			$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
			$offset = ($page - 1) * $limit;
	
			$total_stmt = $pdo->query("SELECT COUNT(*) FROM blogs");
			$total_records = $total_stmt->fetchColumn();
			$total_pages = ceil($total_records / $limit);

			$stmt = $pdo->prepare("SELECT * FROM blogs ORDER BY id DESC LIMIT :limit OFFSET :offset");
			$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
			$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
			$stmt->execute();
			$blog_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
			
		?>  
        <style>.blog-content{border: 1px solid #ccc;border-radius: 5px;padding:0px}.blog-content img{width:100%!important;height:250px}.blog-content h3, .blog-content p{padding: 2px 10px!important;}</style>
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
									$link = !empty($blog['vlink']) ? 'frame' : 'img'; 
									$content = html_entity_decode($blog['description']);
									$video_id = basename($blog['vlink']); // last part nikaal lega
									$embed_link = "https://www.youtube.com/embed/" . $video_id;
								?>
								<div class="col-md-6 mb-3">
                                    <div class="blog-content">
										<?php
											if($link=='frame'){
											?>
											<iframe frameborder="0" src="<?= $embed_link; ?>" width="100%" height="280" class=""></iframe>  
											<?php } elseif($link=='img') {
												$pic_path = "admin/assets/img/blogs/";
												$full_pic_path = $pic_path.$blog['id'].".png";
												$img=file_exists($full_pic_path)? $full_pic_path:$pic_path."blank.jpg";
											?>
											<img src="<?= $img; ?>" width="100%" height="280">
										<?php }?>
										<h3 class="blog-title"><?= $blog['title'];?></h3>
                                        <p><?= mb_strimwidth(strip_tags($content), 0, 120, ".....");?></p>
										<a href="blog-detail.php?id=<?= $blog['id'];?>" class="pull-right"> More </a>
									</div>
								</div>
								<?php endforeach; ?> 	
								
								<!---------Pagination------------->
								<div class="col-12">
									<nav>
										<ul class="pagination justify-content-center mt-4">
											<?php if($page > 1): ?>
											<li class="page-item">
												<a class="page-link" href="?page=<?= $page-1; ?>">Previous</a>
											</li>
											<?php endif; ?>
											
											<?php for($i = 1; $i <= $total_pages; $i++): ?>
											<li class="page-item <?= ($i == $page) ? 'active' : ''; ?>">
												<a class="page-link" href="?page=<?= $i; ?>"><?= $i; ?></a>
											</li>
											<?php endfor; ?>
											<?php if($page < $total_pages): ?>
											<li class="page-item">
												<a class="page-link" href="?page=<?= $page+1; ?>">Next</a>
											</li>
											<?php endif; ?>
										</ul>
									</nav>
								</div>
								<!---------Pagination End--------->
								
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