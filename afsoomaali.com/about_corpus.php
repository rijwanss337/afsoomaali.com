<!DOCTYPE html>
<html lang="en">
	
	<head>
		<?php 
			include_once ("includes/meta_desc_title.php");
			include_once ("includes/css.php");	
			$stmt = $pdo->query("SELECT * FROM about where id=2");
			$records = $stmt->fetch();
		?> 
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
								<div class="row mb-2">
									<div class="col-md-12 mt-2">
										<?= html_entity_decode($records['description']);?>	
									</div>
								</div>
								<!--------User Guide End---------->
								
							</div>
						</div>
					</div>
				</div>
			</div>
		</div><br><br>
		<?php include("includes/footer.php");?>
		<?php include("includes/js.php");?>
	</body>
	
</html>