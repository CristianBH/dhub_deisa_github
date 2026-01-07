<?php
@session_start();
include('class/config.php');
include('class/db.php');

require_once('config/tcpdf_include.php');
require_once('config/PDF_OT.php');
include('config.php');


$bd  = new db(); //conexion a la base de datos
$bd2 = new db(); //conexion a la base de datos
$bd3 = new db(); //conexion a la base de datos
$bd4 = new db(); //conexion a la base de datos
$bd5 = new db(); //conexion a la base de datos
$bd6 = new db(); //conexion a la base de datos
$bd7 = new db(); //conexion a la base de datos
$bd8 = new db(); //conexion a la base de datos
$bd9 = new db(); //conexion a la base de datos
$datos = array();

$id_reserva = $_GET['id'];
$columnas = array( "id_reserva", 
                   "id_usuario",
                   "nombre_reserva", 
                   "apellido_reserva", 
                   "email_reserva", 
                   "telefono_reserva", 
                   "rut_reserva", 
                   "id_proyecto", 
                   "nombre_proyecto", 
                   "promo_reserva", 
                   "cuotas_pie",
                   "porcentaje_pie_reserva",
                   "cuotas_reserva",
                   "uf_reserva",
                   "nacionalidad_reserva",
                   "profesion_reserva",
                   "estadocivil_reserva",
                   "domicilio_reserva",
                   "regmatrimonial_reserva",
                   "nombreconyuge_reserva",
                   "rutconyuge_reserva",
                   "telefonocasa_reserva",
                   "telefonooficina_reserva",
                   "telefonocelular_reserva",
                   "tipocompra_reserva",
                   "banco_reserva",
                   "politicamente_reserva",
                   "fecha_registro");
$bd->setColumnas($columnas);
$bd->setTabla('reserva');
$bd->setFiltro('id_reserva='.$id_reserva);
$bd->setOrden('id_reserva DESC');
$bd->select();
$bd->ejecutar();
$row = $bd->resultado();

$columnas5 = array("nombre", "apellido_paterno", "apellido_materno", "email", "telefono");
$bd5->setColumnas($columnas5);
$bd5->setTabla('usuario');
$bd5->setFiltro('id='.$row['id_usuario']);
$bd5->setOrden('id DESC');
$bd5->select();
$bd5->ejecutar();
$row5 = $bd5->resultado();

$columnas7 = array("direccion", 
                   "valor_reserva_proyecto", 
                   "nombre_cuenta_proyecto");
$bd7->setColumnas($columnas7);
$bd7->setTabla('proyecto');
$bd7->setFiltro('id_proyecto='.$row['id_proyecto']);
$bd7->setOrden('id_proyecto DESC');
$bd7->select();
$bd7->ejecutar();
$row7 = $bd7->resultado();

$uf_cap = $row['uf_reserva'];

$columnas6 = array("id_detalle_reserva",
                   "tipo_unidad",
                   "id_unidad",
                   "nombre_unidad",
                   "descuento_detalle_reserva",
                   "precio_detalle_reserva");
$bd6->setColumnas($columnas6);
$bd6->setTabla('detalle_reserva');
$bd6->setFiltro('id_reserva='.$id_reserva);
$bd6->setOrden('precio_detalle_reserva DESC');
$bd6->select();
$bd6->ejecutar();
$detalle=array();
while($row6 = $bd6->resultado()){
    if($row6['descuento_detalle_reserva']>0){
        $total_uf = $row6['precio_detalle_reserva'] - (($row6['precio_detalle_reserva']*$row6['descuento_detalle_reserva'])/100);
    }else{
        $total_uf = $row6['precio_detalle_reserva'];
    }

    array_push($detalle,array('id_detalle_reserva'      => $row6['id_detalle_reserva'],
                              'nombre_categoria_unidad' => utf8_encode($row6['tipo_unidad']),
                              'nombre_unidad'           => utf8_encode($row6['nombre_unidad']),
                              'descuento'               => $row6['descuento_detalle_reserva'],
                              'descuento_cant'          => $row6['precio_detalle_reserva'] - $total_uf,
                              'descuento_cant_format'   => number_format($row6['precio_detalle_reserva'] - $total_uf,2,',','.'),
                              'total'                   => round($total_uf*$uf_cap),
                              'total_format'            => number_format(round($total_uf*$uf_cap),0,',','.'),
                              'precio_uf'               => $row6['precio_detalle_reserva'],
                              'precio_uf_format'        => number_format($row6['precio_detalle_reserva'],2,',','.'),
                              'precio_uf_dcto'          => $total_uf,
                              'precio_uf_dcto_format'   => number_format($total_uf,2,',','.')
                             ));
    
    $valor_total_uf = $valor_total_uf + $total_uf;
    $valor_uf = $valor_uf + round($row6['precio_detalle_reserva']); 
    $valor_total_precio = $valor_total_precio + round($total_uf*$uf_cap);
}

