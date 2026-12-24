<!doctype html>
<html class="no-js" lang="en">
	<head>
		<?php Include_Once(ROOT_PATH."/components/head_link.php");?>
		<style>
			.img_home{
			width: 700px  !important;
			height: 300px !important;
			}
			.img_adv_freq{
			width: 730px  !important;
			height: 205px !important;
			}
		</style>
	</head>
	<body>
		<?php Include_Once(ROOT_PATH."/components/left_sidebar.php");?>		
		<!-- Start Welcome area -->
		<div class="all-content-wrapper">
			<?php 
				Include_Once(ROOT_PATH."/components/mobile_area.php"); 
				Include_Once(ROOT_PATH."/components/profile_logout.php");
			?>
			
			<!-- Static Table Start -->
			<br>
			<div class="product-status mg-b-15">
				<div class="container-fluid">
					<div class="row">
						<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
							<div class="product-status-wrap drp-lst">
								<h4>Setting Preference (Front-end)</h4>
								<?php
									$home = $pdo->query("SELECT * FROM setting_preference WHERE page_name ='home'");
									$home_data = $home->fetch();	
									$checkbox_selected=($home_data['checkbox_toggle'] == 'show') ? 'checked' : '';
									$img = !empty($home_data['field_toggle'])? $home_data['field_toggle']:'simple';
									if($checkbox_selected=='checked'){
										$img = $img."_case";
									}
									
									$sel = $home_data['field_toggle'];
								?>
								<div class="asset-inner">
									<table>
										<tr>
											<th>View</th>
											<th>Name</th>
											<th>Controll</th>
										</tr>
										
										<tr>
											<td><img id="homeImage" src="assets/img/settings/preference/home/<?= $img;?>.png" class="img_home"/></td>
											<td>Home Page</td>
											<td>
												<div class="options">
													<div class="option"><label>Default Setup</label></div>
													<div class="option">
														<label><input type="radio" data-page="home" class="autosave" name="setup" value="simple" <?= ($sel == 'simple')? 'checked':'';?> > Simple </label>
													</div>
													<div class="option">
														<label><input type="radio" data-page="home" class="autosave" name="setup" value="phrase" <?= ($sel == 'phrase')? 'checked':'';?>> Phrase </label>
													</div>
													<div class="option">
														<label><input type="radio" data-page="home" class="autosave" name="setup" value="word" <?= ($sel == 'word')? 'checked':'';?> > Word </label>
													</div>
													<div class="option">
														<label><input type="radio" data-page="home" class="autosave" name="setup" value="character" <?= ($sel == 'character')? 'checked':''; ?> > Character </label>
													</div>
													
													<!-- Single Case-Sensitive Checkbox -->
													<label class="case-sensitive"><input type="checkbox" data-page="home" class="autosave" name="caseSensitive" id="caseSensitive" <?= $checkbox_selected;?> > Case Sensitive</label>
												</div>
											</td>
										</tr>
										
										<tr>
											<?php
												$home = $pdo->query("SELECT * FROM setting_preference WHERE page_name ='adv_freq'");
												$home_data = $home->fetch();	
												$checkbox_selected=($home_data['checkbox_toggle'] == 'show') ? 'checked' : '';
												$img = !empty($home_data['field_toggle'])? $home_data['field_toggle']:'all';
												$sel = $home_data['field_toggle'];
											?>
											<td><img id="adv_freqImage" src="assets/img/settings/preference/adv_freq/<?= $img;?>.png" class="img_adv_freq"/></td>
											<td>Advance Frequency (Processing..)</td>
											<td>
												<div class="options">
													<div class="option"><label>Default Setup</label></div>
													<div class="option">
														<label><input type="checkbox" data-page="frequency" class="autosave" name="setup" value="language" <?= ($sel == 'simple')? 'checked':'';?> > Language </label>
													</div>
													<div class="option">
														<label><input type="checkbox" data-page="frequency" class="autosave" name="setup" value="minfrequency" <?= ($sel == 'phrase')? 'checked':'';?>> Min Frequency </label>
													</div>
													<div class="option">
														<label><input type="checkbox" data-page="frequency" class="autosave" name="setup" value="stopwords" <?= ($sel == 'word')? 'checked':'';?> > Stopwords </label>
													</div>
													<div class="option">
														<label><input type="checkbox" data-page="frequency" class="autosave" name="setup" value="sortby" <?= ($sel == 'character')? 'checked':''; ?> > Sort By </label>
													</div>
													<label class="case-sensitive"><input type="checkbox" data-page="frequency" class="autosave" name="group_state_by" <?= $checkbox_selected;?> > Group Stats By</label>
												</div>
											</td>
										</tr>
										
									</table>
								</div>
								
							</div>
						</div>
					</div>
				</div>
			</div>
			<br>
			<!-- Static Table End -->
			
			<script>
				const homeImage = document.getElementById('homeImage');
				const radios_home = document.querySelectorAll('input[type="radio"][name="setup"]');
				const caseCheckbox = document.getElementById('caseSensitive');
				
				function updateImage() {
					const selectedRadio = document.querySelector('input[name="setup"]:checked').value;
					const isCase = caseCheckbox.checked;
					let imgSrc = "assets/img/settings/preference/home/"+selectedRadio + '.png';
					if (isCase) {
						imgSrc ="assets/img/settings/preference/home/"+ selectedRadio + '_case.png';
					}
					homeImage.src = imgSrc;
				}
				
				radios_home.forEach(radio => radio.addEventListener('change', updateImage));
				caseCheckbox.addEventListener('change', updateImage);
			</script>
			
			<script>
				const adv_freqImage = document.getElementById('adv_freqImage');
				const radios_freq = document.querySelectorAll('input[type="checkbox"][name="setup"]');
				function updateImage() {
					const selectedRadio = document.querySelector('input[name="setup"]:checked').value;
					let imgSrc = "assets/img/settings/preference/adv_freq/"+selectedRadio + '.png';
					adv_freqImage.src = imgSrc;
				}
				
				radios_freq.forEach(radio => radio.addEventListener('change', updateImage));
			</script>
			
			<?php Include_Once (ROOT_PATH."/components/account_footer.php");?>
		</div>
		<?php Include_Once (ROOT_PATH."/components/footer_link.php");?>
	</body>
	
</html>