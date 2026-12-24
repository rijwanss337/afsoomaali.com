<?php
	
	$EmailBody = file_get_contents('advance_template.html');
	$placeholders = ['{User_Name}', '{User_Email}','{User_Phone}','{User_Message}','{Year}']; 
	$username = $_POST['name'];
	$email    = $_POST['email'];
	$year     = date("Y");
	$subject = "Received Email - " . $username;
	$replacements = [
    $username,
    $email,
    $_POST['phone'],
    $_POST['message'],
    $year
	]; 
	$updatedContent = str_replace($placeholders, $replacements, $EmailBody);
	
	if(send_mail('afsoomaali@gmail.com', $subject, $updatedContent)){
		header('location: ../contact_us.php?resp=send');
		} else {
		header('location: ../contact_us.php?resp=err');
	}
	
	

	function send_mail($to, $subject, $htmlBody){
		
		$fromEmail = "no-reply@afsoomaali.com";
		$fromName  = "Afsoomali";
		$headers  = "MIME-Version: 1.0\r\n";
		$headers .= "Content-type:text/html;charset=UTF-8\r\n";
		$headers .= "From: $fromName <$fromEmail>\r\n";
		// $headers .= "Reply-To: $fromEmail\r\n";
		$headers .= "Bcc: $to\r\n";
		
		return mail($to, $subject, $htmlBody, $headers);
	}
?>