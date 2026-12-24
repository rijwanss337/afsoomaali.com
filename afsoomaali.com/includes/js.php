<?php
$filename = basename($_SERVER['PHP_SELF']);
$file_name_not_forjquerymin = array('adv_kwic.php','adv_frequency.php','adv_wordlist.php','user_guide.php','adv_collocations.php','adv_search.php','contact_us.php','search.php','simple_search.php','linguistic_search.php');
if(!in_array($filename,$file_name_not_forjquerymin))
echo '<script src="assets/js/jquery-3.6.0.min.js"></script>';
?>
<script src="assets/js/jquery-ui.js"></script>
<script src="assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/swiper-bundle.min.js"></script>
<script src="assets/js/jquery.nice-select.js"></script>
<script src="assets/js/jquery.fancybox.min.js"></script>
<script src="assets/js/odometer.min.js"></script>
<script src="assets/js/viewport.jquery.js"></script>
<script src="assets/js/isotope.pkgd.min.js"></script>
<script src="assets/js/SmoothScroll.js"></script>
<script src="assets/js/jquery.nice-number.min.js"></script>
<script src="assets/js/jquery.magnific-popup.min.js"></script>
<script src="assets/js/imagesloaded.pkgd.js"></script>
<script src="assets/js/masonry.pkgd.min.js"></script>
<script src="assets/js/main.js"></script>