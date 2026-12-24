<?php
	$usrstmt = $pdo->prepare("SELECT count(*) as usr FROM users WHERE status='active' ");
	$usrstmt->execute();
	$user = $usrstmt->fetch();
	
	$corp_stmt = $pdo->prepare("SELECT count(*) as total FROM corpuses ");
	$corp_stmt->execute();
	$corpus = $corp_stmt->fetch();
	
	$qrs_stmt = $pdo->prepare("SELECT count(*) as total FROM corpuses "); // Here we will change table name according to requrement
	$qrs_stmt->execute();
	$quries = $qrs_stmt->fetch();
	
?>
<!-- Single pro tab start-->
<!-- income order visit user Start -->
<div class="income-order-visit-user-area">
	<div class="container-fluid">
		<div class="row">
			<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
				<div class="income-dashone-total reso-mg-b-30">
					<div class="income-dashone-pro">
						<div class="income-rate-total">
							<div class="price-edu-rate">
								<h3><span class="counter"><?= $corpus['total']; ?></span></h3>
							</div>
							<div class="price-graph">
								<span id="sparkline1"></span>
							</div>
						</div>
						<div class="income-range">
							<p>Total Corpora</p>
							<span class="income-percentange bg-green"></i>
						</span>
					</div>
					<div class="clear"></div>
				</div>
			</div>
		</div>
		<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
			<div class="income-dashone-total">
				<div class="income-dashone-pro">
					<div class="income-rate-total">
						<div class="price-edu-rate">
							<h3><span class="counter"><?= $quries['total']; ?></span></h3>
						</div>
						<div class="price-graph">
							<span id="sparkline6"></span>
						</div>
					</div>
					<div class="income-range order-cl">
						<p>Total Queries</p>
						<span class="income-percentange bg-red"></i>
					</span>
				</div>
				<div class="clear"></div>
			</div>
		</div>
	</div>
	<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
		<div class="income-dashone-total res-mg-t-30 res-tablet-mg-t-30 dk-res-t-pro-30">
			<div class="income-dashone-pro">
				<div class="income-rate-total">
					<div class="price-edu-rate">
						<h3><span class="counter"><?= $user['usr']; ?></span></h3>
					</div>
					<div class="price-graph">
						<span id="sparkline2"></span>
					</div>
				</div>
				<div class="income-range visitor-cl">
					<p>Active Users</p>
					<span class="income-percentange bg-blue"></i>
				</span>
			</div>
			<div class="clear"></div>
		</div>
	</div>
</div>

</div>
</div>
</div>