$cuotas_pie = $row['cuotas_pie'];
$cuotas = $row['cuotas_reserva'];
$pie_porcentaje = $row['porcentaje_pie_reserva'];
$resto_pie_porcentaje = 100-$row['porcentaje_pie_reserva'];

$datos["uf"]		            = $uf_cap;
$datos["uf_format"]	        = number_format($uf_cap,2,',','.');
$datos["id_reserva"]		    = $row['id_reserva'];
$datos["nombre"]			      = utf8_encode($row['nombre_reserva']);
$datos["apellido"]			    = utf8_encode($row['apellido_reserva']);
$datos["email"]				      = utf8_encode($row['email_reserva']);
$datos["telefono"]			    = $row['telefono_reserva'];
$datos["rut"]				        = $row['rut_reserva'];
$datos["id_proyecto"]		    = $row['id_proyecto'];
$datos["nombre_proyecto"] 	= utf8_encode($row['nombre_proyecto']);
$datos["promo"] 	          = utf8_encode($row['promo_reserva']);

$datos["nacionalidad"]      = utf8_encode($row['nacionalidad_reserva']);
$datos["profesion"]         = utf8_encode($row['profesion_reserva']);
$datos["estadocivil"]       = utf8_encode($row['estadocivil_reserva']);
$datos["domicilio"]         = utf8_encode($row['domicilio_reserva']);
$datos["regmatrimonial"]    = utf8_encode($row['regmatrimonial_reserva']);
$datos["nombreconyuge"]     = utf8_encode($row['nombreconyuge_reserva']);
$datos["rutconyuge"]        = utf8_encode($row['rutconyuge_reserva']);
$datos["telefonocasa"]      = utf8_encode($row['telefonocasa_reserva']);
$datos["telefonooficina"]   = utf8_encode($row['telefonooficina_reserva']);
$datos["telefonocelular"]   = utf8_encode($row['telefonocelular_reserva']);
$datos["tipocompra"]        = utf8_encode($row['tipocompra_reserva']);
$datos["banco"]             = utf8_encode($row['banco_reserva']);
$datos["politicamente"]     = utf8_encode($row['politicamente_reserva']);

$datos["detalle"]			= $detalle;
$datos["fecha"]				= date_format(date_create($row['fecha_registro']), 'd/m/Y');

//VENDEDOR
$datos["nombre_vendedor"] 	= utf8_encode($row5['nombre'].' '.$row5['apellido_paterno'].' '.$row5['apellido_materno']);
$datos["email_vendedor"] 	= utf8_encode($row5['email']);
$datos["telefono_vendedor"] = utf8_encode($row5['telefono']);

//PROYECTO
$datos["direccion_proyecto"]        = utf8_encode($row7['direccion']);
$datos["valor_reserva_proyecto"]    = $row7['valor_reserva_proyecto'];
$datos["nombre_cuenta_proyecto"]    = utf8_encode($row7['nombre_cuenta_proyecto']);


$imagen_file = '';
$tag_logo = '';

