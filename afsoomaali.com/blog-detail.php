<!DOCTYPE html>
<html lang="en">
	
	<head>
		<?php 
			include_once ("includes/meta_desc_title.php");
			include("includes/css.php");
			
			$id = isset($_GET['id']) ? $_GET['id'] : '';
			if(!empty($id)){
				$stmt = $pdo->query("SELECT * FROM blogs where id=".$id);
				$blog_detail = $stmt->fetch();
				$link = !empty($blog_detail['vlink']) ? 'frame' : 'img'; 
				$content = html_entity_decode($blog_detail['description']);
			}			
			$stmt = $pdo->query("SELECT * FROM blogs ORDER BY id DESC");
			$blog_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
			
		?>
		
        <style>.rgtside .blog-content{height: 111px;
			border-bottom: 1px solid #ccc;
		margin-bottom: 10px;}.blog-content p{text-align: justify;padding: 2px 10px!important;}.rgtside .blog-content a h3{font-size:17px;color: #000;margin-left: 15px}</style>
	</head>
	
	<body class="body">
		
		<?php include("includes/header.php");?>
		<div class="user-area bg-2 py-100">
			<div class="container">
				<div class="row">
					<div class="col-lg-2">
						<?php include("includes/left-menu.php");?>
					</div>
					<div class="col-lg-7">
						
						<div class="user-wrapper blog-container">
							<div class="row"> 
								<div class="blog-content mt-3">
									<h3 class="blog-title"><?= $blog_detail['title'];?>	</h3>
									<?php
										if($link=='frame'){
											$video_id = basename($blog_detail['vlink']); // last part nikaal lega
											$embed_link = "https://www.youtube.com/embed/" . $video_id;
										?>
										<iframe frameborder="0" src="<?= $embed_link; ?>" width="100%" height="280" class=""></iframe>  
										<?php } elseif($link=='img') {
											$pic_path = "admin/assets/img/blogs/";
											$full_pic_path = $pic_path.$blog_detail['id'].".png";
											$img=file_exists($full_pic_path)? $full_pic_path:$pic_path."blank.jpg";
										?>
										<img src="<?= $img; ?>" width="100%" height="280">
									<?php }?>
									<p class="text-justify"><?= $blog_detail['description']; ?></p>	
								</div>
							</div>
						</div>
					</div>
                    <div class="col-lg-3 rgtside mt-3"> 
                        <h3 class="text-center">Related Blogs                                                                                                                                 
						</h3>
						
						<?php foreach($blog_list as $blog): 
							$rlink = !empty($blog['vlink']) ? 'frame' : 'img'; 
							$rcontent = html_entity_decode($blog['description']);
						?>
						<div class="blog-content">
							<a href="blog-detail.php?id=<?= $blog['id'];?>">
								<h3 class="blog-title">
									<?php
										if($rlink=='frame'){
										?>
										<iframe frameborder="0" src="<?= $blog['vlink']; ?>"  style="width:100px; height:90px;border-radius:5px;margin-right:15px;float:left"></iframe>  
										<?php } elseif($rlink=='img') {
											$pic_path = "admin/assets/img/blogs/";
											$full_pic_path = $pic_path.$blog['id'].".png";
											$img=file_exists($full_pic_path)? $full_pic_path:$pic_path."blank.jpg";
										?>
										<img src="<?= $img; ?>" style="width:100px; height:90px;border-radius:5px;margin-right:15px;float:left">
									<?php }?>	
								<?= mb_strimwidth(strip_tags($rcontent), 0, 50, ".....");?></h3>
							</a> 
						</div>
						<?php endforeach; ?> 
						
					</div>
				</div>
			</div> 
		</div> 
		<?php include("includes/footer.php");?>
		<?php include("includes/js.php");?>
	</body>
	
</html>