<?php
@session_start();
include('class/config.php');
include('class/db.php');

require_once('config/tcpdf_include.php');
require_once('config/PDF_OT.php');
include('config.php');


$bd  = new db(); //conexion a la base de datos
$bd6 = new db(); //conexion a la base de datos
$bd8 = new db(); //conexion a la base de datos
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

    $columnas8 = array("piso",
                       "sup_interio",
                       "sup_terraza",
                       "sup_jardin",
                       "sup_azotea",
                       "sup_util",
                       "sup_loggia",
                       "sup_total",
                       "dormitorio",
                       "bano",
                       "orientacion");
    $bd8->setColumnas($columnas8);
    $bd8->setTabla('unidad');
    $bd8->setFiltro('id='.$row6['id_unidad']);
    $bd8->setOrden('id DESC');
    $bd8->select();
    $bd8->ejecutar();
    $row8 = $bd8->resultado();

    if($row6['descuento_detalle_reserva']>0){
        $total_uf = $row6['precio_detalle_reserva'] - (($row6['precio_detalle_reserva']*$row6['descuento_detalle_reserva'])/100);
    }else{
        $total_uf = $row6['precio_detalle_reserva'];
    }

    array_push($detalle,array('id_detalle_reserva'      => $row6['id_detalle_reserva'],
                              'nombre_categoria_unidad' => utf8_encode($row6['tipo_unidad']),
                              'nombre_unidad'           => utf8_encode($row6['nombre_unidad']),
                              'piso'                    => utf8_encode($row8['piso']),
                              'superficie_interior'     => number_format($row8['sup_util'],2,',','.'),
                              'superficie_exterior'     => number_format(($row8['sup_jardin'] + $row8['sup_terraza'] + $row8['sup_azotea']),2,',','.'),
                              'superficie_total'        => number_format($row8['sup_total'],2,',','.'),
                              'precio_mts'              => number_format(round($row6['precio_detalle_reserva']/($row8['sup_total'])),2,',','.'),
                              'orientacion'             => utf8_encode($row8['orientacion']),
                              'dorm_bano'               => utf8_encode($row8['dormitorio'].'/'.$row8['bano']),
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


$imagen_file = '';
$tag_logo = '';

// HEADER
$pdf = new PDF_OT(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
$pdf->setColW(100);
$pdf->setColH(10);
$pdf->setImagenFile($imagen_file);

$html = '';
$pdf->setPosX(120);
$pdf->setPosY(10);
$pdf->setHtmlHeader($html);
$pdf->SetTitle('Ficha cliente');
// set default monospaced font
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
// set margins
$pdf->SetMargins(PDF_MARGIN_LEFT, 12, PDF_MARGIN_RIGHT);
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

$html = '';
$html .='<table width="675" border="0" cellpadding="5">
            <tr>
              <th scope="col" width="30%"></th>
              <th scope="col"><h2 style="text-align: center; margin-top:0;margin-bottom:5px;line-height: 1.2;">FICHA CLIENTE<br>'.strtoupper($datos["nombre_proyecto"]).'</h2></th>
              <th scope="col" width="30%" align="right">'.$tag_logo.'</th>
            </tr>
        </table>';
$html .='<br><p style="text-align:right;font-size:11px;line-height: 1;"><b>Fecha:</b> '.$datos["fecha"].'</p>';

$html .='<table width="100%" cellpadding="5" style="font-size:10px; border: 1px solid #666666;">
            <tr>
              <th scope="col" colspan="4" bgcolor="#666666" style="color:#FFFFFF;"><b>Datos del Cliente</b></th>
            </tr>
            <tr>
              <td width="25%" bgcolor="#F2F2F2"><b>Nombre</b></td>
              <td width="25%">'.$datos["nombre"].'</td>
              <td width="25%" bgcolor="#F2F2F2"><b>Apellido</b></td>
              <td width="25%">'.$datos["apellido"].'</td>
            </tr>
            <tr>
              <td width="25%" bgcolor="#F2F2F2"><b>RUT</b></td>
              <td width="25%">'.$datos["rut"].'</td>
              <td width="25%" bgcolor="#F2F2F2"><b>Nacionalidad</b></td>
              <td width="25%">'.$datos["nacionalidad"].'</td>
            </tr>
            <tr>
              <td width="25%" bgcolor="#F2F2F2"><b>Dirección</b></td>
              <td width="25%">'.$datos["domicilio"].'</td>
              <td width="25%" bgcolor="#F2F2F2"><b>Expuesto Políticamente</b></td>
              <td width="25%">'.$datos["politicamente"].'</td>
            </tr>
            <tr>
              <td width="25%" bgcolor="#F2F2F2"><b>Teléfono celular</b></td>
              <td width="25%">'.$datos["telefonocelular"].'</td>
              <td width="25%" bgcolor="#F2F2F2"><b>Teléfono fijo</b></td>
              <td width="25%">'.$datos["telefonocasa"].'</td>
            </tr>
            <tr>
              <td width="25%" bgcolor="#F2F2F2"><b>Email</b></td>
              <td width="25%">'.$datos["email"].'</td>
              <td width="25%" bgcolor="#F2F2F2"><b>Profesión</b></td>
              <td width="25%">'.$datos["profesion"].'</td>
            </tr>
            <tr>
              <td width="25%" bgcolor="#F2F2F2"><b>Estado Civil</b></td>
              <td width="25%">'.$datos["estadocivil"].'</td>
              <td width="25%" bgcolor="#F2F2F2"><b>Régimen. Matrimonial</b></td>
              <td width="25%">'.$datos["regmatrimonial"].'</td>
            </tr>
            <tr>
              <td width="25%" bgcolor="#F2F2F2"><b>Nombre Cónyuge</b></td>
              <td width="25%">'.$datos["nombreconyuge"].'</td>
              <td width="25%" bgcolor="#F2F2F2"><b>Rut Cónyuge</b></td>
              <td width="25%">'.$datos["rutconyuge"].'</td>
            </tr>
            <tr>
              <td width="25%" bgcolor="#F2F2F2"><b>Tipo de Compra</b></td>
              <td width="25%">'.$datos["tipocompra"].'</td>
              <td width="25%" bgcolor="#F2F2F2"><b>Banco</b></td>
              <td width="25%">'.$datos["banco"].'</td>
            </tr>';        

$html .='</table>';

$html .='<p style="text-align:center;font-size:0px;"></p>';

$html .='<table width="100%" cellpadding="5" style="font-size:9px; border: 1px solid #666666;">
            <tr>
              <th scope="col" colspan="4" bgcolor="#666666" style="color:#FFFFFF;font-size:10px;"><b>Detalle de la compra</b></th>
              <th scope="col" colspan="2" bgcolor="#666666" style="color:#FFFFFF;" align="right"><i style="font-size:9px;">Valor UF: '.number_format(($uf_cap),2,',','.').'</i></th>
            </tr>
            <tr bgcolor="#F2F2F2">
              <td><b>Unidad</b></td>
              <td align="right"><b>Precio UF</b></td>
              <td align="right"><b>Desc. %</b></td>
              <td align="right"><b>Desc. UF</b></td>
              <td align="right"><b>Total UF</b></td>
              <td align="right"><b>Total $</b></td>
            </tr>';

for($i=0;$i<count($datos["detalle"]);$i++){
    $html .='<tr>
              <td>'.$datos["detalle"][$i]['nombre_categoria_unidad'].' '.$datos["detalle"][$i]['nombre_unidad'].'</td>
              <td align="right">'.$datos["detalle"][$i]['precio_uf_format'].'</td>
              <td align="right">'.$datos["detalle"][$i]['descuento'].'%</td>
              <td align="right">'.$datos["detalle"][$i]['descuento_cant_format'].'</td>
              <td align="right">'.$datos["detalle"][$i]['precio_uf_dcto_format'].'</td>
              <td align="right">'.$datos["detalle"][$i]['total_format'].'</td>
            </tr>'; 
} 
$html .='<tr style="background-color:#EFEFEF;">
              <td><b>Total</b></td>
              <td align="right"><b>'.number_format(($valor_uf),2,',','.').'</b></td>
              <td align="right"></td>
              <td align="right"></td>
              <td align="right"><b>'.number_format(($valor_total_uf),2,',','.').'</b></td>
              <td align="right"><b>'.number_format(round($valor_total_precio),0,',','.').'</b></td>
            </tr>';
$html .='</table>';

$html .='<p style="text-align:center;font-size:0px;"></p>';

$html .='<table width="100%" cellpadding="5" style="font-size:9px; border: 1px solid #666666;">
            <tr>
              <th scope="col" colspan="8" bgcolor="#666666" style="color:#FFFFFF;font-size:10px;"><b>Descripción de productos</b></th>
            </tr>
            <tr bgcolor="#F2F2F2">
              <td width="16%"><b>Unidad</b></td>
              <td width="14%"><b>Orientación</b></td>
              <td align="right" width="10%"><b>Piso</b></td>
              <td align="right" width="12%"><b>Dorm/Baños</b></td>
              <td align="right" width="12%"><b>Precio M<sup>2</sup></b></td>
              <td align="right" width="12%"><b>M<sup>2</sup> Interior</b></td>
              <td align="right" width="12%"><b>M<sup>2</sup> Exterior</b></td>
              <td align="right" width="12%"><b>M<sup>2</sup> Total</b></td>
            </tr>';
for($i=0;$i<count($datos["detalle"]);$i++){
    $html .='<tr>
              <td>'.$datos["detalle"][$i]['nombre_categoria_unidad'].' '.$datos["detalle"][$i]['nombre_unidad'].'</td>
              <td>'.$datos["detalle"][$i]['orientacion'].'</td>
              <td align="right">'.$datos["detalle"][$i]['piso'].'</td>
              <td align="right">'.$datos["detalle"][$i]['dorm_bano'].'</td>
              <td align="right">'.$datos["detalle"][$i]['precio_mts'].'</td>
              <td align="right">'.$datos["detalle"][$i]['superficie_interior'].'</td>
              <td align="right">'.$datos["detalle"][$i]['superficie_exterior'].'</td>
              <td align="right">'.$datos["detalle"][$i]['superficie_total'].'</td>
            </tr>'; 
} 
$html .='</table>';

$html .='<p style="text-align:center;font-size:0px;"></p>';

/*
$cuotas_pie = $row['cuotas_pie'];
$cuotas = $row['cuotas_reserva'];
$pie_porcentaje = $row['porcentaje_pie_reserva'];
$resto_pie_porcentaje = 100-$row['porcentaje_pie_reserva'];
*/
$total_uf_pie = ($valor_total_uf * $pie_porcentaje)/100;
$total_uf_hipotecario = ($valor_total_uf * $resto_pie_porcentaje)/100;
if($cuotas_pie==1){
  $porc_pie1 = $pie_porcentaje;
  $porc_pie2 = 0;
  $total_uf_pie1 = $total_uf_pie;
  $total_uf_pie2 = 0;
}else{
  $porc_pie1 = $pie_porcentaje/2;
  $porc_pie2 = $pie_porcentaje/2;
  $total_uf_pie1 = $total_uf_pie / 2;
  $total_uf_pie2 = $total_uf_pie / 2;
}

if($datos["promo"]==1){
  $pie_porcentaje1 = $pie_porcentaje;
  $pie_porcentaje2 = $pie_porcentaje/2;

  $valor_cuota2 = ($pie/4);

  $porc_pie1 = $porc_pie1/2;
  $total_uf_pie1 = $total_uf_pie1/2;

  $tr_promo='<tr>
              <td bgcolor="#F2F2F2"><b>Cuotón</b></td>
              <td align="right">'.($cuotas_pie-1).'</td>
              <td align="right">'.number_format($total_uf_pie1,2,',','.').'</td>
              <td align="right">'.$porc_pie1.'%</td>
              <td></td>
            </tr>';
  $txt_promo='Promoción';          
}else{
  $pie_porcentaje1 = $pie_porcentaje;
  $pie_porcentaje2 = $pie_porcentaje;
  
  $valor_cuota2 = ($pie/2);

  $tr_promo='';
  $txt_promo='Pago contra escritura';
}


$html .='<table width="100%" cellpadding="5" style="font-size:9px; border: 1px solid #666666;">
            <tr>
              <th scope="col" colspan="5" bgcolor="#666666" style="color:#FFFFFF;font-size:10px;"><b>Forma de Pago</b></th>
            </tr>
            <tr bgcolor="#F2F2F2">
              <td width="20%"><b>Concepto</b></td>
              <td align="right" width="14%"><b>N° cuotas</b></td>
              <td align="right" width="14%"><b>Montos UF</b></td>
              <td align="right" width="14%"><b>% Negocio</b></td>
              <td width="38%"></td>
            </tr>
            <tr>
              <td bgcolor="#F2F2F2"><b>'.$txt_promo.'</b></td>
              <td align="right">'.($cuotas_pie-1).'</td>
              <td align="right">'.number_format($total_uf_pie2,2,',','.').'</td>
              <td align="right">'.$porc_pie2.'%</td>
              <td></td>
            </tr>
            <tr>
              <td bgcolor="#F2F2F2"><b>Cuotas pie</b></td>
              <td align="right">'.$cuotas.'</td>
              <td align="right">'.number_format($total_uf_pie1,2,',','.').'</td>
              <td align="right">'.$porc_pie1.'%</td>
              <td></td>
            </tr>
            '.$tr_promo.'
            <tr>
              <td bgcolor="#F2F2F2"><b>Crédito hipotecario</b></td>
              <td align="right">1</td>
              <td align="right">'.number_format($total_uf_hipotecario,2,',','.').'</td>
              <td align="right">'.$resto_pie_porcentaje.'%</td>
              <td></td>
            </tr>
            <tr bgcolor="#F2F2F2">
              <td><b>Total</b></td>
              <td></td>
              <td align="right"><b>'.number_format(($valor_total_uf),2,',','.').'</b></td>
              <td align="right"><b>100%</b></td>
              <td></td>
            </tr>';
$html .='</table>';

$html .='<p style="text-align:center;"></p>';
$html .='<p style="text-align:center;"></p>';
$html .='<p style="text-align:center;"></p>';
$html .='<p style="text-align:center;"></p>';
$html .='<p style="text-align:center;"></p>';
$html .='<table>
            <tr align="center">
              <td>________________________________<br><br> Firma '.$datos["nombre"].' '.$datos["apellido"].'</td>
              <td></td>
              <td>________________________________<br><br> Firma Inmobiliaria</td>
            </tr>
         </table>';
//echo $html;

// Datos del cliente
$pdf->writeHTMLCell(0, 0, '', '', $html, 0, 1, 0, true, '', true);
// FIN - DATOS DEL PRESUPUESTO 
// SALIDA PDF

if($_GET['tipo']==1) {//download
    $pdf->Output("../../../pdf/N".$id_reserva."_reserva.pdf","F");
}else{
    $pdf->Output('N'.$id_reserva.'_reserva.pdf', 'I');
    $pdf->Output("../../../pdf/N".$id_reserva."_reserva.pdf","F");
}

?>
