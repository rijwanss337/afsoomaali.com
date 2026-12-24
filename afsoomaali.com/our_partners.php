
<style>
	
	h1 {
	text-align: center;
	padding: 60px 20px 10px;
	color: #2c3e50;
	}
	
	.swiper {
	width: 90%;
	max-width: 1200px;
	padding-bottom: 60px;
	}
	
	.swiper-slide {
	background: #ffffff;
	border-radius: 10px;
	text-align: center;
	/*  padding: 30px 20px; */
	box-shadow: 0 4px 15px rgba(0,0,0,0.05);
	transition: 0.3s;
	}
	
	.swiper-slide:hover {
	transform: translateY(-8px);
	box-shadow: 0 8px 25px rgba(0,0,0,0.1);
	}
	
	.swiper-slide img {
	width: 120px;
	height: 80px;
	object-fit: contain;
	margin-bottom: 15px;
	}
	
	.swiper-slide h3 {
	font-size: 16px;
	margin: 10px 0 5px;
	color: #34495e;
	}
	
	.swiper-slide p {
	font-size: 13px;
	color: #7f8c8d;
	}
	
	.swiper-button-next,
	.swiper-button-prev {
	color: #2c3e50;
	}
</style>

<?php 
	$stmt = $pdo->query("SELECT * FROM partners ORDER BY id DESC");
	$parents = $stmt->fetchAll(PDO::FETCH_ASSOC);
	$showhide=$parents[0]['show_hide'];
	$rcount=$stmt->rowCount();
	if($rcount>0){
	if($showhide=='show') {
	?>
	<h1>Our Partners</h1>
	<!-- Slider -->
	<div class="swiper mySwiper">
		<div class="swiper-wrapper">
			<?php foreach($parents as $para_record): ?>
			<!-- Slide 1 -->
			<div class="swiper-slide w-50">
				<img src="<?= "admin/assets/img/partners/" . $para_record['id'].".png"?>" alt="<?= $para_record['title']; ?>" style="width: 100%;">
				<h3><?= $para_record['title']; ?></h3>
				<p><?= mb_strimwidth(html_entity_decode($para_record['short_description']),0,50,"..."); ?></p>
			</div>
			<?php endforeach; ?>
		</div>
		<!-- Arrows -->
		<div class="swiper-button-next"></div>
		<div class="swiper-button-prev"></div>
	</div>
	<?php }} ?>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
	var swiper = new Swiper(".mySwiper", {
		slidesPerView: 2,
		spaceBetween: 25,
		loop: true,
		autoplay: {
			delay: 2500,
			disableOnInteraction: false,
		},
		navigation: {
			nextEl: ".swiper-button-next",
			prevEl: ".swiper-button-prev",
		},
		breakpoints: {
			0: {
				slidesPerView: 1
			},
			576: {
				slidesPerView: 2
			},
			768: {
				slidesPerView: 3
			},
			1024: {
				slidesPerView: 4
			}
		}
	});
</script>

