<!DOCTYPE html>
<html>
<head>
    <title>Send Email</title>
</head>
<body>
<form action="sendemail.php" method="post">
    <input type="text" name="fname" placeholder="Your Name" required><br>
    <input type="email" name="tomail" placeholder="Recipient Email" required><br>
    <input type="text" name="subject" placeholder="Subject" required><br>
    <textarea name="message" placeholder="Message" required></textarea><br>
    <button type="submit" name="send">Send Email</button>
</form>
</body>
</html>




<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '\vendor\autoload.php';



if(isset($_POST['send']))
{
	$fname=$_POST['send'];
	$toemail=$_POST['tomail'];
	$subject=$_POST['subject'];
	$message=$_POST['message'];
	
	$mail=new PHPMailer(true);
	$mail->isSMTP();
	
	$mail-> Host='smpt.gmail.com';
	$mail->SMTPAuth=true;
	$mail->Username='yourgmailid@gmail.com';
	$mail->Password = 'abcd efgh ijkl mnop';

	$password->Password='Priyanka@2002';
	

	$mail->SMPTSecure='tsl';
	$mail->Port=587;
	
	
	$mail->sentFrom('yourgmailid@gmail.com','your_name');
	$mail->addReplyTo('yourgnmailid@gmail.com','Your_name');
	$mail->addAddress($toemail);
	
	$mail->isHTml(true);
	$bodyContent=$message;
	$mail->subject=$subject;
	$bodyContent='Dear'.$fname;
	$bodyContent='<p>'.$message.'</p>';
	$mail->Body=$bodyContent;
	
	if(!$mail->send()){
		echo 'Message could not be sent.';
		echo 'Mail er Error:'.$mail->ErrorInfor;
	} else{
		echo 'Message has been sent';
	}
}
	
