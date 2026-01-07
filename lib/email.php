<?php
include('class/config.php');
include('class/db.php');
require 'phpmail_auth/lib/PHPMailer-compress/class.phpmailer.php';
require 'phpmail_auth/lib/PHPMailer-compress/class.smtp.php';
extract($_REQUEST);

switch($idfuncion) {

	case 1:// PRE-APROBACION
		$datos=array();
        $html='<!doctype html>
                    <html style="background-color:#EEEEEE;">
                    <head>
                    <meta charset="utf-8">
                    <meta name="viewport" content="initial-scale=1">
                    <title>Dhub</title>
                    </head>
                    <body>	
                    <table width="650" border="0" cellspacing="10" cellpadding="5" bgcolor="#FFFFFF" style="font-family:Arial; color:#333333 !important;">
                        <tr><td colspan="4" align="center"><h1><img src="https://deisa.dhub.cl/images/logo_mail.png" width="200" alt=""></h1></td></tr>
                        <tr>
                            <td width="20">&nbsp;</td>
                            <th scope="row" align="left" colspan="2"><u>RESERVA PRE-APROBADA</u></th>
                            <td width="20">&nbsp;</td>
                        </tr>
                    </table>
                    <table width="650" border="0" cellspacing="10" cellpadding="5" bgcolor="#FFFFFF" style="font-family:Arial; color:#333333 !important;">
                        <tr>
                            <td width="20">&nbsp;</td>
                            <td><p>Se ha registrado una nueva reserva para revisión. <a href="https://deisa.dhub.cl/dashboard" target="_blank">Ver aquí</a></p></td>
                            <td width="20">&nbsp;</td>
                        </tr>
                        <tr><td colspan="4">&nbsp;</td></tr>
                    </table>
                    <table width="650" border="0" bgcolor="#FFB719" cellspacing="10" style="color:#FFFFFF !important; font-family:Arial;">
                        <tbody>
                        <tr>
                            <td align="center"><i style="font-size: 11px; color:#FFFFFF;">Correo electrónico enviado desde administrador.<br>Fecha: '.date("d-m-Y H:i:s").'</i></td>
                        </tr>
                        </tbody>
                    </table>
                </body>
                </html>';

        $email = new PHPMailer();
        $email->isHTML(true);
        
        $email->isSMTP();
        $email->Host       = "deisa.dhub.cl"; 	
        $email->SMTPAuth   = true;                   	           	
        $email->Username   = "info@deisa.dhub.cl"; 	
        $email->Password   = "xWSG,QF0MRwM";    
        $email->SMTPSecure = 'tls';
        $email->Port       = 587;

        $email->FromName = 'Reserva';
        $email->From     = 'info@deisa.dhub.cl';
        // $email->AddAddress('mj@cowboys.cl');
        // $email->AddAddress('cristian@bhstudios.com');
        $email->AddAddress('tsantolaya@deisa.cl');
        $email->AddAddress('vwalker@deisa.cl');
        
        
        //$email->addBCC('prueba@prueba.cl');
        $email->Subject = utf8_decode("Reserva para revisión");
        $email->Body    = utf8_decode($html);
        
        if($email->Send()){
            $datos['estado']=1;
        }else{
            $datos['estado']=0;	
        }

        echo json_encode($datos);
	break;

    case 2:// APROBACION
        $bd  = new db();
        $bd2 = new db();
        $columnas = array( "id_reserva", 
                            "id_usuario",
                            "nombre_reserva", 
                            "apellido_reserva");
        $bd->setColumnas($columnas);
        $bd->setTabla('reserva');
        $bd->setFiltro('id_reserva='.$id_reserva);
        $bd->setOrden('id_reserva DESC');
        $bd->select();
        $bd->ejecutar();
        $row = $bd->resultado();

        $columnas2 = array("email");
        $bd2->setColumnas($columnas2);
        $bd2->setTabla('usuario');
        $bd2->setFiltro('id='.$row['id_usuario']);
        $bd2->setOrden('id DESC');
        $bd2->select();
        $bd2->ejecutar();
        $row2 = $bd2->resultado();

        $nombre_completo = utf8_encode($row['nombre_reserva'].' '.$row['apellido_reserva']);

		$datos=array();
        $html='<!doctype html>
                    <html style="background-color:#EEEEEE;">
                    <head>
                    <meta charset="utf-8">
                    <meta name="viewport" content="initial-scale=1">
                    <title>Dhub</title>
                    </head>
                    <body>	
                    <table width="650" border="0" cellspacing="10" cellpadding="5" bgcolor="#FFFFFF" style="font-family:Arial; color:#333333 !important;">
                        <tr><td colspan="4" align="center"><h1><img src="https://deisa.dhub.cl/images/logo_mail.png" width="200" alt=""></h1></td></tr>
                        <tr>
                            <td width="20">&nbsp;</td>
                            <th scope="row" align="left" colspan="2"><u>RESERVA APROBADA</u></th>
                            <td width="20">&nbsp;</td>
                        </tr>
                    </table>
                    <table width="650" border="0" cellspacing="10" cellpadding="5" bgcolor="#FFFFFF" style="font-family:Arial; color:#333333 !important;">
                        <tr>
                            <td width="20">&nbsp;</td>
                            <td><p>Se ha aprobado la reserva ID: '.$id_reserva.' de '.$nombre_completo.'</p></td>
                            <td width="20">&nbsp;</td>
                        </tr>
                        <tr><td colspan="4">&nbsp;</td></tr>
                    </table>
                    <table width="650" border="0" bgcolor="#FFB719" cellspacing="10" style="color:#FFFFFF !important; font-family:Arial;">
                        <tbody>
                        <tr>
                            <td align="center"><i style="font-size: 11px; color:#FFFFFF;">Correo electrónico enviado desde administrador.<br>Fecha: '.date("d-m-Y H:i:s").'</i></td>
                        </tr>
                        </tbody>
                    </table>
                </body>
                </html>';

        $email = new PHPMailer();
        $email->isHTML(true);
        
        $email->isSMTP();
        $email->Host       = "deisa.dhub.cl"; 	
        $email->SMTPAuth   = true;                   	           	
        $email->Username   = "info@deisa.dhub.cl"; 	
        $email->Password   = "xWSG,QF0MRwM";    
        $email->SMTPSecure = 'tls';
        $email->Port       = 587;

        $email->FromName = 'Reserva';
        $email->From     = 'info@deisa.dhub.cl';
        $email->AddAddress($row2['email']);
        //$email->addBCC('prueba@prueba.cl');
        $email->Subject = utf8_decode("Reserva aprobada");
        $email->Body    = utf8_decode($html);
        
        if($email->Send()){
            $datos['estado']=1;
        }else{
            $datos['estado']=0;	
        }

        echo json_encode($datos);
	break;

    case 3:// RECHAZO
        $datos=array();
        
        $bd  = new db();
        $bd2 = new db();
        
        $columnas = array( "id_reserva", 
                            "id_usuario",
                            "nombre_reserva", 
                            "apellido_reserva",
                            "comentario");
        $bd->setColumnas($columnas);
        $bd->setTabla('reserva');
        $bd->setFiltro('id_reserva='.$id_reserva);
        $bd->setOrden('id_reserva DESC');
        $bd->select();
        $bd->ejecutar();
        $row = $bd->resultado();

        
        $columnas2 = array("email");
        $bd2->setColumnas($columnas2);
        $bd2->setTabla('usuario');
        $bd2->setFiltro('id='.$row['id_usuario']);
        $bd2->setOrden('id DESC');
        $bd2->select();
        $bd2->ejecutar();
        $row2 = $bd2->resultado();
        
        $nombre_completo = utf8_encode($row['nombre_reserva'].' '.$row['apellido_reserva']);
		
        $html='<!doctype html>
                    <html style="background-color:#EEEEEE;">
                    <head>
                    <meta charset="utf-8">
                    <meta name="viewport" content="initial-scale=1">
                    <title>Dhub</title>
                    </head>
                    <body>	
                    <table width="650" border="0" cellspacing="10" cellpadding="5" bgcolor="#FFFFFF" style="font-family:Arial; color:#333333 !important;">
                        <tr><td colspan="4" align="center"><h1><img src="https://deisa.dhub.cl/images/logo_mail.png" width="200" alt=""></h1></td></tr>
                        <tr>
                            <td width="20">&nbsp;</td>
                            <th scope="row" align="left" colspan="2"><u>RESERVA RECHAZADA</u></th>
                            <td width="20">&nbsp;</td>
                        </tr>
                    </table>
                    <table width="650" border="0" cellspacing="10" cellpadding="5" bgcolor="#FFFFFF" style="font-family:Arial; color:#333333 !important;">
                        <tr>
                            <td width="20">&nbsp;</td>
                            <td><p>Se ha rechazado la reserva ID: '.$id_reserva.' de '.$nombre_completo.'.</p></td>
                            <td width="20">&nbsp;</td>
                        </tr>
                        <tr>
                            <td width="20">&nbsp;</td>
                            <td>
                                <p><b>Comentario:</b></p> 
                                <p></p>'.utf8_encode($row['comentario']).'</p>
                            </td>
                            <td width="20">&nbsp;</td>
                        </tr>
                        <tr><td colspan="4">&nbsp;</td></tr>
                    </table>
                    <table width="650" border="0" bgcolor="#FFB719" cellspacing="10" style="color:#FFFFFF !important; font-family:Arial;">
                        <tbody>
                        <tr>
                            <td align="center"><i style="font-size: 11px; color:#FFFFFF;">Correo electrónico enviado desde administrador.<br>Fecha: '.date("d-m-Y H:i:s").'</i></td>
                        </tr>
                        </tbody>
                    </table>
                </body>
                </html>';

        $email = new PHPMailer();
        $email->isHTML(true);
        
        $email->isSMTP();
        $email->Host       = "deisa.dhub.cl"; 	
        $email->SMTPAuth   = true;                   	           	
        $email->Username   = "info@deisa.dhub.cl"; 	
        $email->Password   = "xWSG,QF0MRwM";    
        $email->SMTPSecure = 'tls';
        $email->Port       = 587;

        $email->FromName = 'Reserva';
        $email->From     = 'info@deisa.dhub.cl';
        $email->AddAddress($row2['email']);
        //$email->addBCC('prueba@prueba.cl');
        $email->Subject = utf8_decode("Reserva rechazada");
        $email->Body    = utf8_decode($html);
        
        if($email->Send()){
            $datos['estado']=1;
        }else{
            $datos['estado']=0;	
        }
        
        echo json_encode($datos);
	break;

    case 4:// RESET PASS
        $datos=array();
        $bd = new db();
        
        $columnas = array("id", 
                          "nombre",
                          "apellido_paterno", 
                          "email",
                          "usuario");
        $bd->setColumnas($columnas);
        $bd->setTabla('usuario');
        $bd->setFiltro("token_reset='".$token."'");
        $bd->select();
        $bd->ejecutar();
        $row = $bd->resultado();
        
        $nombre_completo = utf8_encode($row['nombre'].' '.$row['apellido_paterno']);

        //$url = 'https://dhub.cl/deisa_qa/pass_change/';
        $url = 'https://deisa.dhub.cl/pass_change/';
		
        $html='<!doctype html>
                    <html style="background-color:#EEEEEE;">
                    <head>
                    <meta charset="utf-8">
                    <meta name="viewport" content="initial-scale=1">
                    <title>Dhub</title>
                    </head>
                    <body>	
                    <table width="650" border="0" cellspacing="10" cellpadding="5" bgcolor="#FFFFFF" style="font-family:Arial; color:#333333 !important;">
                        <tr><td colspan="4" align="center"><h1><img src="https://deisa.dhub.cl/images/logo_mail.png" width="200" alt=""></h1></td></tr>
                        <tr>
                            <td width="20">&nbsp;</td>
                            <th scope="row" align="left" colspan="2"><u>RESTABLECER CONTRASEÑA</u></th>
                            <td width="20">&nbsp;</td>
                        </tr>
                    </table>
                    <table width="650" border="0" cellspacing="10" cellpadding="5" bgcolor="#FFFFFF" style="font-family:Arial; color:#333333 !important;">
                        <tr>
                            <td width="20">&nbsp;</td>
                            <td><p>Para continuar con el cambio de contraseña, para el usuario: <b>'.$row['usuario'].'</b>, debe hacer clic <a href="'.$url.$token.'">aquí</a></p></td>
                            <td width="20">&nbsp;</td>
                        </tr>
                        <tr><td colspan="4">&nbsp;</td></tr>
                    </table>
                    <table width="650" border="0" bgcolor="#FFB719" cellspacing="10" style="color:#FFFFFF !important; font-family:Arial;">
                        <tbody>
                        <tr>
                            <td align="center"><i style="font-size: 11px; color:#FFFFFF;">Correo electrónico enviado desde Dhub.<br>Fecha: '.date("d-m-Y H:i:s").'</i></td>
                        </tr>
                        </tbody>
                    </table>
                </body>
                </html>';

        $email = new PHPMailer();
        $email->isHTML(true);
        
        $email->isSMTP();
        $email->Host       = "deisa.dhub.cl"; 	
        $email->SMTPAuth   = true;                   	           	
        $email->Username   = "info@deisa.dhub.cl"; 	
        $email->Password   = "xWSG,QF0MRwM";    
        $email->SMTPSecure = 'tls';
        $email->Port       = 587;

        $email->FromName = utf8_decode('Restablecer contraseña');
        $email->From     = 'info@deisa.dhub.cl';
        $email->AddAddress($row['email']);
        //$email->addBCC('prueba@prueba.cl');
        $email->Subject = utf8_decode("Restablecer contraseña");
        $email->Body    = utf8_decode($html);
        
        if($email->Send()){
            $datos['estado']=1;
            $datos['email']=$row['email'];
        }else{
            $datos['estado']=0;	
            $datos['query']=$bd->consulta;
            $datos['email']=$row['email'];
            $datos['nombre_completo']=$nombre_completo;
            $datos['token']=$token;
        }
        
        echo json_encode($datos);
	break;
}


?>