// HEADER
$pdf = new PDF_OT(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
$pdf->setColW(100);
$pdf->setColH(10);
$pdf->setImagenFile($imagen_file);

$html = <<<EOF
EOF;
$pdf->setPosX(120);
$pdf->setPosY(10);
$pdf->setHtmlHeader($html);
$pdf->SetTitle('Documento reserva');
// set default monospaced font
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
// set margins
$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);
// set auto page breaks
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
// set image scale factor
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
// set some language-dependent strings (optional)
if (@file_exists('config/lib/lang/eng.php')) {
    require_once('config/lib/lang/eng.php');
    $pdf->setLanguageArray($l);
}
// set default font subsetting mode
$pdf->setFontSubsetting(true);
$pdf->SetFont('helvetica', '', 9, '', true);
// Add a page
$pdf->AddPage();




$html ='';
$html .='<h2 style="text-align: center; margin-top:0;">RESERVA Y OFERTA DE COMPRAVENTA</h2>';
$html .='<br><h3 style="text-align: center;">'.$datos["nombre_proyecto"].'</h3>';
$html .='<br><br><p style="text-align: right;"><b>Fecha:</b> '.$datos["fecha"].'</p>';


if($datos["nombre_cuenta_proyecto"]==''){
    $nombre_venta_especial = $datos["nombre_cuenta_proyecto"]; 
    $html .='<br><br><p style="text-align: left; text-decoration: underline; line-height: 18px;">PRESENTE:</p>'; 
}else{
    $nombre_venta_especial = $datos["nombre_cuenta_proyecto"]; 
    $html .='<br><br><p style="text-align: left;">SEÑORES </p>';
    $html .='<br><br><p style="text-align: left;"><b>'.$datos["nombre_cuenta_proyecto"].'</b></p>';
    $html .='<br><br><p style="text-align: left;"><b>'.ucwords(strtolower($datos["nombre"].' '.$datos["apellido"])).'</b></p>';
    $html .='<br><br><p style="text-align: left; text-decoration: underline; line-height: 18px;">PRESENTE:</p>';
}



$html .='<p>I. Por el presente instrumento solicito reservar los siguientes inmuebles de su propiedad, en el <b>'.$datos["nombre_proyecto"].'</b>, ubicado en <b>'.$datos["direccion_proyecto"].'</b>, a saber:</p>';

$html .='<table width="100%" border="1" cellpadding="5">
            <tr>
              <th scope="col" bgcolor="#E5ECFB">Unidad</th>
              <th scope="col" bgcolor="#E5ECFB">Precio UF</th>
              <th scope="col" bgcolor="#E5ECFB">Descuento</th>
              <th scope="col" bgcolor="#E5ECFB">Total UF</th>
              <th scope="col" bgcolor="#E5ECFB">Total $</th>
            </tr>';
for($i=0;$i<count($datos["detalle"]);$i++){
    $html .='<tr>
              <td>'.$datos["detalle"][$i]['nombre_categoria_unidad'].' '.$datos["detalle"][$i]['nombre_unidad'].'</td>
              <td align="right">'.$datos["detalle"][$i]['precio_uf_format'].'</td>
              <td align="right">'.$datos["detalle"][$i]['descuento'].'%</td>
              <td align="right">'.$datos["detalle"][$i]['precio_uf_dcto_format'].'</td>
              <td align="right">'.$datos["detalle"][$i]['total_format'].'</td>
            </tr>'; 
}         
    $html .='<tr style="background-color:#EFEFEF;">
              <td><b>Total</b></td>
              <td align="right">'.number_format(($valor_uf),2,',','.').'</td>
              <td align="right"></td>
              <td align="right">'.number_format(($valor_total_uf),2,',','.').'</td>
              <td align="right">'.number_format(round($valor_total_precio),0,',','.').'</td>
            </tr>';
$html .='</table>';
$html .='<i style="float:right;text-align:right;">Valor UF: '.number_format(($uf_cap),2,',','.').'</i>';


$pie = ($valor_total_uf*$pie_porcentaje)/100;
$reserva_uf = $datos["valor_reserva_proyecto"] / $uf_cap; 

