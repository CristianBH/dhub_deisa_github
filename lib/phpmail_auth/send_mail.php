<?php
require 'lib/PHPMailer-compress/class.phpmailer.php';

extract($_REQUEST);

switch($funcion)
{
    case 'contacto':

        $subject= 'Sitio Web Maxus - Contacto';
        $txt = '';
        $txt .= '<img src="http://bhstudios.com/maxus2016/images/logo.jpg"><br><br>';
        $txt .= '<strong>Formulario Contacto</strong><br><br>';
        $txt .= '<strong>Nombre Completo:</strong>'.$nombres.'<br>';
        $txt .= '<strong>Teléfono:</strong>'.$telefono.'<br>';
        $txt .= '<strong>Email:</strong>'.$email.'<br>';
        $txt .= '<strong>Region:</strong>'.$region.'<br>';
        $txt .= '<strong>Comuna:</strong>'.$comuna.'<br><br>';
        $txt .= '<strong>Comentario:</strong>'.$comentario.'<br>';



        /* SEND MAIL WITH AUTH */
        $email = new PHPMailer();
        $email->isHTML(true);
        require('smtp_auth.php');

        $email->FromName  = 'Sitio Web Maxus';
        $email->From      = trim($_SESSION['email_usuario']);
        $email->AddAddress( 'paul@bhstudios.com' );
        $email->AddAddress( 'carlos@bhstudios.com' );
        $email->AddAddress( 'leopoldo@bhstudios.com' );
        $email->AddAddress( 'rrojasm@andesmotor.cl' );
        $email->AddAddress( 'andesmotor2@in-touch.cl' );

        $asunto_mail = $subject;
        $cuerpo_mail = $txt;
        $email->Subject   = utf8_decode($asunto_mail);
        $email->Body      = utf8_decode($cuerpo_mail);
        if($email->Send()){
            echo 1;
        }else{
            echo 0;
        }
        /* CLOSE - SEND MAIL WITH AUTH */

    break;

    case 'repuestos':

    $subject= 'Sitio Web Maxus - Repuestos';
    $txt = '';
    $txt .= '<img src="http://bhstudios.com/maxus2016/images/logo.jpg"><br><br>';
    $txt .= '<strong>Formulario Repuestos</strong><br><br>';
    $txt .= '<strong>Nombre Completo:</strong>'.$nombre.'<br>';
    $txt .= '<strong>Email:</strong>'.$email.'<br>';
    $txt .= '<strong>Teléfono:</strong>'.$telefono.'<br>';

    $txt .= '<strong>Region:</strong>'.$region.'<br>';
    $txt .= '<strong>Comuna:</strong>'.$comuna.'<br>';
    $txt .= '<strong>modelo:</strong>'.$modelo.'<br>';
    $txt .= '<strong>Año:</strong>'.$ano.'<br>';
    $txt .= '<strong>Color:</strong>'.$color.'<br>';
    $txt .= '<strong>Chasis:</strong>'.$chasis.'<br><br>';

    $txt .= '<strong>Asunto:</strong>'.$chasis.'<br><br>';

    $txt .= '<strong>Comentario:</strong>'.$comentario.'<br>';



    /* SEND MAIL WITH AUTH */
    $email = new PHPMailer();
    $email->isHTML(true);
    //require('smtp_auth.php');

    $email->FromName  = 'Sitio Web Maxus';
    $email->From      = trim($_SESSION['email_usuario']);
    $email->AddAddress( 'paul@bhstudios.com' );
    $email->AddAddress( 'carlos@bhstudios.com' );
    $email->AddAddress( 'leopoldo@bhstudios.com' );
    $email->AddAddress( 'rrojasm@andesmotor.cl' );
    $email->AddAddress( 'andesmotor2@in-touch.cl' );

    $asunto_mail = $subject;
    $cuerpo_mail = $txt;
    $email->Subject   = utf8_decode($asunto_mail);
    $email->Body      = utf8_decode($cuerpo_mail);
        if($email->Send()){
            echo 1;
        }else{
            echo 0;
        }
    /* CLOSE - SEND MAIL WITH AUTH */

    break;

    case 'servicio_tecnico':

    $subject= 'Sitio Web Maxus - SERVICIO TÉCNICO';
    $txt = '';
    $txt .= '<img src="http://bhstudios.com/maxus2016/images/logo.jpg"><br><br>';
    $txt .= '<strong>Formulario Servicio Técnico</strong><br>';
    $txt .= '<strong>Nombre Completo:</strong>'.$nombre.'<br>';
    $txt .= '<strong>Rut:</strong>'.$rut.'<br>';
    $txt .= '<strong>Teléfono:</strong>'.$telefono.'<br>';
    $txt .= '<strong>Email:</strong>'.$email.'<br>';
    $txt .= '<strong>Region:</strong>'.$region.'<br>';
    $txt .= '<strong>Comuna:</strong>'.$comuna.'<br>';
    $txt .= '<strong>Comentario:</strong>'.$comentario.'<br>';



    /* SEND MAIL WITH AUTH */
    $email = new PHPMailer();
    $email->isHTML(true);
    require('smtp_auth.php');

    $email->FromName  = 'Sitio Web Maxus';
    $email->From      = trim($_SESSION['email_usuario']);
    $email->AddAddress( 'paul@bhstudios.com' );
    $email->AddAddress( 'carlos@bhstudios.com' );
    $email->AddAddress( 'leopoldo@bhstudios.com' );
    $email->AddAddress( 'rrojasm@andesmotor.cl' );
    $email->AddAddress( 'andesmotor2@in-touch.cl' );

    $asunto_mail = $subject;
    $cuerpo_mail = $txt;
    $email->Subject   = utf8_decode($asunto_mail);
    $email->Body      = utf8_decode($cuerpo_mail);
        if($email->Send()){
            echo 1;
        }else{
            echo 0;
        }
    /* CLOSE - SEND MAIL WITH AUTH */

    break;

    case 'cotizar':

        $subject= 'Sitio Web Maxus - Cotizador';
        $txt = '';
        $txt .= '<img src="http://bhstudios.com/maxus2016/images/logo.jpg"><br><br>';
        $txt .= '<strong>Formulario Cotización</strong><br>';

        $txt .= '<strong>Modelo:</strong>'.$modelo.'<br>';
        $txt .= '<strong>Version:</strong>'.$version.'<br>';

        $txt .= '<strong>Nombre Completo:</strong>'.$nombre.'<br>';
        $txt .= '<strong>Teléfono:</strong>'.$telefono.'<br>';
        $txt .= '<strong>Email:</strong>'.$email.'<br>';
        $txt .= '<strong>Ciudad:</strong>'.$ciudad.'<br>';
        $txt .= '<strong>Comuna:</strong>'.$comuna.'<br>';
        $txt .= '<strong>Comentario:</strong>'.$comentario.'<br>';



        /* SEND MAIL WITH AUTH */
        $email = new PHPMailer();
        $email->isHTML(true);
        require('smtp_auth.php');

        $email->FromName  = 'Sitio Web Maxus';
        $email->From      = trim($_SESSION['email_usuario']);
        $email->AddAddress( 'paul@bhstudios.com' );
        $email->AddAddress( 'carlos@bhstudios.com' );
        $email->AddAddress( 'leopoldo@bhstudios.com' );
        $email->AddAddress( 'rrojasm@andesmotor.cl' );
        $email->AddAddress( 'andesmotor2@in-touch.cl' );

        $asunto_mail = $subject;
        $cuerpo_mail = $txt;
        $email->Subject   = utf8_decode($asunto_mail);
        $email->Body      = utf8_decode($cuerpo_mail);
        if($email->Send()){
            echo 1;
        }else{
            echo 0;
        }
        /* CLOSE - SEND MAIL WITH AUTH */

        break;

}


?>