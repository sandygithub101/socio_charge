<?php
include_once('Mail/class.phpmailer.php');
$to = 'abhishek.twinkle@gmail.com';
$subject = 'Social Charge Forget Password';
$from = 'hemant@sociocharge.com';

// To send HTML mail, the Content-type header must be set
$headers  = 'MIME-Version: 1.0' . "\r\n";
$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
 
// Create email headers
$headers .= 'From: '.$from."\r\n".
    'Reply-To: '.$from."\r\n" .
    'X-Mailer: PHP/' . phpversion();
 
// Compose a simple HTML email message
$message = '<html><body>';
$message .= '<h1 style="color:#f40;">Hi Abhi!</h1>';
$message .= '<p style="color:#080;font-size:18px;">This is your password</p>';
$message .= '</body></html>';
 
// Sending email

$mail = new PHPMailer();
// die($to);
			$mail->IsSMTP(); // set mailer to use SMTP
			$mail->Host = "smtp.gmail.com"; // NON SSL
			$mail->Port = "587"; // NON SSL
			$mail->SMTPSecure = 'tls';
			$mail->SMTPAuth = true; // turn on SMTP authentication
			$mail->Username = "comnect@sociocharge.com"; // SMTP username
			$mail->Password = "s0ci0ch@rge"; // Alpine@12SMTP password
		//	$mail->Username = "abhishek.twinkle@gmail.com"; // SMTP username
		//	$mail->Password = "@bh!sh6k"; // SMTP password
			
			$mail->From = "hemant@sociocharge.com"; //do NOT fake header. 
		//	$mail->From = "abhishek.twinkle@gmail.com"; //do NOT fake header. 
			$mail->FromName = "Sociocharge";
			$mail->AddAddress($to); // Email on which you want to send mail
			$mail->IsHTML(true);
			$mail->SMTPDebug  = 1;
			$mail->Subject = $subject;
			$mail->Body = $message;
			//if($email=='abhishekgupta1779@yahoo.co.in') die($mailmsg);
			if(!$mail->Send()) {	
			 echo 'Your mail has been sent successfully.';
				  //return false;       
			} else {
				echo 'Unable to send email. Please try again.';
				//return true;
			}
?>