if($cuotas_pie==2){

    if($datos["promo"]==1){
      $pie_porcentaje1 = $pie_porcentaje;
      $pie_porcentaje2 = $pie_porcentaje/2;

      $txt_promo="monto de promoción";

      $valor_cuota2 = ($pie/4);

      $li_promo='<li>'.($pie_porcentaje2/2).'% <b>'.number_format($valor_cuota2,2,',','.').' UF</b><span>, cuotón.</li>';
    }else{
      $pie_porcentaje1 = $pie_porcentaje;
      $pie_porcentaje2 = $pie_porcentaje;

      $txt_promo="";
      
      $valor_cuota2 = ($pie/2);

      $li_promo='';
    }

    if($cuotas==1){
        $pago_html = '<li>
                        Pie ('.$pie_porcentaje.'%) <b>'.number_format(($pie),2,',','.').' UF</b>, de la siguiente manera:
                        <ul>
                            <li>'.($pie_porcentaje1/2).'% <b>'.number_format(($pie*0.5 - $reserva_uf),2,',','.').' UF</b> '.$txt_promo.' (reserva descontada), al momento de la firma de la promesa de compraventa.</li>
                            <li>'.($pie_porcentaje2/2).'% <b>'.number_format($valor_cuota2,2,',','.').' UF</b>.</li>
                            '.$li_promo.'
                        </ul>
                     </li>';
    }else{
        $pago_html = '<li>
                        Pie ('.$pie_porcentaje.'%) <b>'.number_format(($pie),2,',','.').' UF</b>, de la siguiente manera:
                        <ul>
                            <li>'.($pie_porcentaje1/2).'% <b>'.number_format(($pie*0.5 - $reserva_uf),2,',','.').' UF</b> '.$txt_promo.' (reserva descontada), al momento de la firma de la promesa de compraventa.</li>
                            <li>'.($pie_porcentaje2/2).'% <b>'.number_format($valor_cuota2,2,',','.').' UF</b>, en las fechas que se señalan a continuación:
                                <span><b>'.$cuotas.'</b> cuotas iguales y equivalentes a <b>'.number_format($valor_cuota2/$cuotas,2,',','.').' UF</b> cuyo primer vencimiento será 30 días transcurridos desde la firma de la promesa de compraventa.</span>
                            </li>
                            '.$li_promo.'
                        </ul>
                     </li>';
    }
}else{
    if($cuotas==1){
        $pago_html = '<li>
                        Pie ('.$pie_porcentaje.'%) <b>'.number_format(($pie),1,',','.').' UF</b>, de la siguiente manera:
                        <ul>
                            <li>'.($pie_porcentaje).'% <b>'.number_format(($pie - $reserva_uf),2,',','.').' UF</b> (reserva descontada).</li>
                        </ul>
                     </li>';
    }else{
        $pago_html = '<li>
                        Pie ('.$pie_porcentaje.'%) <b>'.number_format(($pie),1,',','.').' UF</b>, de la siguiente manera:
                        <ul>
                            <li>'.($pie_porcentaje).'% <b>'.number_format(($pie - $reserva_uf),2,',','.').' UF</b> (reserva descontada), en las fechas que se señalan a continuación:
                                <span><b>'.$cuotas.'</b> cuotas iguales y equivalentes a <b>'.number_format(($pie - $reserva_uf)/$cuotas,2,',','.').' UF</b> cuyo primer vencimiento será 30 días transcurridos desde la firma de la promesa de compraventa.</span>
                            </li>
                        </ul>
                     </li>';
    }
}  

$html .='<p>II. La forma de pago del precio referido anteriormente, será la siguiente:</p>
         <ul>
            '.$pago_html.'
            <li>
                Saldo ('.$resto_pie_porcentaje.'%) con Crédito Hipotecario o Recursos Propios. <b>'.number_format(($valor_total_uf*$resto_pie_porcentaje)/100,2,',','.').' UF</b>, al momento de la firma de la escritura de compraventa.
            </li>
         </ul>
         <p><b>Precio total compraventa '.number_format(round($valor_total_uf),0,',','.').' UF.</b></p>';


$html .='<p>III. En caución o garantía de responsabilidad y seriedad de la presente reserva y oferta, y a cuenta de los correspondientes gastos de gestión en caso de perfeccionarse la operación, sírvanse recibir en este acto la suma correspondiente a <b>$'.number_format(($datos["valor_reserva_proyecto"]),0,',','.').'</b>, equivalentes a <b>'.number_format(($reserva_uf),2,',','.').' UF</b>.</p> 

