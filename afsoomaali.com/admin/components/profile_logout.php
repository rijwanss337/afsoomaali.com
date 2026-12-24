<div class="header-advance-area">
	<div class="header-top-area">
		<div class="container-fluid">
			<div class="row">
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="header-top-wraper">
						<div class="row">
							<div class="col-lg-1 col-md-0 col-sm-1 col-xs-12">
								<div class="menu-switcher-pro">
									<button type="button" id="sidebarCollapse" class="btn bar-button-pro header-drl-controller-btn btn-info navbar-btn">
										<i class="educate-icon educate-nav"></i>
									</button>
								</div>
							</div>
							<div class="col-lg-6 col-md-7 col-sm-6 col-xs-12"></div>
							<div class="col-lg-5 col-md-5 col-sm-12 col-xs-12">
								<div class="header-right-info">
									<ul class="nav navbar-nav mai-top-nav header-right-menu">
										<li class="nav-item">
											<a href="#" data-toggle="dropdown" role="button" aria-expanded="false" class="nav-link dropdown-toggle">
											<?php 
											$pic_path = "assets/img/profile/";
											$full_pic_path = $pic_path.$_SESSION['user_id'].".jpg";
											?>
												<img src="<?= file_exists($full_pic_path)? $full_pic_path:$pic_path."blank.jpg"; ?>" alt="" />
												<span class="admin-name"><?= ucfirst($_SESSION['user_name']); ?></span>
												<i class="fa fa-angle-down edu-icon edu-down-arrow"></i>
											</a>
											<ul role="menu" class="dropdown-header-top author-log dropdown-menu animated zoomIn">
												<li><a href="index.php?url=change_pass"><span class="edu-icon edu-locked author-log-ic"></span>Profile</a>
												</li>
												<li><a href="logout.php"><span class="edu-icon edu-locked author-log-ic"></span>Log Out</a>
												</li>
											</ul>
										</li>
									</ul>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php if(!isset($_GET['url'])):?>
	<div class="breadcome-area">
		<div class="container-fluid">
			<div class="row">
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="breadcome-list single-page-breadcome">
						<div class="row">
							
							<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
								Dashboard - Corpus administration overview
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php endif; ?>
	
</div>