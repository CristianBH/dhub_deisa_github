<?php
$email->SMTPAuth   = true;                   // enable SMTP authentication
$email->Host       = "soser.cl"; 			 // sets the SMTP server
//$mail->Port       = 26;                    // set the SMTP port for the GMAIL server
$email->Port       = 465;                    // set the SMTP port for the GMAIL server
$email->Username   = "pago_proveedores"; 	 // SMTP account username
$email->Password   = "Pago2016soser";        // SMTP account password


/*
	$mail->SMTPDebug = SMTP::DEBUG_SERVER;                      // Enable verbose debug output
	$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;         // Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` encouraged
    
	$mail->isSMTP();                                            // Send using SMTP
	$mail->Host       = 'smtp1.example.com';                    // Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   // Enable SMTP authentication
    $mail->Username   = 'user@example.com';                     // SMTP username
    $mail->Password   = 'secret';                               // SMTP password
    $mail->Port       = 587;
*/
?>