<?php
include('smtp/PHPMailerAutoload.php');
$EmailBody=file_get_contents('advance_template.html');
$placeholders = ['{User_Name}', '{User_Email}','{User_Phone}','{User_Message}','{Year}']; 
$username=$_POST['name'];
$subject="Recived Email - ".$username;
$email = $_POST['email'];
$year = date("Y");
$replacements = [$username, $email, $_POST['phone'], $_POST['message'],$year]; 
$updatedContent = str_replace($placeholders, $replacements, $EmailBody);
$Email_Body=$updatedContent;

// echo $Email_Body;
// exit;
echo smtp_mailer('afsoomaali@gmail.com',$subject,$Email_Body);
function smtp_mailer($to,$subject, $msg){
	$mail = new PHPMailer(); 
	// $mail->SMTPDebug=3;
	$mail->IsSMTP(); 
	$mail->SMTPAuth = true; 
	$mail->SMTPSecure = 'ssl'; 
	$mail->Host = "mail.afsoomaali.com";
	$mail->Port = "465"; 
	$mail->IsHTML(true);
	$mail->CharSet = 'UTF-8';
	$mail->Username = "no-reply@afsoomaali.com";
	$mail->Password = ']#Jn)jU}1pG0}V*6';
	$mail->SetFrom("no-reply@afsoomaali.com","Afsoomali");
	$mail->Subject = $subject;
	$mail->Body =$msg;
	$mail->AddAddress($to);
	$mail->SMTPOptions=array('ssl'=>array(
		'verify_peer'=>false,
		'verify_peer_name'=>false,
		'allow_self_signed'=>false
	));
	if(!$mail->Send()){
		// echo $mail->ErrorInfo;
		header('location: ../contact_us.php?resp=err');
	}else{
	header('location: ../contact_us.php?resp=send');
		// echo 'Sent';
	}
}
?>