<p>Autorizo expresamente a <b>'.$nombre_venta_especial.'</b> a cobrar el documento individualizado en el párrafo anterior. El monto cobrado se descontará del valor total de la compra al momento de firmar la escritura de promesa de compraventa. Para tal efecto, el monto del depósito se traducirá en Unidades de Fomento, considerando el valor de la Unidad de Fomento del día depósito y se imputaran al precio, como pagados con anterioridad a la firma de la promesa.</p> 

<p>Por el contrario, si no se firmare oportunamente la promesa de compraventa, esta suma se considerará como pena o multa, a la que tendrá derecho <b>'.$nombre_venta_especial.'</b>. Al efecto, otorgo a este mandato comercial irrevocable para que se impute el monto correspondiente al cheque al pago de pena o multa. Esto, con la única excepción del caso señalado en el número 1. del punto IV. siguiente, caso en el cual <b>'.$nombre_venta_especial.'</b> deberá hacerme devolución del cheque ya indicado.</p>';



$nuevafecha = strtotime('+15 day', strtotime(date_format(date_create($row['fecha_registro']), 'Y-m-d')));
$nuevafecha = date ('d-m-Y', $nuevafecha);

$html .='<p>IV. Declaro conocer, acepto y me obligo, según sea el caso, que:</p>
        <ol>
            <li><b>'.$nombre_venta_especial.'</b> se reserva el derecho de rechazar la presente reserva de compra. En ese caso, el rechazo deberá ser notificado al oferente por medio de una carta certificada o por medio de un correo electrónico, indistintamente, dentro de los 10 días hábiles siguientes de formulada la presente reserva. A contrario, la no comunicación de dicho rechazo implicara aceptación de la presente reserva de compra.<br></li><br>
            <li>Esta reserva de compra tiene un plazo de validez de 15 días corridos desde la fecha del presente instrumento, al cabo de los cuales se deberá firmar la promesa de compraventa. Por ende, me comprometo a firmar la promesa de compraventa a más tardar el día <b>'.$nuevafecha.'</b>.</li><br>
            <li>Debo cumplir con los plazos y formas de pago estipulados en esta reserva de compra, en el entendido que su aceptación considerará su pleno cumplimiento. En caso de no pago de una o más de las cuotas en que se dividió el pago del valor del pie del inmueble, y sin perjuicio de lo que se establece en el número 4. siguiente, pagaré desde el día del incumplimiento intereses moratorios a la tasa de interés máxima convencional que rija a la fecha del incumplimiento o a la fecha de su pago efectivo si fuere superior. Como, asimismo, declaro conocer y aceptar, que las cuotas están documentadas en pesos al valor de UF del día de la aceptación del presente contrato, por cuanto estas sufrirán una variación en relación al valor de la UF del día de cobro de cada uno de los documentos, por lo que esta diferencia la pagaré, a más tardar, a la suscripción de la escritura de compraventa respectiva.</li><br>
            <li>Declaro conocer y aceptar que la mora o simple retraso en el pago de los montos a que se refiere el punto II., la negativa o imposibilidad de firmar la promesa de compraventa o la compraventa definitiva, por cualquier motivo o circunstancia, dentro de los plazos y por las personas a que se refiere el número 2.; o, en general, el incumplimiento por mi parte de cualquiera de las obligaciones que asumo por este instrumento, <b>'.$nombre_venta_especial.'</b> o sus cesionarios, podrán desde ese mismo momento, disponer libremente de los bienes materia de esta reserva y oferta de compra, pudiendo negociarlos con terceros, prometerlos vender, venderlos, etc. sin restricción de ninguna especie.<br>Asimismo, en cualquiera de estos casos, acepto que <b>'.$nombre_venta_especial.'</b> podrá retener o cobrar, según corresponda, por concepto de multa proveniente del incumplimiento de las obligaciones a que se compromete en el siguiente documento y que dispondrá la promesa de compraventa, una cantidad equivalente al quince por ciento del precio total de venta pactado y expresado en unidades de Fomento. Las cantidades que hubiere pagado a la Inmobiliaria se imputarán a la multa recién señalada.</li><br>
            <li>Los gastos de escrituración (incluye tasación y estudio de títulos), notariales y de inscripción de la compraventa en el Conservador de Bienes Raíces correspondiente, así como los de la obtención del crédito hipotecario e impuestos, en su caso, serán de cargo del comprador.</li><br>
            <li>Será de mi elección pagar el saldo señalado en la letra b) del punto II. con recursos propios o mediante un crédito que solicitaré a algún Banco o Institución Financiera. La obtención de dicho crédito será de mi cargo, cuenta y exclusiva responsabilidad, pero en todo caso, la modalidad del crédito que solicite en todo momento debe dejar protegida a la vendedora que recibirá exactamente el precio aquí pactado.</li><br>
            <li>En caso de existir saldos de precios pendientes a pagarse con posterioridad a la firma de la escritura de compraventa, el comprador en dicha escritura, y con el fin de garantizar el pago de los referidos saldos de precio, deberá constituir hipoteca sobre los inmuebles comprados a favor de la <b>'.$nombre_venta_especial.'</b>. La circunstancia de que puedan quedar saldos de precio pendientes pagaderos después de la firma de la escritura pública de compraventa queda sujeta a la exclusiva aprobación de <b>'.$nombre_venta_especial.'</b>. En tal caso, los gastos de inscripción de la hipoteca y prohibiciones, así como los de su posterior alzamiento serán de cargo del comprador. </li><br>
            <li>La entrega material de los bienes reservados y ofrecidos comprar, tendrá lugar en la fecha en que se pague por el Cliente o por las Instituciones que corresponda, el TOTAL del precio de la compraventa y de los gastos de puesta en marcha de la administración del edificio (fondo de inicio).</li><br>
            <li>Se hace presente que las superficies útiles aproximadas indicadas en el punto I., podrán aumentar o disminuir hasta un 3% su superficie, y que la numeración de las unidades reservadas por este instrumento se recibirá al momento en que el edificio se acoja a la Ley de Copropiedad Inmobiliaria, por lo que podrían variar, aunque siempre será la misma unidad reservada en este momento.</li><br>
            <li>Autorizo expresamente a <b>'.$nombre_venta_especial.'</b>, o sus cesionarios, para que consulte información económica, comercial, financiera y bancaria del Título III de la Ley 19.628 en el Boletín Electrónico DICOM u otros boletines comerciales, con el fin de efectuar un proceso de crédito y/o evaluación de riesgo comercial, en los términos del principio de finalidad en el tratamiento de los datos personales contenidos en la Ley 20.575.</li><br>
        </ol>';

