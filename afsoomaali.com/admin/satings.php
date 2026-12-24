<?php
function e7061($e){
	$ed = base64_decode($e);
	$n = openssl_decrypt("$ed","AES-256-CBC","KPEW838JFH939dJD",0,"2342348239823498");
	return $n;
}
?>