$html .='<p>V. A partir de esta reserva y oferta de compra, todos los asuntos relacionados con los inmuebles señalados en el punto I., deberán ser coordinados con <b>'.$datos["nombre_vendedor"].'</b>, a quien podré ubicar en el teléfono <b>'.$datos["telefono_vendedor"].'</b>, de la sala de ventas, y/o en el correo electrónico <b>'.$datos["email_vendedor"].'</b>.</p>';

//echo $html;
$pdf->writeHTMLCell(0, 0, '', '', $html, 0, 1, 0, true, '', true);
// Datos del cliente


$pdf->AddPage();

$html ='<p style="text-align:left;margin-top:80px;">ANTECEDENTES PERSONALES OFERENTE</p>';

$html .='<table width="1200" border="1" cellpadding="5">
            <tr>
              <th scope="col" width="180" bgcolor="#E5ECFB">Nombre</th>
              <td align="center" width="20">:</td>
              <td align="left">'.$datos["nombre"].'</td>
            </tr>
            <tr>
              <th scope="col" bgcolor="#E5ECFB">Apellido</th>
              <td align="center">:</td>
              <td align="left">'.$datos["apellido"].'</td>
            </tr>
            <tr>
              <th scope="col" bgcolor="#E5ECFB">Rut</th>
              <td align="center">:</td>
              <td align="left">'.$datos["rut"].'</td>
            </tr>
            <tr>
              <th scope="col" bgcolor="#E5ECFB">Email</th>
              <td align="center">:</td>
              <td align="left">'.$datos["email"].'</td>
            </tr>
            <tr>
              <th scope="col" bgcolor="#E5ECFB">Teléfono</th>
              <td align="center">:</td>
              <td align="left">'.$datos["telefono"].'</td>
            </tr>
            <tr>
              <th scope="col" bgcolor="#E5ECFB">Nacionalidad</th>
              <td align="center">:</td>
              <td align="left">'.$datos["nacionalidad"].'</td>
            </tr>
            <tr>
              <th scope="col" bgcolor="#E5ECFB">Profesión</th>
              <td align="center">:</td>
              <td align="left">'.$datos["profesion"].'</td>
            </tr>
            <tr>
              <th scope="col" bgcolor="#E5ECFB">Estado Civil</th>
              <td align="center">:</td>
              <td align="left">'.$datos["estadocivil"].'</td>
            </tr>
            <tr>
              <th scope="col" bgcolor="#E5ECFB">Domicilio</th>
              <td align="center">:</td>
              <td align="left">'.$datos["domicilio"].'</td>
            </tr>
            <tr>
              <th scope="col" bgcolor="#E5ECFB">Reg. Matrimonial</th>
              <td align="center">:</td>
              <td align="left">'.$datos["regmatrimonial"].'</td>
            </tr>
            <tr>
              <th scope="col" bgcolor="#E5ECFB">Nombre Cónyuge</th>
              <td align="center">:</td>
              <td align="left">'.$datos["nombreconyuge"].'</td>
            </tr>
            <tr>
              <th scope="col" bgcolor="#E5ECFB">Rut Cónyuge</th>
              <td align="center">:</td>
              <td align="left">'.$datos["rutconyuge"].'</td>
            </tr>
            <tr>
              <th scope="col" bgcolor="#E5ECFB">Teléfono Casa</th>
              <td align="center">:</td>
              <td align="left">'.$datos["telefonocasa"].'</td>
            </tr>
            <tr>
              <th scope="col" bgcolor="#E5ECFB">Teléfono Oficina</th>
              <td align="center">:</td>
              <td align="left">'.$datos["telefonooficina"].'</td>
            </tr>
            <tr>
              <th scope="col" bgcolor="#E5ECFB">Teléfono Celular</th>
              <td align="center">:</td>
              <td align="left">'.$datos["telefonocelular"].'</td>
            </tr>
            <tr>
              <th scope="col" bgcolor="#E5ECFB">Tipo de Compra</th>
              <td align="center">:</td>
              <td align="left">'.$datos["tipocompra"].'</td>
            </tr>
            <tr>
              <th scope="col" bgcolor="#E5ECFB">Banco</th>
              <td align="center">:</td>
              <td align="left">'.$datos["banco"].'</td>
            </tr>
            <tr>
              <th scope="col" bgcolor="#E5ECFB">Persona Expuesta Políticamente</th>
              <td align="center">:</td>
              <td align="left">'.$datos["politicamente"].'</td>
            </tr>

        </table>';

$html .='<p style="text-align:center;"></p>';
$html .='<p style="text-align:center;"></p>';
$html .='<p style="text-align:center;"></p>';
$html .='<p style="text-align:center;"></p>';
$html .='<p style="text-align:center;"></p>';
$html .='<p style="text-align:center;"></p>';
$html .='<table>
            <tr align="center"><td>__________________________________</td></tr>
            <tr align="center"><td> Firma '.$datos["nombre"].' '.$datos["apellido"].'</td></tr>
         </table>';

// Datos del cliente
$pdf->writeHTMLCell(0, 0, '', '', $html, 0, 1, 0, true, '', true);
// FIN - DATOS DEL PRESUPUESTO 
// SALIDA PDF
if($_GET['tipo']==1) {//download
    //$pdf->Output('N'.$_GET['id'].$fecha_emision.'_reserva.pdf', 'D');
    $pdf->Output("../../../pdf/N".$id_reserva."_reserva.pdf","F");
    //echo 1;
}else{
    $pdf->Output('N'.$id_reserva.'_reserva.pdf', 'I');
    $pdf->Output("../../../pdf/N".$id_reserva."_reserva.pdf","F");
}
//$pdf->Output("../../../pdf/N".$_GET['id']."_reserva.pdf","F");

?>
